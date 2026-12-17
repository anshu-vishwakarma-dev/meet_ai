<?php

declare(strict_types=1);

namespace App\Models;

use App\Helpers\Database;

class User extends BaseModel
{
    protected static string $table = 'users';

    public static function findByEmail(string $email): ?array
    {
        return Database::fetch('SELECT u.*, o.name AS organization_name FROM users u JOIN organizations o ON o.id = u.organization_id WHERE u.email = ? LIMIT 1', [$email]);
    }

    public static function create(array $data): int
    {
        return Database::insert(
            'INSERT INTO users (organization_id, name, email, password_hash, role, department, job_title, timezone, avatar_color, status) VALUES (?,?,?,?,?,?,?,?,?,?)',
            [
                $data['organization_id'],
                $data['name'],
                $data['email'],
                password_hash($data['password'], PASSWORD_DEFAULT),
                $data['role'] ?? 'Member',
                $data['department'] ?? 'General',
                $data['job_title'] ?? null,
                $data['timezone'] ?? 'Asia/Kolkata',
                $data['avatar_color'] ?? '#5146E5',
                $data['status'] ?? 'Active',
            ]
        );
    }

    public static function updateRole(int $userId, int $orgId, string $role): int
    {
        return Database::execute(
            'UPDATE users SET role = ? WHERE id = ? AND organization_id = ?',
            [$role, $userId, $orgId]
        );
    }

    public static function updateStatus(int $userId, int $orgId, string $status): int
    {
        return Database::execute(
            'UPDATE users SET status = ? WHERE id = ? AND organization_id = ?',
            [$status, $userId, $orgId]
        );
    }

    public static function updateProfile(int $userId, array $data): int
    {
        return Database::execute(
            'UPDATE users SET name = ?, phone = ?, timezone = ? WHERE id = ?',
            [$data['name'], $data['phone'] ?? null, $data['timezone'] ?? 'Asia/Kolkata', $userId]
        );
    }

    public static function allGlobal(): array
    {
        return Database::fetchAll(
            'SELECT u.*, o.name AS organization_name FROM users u JOIN organizations o ON o.id = u.organization_id ORDER BY u.id DESC'
        );
    }
}
