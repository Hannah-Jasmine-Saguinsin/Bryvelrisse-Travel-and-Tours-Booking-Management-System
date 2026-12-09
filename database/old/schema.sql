-- Bryvelrisse Travel and Tours: complete schema (no sample data).
-- 1) Import this file in phpMyAdmin (Import tab).  2) Import seed_packages.sql.
CREATE DATABASE IF NOT EXISTS `bryvelrisse_travel`
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `bryvelrisse_travel`;

CREATE TABLE IF NOT EXISTS users (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    full_name   VARCHAR(120) NOT NULL,
    email       VARCHAR(150) NOT NULL UNIQUE,
    phone       VARCHAR(30)  DEFAULT NULL,
    password    VARCHAR(255) NOT NULL,
    role        ENUM('admin','customer') NOT NULL DEFAULT 'customer',
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS packages (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    slug            VARCHAR(120) NOT NULL UNIQUE,
    name            VARCHAR(150) NOT NULL,
    destination     VARCHAR(100) NOT NULL,
    keywords        VARCHAR(255) DEFAULT NULL,
    description     TEXT DEFAULT NULL,
    duration_days   TINYINT UNSIGNED DEFAULT NULL,
    duration_nights TINYINT UNSIGNED DEFAULT NULL,
    is_active       TINYINT(1) NOT NULL DEFAULT 1,
    region          ENUM('international','domestic') NOT NULL DEFAULT 'international',
    airline         VARCHAR(80) DEFAULT NULL,
    min_pax         SMALLINT UNSIGNED DEFAULT NULL,
    inclusions      TEXT DEFAULT NULL,
    exclusions      TEXT DEFAULT NULL,
    created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_packages_destination (destination)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS package_departures (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    package_id      INT UNSIGNED NOT NULL,
    depart_date     DATE NOT NULL,
    return_date     DATE DEFAULT NULL,
    departure_city  VARCHAR(80) NOT NULL,
    duration_days   TINYINT UNSIGNED DEFAULT NULL,
    duration_nights TINYINT UNSIGNED DEFAULT NULL,
    surcharge_note  VARCHAR(255) DEFAULT NULL,
    status          ENUM('available','full','closed') NOT NULL DEFAULT 'available',
    FOREIGN KEY (package_id) REFERENCES packages(id) ON DELETE CASCADE,
    INDEX idx_departures_lookup (package_id, status, depart_date)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS package_itinerary_days (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    package_id  INT UNSIGNED NOT NULL,
    day_order   TINYINT UNSIGNED NOT NULL,
    day_label   VARCHAR(40) DEFAULT NULL,
    location    VARCHAR(150) DEFAULT NULL,
    meals       VARCHAR(80) DEFAULT NULL,
    activities  TEXT DEFAULT NULL,
    FOREIGN KEY (package_id) REFERENCES packages(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS package_price_tiers (
    id               INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    package_id       INT UNSIGNED NOT NULL,
    tier_label       VARCHAR(80) DEFAULT NULL,
    group_size_label VARCHAR(80) DEFAULT NULL,
    amount           DECIMAL(10,2) DEFAULT NULL,
    currency         CHAR(3) DEFAULT 'PHP',
    price_basis      VARCHAR(80) DEFAULT NULL,
    FOREIGN KEY (package_id) REFERENCES packages(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS package_departure_surcharges (
    id                   INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    package_departure_id INT UNSIGNED NOT NULL,
    rule_order           TINYINT UNSIGNED NOT NULL DEFAULT 1,
    rule_label           VARCHAR(120) DEFAULT NULL,
    amount               DECIMAL(10,2) DEFAULT NULL,
    currency             CHAR(3) DEFAULT 'PHP',
    surcharge_basis      VARCHAR(80) DEFAULT NULL,
    FOREIGN KEY (package_departure_id) REFERENCES package_departures(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS booking_inquiries (
    id                   INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id              INT UNSIGNED DEFAULT NULL,
    package_id           INT UNSIGNED NOT NULL,
    package_departure_id INT UNSIGNED NOT NULL,
    first_name           VARCHAR(100) NOT NULL,
    last_name            VARCHAR(100) NOT NULL,
    email                VARCHAR(150) NOT NULL,
    phone                VARCHAR(30) NOT NULL,
    adults               SMALLINT UNSIGNED NOT NULL DEFAULT 1,
    children             SMALLINT UNSIGNED NOT NULL DEFAULT 0,
    seniors_pwd          SMALLINT UNSIGNED DEFAULT NULL,
    trip_type            VARCHAR(40) NOT NULL,
    budget_range         VARCHAR(80) DEFAULT NULL,
    special_requests     TEXT DEFAULT NULL,
    status               ENUM('new','contacted','closed') NOT NULL DEFAULT 'new',
    created_at           TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (package_id) REFERENCES packages(id),
    FOREIGN KEY (package_departure_id) REFERENCES package_departures(id),
    INDEX idx_inquiries_status (status, created_at)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS contact_messages (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    source      ENUM('contact','support') NOT NULL,
    user_id     INT UNSIGNED DEFAULT NULL,
    full_name   VARCHAR(100) NOT NULL,
    email       VARCHAR(150) NOT NULL,
    phone       VARCHAR(30)  NOT NULL,
    subject     VARCHAR(60)  NOT NULL,
    message     TEXT NOT NULL,
    status      ENUM('new','read','closed') NOT NULL DEFAULT 'new',
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_messages_status (status, created_at)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS password_resets (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id     INT UNSIGNED NOT NULL,
    token_hash  CHAR(64) NOT NULL,
    expires_at  DATETIME NOT NULL,
    used_at     DATETIME DEFAULT NULL,
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY uq_token_hash (token_hash)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS login_attempts (
    id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    email         VARCHAR(150) NOT NULL,
    ip            VARCHAR(45)  NOT NULL,
    attempted_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_attempts (email, ip, attempted_at)
) ENGINE=InnoDB;
