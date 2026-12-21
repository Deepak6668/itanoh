-- Additive only: order notify flag and placed date.
-- Safe to run later if columns are missing. Do not change existing live columns.

ALTER TABLE `customer_order`
  ADD COLUMN IF NOT EXISTS `notify_sent` TINYINT(1) NOT NULL DEFAULT 0;

ALTER TABLE `customer_order`
  ADD COLUMN IF NOT EXISTS `placed_at` DATETIME NULL DEFAULT NULL AFTER `transaction_id`;

UPDATE `customer_order`
SET `placed_at` = `created_at`
WHERE (`placed_at` IS NULL OR `placed_at` = '0000-00-00 00:00:00')
  AND `created_at` IS NOT NULL
  AND `created_at` <> '0000-00-00 00:00:00';
