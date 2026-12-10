-- Run once in phpMyAdmin (database bryvelrisse_travel > SQL tab) to enable profile pictures.
ALTER TABLE users ADD COLUMN avatar VARCHAR(255) DEFAULT NULL AFTER phone;
