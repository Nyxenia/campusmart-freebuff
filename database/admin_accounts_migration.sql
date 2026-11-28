-- Run once in phpMyAdmin with campusmart_db selected.
-- Existing accounts remain active by default.
ALTER TABLE users
    ADD COLUMN account_status ENUM('active', 'disabled') NOT NULL DEFAULT 'active' AFTER role;
