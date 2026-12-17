<?php

declare(strict_types=1);

namespace App\Helpers;

use mysqli;
use mysqli_sql_exception;
use mysqli_stmt;

class Database
{
    private static ?mysqli $conn = null;

    public static function conn(): mysqli
    {
        if (self::$conn !== null) {
            return self::$conn;
        }

        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        $cfg = require base_path('config/database.php');

        try {
            $mysqli = new mysqli(
                $cfg['host'],
                $cfg['username'],
                $cfg['password'],
                $cfg['database'],
                (int) $cfg['port']
            );
            $mysqli->set_charset($cfg['charset'] ?? 'utf8mb4');
            self::$conn = $mysqli;
        } catch (mysqli_sql_exception $e) {
            throw new \RuntimeException('MySQLi connection failed: ' . $e->getMessage(), 0, $e);
        }

        return self::$conn;
    }

    public static function serverConn(): mysqli
    {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        $cfg = require base_path('config/database.php');

        $mysqli = new mysqli(
            $cfg['host'],
            $cfg['username'],
            $cfg['password'],
            '',
            (int) $cfg['port']
        );
        $mysqli->set_charset($cfg['charset'] ?? 'utf8mb4');
        return $mysqli;
    }

    public static function query(string $sql, array $params = []): mysqli_stmt
    {
        $stmt = self::conn()->prepare($sql);
        if (!$stmt) {
            throw new \RuntimeException('MySQLi prepare failed: ' . self::conn()->error);
        }
        $stmt->execute(array_values($params));
        return $stmt;
    }

    public static function fetch(string $sql, array $params = []): ?array
    {
        $stmt = self::query($sql, $params);
        $res = $stmt->get_result();
        $row = $res ? $res->fetch_assoc() : null;
        $stmt->close();
        return $row ?: null;
    }

    public static function fetchAll(string $sql, array $params = []): array
    {
        $stmt = self::query($sql, $params);
        $res = $stmt->get_result();
        $rows = $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
        $stmt->close();
        return $rows;
    }

    public static function insert(string $sql, array $params = []): int
    {
        $stmt = self::query($sql, $params);
        $id = (int) self::conn()->insert_id;
        $stmt->close();
        return $id;
    }

    public static function execute(string $sql, array $params = []): int
    {
        $stmt = self::query($sql, $params);
        $affected = (int) $stmt->affected_rows;
        $stmt->close();
        return $affected;
    }

    public static function reset(): void
    {
        if (self::$conn !== null) {
            self::$conn->close();
            self::$conn = null;
        }
    }
}
