<?php

declare(strict_types=1);

use App\Controllers\AuthController;
use App\Controllers\DashboardController;
use App\Controllers\IntelligenceController;
use App\Controllers\MeetingController;
use App\Controllers\MeetingRoomController;
use App\Controllers\PublicController;
use App\Controllers\SuperAdminController;
use App\Controllers\WorkspaceController;

/** @var \App\Helpers\Router $router */

// Public Landing Page & Guest Meeting Join/Schedule
$router->get('/', [PublicController::class, 'landing']);
$router->get('/home', [PublicController::class, 'landing']);
$router->post('/public-meeting/schedule', [PublicController::class, 'schedule']);
$router->post('/public-meeting/instant', [PublicController::class, 'instant']);
$router->get('/join', [PublicController::class, 'joinPrejoin']);
$router->get('/room', [PublicController::class, 'joinLive']);
$router->post('/room/chat', [PublicController::class, 'guestChat']);
$router->post('/room/upload-chat-file', [PublicController::class, 'guestUploadChatFile']);
$router->get('/room/attachment', [PublicController::class, 'guestAttachment']);
$router->get('/room/polls', [PublicController::class, 'guestPolls']);
$router->post('/room/polls/vote', [PublicController::class, 'guestVotePoll']);
$router->get('/room/ended', [PublicController::class, 'guestLeave']);

// Authentication (GET + POST)
$router->get('/login', [AuthController::class, 'login']);
$router->post('/login', [AuthController::class, 'handleLogin']);
$router->get('/register', [AuthController::class, 'register']);
$router->post('/register', [AuthController::class, 'handleRegister']);
$router->get('/forgot-password', [AuthController::class, 'forgotPassword']);
$router->post('/forgot-password', [AuthController::class, 'handleForgotPassword']);
$router->get('/reset-password', [AuthController::class, 'resetPassword']);
$router->post('/reset-password', [AuthController::class, 'handleResetPassword']);
$router->get('/verify-email', [AuthController::class, 'verifyEmail']);
$router->post('/verify-email', [AuthController::class, 'handleVerifyEmail']);
$router->get('/accept-invitation', [AuthController::class, 'acceptInvitation']);
$router->post('/accept-invitation', [AuthController::class, 'handleAcceptInvitation']);
$router->get('/logout', [AuthController::class, 'logout']);

// Workspace
$router->get('/dashboard', [DashboardController::class, 'index']);
$router->get('/meetings', [MeetingController::class, 'index']);
$router->get('/meetings/create', [MeetingController::class, 'create']);
$router->post('/meetings/create', [MeetingController::class, 'store']);
$router->get('/meetings/show', [MeetingController::class, 'show']);
$router->get('/meetings/instant', [MeetingController::class, 'instant']);
$router->post('/meetings/whatsapp', [MeetingController::class, 'sendWhatsapp']);
$router->post('/meetings/update', [MeetingController::class, 'update']);
$router->post('/meetings/cancel', [MeetingController::class, 'cancel']);
$router->post('/meetings/delete', [MeetingController::class, 'delete']);
$router->post('/meetings/reschedule', [MeetingController::class, 'reschedule']);

$router->get('/calendar', [WorkspaceController::class, 'calendar']);
$router->get('/team', [WorkspaceController::class, 'team']);
$router->post('/team/invite', [WorkspaceController::class, 'inviteMember']);
$router->post('/team/role', [WorkspaceController::class, 'updateMemberRole']);
$router->post('/team/permission', [WorkspaceController::class, 'toggleMemberPermission']);
$router->post('/team/status', [WorkspaceController::class, 'updateMemberStatus']);
$router->post('/team/delete', [WorkspaceController::class, 'deleteMember']);

// AI Intelligence
$router->get('/ai-notes', [IntelligenceController::class, 'aiNotes']);
$router->post('/ai-notes/update-summary', [IntelligenceController::class, 'updateSummary']);
$router->post('/ai-notes/generate', [IntelligenceController::class, 'generateSummary']);
$router->post('/ai-notes/approve-action', [IntelligenceController::class, 'approveAction']);
$router->post('/ai-notes/send-whatsapp', [IntelligenceController::class, 'sendSummaryWhatsapp']);

$router->get('/transcripts', [IntelligenceController::class, 'transcripts']);
$router->post('/transcripts/update', [IntelligenceController::class, 'updateTranscript']);
$router->post('/transcripts/toggle-important', [IntelligenceController::class, 'toggleTranscriptImportant']);

