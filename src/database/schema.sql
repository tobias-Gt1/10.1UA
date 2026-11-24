-- ---------------------------------------------------------------
-- Ontmoet de Oudegracht – databaseschema (MySQL 8 / MariaDB 10.4+)
-- Importeer dit bestand eerst, daarna seed.sql.
-- ---------------------------------------------------------------
SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS quiz_questions;
DROP TABLE IF EXISTS images;
DROP TABLE IF EXISTS locations;
DROP TABLE IF EXISTS route_keyframes;
DROP TABLE IF EXISTS settings;
DROP TABLE IF EXISTS login_attempts;
DROP TABLE IF EXISTS users;

SET FOREIGN_KEY_CHECKS = 1;

-- Medewerkers die het CMS gebruiken
CREATE TABLE users (
    id                   INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username             VARCHAR(50)  NOT NULL UNIQUE,
    display_name         VARCHAR(100) NOT NULL,
    password_hash        VARCHAR(255) NOT NULL,
    role                 ENUM('beheerder', 'redacteur') NOT NULL DEFAULT 'redacteur',
    must_change_password TINYINT(1)   NOT NULL DEFAULT 1,
    last_login_at        DATETIME     NULL,
    created_at           DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Mislukte inlogpogingen (bescherming tegen brute force)
CREATE TABLE login_attempts (
    id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username     VARCHAR(50) NOT NULL,
    ip_address   VARCHAR(45) NOT NULL,
    attempted_at DATETIME    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_attempts_lookup (username, ip_address, attempted_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Algemene instellingen en teksten (sleutel/waarde)
CREATE TABLE settings (
    setting_key   VARCHAR(64) PRIMARY KEY,
    setting_value MEDIUMTEXT  NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Punten langs de gracht (bruggen, werven, ...)
CREATE TABLE locations (
    id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    code         VARCHAR(10)   NOT NULL,
    title_nl     VARCHAR(150)  NOT NULL,
    title_en     VARCHAR(150)  NOT NULL DEFAULT '',
    text_nl      TEXT          NOT NULL,
    text_en      TEXT          NOT NULL,
    time_start   DECIMAL(7,1)  NOT NULL DEFAULT 0 COMMENT 'seconde in de video waarop de info verschijnt',
    lat          DECIMAL(9,6)  NOT NULL,
    lng          DECIMAL(9,6)  NOT NULL,
    is_published TINYINT(1)    NOT NULL DEFAULT 1,
    created_at   DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at   DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_locations_time (time_start)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Afbeeldingen bij een punt (archiefbeelden en filmstills)
CREATE TABLE images (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    location_id INT UNSIGNED NOT NULL,
    file_path   VARCHAR(255) NULL COMMENT 'pad t.o.v. public/, NULL = nog uploaden',
    alt_nl      VARCHAR(255) NOT NULL DEFAULT '',
    alt_en      VARCHAR(255) NOT NULL DEFAULT '',
    caption_nl  VARCHAR(255) NOT NULL DEFAULT '',
    caption_en  VARCHAR(255) NOT NULL DEFAULT '',
    source_url  VARCHAR(255) NOT NULL DEFAULT '' COMMENT 'link naar het beeld in de archiefcollectie',
    sort_order  INT          NOT NULL DEFAULT 0,
    created_at  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_images_location FOREIGN KEY (location_id) REFERENCES locations (id) ON DELETE CASCADE,
    INDEX idx_images_location (location_id, sort_order)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Ijkpunten van de vaarroute: waar is de boot op welk moment
CREATE TABLE route_keyframes (
    id       INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    time_sec DECIMAL(7,1) NOT NULL,
    lat      DECIMAL(9,6) NOT NULL,
    lng      DECIMAL(9,6) NOT NULL,
    label    VARCHAR(100) NOT NULL DEFAULT '',
    INDEX idx_keyframes_time (time_sec)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Quizvragen (optioneel gekoppeld aan een punt)
CREATE TABLE quiz_questions (
    id             INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    location_id    INT UNSIGNED NULL,
    question_nl    VARCHAR(255) NOT NULL,
    question_en    VARCHAR(255) NOT NULL DEFAULT '',
    answer1_nl     VARCHAR(150) NOT NULL,
    answer1_en     VARCHAR(150) NOT NULL DEFAULT '',
    answer2_nl     VARCHAR(150) NOT NULL,
    answer2_en     VARCHAR(150) NOT NULL DEFAULT '',
    answer3_nl     VARCHAR(150) NOT NULL,
    answer3_en     VARCHAR(150) NOT NULL DEFAULT '',
    correct_answer TINYINT      NOT NULL DEFAULT 1,
    explanation_nl VARCHAR(255) NOT NULL DEFAULT '',
    explanation_en VARCHAR(255) NOT NULL DEFAULT '',
    sort_order     INT          NOT NULL DEFAULT 0,
    is_published   TINYINT(1)   NOT NULL DEFAULT 1,
    CONSTRAINT fk_quiz_location FOREIGN KEY (location_id) REFERENCES locations (id) ON DELETE SET NULL,
    CONSTRAINT chk_quiz_correct CHECK (correct_answer BETWEEN 1 AND 3)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
