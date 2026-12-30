
CREATE DATABASE IF NOT EXISTS scamshield
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE scamshield;

-- 1. Users
CREATE TABLE IF NOT EXISTS users (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(190) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('user', 'admin') NOT NULL DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 2. Scans
CREATE TABLE IF NOT EXISTS scans (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED NULL,
    scan_type ENUM('url', 'qr', 'message', 'file') NOT NULL,
    input_value TEXT NOT NULL,
    status ENUM('pending', 'completed', 'failed')
        NOT NULL DEFAULT 'pending',
    risk_level ENUM('unknown', 'safe', 'suspicious', 'malicious')
        NOT NULL DEFAULT 'unknown',
    risk_score TINYINT UNSIGNED NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    INDEX idx_scans_user (user_id),
    INDEX idx_scans_type (scan_type),
    INDEX idx_scans_status (status),
    INDEX idx_scans_created (created_at),

    CONSTRAINT fk_scans_user
        FOREIGN KEY (user_id) REFERENCES users(id)
        ON DELETE SET NULL
) ENGINE=InnoDB;

-- 3. Detailed scan results
CREATE TABLE IF NOT EXISTS scan_results (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    scan_id BIGINT UNSIGNED NOT NULL UNIQUE,
    rule_based_score TINYINT UNSIGNED NULL,
    ai_score DECIMAL(5,2) NULL,
    threat_intel_score TINYINT UNSIGNED NULL,
    explanation TEXT NULL,
    indicators LONGTEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_results_scan
        FOREIGN KEY (scan_id) REFERENCES scans(id)
        ON DELETE CASCADE
) ENGINE=InnoDB;

-- 4. Security reports
CREATE TABLE IF NOT EXISTS reports (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED NULL,
    scan_id BIGINT UNSIGNED NOT NULL,
    report_title VARCHAR(190) NOT NULL,
    report_data LONGTEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    INDEX idx_reports_user (user_id),

    CONSTRAINT fk_reports_user
        FOREIGN KEY (user_id) REFERENCES users(id)
        ON DELETE SET NULL,

    CONSTRAINT fk_reports_scan
        FOREIGN KEY (scan_id) REFERENCES scans(id)
        ON DELETE CASCADE
) ENGINE=InnoDB;

-- 5. Threat intelligence cache
CREATE TABLE IF NOT EXISTS threat_intel_cache (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    provider VARCHAR(60) NOT NULL,
    indicator_type ENUM('url', 'domain', 'ip', 'hash') NOT NULL,
    indicator_hash CHAR(64) NOT NULL,
    verdict VARCHAR(40) NOT NULL DEFAULT 'unknown',
    raw_response LONGTEXT NULL,
    checked_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    expires_at DATETIME NULL,

    UNIQUE KEY unique_intel_lookup (provider, indicator_hash),
    INDEX idx_intel_expiry (expires_at)
) ENGINE=InnoDB;
