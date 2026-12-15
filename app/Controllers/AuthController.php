<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Helpers\View;

class AuthController
{
    public function login(): void
    {
        View::render('auth/login', ['pageTitle' => 'Sign In'], 'layouts/auth');
    }

    public function register(): void
    {
        View::render('auth/register', ['pageTitle' => 'Create Workspace Account'], 'layouts/auth');
    }

    public function forgotPassword(): void
    {
        View::render('auth/forgot-password', ['pageTitle' => 'Forgot Password'], 'layouts/auth');
    }

    public function resetPassword(): void
    {
        View::render('auth/reset-password', ['pageTitle' => 'Reset Password'], 'layouts/auth');
    }

    public function verifyEmail(): void
    {
        View::render('auth/verify-email', ['pageTitle' => 'Verify Your Email'], 'layouts/auth');
    }

    public function acceptInvitation(): void
    {
        View::render('auth/accept-invitation', ['pageTitle' => 'Accept Organization Invitation'], 'layouts/auth');
    }

    public function switchRole(): void
    {
        $role = $_GET['role'] ?? 'Organization Owner';
        $allowed = ['Organization Owner', 'Organization Admin', 'Manager', 'Member', 'Super Admin'];
        if (in_array($role, $allowed, true)) {
            $_SESSION['demo_role'] = $role;
        }
        if ($role === 'Super Admin') {
            redirect_to('/admin');
        }
        redirect_to('/dashboard');
    }

    public function logout(): void
    {
        $_SESSION = [];
        redirect_to('/login');
    }
}
