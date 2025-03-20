-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:8889
-- Generation Time: Feb 07, 2025 at 10:29 AM
-- Server version: 8.0.40
-- PHP Version: 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_lja`
--

-- --------------------------------------------------------

--
-- Table structure for table `activities`
--

CREATE TABLE `activities` (
  `id` int NOT NULL,
  `activity` varchar(100) NOT NULL,
  `log_browser` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `log_username` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `activities`
--

INSERT INTO `activities` (`id`, `activity`, `log_browser`, `log_username`, `created_at`, `updated_at`) VALUES
(1, 'dashboard', 'chrome', 'dell', '2025-01-15 04:01:30', '2025-01-15 04:01:30'),
(2, 'dashboard2', 'chrome', 'dell', '2025-01-15 04:40:07', '2025-01-15 04:40:07'),
(3, 'dashboard5555', 'chrome', 'dell', '2025-01-15 09:19:16', '2025-01-15 09:19:16'),
(4, 'dashboard5555', 'chrome', 'jhjhkjk', '2025-01-15 09:25:02', '2025-01-15 09:25:02'),
(5, 'Halaman data user', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', 'name', '2025-01-15 09:29:03', '2025-01-15 09:29:03'),
(6, 'Halaman data user', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', 'name', '2025-01-15 09:29:24', '2025-01-15 09:29:24'),
(7, 'dashboard5555', 'chrome muim', 'asd', '2025-01-16 02:15:51', '2025-01-16 02:15:51'),
(8, 'Halaman data user', 'Chrome', 'nur', '2025-01-16 02:31:03', '2025-01-16 02:31:03'),
(9, 'Halaman data user', 'Chrome', 'nur', '2025-01-16 02:48:18', '2025-01-16 02:48:18'),
(10, 'Halaman data role', 'Chrome', 'nur', '2025-01-16 02:48:24', '2025-01-16 02:48:24'),
(11, 'Halaman data user', 'Chrome', 'nur', '2025-01-16 02:48:27', '2025-01-16 02:48:27'),
(12, 'Halaman data role', 'Chrome', 'nur', '2025-01-16 02:49:58', '2025-01-16 02:49:58'),
(13, 'Halaman data role', 'Chrome', 'nur', '2025-01-16 02:50:16', '2025-01-16 02:50:16'),
(14, 'Dashboard', 'Chrome', 'nur', '2025-01-16 02:51:26', '2025-01-16 02:51:26'),
(15, 'Halaman data user', 'Chrome', 'nur', '2025-01-16 02:53:32', '2025-01-16 02:53:32'),
(16, 'Halaman data role', 'Chrome', 'nur', '2025-01-16 02:53:35', '2025-01-16 02:53:35'),
(17, 'Login', 'Chrome', 'nur', '2025-01-16 02:54:54', '2025-01-16 02:54:54'),
(18, 'Dashboard', 'Chrome', 'nur', '2025-01-16 02:54:54', '2025-01-16 02:54:54'),
(19, 'Logout', 'Chrome', 'nur', '2025-01-16 02:55:06', '2025-01-16 02:55:06'),
(20, 'Login', 'Chrome', 'nur', '2025-01-16 04:11:34', '2025-01-16 04:11:34'),
(21, 'Dashboard', 'Chrome', 'nur', '2025-01-16 04:11:34', '2025-01-16 04:11:34'),
(22, 'Login', 'Chrome', 'nur', '2025-01-16 07:44:32', '2025-01-16 07:44:32'),
(23, 'Dashboard', 'Chrome', 'nur', '2025-01-16 07:44:32', '2025-01-16 07:44:32'),
(24, 'Halaman data role', 'Chrome', 'nur', '2025-01-16 07:55:01', '2025-01-16 07:55:01'),
(25, 'Halaman data role', 'Chrome', 'nur', '2025-01-16 09:26:56', '2025-01-16 09:26:56'),
(26, 'Halaman data role', 'Chrome', 'nur', '2025-01-16 09:42:39', '2025-01-16 09:42:39'),
(27, 'Dashboard', 'Chrome', 'nur', '2025-01-16 09:42:41', '2025-01-16 09:42:41'),
(28, 'Dashboard', 'Chrome', 'nur', '2025-01-16 09:46:47', '2025-01-16 09:46:47'),
(29, 'Dashboard', 'Chrome', 'nur', '2025-01-16 10:40:42', '2025-01-16 10:40:42'),
(30, 'Dashboard', 'Chrome', 'nur', '2025-01-16 10:42:00', '2025-01-16 10:42:00'),
(31, 'Dashboard', 'Chrome', 'nur', '2025-01-16 10:42:09', '2025-01-16 10:42:09'),
(32, 'Dashboard', 'Chrome', 'nur', '2025-01-16 10:44:12', '2025-01-16 10:44:12'),
(33, 'Dashboard', 'Chrome', 'nur', '2025-01-16 10:45:00', '2025-01-16 10:45:00'),
(34, 'Dashboard', 'Chrome', 'nur', '2025-01-16 10:46:33', '2025-01-16 10:46:33'),
(35, 'Dashboard', 'Chrome', 'nur', '2025-01-16 10:47:48', '2025-01-16 10:47:48'),
(36, 'Dashboard', 'Chrome', 'nur', '2025-01-16 10:50:07', '2025-01-16 10:50:07'),
(37, 'Dashboard', 'Chrome', 'nur', '2025-01-16 12:35:44', '2025-01-16 12:35:44'),
(38, 'Login', 'Chrome', 'nur', '2025-01-17 03:35:38', '2025-01-17 03:35:38'),
(39, 'Dashboard', 'Chrome', 'nur', '2025-01-17 03:35:38', '2025-01-17 03:35:38'),
(40, 'Dashboard', 'Chrome', 'nur', '2025-01-17 03:35:45', '2025-01-17 03:35:45'),
(41, 'Halaman data role', 'Chrome', 'nur', '2025-01-17 03:35:47', '2025-01-17 03:35:47'),
(42, 'Halaman data user', 'Chrome', 'nur', '2025-01-17 03:35:48', '2025-01-17 03:35:48'),
(43, 'Halaman data user', 'Chrome', 'nur', '2025-01-17 03:35:55', '2025-01-17 03:35:55'),
(44, 'Halaman data user', 'Chrome', 'nur', '2025-01-17 03:36:46', '2025-01-17 03:36:46'),
(45, 'Halaman data user', 'Chrome', 'nur', '2025-01-17 03:38:27', '2025-01-17 03:38:27'),
(46, 'Halaman data user', 'Chrome', 'nur', '2025-01-17 03:40:01', '2025-01-17 03:40:01'),
(47, 'Halaman data user', 'Chrome', 'nur', '2025-01-17 03:54:10', '2025-01-17 03:54:10'),
(48, 'Halaman data user', 'Chrome', 'nur', '2025-01-17 03:54:30', '2025-01-17 03:54:30'),
(49, 'Halaman data user', 'Chrome', 'nur', '2025-01-17 03:57:24', '2025-01-17 03:57:24'),
(50, 'Halaman data user', 'Chrome', 'nur', '2025-01-17 03:57:47', '2025-01-17 03:57:47'),
(51, 'Halaman data user', 'Chrome', 'nur', '2025-01-17 03:59:16', '2025-01-17 03:59:16'),
(52, 'Halaman data user', 'Chrome', 'nur', '2025-01-17 03:59:37', '2025-01-17 03:59:37'),
(53, 'Halaman data user', 'Chrome', 'nur', '2025-01-17 04:00:06', '2025-01-17 04:00:06'),
(54, 'Halaman data user', 'Chrome', 'nur', '2025-01-17 04:01:09', '2025-01-17 04:01:09'),
(55, 'Halaman data user', 'Chrome', 'nur', '2025-01-17 04:01:23', '2025-01-17 04:01:23'),
(56, 'Halaman data user', 'Chrome', 'nur', '2025-01-17 04:04:40', '2025-01-17 04:04:40'),
(57, 'Dashboard', 'Chrome', 'nur', '2025-01-17 04:05:11', '2025-01-17 04:05:11'),
(58, 'Halaman data role', 'Chrome', 'nur', '2025-01-17 04:05:13', '2025-01-17 04:05:13'),
(59, 'Halaman data user', 'Chrome', 'nur', '2025-01-17 04:05:13', '2025-01-17 04:05:13'),
(60, 'Dashboard', 'Chrome', 'nur', '2025-01-17 04:05:23', '2025-01-17 04:05:23'),
(61, 'Login', 'Chrome', 'nur', '2025-01-17 08:58:25', '2025-01-17 08:58:25'),
(62, 'Dashboard', 'Chrome', 'nur', '2025-01-17 08:58:25', '2025-01-17 08:58:25'),
(63, 'Login', 'Chrome', 'nur', '2025-01-18 16:36:47', '2025-01-18 16:36:47'),
(64, 'Dashboard', 'Chrome', 'nur', '2025-01-18 16:36:47', '2025-01-18 16:36:47'),
(65, 'Halaman data role', 'Chrome', 'nur', '2025-01-18 16:36:54', '2025-01-18 16:36:54'),
(66, 'Halaman data role', 'Chrome', 'nur', '2025-01-18 16:55:18', '2025-01-18 16:55:18'),
(67, 'Halaman data user', 'Chrome', 'nur', '2025-01-18 16:55:24', '2025-01-18 16:55:24'),
(68, 'Halaman data user', 'Chrome', 'nur', '2025-01-18 16:55:34', '2025-01-18 16:55:34'),
(69, 'Halaman data user', 'Chrome', 'nur', '2025-01-18 16:58:25', '2025-01-18 16:58:25'),
(70, 'Halaman data role', 'Chrome', 'nur', '2025-01-18 16:58:28', '2025-01-18 16:58:28'),
(71, 'Halaman data role', 'Chrome', 'nur', '2025-01-18 16:58:30', '2025-01-18 16:58:30'),
(72, 'Halaman data user', 'Chrome', 'nur', '2025-01-18 16:58:43', '2025-01-18 16:58:43'),
(73, 'Halaman data user', 'Chrome', 'nur', '2025-01-18 17:00:59', '2025-01-18 17:00:59'),
(74, 'Halaman data user', 'Chrome', 'nur', '2025-01-18 17:05:51', '2025-01-18 17:05:51'),
(75, 'Login', 'Chrome', 'nur', '2025-01-20 02:48:34', '2025-01-20 02:48:34'),
(76, 'Dashboard', 'Chrome', 'nur', '2025-01-20 02:48:34', '2025-01-20 02:48:34'),
(77, 'Halaman data user', 'Chrome', 'nur', '2025-01-20 02:48:39', '2025-01-20 02:48:39'),
(78, 'Halaman data role', 'Chrome', 'nur', '2025-01-20 02:48:40', '2025-01-20 02:48:40'),
(79, 'Halaman data user', 'Chrome', 'nur', '2025-01-20 02:52:50', '2025-01-20 02:52:50'),
(80, 'Halaman data role', 'Chrome', 'nur', '2025-01-20 02:52:55', '2025-01-20 02:52:55'),
(81, 'Halaman data user', 'Chrome', 'nur', '2025-01-20 02:52:56', '2025-01-20 02:52:56'),
(82, 'Dashboard', 'Chrome', 'nur', '2025-01-20 02:53:00', '2025-01-20 02:53:00'),
(83, 'Login', 'Chrome', 'nur', '2025-01-20 08:18:33', '2025-01-20 08:18:33'),
(84, 'Dashboard', 'Chrome', 'nur', '2025-01-20 08:18:33', '2025-01-20 08:18:33'),
(85, 'Halaman data role', 'Chrome', 'nur', '2025-01-20 08:44:07', '2025-01-20 08:44:07'),
(86, 'Halaman data user', 'Chrome', 'nur', '2025-01-20 08:44:08', '2025-01-20 08:44:08'),
(87, 'Halaman data user', 'Chrome', 'nur', '2025-01-20 08:46:02', '2025-01-20 08:46:02'),
(88, 'Halaman data user', 'Chrome', 'nur', '2025-01-20 08:47:31', '2025-01-20 08:47:31'),
(89, 'Halaman data role', 'Chrome', 'nur', '2025-01-20 08:48:00', '2025-01-20 08:48:00'),
(90, 'Menghapus data role', 'Chrome', 'nur', '2025-01-20 08:50:17', '2025-01-20 08:50:17'),
(91, 'Halaman data role', 'Chrome', 'nur', '2025-01-20 08:50:17', '2025-01-20 08:50:17'),
(92, 'Menghapus data role', 'Chrome', 'nur', '2025-01-20 08:50:23', '2025-01-20 08:50:23'),
(93, 'Halaman data role', 'Chrome', 'nur', '2025-01-20 08:50:23', '2025-01-20 08:50:23'),
(94, 'Menghapus data role', 'Chrome', 'nur', '2025-01-20 08:50:27', '2025-01-20 08:50:27'),
(95, 'Halaman data role', 'Chrome', 'nur', '2025-01-20 08:50:27', '2025-01-20 08:50:27'),
(96, 'Halaman data role', 'Chrome', 'nur', '2025-01-20 08:50:32', '2025-01-20 08:50:32'),
(97, 'Menghapus data role', 'Chrome', 'nur', '2025-01-20 08:50:37', '2025-01-20 08:50:37'),
(98, 'Halaman data role', 'Chrome', 'nur', '2025-01-20 08:50:37', '2025-01-20 08:50:37'),
(99, 'Halaman data user', 'Chrome', 'nur', '2025-01-20 08:50:54', '2025-01-20 08:50:54'),
(100, 'Halaman data role', 'Chrome', 'nur', '2025-01-20 08:53:14', '2025-01-20 08:53:14'),
(101, 'Halaman data user', 'Chrome', 'nur', '2025-01-20 09:02:45', '2025-01-20 09:02:45'),
(102, 'Halaman data user', 'Chrome', 'nur', '2025-01-20 09:28:45', '2025-01-20 09:28:45'),
(103, 'Halaman data user', 'Chrome', 'nur', '2025-01-20 09:29:10', '2025-01-20 09:29:10'),
(104, 'Halaman data user', 'Chrome', 'nur', '2025-01-20 09:29:17', '2025-01-20 09:29:17'),
(105, 'Dashboard', 'Chrome', 'nur', '2025-01-20 09:29:27', '2025-01-20 09:29:27'),
(106, 'Halaman data role', 'Chrome', 'nur', '2025-01-20 09:29:29', '2025-01-20 09:29:29'),
(107, 'Halaman data role', 'Chrome', 'nur', '2025-01-20 09:30:41', '2025-01-20 09:30:41'),
(108, 'Halaman data user', 'Chrome', 'nur', '2025-01-20 09:36:27', '2025-01-20 09:36:27'),
(109, 'Halaman data user', 'Chrome', 'nur', '2025-01-20 09:39:24', '2025-01-20 09:39:24'),
(110, 'Halaman data user', 'Chrome', 'nur', '2025-01-20 10:24:38', '2025-01-20 10:24:38'),
(111, 'Halaman data role', 'Chrome', 'nur', '2025-01-20 10:24:44', '2025-01-20 10:24:44'),
(112, 'Login', 'Chrome', 'nur', '2025-01-21 02:17:25', '2025-01-21 02:17:25'),
(113, 'Dashboard', 'Chrome', 'nur', '2025-01-21 02:17:25', '2025-01-21 02:17:25'),
(114, 'Login', 'Safari', 'ahmad', '2025-01-21 02:49:59', '2025-01-21 02:49:59'),
(115, 'Dashboard', 'Safari', 'ahmad', '2025-01-21 02:49:59', '2025-01-21 02:49:59'),
(116, 'Dashboard', 'Safari', 'ahmad', '2025-01-21 02:51:17', '2025-01-21 02:51:17'),
(117, 'Halaman data role', 'Safari', 'ahmad', '2025-01-21 02:51:19', '2025-01-21 02:51:19'),
(118, 'Halaman data user', 'Safari', 'ahmad', '2025-01-21 02:51:20', '2025-01-21 02:51:20'),
(119, 'Halaman data user', 'Chrome', 'nur', '2025-01-21 04:24:49', '2025-01-21 04:24:49'),
(120, 'Halaman data role', 'Chrome', 'nur', '2025-01-21 04:24:50', '2025-01-21 04:24:50'),
(121, 'Login', 'Chrome', 'nur', '2025-01-22 02:42:18', '2025-01-22 02:42:18'),
(122, 'Dashboard', 'Chrome', 'nur', '2025-01-22 02:42:18', '2025-01-22 02:42:18'),
(123, 'Login', 'Chrome', 'nur', '2025-01-23 06:53:22', '2025-01-23 06:53:22'),
(124, 'Dashboard', 'Chrome', 'nur', '2025-01-23 06:53:22', '2025-01-23 06:53:22'),
(125, 'Dashboard', 'Chrome', 'nur', '2025-01-23 06:53:25', '2025-01-23 06:53:25'),
(126, 'Dashboard', 'Chrome', 'nur', '2025-01-23 06:53:27', '2025-01-23 06:53:27'),
(127, 'Dashboard', 'Chrome', 'nur', '2025-01-23 06:53:28', '2025-01-23 06:53:28'),
(128, 'Dashboard', 'Chrome', 'nur', '2025-01-23 06:53:28', '2025-01-23 06:53:28'),
(129, 'Dashboard', 'Chrome', 'nur', '2025-01-23 06:53:29', '2025-01-23 06:53:29'),
(130, 'Dashboard', 'Chrome', 'nur', '2025-01-23 06:53:30', '2025-01-23 06:53:30'),
(131, 'Dashboard', 'Chrome', 'nur', '2025-01-23 06:53:30', '2025-01-23 06:53:30'),
(132, 'Dashboard', 'Chrome', 'nur', '2025-01-23 06:53:31', '2025-01-23 06:53:31'),
(133, 'Dashboard', 'Chrome', 'nur', '2025-01-23 07:11:32', '2025-01-23 07:11:32'),
(134, 'Merubah Menu', 'Chrome', 'nur', '2025-01-23 07:40:15', '2025-01-23 07:40:15'),
(135, 'Dashboard', 'Chrome', 'nur', '2025-01-23 07:40:15', '2025-01-23 07:40:15'),
(136, 'Merubah Menu', 'Chrome', 'nur', '2025-01-23 07:53:15', '2025-01-23 07:53:15'),
(137, 'Merubah Menu', 'Chrome', 'nur', '2025-01-23 07:55:38', '2025-01-23 07:55:38'),
(138, 'Merubah Menu', 'Chrome', 'nur', '2025-01-23 07:56:26', '2025-01-23 07:56:26'),
(139, 'Halaman data user', 'Chrome', 'nur', '2025-01-23 08:30:31', '2025-01-23 08:30:31'),
(140, 'Halaman data user', 'Chrome', 'nur', '2025-01-23 08:30:34', '2025-01-23 08:30:34'),
(141, 'Halaman data user', 'Chrome', 'nur', '2025-01-23 08:30:41', '2025-01-23 08:30:41'),
(142, 'Halaman data role', 'Chrome', 'nur', '2025-01-23 08:30:44', '2025-01-23 08:30:44'),
(143, 'Halaman data role', 'Chrome', 'nur', '2025-01-23 08:33:43', '2025-01-23 08:33:43'),
(144, 'Dashboard', 'Chrome', 'nur', '2025-01-23 08:41:01', '2025-01-23 08:41:01'),
(145, 'Halaman data user', 'Chrome', 'nur', '2025-01-23 08:46:45', '2025-01-23 08:46:45'),
(146, 'Halaman data user', 'Chrome', 'nur', '2025-01-23 08:46:48', '2025-01-23 08:46:48'),
(147, 'Halaman data user', 'Chrome', 'nur', '2025-01-23 08:46:52', '2025-01-23 08:46:52'),
(148, 'Halaman data role', 'Chrome', 'nur', '2025-01-23 08:46:55', '2025-01-23 08:46:55'),
(149, 'Halaman data user', 'Chrome', 'nur', '2025-01-23 08:46:58', '2025-01-23 08:46:58'),
(150, 'Halaman data user', 'Chrome', 'nur', '2025-01-23 08:48:00', '2025-01-23 08:48:00'),
(151, 'Halaman data user', 'Chrome', 'nur', '2025-01-23 08:48:02', '2025-01-23 08:48:02'),
(152, 'Halaman data role', 'Chrome', 'nur', '2025-01-23 08:48:05', '2025-01-23 08:48:05'),
(153, 'Halaman data user', 'Chrome', 'nur', '2025-01-23 08:49:58', '2025-01-23 08:49:58'),
(154, 'Logout', 'Chrome', 'nur', '2025-01-23 09:57:43', '2025-01-23 09:57:43'),
(155, 'Login', 'Chrome', 'nur', '2025-01-25 00:28:55', '2025-01-25 00:28:55'),
(156, 'Dashboard', 'Chrome', 'nur', '2025-01-25 00:28:55', '2025-01-25 00:28:55'),
(157, 'Logout', 'Chrome', 'nur', '2025-01-25 00:29:09', '2025-01-25 00:29:09'),
(158, 'Login', 'Chrome', 'nur', '2025-02-03 07:22:29', '2025-02-03 07:22:29'),
(159, 'Dashboard', 'Chrome', 'nur', '2025-02-03 07:22:29', '2025-02-03 07:22:29'),
(160, 'Halaman data user', 'Chrome', 'nur', '2025-02-03 07:22:35', '2025-02-03 07:22:35'),
(161, 'Halaman data user', 'Chrome', 'nur', '2025-02-03 08:40:10', '2025-02-03 08:40:10'),
(162, 'Halaman data user', 'Chrome', 'nur', '2025-02-03 09:03:23', '2025-02-03 09:03:23'),
(163, 'Halaman data user', 'Chrome', 'nur', '2025-02-03 09:03:52', '2025-02-03 09:03:52'),
(164, 'Halaman data user', 'Chrome', 'nur', '2025-02-03 09:16:47', '2025-02-03 09:16:47'),
(165, 'Halaman data user', 'Chrome', 'nur', '2025-02-03 09:16:59', '2025-02-03 09:16:59'),
(166, 'Halaman data user', 'Chrome', 'nur', '2025-02-03 09:18:42', '2025-02-03 09:18:42'),
(167, 'Halaman data user', 'Chrome', 'nur', '2025-02-03 09:20:22', '2025-02-03 09:20:22'),
(168, 'Halaman data user', 'Chrome', 'nur', '2025-02-03 09:23:52', '2025-02-03 09:23:52'),
(169, 'Halaman data user', 'Chrome', 'nur', '2025-02-03 09:24:37', '2025-02-03 09:24:37'),
(170, 'Halaman data user', 'Chrome', 'nur', '2025-02-03 09:25:13', '2025-02-03 09:25:13'),
(171, 'Halaman data user', 'Chrome', 'nur', '2025-02-03 09:25:42', '2025-02-03 09:25:42'),
(172, 'Halaman data user', 'Chrome', 'nur', '2025-02-03 09:30:57', '2025-02-03 09:30:57'),
(173, 'Halaman data user', 'Chrome', 'nur', '2025-02-03 09:32:41', '2025-02-03 09:32:41'),
(174, 'Halaman data user', 'Chrome', 'nur', '2025-02-03 09:36:15', '2025-02-03 09:36:15'),
(175, 'Halaman data user', 'Chrome', 'nur', '2025-02-03 09:38:49', '2025-02-03 09:38:49'),
(176, 'Halaman data user', 'Chrome', 'nur', '2025-02-03 09:39:10', '2025-02-03 09:39:10'),
(177, 'Halaman data user', 'Chrome', 'nur', '2025-02-03 09:42:33', '2025-02-03 09:42:33'),
(178, 'Halaman data user', 'Chrome', 'nur', '2025-02-03 09:43:08', '2025-02-03 09:43:08'),
(179, 'Halaman data user', 'Chrome', 'nur', '2025-02-03 09:45:19', '2025-02-03 09:45:19'),
(180, 'Halaman data user', 'Chrome', 'nur', '2025-02-03 09:47:11', '2025-02-03 09:47:11'),
(181, 'Halaman data user', 'Chrome', 'nur', '2025-02-03 09:50:55', '2025-02-03 09:50:55'),
(182, 'Halaman data user', 'Chrome', 'nur', '2025-02-03 09:51:25', '2025-02-03 09:51:25'),
(183, 'Halaman data user', 'Chrome', 'nur', '2025-02-03 09:51:46', '2025-02-03 09:51:46'),
(184, 'Halaman data role', 'Chrome', 'nur', '2025-02-03 09:53:18', '2025-02-03 09:53:18'),
(185, 'Login', 'Chrome', 'nur', '2025-02-04 02:29:22', '2025-02-04 02:29:22'),
(186, 'Dashboard', 'Chrome', 'nur', '2025-02-04 02:29:22', '2025-02-04 02:29:22'),
(187, 'Halaman data user', 'Chrome', 'nur', '2025-02-04 02:29:32', '2025-02-04 02:29:32'),
(188, 'Halaman data user', 'Chrome', 'nur', '2025-02-04 02:36:28', '2025-02-04 02:36:28'),
(189, 'Halaman data user', 'Chrome', 'nur', '2025-02-04 02:40:35', '2025-02-04 02:40:35'),
(190, 'Halaman data user', 'Chrome', 'nur', '2025-02-04 02:43:01', '2025-02-04 02:43:01'),
(191, 'Halaman data user', 'Chrome', 'nur', '2025-02-04 02:43:11', '2025-02-04 02:43:11'),
(192, 'Halaman data user', 'Chrome', 'nur', '2025-02-04 02:48:25', '2025-02-04 02:48:25'),
(193, 'Halaman data user', 'Chrome', 'nur', '2025-02-04 02:49:11', '2025-02-04 02:49:11'),
(194, 'Halaman data user', 'Chrome', 'nur', '2025-02-04 02:49:25', '2025-02-04 02:49:25'),
(195, 'Halaman data user', 'Chrome', 'nur', '2025-02-04 02:52:32', '2025-02-04 02:52:32'),
(196, 'Halaman data user', 'Chrome', 'nur', '2025-02-04 02:53:26', '2025-02-04 02:53:26'),
(197, 'Halaman data user', 'Chrome', 'nur', '2025-02-04 02:54:24', '2025-02-04 02:54:24'),
(198, 'Halaman data user', 'Chrome', 'nur', '2025-02-04 02:56:50', '2025-02-04 02:56:50'),
(199, 'Halaman data user', 'Chrome', 'nur', '2025-02-04 03:09:48', '2025-02-04 03:09:48'),
(200, 'Halaman data user', 'Chrome', 'nur', '2025-02-04 03:13:27', '2025-02-04 03:13:27'),
(201, 'Halaman data user', 'Chrome', 'nur', '2025-02-04 03:15:37', '2025-02-04 03:15:37'),
(202, 'Halaman data user', 'Chrome', 'nur', '2025-02-04 03:22:38', '2025-02-04 03:22:38'),
(203, 'Halaman data user', 'Chrome', 'nur', '2025-02-04 03:22:53', '2025-02-04 03:22:53'),
(204, 'Halaman data user', 'Chrome', 'nur', '2025-02-04 03:25:54', '2025-02-04 03:25:54'),
(205, 'Halaman data user', 'Chrome', 'nur', '2025-02-04 03:30:04', '2025-02-04 03:30:04'),
(206, 'Halaman data user', 'Chrome', 'nur', '2025-02-04 03:31:10', '2025-02-04 03:31:10'),
(207, 'Halaman data user', 'Chrome', 'nur', '2025-02-04 03:31:32', '2025-02-04 03:31:32'),
(208, 'Halaman data user', 'Chrome', 'nur', '2025-02-04 03:31:52', '2025-02-04 03:31:52'),
(209, 'Halaman data user', 'Chrome', 'nur', '2025-02-04 03:42:08', '2025-02-04 03:42:08'),
(210, 'Halaman data user', 'Chrome', 'nur', '2025-02-04 03:42:24', '2025-02-04 03:42:24'),
(211, 'Halaman data user', 'Chrome', 'nur', '2025-02-04 03:49:33', '2025-02-04 03:49:33'),
(212, 'Halaman data user', 'Chrome', 'nur', '2025-02-04 03:50:49', '2025-02-04 03:50:49'),
(213, 'Logout', 'Chrome', 'nur', '2025-02-04 03:51:16', '2025-02-04 03:51:16'),
(214, 'Login', 'Chrome', 'nur', '2025-02-04 06:31:46', '2025-02-04 06:31:46'),
(215, 'Dashboard', 'Chrome', 'nur', '2025-02-04 06:31:46', '2025-02-04 06:31:46'),
(216, 'Halaman data user', 'Chrome', 'nur', '2025-02-04 06:33:11', '2025-02-04 06:33:11'),
(217, 'Login', 'Chrome', 'nur', '2025-02-05 02:52:14', '2025-02-05 02:52:14'),
(218, 'Dashboard', 'Chrome', 'nur', '2025-02-05 02:52:14', '2025-02-05 02:52:14'),
(219, 'Halaman data user', 'Chrome', 'nur', '2025-02-05 02:52:19', '2025-02-05 02:52:19'),
(220, 'Logout', 'Chrome', 'nur', '2025-02-05 03:05:32', '2025-02-05 03:05:32'),
(221, 'Login', 'Chrome', 'nur', '2025-02-07 02:01:19', '2025-02-07 02:01:19'),
(222, 'Dashboard', 'Chrome', 'nur', '2025-02-07 02:01:19', '2025-02-07 02:01:19'),
(223, 'Halaman data user', 'Chrome', 'nur', '2025-02-07 02:04:43', '2025-02-07 02:04:43'),
(224, 'Halaman data user', 'Chrome', 'nur', '2025-02-07 02:21:48', '2025-02-07 02:21:48'),
(225, 'Halaman data user', 'Chrome', 'nur', '2025-02-07 02:28:09', '2025-02-07 02:28:09'),
(226, 'Halaman data user', 'Chrome', 'nur', '2025-02-07 02:35:36', '2025-02-07 02:35:36'),
(227, 'Halaman data user', 'Chrome', 'nur', '2025-02-07 02:36:12', '2025-02-07 02:36:12'),
(228, 'Halaman data user', 'Chrome', 'nur', '2025-02-07 02:37:58', '2025-02-07 02:37:58'),
(229, 'Halaman data user', 'Chrome', 'nur', '2025-02-07 02:40:58', '2025-02-07 02:40:58'),
(230, 'Halaman data user', 'Chrome', 'nur', '2025-02-07 02:45:09', '2025-02-07 02:45:09'),
(231, 'Halaman data user', 'Chrome', 'nur', '2025-02-07 03:00:27', '2025-02-07 03:00:27'),
(232, 'Halaman data user', 'Chrome', 'nur', '2025-02-07 03:02:10', '2025-02-07 03:02:10'),
(233, 'Halaman data user', 'Chrome', 'nur', '2025-02-07 03:07:49', '2025-02-07 03:07:49'),
(234, 'Halaman data user', 'Chrome', 'nur', '2025-02-07 03:28:40', '2025-02-07 03:28:40'),
(235, 'Halaman data user', 'Chrome', 'nur', '2025-02-07 03:28:47', '2025-02-07 03:28:47'),
(236, 'Halaman data user', 'Chrome', 'nur', '2025-02-07 03:28:55', '2025-02-07 03:28:55'),
(237, 'Halaman data user', 'Chrome', 'nur', '2025-02-07 03:29:20', '2025-02-07 03:29:20'),
(238, 'Halaman data user', 'Chrome', 'nur', '2025-02-07 03:29:23', '2025-02-07 03:29:23'),
(239, 'Halaman data user', 'Chrome', 'nur', '2025-02-07 03:29:25', '2025-02-07 03:29:25'),
(240, 'Halaman data user', 'Chrome', 'nur', '2025-02-07 03:29:26', '2025-02-07 03:29:26'),
(241, 'Halaman data user', 'Chrome', 'nur', '2025-02-07 03:29:26', '2025-02-07 03:29:26'),
(242, 'Halaman data user', 'Chrome', 'nur', '2025-02-07 03:29:26', '2025-02-07 03:29:26'),
(243, 'Halaman data user', 'Chrome', 'nur', '2025-02-07 03:29:27', '2025-02-07 03:29:27'),
(244, 'Halaman data user', 'Chrome', 'nur', '2025-02-07 03:40:28', '2025-02-07 03:40:28'),
(245, 'Halaman data user', 'Chrome', 'nur', '2025-02-07 03:43:30', '2025-02-07 03:43:30'),
(246, 'Halaman data user', 'Chrome', 'nur', '2025-02-07 03:47:29', '2025-02-07 03:47:29'),
(247, 'Halaman data user', 'Chrome', 'nur', '2025-02-07 03:50:27', '2025-02-07 03:50:27'),
(248, 'Logout', 'Chrome', 'nur', '2025-02-07 04:05:16', '2025-02-07 04:05:16');

-- --------------------------------------------------------

--
-- Table structure for table `employees`
--

CREATE TABLE `employees` (
  `id` bigint UNSIGNED NOT NULL,
  `nip` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_lengkap` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nomor_hp` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `alamat` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `employees`
--

INSERT INTO `employees` (`id`, `nip`, `nama_lengkap`, `nomor_hp`, `alamat`, `created_at`, `updated_at`) VALUES
(2, 'ii9uu9u', 'ijijij', '88', 'iuiju', '2025-01-07 10:25:29', '2025-01-07 10:25:29'),
(4, '1', '1', '1', '1', '2025-01-09 09:27:09', '2025-01-09 09:27:09');

-- --------------------------------------------------------

--
-- Table structure for table `menus`
--

CREATE TABLE `menus` (
  `id` int NOT NULL,
  `menu1` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `menus`
--

INSERT INTO `menus` (`id`, `menu1`, `created_at`, `updated_at`) VALUES
(1, 'Dashboard Edit', '2025-01-10 17:00:00', '2025-01-23 06:55:25'),
(3, 'crud edit', '2025-01-10 17:00:00', '2025-01-23 07:40:15'),
(4, 'permision edit', '2025-01-10 17:00:00', '2025-01-23 07:56:26'),
(5, 'user edit', '2025-01-10 17:00:00', '2025-01-23 07:53:15'),
(6, 'setting edit', '2025-01-10 17:00:00', '2025-01-23 07:55:38');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2023_04_19_232837_create_users_table', 1),
(2, '2023_04_20_052254_create_employees_table', 1),
(3, '2023_04_21_212511_create_products_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` bigint UNSIGNED NOT NULL,
  `kode_barang` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_barang` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `gambar` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `kode_barang`, `nama_barang`, `gambar`, `created_at`, `updated_at`) VALUES
(3, 'BRG-001', 'Mie Goreng', 'http://127.0.0.1:8000/gambar/KSzv59CSLL0XukA68qMt2mqfOBG8GeGEWB.jpeg', '2023-04-26 09:25:00', '2023-04-26 09:25:00'),
(4, 'BRG-002', 'Mie Soto', 'http://127.0.0.1:8000/gambar/vMHA5bTBCCIg2HUREYgAZnUeVzocDXYs9f.jpeg', '2023-04-26 09:25:24', '2023-04-26 09:25:24'),
(6, '123', 'asd', 'http://localhost:8000/gambar/YgmePfrT7WceA6dJMm8ckjEUJ3Tfke847l.jpg', '2025-01-08 10:00:21', '2025-01-08 10:00:21');

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` int NOT NULL,
  `role_name` varchar(100) NOT NULL,
  `role_cod` int NOT NULL,
  `role_description` varchar(100) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `role_name`, `role_cod`, `role_description`, `created_at`, `updated_at`) VALUES
