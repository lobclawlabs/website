-- =====================================================
-- LOBCLAW LABS — Database Schema
-- Run di phpMyAdmin Hostinger
-- =====================================================

-- TABEL 1: WAITLIST (email + optional wallet)
CREATE TABLE IF NOT EXISTS `waitlist` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `email` VARCHAR(255) NOT NULL,
  `wallet` VARCHAR(64) DEFAULT NULL,
  `source` VARCHAR(50) DEFAULT 'landing',
  `ip` VARCHAR(45) DEFAULT NULL,
  `user_agent` TEXT DEFAULT NULL,
  `verified_wallet` TINYINT(1) DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY `unique_email` (`email`),
  KEY `idx_wallet` (`wallet`),
  KEY `idx_created` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- TABEL 2: SETTINGS (key-value, buat CA, launch date, dll)
CREATE TABLE IF NOT EXISTS `settings` (
  `key_name` VARCHAR(100) PRIMARY KEY,
  `value` TEXT NOT NULL,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Default settings (bisa di-update kapan aja)
INSERT INTO `settings` (`key_name`, `value`) VALUES
  ('ca_address', 'TBA'),
  ('ca_status', 'pre_launch'),
  ('pumpfun_url', 'https://pump.fun'),
  ('launch_date_utc', '2026-05-05T20:00:00Z'),
  ('ais_built_today', '182'),
  ('total_ais_built', '935'),
  ('builders_online', '312'),
  ('whitepaper_version', 'v1.0')
ON DUPLICATE KEY UPDATE `value`=`value`;

-- TABEL 3: STATS LOG (page views, optional analytics)
CREATE TABLE IF NOT EXISTS `stats_log` (
  `id` BIGINT AUTO_INCREMENT PRIMARY KEY,
  `event` VARCHAR(50) NOT NULL,
  `page` VARCHAR(100) DEFAULT NULL,
  `ip` VARCHAR(45) DEFAULT NULL,
  `referer` VARCHAR(500) DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  KEY `idx_event` (`event`),
  KEY `idx_created` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- TABEL 4: RATE LIMIT (anti-spam tracking)
CREATE TABLE IF NOT EXISTS `rate_limit` (
  `id` BIGINT AUTO_INCREMENT PRIMARY KEY,
  `ip` VARCHAR(45) NOT NULL,
  `endpoint` VARCHAR(50) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  KEY `idx_ip_endpoint` (`ip`, `endpoint`, `created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
