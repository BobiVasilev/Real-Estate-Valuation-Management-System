-- ============================================================
-- Real Estate Valuation Management System
-- Database Creation Script
-- ============================================================

CREATE DATABASE IF NOT EXISTS real_estate_valuations
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE real_estate_valuations;

-- ------------------------------------------------------------
-- Table: users
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS users (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    first_name  VARCHAR(100)  NOT NULL,
    last_name   VARCHAR(100)  NOT NULL,
    email       VARCHAR(255)  NOT NULL UNIQUE,
    password    VARCHAR(255)  NOT NULL,          -- bcrypt hash
    created_at  TIMESTAMP     DEFAULT CURRENT_TIMESTAMP,
    updated_at  TIMESTAMP     DEFAULT CURRENT_TIMESTAMP
                              ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Table: valuations
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS valuations (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id         INT UNSIGNED NOT NULL,

    -- Client info
    client_name     VARCHAR(255) NOT NULL,
    client_address  VARCHAR(500) NOT NULL,

    -- Controlled vocabulary fields
    purpose         ENUM(
                        'zavarovano_posojanje',
                        'sodni_postopek',
                        'stecajni_postopek',
                        'racunovodsko_porocanje',
                        'davcni_postopek',
                        'poslovna_odlocitev'
                    ) NOT NULL,

    value_basis     ENUM(
                        'trzna_vrednost',
                        'likvidacijska_vrednost',
                        'trzna_najemnina',
                        'pravicna_vrednost'
                    ) NOT NULL,

    value_premise   ENUM(
                        'sedanja_uporaba',
                        'najgospodarnejsa_uporaba',
                        'redna_likvidacija'
                    ) NOT NULL,

    -- Scheduling
    first_viewing   DATETIME     NOT NULL,

    -- Timestamps
    created_at      TIMESTAMP    DEFAULT CURRENT_TIMESTAMP,
    updated_at      TIMESTAMP    DEFAULT CURRENT_TIMESTAMP
                                 ON UPDATE CURRENT_TIMESTAMP,

    -- Relationships
    CONSTRAINT fk_valuations_user
        FOREIGN KEY (user_id)
        REFERENCES users (id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,

    -- Indexes for common queries
    INDEX idx_user_id      (user_id),
    INDEX idx_purpose      (purpose),
    INDEX idx_first_viewing (first_viewing)

) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- Seed: demo user (password: Demo1234!)
-- Generated with: password_hash('Demo1234!', PASSWORD_BCRYPT)
-- ============================================================
INSERT INTO users (first_name, last_name, email, password) VALUES
(
    'Demo',
    'Uporabnik',
    'demo@example.com',
    '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'  -- password: Demo1234!
);

-- ============================================================
-- Phase 5 additions
-- ============================================================

-- Activity log
CREATE TABLE IF NOT EXISTS activity_log (
    id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id      INT UNSIGNED NOT NULL,
    action       ENUM('added','updated','deleted','duplicated') NOT NULL,
    client_name  VARCHAR(255) NOT NULL,
    valuation_id INT UNSIGNED NULL,          -- NULL after deletion
    created_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_activity_user (user_id),
    INDEX idx_activity_created (created_at),
    CONSTRAINT fk_activity_user
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Phase 6: profile photo support
ALTER TABLE users ADD COLUMN IF NOT EXISTS avatar VARCHAR(255) NULL DEFAULT NULL;
