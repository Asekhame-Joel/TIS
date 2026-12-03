-- Run once on existing installations before opening /staff-gallery.
CREATE TABLE IF NOT EXISTS tis_gallery_photos (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    album VARCHAR(100) NOT NULL DEFAULT 'Summit 2026',
    section VARCHAR(40) NOT NULL DEFAULT 'highlights',
    names VARCHAR(255) NOT NULL,
    caption VARCHAR(255) DEFAULT NULL,
    file_name VARCHAR(80) NOT NULL,
    thumb_name VARCHAR(80) NOT NULL,
    width SMALLINT UNSIGNED NOT NULL,
    height SMALLINT UNSIGNED NOT NULL,
    thumb_width SMALLINT UNSIGNED NOT NULL,
    thumb_height SMALLINT UNSIGNED NOT NULL,
    sort_order INT NOT NULL DEFAULT 0,
    is_featured TINYINT(1) NOT NULL DEFAULT 0,
    is_published TINYINT(1) NOT NULL DEFAULT 1,
    uploaded_by BIGINT UNSIGNED DEFAULT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_tis_gallery_file (file_name),
    KEY idx_tis_gallery_public (is_published, album, section, sort_order),
    CONSTRAINT fk_tis_gallery_uploaded_by FOREIGN KEY (uploaded_by) REFERENCES tis_staff_users (id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
