<?php

declare(strict_types=1);

namespace App\Models;

use App\Helpers\Database;

class Task extends BaseModel
{
    protected static string $table = 'tasks';

    public static function forOrganization(int $orgId): array
    {
        return Database::fetchAll(
            'SELECT t.*, u.name AS assignee_name, u.avatar_color AS assignee_color,
                    m.title AS source_meeting, m.meeting_code,
                    (SELECT COUNT(*) FROM task_comments tc WHERE tc.task_id = t.id) AS comments_count
             FROM tasks t
             LEFT JOIN users u ON u.id = t.assigned_to
             LEFT JOIN meetings m ON m.id = t.meeting_id
             WHERE t.organization_id = ?
             ORDER BY t.id DESC',
            [$orgId]
        );
    }

    public static function create(array $data): int
    {
        $code = 'TSK-' . random_int(300, 999);
        return Database::insert(
            'INSERT INTO tasks (organization_id, task_code, meeting_id, title, description, assigned_to, priority, due_date, status, created_by_label, is_ai_approved)
             VALUES (?,?,?,?,?,?,?,?,?,?,?)',
            [
                $data['organization_id'],
                $code,
                $data['meeting_id'] ?? null,
                $data['title'],
                $data['description'] ?? null,
                $data['assigned_to'] ?? null,
                $data['priority'] ?? 'Medium',
                $data['due_date'] ?? null,
                $data['status'] ?? 'To Do',
                $data['created_by_label'] ?? 'User',
                (int) ($data['is_ai_approved'] ?? 1),
            ]
        );
    }

    public static function updateStatus(int $id, int $orgId, string $status): int
    {
        return Database::execute(
            'UPDATE tasks SET status = ? WHERE id = ? AND organization_id = ?',
            [$status, $id, $orgId]
        );
    }

    public static function addComment(int $taskId, int $userId, string $text): int
    {
        return Database::insert(
            'INSERT INTO task_comments (task_id, user_id, comment_text) VALUES (?,?,?)',
            [$taskId, $userId, $text]
        );
    }
}
