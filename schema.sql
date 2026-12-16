-- ============================================================
-- JomJoin - schema.sql
-- Import in phpMyAdmin: Import tab > Choose file > Go
-- Safe to re-import (CREATE IF NOT EXISTS / INSERT IGNORE).
-- ============================================================
CREATE DATABASE IF NOT EXISTS `jomjoin` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `jomjoin`;

-- ------------------------------------------------------------
-- Member 1: Modules 1 & 2 (User Authentication, User & Role Mgmt)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `users` (
  `user_id`       INT(11) NOT NULL AUTO_INCREMENT,
  `category`      ENUM('Staff','Student','Public') NOT NULL DEFAULT 'Public',
  `name`          VARCHAR(255) NOT NULL,
  `email`         VARCHAR(255) NOT NULL,
  `phone`         VARCHAR(20) DEFAULT NULL,
  `password`      VARCHAR(255) NOT NULL,            -- password_hash() output, never plain text
  `role`          ENUM('Admin','Organizer','Participant') NOT NULL DEFAULT 'Participant',
  `status`        ENUM('active','inactive') NOT NULL DEFAULT 'active',
  `reset_token`   VARCHAR(64) DEFAULT NULL,         -- SHA-256 of the emailed token
  `reset_expires` DATETIME DEFAULT NULL,
  `created_at`    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`user_id`),
  UNIQUE KEY `uq_users_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Sample accounts. Password for all three:  Admin@123
INSERT IGNORE INTO `users` (`category`,`name`,`email`,`phone`,`password`,`role`,`status`) VALUES
('Staff',   'System Admin',     'admin@jomjoin.com',       '0123456789', '$2y$10$2A5sqPKjjZtJFXv0aOckcOqwymIyNaTvUZPhjrfxleLqxyY8n3SWu', 'Admin',       'active'),
('Staff',   'Sample Organizer', 'organizer@jomjoin.com',   '0123456780', '$2y$10$2A5sqPKjjZtJFXv0aOckcOqwymIyNaTvUZPhjrfxleLqxyY8n3SWu', 'Organizer',   'active'),
('Student', 'Sample Student',   'participant@jomjoin.com', '0123456781', '$2y$10$2A5sqPKjjZtJFXv0aOckcOqwymIyNaTvUZPhjrfxleLqxyY8n3SWu', 'Participant', 'active');

-- ------------------------------------------------------------
-- Other members: add your tables BELOW this line
-- (events, event_category, registrations, attendance, feedback, payments ...)
-- ------------------------------------------------------------
