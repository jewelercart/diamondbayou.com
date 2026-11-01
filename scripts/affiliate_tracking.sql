-- Additive affiliate tracking schema. Safe to run more than once.
CREATE TABLE IF NOT EXISTS `dev_affiliate_events` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `tenant_id` INT UNSIGNED DEFAULT NULL,
  `retailer_id` INT UNSIGNED DEFAULT NULL,
  `visitor_key` CHAR(64) DEFAULT NULL,
  `event_type` VARCHAR(50) NOT NULL,
  `path` VARCHAR(500) DEFAULT NULL,
  `order_id` VARCHAR(64) DEFAULT NULL,
  `amount` DECIMAL(12,2) DEFAULT NULL,
  `metadata_json` TEXT DEFAULT NULL,
  `ip_address` VARCHAR(45) DEFAULT NULL,
  `user_agent` VARCHAR(255) DEFAULT NULL,
  `referrer` VARCHAR(500) DEFAULT NULL,
  `created_at` DATETIME NOT NULL,
  PRIMARY KEY (`id`),
  KEY `tenant_created` (`tenant_id`,`created_at`),
  KEY `retailer_created` (`retailer_id`,`created_at`),
  KEY `event_created` (`event_type`,`created_at`),
  KEY `order_lookup` (`order_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `dev_affiliate_payouts` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `tenant_id` INT UNSIGNED NOT NULL,
  `amount` DECIMAL(12,2) NOT NULL,
  `currency` CHAR(3) NOT NULL DEFAULT 'USD',
  `reference` VARCHAR(190) DEFAULT NULL,
  `note` TEXT DEFAULT NULL,
  `status` ENUM('paid','cancelled') NOT NULL DEFAULT 'paid',
  `paid_at` DATETIME DEFAULT NULL,
  `created_by` INT UNSIGNED DEFAULT NULL,
  `created_at` DATETIME NOT NULL,
  PRIMARY KEY (`id`),
  KEY `tenant_paid` (`tenant_id`,`paid_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
