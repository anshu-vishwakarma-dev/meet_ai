<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Helpers\Database;
use App\Helpers\View;
use App\Middleware\AuthMiddleware;
use App\Models\Meeting;
use App\Models\Task;

class DashboardController
{
    public function index(): void
    {
        AuthMiddleware::check();
        $user = current_user();
        $orgId = (int) $user['organization_id'];

        $meetings = Meeting::forOrganization($orgId);
        $upcoming = array_values(array_filter($meetings, fn($m) => in_array($m['status'], ['Upcoming', 'In Progress'], true)));
        $recent = array_values(array_filter($meetings, fn($m) => $m['status'] === 'Completed'));
        $tasks = Task::forOrganization($orgId);

        $totalMinutesRow = Database::fetch('SELECT COALESCE(SUM(duration_minutes), 0) AS mins FROM meetings WHERE organization_id = ?', [$orgId]);
        $aiCountRow = Database::fetch('SELECT COUNT(*) AS cnt FROM ai_summaries WHERE organization_id = ?', [$orgId]);

        $summaries = Database::fetchAll(
            'SELECT s.decisions_json, m.meeting_code, m.title FROM ai_summaries s JOIN meetings m ON m.id = s.meeting_id WHERE s.organization_id = ? ORDER BY s.id DESC LIMIT 3',
            [$orgId]
        );
        $decisions = [];
        foreach ($summaries as $s) {
            $arr = json_decode((string) ($s['decisions_json'] ?? '[]'), true) ?: [];
            foreach (array_slice($arr, 0, 2) as $d) {
                $decisions[] = $d;
            }
        }

        $logs = Database::fetchAll('SELECT * FROM system_logs WHERE organization_id = ? ORDER BY id DESC LIMIT 6', [$orgId]);

        // Weekly cadence by day of week (Mon..Sun)
        $weeklyMeetings = [0, 0, 0, 0, 0, 0, 0];
        $weeklySummaries = [0, 0, 0, 0, 0, 0, 0];
        foreach ($meetings as $m) {
            $dow = (int) date('N', strtotime($m['date'])) - 1; // 0=Mon..6=Sun
            if ($dow >= 0 && $dow < 7) {
                $weeklyMeetings[$dow]++;
                if ($m['ai_summary_status'] === 'Ready') {
                    $weeklySummaries[$dow]++;
                }
            }
        }

        View::render('dashboard/index', [
            'pageTitle' => 'Dashboard',
            'breadcrumbs' => [['label' => 'Workspace', 'url' => '/dashboard'], ['label' => 'Dashboard']],
            'stats' => [
                'total_meetings' => count($meetings),
                'meeting_hours' => round(((int) ($totalMinutesRow['mins'] ?? 0)) / 60, 1),
                'ai_summaries' => (int) ($aiCountRow['cnt'] ?? 0),
                'pending_tasks' => count(array_filter($tasks, fn($t) => $t['status'] !== 'Completed')),
            ],
            'upcomingMeetings' => $upcoming,
            'recentMeetings' => $recent,
            'decisions' => $decisions,
            'activities' => $logs,
            'tasks' => $tasks,
            'weeklyMeetings' => $weeklyMeetings,
            'weeklySummaries' => $weeklySummaries,
        ]);
    }
}
