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
use App\Models\Task;
use App\Models\Transcript;
use App\Models\User;
use App\Services\GeminiService;
use App\Services\WhatsAppService;

class IntelligenceController
{
    public function aiNotes(): void
    {
        AuthMiddleware::check();
        $user = current_user();
        $orgId = (int) $user['organization_id'];

        $meetings = Meeting::forOrganization($orgId);
        $selectedCode = trim((string) ($_GET['id'] ?? ''));

        $summaries = Database::fetchAll(
            'SELECT s.*, m.meeting_code, m.title, m.meeting_date, m.start_time, m.duration_minutes, u.name AS host_name
             FROM ai_summaries s
             JOIN meetings m ON m.id = s.meeting_id
             JOIN users u ON u.id = m.host_id
             WHERE s.organization_id = ?
             ORDER BY m.meeting_date DESC',
            [$orgId]
        );

        $selectedSummary = null;
        foreach ($summaries as $s) {
            if ($selectedCode === '' || $s['meeting_code'] === $selectedCode) {
                $selectedSummary = $s;
                break;
            }
        }

        // If user selected a meeting that doesn't have an AI summary yet, show meeting info + Generate button
        $targetMeeting = $selectedCode !== '' ? Meeting::findByCode($selectedCode, $orgId) : ($meetings[0] ?? null);
        if (!$selectedSummary && $targetMeeting) {
            $selectedSummary = [
                'meeting_id' => $targetMeeting['db_id'],
                'meeting_code' => $targetMeeting['id'],
                'title' => $targetMeeting['title'],
                'meeting_date' => $targetMeeting['date'],
                'start_time' => $targetMeeting['time'],
                'duration_minutes' => $targetMeeting['duration_minutes'],
                'host_name' => $targetMeeting['host'],
                'sentiment' => 'Pending Generation',
                'executive_summary' => 'No AI summary has been generated for this meeting yet. Click "Generate AI Summary" to synthesize notes from the meeting transcript.',
                'discussion_points_json' => '[]',
                'decisions_json' => '[]',
                'follow_ups_json' => '[]',
                'questions_json' => '[]',
                'suggested_actions_json' => '[]',
                'is_empty' => true,
            ];
        }

        $transcript = $selectedSummary ? Transcript::forMeeting((int) $selectedSummary['meeting_id'], $orgId) : [];
        $participants = $selectedSummary ? Database::fetchAll(
            'SELECT COALESCE(u.name, mp.guest_name, "Guest") AS name FROM meeting_participants mp LEFT JOIN users u ON u.id = mp.user_id WHERE mp.meeting_id = ?',
            [(int) $selectedSummary['meeting_id']]
        ) : [];

        View::render('ai-notes/index', [
            'pageTitle' => 'AI Meeting Notes',
            'breadcrumbs' => [['label' => 'AI Intelligence', 'url' => '/ai-notes'], ['label' => 'AI Meeting Notes']],
            'meetings' => $meetings,
            'note' => $selectedSummary,
            'selectedMeeting' => $targetMeeting,
            'participants' => array_column($participants, 'name'),
            'transcript' => $transcript,
            'team' => User::allByOrg($orgId, 'name ASC'),
        ]);
    }

    public function updateSummary(): void
    {
        AuthMiddleware::check();
        Csrf::verifyOrFail();
        $user = current_user();
        $in = json_input();
        $meetingId = (int) ($in['meeting_id'] ?? 0);
        $text = trim((string) ($in['summary'] ?? ''));

        if ($meetingId <= 0 || $text === '') {
            json_response(['ok' => false, 'error' => 'Summary text cannot be empty.'], 422);
        }
        AiSummary::updateSummaryText($meetingId, (int) $user['organization_id'], $text);
        json_response(['ok' => true, 'message' => 'Summary saved to MySQL']);
    }

