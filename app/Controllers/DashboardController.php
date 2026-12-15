<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Helpers\View;
use App\Services\SampleDataService;

class DashboardController
{
    public function index(): void
    {
        $meetings = SampleDataService::meetings();
        $upcoming = array_values(array_filter($meetings, fn($m) => in_array($m['status'], ['Upcoming', 'In Progress'], true)));
        $recent = array_values(array_filter($meetings, fn($m) => $m['status'] === 'Completed'));

        View::render('dashboard/index', [
            'pageTitle' => 'Dashboard',
            'breadcrumbs' => [['label' => 'Workspace', 'url' => '/dashboard'], ['label' => 'Dashboard']],
            'upcomingMeetings' => $upcoming,
            'recentMeetings' => $recent,
            'activities' => SampleDataService::activities(),
            'tasks' => SampleDataService::tasks(),
        ]);
    }
}
