-- ============================================================
-- Roadha.online database  (import this in phpMyAdmin)
-- Choose YOUR database in phpMyAdmin first, then click Import.
-- First admin login:   username: admin     password: ChangeMe123!
-- (you will be asked to change the password the first time you log in)
-- ============================================================
SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS `admins` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(40) NOT NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `must_change` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` DATETIME NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `login_attempts` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `ip` VARCHAR(45) NOT NULL,
  `created_at` DATETIME NOT NULL,
  PRIMARY KEY (`id`),
  KEY `ip_time` (`ip`, `created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `settings` (
  `k` VARCHAR(60) NOT NULL,
  `v` TEXT NOT NULL,
  PRIMARY KEY (`k`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `restaurants` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `slug` VARCHAR(160) NOT NULL,
  `name` VARCHAR(150) NOT NULL,
  `area` VARCHAR(80) NOT NULL DEFAULT '',
  `tags` VARCHAR(120) NOT NULL DEFAULT '',
  `summary` VARCHAR(300) NOT NULL DEFAULT '',
  `address` VARCHAR(200) NOT NULL DEFAULT '',
  `phone` VARCHAR(40) NOT NULL DEFAULT '',
  `whatsapp` VARCHAR(30) NOT NULL DEFAULT '',
  `photo` VARCHAR(255) NOT NULL DEFAULT '',
  `sponsor_image` VARCHAR(255) NOT NULL DEFAULT '',
  `sponsor_link` VARCHAR(500) NOT NULL DEFAULT '',
  `sponsor_alt` VARCHAR(150) NOT NULL DEFAULT '',
  `active` TINYINT(1) NOT NULL DEFAULT 1,
  `sort_order` INT NOT NULL DEFAULT 0,
  `created_at` DATETIME NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `listing` (`active`, `sort_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `offers` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `restaurant_id` INT UNSIGNED NOT NULL,
  `title` VARCHAR(150) NOT NULL,
  `details` VARCHAR(400) NOT NULL DEFAULT '',
  `price` VARCHAR(60) NOT NULL DEFAULT '',
  `sort_order` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `restaurant_id` (`restaurant_id`),
  CONSTRAINT `fk_offers_restaurant` FOREIGN KEY (`restaurant_id`) REFERENCES `restaurants` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `gallery` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `restaurant_id` INT UNSIGNED NOT NULL,
  `image` VARCHAR(255) NOT NULL,
  `sort_order` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `restaurant_id` (`restaurant_id`),
  CONSTRAINT `fk_gallery_restaurant` FOREIGN KEY (`restaurant_id`) REFERENCES `restaurants` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `promotions` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `business` VARCHAR(150) NOT NULL,
  `title` VARCHAR(180) NOT NULL,
  `details` VARCHAR(300) NOT NULL DEFAULT '',
  `image` VARCHAR(255) NOT NULL DEFAULT '',
  `link` VARCHAR(500) NOT NULL DEFAULT '',
  `button` VARCHAR(40) NOT NULL DEFAULT 'View promotion',
  `until_text` VARCHAR(80) NOT NULL DEFAULT '',
  `active` TINYINT(1) NOT NULL DEFAULT 1,
  `sort_order` INT NOT NULL DEFAULT 0,
  `created_at` DATETIME NOT NULL,
  PRIMARY KEY (`id`),
  KEY `listing` (`active`, `sort_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `ads` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `slot` VARCHAR(20) NOT NULL,
  `desktop` VARCHAR(255) NOT NULL DEFAULT '',
  `mobile` VARCHAR(255) NOT NULL DEFAULT '',
  `link` VARCHAR(500) NOT NULL DEFAULT '',
  `alt` VARCHAR(150) NOT NULL DEFAULT '',
  `active` TINYINT(1) NOT NULL DEFAULT 1,
  `sort_order` INT NOT NULL DEFAULT 0,
  `created_at` DATETIME NOT NULL,
  PRIMARY KEY (`id`),
  KEY `slot` (`slot`, `active`, `sort_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------- starting settings ----------
INSERT IGNORE INTO `settings` (`k`, `v`) VALUES
  ('email', ''),
  ('phone', ''),
  ('whatsapp', ''),
  ('facebook', ''),
  ('instagram', ''),
  ('tiktok', ''),
  ('heroTitle', 'Ramadan Mubarak'),
  ('heroSubtitle', 'Iftar · Promotions · Tharaweesh'),
  ('areas', 'Malé\nHulhumalé'),
  ('rotationSeconds', '20'),
  ('promotionPrice', 'MVR 500 per promotion'),
  ('showEmptySlots', '1');

-- ---------- first admin (password: ChangeMe123!  – you must change it at first login) ----------
INSERT IGNORE INTO `admins` (`username`, `password_hash`, `must_change`, `created_at`) VALUES
  ('admin', '$2y$10$gGnufAC/PxMjVmcCmOhrNuwoS/VDxRWI6A6s1mCi6v3yKVYvet4Sy', 1, NOW());
