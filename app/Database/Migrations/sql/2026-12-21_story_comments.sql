-- Additive only: story comments, replies, and comment reactions.
-- Safe to run later if tables/columns are missing.

CREATE TABLE IF NOT EXISTS `story_comment` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `story_id` INT UNSIGNED NOT NULL,
  `user_id` INT UNSIGNED NOT NULL,
  `parent_id` INT UNSIGNED NULL DEFAULT NULL,
  `comment` VARCHAR(500) NOT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_story_comment_story` (`story_id`),
  KEY `idx_story_comment_user` (`user_id`),
  KEY `idx_story_comment_parent` (`parent_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET @col_exists := (
  SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'story_comment'
    AND COLUMN_NAME = 'parent_id'
);
SET @sql := IF(@col_exists = 0,
  'ALTER TABLE `story_comment` ADD COLUMN `parent_id` INT UNSIGNED NULL DEFAULT NULL AFTER `user_id`, ADD KEY `idx_story_comment_parent` (`parent_id`)',
  'SELECT 1'
);
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

CREATE TABLE IF NOT EXISTS `story_comment_reaction` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `comment_id` INT UNSIGNED NOT NULL,
  `user_id` INT UNSIGNED NOT NULL,
  `emoji` VARCHAR(16) NOT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_story_cmt_user` (`comment_id`, `user_id`),
  KEY `idx_story_cmt_react_comment` (`comment_id`),
  KEY `idx_story_cmt_react_user` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
