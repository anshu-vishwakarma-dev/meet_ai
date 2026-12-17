<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Helpers\Csrf;
use App\Helpers\Database;
use App\Helpers\View;
use App\Middleware\AuthMiddleware;
use App\Models\Organization;
use App\Models\SubscriptionPlan;
use App\Models\SystemLog;
use App\Models\User;

class SuperAdminController
{
    private function loadAdminContext(): array
    {
        AuthMiddleware::requireRole(['Super Admin']);

        $orgs = Organization::allWithPlans();
        $users = User::allGlobal();
        $meetings = Database::fetchAll(
            'SELECT m.*, o.name AS organization_name, u.name AS host_name,
                    (SELECT COUNT(*) FROM meeting_participants mp WHERE mp.meeting_id = m.id) AS participant_count
             FROM meetings m
             JOIN organizations o ON o.id = m.organization_id
             JOIN users u ON u.id = m.host_id
             ORDER BY m.id DESC'
        );
        $plans = SubscriptionPlan::allActive();
        $payments = Database::fetchAll(
            'SELECT p.*, o.name AS organization_name FROM payments p JOIN organizations o ON o.id = p.organization_id ORDER BY p.paid_at DESC'
        );
        $logs = SystemLog::latest(100);
        $settingsRows = Database::fetchAll('SELECT setting_key, setting_value FROM global_settings');
        $settings = [];
        foreach ($settingsRows as $r) {
            $settings[$r['setting_key']] = $r['setting_value'];
        }

        $totalTokens = array_sum(array_map(fn($o) => (int) $o['ai_tokens_used'], $orgs));
        $totalRevenue = array_sum(array_map(fn($p) => $p['status'] === 'Paid' ? (float) $p['amount'] : 0.0, $payments));
        $activeSubs = count(array_filter($orgs, fn($o) => $o['status'] === 'Active'));

        return [
            'stats' => [
                'organizations' => number_format(count($orgs)),
                'users' => number_format(count($users)),
                'meetings' => number_format(count($meetings)),
                'subscriptions' => number_format($activeSubs),
                'mrr' => '$' . number_format($totalRevenue, 2),
                'ai_tokens' => number_format($totalTokens),
            ],
            'organizations' => $orgs,
            'users' => $users,
            'meetings' => $meetings,
            'plans' => $plans,
            'payments' => $payments,
            'logs' => $logs,
            'settings' => $settings,
        ];
    }

    private function renderAdmin(string $view, string $title): void
    {
        $ctx = $this->loadAdminContext();
        View::render('super-admin/' . $view, [
            'pageTitle' => $title,
            'breadcrumbs' => [['label' => 'Super Admin', 'url' => '/admin'], ['label' => $title]],
            'admin' => $ctx,
            'meetings' => $ctx['meetings'],
            'team' => $ctx['users'],
        ], 'layouts/super-admin');
    }

    public function dashboard(): void { $this->renderAdmin('dashboard', 'Platform Overview'); }
    public function organizations(): void { $this->renderAdmin('organizations', 'Organizations'); }
    public function users(): void { $this->renderAdmin('users', 'Platform Users'); }
    public function meetings(): void { $this->renderAdmin('meetings', 'Global Meetings'); }
    public function plans(): void { $this->renderAdmin('plans', 'Subscription Plans'); }
    public function payments(): void { $this->renderAdmin('payments', 'Payments & Invoices'); }
    public function aiUsage(): void { $this->renderAdmin('ai-usage', 'AI Usage & Quotas'); }
    public function storage(): void { $this->renderAdmin('storage', 'Storage Usage'); }
    public function logs(): void { $this->renderAdmin('logs', 'System Logs'); }
    public function reports(): void { $this->renderAdmin('reports', 'Platform Reports'); }
    public function settings(): void { $this->renderAdmin('settings', 'Global Settings'); }

