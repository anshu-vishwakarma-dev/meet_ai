<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Helpers\Csrf;
use App\Helpers\Database;
use App\Helpers\View;
use App\Models\Meeting;
use App\Models\SubscriptionPlan;
use App\Models\SystemLog;
use App\Models\Transcript;
use App\Services\LiveKitService;
use App\Services\RoomCollabService;
use App\Services\WhatsAppService;

class PublicController
{
    public function landing(): void
    {
        View::render('landing/index', [
            'pageTitle' => 'MeetMind AI — Meet. Discuss. Understand. Execute.',
            'user' => current_user(),
            'plans' => SubscriptionPlan::allActive(),
        ], 'layouts/landing');
    }

    private function resolvePublicWorkspace(): array
    {
        $user = current_user();
        if ($user) {
            return [
                'org_id' => (int) $user['organization_id'],
                'host_id' => (int) $user['id'],
                'host_name' => $user['name'],
            ];
        }
        $row = Database::fetch(
            'SELECT u.id AS user_id, u.name AS user_name, u.organization_id
             FROM users u
             JOIN organizations o ON o.id = u.organization_id
             WHERE u.status = "Active" AND o.status = "Active"
             ORDER BY u.id ASC LIMIT 1'
        );
        if (!$row) {
            json_response(['ok' => false, 'error' => 'No active workspace configured yet.'], 500);
        }
        return [
            'org_id' => (int) $row['organization_id'],
            'host_id' => (int) $row['user_id'],
            'host_name' => $row['user_name'],
        ];
    }

    public function schedule(): void
    {
        Csrf::verifyOrFail();
        $in = json_input();
        $ws = $this->resolvePublicWorkspace();

        $title = trim((string) ($in['title'] ?? ''));
        $guestHost = trim((string) ($in['host_name'] ?? ''));
        $date = trim((string) ($in['meeting_date'] ?? date('Y-m-d')));
        $startTime = trim((string) ($in['start_time'] ?? '10:00'));
        $duration = max(15, min(240, (int) ($in['duration_minutes'] ?? 45)));
        $desc = trim((string) ($in['description'] ?? ''));
        $waNumbers = trim((string) ($in['whatsapp_numbers'] ?? ''));

        if ($title === '' || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $date) || !preg_match('/^\d{2}:\d{2}$/', $startTime)) {
            json_response(['ok' => false, 'error' => 'Please enter meeting title, valid date, and start time.'], 422);
        }

        $startTs = strtotime($date . ' ' . $startTime) ?: time();
        $endTime = date('H:i:s', $startTs + ($duration * 60));
        $code = 'MM-' . random_int(5000, 9999);
        $fullDesc = $guestHost !== '' ? trim("Organizer: {$guestHost}\n{$desc}") : $desc;

        Meeting::create([
            'organization_id' => $ws['org_id'],
            'meeting_code' => $code,
            'host_id' => $ws['host_id'],
            'title' => $title,
            'description' => $fullDesc,
            'department' => 'Public',
            'meeting_date' => $date,
            'start_time' => $startTime . ':00',
            'end_time' => $endTime,
            'timezone' => 'Asia/Kolkata',
            'duration_minutes' => $duration,
            'status' => 'Upcoming',
            'waiting_room' => 0,
            'recording_enabled' => 1,
            'ai_notes_enabled' => 1,
            'whatsapp_numbers' => $waNumbers,
            'whatsapp_notify' => $waNumbers !== '' ? 1 : 0,
        ]);

        $created = Meeting::findByCode($code, $ws['org_id']);
        if ($created && $guestHost !== '') {
            $created['host'] = $guestHost;
        }

        SystemLog::record($ws['org_id'], 'Meeting Created', $guestHost ?: $ws['host_name'], "Public landing page scheduled {$code}: {$title}", 'Info');

        $waResult = null;
        if ($created && $waNumbers !== '') {
            $waResult = WhatsAppService::notifyMeetingScheduled($created, $waNumbers, null, $ws['org_id'], 'scheduled');
        }

