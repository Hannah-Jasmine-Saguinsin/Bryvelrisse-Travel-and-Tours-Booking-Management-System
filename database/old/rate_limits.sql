-- Per-IP limits for sign-up, contact messages, booking inquiries and password-reset requests.
-- Import once in phpMyAdmin (database: bryvelrisse_travel).
CREATE TABLE IF NOT EXISTS rate_limits (
    id     BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    bucket VARCHAR(20)     NOT NULL,
    ip     VARCHAR(45)     NOT NULL,
    hit_at TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    KEY idx_bucket_ip_time (bucket, ip, hit_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
