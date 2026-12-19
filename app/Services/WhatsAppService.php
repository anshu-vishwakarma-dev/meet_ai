<?php

declare(strict_types=1);

namespace App\Services;

use App\Helpers\Database;
use App\Models\SystemLog;

class WhatsAppService
{
    public static function getConfig(): array
    {
        $envCfg = (require base_path('config/services.php'))['wapzapp'] ?? [];
        $rows = Database::fetchAll("SELECT setting_key, setting_value FROM global_settings WHERE setting_key LIKE 'wapzapp_%'");
        $db = [];
        foreach ($rows as $r) {
            $db[$r['setting_key']] = $r['setting_value'];
        }

        return [
            'enabled' => ($db['wapzapp_enabled'] ?? ($envCfg['enabled'] ? '1' : '0')) === '1',
            'base_url' => rtrim($db['wapzapp_base_url'] ?: ($envCfg['base_url'] ?? 'https://wapzapp.itways.in/api'), '/'),
            'api_key' => trim((string) ($db['wapzapp_api_key'] ?: ($envCfg['api_key'] ?? ''))),
            'session_token' => trim((string) (($db['wapzapp_session_token'] ?? '') ?: ($envCfg['session_token'] ?? ''))),
            'username' => trim((string) ($db['wapzapp_username'] ?: ($envCfg['username'] ?? ''))),
            'channel_id' => trim((string) ($db['wapzapp_channel_id'] ?: ($envCfg['channel_id'] ?? ''))),
        ];
    }

    public static function normalizePhone(string $raw): string
    {
        $digits = preg_replace('/\D+/', '', trim($raw)) ?? '';
        if ($digits === '') {
            return '';
        }
        if (strlen($digits) === 10 && preg_match('/^[6-9]\d{9}$/', $digits)) {
            return '91' . $digits;
        }
        return $digits;
    }

    public static function parseNumbers(string $raw): array
    {
        $parts = preg_split('/[\s,;]+/', trim($raw)) ?: [];
        $clean = [];
        foreach ($parts as $p) {
            $num = self::normalizePhone($p);
            if (strlen($num) >= 10) {
                $clean[] = $num;
            }
        }
        return array_values(array_unique($clean));
    }

    public static function sendDirect(string $phone, string $message, ?int $orgId = null, ?int $meetingId = null): array
    {
        $cfg = self::getConfig();
        $to = self::normalizePhone($phone);
        $token = $cfg['session_token'] !== '' ? $cfg['session_token'] : $cfg['api_key'];
        if (!$cfg['enabled'] || $token === '' || $to === '') {
            return ['ok' => false, 'error' => 'Wapzapp disabled, missing Session Token, or invalid phone number'];
        }

        $endpoint = $cfg['base_url'] . '/message/send';
        if ($cfg['username'] !== '') {
            $endpoint .= '?username=' . urlencode($cfg['username']);
        }

        $payload = [
            'token' => $token,
            'to' => $to,
            'message' => $message,
        ];

        return self::dispatchRequest($endpoint, $payload, $to, 'direct', $message, $orgId, $meetingId, $cfg['api_key']);
    }

    public static function sendChannel(string $channelId, string $message, ?int $orgId = null, ?int $meetingId = null): array
    {
        $cfg = self::getConfig();
        $chId = trim($channelId) !== '' ? trim($channelId) : $cfg['channel_id'];
        $token = $cfg['session_token'] !== '' ? $cfg['session_token'] : $cfg['api_key'];
        if (!$cfg['enabled'] || $token === '' || $chId === '') {
            return ['ok' => false, 'error' => 'Wapzapp disabled, missing Session Token, or missing Channel ID'];
        }

        $endpoint = $cfg['base_url'] . '/message/channel';
        if ($cfg['username'] !== '') {
            $endpoint .= '?username=' . urlencode($cfg['username']);
        }

        $payload = [
            'token' => $token,
            'channelId' => $chId,
            'delaySeconds' => 1,
            'message' => $message,
        ];

        return self::dispatchRequest($endpoint, $payload, $chId, 'channel', $message, $orgId, $meetingId, $cfg['api_key']);
    }

