<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Helpers\Csrf;
use App\Helpers\Database;
use App\Helpers\View;
use App\Models\Notification;
use App\Models\Organization;
use App\Models\SystemLog;
use App\Models\User;

class AuthController
{
    public function login(): void
    {
        if (!empty($_SESSION['user_id'])) {
            redirect_to('/dashboard');
        }
        View::render('auth/login', ['pageTitle' => 'Sign In'], 'layouts/auth');
    }

    public function handleLogin(): void
    {
        Csrf::verifyOrFail();
        $email = trim((string) ($_POST['email'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');

        if ($email === '' || $password === '') {
            flash('danger', 'Please enter both email and password.');
            redirect_to('/login');
        }

        $user = User::findByEmail($email);
        if (!$user || !password_verify($password, $user['password_hash'])) {
            SystemLog::record(null, 'Failed Login', $email, 'Invalid email or password attempt', 'Warning');
            flash('danger', 'Invalid email or password.');
            redirect_to('/login');
        }

        if ($user['status'] !== 'Active') {
            flash('warning', 'Your account is ' . $user['status'] . '. Contact your organization admin.');
            redirect_to('/login');
        }

        session_regenerate_id(true);
        $_SESSION['user_id'] = (int) $user['id'];
        Database::execute('UPDATE users SET last_active_at = CURRENT_TIMESTAMP WHERE id = ?', [(int) $user['id']]);
        SystemLog::record((int) $user['organization_id'], 'Login Log', $user['name'], 'Signed in with password', 'Info');

        flash('success', 'Welcome back, ' . $user['name'] . '!');
        redirect_to('/dashboard');
    }

    public function register(): void
    {
        View::render('auth/register', ['pageTitle' => 'Create Workspace Account'], 'layouts/auth');
    }

    public function handleRegister(): void
    {
        Csrf::verifyOrFail();
        $name = trim((string) ($_POST['name'] ?? ''));
        $email = trim((string) ($_POST['email'] ?? ''));
        $company = trim((string) ($_POST['company'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');
        $confirm = (string) ($_POST['confirm_password'] ?? '');

        if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $company === '' || strlen($password) < 8) {
            flash('danger', 'Please fill in all fields (password min 8 characters).');
            redirect_to('/register');
        }
        if ($password !== $confirm) {
            flash('danger', 'Passwords do not match.');
            redirect_to('/register');
        }
        if (User::findByEmail($email)) {
            flash('danger', 'An account with that email already exists.');
            redirect_to('/register');
        }

        $orgId = Organization::create([
            'name' => $company,
            'owner_name' => $name,
            'plan_id' => 2,
        ]);

        $userId = User::create([
            'organization_id' => $orgId,
            'name' => $name,
            'email' => $email,
            'password' => $password,
            'role' => 'Organization Owner',
            'department' => 'Executive',
            'job_title' => 'Workspace Owner',
            'status' => 'Active',
        ]);

        Database::insert(
            'INSERT INTO notifications (organization_id, user_id, type, title, body, icon, color, action_url) VALUES (?,?,?,?,?,?,?,?)',
            [$orgId, $userId, 'Organization Invitation', 'Welcome to MeetMind AI!', 'Your workspace "' . $company . '" is ready.', 'sparkles', '#5146E5', '/dashboard']
        );
        SystemLog::record($orgId, 'Login Log', $name, 'Registered new workspace ' . $company, 'Success');

        session_regenerate_id(true);
        $_SESSION['user_id'] = $userId;
        $_SESSION['pending_verify_email'] = $email;
        flash('success', 'Workspace created! Please verify your email.');
        redirect_to('/verify-email');
    }

    public function forgotPassword(): void
    {
        View::render('auth/forgot-password', ['pageTitle' => 'Forgot Password'], 'layouts/auth');
    }

    public function handleForgotPassword(): void
    {
        Csrf::verifyOrFail();
        $email = trim((string) ($_POST['email'] ?? ''));
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            flash('danger', 'Enter a valid email address.');
            redirect_to('/forgot-password');
        }
        $token = bin2hex(random_bytes(24));
        $expires = date('Y-m-d H:i:s', time() + 3600);
        if (User::findByEmail($email)) {
            Database::insert('INSERT INTO password_resets (email, token, expires_at) VALUES (?,?,?)', [$email, $token, $expires]);
            flash('success', 'Reset token created. Proceeding to password reset.');
            redirect_to('/reset-password?token=' . urlencode($token));
        }
        flash('primary', 'If that email exists, a reset link has been generated.');
        redirect_to('/login');
    }

    public function resetPassword(): void
    {
        $token = trim((string) ($_GET['token'] ?? ''));
        View::render('auth/reset-password', ['pageTitle' => 'Reset Password', 'token' => $token], 'layouts/auth');
    }

    public function handleResetPassword(): void
    {
        Csrf::verifyOrFail();
        $token = trim((string) ($_POST['token'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');
        $confirm = (string) ($_POST['confirm_password'] ?? '');

        if (strlen($password) < 8 || $password !== $confirm) {
            flash('danger', 'Passwords must match and be at least 8 characters.');
            redirect_to('/reset-password?token=' . urlencode($token));
        }

        $row = Database::fetch(
            'SELECT * FROM password_resets WHERE token = ? AND used_at IS NULL AND expires_at >= CURRENT_TIMESTAMP LIMIT 1',
            [$token]
        );
        if (!$row) {
            flash('danger', 'Invalid or expired password reset token.');
            redirect_to('/forgot-password');
        }

        Database::execute('UPDATE users SET password_hash = ? WHERE email = ?', [password_hash($password, PASSWORD_DEFAULT), $row['email']]);
        Database::execute('UPDATE password_resets SET used_at = CURRENT_TIMESTAMP WHERE id = ?', [(int) $row['id']]);
        flash('success', 'Password updated successfully. Please sign in.');
        redirect_to('/login');
    }

    public function verifyEmail(): void
    {
        $email = $_SESSION['pending_verify_email'] ?? (current_user()['email'] ?? '');
        View::render('auth/verify-email', ['pageTitle' => 'Verify Your Email', 'email' => $email], 'layouts/auth');
    }

    public function handleVerifyEmail(): void
    {
        Csrf::verifyOrFail();
        if (!empty($_SESSION['user_id'])) {
            Database::execute('UPDATE users SET email_verified_at = CURRENT_TIMESTAMP WHERE id = ?', [(int) $_SESSION['user_id']]);
        }
        unset($_SESSION['pending_verify_email']);
        flash('success', 'Email verified successfully!');
        redirect_to('/dashboard');
    }

    public function acceptInvitation(): void
    {
        $token = trim((string) ($_GET['token'] ?? ''));
        $invite = $token ? Database::fetch(
            'SELECT i.*, o.name AS org_name FROM organization_invitations i JOIN organizations o ON o.id = i.organization_id WHERE i.token = ? AND i.accepted_at IS NULL LIMIT 1',
            [$token]
        ) : null;
        View::render('auth/accept-invitation', ['pageTitle' => 'Accept Organization Invitation', 'invite' => $invite, 'token' => $token], 'layouts/auth');
    }

    public function handleAcceptInvitation(): void
    {
        Csrf::verifyOrFail();
        $token = trim((string) ($_POST['token'] ?? ''));
        $name = trim((string) ($_POST['name'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');

        $invite = Database::fetch('SELECT * FROM organization_invitations WHERE token = ? AND accepted_at IS NULL LIMIT 1', [$token]);
        if (!$invite || $name === '' || strlen($password) < 8) {
            flash('danger', 'Invalid invitation or password too short.');
            redirect_to('/accept-invitation?token=' . urlencode($token));
        }

        $existing = User::findByEmail($invite['email']);
        if ($existing) {
            Database::execute('UPDATE users SET name = ?, password_hash = ?, status = "Active", email_verified_at = CURRENT_TIMESTAMP WHERE id = ?', [$name, password_hash($password, PASSWORD_DEFAULT), (int) $existing['id']]);
            $userId = (int) $existing['id'];
        } else {
            $userId = User::create([
                'organization_id' => (int) $invite['organization_id'],
                'name' => $name,
                'email' => $invite['email'],
                'password' => $password,
                'role' => $invite['role'],
                'department' => $invite['department'] ?: 'General',
                'status' => 'Active',
            ]);
        }
        Database::execute('UPDATE organization_invitations SET accepted_at = CURRENT_TIMESTAMP WHERE id = ?', [(int) $invite['id']]);

        session_regenerate_id(true);
        $_SESSION['user_id'] = $userId;
        flash('success', 'Welcome to the organization!');
        redirect_to('/dashboard');
    }

    public function logout(): void
    {
        $u = current_user();
        if ($u) {
            SystemLog::record((int) $u['organization_id'], 'Login Log', $u['name'], 'Logged out', 'Info');
        }
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
        }
        session_destroy();
        redirect_to('/login');
    }
}
