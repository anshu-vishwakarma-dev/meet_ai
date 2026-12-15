<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Helpers\View;
use App\Services\SampleDataService;

class IntelligenceController
{
    public function aiNotes(): void
    {
        $notesMap = SampleDataService::aiNotes();
        $selectedId = $_GET['id'] ?? 'MM-4810';
        $note = $notesMap[$selectedId] ?? reset($notesMap);

        View::render('ai-notes/index', [
            'pageTitle' => 'AI Meeting Notes',
            'breadcrumbs' => [['label' => 'AI Intelligence', 'url' => '/ai-notes'], ['label' => 'AI Meeting Notes']],
            'notesList' => $notesMap,
            'note' => $note,
            'transcript' => SampleDataService::transcriptEntries(),
            'team' => SampleDataService::teamMembers(),
        ]);
    }

    public function transcripts(): void
    {
        View::render('transcripts/index', [
            'pageTitle' => 'Transcripts',
            'breadcrumbs' => [['label' => 'AI Intelligence', 'url' => '/ai-notes'], ['label' => 'Transcripts']],
            'meetings' => SampleDataService::meetings(),
            'entries' => SampleDataService::transcriptEntries(),
        ]);
    }

    public function tasks(): void
    {
        View::render('tasks/index', [
            'pageTitle' => 'Action Items & Tasks',
            'breadcrumbs' => [['label' => 'AI Intelligence', 'url' => '/ai-notes'], ['label' => 'Action Items']],
            'tasks' => SampleDataService::tasks(),
            'team' => SampleDataService::teamMembers(),
            'meetings' => SampleDataService::meetings(),
        ]);
    }

    public function library(): void
    {
        View::render('library/index', [
            'pageTitle' => 'Meeting Library',
            'breadcrumbs' => [['label' => 'AI Intelligence', 'url' => '/ai-notes'], ['label' => 'Meeting Library']],
            'items' => SampleDataService::libraryItems(),
        ]);
    }
}
