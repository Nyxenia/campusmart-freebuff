-- Run once in phpMyAdmin with campusmart_db selected.
CREATE TABLE IF NOT EXISTS safety_reports (
    id INT(11) NOT NULL AUTO_INCREMENT,
    reporter_id INT(11) NOT NULL,
    product_id INT(11) NULL,
    reason VARCHAR(80) NOT NULL,
    details VARCHAR(1000) NOT NULL,
    status ENUM('open', 'resolved', 'dismissed') NOT NULL DEFAULT 'open',
    resolved_by INT(11) NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    resolved_at DATETIME NULL,
    PRIMARY KEY (id),
    KEY idx_safety_reports_status_created (status, created_at),
    KEY idx_safety_reports_reporter (reporter_id),
    KEY idx_safety_reports_product (product_id),
    CONSTRAINT fk_safety_report_reporter FOREIGN KEY (reporter_id)
        REFERENCES users (id) ON DELETE CASCADE,
    CONSTRAINT fk_safety_report_product FOREIGN KEY (product_id)
        REFERENCES products (id) ON DELETE SET NULL,
    CONSTRAINT fk_safety_report_resolver FOREIGN KEY (resolved_by)
        REFERENCES users (id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
