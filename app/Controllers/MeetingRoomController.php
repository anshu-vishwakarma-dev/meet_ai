<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Helpers\Csrf;
use App\Helpers\Database;
use App\Helpers\View;
use App\Middleware\AuthMiddleware;
use App\Models\AiSummary;
use App\Models\Meeting;
use App\Models\SystemLog;
use App\Models\Transcript;
use App\Services\GeminiService;
use App\Services\LiveKitService;
use App\Services\RoomCollabService;
use App\Services\WhatsAppService;

class MeetingRoomController
{
    private function resolveMeeting(string $code, int $orgId): array
    {
        if ($code !== '') {
            $found = Meeting::findByCode($code, $orgId);
            if ($found) {
                return $found;
            }
        }
        $all = Meeting::forOrganization($orgId);
        if (!empty($all)) {
            return $all[0];
        }
        flash('warning', 'Schedule or start an instant meeting first.');
        redirect_to('/meetings/create');
    }

    public function prejoin(): void
    {
        AuthMiddleware::check();
        $user = current_user();
        $code = trim((string) ($_GET['id'] ?? ''));
        $meeting = $this->resolveMeeting($code, (int) $user['organization_id']);
        $prefs = Database::fetch('SELECT * FROM user_preferences WHERE user_id = ? LIMIT 1', [(int) $user['id']]) ?: [];

        View::render('meeting-room/prejoin', [
            'pageTitle' => 'Join Meeting · ' . $meeting['title'],
            'meeting' => $meeting,
            'prefs' => $prefs,
            'isInstant' => isset($_GET['instant']),
        ], 'layouts/meeting');
    }

    public function live(): void
    {
        AuthMiddleware::check();
        $user = current_user();
        $orgId = (int) $user['organization_id'];
        $code = trim((string) ($_GET['id'] ?? ''));
        $meeting = $this->resolveMeeting($code, $orgId);

        if ($meeting['status'] === 'Upcoming') {
            Meeting::updateStatusByCode($meeting['id'], $orgId, 'In Progress');
            $meeting['status'] = 'In Progress';
        }

        $transcript = Transcript::forMeeting((int) $meeting['db_id'], $orgId);
        $chatMessages = RoomCollabService::chatHistory((int) $meeting['db_id']);
        $polls = RoomCollabService::listPolls((int) $meeting['db_id'], 'user-' . $user['id']);

        $lkCfg = (require base_path('config/services.php'))['livekit'];
        $lkToken = LiveKitService::createToken(
            $meeting['id'],
            'user-' . $user['id'],
            $user['name'],
            $meeting['host'] === $user['name']
        );

        View::render('meeting-room/live', [
            'pageTitle' => $meeting['title'] . ' — Live Meeting',
            'meeting' => $meeting,
            'transcript' => $transcript,
            'chatMessages' => $chatMessages,
            'polls' => $polls,
            'livekitUrl' => $lkCfg['url'],
            'livekitToken' => $lkToken,
        ], 'layouts/meeting');
    }

    public function token(): void
    {
        AuthMiddleware::check();
        $user = current_user();
        $code = trim((string) ($_GET['id'] ?? ''));
        $meeting = $this->resolveMeeting($code, (int) $user['organization_id']);
        $lkCfg = (require base_path('config/services.php'))['livekit'];
        $displayName = trim((string) ($_GET['name'] ?? $user['name'])) ?: $user['name'];

        $token = LiveKitService::createToken(
            $meeting['id'],
            'user-' . $user['id'] . '-' . substr(bin2hex(random_bytes(2)), 0, 4),
            $displayName,
            $meeting['host'] === $user['name']
        );

        json_response([
            'ok' => true,
            'url' => $lkCfg['url'],
            'token' => $token,
            'room' => $meeting['id'],
            'identity' => 'user-' . $user['id'],
        ]);
    }

    public function saveLiveTranscript(): void
    {
        AuthMiddleware::check();
        Csrf::verifyOrFail();
        $user = current_user();
        $orgId = (int) $user['organization_id'];
        $in = json_input();

        $meetingId = (int) ($in['meeting_id'] ?? 0);
        $text = trim((string) ($in['text'] ?? ''));
        $seconds = max(0, (int) ($in['seconds'] ?? 0));
        if ($meetingId <= 0 || $text === '') {
            json_response(['ok' => false, 'error' => 'Invalid transcript payload'], 422);
        }

        $h = str_pad((string) floor($seconds / 3600), 2, '0', STR_PAD_LEFT);
        $m = str_pad((string) floor(($seconds % 3600) / 60), 2, '0', STR_PAD_LEFT);
        $s = str_pad((string) ($seconds % 60), 2, '0', STR_PAD_LEFT);
        $label = "{$h}:{$m}:{$s}";

        $id = Database::insert(
            'INSERT INTO transcripts (organization_id, meeting_id, speaker_name, speaker_color, timestamp_label, timestamp_seconds, language_code, is_important, spoken_text) VALUES (?,?,?,?,?,?,?,?,?)',
            [$orgId, $meetingId, $user['name'], $user['avatar_color'] ?: '#5146E5', $label, $seconds, 'EN', 0, $text]
        );

        json_response(['ok' => true, 'id' => $id, 'time' => $label, 'speaker' => $user['name']]);
    }