$router->get('/tasks', [IntelligenceController::class, 'tasks']);
$router->post('/tasks/create', [IntelligenceController::class, 'storeTask']);
$router->post('/tasks/update-status', [IntelligenceController::class, 'updateTaskStatus']);
$router->get('/tasks/comments', [IntelligenceController::class, 'getTaskComments']);
$router->post('/tasks/comment', [IntelligenceController::class, 'addTaskComment']);

$router->get('/library', [IntelligenceController::class, 'library']);
$router->post('/library/ai-search', [IntelligenceController::class, 'aiSearch']);
$router->post('/library/archive', [IntelligenceController::class, 'archiveMeeting']);

// Management
$router->get('/reports', [WorkspaceController::class, 'reports']);
$router->get('/subscription', [WorkspaceController::class, 'subscription']);
$router->post('/subscription/change', [WorkspaceController::class, 'changePlan']);
$router->get('/notifications', [WorkspaceController::class, 'notifications']);
$router->post('/notifications/mark-all-read', [WorkspaceController::class, 'markAllNotificationsRead']);
$router->get('/settings', [WorkspaceController::class, 'settings']);
$router->post('/settings/profile', [WorkspaceController::class, 'saveProfile']);
$router->post('/settings/password', [WorkspaceController::class, 'savePassword']);
$router->post('/settings/preferences', [WorkspaceController::class, 'savePreferences']);
$router->post('/settings/wapzapp', [WorkspaceController::class, 'saveWapzapp']);
$router->post('/settings/wapzapp-test', [WorkspaceController::class, 'testWapzapp']);

// Live Meeting Room
$router->get('/meeting-room/prejoin', [MeetingRoomController::class, 'prejoin']);
$router->get('/meeting-room/live', [MeetingRoomController::class, 'live']);
$router->get('/meeting-room/token', [MeetingRoomController::class, 'token']);
$router->post('/meeting-room/transcript', [MeetingRoomController::class, 'saveLiveTranscript']);
$router->post('/meeting-room/chat', [MeetingRoomController::class, 'sendChat']);
$router->post('/meeting-room/upload-chat-file', [MeetingRoomController::class, 'uploadChatFile']);
$router->get('/meeting-room/attachment', [MeetingRoomController::class, 'downloadAttachment']);
$router->get('/meeting-room/polls', [MeetingRoomController::class, 'getPolls']);
$router->post('/meeting-room/polls/create', [MeetingRoomController::class, 'createPoll']);
$router->post('/meeting-room/polls/vote', [MeetingRoomController::class, 'votePoll']);
$router->post('/meeting-room/upload-recording', [MeetingRoomController::class, 'uploadRecording']);
$router->get('/recordings/stream', [MeetingRoomController::class, 'streamRecording']);
$router->post('/meeting-room/ask-ai', [MeetingRoomController::class, 'askAi']);
$router->post('/meeting-room/end', [MeetingRoomController::class, 'endMeeting']);
$router->get('/meeting-room/ended', [MeetingRoomController::class, 'ended']);

// Super Admin Panel
$router->get('/admin', [SuperAdminController::class, 'dashboard']);
$router->get('/admin/organizations', [SuperAdminController::class, 'organizations']);
$router->post('/admin/organizations/create', [SuperAdminController::class, 'storeOrganization']);
$router->post('/admin/organizations/toggle', [SuperAdminController::class, 'toggleOrganization']);
$router->get('/admin/users', [SuperAdminController::class, 'users']);
$router->get('/admin/meetings', [SuperAdminController::class, 'meetings']);
$router->get('/admin/plans', [SuperAdminController::class, 'plans']);
$router->post('/admin/plans/create', [SuperAdminController::class, 'storePlan']);
$router->get('/admin/payments', [SuperAdminController::class, 'payments']);
$router->get('/admin/ai-usage', [SuperAdminController::class, 'aiUsage']);
$router->get('/admin/storage', [SuperAdminController::class, 'storage']);
$router->get('/admin/logs', [SuperAdminController::class, 'logs']);
$router->get('/admin/reports', [SuperAdminController::class, 'reports']);
$router->get('/admin/settings', [SuperAdminController::class, 'settings']);
$router->post('/admin/settings/save', [SuperAdminController::class, 'saveSettings']);
