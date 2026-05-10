-- phpMyAdmin SQL Dump
-- version 6.0.0-dev+20251018.6d3d61fe5f
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: May 03, 2026 at 04:15 PM
-- Server version: 8.4.3
-- PHP Version: 8.2.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `elearning`
--

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

CREATE TABLE `appointments` (
  `id` int NOT NULL,
  `student_id` int DEFAULT NULL,
  `mentor_id` int DEFAULT NULL,
  `availability_id` int DEFAULT NULL,
  `class_id` int DEFAULT NULL,
  `title` varchar(255) DEFAULT NULL,
  `description` text,
  `status` enum('DISETUJUI','DITOLAK','MENUNGGU','DIBATALKAN') CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `url_zoom` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `appointments`
--

INSERT INTO `appointments` (`id`, `student_id`, `mentor_id`, `availability_id`, `class_id`, `title`, `description`, `status`, `url_zoom`) VALUES
(6, 2, 1, 1, 2, 'Pemrograman Web Advance', '', 'MENUNGGU', NULL),
(7, 2, 1, 4, 2, 'Pemrograman Web Advance', '', 'DISETUJUI', 'https://stackoverflow.com/questions/32609407/html-input-time-in-24-hour-format');

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `id` int NOT NULL,
  `user_id` int DEFAULT NULL,
  `class_id` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `cart`
--

INSERT INTO `cart` (`id`, `user_id`, `class_id`, `created_at`, `updated_at`) VALUES
(16, 2, 2, NULL, NULL),
(21, 2, 1, NULL, NULL),
(22, 1, 2, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `description`) VALUES
(1, 'Pemrograman Web', 'Belajar pemrograman Web dari mentor ahli'),
(2, 'Java', 'Pemrograman Java desktop'),
(3, 'Android', 'Belajar pemrograman Android'),
(4, 'Analisis Data', 'Belajar Data analis mulai dari 0'),
(5, 'Microsoft', 'Belajar Microsoft'),
(6, 'DevOps', 'Belajar menjadi DevOps');

-- --------------------------------------------------------

--
-- Table structure for table `classes`
--

CREATE TABLE `classes` (
  `id` int NOT NULL,
  `category_id` int DEFAULT NULL,
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `price` double DEFAULT NULL,
  `price_promo` double DEFAULT NULL,
  `thumbnail` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  `status` enum('DRAFT','PUBLISH','COMING_SOON') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `classes`
--

INSERT INTO `classes` (`id`, `category_id`, `title`, `description`, `price`, `price_promo`, `thumbnail`, `created_at`, `updated_at`, `updated_by`, `status`) VALUES
(1, 1, 'Pemrograman Web Basic', '<p><strong style=\"margin: 0px; padding: 0px; font-family: \'Open Sans\', Arial, sans-serif; text-align: justify;\">Lorem Ipsum</strong><span style=\"font-family: \'Open Sans\', Arial, sans-serif; text-align: justify;\">&nbsp;is simply dummy text of the printing ', 1000, 0, 'imgclasses_251130-578f378cab.jpg', NULL, NULL, NULL, 'COMING_SOON'),
(2, 1, 'Pemrograman Web Advance', '<p><strong style=\"margin: 0px; padding: 0px; font-family: \'Open Sans\', Arial, sans-serif; text-align: justify;\">Lorem Ipsum</strong><span style=\"font-family: \'Open Sans\', Arial, sans-serif; text-align: justify;\">&nbsp;is simply dummy text of the printing ', 1500, NULL, 'imgclasses_251130-cfe6640000.jpg', NULL, NULL, NULL, NULL),
(3, 1, 'Pemrograman Web Custom', '<p><strong style=\"margin: 0px; padding: 0px; font-family: \'Open Sans\', Arial, sans-serif; text-align: justify;\">Lorem Ipsum</strong><span style=\"font-family: \'Open Sans\', Arial, sans-serif; text-align: justify;\">&nbsp;is simply dummy text of the printing ', 1000, NULL, 'imgclasses_251130-941bfa0328.png', NULL, NULL, NULL, NULL),
(4, 2, 'Pemrograman Java', '<p><strong style=\"margin: 0px; padding: 0px; font-family: \'Open Sans\', Arial, sans-serif; text-align: justify;\">Lorem Ipsum</strong><span style=\"font-family: \'Open Sans\', Arial, sans-serif; text-align: justify;\">&nbsp;is simply dummy text of the printing ', 1000, 0, 'imgclasses_251130-b1b3a27ced.png', NULL, NULL, NULL, 'PUBLISH'),
(5, 3, 'Kelas Flutter', '<p><strong style=\"margin: 0px; padding: 0px; font-family: \'Open Sans\', Arial, sans-serif; text-align: justify;\">Lorem Ipsum</strong><span style=\"font-family: \'Open Sans\', Arial, sans-serif; text-align: justify;\">&nbsp;is simply dummy text of the printing ', 1000, NULL, 'imgclasses_251130-0c264ab99e.png', NULL, NULL, NULL, NULL),
(6, 5, 'Kelas Microsoft Excel', '<p><strong style=\"margin: 0px; padding: 0px; font-family: \'Open Sans\', Arial, sans-serif; text-align: justify;\">Lorem Ipsum</strong><span style=\"font-family: \'Open Sans\', Arial, sans-serif; text-align: justify;\">&nbsp;is simply dummy text of the printing ', 3000, NULL, 'imgclasses_251130-9e8067b361.jpg', NULL, NULL, NULL, NULL),
(7, 5, 'Kelas Ms Word', '<p><strong style=\"margin: 0px; padding: 0px; font-family: \'Open Sans\', Arial, sans-serif; text-align: justify;\">Lorem Ipsum</strong><span style=\"font-family: \'Open Sans\', Arial, sans-serif; text-align: justify;\">&nbsp;is simply dummy text of the printing ', 2500, NULL, 'imgclasses_251130-bb84c3e757.jpg', NULL, NULL, NULL, NULL),
(8, 5, 'Kelas Power Point', '<p><strong style=\"margin: 0px; padding: 0px; font-family: \'Open Sans\', Arial, sans-serif; text-align: justify;\">Lorem Ipsum</strong><span style=\"font-family: \'Open Sans\', Arial, sans-serif; text-align: justify;\">&nbsp;is simply dummy text of the printing ', 2500, NULL, 'imgclasses_251130-33b03d9210.jpg', NULL, NULL, NULL, NULL),
(9, 1, 'sfdsfs', '<p>sdfdsfds</p>', 50000, 100000, 'imgclasses_260126-62edc6bbd4.png', NULL, NULL, NULL, NULL),
(10, 1, 'sdfdsfds', '', 50000, 100000, 'imgclasses_260126-860e0f3b4b.jpg', NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `cms_components`
--

CREATE TABLE `cms_components` (
  `id` int NOT NULL,
  `section_id` int NOT NULL,
  `content` text,
  `position` int DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

--
-- Dumping data for table `cms_components`
--

INSERT INTO `cms_components` (`id`, `section_id`, `content`, `position`) VALUES
(10, 10, '{\"title\":\"Kenapa harus belajar di Aksara Edu?\",\"description\":\"Kamu dapat menciptakan personal brand-mu, mendapatkan extra income, memberikan dampak positif, dan juga kesempatan untuk lebih berkembang!\",\"button_text\":\"Jelajahi Kelas\",\"button_link\":\"#\",\"image\":\"assets\\/frontend\\/img\\/gallery\\/about3.png\"}', 0),
(12, 12, '{}', 0),
(13, 13, '{}', 0),
(14, 14, '{}', 0),
(16, 16, '{}', 0),
(17, 17, '{}', 0),
(18, 18, '{\"title\":\"Profil Foreneco\",\"description\":\"Kamu dapat menciptakan personal brand-mu, mendapatkan extra income, memberikan dampak positif, dan juga kesempatan untuk lebih berkembang!\",\"button_text\":\"List Kelas\",\"button_link\":\"\\/course\",\"image\":\"assets\\/frontend\\/img\\/gallery\\/about3.png\"}', 0),
(19, 19, '{\"subtitle\":\"FaQ\",\"title\":\"Yang Sering Ditanyakan\",\"faq_1_q\":\"Apa itu Aksara Edu?\",\"faq_1_a\":\"Aksara Edu adalah platform online course yang menyediakan berbagai kelas berkualitas untuk membantu kamu meningkatkan skill dan pengetahuan di berbagai bidang. Dengan bimbingan tentor ahli, materi yang up-to-date, serta akses belajar yang fleksibel dan dapat diakses kapan saja, Aksara Edu siap mendukung pengembangan karirmu secara optimal.\",\"faq_2_q\":\"Bagaimana cara belajar di Aksara edu\",\"faq_2_a\":\"Berikut langkah-langkah belajar di Aksara Edu:\\r\\n1. Daftar: Buat akun baru.\\r\\n2. Login: Masuk ke akun Anda.\\r\\n3. Pilih Kelas: Jelajahi kelas.\\r\\n4. Pembayaran: Lakukan pembayaran.\\r\\n5. Mulai Belajar: Akses materi.\",\"faq_3_q\":\"Bagaimana jika terjadi kendala saat proses registrasi atau mengakses kelas?\",\"faq_3_a\":\"Jika terjadi kendala anda dapat menghubungi admin melalui kontak whatsApp berikut Hubungi tim\"}', 0),
(20, 20, '{\"title\":\"Kenapa harus belajar di Aksara Edu?\",\"description\":\"Kamu dapat menciptakan personal brand-mu, mendapatkan extra income, memberikan dampak positif, dan juga kesempatan untuk lebih berkembang!\",\"button_text\":\"Jelajahi Kelas\",\"button_link\":\"#\",\"image\":\"assets\\/frontend\\/img\\/gallery\\/about3.png\"}', 0),
(21, 21, '{\"subtitle\":\"FaQ\",\"title\":\"Yang Sering Ditanyakan\",\"faq_1_q\":\"Apa itu Aksara Edu?\",\"faq_1_a\":\"Aksara Edu adalah platform online course yang menyediakan berbagai kelas berkualitas untuk membantu kamu meningkatkan skill dan pengetahuan di berbagai bidang. Dengan bimbingan tentor ahli, materi yang up-to-date, serta akses belajar yang fleksibel dan dapat diakses kapan saja, Aksara Edu siap mendukung pengembangan karirmu secara optimal.\",\"faq_2_q\":\"Bagaimana cara belajar di Aksara edu\",\"faq_2_a\":\"Berikut langkah-langkah belajar di Aksara Edu:\\r\\n1. Daftar: Buat akun baru.\\r\\n2. Login: Masuk ke akun Anda.\\r\\n3. Pilih Kelas: Jelajahi kelas.\\r\\n4. Pembayaran: Lakukan pembayaran.\\r\\n5. Mulai Belajar: Akses materi.\",\"faq_3_q\":\"Bagaimana jika terjadi kendala saat proses registrasi atau mengakses kelas?\",\"faq_3_a\":\"Jika terjadi kendala anda dapat menghubungi admin melalui kontak whatsApp berikut Hubungi tim\"}', 0);

-- --------------------------------------------------------

--
-- Table structure for table `cms_menu`
--

CREATE TABLE `cms_menu` (
  `id` int NOT NULL,
  `parent_id` int DEFAULT '0',
  `name` varchar(100) NOT NULL,
  `url` varchar(255) NOT NULL,
  `position` int DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

--
-- Dumping data for table `cms_menu`
--

INSERT INTO `cms_menu` (`id`, `parent_id`, `name`, `url`, `position`) VALUES
(1, 0, 'Home', '/', 1),
(2, 0, 'Course', 'course', 2),
(3, 0, 'Tentang Kami', '/page/about', 3);

-- --------------------------------------------------------

--
-- Table structure for table `cms_pages`
--

CREATE TABLE `cms_pages` (
  `id` int NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `status` enum('draft','publish') DEFAULT 'draft',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

--
-- Dumping data for table `cms_pages`
--

INSERT INTO `cms_pages` (`id`, `title`, `slug`, `status`, `created_at`) VALUES
(1, 'Daftar Kelas', 'course', 'publish', '2026-04-10 17:41:24'),
(5, 'List Kelas', 'list-kelas', 'publish', '2026-04-15 11:00:11'),
(6, 'About', 'about', 'publish', '2026-04-15 11:23:52'),
(7, 'Contact', 'contact', 'publish', '2026-04-15 11:39:36'),
(8, 'Promo Menarik', 'promo-menarik', 'publish', '2026-04-27 13:17:07');

-- --------------------------------------------------------

--
-- Table structure for table `cms_section`
--

CREATE TABLE `cms_section` (
  `id` int NOT NULL,
  `page_id` int NOT NULL,
  `section_type` varchar(50) NOT NULL,
  `position` int DEFAULT '0',
  `status` int DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

--
-- Dumping data for table `cms_section`
--

INSERT INTO `cms_section` (`id`, `page_id`, `section_type`, `position`, `status`) VALUES
(10, 2, 'about-area', 0, 1),
(12, 2, 'topic-area', 0, 1),
(13, 5, 'courses-area', 0, 1),
(14, 4, 'topic-area', 0, 1),
(16, 4, 'maps', 0, 1),
(17, 4, 'faq', 0, 1),
(18, 6, 'about-area', 0, 1),
(19, 6, 'faq', 0, 1),
(20, 7, 'about-area', 0, 1),
(21, 8, 'faq', 0, 1);

-- --------------------------------------------------------

--
-- Table structure for table `detail_transaction`
--

CREATE TABLE `detail_transaction` (
  `id` int NOT NULL,
  `transaction_id` int DEFAULT NULL,
  `class_id` int DEFAULT NULL,
  `price` double DEFAULT NULL,
  `qty` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci ROW_FORMAT=DYNAMIC;

--
-- Dumping data for table `detail_transaction`
--

INSERT INTO `detail_transaction` (`id`, `transaction_id`, `class_id`, `price`, `qty`, `created_at`, `updated_at`) VALUES
(14, 15, 1, 1000, 1, NULL, NULL),
(15, 16, 2, 1500, 1, NULL, NULL),
(16, 17, 1, 1000, 1, NULL, NULL),
(17, 18, 1, 1000, 1, NULL, NULL),
(18, 19, 1, 1000, 1, NULL, NULL),
(19, 20, 1, 1000, 1, NULL, NULL),
(20, 21, 1, 1000, 1, NULL, NULL),
(21, 22, 1, 1000, 1, '2026-01-18 17:00:00', '2026-01-18 17:00:00'),
(22, 23, 1, 1000, 1, '2026-01-18 17:00:00', '2026-01-18 17:00:00'),
(23, 24, 1, 1000, 1, '2026-01-18 17:00:00', '2026-01-18 17:00:00'),
(24, 25, 1, 1000, 1, '2026-01-18 17:00:00', '2026-01-18 17:00:00'),
(25, 26, 1, 1000, 1, '2026-01-18 17:00:00', '2026-01-18 17:00:00'),
(26, 27, 1, 1000, 1, '2026-01-18 17:00:00', '2026-01-18 17:00:00'),
(27, 28, 1, 1000, 1, '2026-01-18 17:00:00', '2026-01-18 17:00:00'),
(28, 29, 1, 1000, 1, '2026-01-18 17:00:00', '2026-01-18 17:00:00'),
(29, 30, 1, 1000, 1, '2026-01-18 17:00:00', '2026-01-18 17:00:00'),
(30, 31, 1, 1000, 1, '2026-01-18 17:00:00', '2026-01-18 17:00:00'),
(31, 32, 1, 1000, 1, '2026-01-18 17:00:00', '2026-01-18 17:00:00'),
(32, 33, 1, 1000, 1, '2026-01-18 17:00:00', '2026-01-18 17:00:00'),
(35, 36, 1, 1000, 1, '2026-01-18 17:00:00', '2026-01-18 17:00:00'),
(36, 37, 1, 1000, 1, '2026-01-18 17:00:00', '2026-01-18 17:00:00'),
(37, 38, 1, 1000, 1, '2026-01-18 17:00:00', '2026-01-18 17:00:00'),
(38, 39, 1, 1000, 1, '2026-01-18 17:00:00', '2026-01-18 17:00:00'),
(39, 40, 5, 1000, 1, '2026-01-18 17:00:00', '2026-01-18 17:00:00'),
(40, 41, 1, 1000, 1, '2026-01-22 17:00:00', '2026-01-22 17:00:00'),
(41, 42, 4, 1000, 1, '2026-02-01 17:00:00', '2026-02-01 17:00:00'),
(42, 43, 3, 1000, 1, '2026-02-25 17:00:00', '2026-02-25 17:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `discount`
--

CREATE TABLE `discount` (
  `id` int NOT NULL,
  `code` varchar(255) DEFAULT NULL,
  `type` enum('nominal','persen') DEFAULT NULL,
  `disc_value` double DEFAULT NULL,
  `title` varchar(255) DEFAULT NULL,
  `date_start` date DEFAULT NULL,
  `date_end` date DEFAULT NULL,
  `status` enum('active','nonactive') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `discount`
--

INSERT INTO `discount` (`id`, `code`, `type`, `disc_value`, `title`, `date_start`, `date_end`, `status`) VALUES
(1, 'DSC001', 'persen', 20, 'Diskon Persen', '2026-01-26', '2026-02-02', 'active'),
(3, 'DISC002', 'nominal', 500, 'Diskon Nominal', '2026-01-26', '2026-02-26', 'active'),
(6, 'jsdfjks', 'nominal', 10000, 'sfdsh', '0000-00-00', '0000-00-00', 'active');

-- --------------------------------------------------------

--
-- Table structure for table `enrollments`
--

CREATE TABLE `enrollments` (
  `id` int NOT NULL,
  `user_id` int DEFAULT NULL,
  `class_id` int DEFAULT NULL,
  `status` enum('pending','active','complete') CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `created_at` int DEFAULT NULL,
  `updated_by` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `enrollments`
--

INSERT INTO `enrollments` (`id`, `user_id`, `class_id`, `status`, `created_at`, `updated_by`) VALUES
(25, 2, 2, 'active', 2026, NULL),
(26, 2, 1, 'active', 2026, NULL),
(27, 2, 3, 'active', 2026, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `footer`
--

CREATE TABLE `footer` (
  `id` int NOT NULL,
  `name` varchar(255) NOT NULL,
  `url` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `footer`
--

INSERT INTO `footer` (`id`, `name`, `url`) VALUES
(1, 'Menu 1', 'goole.com'),
(2, 'Menu 2', 'yahoo.com');

-- --------------------------------------------------------

--
-- Table structure for table `mentor_availabilities`
--

CREATE TABLE `mentor_availabilities` (
  `id` int NOT NULL,
  `mentor_id` int DEFAULT NULL,
  `class_id` int DEFAULT NULL,
  `date` date DEFAULT NULL,
  `start_time` time DEFAULT NULL,
  `end_time` time DEFAULT NULL,
  `is_active` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `mentor_availabilities`
--

INSERT INTO `mentor_availabilities` (`id`, `mentor_id`, `class_id`, `date`, `start_time`, `end_time`, `is_active`) VALUES
(1, 1, 2, '2026-02-20', '15:10:00', '17:10:00', 1),
(3, 1, 2, '2026-02-24', '13:01:00', '14:02:00', 1),
(4, 1, 2, '2026-02-24', '16:02:00', '17:02:00', 1),
(5, 1, 2, '2026-02-25', '14:02:00', '15:02:00', 1),
(6, 1, 1, '2026-02-24', '20:45:00', '21:45:00', 1);

-- --------------------------------------------------------

--
-- Table structure for table `progress`
--

CREATE TABLE `progress` (
  `id` int NOT NULL,
  `user_id` int DEFAULT NULL,
  `video_id` int DEFAULT NULL,
  `status` enum('not_started','in_progress','complete','') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT 'not_started',
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `progress`
--

INSERT INTO `progress` (`id`, `user_id`, `video_id`, `status`, `created_at`) VALUES
(9, 2, 64, 'complete', '2026-02-25 21:51:45'),
(10, 2, 41, 'complete', '2026-03-01 23:00:01'),
(11, 2, 42, 'complete', '2026-03-01 23:01:31'),
(12, 2, 65, 'complete', '2026-04-08 04:21:05'),
(13, 2, 43, 'complete', '2026-04-08 04:21:29'),
(14, 2, 68, 'complete', '2026-04-08 04:33:57');

-- --------------------------------------------------------

--
-- Table structure for table `question_answer`
--

CREATE TABLE `question_answer` (
  `id` int NOT NULL,
  `quiz_question_id` int DEFAULT NULL,
  `answer` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci,
  `is_correct` int DEFAULT NULL,
  `sort` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci ROW_FORMAT=DYNAMIC;

--
-- Dumping data for table `question_answer`
--

INSERT INTO `question_answer` (`id`, `quiz_question_id`, `answer`, `is_correct`, `sort`, `created_at`, `updated_at`) VALUES
(94, 30, 'benar', 1, 1, NULL, NULL),
(95, 30, 'salah', 0, 2, NULL, NULL),
(96, 31, 'Sekumpulan simbol matematika', 0, 1, NULL, NULL),
(97, 31, 'Kumpulan instruksi terstruktur untuk menyelesaikan masalah komputasi', 1, 2, NULL, NULL),
(98, 32, 'Body', 0, 1, NULL, NULL),
(99, 32, 'Table', 1, 2, NULL, NULL),
(100, 33, 'Proses', 0, 1, NULL, NULL),
(101, 33, 'Algoritma', 1, 2, NULL, NULL),
(102, 34, 'Bahassa Inggris', 0, 1, NULL, NULL),
(103, 34, 'Bahasa pemograman', 1, 2, NULL, NULL),
(104, 35, 'Sebelum pembuatan program', 1, 1, NULL, NULL),
(105, 35, 'Pada saat program dibuat', 0, 2, NULL, NULL),
(106, 36, 'CRTL+F5', 0, 1, NULL, NULL),
(107, 36, 'CRTL+F9', 1, 2, NULL, NULL),
(108, 37, '3', 0, 1, NULL, NULL),
(109, 37, '4', 1, 2, NULL, NULL),
(110, 38, 'benar', 1, 1, NULL, NULL),
(111, 38, 'salah', 0, 2, NULL, NULL),
(112, 39, 'salah', 0, 1, NULL, NULL),
(113, 39, 'benar', 1, 2, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `quiz`
--

CREATE TABLE `quiz` (
  `id` int NOT NULL,
  `section_id` int DEFAULT NULL,
  `parent_id` int DEFAULT NULL,
  `sort` int DEFAULT NULL,
  `title` varchar(255) DEFAULT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci,
  `passing_score` double DEFAULT NULL,
  `duration` int DEFAULT NULL,
  `max_attempts` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `level` int DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `quiz`
--

INSERT INTO `quiz` (`id`, `section_id`, `parent_id`, `sort`, `title`, `description`, `passing_score`, `duration`, `max_attempts`, `created_at`, `updated_at`, `level`) VALUES
(14, 12, NULL, 1, 'Kuis Pendahuluan', '', 70, NULL, 3, NULL, NULL, 0),
(15, 15, NULL, 1, 'Kuis Templating', '', 70, NULL, 3, NULL, NULL, 0),
(16, 22, NULL, 4, 'Kuis Bab 1', '', 75, NULL, 3, NULL, NULL, 0),
(17, 23, NULL, 2, 'KUIS BAB 2', '', 70, NULL, 3, NULL, NULL, 0);

-- --------------------------------------------------------

--
-- Table structure for table `quiz_question`
--

CREATE TABLE `quiz_question` (
  `id` int NOT NULL,
  `quiz_id` int DEFAULT NULL,
  `question` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci,
  `point` double DEFAULT NULL,
  `type` enum('pilihan_ganda','multi_select','essay') CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `sort` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci ROW_FORMAT=DYNAMIC;

--
-- Dumping data for table `quiz_question`
--

INSERT INTO `quiz_question` (`id`, `quiz_id`, `question`, `point`, `type`, `sort`, `created_at`, `updated_at`) VALUES
(30, 15, 'tes 123', 50, 'pilihan_ganda', 1, NULL, NULL),
(31, 16, 'Apa yang dimaksud dengan algoritma dalam konteks komputasi?\r\n\r\n\r\nArtikel ini telah tayang di Tribuntrends.com dengan judul 20 Kunci Jawaban Contoh Soal Algoritma dan Pemograman Untuk Bimbingan Belajar Siswa, https://trends.tribunnews.com/2024/05/25/20-kunci-jawaban-contoh-soal-algoritma-dan-pemograman-untuk-bimbingan-belajar-siswa.\r\n\r\nEditor: Sinta Darmastri', 20, 'pilihan_ganda', 1, NULL, NULL),
(32, 16, 'Pada pemrograman HTML pada halaman web tag yang berperan penting adalah....', 20, 'pilihan_ganda', 2, NULL, NULL),
(33, 16, 'Sebuah prosedur langkah demi langkah yang pasti untuk menyelesaikan sebuah\r\n\r\nmasalah di sebut :', 20, 'pilihan_ganda', 3, NULL, NULL),
(34, 16, ' Pseudocode yang di gunakan pada penulisan algoritma berupa :', 20, 'pilihan_ganda', 4, NULL, NULL),
(35, 16, 'Pada pembuatan program komputer, algoritma dibuat :', 20, 'pilihan_ganda', 5, NULL, NULL),
(36, 17, 'Untuk melihat hasil dari program yang di kerjakan tekan tombol ...', 50, 'pilihan_ganda', 1, NULL, NULL),
(37, 17, 'Berapa kode yang digunakan untuk membuat tulisan berwarna “CYAN”…', 50, 'pilihan_ganda', 2, NULL, NULL),
(38, 14, 'soal nomor 1', 50, 'pilihan_ganda', 1, NULL, NULL),
(39, 14, 'soal 2', 50, 'pilihan_ganda', 2, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `role`
--

CREATE TABLE `role` (
  `id` int NOT NULL,
  `name` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `role`
--

INSERT INTO `role` (`id`, `name`) VALUES
(1, 'student'),
(2, 'admin'),
(3, 'mentor');

-- --------------------------------------------------------

--
-- Table structure for table `sections`
--

CREATE TABLE `sections` (
  `id` int NOT NULL,
  `class_id` int DEFAULT NULL,
  `no` int DEFAULT NULL,
  `title` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `sections`
--

INSERT INTO `sections` (`id`, `class_id`, `no`, `title`, `created_at`, `updated_at`, `updated_by`) VALUES
(12, 2, 1, '1. Pendauluan', '2025-11-29 19:00:38', NULL, NULL),
(13, 2, 2, '2. Pengenalan Framework', '2025-11-29 19:00:53', NULL, NULL),
(14, 2, 3, '3. Konsep MVC', '2025-11-29 19:01:25', NULL, NULL),
(15, 2, 4, '4. Templating Frontend (View)', '2025-11-29 19:02:00', NULL, NULL),
(16, 2, 5, '5. Controller', '2025-11-29 19:02:18', NULL, NULL),
(17, 2, 6, '6. Model', '2025-11-29 19:02:29', NULL, NULL),
(18, 2, 7, '7. Testing', '2025-11-29 19:02:52', NULL, NULL),
(20, 1, 1, 'Section 1', '2026-02-23 02:37:08', NULL, NULL),
(21, 1, 2, 'Section 2', '2026-02-23 02:38:33', NULL, NULL),
(22, 2, 1, 'BAB 1', '2026-02-25 19:27:17', NULL, NULL),
(23, 2, 10, 'BAB 2', '2026-02-25 19:31:05', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `setting`
--

CREATE TABLE `setting` (
  `id` int NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `instagram` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `facebook` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `twitter` varchar(255) DEFAULT NULL,
  `logo` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `setting`
--

INSERT INTO `setting` (`id`, `title`, `description`, `email`, `phone`, `instagram`, `facebook`, `twitter`, `logo`) VALUES
(1, 'Aksara', 'aksara e learning', 'aksaratech@gmail.com', '081801808888', 'https://instagram.com/aksara', 'https:facebook.com/aksara', 'https://twitter.com/aksara', 'logo_260427-e2205ecf68.png');

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `key` varchar(255) NOT NULL,
  `value` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`key`, `value`) VALUES
('footer_links', '[{\"name\":\"google\",\"url\":\"https:\\/\\/google.com\"},{\"name\":\"google 2\",\"url\":\"https:\\/\\/google.com\"},{\"name\":\"Menu 1\",\"url\":\"https:\\/\\/google.com\"}]');

-- --------------------------------------------------------

--
-- Table structure for table `setting_footer`
--

CREATE TABLE `setting_footer` (
  `id` int NOT NULL,
  `type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `col` int DEFAULT NULL,
  `text` varchar(255) DEFAULT NULL,
  `url` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `setting_footer`
--

INSERT INTO `setting_footer` (`id`, `type`, `col`, `text`, `url`) VALUES
(13, 'list', 1, 'About Us', '/kelasonline/page/about'),
(14, 'list', 2, 'Kontak Kami', '/kelasonline/page/contact'),
(16, 'list', 1, 'Halaman Promo', '/page/promo-menarik'),
(17, 'list', 1, 'Promo 2', '/kelasonline/page/promo-menarik'),
(18, 'list', 2, 'Promo 1', '/kelasonline/page/promo-menarik');

-- --------------------------------------------------------

--
-- Table structure for table `tes`
--

CREATE TABLE `tes` (
  `id` int NOT NULL,
  `nama` varchar(255) DEFAULT NULL,
  `usia` int DEFAULT NULL,
  `alamat` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `transactions`
--

CREATE TABLE `transactions` (
  `id` int NOT NULL,
  `user_id` int DEFAULT NULL,
  `code` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `amount` double DEFAULT NULL,
  `amount_paid` double DEFAULT NULL,
  `disc` double DEFAULT NULL,
  `voucher_id` int DEFAULT NULL,
  `grand_total` double DEFAULT NULL,
  `due_date` datetime DEFAULT NULL,
  `payment_date` datetime DEFAULT NULL,
  `attachment` varchar(255) DEFAULT NULL,
  `status` enum('pending','paid','failed','success') CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `payment_method` enum('bank','payment_gateaway') DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  `ipaymu_trx_id` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci ROW_FORMAT=DYNAMIC;

--
-- Dumping data for table `transactions`
--

INSERT INTO `transactions` (`id`, `user_id`, `code`, `amount`, `amount_paid`, `disc`, `voucher_id`, `grand_total`, `due_date`, `payment_date`, `attachment`, `status`, `payment_method`, `created_at`, `updated_at`, `updated_by`, `ipaymu_trx_id`) VALUES
(15, 2, 'TRX1766379125U2', 1000, NULL, NULL, NULL, 1000, '2025-12-23 04:52:05', NULL, NULL, 'success', NULL, NULL, NULL, NULL, NULL),
(16, 2, 'TRX1766402487U2', 1500, NULL, NULL, NULL, 1500, '2025-12-23 11:21:27', NULL, NULL, 'success', NULL, NULL, NULL, NULL, NULL),
(17, 2, 'TRX1766402909U2', 1000, NULL, NULL, NULL, 1000, '2025-12-23 11:28:29', NULL, NULL, 'pending', NULL, NULL, NULL, NULL, NULL),
(18, 2, 'TRX1766403293U2', 1000, NULL, NULL, NULL, 1000, '2025-12-23 11:34:53', NULL, NULL, 'pending', NULL, NULL, NULL, NULL, NULL),
(19, 2, 'TRX1766403463U2', 1000, NULL, NULL, NULL, 1000, '2025-12-23 11:37:43', NULL, NULL, 'pending', NULL, NULL, NULL, NULL, NULL),
(20, 2, 'TRX1766403817U2', 1000, NULL, NULL, NULL, 1000, '2025-12-23 11:43:37', NULL, NULL, 'pending', NULL, NULL, NULL, NULL, NULL),
(21, 2, 'TRX1766403878U2', 1000, NULL, NULL, NULL, 1000, '2025-12-23 11:44:38', NULL, NULL, 'pending', NULL, NULL, NULL, NULL, NULL),
(22, 2, 'TRX1768816243U2', 1000, NULL, NULL, NULL, 1000, '2026-01-20 09:50:43', '2026-01-19 00:00:00', NULL, 'pending', NULL, '2026-01-18 17:00:00', NULL, NULL, NULL),
(23, 2, 'TRX1768816254U2', 1000, NULL, NULL, NULL, 1000, '2026-01-20 09:50:54', '2026-01-19 00:00:00', NULL, 'pending', NULL, '2026-01-18 17:00:00', NULL, NULL, NULL),
(24, 2, 'TRX1768816277U2', 1000, NULL, NULL, NULL, 1000, '2026-01-20 09:51:17', '2026-01-19 00:00:00', NULL, 'pending', NULL, '2026-01-18 17:00:00', NULL, NULL, NULL),
(25, 2, 'TRX1768816296U2', 1000, NULL, NULL, NULL, 1000, '2026-01-20 09:51:36', '2026-01-19 00:00:00', NULL, 'pending', NULL, '2026-01-18 17:00:00', NULL, NULL, NULL),
(26, 2, 'TRX1768816308U2', 1000, NULL, NULL, NULL, 1000, '2026-01-20 09:51:48', '2026-01-19 00:00:00', NULL, 'pending', NULL, '2026-01-18 17:00:00', NULL, NULL, NULL),
(27, 2, 'TRX1768816436U2', 1000, NULL, NULL, NULL, 1000, '2026-01-20 09:53:56', '2026-01-19 00:00:00', NULL, 'pending', NULL, '2026-01-18 17:00:00', NULL, NULL, NULL),
(28, 2, 'TRX1768816472U2', 1000, NULL, NULL, NULL, 1000, '2026-01-20 09:54:32', '2026-01-19 00:00:00', NULL, 'pending', NULL, '2026-01-18 17:00:00', NULL, NULL, NULL),
(29, 2, 'TRX1768816988U2', 1000, NULL, NULL, NULL, 1000, '2026-01-20 10:03:08', '2026-01-19 00:00:00', NULL, 'pending', NULL, '2026-01-18 17:00:00', NULL, NULL, NULL),
(30, 2, 'TRX1768819263U2', 1000, NULL, NULL, NULL, 1000, '2026-01-20 10:41:03', '2026-01-19 00:00:00', NULL, 'pending', NULL, '2026-01-18 17:00:00', NULL, NULL, NULL),
(31, 2, 'TRX1768819863U2', 1000, NULL, NULL, NULL, 1000, '2026-01-20 10:51:03', '2026-01-19 00:00:00', NULL, 'pending', NULL, '2026-01-18 17:00:00', NULL, NULL, NULL),
(32, 2, 'TRX1768819870U2', 1000, NULL, NULL, NULL, 1000, '2026-01-20 10:51:10', '2026-01-19 00:00:00', NULL, 'pending', NULL, '2026-01-18 17:00:00', NULL, NULL, NULL),
(33, 2, 'TRX1768819932U2', 1000, NULL, NULL, NULL, 1000, '2026-01-20 10:52:12', '2026-01-19 00:00:00', NULL, 'pending', NULL, '2026-01-18 17:00:00', NULL, NULL, NULL),
(36, 2, 'TRX1768819993U2', 1000, NULL, NULL, NULL, 1000, '2026-01-20 10:53:13', '2026-01-19 00:00:00', NULL, 'paid', NULL, '2026-01-18 17:00:00', NULL, NULL, NULL),
(37, 2, 'TRX1768820002U2', 1000, NULL, NULL, NULL, 1000, '2026-01-20 10:53:22', '2026-01-19 00:00:00', NULL, 'pending', NULL, '2026-01-18 17:00:00', NULL, NULL, NULL),
(38, 2, 'TRX1768820009U2', 1000, NULL, NULL, NULL, 1000, '2026-01-20 10:53:29', '2026-01-19 00:00:00', NULL, 'pending', NULL, '2026-01-18 17:00:00', NULL, NULL, NULL),
(39, 2, 'TRX1768820019U2', 1000, NULL, NULL, NULL, 1000, '2026-01-20 10:53:39', '2026-01-19 00:00:00', NULL, 'pending', NULL, '2026-01-18 17:00:00', NULL, NULL, NULL),
(40, 2, 'TRX1768821366U2', 1000, NULL, NULL, NULL, 1000, '2026-01-20 11:16:06', '2026-01-19 00:00:00', NULL, 'paid', NULL, '2026-01-18 17:00:00', NULL, NULL, NULL),
(41, 2, 'TRX1769163001U2', 1000, NULL, NULL, NULL, 1000, '2026-01-24 10:10:01', '2026-01-23 00:00:00', NULL, 'paid', NULL, '2026-01-22 17:00:00', NULL, NULL, NULL),
(42, 2, 'TRX1770018894U2', 1000, NULL, 200, 1, 800, '2026-02-03 07:54:54', '2026-02-02 00:00:00', NULL, 'pending', NULL, '2026-02-01 17:00:00', NULL, NULL, NULL),
(43, 2, 'TRX1772073876U2', 1000, NULL, 0, NULL, 1110, '2026-02-27 02:44:36', '2026-02-26 00:00:00', NULL, 'paid', NULL, '2026-02-25 17:00:00', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `username` varchar(255) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role_id` varchar(11) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(15) DEFAULT NULL,
  `gender` enum('L','P') CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `address` text,
  `is_active` varchar(255) DEFAULT NULL,
  `ktp` varchar(255) DEFAULT NULL,
  `place_of_birth` varchar(255) DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL,
  `job` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `username`, `password`, `role_id`, `email`, `phone`, `gender`, `address`, `is_active`, `ktp`, `place_of_birth`, `date_of_birth`, `job`, `created_at`, `updated_at`, `updated_by`) VALUES
(1, 'Super Admin', 'superadmin@demo.com', 'f7c3bc1d808e04732adf679965ccc34ca7ae3441', '2', 'superadmin@demo.com', '021123', NULL, 'Jl. Ir. Sokearno 1', '1', NULL, 'Surabaya', '2000-10-19', NULL, '2025-10-19 14:01:41', '2025-10-19 14:01:44', 1),
(2, 'Student Testing', 'student@demo.com', 'f7c3bc1d808e04732adf679965ccc34ca7ae3441', '1', 'student@demo.com', '081234567890', 'L', NULL, '1', NULL, 'Surabaya', '2000-11-01', NULL, '2025-10-20 03:08:04', NULL, NULL),
(4, 'Teacher Testing', 'teacher@demo.com', '7c222fb2927d828af22f592134e8932480637c0d', '3', 'teacher@demo.com', '081234567890', 'L', NULL, '1', NULL, 'Surabaya', '2000-11-01', NULL, NULL, NULL, NULL),
(5, 'student Testing 2', 'student2@demo.com', '7c222fb2927d828af22f592134e8932480637c0d', '1', 'student2@demo.com', '081234567890', 'L', NULL, '1', NULL, NULL, NULL, NULL, '2025-12-12 04:51:44', NULL, NULL),
(6, NULL, NULL, 'da39a3ee5e6b4b0d3255bfef95601890afd80709', NULL, 'aksaratech@gmail.com', '0888172818', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(7, NULL, NULL, 'da39a3ee5e6b4b0d3255bfef95601890afd80709', NULL, 'aksaratech@gmail.com', '0888172818', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `user_answer`
--

CREATE TABLE `user_answer` (
  `id` int NOT NULL,
  `user_quiz_id` int DEFAULT NULL,
  `quiz_question_id` int DEFAULT NULL,
  `quiz_answer_id` int DEFAULT NULL,
  `essay_answer` text,
  `is_correct` int DEFAULT NULL,
  `score` double DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci ROW_FORMAT=DYNAMIC;

--
-- Dumping data for table `user_answer`
--

INSERT INTO `user_answer` (`id`, `user_quiz_id`, `quiz_question_id`, `quiz_answer_id`, `essay_answer`, `is_correct`, `score`, `created_at`, `updated_at`) VALUES
(78, 7, 38, 110, NULL, 1, 50, '2026-03-01 23:01:17', '2026-03-01 23:01:17'),
(79, 7, 39, 112, NULL, 0, 0, '2026-03-01 23:01:19', '2026-03-01 23:01:19');

-- --------------------------------------------------------

--
-- Table structure for table `user_quiz`
--

CREATE TABLE `user_quiz` (
  `id` int NOT NULL,
  `user_id` int DEFAULT NULL,
  `quiz_id` int DEFAULT NULL,
  `attempt_number` int DEFAULT NULL,
  `status` enum('in_progress','completed') CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `total_score` double DEFAULT NULL,
  `max_score` double DEFAULT NULL,
  `percentage` double DEFAULT NULL,
  `is_passed` int DEFAULT NULL,
  `start_at` datetime DEFAULT NULL,
  `completed_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci ROW_FORMAT=DYNAMIC;

--
-- Dumping data for table `user_quiz`
--

INSERT INTO `user_quiz` (`id`, `user_id`, `quiz_id`, `attempt_number`, `status`, `total_score`, `max_score`, `percentage`, `is_passed`, `start_at`, `completed_at`, `created_at`, `updated_at`) VALUES
(7, 2, 14, 1, 'completed', 50, 100, 50, 0, '2026-03-02 06:01:11', '2026-03-02 06:01:22', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `videos`
--

CREATE TABLE `videos` (
  `id` int NOT NULL,
  `section_id` int DEFAULT NULL,
  `parent_id` int DEFAULT NULL,
  `sort` int DEFAULT NULL,
  `title` varchar(255) DEFAULT NULL,
  `video_url` varchar(255) DEFAULT NULL,
  `duration` int DEFAULT NULL,
  `file` varchar(255) DEFAULT NULL,
  `content` text,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  `level` int DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `videos`
--

INSERT INTO `videos` (`id`, `section_id`, `parent_id`, `sort`, `title`, `video_url`, `duration`, `file`, `content`, `created_at`, `updated_at`, `updated_by`, `level`) VALUES
(41, 12, NULL, 1, 'Pengantar Pemrograman', '', 0, NULL, '<p><strong style=\"margin: 0px; padding: 0px; color: rgb(0, 0, 0); font-family: &quot;Open Sans&quot;, Arial, sans-serif; text-align: justify;\">Lorem Ipsum</strong><span style=\"color: rgb(0, 0, 0); font-family: &quot;Open Sans&quot;, Arial, sans-serif; text-align: justify;\">&nbsp;is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\'s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum</span></p>', NULL, NULL, NULL, 0),
(42, 12, NULL, 2, 'Persiapan Tools', '', 0, NULL, '<p><strong style=\"margin: 0px; padding: 0px; color: rgb(0, 0, 0); font-family: &quot;Open Sans&quot;, Arial, sans-serif; text-align: justify;\">Lorem Ipsum</strong><span style=\"color: rgb(0, 0, 0); font-family: &quot;Open Sans&quot;, Arial, sans-serif; text-align: justify;\">&nbsp;is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\'s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum</span></p>', NULL, NULL, NULL, 0),
(43, 13, NULL, 1, 'Jenis-jenis Framework', '', 0, NULL, '<p><strong style=\"margin: 0px; padding: 0px; color: rgb(0, 0, 0); font-family: &quot;Open Sans&quot;, Arial, sans-serif; text-align: justify;\">Lorem Ipsum</strong><span style=\"color: rgb(0, 0, 0); font-family: &quot;Open Sans&quot;, Arial, sans-serif; text-align: justify;\">&nbsp;is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\'s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum</span></p>', NULL, NULL, NULL, 0),
(44, 13, NULL, 2, 'Framework Codeigniter', '', 0, NULL, '<p><strong style=\"margin: 0px; padding: 0px; color: rgb(0, 0, 0); font-family: &quot;Open Sans&quot;, Arial, sans-serif; text-align: justify;\">Lorem Ipsum</strong><span style=\"color: rgb(0, 0, 0); font-family: &quot;Open Sans&quot;, Arial, sans-serif; text-align: justify;\">&nbsp;is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\'s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum</span></p>', NULL, NULL, NULL, 0),
(45, 14, NULL, 5, 'Tes materi', '', 0, NULL, '<p><img src=\"http://localhost/kelasonline/upload/materi_img/img_materi_251205-3fca55920c.png\" data-materi-id=\"107\" class=\"materi-gambar\" style=\"cursor: pointer; max-width: 100%; width: 25%;\"><br></p>', NULL, NULL, NULL, 0),
(46, 15, NULL, 7, 'Templating Frontend (View) #1', '', 0, NULL, '<p><img src=\"http://localhost/kelasonline/upload/materi_img/img_materi_251212-60a7b1d28e.png\" data-materi-id=\"113\" class=\"materi-gambar\" style=\"cursor: pointer; max-width: 100%; width: 25%;\"><br></p>', NULL, NULL, NULL, 0),
(47, 15, NULL, 8, 'Templating Frontend (View) #2', '', 0, NULL, '', NULL, NULL, NULL, 0),
(48, 15, 46, 7, 'Templating Frontend (View) #1.1', '', 0, NULL, '<p>Lorem Ipsum has been the industry\'s standard dummy</p>', NULL, NULL, NULL, 0),
(49, 15, 48, 1, 'Templating Frontend (View) #1.1.1', '', 0, NULL, '<p>halo</p>', NULL, NULL, NULL, 0),
(50, 16, NULL, 1, 'Pengenalan Controller', '', 0, NULL, '', NULL, NULL, NULL, 0),
(51, 16, 50, 1, 'Pengenalan controller part 1', '', 0, NULL, '<p>sdfdsfds</p>', NULL, NULL, NULL, 0),
(53, 19, 56, 1, 'Materi section #1.1', '', 0, NULL, '<p>coba</p>', NULL, NULL, NULL, 0),
(54, 19, 53, 1, 'Lesson 1.1', '', 0, NULL, '<p>ini lesson</p>', NULL, NULL, NULL, 0),
(57, 20, NULL, 1, 'Materi Section 1 Bab 1', '', 0, NULL, '', NULL, NULL, NULL, 0),
(58, 20, 57, 1, 'Materi Section 1 Isi #1', '', 0, NULL, '<p><span style=\"font-size: 14px;\">Materi Section 1 Isi #1Materi Section 1 Isi #1Materi Section 1 Isi #1Materi Section 1 Isi #1</span></p>', NULL, NULL, NULL, 0),
(59, 20, 57, 2, 'Materi Section 1 Isi #2', '', 0, NULL, '<p><span style=\"font-size: 14px;\">Materi Section 1 Isi #1Materi Section 1 Isi #1Materi Section 1 Isi #1Materi Section 1 Isi #1</span></p>', NULL, NULL, NULL, 0),
(60, 21, NULL, 2, 'Sub Section 2', '', 0, NULL, '', NULL, NULL, NULL, 0),
(61, 21, 60, 1, 'Isi sub section 2 #1', '', 0, NULL, '<p><span style=\"font-size: 14px;\">Isi sub section 2 #1Isi sub section 2 #1Isi sub section 2 #1Isi sub section 2 #1Isi sub section 2 #1</span></p>', NULL, NULL, NULL, 0),
(62, 21, 60, 2, 'Isi sub section 2 #2', '', 0, NULL, '<p>safhksfsd</p>', NULL, NULL, NULL, 0),
(63, 22, NULL, 1, 'Pendahuluan', '', 0, NULL, '', NULL, NULL, NULL, 0),
(64, 22, 63, 1, 'Pengenalan html', '', 0, NULL, '<p><strong style=\"margin: 0px; padding: 0px; color: rgb(0, 0, 0); font-family: &quot;Open Sans&quot;, Arial, sans-serif; text-align: justify;\">Lorem Ipsum</strong><span style=\"color: rgb(0, 0, 0); font-family: &quot;Open Sans&quot;, Arial, sans-serif; text-align: justify;\">&nbsp;is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\'s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.</span><strong style=\"margin: 0px; padding: 0px; color: rgb(0, 0, 0); font-family: &quot;Open Sans&quot;, Arial, sans-serif; text-align: justify;\">Lorem Ipsum</strong><span style=\"font-weight: initial; color: rgb(0, 0, 0); font-family: &quot;Open Sans&quot;, Arial, sans-serif; text-align: justify;\">&nbsp;is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\'s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.</span></p>', NULL, NULL, NULL, 0),
(65, 22, 63, 2, 'Pengenalan Css', '', 0, NULL, '<p><strong style=\"margin: 0px; padding: 0px; color: rgb(0, 0, 0); font-family: &quot;Open Sans&quot;, Arial, sans-serif; text-align: justify;\">Lorem Ipsum</strong><span style=\"color: rgb(0, 0, 0); font-family: &quot;Open Sans&quot;, Arial, sans-serif; text-align: justify;\">&nbsp;is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\'s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.</span><strong style=\"margin: 0px; padding: 0px; color: rgb(0, 0, 0); font-family: &quot;Open Sans&quot;, Arial, sans-serif; text-align: justify;\">Lorem Ipsum</strong><span style=\"font-weight: initial; color: rgb(0, 0, 0); font-family: &quot;Open Sans&quot;, Arial, sans-serif; text-align: justify;\">&nbsp;is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\'s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.</span></p>', NULL, NULL, NULL, 0),
(66, 22, NULL, 2, 'Javascript', '', 0, NULL, '', NULL, NULL, NULL, 0),
(67, 22, 66, 1, 'Pengenalan Javascript #1', '', 0, NULL, '<p><strong style=\"margin: 0px; padding: 0px; color: rgb(0, 0, 0); font-family: &quot;Open Sans&quot;, Arial, sans-serif; text-align: justify;\">Lorem Ipsum</strong><span style=\"color: rgb(0, 0, 0); font-family: &quot;Open Sans&quot;, Arial, sans-serif; text-align: justify;\">&nbsp;is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\'s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.</span><strong style=\"margin: 0px; padding: 0px; color: rgb(0, 0, 0); font-family: &quot;Open Sans&quot;, Arial, sans-serif; text-align: justify;\">Lorem Ipsum</strong><span style=\"font-weight: initial; color: rgb(0, 0, 0); font-family: &quot;Open Sans&quot;, Arial, sans-serif; text-align: justify;\">&nbsp;is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\'s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.</span></p>', NULL, NULL, NULL, 0),
(68, 22, NULL, 2, 'Pengenalan Javascript #2', '', 0, NULL, '<p><strong style=\"margin: 0px; padding: 0px; color: rgb(0, 0, 0); font-family: &quot;Open Sans&quot;, Arial, sans-serif; text-align: justify;\">Lorem Ipsum</strong><span style=\"color: rgb(0, 0, 0); font-family: &quot;Open Sans&quot;, Arial, sans-serif; text-align: justify;\">&nbsp;is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\'s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.</span><strong style=\"margin: 0px; padding: 0px; color: rgb(0, 0, 0); font-family: &quot;Open Sans&quot;, Arial, sans-serif; text-align: justify;\">Lorem Ipsum</strong><span style=\"font-weight: initial; color: rgb(0, 0, 0); font-family: &quot;Open Sans&quot;, Arial, sans-serif; text-align: justify;\">&nbsp;is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\'s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.</span><strong style=\"margin: 0px; padding: 0px; color: rgb(0, 0, 0); font-family: &quot;Open Sans&quot;, Arial, sans-serif; text-align: justify;\">Lorem Ipsum</strong><span style=\"font-weight: initial; color: rgb(0, 0, 0); font-family: &quot;Open Sans&quot;, Arial, sans-serif; text-align: justify;\">&nbsp;is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\'s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.</span><strong style=\"margin: 0px; padding: 0px; color: rgb(0, 0, 0); font-family: &quot;Open Sans&quot;, Arial, sans-serif; text-align: justify;\">Lorem Ipsum</strong><span style=\"font-weight: initial; color: rgb(0, 0, 0); font-family: &quot;Open Sans&quot;, Arial, sans-serif; text-align: justify;\">&nbsp;is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\'s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.</span></p>', NULL, NULL, NULL, 0),
(69, 23, NULL, 1, 'PHP', '', 0, NULL, '', NULL, NULL, NULL, 0),
(70, 23, 69, 1, 'PHP Dasar', '', 0, NULL, '<p><br></p>', NULL, NULL, NULL, 0),
(71, 23, 70, 1, 'Materi PHP Dasar #1', '', 0, NULL, '<p><strong style=\"margin: 0px; padding: 0px; color: rgb(0, 0, 0); font-family: &quot;Open Sans&quot;, Arial, sans-serif; text-align: justify;\">Lorem Ipsum</strong><span style=\"color: rgb(0, 0, 0); font-family: &quot;Open Sans&quot;, Arial, sans-serif; text-align: justify;\">&nbsp;is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\'s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.</span><strong style=\"margin: 0px; padding: 0px; color: rgb(0, 0, 0); font-family: &quot;Open Sans&quot;, Arial, sans-serif; text-align: justify;\">Lorem Ipsum</strong><span style=\"font-weight: initial; color: rgb(0, 0, 0); font-family: &quot;Open Sans&quot;, Arial, sans-serif; text-align: justify;\">&nbsp;is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\'s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.</span></p>', NULL, NULL, NULL, 0),
(72, 23, 70, 2, 'Materi PHP Dasar #2', 'https://www.youtube.com/watch?v=KJTMSQMmGJI', 0, NULL, '<p><strong style=\"margin: 0px; padding: 0px; color: rgb(0, 0, 0); font-family: &quot;Open Sans&quot;, Arial, sans-serif; text-align: justify;\">Lorem Ipsum</strong><span style=\"color: rgb(0, 0, 0); font-family: &quot;Open Sans&quot;, Arial, sans-serif; text-align: justify;\">&nbsp;is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\'s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.</span><strong style=\"margin: 0px; padding: 0px; color: rgb(0, 0, 0); font-family: &quot;Open Sans&quot;, Arial, sans-serif; text-align: justify;\">Lorem Ipsum</strong><span style=\"font-weight: initial; color: rgb(0, 0, 0); font-family: &quot;Open Sans&quot;, Arial, sans-serif; text-align: justify;\">&nbsp;is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\'s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.</span><strong style=\"margin: 0px; padding: 0px; color: rgb(0, 0, 0); font-family: &quot;Open Sans&quot;, Arial, sans-serif; text-align: justify;\">Lorem Ipsum</strong><span style=\"font-weight: initial; color: rgb(0, 0, 0); font-family: &quot;Open Sans&quot;, Arial, sans-serif; text-align: justify;\">&nbsp;is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\'s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.</span></p>', NULL, NULL, NULL, 0);

-- --------------------------------------------------------

--
-- Table structure for table `video_files`
--

CREATE TABLE `video_files` (
  `id` int NOT NULL,
  `video_id` int DEFAULT NULL,
  `title` varchar(255) DEFAULT NULL,
  `attachment` varchar(255) DEFAULT NULL,
  `file_size` double DEFAULT NULL,
  `file_type` varchar(50) DEFAULT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `video_files`
--

INSERT INTO `video_files` (`id`, `video_id`, `title`, `attachment`, `file_size`, `file_type`, `description`, `created_at`, `updated_at`, `updated_by`) VALUES
(106, 45, 'Materi pop up', 'img_materi_251205-741384dc94.png', NULL, NULL, 'haloo', '2025-12-04 23:15:14', NULL, NULL),
(107, 45, 'Materi pop up', 'img_materi_251205-3fca55920c.png', NULL, NULL, 'haloo 123', NULL, NULL, NULL),
(108, 46, 'materi 123', 'img_materi_251212-0df956603d.png', NULL, NULL, '123', '2025-12-12 04:02:09', NULL, NULL),
(109, 46, 'materi 1234', 'img_materi_251212-4b1190227e.png', NULL, NULL, '1234', NULL, NULL, NULL),
(110, 46, 'materi 12345', 'img_materi_251212-312835e606.png', NULL, NULL, '1234', NULL, NULL, NULL),
(111, 46, 'dsfds', 'img_materi_251212-62085cbee7.png', NULL, NULL, 'dsfdsf', NULL, NULL, NULL),
(112, 46, 'sdfsd', 'img_materi_251212-f66812c97e.png', NULL, NULL, 'dsfds', NULL, NULL, NULL),
(113, 46, 'sdfsd', 'img_materi_251212-60a7b1d28e.png', NULL, NULL, '<p><b>APD/PPE</b></p><p>dshfkdghfdkjd</p><p><b>Administrasi</b></p><p>dsfdshfiods</p>', NULL, NULL, NULL),
(114, 43, 'file_download_260408-9868bbd565.pdf', 'file_download_260408-9868bbd565.pdf', NULL, 'download', NULL, '2026-04-08 04:16:23', NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `classes`
--
ALTER TABLE `classes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cms_components`
--
ALTER TABLE `cms_components`
  ADD PRIMARY KEY (`id`),
  ADD KEY `section_id` (`section_id`);

--
-- Indexes for table `cms_menu`
--
ALTER TABLE `cms_menu`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cms_pages`
--
ALTER TABLE `cms_pages`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indexes for table `cms_section`
--
ALTER TABLE `cms_section`
  ADD PRIMARY KEY (`id`),
  ADD KEY `page_id` (`page_id`);

--
-- Indexes for table `detail_transaction`
--
ALTER TABLE `detail_transaction`
  ADD PRIMARY KEY (`id`) USING BTREE;

--
-- Indexes for table `discount`
--
ALTER TABLE `discount`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `enrollments`
--
ALTER TABLE `enrollments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `footer`
--
ALTER TABLE `footer`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `mentor_availabilities`
--
ALTER TABLE `mentor_availabilities`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `progress`
--
ALTER TABLE `progress`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `question_answer`
--
ALTER TABLE `question_answer`
  ADD PRIMARY KEY (`id`) USING BTREE;

--
-- Indexes for table `quiz`
--
ALTER TABLE `quiz`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `quiz_question`
--
ALTER TABLE `quiz_question`
  ADD PRIMARY KEY (`id`) USING BTREE;

--
-- Indexes for table `role`
--
ALTER TABLE `role`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sections`
--
ALTER TABLE `sections`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `setting`
--
ALTER TABLE `setting`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `setting_footer`
--
ALTER TABLE `setting_footer`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tes`
--
ALTER TABLE `tes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`id`) USING BTREE;

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user_answer`
--
ALTER TABLE `user_answer`
  ADD PRIMARY KEY (`id`) USING BTREE;

--
-- Indexes for table `user_quiz`
--
ALTER TABLE `user_quiz`
  ADD PRIMARY KEY (`id`) USING BTREE;

--
-- Indexes for table `videos`
--
ALTER TABLE `videos`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `video_files`
--
ALTER TABLE `video_files`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `classes`
--
ALTER TABLE `classes`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `cms_components`
--
ALTER TABLE `cms_components`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `cms_menu`
--
ALTER TABLE `cms_menu`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `cms_pages`
--
ALTER TABLE `cms_pages`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `cms_section`
--
ALTER TABLE `cms_section`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `detail_transaction`
--
ALTER TABLE `detail_transaction`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT for table `discount`
--
ALTER TABLE `discount`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `enrollments`
--
ALTER TABLE `enrollments`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `footer`
--
ALTER TABLE `footer`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `mentor_availabilities`
--
ALTER TABLE `mentor_availabilities`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `progress`
--
ALTER TABLE `progress`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `question_answer`
--
ALTER TABLE `question_answer`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=114;

--
-- AUTO_INCREMENT for table `quiz`
--
ALTER TABLE `quiz`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `quiz_question`
--
ALTER TABLE `quiz_question`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT for table `role`
--
ALTER TABLE `role`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `sections`
--
ALTER TABLE `sections`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `setting`
--
ALTER TABLE `setting`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `setting_footer`
--
ALTER TABLE `setting_footer`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `tes`
--
ALTER TABLE `tes`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `transactions`
--
ALTER TABLE `transactions`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `user_answer`
--
ALTER TABLE `user_answer`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=80;

--
-- AUTO_INCREMENT for table `user_quiz`
--
ALTER TABLE `user_quiz`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `videos`
--
ALTER TABLE `videos`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=73;

--
-- AUTO_INCREMENT for table `video_files`
--
ALTER TABLE `video_files`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=115;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