    public function sendChat(): void
    {
        AuthMiddleware::check();
        Csrf::verifyOrFail();
        $user = current_user();
        $in = json_input();
        $meetingId = (int) ($in['meeting_id'] ?? 0);
        $text = trim((string) ($in['message'] ?? ''));
        $attachment = trim((string) ($in['attachment'] ?? ''));

        if ($meetingId <= 0 || ($text === '' && $attachment === '')) {
            json_response(['ok' => false, 'error' => 'Message cannot be empty'], 422);
        }

        $msgId = Database::insert(
            'INSERT INTO meeting_chat_messages (meeting_id, user_id, sender_name, sender_initials, sender_color, message_text, attachment_name) VALUES (?,?,?,?,?,?,?)',
            [$meetingId, (int) $user['id'], $user['name'], $user['avatar_initials'], $user['avatar_color'] ?: '#5146E5', $text, $attachment ?: null]
        );

        json_response([
            'ok' => true,
            'message' => [
                'id' => $msgId,
                'sender_name' => $user['name'],
                'sender_initials' => $user['avatar_initials'],
                'sender_color' => $user['avatar_color'] ?: '#5146E5',
                'message_text' => $text,
                'attachment_name' => $attachment ?: null,
                'time' => date('H:i'),
            ],
        ]);
    }

    public function askAi(): void
    {
        AuthMiddleware::check();
        Csrf::verifyOrFail();
        $user = current_user();
        $in = json_input();
        $query = trim((string) ($in['query'] ?? ''));
        if ($query === '') {
            json_response(['ok' => false, 'error' => 'Question required'], 422);
        }
        $answer = GeminiService::searchAuthorizedMeetings((int) $user['organization_id'], $query);
        json_response(['ok' => true, 'answer' => $answer]);
    }

    public function uploadRecording(): void
    {
        AuthMiddleware::check();
        Csrf::verifyOrFail();
        $user = current_user();
        $orgId = (int) $user['organization_id'];
        $code = trim((string) ($_POST['meeting_code'] ?? ''));
        $durationSec = max(1, (int) ($_POST['duration_seconds'] ?? 0));
        $meeting = $this->resolveMeeting($code, $orgId);

        $file = $_FILES['recording'] ?? null;
        if (!$file || ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK || empty($file['tmp_name'])) {
            json_response(['ok' => false, 'error' => 'Recording file missing or upload failed.'], 422);
        }
        $size = (int) ($file['size'] ?? 0);
        if ($size <= 0 || $size > 100 * 1024 * 1024) {
            json_response(['ok' => false, 'error' => 'Recording exceeds 100 MB limit.'], 422);
        }

        $ext = strtolower(pathinfo((string) ($file['name'] ?? 'recording.webm'), PATHINFO_EXTENSION));
        if (!in_array($ext, ['webm', 'mp4', 'ogg', 'wav'], true)) {
            $ext = 'webm';
        }

        $dir = base_path('storage/recordings');
        if (!is_dir($dir) && !mkdir($dir, 0775, true) && !is_dir($dir)) {
            json_response(['ok' => false, 'error' => 'Could not create recordings directory.'], 500);
        }

        $filename = $meeting['id'] . '_' . date('Ymd_His') . '.' . $ext;
        $relPath = 'storage/recordings/' . $filename;
        if (!move_uploaded_file($file['tmp_name'], base_path($relPath))) {
            json_response(['ok' => false, 'error' => 'Failed to store recording on server.'], 500);
        }

        $sizeMb = round($size / (1024 * 1024), 2);
        $recExists = Database::fetch('SELECT id FROM recordings WHERE meeting_id = ? LIMIT 1', [(int) $meeting['db_id']]);
        if ($recExists) {
            Database::execute(
                'UPDATE recordings SET file_path = ?, file_size_mb = ?, duration_seconds = ?, status = ? WHERE id = ?',
                [$relPath, $sizeMb, $durationSec, 'Ready', (int) $recExists['id']]
            );
        } else {
            Database::insert(
                'INSERT INTO recordings (organization_id, meeting_id, file_path, file_size_mb, duration_seconds, status) VALUES (?,?,?,?,?,?)',
                [$orgId, (int) $meeting['db_id'], $relPath, $sizeMb, $durationSec, 'Ready']
            );
        }

        Database::execute('UPDATE organizations SET storage_used_mb = storage_used_mb + ? WHERE id = ?', [$sizeMb, $orgId]);
        SystemLog::record($orgId, 'Recording Saved', $user['name'], "Saved recording {$filename} ({$sizeMb} MB)", 'Success');

        json_response(['ok' => true, 'file_path' => $relPath, 'size_mb' => $sizeMb]);
    }