        json_response([
            'ok' => true,
            'meeting' => $created,
            'whatsapp' => $waResult,
            'message' => 'Meeting scheduled! Link is ready to share.',
        ]);
    }

    public function instant(): void
    {
        Csrf::verifyOrFail();
        $in = json_input();
        $ws = $this->resolvePublicWorkspace();

        $guestHost = trim((string) ($in['host_name'] ?? 'Guest Host'));
        $title = trim((string) ($in['title'] ?? '')) ?: ('Instant Meeting · ' . $guestHost);
        $waNumbers = trim((string) ($in['whatsapp_numbers'] ?? ''));
        $code = 'MM-' . random_int(5000, 9999);

        Meeting::create([
            'organization_id' => $ws['org_id'],
            'meeting_code' => $code,
            'host_id' => $ws['host_id'],
            'title' => $title,
            'description' => 'Instant meeting created from landing page by ' . $guestHost,
            'department' => 'Public',
            'meeting_date' => date('Y-m-d'),
            'start_time' => date('H:i:s'),
            'end_time' => date('H:i:s', time() + 2700),
            'timezone' => 'Asia/Kolkata',
            'duration_minutes' => 45,
            'status' => 'In Progress',
            'waiting_room' => 0,
            'recording_enabled' => 1,
            'ai_notes_enabled' => 1,
            'whatsapp_numbers' => $waNumbers,
            'whatsapp_notify' => $waNumbers !== '' ? 1 : 0,
        ]);

        $created = Meeting::findByCode($code, $ws['org_id']);
        if ($created && $guestHost !== '') {
            $created['host'] = $guestHost;
        }
        SystemLog::record($ws['org_id'], 'Meeting Event', $guestHost, "Created instant room {$code} from landing page", 'Info');

        $waResult = null;
        if ($created && $waNumbers !== '') {
            $waResult = WhatsAppService::notifyMeetingScheduled($created, $waNumbers, null, $ws['org_id'], 'scheduled');
        }

        json_response([
            'ok' => true,
            'meeting' => $created,
            'whatsapp' => $waResult,
            'message' => 'Instant room created!',
        ]);
    }

    private function findPublicMeeting(string $code): ?array
    {
        $clean = strtoupper(trim($code));
        if ($clean === '') {
            return null;
        }
        $row = Database::fetch(
            'SELECT m.*, u.name AS host_name
             FROM meetings m
             JOIN users u ON u.id = m.host_id
             WHERE m.meeting_code = ? AND m.status != "Cancelled" LIMIT 1',
            [$clean]
        );
        if (!$row) {
            return null;
        }
        return Meeting::findByCode($row['meeting_code'], (int) $row['organization_id']);
    }

    public function joinPrejoin(): void
    {
        $code = trim((string) ($_GET['id'] ?? ''));
        $meeting = $this->findPublicMeeting($code);
        if (!$meeting) {
            flash('warning', 'Meeting code not found or cancelled. Create a new meeting below.');
            redirect_to('/');
        }
        $user = current_user();
        View::render('meeting-room/prejoin', [
            'pageTitle' => 'Join Meeting · ' . $meeting['title'],
            'meeting' => $meeting,
            'isInstant' => isset($_GET['instant']),
            'guestMode' => ($user === null),
            'joinUrl' => url('/room?id=' . $meeting['id']),
            'cancelUrl' => url($user ? '/meetings' : '/'),
        ], 'layouts/meeting');
    }

    public function joinLive(): void
    {
        $code = trim((string) ($_GET['id'] ?? ''));
        $meeting = $this->findPublicMeeting($code);
        if (!$meeting) {
            flash('warning', 'Meeting room not found.');
            redirect_to('/');
        }

        $user = current_user();
        $displayName = trim((string) ($_GET['name'] ?? ($user['name'] ?? 'Guest Participant'))) ?: 'Guest Participant';
        $identity = $user ? ('user-' . $user['id']) : ('guest-' . substr(session_id() ?: bin2hex(random_bytes(4)), 0, 8));

        if ($meeting['status'] === 'Upcoming') {
            Meeting::updateStatusByCode($meeting['id'], (int) $meeting['organization_id'], 'In Progress');
            $meeting['status'] = 'In Progress';
        }

        $transcript = Transcript::forMeeting((int) $meeting['db_id'], (int) $meeting['organization_id']);
        $chatMessages = RoomCollabService::chatHistory((int) $meeting['db_id']);
        $polls = RoomCollabService::listPolls((int) $meeting['db_id'], $identity);

        $lkCfg = (require base_path('config/services.php'))['livekit'];
        $lkToken = LiveKitService::createToken(
            $meeting['id'],
            $identity,
            $displayName,
            $user !== null && $meeting['host'] === $user['name']
        );

        View::render('meeting-room/live', [
            'pageTitle' => $meeting['title'] . ' — Live Meeting',
            'meeting' => $meeting,
            'transcript' => $transcript,
            'chatMessages' => $chatMessages,
            'polls' => $polls,
            'livekitUrl' => $lkCfg['url'],
            'livekitToken' => $lkToken,
            'guestMode' => ($user === null),
            'displayName' => $displayName,
            'chatEndpoint' => url($user ? '/meeting-room/chat' : '/room/chat'),
            'chatUploadEndpoint' => url($user ? '/meeting-room/upload-chat-file' : '/room/upload-chat-file'),
            'attachBaseUrl' => url($user ? '/meeting-room/attachment?id=' : '/room/attachment?id='),
            'pollsEndpoint' => url($user ? '/meeting-room/polls' : '/room/polls'),
            'pollVoteEndpoint' => url($user ? '/meeting-room/polls/vote' : '/room/polls/vote'),
            'leaveUrl' => url($user ? '/dashboard' : '/room/ended?id=' . $meeting['id']),
        ], 'layouts/meeting');
    }

    public function guestChat(): void
    {
        Csrf::verifyOrFail();
        $in = json_input();
        $meetingId = (int) ($in['meeting_id'] ?? 0);
        $text = trim((string) ($in['message'] ?? ''));
        $senderName = trim((string) ($in['sender_name'] ?? 'Guest')) ?: 'Guest';
        $attachment = trim((string) ($in['attachment'] ?? ''));

        if ($meetingId <= 0 || ($text === '' && $attachment === '')) {
            json_response(['ok' => false, 'error' => 'Message cannot be empty'], 422);
        }
        $exists = Database::fetch('SELECT id FROM meetings WHERE id = ? LIMIT 1', [$meetingId]);
        if (!$exists) {
            json_response(['ok' => false, 'error' => 'Meeting not found'], 404);
        }

        $init = initials($senderName);
        $msgId = Database::insert(
            'INSERT INTO meeting_chat_messages (meeting_id, user_id, sender_name, sender_initials, sender_color, message_text, attachment_name) VALUES (?,?,?,?,?,?,?)',
            [$meetingId, null, $senderName, $init, '#8B5CF6', $text, $attachment ?: null]
        );

        json_response([
            'ok' => true,
            'message' => [
                'id' => $msgId,
                'sender_name' => $senderName,
                'sender_initials' => $init,
                'sender_color' => '#8B5CF6',
                'message_text' => $text,
                'attachment_name' => $attachment ?: null,
                'time' => date('H:i'),
            ],
        ]);
    }

    public function guestUploadChatFile(): void
    {
        Csrf::verifyOrFail();
        $meetingId = (int) ($_POST['meeting_id'] ?? 0);
        $senderName = trim((string) ($_POST['sender_name'] ?? 'Guest')) ?: 'Guest';
        $exists = Database::fetch('SELECT id FROM meetings WHERE id = ? LIMIT 1', [$meetingId]);
        if (!$exists) {
            json_response(['ok' => false, 'error' => 'Meeting not found'], 404);
        }

        try {
            $msg = RoomCollabService::saveChatAttachment(
                $meetingId,
                null,
                $senderName,
                initials($senderName),
                '#8B5CF6',
                $_FILES['file'] ?? []
            );
            json_response(['ok' => true, 'message' => $msg]);
        } catch (\Throwable $e) {
            json_response(['ok' => false, 'error' => $e->getMessage()], 422);
        }
    }

    public function guestAttachment(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        RoomCollabService::streamAttachment($id, null);
    }

    private function guestVoterKey(): string
    {
        $user = current_user();
        return $user ? ('user-' . $user['id']) : ('guest-' . substr(session_id() ?: 'anon', 0, 12));
    }

    public function guestPolls(): void
    {
        $meetingId = (int) ($_GET['meeting_id'] ?? 0);
        json_response(['ok' => true, 'polls' => RoomCollabService::listPolls($meetingId, $this->guestVoterKey())]);
    }

    public function guestVotePoll(): void
    {
        Csrf::verifyOrFail();
        $in = json_input();
        $pollId = (int) ($in['poll_id'] ?? 0);
        $optIdx = (int) ($in['option_index'] ?? -1);
        try {
            $polls = RoomCollabService::vote($pollId, $this->guestVoterKey(), $optIdx);
            json_response(['ok' => true, 'polls' => $polls]);
        } catch (\Throwable $e) {
            json_response(['ok' => false, 'error' => $e->getMessage()], 422);
        }
    }

    public function guestLeave(): void
    {
        $code = trim((string) ($_GET['id'] ?? ''));
        $meeting = $this->findPublicMeeting($code);
        View::render('meeting-room/ended', [
            'pageTitle' => 'Left Meeting',
            'meeting' => $meeting ?: ['id' => $code, 'title' => 'Meeting', 'duration' => '—', 'participant_count' => 1],
            'hasSummary' => false,
            'recording' => null,
            'guestMode' => true,
        ], 'layouts/meeting');
    }
}
