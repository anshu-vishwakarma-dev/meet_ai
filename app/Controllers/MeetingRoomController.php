<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Helpers\View;
use App\Services\SampleDataService;

class MeetingRoomController
{
    private function resolveMeeting(string $id): array
    {
        foreach (SampleDataService::meetings() as $m) {
            if ($m['id'] === $id) {
                return $m;
            }
        }
        return [
            'id' => $id,
            'title' => 'Instant Sync Room · ' . $id,
            'host' => current_user()['name'],
            'invite_link' => 'https://meet.meetmind.ai/j/' . $id . '-live',
            'password' => '748210',
            'duration' => '45 min',
            'participant_count' => 4,
            'waiting_room' => true,
            'recording_enabled' => true,
            'ai_notes_enabled' => true,
        ];
    }

    public function prejoin(): void
    {
        $id = $_GET['id'] ?? 'MM-4821';
        $meeting = $this->resolveMeeting($id);
        View::render('meeting-room/prejoin', [
            'pageTitle' => 'Join Meeting · ' . $meeting['title'],
            'meeting' => $meeting,
            'isInstant' => isset($_GET['instant']),
        ], 'layouts/meeting');
    }

    public function live(): void
    {
        $id = $_GET['id'] ?? 'MM-4821';
        $meeting = $this->resolveMeeting($id);
        View::render('meeting-room/live', [
            'pageTitle' => $meeting['title'] . ' — Live Meeting',
            'meeting' => $meeting,
            'transcript' => SampleDataService::transcriptEntries(),
        ], 'layouts/meeting');
    }

    public function ended(): void
    {
        $id = $_GET['id'] ?? 'MM-4821';
        $meeting = $this->resolveMeeting($id);
        View::render('meeting-room/ended', [
            'pageTitle' => 'Meeting Ended',
            'meeting' => $meeting,
        ], 'layouts/meeting');
    }
}
