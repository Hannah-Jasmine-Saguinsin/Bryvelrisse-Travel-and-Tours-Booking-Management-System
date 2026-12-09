-- How many travelers in a booking inquiry are senior citizens (60+) or persons with disability (PWD).
-- NULL = an older inquiry made before the booking form asked. Import once in phpMyAdmin.
ALTER TABLE booking_inquiries
    ADD COLUMN IF NOT EXISTS seniors_pwd SMALLINT UNSIGNED DEFAULT NULL AFTER children;
