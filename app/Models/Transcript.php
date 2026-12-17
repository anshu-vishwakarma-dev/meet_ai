<?php

declare(strict_types=1);

namespace App\Models;

use App\Helpers\Database;

class Transcript extends BaseModel
{
    protected static string $table = 'transcripts';

    public static function forMeeting(int $meetingId, int $orgId): array
    {
        return Database::fetchAll(
            'SELECT * FROM transcripts WHERE meeting_id = ? AND organization_id = ? ORDER BY timestamp_seconds ASC',
            [$meetingId, $orgId]
        );
    }

    public static function toggleImportant(int $id, int $orgId): int
    {
        return Database::execute(
            'UPDATE transcripts SET is_important = 1 - is_important WHERE id = ? AND organization_id = ?',
            [$id, $orgId]
        );
    }

    public static function updateText(int $id, int $orgId, string $text): int
    {
        return Database::execute(
            'UPDATE transcripts SET spoken_text = ? WHERE id = ? AND organization_id = ?',
            [$text, $id, $orgId]
        );
    }
}
