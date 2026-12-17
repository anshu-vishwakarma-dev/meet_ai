-- MeetMind AI WhatsApp (Wapzapp) Integration Schema
USE meetmind_ai;

CREATE TABLE IF NOT EXISTS whatsapp_logs (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    organization_id BIGINT UNSIGNED NULL,
    meeting_id BIGINT UNSIGNED NULL,
    recipient VARCHAR(120) NOT NULL,
    send_type ENUM('direct','channel') NOT NULL DEFAULT 'direct',
    message_text TEXT NOT NULL,
    http_status INT NOT NULL DEFAULT 0,
    response_body TEXT NULL,
    status ENUM('Sent','Failed') NOT NULL DEFAULT 'Failed',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_wal_org FOREIGN KEY (organization_id) REFERENCES organizations(id) ON DELETE CASCADE,
    CONSTRAINT fk_wal_meeting FOREIGN KEY (meeting_id) REFERENCES meetings(id) ON DELETE SET NULL
) ENGINE=InnoDB;
