<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Helpers\View;
use App\Services\SampleDataService;

class SuperAdminController
{
    private function renderAdmin(string $view, string $title, array $extra = []): void
    {
        $data = array_merge([
            'pageTitle' => $title,
            'breadcrumbs' => [['label' => 'Super Admin', 'url' => '/admin'], ['label' => $title]],
            'admin' => SampleDataService::superAdminData(),
            'meetings' => SampleDataService::meetings(),
            'team' => SampleDataService::teamMembers(),
        ], $extra);

        View::render('super-admin/' . $view, $data, 'layouts/super-admin');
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
}
