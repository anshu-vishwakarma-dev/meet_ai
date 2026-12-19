<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Helpers\Csrf;
use App\Helpers\Database;
use App\Helpers\View;
use App\Middleware\AuthMiddleware;
use App\Models\Meeting;
use App\Models\SystemLog;
use App\Models\User;
use App\Services\WhatsAppService;

class MeetingController
{
    public function index(): void
    {
        AuthMiddleware::check();
        $user = current_user();
        $tab = $_GET['tab'] ?? 'all';
        View::render('meetings/index', [
            'pageTitle' => 'Meetings',
            'breadcrumbs' => [['label' => 'Workspace', 'url' => '/dashboard'], ['label' => 'Meetings']],
            'meetings' => Meeting::forOrganization((int) $user['organization_id']),
            'activeTab' => $tab,
        ]);
    }

    public function create(): void
    {
        AuthMiddleware::check();
        $user = current_user();
        View::render('meetings/create', [
            'pageTitle' => 'Schedule Meeting',
            'breadcrumbs' => [
                ['label' => 'Workspace', 'url' => '/dashboard'],
                ['label' => 'Meetings', 'url' => '/meetings'],
                ['label' => 'Create Meeting'],
            ],
            'team' => User::allByOrg((int) $user['organization_id'], 'name ASC'),
        ]);
    }

    public function store(): void
    {
        AuthMiddleware::check();
        Csrf::verifyOrFail();
        $user = current_user();
        $orgId = (int) $user['organization_id'];

        $title = trim((string) ($_POST['title'] ?? ''));
        $date = trim((string) ($_POST['meeting_date'] ?? date('Y-m-d')));
        $startTime = trim((string) ($_POST['start_time'] ?? '10:00'));
        $duration = max(15, (int) ($_POST['duration_minutes'] ?? 45));

        if ($title === '') {
            if (is_json_request()) {
                json_response(['ok' => false, 'error' => 'Meeting title is required.'], 422);
            }
            flash('danger', 'Meeting title is required.');
            redirect_to('/meetings/create');
        }

        $startTs = strtotime($date . ' ' . $startTime) ?: time();
        $endTime = date('H:i:s', $startTs + ($duration * 60));
        $status = isset($_POST['save_draft']) ? 'Draft' : 'Upcoming';
        $code = 'MM-' . random_int(5000, 9999);

        $waNumbers = trim((string) ($_POST['whatsapp_numbers'] ?? ''));
        $waChannel = trim((string) ($_POST['whatsapp_channel_id'] ?? ''));
        $waNotify = isset($_POST['whatsapp_notify']) ? 1 : 0;

        Meeting::create([
            'organization_id' => $orgId,
            'meeting_code' => $code,
            'host_id' => (int) $user['id'],
            'title' => $title,
            'description' => trim((string) ($_POST['description'] ?? '')),
            'department' => trim((string) ($_POST['department'] ?? ($user['department'] ?: 'Product'))),
            'meeting_date' => $date,
            'start_time' => $startTime . ':00',
            'end_time' => $endTime,
            'timezone' => trim((string) ($_POST['timezone'] ?? 'Asia/Kolkata')),
            'duration_minutes' => $duration,
            'status' => $status,
            'meeting_password' => trim((string) ($_POST['meeting_password'] ?? '')),
            'waiting_room' => isset($_POST['waiting_room']) ? 1 : 0,
            'recording_enabled' => ($_POST['recording_setting'] ?? 'auto') !== 'off' ? 1 : 0,
            'ai_notes_enabled' => isset($_POST['ai_notes_enabled']) ? 1 : 0,
            'whatsapp_numbers' => $waNumbers,
            'whatsapp_channel_id' => $waChannel,
            'whatsapp_notify' => $waNotify,
            'participant_ids' => $_POST['participants'] ?? [],
        ]);

        Database::insert(
            'INSERT INTO notifications (organization_id, user_id, type, title, body, icon, color, action_url) VALUES (?,?,?,?,?,?,?,?)',
            [$orgId, (int) $user['id'], 'Meeting Invitation', 'Scheduled: ' . $title, $date . ' at ' . $startTime . ' (' . $duration . ' min)', 'calendar', '#5146E5', '/meetings/show?id=' . $code]
        );
        SystemLog::record($orgId, 'Meeting Created', $user['name'], 'Scheduled meeting ' . $code . ': ' . $title, 'Info');

        $created = Meeting::findByCode($code, $orgId);
        $waSummary = '';
        if ($status !== 'Draft' && $waNotify && ($waNumbers !== '' || $waChannel !== '') && $created) {
            $waRes = WhatsAppService::notifyMeetingScheduled($created, $waNumbers, $waChannel, $orgId);
            if ($waRes['sent'] > 0) {
                $waSummary = " · WhatsApp sent ({$waRes['sent']})";
            } elseif ($waRes['failed'] > 0) {
                $waSummary = ' · WhatsApp failed: ' . implode('; ', $waRes['errors']);
            }
        }

        if (is_json_request()) {
            json_response(['ok' => true, 'meeting' => $created, 'message' => 'Meeting scheduled!' . $waSummary]);
        }

        flash('success', ($status === 'Draft' ? 'Meeting saved as draft.' : 'Meeting scheduled successfully!') . $waSummary);
        redirect_to('/meetings');
    }

