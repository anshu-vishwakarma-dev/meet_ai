<?php

declare(strict_types=1);

namespace App\Services;

use App\Helpers\Database;

/**
 * Shared helpers for live meeting collaboration: chat file attachments and real-time polls.
 */
class RoomCollabService
{
    private const ALLOWED_CHAT_EXTENSIONS = [
        'png', 'jpg', 'jpeg', 'gif', 'webp', 'pdf', 'txt', 'csv', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'zip',
    ];

    /**
     * Validate, store, and persist an uploaded chat attachment alongside a chat message row.
     */
    public static function saveChatAttachment(
        int $meetingId,
        ?int $userId,
        string $senderName,
        string $initials,
        string $color,
        array $file
    ): array {
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK || empty($file['tmp_name'])) {
            throw new \RuntimeException('File upload failed.');
        }
        $size = (int) ($file['size'] ?? 0);
        if ($size <= 0 || $size > 10 * 1024 * 1024) {
            throw new \RuntimeException('Attachment must be between 1 byte and 10 MB.');
        }

        $origName = basename((string) ($file['name'] ?? 'file'));
        $ext = strtolower(pathinfo($origName, PATHINFO_EXTENSION));
        if (!in_array($ext, self::ALLOWED_CHAT_EXTENSIONS, true)) {
            throw new \RuntimeException('Unsupported file type. Allowed: images, PDF, TXT, CSV, Office docs, ZIP.');
        }

        $dir = base_path('storage/chat-uploads');
        if (!is_dir($dir) && !mkdir($dir, 0775, true) && !is_dir($dir)) {
            throw new \RuntimeException('Could not initialize chat upload directory.');
        }

        $safeFile = 'chat_' . $meetingId . '_' . bin2hex(random_bytes(8)) . '.' . $ext;
        $relPath = 'storage/chat-uploads/' . $safeFile;
        $destPath = base_path($relPath);
        if (!move_uploaded_file($file['tmp_name'], $destPath)) {
            throw new \RuntimeException('Failed to save uploaded file.');
        }

        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($destPath) ?: 'application/octet-stream';

        $msgId = Database::insert(
            'INSERT INTO meeting_chat_messages (meeting_id, user_id, sender_name, sender_initials, sender_color, message_text, attachment_name) VALUES (?,?,?,?,?,?,?)',
            [$meetingId, $userId, $senderName, $initials, $color, 'Shared a file', $origName]
        );

        $attachId = Database::insert(
            'INSERT INTO meeting_chat_attachments (message_id, meeting_id, original_name, stored_path, mime_type, file_size) VALUES (?,?,?,?,?,?)',
            [$msgId, $meetingId, $origName, $relPath, $mime, $size]
        );