    public function streamRecording(): void
    {
        AuthMiddleware::check();
        $user = current_user();
        $orgId = (int) $user['organization_id'];
        $code = trim((string) ($_GET['id'] ?? ''));

        $rec = Database::fetch(
            'SELECT r.* FROM recordings r JOIN meetings m ON m.id = r.meeting_id WHERE m.meeting_code = ? AND m.organization_id = ? ORDER BY r.id DESC LIMIT 1',
            [$code, $orgId]
        );
        if (!$rec) {
            http_response_code(404);
            exit('Recording not found.');
        }

        $fullPath = base_path($rec['file_path']);
        if (!is_file($fullPath)) {
            http_response_code(404);
            exit('Recording file not found on server.');
        }

        $ext = strtolower(pathinfo($fullPath, PATHINFO_EXTENSION));
        $mime = match ($ext) {
            'mp4' => 'video/mp4',
            'ogg' => 'audio/ogg',
            'wav' => 'audio/wav',
            default => 'video/webm',
        };

        $size = filesize($fullPath);
        $start = 0;
        $end = $size - 1;

        header('Content-Type: ' . $mime);
        header('Accept-Ranges: bytes');

        if (!empty($_SERVER['HTTP_RANGE']) && preg_match('/bytes=(\d*)-(\d*)/', $_SERVER['HTTP_RANGE'], $matches)) {
            $reqStart = $matches[1] !== '' ? (int) $matches[1] : 0;
            $reqEnd = $matches[2] !== '' ? (int) $matches[2] : $end;
            if ($reqStart <= $reqEnd && $reqEnd < $size) {
                $start = $reqStart;
                $end = $reqEnd;
                http_response_code(206);
                header("Content-Range: bytes {$start}-{$end}/{$size}");
            }
        }

        $length = ($end - $start) + 1;
        header('Content-Length: ' . $length);

        $fp = fopen($fullPath, 'rb');
        if ($fp) {
            fseek($fp, $start);
            $remaining = $length;
            while ($remaining > 0 && !feof($fp)) {
                $chunk = fread($fp, min(8192, $remaining));
                if ($chunk === false) {
                    break;
                }
                echo $chunk;
                $remaining -= strlen($chunk);
            }
            fclose($fp);
        }
        exit;
    }

    public function uploadChatFile(): void
    {
        AuthMiddleware::check();
        Csrf::verifyOrFail();
        $user = current_user();
        $meetingId = (int) ($_POST['meeting_id'] ?? 0);
        if ($meetingId <= 0) {
            json_response(['ok' => false, 'error' => 'Invalid meeting'], 422);
        }

        try {
            $msg = RoomCollabService::saveChatAttachment(
                $meetingId,
                (int) $user['id'],
                $user['name'],
                $user['avatar_initials'],
                $user['avatar_color'] ?: '#5146E5',
                $_FILES['file'] ?? []
            );
            json_response(['ok' => true, 'message' => $msg]);
        } catch (\Throwable $e) {
            json_response(['ok' => false, 'error' => $e->getMessage()], 422);
        }
    }

    public function downloadAttachment(): void
    {
        AuthMiddleware::check();
        $user = current_user();
        $id = (int) ($_GET['id'] ?? 0);
        RoomCollabService::streamAttachment($id, (int) $user['organization_id']);
    }

    public function getPolls(): void
    {
        AuthMiddleware::check();
        $user = current_user();
        $meetingId = (int) ($_GET['meeting_id'] ?? 0);
        $polls = RoomCollabService::listPolls($meetingId, 'user-' . $user['id']);
        json_response(['ok' => true, 'polls' => $polls]);
    }

    public function createPoll(): void
    {
        AuthMiddleware::check();
        Csrf::verifyOrFail();
        $user = current_user();
        $orgId = (int) $user['organization_id'];
        $in = json_input();

        $meetingId = (int) ($in['meeting_id'] ?? 0);
        $question = trim((string) ($in['question'] ?? ''));
        $rawOpts = is_array($in['options'] ?? null) ? $in['options'] : [];
        $options = array_values(array_filter(array_map(fn($o) => trim((string) $o), $rawOpts), fn($o) => $o !== ''));

        if ($meetingId <= 0 || $question === '' || count($options) < 2) {
            json_response(['ok' => false, 'error' => 'Enter a poll question and at least 2 options.'], 422);
        }

        Database::insert(
            'INSERT INTO meeting_polls (organization_id, meeting_id, created_by_name, question, options_json) VALUES (?,?,?,?,?)',
            [$orgId, $meetingId, $user['name'], $question, json_encode(array_slice($options, 0, 5))]
        );

        $polls = RoomCollabService::listPolls($meetingId, 'user-' . $user['id']);
        json_response(['ok' => true, 'polls' => $polls]);
    }

