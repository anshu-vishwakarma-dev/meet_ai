-- MeetMind AI Complete Relational Schema (MySQL 8 / MariaDB)
CREATE DATABASE IF NOT EXISTS meetmind_ai CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE meetmind_ai;

CREATE TABLE IF NOT EXISTS subscription_plans (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(40) NOT NULL UNIQUE,
    name VARCHAR(100) NOT NULL,
    price_monthly DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    meetings_limit VARCHAR(60) NOT NULL DEFAULT 'Unlimited',
    participants_limit INT UNSIGNED NOT NULL DEFAULT 100,
    storage_limit_gb INT UNSIGNED NOT NULL DEFAULT 100,
    ai_token_limit BIGINT UNSIGNED NOT NULL DEFAULT 2000000,
    features_json JSON NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS organizations (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    org_code VARCHAR(32) NOT NULL UNIQUE,
    name VARCHAR(160) NOT NULL,
    slug VARCHAR(160) NOT NULL UNIQUE,
    plan_id BIGINT UNSIGNED NULL,
    owner_name VARCHAR(140) NULL,
    storage_used_mb DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    ai_tokens_used BIGINT UNSIGNED NOT NULL DEFAULT 0,
    status ENUM('Active','Suspended') NOT NULL DEFAULT 'Active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_org_plan FOREIGN KEY (plan_id) REFERENCES subscription_plans(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS users (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    organization_id BIGINT UNSIGNED NOT NULL,
    name VARCHAR(140) NOT NULL,
    email VARCHAR(190) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('Organization Owner','Organization Admin','Manager','Member','Super Admin') NOT NULL DEFAULT 'Member',
    department VARCHAR(100) NULL,
    job_title VARCHAR(120) NULL,
    phone VARCHAR(40) NULL,
    timezone VARCHAR(64) NOT NULL DEFAULT 'Asia/Kolkata',
    avatar_color VARCHAR(20) NOT NULL DEFAULT '#5146E5',
    can_record TINYINT(1) NOT NULL DEFAULT 1,
    can_ai TINYINT(1) NOT NULL DEFAULT 1,
    email_verified_at TIMESTAMP NULL,
    status ENUM('Active','Invited','Inactive') NOT NULL DEFAULT 'Active',
    last_active_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_user_org FOREIGN KEY (organization_id) REFERENCES organizations(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS organization_invitations (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    organization_id BIGINT UNSIGNED NOT NULL,
    email VARCHAR(190) NOT NULL,
    role ENUM('Organization Admin','Manager','Member') NOT NULL DEFAULT 'Member',
    department VARCHAR(100) NULL,
    token VARCHAR(128) NOT NULL UNIQUE,
    invited_by BIGINT UNSIGNED NULL,
    accepted_at TIMESTAMP NULL,
    expires_at TIMESTAMP NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_invite_org FOREIGN KEY (organization_id) REFERENCES organizations(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS password_resets (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(190) NOT NULL,
    token VARCHAR(128) NOT NULL UNIQUE,
    expires_at TIMESTAMP NOT NULL,
    used_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_pr_email (email)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS meetings (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    organization_id BIGINT UNSIGNED NOT NULL,
    meeting_code VARCHAR(32) NOT NULL UNIQUE,
    host_id BIGINT UNSIGNED NOT NULL,
    title VARCHAR(220) NOT NULL,
    description TEXT NULL,
    department VARCHAR(100) NULL,
    meeting_date DATE NOT NULL,
    start_time TIME NOT NULL,
    end_time TIME NOT NULL,
    timezone VARCHAR(64) NOT NULL DEFAULT 'Asia/Kolkata',
    duration_minutes INT UNSIGNED NOT NULL DEFAULT 45,
    status ENUM('Upcoming','In Progress','Completed','Cancelled','Draft') NOT NULL DEFAULT 'Upcoming',
    ai_summary_status ENUM('Scheduled','Live Capturing','Processing','Ready','Unavailable') NOT NULL DEFAULT 'Scheduled',
    invite_link VARCHAR(255) NOT NULL,
    meeting_password VARCHAR(64) NULL,
    waiting_room TINYINT(1) NOT NULL DEFAULT 1,
    recording_enabled TINYINT(1) NOT NULL DEFAULT 1,
    ai_notes_enabled TINYINT(1) NOT NULL DEFAULT 1,
    is_archived TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_meeting_org FOREIGN KEY (organization_id) REFERENCES organizations(id) ON DELETE CASCADE,
    CONSTRAINT fk_meeting_host FOREIGN KEY (host_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS meeting_participants (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    meeting_id BIGINT UNSIGNED NOT NULL,
    user_id BIGINT UNSIGNED NULL,
    guest_name VARCHAR(140) NULL,
    guest_email VARCHAR(190) NULL,
    participant_role ENUM('Host','Co-Host','Participant') NOT NULL DEFAULT 'Participant',
    joined_at TIMESTAMP NULL,
    left_at TIMESTAMP NULL,
    CONSTRAINT fk_mp_meeting FOREIGN KEY (meeting_id) REFERENCES meetings(id) ON DELETE CASCADE,
    CONSTRAINT fk_mp_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS recordings (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    organization_id BIGINT UNSIGNED NOT NULL,
    meeting_id BIGINT UNSIGNED NOT NULL,
    file_path VARCHAR(255) NOT NULL,
    file_size_mb DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    duration_seconds INT UNSIGNED NOT NULL DEFAULT 0,
    status ENUM('Processing','Ready','Failed') NOT NULL DEFAULT 'Processing',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_rec_org FOREIGN KEY (organization_id) REFERENCES organizations(id) ON DELETE CASCADE,
    CONSTRAINT fk_rec_meeting FOREIGN KEY (meeting_id) REFERENCES meetings(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS transcripts (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    organization_id BIGINT UNSIGNED NOT NULL,
    meeting_id BIGINT UNSIGNED NOT NULL,
    speaker_name VARCHAR(140) NOT NULL,
    speaker_color VARCHAR(20) NOT NULL DEFAULT '#5146E5',
    timestamp_label VARCHAR(16) NOT NULL,
    timestamp_seconds INT UNSIGNED NOT NULL DEFAULT 0,
    language_code VARCHAR(10) NOT NULL DEFAULT 'EN',
    is_important TINYINT(1) NOT NULL DEFAULT 0,
    spoken_text TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_tr_org FOREIGN KEY (organization_id) REFERENCES organizations(id) ON DELETE CASCADE,
    CONSTRAINT fk_tr_meeting FOREIGN KEY (meeting_id) REFERENCES meetings(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS ai_summaries (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    organization_id BIGINT UNSIGNED NOT NULL,
    meeting_id BIGINT UNSIGNED NOT NULL UNIQUE,
    sentiment VARCHAR(100) NULL,
    executive_summary TEXT NOT NULL,
    discussion_points_json JSON NULL,
    decisions_json JSON NULL,
    follow_ups_json JSON NULL,
    questions_json JSON NULL,
    suggested_actions_json JSON NULL,
    tokens_used INT UNSIGNED NOT NULL DEFAULT 0,
    generated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_ai_org FOREIGN KEY (organization_id) REFERENCES organizations(id) ON DELETE CASCADE,
    CONSTRAINT fk_ai_meeting FOREIGN KEY (meeting_id) REFERENCES meetings(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS tasks (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    organization_id BIGINT UNSIGNED NOT NULL,
    task_code VARCHAR(32) NOT NULL UNIQUE,
    meeting_id BIGINT UNSIGNED NULL,
    title VARCHAR(220) NOT NULL,
    description TEXT NULL,
    assigned_to BIGINT UNSIGNED NULL,
    priority ENUM('Low','Medium','High') NOT NULL DEFAULT 'Medium',
    due_date DATE NULL,
    status ENUM('To Do','In Progress','Review','Completed') NOT NULL DEFAULT 'To Do',
    created_by_label VARCHAR(120) NOT NULL DEFAULT 'MeetMind AI',
    is_ai_approved TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_task_org FOREIGN KEY (organization_id) REFERENCES organizations(id) ON DELETE CASCADE,
    CONSTRAINT fk_task_meeting FOREIGN KEY (meeting_id) REFERENCES meetings(id) ON DELETE SET NULL,
    CONSTRAINT fk_task_assignee FOREIGN KEY (assigned_to) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS task_comments (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    task_id BIGINT UNSIGNED NOT NULL,
    user_id BIGINT UNSIGNED NOT NULL,
    comment_text TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_tc_task FOREIGN KEY (task_id) REFERENCES tasks(id) ON DELETE CASCADE,
    CONSTRAINT fk_tc_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS notifications (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    organization_id BIGINT UNSIGNED NOT NULL,
    user_id BIGINT UNSIGNED NOT NULL,
    type VARCHAR(80) NOT NULL,
    title VARCHAR(220) NOT NULL,
    body TEXT NULL,
    icon VARCHAR(40) NOT NULL DEFAULT 'bell',
    color VARCHAR(20) NOT NULL DEFAULT '#5146E5',
    action_url VARCHAR(255) NOT NULL DEFAULT '/notifications',
    is_read TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_notif_org FOREIGN KEY (organization_id) REFERENCES organizations(id) ON DELETE CASCADE,
    CONSTRAINT fk_notif_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS payments (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    organization_id BIGINT UNSIGNED NOT NULL,
    invoice_number VARCHAR(64) NOT NULL UNIQUE,
    plan_name VARCHAR(80) NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    payment_method VARCHAR(80) NOT NULL,
    status ENUM('Paid','Pending','Failed','Refunded') NOT NULL DEFAULT 'Paid',
    paid_at DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_pay_org FOREIGN KEY (organization_id) REFERENCES organizations(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS system_logs (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    organization_id BIGINT UNSIGNED NULL,
    category VARCHAR(60) NOT NULL,
    actor VARCHAR(140) NOT NULL,
    detail TEXT NOT NULL,
    level ENUM('Info','Success','Warning','Error') NOT NULL DEFAULT 'Info',
    ip_address VARCHAR(45) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
