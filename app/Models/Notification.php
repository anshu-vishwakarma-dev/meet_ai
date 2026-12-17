<?php

declare(strict_types=1);

namespace App\Models;

use App\Helpers\Database;

class Notification extends BaseModel
{
    protected static string $table = 'notifications';

    public static function forUser(int $userId, int $orgId): array
    {
        return Database::fetchAll(
            'SELECT * FROM notifications WHERE user_id = ? AND organization_id = ? ORDER BY id DESC',
            [$userId, $orgId]
        );
    }

    public static function markAllRead(int $userId, int $orgId): int
    {
        return Database::execute(
            'UPDATE notifications SET is_read = 1 WHERE user_id = ? AND organization_id = ?',
            [$userId, $orgId]
        );
    }
}