    public static function formatMeetingMessage(array $meeting, string $eventType = 'scheduled'): string
    {
        $header = match ($eventType) {
            'rescheduled' => '🔄 *MeetMind AI — Meeting Rescheduled*',
            'cancelled' => '❌ *MeetMind AI — Meeting Cancelled*',
            'reminder' => '🔔 *MeetMind AI — Meeting Reminder*',
            default => '📅 *MeetMind AI — Meeting Scheduled*',
        };

        $rawDate = (string) ($meeting['date'] ?? $meeting['meeting_date'] ?? date('Y-m-d'));
        $dateFormatted = date('l, d M Y', strtotime($rawDate) ?: time());

        $rawStart = (string) ($meeting['start_time'] ?? ($meeting['time'] ?? '10:00'));
        $rawEnd = (string) ($meeting['end_time'] ?? '');
        $start12 = date('h:i A', strtotime($rawDate . ' ' . $rawStart) ?: time());
        $end12 = $rawEnd !== '' ? date('h:i A', strtotime($rawDate . ' ' . $rawEnd) ?: time()) : '';
        $timeRange = $end12 !== '' ? "{$start12} – {$end12}" : $start12;

        $tz = $meeting['timezone'] ?? 'Asia/Kolkata';
        $duration = $meeting['duration'] ?? (($meeting['duration_minutes'] ?? 45) . ' min');
        $code = $meeting['id'] ?? $meeting['meeting_code'] ?? '';
        $joinLink = $meeting['invite_link'] ?? full_url('/meeting-room/prejoin?id=' . $code);

        $lines = [
            $header,
            '',
            '*Title:* ' . ($meeting['title'] ?? 'Meeting'),
        ];
        if (!empty($meeting['description'])) {
            $lines[] = '*Agenda:* ' . trim((string) $meeting['description']);
        }
        $lines[] = '*Date:* ' . $dateFormatted;
        $lines[] = '*Time:* ' . $timeRange . ' (' . $tz . ')';
        $lines[] = '*Duration:* ' . $duration;
        $lines[] = '*Host:* ' . ($meeting['host'] ?? $meeting['host_name'] ?? 'Host');
        if (!empty($meeting['department'])) {
            $lines[] = '*Department:* ' . $meeting['department'];
        }
        $lines[] = '*Meeting ID:* ' . $code;
        if (!empty($meeting['meeting_password'])) {
            $lines[] = '*Passcode:* ' . $meeting['meeting_password'];
        }
        if ($eventType !== 'cancelled') {
            $lines[] = '';
            $lines[] = '🔗 *Join Meeting Link:*';
            $lines[] = $joinLink;
        }
        $lines[] = '';
        $lines[] = '_MeetMind AI · Meet. Discuss. Understand. Execute._';

        return implode("\n", $lines);
    }

    public static function notifyMeetingScheduled(array $meeting, string $rawNumbers, ?string $channelId = null, ?int $orgId = null, string $eventType = 'scheduled'): array
    {
        $numbers = self::parseNumbers($rawNumbers);
        $cfg = self::getConfig();
        $chId = trim((string) ($channelId ?: $cfg['channel_id']));
        $msg = self::formatMeetingMessage($meeting, $eventType);

        $sentCount = 0;
        $failedCount = 0;
        $errors = [];

        $meetingDbId = isset($meeting['db_id']) ? (int) $meeting['db_id'] : (isset($meeting['id']) && is_numeric($meeting['id']) ? (int) $meeting['id'] : null);

        foreach ($numbers as $num) {
            $res = self::sendDirect($num, $msg, $orgId, $meetingDbId);
            if ($res['ok']) {
                $sentCount++;
            } else {
                $failedCount++;
                $errors[] = "{$num}: " . ($res['error'] ?? 'Failed');
            }
        }

        if ($chId !== '') {
            $chRes = self::sendChannel($chId, $msg, $orgId, $meetingDbId);
            if ($chRes['ok']) {
                $sentCount++;
            } else {
                $failedCount++;
                $errors[] = "Channel {$chId}: " . ($chRes['error'] ?? 'Failed');
            }
        }

        return [
            'sent' => $sentCount,
            'failed' => $failedCount,
            'errors' => $errors,
        ];
    }

    public static function formatSummaryMessage(array $meeting, array $summary): string
    {
        $rawDate = (string) ($meeting['date'] ?? $meeting['meeting_date'] ?? date('Y-m-d'));
        $dateFormatted = date('d M Y', strtotime($rawDate) ?: time());
        $code = (string) ($meeting['id'] ?? $meeting['meeting_code'] ?? '');
        $notesLink = full_url('/ai-notes?id=' . $code);

        $decisions = is_string($summary['decisions_json'] ?? null)
            ? (json_decode($summary['decisions_json'], true) ?: [])
            : ($summary['decisions'] ?? []);
        $actions = is_string($summary['suggested_actions_json'] ?? null)
            ? (json_decode($summary['suggested_actions_json'], true) ?: [])
            : ($summary['suggested_actions'] ?? []);

        $lines = [
            '📝 *MeetMind AI — Minutes of Meeting (MoM)*',
            '',
            '*Meeting:* ' . ($meeting['title'] ?? 'Meeting') . ($code ? " ({$code})" : ''),
            '*Date:* ' . $dateFormatted . ' · *Host:* ' . ($meeting['host'] ?? $meeting['host_name'] ?? 'Host'),
            '',
            '*Executive Summary:*',
            trim((string) ($summary['executive_summary'] ?? '')),
        ];

        if (!empty($decisions)) {
            $lines[] = '';
            $lines[] = '*Key Decisions:*';
            foreach (array_slice($decisions, 0, 5) as $d) {
                $lines[] = '• ' . trim((string) $d);
            }
        }

        if (!empty($actions)) {
            $lines[] = '';
            $lines[] = '*Action Items:*';
            foreach (array_slice($actions, 0, 5) as $a) {
                $title = trim((string) ($a['title'] ?? 'Task'));
                $owner = trim((string) ($a['assignee'] ?? 'Team'));
                $prio = trim((string) ($a['priority'] ?? 'Medium'));
                $lines[] = "• {$title} _(Owner: {$owner} · {$prio})_";
            }
        }

        $lines[] = '';
        $lines[] = '📄 *Full Notes & Transcript:*';
        $lines[] = $notesLink;
        $lines[] = '';
        $lines[] = '_MeetMind AI · Automated Meeting Intelligence_';

        return implode("\n", $lines);
    }

