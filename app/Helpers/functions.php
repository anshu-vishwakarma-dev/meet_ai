<?php

declare(strict_types=1);

use App\Helpers\Csrf;
use App\Helpers\Database;

function base_path(string $path = ''): string
{
    $root = dirname(__DIR__, 2);
    return $path ? $root . DIRECTORY_SEPARATOR . ltrim(str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $path), DIRECTORY_SEPARATOR) : $root;
}

function load_env(string $envFile): void
{
    if (!is_file($envFile)) {
        return;
    }
    $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if (!$lines) {
        return;
    }
    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#') || !str_contains($line, '=')) {
            continue;
        }
        [$name, $value] = explode('=', $line, 2);
        $name = trim($name);
        $value = trim($value, " \t\n\r\0\x0B\"'");
        $_ENV[$name] = $value;
    }
}

function base_url_prefix(): string
{
    $scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '/index.php');
    $dir = rtrim(str_replace('\\', '/', dirname($scriptName)), '/');
    if ($dir === '' || $dir === '.') {
        return '';
    }
    $requestUri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    if (str_ends_with($dir, '/public') && !str_starts_with($requestUri, $dir)) {
        $dir = substr($dir, 0, -strlen('/public'));
    }
    return ($dir === '' || $dir === '/') ? '' : $dir;
}

function url(string $path = '/'): string
{
    $prefix = base_url_prefix();
    $clean = '/' . ltrim($path, '/');
    $full = ($prefix !== '' ? $prefix : '') . ($clean === '/' && $prefix !== '' ? '/' : $clean);
    return preg_replace('#^/+#', '/', $full);
}

function full_url(string $path = '/'): string
{
    if (!empty($_SERVER['HTTP_HOST'])) {
        $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
        return $scheme . '://' . $_SERVER['HTTP_HOST'] . url($path);
    }
    $appUrl = rtrim((string) ($_ENV['APP_URL'] ?? 'http://localhost/meet'), '/');
    if (str_ends_with($appUrl, '/public')) {
        $appUrl = substr($appUrl, 0, -strlen('/public'));
    }
    return $appUrl . '/' . ltrim($path, '/');
}

function asset(string $path): string
{
    $prefix = base_url_prefix();
    $clean = '/assets/' . ltrim($path, '/');
    if (str_ends_with($prefix, '/meet') && !str_ends_with($prefix, '/public')) {
        return $prefix . $clean;
    }
    return ($prefix ?: '') . $clean;
}

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function current_route(): string
{
    $uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    $prefix = base_url_prefix();
    if ($prefix !== '' && str_starts_with($uri, $prefix)) {
        $uri = substr($uri, strlen($prefix));
    }
    $uri = '/' . trim($uri, '/');
    return $uri === '' ? '/' : $uri;
}

function is_active(string|array $routes): bool
{
    $current = current_route();
    foreach ((array) $routes as $route) {
        if ($route === $current) {
            return true;
        }
        if ($route !== '/' && str_ends_with($route, '*') && str_starts_with($current, rtrim($route, '*'))) {
            return true;
        }
    }
    return false;
}

function redirect_to(string $path): never
{
    header('Location: ' . url($path));
    exit;
}

function csrf_token(): string
{
    return Csrf::token();
}

function csrf_field(): string
{
    return Csrf::field();
}

function flash(string $type, string $message): void
{
    $_SESSION['_flashes'][] = ['type' => $type, 'message' => $message];
}

function get_flashes(): array
{
    $flashes = $_SESSION['_flashes'] ?? [];
    unset($_SESSION['_flashes']);
    return $flashes;
}

function is_json_request(): bool
{
    $accept = $_SERVER['HTTP_ACCEPT'] ?? '';
    $contentType = $_SERVER['CONTENT_TYPE'] ?? '';
    $xhr = $_SERVER['HTTP_X_REQUESTED_WITH'] ?? '';
    return str_contains($accept, 'application/json')
        || str_contains($contentType, 'application/json')
        || strtolower($xhr) === 'xmlhttprequest';
}

function json_input(): array
{
    $raw = file_get_contents('php://input');
    if (!$raw) {
        return $_POST;
    }
    $decoded = json_decode($raw, true);
    return is_array($decoded) ? $decoded : $_POST;
}

function json_response(array $data, int $status = 200): never
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

function current_user(?bool $reset = false): ?array
{
    static $cached = null;
    if ($reset) {
        $cached = null;
        return null;
    }
    if (empty($_SESSION['user_id'])) {
        return null;
    }
    if ($cached !== null && (int) $cached['id'] === (int) $_SESSION['user_id']) {
        return $cached;
    }

    $row = Database::fetch(
        'SELECT u.*, o.name AS organization, o.org_code, o.plan_id, o.storage_used_mb, o.ai_tokens_used,
                p.name AS plan_name, p.storage_limit_gb, p.ai_token_limit, p.participants_limit
         FROM users u
         JOIN organizations o ON o.id = u.organization_id
         LEFT JOIN subscription_plans p ON p.id = o.plan_id
         WHERE u.id = ? LIMIT 1',
        [(int) $_SESSION['user_id']]
    );

    if (!$row) {
        return null;
    }

    $row['avatar_initials'] = initials($row['name']);
    $row['title'] = $row['job_title'] ?: $row['role'];
    $row['is_super_admin'] = ($row['role'] === 'Super Admin');
    $cached = $row;
    return $cached;
}

function initials(string $name): string
{
    $parts = preg_split('/\s+/', trim($name)) ?: ['U'];
    $first = strtoupper(substr($parts[0] ?? 'U', 0, 1));
    $last = count($parts) > 1 ? strtoupper(substr($parts[count($parts) - 1], 0, 1)) : '';
    return $first . $last;
}

function time_ago(string $datetime): string
{
    $ts = strtotime($datetime);
    if (!$ts) {
        return $datetime;
    }
    $diff = time() - $ts;
    if ($diff < 60) return 'Just now';
    if ($diff < 3600) return floor($diff / 60) . ' min ago';
    if ($diff < 86400) return floor($diff / 3600) . ' hrs ago';
    return date('M j, Y', $ts);
}