    public function storeOrganization(): void
    {
        AuthMiddleware::requireRole(['Super Admin']);
        Csrf::verifyOrFail();
        $name = trim((string) ($_POST['name'] ?? ''));
        $ownerEmail = trim((string) ($_POST['owner_email'] ?? ''));
        $planId = (int) ($_POST['plan_id'] ?? 1);
        if ($name === '' || !filter_var($ownerEmail, FILTER_VALIDATE_EMAIL)) {
            flash('danger', 'Organization name and valid owner email are required.');
            redirect_to('/admin/organizations');
        }
        $orgId = Organization::create([
            'name' => $name,
            'owner_name' => explode('@', $ownerEmail)[0],
            'plan_id' => $planId,
        ]);
        if (!User::findByEmail($ownerEmail)) {
            User::create([
                'organization_id' => $orgId,
                'name' => ucfirst(explode('@', $ownerEmail)[0]),
                'email' => $ownerEmail,
                'password' => bin2hex(random_bytes(8)),
                'role' => 'Organization Owner',
                'department' => 'Executive',
                'status' => 'Active',
            ]);
        }
        SystemLog::record($orgId, 'Admin Activity', current_user()['name'], "Created organization {$name}", 'Info');
        flash('success', "Organization {$name} created!");
        redirect_to('/admin/organizations');
    }

    public function toggleOrganization(): void
    {
        AuthMiddleware::requireRole(['Super Admin']);
        Csrf::verifyOrFail();
        $in = json_input();
        $id = (int) ($in['id'] ?? 0);
        $status = ($in['status'] ?? '') === 'Suspended' ? 'Suspended' : 'Active';
        Organization::toggleStatus($id, $status);
        SystemLog::record($id, 'Admin Activity', current_user()['name'], "Changed org #{$id} status to {$status}", 'Warning');
        json_response(['ok' => true]);
    }

    public function storePlan(): void
    {
        AuthMiddleware::requireRole(['Super Admin']);
        Csrf::verifyOrFail();
        $name = trim((string) ($_POST['name'] ?? ''));
        $price = (float) ($_POST['price_monthly'] ?? 49);
        $partLimit = max(5, (int) ($_POST['participants_limit'] ?? 100));
        $storageGb = max(5, (int) ($_POST['storage_limit_gb'] ?? 100));
        $aiLimit = max(100000, (int) ($_POST['ai_token_limit'] ?? 2000000));
        $code = 'PLN-' . random_int(10, 99);

        if ($name !== '') {
            Database::insert(
                'INSERT INTO subscription_plans (code, name, price_monthly, meetings_limit, participants_limit, storage_limit_gb, ai_token_limit, features_json) VALUES (?,?,?,?,?,?,?,?)',
                [$code, $name, $price, 'Unlimited', $partLimit, $storageGb, $aiLimit, json_encode(['ai_notes' => isset($_POST['ai_enabled'])])]
            );
            SystemLog::record(null, 'Admin Activity', current_user()['name'], "Created subscription plan {$name}", 'Info');
            flash('success', "Plan {$name} created!");
        }
        redirect_to('/admin/plans');
    }

    public function saveSettings(): void
    {
        AuthMiddleware::requireRole(['Super Admin']);
        Csrf::verifyOrFail();
        $pairs = [
            'livekit_url' => trim((string) ($_POST['livekit_url'] ?? 'wss://media.meetmind.ai')),
            'gemini_model' => trim((string) ($_POST['gemini_model'] ?? 'gemini-2.5-flash')),
            'max_retention_days' => (string) max(7, (int) ($_POST['max_retention_days'] ?? 90)),
            'enforce_strong_auth' => isset($_POST['enforce_strong_auth']) ? '1' : '0',
        ];
        foreach ($pairs as $k => $v) {
            Database::execute(
                'INSERT INTO global_settings (setting_key, setting_value) VALUES (?,?) ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)',
                [$k, $v]
            );
        }
        SystemLog::record(null, 'Admin Activity', current_user()['name'], 'Updated global platform settings', 'Info');
        flash('success', 'Global settings saved to MySQL!');
        redirect_to('/admin/settings');
    }
}
