-- ITANOH safe additive schema (live-compatible)
-- Rule: do NOT rename/drop existing tables/columns. Only ADD.
-- Apply on live DB if php spark migrate is not used.

-- 1) Comment replies: post_comment.parent_id
SET @col_exists := (
  SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'post_comment'
    AND COLUMN_NAME = 'parent_id'
);
SET @sql := IF(@col_exists = 0,
  'ALTER TABLE `post_comment` ADD COLUMN `parent_id` INT UNSIGNED NULL DEFAULT NULL AFTER `post_id`, ADD KEY `idx_post_comment_parent` (`parent_id`)',
  'SELECT 1'
);
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

-- 2) Comment emoji reactions
CREATE TABLE IF NOT EXISTS `comment_reaction` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `comment_id` INT UNSIGNED NOT NULL,
  `user_id` INT UNSIGNED NOT NULL,
  `emoji` VARCHAR(16) NOT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_comment_user` (`comment_id`, `user_id`),
  KEY `idx_comment_reaction_comment` (`comment_id`),
  KEY `idx_comment_reaction_user` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3) Story emoji reactions
CREATE TABLE IF NOT EXISTS `story_reaction` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `story_id` INT UNSIGNED NOT NULL,
  `user_id` INT UNSIGNED NOT NULL,
  `emoji` VARCHAR(16) NOT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_story_user` (`story_id`, `user_id`),
  KEY `idx_story_reaction_story` (`story_id`),
  KEY `idx_story_reaction_user` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
