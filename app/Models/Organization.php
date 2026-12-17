<?php

declare(strict_types=1);

namespace App\Models;

use App\Helpers\Database;

class Organization extends BaseModel
{
    protected static string $table = 'organizations';

    public static function allWithPlans(): array
    {
        return Database::fetchAll(
            'SELECT o.*, p.name AS plan_name, p.storage_limit_gb, p.ai_token_limit,
                    (SELECT COUNT(*) FROM users u WHERE u.organization_id = o.id) AS user_count,
                    (SELECT COUNT(*) FROM meetings m WHERE m.organization_id = o.id) AS meeting_count
             FROM organizations o
             LEFT JOIN subscription_plans p ON p.id = o.plan_id
             ORDER BY o.id DESC'
        );
    }

    public static function create(array $data): int
    {
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $data['name']), '-'));
        $code = 'ORG-' . random_int(100, 999);
        return Database::insert(
            'INSERT INTO organizations (org_code, name, slug, plan_id, owner_name, status) VALUES (?,?,?,?,?,?)',
            [$code, $data['name'], $slug . '-' . random_int(10, 99), $data['plan_id'] ?? 1, $data['owner_name'] ?? null, 'Active']
        );
    }

    public static function toggleStatus(int $id, string $status): int
    {
        return Database::execute('UPDATE organizations SET status = ? WHERE id = ?', [$status, $id]);
    }
}
