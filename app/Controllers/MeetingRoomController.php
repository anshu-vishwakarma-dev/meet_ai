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
        $chatMessages = Database::fetchAll(
            'SELECT * FROM meeting_chat_messages WHERE meeting_id = ? ORDER BY id ASC',
            [(int) $meeting['db_id']]
        );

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

        // Ensure recording & AI summary exist in MySQL on completion
        $recExists = Database::fetch('SELECT id FROM recordings WHERE meeting_id = ? LIMIT 1', [(int) $meeting['db_id']]);
        if (!$recExists && $meeting['recording_enabled']) {
            Database::insert(
                'INSERT INTO recordings (organization_id, meeting_id, file_path, file_size_mb, duration_seconds, status) VALUES (?,?,?,?,?,?)',
                [$orgId, (int) $meeting['db_id'], 'storage/recordings/' . $meeting['id'] . '.mp4', 124.5, ((int) $meeting['duration_minutes']) * 60, 'Ready']
            );
        }

        if ($meeting['ai_notes_enabled'] && !AiSummary::forMeeting((int) $meeting['db_id'], $orgId)) {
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