    public function votePoll(): void
    {
        AuthMiddleware::check();
        Csrf::verifyOrFail();
        $user = current_user();
        $in = json_input();
        $pollId = (int) ($in['poll_id'] ?? 0);
        $optIdx = (int) ($in['option_index'] ?? -1);

        try {
            $polls = RoomCollabService::vote($pollId, 'user-' . $user['id'], $optIdx);
            json_response(['ok' => true, 'polls' => $polls]);
        } catch (\Throwable $e) {
            json_response(['ok' => false, 'error' => $e->getMessage()], 422);
        }
    }

    public function endMeeting(): void
    {
        AuthMiddleware::check();
        Csrf::verifyOrFail();
        $user = current_user();
        $orgId = (int) $user['organization_id'];
        $in = json_input();
        $code = trim((string) ($in['meeting_code'] ?? ''));
        $meeting = $this->resolveMeeting($code, $orgId);

        Meeting::updateStatusByCode($meeting['id'], $orgId, 'Completed');

        $summaryRow = AiSummary::forMeeting((int) $meeting['db_id'], $orgId);
        if ($meeting['ai_notes_enabled'] && !$summaryRow) {
            $transcriptRows = Transcript::forMeeting((int) $meeting['db_id'], $orgId);
            $ai = GeminiService::summarizeMeeting($meeting, $transcriptRows);
            Database::insert(
                'INSERT INTO ai_summaries (organization_id, meeting_id, sentiment, executive_summary, discussion_points_json, decisions_json, follow_ups_json, questions_json, suggested_actions_json, tokens_used) VALUES (?,?,?,?,?,?,?,?,?,?)',
                [
                    $orgId,
                    (int) $meeting['db_id'],
                    $ai['sentiment'],
                    $ai['executive_summary'],
                    json_encode($ai['discussion_points']),
                    json_encode($ai['decisions']),
                    json_encode($ai['follow_ups']),
                    json_encode($ai['questions']),
                    json_encode($ai['suggested_actions']),
                    1600,
                ]
            );
            Database::execute('UPDATE meetings SET ai_summary_status = "Ready" WHERE id = ?', [(int) $meeting['db_id']]);
            $summaryRow = AiSummary::forMeeting((int) $meeting['db_id'], $orgId);
        }

        // Auto-deliver AI Minutes of Meeting over WhatsApp when enabled and recipients exist
        if ($summaryRow && WhatsAppService::getConfig()['enabled']) {
            $waNumbers = trim((string) ($meeting['whatsapp_numbers'] ?? ''));
            if ($waNumbers === '' && !empty($user['phone'])) {
                $waNumbers = (string) $user['phone'];
            }
            $waChannel = trim((string) ($meeting['whatsapp_channel_id'] ?? ''));
            if ($waNumbers !== '' || $waChannel !== '') {
                WhatsAppService::notifyMeetingSummary($meeting, $summaryRow, $waNumbers, $waChannel, $orgId);
            }
        }

        Database::insert(
            'INSERT INTO notifications (organization_id, user_id, type, title, body, icon, color, action_url) VALUES (?,?,?,?,?,?,?,?)',
            [$orgId, (int) $user['id'], 'AI Summary Generated', 'Meeting completed: ' . $meeting['title'], 'Summary & notes are ready.', 'sparkles', '#8B5CF6', '/ai-notes?id=' . $meeting['id']]
        );
        SystemLog::record($orgId, 'Meeting Completed', $user['name'], 'Ended meeting ' . $meeting['id'], 'Success');

        json_response(['ok' => true, 'redirect' => url('/meeting-room/ended?id=' . $meeting['id'])]);
    }

    public function ended(): void
    {
        AuthMiddleware::check();
        $user = current_user();
        $orgId = (int) $user['organization_id'];
        $code = trim((string) ($_GET['id'] ?? ''));
        $meeting = $this->resolveMeeting($code, $orgId);
        $summary = AiSummary::forMeeting((int) $meeting['db_id'], $orgId);
        $rec = Database::fetch('SELECT * FROM recordings WHERE meeting_id = ? LIMIT 1', [(int) $meeting['db_id']]);

        View::render('meeting-room/ended', [
            'pageTitle' => 'Meeting Ended',
            'meeting' => $meeting,
            'hasSummary' => $summary !== null,
            'recording' => $rec,
        ], 'layouts/meeting');
    }
}
