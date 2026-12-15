<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Helpers\View;
use App\Services\SampleDataService;

class MeetingController
{
    public function index(): void
    {
        $tab = $_GET['tab'] ?? 'all';
        View::render('meetings/index', [
            'pageTitle' => 'Meetings',
            'breadcrumbs' => [['label' => 'Workspace', 'url' => '/dashboard'], ['label' => 'Meetings']],
            'meetings' => SampleDataService::meetings(),
            'activeTab' => $tab,
        ]);
    }

    public function create(): void
    {
        View::render('meetings/create', [
            'pageTitle' => 'Schedule Meeting',
            'breadcrumbs' => [
                ['label' => 'Workspace', 'url' => '/dashboard'],
                ['label' => 'Meetings', 'url' => '/meetings'],
                ['label' => 'Create Meeting'],
            ],
            'team' => SampleDataService::teamMembers(),
        ]);
    }

    public function show(): void
    {
        $id = $_GET['id'] ?? 'MM-4810';
        $meetings = SampleDataService::meetings();
        $meeting = $meetings[0];
        foreach ($meetings as $m) {
            if ($m['id'] === $id) {
                $meeting = $m;
                break;
            }
        }
        View::render('meetings/show', [
            'pageTitle' => $meeting['title'],
            'breadcrumbs' => [
                ['label' => 'Workspace', 'url' => '/dashboard'],
                ['label' => 'Meetings', 'url' => '/meetings'],
                ['label' => $meeting['id']],
            ],
            'meeting' => $meeting,
        ]);
    }

    public function instant(): void
    {
        $roomId = 'MM-' . random_int(5000, 9999);
        redirect_to('/meeting-room/prejoin?id=' . $roomId . '&instant=1');
    }
}
