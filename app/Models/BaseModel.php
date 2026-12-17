<?php

declare(strict_types=1);

namespace App\Models;

use App\Helpers\Database;

abstract class BaseModel
{
    protected static string $table = '';

    public static function find(int $id): ?array
    {
        return Database::fetch('SELECT * FROM ' . static::$table . ' WHERE id = ? LIMIT 1', [$id]);
    }

    public static function allByOrg(int $orgId, string $orderBy = 'id DESC'): array
    {
        return Database::fetchAll(
            'SELECT * FROM ' . static::$table . " WHERE organization_id = ? ORDER BY {$orderBy}",
            [$orgId]
        );
    }

    public static function delete(int $id, ?int $orgId = null): int
    {
        if ($orgId !== null) {
            return Database::execute(
                'DELETE FROM ' . static::$table . ' WHERE id = ? AND organization_id = ?',
                [$id, $orgId]
            );
        }
        return Database::execute('DELETE FROM ' . static::$table . ' WHERE id = ?', [$id]);
    }

    public static function countByOrg(int $orgId): int
    {
        $row = Database::fetch(
            'SELECT COUNT(*) AS cnt FROM ' . static::$table . ' WHERE organization_id = ?',
            [$orgId]
        );
        return (int) ($row['cnt'] ?? 0);
    }
}
