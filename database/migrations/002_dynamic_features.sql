-- MeetMind AI Dynamic Features Schema (Chat, User Preferences, Global Settings)
USE meetmind_ai;

CREATE TABLE IF NOT EXISTS meeting_chat_messages (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    meeting_id BIGINT UNSIGNED NOT NULL,
    user_id BIGINT UNSIGNED NULL,
    sender_name VARCHAR(140) NOT NULL,
    sender_initials VARCHAR(8) NOT NULL,
    sender_color VARCHAR(20) NOT NULL DEFAULT '#5146E5',
    message_text TEXT NOT NULL,
    attachment_name VARCHAR(255) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_mcm_meeting FOREIGN KEY (meeting_id) REFERENCES meetings(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS user_preferences (
    user_id BIGINT UNSIGNED PRIMARY KEY,
    default_mic VARCHAR(140) NOT NULL DEFAULT 'Default Built-in Array',
    default_camera VARCHAR(140) NOT NULL DEFAULT 'Integrated HD Webcam',
    default_duration INT UNSIGNED NOT NULL DEFAULT 45,
    waiting_room_default TINYINT(1) NOT NULL DEFAULT 1,
    auto_record_default TINYINT(1) NOT NULL DEFAULT 1,
    ai_notes_enabled TINYINT(1) NOT NULL DEFAULT 1,
    summary_language VARCHAR(60) NOT NULL DEFAULT 'English (US)',
    diarization_mode VARCHAR(60) NOT NULL DEFAULT 'High Precision Speaker Labels',
    email_notifications TINYINT(1) NOT NULL DEFAULT 1,
    inapp_notifications TINYINT(1) NOT NULL DEFAULT 1,
    meeting_reminders TINYINT(1) NOT NULL DEFAULT 1,
    task_notifications TINYINT(1) NOT NULL DEFAULT 1,
    theme_mode ENUM('light','dark','system') NOT NULL DEFAULT 'light',
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_up_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS global_settings (
    setting_key VARCHAR(100) PRIMARY KEY,
    setting_value TEXT NOT NULL,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;
