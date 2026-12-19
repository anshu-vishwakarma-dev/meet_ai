<?php

declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/app/Helpers/functions.php';
load_env(base_path('.env'));
require_once base_path('app/Helpers/Database.php');

use App\Helpers\Database;

$reset = in_array('--reset', $argv ?? [], true);

echo "Running MeetMind AI migration & clean setup...\n";

foreach (['001_initial_schema.sql', '002_dynamic_features.sql', '003_whatsapp_notifications.sql', '004_polls_recordings_attachments.sql'] as $file) {
    $sql = file_get_contents(base_path('database/migrations/' . $file));
    $serverConn = Database::serverConn();
    foreach (array_filter(array_map('trim', explode(';', $sql))) as $stmt) {
        if ($stmt !== '') {
            $serverConn->query($stmt);
        }
    }
    $serverConn->close();
}

// Safely ensure WhatsApp columns exist on meetings
$colsRes = Database::conn()->query("SHOW COLUMNS FROM meetings LIKE 'whatsapp_numbers'");
if ($colsRes && $colsRes->num_rows === 0) {
    Database::conn()->query("ALTER TABLE meetings ADD COLUMN whatsapp_numbers TEXT NULL AFTER ai_notes_enabled, ADD COLUMN whatsapp_channel_id VARCHAR(120) NULL AFTER whatsapp_numbers, ADD COLUMN whatsapp_notify TINYINT(1) NOT NULL DEFAULT 1 AFTER whatsapp_channel_id");
}

// Always sync global_settings from .env
$defaults = [
    ['livekit_url', $_ENV['LIVEKIT_URL'] ?? 'wss://media.meetmind.ai'],
    ['gemini_model', $_ENV['GEMINI_MODEL'] ?? 'gemini-3.5-flash-lite'],
    ['max_retention_days', '90'],
    ['enforce_strong_auth', '1'],
    ['wapzapp_base_url', $_ENV['WAPZAPP_BASE_URL'] ?? 'https://wapzapp.itways.in/api'],
    ['wapzapp_api_key', $_ENV['WAPZAPP_API_KEY'] ?? ''],
    ['wapzapp_session_token', $_ENV['WAPZAPP_SESSION_TOKEN'] ?? ''],
    ['wapzapp_username', $_ENV['WAPZAPP_USERNAME'] ?? ''],
    ['wapzapp_channel_id', $_ENV['WAPZAPP_CHANNEL_ID'] ?? ''],
    ['wapzapp_enabled', ($_ENV['WAPZAPP_ENABLED'] ?? 'true') === 'true' ? '1' : '0'],
];
foreach ($defaults as [$k, $v]) {
    Database::execute(
        'INSERT INTO global_settings (setting_key, setting_value) VALUES (?,?) ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)',
        [$k, $v]
    );
}

if ($reset) {
    echo "Resetting existing records...\n";
    Database::conn()->query('SET FOREIGN_KEY_CHECKS = 0');
    foreach ([
        'meeting_chat_messages', 'task_comments', 'tasks', 'ai_summaries', 'transcripts',
        'recordings', 'meeting_participants', 'meetings', 'notifications', 'payments',
        'system_logs', 'organization_invitations', 'password_resets', 'user_preferences',
        'users', 'organizations', 'subscription_plans'
    ] as $tbl) {
        Database::conn()->query("TRUNCATE TABLE {$tbl}");
    }
    Database::conn()->query('SET FOREIGN_KEY_CHECKS = 1');
}

$existingUsers = Database::fetch('SELECT COUNT(*) AS cnt FROM users');
if (($existingUsers['cnt'] ?? 0) > 0) {
    echo "Database already initialized. Pass --reset to reinitialize.\n";
    exit(0);
}

// 1. Subscription Plans
$plans = [
    ['PLN-01', 'Starter', 19.00, '50 / mo', 15, 20, 250000, json_encode(['ai_notes' => true, 'recording' => true])],
    ['PLN-02', 'Business Pro', 49.00, 'Unlimited', 100, 100, 2000000, json_encode(['ai_notes' => true, 'recording' => true, 'analytics' => true])],
    ['PLN-03', 'Enterprise', 149.00, 'Unlimited', 500, 500, 10000000, json_encode(['ai_notes' => true, 'recording' => true, 'analytics' => true, 'sso' => true])],
];
$planIds = [];
foreach ($plans as $p) {
    $planIds[$p[0]] = Database::insert(
        'INSERT INTO subscription_plans (code, name, price_monthly, meetings_limit, participants_limit, storage_limit_gb, ai_token_limit, features_json) VALUES (?,?,?,?,?,?,?,?)',
        $p
    );
}

// 2. Owner Organization (Anvi Workspace)
$orgId = Database::insert(
    'INSERT INTO organizations (org_code, name, slug, plan_id, owner_name, storage_used_mb, ai_tokens_used, status) VALUES (?,?,?,?,?,?,?,?)',
    ['ORG-01', 'Anvi Workspace', 'anvi-workspace', $planIds['PLN-03'], 'Anvi', 0.00, 0, 'Active']
);

// 3. Primary Owner Account (Anvi)
$passwordHash = password_hash('Anvi@2026', PASSWORD_DEFAULT);
$userId = Database::insert(
    'INSERT INTO users (organization_id, name, email, password_hash, role, department, job_title, phone, timezone, avatar_color, can_record, can_ai, email_verified_at, status, last_active_at) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,CURRENT_TIMESTAMP,?,CURRENT_TIMESTAMP)',
    [
        $orgId,
        'Anvi',
        'anshuvishwakarm1111@gmail.com',
        $passwordHash,
        'Super Admin',
        'Management',
        'Workspace Owner',
        '8090910253',
        'Asia/Kolkata',
        '#5146E5',
        1,
        1,
        'Active',
    ]
);

Database::execute('INSERT IGNORE INTO user_preferences (user_id) VALUES (?)', [$userId]);

echo "Clean database setup complete for Anvi (anshuvishwakarm1111@gmail.com).\n";
