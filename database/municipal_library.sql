-- Municipal Library Database Export (CN5006 Part A)
-- Generated: 2026-12-18 12:58:46

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

CREATE DATABASE IF NOT EXISTS `municipal_library`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;
USE `municipal_library`;

-- --------------------------------------------------------
-- Table structure for `roles`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `roles`;
CREATE TABLE `roles` (
  `role_id` int NOT NULL AUTO_INCREMENT,
  `role_name` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`role_id`),
  UNIQUE KEY `role_name` (`role_name`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for `roles`
INSERT INTO `roles` (`role_id`, `role_name`) VALUES (2, 'Librarian');
INSERT INTO `roles` (`role_id`, `role_name`) VALUES (1, 'Member');

-- --------------------------------------------------------
-- Table structure for `registration_codes`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `registration_codes`;
CREATE TABLE `registration_codes` (
  `id` int NOT NULL AUTO_INCREMENT,
  `reg_code` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role_id` int NOT NULL,
  `assigned_to` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `expires_at` datetime NOT NULL,
  `used` tinyint(1) DEFAULT '0',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_registration_codes_reg_code` (`reg_code`),
  KEY `idx_registration_codes_role_id` (`role_id`),
  KEY `idx_registration_codes_assigned_to` (`assigned_to`),
  CONSTRAINT `fk_registration_codes_role` FOREIGN KEY (`role_id`) REFERENCES `roles` (`role_id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for `registration_codes`
INSERT INTO `registration_codes` (`id`, `reg_code`, `role_id`, `assigned_to`, `expires_at`, `used`) VALUES (1, 'ATH-MEM-101', 1, 'Member 1', '2027-12-31 23:59:59', 0);
INSERT INTO `registration_codes` (`id`, `reg_code`, `role_id`, `assigned_to`, `expires_at`, `used`) VALUES (2, 'ATH-MEM-102', 1, 'Member 2', '2027-12-31 23:59:59', 0);
INSERT INTO `registration_codes` (`id`, `reg_code`, `role_id`, `assigned_to`, `expires_at`, `used`) VALUES (3, 'ATH-MEM-103', 1, 'Member 3', '2027-12-31 23:59:59', 0);
INSERT INTO `registration_codes` (`id`, `reg_code`, `role_id`, `assigned_to`, `expires_at`, `used`) VALUES (4, 'ATH-LIB-201', 2, 'Librarian 1', '2027-12-31 23:59:59', 0);
INSERT INTO `registration_codes` (`id`, `reg_code`, `role_id`, `assigned_to`, `expires_at`, `used`) VALUES (5, 'ATH-LIB-202', 2, 'Librarian 2', '2027-12-31 23:59:59', 0);
INSERT INTO `registration_codes` (`id`, `reg_code`, `role_id`, `assigned_to`, `expires_at`, `used`) VALUES (6, 'ATH-LIB-203', 2, 'Librarian 3', '2027-12-31 23:59:59', 0);

-- --------------------------------------------------------
-- Table structure for `users`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `user_id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(150) COLLATE utf8mb4_general_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `role_id` int NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`user_id`),
  UNIQUE KEY `email` (`email`),
  KEY `role_id` (`role_id`),
  CONSTRAINT `users_ibfk_1` FOREIGN KEY (`role_id`) REFERENCES `roles` (`role_id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for `users`
INSERT INTO `users` (`user_id`, `username`, `email`, `password`, `role_id`, `created_at`) VALUES (3, 'member1', 'member@library.gr', '$2y$12$DHQA.f0jgC1Ri74PZgxFseg6no05sjn5dApP206JBQACVUvklI1ee', 1, '2026-12-15 09:41:17');
INSERT INTO `users` (`user_id`, `username`, `email`, `password`, `role_id`, `created_at`) VALUES (4, 'librarian1', 'librarian@library.gr', '$2y$12$Uc0VbGQIYzvw8XxHZ3/ZAuILkWmGaqFeLesHX1KgCCMsoeTsPXJjK', 2, '2026-12-15 09:43:00');
INSERT INTO `users` (`user_id`, `username`, `email`, `password`, `role_id`, `created_at`) VALUES (6, 'maria', 'maria2000@gmail.com', '$2y$12$gYjwebgNGBXCEWnMmBv9MeGzUO7sgXgb1yOr8bxbdFY2J8YztFDKC', 1, '2026-12-17 09:46:25');

-- --------------------------------------------------------
-- Table structure for `books`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `books`;
CREATE TABLE `books` (
  `book_id` int NOT NULL AUTO_INCREMENT,
  `title` varchar(200) COLLATE utf8mb4_general_ci NOT NULL,
  `author` varchar(150) COLLATE utf8mb4_general_ci NOT NULL,
  `isbn` varchar(30) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `category` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_general_ci,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`book_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Table structure for `reservations`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `reservations`;
CREATE TABLE `reservations` (
  `reservation_id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `book_id` int NOT NULL,
  `reservation_date` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `status` enum('active','cancelled','fulfilled') COLLATE utf8mb4_general_ci DEFAULT 'active',
  PRIMARY KEY (`reservation_id`),
  KEY `user_id` (`user_id`),
  KEY `idx_book_status` (`book_id`,`status`),
  CONSTRAINT `reservations_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`),
  CONSTRAINT `reservations_ibfk_2` FOREIGN KEY (`book_id`) REFERENCES `books` (`book_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Table structure for `loans`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `loans`;
CREATE TABLE `loans` (
  `loan_id` int NOT NULL AUTO_INCREMENT,
  `reservation_id` int NOT NULL,
  `librarian_id` int NOT NULL,
  `loan_date` date NOT NULL,
  `due_date` date NOT NULL,
  `return_date` date DEFAULT NULL,
  PRIMARY KEY (`loan_id`),
  UNIQUE KEY `reservation_id` (`reservation_id`),
  KEY `librarian_id` (`librarian_id`),
  KEY `idx_return_date` (`return_date`),
  CONSTRAINT `loans_ibfk_1` FOREIGN KEY (`reservation_id`) REFERENCES `reservations` (`reservation_id`),
  CONSTRAINT `loans_ibfk_2` FOREIGN KEY (`librarian_id`) REFERENCES `users` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

SET FOREIGN_KEY_CHECKS = 1;