    public function sendWhatsapp(): void
    {
        AuthMiddleware::check();
        Csrf::verifyOrFail();
        $user = current_user();
        $orgId = (int) $user['organization_id'];
        $in = json_input();
        $code = trim((string) ($in['meeting_code'] ?? ''));
        $numbers = trim((string) ($in['numbers'] ?? ''));
        $channelId = trim((string) ($in['channel_id'] ?? ''));

        $meeting = Meeting::findByCode($code, $orgId);
        if (!$meeting) {
            json_response(['ok' => false, 'error' => 'Meeting not found'], 404);
        }
        if ($numbers === '' && $channelId === '') {
            json_response(['ok' => false, 'error' => 'Enter a WhatsApp number or Channel ID'], 422);
        }

        $res = WhatsAppService::notifyMeetingScheduled($meeting, $numbers, $channelId, $orgId, 'reminder');
        if ($res['sent'] > 0) {
            json_response(['ok' => true, 'message' => "Sent {$res['sent']} WhatsApp notification(s)!", 'details' => $res]);
        }
        json_response(['ok' => false, 'error' => implode('; ', $res['errors']) ?: 'WhatsApp send failed'], 400);
    }

    public function show(): void
    {
        AuthMiddleware::check();
        $user = current_user();
        $code = trim((string) ($_GET['id'] ?? ''));
        $meeting = $code !== '' ? Meeting::findByCode($code, (int) $user['organization_id']) : null;
        if (!$meeting) {
            $all = Meeting::forOrganization((int) $user['organization_id']);
            $meeting = $all[0] ?? null;
        }
        if (!$meeting) {
            flash('warning', 'No meetings found yet. Schedule one now!');
            redirect_to('/meetings/create');
        }
        $rec = Database::fetch(
            'SELECT * FROM recordings WHERE meeting_id = ? AND organization_id = ? ORDER BY id DESC LIMIT 1',
            [(int) $meeting['db_id'], (int) $user['organization_id']]
        );
        $hasRealRec = $rec && !empty($rec['file_path']) && is_file(base_path($rec['file_path']));

        View::render('meetings/show', [
            'pageTitle' => $meeting['title'],
            'breadcrumbs' => [
                ['label' => 'Workspace', 'url' => '/dashboard'],
                ['label' => 'Meetings', 'url' => '/meetings'],
                ['label' => $meeting['id']],
            ],
            'meeting' => $meeting,
            'recording' => $rec,
            'hasRealRecording' => $hasRealRec,
        ]);
    }

