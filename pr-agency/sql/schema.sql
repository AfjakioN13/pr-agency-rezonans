-- ============================================================================
-- PR-агентство «Резонанс» — схема базы данных MySQL (XAMPP / phpMyAdmin)
-- Соответствует структуре файлового хранилища data/*.json.
-- Кодировка: utf8mb4 (поддержка кириллицы).
-- ============================================================================

CREATE DATABASE IF NOT EXISTS `pr_agency` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `pr_agency`;

-- Пользователи и роли
CREATE TABLE IF NOT EXISTS `users` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `login` VARCHAR(32) NOT NULL,
  `name` VARCHAR(120) NOT NULL,
  `email` VARCHAR(120) NOT NULL,
  `position` VARCHAR(120) DEFAULT NULL,
  `role` ENUM('admin','editor','user') NOT NULL DEFAULT 'user',
  `password_hash` VARCHAR(255) NOT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` VARCHAR(64) DEFAULT 'self-registration',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_login` (`login`),
  UNIQUE KEY `uniq_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Баннеры главной страницы (компонент «баннеры»)
CREATE TABLE IF NOT EXISTS `banners` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `slug` VARCHAR(120) NOT NULL,
  `tag` VARCHAR(120) NOT NULL,
  `title` VARCHAR(255) NOT NULL,
  `text` TEXT NOT NULL,
  `button` VARCHAR(64) NOT NULL,
  `link` VARCHAR(120) NOT NULL,
  `order` TINYINT UNSIGNED NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Услуги (раздел «Услуги»)
CREATE TABLE IF NOT EXISTS `services` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `slug` VARCHAR(120) NOT NULL,
  `title` VARCHAR(255) NOT NULL,
  `category` VARCHAR(64) NOT NULL,
  `price_from` VARCHAR(64) NOT NULL,
  `duration` VARCHAR(64) NOT NULL,
  `excerpt` VARCHAR(500) NOT NULL,
  `body` LONGTEXT NOT NULL COMMENT 'Текст статьи, строки через перевод строки',
  `order` TINYINT UNSIGNED NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Кейсы (раздел «Кейсы»)
CREATE TABLE IF NOT EXISTS `cases` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `slug` VARCHAR(120) NOT NULL,
  `client` VARCHAR(160) NOT NULL,
  `industry` VARCHAR(80) NOT NULL,
  `title` VARCHAR(255) NOT NULL,
  `excerpt` VARCHAR(500) NOT NULL,
  `metrics` JSON NOT NULL COMMENT 'Массив показателей {label, value}',
  `body` LONGTEXT NOT NULL,
  `date` DATE NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Статьи блога (раздел «Блог»)
CREATE TABLE IF NOT EXISTS `articles` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `slug` VARCHAR(120) NOT NULL,
  `title` VARCHAR(255) NOT NULL,
  `date` DATE NOT NULL,
  `author` VARCHAR(120) NOT NULL,
  `tag` VARCHAR(64) NOT NULL,
  `read_time` VARCHAR(32) NOT NULL,
  `excerpt` VARCHAR(500) NOT NULL,
  `body` LONGTEXT NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Новости (компонент «лента новостей»)
CREATE TABLE IF NOT EXISTS `news` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `slug` VARCHAR(120) NOT NULL,
  `title` VARCHAR(255) NOT NULL,
  `date` DATE NOT NULL,
  `excerpt` VARCHAR(500) NOT NULL,
  `body` LONGTEXT NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Сообщения: форма обратной связи и личные кабинеты (компонент «система обмена сообщениями»)
CREATE TABLE IF NOT EXISTS `messages` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED DEFAULT NULL,
  `name` VARCHAR(120) NOT NULL,
  `email` VARCHAR(120) NOT NULL,
  `subject` VARCHAR(255) NOT NULL,
  `body` TEXT NOT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `status` ENUM('new','done') NOT NULL DEFAULT 'new',
  `reply` TEXT DEFAULT NULL,
  `replied_at` DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_user` (`user_id`),
  KEY `idx_status` (`status`),
  CONSTRAINT `fk_messages_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Журнал действий сотрудников (аудит создания учётных записей и ответов)
CREATE TABLE IF NOT EXISTS `audit_log` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `actor_login` VARCHAR(32) NOT NULL,
  `action` VARCHAR(64) NOT NULL,
  `details` VARCHAR(500) DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
