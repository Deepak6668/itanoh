-- Additive only: marketplace seller columns for future user listings.
-- Admin products use seller_id=0, seller_type=admin, approval_status=approved.

ALTER TABLE `product`
  ADD COLUMN IF NOT EXISTS `seller_id` INT(11) NOT NULL DEFAULT 0 AFTER `id`,
  ADD COLUMN IF NOT EXISTS `seller_type` VARCHAR(20) NOT NULL DEFAULT 'admin' AFTER `seller_id`,
  ADD COLUMN IF NOT EXISTS `approval_status` VARCHAR(20) NOT NULL DEFAULT 'approved' AFTER `status`;

UPDATE `product`
SET `seller_id` = 0,
    `seller_type` = 'admin',
    `approval_status` = 'approved'
WHERE `seller_type` IS NULL OR `seller_type` = '' OR `approval_status` IS NULL OR `approval_status` = '';
