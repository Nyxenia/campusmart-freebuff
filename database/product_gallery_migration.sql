-- Run once in phpMyAdmin with campusmart_db selected.
-- Existing product images remain in the image column.

ALTER TABLE products
    ADD COLUMN image_2 MEDIUMTEXT NULL AFTER image,
    ADD COLUMN image_3 MEDIUMTEXT NULL AFTER image_2;
