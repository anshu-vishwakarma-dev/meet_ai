<?php

declare(strict_types=1);

namespace App\Middleware;

class AuthMiddleware
{
    public static function check(): void
    {
        if (empty($_SESSION['user_id'])) {
            if (is_json_request()) {
                json_response(['ok' => false, 'error' => 'Authentication required.'], 401);
            }
            redirect_to('/login');
        }
        $user = current_user();
        if (!$user || ($user['status'] ?? '') !== 'Active') {
            $_SESSION = [];
            redirect_to('/login');
        }
    }

    public static function requireRole(array $allowedRoles): void
    {
        self::check();
        $user = current_user();
        if (!in_array($user['role'], $allowedRoles, true)) {
            if (is_json_request()) {
                json_response(['ok' => false, 'error' => 'Forbidden: insufficient role permissions.'], 403);
            }
            http_response_code(403);
            \App\Helpers\View::render('layouts/error', [
                'pageTitle' => 'Access Denied',
                'code' => 403,
                'message' => 'You do not have permission to access this area.',
            ], null);
            exit;
        }
    }
}
