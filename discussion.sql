-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 26, 2026 at 06:49 PM
-- Server version: 8.0.30
-- PHP Version: 8.3.37

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `discussion`
--

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `comments`
--

CREATE TABLE `comments` (
  `id` bigint UNSIGNED NOT NULL,
  `post_id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `body` varchar(1000) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `friendships`
--

CREATE TABLE `friendships` (
  `user_id` bigint UNSIGNED NOT NULL,
  `friend_id` bigint UNSIGNED NOT NULL,
  `accepted` tinyint(1) NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `friendships`
--

INSERT INTO `friendships` (`user_id`, `friend_id`, `accepted`) VALUES
(1, 2, 1);

-- --------------------------------------------------------

--
-- Table structure for table `header_images`
--

CREATE TABLE `header_images` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `space_id` bigint UNSIGNED DEFAULT NULL,
  `path` varchar(255) NOT NULL,
  `caption` varchar(120) DEFAULT NULL,
  `position` int UNSIGNED NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `header_images`
--

INSERT INTO `header_images` (`id`, `user_id`, `space_id`, `path`, `caption`, `position`, `created_at`, `updated_at`) VALUES
(1, 1, NULL, 'headers/nRBepJ1BhpHD2q45y0ASQpkKrPVJK3uILRUQNb3H.webp', NULL, 1, '2026-12-26 06:30:46', '2026-12-26 06:30:46');

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` smallint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `likes`
--

CREATE TABLE `likes` (
  `post_id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `likes`
--

INSERT INTO `likes` (`post_id`, `user_id`) VALUES
(2, 1);

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` bigint UNSIGNED NOT NULL,
  `sender_id` bigint UNSIGNED NOT NULL,
  `receiver_id` bigint UNSIGNED NOT NULL,
  `body` varchar(2000) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000001_create_cache_table', 1),
(2, '0001_01_01_000002_create_jobs_table', 1),
(3, '2026_12_22_143440_create_agent_conversations_table', 1),
(4, '2026_12_22_000001_create_security_events_table', 2),
(5, '2026_12_26_000001_create_site_titles_table', 3),
(6, '2026_12_26_000002_remove_ai_conversation_tables', 3),
(7, '2026_12_26_000003_add_site_title_admin_access', 3),
(8, '2026_12_26_000004_add_friend_list_titles', 4),
(9, '2026_12_26_000005_add_profile_details_to_users', 5),
(10, '2026_12_26_000006_create_header_images_table', 6),
(11, '2026_12_26_000007_add_seo_titles', 6);

-- --------------------------------------------------------

--
-- Table structure for table `notes`
--

CREATE TABLE `notes` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `text` varchar(200) NOT NULL,
  `url` varchar(200) NOT NULL,
  `seen` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `notes`
--

INSERT INTO `notes` (`id`, `user_id`, `text`, `url`, `seen`, `created_at`) VALUES
(1, 2, 'Saju liked your post', '/p/2', 1, '2026-12-26 05:35:51'),
(2, 2, 'Saju sent or accepted a friend request', '/u/1', 1, '2026-12-26 07:59:39'),
(3, 2, 'Saju sent or accepted a friend request', '/u/1', 1, '2026-12-26 07:59:45'),
(4, 1, 'Emama accepted your friend request', '/u/2', 1, '2026-12-26 03:11:19');

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(190) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `posts`
--

CREATE TABLE `posts` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `kind` enum('post','story','reel','listing') NOT NULL DEFAULT 'post',
  `space_id` bigint UNSIGNED DEFAULT NULL,
  `price` decimal(12,2) DEFAULT NULL,
  `body` text NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `visibility` enum('public','friends') NOT NULL DEFAULT 'friends',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `posts`
--

INSERT INTO `posts` (`id`, `user_id`, `kind`, `space_id`, `price`, `body`, `image`, `visibility`, `created_at`, `updated_at`) VALUES
(1, 1, 'post', NULL, NULL, '“You Have Failed, Brothers”: Argument Between Retired Army Officers and Dilara Chowdhury.', 'posts/w2EIdp8BR8O9bkPnBLf4wYlhSfcaa64wppL2QfCn.png', 'public', '2026-12-25 23:08:31', '2026-12-26 02:51:28'),
(2, 2, 'post', 2, NULL, 'Written Skills with AI using Complex Sentence.', 'posts/pPAWbSCobVQuO3kVtwqSlqaJ4qNMZzWUVD5dnBxC.png', 'friends', '2026-12-25 23:12:48', '2026-12-25 23:12:48');

-- --------------------------------------------------------

--
-- Table structure for table `security_events`
--

CREATE TABLE `security_events` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `event_type` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `city` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `region` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `country` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `country_code` char(2) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `latitude` decimal(10,7) DEFAULT NULL,
  `longitude` decimal(10,7) DEFAULT NULL,
  `geo_status` varchar(32) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'not_requested',
  `metadata` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `security_events`
--

INSERT INTO `security_events` (`id`, `user_id`, `event_type`, `ip_address`, `user_agent`, `city`, `region`, `country`, `country_code`, `latitude`, `longitude`, `geo_status`, `metadata`, `created_at`, `updated_at`) VALUES
(1, 1, 'login.succeeded', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', NULL, NULL, NULL, NULL, NULL, NULL, 'private_or_reserved', NULL, '2026-12-22 10:17:47', '2026-12-22 10:17:47'),
(2, 1, 'login.succeeded', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', NULL, NULL, NULL, NULL, NULL, NULL, 'private_or_reserved', NULL, '2026-12-23 01:11:37', '2026-12-23 01:11:37'),
(3, 1, 'login.succeeded', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', NULL, NULL, NULL, NULL, NULL, NULL, 'private_or_reserved', NULL, '2026-12-24 09:39:05', '2026-12-24 09:39:05'),
(4, 1, 'login.succeeded', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', NULL, NULL, NULL, NULL, NULL, NULL, 'private_or_reserved', NULL, '2026-12-24 12:39:17', '2026-12-24 12:39:17'),
(5, 1, 'login.succeeded', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', NULL, NULL, NULL, NULL, NULL, NULL, 'private_or_reserved', NULL, '2026-12-24 15:13:36', '2026-12-24 15:13:36'),
(6, 1, 'login.succeeded', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', NULL, NULL, NULL, NULL, NULL, NULL, 'private_or_reserved', NULL, '2026-12-24 15:34:00', '2026-12-24 15:34:00'),
(7, 1, 'login.succeeded', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', NULL, NULL, NULL, NULL, NULL, NULL, 'private_or_reserved', NULL, '2026-12-25 23:04:09', '2026-12-25 23:04:09'),
(8, 1, 'login.succeeded', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', NULL, NULL, NULL, NULL, NULL, NULL, 'private_or_reserved', NULL, '2026-12-25 23:13:54', '2026-12-25 23:13:54'),
(9, 1, 'login.succeeded', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', NULL, NULL, NULL, NULL, NULL, NULL, 'private_or_reserved', NULL, '2026-12-26 01:29:02', '2026-12-26 01:29:02'),
(10, 1, 'login.succeeded', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', NULL, NULL, NULL, NULL, NULL, NULL, 'private_or_reserved', NULL, '2026-12-26 02:50:43', '2026-12-26 02:50:43'),
(11, 1, 'login.succeeded', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', NULL, NULL, NULL, NULL, NULL, NULL, 'private_or_reserved', NULL, '2026-12-26 03:06:35', '2026-12-26 03:06:35'),
(12, 2, 'login.succeeded', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', NULL, NULL, NULL, NULL, NULL, NULL, 'private_or_reserved', NULL, '2026-12-26 03:11:12', '2026-12-26 03:11:12'),
(13, 1, 'login.succeeded', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', NULL, NULL, NULL, NULL, NULL, NULL, 'private_or_reserved', NULL, '2026-12-26 05:10:27', '2026-12-26 05:10:27'),
(14, 1, 'login.succeeded', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', NULL, NULL, NULL, NULL, NULL, NULL, 'private_or_reserved', NULL, '2026-12-26 05:21:49', '2026-12-26 05:21:49'),
(15, 2, 'login.succeeded', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', NULL, NULL, NULL, NULL, NULL, NULL, 'private_or_reserved', NULL, '2026-12-26 06:31:52', '2026-12-26 06:31:52');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text,
  `payload` longtext NOT NULL,
  `last_activity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('lxJcRaPcTbKv7MuQPaKlmI7EXHPVUrD2ikJbMwx9', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJalY2YkZKTmQwdHZiR3BWUzNsYVpWcEVSUzlyT0djOVBTSXNJblpoYkhWbElqb2lLMDQ0ZUhWNFVHMUNaVko1TW1KaGIxSkJMMlJYUjFCS1VFcEtSMDFQUkVac1luUXdjV05aUTBRMlRUTjJia3hsUTFoVVUzSnRXWEZ3ZEZaeVRWZGxkVzlwV0RrNFQzQlRaVGxTVWs1MGFXMDVhRVpYU1hrelZsTnVkRXQwYkhkbE1uSnNaVVpxTWxRelJqSjVRVUZ3T1ZVeU9YUkViVEpuZEdKU1pIQldhREpWY1U5WGJURkJOamxVVFU5MFpEZzVlbEJVYkdab1dFOUpNM1IwWTJSeWFsQnNaVlJZVnpWS2JqSmFSVUZOWjNOd1NIcGhWVmh2VjBKR2FFMTRlVEZpV2tScE5FdEpRMjF2ZGpoMGRGb3dhVTU2UkRZMWEzTkRURkJSYkVSU1ptTnFaRUZoTlhGMVUwVjNhejBpTENKdFlXTWlPaUk0TjJFeFpUVmlNemN4T1Rjek16ZGlNekl6TkRaaE1EZ3dabVV6WlRjeFpHTTNOMlk0WW1FeVlUUTFOMlpoTURZMk56RmlNV1U1T1RSalpEUm1NekZtSWl3aWRHRm5Jam9pSW4wPQ==', 1798288915),
('wVKCkdvYG7xA49t3PEUoMVvaglHHeparFwwejQkh', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'ZXlKcGRpSTZJbm94YzNOalowNDBPSEJCUzBkRFprNXJWVUpOVkVFOVBTSXNJblpoYkhWbElqb2lUbTB2WjJwaFpUUldkbXBSZEdJelpIb3paV2xYUXk5T2EyUk1RMmhUVDNWc2RqY3ZVa0psU3pSRWIwRklZbEpMTkdwV1IwNUdSR3N3VkhoUFMyOUxlV1Z6Wnk5aWRTdHdWa2MyVUZSS1RHdFNhVWMySzNGWFdrNTZTVEp1Ym5aSVlXczJiaXRYYlRGUmIybzBlRmRZWW01SU5EazNUbmw2ZW5nMllVNDVaVkI1UjI1NlpqWkpNelpoYkVkMVltSjROR1JKWXpOcmVUSlZXVGxDVVZsbldVRXphRGd3WlhOS2IyZFNibUpHVWxOQ2JuUlJOWFpVYUZKbEwySjRTR2RqZDI4M016ZEtUaXRFYlZWSVQyTXJTa2RUTDFwSmVWTklaWEJzVDFOMFpHcExSbHBEU21aQk5uWnNMMGxpVjNZeVFuSlpkQzkzUjFReVkyNTVWWFZKWjI1aWFXTkdjRTFEYWxCdFJrdHdkbkZCTlRObmJDdEdjRkpYZGxKSU1tbFNNMFoyWlROck4xbFNTSE51UnpkYU5XVnRXVzlSWmtKSlIyUXZaRGhEVVV4RGJXZDBXWGRpT1dNMVZrbEZaMFZsYm5GeFNYcFpjRXRPTTFsR2NuaGtTMUpwVEdjeFN6QTBNVTAxUXpOcFNFVkdSSE5PWlhWUVkwUm1WRzFVWmxCeFN6Sm1WVE5SZVZSV1UyVmxhRGhQVW5wbFpucDZRVDA5SWl3aWJXRmpJam9pWlRKa05qQmhZalEwTTJObFpqWXdaV013TUdRME16WmlNekkyWkRCaU9XUTJNR0l3TTJJelptTmtZV0U1TW1Rd1ptRTBaREV3WkdJd1lXUTROVEZtT1NJc0luUmhaeUk2SWlKOQ==', 1798283446);

-- --------------------------------------------------------

--
-- Table structure for table `site_titles`
--

CREATE TABLE `site_titles` (
  `id` bigint UNSIGNED NOT NULL,
  `slug` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `locale` varchar(8) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'bn',
  `value` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `site_titles`
--

INSERT INTO `site_titles` (`id`, `slug`, `locale`, `value`, `created_at`, `updated_at`) VALUES
(1, 'site.name', 'bn', 'Adda', '2026-12-25 23:03:05', '2026-12-25 23:03:05'),
(2, 'site.tagline', 'bn', 'বাংলাদেশের আড্ডা', '2026-12-25 23:03:05', '2026-12-25 23:03:05'),
(3, 'site.footer_tagline', 'bn', 'কথা বলুন, গল্প ভাগ করুন, আপনজন খুঁজে নিন।', '2026-12-25 23:03:05', '2026-12-25 23:03:05'),
(4, 'site.footer_location', 'bn', 'বাংলাদেশ থেকে, সবার জন্য', '2026-12-25 23:03:05', '2026-12-25 23:03:05'),
(5, 'nav.about', 'bn', 'পরিচিতি', '2026-12-25 23:03:05', '2026-12-25 23:03:05'),
(6, 'nav.destinations', 'bn', 'বাংলাদেশ', '2026-12-25 23:03:05', '2026-12-25 23:03:05'),
(7, 'nav.login', 'bn', 'প্রবেশ করুন', '2026-12-25 23:03:05', '2026-12-25 23:03:05'),
(8, 'nav.feed', 'bn', 'ফিড', '2026-12-25 23:03:05', '2026-12-25 23:03:05'),
(9, 'nav.reels', 'bn', 'রিলস', '2026-12-25 23:03:05', '2026-12-25 23:03:05'),
(10, 'nav.market', 'bn', 'মার্কেট', '2026-12-25 23:03:05', '2026-12-25 23:03:05'),
(11, 'nav.spaces', 'bn', 'কমিউনিটি', '2026-12-25 23:03:05', '2026-12-25 23:03:05'),
(12, 'nav.live', 'bn', 'লাইভ', '2026-12-25 23:03:05', '2026-12-25 23:03:05'),
(13, 'nav.notifications', 'bn', 'নোটিফিকেশন', '2026-12-25 23:03:05', '2026-12-25 23:03:05'),
(14, 'nav.security', 'bn', 'নিরাপত্তা', '2026-12-25 23:03:05', '2026-12-25 23:03:05'),
(15, 'nav.profile', 'bn', 'প্রোফাইল', '2026-12-25 23:03:05', '2026-12-25 23:03:05'),
(16, 'nav.logout', 'bn', 'লগ আউট', '2026-12-25 23:03:05', '2026-12-25 23:03:05'),
(17, 'nav.site_titles', 'bn', 'শিরোনাম সম্পাদনা', '2026-12-25 23:03:05', '2026-12-25 23:03:05'),
(18, 'landing.page_title', 'bn', 'বাংলাদেশের আড্ডা', '2026-12-25 23:03:05', '2026-12-25 23:03:05'),
(19, 'landing.hero.kicker', 'bn', 'বাংলাদেশকে ঘিরে, মানুষের জন্য', '2026-12-25 23:03:05', '2026-12-25 23:03:05'),
(20, 'landing.hero.title_first', 'bn', 'গল্পের টানে,', '2026-12-25 23:03:05', '2026-12-25 23:03:05'),
(21, 'landing.hero.title_second', 'bn', 'আড্ডার ঠিকানায়।', '2026-12-25 23:03:05', '2026-12-25 23:03:05'),
(22, 'landing.hero.description', 'bn', 'নিজের মানুষদের খুঁজে নিন, প্রতিদিনের গল্প ভাগ করুন, আর বাংলাদেশের নানা প্রান্তের সঙ্গে যুক্ত থাকুন।', '2026-12-25 23:03:05', '2026-12-25 23:03:05'),
(23, 'landing.hero.cta', 'bn', 'আপনার আড্ডা শুরু করুন', '2026-12-25 23:03:05', '2026-12-25 23:03:05'),
(24, 'landing.hero.discover', 'bn', 'আরও জানুন', '2026-12-25 23:03:05', '2026-12-25 23:03:05'),
(25, 'landing.hero.footnote', 'bn', 'পরিচিত মানুষ, নতুন গল্প, এক উষ্ণ কমিউনিটি', '2026-12-25 23:03:05', '2026-12-25 23:03:05'),
(26, 'landing.hero.index', 'bn', 'বাংলাদেশের গল্প', '2026-12-25 23:03:05', '2026-12-25 23:03:05'),
(27, 'landing.welcome.kicker', 'bn', 'Adda-তে স্বাগতম', '2026-12-25 23:03:05', '2026-12-25 23:03:05'),
(28, 'landing.welcome.title_first', 'bn', 'কথা হোক আপন ভাষায়,', '2026-12-25 23:03:05', '2026-12-25 23:03:05'),
(29, 'landing.welcome.title_second', 'bn', 'সম্পর্ক থাকুক আপনজনের।', '2026-12-25 23:03:05', '2026-12-25 23:03:05'),
(30, 'landing.welcome.description', 'bn', 'Adda হলো বন্ধুত্ব, কমিউনিটি আর নিজের মতো করে গল্প বলার একটি সহজ জায়গা। বন্ধুদের সঙ্গে যুক্ত হোন, ছবি-ভিডিও ভাগ করুন, আপনার আগ্রহের গ্রুপে যোগ দিন—সবকিছু বাংলার প্রাণখোলা আন্তরিকতায়।', '2026-12-25 23:03:05', '2026-12-25 23:03:05'),
(31, 'landing.features.kicker', 'bn', 'এক আড্ডায় অনেক কিছু', '2026-12-25 23:03:05', '2026-12-25 23:03:05'),
(32, 'landing.features.title_first', 'bn', 'আপনার জগত,', '2026-12-25 23:03:05', '2026-12-25 23:03:05'),
(33, 'landing.features.title_second', 'bn', 'আপনার মানুষের সঙ্গে।', '2026-12-25 23:03:05', '2026-12-25 23:03:05'),
(34, 'landing.features.description', 'bn', 'বন্ধুদের খবর থেকে নতুন কমিউনিটি—Adda-তে আপনার পছন্দের সব কথোপকথন একসঙ্গে।', '2026-12-25 23:03:05', '2026-12-25 23:03:05'),
(35, 'landing.feature.friends', 'bn', 'বন্ধুদের সঙ্গে থাকুন', '2026-12-25 23:03:05', '2026-12-25 23:03:05'),
(36, 'landing.feature.community', 'bn', 'নিজের কমিউনিটি গড়ুন', '2026-12-25 23:03:05', '2026-12-25 23:03:05'),
(37, 'landing.feature.chat', 'bn', 'কথা বলুন সরাসরি', '2026-12-25 23:03:05', '2026-12-25 23:03:05'),
(38, 'landing.feature.discover', 'bn', 'নতুন কিছু আবিষ্কার করুন', '2026-12-25 23:03:05', '2026-12-25 23:03:05'),
(39, 'landing.feature.friends_description', 'bn', 'পোস্ট, ছবি আর ছোট ছোট মুহূর্তে দিনটা ভাগ করে নিন।', '2026-12-25 23:03:05', '2026-12-25 23:03:05'),
(40, 'landing.feature.community_description', 'bn', 'আগ্রহের মানুষদের নিয়ে গ্রুপ ও পেজে একসঙ্গে হন।', '2026-12-25 23:03:05', '2026-12-25 23:03:05'),
(41, 'landing.feature.chat_description', 'bn', 'প্রিয় মানুষদের সঙ্গে ব্যক্তিগত চ্যাটে যোগাযোগ রাখুন।', '2026-12-25 23:03:05', '2026-12-25 23:03:05'),
(42, 'landing.feature.discover_description', 'bn', 'রিলস, লাইভ আর শেয়ার করা গল্পে খুঁজে নিন নতুন অনুপ্রেরণা।', '2026-12-25 23:03:05', '2026-12-25 23:03:05'),
(43, 'landing.places.kicker', 'bn', 'আমাদের বাংলাদেশ', '2026-12-25 23:03:05', '2026-12-25 23:03:05'),
(44, 'landing.places.title_first', 'bn', 'এ দেশের গল্প', '2026-12-25 23:03:05', '2026-12-25 23:03:05'),
(45, 'landing.places.title_second', 'bn', 'কখনো ফুরোয় না।', '2026-12-25 23:03:05', '2026-12-25 23:03:05'),
(46, 'landing.places.description', 'bn', 'সমুদ্রের ঢেউ থেকে নদীর বুক, ইতিহাসের ইট থেকে বনের সবুজ—বাংলাদেশের প্রতিটি প্রান্তেই লুকিয়ে আছে ভাগ করে নেওয়ার মতো গল্প।', '2026-12-25 23:03:05', '2026-12-25 23:03:05'),
(47, 'landing.places.credit', 'bn', 'ছবিগুলো Wikimedia Commons থেকে, সংশ্লিষ্ট Creative Commons লাইসেন্সে ব্যবহৃত।', '2026-12-25 23:03:05', '2026-12-25 23:03:05'),
(48, 'landing.places.credits_link', 'bn', 'ছবির স্বীকৃতি ও লাইসেন্স', '2026-12-25 23:03:05', '2026-12-25 23:03:05'),
(49, 'landing.join.kicker', 'bn', 'আপনার আড্ডার জায়গা', '2026-12-25 23:03:05', '2026-12-25 23:03:05'),
(50, 'landing.join.title_first', 'bn', 'একটা হ্যালো থেকেই', '2026-12-25 23:03:05', '2026-12-25 23:03:05'),
(51, 'landing.join.title_second', 'bn', 'শুরু হোক নতুন গল্প।', '2026-12-25 23:03:05', '2026-12-25 23:03:05'),
(52, 'landing.join.description', 'bn', 'বন্ধুদের সঙ্গে যুক্ত হোন, নিজের কমিউনিটি গড়ুন, আর Adda-তে প্রতিদিনের গল্প ভাগ করুন।', '2026-12-25 23:03:05', '2026-12-25 23:03:05'),
(53, 'landing.join.cta', 'bn', 'চলুন, শুরু করি', '2026-12-25 23:03:05', '2026-12-25 23:03:05'),
(54, 'landing.destination.cox.title', 'bn', 'Cox’s Bazar', '2026-12-25 23:03:05', '2026-12-25 23:03:05'),
(55, 'landing.destination.cox.region', 'bn', 'চট্টগ্রাম বিভাগ', '2026-12-25 23:03:05', '2026-12-25 23:03:05'),
(56, 'landing.destination.cox.description', 'bn', 'সমুদ্র, সোনালি বালু আর দিগন্তজোড়া আকাশ—বাংলাদেশের উপকূলের এক অনন্য গল্প।', '2026-12-25 23:03:05', '2026-12-25 23:03:05'),
(57, 'landing.destination.lalbagh.title', 'bn', 'লালবাগ কেল্লা', '2026-12-25 23:03:05', '2026-12-25 23:03:05'),
(58, 'landing.destination.lalbagh.region', 'bn', 'পুরান ঢাকা', '2026-12-25 23:03:05', '2026-12-25 23:03:05'),
(59, 'landing.destination.lalbagh.description', 'bn', 'মুঘল স্থাপত্য, ইতিহাস আর পুরান ঢাকার প্রাণ—অতীতের সঙ্গে বর্তমানের দেখা।', '2026-12-25 23:03:05', '2026-12-25 23:03:05'),
(60, 'landing.destination.ratargul.title', 'bn', 'রাতারগুল', '2026-12-25 23:03:05', '2026-12-25 23:03:05'),
(61, 'landing.destination.ratargul.region', 'bn', 'সিলেট', '2026-12-25 23:03:05', '2026-12-25 23:03:05'),
(62, 'landing.destination.ratargul.description', 'bn', 'জল, বন আর নৌকার নীরব ছন্দে বাংলাদেশের সবুজ প্রকৃতির এক আশ্চর্য অধ্যায়।', '2026-12-25 23:03:05', '2026-12-25 23:03:05'),
(63, 'landing.destination.padma.title', 'bn', 'পদ্মার পাড়', '2026-12-25 23:03:05', '2026-12-25 23:03:05'),
(64, 'landing.destination.padma.region', 'bn', 'বাংলাদেশ', '2026-12-25 23:03:05', '2026-12-25 23:03:05'),
(65, 'landing.destination.padma.description', 'bn', 'নদী, নৌকা আর বিস্তৃত আকাশে বয়ে চলে বাংলার প্রতিদিনের জীবন।', '2026-12-25 23:03:05', '2026-12-25 23:03:05'),
(66, 'auth.page_title', 'bn', 'প্রবেশ করুন', '2026-12-25 23:03:05', '2026-12-25 23:03:05'),
(67, 'auth.visual.kicker', 'bn', 'বাংলাদেশের গল্প, আপনার ভাষায়', '2026-12-25 23:03:05', '2026-12-25 23:03:05'),
(68, 'auth.visual.title_first', 'bn', 'দূরত্ব কমুক,', '2026-12-25 23:03:05', '2026-12-25 23:03:05'),
(69, 'auth.visual.title_second', 'bn', 'আড্ডা জমুক।', '2026-12-25 23:03:05', '2026-12-25 23:03:05'),
(70, 'auth.visual.description', 'bn', 'নিজের মানুষদের সঙ্গে থাকুন—দেশের যেখানেই থাকুন না কেন।', '2026-12-25 23:03:05', '2026-12-25 23:03:05'),
(71, 'auth.welcome', 'bn', 'আপনার কমিউনিটিতে স্বাগতম', '2026-12-25 23:03:05', '2026-12-25 23:03:05'),
(72, 'auth.title', 'bn', 'আড্ডায় যোগ দিন', '2026-12-25 23:03:05', '2026-12-25 23:03:05'),
(73, 'auth.description', 'bn', 'প্রবেশ করুন অথবা নতুন অ্যাকাউন্ট খুলুন।', '2026-12-25 23:03:05', '2026-12-25 23:03:05'),
(74, 'auth.email', 'bn', 'ইমেইল', '2026-12-25 23:03:05', '2026-12-25 23:03:05'),
(75, 'auth.password', 'bn', 'পাসওয়ার্ড', '2026-12-25 23:03:05', '2026-12-25 23:03:05'),
(76, 'auth.login_cta', 'bn', 'প্রবেশ করুন', '2026-12-25 23:03:05', '2026-12-25 23:03:05'),
(77, 'auth.forgot_password', 'bn', 'পাসওয়ার্ড ভুলে গেছেন?', '2026-12-25 23:03:05', '2026-12-25 23:03:05'),
(78, 'auth.signup_prompt', 'bn', 'অথবা নতুন করে শুরু করুন', '2026-12-25 23:03:05', '2026-12-25 23:03:05'),
(79, 'auth.name', 'bn', 'আপনার নাম', '2026-12-25 23:03:05', '2026-12-25 23:03:05'),
(80, 'auth.signup_cta', 'bn', 'নতুন অ্যাকাউন্ট তৈরি করুন', '2026-12-25 23:03:05', '2026-12-25 23:03:05'),
(81, 'auth.privacy', 'bn', 'আপনার অ্যাকাউন্ট সুরক্ষিত রাখতে শক্তিশালী পাসওয়ার্ড ব্যবহার করুন।', '2026-12-25 23:03:05', '2026-12-25 23:03:05'),
(82, 'feed.page_title', 'bn', 'বন্ধুদের আড্ডা', '2026-12-25 23:03:05', '2026-12-25 23:03:05'),
(83, 'feed.kicker', 'bn', 'আপনার কমিউনিটি', '2026-12-25 23:03:05', '2026-12-25 23:03:05'),
(84, 'feed.description', 'bn', 'নতুন পোস্ট, গল্প আর বন্ধুদের আপডেট একসঙ্গে দেখুন।', '2026-12-25 23:03:05', '2026-12-25 23:03:05'),
(85, 'feed.search', 'bn', 'নামের মাধ্যমে খুঁজুন', '2026-12-25 23:03:05', '2026-12-25 23:03:05'),
(86, 'feed.stories', 'bn', 'গল্প', '2026-12-25 23:03:05', '2026-12-25 23:03:05'),
(87, 'security.page_title', 'bn', 'অ্যাকাউন্ট নিরাপত্তা', '2026-12-25 23:03:05', '2026-12-25 23:03:05'),
(88, 'security.heading', 'bn', 'নিরাপত্তা ও সাম্প্রতিক প্রবেশ', '2026-12-25 23:03:05', '2026-12-25 23:03:05'),
(89, 'security.description', 'bn', 'অ্যাকাউন্ট সুরক্ষিত রাখুন এবং আপনার সফল প্রবেশের আনুমানিক অবস্থান দেখুন।', '2026-12-25 23:03:05', '2026-12-25 23:03:05'),
(90, 'security.two_factor', 'bn', 'দুই-ধাপ যাচাইকরণ', '2026-12-25 23:03:05', '2026-12-25 23:03:05'),
(91, 'security.map_title', 'bn', 'প্রবেশের আনুমানিক অবস্থান', '2026-12-25 23:03:05', '2026-12-25 23:03:05'),
(92, 'security.history', 'bn', 'প্রবেশের ইতিহাস', '2026-12-25 23:03:05', '2026-12-25 23:03:05'),
(93, 'security.monitoring', 'bn', 'Wazuh ও XDR পর্যবেক্ষণ', '2026-12-25 23:03:05', '2026-12-25 23:03:05'),
(94, 'page.reset_password', 'bn', 'পাসওয়ার্ড রিসেট', '2026-12-25 23:03:05', '2026-12-25 23:03:05'),
(95, 'page.challenge', 'bn', 'আপনার কোড লিখুন', '2026-12-25 23:03:05', '2026-12-25 23:03:05'),
(96, 'page.forgot_password', 'bn', 'পাসওয়ার্ড ভুলে গেছেন?', '2026-12-25 23:03:05', '2026-12-25 23:03:05'),
(97, 'page.spaces', 'bn', 'গ্রুপ ও পেজ', '2026-12-25 23:03:05', '2026-12-25 23:03:05'),
(98, 'page.post', 'bn', 'পোস্ট', '2026-12-25 23:03:05', '2026-12-25 23:03:05'),
(99, 'page.reels', 'bn', 'রিলস', '2026-12-25 23:03:05', '2026-12-25 23:03:05'),
(100, 'page.market', 'bn', 'মার্কেটপ্লেস', '2026-12-25 23:03:05', '2026-12-25 23:03:05'),
(101, 'page.live', 'bn', 'লাইভ ভিডিও', '2026-12-25 23:03:05', '2026-12-25 23:03:05'),
(102, 'page.live.description', 'bn', 'একটি রুম শুরু করুন, তারপর তার লিংক পোস্ট বা চ্যাটে শেয়ার করুন।', '2026-12-25 23:03:05', '2026-12-25 23:03:05'),
(103, 'page.live.start', 'bn', 'লাইভ রুম শুরু করুন', '2026-12-25 23:03:05', '2026-12-25 23:03:05'),
(104, 'page.notifications', 'bn', 'নোটিফিকেশন', '2026-12-25 23:03:05', '2026-12-25 23:03:05'),
(105, 'page.profile', 'bn', 'প্রোফাইল', '2026-12-25 23:03:05', '2026-12-25 23:03:05'),
(106, 'page.chat', 'bn', 'চ্যাট', '2026-12-25 23:03:05', '2026-12-25 23:03:05'),
(107, 'page.publish', 'bn', 'পোস্ট প্রকাশ করুন', '2026-12-25 23:03:05', '2026-12-25 23:03:05'),
(108, 'admin.site_titles', 'bn', 'শিরোনাম সম্পাদনা', '2026-12-25 23:03:05', '2026-12-25 23:03:05'),
(109, 'admin.site_titles.description', 'bn', 'ওয়েবসাইটের শিরোনাম ও নেভিগেশন লেখা এখানে সম্পাদনা করুন।', '2026-12-25 23:03:05', '2026-12-25 23:03:05'),
(110, 'admin.site_titles.save', 'bn', 'সব শিরোনাম সংরক্ষণ করুন', '2026-12-25 23:03:05', '2026-12-25 23:03:05'),
(111, 'nav.friends', 'bn', 'বন্ধু', '2026-12-26 02:47:47', '2026-12-26 02:47:47'),
(112, 'page.friends', 'bn', 'বন্ধু তালিকা', '2026-12-26 02:47:47', '2026-12-26 02:47:47'),
(115, 'seo.title', 'bn', 'Adda – বাংলাদেশের আড্ডা | বন্ধু, গল্প ও কমিউনিটি', '2026-12-26 11:23:20', '2026-12-26 11:23:20'),
(116, 'seo.description', 'bn', 'Adda বাংলাদেশের সামাজিক আড্ডা। বন্ধুদের সঙ্গে যুক্ত হোন, ছবি ও ভিডিও শেয়ার করুন, গ্রুপ ও পেজে নিজের কমিউনিটি গড়ুন।', '2026-12-26 11:23:20', '2026-12-26 11:23:20');

-- --------------------------------------------------------

--
-- Table structure for table `spaces`
--

CREATE TABLE `spaces` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `type` enum('group','page') NOT NULL,
  `name` varchar(80) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `spaces`
--

INSERT INTO `spaces` (`id`, `user_id`, `type`, `name`, `created_at`, `updated_at`) VALUES
(1, 1, 'page', 'Stationary', '2026-12-22 09:27:07', NULL),
(2, 2, 'page', 'English', '2026-12-25 23:10:07', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `space_user`
--

CREATE TABLE `space_user` (
  `space_id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `space_user`
--

INSERT INTO `space_user` (`space_id`, `user_id`) VALUES
(1, 1),
(1, 2),
(2, 2);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(80) NOT NULL,
  `email` varchar(190) NOT NULL,
  `password` varchar(255) NOT NULL,
  `bio` varchar(200) DEFAULT NULL,
  `two_factor_secret` text,
  `two_factor_codes` text,
  `two_factor_at` bigint DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `is_admin` tinyint(1) NOT NULL DEFAULT '0',
  `avatar` varchar(255) DEFAULT NULL,
  `mobile` varchar(20) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `birth_date` date DEFAULT NULL,
  `gender` varchar(10) DEFAULT NULL,
  `details_visibility` varchar(10) NOT NULL DEFAULT 'private'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `bio`, `two_factor_secret`, `two_factor_codes`, `two_factor_at`, `remember_token`, `created_at`, `updated_at`, `is_admin`, `avatar`, `mobile`, `address`, `birth_date`, `gender`, `details_visibility`) VALUES
(1, 'Md. Julfikar Ali Saju Sarker', 'esaju.cse@gmail.com', '$2y$12$5EGbmqoPLr3q0ad7CB9DQ.y1GV/fc5XSo2w5oU.HfZDSGWGvnFY1W', 'Laravel Web Developer specializing in Laravel, and MySQL. Experienced in developing responsive, secure, and database-driven web application.', NULL, NULL, NULL, NULL, '2026-12-22 09:12:11', '2026-12-26 03:10:26', 0, 'avatars/LhxcRK4yFcRPMd31Kh5uJbftaoVidlEjG5xIZCPa.png', '01799549404', 'Aftabnagar, Badda, Dhaka-1212.', '1994-02-02', 'male', 'friends'),
(2, 'Emama', 'emama.dpr@gmail.com', '$2y$12$Z6xIBm6sv12Nb2kSPazOX.PHOKHBRwlFI6KiBjQdskZnftsAVFTca', NULL, NULL, NULL, NULL, NULL, '2026-12-25 23:09:21', '2026-12-25 23:09:21', 0, NULL, NULL, NULL, NULL, NULL, 'private');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indexes for table `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `post_id` (`post_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  ADD KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`);

--
-- Indexes for table `friendships`
--
ALTER TABLE `friendships`
  ADD PRIMARY KEY (`user_id`,`friend_id`),
  ADD KEY `friend_id` (`friend_id`);

--
-- Indexes for table `header_images`
--
ALTER TABLE `header_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `header_images_owner` (`user_id`,`space_id`,`position`),
  ADD KEY `space_id` (`space_id`);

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
-- Indexes for table `likes`
--
ALTER TABLE `likes`
  ADD PRIMARY KEY (`post_id`,`user_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sender_id` (`sender_id`,`receiver_id`),
  ADD KEY `receiver_id` (`receiver_id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `notes`
--
ALTER TABLE `notes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `posts`
--
ALTER TABLE `posts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`,`created_at`),
  ADD KEY `space_id` (`space_id`);

--
-- Indexes for table `security_events`
--
ALTER TABLE `security_events`
  ADD PRIMARY KEY (`id`),
  ADD KEY `security_events_user_id_created_at_index` (`user_id`,`created_at`),
  ADD KEY `security_events_event_type_index` (`event_type`),
  ADD KEY `security_events_ip_address_index` (`ip_address`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `last_activity` (`last_activity`);

--
-- Indexes for table `site_titles`
--
ALTER TABLE `site_titles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `site_titles_slug_locale_unique` (`slug`,`locale`);

--
-- Indexes for table `spaces`
--
ALTER TABLE `spaces`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `space_user`
--
ALTER TABLE `space_user`
  ADD PRIMARY KEY (`space_id`,`user_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `comments`
--
ALTER TABLE `comments`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `header_images`
--
ALTER TABLE `header_images`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `notes`
--
ALTER TABLE `notes`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `posts`
--
ALTER TABLE `posts`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `security_events`
--
ALTER TABLE `security_events`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `site_titles`
--
ALTER TABLE `site_titles`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=119;

--
-- AUTO_INCREMENT for table `spaces`
--
ALTER TABLE `spaces`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `comments`
--
ALTER TABLE `comments`
  ADD CONSTRAINT `comments_ibfk_1` FOREIGN KEY (`post_id`) REFERENCES `posts` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `comments_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `friendships`
--
ALTER TABLE `friendships`
  ADD CONSTRAINT `friendships_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `friendships_ibfk_2` FOREIGN KEY (`friend_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `header_images`
--
ALTER TABLE `header_images`
  ADD CONSTRAINT `header_images_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `header_images_ibfk_2` FOREIGN KEY (`space_id`) REFERENCES `spaces` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `likes`
--
ALTER TABLE `likes`
  ADD CONSTRAINT `likes_ibfk_1` FOREIGN KEY (`post_id`) REFERENCES `posts` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `likes_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `messages`
--
ALTER TABLE `messages`
  ADD CONSTRAINT `messages_ibfk_1` FOREIGN KEY (`sender_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `messages_ibfk_2` FOREIGN KEY (`receiver_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `notes`
--
ALTER TABLE `notes`
  ADD CONSTRAINT `notes_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `posts`
--
ALTER TABLE `posts`
  ADD CONSTRAINT `posts_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `posts_ibfk_2` FOREIGN KEY (`space_id`) REFERENCES `spaces` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `security_events`
--
ALTER TABLE `security_events`
  ADD CONSTRAINT `security_events_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `spaces`
--
ALTER TABLE `spaces`
  ADD CONSTRAINT `spaces_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `space_user`
--
ALTER TABLE `space_user`
  ADD CONSTRAINT `space_user_ibfk_1` FOREIGN KEY (`space_id`) REFERENCES `spaces` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `space_user_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
