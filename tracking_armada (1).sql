-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 27, 2025 at 08:31 AM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `tracking_armada`
--

-- --------------------------------------------------------

--
-- Table structure for table `armada`
--

CREATE TABLE `armada` (
  `id_armada` bigint(20) UNSIGNED NOT NULL,
  `no_polisi` varchar(20) NOT NULL,
  `tipe` varchar(50) NOT NULL,
  `kapasitas` int(11) DEFAULT NULL,
  `status` enum('aktif','non-aktif') NOT NULL DEFAULT 'aktif',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `armada`
--

INSERT INTO `armada` (`id_armada`, `no_polisi`, `tipe`, `kapasitas`, `status`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'B 1234 ABC', 'Truck Boxs', 5000, 'aktif', '2025-08-23 07:25:31', '2025-08-26 07:08:53', NULL),
(2, 'B 5678 DEF', 'Pickup', 1000, 'aktif', '2025-08-23 07:25:31', '2025-08-26 07:09:06', '2025-08-26 07:09:06'),
(3, 'B 9012 GHI', 'Truck Container', 10000, 'aktif', '2025-08-23 07:25:31', '2025-08-23 07:25:31', NULL),
(4, 'B 5679 DEF', 'pick up', 2000, 'aktif', '2025-08-26 07:09:43', '2025-08-26 07:09:43', NULL),
(5, 'B 5680 DEF', 'Truck Boxs', 4000, 'aktif', '2025-08-26 07:23:35', '2025-08-26 07:23:35', NULL),
(6, 'B 9978 DEF', 'pick up', 1000, 'aktif', '2025-08-26 07:55:19', '2025-08-26 07:55:19', NULL);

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
-- Table structure for table `driver`
--

CREATE TABLE `driver` (
  `id_driver` bigint(20) UNSIGNED NOT NULL,
  `id_user` bigint(20) UNSIGNED NOT NULL,
  `id_armada` bigint(20) UNSIGNED NOT NULL,
  `kontak` varchar(15) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `driver`
--

INSERT INTO `driver` (`id_driver`, `id_user`, `id_armada`, `kontak`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 2, 1, '081234567890', '2025-08-23 07:25:31', '2025-08-23 07:25:31', NULL),
(2, 3, 2, '081234567891', '2025-08-23 07:25:31', '2025-08-23 07:25:31', NULL),
(3, 8, 3, '0490841414', '2025-08-26 07:23:09', '2025-08-26 07:23:09', NULL),
(4, 8, 3, '0490841414', '2025-08-26 07:23:09', '2025-08-26 07:23:09', NULL),
(5, 21, 6, '0490841414', '2025-08-26 07:55:33', '2025-08-26 07:55:33', NULL);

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
-- Table structure for table `jadwal`
--

CREATE TABLE `jadwal` (
  `id_jadwal` bigint(20) UNSIGNED NOT NULL,
  `id_armada` bigint(20) UNSIGNED NOT NULL,
  `tujuan` varchar(100) NOT NULL,
  `waktu_berangkat` datetime NOT NULL,
  `estimasi_tiba` datetime NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `jadwal`
--

INSERT INTO `jadwal` (`id_jadwal`, `id_armada`, `tujuan`, `waktu_berangkat`, `estimasi_tiba`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 'batam', '2025-08-25 21:58:00', '2025-08-29 08:59:00', '2025-08-24 18:59:15', '2025-08-24 18:59:15', NULL),
(2, 2, 'batam', '2025-08-26 20:52:00', '2025-09-04 20:52:00', '2025-08-26 06:52:22', '2025-08-26 07:18:07', '2025-08-26 07:18:07'),
(3, 2, 'batam', '2025-08-26 20:52:00', '2025-09-04 20:52:00', '2025-08-26 07:01:26', '2025-08-26 07:56:15', '2025-08-26 07:56:15'),
(4, 6, 'bengkali', '2025-08-26 21:55:00', '2025-09-06 21:56:00', '2025-08-26 07:56:03', '2025-08-26 07:56:03', NULL);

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
-- Table structure for table `log_activities`
--

CREATE TABLE `log_activities` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `action` varchar(255) NOT NULL,
  `model_type` varchar(255) DEFAULT NULL,
  `model_id` bigint(20) UNSIGNED DEFAULT NULL,
  `description` text NOT NULL,
  `properties` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`properties`)),
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `log_activities`
--

INSERT INTO `log_activities` (`id`, `user_id`, `action`, `model_type`, `model_id`, `description`, `properties`, `ip_address`, `user_agent`, `created_at`, `updated_at`) VALUES
(1, NULL, 'user_register', NULL, NULL, 'User registered: budijesen44@gmail.com', '[]', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-23 07:26:22', '2025-08-23 07:26:22'),
(2, 4, 'login', 'App\\Models\\User', 4, 'User budi susanto logged in', '{\"email\":\"budijesen44@gmail.com\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-23 07:36:49', '2025-08-23 07:36:49'),
(3, NULL, 'logout', 'App\\Models\\User', 4, 'User budi susanto logged out', '[]', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-23 07:51:52', '2025-08-23 07:51:52'),
(4, NULL, 'user_register', NULL, NULL, 'User registered: bs0296820@gmail.com', '[]', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-23 07:52:42', '2025-08-23 07:52:42'),
(5, 4, 'login', 'App\\Models\\User', 4, 'User budi susanto logged in', '{\"email\":\"budijesen44@gmail.com\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-24 18:58:19', '2025-08-24 18:58:19'),
(6, 4, 'create', 'App\\Models\\Jadwal', NULL, 'Created new schedule: batam', '{\"id_armada\":\"1\",\"tujuan\":\"batam\",\"waktu_berangkat\":\"2025-08-25T21:58:00.000000Z\",\"estimasi_tiba\":\"2025-08-29T08:59:00.000000Z\",\"updated_at\":\"2025-08-25T01:59:15.000000Z\",\"created_at\":\"2025-08-25T01:59:15.000000Z\",\"id_jadwal\":1}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-24 18:59:15', '2025-08-24 18:59:15'),
(7, NULL, 'user_register', NULL, NULL, 'User registered: sesbudi2@gmail.com', '[]', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-26 06:50:54', '2025-08-26 06:50:54'),
(8, 4, 'login', 'App\\Models\\User', 4, 'User budi susanto logged in', '{\"email\":\"budijesen44@gmail.com\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-26 06:51:53', '2025-08-26 06:51:53'),
(9, 4, 'create', 'App\\Models\\Jadwal', NULL, 'Created new schedule: batam', '{\"id_armada\":\"2\",\"tujuan\":\"batam\",\"waktu_berangkat\":\"2025-08-26T20:52:00.000000Z\",\"estimasi_tiba\":\"2025-09-04T20:52:00.000000Z\",\"updated_at\":\"2025-08-26T13:52:22.000000Z\",\"created_at\":\"2025-08-26T13:52:22.000000Z\",\"id_jadwal\":2}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-26 06:52:22', '2025-08-26 06:52:22'),
(10, 4, 'create', 'App\\Models\\Jadwal', NULL, 'Created new schedule: batam', '{\"id_armada\":\"2\",\"tujuan\":\"batam\",\"waktu_berangkat\":\"2025-08-26T20:52:00.000000Z\",\"estimasi_tiba\":\"2025-09-04T20:52:00.000000Z\",\"updated_at\":\"2025-08-26T14:01:26.000000Z\",\"created_at\":\"2025-08-26T14:01:26.000000Z\",\"id_jadwal\":3}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-26 07:01:26', '2025-08-26 07:01:26'),
(11, 4, 'user_delete', 'App\\Models\\User', 6, 'Deleted user: budi susanto222222', '[]', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-26 07:05:03', '2025-08-26 07:05:03'),
(12, 4, 'update', 'App\\Models\\Armada', NULL, 'Updated armada: B 1234 ABC', '{\"changes\":{\"tipe\":\"Truck Boxs\",\"updated_at\":\"2025-08-26 14:08:53\"}}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-26 07:08:53', '2025-08-26 07:08:53'),
(13, 4, 'delete', 'App\\Models\\Armada', NULL, 'Deleted armada: B 5678 DEF', '{\"id_armada\":2,\"no_polisi\":\"B 5678 DEF\",\"tipe\":\"Pickup\",\"kapasitas\":1000,\"status\":\"aktif\",\"created_at\":\"2025-08-23T14:25:31.000000Z\",\"updated_at\":\"2025-08-26T14:09:06.000000Z\",\"deleted_at\":\"2025-08-26T14:09:06.000000Z\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-26 07:09:06', '2025-08-26 07:09:06'),
(14, 4, 'create', 'App\\Models\\Armada', NULL, 'Created new armada: B 5679 DEF', '{\"no_polisi\":\"B 5679 DEF\",\"tipe\":\"pick up\",\"kapasitas\":\"2000\",\"updated_at\":\"2025-08-26T14:09:43.000000Z\",\"created_at\":\"2025-08-26T14:09:43.000000Z\",\"id_armada\":4}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-26 07:09:43', '2025-08-26 07:09:43'),
(15, 4, 'user_update', 'App\\Models\\User', 1, 'Updated user: Administrator', '{\"changes\":{\"photo\":\"users\\/photos\\/qjGC4fEAF8Qgnzo5aE4J88462uCzmv8g0fmTy0Ez.jpg\"}}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-26 07:11:45', '2025-08-26 07:11:45'),
(16, NULL, 'logout', 'App\\Models\\User', 4, 'User budi susanto logged out', '[]', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-26 07:13:06', '2025-08-26 07:13:06'),
(17, NULL, 'user_register', NULL, NULL, 'User registered: qwjkdadadw@gmail.com', '[]', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-26 07:14:58', '2025-08-26 07:14:58'),
(18, 4, 'login', 'App\\Models\\User', 4, 'User budi susanto logged in', '{\"email\":\"budijesen44@gmail.com\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-26 07:16:43', '2025-08-26 07:16:43'),
(19, 4, 'user_create', 'App\\Models\\User', 8, 'Created new user: kevin', '[]', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-26 07:22:56', '2025-08-26 07:22:56'),
(20, 4, 'create', 'App\\Models\\Driver', NULL, 'Created new driver assignment', '{\"id_user\":\"8\",\"id_armada\":\"3\",\"kontak\":\"0490841414\",\"updated_at\":\"2025-08-26T14:23:09.000000Z\",\"created_at\":\"2025-08-26T14:23:09.000000Z\",\"id_driver\":3}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-26 07:23:09', '2025-08-26 07:23:09'),
(21, 4, 'create', 'App\\Models\\Driver', NULL, 'Created new driver assignment', '{\"id_user\":\"8\",\"id_armada\":\"3\",\"kontak\":\"0490841414\",\"updated_at\":\"2025-08-26T14:23:09.000000Z\",\"created_at\":\"2025-08-26T14:23:09.000000Z\",\"id_driver\":4}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-26 07:23:09', '2025-08-26 07:23:09'),
(22, 4, 'create', 'App\\Models\\Armada', NULL, 'Created new armada: B 5680 DEF', '{\"no_polisi\":\"B 5680 DEF\",\"tipe\":\"Truck Boxs\",\"kapasitas\":\"4000\",\"updated_at\":\"2025-08-26T14:23:35.000000Z\",\"created_at\":\"2025-08-26T14:23:35.000000Z\",\"id_armada\":5}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-26 07:23:35', '2025-08-26 07:23:35'),
(23, NULL, 'logout', 'App\\Models\\User', 4, 'User budi susanto logged out', '[]', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-26 07:27:30', '2025-08-26 07:27:30'),
(24, NULL, 'user_register', NULL, NULL, 'User registered: bs0296820@gmail.com', '[]', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-26 07:28:44', '2025-08-26 07:28:44'),
(25, NULL, 'email_verified', NULL, NULL, 'Email verified: bs0296820@gmail.com', '[]', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-26 07:28:50', '2025-08-26 07:28:50'),
(26, NULL, 'otp_resent', NULL, NULL, 'OTP resent to: bs0296820@gmail.com', '[]', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-26 07:30:01', '2025-08-26 07:30:01'),
(27, NULL, 'phone_verified', NULL, NULL, 'Phone verified: 082391937977', '[]', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-26 07:30:40', '2025-08-26 07:30:40'),
(28, NULL, 'user_register', NULL, NULL, 'User registered: bs0296820@gmail.com', '[]', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-26 07:31:26', '2025-08-26 07:31:26'),
(29, NULL, 'user_register', NULL, NULL, 'User registered: bs0296820@gmail.com', '[]', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-26 07:34:09', '2025-08-26 07:34:09'),
(30, NULL, 'user_register', NULL, NULL, 'User registered: bs0296820@gmail.com', '[]', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-26 07:34:50', '2025-08-26 07:34:50'),
(31, NULL, 'user_register', NULL, NULL, 'User registered: bs0296820@gmail.com', '[]', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-26 07:37:35', '2025-08-26 07:37:35'),
(32, NULL, 'user_register', NULL, NULL, 'User registered: sesbudi2@gmail.com', '[]', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-26 07:38:18', '2025-08-26 07:38:18'),
(33, NULL, 'user_register', NULL, NULL, 'User registered: bs0296820@gmail.com', '[]', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-26 07:39:29', '2025-08-26 07:39:29'),
(34, NULL, 'user_register', NULL, NULL, 'User registered: admin@gmail.com', '[]', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-26 07:50:17', '2025-08-26 07:50:17'),
(35, NULL, 'email_verified', NULL, NULL, 'Email verified: admin@gmail.com', '[]', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-26 07:50:19', '2025-08-26 07:50:19'),
(36, 19, 'login', 'App\\Models\\User', 19, 'User budi susanto logged in', '{\"email\":\"admin@gmail.com\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-26 07:51:09', '2025-08-26 07:51:09'),
(37, NULL, 'logout', 'App\\Models\\User', 19, 'User budi susanto logged out', '[]', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-26 07:53:11', '2025-08-26 07:53:11'),
(38, 4, 'login', 'App\\Models\\User', 4, 'User budi susanto logged in', '{\"email\":\"budijesen44@gmail.com\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-26 07:53:21', '2025-08-26 07:53:21'),
(39, 4, 'user_create', 'App\\Models\\User', 20, 'Created new user: kakakevin', '[]', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-26 07:53:53', '2025-08-26 07:53:53'),
(40, 4, 'user_update', 'App\\Models\\User', 20, 'Updated user: kakakevinsss', '{\"changes\":{\"nama\":\"kakakevinsss\"}}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-26 07:54:09', '2025-08-26 07:54:09'),
(41, 4, 'user_delete', 'App\\Models\\User', 20, 'Deleted user: kakakevinsss', '[]', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-26 07:54:13', '2025-08-26 07:54:13'),
(42, 4, 'user_create', 'App\\Models\\User', 21, 'Created new user: kakakevin', '[]', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-26 07:54:59', '2025-08-26 07:54:59'),
(43, 4, 'create', 'App\\Models\\Armada', NULL, 'Created new armada: B 9978 DEF', '{\"no_polisi\":\"B 9978 DEF\",\"tipe\":\"pick up\",\"kapasitas\":\"1000\",\"updated_at\":\"2025-08-26T14:55:19.000000Z\",\"created_at\":\"2025-08-26T14:55:19.000000Z\",\"id_armada\":6}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-26 07:55:19', '2025-08-26 07:55:19'),
(44, 4, 'create', 'App\\Models\\Driver', NULL, 'Created new driver assignment', '{\"id_user\":\"21\",\"id_armada\":\"6\",\"kontak\":\"0490841414\",\"updated_at\":\"2025-08-26T14:55:33.000000Z\",\"created_at\":\"2025-08-26T14:55:33.000000Z\",\"id_driver\":5}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-26 07:55:33', '2025-08-26 07:55:33'),
(45, 4, 'create', 'App\\Models\\Jadwal', NULL, 'Created new schedule: bengkali', '{\"id_armada\":\"6\",\"tujuan\":\"bengkali\",\"waktu_berangkat\":\"2025-08-26T21:55:00.000000Z\",\"estimasi_tiba\":\"2025-09-06T21:56:00.000000Z\",\"updated_at\":\"2025-08-26T14:56:03.000000Z\",\"created_at\":\"2025-08-26T14:56:03.000000Z\",\"id_jadwal\":4}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', '2025-08-26 07:56:03', '2025-08-26 07:56:03');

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
(4, '2024_01_01_000004_add_verification_fields_to_users_table', 1),
(5, '2025_01_15_000000_create_log_activities_table', 1),
(6, '2025_01_15_000001_create_settings_table', 1),
(7, '2025_01_15_000003_add_photo_to_users_table', 1),
(8, '2025_01_15_000004_create_all_tables', 1),
(9, '2025_08_23_143434_add_deleted_at_to_users_table', 2),
(10, '2025_08_23_144601_add_soft_deletes_to_users_table', 3);

-- --------------------------------------------------------

--
-- Table structure for table `notifikasi`
--

CREATE TABLE `notifikasi` (
  `id_notifikasi` bigint(20) UNSIGNED NOT NULL,
  `id_armada` bigint(20) UNSIGNED NOT NULL,
  `pesan` text NOT NULL,
  `waktu` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('terkirim','dibaca') NOT NULL DEFAULT 'terkirim',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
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
-- Table structure for table `riwayat_perjalanan`
--

CREATE TABLE `riwayat_perjalanan` (
  `id_riwayat` bigint(20) UNSIGNED NOT NULL,
  `id_jadwal` bigint(20) UNSIGNED NOT NULL,
  `jarak_tempuh` decimal(10,2) DEFAULT NULL,
  `waktu_mulai` datetime DEFAULT NULL,
  `waktu_selesai` datetime DEFAULT NULL,
  `keterangan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
('8nkge47jxTxNCfkcSic7s4zSJElJ3nWgHDeC1hhF', 4, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoicFZLejM3VEVjeVc5Zmw4a2R6R3ZIVXU5cnpCaEg3VU96Y1NydFZEViI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6OTg6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hZG1pbi9hY3Rpdml0eS1sb2dzP2FjdGlvbj0mZGF0ZV9mcm9tPTIwMjUtMDgtMTQmZGF0ZV90bz0yMDI1LTA4LTI2JnVzZXJfaWQ9Ijt9czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6NDt9', 1756220228);

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `key` varchar(255) NOT NULL,
  `value` text DEFAULT NULL,
  `type` varchar(255) NOT NULL DEFAULT 'string',
  `group` varchar(255) NOT NULL DEFAULT 'general',
  `label` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `key`, `value`, `type`, `group`, `label`, `description`, `created_at`, `updated_at`) VALUES
(1, 'app_name', 'Tracking Armada', 'string', 'general', 'Nama Aplikasi', 'Nama aplikasi yang ditampilkan di header dan title', '2025-08-23 07:25:31', '2025-08-23 07:25:31'),
(2, 'app_description', 'Sistem tracking perjalanan armada berbasis GPS', 'string', 'general', 'Deskripsi Aplikasi', 'Deskripsi singkat aplikasi', '2025-08-23 07:25:31', '2025-08-23 07:25:31'),
(3, 'company_name', 'PT. Armada Transportasi', 'string', 'general', 'Nama Perusahaan', 'Nama perusahaan pemilik aplikasi', '2025-08-23 07:25:31', '2025-08-23 07:25:31'),
(4, 'company_address', 'Jl. Contoh No. 123, Jakarta', 'textarea', 'general', 'Alamat Perusahaan', 'Alamat lengkap perusahaan', '2025-08-23 07:25:31', '2025-08-23 07:25:31'),
(5, 'company_phone', '+62 21 1234 5678', 'string', 'general', 'Telepon Perusahaan', 'Nomor telepon perusahaan', '2025-08-23 07:25:31', '2025-08-23 07:25:31'),
(6, 'company_email', 'info@armada-transport.com', 'string', 'general', 'Email Perusahaan', 'Email kontak perusahaan', '2025-08-23 07:25:31', '2025-08-23 07:25:31'),
(7, 'primary_color', '#0d6efd', 'string', 'appearance', 'Warna Utama', 'Warna utama aplikasi (hex code)', '2025-08-23 07:25:31', '2025-08-23 07:25:31'),
(8, 'show_logo', '1', 'boolean', 'appearance', 'Tampilkan Logo', 'Menampilkan logo perusahaan di header', '2025-08-23 07:25:31', '2025-08-23 07:25:31'),
(9, 'footer_text', '© 2024 Tracking Armada. All rights reserved.', 'string', 'appearance', 'Teks Footer', 'Teks yang ditampilkan di footer', '2025-08-23 07:25:31', '2025-08-23 07:25:31'),
(10, 'timezone', 'Asia/Jakarta', 'string', 'system', 'Timezone', 'Timezone default aplikasi', '2025-08-23 07:25:31', '2025-08-23 07:25:31'),
(11, 'date_format', 'd/m/Y', 'string', 'system', 'Format Tanggal', 'Format tampilan tanggal', '2025-08-23 07:25:31', '2025-08-23 07:25:31'),
(12, 'time_format', 'H:i', 'string', 'system', 'Format Waktu', 'Format tampilan waktu', '2025-08-23 07:25:31', '2025-08-23 07:25:31'),
(13, 'maintenance_mode', '0', 'boolean', 'system', 'Mode Maintenance', 'Aktifkan mode maintenance', '2025-08-23 07:25:31', '2025-08-23 07:25:31'),
(14, 'mail_from_name', 'Tracking Armada', 'string', 'email', 'Nama Pengirim Email', 'Nama yang ditampilkan sebagai pengirim email', '2025-08-23 07:25:31', '2025-08-23 07:25:31'),
(15, 'mail_from_address', 'noreply@armada-transport.com', 'string', 'email', 'Email Pengirim', 'Alamat email pengirim', '2025-08-23 07:25:31', '2025-08-23 07:25:31'),
(16, 'gps_update_interval', '30', 'integer', 'tracking', 'Interval Update GPS (detik)', 'Interval waktu update posisi GPS dalam detik', '2025-08-23 07:25:31', '2025-08-23 07:25:31'),
(17, 'auto_refresh_map', '1', 'boolean', 'tracking', 'Auto Refresh Peta', 'Otomatis refresh peta tracking', '2025-08-23 07:25:31', '2025-08-23 07:25:31'),
(18, 'map_center_lat', '-6.2088', 'string', 'tracking', 'Latitude Pusat Peta', 'Latitude default pusat peta', '2025-08-23 07:25:31', '2025-08-23 07:25:31'),
(19, 'map_center_lng', '106.8456', 'string', 'tracking', 'Longitude Pusat Peta', 'Longitude default pusat peta', '2025-08-23 07:25:31', '2025-08-23 07:25:31'),
(20, 'map_zoom_level', '10', 'integer', 'tracking', 'Level Zoom Peta', 'Level zoom default peta', '2025-08-23 07:25:31', '2025-08-23 07:25:31');

-- --------------------------------------------------------

--
-- Table structure for table `tracking`
--

CREATE TABLE `tracking` (
  `id_tracking` bigint(20) UNSIGNED NOT NULL,
  `id_armada` bigint(20) UNSIGNED NOT NULL,
  `latitude` decimal(10,8) NOT NULL,
  `longitude` decimal(11,8) NOT NULL,
  `waktu` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('On Time','Delayed','Out of Route') NOT NULL DEFAULT 'On Time',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `is_email_verified` tinyint(1) NOT NULL DEFAULT 0,
  `is_phone_verified` tinyint(1) NOT NULL DEFAULT 0,
  `otp_code` varchar(6) DEFAULT NULL,
  `otp_expires_at` timestamp NULL DEFAULT NULL,
  `email_verification_token` varchar(255) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `level` tinyint(4) NOT NULL COMMENT '1=Admin, 2=Operator, 3=Driver, 4=Manajer',
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `nama`, `email`, `photo`, `phone`, `is_email_verified`, `is_phone_verified`, `otp_code`, `otp_expires_at`, `email_verification_token`, `password`, `level`, `email_verified_at`, `remember_token`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Administrator', 'admin@tracking.com', 'users/photos/qjGC4fEAF8Qgnzo5aE4J88462uCzmv8g0fmTy0Ez.jpg', '081234567890', 1, 1, NULL, NULL, NULL, '$2y$12$dGWJDFI1unFCtjgOfCHAG.sWNz.z5fk1AKHR4hLLWXYruS65M0NXO', 1, NULL, NULL, '2025-08-23 07:25:30', '2025-08-26 07:11:45', NULL),
(2, 'John Driver', 'driver1@tracking.com', NULL, '081234567891', 1, 1, NULL, NULL, NULL, '$2y$12$wk5CAbLTuUnLNdrA50qkk.UyafE0qAkM0CLvyv2LR2lJlqXAgCxxi', 3, NULL, NULL, '2025-08-23 07:25:31', '2025-08-23 07:25:31', NULL),
(3, 'Jane Driver', 'driver2@tracking.com', NULL, '081234567892', 1, 1, NULL, NULL, NULL, '$2y$12$Qg9H8CJai97EhtzeGuYhUO2OufnMFQd5jfi.4y1bZak7j/nTeecbG', 3, NULL, NULL, '2025-08-23 07:25:31', '2025-08-23 07:25:31', NULL),
(4, 'budi susanto', 'budijesen44@gmail.com', NULL, '081268714468', 1, 1, '476581', '2025-08-23 07:36:22', '54QhUo6jQfxraW1IM5mzmZu7MErBtgrVjEOZLEnofO9rVgBpuczfF323yZhQHiGs', '$2y$12$eyWd6gMdOO.XHLxbbKxIJOGoF0scxp6YC7OPD8hq/K6s5PvbAapw.', 1, NULL, NULL, '2025-08-23 07:26:22', '2025-08-23 07:26:22', NULL),
(8, 'kevin', 'ses1@gmail.com', 'users/photos/unx8n7DPvHuasjClTmmYIzbNoUSxR2tTjmBgjwEm.jpg', NULL, 0, 0, NULL, NULL, NULL, '$2y$12$U9g8EQ4gMDfX2L11wYgNReIqG959/2C5k7vb.iHsc3YKfZm3Ox1.C', 3, NULL, NULL, '2025-08-26 07:22:56', '2025-08-26 07:22:56', NULL),
(19, 'budi susanto', 'admin@gmail.com', NULL, '301391031', 1, 1, '749621', '2025-08-26 08:00:19', NULL, '$2y$12$8rzAv7LfEyYcdfePFhzkZeXU5LHcO72FRx.s3eXMiT9pn4.H.SJqa', 1, '2025-08-26 07:50:19', NULL, '2025-08-26 07:50:17', '2025-08-26 07:50:19', NULL),
(20, 'kakakevinsss', 'ridwan@test.com', 'users/photos/uUU9JP3idXuNhkZ6yOrwlLEqrFnXlqvb4fDLp2QJ.jpg', NULL, 0, 0, NULL, NULL, NULL, '$2y$12$0d5rkCEik3cTHQpyfuVpD.Mu1q4B6pVp0IjS76kIbZRmiUeYNjiU2', 3, NULL, NULL, '2025-08-26 07:53:53', '2025-08-26 07:54:13', '2025-08-26 07:54:13'),
(21, 'kakakevin', 'ss@gmail.com', NULL, NULL, 0, 0, NULL, NULL, NULL, '$2y$12$uFlUsX.YBQyXG1MdS4.jeOMJCYgv6nFsuMpEPSBzNED4z8pvqXrHW', 3, NULL, NULL, '2025-08-26 07:54:59', '2025-08-26 07:54:59', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `armada`
--
ALTER TABLE `armada`
  ADD PRIMARY KEY (`id_armada`),
  ADD UNIQUE KEY `armada_no_polisi_unique` (`no_polisi`);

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
-- Indexes for table `driver`
--
ALTER TABLE `driver`
  ADD PRIMARY KEY (`id_driver`),
  ADD KEY `driver_id_user_foreign` (`id_user`),
  ADD KEY `driver_id_armada_foreign` (`id_armada`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `jadwal`
--
ALTER TABLE `jadwal`
  ADD PRIMARY KEY (`id_jadwal`),
  ADD KEY `jadwal_id_armada_foreign` (`id_armada`);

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
-- Indexes for table `log_activities`
--
ALTER TABLE `log_activities`
  ADD PRIMARY KEY (`id`),
  ADD KEY `log_activities_user_id_created_at_index` (`user_id`,`created_at`),
  ADD KEY `log_activities_model_type_model_id_index` (`model_type`,`model_id`),
  ADD KEY `log_activities_action_index` (`action`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `notifikasi`
--
ALTER TABLE `notifikasi`
  ADD PRIMARY KEY (`id_notifikasi`),
  ADD KEY `notifikasi_id_armada_foreign` (`id_armada`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `riwayat_perjalanan`
--
ALTER TABLE `riwayat_perjalanan`
  ADD PRIMARY KEY (`id_riwayat`),
  ADD KEY `riwayat_perjalanan_id_jadwal_foreign` (`id_jadwal`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `settings_key_unique` (`key`);

--
-- Indexes for table `tracking`
--
ALTER TABLE `tracking`
  ADD PRIMARY KEY (`id_tracking`),
  ADD KEY `tracking_id_armada_foreign` (`id_armada`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `armada`
--
ALTER TABLE `armada`
  MODIFY `id_armada` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `driver`
--
ALTER TABLE `driver`
  MODIFY `id_driver` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jadwal`
--
ALTER TABLE `jadwal`
  MODIFY `id_jadwal` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `log_activities`
--
ALTER TABLE `log_activities`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `notifikasi`
--
ALTER TABLE `notifikasi`
  MODIFY `id_notifikasi` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `riwayat_perjalanan`
--
ALTER TABLE `riwayat_perjalanan`
  MODIFY `id_riwayat` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `tracking`
--
ALTER TABLE `tracking`
  MODIFY `id_tracking` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `driver`
--
ALTER TABLE `driver`
  ADD CONSTRAINT `driver_id_armada_foreign` FOREIGN KEY (`id_armada`) REFERENCES `armada` (`id_armada`),
  ADD CONSTRAINT `driver_id_user_foreign` FOREIGN KEY (`id_user`) REFERENCES `users` (`id`);

--
-- Constraints for table `jadwal`
--
ALTER TABLE `jadwal`
  ADD CONSTRAINT `jadwal_id_armada_foreign` FOREIGN KEY (`id_armada`) REFERENCES `armada` (`id_armada`);

--
-- Constraints for table `log_activities`
--
ALTER TABLE `log_activities`
  ADD CONSTRAINT `log_activities_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `notifikasi`
--
ALTER TABLE `notifikasi`
  ADD CONSTRAINT `notifikasi_id_armada_foreign` FOREIGN KEY (`id_armada`) REFERENCES `armada` (`id_armada`);

--
-- Constraints for table `riwayat_perjalanan`
--
ALTER TABLE `riwayat_perjalanan`
  ADD CONSTRAINT `riwayat_perjalanan_id_jadwal_foreign` FOREIGN KEY (`id_jadwal`) REFERENCES `jadwal` (`id_jadwal`);

--
-- Constraints for table `tracking`
--
ALTER TABLE `tracking`
  ADD CONSTRAINT `tracking_id_armada_foreign` FOREIGN KEY (`id_armada`) REFERENCES `armada` (`id_armada`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
