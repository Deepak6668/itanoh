-- Additive only: account privacy (default public for everyone)
-- Safe to run on live if column missing.

ALTER TABLE `users`
  ADD COLUMN IF NOT EXISTS `account_privacy` VARCHAR(20) NOT NULL DEFAULT 'public' AFTER `account_status`;

UPDATE `users`
SET `account_privacy` = 'public'
WHERE `account_privacy` IS NULL OR `account_privacy` = '';
