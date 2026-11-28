-- Run this once in phpMyAdmin with campusmart_db selected.
-- It adds fields used by CampusMart's profile and listing forms.

ALTER TABLE users
    ADD COLUMN department VARCHAR(60) NULL AFTER role,
    ADD COLUMN year_level VARCHAR(30) NULL AFTER department,
    ADD COLUMN bio VARCHAR(240) NULL AFTER year_level,
    ADD COLUMN profile_photo MEDIUMTEXT NULL AFTER bio;

ALTER TABLE products
    ADD COLUMN tag VARCHAR(40) NULL AFTER item_condition,
    ADD COLUMN price_type VARCHAR(50) NOT NULL DEFAULT 'Fixed Price' AFTER tag,
    ADD COLUMN image MEDIUMTEXT NULL AFTER price_type,
    MODIFY COLUMN status ENUM('draft', 'pending', 'available', 'reserved', 'sold', 'rejected')
        NOT NULL DEFAULT 'available';
