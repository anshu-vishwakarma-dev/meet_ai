<?php

declare(strict_types=1);

namespace App\Models;

use App\Helpers\Database;

class SystemLog extends BaseModel
{
    protected static string $table = 'system_logs';

    public static function record(?int $orgId, string $category, string $actor, string $detail, string $level = 'Info'): int
    {
        return Database::insert(
            'INSERT INTO system_logs (organization_id, category, actor, detail, level, ip_address) VALUES (?,?,?,?,?,?)',
            [$orgId, $category, $actor, $detail, $level, $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1']
        );
    }

    public static function latest(int $limit = 100): array
    {
        return Database::fetchAll('SELECT * FROM system_logs ORDER BY id DESC LIMIT ' . (int) $limit);
    }
}
