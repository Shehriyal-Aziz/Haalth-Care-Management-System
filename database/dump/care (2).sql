

-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Jan 02, 2026 at 02:28 PM
-- Server version: 8.0.43
-- PHP Version: 8.3.14

SET FOREIGN_KEY_CHECKS=0;
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `care`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

DROP TABLE IF EXISTS `admins`;
CREATE TABLE IF NOT EXISTS `admins` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `Admin-name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `Admin-email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `Admin-password` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

DROP TABLE IF EXISTS `appointments`;
CREATE TABLE IF NOT EXISTS `appointments` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `patient_name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `patient_email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone_number` bigint NOT NULL,
  `appointment_date` date NOT NULL,
  `user_id` int NOT NULL,
  `reason_for_visit` text COLLATE utf8mb4_unicode_ci,
  `status` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Not Approved',
  `department` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `city` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `doctor_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `appointments_doctor_id_foreign` (`doctor_id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `appointments`
--

INSERT INTO `appointments` (`id`, `patient_name`, `patient_email`, `phone_number`, `appointment_date`, `user_id`, `reason_for_visit`, `status`, `department`, `city`, `doctor_id`, `created_at`, `updated_at`) VALUES
(1, 'SHEHRIYAL AZIZ', 'shehryal123@gmail.com', 3162830005, '2025-12-25', 6, 'neck pain', 'Approved', NULL, 'karachi', 5, '2025-12-24 07:27:04', '2025-12-25 13:45:13'),
(2, 'yaya', 'yaya34@gmail.com', 3162830565, '2026-04-23', 6, 'salaala', 'Rejected', NULL, 'isl', 5, '2025-12-24 07:35:01', '2025-12-25 13:45:31');

-- --------------------------------------------------------

--
-- Table structure for table `branches`
--

DROP TABLE IF EXISTS `branches`;
CREATE TABLE IF NOT EXISTS `branches` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `branch_name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `city` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `latitude` decimal(10,7) NOT NULL,
  `longitude` decimal(10,7) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `branches`
--

INSERT INTO `branches` (`id`, `branch_name`, `city`, `latitude`, `longitude`, `created_at`, `updated_at`) VALUES
(1, 'DHA Main Clinic', 'Karachi', 24.8138000, 67.0305000, '2025-12-26 11:09:13', '2025-12-26 11:09:13'),
(2, 'Clifton Medical Center', 'Karachi', 24.8075000, 67.0290000, '2025-12-26 11:09:13', '2025-12-26 11:09:13'),
(3, 'Gulshan-e-Iqbal Branch', 'Karachi', 24.9180000, 67.0971000, '2025-12-26 11:09:13', '2025-12-26 11:09:13'),
(4, 'Blue Area Clinic', 'Islamabad', 33.7205000, 73.0586000, '2025-12-26 11:09:13', '2025-12-26 11:09:13'),
(5, 'F-10 Markaz Branch', 'Islamabad', 33.6920000, 73.0110000, '2025-12-26 11:09:13', '2025-12-26 11:09:13'),
(6, 'Johar Town Clinic', 'Lahore', 31.4697000, 74.2728000, '2025-12-26 11:09:13', '2025-12-26 11:09:13'),
(7, 'DHA Lahore Branch', 'Lahore', 31.4699000, 74.4100000, '2025-12-26 11:09:13', '2025-12-26 11:09:13'),
(8, 'Lahore Central Clinic', 'lahore', 31.5204000, 74.3587000, '2025-12-26 07:37:35', '2025-12-26 07:37:35');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
CREATE TABLE IF NOT EXISTS `cache` (
  `key` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('care-cache-d39edb491d85084ce42c6a72209e984f', 'i:1;', 1767363402),
('care-cache-d39edb491d85084ce42c6a72209e984f:timer', 'i:1767363402;', 1767363402);

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
CREATE TABLE IF NOT EXISTS `cache_locks` (
  `key` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cities`
--

DROP TABLE IF EXISTS `cities`;
CREATE TABLE IF NOT EXISTS `cities` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `cityname` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `countryname` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Pakistan',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cities`
--

INSERT INTO `cities` (`id`, `cityname`, `countryname`, `created_at`, `updated_at`) VALUES
(1, 'karachi\r\n', 'Pakistan', NULL, NULL),
(2, 'Islamabad', 'Pakistan', NULL, NULL),
(3, 'lahore', 'Pakistan', '2025-12-25 13:21:17', '2025-12-25 13:21:17');

-- --------------------------------------------------------

--
-- Table structure for table `contacts`
--

DROP TABLE IF EXISTS `contacts`;
CREATE TABLE IF NOT EXISTS `contacts` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `subject` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `departments`
--

DROP TABLE IF EXISTS `departments`;
CREATE TABLE IF NOT EXISTS `departments` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `departments`
--

INSERT INTO `departments` (`id`, `name`, `created_at`, `updated_at`) VALUES
(2, 'mbbs', '2026-01-02 09:11:48', '2026-01-02 09:11:48'),
(3, 'Cardiology', '2026-01-02 14:20:59', '2026-01-02 14:20:59'),
(4, 'Neurology', '2026-01-02 14:20:59', '2026-01-02 14:20:59'),
(5, 'Orthopedics', '2026-01-02 14:20:59', '2026-01-02 14:20:59'),
(6, 'Pediatrics', '2026-01-02 14:20:59', '2026-01-02 14:20:59'),
(7, 'Dermatology', '2026-01-02 14:20:59', '2026-01-02 14:20:59'),
(8, 'Gynecology', '2026-01-02 14:20:59', '2026-01-02 14:20:59'),
(9, 'Oncology', '2026-01-02 14:20:59', '2026-01-02 14:20:59'),
(10, 'Psychiatry', '2026-01-02 14:20:59', '2026-01-02 14:20:59'),
(11, 'Radiology', '2026-01-02 14:20:59', '2026-01-02 14:20:59'),
(12, 'General Medicine', '2026-01-02 14:20:59', '2026-01-02 14:20:59');

-- --------------------------------------------------------

--
-- Table structure for table `doctors`
--

DROP TABLE IF EXISTS `doctors`;
CREATE TABLE IF NOT EXISTS `doctors` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `doctor_availabilities`
--

DROP TABLE IF EXISTS `doctor_availabilities`;
CREATE TABLE IF NOT EXISTS `doctor_availabilities` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `doctor_id` bigint UNSIGNED NOT NULL,
  `day_of_week` enum('Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday') COLLATE utf8mb4_unicode_ci NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `is_available` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `doctor_availabilities_doctor_id_day_of_week_unique` (`doctor_id`,`day_of_week`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `doctor_availabilities`
--

INSERT INTO `doctor_availabilities` (`id`, `doctor_id`, `day_of_week`, `start_time`, `end_time`, `is_available`, `created_at`, `updated_at`) VALUES
(1, 5, 'Monday', '09:00:00', '17:00:00', 1, '2025-12-26 14:21:21', '2025-12-26 14:21:21'),
(2, 5, 'Tuesday', '09:00:00', '17:00:00', 1, '2025-12-26 14:21:33', '2025-12-26 14:21:33'),
(3, 5, 'Wednesday', '09:00:00', '17:00:00', 1, '2025-12-26 14:21:33', '2025-12-26 14:21:33'),
(4, 5, 'Thursday', '09:00:00', '17:00:00', 1, '2025-12-26 14:21:33', '2025-12-26 14:21:33'),
(5, 5, 'Friday', '09:00:00', '13:00:00', 1, '2025-12-26 14:21:47', '2025-12-26 14:21:47'),
(6, 5, 'Saturday', '09:00:00', '17:00:00', 0, '2025-12-26 14:21:57', '2025-12-26 14:21:57'),
(7, 5, 'Sunday', '09:00:00', '17:00:00', 0, '2025-12-26 14:21:57', '2025-12-26 14:21:57'),
(8, 6, 'Monday', '09:00:00', '17:00:00', 1, '2026-01-02 02:51:02', '2026-01-02 02:51:02'),
(9, 6, 'Tuesday', '09:00:00', '17:00:00', 1, '2026-01-02 02:51:02', '2026-01-02 02:51:02'),
(10, 6, 'Wednesday', '09:00:00', '17:00:00', 1, '2026-01-02 02:51:02', '2026-01-02 02:51:02'),
(11, 6, 'Thursday', '09:00:00', '17:00:00', 1, '2026-01-02 02:51:02', '2026-01-02 02:51:02'),
(12, 6, 'Friday', '09:00:00', '17:00:00', 1, '2026-01-02 02:51:02', '2026-01-02 02:51:02'),
(13, 6, 'Saturday', '09:00:00', '17:00:00', 0, '2026-01-02 02:51:13', '2026-01-02 02:51:13'),
(14, 6, 'Sunday', '09:00:00', '17:00:00', 0, '2026-01-02 02:51:13', '2026-01-02 02:51:13');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
CREATE TABLE IF NOT EXISTS `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `uuid` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

DROP TABLE IF EXISTS `jobs`;
CREATE TABLE IF NOT EXISTS `jobs` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `queue` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
CREATE TABLE IF NOT EXISTS `job_batches` (
  `id` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `migration` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2025_12_12_092923_add_two_factor_columns_to_users_table', 1),
(5, '2025_12_12_093527_create_personal_access_tokens_table', 1),
(6, '2025_12_23_101652_create_admins_table', 1),
(7, '2025_12_23_101717_create_appointments_table', 1),
(8, '2025_12_23_101751_create_cities_table', 1),
(9, '2025_12_23_101845_create_doctors_table', 1),
(10, '2025_12_23_101927_create_doctor_availabilities_table', 1),
(11, '2025_12_23_101943_create_departments_table', 1),
(12, '2025_12_26_100948_create_branches_table', 2),
(13, '2025_12_26_101149_add_branch_id_to_users_table', 3),
(14, '2025_12_26_112656_add_branch_id_to_users_table', 4),
(15, '2025_12_26_190526_create_doctor_availabilities_table', 5),
(16, '2025_12_27_051646_create_monthly_appointment_reports_table', 6),
(18, '2026_01_02_062056_create_contacts_table', 7),
(19, '2026_01_02_133451_create_departments_table', 7);

-- --------------------------------------------------------

--
-- Table structure for table `monthly_appointment_reports`
--

DROP TABLE IF EXISTS `monthly_appointment_reports`;
CREATE TABLE IF NOT EXISTS `monthly_appointment_reports` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

DROP TABLE IF EXISTS `personal_access_tokens`;
CREATE TABLE IF NOT EXISTS `personal_access_tokens` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint UNSIGNED NOT NULL,
  `name` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`),
  KEY `personal_access_tokens_expires_at_index` (`expires_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
CREATE TABLE IF NOT EXISTS `sessions` (
  `id` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('8uLz8LV3mQVFPNWpbhtlWeuPLReuP65s9OPQ6WHt', 6, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiVU5nSXNTc2Z6SXpQQThMU3RsajdhRTl1enFTdmV3V1o3ZGNBWlc2MiI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mzc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9nZXQtYWxsLWRvY3RvcnMiO3M6NToicm91dGUiO3M6MTU6ImdldC5hbGwuZG9jdG9ycyI7fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjY7czoyMToicGFzc3dvcmRfaGFzaF9zYW5jdHVtIjtzOjYwOiIkMnkkMTIkVEVlOG9KaGJJY2l3TjNXbkR6N0hRdTJ0N0tJR2UySXk3NjQwS1h3RTNZcnVJYXF3UElkaVMiO30=', 1767340306),
('zwvtdj1NfX8R2zBrddn9YXZWUz7xiIiWpphqCYWw', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiaXNXdzAwRmkwVUFkYmw0dG5IcEdHTFA5Y2tIUlBvSkRabmdhMmVlaCI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mzc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9nZXQtYWxsLWRvY3RvcnMiO3M6NToicm91dGUiO3M6MTU6ImdldC5hbGwuZG9jdG9ycyI7fX0=', 1767363812);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `two_factor_secret` text COLLATE utf8mb4_unicode_ci,
  `two_factor_recovery_codes` text COLLATE utf8mb4_unicode_ci,
  `two_factor_confirmed_at` timestamp NULL DEFAULT NULL,
  `role` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'user',
  `doctorstatus` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'null',
  `phone` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'not provided',
  `specialization` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'not provided',
  `cv` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'not provided',
  `city` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'not provided',
  `branch_id` bigint UNSIGNED DEFAULT NULL,
  `starttime` time DEFAULT NULL,
  `stoptime` time DEFAULT NULL,
  `experience` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'not provided',
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `current_team_id` bigint UNSIGNED DEFAULT NULL,
  `profile_photo_path` varchar(2048) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  KEY `users_branch_id_foreign` (`branch_id`)
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `two_factor_secret`, `two_factor_recovery_codes`, `two_factor_confirmed_at`, `role`, `doctorstatus`, `phone`, `specialization`, `cv`, `city`, `branch_id`, `starttime`, `stoptime`, `experience`, `remember_token`, `current_team_id`, `profile_photo_path`, `created_at`, `updated_at`) VALUES
(1, 'admin', 'shehryal123@gmail.com', '2025-12-24 06:50:13', '$2y$12$Yxa15nkh/4O8YxXk9RBPReHMtdayW3exnLRytVLKJoT2zX325deiu', NULL, NULL, NULL, 'admin', 'null', 'not provided', 'not provided', 'not provided', 'not provided', NULL, NULL, NULL, 'not provided', NULL, NULL, NULL, '2025-12-24 06:49:42', '2025-12-24 06:50:13'),
(5, 'lala', 'liangsiperfecter@gmail.com', '2025-12-24 07:04:39', '$2y$12$2miCbQdWAdmKicT5QTq7iOV4ErtG3D4OgTTDTMuu7rTYFf2L.rrki', NULL, NULL, NULL, 'doctor', 'accepted', '03278420130', 'mbbs', '1766577922_203007144.png', 'karachi', 1, '17:05:00', '22:10:00', '3', 'l8kiWgNH5vIh79mM5XTKNEpjYYnrgM8lygO14lz4oUBePjo5lnmINk8at7CD', NULL, NULL, '2025-12-24 07:03:55', '2025-12-26 06:36:52'),
(6, 'user', 'shehriyalaziz38@gmail.com', '2025-12-24 07:08:05', '$2y$12$TEe8oJhbIciwN3WnDz7HQu2t7KIGe2Iy7640KXwE3YruIaqwPIdiS', NULL, NULL, NULL, 'user', 'null', '03278420130', 'Psychiatry', '1767339937_screencapture-127-0-0-1-8000-admin-contacts-2026-01-02-11_54_48.png', 'lahore', 6, NULL, NULL, '5', NULL, NULL, NULL, '2025-12-24 07:07:39', '2026-01-02 02:46:14'),
(8, 'female', 'naginaaziz653@gmail.com', '2026-01-01 05:31:13', '$2y$12$dxw45f3Wn.8iW527zOAs4u7EnIZU132Fjo0z79aHpxYKURZlYtHa6', NULL, NULL, NULL, 'user', 'null', 'not provided', 'not provided', 'not provided', 'not provided', NULL, NULL, NULL, 'not provided', NULL, NULL, NULL, '2026-01-01 05:30:55', '2026-01-01 05:31:13'),
(9, 'kuta', 'kuta123@gmail.com', NULL, '$2y$12$Aedp9FYgHXVGe0E4ujVQPuOt7gnK.h4lcS5WjQDdqqyWSY5mhSPZe', NULL, NULL, NULL, 'user', 'null', 'not provided', 'not provided', 'not provided', 'not provided', NULL, NULL, NULL, 'not provided', NULL, NULL, NULL, '2026-01-01 06:19:43', '2026-01-01 06:19:43'),
(10, 'Dr. Ayesha Khan', 'ayesha.khan@hospital.com', '2026-01-02 13:21:16', '$2y$12$LQv3c1yqBWVHxkd0LHAkCOYz6TtxMQJqhN8/LewY5GQIv0nHdBP7W', NULL, NULL, NULL, 'doctor', 'accepted', '0300-1234567', 'Cardiologist', 'not provided', 'karachi', 1, '09:00:00', '17:00:00', '8 years', NULL, NULL, NULL, '2026-01-02 13:21:16', '2026-01-02 13:21:16'),
(11, 'Dr. Ahmed Raza', 'ahmed.raza@hospital.com', '2026-01-02 13:21:16', '$2y$12$LQv3c1yqBWVHxkd0LHAkCOYz6TtxMQJqhN8/LewY5GQIv0nHdBP7W', NULL, NULL, NULL, 'doctor', 'accepted', '0321-9876543', 'Neurologist', 'not provided', 'Islamabad', 4, '10:00:00', '18:00:00', '12 years', NULL, NULL, NULL, '2026-01-02 13:21:16', '2026-01-02 13:21:16'),
(12, 'Dr. Fatima Ali', 'fatima.ali@hospital.com', '2026-01-02 13:21:16', '$2y$12$LQv3c1yqBWVHxkd0LHAkCOYz6TtxMQJqhN8/LewY5GQIv0nHdBP7W', NULL, NULL, NULL, 'doctor', 'accepted', '0333-4567890', 'Pediatrician', 'not provided', 'karachi', 2, '08:00:00', '16:00:00', '6 years', NULL, NULL, NULL, '2026-01-02 13:21:16', '2026-01-02 13:21:16'),
(13, 'Dr. Bilal Hussain', 'bilal.hussain@hospital.com', '2026-01-02 13:21:16', '$2y$12$LQv3c1yqBWVHxkd0LHAkCOYz6TtxMQJqhN8/LewY5GQIv0nHdBP7W', NULL, NULL, NULL, 'doctor', 'accepted', '0345-2345678', 'Orthopedic Surgeon', 'not provided', 'lahore', 6, '09:00:00', '17:00:00', '15 years', NULL, NULL, NULL, '2026-01-02 13:21:16', '2026-01-02 13:21:16'),
(14, 'Dr. Sana Malik', 'sana.malik@hospital.com', '2026-01-02 13:21:16', '$2y$12$LQv3c1yqBWVHxkd0LHAkCOYz6TtxMQJqhN8/LewY5GQIv0nHdBP7W', NULL, NULL, NULL, 'doctor', 'accepted', '0300-8765432', 'Dermatologist', 'not provided', 'karachi', 3, '11:00:00', '19:00:00', '5 years', NULL, NULL, NULL, '2026-01-02 13:21:16', '2026-01-02 13:21:16'),
(15, 'Dr. Usman Ali', 'usman.ali@hospital.com', '2026-01-02 13:21:16', '$2y$12$LQv3c1yqBWVHxkd0LHAkCOYz6TtxMQJqhN8/LewY5GQIv0nHdBP7W', NULL, NULL, NULL, 'doctor', 'accepted', '0321-5678901', 'General Physician', 'not provided', 'Islamabad', 5, '08:00:00', '20:00:00', '10 years', NULL, NULL, NULL, '2026-01-02 13:21:16', '2026-01-02 13:21:16'),
(16, 'Dr. Hira Naveed', 'hira.naveed@hospital.com', '2026-01-02 13:21:16', '$2y$12$LQv3c1yqBWVHxkd0LHAkCOYz6TtxMQJqhN8/LewY5GQIv0nHdBP7W', NULL, NULL, NULL, 'doctor', 'accepted', '0333-7890123', 'Gynecologist', 'not provided', 'lahore', 7, '09:00:00', '17:00:00', '9 years', NULL, NULL, NULL, '2026-01-02 13:21:16', '2026-01-02 13:21:16'),
(17, 'Dr. Imran Tariq', 'imran.tariq@hospital.com', '2026-01-02 13:21:16', '$2y$12$LQv3c1yqBWVHxkd0LHAkCOYz6TtxMQJqhN8/LewY5GQIv0nHdBP7W', NULL, NULL, NULL, 'doctor', 'accepted', '0345-3456789', 'ENT Specialist', 'not provided', 'karachi', 1, '10:00:00', '18:00:00', '7 years', NULL, NULL, NULL, '2026-01-02 13:21:16', '2026-01-02 13:21:16'),
(18, 'Dr. Rabia Nawaz', 'rabia.nawaz@hospital.com', '2026-01-02 13:21:16', '$2y$12$LQv3c1yqBWVHxkd0LHAkCOYz6TtxMQJqhN8/LewY5GQIv0nHdBP7W', NULL, NULL, NULL, 'doctor', 'accepted', '0300-6789012', 'Psychiatrist', 'not provided', 'lahore', 8, '09:00:00', '17:00:00', '11 years', NULL, NULL, NULL, '2026-01-02 13:21:16', '2026-01-02 13:21:16'),
(19, 'Dr. Kamran Ashraf', 'kamran.ashraf@hospital.com', '2026-01-02 13:21:16', '$2y$12$LQv3c1yqBWVHxkd0LHAkCOYz6TtxMQJqhN8/LewY5GQIv0nHdBP7W', NULL, NULL, NULL, 'doctor', 'accepted', '0321-4567890', 'Urologist', 'not provided', 'Islamabad', 4, '08:00:00', '16:00:00', '13 years', NULL, NULL, NULL, '2026-01-02 13:21:16', '2026-01-02 13:21:16'),
(20, 'Dr. Zainab Javed', 'zainab.javed@hospital.com', '2026-01-02 13:21:16', '$2y$12$LQv3c1yqBWVHxkd0LHAkCOYz6TtxMQJqhN8/LewY5GQIv0nHdBP7W', NULL, NULL, NULL, 'doctor', 'accepted', '0333-8901234', 'Dental Surgeon', 'not provided', 'karachi', 2, '09:00:00', '18:00:00', '4 years', NULL, NULL, NULL, '2026-01-02 13:21:16', '2026-01-02 13:21:16'),
(21, 'Dr. Mariam Khan', 'mariam.khan@hospital.com', '2026-01-02 13:21:16', '$2y$12$LQv3c1yqBWVHxkd0LHAkCOYz6TtxMQJqhN8/LewY5GQIv0nHdBP7W', NULL, NULL, NULL, 'doctor', 'accepted', '0345-9012345', 'Psychologist', 'not provided', 'Islamabad', 5, '10:00:00', '19:00:00', '6 years', NULL, NULL, NULL, '2026-01-02 13:21:16', '2026-01-02 13:21:16');

--
-- Constraints for dumped tables
--

--
-- Constraints for table `appointments`
--
ALTER TABLE `appointments`
  ADD CONSTRAINT `appointments_doctor_id_foreign` FOREIGN KEY (`doctor_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `doctor_availabilities`
--
ALTER TABLE `doctor_availabilities`
  ADD CONSTRAINT `doctor_availabilities_doctor_id_foreign` FOREIGN KEY (`doctor_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_branch_id_foreign` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
SET FOREIGN_KEY_CHECKS=1;