    public function instant(): void
    {
        AuthMiddleware::check();
        $user = current_user();
        $orgId = (int) $user['organization_id'];
        $code = 'MM-' . random_int(5000, 9999);
        $nowTime = date('H:i:s');
        $endTime = date('H:i:s', time() + 2700);

        Meeting::create([
            'organization_id' => $orgId,
            'meeting_code' => $code,
            'host_id' => (int) $user['id'],
            'title' => 'Instant Sync Room · ' . $code,
            'description' => 'Instant meeting started by ' . $user['name'],
            'department' => $user['department'] ?: 'General',
            'meeting_date' => date('Y-m-d'),
            'start_time' => $nowTime,
            'end_time' => $endTime,
            'timezone' => $user['timezone'] ?? 'Asia/Kolkata',
            'duration_minutes' => 45,
            'status' => 'In Progress',
            'waiting_room' => 1,
            'recording_enabled' => 1,
            'ai_notes_enabled' => 1,
        ]);

        SystemLog::record($orgId, 'Meeting Event', $user['name'], 'Started instant room ' . $code, 'Info');
        redirect_to('/meeting-room/prejoin?id=' . $code . '&instant=1');
    }

    public function update(): void
    {
        AuthMiddleware::check();
        Csrf::verifyOrFail();
        $user = current_user();
        $in = json_input();
        $code = trim((string) ($in['id'] ?? ''));
        $title = trim((string) ($in['title'] ?? ''));
        $duration = max(15, (int) ($in['duration'] ?? 45));

        if ($code === '' || $title === '') {
            json_response(['ok' => false, 'error' => 'Invalid meeting data'], 422);
        }
        Meeting::updateByCode($code, (int) $user['organization_id'], $title, $duration);
        json_response(['ok' => true, 'message' => 'Meeting updated']);
    }

    public function cancel(): void
    {
        AuthMiddleware::check();
        Csrf::verifyOrFail();
        $user = current_user();
        $orgId = (int) $user['organization_id'];
        $in = json_input();
        $code = trim((string) ($in['id'] ?? ''));
        $meeting = Meeting::findByCode($code, $orgId);
        Meeting::updateStatusByCode($code, $orgId, 'Cancelled');
        if ($meeting && !empty($meeting['whatsapp_notify']) && (!empty($meeting['whatsapp_numbers']) || !empty($meeting['whatsapp_channel_id']))) {
            WhatsAppService::notifyMeetingScheduled($meeting, (string) ($meeting['whatsapp_numbers'] ?? ''), $meeting['whatsapp_channel_id'] ?? null, $orgId, 'cancelled');
        }
        json_response(['ok' => true, 'message' => 'Meeting cancelled']);
    }

    public function delete(): void
    {
        AuthMiddleware::check();
        AuthMiddleware::requireRole(['Organization Owner', 'Organization Admin', 'Manager', 'Super Admin']);
        Csrf::verifyOrFail();
        $user = current_user();
        $in = json_input();
        $code = trim((string) ($in['id'] ?? ''));
        Meeting::deleteByCode($code, (int) $user['organization_id']);
        json_response(['ok' => true, 'message' => 'Meeting deleted']);
    }

    public function reschedule(): void
    {
        AuthMiddleware::check();
        Csrf::verifyOrFail();
        $user = current_user();
        $in = json_input();
        $code = trim((string) ($in['id'] ?? ''));
        $date = trim((string) ($in['date'] ?? ''));
        $time = isset($in['time']) ? trim((string) $in['time']) : null;
        if ($code === '' || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
            json_response(['ok' => false, 'error' => 'Invalid date or meeting ID'], 422);
        }
        Meeting::rescheduleByCode($code, (int) $user['organization_id'], $date, $time);
        $updated = Meeting::findByCode($code, (int) $user['organization_id']);
        if ($updated && !empty($updated['whatsapp_notify']) && (!empty($updated['whatsapp_numbers']) || !empty($updated['whatsapp_channel_id']))) {
            WhatsAppService::notifyMeetingScheduled($updated, (string) ($updated['whatsapp_numbers'] ?? ''), $updated['whatsapp_channel_id'] ?? null, (int) $user['organization_id'], 'rescheduled');
        }
        json_response(['ok' => true, 'meeting' => $updated, 'message' => "Rescheduled {$code} to {$date}" . ($time ? " at {$time}" : '')]);
    }
}