    public static function notifyMeetingSummary(array $meeting, array $summary, string $rawNumbers = '', ?string $channelId = null, ?int $orgId = null): array
    {
        $numbers = self::parseNumbers($rawNumbers);
        $cfg = self::getConfig();
        $chId = trim((string) ($channelId ?: $cfg['channel_id']));
        $msg = self::formatSummaryMessage($meeting, $summary);

        $sentCount = 0;
        $failedCount = 0;
        $errors = [];
        $meetingDbId = isset($meeting['db_id']) ? (int) $meeting['db_id'] : (isset($meeting['id']) && is_numeric($meeting['id']) ? (int) $meeting['id'] : null);

        foreach ($numbers as $num) {
            $res = self::sendDirect($num, $msg, $orgId, $meetingDbId);
            if ($res['ok']) {
                $sentCount++;
            } else {
                $failedCount++;
                $errors[] = "{$num}: " . ($res['error'] ?? 'Failed');
            }
        }

        if ($chId !== '') {
            $chRes = self::sendChannel($chId, $msg, $orgId, $meetingDbId);
            if ($chRes['ok']) {
                $sentCount++;
            } else {
                $failedCount++;
                $errors[] = "Channel {$chId}: " . ($chRes['error'] ?? 'Failed');
            }
        }

        return [
            'sent' => $sentCount,
            'failed' => $failedCount,
            'errors' => $errors,
        ];
    }

    private static function dispatchRequest(string $endpoint, array $payload, string $recipient, string $type, string $message, ?int $orgId, ?int $meetingId, string $apiKey = ''): array
    {
        $headers = ['Content-Type: application/json'];
        if ($apiKey !== '') {
            $headers[] = 'x-api-key: ' . $apiKey;
        }
        $ch = curl_init($endpoint);
        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_POSTFIELDS => json_encode($payload, JSON_UNESCAPED_UNICODE),
            CURLOPT_TIMEOUT => 50,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => false,
        ]);

        $raw = curl_exec($ch);
        $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlErr = curl_error($ch);
        curl_close($ch);

        $decoded = is_string($raw) ? json_decode($raw, true) : null;
        $ok = ($httpCode >= 200 && $httpCode < 300) && (!is_array($decoded) || !isset($decoded['success']) || $decoded['success'] === true);
        $respText = $raw !== false ? (string) $raw : $curlErr;
        $errMsg = '';
        if (!$ok) {
            $errMsg = $decoded['error'] ?? $decoded['message'] ?? ($curlErr ?: "HTTP {$httpCode}");
            if ($httpCode === 403 && stripos((string) $errMsg, 'Session not found') !== false) {
                $errMsg .= ' — Check Wapzapp Username matches the API key and that WhatsApp QR session is Connected on wapzapp.itways.in';
            }
        }

        try {
            Database::insert(
                'INSERT INTO whatsapp_logs (organization_id, meeting_id, recipient, send_type, message_text, http_status, response_body, status) VALUES (?,?,?,?,?,?,?,?)',
                [$orgId, $meetingId, $recipient, $type, $message, $httpCode, substr($respText, 0, 1000), $ok ? 'Sent' : 'Failed']
            );
            SystemLog::record(
                $orgId,
                'WhatsApp Notification',
                $recipient,
                $ok ? "Sent WhatsApp ({$type}) to {$recipient}" : "WhatsApp ({$type}) failed for {$recipient}: {$errMsg}",
                $ok ? 'Success' : 'Warning'
            );
        } catch (\Throwable) {
            // Do not fail request if logging throws
        }

        return [
            'ok' => $ok,
            'http_status' => $httpCode,
            'response' => $decoded ?? $respText,
            'error' => $errMsg,
        ];
    }
}