    public function generateSummary(): void
    {
        AuthMiddleware::check();
        Csrf::verifyOrFail();
        $user = current_user();
        $orgId = (int) $user['organization_id'];
        $in = json_input();
        $code = trim((string) ($in['meeting_code'] ?? ''));
        $meeting = Meeting::findByCode($code, $orgId);
        if (!$meeting) {
            json_response(['ok' => false, 'error' => 'Meeting not found'], 404);
        }

        $transcriptRows = Transcript::forMeeting((int) $meeting['db_id'], $orgId);
        $ai = GeminiService::summarizeMeeting($meeting, $transcriptRows);

        $existing = AiSummary::forMeeting((int) $meeting['db_id'], $orgId);
        if ($existing) {
            Database::execute(
                'UPDATE ai_summaries SET sentiment = ?, executive_summary = ?, discussion_points_json = ?, decisions_json = ?, follow_ups_json = ?, questions_json = ?, suggested_actions_json = ? WHERE meeting_id = ? AND organization_id = ?',
                [
                    $ai['sentiment'],
                    $ai['executive_summary'],
                    json_encode($ai['discussion_points']),
                    json_encode($ai['decisions']),
                    json_encode($ai['follow_ups']),
                    json_encode($ai['questions']),
                    json_encode($ai['suggested_actions']),
                    (int) $meeting['db_id'],
                    $orgId,
                ]
            );
        } else {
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
                    1850,
                ]
            );
        }
        Database::execute('UPDATE meetings SET ai_summary_status = "Ready" WHERE id = ? AND organization_id = ?', [(int) $meeting['db_id'], $orgId]);
        SystemLog::record($orgId, 'AI Summary Generated', $user['name'], 'Generated AI summary for ' . $code, 'Success');

        json_response(['ok' => true, 'message' => 'AI Summary generated and saved!']);
    }

    public function sendSummaryWhatsapp(): void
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
        $summary = AiSummary::forMeeting((int) $meeting['db_id'], $orgId);
        if (!$summary) {
            json_response(['ok' => false, 'error' => 'Generate AI Summary first before sending.'], 422);
        }
        if ($numbers === '' && $channelId === '') {
            json_response(['ok' => false, 'error' => 'Enter a WhatsApp number or Channel ID'], 422);
        }

        $res = WhatsAppService::notifyMeetingSummary($meeting, $summary, $numbers, $channelId, $orgId);
        if ($res['sent'] > 0) {
            json_response(['ok' => true, 'message' => "AI Summary sent via WhatsApp ({$res['sent']} delivered)!"]);
        }
        json_response(['ok' => false, 'error' => implode('; ', $res['errors']) ?: 'WhatsApp delivery failed'], 422);
    }

    public function approveAction(): void
    {
        AuthMiddleware::check();
        Csrf::verifyOrFail();
        $user = current_user();
        $orgId = (int) $user['organization_id'];
        $in = json_input();

        $title = trim((string) ($in['title'] ?? ''));
        $assigneeName = trim((string) ($in['assignee'] ?? ''));
        $priority = in_array($in['priority'] ?? '', ['Low', 'Medium', 'High'], true) ? $in['priority'] : 'Medium';
        $meetingId = !empty($in['meeting_id']) ? (int) $in['meeting_id'] : null;

        if ($title === '') {
            json_response(['ok' => false, 'error' => 'Task title required'], 422);
        }

        $assigneeRow = Database::fetch('SELECT id FROM users WHERE organization_id = ? AND name = ? LIMIT 1', [$orgId, $assigneeName]);
        $assigneeId = $assigneeRow ? (int) $assigneeRow['id'] : (int) $user['id'];

        Task::create([
            'organization_id' => $orgId,
            'meeting_id' => $meetingId,
            'title' => $title,
            'description' => 'Approved from AI Meeting Notes',
            'assigned_to' => $assigneeId,
            'priority' => $priority,
            'due_date' => date('Y-m-d', strtotime('+5 days')),
            'status' => 'To Do',
            'created_by_label' => 'MeetMind AI (Approved by ' . $user['name'] . ')',
            'is_ai_approved' => 1,
        ]);

        json_response(['ok' => true, 'message' => 'Action item approved and created in Tasks!']);
    }

    public function transcripts(): void
    {
        AuthMiddleware::check();
        $user = current_user();
        $orgId = (int) $user['organization_id'];

        $meetings = Meeting::forOrganization($orgId);
        $selectedCode = trim((string) ($_GET['id'] ?? ''));
        $selectedMeeting = $selectedCode !== '' ? Meeting::findByCode($selectedCode, $orgId) : null;
        if (!$selectedMeeting) {
            foreach ($meetings as $m) {
                $rows = Transcript::forMeeting($m['db_id'], $orgId);
                if (!empty($rows)) {
                    $selectedMeeting = $m;
                    break;
                }
            }
        }
        if (!$selectedMeeting && !empty($meetings)) {
            $selectedMeeting = $meetings[0];
        }

        $entries = $selectedMeeting ? Transcript::forMeeting((int) $selectedMeeting['db_id'], $orgId) : [];
        $recording = $selectedMeeting
            ? Database::fetch('SELECT * FROM recordings WHERE meeting_id = ? AND organization_id = ? ORDER BY id DESC LIMIT 1', [(int) $selectedMeeting['db_id'], $orgId])
            : null;
        $hasRealRecording = $recording && !empty($recording['file_path']) && is_file(base_path($recording['file_path']));

        View::render('transcripts/index', [
            'pageTitle' => 'Transcripts',
            'breadcrumbs' => [['label' => 'AI Intelligence', 'url' => '/ai-notes'], ['label' => 'Transcripts']],
            'meetings' => $meetings,
            'selectedMeeting' => $selectedMeeting,
            'entries' => $entries,
            'recording' => $recording,
            'hasRealRecording' => $hasRealRecording,
        ]);
    }

    public function updateTranscript(): void
    {
        AuthMiddleware::check();
        Csrf::verifyOrFail();
        $user = current_user();
        $in = json_input();
        $id = (int) ($in['id'] ?? 0);
        $text = trim((string) ($in['text'] ?? ''));
        if ($id <= 0 || $text === '') {
            json_response(['ok' => false, 'error' => 'Invalid transcript entry'], 422);
        }
        Transcript::updateText($id, (int) $user['organization_id'], $text);
        json_response(['ok' => true, 'message' => 'Transcript line saved']);
    }

    public function toggleTranscriptImportant(): void
    {
        AuthMiddleware::check();
        Csrf::verifyOrFail();
        $user = current_user();
        $in = json_input();
        $id = (int) ($in['id'] ?? 0);
        Transcript::toggleImportant($id, (int) $user['organization_id']);
        json_response(['ok' => true]);
    }

    public function tasks(): void
    {
        AuthMiddleware::check();
        $user = current_user();
        $orgId = (int) $user['organization_id'];
        $tasks = Task::forOrganization($orgId);

        View::render('tasks/index', [
            'pageTitle' => 'Action Items & Tasks',
            'breadcrumbs' => [['label' => 'AI Intelligence', 'url' => '/ai-notes'], ['label' => 'Action Items']],
            'tasks' => $tasks,
            'team' => User::allByOrg($orgId, 'name ASC'),
            'meetings' => Meeting::forOrganization($orgId),
        ]);
    }

    public function storeTask(): void
    {
        AuthMiddleware::check();
        Csrf::verifyOrFail();
        $user = current_user();
        $orgId = (int) $user['organization_id'];
        $title = trim((string) ($_POST['title'] ?? ''));
        if ($title === '') {
            flash('danger', 'Task title is required.');
            redirect_to('/tasks');
        }
        $assigneeId = !empty($_POST['assigned_to']) ? (int) $_POST['assigned_to'] : (int) $user['id'];
        $meetingId = !empty($_POST['meeting_id']) ? (int) $_POST['meeting_id'] : null;

        Task::create([
            'organization_id' => $orgId,
            'meeting_id' => $meetingId,
            'title' => $title,
            'description' => trim((string) ($_POST['description'] ?? '')),
            'assigned_to' => $assigneeId,
            'priority' => $_POST['priority'] ?? 'Medium',
            'due_date' => $_POST['due_date'] ?: date('Y-m-d', strtotime('+7 days')),
            'status' => 'To Do',
            'created_by_label' => $user['name'],
        ]);

        Database::insert(
            'INSERT INTO notifications (organization_id, user_id, type, title, body, icon, color, action_url) VALUES (?,?,?,?,?,?,?,?)',
            [$orgId, $assigneeId, 'Task Assigned', 'Assigned task: ' . $title, 'Assigned by ' . $user['name'], 'check-square', '#5146E5', '/tasks']
        );
        SystemLog::record($orgId, 'Task Assigned', $user['name'], 'Created task: ' . $title, 'Info');
        flash('success', 'Task created!');
        redirect_to('/tasks');
    }

    public function updateTaskStatus(): void
    {
        AuthMiddleware::check();
        Csrf::verifyOrFail();
        $user = current_user();
        $in = json_input();
        $id = (int) ($in['id'] ?? 0);
        $status = (string) ($in['status'] ?? '');
        if (!in_array($status, ['To Do', 'In Progress', 'Review', 'Completed'], true)) {
            json_response(['ok' => false, 'error' => 'Invalid status'], 422);
        }
        Task::updateStatus($id, (int) $user['organization_id'], $status);
        json_response(['ok' => true, 'message' => 'Task status updated']);
    }

    public function getTaskComments(): void
    {
        AuthMiddleware::check();
        $user = current_user();
        $taskId = (int) ($_GET['task_id'] ?? 0);
        $comments = Database::fetchAll(
            'SELECT tc.*, u.name AS author_name FROM task_comments tc JOIN users u ON u.id = tc.user_id JOIN tasks t ON t.id = tc.task_id WHERE tc.task_id = ? AND t.organization_id = ? ORDER BY tc.id ASC',
            [$taskId, (int) $user['organization_id']]
        );
        json_response(['ok' => true, 'comments' => $comments]);
    }

    public function addTaskComment(): void
    {
        AuthMiddleware::check();
        Csrf::verifyOrFail();
        $user = current_user();
        $in = json_input();
        $taskId = (int) ($in['task_id'] ?? 0);
        $text = trim((string) ($in['comment'] ?? ''));
        if ($taskId <= 0 || $text === '') {
            json_response(['ok' => false, 'error' => 'Comment cannot be empty'], 422);
        }
        Task::addComment($taskId, (int) $user['id'], $text);
        json_response(['ok' => true, 'author' => $user['name'], 'comment' => $text]);
    }

    public function library(): void
    {
        AuthMiddleware::check();
        $user = current_user();
        $orgId = (int) $user['organization_id'];

        $items = Database::fetchAll(
            'SELECT m.*, u.name AS host_name,
                    (SELECT COUNT(*) FROM ai_summaries s WHERE s.meeting_id = m.id) AS has_summary,
                    (SELECT COUNT(*) FROM transcripts tr WHERE tr.meeting_id = m.id) AS transcript_count,
                    (SELECT COUNT(*) FROM meeting_participants mp WHERE mp.meeting_id = m.id) AS participant_count
             FROM meetings m
             JOIN users u ON u.id = m.host_id
             WHERE m.organization_id = ?
             ORDER BY m.meeting_date DESC',
            [$orgId]
        );

        View::render('library/index', [
            'pageTitle' => 'Meeting Library',
            'breadcrumbs' => [['label' => 'AI Intelligence', 'url' => '/ai-notes'], ['label' => 'Meeting Library']],
            'items' => $items,
        ]);
    }

    public function aiSearch(): void
    {
        AuthMiddleware::check();
        Csrf::verifyOrFail();
        $user = current_user();
        $in = json_input();
        $query = trim((string) ($in['query'] ?? ''));
        if ($query === '') {
            json_response(['ok' => false, 'error' => 'Enter a question for MeetMind AI'], 422);
        }
        $answer = GeminiService::searchAuthorizedMeetings((int) $user['organization_id'], $query);
        json_response(['ok' => true, 'answer' => $answer]);
    }

    public function archiveMeeting(): void
    {
        AuthMiddleware::check();
        Csrf::verifyOrFail();
        $user = current_user();
        $in = json_input();
        $code = trim((string) ($in['meeting_code'] ?? ''));
        Meeting::archiveToggleByCode($code, (int) $user['organization_id']);
        json_response(['ok' => true, 'message' => 'Updated archive status']);
    }
}
