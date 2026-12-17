<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Helpers\Csrf;
use App\Helpers\Database;
use App\Helpers\View;
use App\Middleware\AuthMiddleware;
use App\Models\Meeting;
use App\Models\Notification;
use App\Models\SubscriptionPlan;
use App\Models\SystemLog;
use App\Models\Task;
use App\Models\User;
use App\Services\WhatsAppService;

class WorkspaceController
{
    public function calendar(): void
    {
        AuthMiddleware::check();
        $user = current_user();
        $orgId = (int) $user['organization_id'];
        View::render('calendar/index', [
            'pageTitle' => 'Calendar',
            'breadcrumbs' => [['label' => 'Workspace', 'url' => '/dashboard'], ['label' => 'Calendar']],
            'meetings' => Meeting::forOrganization($orgId),
            'team' => User::allByOrg($orgId, 'name ASC'),
        ]);
    }

    public function team(): void
    {
        AuthMiddleware::requireRole(['Organization Owner', 'Organization Admin', 'Manager', 'Super Admin']);
        $user = current_user();
        View::render('team/index', [
            'pageTitle' => 'Team Members',
            'breadcrumbs' => [['label' => 'Workspace', 'url' => '/dashboard'], ['label' => 'Team Members']],
            'members' => User::allByOrg((int) $user['organization_id'], 'id ASC'),
        ]);
    }

    public function inviteMember(): void
    {
        AuthMiddleware::requireRole(['Organization Owner', 'Organization Admin', 'Manager', 'Super Admin']);
        Csrf::verifyOrFail();
        $user = current_user();
        $orgId = (int) $user['organization_id'];

        $name = trim((string) ($_POST['name'] ?? ''));
        $email = trim((string) ($_POST['email'] ?? ''));
        $role = in_array($_POST['role'] ?? '', ['Organization Admin', 'Manager', 'Member'], true) ? $_POST['role'] : 'Member';
        $dept = trim((string) ($_POST['department'] ?? 'General'));

        if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            flash('danger', 'Please provide a valid name and email.');
            redirect_to('/team');
        }
        if (User::findByEmail($email)) {
            flash('warning', 'That email already belongs to an existing user.');
            redirect_to('/team');
        }

