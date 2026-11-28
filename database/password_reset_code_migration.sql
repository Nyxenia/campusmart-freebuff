-- Adds attempt tracking for short-lived email reset codes.
-- Run once on an existing CampusMart database before deploying the code-reset API.
ALTER TABLE password_reset_tokens
    ADD COLUMN attempts TINYINT UNSIGNED NOT NULL DEFAULT 0 AFTER token_hash;
