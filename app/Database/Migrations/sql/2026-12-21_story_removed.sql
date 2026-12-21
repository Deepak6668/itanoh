-- Additive only: remember deleted/expired stories for chat tombstones.
-- Safe to run later if the table is missing.

CREATE TABLE IF NOT EXISTS `story_removed` (
  `story_id` INT UNSIGNED NOT NULL,
  `user_id` INT UNSIGNED NOT NULL DEFAULT 0,
  `reason` VARCHAR(20) NOT NULL DEFAULT 'deleted',
  `expires_at` DATETIME NULL DEFAULT NULL,
  `removed_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`story_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
