<?php

declare(strict_types=1);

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
    $dir = rtrim(dirname($scriptName), '/');
    if ($dir === '' || $dir === '.') {
        return '';
    }
    // If accessed via root .htaccess rewriting into /public, keep clean prefix
    $requestUri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    if (str_ends_with($dir, '/public') && !str_starts_with($requestUri, $dir)) {
        $dir = substr($dir, 0, -strlen('/public'));
    }
    return $dir === '/' ? '' : $dir;
}

function url(string $path = '/'): string
{
    $prefix = base_url_prefix();
    $clean = '/' . ltrim($path, '/');
    return ($prefix ?: '') . ($clean === '/' && $prefix ? '/' : $clean);
}

function asset(string $path): string
{
    $prefix = base_url_prefix();
    $clean = '/assets/' . ltrim($path, '/');
    if (str_ends_with($prefix, '/meet') && !str_ends_with($prefix, '/public')) {
        // Root .htaccess rewrites /meet/assets/... -> /meet/public/assets/...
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

function current_user(): array
{
    $role = $_SESSION['demo_role'] ?? 'Organization Owner';
    return [
        'id' => 1,
        'name' => $_SESSION['demo_name'] ?? 'Aarav Mehta',
        'email' => $_SESSION['demo_email'] ?? 'aarav.mehta@acmelabs.io',
        'role' => $role,
        'title' => $role === 'Super Admin' ? 'Platform Administrator' : 'VP of Product',
        'organization' => $_SESSION['demo_org'] ?? 'Acme Labs Inc.',
        'avatar_initials' => 'AM',
        'avatar_color' => '#5146E5',
        'timezone' => 'Asia/Kolkata (UTC+05:30)',
        'is_super_admin' => ($role === 'Super Admin'),
    ];
}

function initials(string $name): string
{
    $parts = preg_split('/\s+/', trim($name)) ?: ['U'];
    $first = strtoupper(substr($parts[0] ?? 'U', 0, 1));
    $last = count($parts) > 1 ? strtoupper(substr($parts[count($parts) - 1], 0, 1)) : '';
    return $first . $last;
}