        return [
            'id' => $msgId,
            'attachment_id' => $attachId,
            'sender_name' => $senderName,
            'sender_initials' => $initials,
            'sender_color' => $color,
            'message_text' => 'Shared a file',
            'attachment_name' => $origName,
            'time' => date('H:i'),
        ];
    }

    /**
     * Stream a stored chat attachment safely with nosniff headers.
     */
    public static function streamAttachment(int $attachmentId, ?int $orgId = null): never
    {
        $sql = 'SELECT a.* FROM meeting_chat_attachments a JOIN meetings m ON m.id = a.meeting_id WHERE a.id = ?';
        $params = [$attachmentId];
        if ($orgId !== null) {
            $sql .= ' AND m.organization_id = ?';
            $params[] = $orgId;
        }
        $sql .= ' LIMIT 1';

        $row = Database::fetch($sql, $params);
        if (!$row) {
            http_response_code(404);
            exit('Attachment not found.');
        }

        $fullPath = base_path($row['stored_path']);
        if (!is_file($fullPath)) {
            http_response_code(404);
            exit('File missing on server.');
        }

        $isInlineImage = str_starts_with((string) $row['mime_type'], 'image/') && $row['mime_type'] !== 'image/svg+xml';
        $disposition = $isInlineImage ? 'inline' : 'attachment';
        $cleanName = str_replace(['"', "\r", "\n"], '', (string) $row['original_name']);

        header('X-Content-Type-Options: nosniff');
        header('Content-Type: ' . ($row['mime_type'] ?: 'application/octet-stream'));
        header('Content-Length: ' . filesize($fullPath));
        header("Content-Disposition: {$disposition}; filename=\"{$cleanName}\"");
        readfile($fullPath);
        exit;
    }

    /**
     * Load chat messages enriched with attachment_id when an uploaded file exists.
     */
    public static function chatHistory(int $meetingId): array
    {
        return Database::fetchAll(
            'SELECT m.*, a.id AS attachment_id
             FROM meeting_chat_messages m
             LEFT JOIN meeting_chat_attachments a ON a.message_id = m.id
             WHERE m.meeting_id = ?
             ORDER BY m.id ASC',
            [$meetingId]
        );
    }

    /**
     * Fetch all polls for a meeting with live vote tallies and current voter's choice.
     */
    public static function listPolls(int $meetingId, string $voterKey): array
    {
        $polls = Database::fetchAll(
            'SELECT * FROM meeting_polls WHERE meeting_id = ? ORDER BY id DESC',
            [$meetingId]
        );
        if (empty($polls)) {
            return [];
        }

        $pollIds = array_map(fn($p) => (int) $p['id'], $polls);
        $placeholders = implode(',', array_fill(0, count($pollIds), '?'));
        $votes = Database::fetchAll(
            "SELECT poll_id, option_index, COUNT(*) AS cnt FROM meeting_poll_votes WHERE poll_id IN ({$placeholders}) GROUP BY poll_id, option_index",
            $pollIds
        );
        $myVotes = Database::fetchAll(
            "SELECT poll_id, option_index FROM meeting_poll_votes WHERE voter_key = ? AND poll_id IN ({$placeholders})",
            array_merge([$voterKey], $pollIds)
        );

        $tallyMap = [];
        foreach ($votes as $v) {
            $tallyMap[(int) $v['poll_id']][(int) $v['option_index']] = (int) $v['cnt'];
        }
        $myMap = [];
        foreach ($myVotes as $mv) {
            $myMap[(int) $mv['poll_id']] = (int) $mv['option_index'];
        }

        return array_map(function ($p) use ($tallyMap, $myMap) {
            $pid = (int) $p['id'];
            $options = json_decode((string) $p['options_json'], true) ?: [];
            $counts = [];
            $total = 0;
            foreach (array_keys($options) as $idx) {
                $c = $tallyMap[$pid][$idx] ?? 0;
                $counts[$idx] = $c;
                $total += $c;
            }
            return [
                'id' => $pid,
                'question' => $p['question'],
                'created_by_name' => $p['created_by_name'],
                'is_closed' => (int) $p['is_closed'] === 1,
                'options' => $options,
                'counts' => $counts,
                'total_votes' => $total,
                'my_vote' => $myMap[$pid] ?? null,
            ];
        }, $polls);
    }

    /**
     * Record or update a participant's vote on a poll and return refreshed poll state.
     */
    public static function vote(int $pollId, string $voterKey, int $optionIndex): array
    {
        $poll = Database::fetch('SELECT * FROM meeting_polls WHERE id = ? LIMIT 1', [$pollId]);
        if (!$poll) {
            throw new \RuntimeException('Poll not found.');
        }
        $options = json_decode((string) $poll['options_json'], true) ?: [];
        if ($optionIndex < 0 || $optionIndex >= count($options)) {
            throw new \RuntimeException('Invalid poll option.');
        }

        Database::execute(
            'INSERT INTO meeting_poll_votes (poll_id, voter_key, option_index) VALUES (?,?,?)
             ON DUPLICATE KEY UPDATE option_index = VALUES(option_index)',
            [$pollId, $voterKey, $optionIndex]
        );

        return self::listPolls((int) $poll['meeting_id'], $voterKey);
    }
}
