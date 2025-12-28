-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 19, 2025 at 05:22 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `guardhouse`
--

-- --------------------------------------------------------

--
-- Table structure for table `access_rules`
--

CREATE TABLE `access_rules` (
  `rule_id` bigint(20) UNSIGNED NOT NULL,
  `start_hour` time DEFAULT NULL,
  `end_hour` time DEFAULT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `access_rules`
--

INSERT INTO `access_rules` (`rule_id`, `start_hour`, `end_hour`, `description`, `created_at`, `updated_at`) VALUES
(1, '09:00:00', '18:00:00', 'Gym for Weekdays Only', NULL, NULL),
(2, '09:00:00', '19:00:00', 'Pool for All', '2025-09-10 21:45:41', '2025-09-10 21:45:41'),
(3, '12:00:00', '00:00:00', 'Everyday', '2025-09-11 07:36:29', '2025-09-11 07:36:29'),
(4, '13:00:00', '00:00:00', NULL, '2025-09-12 00:43:39', '2025-09-12 00:43:39');

-- --------------------------------------------------------

--
-- Table structure for table `access_rule_templates`
--

CREATE TABLE `access_rule_templates` (
  `art_id` bigint(20) UNSIGNED NOT NULL,
  `rule_id` bigint(20) UNSIGNED NOT NULL,
  `template_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `facilities`
--

CREATE TABLE `facilities` (
  `facility_id` bigint(20) UNSIGNED NOT NULL,
  `rule_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name` varchar(100) NOT NULL,
  `location` varchar(100) DEFAULT NULL,
  `capacity` int(11) DEFAULT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `facilities`
--

INSERT INTO `facilities` (`facility_id`, `rule_id`, `name`, `location`, `capacity`, `image_url`, `created_at`, `updated_at`) VALUES
(1, 1, 'Gym', 'Tower A', 50, 'http://127.0.0.1:8000/storage/facilities/NZxVGUXvBCu2OArYno1DxfwdfUe36VeDnJabMOkS.webp', '2025-09-09 07:20:45', '2025-09-09 07:20:45'),
(3, 2, 'Pool', 'Tower B', 30, 'http://127.0.0.1:8000/storage/facilities/TmDtXAHtdmYLCeFvsLfcZAIXfoAjn9XYzw6zZa1F.jpg', '2025-09-10 21:36:15', '2025-09-10 21:45:41'),
(4, 4, 'Badminton Court', 'Tower C', 20, 'http://127.0.0.1:8000/storage/facilities/ivuNBn5O0O7abMrB0x0v65vz5lgDToAS8GMrlkZA.webp', '2025-09-11 07:35:31', '2025-09-12 00:43:39');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `guards`
--

CREATE TABLE `guards` (
  `guard_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `id_num` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `shift` enum('morning','evening','night') DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `guards`
--

INSERT INTO `guards` (`guard_id`, `user_id`, `id_num`, `name`, `shift`, `created_at`, `updated_at`) VALUES
(1, 10, 214321, 'Janga', 'morning', '2025-09-11 23:48:47', '2025-09-12 00:10:06'),
(2, 11, 23124, 'Mikael', 'night', '2025-09-12 00:09:33', '2025-09-12 00:10:35');

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2025_09_08_130337_create_residents_table', 2),
(5, '2025_09_08_130357_create_guards_table', 2),
(6, '2025_09_08_130407_create_visitors_table', 2),
(7, '2025_09_08_130415_create_qrcodes_table', 2),
(8, '2025_09_08_130435_create_facilities_table', 2),
(9, '2025_09_08_130449_create_access_rules_table', 2),
(10, '2025_09_08_130457_create_templates_table', 2),
(11, '2025_09_08_130509_create_parking_table', 2),
(12, '2025_09_08_130520_create_visitor_facility_access_table', 3),
(13, '2025_09_08_130531_create_access_rule_templates_table', 3);

-- --------------------------------------------------------

--
-- Table structure for table `parking`
--

CREATE TABLE `parking` (
  `parking_id` bigint(20) UNSIGNED NOT NULL,
  `resident_id` bigint(20) UNSIGNED DEFAULT NULL,
  `visitor_id` bigint(20) UNSIGNED DEFAULT NULL,
  `level` varchar(20) NOT NULL,
  `slot_no` varchar(20) NOT NULL,
  `assigned_at` datetime NOT NULL DEFAULT current_timestamp(),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `qrcodes`
--

CREATE TABLE `qrcodes` (
  `qrcode_id` bigint(20) UNSIGNED NOT NULL,
  `visitor_id` bigint(20) UNSIGNED NOT NULL,
  `content` varchar(255) NOT NULL,
  `qr_image_url` varchar(255) DEFAULT NULL,
  `issued_at` datetime NOT NULL DEFAULT current_timestamp(),
  `expires_at` datetime NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `qrcodes`
--

INSERT INTO `qrcodes` (`qrcode_id`, `visitor_id`, `content`, `qr_image_url`, `issued_at`, `expires_at`, `is_active`, `created_at`, `updated_at`) VALUES
(5, 11, '{\"visitor_code\":\"571427\",\"issued_at\":\"2025-09-22 14:26:31\"}', 'storage/qrcodes/571427.png', '2025-09-22 14:26:31', '2025-09-23 14:26:31', 0, '2025-09-22 06:26:31', '2025-11-13 18:32:46'),
(6, 12, '{\"visitor_code\":\"4459144\",\"issued_at\":\"2025-11-14 02:34:30\"}', 'storage/qrcodes/4459144.png', '2025-11-14 02:34:30', '2025-11-15 02:34:30', 0, '2025-11-13 18:34:30', '2025-11-18 20:15:52'),
(7, 13, '{\"visitor_code\":\"26615574\",\"issued_at\":\"2025-11-19 04:16:52\"}', 'storage/qrcodes/26615574.png', '2025-11-19 04:16:52', '2025-11-20 04:16:52', 1, '2025-11-18 20:16:53', '2025-11-18 20:16:53');

-- --------------------------------------------------------

--
-- Table structure for table `residents`
--

CREATE TABLE `residents` (
  `resident_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `unit_no` varchar(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `vehicle_type` varchar(50) DEFAULT NULL,
  `vehicle_no_plate` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `residents`
--

INSERT INTO `residents` (`resident_id`, `user_id`, `name`, `phone`, `unit_no`, `created_at`, `updated_at`, `vehicle_type`, `vehicle_no_plate`) VALUES
(1, 3, 'Roy', '0145632781', 'B-03-12', '2025-09-12 06:43:36', '2025-09-12 06:43:36', 'Car', 'BJM1234'),
(2, 4, 'Hazim', '60123456789', 'A-01-01', '2025-09-09 00:48:06', '2025-09-13 05:38:57', 'Car', 'WNA4321'),
(3, 5, 'Azuan', '01122223333', 'A-02-05', '2025-09-09 01:43:05', '2025-09-13 05:36:44', 'Motorcycle', 'DWA1234'),
(6, 9, 'Tajul', '60123457778', 'C-05-08', '2025-09-09 02:00:55', '2025-09-09 02:00:55', 'Motorcycle', 'WQE1234');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('JOjdlYMw3EE6iOiJZfx7wJbh17FIG7i4gIbwpoK4', 10, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiQ2drWkxxMG5EYURhSDJ3MWd5aVZZbUhYaXdXMkg3cVFLdUMybjl6VSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzU6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9ndWFyZC9zY2FuLXFyIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTA7fQ==', 1763526008),
('UFReg814KiitOiNd5llUzJphDpeZeNUtE6SAe5u8', 3, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiSjQ1cHFqeTcydUlMMHZLVkpmQlA4dTVyMld2SXFVNjM4QjR2bHNHdCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NDQ6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9yZXNpZGVudC92aXNpdG9yL3FyLzEzIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6Mzt9', 1763525979);

-- --------------------------------------------------------

--
-- Table structure for table `templates`
--

CREATE TABLE `templates` (
  `template_id` bigint(20) UNSIGNED NOT NULL,
  `template_name` varchar(100) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('Admin','Guard','Resident') NOT NULL DEFAULT 'Resident',
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Iman', 'iman@gmail.com', NULL, '$2y$12$sfpfTF4CKXiogepuudCza.m8b7srTFMy0BmCodPOtJrWnjy2JTwr2', 'Admin', NULL, '2025-08-27 19:27:46', '2025-08-27 19:27:46'),
(3, 'Roy', 'azrai@gmail.com', NULL, '$2y$12$2jop8gnIDDwLHiD9mPwKje8PjqVNg9iyhnHrXc6OARZ7yvuAuV2uy', 'Resident', NULL, '2025-08-27 19:29:30', '2025-08-27 19:29:30'),
(4, 'Hazim', 'hazim@gmail.com', NULL, '$2y$12$FNV/PlPVzDoPs5dx7ZG8w.hpwLNS5JT4D1LHwyBMCJmFydgtCj0Yi', 'Resident', NULL, '2025-09-09 00:48:06', '2025-09-13 05:38:57'),
(5, 'Azuan', 'juan@gmail.com', NULL, '$2y$12$oTW.nnkfTmMF6kif04/y2Of2c0hinGxhe7GeB16OzSzPr25N1kiIS', 'Resident', NULL, '2025-09-09 01:43:05', '2025-09-13 05:36:44'),
(9, 'Tajul', 'tajul@gmail.com', NULL, '$2y$12$GMHdURoeJlhXVWjgDLssVeCa0fdogHirSoPWgq4xh7Frtgt9Ys/t6', 'Resident', NULL, '2025-09-09 02:00:55', '2025-09-09 02:00:55'),
(10, 'Janga', 'jang@gmail.com', NULL, '$2y$12$RE4nWKWWmbY6tVnhgx8Gguf1xVaRCviyQG7Z7G8OpNq4bvkDoDboK', 'Guard', NULL, '2025-09-11 23:48:47', '2025-09-12 00:10:06'),
(11, 'Mikael', 'mika@gmail.com', NULL, '$2y$12$MEH73nj5JSEdnRjxcUJMae7G1.tCPZaCW85n0NaIyP.R31vsxt2ta', 'Guard', NULL, '2025-09-12 00:09:33', '2025-09-12 00:09:33');

-- --------------------------------------------------------

--
-- Table structure for table `visitors`
--

CREATE TABLE `visitors` (
  `visitor_id` bigint(20) UNSIGNED NOT NULL,
  `visitor_code` varchar(50) NOT NULL,
  `resident_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `visitor_type` enum('Relative','Family','Guest','Contractor','Maintenance') DEFAULT NULL,
  `ic_passport` varchar(50) NOT NULL,
  `phone` varchar(22) NOT NULL,
  `vehicle_type` enum('Car','Motorcycle','Lorry','Van') DEFAULT NULL,
  `vehicle_no` varchar(20) DEFAULT NULL,
  `purpose` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `visitors`
--

INSERT INTO `visitors` (`visitor_id`, `visitor_code`, `resident_id`, `name`, `visitor_type`, `ic_passport`, `phone`, `vehicle_type`, `vehicle_no`, `purpose`, `created_at`, `updated_at`) VALUES
(11, '571427', 1, 'Dee', 'Guest', '031121-05-2735', '01122223333', 'Car', 'WEE1234', 'Visit', '2025-09-22 06:26:31', '2025-09-22 06:26:31'),
(12, '4459144', 1, 'Hilman Nafis', 'Family', '031121-05-2735', '01122223333', 'Car', 'WES1234', 'Melawat', '2025-11-13 18:34:30', '2025-11-13 18:34:30'),
(13, '26615574', 1, 'Iman', 'Contractor', '931412-09-1202', '01121931929', 'Motorcycle', 'WEO 9876', 'Check house defect', '2025-11-18 20:16:52', '2025-11-18 20:16:52');

-- --------------------------------------------------------

--
-- Table structure for table `visitor_facility_access`
--

CREATE TABLE `visitor_facility_access` (
  `vfa_id` bigint(20) UNSIGNED NOT NULL,
  `visitor_id` bigint(20) UNSIGNED NOT NULL,
  `facility_id` bigint(20) UNSIGNED NOT NULL,
  `access_time` datetime NOT NULL DEFAULT current_timestamp(),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `access_rules`
--
ALTER TABLE `access_rules`
  ADD PRIMARY KEY (`rule_id`);

--
-- Indexes for table `access_rule_templates`
--
ALTER TABLE `access_rule_templates`
  ADD PRIMARY KEY (`art_id`),
  ADD UNIQUE KEY `access_rule_templates_rule_id_template_id_unique` (`rule_id`,`template_id`),
  ADD KEY `access_rule_templates_template_id_foreign` (`template_id`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `facilities`
--
ALTER TABLE `facilities`
  ADD PRIMARY KEY (`facility_id`),
  ADD KEY `fk_facilities_rule` (`rule_id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `guards`
--
ALTER TABLE `guards`
  ADD PRIMARY KEY (`guard_id`),
  ADD KEY `guards_user_id_foreign` (`user_id`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `parking`
--
ALTER TABLE `parking`
  ADD PRIMARY KEY (`parking_id`),
  ADD KEY `parking_resident_id_foreign` (`resident_id`),
  ADD KEY `parking_visitor_id_foreign` (`visitor_id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `qrcodes`
--
ALTER TABLE `qrcodes`
  ADD PRIMARY KEY (`qrcode_id`),
  ADD UNIQUE KEY `qrcodes_content_unique` (`content`),
  ADD KEY `qrcodes_visitor_id_foreign` (`visitor_id`);

--
-- Indexes for table `residents`
--
ALTER TABLE `residents`
  ADD PRIMARY KEY (`resident_id`),
  ADD KEY `residents_user_id_foreign` (`user_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `templates`
--
ALTER TABLE `templates`
  ADD PRIMARY KEY (`template_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indexes for table `visitors`
--
ALTER TABLE `visitors`
  ADD PRIMARY KEY (`visitor_id`),
  ADD UNIQUE KEY `visitor_code` (`visitor_code`),
  ADD KEY `visitors_resident_id_foreign` (`resident_id`);

--
-- Indexes for table `visitor_facility_access`
--
ALTER TABLE `visitor_facility_access`
  ADD PRIMARY KEY (`vfa_id`),
  ADD UNIQUE KEY `vfa_vid_fid_time_uq` (`visitor_id`,`facility_id`,`access_time`),
  ADD KEY `visitor_facility_access_facility_id_foreign` (`facility_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `access_rules`
--
ALTER TABLE `access_rules`
  MODIFY `rule_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `access_rule_templates`
--
ALTER TABLE `access_rule_templates`
  MODIFY `art_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `facilities`
--
ALTER TABLE `facilities`
  MODIFY `facility_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `guards`
--
ALTER TABLE `guards`
  MODIFY `guard_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `parking`
--
ALTER TABLE `parking`
  MODIFY `parking_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `qrcodes`
--
ALTER TABLE `qrcodes`
  MODIFY `qrcode_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `residents`
--
ALTER TABLE `residents`
  MODIFY `resident_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `templates`
--
ALTER TABLE `templates`
  MODIFY `template_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `visitors`
--
ALTER TABLE `visitors`
  MODIFY `visitor_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `visitor_facility_access`
--
ALTER TABLE `visitor_facility_access`
  MODIFY `vfa_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `access_rule_templates`
--
ALTER TABLE `access_rule_templates`
  ADD CONSTRAINT `access_rule_templates_rule_id_foreign` FOREIGN KEY (`rule_id`) REFERENCES `access_rules` (`rule_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `access_rule_templates_template_id_foreign` FOREIGN KEY (`template_id`) REFERENCES `templates` (`template_id`) ON DELETE CASCADE;

--
-- Constraints for table `facilities`
--
ALTER TABLE `facilities`
  ADD CONSTRAINT `fk_facilities_rule` FOREIGN KEY (`rule_id`) REFERENCES `access_rules` (`rule_id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `guards`
--
ALTER TABLE `guards`
  ADD CONSTRAINT `guards_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `parking`
--
ALTER TABLE `parking`
  ADD CONSTRAINT `parking_resident_id_foreign` FOREIGN KEY (`resident_id`) REFERENCES `residents` (`resident_id`) ON DELETE SET NULL,
  ADD CONSTRAINT `parking_visitor_id_foreign` FOREIGN KEY (`visitor_id`) REFERENCES `visitors` (`visitor_id`) ON DELETE SET NULL;

--
-- Constraints for table `qrcodes`
--
ALTER TABLE `qrcodes`
  ADD CONSTRAINT `qrcodes_visitor_id_foreign` FOREIGN KEY (`visitor_id`) REFERENCES `visitors` (`visitor_id`) ON DELETE CASCADE;

--
-- Constraints for table `residents`
--
ALTER TABLE `residents`
  ADD CONSTRAINT `residents_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `visitors`
--
ALTER TABLE `visitors`
  ADD CONSTRAINT `visitors_resident_id_foreign` FOREIGN KEY (`resident_id`) REFERENCES `residents` (`resident_id`) ON DELETE CASCADE;

--
-- Constraints for table `visitor_facility_access`
--
ALTER TABLE `visitor_facility_access`
  ADD CONSTRAINT `visitor_facility_access_facility_id_foreign` FOREIGN KEY (`facility_id`) REFERENCES `facilities` (`facility_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `visitor_facility_access_visitor_id_foreign` FOREIGN KEY (`visitor_id`) REFERENCES `visitors` (`visitor_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
