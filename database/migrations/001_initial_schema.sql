-- MeetMind AI Core Schema Blueprint (Phase 12 Backend Integration)
CREATE DATABASE IF NOT EXISTS meetmind_ai CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE meetmind_ai;

CREATE TABLE IF NOT EXISTS organizations (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(160) NOT NULL,
    slug VARCHAR(160) NOT NULL UNIQUE,
    plan_id BIGINT UNSIGNED NULL,
    status ENUM('active','suspended') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS users (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    organization_id BIGINT UNSIGNED NOT NULL,
    name VARCHAR(140) NOT NULL,
    email VARCHAR(190) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('Organization Owner','Organization Admin','Manager','Member','Super Admin') DEFAULT 'Member',
    department VARCHAR(100) NULL,
    status ENUM('Active','Invited','Inactive') DEFAULT 'Active',
    timezone VARCHAR(64) DEFAULT 'UTC',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS meetings (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    organization_id BIGINT UNSIGNED NOT NULL,
    meeting_code VARCHAR(32) NOT NULL UNIQUE,
    host_id BIGINT UNSIGNED NOT NULL,
    title VARCHAR(220) NOT NULL,
    description TEXT NULL,
    scheduled_at DATETIME NOT NULL,
    duration_minutes INT DEFAULT 45,
    status ENUM('Upcoming','In Progress','Completed','Cancelled','Draft') DEFAULT 'Upcoming',
    waiting_room TINYINT(1) DEFAULT 1,
    recording_enabled TINYINT(1) DEFAULT 1,
    ai_notes_enabled TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
