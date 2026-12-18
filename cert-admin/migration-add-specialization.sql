-- ============================================================
-- Migration: add "specialization" field to DHM certificates
-- Safe to run more than once (skips if the column already exists).
-- Works on MySQL 5.7+/8.x and MariaDB.
-- How to run: phpMyAdmin -> select database -> Import -> choose this file -> Go
-- ============================================================

SET @col_exists := (
    SELECT COUNT(*)
    FROM INFORMATION_SCHEMA.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME   = 'dhm_certificates'
      AND COLUMN_NAME  = 'specialization'
);

SET @sql := IF(@col_exists = 0,
    'ALTER TABLE dhm_certificates ADD COLUMN specialization VARCHAR(255) DEFAULT NULL AFTER program',
    'SELECT ''specialization column already exists - nothing to do'' AS info'
);

PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Check result
SHOW COLUMNS FROM dhm_certificates LIKE 'specialization';
