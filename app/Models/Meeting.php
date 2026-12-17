<?php

declare(strict_types=1);

namespace App\Models;

use App\Helpers\Database;

class Meeting extends BaseModel
{
    protected static string $table = 'meetings';

    private static function normalize(array $m): array
    {
        $m['db_id'] = (int) $m['id'];
        $m['id'] = $m['meeting_code'];
        $m['date'] = $m['meeting_date'];
        $m['time'] = substr((string) $m['start_time'], 0, 5);
        $m['end_time'] = substr((string) $m['end_time'], 0, 5);
        $m['duration'] = ((int) $m['duration_minutes']) . ' min';
        $m['host'] = $m['host_name'] ?? 'Host';
        $m['host_initials'] = initials($m['host']);
        return $m;
    }

    public static function forOrganization(int $orgId): array
    {
        $rows = Database::fetchAll(
            'SELECT m.*, u.name AS host_name,
                    (SELECT COUNT(*) FROM meeting_participants mp WHERE mp.meeting_id = m.id) AS participant_count
             FROM meetings m
             JOIN users u ON u.id = m.host_id
             WHERE m.organization_id = ? AND m.is_archived = 0
             ORDER BY m.meeting_date DESC, m.start_time DESC',
            [$orgId]
        );

        $participantsByMeeting = [];
        $allParts = Database::fetchAll(
            'SELECT mp.meeting_id, mp.participant_role, COALESCE(u.name, mp.guest_name, "Guest") AS name,
                    COALESCE(u.department, "External") AS dept, COALESCE(u.avatar_color, "#5146E5") AS color
             FROM meeting_participants mp
             LEFT JOIN users u ON u.id = mp.user_id
             JOIN meetings m ON m.id = mp.meeting_id
             WHERE m.organization_id = ?',
            [$orgId]
        );
        foreach ($allParts as $p) {
            $participantsByMeeting[(int) $p['meeting_id']][] = [
                'name' => $p['name'],
                'role' => $p['participant_role'],
                'dept' => $p['dept'],
                'color' => $p['color'],
            ];
        }

        return array_map(function ($row) use ($participantsByMeeting) {
            $m = self::normalize($row);
            $m['participants'] = $participantsByMeeting[$m['db_id']] ?? [];
            $m['participant_count'] = max((int) ($row['participant_count'] ?? 0), count($m['participants']));
            return $m;
        }, $rows);
    }

    public static function findByCode(string $code, int $orgId): ?array
    {
        $row = Database::fetch(
            'SELECT m.*, u.name AS host_name
             FROM meetings m
             JOIN users u ON u.id = m.host_id
             WHERE m.meeting_code = ? AND m.organization_id = ? LIMIT 1',
            [$code, $orgId]
        );
        if (!$row) {
            return null;
        }
        $m = self::normalize($row);
        $parts = Database::fetchAll(
            'SELECT mp.participant_role AS role, COALESCE(u.name, mp.guest_name, "Guest") AS name,
                    COALESCE(u.department, "External") AS dept, COALESCE(u.avatar_color, "#5146E5") AS color
             FROM meeting_participants mp
             LEFT JOIN users u ON u.id = mp.user_id
             WHERE mp.meeting_id = ?',
            [$m['db_id']]
        );
        $m['participants'] = $parts;
        $m['participant_count'] = count($parts);
        return $m;
    }

    public static function create(array $data): int
    {
        $code = $data['meeting_code'] ?? ('MM-' . random_int(5000, 9999));
        $inviteLink = full_url('/join?id=' . $code);
        $id = Database::insert(
            'INSERT INTO meetings (organization_id, meeting_code, host_id, title, description, department, meeting_date, start_time, end_time, timezone, duration_minutes, status, ai_summary_status, invite_link, meeting_password, waiting_room, recording_enabled, ai_notes_enabled, whatsapp_numbers, whatsapp_channel_id, whatsapp_notify)
             VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)',
            [
                $data['organization_id'],
                $code,
                $data['host_id'],
                $data['title'],
                $data['description'] ?? null,
                $data['department'] ?? 'General',
                $data['meeting_date'],
                $data['start_time'],
                $data['end_time'],
                $data['timezone'] ?? 'Asia/Kolkata',
                (int) ($data['duration_minutes'] ?? 45),
                $data['status'] ?? 'Upcoming',
                ($data['ai_notes_enabled'] ?? 1) ? 'Scheduled' : 'Unavailable',
                $inviteLink,
                !empty($data['meeting_password']) ? $data['meeting_password'] : null,
                (int) ($data['waiting_room'] ?? 1),
                (int) ($data['recording_enabled'] ?? 1),
                (int) ($data['ai_notes_enabled'] ?? 1),
                !empty($data['whatsapp_numbers']) ? $data['whatsapp_numbers'] : null,
                !empty($data['whatsapp_channel_id']) ? $data['whatsapp_channel_id'] : null,
                (int) ($data['whatsapp_notify'] ?? 1),
            ]
        );

        Database::insert(
            'INSERT INTO meeting_participants (meeting_id, user_id, participant_role) VALUES (?,?,?)',
            [$id, (int) $data['host_id'], 'Host']
        );

        if (!empty($data['participant_ids']) && is_array($data['participant_ids'])) {
            foreach ($data['participant_ids'] as $uid) {
                $uid = (int) $uid;
                if ($uid > 0 && $uid !== (int) $data['host_id']) {
                    Database::insert(
                        'INSERT INTO meeting_participants (meeting_id, user_id, participant_role) VALUES (?,?,?)',
                        [$id, $uid, 'Participant']
                    );
                }
            }
        }

        return $id;
    }

    public static function updateByCode(string $code, int $orgId, string $title, int $duration): int
    {
        return Database::execute(
            'UPDATE meetings SET title = ?, duration_minutes = ? WHERE meeting_code = ? AND organization_id = ?',
            [$title, $duration, $code, $orgId]
        );
    }

    public static function updateStatusByCode(string $code, int $orgId, string $status): int
    {
        return Database::execute(
            'UPDATE meetings SET status = ? WHERE meeting_code = ? AND organization_id = ?',
            [$status, $code, $orgId]
        );
    }

    public static function deleteByCode(string $code, int $orgId): int
    {
        return Database::execute(
            'DELETE FROM meetings WHERE meeting_code = ? AND organization_id = ?',
            [$code, $orgId]
        );
    }

    public static function rescheduleByCode(string $code, int $orgId, string $newDate, ?string $newTime = null): int
    {
        if ($newTime !== null && preg_match('/^\d{2}:\d{2}$/', $newTime)) {
            $existing = self::findByCode($code, $orgId);
            $dur = (int) ($existing['duration_minutes'] ?? 45);
            $startTs = strtotime($newDate . ' ' . $newTime . ':00') ?: time();
            $endTime = date('H:i:s', $startTs + ($dur * 60));
            return Database::execute(
                'UPDATE meetings SET meeting_date = ?, start_time = ?, end_time = ? WHERE meeting_code = ? AND organization_id = ?',
                [$newDate, $newTime . ':00', $endTime, $code, $orgId]
            );
        }
        return Database::execute(
            'UPDATE meetings SET meeting_date = ? WHERE meeting_code = ? AND organization_id = ?',
            [$newDate, $code, $orgId]
        );
    }

    public static function archiveToggleByCode(string $code, int $orgId): int
    {
        return Database::execute(
            'UPDATE meetings SET is_archived = 1 - is_archived WHERE meeting_code = ? AND organization_id = ?',
            [$code, $orgId]
        );
    }
}