(1, 'admin', 2, 'super user', '2025-01-09 04:01:07', '2025-01-09 05:10:30'),
(11, 'Manager', 1, NULL, '2025-01-14 02:03:52', '2025-01-14 02:03:52'),
(12, 'Svp', 2, NULL, '2025-01-14 02:04:08', '2025-01-14 02:04:08'),
(13, 'Karyawan', 3, NULL, '2025-01-14 02:04:28', '2025-01-14 02:04:28');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(1000) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `u_img` varchar(225) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `role` int NOT NULL,
  `face_descriptor` json DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `u_img`, `role`, `face_descriptor`) VALUES
(1, 'dell', 'tes@gmail.com', NULL, '$2y$10$CypEQuGfxgucKppEIzO.VOPSxLMmHrsyx5O0Y9Qo9MP/QEIoEXVGq', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0OjgwMDAvYXBpL2xvZ2luIiwiaWF0IjoxNzM4NTYzNzMzLCJleHAiOjE3Mzg1NjczMzMsIm5iZiI6MTczODU2MzczMywianRpIjoiRGNHVXlwbnlVVURzYkJ0aiIsInN1YiI6IjEiLCJwcnYiOiIyM2JkNWM4OTQ5ZjYwMGFkYjM5ZTcwMWM0MDA4NzJkYjdhNTk3NmY3In0.My1rn3FGP8gtsIL4htSOQFGhcszd3PPg6L-1Env-Z5o', '2023-04-26 00:03:06', '2025-02-03 06:22:13', NULL, 0, NULL),
(4, 'nur dell', 'tes4@gmail.com', NULL, '$2y$10$4uBqTQD/jsmNEyZB.Qmc.u8aNSNoxM2sH4deT8nH5rXw1RRuS.Ptm', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0OjgwMDAvYXBpL2xvZ2luIiwiaWF0IjoxNzM2NzU1NjA2LCJleHAiOjE3MzY3NTkyMDYsIm5iZiI6MTczNjc1NTYwNiwianRpIjoibnhuV0FYZE16eEJqQjU2NyIsInN1YiI6IjQiLCJwcnYiOiIyM2JkNWM4OTQ5ZjYwMGFkYjM5ZTcwMWM0MDA4NzJkYjdhNTk3NmY3In0.uJ9sbeFY9Izf6bgQL60lZHPNXbbLpg4Txy2S0JJbANs', '2025-01-13 07:47:58', '2025-02-03 06:29:56', 'http://localhost:8000/u_img/o7bdfP764TZ6XcwHHQgafxJkz0MXVKNFV8.png', 1, '\"12345\"'),
(7, 'nur', 'tes5@gmail.com', NULL, '$2y$10$DQKEtGxrS/5ZpsXjWdvY7O5FzhG/2R7GhpNXhl3xeospNBaU7MRYS', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0OjgwMDAvYXBpL2xvZ2luIiwiaWF0IjoxNzM4ODkzNjc5LCJleHAiOjE3Mzg4OTcyNzksIm5iZiI6MTczODg5MzY3OSwianRpIjoiejhwUHN3d2lCOVlWQjY2YiIsInN1YiI6IjciLCJwcnYiOiIyM2JkNWM4OTQ5ZjYwMGFkYjM5ZTcwMWM0MDA4NzJkYjdhNTk3NmY3In0.Hzf5cl4LQYD2eEUuBunbddvuZC0YhdK4Ob6uJaBLVN4', '2025-01-14 01:59:54', '2025-02-07 02:01:19', 'http://localhost:8000/u_img/CEMOs7oVLLpviqDAAFA4J6K80twract4J3.png', 2, NULL),
(9, 'ahmad', 'tes6@gmail.com', NULL, '$2y$10$Vkp4Q/W55vRkGLBMef7DzOwSTA6AVNSU4KVQWWYBjAD2xfiFb6Hi2', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0OjgwMDAvYXBpL2xvZ2luIiwiaWF0IjoxNzM3NDI3Nzk5LCJleHAiOjE3Mzc0MzEzOTksIm5iZiI6MTczNzQyNzc5OSwianRpIjoiemF2TEdTRnprM1F0ZG9CUSIsInN1YiI6IjkiLCJwcnYiOiIyM2JkNWM4OTQ5ZjYwMGFkYjM5ZTcwMWM0MDA4NzJkYjdhNTk3NmY3In0.M5RnSXANlNSkHOgIBFSgEVdAM08Q8XoQmKf0_x6MGkI', '2025-01-14 02:00:18', '2025-01-21 02:49:59', 'http://localhost:8000/u_img/3IuyYlczSbWAZmbSpWkeVUnRgGuBqBdqCE.jpg', 3, NULL),
(10, 'dell', 'Dell@gmail.com', NULL, '$2y$10$STlxm1SdGKxagtXGcx0ZdeHcv7gF/4EEQ0w8sQPoyFkG/ZBqr.an6', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0OjgwMDAvYXBpL2xvZ2luIiwiaWF0IjoxNzM2ODI1MjMyLCJleHAiOjE3MzY4Mjg4MzIsIm5iZiI6MTczNjgyNTIzMiwianRpIjoiV3o4Y3VUdnppVFJkQ3BDQyIsInN1YiI6IjEwIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.eDpQRfhiSDdrvRVQVEsfYue6nG6dT3AxULiyS4jNJGA', '2025-01-14 03:26:37', '2025-02-07 03:55:21', 'http://localhost:8000/u_img/tq6Uhelb4KjcSPxYugyUsCZMw3Ix1plBcc.jpg', 2, '[\"-0.063016973435879\", \"0.11464300751686\", \"0.1313364058733\", \"-0.018287897109985\", \"-0.091810546815395\", \"-0.057475153356791\", \"-0.059299133718014\", \"-0.10625070333481\", \"0.17226915061474\", \"-0.14308287203312\", \"0.2246128320694\", \"0.0019776299595833\", \"-0.20608812570572\", \"-0.065316028892994\", \"0.026382645592093\", \"0.20264928042889\", \"-0.20603071153164\", \"-0.13020305335522\", \"-0.11578983068466\", \"-0.047252476215363\", \"0.046360898762941\", \"0.036288999021053\", \"0.047571685165167\", \"-0.003687045769766\", \"-0.10510847717524\", \"-0.41978231072426\", \"-0.10430683195591\", \"-0.070500075817108\", \"0.0092288069427013\", \"0.0081421062350273\", \"-0.095702603459358\", \"0.015596437267959\", \"-0.20381386578083\", \"-0.1074285954237\", \"0.062392815947533\", \"0.039341896772385\", \"-0.039740722626448\", \"-0.092571102082729\", \"0.14956529438496\", \"-0.070281840860844\", \"-0.22681669890881\", \"0.039561852812767\", \"0.097225621342659\", \"0.20128947496414\", \"0.16687569022179\", \"0.093177288770676\", \"0.076856046915054\", \"-0.13879077136517\", \"0.086092866957188\", \"-0.11582510173321\", \"0.073674321174622\", \"0.12378838658333\", \"0.079491205513477\", \"0.098430648446083\", \"0.059844214469194\", \"-0.20255637168884\", \"0.071991562843323\", \"0.11786065995693\", \"-0.10077269375324\", \"-0.010762138292193\", \"0.12548941373825\", \"-0.089415550231934\", \"0.018741510808468\", \"-0.015163477510214\", \"0.28271397948265\", \"0.025417804718018\", \"-0.092195831239223\", \"-0.17036817967892\", \"0.11890553683043\", \"-0.073797225952148\", \"-0.039103846997023\", \"0.0031221073586494\", \"-0.1839582324028\", \"-0.15938052535057\", \"-0.31333708763123\", \"0.038644809275866\", \"0.45077925920486\", \"0.1172042414546\", \"-0.19451141357422\", \"0.034936208277941\", \"-0.10061901062727\", \"0.0077310889028013\", \"0.1057528629899\", \"0.1314522176981\", \"-0.081204734742641\", \"0.01487157959491\", \"-0.13357137143612\", \"0.045307714492083\", \"0.22229595482349\", \"-0.02455985173583\", \"-0.018207143992186\", \"0.20841345191002\", \"0.018656624481082\", \"0.012645281851292\", \"0.011861175298691\", \"-0.0057122567668557\", \"-0.15470811724663\", \"0.053768146783113\", \"-0.15327247977257\", \"-0.034287054091692\", \"0.076978161931038\", \"-0.014722373336554\", \"-0.015104623511434\", \"0.16200233995914\", \"-0.2018036544323\", \"0.11324059218168\", \"-0.026977062225342\", \"0.017031183466315\", \"0.017409093677998\", \"0.030746646225452\", \"-0.10094980150461\", \"-0.096725933253765\", \"0.088933348655701\", \"-0.18889927864075\", \"0.17550687491894\", \"0.19695088267326\", \"0.091935947537422\", \"0.17885611951351\", \"0.10682462900877\", \"0.10083008557558\", \"-0.021966047585011\", \"-0.01085969991982\", \"-0.24738678336143\", \"-0.022757025435567\", \"0.13215164840221\", \"-0.0021531169768423\", \"0.14611248672009\", \"0.064004644751549\"]');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activities`
--
ALTER TABLE `activities`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `employees`
--
ALTER TABLE `employees`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `menus`
--
ALTER TABLE `menus`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`);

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
-- AUTO_INCREMENT for table `activities`
--
ALTER TABLE `activities`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=249;

--
-- AUTO_INCREMENT for table `employees`
--
ALTER TABLE `employees`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `menus`
--
ALTER TABLE `menus`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
