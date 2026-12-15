<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Helpers\View;
use App\Services\SampleDataService;

class WorkspaceController
{
    public function calendar(): void
    {
        View::render('calendar/index', [
            'pageTitle' => 'Calendar',
            'breadcrumbs' => [['label' => 'Workspace', 'url' => '/dashboard'], ['label' => 'Calendar']],
            'meetings' => SampleDataService::meetings(),
        ]);
    }

    public function team(): void
    {
        View::render('team/index', [
            'pageTitle' => 'Team Members',
            'breadcrumbs' => [['label' => 'Workspace', 'url' => '/dashboard'], ['label' => 'Team Members']],
            'members' => SampleDataService::teamMembers(),
        ]);
    }

    public function reports(): void
    {
        View::render('reports/index', [
            'pageTitle' => 'Reports & Analytics',
            'breadcrumbs' => [['label' => 'Management', 'url' => '/reports'], ['label' => 'Reports & Analytics']],
            'team' => SampleDataService::teamMembers(),
        ]);
    }

    public function subscription(): void
    {
        View::render('subscription/index', [
            'pageTitle' => 'Subscription & Billing',
            'breadcrumbs' => [['label' => 'Management', 'url' => '/reports'], ['label' => 'Subscription']],
            'plans' => SampleDataService::superAdminData()['plans'],
            'invoices' => SampleDataService::superAdminData()['payments'],
        ]);
    }

    public function notifications(): void
    {
        View::render('notifications/index', [
            'pageTitle' => 'Notifications',
            'breadcrumbs' => [['label' => 'Management', 'url' => '/notifications'], ['label' => 'Notifications']],
            'notifications' => SampleDataService::notifications(),
        ]);
    }

    public function settings(): void
    {
        View::render('settings/index', [
            'pageTitle' => 'Settings',
            'breadcrumbs' => [['label' => 'Management', 'url' => '/settings'], ['label' => 'Settings']],
            'tab' => $_GET['tab'] ?? 'profile',
        ]);
    }
}
