-- Run once in phpMyAdmin (database bryvelrisse_travel > SQL tab > Go).
ALTER TABLE users ADD COLUMN is_active TINYINT(1) NOT NULL DEFAULT 1 AFTER role;
ALTER TABLE booking_inquiries ADD COLUMN deleted_at DATETIME DEFAULT NULL AFTER status;
