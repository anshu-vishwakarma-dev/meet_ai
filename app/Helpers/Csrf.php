<?php

declare(strict_types=1);

namespace App\Helpers;

class Csrf
{
    public static function token(): string
    {
        if (empty($_SESSION['_csrf_token'])) {
            $_SESSION['_csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['_csrf_token'];
    }

    public static function field(): string
    {
        return '<input type="hidden" name="_csrf" value="' . e(self::token()) . '">';
    }

    public static function verify(): bool
    {
        $provided = $_POST['_csrf'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
        $expected = $_SESSION['_csrf_token'] ?? '';
        return $expected !== '' && is_string($provided) && hash_equals($expected, $provided);
    }

    public static function verifyOrFail(): void
    {
        if (!self::verify()) {
            if (is_json_request()) {
                json_response(['ok' => false, 'error' => 'Invalid or expired CSRF token. Refresh the page.'], 419);
            }
            http_response_code(419);
            exit('419 Page Expired: Invalid CSRF token.');
        }
    }
}