        $token = bin2hex(random_bytes(16));
        Database::insert(
            'INSERT INTO organization_invitations (organization_id, email, role, department, token, invited_by, expires_at) VALUES (?,?,?,?,?,?,?)',
            [$orgId, $email, $role, $dept, $token, (int) $user['id'], date('Y-m-d H:i:s', time() + 604800)]
        );
        User::create([
            'organization_id' => $orgId,
            'name' => $name,
            'email' => $email,
            'password' => bin2hex(random_bytes(8)),
            'role' => $role,
            'department' => $dept,
            'status' => 'Invited',
        ]);
        SystemLog::record($orgId, 'Member Invited', $user['name'], "Invited {$email} as {$role}", 'Info');
        flash('success', "Invited {$name}! Invite link token: {$token}");
        redirect_to('/team');
    }

    public function updateMemberRole(): void
    {
        AuthMiddleware::requireRole(['Organization Owner', 'Organization Admin', 'Super Admin']);
        Csrf::verifyOrFail();
        $user = current_user();
        $in = json_input();
        $id = (int) ($in['id'] ?? 0);
        $role = (string) ($in['role'] ?? 'Member');
        if (!in_array($role, ['Organization Admin', 'Manager', 'Member'], true)) {
            json_response(['ok' => false, 'error' => 'Invalid role'], 422);
        }
        User::updateRole($id, (int) $user['organization_id'], $role);
        json_response(['ok' => true]);
    }

    public function toggleMemberPermission(): void
    {
        AuthMiddleware::requireRole(['Organization Owner', 'Organization Admin', 'Super Admin']);
        Csrf::verifyOrFail();
        $user = current_user();
        $in = json_input();
        $id = (int) ($in['id'] ?? 0);
        $field = ($in['field'] ?? '') === 'can_record' ? 'can_record' : 'can_ai';
        Database::execute("UPDATE users SET {$field} = 1 - {$field} WHERE id = ? AND organization_id = ?", [$id, (int) $user['organization_id']]);
        json_response(['ok' => true]);
    }

    public function updateMemberStatus(): void
    {
        AuthMiddleware::requireRole(['Organization Owner', 'Organization Admin', 'Super Admin']);
        Csrf::verifyOrFail();
        $user = current_user();
        $in = json_input();
        $id = (int) ($in['id'] ?? 0);
        $status = ($in['status'] ?? '') === 'Inactive' ? 'Inactive' : 'Active';
        User::updateStatus($id, (int) $user['organization_id'], $status);
        json_response(['ok' => true]);
    }

    public function deleteMember(): void
    {
        AuthMiddleware::requireRole(['Organization Owner', 'Organization Admin', 'Super Admin']);
        Csrf::verifyOrFail();
        $user = current_user();
        $in = json_input();
        $id = (int) ($in['id'] ?? 0);
        if ($id === (int) $user['id']) {
            json_response(['ok' => false, 'error' => 'Cannot delete yourself'], 422);
        }
        User::delete($id, (int) $user['organization_id']);
        json_response(['ok' => true]);
    }

    public function reports(): void
    {
        AuthMiddleware::requireRole(['Organization Owner', 'Organization Admin', 'Manager', 'Super Admin']);
        $user = current_user();
        $orgId = (int) $user['organization_id'];

        $meetings = Meeting::forOrganization($orgId);
        $tasks = Task::forOrganization($orgId);
        $team = User::allByOrg($orgId, 'name ASC');

        $totalMins = array_sum(array_map(fn($m) => (int) $m['duration_minutes'], $meetings));
        $avgDur = count($meetings) > 0 ? round($totalMins / count($meetings)) : 0;
        $totalParticipants = array_sum(array_map(fn($m) => (int) $m['participant_count'], $meetings));
        $completedTasks = count(array_filter($tasks, fn($t) => $t['status'] === 'Completed'));
        $pendingTasks = count($tasks) - $completedTasks;

        $deptCounts = [];
        foreach ($meetings as $m) {
            $d = $m['department'] ?: 'General';
            $deptCounts[$d] = ($deptCounts[$d] ?? 0) + 1;
        }
        $taskStatusCounts = ['Completed' => 0, 'In Progress' => 0, 'Review' => 0, 'To Do' => 0];
        foreach ($tasks as $t) {
            if (isset($taskStatusCounts[$t['status']])) {
                $taskStatusCounts[$t['status']]++;
            }
        }
        $aiSummariesCount = (int) (Database::fetch('SELECT COUNT(*) AS cnt FROM ai_summaries WHERE organization_id = ?', [$orgId])['cnt'] ?? 0);
        $transcriptCount = (int) (Database::fetch('SELECT COUNT(*) AS cnt FROM transcripts WHERE organization_id = ?', [$orgId])['cnt'] ?? 0);

        View::render('reports/index', [
            'pageTitle' => 'Reports & Analytics',
            'breadcrumbs' => [['label' => 'Management', 'url' => '/reports'], ['label' => 'Reports & Analytics']],
            'team' => $team,
            'kpis' => [
                'total_meetings' => count($meetings),
                'total_hours' => round($totalMins / 60, 1),
                'avg_duration' => $avgDur,
                'total_participants' => $totalParticipants,
                'completed_tasks' => $completedTasks,
                'pending_tasks' => $pendingTasks,
            ],
            'charts' => [
                'dept_labels' => array_keys($deptCounts) ?: ['General'],
                'dept_values' => array_values($deptCounts) ?: [0],
                'task_values' => array_values($taskStatusCounts),
                'ai_values' => [$aiSummariesCount, $transcriptCount, count($tasks)],
            ],
        ]);
    }

    public function subscription(): void
    {
        AuthMiddleware::requireRole(['Organization Owner', 'Organization Admin', 'Super Admin']);
        $user = current_user();
        $orgId = (int) $user['organization_id'];

        $seatCount = User::countByOrg($orgId);
        $invoices = Database::fetchAll('SELECT * FROM payments WHERE organization_id = ? ORDER BY paid_at DESC', [$orgId]);

        View::render('subscription/index', [
            'pageTitle' => 'Subscription & Billing',
            'breadcrumbs' => [['label' => 'Management', 'url' => '/reports'], ['label' => 'Subscription']],
            'plans' => SubscriptionPlan::allActive(),
            'invoices' => $invoices,
            'seatCount' => $seatCount,
        ]);
    }

    public function changePlan(): void
    {
        AuthMiddleware::requireRole(['Organization Owner', 'Organization Admin', 'Super Admin']);
        Csrf::verifyOrFail();
        $user = current_user();
        $planId = (int) ($_POST['plan_id'] ?? 0);
        $plan = SubscriptionPlan::find($planId);
        if ($plan) {
            Database::execute('UPDATE organizations SET plan_id = ? WHERE id = ?', [$planId, (int) $user['organization_id']]);
            Database::insert(
                'INSERT INTO payments (organization_id, invoice_number, plan_name, amount, payment_method, status, paid_at) VALUES (?,?,?,?,?,?,?)',
                [(int) $user['organization_id'], 'INV-' . date('Y') . '-' . random_int(1000, 9999), $plan['name'], $plan['price_monthly'], 'Card •••• 4242', 'Paid', date('Y-m-d')]
            );
            flash('success', 'Switched organization to ' . $plan['name'] . ' plan!');
        }
        redirect_to('/subscription');
    }

    public function notifications(): void
    {
        AuthMiddleware::check();
        $user = current_user();
        View::render('notifications/index', [
            'pageTitle' => 'Notifications',
            'breadcrumbs' => [['label' => 'Management', 'url' => '/notifications'], ['label' => 'Notifications']],
            'notifications' => Notification::forUser((int) $user['id'], (int) $user['organization_id']),
        ]);
    }

    public function markAllNotificationsRead(): void
    {
        AuthMiddleware::check();
        Csrf::verifyOrFail();
        $user = current_user();
        Notification::markAllRead((int) $user['id'], (int) $user['organization_id']);
        json_response(['ok' => true]);
    }

    public function settings(): void
    {
        AuthMiddleware::check();
        $user = current_user();
        $prefs = Database::fetch('SELECT * FROM user_preferences WHERE user_id = ? LIMIT 1', [(int) $user['id']]);
        if (!$prefs) {
            Database::execute('INSERT IGNORE INTO user_preferences (user_id) VALUES (?)', [(int) $user['id']]);
            $prefs = Database::fetch('SELECT * FROM user_preferences WHERE user_id = ? LIMIT 1', [(int) $user['id']]) ?: [];
        }
        $wapzappCfg = WhatsAppService::getConfig();
        $whatsappLogs = Database::fetchAll('SELECT * FROM whatsapp_logs WHERE organization_id = ? ORDER BY id DESC LIMIT 15', [(int) $user['organization_id']]);

        View::render('settings/index', [
            'pageTitle' => 'Settings',
            'breadcrumbs' => [['label' => 'Management', 'url' => '/settings'], ['label' => 'Settings']],
            'tab' => $_GET['tab'] ?? 'profile',
            'prefs' => $prefs,
            'wapzapp' => $wapzappCfg,
            'whatsappLogs' => $whatsappLogs,
        ]);
    }

    public function saveWapzapp(): void
    {
        AuthMiddleware::check();
        Csrf::verifyOrFail();
        $pairs = [
            'wapzapp_base_url' => rtrim(trim((string) ($_POST['wapzapp_base_url'] ?? 'https://wapzapp.itways.in/api')), '/'),
            'wapzapp_api_key' => trim((string) ($_POST['wapzapp_api_key'] ?? '')),
            'wapzapp_session_token' => trim((string) ($_POST['wapzapp_session_token'] ?? '')),
            'wapzapp_username' => trim((string) ($_POST['wapzapp_username'] ?? '')),
            'wapzapp_channel_id' => trim((string) ($_POST['wapzapp_channel_id'] ?? '')),
            'wapzapp_enabled' => isset($_POST['wapzapp_enabled']) ? '1' : '0',
        ];
        foreach ($pairs as $k => $v) {
            Database::execute(
                'INSERT INTO global_settings (setting_key, setting_value) VALUES (?,?) ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)',
                [$k, $v]
            );
        }
        flash('success', 'Wapzapp WhatsApp settings saved!');
        redirect_to('/settings?tab=whatsapp');
    }

    public function testWapzapp(): void
    {
        AuthMiddleware::check();
        Csrf::verifyOrFail();
        $user = current_user();
        $orgId = (int) $user['organization_id'];
        $in = json_input();
        $phone = trim((string) ($in['phone'] ?? ''));
        $channelId = trim((string) ($in['channel_id'] ?? ''));
        $msg = trim((string) ($in['message'] ?? 'Hello from MeetMind AI! Your Wapzapp WhatsApp notifications are connected.'));

        if ($channelId !== '') {
            $res = WhatsAppService::sendChannel($channelId, $msg, $orgId, null);
        } elseif ($phone !== '') {
            $res = WhatsAppService::sendDirect($phone, $msg, $orgId, null);
        } else {
            json_response(['ok' => false, 'error' => 'Enter a WhatsApp phone number or Channel ID to test'], 422);
        }

        if ($res['ok']) {
            json_response(['ok' => true, 'message' => 'Test WhatsApp message sent successfully!']);
        }
        json_response(['ok' => false, 'error' => 'Wapzapp response: ' . ($res['error'] ?: 'Failed')], 400);
    }

    public function saveProfile(): void
    {
        AuthMiddleware::check();
        Csrf::verifyOrFail();
        $user = current_user();
        User::updateProfile((int) $user['id'], [
            'name' => trim((string) ($_POST['name'] ?? $user['name'])),
            'phone' => trim((string) ($_POST['phone'] ?? '')),
            'timezone' => trim((string) ($_POST['timezone'] ?? 'Asia/Kolkata')),
        ]);
        flash('success', 'Profile updated in MySQL!');
        redirect_to('/settings?tab=profile');
    }

    public function savePassword(): void
    {
        AuthMiddleware::check();
        Csrf::verifyOrFail();
        $user = current_user();
        $curr = (string) ($_POST['current_password'] ?? '');
        $new = (string) ($_POST['new_password'] ?? '');
        $confirm = (string) ($_POST['confirm_password'] ?? '');

        if (!password_verify($curr, $user['password_hash'])) {
            flash('danger', 'Current password is incorrect.');
            redirect_to('/settings?tab=account');
        }
        if (strlen($new) < 8 || $new !== $confirm) {
            flash('danger', 'New password must be at least 8 characters and match confirmation.');
            redirect_to('/settings?tab=account');
        }
        Database::execute('UPDATE users SET password_hash = ? WHERE id = ?', [password_hash($new, PASSWORD_DEFAULT), (int) $user['id']]);
        flash('success', 'Password updated!');
        redirect_to('/settings?tab=account');
    }

    public function savePreferences(): void
    {
        AuthMiddleware::check();
        Csrf::verifyOrFail();
        $user = current_user();
        $uid = (int) $user['id'];
        Database::execute('INSERT IGNORE INTO user_preferences (user_id) VALUES (?)', [$uid]);

        $section = $_POST['section'] ?? 'meeting';
        if ($section === 'meeting') {
            Database::execute(
                'UPDATE user_preferences SET default_mic = ?, default_camera = ?, default_duration = ?, waiting_room_default = ?, auto_record_default = ? WHERE user_id = ?',
                [
                    $_POST['default_mic'] ?? 'Default Built-in Array',
                    $_POST['default_camera'] ?? 'Integrated HD Webcam',
                    (int) ($_POST['default_duration'] ?? 45),
                    isset($_POST['waiting_room_default']) ? 1 : 0,
                    isset($_POST['auto_record_default']) ? 1 : 0,
                    $uid,
                ]
            );
        } elseif ($section === 'ai') {
            Database::execute(
                'UPDATE user_preferences SET ai_notes_enabled = ?, summary_language = ?, diarization_mode = ? WHERE user_id = ?',
                [
                    isset($_POST['ai_notes_enabled']) ? 1 : 0,
                    $_POST['summary_language'] ?? 'English (US)',
                    $_POST['diarization_mode'] ?? 'High Precision Speaker Labels',
                    $uid,
                ]
            );
        } elseif ($section === 'notifications') {
            Database::execute(
                'UPDATE user_preferences SET email_notifications = ?, inapp_notifications = ?, meeting_reminders = ?, task_notifications = ? WHERE user_id = ?',
                [
                    isset($_POST['email_notifications']) ? 1 : 0,
                    isset($_POST['inapp_notifications']) ? 1 : 0,
                    isset($_POST['meeting_reminders']) ? 1 : 0,
                    isset($_POST['task_notifications']) ? 1 : 0,
                    $uid,
                ]
            );
        } elseif ($section === 'appearance') {
            $theme = in_array($_POST['theme_mode'] ?? '', ['light', 'dark', 'system'], true) ? $_POST['theme_mode'] : 'light';
            Database::execute('UPDATE user_preferences SET theme_mode = ? WHERE user_id = ?', [$theme, $uid]);
        }

        flash('success', 'Settings saved to MySQL!');
        redirect_to('/settings?tab=' . urlencode($section));
    }
}
