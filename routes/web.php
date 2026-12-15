<?php

declare(strict_types=1);

use App\Controllers\AuthController;
use App\Controllers\DashboardController;
use App\Controllers\IntelligenceController;
use App\Controllers\MeetingController;
use App\Controllers\MeetingRoomController;
use App\Controllers\SuperAdminController;
use App\Controllers\WorkspaceController;

/** @var \App\Helpers\Router $router */

// Default entry -> Dashboard (or /login when unauthenticated in Phase 12)
$router->get('/', [DashboardController::class, 'index']);

// Authentication
$router->get('/login', [AuthController::class, 'login']);
$router->get('/register', [AuthController::class, 'register']);
$router->get('/forgot-password', [AuthController::class, 'forgotPassword']);
$router->get('/reset-password', [AuthController::class, 'resetPassword']);
$router->get('/verify-email', [AuthController::class, 'verifyEmail']);
$router->get('/accept-invitation', [AuthController::class, 'acceptInvitation']);
$router->get('/switch-role', [AuthController::class, 'switchRole']);
$router->get('/logout', [AuthController::class, 'logout']);

// Workspace
$router->get('/dashboard', [DashboardController::class, 'index']);
$router->get('/meetings', [MeetingController::class, 'index']);
$router->get('/meetings/create', [MeetingController::class, 'create']);
$router->get('/meetings/show', [MeetingController::class, 'show']);
$router->get('/meetings/instant', [MeetingController::class, 'instant']);
$router->get('/calendar', [WorkspaceController::class, 'calendar']);
$router->get('/team', [WorkspaceController::class, 'team']);

// AI Intelligence
$router->get('/ai-notes', [IntelligenceController::class, 'aiNotes']);
$router->get('/transcripts', [IntelligenceController::class, 'transcripts']);
$router->get('/tasks', [IntelligenceController::class, 'tasks']);
$router->get('/library', [IntelligenceController::class, 'library']);

// Management
$router->get('/reports', [WorkspaceController::class, 'reports']);
$router->get('/subscription', [WorkspaceController::class, 'subscription']);
$router->get('/notifications', [WorkspaceController::class, 'notifications']);
$router->get('/settings', [WorkspaceController::class, 'settings']);

// Live Meeting Room
$router->get('/meeting-room/prejoin', [MeetingRoomController::class, 'prejoin']);
$router->get('/meeting-room/live', [MeetingRoomController::class, 'live']);
$router->get('/meeting-room/ended', [MeetingRoomController::class, 'ended']);

// Super Admin Panel
$router->get('/admin', [SuperAdminController::class, 'dashboard']);
$router->get('/admin/organizations', [SuperAdminController::class, 'organizations']);
$router->get('/admin/users', [SuperAdminController::class, 'users']);
$router->get('/admin/meetings', [SuperAdminController::class, 'meetings']);
$router->get('/admin/plans', [SuperAdminController::class, 'plans']);
$router->get('/admin/payments', [SuperAdminController::class, 'payments']);
$router->get('/admin/ai-usage', [SuperAdminController::class, 'aiUsage']);
$router->get('/admin/storage', [SuperAdminController::class, 'storage']);
$router->get('/admin/logs', [SuperAdminController::class, 'logs']);
$router->get('/admin/reports', [SuperAdminController::class, 'reports']);
$router->get('/admin/settings', [SuperAdminController::class, 'settings']);
