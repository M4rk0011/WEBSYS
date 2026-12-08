-- Select your existing V13 database in phpMyAdmin before importing this file.
-- Back up before any schema change. No demo rows are inserted by this upgrade.
CREATE TABLE IF NOT EXISTS temporary_credentials (
 user_id INT UNSIGNED PRIMARY KEY,
 CONSTRAINT fk_temp_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS resident_archives (
 inhabitant_id VARCHAR(40) PRIMARY KEY, archived_by INT UNSIGNED NOT NULL,
 archived_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_archive_rbi FOREIGN KEY (inhabitant_id) REFERENCES inhabitants(id) ON DELETE RESTRICT,
 CONSTRAINT fk_archive_user FOREIGN KEY (archived_by) REFERENCES users(id) ON DELETE RESTRICT
) ENGINE=InnoDB;
