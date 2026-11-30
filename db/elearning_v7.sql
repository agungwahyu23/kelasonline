-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: mysql84:3306
-- Generation Time: Nov 30, 2026 at 04:01 AM
-- Server version: 8.4.13
-- PHP Version: 8.3.37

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
-- Table structure for table `approval_requests`
--

CREATE TABLE `approval_requests` (
  `id` int NOT NULL,
  `module` varchar(100) NOT NULL,
  `record_id` int DEFAULT NULL,
  `action` enum('create','update','delete') NOT NULL,
  `old_data` longtext,
  `new_data` longtext,
  `status` enum('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  `requested_by` int NOT NULL,
  `requested_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `approved_by` int DEFAULT NULL,
  `approved_at` datetime DEFAULT NULL,
  `reject_reason` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `approval_requests`
--

INSERT INTO `approval_requests` (`id`, `module`, `record_id`, `action`, `old_data`, `new_data`, `status`, `requested_by`, `requested_at`, `approved_by`, `approved_at`, `reject_reason`) VALUES
(1, 'categories', NULL, 'create', NULL, '{\"name\":\"Kategori 1\",\"description\":\"\"}', 'approved', 9, '2026-08-03 14:34:52', 1, '2026-08-03 15:05:11', NULL),
(2, 'categories', 13, 'update', '{\"id\":\"13\",\"name\":\"Kategori 1\",\"description\":\"\"}', '{\"name\":\"Kategori 1 update\",\"description\":\"\"}', 'approved', 9, '2026-08-03 15:09:18', 1, '2026-08-03 15:09:36', NULL),
(3, 'categories', 13, 'delete', '{\"id\":\"13\",\"name\":\"Kategori 1 update\",\"description\":\"\"}', NULL, 'approved', 9, '2026-08-03 15:15:04', 1, '2026-08-03 15:23:05', ''),
(5, 'categories', NULL, 'create', NULL, '{\"name\":\"Kategori 1\",\"description\":\"\"}', 'approved', 9, '2026-08-03 17:07:00', 1, '2026-08-03 17:08:16', NULL),
(6, 'categories', 14, 'update', '{\"id\":\"14\",\"name\":\"Kategori 1\",\"description\":\"\"}', '{\"name\":\"Kategori 1 update\",\"description\":\"\"}', 'rejected', 9, '2026-08-03 17:08:33', 1, '2026-08-03 17:08:51', ''),
(7, 'categories', NULL, 'create', NULL, '{\"name\":\"Tes log kategori\",\"description\":\"\"}', 'approved', 1, '2026-08-03 17:51:25', 1, '2026-08-03 17:51:34', NULL),
(8, 'categories', 15, 'update', '{\"id\":\"15\",\"name\":\"Tes log kategori\",\"description\":\"\"}', '{\"name\":\"Tes log kategori edit\",\"description\":\"\"}', 'approved', 1, '2026-08-03 17:52:10', 1, '2026-08-03 17:52:19', NULL);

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
(1, 'Pemrograman Web', 'Pemrograman Web'),
(2, 'Pemrograman JavaScript', 'Pemrograman JavaScript'),
(3, 'Flutter', 'Flutter'),
(4, 'Desktop', NULL),
(5, 'Microsoft ', NULL),
(6, 'Dev Ops', NULL),
(9, 'Keamanan Jaringan', ''),
(14, 'Kategori 1', ''),
(15, 'Tes log kategori edit', '');

-- --------------------------------------------------------

--
-- Table structure for table `certificates`
--

CREATE TABLE `certificates` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `class_id` int NOT NULL,
  `certificate_code` varchar(50) NOT NULL,
  `score` double DEFAULT NULL,
  `template_path` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `chatbot_archives`
--

CREATE TABLE `chatbot_archives` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `chat_content` longtext NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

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
(9, 1, 'sfdsfs', '<p>sdfdsfds</p>', 50000, 100000, 'imgclasses_260126-62edc6bbd4.png', NULL, NULL, NULL, NULL);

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
(18, 18, '{\"title\":\"Profil Foreneco\",\"description\":\"Kamu dapat menciptakan personal brand-mu, mendapatkan extra income, memberikan dampak positif, dan juga kesempatan untuk lebih berkembang!\\r\\nLorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\'s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.\\r\\nLorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\'s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.\\r\\nLorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\'s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.\",\"button_text\":\"List Kelas\",\"button_link\":\"\\/course\",\"image\":\"assets\\/frontend\\/img\\/gallery\\/about3.png\"}', 0),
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
(3, 'DISC002', 'nominal', 500, 'Diskon Nominal', '2026-01-26', '2026-02-26', 'active');

-- --------------------------------------------------------

--
-- Table structure for table `discounts`
--

CREATE TABLE `discounts` (
  `id` int NOT NULL,
  `code` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` enum('percentage','nominal') COLLATE utf8mb4_unicode_ci DEFAULT 'nominal' COMMENT 'Tipe diskon: percentage (%) atau nominal (Rp)',
  `value` decimal(10,2) NOT NULL COMMENT 'Nilai diskon (persentase atau nominal)',
  `max_discount` decimal(10,2) DEFAULT NULL COMMENT 'Diskon maksimal (hanya untuk type percentage)',
  `minimum_purchase` decimal(12,2) DEFAULT NULL COMMENT 'Pembelian minimum untuk berlaku',
  `start_date` date NOT NULL COMMENT 'Tanggal mulai berlaku',
  `end_date` date NOT NULL COMMENT 'Tanggal akhir berlaku',
  `status` enum('active','inactive') COLLATE utf8mb4_unicode_ci DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `discounts`
--

INSERT INTO `discounts` (`id`, `code`, `type`, `value`, `max_discount`, `minimum_purchase`, `start_date`, `end_date`, `status`, `created_at`, `updated_at`) VALUES
(1, 'DISC50K', 'nominal', 50000.00, NULL, 100000.00, '2026-01-26', '2026-02-28', 'active', '2026-11-30 03:30:39', '2026-11-30 03:30:39'),
(2, 'PROMO10', 'percentage', 10.00, 100000.00, 200000.00, '2026-01-26', '2026-02-28', 'active', '2026-11-30 03:30:39', '2026-11-30 03:30:39'),
(3, 'MEMBER5', 'percentage', 5.00, NULL, NULL, '2026-01-26', '2026-12-31', 'active', '2026-11-30 03:30:39', '2026-11-30 03:30:39'),
(4, 'NEWYEAR100K', 'nominal', 100000.00, NULL, 300000.00, '2026-01-01', '2026-01-31', 'active', '2026-11-30 03:30:39', '2026-11-30 03:30:39');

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
-- Table structure for table `log_history`
--

CREATE TABLE `log_history` (
  `id` int NOT NULL,
  `user_id` int DEFAULT NULL,
  `module` varchar(100) DEFAULT NULL,
  `action` varchar(100) DEFAULT NULL,
  `description` text,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  `reference_id` int DEFAULT NULL,
  `old_data` text,
  `new_data` text,
  `ip_address` varchar(100) DEFAULT NULL,
  `user_agent` varchar(150) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `log_history`
--

INSERT INTO `log_history` (`id`, `user_id`, `module`, `action`, `description`, `created_at`, `updated_at`, `reference_id`, `old_data`, `new_data`, `ip_address`, `user_agent`) VALUES
(30, 9, 'categories', 'create', 'Admin@demo.com(9) membuat categories', '2026-08-03 14:29:27', '0000-00-00 00:00:00', 12, NULL, '{\"name\":\"Kategori 1\",\"description\":\"\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0'),
(31, 1, NULL, 'create', 'Superadmin@demo.com(1) membuat ', '2026-08-03 17:08:16', '0000-00-00 00:00:00', 14, NULL, '{\"name\":\"Kategori 1\",\"description\":\"\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0'),
(32, 1, NULL, 'create', 'Superadmin@demo.com(1) membuat ', '2026-08-03 17:51:34', '0000-00-00 00:00:00', 15, NULL, '{\"name\":\"Tes log kategori\",\"description\":\"\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0'),
(33, 1, NULL, 'update', 'Superadmin@demo.com(1) mengubah ', '2026-08-03 17:52:19', '0000-00-00 00:00:00', 15, '{\"id\":\"15\",\"name\":\"Tes log kategori\",\"description\":\"\"}', '{\"name\":\"Tes log kategori edit\",\"description\":\"\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0'),
(34, 1, 'roles', 'update', 'Superadmin@demo.com(1) mengubah roles', '2026-08-03 18:12:21', '0000-00-00 00:00:00', 14, '{\"id\":\"14\",\"name\":\"HRD\",\"description\":\"\",\"is_active\":\"1\",\"created_at\":\"2026-07-13 11:26:58\"}', '{\"name\":\"HRD\",\"description\":\"\",\"is_active\":\"1\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0'),
(35, 1, 'roles', 'update', 'Superadmin@demo.com(1) mengubah roles', '2026-11-30 10:38:01', '0000-00-00 00:00:00', 11, '{\"id\":\"11\",\"name\":\"ADMINISTRATOR\",\"description\":\"\",\"is_active\":\"1\",\"created_at\":\"2026-07-12 15:02:13\"}', '{\"name\":\"ADMINISTRATOR\",\"description\":\"\",\"is_active\":\"1\"}', '172.18.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36'),
(36, 1, 'roles', 'update', 'Superadmin@demo.com(1) mengubah roles', '2026-11-30 10:38:13', '0000-00-00 00:00:00', 7, '{\"id\":\"7\",\"name\":\"MASTER\",\"description\":\"Role Master \\/ Superadmin\",\"is_active\":\"1\",\"created_at\":\"2026-07-08 03:36:01\"}', '{\"name\":\"MASTER\",\"description\":\"Role Master \\/ Superadmin\",\"is_active\":\"1\"}', '172.18.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36');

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
-- Table structure for table `permissions`
--

CREATE TABLE `permissions` (
  `id` int NOT NULL,
  `key` varchar(255) DEFAULT NULL COMMENT 'ex:users.create',
  `name` varchar(255) DEFAULT NULL,
  `module` varchar(255) DEFAULT NULL,
  `description` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `permissions`
--

INSERT INTO `permissions` (`id`, `key`, `name`, `module`, `description`) VALUES
(323, 'create.appoinments', 'Create Appoinments', 'appoinments', 'Buat Janji temu'),
(324, 'read.appoinments', 'Read Appoinments', 'appoinments', 'Lihat Janji temu'),
(325, 'update.appoinments', 'Update Appoinments', 'appoinments', 'Update Janji temu'),
(326, 'delete.appoinments', 'Delete Appoinments', 'appoinments', 'Hapus Janji temu'),
(327, 'create.cart', 'Create Cart', 'cart', 'Buat Keranjang Belanja'),
(328, 'read.cart', 'Read Cart', 'cart', 'Lihat Keranjang Belanja'),
(329, 'update.cart', 'Update Cart', 'cart', 'Update Keranjang Belanja'),
(330, 'delete.cart', 'Delete Cart', 'cart', 'Hapus Keranjang Belanja'),
(331, 'create.categories', 'Create Categories', 'categories', 'Buat Kategori'),
(332, 'read.categories', 'Read Categories', 'categories', 'Lihat Kategori'),
(333, 'update.categories', 'Update Categories', 'categories', 'Update Kategori'),
(334, 'delete.categories', 'Delete Categories', 'categories', 'Hapus Kategori'),
(335, 'create.classes', 'Create Classes', 'classes', 'Buat Kelas'),
(336, 'read.classes', 'Read Classes', 'classes', 'Lihat Kelas'),
(337, 'update.classes', 'Update Classes', 'classes', 'Update Kelas'),
(338, 'delete.classes', 'Delete Classes', 'classes', 'Hapus Kelas'),
(339, 'create.detail_transaction', 'Create Detail Transaction', 'detail_transaction', 'Buat Detail Transaksi'),
(340, 'read.detail_transaction', 'Read Detail Transaction', 'detail_transaction', 'Lihat Detail Transaksi'),
(341, 'update.detail_transaction', 'Update Detail Transaction', 'detail_transaction', 'Update Detail Transaksi'),
(342, 'delete.detail_transaction', 'Delete Detail Transaction', 'detail_transaction', 'Hapus Detail Transaksi'),
(343, 'create.discount', 'Create Discount', 'discount', 'Buat Diskon'),
(344, 'read.discount', 'Read Discount', 'discount', 'Lihat Diskon'),
(345, 'update.discount', 'Update Discount', 'discount', 'Update Diskon'),
(346, 'delete.discount', 'Delete Discount', 'discount', 'Hapus Diskon'),
(347, 'create.enrollments', 'Create Enrollments', 'enrollments', 'Buat Pendaftaran kelas'),
(348, 'read.enrollments', 'Read Enrollments', 'enrollments', 'Lihat Pendaftaran kelas'),
(349, 'update.enrollments', 'Update Enrollments', 'enrollments', 'Update Pendaftaran kelas'),
(350, 'delete.enrollments', 'Delete Enrollments', 'enrollments', 'Hapus Pendaftaran kelas'),
(351, 'create.footer', 'Create Footer', 'footer', 'Buat Footer'),
(352, 'read.footer', 'Read Footer', 'footer', 'Lihat Footer'),
(353, 'update.footer', 'Update Footer', 'footer', 'Update Footer'),
(354, 'delete.footer', 'Delete Footer', 'footer', 'Hapus Footer'),
(355, 'create.mentor_availabilities', 'Create Mentor Availabilities', 'mentor_availabilities', 'Buat Ketersediaan Mentor'),
(356, 'read.mentor_availabilities', 'Read Mentor Availabilities', 'mentor_availabilities', 'Lihat Ketersediaan Mentor'),
(357, 'update.mentor_availabilities', 'Update Mentor Availabilities', 'mentor_availabilities', 'Update Ketersediaan Mentor'),
(358, 'delete.mentor_availabilities', 'Delete Mentor Availabilities', 'mentor_availabilities', 'Hapus Ketersediaan Mentor'),
(359, 'create.permissions', 'Create Permissions', 'permissions', 'Buat Izin Akses'),
(360, 'read.permissions', 'Read Permissions', 'permissions', 'Lihat Izin Akses'),
(361, 'update.permissions', 'Update Permissions', 'permissions', 'Update Izin Akses'),
(362, 'delete.permissions', 'Delete Permissions', 'permissions', 'Hapus Izin Akses'),
(363, 'create.progress', 'Create Progress', 'progress', 'Buat Progres'),
(364, 'read.progress', 'Read Progress', 'progress', 'Lihat Progres'),
(365, 'update.progress', 'Update Progress', 'progress', 'Update Progres'),
(366, 'delete.progress', 'Delete Progress', 'progress', 'Hapus Progres'),
(367, 'create.question_answer', 'Create Question Answer', 'question_answer', 'Buat Jawaban pertanyaan'),
(368, 'read.question_answer', 'Read Question Answer', 'question_answer', 'Lihat Jawaban pertanyaan'),
(369, 'update.question_answer', 'Update Question Answer', 'question_answer', 'Update Jawaban pertanyaan'),
(370, 'delete.question_answer', 'Delete Question Answer', 'question_answer', 'Hapus Jawaban pertanyaan'),
(371, 'create.quiz', 'Create Quiz', 'quiz', 'Buat Kuis'),
(372, 'read.quiz', 'Read Quiz', 'quiz', 'Lihat Kuis'),
(373, 'update.quiz', 'Update Quiz', 'quiz', 'Update Kuis'),
(374, 'delete.quiz', 'Delete Quiz', 'quiz', 'Hapus Kuis'),
(375, 'create.quiz_question', 'Create Quiz Question', 'quiz_question', 'Buat Pertanyaan Kuis'),
(376, 'read.quiz_question', 'Read Quiz Question', 'quiz_question', 'Lihat Pertanyaan Kuis'),
(377, 'update.quiz_question', 'Update Quiz Question', 'quiz_question', 'Update Pertanyaan Kuis'),
(378, 'delete.quiz_question', 'Delete Quiz Question', 'quiz_question', 'Hapus Pertanyaan Kuis'),
(379, 'create.roles', 'Create Roles', 'roles', 'Buat Role'),
(380, 'read.roles', 'Read Roles', 'roles', 'Lihat Role'),
(381, 'update.roles', 'Update Roles', 'roles', 'Update Role'),
(382, 'delete.roles', 'Delete Roles', 'roles', 'Hapus Role'),
(383, 'create.role_permissions', 'Create Role Permissions', 'role_permissions', 'Buat Izin Role'),
(384, 'read.role_permissions', 'Read Role Permissions', 'role_permissions', 'Lihat Izin Role'),
(385, 'update.role_permissions', 'Update Role Permissions', 'role_permissions', 'Update Izin Role'),
(386, 'delete.role_permissions', 'Delete Role Permissions', 'role_permissions', 'Hapus Izin Role'),
(387, 'create.sections', 'Create Sections', 'sections', 'Buat Bagian CMS'),
(388, 'read.sections', 'Read Sections', 'sections', 'Lihat Bagian CMS'),
(389, 'update.sections', 'Update Sections', 'sections', 'Update Bagian CMS'),
(390, 'delete.sections', 'Delete Sections', 'sections', 'Hapus Bagian CMS'),
(391, 'create.setting', 'Create Setting', 'setting', 'Buat Pengaturan'),
(392, 'read.setting', 'Read Setting', 'setting', 'Lihat Pengaturan'),
(393, 'update.setting', 'Update Setting', 'setting', 'Update Pengaturan'),
(394, 'delete.setting', 'Delete Setting', 'setting', 'Hapus Pengaturan'),
(395, 'create.setting_footer', 'Create Setting Footer', 'setting_footer', 'Buat Pengaturan Footer'),
(396, 'read.setting_footer', 'Read Setting Footer', 'setting_footer', 'Lihat Pengaturan Footer'),
(397, 'update.setting_footer', 'Update Setting Footer', 'setting_footer', 'Update Pengaturan Footer'),
(398, 'delete.setting_footer', 'Delete Setting Footer', 'setting_footer', 'Hapus Pengaturan Footer'),
(399, 'create.setting_slider', 'Create Setting Slider', 'setting_slider', 'Buat Pengaturan Slider'),
(400, 'read.setting_slider', 'Read Setting Slider', 'setting_slider', 'Lihat Pengaturan Slider'),
(401, 'update.setting_slider', 'Update Setting Slider', 'setting_slider', 'Update Pengaturan Slider'),
(402, 'delete.setting_slider', 'Delete Setting Slider', 'setting_slider', 'Hapus Pengaturan Slider'),
(403, 'create.transactions', 'Create Transactions', 'transactions', 'Buat Transaksi'),
(404, 'read.transactions', 'Read Transactions', 'transactions', 'Lihat Transaksi'),
(405, 'update.transactions', 'Update Transactions', 'transactions', 'Update Transaksi'),
(406, 'delete.transactions', 'Delete Transactions', 'transactions', 'Hapus Transaksi'),
(407, 'create.users', 'Create Users', 'users', 'Buat Pengguna'),
(408, 'read.users', 'Read Users', 'users', 'Lihat Pengguna'),
(409, 'update.users', 'Update Users', 'users', 'Update Pengguna'),
(410, 'delete.users', 'Delete Users', 'users', 'Hapus Pengguna'),
(411, 'create.user_answer', 'Create User Answer', 'user_answer', 'Buat Jawaban quis siswa'),
(412, 'read.user_answer', 'Read User Answer', 'user_answer', 'Lihat Jawaban quis siswa'),
(413, 'update.user_answer', 'Update User Answer', 'user_answer', 'Update Jawaban quis siswa'),
(414, 'delete.user_answer', 'Delete User Answer', 'user_answer', 'Hapus Jawaban quis siswa'),
(415, 'create.user_quiz', 'Create User Quiz', 'user_quiz', 'Buat Kuis siswa'),
(416, 'read.user_quiz', 'Read User Quiz', 'user_quiz', 'Lihat Kuis siswa'),
(417, 'update.user_quiz', 'Update User Quiz', 'user_quiz', 'Update Kuis siswa'),
(418, 'delete.user_quiz', 'Delete User Quiz', 'user_quiz', 'Hapus Kuis siswa'),
(419, 'create.user_roles', 'Create User Roles', 'user_roles', 'Buat Role Pengguna'),
(420, 'read.user_roles', 'Read User Roles', 'user_roles', 'Lihat Role Pengguna'),
(421, 'update.user_roles', 'Update User Roles', 'user_roles', 'Update Role Pengguna'),
(422, 'delete.user_roles', 'Delete User Roles', 'user_roles', 'Hapus Role Pengguna'),
(423, 'create.videos', 'Create Videos', 'videos', 'Buat Video'),
(424, 'read.videos', 'Read Videos', 'videos', 'Lihat Video'),
(425, 'update.videos', 'Update Videos', 'videos', 'Update Video'),
(426, 'delete.videos', 'Delete Videos', 'videos', 'Hapus Video'),
(427, 'create.video_files', 'Create Video Files', 'video_files', 'Buat File Video'),
(428, 'read.video_files', 'Read Video Files', 'video_files', 'Lihat File Video'),
(429, 'update.video_files', 'Update Video Files', 'video_files', 'Update File Video'),
(430, 'delete.video_files', 'Delete Video Files', 'video_files', 'Hapus File Video'),
(431, 'create.student', 'Create Student', 'student', 'Buat Siswa'),
(432, 'read.student', 'Read Student', 'student', 'Lihat Siswa'),
(433, 'update.student', 'Update Student', 'student', 'Update Siswa'),
(434, 'delete.student', 'Delete Student', 'student', 'Hapus Siswa'),
(435, 'create.cms', 'Create Cms', 'cms', 'Buat Content Management System'),
(436, 'read.cms', 'Read Cms', 'cms', 'Lihat Content Management System'),
(437, 'update.cms', 'Update Cms', 'cms', 'Update Content Management System'),
(438, 'delete.cms', 'Delete Cms', 'cms', 'Hapus Content Management System'),
(439, 'create.cms_menu', 'Create Cms Menu', 'cms_menu', 'Buat Menu CMS'),
(440, 'read.cms_menu', 'Read Cms Menu', 'cms_menu', 'Lihat Menu CMS'),
(441, 'update.cms_menu', 'Update Cms Menu', 'cms_menu', 'Update Menu CMS'),
(442, 'delete.cms_menu', 'Delete Cms Menu', 'cms_menu', 'Hapus Menu CMS'),
(443, 'create.cms_pages', 'Create Cms Pages', 'cms_pages', 'Buat Halaman CMS'),
(444, 'read.cms_pages', 'Read Cms Pages', 'cms_pages', 'Lihat Halaman CMS'),
(445, 'update.cms_pages', 'Update Cms Pages', 'cms_pages', 'Update Halaman CMS'),
(446, 'delete.cms_pages', 'Delete Cms Pages', 'cms_pages', 'Hapus Halaman CMS'),
(447, 'create.manajemen_role', 'Create Manajemen Role', 'manajemen_role', 'Buat Manajemen Role'),
(448, 'read.manajemen_role', 'Read Manajemen Role', 'manajemen_role', 'Lihat Manajemen Role'),
(449, 'update.manajemen_role', 'Update Manajemen Role', 'manajemen_role', 'Update Manajemen Role'),
(450, 'delete.manajemen_role', 'Delete Manajemen Role', 'manajemen_role', 'Hapus Manajemen Role'),
(451, 'create.report', 'Create Report', 'report', 'Buat Laporan'),
(452, 'read.report', 'Read Report', 'report', 'Lihat Laporan'),
(453, 'update.report', 'Update Report', 'report', 'Update Laporan'),
(454, 'delete.report', 'Delete Report', 'report', 'Hapus Laporan'),
(455, 'create.profile', 'Create Profile', 'profile', 'Buat Profil'),
(456, 'read.profile', 'Read Profile', 'profile', 'Lihat Profil'),
(457, 'update.profile', 'Update Profile', 'profile', 'Update Profil'),
(458, 'delete.profile', 'Delete Profile', 'profile', 'Hapus Profil'),
(459, 'create.log_history', 'Create Log History', 'log_history', 'Buat Riwayat Tindakan'),
(460, 'read.log_history', 'Read Log History', 'log_history', 'Lihat Riwayat Tindakan'),
(461, 'update.log_history', 'Update Log History', 'log_history', 'Update Riwayat Tindakan'),
(462, 'delete.log_history', 'Delete Log History', 'log_history', 'Hapus Riwayat Tindakan'),
(463, 'create.chatbot_faq', 'Create Chatbot Faq', 'chatbot_faq', 'Buat Chat Bot'),
(464, 'read.chatbot_faq', 'Read Chatbot Faq', 'chatbot_faq', 'Lihat Chat Bot'),
(465, 'update.chatbot_faq', 'Update Chatbot Faq', 'chatbot_faq', 'Update Chat Bot'),
(466, 'delete.chatbot_faq', 'Delete Chatbot Faq', 'chatbot_faq', 'Hapus Chat Bot'),
(467, 'create.contact', 'Create Contact', 'contact', 'Buat Saran & Masukan '),
(468, 'read.contact', 'Read Contact', 'contact', 'Lihat Saran & Masukan '),
(469, 'update.contact', 'Update Contact', 'contact', 'Update Saran & Masukan '),
(470, 'delete.contact', 'Delete Contact', 'contact', 'Hapus Saran & Masukan '),
(471, 'create.certificates', 'Create Certificates', 'certificates', 'Buat Sertifikat '),
(472, 'read.certificates', 'Read Certificates', 'certificates', 'Lihat Sertifikat '),
(473, 'update.certificates', 'Update Certificates', 'certificates', 'Update Sertifikat '),
(474, 'delete.certificates', 'Delete Certificates', 'certificates', 'Hapus Sertifikat ');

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
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` int NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `description` text,
  `is_active` int DEFAULT NULL,
  `created_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `description`, `is_active`, `created_at`) VALUES
(7, 'MASTER', 'Role Master / Superadmin', 1, '2026-07-08 03:36:01'),
(11, 'ADMINISTRATOR', '', 1, '2026-07-12 15:02:13'),
(14, 'HRD', '', 1, '2026-07-13 11:26:58'),
(16, 'STUDENT', '', 1, '2026-07-13 11:35:28'),
(19, 'TEACHER', '', 1, '2026-07-26 21:47:44');

-- --------------------------------------------------------

--
-- Table structure for table `role_permissions`
--

CREATE TABLE `role_permissions` (
  `role_id` int NOT NULL,
  `permission_id` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `role_permissions`
--

INSERT INTO `role_permissions` (`role_id`, `permission_id`) VALUES
(7, 323),
(7, 324),
(7, 325),
(7, 326),
(7, 327),
(7, 328),
(7, 329),
(7, 330),
(7, 331),
(7, 332),
(7, 333),
(7, 334),
(7, 335),
(7, 336),
(7, 337),
(7, 338),
(7, 437),
(7, 435),
(7, 436),
(7, 438),
(7, 439),
(7, 440),
(7, 442),
(7, 441),
(7, 445),
(7, 446),
(7, 444),
(7, 443),
(7, 339),
(7, 340),
(7, 341),
(7, 342),
(7, 346),
(7, 345),
(7, 344),
(7, 343),
(7, 350),
(7, 349),
(7, 348),
(7, 347),
(7, 352),
(7, 353),
(7, 354),
(7, 351),
(7, 450),
(7, 449),
(7, 448),
(7, 447),
(7, 355),
(7, 356),
(7, 357),
(7, 358),
(7, 359),
(7, 360),
(7, 361),
(7, 362),
(7, 458),
(7, 455),
(7, 456),
(7, 457),
(7, 363),
(7, 364),
(7, 365),
(7, 366),
(7, 367),
(7, 368),
(7, 369),
(7, 370),
(7, 371),
(7, 372),
(7, 373),
(7, 374),
(7, 378),
(7, 376),
(7, 375),
(7, 377),
(7, 454),
(7, 453),
(7, 452),
(7, 451),
(7, 385),
(7, 383),
(7, 384),
(7, 386),
(7, 380),
(7, 381),
(7, 382),
(7, 379),
(7, 390),
(7, 387),
(7, 388),
(7, 389),
(7, 391),
(7, 392),
(7, 393),
(7, 394),
(7, 395),
(7, 396),
(7, 397),
(7, 398),
(7, 399),
(7, 400),
(7, 401),
(7, 402),
(7, 433),
(7, 434),
(7, 431),
(7, 432),
(7, 403),
(7, 404),
(7, 405),
(7, 406),
(7, 411),
(7, 412),
(7, 414),
(7, 413),
(7, 418),
(7, 417),
(7, 416),
(7, 415),
(7, 419),
(7, 421),
(7, 422),
(7, 420),
(7, 409),
(7, 408),
(7, 407),
(7, 410),
(7, 430),
(7, 429),
(7, 428),
(7, 427),
(7, 426),
(7, 423),
(7, 425),
(7, 424),
(11, 332),
(11, 331),
(11, 333),
(14, 323),
(14, 324),
(14, 325),
(14, 326),
(16, 324),
(16, 456),
(16, 457),
(7, 460),
(7, 461),
(7, 462),
(7, 459),
(19, 323),
(19, 324),
(19, 325),
(19, 326),
(19, 335),
(19, 336),
(19, 337),
(19, 338),
(19, 355),
(19, 356),
(19, 357),
(19, 358),
(19, 455),
(19, 458),
(19, 457),
(19, 456),
(19, 363),
(19, 364),
(19, 365),
(19, 366),
(19, 367),
(19, 368),
(19, 370),
(19, 369),
(19, 374),
(19, 372),
(19, 371),
(19, 373),
(19, 377),
(19, 378),
(19, 375),
(19, 376),
(19, 454),
(19, 453),
(19, 452),
(19, 451),
(19, 433),
(19, 434),
(19, 431),
(19, 432),
(19, 414),
(19, 413),
(19, 412),
(19, 411),
(19, 416),
(19, 418),
(19, 417),
(19, 415),
(19, 430),
(19, 429),
(19, 427),
(19, 428),
(19, 426),
(19, 425),
(19, 424),
(19, 423),
(11, 323),
(11, 324),
(11, 325),
(11, 326),
(11, 327),
(11, 328),
(11, 329),
(11, 330),
(11, 334),
(11, 335),
(11, 336),
(11, 337),
(11, 338),
(11, 436),
(11, 435),
(11, 437),
(11, 438),
(11, 440),
(11, 439),
(11, 441),
(11, 442),
(11, 446),
(11, 444),
(11, 443),
(11, 445),
(11, 339),
(11, 340),
(11, 342),
(11, 341),
(11, 344),
(11, 343),
(11, 346),
(11, 345),
(11, 349),
(11, 350),
(11, 347),
(11, 348),
(11, 351),
(11, 352),
(11, 353),
(11, 354),
(11, 460),
(11, 461),
(11, 462),
(11, 459),
(11, 449),
(11, 450),
(11, 447),
(11, 448),
(11, 355),
(11, 356),
(11, 357),
(11, 358),
(11, 359),
(11, 360),
(11, 361),
(11, 362),
(11, 455),
(11, 458),
(11, 457),
(11, 456),
(11, 363),
(11, 364),
(11, 365),
(11, 366),
(11, 367),
(11, 368),
(11, 370),
(11, 369),
(11, 374),
(11, 372),
(11, 371),
(11, 373),
(11, 377),
(11, 378),
(11, 375),
(11, 376),
(11, 454),
(11, 453),
(11, 452),
(11, 451),
(11, 384),
(11, 383),
(11, 386),
(11, 385),
(11, 379),
(11, 380),
(11, 381),
(11, 382),
(11, 389),
(11, 390),
(11, 387),
(11, 388),
(11, 391),
(11, 394),
(11, 392),
(11, 393),
(11, 397),
(11, 398),
(11, 396),
(11, 395),
(11, 399),
(11, 400),
(11, 401),
(11, 402),
(11, 433),
(11, 434),
(11, 431),
(11, 432),
(11, 403),
(11, 404),
(11, 406),
(11, 405),
(11, 414),
(11, 413),
(11, 412),
(11, 411),
(11, 416),
(11, 418),
(11, 417),
(11, 415),
(11, 421),
(11, 419),
(11, 420),
(11, 422),
(11, 410),
(11, 409),
(11, 408),
(11, 407),
(11, 430),
(11, 429),
(11, 427),
(11, 428),
(11, 426),
(11, 425),
(11, 424),
(11, 423),
(14, 327),
(14, 328),
(14, 329),
(14, 330),
(14, 331),
(14, 332),
(14, 333),
(14, 334),
(14, 335),
(14, 336),
(14, 337),
(14, 338),
(14, 436),
(14, 435),
(14, 437),
(14, 438),
(14, 440),
(14, 439),
(14, 441),
(14, 442),
(14, 446),
(14, 444),
(14, 443),
(14, 445),
(14, 339),
(14, 340),
(14, 342),
(14, 341),
(14, 344),
(14, 343),
(14, 346),
(14, 345),
(14, 349),
(14, 350),
(14, 347),
(14, 348),
(14, 351),
(14, 352),
(14, 353),
(14, 354),
(14, 460),
(14, 461),
(14, 462),
(14, 459),
(14, 449),
(14, 450),
(14, 447),
(14, 448),
(14, 355),
(14, 356),
(14, 357),
(14, 358),
(14, 359),
(14, 360),
(14, 361),
(14, 362),
(14, 455),
(14, 458),
(14, 457),
(14, 456),
(14, 363),
(14, 364),
(14, 365),
(14, 366),
(14, 367),
(14, 368),
(14, 370),
(14, 369),
(14, 374),
(14, 372),
(14, 371),
(14, 373),
(14, 377),
(14, 378),
(14, 375),
(14, 376),
(14, 454),
(14, 453),
(14, 452),
(14, 451),
(14, 384),
(14, 383),
(14, 386),
(14, 385),
(14, 379),
(14, 380),
(14, 381),
(14, 382),
(14, 389),
(14, 390),
(14, 387),
(14, 388),
(14, 391),
(14, 394),
(14, 392),
(14, 393),
(14, 397),
(14, 398),
(14, 396),
(14, 395),
(14, 399),
(14, 400),
(14, 401),
(14, 402),
(14, 433),
(14, 434),
(14, 431),
(14, 432),
(14, 403),
(14, 404),
(14, 406),
(14, 405),
(14, 414),
(14, 413),
(14, 412),
(14, 411),
(14, 416),
(14, 418),
(14, 417),
(14, 415),
(14, 421),
(14, 419),
(14, 420),
(14, 422),
(14, 410),
(14, 409),
(14, 408),
(14, 407),
(14, 430),
(14, 429),
(14, 427),
(14, 428),
(14, 426),
(14, 425),
(14, 424),
(14, 423),
(11, 474),
(11, 473),
(11, 472),
(11, 471),
(11, 463),
(11, 464),
(11, 465),
(11, 466),
(11, 470),
(11, 467),
(11, 468),
(11, 469),
(7, 474),
(7, 473),
(7, 472),
(7, 471),
(7, 463),
(7, 464),
(7, 465),
(7, 466),
(7, 470),
(7, 467),
(7, 468),
(7, 469);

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
  `logo` text,
  `slider` int DEFAULT '0',
  `syarat_ketentuan` text,
  `privacy_policy` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `setting`
--

INSERT INTO `setting` (`id`, `title`, `description`, `email`, `phone`, `instagram`, `facebook`, `twitter`, `logo`, `slider`, `syarat_ketentuan`, `privacy_policy`) VALUES
(1, 'Aksara', 'aksara e learning', 'aksaratech@gmail.com', '081801808888', 'https://instagram.com/aksara', 'https:facebook.com/aksara', 'https://twitter.com/aksara', 'logo_260504-b91943b278.png', 1, '<h1 data-section-id=\"17oc439\" data-start=\"268\" data-end=\"324\">SYARAT DAN KETENTUAN PENDAFTARAN APLIKASI KELAS ONLINE</h1>\r\n<p data-start=\"326\" data-end=\"360\"><strong data-start=\"326\" data-end=\"360\">Terakhir diperbarui: [Tanggal]</strong></p>\r\n<p data-start=\"362\" data-end=\"526\">Dengan melakukan pendaftaran akun pada aplikasi <strong data-start=\"410\" data-end=\"429\">[Nama Aplikasi]</strong>, pengguna dianggap telah membaca, memahami, dan menyetujui seluruh syarat dan ketentuan berikut.</p>\r\n<h2 data-section-id=\"11rvb1h\" data-start=\"528\" data-end=\"548\">1. Ketentuan Umum</h2>\r\n<ol data-start=\"550\" data-end=\"933\">\r\n<li data-section-id=\"1acumz2\" data-start=\"550\" data-end=\"696\">Aplikasi Kelas Online merupakan platform pembelajaran yang menyediakan materi, tugas, ujian, diskusi, dan fitur pendukung pembelajaran lainnya.</li>\r\n<li data-section-id=\"1cfjha3\" data-start=\"697\" data-end=\"805\">Pengguna wajib menggunakan aplikasi sesuai dengan peraturan perundang-undangan yang berlaku di Indonesia.</li>\r\n<li data-section-id=\"99fhd2\" data-start=\"806\" data-end=\"933\">Pengelola berhak mengubah syarat dan ketentuan sewaktu-waktu dengan pemberitahuan melalui aplikasi atau media resmi lainnya.</li>\r\n</ol>\r\n<h2 data-section-id=\"17w8nx4\" data-start=\"935\" data-end=\"957\">2. Pendaftaran Akun</h2>\r\n<ol data-start=\"959\" data-end=\"1360\">\r\n<li data-section-id=\"1ebdbje\" data-start=\"959\" data-end=\"1057\">Pengguna wajib mengisi data pendaftaran dengan benar, lengkap, dan dapat dipertanggungjawabkan.</li>\r\n<li data-section-id=\"1x9djoy\" data-start=\"1058\" data-end=\"1172\">Setiap pengguna hanya diperbolehkan memiliki satu akun aktif, kecuali mendapatkan izin tertulis dari pengelola.</li>\r\n<li data-section-id=\"55u4a1\" data-start=\"1173\" data-end=\"1270\">Pengguna bertanggung jawab atas keamanan dan kerahasiaan akun, termasuk username dan password.</li>\r\n<li data-section-id=\"14uhxz\" data-start=\"1271\" data-end=\"1360\">Pengguna wajib segera melaporkan kepada pengelola apabila terjadi penyalahgunaan akun.</li>\r\n</ol>\r\n<h2 data-section-id=\"1n29ja\" data-start=\"1362\" data-end=\"1394\">3. Hak dan Kewajiban Pengguna</h2>\r\n<h3 data-section-id=\"1xecmdh\" data-start=\"1396\" data-end=\"1412\">Hak Pengguna</h3>\r\n<ol data-start=\"1413\" data-end=\"1639\">\r\n<li data-section-id=\"1dnj3yk\" data-start=\"1413\" data-end=\"1483\">Mengakses materi pembelajaran sesuai kelas atau paket yang diikuti.</li>\r\n<li data-section-id=\"1x3u7u\" data-start=\"1484\" data-end=\"1560\">Mengikuti kegiatan pembelajaran, tugas, ujian, dan diskusi yang tersedia.</li>\r\n<li data-section-id=\"qlotde\" data-start=\"1561\" data-end=\"1639\">Mendapatkan informasi terkait jadwal, nilai, dan perkembangan pembelajaran.</li>\r\n</ol>\r\n<h3 data-section-id=\"1oiqlyp\" data-start=\"1641\" data-end=\"1663\">Kewajiban Pengguna</h3>\r\n<ol data-start=\"1664\" data-end=\"1965\">\r\n<li data-section-id=\"pbj1ty\" data-start=\"1664\" data-end=\"1726\">Menjaga etika dan sopan santun selama menggunakan platform.</li>\r\n<li data-section-id=\"9bux3v\" data-start=\"1727\" data-end=\"1833\">Tidak menyebarkan ujaran kebencian, pornografi, perjudian, kekerasan, atau konten yang melanggar hukum.</li>\r\n<li data-section-id=\"745odz\" data-start=\"1834\" data-end=\"1915\">Tidak melakukan tindakan yang dapat mengganggu keamanan dan stabilitas sistem.</li>\r\n<li data-section-id=\"g6jhp7\" data-start=\"1916\" data-end=\"1965\">Tidak membagikan akses akun kepada pihak lain.</li>\r\n</ol>\r\n<h2 data-section-id=\"1hopswr\" data-start=\"1967\" data-end=\"2006\">4. Materi Pembelajaran dan Hak Cipta</h2>\r\n<ol data-start=\"2008\" data-end=\"2417\">\r\n<li data-section-id=\"1pr80b3\" data-start=\"2008\" data-end=\"2166\">Seluruh materi pembelajaran, video, modul, gambar, dokumen, dan konten lainnya merupakan hak milik pengelola atau pihak yang bekerja sama dengan pengelola.</li>\r\n<li data-section-id=\"u9zzsh\" data-start=\"2167\" data-end=\"2304\">Pengguna dilarang menyalin, memperbanyak, mendistribusikan, merekam, atau memperjualbelikan materi tanpa izin tertulis dari pengelola.</li>\r\n<li data-section-id=\"1he7r87\" data-start=\"2305\" data-end=\"2417\">Pelanggaran hak cipta dapat mengakibatkan penonaktifan akun dan tindakan hukum sesuai peraturan yang berlaku.</li>\r\n</ol>\r\n<h2 data-section-id=\"11xhr1q\" data-start=\"2419\" data-end=\"2450\">5. Pembayaran (Jika Berlaku)</h2>\r\n<ol data-start=\"2452\" data-end=\"2791\">\r\n<li data-section-id=\"1vi5iuu\" data-start=\"2452\" data-end=\"2543\">Biaya kelas yang telah dibayarkan dianggap sah setelah pembayaran berhasil diverifikasi.</li>\r\n<li data-section-id=\"89s2bq\" data-start=\"2544\" data-end=\"2607\">Akses kelas akan diberikan setelah pembayaran terkonfirmasi.</li>\r\n<li data-section-id=\"e9a8gc\" data-start=\"2608\" data-end=\"2708\">Pengembalian dana (refund) hanya dapat dilakukan sesuai kebijakan yang ditetapkan oleh pengelola.</li>\r\n<li data-section-id=\"8wy15k\" data-start=\"2709\" data-end=\"2791\">Kegagalan pembayaran akibat kesalahan pengguna menjadi tanggung jawab pengguna.</li>\r\n</ol>\r\n<h2 data-section-id=\"1iuz32t\" data-start=\"2793\" data-end=\"2809\">6. Sertifikat</h2>\r\n<ol data-start=\"2811\" data-end=\"3026\">\r\n<li data-section-id=\"1y5ft44\" data-start=\"2811\" data-end=\"2915\">Sertifikat akan diberikan kepada peserta yang memenuhi persyaratan kelulusan atau penyelesaian kelas.</li>\r\n<li data-section-id=\"1bfsqd3\" data-start=\"2916\" data-end=\"3026\">Pengelola berhak menolak penerbitan sertifikat apabila ditemukan pelanggaran terhadap syarat dan ketentuan.</li>\r\n</ol>\r\n<h2 data-section-id=\"1dka47e\" data-start=\"3028\" data-end=\"3046\">7. Privasi Data</h2>\r\n<ol data-start=\"3048\" data-end=\"3414\">\r\n<li data-section-id=\"1w1fc39\" data-start=\"3048\" data-end=\"3171\">Pengguna menyetujui pengumpulan, penyimpanan, dan pengolahan data pribadi yang diperlukan untuk penyelenggaraan layanan.</li>\r\n<li data-section-id=\"1vfr1q6\" data-start=\"3172\" data-end=\"3269\">Pengelola berkomitmen menjaga kerahasiaan data pengguna sesuai kebijakan privasi yang berlaku.</li>\r\n<li data-section-id=\"fs1uog\" data-start=\"3270\" data-end=\"3414\">Data pengguna tidak akan diperjualbelikan kepada pihak lain tanpa persetujuan pengguna, kecuali diwajibkan oleh peraturan perundang-undangan.</li>\r\n</ol>\r\n<h2 data-section-id=\"543i4l\" data-start=\"3416\" data-end=\"3441\">8. Larangan Penggunaan</h2>\r\n<p data-start=\"3443\" data-end=\"3461\">Pengguna dilarang:</p>\r\n<ol data-start=\"3463\" data-end=\"3739\">\r\n<li data-section-id=\"oju9sa\" data-start=\"3463\" data-end=\"3494\">Menggunakan identitas palsu.</li>\r\n<li data-section-id=\"yzf56f\" data-start=\"3495\" data-end=\"3544\">Mengakses akun milik pengguna lain tanpa izin.</li>\r\n<li data-section-id=\"1c8nne9\" data-start=\"3545\" data-end=\"3617\">Melakukan hacking, cracking, atau tindakan yang dapat merusak sistem.</li>\r\n<li data-section-id=\"r9o3sq\" data-start=\"3618\" data-end=\"3680\">Menyebarkan malware, virus, atau program berbahaya lainnya.</li>\r\n<li data-section-id=\"1fo5wtn\" data-start=\"3681\" data-end=\"3739\">Menggunakan aplikasi untuk tujuan yang melanggar hukum.</li>\r\n</ol>\r\n<h2 data-section-id=\"1plrzlu\" data-start=\"3741\" data-end=\"3779\">9. Penangguhan dan Penghapusan Akun</h2>\r\n<p data-start=\"3781\" data-end=\"3848\">Pengelola berhak menangguhkan atau menghapus akun pengguna apabila:</p>\r\n<ol data-start=\"3850\" data-end=\"4069\">\r\n<li data-section-id=\"egdowx\" data-start=\"3850\" data-end=\"3886\">Memberikan data yang tidak benar.</li>\r\n<li data-section-id=\"16j6mtc\" data-start=\"3887\" data-end=\"3934\">Melanggar syarat dan ketentuan yang berlaku.</li>\r\n<li data-section-id=\"atpm3t\" data-start=\"3935\" data-end=\"4012\">Menyalahgunakan layanan atau melakukan tindakan yang merugikan pihak lain.</li>\r\n<li data-section-id=\"7nn41r\" data-start=\"4013\" data-end=\"4069\">Melakukan pelanggaran hak cipta atau keamanan sistem.</li>\r\n</ol>\r\n<h2 data-section-id=\"1pnrreg\" data-start=\"4071\" data-end=\"4100\">10. Batasan Tanggung Jawab</h2>\r\n<ol data-start=\"4102\" data-end=\"4477\">\r\n<li data-section-id=\"1p3w6c\" data-start=\"4102\" data-end=\"4228\">Pengelola berupaya menjaga layanan agar dapat diakses dengan baik, namun tidak menjamin layanan bebas dari gangguan teknis.</li>\r\n<li data-section-id=\"1vp04ar\" data-start=\"4229\" data-end=\"4386\">Pengelola tidak bertanggung jawab atas kerugian yang timbul akibat kesalahan pengguna, gangguan jaringan internet, atau keadaan di luar kendali pengelola.</li>\r\n<li data-section-id=\"f7q9cw\" data-start=\"4387\" data-end=\"4477\">Pengguna bertanggung jawab atas seluruh aktivitas yang dilakukan melalui akun miliknya.</li>\r\n</ol>\r\n<h2 data-section-id=\"10qcv11\" data-start=\"4479\" data-end=\"4507\">11. Penyelesaian Sengketa</h2>\r\n<ol data-start=\"4509\" data-end=\"4706\">\r\n<li data-section-id=\"33sxqp\" data-start=\"4509\" data-end=\"4595\">Setiap sengketa akan diselesaikan terlebih dahulu melalui musyawarah untuk mufakat.</li>\r\n<li data-section-id=\"7jwh3l\" data-start=\"4596\" data-end=\"4706\">Apabila tidak tercapai kesepakatan, penyelesaian dilakukan sesuai hukum yang berlaku di Republik Indonesia.</li>\r\n</ol>\r\n<h2 data-section-id=\"1s733vs\" data-start=\"4708\" data-end=\"4726\">12. Persetujuan</h2>\r\n<p>&nbsp;</p>\r\n<p data-start=\"4728\" data-end=\"4917\">Dengan mencentang kotak <strong data-start=\"4752\" data-end=\"4794\">\"Saya menyetujui Syarat dan Ketentuan\"</strong> dan menyelesaikan proses pendaftaran, pengguna menyatakan telah membaca, memahami, dan menyetujui seluruh isi dokumen ini.</p>', '<h1>KEBIJAKAN PRIVASI APLIKASI KELAS ONLINE</h1>\r\n<p><strong>Terakhir diperbarui: [Tanggal]</strong></p>\r\n<p><strong><a href=\"https://foreneco.com/\">www.foreneco.com</a></strong></p>\r\n<p class=\"MsoNormal\" style=\"box-sizing: border-box; margin-top: 0px; margin-bottom: 15px; -webkit-font-smoothing: antialiased; font-family: Mulish, sans-serif; font-size: 16px; line-height: 30px; text-align: justify;\"><span style=\"box-sizing: border-box; font-weight: bolder; -webkit-font-smoothing: antialiased;\"><u style=\"box-sizing: border-box; -webkit-font-smoothing: antialiased; color: #1f2b7b;\"><span lang=\"EN-US\" style=\"box-sizing: border-box; -webkit-font-smoothing: antialiased; color: #000000 !important; font-size: 14pt; line-height: 21.4667px; font-family: \'Times New Roman\', serif;\">Keamanan data</span></u></span></p>\r\n<p class=\"MsoNormal\" style=\"box-sizing: border-box; margin-top: 0px; margin-bottom: 15px; -webkit-font-smoothing: antialiased; font-family: Mulish, sans-serif; font-size: 16px; line-height: 24px; text-align: justify;\"><span lang=\"EN-US\" style=\"box-sizing: border-box; -webkit-font-smoothing: antialiased; font-family: \'Times New Roman\', serif;\">Demi alasan privasi dan keamanan dalam melindungi data pribadi dari akses yang tidak sah, pengungkapan yang tidak sah, dan pemrosesan yang melanggar hukum, Foreneco <span style=\"box-sizing: border-box; font-weight: bolder; -webkit-font-smoothing: antialiased;\"><u style=\"box-sizing: border-box; -webkit-font-smoothing: antialiased; color: #1f2b7b;\">tidak membagikan dan atau menjual</u></span> segala bentuk data pribadi kepada pihak manapun kecuali dengan beberapa syarat antara lain:</span></p>\r\n<p class=\"MsoListParagraphCxSpFirst\" style=\"box-sizing: border-box; margin-top: 0px; margin-bottom: 15px; -webkit-font-smoothing: antialiased; font-family: Mulish, sans-serif; font-size: 16px; line-height: 24px; text-align: justify; text-indent: -18pt;\"><span lang=\"EN-US\" style=\"box-sizing: border-box; -webkit-font-smoothing: antialiased; font-family: \'Times New Roman\', serif;\"><span style=\"box-sizing: border-box; -webkit-font-smoothing: antialiased;\">1.<span style=\"box-sizing: border-box; -webkit-font-smoothing: antialiased; font-style: normal; font-variant: normal; font-size-adjust: none; font-language-override: normal; font-kerning: auto; font-optical-sizing: auto; font-feature-settings: normal; font-variation-settings: normal; font-stretch: normal; font-size: 7pt; line-height: normal; font-family: \'Times New Roman\';\">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span></span></span><span lang=\"EN-US\" style=\"box-sizing: border-box; -webkit-font-smoothing: antialiased; font-family: \'Times New Roman\', serif;\">Untuk keperluan urusan hukum;</span></p>\r\n<p class=\"MsoListParagraphCxSpMiddle\" style=\"box-sizing: border-box; margin-top: 0px; margin-bottom: 15px; -webkit-font-smoothing: antialiased; font-family: Mulish, sans-serif; font-size: 16px; line-height: 24px; text-align: justify; text-indent: -18pt;\"><span lang=\"EN-US\" style=\"box-sizing: border-box; -webkit-font-smoothing: antialiased; font-family: \'Times New Roman\', serif;\"><span style=\"box-sizing: border-box; -webkit-font-smoothing: antialiased;\">2.<span style=\"box-sizing: border-box; -webkit-font-smoothing: antialiased; font-style: normal; font-variant: normal; font-size-adjust: none; font-language-override: normal; font-kerning: auto; font-optical-sizing: auto; font-feature-settings: normal; font-variation-settings: normal; font-stretch: normal; font-size: 7pt; line-height: normal; font-family: \'Times New Roman\';\">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span></span></span><span lang=\"EN-US\" style=\"box-sizing: border-box; -webkit-font-smoothing: antialiased; font-family: \'Times New Roman\', serif;\">Untuk kepentingan internal Foreneco;</span></p>\r\n<p class=\"MsoListParagraphCxSpLast\" style=\"box-sizing: border-box; margin-top: 0px; margin-bottom: 15px; -webkit-font-smoothing: antialiased; font-family: Mulish, sans-serif; font-size: 16px; line-height: 24px; text-align: justify; text-indent: -18pt;\"><span lang=\"EN-US\" style=\"box-sizing: border-box; -webkit-font-smoothing: antialiased; font-family: \'Times New Roman\', serif;\"><span style=\"box-sizing: border-box; -webkit-font-smoothing: antialiased;\">3.<span style=\"box-sizing: border-box; -webkit-font-smoothing: antialiased; font-style: normal; font-variant: normal; font-size-adjust: none; font-language-override: normal; font-kerning: auto; font-optical-sizing: auto; font-feature-settings: normal; font-variation-settings: normal; font-stretch: normal; font-size: 7pt; line-height: normal; font-family: \'Times New Roman\';\">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span></span></span><span lang=\"EN-US\" style=\"box-sizing: border-box; -webkit-font-smoothing: antialiased; font-family: \'Times New Roman\', serif;\">Untuk keperluan resmi (pemerintah, atau mitra resmi).</span></p>\r\n<p class=\"MsoListParagraphCxSpLast\" style=\"box-sizing: border-box; margin-top: 0px; margin-bottom: 15px; -webkit-font-smoothing: antialiased; font-family: Mulish, sans-serif; font-size: 16px; line-height: 24px; text-align: justify; text-indent: -18pt;\">&nbsp;</p>\r\n<p>Selamat datang di <strong>[Nama Aplikasi]</strong>. Kami berkomitmen untuk melindungi dan menjaga kerahasiaan data pribadi pengguna. Kebijakan Privasi ini menjelaskan bagaimana kami mengumpulkan, menggunakan, menyimpan, dan melindungi informasi yang Anda berikan saat menggunakan layanan kami.</p>\r\n<p>Dengan menggunakan aplikasi dan layanan yang kami sediakan, Anda dianggap telah membaca, memahami, dan menyetujui Kebijakan Privasi ini.</p>\r\n<hr />\r\n<h1>1. Informasi yang Kami Kumpulkan</h1>\r\n<p>Kami dapat mengumpulkan informasi berikut:</p>\r\n<h2>A. Data Identitas Pengguna</h2>\r\n<ul>\r\n<li>\r\n<p>Nama lengkap</p>\r\n</li>\r\n<li>\r\n<p>Nomor Induk Siswa/Nomor Peserta (jika ada)</p>\r\n</li>\r\n<li>\r\n<p>Alamat email</p>\r\n</li>\r\n<li>\r\n<p>Nomor telepon</p>\r\n</li>\r\n<li>\r\n<p>Tanggal lahir (jika diperlukan)</p>\r\n</li>\r\n<li>\r\n<p>Foto profil (opsional)</p>\r\n</li>\r\n</ul>\r\n<h2>B. Data Pembelajaran</h2>\r\n<ul>\r\n<li>\r\n<p>Riwayat kelas yang diikuti</p>\r\n</li>\r\n<li>\r\n<p>Nilai tugas dan ujian</p>\r\n</li>\r\n<li>\r\n<p>Kehadiran</p>\r\n</li>\r\n<li>\r\n<p>Aktivitas pembelajaran dalam sistem</p>\r\n</li>\r\n<li>\r\n<p>Sertifikat yang diperoleh</p>\r\n</li>\r\n</ul>\r\n<h2>C. Data Teknis</h2>\r\n<ul>\r\n<li>\r\n<p>Alamat IP</p>\r\n</li>\r\n<li>\r\n<p>Jenis perangkat</p>\r\n</li>\r\n<li>\r\n<p>Sistem operasi</p>\r\n</li>\r\n<li>\r\n<p>Browser yang digunakan</p>\r\n</li>\r\n<li>\r\n<p>Log aktivitas penggunaan aplikasi</p>\r\n</li>\r\n<li>\r\n<p>Cookie dan teknologi serupa (untuk aplikasi web)</p>\r\n</li>\r\n</ul>\r\n<h2>D. Data Pembayaran (Jika Berlaku)</h2>\r\n<ul>\r\n<li>\r\n<p>Nomor transaksi</p>\r\n</li>\r\n<li>\r\n<p>Metode pembayaran</p>\r\n</li>\r\n<li>\r\n<p>Status pembayaran</p>\r\n</li>\r\n</ul>\r\n<p>Kami tidak menyimpan data kartu kredit, PIN, password pembayaran, atau informasi finansial sensitif lainnya.</p>\r\n<hr />\r\n<h1>2. Tujuan Penggunaan Data</h1>\r\n<p>Data yang kami kumpulkan digunakan untuk:</p>\r\n<ol>\r\n<li>\r\n<p>Membuat dan mengelola akun pengguna.</p>\r\n</li>\r\n<li>\r\n<p>Menyediakan akses ke kelas dan materi pembelajaran.</p>\r\n</li>\r\n<li>\r\n<p>Mengelola tugas, ujian, nilai, dan sertifikat.</p>\r\n</li>\r\n<li>\r\n<p>Mengirimkan informasi penting terkait pembelajaran.</p>\r\n</li>\r\n<li>\r\n<p>Memproses pembayaran dan verifikasi transaksi.</p>\r\n</li>\r\n<li>\r\n<p>Memberikan dukungan teknis kepada pengguna.</p>\r\n</li>\r\n<li>\r\n<p>Meningkatkan kualitas layanan dan pengalaman pengguna.</p>\r\n</li>\r\n<li>\r\n<p>Menjaga keamanan sistem dan mencegah penyalahgunaan layanan.</p>\r\n</li>\r\n<li>\r\n<p>Memenuhi kewajiban hukum dan peraturan yang berlaku.</p>\r\n</li>\r\n</ol>\r\n<hr />\r\n<h1>3. Penyimpanan dan Keamanan Data</h1>\r\n<p>Kami menerapkan langkah-langkah keamanan yang wajar untuk melindungi data pengguna, antara lain:</p>\r\n<ul>\r\n<li>\r\n<p>Penggunaan autentikasi akun.</p>\r\n</li>\r\n<li>\r\n<p>Enkripsi password pada database.</p>\r\n</li>\r\n<li>\r\n<p>Pembatasan akses terhadap data pengguna.</p>\r\n</li>\r\n<li>\r\n<p>Monitoring aktivitas sistem untuk mendeteksi akses tidak sah.</p>\r\n</li>\r\n<li>\r\n<p>Backup data secara berkala.</p>\r\n</li>\r\n</ul>\r\n<p>Meskipun demikian, tidak ada metode transmisi data melalui internet yang sepenuhnya aman. Oleh karena itu, pengguna juga bertanggung jawab menjaga kerahasiaan akun dan password masing-masing.</p>\r\n<hr />\r\n<h1>4. Pembagian Data kepada Pihak Ketiga</h1>\r\n<p>Kami tidak menjual, menyewakan, atau memperdagangkan data pribadi pengguna kepada pihak lain.</p>\r\n<p>Data pengguna dapat dibagikan kepada pihak ketiga hanya dalam kondisi berikut:</p>\r\n<ol>\r\n<li>\r\n<p>Atas persetujuan pengguna.</p>\r\n</li>\r\n<li>\r\n<p>Untuk kebutuhan pemrosesan pembayaran.</p>\r\n</li>\r\n<li>\r\n<p>Untuk penyedia layanan teknologi yang membantu operasional aplikasi.</p>\r\n</li>\r\n<li>\r\n<p>Untuk memenuhi kewajiban hukum, perintah pengadilan, atau permintaan resmi dari instansi berwenang.</p>\r\n</li>\r\n<li>\r\n<p>Untuk melindungi hak, keamanan, dan kepentingan pengguna maupun pengelola.</p>\r\n</li>\r\n</ol>\r\n<hr />\r\n<h1>5. Retensi Data</h1>\r\n<p>Data pengguna akan disimpan selama:</p>\r\n<ul>\r\n<li>\r\n<p>Akun pengguna masih aktif; atau</p>\r\n</li>\r\n<li>\r\n<p>Diperlukan untuk tujuan penyelenggaraan layanan; atau</p>\r\n</li>\r\n<li>\r\n<p>Diperlukan untuk memenuhi kewajiban hukum yang berlaku.</p>\r\n</li>\r\n</ul>\r\n<p>Setelah masa penyimpanan berakhir, data dapat dihapus atau dianonimkan sesuai kebutuhan.</p>\r\n<hr />\r\n<h1>6. Hak Pengguna</h1>\r\n<p>Pengguna memiliki hak untuk:</p>\r\n<ol>\r\n<li>\r\n<p>Melihat data pribadi yang tersimpan.</p>\r\n</li>\r\n<li>\r\n<p>Memperbarui atau memperbaiki data yang tidak akurat.</p>\r\n</li>\r\n<li>\r\n<p>Meminta penghapusan akun dan data pribadi sesuai ketentuan yang berlaku.</p>\r\n</li>\r\n<li>\r\n<p>Menarik persetujuan penggunaan data tertentu.</p>\r\n</li>\r\n<li>\r\n<p>Mengajukan pertanyaan atau keluhan terkait penggunaan data pribadi.</p>\r\n</li>\r\n</ol>\r\n<p>Permintaan dapat diajukan melalui kontak yang tercantum pada bagian akhir kebijakan ini.</p>\r\n<hr />\r\n<h1>7. Cookie dan Teknologi Pelacakan</h1>\r\n<p>Untuk aplikasi berbasis web, kami dapat menggunakan cookie atau teknologi serupa guna:</p>\r\n<ul>\r\n<li>\r\n<p>Menyimpan sesi login pengguna.</p>\r\n</li>\r\n<li>\r\n<p>Mengingat preferensi pengguna.</p>\r\n</li>\r\n<li>\r\n<p>Menganalisis penggunaan layanan.</p>\r\n</li>\r\n<li>\r\n<p>Meningkatkan performa aplikasi.</p>\r\n</li>\r\n</ul>\r\n<p>Pengguna dapat mengatur browser untuk menolak cookie, namun beberapa fitur aplikasi mungkin tidak berfungsi secara optimal.</p>\r\n<hr />\r\n<h1>8. Data Anak</h1>\r\n<p>Apabila layanan digunakan oleh peserta didik yang belum mencapai usia dewasa menurut hukum yang berlaku, penggunaan layanan dapat dilakukan dengan persetujuan orang tua, wali, atau pihak sekolah sesuai kebijakan yang berlaku.</p>\r\n<hr />\r\n<h1>9. Perubahan Kebijakan Privasi</h1>\r\n<p>Kami dapat memperbarui Kebijakan Privasi ini sewaktu-waktu untuk menyesuaikan dengan perubahan layanan, teknologi, maupun peraturan perundang-undangan.</p>\r\n<p>Perubahan akan diumumkan melalui aplikasi atau media resmi lainnya. Penggunaan layanan setelah perubahan dilakukan dianggap sebagai persetujuan terhadap kebijakan yang telah diperbarui.</p>\r\n<hr />\r\n<h1>10. Kontak Kami</h1>\r\n<p>Jika Anda memiliki pertanyaan, permintaan, atau keluhan terkait Kebijakan Privasi ini, silakan menghubungi:</p>\r\n<p><strong>[Nama Pengelola / Institusi]</strong><br />Email: <strong>[<a href=\"mailto:email@domain.com\">email@domain.com</a>]</strong><br />Telepon/WhatsApp: <strong>[Nomor Kontak]</strong><br />Alamat: <strong>[Alamat Lengkap]</strong></p>\r\n<hr />\r\n<h1>Persetujuan Pengguna</h1>\r\n<p>Dengan membuat akun dan menggunakan layanan <strong>[Nama Aplikasi]</strong>, Anda menyatakan telah membaca, memahami, dan menyetujui Kebijakan Privasi ini.</p>');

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
-- Table structure for table `setting_slider`
--

CREATE TABLE `setting_slider` (
  `id` int NOT NULL,
  `name` varchar(255) NOT NULL,
  `sort` int DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `setting_slider`
--

INSERT INTO `setting_slider` (`id`, `name`, `sort`) VALUES
(8, '77ef25ee289d7db7dd72ea8da3e451bd.png', 1),
(9, '686394b4aa2c9579ae028d9d8baa8b0b.jpg', 1),
(10, 'dd7b3833e328e6dd0587521d5028afe9.png', 1);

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
  `ipaymu_trx_id` varchar(255) DEFAULT NULL,
  `discount_amount` decimal(12,2) DEFAULT '0.00' COMMENT 'Total diskon yang diberikan dari voucher'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci ROW_FORMAT=DYNAMIC;

--
-- Dumping data for table `transactions`
--

INSERT INTO `transactions` (`id`, `user_id`, `code`, `amount`, `amount_paid`, `disc`, `voucher_id`, `grand_total`, `due_date`, `payment_date`, `attachment`, `status`, `payment_method`, `created_at`, `updated_at`, `updated_by`, `ipaymu_trx_id`, `discount_amount`) VALUES
(15, 2, 'TRX1766379125U2', 1000, NULL, NULL, NULL, 1000, '2025-12-23 04:52:05', NULL, NULL, 'success', NULL, NULL, NULL, NULL, NULL, 0.00),
(16, 2, 'TRX1766402487U2', 1500, NULL, NULL, NULL, 1500, '2025-12-23 11:21:27', NULL, NULL, 'success', NULL, NULL, NULL, NULL, NULL, 0.00),
(17, 2, 'TRX1766402909U2', 1000, NULL, NULL, NULL, 1000, '2025-12-23 11:28:29', NULL, NULL, 'pending', NULL, NULL, NULL, NULL, NULL, 0.00),
(18, 2, 'TRX1766403293U2', 1000, NULL, NULL, NULL, 1000, '2025-12-23 11:34:53', NULL, NULL, 'pending', NULL, NULL, NULL, NULL, NULL, 0.00),
(19, 2, 'TRX1766403463U2', 1000, NULL, NULL, NULL, 1000, '2025-12-23 11:37:43', NULL, NULL, 'pending', NULL, NULL, NULL, NULL, NULL, 0.00),
(20, 2, 'TRX1766403817U2', 1000, NULL, NULL, NULL, 1000, '2025-12-23 11:43:37', NULL, NULL, 'pending', NULL, NULL, NULL, NULL, NULL, 0.00),
(21, 2, 'TRX1766403878U2', 1000, NULL, NULL, NULL, 1000, '2025-12-23 11:44:38', NULL, NULL, 'pending', NULL, NULL, NULL, NULL, NULL, 0.00),
(22, 2, 'TRX1768816243U2', 1000, NULL, NULL, NULL, 1000, '2026-01-20 09:50:43', '2026-01-19 00:00:00', NULL, 'pending', NULL, '2026-01-18 17:00:00', NULL, NULL, NULL, 0.00),
(23, 2, 'TRX1768816254U2', 1000, NULL, NULL, NULL, 1000, '2026-01-20 09:50:54', '2026-01-19 00:00:00', NULL, 'pending', NULL, '2026-01-18 17:00:00', NULL, NULL, NULL, 0.00),
(24, 2, 'TRX1768816277U2', 1000, NULL, NULL, NULL, 1000, '2026-01-20 09:51:17', '2026-01-19 00:00:00', NULL, 'pending', NULL, '2026-01-18 17:00:00', NULL, NULL, NULL, 0.00),
(25, 2, 'TRX1768816296U2', 1000, NULL, NULL, NULL, 1000, '2026-01-20 09:51:36', '2026-01-19 00:00:00', NULL, 'pending', NULL, '2026-01-18 17:00:00', NULL, NULL, NULL, 0.00),
(26, 2, 'TRX1768816308U2', 1000, NULL, NULL, NULL, 1000, '2026-01-20 09:51:48', '2026-01-19 00:00:00', NULL, 'pending', NULL, '2026-01-18 17:00:00', NULL, NULL, NULL, 0.00),
(27, 2, 'TRX1768816436U2', 1000, NULL, NULL, NULL, 1000, '2026-01-20 09:53:56', '2026-01-19 00:00:00', NULL, 'pending', NULL, '2026-01-18 17:00:00', NULL, NULL, NULL, 0.00),
(28, 2, 'TRX1768816472U2', 1000, NULL, NULL, NULL, 1000, '2026-01-20 09:54:32', '2026-01-19 00:00:00', NULL, 'pending', NULL, '2026-01-18 17:00:00', NULL, NULL, NULL, 0.00),
(29, 2, 'TRX1768816988U2', 1000, NULL, NULL, NULL, 1000, '2026-01-20 10:03:08', '2026-01-19 00:00:00', NULL, 'pending', NULL, '2026-01-18 17:00:00', NULL, NULL, NULL, 0.00),
(30, 2, 'TRX1768819263U2', 1000, NULL, NULL, NULL, 1000, '2026-01-20 10:41:03', '2026-01-19 00:00:00', NULL, 'pending', NULL, '2026-01-18 17:00:00', NULL, NULL, NULL, 0.00),
(31, 2, 'TRX1768819863U2', 1000, NULL, NULL, NULL, 1000, '2026-01-20 10:51:03', '2026-01-19 00:00:00', NULL, 'pending', NULL, '2026-01-18 17:00:00', NULL, NULL, NULL, 0.00),
(32, 2, 'TRX1768819870U2', 1000, NULL, NULL, NULL, 1000, '2026-01-20 10:51:10', '2026-01-19 00:00:00', NULL, 'pending', NULL, '2026-01-18 17:00:00', NULL, NULL, NULL, 0.00),
(33, 2, 'TRX1768819932U2', 1000, NULL, NULL, NULL, 1000, '2026-01-20 10:52:12', '2026-01-19 00:00:00', NULL, 'pending', NULL, '2026-01-18 17:00:00', NULL, NULL, NULL, 0.00),
(36, 2, 'TRX1768819993U2', 1000, NULL, NULL, NULL, 1000, '2026-01-20 10:53:13', '2026-01-19 00:00:00', NULL, 'paid', NULL, '2026-01-18 17:00:00', NULL, NULL, NULL, 0.00),
(37, 2, 'TRX1768820002U2', 1000, NULL, NULL, NULL, 1000, '2026-01-20 10:53:22', '2026-01-19 00:00:00', NULL, 'pending', NULL, '2026-01-18 17:00:00', NULL, NULL, NULL, 0.00),
(38, 2, 'TRX1768820009U2', 1000, NULL, NULL, NULL, 1000, '2026-01-20 10:53:29', '2026-01-19 00:00:00', NULL, 'pending', NULL, '2026-01-18 17:00:00', NULL, NULL, NULL, 0.00),
(39, 2, 'TRX1768820019U2', 1000, NULL, NULL, NULL, 1000, '2026-01-20 10:53:39', '2026-01-19 00:00:00', NULL, 'pending', NULL, '2026-01-18 17:00:00', NULL, NULL, NULL, 0.00),
(40, 2, 'TRX1768821366U2', 1000, NULL, NULL, NULL, 1000, '2026-01-20 11:16:06', '2026-01-19 00:00:00', NULL, 'paid', NULL, '2026-01-18 17:00:00', NULL, NULL, NULL, 0.00),
(41, 2, 'TRX1769163001U2', 1000, NULL, NULL, NULL, 1000, '2026-01-24 10:10:01', '2026-01-23 00:00:00', NULL, 'paid', NULL, '2026-01-22 17:00:00', NULL, NULL, NULL, 0.00),
(42, 2, 'TRX1770018894U2', 1000, NULL, 200, 1, 800, '2026-02-03 07:54:54', '2026-02-02 00:00:00', NULL, 'pending', NULL, '2026-02-01 17:00:00', NULL, NULL, NULL, 0.00),
(43, 2, 'TRX1772073876U2', 1000, NULL, 0, NULL, 1110, '2026-02-27 02:44:36', '2026-02-26 00:00:00', NULL, 'paid', NULL, '2026-02-25 17:00:00', NULL, NULL, NULL, 0.00);

-- --------------------------------------------------------

--
-- Table structure for table `transaction_vouchers`
--

CREATE TABLE `transaction_vouchers` (
  `id` int NOT NULL,
  `transaction_id` int NOT NULL,
  `voucher_id` int NOT NULL,
  `discount_amount` decimal(12,2) NOT NULL COMMENT 'Jumlah diskon yang diberikan',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
(9, 'Admin', 'admin@demo.com', '7c222fb2927d828af22f592134e8932480637c0d', '2', 'admin@demo.com', '', '', NULL, '1', NULL, '', '0000-00-00', NULL, NULL, NULL, NULL);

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
-- Table structure for table `user_roles`
--

CREATE TABLE `user_roles` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `role_id` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `user_roles`
--

INSERT INTO `user_roles` (`id`, `user_id`, `role_id`) VALUES
(4, 1, 9),
(5, 1, 7),
(10, 7, 6),
(11, 7, 5),
(12, 7, 9),
(13, 2, 10),
(17, 6, 14),
(19, 8, 15),
(20, 5, 16),
(21, 4, 19),
(22, 9, 11);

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
-- Indexes for table `approval_requests`
--
ALTER TABLE `approval_requests`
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
-- Indexes for table `certificates`
--
ALTER TABLE `certificates`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `chatbot_archives`
--
ALTER TABLE `chatbot_archives`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `created_at` (`created_at`);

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
-- Indexes for table `discounts`
--
ALTER TABLE `discounts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `code` (`code`),
  ADD KEY `idx_code` (`code`),
  ADD KEY `idx_status` (`status`);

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
-- Indexes for table `log_history`
--
ALTER TABLE `log_history`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `mentor_availabilities`
--
ALTER TABLE `mentor_availabilities`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `key` (`key`);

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
-- Indexes for table `roles`
--
ALTER TABLE `roles`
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
-- Indexes for table `setting_slider`
--
ALTER TABLE `setting_slider`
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
-- Indexes for table `transaction_vouchers`
--
ALTER TABLE `transaction_vouchers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_transaction` (`transaction_id`),
  ADD KEY `idx_voucher` (`voucher_id`);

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
-- Indexes for table `user_roles`
--
ALTER TABLE `user_roles`
  ADD PRIMARY KEY (`id`);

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
-- AUTO_INCREMENT for table `approval_requests`
--
ALTER TABLE `approval_requests`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `certificates`
--
ALTER TABLE `certificates`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `chatbot_archives`
--
ALTER TABLE `chatbot_archives`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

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
-- AUTO_INCREMENT for table `discounts`
--
ALTER TABLE `discounts`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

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
-- AUTO_INCREMENT for table `log_history`
--
ALTER TABLE `log_history`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `mentor_availabilities`
--
ALTER TABLE `mentor_availabilities`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=475;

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
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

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
-- AUTO_INCREMENT for table `setting_slider`
--
ALTER TABLE `setting_slider`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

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
-- AUTO_INCREMENT for table `transaction_vouchers`
--
ALTER TABLE `transaction_vouchers`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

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
-- AUTO_INCREMENT for table `user_roles`
--
ALTER TABLE `user_roles`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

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

--
-- Constraints for dumped tables
--

--
-- Constraints for table `transaction_vouchers`
--
ALTER TABLE `transaction_vouchers`
  ADD CONSTRAINT `transaction_vouchers_ibfk_1` FOREIGN KEY (`transaction_id`) REFERENCES `transactions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `transaction_vouchers_ibfk_2` FOREIGN KEY (`voucher_id`) REFERENCES `discounts` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
