<?php

declare(strict_types=1);

namespace App\Models;

use App\Helpers\Database;

class AiSummary extends BaseModel
{
    protected static string $table = 'ai_summaries';

    public static function forMeeting(int $meetingId, int $orgId): ?array
    {
        return Database::fetch(
            'SELECT s.*, m.title, m.meeting_code, m.meeting_date, m.duration_minutes
             FROM ai_summaries s
             JOIN meetings m ON m.id = s.meeting_id
             WHERE s.meeting_id = ? AND s.organization_id = ? LIMIT 1',
            [$meetingId, $orgId]
        );
    }

    public static function updateSummaryText(int $meetingId, int $orgId, string $text): int
    {
        return Database::execute(
            'UPDATE ai_summaries SET executive_summary = ? WHERE meeting_id = ? AND organization_id = ?',
            [$text, $meetingId, $orgId]
        );
    }
}
