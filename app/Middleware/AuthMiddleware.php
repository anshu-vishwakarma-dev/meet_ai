<?php

declare(strict_types=1);

namespace App\Middleware;

class AuthMiddleware
{
    public static function requireRole(array $allowedRoles): void
    {
        $user = current_user();
        if (!in_array($user['role'], $allowedRoles, true)) {
            http_response_code(403);
            exit('403 Forbidden: Insufficient permissions.');
        }
    }
}
