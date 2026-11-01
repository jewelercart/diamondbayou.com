-- Run once on the Diamond Bayou database before deploying the checkout cause picker.
-- These fields store Giving Back metadata only; they are not included in order totals.
ALTER TABLE `dev_order`
    ADD COLUMN `cause` VARCHAR(32) NULL AFTER `gift_note`,
    ADD COLUMN `cause_amount` DECIMAL(12,2) NULL AFTER `cause`;
