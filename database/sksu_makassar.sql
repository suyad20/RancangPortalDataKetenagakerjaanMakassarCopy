-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Nov 30, 2026 at 09:48 AM
-- Server version: 8.4.3
-- PHP Version: 8.3.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `sksu_makassar`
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
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_11_28_060513_add_role_to_users_table', 1),
(5, '2026_11_28_060524_create_submissions_table', 1),
(6, '2026_11_28_060531_create_vacancy_items_table', 1),
(7, '2026_11_28_173044_add_placement_region_to_submissions_table', 2),
(8, '2026_11_30_000001_add_placement_channel_and_status_to_submissions_table', 3),
(9, '2026_11_30_000002_add_pmi_and_bkk_details_to_submissions_table', 4);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('4VnO9xiNUbdQ9bLxw6o4RpaDJBzqTErCXYKlf9nJ', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJBWFZRVWZmUzVSMTJ2ZXFVbHg5bFNCRXVxM3d6QWduV3ZDdGdna2dIIiwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDAiLCJyb3V0ZSI6ImhvbWUifX0=', 1796019160);

-- --------------------------------------------------------

--
-- Table structure for table `submissions`
--

CREATE TABLE `submissions` (
  `id` bigint UNSIGNED NOT NULL,
  `reference_code` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `official_id` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `organization_type` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `report_type` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `organization_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sector` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `district` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sub_district` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `address` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `period_month` varchar(2) COLLATE utf8mb4_unicode_ci NOT NULL,
  `period_year` smallint UNSIGNED NOT NULL,
  `local_workers` int UNSIGNED NOT NULL DEFAULT '0',
  `foreign_workers` int UNSIGNED NOT NULL DEFAULT '0',
  `disabled_workers` int UNSIGNED NOT NULL DEFAULT '0',
  `vacancy_count` int UNSIGNED NOT NULL DEFAULT '0',
  `vacancy_requirements` text COLLATE utf8mb4_unicode_ci,
  `placement_type` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `placement_channel` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `employment_status` varchar(60) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `male_placed` int UNSIGNED NOT NULL DEFAULT '0',
  `female_placed` int UNSIGNED NOT NULL DEFAULT '0',
  `placement_count` int UNSIGNED NOT NULL DEFAULT '0',
  `disability_placed` int UNSIGNED NOT NULL DEFAULT '0',
  `placement_education` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `placement_province` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `placement_regency` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `placement_district` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `placement_sub_district` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `placement_country` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pmi_program` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `p3mi_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pmi_sector_category` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `placement_location` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `study_program` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `graduate_count` int UNSIGNED NOT NULL DEFAULT '0',
  `job_ready_count` int UNSIGNED NOT NULL DEFAULT '0',
  `employed_graduate_count` int UNSIGNED NOT NULL DEFAULT '0',
  `bkk_partner` tinyint(1) NOT NULL DEFAULT '0',
  `bkk_registration_number` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bkk_valid_until` date DEFAULT NULL,
  `bkk_monitoring_checklist` json DEFAULT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `status` enum('submitted','verified','revision') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'submitted',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `submissions`
--

INSERT INTO `submissions` (`id`, `reference_code`, `official_id`, `organization_type`, `report_type`, `organization_name`, `sector`, `district`, `sub_district`, `email`, `phone`, `address`, `period_month`, `period_year`, `local_workers`, `foreign_workers`, `disabled_workers`, `vacancy_count`, `vacancy_requirements`, `placement_type`, `placement_channel`, `employment_status`, `male_placed`, `female_placed`, `placement_count`, `disability_placed`, `placement_education`, `placement_province`, `placement_regency`, `placement_district`, `placement_sub_district`, `placement_country`, `pmi_program`, `p3mi_name`, `pmi_sector_category`, `placement_location`, `study_program`, `graduate_count`, `job_ready_count`, `employed_graduate_count`, `bkk_partner`, `bkk_registration_number`, `bkk_valid_until`, `bkk_monitoring_checklist`, `notes`, `status`, `created_at`, `updated_at`) VALUES
(163, 'SKSU-2026-0001', '7371202600001', 'company', 'placement', 'PT SURI NUSANTARA JAYA', 'Retail & Wholesale Trading', 'Panakkukang', 'Masale', 'hrd1@perusahaan-makassar.co.id', '0411-850001', 'Kawasan Operasional PT SURI NUSANTARA JAYA, Kec. Panakkukang, Kota Makassar', '01', 2026, 120, 0, 0, 0, NULL, 'AKL', 'Visit Perusahaan', 'Kontrak / PKWT', 16, 14, 30, 0, 'SMA/SMK', 'Sulawesi Selatan', 'Kota Makassar', 'Panakkukang', 'Masale', NULL, NULL, NULL, NULL, 'Kel. Masale, Kec. Panakkukang, Kota Makassar, Sulawesi Selatan', NULL, 0, 0, 0, 0, NULL, NULL, NULL, 'Data riil Penempatan 2026 Disnaker Kota Makassar (Visit Perusahaan)', 'verified', '2026-11-30 01:41:50', '2026-11-30 01:41:50'),
(164, 'SKSU-2026-0002', '7371202600002', 'company', 'placement', 'PT. BERKAT SINAR SENTOSA', 'Other Services', 'Tamalanrea', 'Tamalanrea Jaya', 'hrd2@perusahaan-makassar.co.id', '0411-850002', 'Kawasan Operasional PT. BERKAT SINAR SENTOSA, Kec. Tamalanrea, Kota Makassar', '02', 2026, 4, 0, 0, 0, NULL, 'AKL', 'Visit Perusahaan', 'Kontrak / PKWT', 1, 0, 1, 0, 'SMA/SMK', 'Sulawesi Selatan', 'Kota Makassar', 'Tamalanrea', 'Tamalanrea Jaya', NULL, NULL, NULL, NULL, 'Kel. Tamalanrea Jaya, Kec. Tamalanrea, Kota Makassar, Sulawesi Selatan', NULL, 0, 0, 0, 0, NULL, NULL, NULL, 'Data riil Penempatan 2026 Disnaker Kota Makassar (Visit Perusahaan)', 'verified', '2026-11-30 01:41:50', '2026-11-30 01:41:50'),
(165, 'SKSU-2026-0003', '7371202600003', 'company', 'placement', 'PT. MARLION SUKSES SEJAHTERA', 'Transportation & Logistic', 'Biringkanaya', 'Sudiang', 'hrd3@perusahaan-makassar.co.id', '0411-850003', 'Kawasan Operasional PT. MARLION SUKSES SEJAHTERA, Kec. Biringkanaya, Kota Makassar', '03', 2026, 28, 0, 0, 0, NULL, 'AKL', 'Visit Perusahaan', 'Kontrak / PKWT', 7, 0, 7, 0, 'SMA/SMK', 'Sulawesi Selatan', 'Kota Makassar', 'Biringkanaya', 'Sudiang', NULL, NULL, NULL, NULL, 'Kel. Sudiang, Kec. Biringkanaya, Kota Makassar, Sulawesi Selatan', NULL, 0, 0, 0, 0, NULL, NULL, NULL, 'Data riil Penempatan 2026 Disnaker Kota Makassar (Visit Perusahaan)', 'verified', '2026-11-30 01:41:50', '2026-11-30 01:41:50'),
(166, 'SKSU-2026-0004', '7371202600004', 'company', 'placement', 'PT . MULTI PRESTASI', 'Business Process Outsourcing (BPO)', 'Rappocini', 'Banta-Bantaeng', 'hrd4@perusahaan-makassar.co.id', '0411-850004', 'Kawasan Operasional PT . MULTI PRESTASI, Kec. Rappocini, Kota Makassar', '04', 2026, 32, 0, 0, 0, NULL, 'AKL', 'Visit Perusahaan', 'Kontrak / PKWT', 4, 4, 8, 0, 'SMA/SMK', 'Sulawesi Selatan', 'Kota Makassar', 'Rappocini', 'Banta-Bantaeng', NULL, NULL, NULL, NULL, 'Kel. Banta-Bantaeng, Kec. Rappocini, Kota Makassar, Sulawesi Selatan', NULL, 0, 0, 0, 0, NULL, NULL, NULL, 'Data riil Penempatan 2026 Disnaker Kota Makassar (Visit Perusahaan)', 'verified', '2026-11-30 01:41:50', '2026-11-30 01:41:50'),
(167, 'SKSU-2026-0005', '7371202600005', 'company', 'placement', 'PT FOOD BEVERAGES INDONESIA', 'Food & Beverage', 'Makassar', 'Maccini', 'hrd5@perusahaan-makassar.co.id', '0411-850005', 'Kawasan Operasional PT FOOD BEVERAGES INDONESIA, Kec. Makassar, Kota Makassar', '05', 2026, 4, 0, 0, 0, NULL, 'AKL', 'Visit Perusahaan', 'Kontrak / PKWT', 0, 1, 1, 0, 'SMA/SMK', 'Sulawesi Selatan', 'Kota Makassar', 'Makassar', 'Maccini', NULL, NULL, NULL, NULL, 'Kel. Maccini, Kec. Makassar, Kota Makassar, Sulawesi Selatan', NULL, 0, 0, 0, 0, NULL, NULL, NULL, 'Data riil Penempatan 2026 Disnaker Kota Makassar (Visit Perusahaan)', 'verified', '2026-11-30 01:41:50', '2026-11-30 01:41:50'),
(168, 'SKSU-2026-0006', '7371202600006', 'company', 'placement', 'PT DANA KINI FINANCE', 'Banking & Financial Services', 'Ujung Pandang', 'Losari', 'hrd6@perusahaan-makassar.co.id', '0411-850006', 'Kawasan Operasional PT DANA KINI FINANCE, Kec. Ujung Pandang, Kota Makassar', '06', 2026, 4, 0, 0, 0, NULL, 'AKL', 'Visit Perusahaan', 'Kontrak / PKWT', 0, 1, 1, 0, 'SMA/SMK', 'Sulawesi Selatan', 'Kota Makassar', 'Ujung Pandang', 'Losari', NULL, NULL, NULL, NULL, 'Kel. Losari, Kec. Ujung Pandang, Kota Makassar, Sulawesi Selatan', NULL, 0, 0, 0, 0, NULL, NULL, NULL, 'Data riil Penempatan 2026 Disnaker Kota Makassar (Visit Perusahaan)', 'verified', '2026-11-30 01:41:50', '2026-11-30 01:41:50'),
(169, 'SKSU-2026-0007', '7371202600007', 'company', 'placement', 'PT HOME CENTER INDONESIA RETAIL', 'Retail & Wholesale Trading', 'Tamalate', 'Tanjung Merdeka', 'hrd7@perusahaan-makassar.co.id', '0411-850007', 'Kawasan Operasional PT HOME CENTER INDONESIA RETAIL, Kec. Tamalate, Kota Makassar', '07', 2026, 4, 0, 0, 0, NULL, 'AKL', 'Visit Perusahaan', 'Kontrak / PKWT', 1, 0, 1, 0, 'S1', 'Sulawesi Selatan', 'Kota Makassar', 'Tamalate', 'Tanjung Merdeka', NULL, NULL, NULL, NULL, 'Kel. Tanjung Merdeka, Kec. Tamalate, Kota Makassar, Sulawesi Selatan', NULL, 0, 0, 0, 0, NULL, NULL, NULL, 'Data riil Penempatan 2026 Disnaker Kota Makassar (Visit Perusahaan)', 'verified', '2026-11-30 01:41:50', '2026-11-30 01:41:50'),
(170, 'SKSU-2026-0008', '7371202600008', 'company', 'placement', 'PT. NUSANTARA SAKTI GROUP', 'Automotive & Component', 'Mariso', 'Panambungan', 'hrd8@perusahaan-makassar.co.id', '0411-850008', 'Kawasan Operasional PT. NUSANTARA SAKTI GROUP, Kec. Mariso, Kota Makassar', '08', 2026, 116, 0, 0, 0, NULL, 'AKL', 'Visit Perusahaan', 'Kontrak / PKWT', 17, 12, 29, 0, 'S1', 'Sulawesi Selatan', 'Kota Makassar', 'Mariso', 'Panambungan', NULL, NULL, NULL, NULL, 'Kel. Panambungan, Kec. Mariso, Kota Makassar, Sulawesi Selatan', NULL, 0, 0, 0, 0, NULL, NULL, NULL, 'Data riil Penempatan 2026 Disnaker Kota Makassar (Visit Perusahaan)', 'verified', '2026-11-30 01:41:50', '2026-11-30 01:41:50'),
(171, 'SKSU-2026-0009', '7371202600009', 'company', 'placement', 'M REGENCY HOTEL', 'Hospitality, Travel & Tourism', 'Manggala', 'Antang', 'hrd9@perusahaan-makassar.co.id', '0411-850009', 'Kawasan Operasional M REGENCY HOTEL, Kec. Manggala, Kota Makassar', '09', 2026, 24, 0, 0, 0, NULL, 'AKL', 'Visit Perusahaan', 'Kontrak / PKWT', 3, 3, 6, 0, 'SMA/SMK', 'Sulawesi Selatan', 'Kota Makassar', 'Manggala', 'Antang', NULL, NULL, NULL, NULL, 'Kel. Antang, Kec. Manggala, Kota Makassar, Sulawesi Selatan', NULL, 0, 0, 0, 0, NULL, NULL, NULL, 'Data riil Penempatan 2026 Disnaker Kota Makassar (Visit Perusahaan)', 'verified', '2026-11-30 01:41:50', '2026-11-30 01:41:50'),
(172, 'SKSU-2026-0010', '7371202600010', 'company', 'placement', 'PT. KEISHA GLOW MAKASSAR', 'Healthcare & Pharmaceutical', 'Wajo', 'Pattunuang', 'hrd10@perusahaan-makassar.co.id', '0411-850010', 'Kawasan Operasional PT. KEISHA GLOW MAKASSAR, Kec. Wajo, Kota Makassar', '01', 2026, 12, 0, 0, 0, NULL, 'AKL', 'Visit Perusahaan', 'Kontrak / PKWT', 0, 3, 3, 0, 'D3', 'Sulawesi Selatan', 'Kota Makassar', 'Wajo', 'Pattunuang', NULL, NULL, NULL, NULL, 'Kel. Pattunuang, Kec. Wajo, Kota Makassar, Sulawesi Selatan', NULL, 0, 0, 0, 0, NULL, NULL, NULL, 'Data riil Penempatan 2026 Disnaker Kota Makassar (Visit Perusahaan)', 'verified', '2026-11-30 01:41:50', '2026-11-30 01:41:50'),
(173, 'SKSU-2026-0011', '7371202600011', 'company', 'placement', 'HOTEL MELIA MAKASSAR', 'Hospitality, Travel & Tourism', 'Panakkukang', 'Masale', 'hrd11@perusahaan-makassar.co.id', '0411-850011', 'Kawasan Operasional HOTEL MELIA MAKASSAR, Kec. Panakkukang, Kota Makassar', '02', 2026, 20, 0, 0, 0, NULL, 'AKL', 'Visit Perusahaan', 'Kontrak / PKWT', 5, 0, 5, 0, 'SMA/SMK', 'Sulawesi Selatan', 'Kota Makassar', 'Panakkukang', 'Masale', NULL, NULL, NULL, NULL, 'Kel. Masale, Kec. Panakkukang, Kota Makassar, Sulawesi Selatan', NULL, 0, 0, 0, 0, NULL, NULL, NULL, 'Data riil Penempatan 2026 Disnaker Kota Makassar (Visit Perusahaan)', 'verified', '2026-11-30 01:41:50', '2026-11-30 01:41:50'),
(174, 'SKSU-2026-0012', '7371202600012', 'company', 'placement', 'BANK SINARMAS', 'Banking & Financial Services', 'Tamalanrea', 'Tamalanrea Jaya', 'hrd12@perusahaan-makassar.co.id', '0411-850012', 'Kawasan Operasional BANK SINARMAS, Kec. Tamalanrea, Kota Makassar', '03', 2026, 12, 0, 0, 0, NULL, 'AKL', 'Visit Perusahaan', 'Kontrak / PKWT', 2, 1, 3, 0, 'S1', 'Sulawesi Selatan', 'Kota Makassar', 'Tamalanrea', 'Tamalanrea Jaya', NULL, NULL, NULL, NULL, 'Kel. Tamalanrea Jaya, Kec. Tamalanrea, Kota Makassar, Sulawesi Selatan', NULL, 0, 0, 0, 0, NULL, NULL, NULL, 'Data riil Penempatan 2026 Disnaker Kota Makassar (Visit Perusahaan)', 'verified', '2026-11-30 01:41:50', '2026-11-30 01:41:50'),
(175, 'SKSU-2026-0013', '7371202600013', 'company', 'placement', 'PT. FEDERAL INTERNATIONAL FINANCE', 'Banking & Financial Services', 'Biringkanaya', 'Sudiang', 'hrd13@perusahaan-makassar.co.id', '0411-850013', 'Kawasan Operasional PT. FEDERAL INTERNATIONAL FINANCE, Kec. Biringkanaya, Kota Makassar', '04', 2026, 40, 0, 0, 0, NULL, 'AKL', 'Visit Perusahaan', 'Kontrak / PKWT', 8, 2, 10, 0, 'S1', 'Sulawesi Selatan', 'Kota Makassar', 'Biringkanaya', 'Sudiang', NULL, NULL, NULL, NULL, 'Kel. Sudiang, Kec. Biringkanaya, Kota Makassar, Sulawesi Selatan', NULL, 0, 0, 0, 0, NULL, NULL, NULL, 'Data riil Penempatan 2026 Disnaker Kota Makassar (Visit Perusahaan)', 'verified', '2026-11-30 01:41:50', '2026-11-30 01:41:50'),
(176, 'SKSU-2026-0014', '7371202600014', 'company', 'placement', 'PT. PERMODALAN NASIONAL MADANI', 'Banking & Financial Services', 'Rappocini', 'Banta-Bantaeng', 'hrd14@perusahaan-makassar.co.id', '0411-850014', 'Kawasan Operasional PT. PERMODALAN NASIONAL MADANI, Kec. Rappocini, Kota Makassar', '05', 2026, 52, 0, 0, 0, NULL, 'AKL', 'Visit Perusahaan', 'Kontrak / PKWT', 0, 13, 13, 0, 'S1', 'Sulawesi Selatan', 'Kota Makassar', 'Rappocini', 'Banta-Bantaeng', NULL, NULL, NULL, NULL, 'Kel. Banta-Bantaeng, Kec. Rappocini, Kota Makassar, Sulawesi Selatan', NULL, 0, 0, 0, 0, NULL, NULL, NULL, 'Data riil Penempatan 2026 Disnaker Kota Makassar (Visit Perusahaan)', 'verified', '2026-11-30 01:41:50', '2026-11-30 01:41:50'),
(177, 'SKSU-2026-0015', '7371202600015', 'company', 'placement', 'PT. WIRYAMANTA SADINA (WINGSTOP)', 'Food & Beverage', 'Makassar', 'Maccini', 'hrd15@perusahaan-makassar.co.id', '0411-850015', 'Kawasan Operasional PT. WIRYAMANTA SADINA (WINGSTOP), Kec. Makassar, Kota Makassar', '06', 2026, 108, 0, 0, 0, NULL, 'AKL', 'Visit Perusahaan', 'Kontrak / PKWT', 15, 12, 27, 0, 'SMA/SMK', 'Sulawesi Selatan', 'Kota Makassar', 'Makassar', 'Maccini', NULL, NULL, NULL, NULL, 'Kel. Maccini, Kec. Makassar, Kota Makassar, Sulawesi Selatan', NULL, 0, 0, 0, 0, NULL, NULL, NULL, 'Data riil Penempatan 2026 Disnaker Kota Makassar (Visit Perusahaan)', 'verified', '2026-11-30 01:41:50', '2026-11-30 01:41:50'),
(178, 'SKSU-2026-0016', '7371202600016', 'company', 'placement', 'PT. BANGKIT LAKULINER INDONESIA (SE\'INDONESIA)', 'Food & Beverage', 'Ujung Pandang', 'Losari', 'hrd16@perusahaan-makassar.co.id', '0411-850016', 'Kawasan Operasional PT. BANGKIT LAKULINER INDONESIA (SE\'INDONESIA), Kec. Ujung Pandang, Kota Makassar', '07', 2026, 580, 0, 1, 0, NULL, 'AKL', 'Visit Perusahaan', 'Kontrak / PKWT', 103, 42, 145, 0, 'SMA/SMK', 'Sulawesi Selatan', 'Kota Makassar', 'Ujung Pandang', 'Losari', NULL, NULL, NULL, NULL, 'Kel. Losari, Kec. Ujung Pandang, Kota Makassar, Sulawesi Selatan', NULL, 0, 0, 0, 0, NULL, NULL, NULL, 'Data riil Penempatan 2026 Disnaker Kota Makassar (Visit Perusahaan)', 'verified', '2026-11-30 01:41:50', '2026-11-30 01:41:50'),
(179, 'SKSU-2026-0017', '7371202600017', 'company', 'placement', 'CV. KREASI PISANG INDONESIA', 'Food & Beverage', 'Tamalate', 'Tanjung Merdeka', 'hrd17@perusahaan-makassar.co.id', '0411-850017', 'Kawasan Operasional CV. KREASI PISANG INDONESIA, Kec. Tamalate, Kota Makassar', '08', 2026, 756, 0, 1, 0, NULL, 'AKL', 'Visit Perusahaan', 'Kontrak / PKWT', 103, 86, 189, 0, 'SMA/SMK', 'Sulawesi Selatan', 'Kota Makassar', 'Tamalate', 'Tanjung Merdeka', NULL, NULL, NULL, NULL, 'Kel. Tanjung Merdeka, Kec. Tamalate, Kota Makassar, Sulawesi Selatan', NULL, 0, 0, 0, 0, NULL, NULL, NULL, 'Data riil Penempatan 2026 Disnaker Kota Makassar (Visit Perusahaan)', 'verified', '2026-11-30 01:41:50', '2026-11-30 01:41:50'),
(180, 'SKSU-2026-0018', '7371202600018', 'company', 'placement', 'PT. LOTTE MART PANAKKUKANG', 'Retail & Wholesale Trading', 'Mariso', 'Panambungan', 'hrd18@perusahaan-makassar.co.id', '0411-850018', 'Kawasan Operasional PT. LOTTE MART PANAKKUKANG, Kec. Mariso, Kota Makassar', '09', 2026, 32, 0, 0, 0, NULL, 'AKL', 'Visit Perusahaan', 'Kontrak / PKWT', 3, 5, 8, 0, 'S1', 'Sulawesi Selatan', 'Kota Makassar', 'Mariso', 'Panambungan', NULL, NULL, NULL, NULL, 'Kel. Panambungan, Kec. Mariso, Kota Makassar, Sulawesi Selatan', NULL, 0, 0, 0, 0, NULL, NULL, NULL, 'Data riil Penempatan 2026 Disnaker Kota Makassar (Visit Perusahaan)', 'verified', '2026-11-30 01:41:50', '2026-11-30 01:41:50'),
(181, 'SKSU-2026-0019', '7371202600019', 'company', 'placement', 'PT. SUMBER ALFARIA TRIJAYA, TBK', 'Retail & Wholesale Trading', 'Manggala', 'Antang', 'hrd19@perusahaan-makassar.co.id', '0411-850019', 'Kawasan Operasional PT. SUMBER ALFARIA TRIJAYA, TBK, Kec. Manggala, Kota Makassar', '01', 2026, 268, 0, 1, 0, NULL, 'AKL', 'Visit Perusahaan', 'Kontrak / PKWT', 49, 18, 67, 0, 'SMA/SMK', 'Sulawesi Selatan', 'Kota Makassar', 'Manggala', 'Antang', NULL, NULL, NULL, NULL, 'Kel. Antang, Kec. Manggala, Kota Makassar, Sulawesi Selatan', NULL, 0, 0, 0, 0, NULL, NULL, NULL, 'Data riil Penempatan 2026 Disnaker Kota Makassar (Visit Perusahaan)', 'verified', '2026-11-30 01:41:50', '2026-11-30 01:41:50'),
(182, 'SKSU-2026-0020', '7371202600020', 'company', 'placement', 'PT. MANDIRI UTAMA FINANCE', 'Banking & Financial Services', 'Wajo', 'Pattunuang', 'hrd20@perusahaan-makassar.co.id', '0411-850020', 'Kawasan Operasional PT. MANDIRI UTAMA FINANCE, Kec. Wajo, Kota Makassar', '02', 2026, 40, 0, 0, 0, NULL, 'AKL', 'Visit Perusahaan', 'Kontrak / PKWT', 9, 1, 10, 0, 'S1', 'Sulawesi Selatan', 'Kota Makassar', 'Wajo', 'Pattunuang', NULL, NULL, NULL, NULL, 'Kel. Pattunuang, Kec. Wajo, Kota Makassar, Sulawesi Selatan', NULL, 0, 0, 0, 0, NULL, NULL, NULL, 'Data riil Penempatan 2026 Disnaker Kota Makassar (Visit Perusahaan)', 'verified', '2026-11-30 01:41:50', '2026-11-30 01:41:50'),
(183, 'SKSU-2026-0021', '7371202600021', 'company', 'placement', 'PT. MUTUALPLUS GLOBAL RESOURCES', 'Business Process Outsourcing (BPO)', 'Panakkukang', 'Masale', 'hrd21@perusahaan-makassar.co.id', '0411-850021', 'Kawasan Operasional PT. MUTUALPLUS GLOBAL RESOURCES, Kec. Panakkukang, Kota Makassar', '03', 2026, 400, 0, 1, 0, NULL, 'AKL', 'Visit Perusahaan', 'Kontrak / PKWT', 82, 18, 100, 0, 'S1', 'Sulawesi Selatan', 'Kota Makassar', 'Panakkukang', 'Masale', NULL, NULL, NULL, NULL, 'Kel. Masale, Kec. Panakkukang, Kota Makassar, Sulawesi Selatan', NULL, 0, 0, 0, 0, NULL, NULL, NULL, 'Data riil Penempatan 2026 Disnaker Kota Makassar (Visit Perusahaan)', 'verified', '2026-11-30 01:41:50', '2026-11-30 01:41:50'),
(184, 'SKSU-2026-0022', '7371202600022', 'company', 'placement', 'PT. MAKASSAR JAYA SAMUDERA', 'Transportation & Logistic', 'Tamalanrea', 'Tamalanrea Jaya', 'hrd22@perusahaan-makassar.co.id', '0411-850022', 'Kawasan Operasional PT. MAKASSAR JAYA SAMUDERA, Kec. Tamalanrea, Kota Makassar', '04', 2026, 4, 0, 0, 0, NULL, 'AKL', 'Visit Perusahaan', 'Kontrak / PKWT', 0, 1, 1, 0, 'S1', 'Sulawesi Selatan', 'Kota Makassar', 'Tamalanrea', 'Tamalanrea Jaya', NULL, NULL, NULL, NULL, 'Kel. Tamalanrea Jaya, Kec. Tamalanrea, Kota Makassar, Sulawesi Selatan', NULL, 0, 0, 0, 0, NULL, NULL, NULL, 'Data riil Penempatan 2026 Disnaker Kota Makassar (Visit Perusahaan)', 'verified', '2026-11-30 01:41:50', '2026-11-30 01:41:50'),
(185, 'SKSU-2026-0023', '7371202600023', 'company', 'placement', 'THE RINRA MAKASSAR', 'Hospitality, Travel & Tourism', 'Biringkanaya', 'Sudiang', 'hrd23@perusahaan-makassar.co.id', '0411-850023', 'Kawasan Operasional THE RINRA MAKASSAR, Kec. Biringkanaya, Kota Makassar', '05', 2026, 28, 0, 0, 0, NULL, 'AKL', 'Visit Perusahaan', 'Kontrak / PKWT', 7, 0, 7, 0, 'S1', 'Sulawesi Selatan', 'Kota Makassar', 'Biringkanaya', 'Sudiang', NULL, NULL, NULL, NULL, 'Kel. Sudiang, Kec. Biringkanaya, Kota Makassar, Sulawesi Selatan', NULL, 0, 0, 0, 0, NULL, NULL, NULL, 'Data riil Penempatan 2026 Disnaker Kota Makassar (Visit Perusahaan)', 'verified', '2026-11-30 01:41:50', '2026-11-30 01:41:50'),
(186, 'SKSU-2026-0024', '7371202600024', 'company', 'placement', 'PT. PRIMA KARYA SARANA SEJAHTERA CABANG MAKASSAR', 'Business Process Outsourcing (BPO)', 'Rappocini', 'Banta-Bantaeng', 'hrd24@perusahaan-makassar.co.id', '0411-850024', 'Kawasan Operasional PT. PRIMA KARYA SARANA SEJAHTERA CABANG MAKASSAR, Kec. Rappocini, Kota Makassar', '06', 2026, 632, 0, 1, 0, NULL, 'AKL', 'Visit Perusahaan', 'Kontrak / PKWT', 137, 21, 158, 0, 'SMA/SMK', 'Sulawesi Selatan', 'Kota Makassar', 'Rappocini', 'Banta-Bantaeng', NULL, NULL, NULL, NULL, 'Kel. Banta-Bantaeng, Kec. Rappocini, Kota Makassar, Sulawesi Selatan', NULL, 0, 0, 0, 0, NULL, NULL, NULL, 'Data riil Penempatan 2026 Disnaker Kota Makassar (Visit Perusahaan)', 'verified', '2026-11-30 01:41:50', '2026-11-30 01:41:50'),
(187, 'SKSU-2026-0025', '7371202600025', 'company', 'placement', 'PT. ALPINE INDO MAKMUR', 'Business Process Outsourcing (BPO)', 'Makassar', 'Maccini', 'hrd25@perusahaan-makassar.co.id', '0411-850025', 'Kawasan Operasional PT. ALPINE INDO MAKMUR, Kec. Makassar, Kota Makassar', '07', 2026, 128, 0, 0, 0, NULL, 'AKL', 'Job Fair', 'Probation / Percobaan', 23, 9, 32, 0, 'SMA/SMK', 'Sulawesi Selatan', 'Kota Makassar', 'Makassar', 'Maccini', NULL, NULL, NULL, NULL, 'Kel. Maccini, Kec. Makassar, Kota Makassar, Sulawesi Selatan', NULL, 0, 0, 0, 0, NULL, NULL, NULL, 'Data riil Penempatan 2026 Disnaker Kota Makassar (Job Fair)', 'verified', '2026-11-30 01:41:50', '2026-11-30 01:41:50'),
(188, 'SKSU-2026-0026', '7371202600026', 'company', 'placement', 'ALMADERA HOTEL MAKASSAR', 'Hospitality, Travel & Tourism', 'Ujung Pandang', 'Losari', 'hrd26@perusahaan-makassar.co.id', '0411-850026', 'Kawasan Operasional ALMADERA HOTEL MAKASSAR, Kec. Ujung Pandang, Kota Makassar', '08', 2026, 12, 0, 0, 0, NULL, 'AKL', 'Job Fair', 'Kontrak / PKWT', 0, 3, 3, 0, 'SMA/SMK', 'Sulawesi Selatan', 'Kota Makassar', 'Ujung Pandang', 'Losari', NULL, NULL, NULL, NULL, 'Kel. Losari, Kec. Ujung Pandang, Kota Makassar, Sulawesi Selatan', NULL, 0, 0, 0, 0, NULL, NULL, NULL, 'Data riil Penempatan 2026 Disnaker Kota Makassar (Job Fair)', 'verified', '2026-11-30 01:41:50', '2026-11-30 01:41:50'),
(189, 'SKSU-2026-0027', '7371202600027', 'company', 'placement', 'PT. MALINDO FEEDMIL. Tbk', 'Food & Beverage', 'Tamalate', 'Tanjung Merdeka', 'hrd27@perusahaan-makassar.co.id', '0411-850027', 'Kawasan Operasional PT. MALINDO FEEDMIL. Tbk, Kec. Tamalate, Kota Makassar', '09', 2026, 8, 0, 0, 0, NULL, 'AKL', 'Job Fair', 'Kontrak / PKWT', 1, 1, 2, 0, 'S1', 'Sulawesi Selatan', 'Kota Makassar', 'Tamalate', 'Tanjung Merdeka', NULL, NULL, NULL, NULL, 'Kel. Tanjung Merdeka, Kec. Tamalate, Kota Makassar, Sulawesi Selatan', NULL, 0, 0, 0, 0, NULL, NULL, NULL, 'Data riil Penempatan 2026 Disnaker Kota Makassar (Job Fair)', 'verified', '2026-11-30 01:41:50', '2026-11-30 01:41:50'),
(190, 'SKSU-2026-0028', '7371202600028', 'company', 'placement', 'PT GUNUNG SAMUDERA INTERNASIONAL', 'Transportation & Logistic', 'Mariso', 'Panambungan', 'hrd28@perusahaan-makassar.co.id', '0411-850028', 'Kawasan Operasional PT GUNUNG SAMUDERA INTERNASIONAL, Kec. Mariso, Kota Makassar', '01', 2026, 236, 0, 1, 0, NULL, 'AKAD', 'Job Fair', 'Kontrak / PKWT', 58, 1, 59, 0, 'SMA/SMK', 'Sulawesi Tenggara', 'Kabupaten Kolaka', NULL, NULL, NULL, NULL, NULL, NULL, 'Kabupaten Kolaka, Sulawesi Tenggara', NULL, 0, 0, 0, 0, NULL, NULL, NULL, 'Data riil Penempatan 2026 Disnaker Kota Makassar (Job Fair)', 'verified', '2026-11-30 01:41:50', '2026-11-30 01:41:50'),
(191, 'SKSU-2026-0029', '7371202600029', 'company', 'placement', 'HOTEL DALTON MAKASSAR', 'Hospitality, Travel & Tourism', 'Manggala', 'Antang', 'hrd29@perusahaan-makassar.co.id', '0411-850029', 'Kawasan Operasional HOTEL DALTON MAKASSAR, Kec. Manggala, Kota Makassar', '02', 2026, 8, 0, 0, 0, NULL, 'AKL', 'Job Fair', 'Kontrak / PKWT', 1, 1, 2, 0, 'SMA/SMK', 'Sulawesi Selatan', 'Kota Makassar', 'Manggala', 'Antang', NULL, NULL, NULL, NULL, 'Kel. Antang, Kec. Manggala, Kota Makassar, Sulawesi Selatan', NULL, 0, 0, 0, 0, NULL, NULL, NULL, 'Data riil Penempatan 2026 Disnaker Kota Makassar (Job Fair)', 'verified', '2026-11-30 01:41:50', '2026-11-30 01:41:50'),
(192, 'SKSU-2026-0030', '7371202600030', 'company', 'placement', 'PT KAREBOSI INTI LESTARI', 'Hospitality, Travel & Tourism', 'Wajo', 'Pattunuang', 'hrd30@perusahaan-makassar.co.id', '0411-850030', 'Kawasan Operasional PT KAREBOSI INTI LESTARI, Kec. Wajo, Kota Makassar', '03', 2026, 20, 0, 0, 0, NULL, 'AKL', 'Job Fair', 'Kontrak / PKWT', 4, 1, 5, 0, 'SMA/SMK', 'Sulawesi Selatan', 'Kota Makassar', 'Wajo', 'Pattunuang', NULL, NULL, NULL, NULL, 'Kel. Pattunuang, Kec. Wajo, Kota Makassar, Sulawesi Selatan', NULL, 0, 0, 0, 0, NULL, NULL, NULL, 'Data riil Penempatan 2026 Disnaker Kota Makassar (Job Fair)', 'verified', '2026-11-30 01:41:50', '2026-11-30 01:41:50'),
(193, 'SKSU-2026-0031', '7371202600031', 'company', 'placement', 'KAWAN LAMA GROUP', 'Retail & Wholesale Trading', 'Panakkukang', 'Masale', 'hrd31@perusahaan-makassar.co.id', '0411-850031', 'Kawasan Operasional KAWAN LAMA GROUP, Kec. Panakkukang, Kota Makassar', '04', 2026, 120, 0, 0, 0, NULL, 'AKL', 'Job Fair', 'Kontrak / PKWT', 20, 10, 30, 0, 'SMA/SMK', 'Sulawesi Selatan', 'Kota Makassar', 'Panakkukang', 'Masale', NULL, NULL, NULL, NULL, 'Kel. Masale, Kec. Panakkukang, Kota Makassar, Sulawesi Selatan', NULL, 0, 0, 0, 0, NULL, NULL, NULL, 'Data riil Penempatan 2026 Disnaker Kota Makassar (Job Fair)', 'verified', '2026-11-30 01:41:50', '2026-11-30 01:41:50'),
(194, 'SKSU-2026-0032', '7371202600032', 'company', 'placement', 'PT CATUR MITRA SEJATI SENTOSA (STORE PENGAYOMAN DAN PERINTIS)', 'Retail & Wholesale Trading', 'Tamalanrea', 'Tamalanrea Jaya', 'hrd32@perusahaan-makassar.co.id', '0411-850032', 'Kawasan Operasional PT CATUR MITRA SEJATI SENTOSA (STORE PENGAYOMAN DAN PERINTIS), Kec. Tamalanrea, Kota Makassar', '05', 2026, 36, 0, 0, 0, NULL, 'AKL', 'Job Fair', 'Kontrak / PKWT', 6, 3, 9, 0, 'SMA/SMK', 'Sulawesi Selatan', 'Kota Makassar', 'Tamalanrea', 'Tamalanrea Jaya', NULL, NULL, NULL, NULL, 'Kel. Tamalanrea Jaya, Kec. Tamalanrea, Kota Makassar, Sulawesi Selatan', NULL, 0, 0, 0, 0, NULL, NULL, NULL, 'Data riil Penempatan 2026 Disnaker Kota Makassar (Job Fair)', 'verified', '2026-11-30 01:41:50', '2026-11-30 01:41:50'),
(195, 'SKSU-2026-0033', '7371202600033', 'company', 'placement', 'PT ARTA BOGA CEMERLANG', 'Food & Beverage', 'Biringkanaya', 'Sudiang', 'hrd33@perusahaan-makassar.co.id', '0411-850033', 'Kawasan Operasional PT ARTA BOGA CEMERLANG, Kec. Biringkanaya, Kota Makassar', '06', 2026, 24, 0, 0, 0, NULL, 'AKL', 'Job Fair', 'Probation / Percobaan', 6, 0, 6, 0, 'S1', 'Sulawesi Selatan', 'Kota Makassar', 'Biringkanaya', 'Sudiang', NULL, NULL, NULL, NULL, 'Kel. Sudiang, Kec. Biringkanaya, Kota Makassar, Sulawesi Selatan', NULL, 0, 0, 0, 0, NULL, NULL, NULL, 'Data riil Penempatan 2026 Disnaker Kota Makassar (Job Fair)', 'verified', '2026-11-30 01:41:50', '2026-11-30 01:41:50'),
(196, 'SKSU-2026-0034', '7371202600034', 'company', 'placement', 'PT BANK MEGA, TBK', 'Banking & Financial Services', 'Rappocini', 'Banta-Bantaeng', 'hrd34@perusahaan-makassar.co.id', '0411-850034', 'Kawasan Operasional PT BANK MEGA, TBK, Kec. Rappocini, Kota Makassar', '07', 2026, 52, 0, 0, 0, NULL, 'AKL', 'Job Fair', 'Kontrak / PKWT', 5, 8, 13, 0, 'SMA/SMK', 'Sulawesi Selatan', 'Kota Makassar', 'Rappocini', 'Banta-Bantaeng', NULL, NULL, NULL, NULL, 'Kel. Banta-Bantaeng, Kec. Rappocini, Kota Makassar, Sulawesi Selatan', NULL, 0, 0, 0, 0, NULL, NULL, NULL, 'Data riil Penempatan 2026 Disnaker Kota Makassar (Job Fair)', 'verified', '2026-11-30 01:41:50', '2026-11-30 01:41:50'),
(197, 'SKSU-2026-0035', '7371202600035', 'company', 'placement', 'PT ESTA DANA VENTURA', 'Banking & Financial Services', 'Makassar', 'Maccini', 'hrd35@perusahaan-makassar.co.id', '0411-850035', 'Kawasan Operasional PT ESTA DANA VENTURA, Kec. Makassar, Kota Makassar', '08', 2026, 56, 0, 0, 0, NULL, 'AKL', 'Job Fair', 'Kontrak / PKWT', 10, 4, 14, 0, 'SMA/SMK', 'Sulawesi Selatan', 'Kota Makassar', 'Makassar', 'Maccini', NULL, NULL, NULL, NULL, 'Kel. Maccini, Kec. Makassar, Kota Makassar, Sulawesi Selatan', NULL, 0, 0, 0, 0, NULL, NULL, NULL, 'Data riil Penempatan 2026 Disnaker Kota Makassar (Job Fair)', 'verified', '2026-11-30 01:41:50', '2026-11-30 01:41:50'),
(198, 'SKSU-2026-0036', '7371202600036', 'company', 'placement', 'SAMUDERA LUBRICANTS', 'Transportation & Logistic', 'Ujung Pandang', 'Losari', 'hrd36@perusahaan-makassar.co.id', '0411-850036', 'Kawasan Operasional SAMUDERA LUBRICANTS, Kec. Ujung Pandang, Kota Makassar', '09', 2026, 8, 0, 0, 0, NULL, 'AKAD', 'Job Fair', 'Kontrak / PKWT', 0, 2, 2, 0, 'S1', 'Sulawesi Tenggara', 'Kota Kendari', NULL, NULL, NULL, NULL, NULL, NULL, 'Kota Kendari, Sulawesi Tenggara', NULL, 0, 0, 0, 0, NULL, NULL, NULL, 'Data riil Penempatan 2026 Disnaker Kota Makassar (Job Fair)', 'verified', '2026-11-30 01:41:50', '2026-11-30 01:41:50'),
(199, 'SKSU-2026-0037', '7371202600037', 'company', 'placement', 'PT RUMKAF CONSTRUCTION DEVELOPMENT', 'Engineering, Procurement, Construction (EPC)', 'Tamalate', 'Tanjung Merdeka', 'hrd37@perusahaan-makassar.co.id', '0411-850037', 'Kawasan Operasional PT RUMKAF CONSTRUCTION DEVELOPMENT, Kec. Tamalate, Kota Makassar', '01', 2026, 12, 0, 0, 0, NULL, 'AKL', 'Job Fair', 'Kontrak / PKWT', 2, 1, 3, 0, 'S1', 'Sulawesi Selatan', 'Kota Makassar', 'Tamalate', 'Tanjung Merdeka', NULL, NULL, NULL, NULL, 'Kel. Tanjung Merdeka, Kec. Tamalate, Kota Makassar, Sulawesi Selatan', NULL, 0, 0, 0, 0, NULL, NULL, NULL, 'Data riil Penempatan 2026 Disnaker Kota Makassar (Job Fair)', 'verified', '2026-11-30 01:41:50', '2026-11-30 01:41:50'),
(200, 'SKSU-2026-0038', '7371202600038', 'company', 'placement', 'PT INDOMARCO PRISMATAMA CABANG MAKASSAR', 'Retail & Wholesale Trading', 'Mariso', 'Panambungan', 'hrd38@perusahaan-makassar.co.id', '0411-850038', 'Kawasan Operasional PT INDOMARCO PRISMATAMA CABANG MAKASSAR, Kec. Mariso, Kota Makassar', '02', 2026, 280, 0, 1, 0, NULL, 'AKL', 'Job Fair', 'Kontrak / PKWT', 40, 30, 70, 0, 'SMA/SMK', 'Sulawesi Selatan', 'Kota Makassar', 'Mariso', 'Panambungan', NULL, NULL, NULL, NULL, 'Kel. Panambungan, Kec. Mariso, Kota Makassar, Sulawesi Selatan', NULL, 0, 0, 0, 0, NULL, NULL, NULL, 'Data riil Penempatan 2026 Disnaker Kota Makassar (Job Fair)', 'verified', '2026-11-30 01:41:50', '2026-11-30 01:41:50'),
(201, 'SKSU-2026-0039', '7371202600039', 'company', 'placement', 'PT. PERMATA INDO SEJAHTERA', 'Other Services', 'Manggala', 'Antang', 'hrd39@perusahaan-makassar.co.id', '0411-850039', 'Kawasan Operasional PT. PERMATA INDO SEJAHTERA, Kec. Manggala, Kota Makassar', '03', 2026, 40, 0, 0, 0, NULL, 'AKL', 'Job Fair', 'Kontrak / PKWT', 4, 6, 10, 0, 'SMA/SMK', 'Sulawesi Selatan', 'Kota Makassar', 'Manggala', 'Antang', NULL, NULL, NULL, NULL, 'Kel. Antang, Kec. Manggala, Kota Makassar, Sulawesi Selatan', NULL, 0, 0, 0, 0, NULL, NULL, NULL, 'Data riil Penempatan 2026 Disnaker Kota Makassar (Job Fair)', 'verified', '2026-11-30 01:41:50', '2026-11-30 01:41:50'),
(202, 'SKSU-2026-0040', '7371202600040', 'company', 'placement', 'PT.PERMODALAN NASIONAL MADANI', 'Banking & Financial Services', 'Wajo', 'Pattunuang', 'hrd40@perusahaan-makassar.co.id', '0411-850040', 'Kawasan Operasional PT.PERMODALAN NASIONAL MADANI, Kec. Wajo, Kota Makassar', '04', 2026, 44, 0, 0, 0, NULL, 'AKL', 'Job Fair', 'Kontrak / PKWT', 1, 10, 11, 0, 'SMA/SMK', 'Sulawesi Selatan', 'Kota Makassar', 'Wajo', 'Pattunuang', NULL, NULL, NULL, NULL, 'Kel. Pattunuang, Kec. Wajo, Kota Makassar, Sulawesi Selatan', NULL, 0, 0, 0, 0, NULL, NULL, NULL, 'Data riil Penempatan 2026 Disnaker Kota Makassar (Job Fair)', 'verified', '2026-11-30 01:41:50', '2026-11-30 01:41:50'),
(203, 'SKSU-2026-0041', '7371202600041', 'company', 'placement', 'PT. SINERGI MUTIARA CEMERLANG', 'Business Process Outsourcing (BPO)', 'Panakkukang', 'Masale', 'hrd41@perusahaan-makassar.co.id', '0411-850041', 'Kawasan Operasional PT. SINERGI MUTIARA CEMERLANG, Kec. Panakkukang, Kota Makassar', '05', 2026, 12, 0, 0, 0, NULL, 'AKL', 'Job Fair', 'Kontrak / PKWT', 2, 1, 3, 0, 'S1', 'Sulawesi Selatan', 'Kota Makassar', 'Panakkukang', 'Masale', NULL, NULL, NULL, NULL, 'Kel. Masale, Kec. Panakkukang, Kota Makassar, Sulawesi Selatan', NULL, 0, 0, 0, 0, NULL, NULL, NULL, 'Data riil Penempatan 2026 Disnaker Kota Makassar (Job Fair)', 'verified', '2026-11-30 01:41:50', '2026-11-30 01:41:50'),
(204, 'SKSU-2026-0042', '7371202600042', 'company', 'placement', 'PT SOLID GOLD BERJANGKA MAKASSAR', 'Banking & Financial Services', 'Tamalanrea', 'Tamalanrea Jaya', 'hrd42@perusahaan-makassar.co.id', '0411-850042', 'Kawasan Operasional PT SOLID GOLD BERJANGKA MAKASSAR, Kec. Tamalanrea, Kota Makassar', '06', 2026, 32, 0, 0, 0, NULL, 'AKL', 'Job Fair', 'Kontrak / PKWT', 6, 2, 8, 0, 'SMA/SMK', 'Sulawesi Selatan', 'Kota Makassar', 'Tamalanrea', 'Tamalanrea Jaya', NULL, NULL, NULL, NULL, 'Kel. Tamalanrea Jaya, Kec. Tamalanrea, Kota Makassar, Sulawesi Selatan', NULL, 0, 0, 0, 0, NULL, NULL, NULL, 'Data riil Penempatan 2026 Disnaker Kota Makassar (Job Fair)', 'verified', '2026-11-30 01:41:50', '2026-11-30 01:41:50'),
(205, 'SKSU-2026-0043', '7371202600043', 'company', 'placement', 'PT. KINARYA ALIHDAYA MANDIRI', 'Business Process Outsourcing (BPO)', 'Biringkanaya', 'Sudiang', 'hrd43@perusahaan-makassar.co.id', '0411-850043', 'Kawasan Operasional PT. KINARYA ALIHDAYA MANDIRI, Kec. Biringkanaya, Kota Makassar', '07', 2026, 364, 0, 1, 0, NULL, 'AKL', 'Job Fair', 'Kontrak / PKWT', 91, 0, 91, 0, 'S1', 'Sulawesi Selatan', 'Kota Makassar', 'Biringkanaya', 'Sudiang', NULL, NULL, NULL, NULL, 'Kel. Sudiang, Kec. Biringkanaya, Kota Makassar, Sulawesi Selatan', NULL, 0, 0, 0, 0, NULL, NULL, NULL, 'Data riil Penempatan 2026 Disnaker Kota Makassar (Job Fair)', 'verified', '2026-11-30 01:41:50', '2026-11-30 01:41:50'),
(206, 'SKSU-2026-0044', '7371202600044', 'company', 'placement', 'THE RINRA MAKASSAR & PHINISI POINT MALL', 'Hospitality, Travel & Tourism', 'Rappocini', 'Banta-Bantaeng', 'hrd44@perusahaan-makassar.co.id', '0411-850044', 'Kawasan Operasional THE RINRA MAKASSAR & PHINISI POINT MALL, Kec. Rappocini, Kota Makassar', '08', 2026, 20, 0, 0, 0, NULL, 'AKL', 'Job Fair', 'Kontrak / PKWT', 1, 4, 5, 0, 'SMA/SMK', 'Sulawesi Selatan', 'Kota Makassar', 'Rappocini', 'Banta-Bantaeng', NULL, NULL, NULL, NULL, 'Kel. Banta-Bantaeng, Kec. Rappocini, Kota Makassar, Sulawesi Selatan', NULL, 0, 0, 0, 0, NULL, NULL, NULL, 'Data riil Penempatan 2026 Disnaker Kota Makassar (Job Fair)', 'verified', '2026-11-30 01:41:50', '2026-11-30 01:41:50'),
(207, 'SKSU-2026-0045', '7371202600045', 'company', 'placement', 'PT. RICKLEAN NUTRI GUNA', 'Food & Beverage', 'Makassar', 'Maccini', 'hrd45@perusahaan-makassar.co.id', '0411-850045', 'Kawasan Operasional PT. RICKLEAN NUTRI GUNA, Kec. Makassar, Kota Makassar', '09', 2026, 16, 0, 0, 0, NULL, 'AKL', 'Job Fair', 'Kontrak / PKWT', 2, 2, 4, 0, 'S1', 'Sulawesi Selatan', 'Kota Makassar', 'Makassar', 'Maccini', NULL, NULL, NULL, NULL, 'Kel. Maccini, Kec. Makassar, Kota Makassar, Sulawesi Selatan', NULL, 0, 0, 0, 0, NULL, NULL, NULL, 'Data riil Penempatan 2026 Disnaker Kota Makassar (Job Fair)', 'verified', '2026-11-30 01:41:50', '2026-11-30 01:41:50'),
(208, 'SKSU-2026-0046', '7371202600046', 'company', 'placement', 'PT MAKASSAR HOTEL NETWORK HOTEL ARYADUTA', 'Hospitality, Travel & Tourism', 'Ujung Pandang', 'Losari', 'hrd46@perusahaan-makassar.co.id', '0411-850046', 'Kawasan Operasional PT MAKASSAR HOTEL NETWORK HOTEL ARYADUTA, Kec. Ujung Pandang, Kota Makassar', '01', 2026, 20, 0, 0, 0, NULL, 'AKL', 'Job Fair', 'Probation / Percobaan', 3, 2, 5, 0, 'SMA/SMK', 'Sulawesi Selatan', 'Kota Makassar', 'Ujung Pandang', 'Losari', NULL, NULL, NULL, NULL, 'Kel. Losari, Kec. Ujung Pandang, Kota Makassar, Sulawesi Selatan', NULL, 0, 0, 0, 0, NULL, NULL, NULL, 'Data riil Penempatan 2026 Disnaker Kota Makassar (Job Fair)', 'verified', '2026-11-30 01:41:50', '2026-11-30 01:41:50'),
(209, 'SKSU-2026-0047', '7371202600047', 'company', 'placement', 'PT BOGAJAYA MANNA LESTARI', 'Food & Beverage', 'Tamalate', 'Tanjung Merdeka', 'hrd47@perusahaan-makassar.co.id', '0411-850047', 'Kawasan Operasional PT BOGAJAYA MANNA LESTARI, Kec. Tamalate, Kota Makassar', '02', 2026, 24, 0, 0, 0, NULL, 'AKL', 'Job Fair', 'Kontrak / PKWT', 5, 1, 6, 0, 'SMA/SMK', 'Sulawesi Selatan', 'Kota Makassar', 'Tamalate', 'Tanjung Merdeka', NULL, NULL, NULL, NULL, 'Kel. Tanjung Merdeka, Kec. Tamalate, Kota Makassar, Sulawesi Selatan', NULL, 0, 0, 0, 0, NULL, NULL, NULL, 'Data riil Penempatan 2026 Disnaker Kota Makassar (Job Fair)', 'verified', '2026-11-30 01:41:50', '2026-11-30 01:41:50'),
(210, 'SKSU-2026-0048', '7371202600048', 'company', 'placement', 'KURNIAWAN GROUP', 'Automotive & Component', 'Mariso', 'Panambungan', 'hrd48@perusahaan-makassar.co.id', '0411-850048', 'Kawasan Operasional KURNIAWAN GROUP, Kec. Mariso, Kota Makassar', '03', 2026, 128, 0, 0, 0, NULL, 'AKAD', 'Job Fair', 'Kontrak / PKWT', 20, 12, 32, 0, 'SMA/SMK', 'Kalimantan Tengah', 'Kota Palangka Raya', NULL, NULL, NULL, NULL, NULL, NULL, 'Kota Palangka Raya, Kalimantan Tengah', NULL, 0, 0, 0, 0, NULL, NULL, NULL, 'Data riil Penempatan 2026 Disnaker Kota Makassar (Job Fair)', 'verified', '2026-11-30 01:41:50', '2026-11-30 01:41:50'),
(211, 'SKSU-2026-0049', '7371202600049', 'company', 'placement', 'KOPNUS', 'Banking & Financial Services', 'Manggala', 'Antang', 'hrd49@perusahaan-makassar.co.id', '0411-850049', 'Kawasan Operasional KOPNUS, Kec. Manggala, Kota Makassar', '04', 2026, 68, 0, 0, 0, NULL, 'AKAD', 'Job Fair', 'Kontrak / PKWT', 9, 8, 17, 0, 'S1', 'Papua', 'Kota Jayapura', NULL, NULL, NULL, NULL, NULL, NULL, 'Kota Jayapura, Papua', NULL, 0, 0, 0, 0, NULL, NULL, NULL, 'Data riil Penempatan 2026 Disnaker Kota Makassar (Job Fair)', 'verified', '2026-11-30 01:41:50', '2026-11-30 01:41:50'),
(212, 'SKSU-2026-0050', '7371202600050', 'company', 'placement', 'PT SUMBER ALFARIA TRIJAYA, TBK', 'Retail & Wholesale Trading', 'Wajo', 'Pattunuang', 'hrd50@perusahaan-makassar.co.id', '0411-850050', 'Kawasan Operasional PT SUMBER ALFARIA TRIJAYA, TBK, Kec. Wajo, Kota Makassar', '05', 2026, 80, 0, 0, 0, NULL, 'AKL', 'Job Fair', 'Kontrak / PKWT', 12, 8, 20, 0, 'SMA/SMK', 'Sulawesi Selatan', 'Kota Makassar', 'Wajo', 'Pattunuang', NULL, NULL, NULL, NULL, 'Kel. Pattunuang, Kec. Wajo, Kota Makassar, Sulawesi Selatan', NULL, 0, 0, 0, 0, NULL, NULL, NULL, 'Data riil Penempatan 2026 Disnaker Kota Makassar (Job Fair)', 'verified', '2026-11-30 01:41:50', '2026-11-30 01:41:50'),
(213, 'SKSU-2026-0051', '7371202600051', 'company', 'placement', 'PT NEW HOPE INDONESIA BRANCH MAKASSAR', 'Food & Beverage', 'Panakkukang', 'Masale', 'hrd51@perusahaan-makassar.co.id', '0411-850051', 'Kawasan Operasional PT NEW HOPE INDONESIA BRANCH MAKASSAR, Kec. Panakkukang, Kota Makassar', '06', 2026, 44, 0, 0, 0, NULL, 'AKL', 'Job Fair', 'Kontrak / PKWT', 9, 2, 11, 0, 'S1', 'Sulawesi Selatan', 'Kota Makassar', 'Panakkukang', 'Masale', NULL, NULL, NULL, NULL, 'Kel. Masale, Kec. Panakkukang, Kota Makassar, Sulawesi Selatan', NULL, 0, 0, 0, 0, NULL, NULL, NULL, 'Data riil Penempatan 2026 Disnaker Kota Makassar (Job Fair)', 'verified', '2026-11-30 01:41:50', '2026-11-30 01:41:50'),
(214, 'SKSU-2026-0052', '7371202600052', 'company', 'placement', 'KUMALA GROUP', 'Automotive & Component', 'Tamalanrea', 'Tamalanrea Jaya', 'hrd52@perusahaan-makassar.co.id', '0411-850052', 'Kawasan Operasional KUMALA GROUP, Kec. Tamalanrea, Kota Makassar', '07', 2026, 12, 0, 0, 0, NULL, 'AKL', 'Job Fair', 'Probation / Percobaan', 1, 2, 3, 0, 'S1', 'Sulawesi Selatan', 'Kota Makassar', 'Tamalanrea', 'Tamalanrea Jaya', NULL, NULL, NULL, NULL, 'Kel. Tamalanrea Jaya, Kec. Tamalanrea, Kota Makassar, Sulawesi Selatan', NULL, 0, 0, 0, 0, NULL, NULL, NULL, 'Data riil Penempatan 2026 Disnaker Kota Makassar (Job Fair)', 'verified', '2026-11-30 01:41:50', '2026-11-30 01:41:50'),
(215, 'SKSU-2026-0053', '7371202600053', 'company', 'placement', 'PT BUMI MENARA INTERNUSA', 'Food & Beverage', 'Biringkanaya', 'Sudiang', 'hrd53@perusahaan-makassar.co.id', '0411-850053', 'Kawasan Operasional PT BUMI MENARA INTERNUSA, Kec. Biringkanaya, Kota Makassar', '08', 2026, 304, 0, 1, 0, NULL, 'AKL', 'Job Fair', 'Kontrak / PKWT', 44, 32, 76, 0, 'SMA/SMK', 'Sulawesi Selatan', 'Kota Makassar', 'Biringkanaya', 'Sudiang', NULL, NULL, NULL, NULL, 'Kel. Sudiang, Kec. Biringkanaya, Kota Makassar, Sulawesi Selatan', NULL, 0, 0, 0, 0, NULL, NULL, NULL, 'Data riil Penempatan 2026 Disnaker Kota Makassar (Job Fair)', 'verified', '2026-11-30 01:41:50', '2026-11-30 01:41:50'),
(216, 'SKSU-2026-0054', '7371202600054', 'company', 'placement', 'PT TIKI JALUR NUGRAHA EKA KURIR (JNE)', 'Transportation & Logistic', 'Rappocini', 'Banta-Bantaeng', 'hrd54@perusahaan-makassar.co.id', '0411-850054', 'Kawasan Operasional PT TIKI JALUR NUGRAHA EKA KURIR (JNE), Kec. Rappocini, Kota Makassar', '09', 2026, 8, 0, 0, 0, NULL, 'AKL', 'Job Fair', 'Magang / Harian Lepas', 2, 0, 2, 0, 'S1', 'Sulawesi Selatan', 'Kota Makassar', 'Rappocini', 'Banta-Bantaeng', NULL, NULL, NULL, NULL, 'Kel. Banta-Bantaeng, Kec. Rappocini, Kota Makassar, Sulawesi Selatan', NULL, 0, 0, 0, 0, NULL, NULL, NULL, 'Data riil Penempatan 2026 Disnaker Kota Makassar (Job Fair)', 'verified', '2026-11-30 01:41:50', '2026-11-30 01:41:50'),
(217, 'SKSU-2026-0055', '7371202600055', 'company', 'placement', 'PT MANDIRI UTAMA FINANCE', 'Banking & Financial Services', 'Makassar', 'Maccini', 'hrd55@perusahaan-makassar.co.id', '0411-850055', 'Kawasan Operasional PT MANDIRI UTAMA FINANCE, Kec. Makassar, Kota Makassar', '01', 2026, 16, 0, 0, 0, NULL, 'AKL', 'Job Fair', 'Kontrak / PKWT', 2, 2, 4, 0, 'S1', 'Sulawesi Selatan', 'Kota Makassar', 'Makassar', 'Maccini', NULL, NULL, NULL, NULL, 'Kel. Maccini, Kec. Makassar, Kota Makassar, Sulawesi Selatan', NULL, 0, 0, 0, 0, NULL, NULL, NULL, 'Data riil Penempatan 2026 Disnaker Kota Makassar (Job Fair)', 'verified', '2026-11-30 01:41:50', '2026-11-30 01:41:50'),
(218, 'SKSU-2026-0056', '7371202600056', 'company', 'placement', 'PT MUTUALPLUS GLOBAL RESOURCES REP MAKASSAR', 'Business Process Outsourcing (BPO)', 'Ujung Pandang', 'Losari', 'hrd56@perusahaan-makassar.co.id', '0411-850056', 'Kawasan Operasional PT MUTUALPLUS GLOBAL RESOURCES REP MAKASSAR, Kec. Ujung Pandang, Kota Makassar', '02', 2026, 96, 0, 0, 0, NULL, 'AKL', 'Job Fair', 'Kontrak / PKWT', 16, 8, 24, 0, 'S1', 'Sulawesi Selatan', 'Kota Makassar', 'Ujung Pandang', 'Losari', NULL, NULL, NULL, NULL, 'Kel. Losari, Kec. Ujung Pandang, Kota Makassar, Sulawesi Selatan', NULL, 0, 0, 0, 0, NULL, NULL, NULL, 'Data riil Penempatan 2026 Disnaker Kota Makassar (Job Fair)', 'verified', '2026-11-30 01:41:50', '2026-11-30 01:41:50'),
(219, 'SKSU-2026-0057', '7371202600057', 'company', 'placement', 'PT FEDERAL INTERNATIONAL FINANCE', 'Banking & Financial Services', 'Tamalate', 'Tanjung Merdeka', 'hrd57@perusahaan-makassar.co.id', '0411-850057', 'Kawasan Operasional PT FEDERAL INTERNATIONAL FINANCE, Kec. Tamalate, Kota Makassar', '03', 2026, 28, 0, 0, 0, NULL, 'AKL', 'Job Fair', 'Tetap / PKWTT', 7, 0, 7, 0, 'S1', 'Sulawesi Selatan', 'Kota Makassar', 'Tamalate', 'Tanjung Merdeka', NULL, NULL, NULL, NULL, 'Kel. Tanjung Merdeka, Kec. Tamalate, Kota Makassar, Sulawesi Selatan', NULL, 0, 0, 0, 0, NULL, NULL, NULL, 'Data riil Penempatan 2026 Disnaker Kota Makassar (Job Fair)', 'verified', '2026-11-30 01:41:50', '2026-11-30 01:41:50'),
(220, 'SKSU-2026-0058', '7371202600058', 'company', 'placement', 'PT SWAPRO INTERNATIONAL', 'Business Process Outsourcing (BPO)', 'Mariso', 'Panambungan', 'hrd58@perusahaan-makassar.co.id', '0411-850058', 'Kawasan Operasional PT SWAPRO INTERNATIONAL, Kec. Mariso, Kota Makassar', '04', 2026, 68, 0, 0, 0, NULL, 'AKL', 'Job Fair', 'Kontrak / PKWT', 13, 4, 17, 0, 'S1', 'Sulawesi Selatan', 'Kota Makassar', 'Mariso', 'Panambungan', NULL, NULL, NULL, NULL, 'Kel. Panambungan, Kec. Mariso, Kota Makassar, Sulawesi Selatan', NULL, 0, 0, 0, 0, NULL, NULL, NULL, 'Data riil Penempatan 2026 Disnaker Kota Makassar (Job Fair)', 'verified', '2026-11-30 01:41:50', '2026-11-30 01:41:50'),
(221, 'SKSU-2026-0059', '7371202600059', 'company', 'placement', 'PT PROPAN RAYA ICC', 'Engineering, Procurement, Construction (EPC)', 'Manggala', 'Antang', 'hrd59@perusahaan-makassar.co.id', '0411-850059', 'Kawasan Operasional PT PROPAN RAYA ICC, Kec. Manggala, Kota Makassar', '05', 2026, 4, 0, 0, 0, NULL, 'AKL', 'Job Fair', 'Probation / Percobaan', 1, 0, 1, 0, 'SMA/SMK', 'Sulawesi Selatan', 'Kota Makassar', 'Manggala', 'Antang', NULL, NULL, NULL, NULL, 'Kel. Antang, Kec. Manggala, Kota Makassar, Sulawesi Selatan', NULL, 0, 0, 0, 0, NULL, NULL, NULL, 'Data riil Penempatan 2026 Disnaker Kota Makassar (Job Fair)', 'verified', '2026-11-30 01:41:50', '2026-11-30 01:41:50'),
(222, 'SKSU-2026-0060', '7371202600060', 'company', 'placement', 'DIREKTORAT PENEMPATAN PEMERINTAH (Penempatan Jerman)', 'Other Services', 'Panakkukang', 'Masale', 'pmi60@p3mi-makassar.co.id', '081241000060', 'Layanan Penempatan PMI Kota Makassar', '09', 2026, 0, 0, 0, 0, NULL, 'AKAN', 'CPMI / P3MI', 'Kontrak / PKWT', 0, 2, 2, 0, 'S2', NULL, NULL, NULL, NULL, 'Jerman', 'BA JERMAN', 'DIREKTORAT PENEMPATAN PEMERINTAH', 'Formal (Bekerja pada Pemberi Kerja Berbadan Hukum)', 'Luar Negeri — Jerman', NULL, 0, 0, 0, 0, NULL, NULL, NULL, 'Data riil PMI BP3MI/Disnaker Kota Makassar Jan-Sept 2026 (BA JERMAN)', 'verified', '2026-11-30 01:41:50', '2026-11-30 01:41:50'),
(223, 'SKSU-2026-0061', '7371202600061', 'company', 'placement', 'DIREKTORAT PENEMPATAN PEMERINTAH (Penempatan Korea Selatan)', 'Other Services', 'Panakkukang', 'Masale', 'pmi61@p3mi-makassar.co.id', '081241000061', 'Layanan Penempatan PMI Kota Makassar', '09', 2026, 0, 0, 0, 0, NULL, 'AKAN', 'CPMI / P3MI', 'Kontrak / PKWT', 1, 0, 1, 0, 'SMA/SMK', NULL, NULL, NULL, NULL, 'Korea Selatan', 'CBT UMUM', 'DIREKTORAT PENEMPATAN PEMERINTAH', 'Formal (Bekerja pada Pemberi Kerja Berbadan Hukum)', 'Luar Negeri — Korea Selatan', NULL, 0, 0, 0, 0, NULL, NULL, NULL, 'Data riil PMI BP3MI/Disnaker Kota Makassar Jan-Sept 2026 (CBT UMUM)', 'verified', '2026-11-30 01:41:50', '2026-11-30 01:41:50'),
(224, 'SKSU-2026-0062', '7371202600062', 'company', 'placement', 'DIREKTORAT PENEMPATAN PEMERINTAH (Penempatan Jepang)', 'Other Services', 'Panakkukang', 'Masale', 'pmi62@p3mi-makassar.co.id', '081241000062', 'Layanan Penempatan PMI Kota Makassar', '09', 2026, 0, 0, 0, 0, NULL, 'AKAN', 'CPMI / P3MI', 'Kontrak / PKWT', 0, 2, 2, 0, 'D3', NULL, NULL, NULL, NULL, 'Jepang', 'G TO G JEPANG', 'DIREKTORAT PENEMPATAN PEMERINTAH', 'Formal (Bekerja pada Pemberi Kerja Berbadan Hukum)', 'Luar Negeri — Jepang', NULL, 0, 0, 0, 0, NULL, NULL, NULL, 'Data riil PMI BP3MI/Disnaker Kota Makassar Jan-Sept 2026 (G TO G JEPANG)', 'verified', '2026-11-30 01:41:50', '2026-11-30 01:41:50'),
(225, 'SKSU-2026-0063', '7371202600063', 'company', 'placement', 'BAHRINDO MAHDI (Penempatan Arab Saudi)', 'Other Services', 'Panakkukang', 'Masale', 'pmi63@p3mi-makassar.co.id', '081241000063', 'Layanan Penempatan PMI Kota Makassar', '09', 2026, 0, 0, 0, 0, NULL, 'AKAN', 'CPMI / P3MI', 'Kontrak / PKWT', 1, 0, 1, 0, 'S1', NULL, NULL, NULL, NULL, 'Arab Saudi', 'P TO P', 'BAHRINDO MAHDI', 'Formal (Bekerja pada Pemberi Kerja Berbadan Hukum)', 'Luar Negeri — Arab Saudi', NULL, 0, 0, 0, 0, NULL, NULL, NULL, 'Data riil PMI BP3MI/Disnaker Kota Makassar Jan-Sept 2026 (P TO P)', 'verified', '2026-11-30 01:41:50', '2026-11-30 01:41:50'),
(226, 'SKSU-2026-0064', '7371202600064', 'company', 'placement', 'PERSEORANGAN (Penempatan Malaysia)', 'Other Services', 'Panakkukang', 'Masale', 'pmi64@p3mi-makassar.co.id', '081241000064', 'Layanan Penempatan PMI Kota Makassar', '09', 2026, 0, 0, 0, 0, NULL, 'AKAN', 'CPMI / P3MI', 'Kontrak / PKWT', 1, 0, 1, 0, 'D3', NULL, NULL, NULL, NULL, 'Malaysia', 'REGULER', 'PERSEORANGAN', 'Formal (Bekerja pada Pemberi Kerja Berbadan Hukum)', 'Luar Negeri — Malaysia', NULL, 0, 0, 0, 0, NULL, NULL, NULL, 'Data riil PMI BP3MI/Disnaker Kota Makassar Jan-Sept 2026 (REGULER)', 'verified', '2026-11-30 01:41:50', '2026-11-30 01:41:50'),
(227, 'SKSU-2026-0065', '7371202600065', 'company', 'placement', 'MENERBANGKAN ANAK BANGSA (Penempatan Bulgaria)', 'Other Services', 'Panakkukang', 'Masale', 'pmi65@p3mi-makassar.co.id', '081241000065', 'Layanan Penempatan PMI Kota Makassar', '09', 2026, 0, 0, 0, 0, NULL, 'AKAN', 'CPMI / P3MI', 'Kontrak / PKWT', 0, 1, 1, 0, 'S1', NULL, NULL, NULL, NULL, 'Bulgaria', 'P TO P', 'MENERBANGKAN ANAK BANGSA', 'Formal (Bekerja pada Pemberi Kerja Berbadan Hukum)', 'Luar Negeri — Bulgaria', NULL, 0, 0, 0, 0, NULL, NULL, NULL, 'Data riil PMI BP3MI/Disnaker Kota Makassar Jan-Sept 2026 (P TO P)', 'verified', '2026-11-30 01:41:50', '2026-11-30 01:41:50'),
(228, 'SKSU-2026-0066', '7371202600066', 'company', 'placement', 'LAS OLAS INDONESIA (Penempatan Bulgaria)', 'Other Services', 'Panakkukang', 'Masale', 'pmi66@p3mi-makassar.co.id', '081241000066', 'Layanan Penempatan PMI Kota Makassar', '09', 2026, 0, 0, 0, 0, NULL, 'AKAN', 'CPMI / P3MI', 'Kontrak / PKWT', 0, 1, 1, 0, 'SMA/SMK', NULL, NULL, NULL, NULL, 'Bulgaria', 'P TO P', 'LAS OLAS INDONESIA', 'Formal (Bekerja pada Pemberi Kerja Berbadan Hukum)', 'Luar Negeri — Bulgaria', NULL, 0, 0, 0, 0, NULL, NULL, NULL, 'Data riil PMI BP3MI/Disnaker Kota Makassar Jan-Sept 2026 (P TO P)', 'verified', '2026-11-30 01:41:50', '2026-11-30 01:41:50'),
(229, 'SKSU-2026-0067', '7371202600067', 'company', 'placement', 'ANUGERAH DIANTAS (Penempatan Malaysia)', 'Other Services', 'Panakkukang', 'Masale', 'pmi67@p3mi-makassar.co.id', '081241000067', 'Layanan Penempatan PMI Kota Makassar', '09', 2026, 0, 0, 0, 0, NULL, 'AKAN', 'CPMI / P3MI', 'Kontrak / PKWT', 0, 1, 1, 0, 'SD/SMP', NULL, NULL, NULL, NULL, 'Malaysia', 'P TO P', 'ANUGERAH DIANTAS', 'Informal (Bekerja pada Pemberi Kerja Perseorangan atau Rumah Tangga)', 'Luar Negeri — Malaysia', NULL, 0, 0, 0, 0, NULL, NULL, NULL, 'Data riil PMI BP3MI/Disnaker Kota Makassar Jan-Sept 2026 (P TO P)', 'verified', '2026-11-30 01:41:50', '2026-11-30 01:41:50'),
(230, 'SKSU-2026-0068', '7371202600068', 'company', 'placement', 'PERSEORANGAN (Penempatan Jepang)', 'Other Services', 'Panakkukang', 'Masale', 'pmi68@p3mi-makassar.co.id', '081241000068', 'Layanan Penempatan PMI Kota Makassar', '09', 2026, 0, 0, 0, 0, NULL, 'AKAN', 'CPMI / P3MI', 'Kontrak / PKWT', 20, 12, 32, 0, 'SMA/SMK', NULL, NULL, NULL, NULL, 'Jepang', 'SSW', 'PERSEORANGAN', 'Formal (Bekerja pada Pemberi Kerja Berbadan Hukum)', 'Luar Negeri — Jepang', NULL, 0, 0, 0, 0, NULL, NULL, NULL, 'Data riil PMI BP3MI/Disnaker Kota Makassar Jan-Sept 2026 (SSW)', 'verified', '2026-11-30 01:41:50', '2026-11-30 01:41:50'),
(231, 'SKSU-2026-0069', '7371202600069', 'company', 'placement', 'PERSEORANGAN (Penempatan Malaysia)', 'Other Services', 'Panakkukang', 'Masale', 'pmi69@p3mi-makassar.co.id', '081241000069', 'Layanan Penempatan PMI Kota Makassar', '09', 2026, 0, 0, 0, 0, NULL, 'AKAN', 'CPMI / P3MI', 'Kontrak / PKWT', 10, 0, 10, 0, 'SMA/SMK', NULL, NULL, NULL, NULL, 'Malaysia', 'AWAK KAPAL NIAGA MIGRAN PERSEORANGAN', 'PERSEORANGAN', 'Formal (Bekerja pada Pemberi Kerja Berbadan Hukum)', 'Luar Negeri — Malaysia', NULL, 0, 0, 0, 0, NULL, NULL, NULL, 'Data riil PMI BP3MI/Disnaker Kota Makassar Jan-Sept 2026 (AWAK KAPAL NIAGA MIGRAN PERSEORANGAN)', 'verified', '2026-11-30 01:41:50', '2026-11-30 01:41:50'),
(232, 'SKSU-2026-0070', '7371202600070', 'company', 'placement', 'PERSEORANGAN (Penempatan Malaysia)', 'Other Services', 'Panakkukang', 'Masale', 'pmi70@p3mi-makassar.co.id', '081241000070', 'Layanan Penempatan PMI Kota Makassar', '09', 2026, 0, 0, 0, 0, NULL, 'AKAN', 'CPMI / P3MI', 'Kontrak / PKWT', 36, 17, 53, 0, 'SD/SMP', NULL, NULL, NULL, NULL, 'Malaysia', 'PERPANJANG MASA KERJA (INDONESIA)', 'PERSEORANGAN', 'Formal (Bekerja pada Pemberi Kerja Berbadan Hukum)', 'Luar Negeri — Malaysia', NULL, 0, 0, 0, 0, NULL, NULL, NULL, 'Data riil PMI BP3MI/Disnaker Kota Makassar Jan-Sept 2026 (PERPANJANG MASA KERJA (INDONESIA))', 'verified', '2026-11-30 01:41:50', '2026-11-30 01:41:50'),
(233, 'SKSU-2026-0071', '7371202600071', 'company', 'placement', 'PERSEORANGAN (Penempatan Arab Saudi)', 'Other Services', 'Panakkukang', 'Masale', 'pmi71@p3mi-makassar.co.id', '081241000071', 'Layanan Penempatan PMI Kota Makassar', '09', 2026, 0, 0, 0, 0, NULL, 'AKAN', 'CPMI / P3MI', 'Kontrak / PKWT', 11, 5, 16, 0, 'SMA/SMK', NULL, NULL, NULL, NULL, 'Arab Saudi', 'REGULER', 'PERSEORANGAN', 'Formal (Bekerja pada Pemberi Kerja Berbadan Hukum)', 'Luar Negeri — Arab Saudi', NULL, 0, 0, 0, 0, NULL, NULL, NULL, 'Data riil PMI BP3MI/Disnaker Kota Makassar Jan-Sept 2026 (REGULER)', 'verified', '2026-11-30 01:41:50', '2026-11-30 01:41:50');
INSERT INTO `submissions` (`id`, `reference_code`, `official_id`, `organization_type`, `report_type`, `organization_name`, `sector`, `district`, `sub_district`, `email`, `phone`, `address`, `period_month`, `period_year`, `local_workers`, `foreign_workers`, `disabled_workers`, `vacancy_count`, `vacancy_requirements`, `placement_type`, `placement_channel`, `employment_status`, `male_placed`, `female_placed`, `placement_count`, `disability_placed`, `placement_education`, `placement_province`, `placement_regency`, `placement_district`, `placement_sub_district`, `placement_country`, `pmi_program`, `p3mi_name`, `pmi_sector_category`, `placement_location`, `study_program`, `graduate_count`, `job_ready_count`, `employed_graduate_count`, `bkk_partner`, `bkk_registration_number`, `bkk_valid_until`, `bkk_monitoring_checklist`, `notes`, `status`, `created_at`, `updated_at`) VALUES
(234, 'SKSU-2026-0072', '7371202600072', 'company', 'placement', 'PERSEORANGAN (Penempatan Singapura)', 'Transportation & Logistic', 'Panakkukang', 'Masale', 'pmi72@p3mi-makassar.co.id', '081241000072', 'Layanan Penempatan PMI Kota Makassar', '09', 2026, 0, 0, 0, 0, NULL, 'AKAN', 'CPMI / P3MI', 'Kontrak / PKWT', 6, 0, 6, 0, 'SMA/SMK', NULL, NULL, NULL, NULL, 'Singapura', 'PERPANJANG MASA KERJA (INDONESIA)', 'PERSEORANGAN', 'Awak Kapal Niaga Migran', 'Luar Negeri — Singapura', NULL, 0, 0, 0, 0, NULL, NULL, NULL, 'Data riil PMI BP3MI/Disnaker Kota Makassar Jan-Sept 2026 (PERPANJANG MASA KERJA (INDONESIA))', 'verified', '2026-11-30 01:41:50', '2026-11-30 01:41:50'),
(235, 'SKSU-2026-0073', '7371202600073', 'company', 'placement', 'PERSEORANGAN (Penempatan Malaysia)', 'Transportation & Logistic', 'Panakkukang', 'Masale', 'pmi73@p3mi-makassar.co.id', '081241000073', 'Layanan Penempatan PMI Kota Makassar', '09', 2026, 0, 0, 0, 0, NULL, 'AKAN', 'CPMI / P3MI', 'Kontrak / PKWT', 8, 0, 8, 0, 'SMA/SMK', NULL, NULL, NULL, NULL, 'Malaysia', 'PERPANJANG MASA KERJA (INDONESIA)', 'PERSEORANGAN', 'Awak Kapal Niaga Migran', 'Luar Negeri — Malaysia', NULL, 0, 0, 0, 0, NULL, NULL, NULL, 'Data riil PMI BP3MI/Disnaker Kota Makassar Jan-Sept 2026 (PERPANJANG MASA KERJA (INDONESIA))', 'verified', '2026-11-30 01:41:50', '2026-11-30 01:41:50'),
(236, 'SKSU-2026-0074', '7371202600074', 'company', 'placement', 'PERSEORANGAN (Penempatan Malaysia)', 'Other Services', 'Panakkukang', 'Masale', 'pmi74@p3mi-makassar.co.id', '081241000074', 'Layanan Penempatan PMI Kota Makassar', '09', 2026, 0, 0, 0, 0, NULL, 'AKAN', 'CPMI / P3MI', 'Kontrak / PKWT', 0, 2, 2, 0, 'SD/SMP', NULL, NULL, NULL, NULL, 'Malaysia', 'PERPANJANG MASA KERJA (INDONESIA)', 'PERSEORANGAN', 'Informal (Bekerja pada Pemberi Kerja Perseorangan atau Rumah Tangga)', 'Luar Negeri — Malaysia', NULL, 0, 0, 0, 0, NULL, NULL, NULL, 'Data riil PMI BP3MI/Disnaker Kota Makassar Jan-Sept 2026 (PERPANJANG MASA KERJA (INDONESIA))', 'verified', '2026-11-30 01:41:50', '2026-11-30 01:41:50'),
(237, 'SKSU-2026-0075', '7371202600075', 'company', 'placement', 'PERSEORANGAN (Penempatan Jepang)', 'Other Services', 'Panakkukang', 'Masale', 'pmi75@p3mi-makassar.co.id', '081241000075', 'Layanan Penempatan PMI Kota Makassar', '09', 2026, 0, 0, 0, 0, NULL, 'AKAN', 'CPMI / P3MI', 'Kontrak / PKWT', 1, 0, 1, 0, 'S1', NULL, NULL, NULL, NULL, 'Jepang', 'AWAK KAPAL NIAGA MIGRAN PERSEORANGAN', 'PERSEORANGAN', 'Formal (Bekerja pada Pemberi Kerja Berbadan Hukum)', 'Luar Negeri — Jepang', NULL, 0, 0, 0, 0, NULL, NULL, NULL, 'Data riil PMI BP3MI/Disnaker Kota Makassar Jan-Sept 2026 (AWAK KAPAL NIAGA MIGRAN PERSEORANGAN)', 'verified', '2026-11-30 01:41:50', '2026-11-30 01:41:50'),
(238, 'SKSU-2026-0076', '7371202600076', 'company', 'placement', 'PERSEORANGAN (Penempatan Hong Kong)', 'Transportation & Logistic', 'Panakkukang', 'Masale', 'pmi76@p3mi-makassar.co.id', '081241000076', 'Layanan Penempatan PMI Kota Makassar', '09', 2026, 0, 0, 0, 0, NULL, 'AKAN', 'CPMI / P3MI', 'Kontrak / PKWT', 1, 0, 1, 0, 'S1', NULL, NULL, NULL, NULL, 'Hong Kong', 'PERPANJANG MASA KERJA (INDONESIA)', 'PERSEORANGAN', 'Awak Kapal Niaga Migran', 'Luar Negeri — Hong Kong', NULL, 0, 0, 0, 0, NULL, NULL, NULL, 'Data riil PMI BP3MI/Disnaker Kota Makassar Jan-Sept 2026 (PERPANJANG MASA KERJA (INDONESIA))', 'verified', '2026-11-30 01:41:50', '2026-11-30 01:41:50'),
(239, 'SKSU-2026-0077', '7371202600077', 'company', 'placement', 'PERSEORANGAN (Penempatan Pulau Solomon)', 'Other Services', 'Panakkukang', 'Masale', 'pmi77@p3mi-makassar.co.id', '081241000077', 'Layanan Penempatan PMI Kota Makassar', '09', 2026, 0, 0, 0, 0, NULL, 'AKAN', 'CPMI / P3MI', 'Kontrak / PKWT', 1, 0, 1, 0, 'SMA/SMK', NULL, NULL, NULL, NULL, 'Pulau Solomon', 'REGULER', 'PERSEORANGAN', 'Formal (Bekerja pada Pemberi Kerja Berbadan Hukum)', 'Luar Negeri — Pulau Solomon', NULL, 0, 0, 0, 0, NULL, NULL, NULL, 'Data riil PMI BP3MI/Disnaker Kota Makassar Jan-Sept 2026 (REGULER)', 'verified', '2026-11-30 01:41:50', '2026-11-30 01:41:50'),
(240, 'SKSU-2026-0078', '7371202600078', 'company', 'placement', 'PT. SUMA BERJAYA ASRI (Penempatan Taiwan)', 'Other Services', 'Panakkukang', 'Masale', 'pmi78@p3mi-makassar.co.id', '081241000078', 'Layanan Penempatan PMI Kota Makassar', '09', 2026, 0, 0, 0, 0, NULL, 'AKAN', 'CPMI / P3MI', 'Kontrak / PKWT', 0, 1, 1, 0, 'SMA/SMK', NULL, NULL, NULL, NULL, 'Taiwan', 'P TO P', 'PT. SUMA BERJAYA ASRI', 'Informal (Bekerja pada Pemberi Kerja Perseorangan atau Rumah Tangga)', 'Luar Negeri — Taiwan', NULL, 0, 0, 0, 0, NULL, NULL, NULL, 'Data riil PMI BP3MI/Disnaker Kota Makassar Jan-Sept 2026 (P TO P)', 'verified', '2026-11-30 01:41:50', '2026-11-30 01:41:50'),
(241, 'SKSU-2026-0079', '7371202600079', 'company', 'placement', 'PERSEORANGAN (Penempatan Papua Nugini)', 'Other Services', 'Panakkukang', 'Masale', 'pmi79@p3mi-makassar.co.id', '081241000079', 'Layanan Penempatan PMI Kota Makassar', '09', 2026, 0, 0, 0, 0, NULL, 'AKAN', 'CPMI / P3MI', 'Kontrak / PKWT', 2, 0, 2, 0, 'S1', NULL, NULL, NULL, NULL, 'Papua Nugini', 'REGULER', 'PERSEORANGAN', 'Formal (Bekerja pada Pemberi Kerja Berbadan Hukum)', 'Luar Negeri — Papua Nugini', NULL, 0, 0, 0, 0, NULL, NULL, NULL, 'Data riil PMI BP3MI/Disnaker Kota Makassar Jan-Sept 2026 (REGULER)', 'verified', '2026-11-30 01:41:50', '2026-11-30 01:41:50'),
(242, 'SKSU-2026-0080', '7371202600080', 'company', 'placement', 'ANTAR TENAGA MANDIRI (Penempatan Taiwan)', 'Other Services', 'Panakkukang', 'Masale', 'pmi80@p3mi-makassar.co.id', '081241000080', 'Layanan Penempatan PMI Kota Makassar', '09', 2026, 0, 0, 0, 0, NULL, 'AKAN', 'CPMI / P3MI', 'Kontrak / PKWT', 0, 1, 1, 0, 'SMA/SMK', NULL, NULL, NULL, NULL, 'Taiwan', 'P TO P', 'ANTAR TENAGA MANDIRI', 'Informal (Bekerja pada Pemberi Kerja Perseorangan atau Rumah Tangga)', 'Luar Negeri — Taiwan', NULL, 0, 0, 0, 0, NULL, NULL, NULL, 'Data riil PMI BP3MI/Disnaker Kota Makassar Jan-Sept 2026 (P TO P)', 'verified', '2026-11-30 01:41:50', '2026-11-30 01:41:50'),
(243, 'SKSU-2026-0081', '7371202600081', 'company', 'placement', 'PERSEORANGAN (Penempatan Singapura)', 'Other Services', 'Panakkukang', 'Masale', 'pmi81@p3mi-makassar.co.id', '081241000081', 'Layanan Penempatan PMI Kota Makassar', '09', 2026, 0, 0, 0, 0, NULL, 'AKAN', 'CPMI / P3MI', 'Kontrak / PKWT', 43, 0, 43, 0, 'D3', NULL, NULL, NULL, NULL, 'Singapura', 'AWAK KAPAL NIAGA MIGRAN PERSEORANGAN', 'PERSEORANGAN', 'Formal (Bekerja pada Pemberi Kerja Berbadan Hukum)', 'Luar Negeri — Singapura', NULL, 0, 0, 0, 0, NULL, NULL, NULL, 'Data riil PMI BP3MI/Disnaker Kota Makassar Jan-Sept 2026 (AWAK KAPAL NIAGA MIGRAN PERSEORANGAN)', 'verified', '2026-11-30 01:41:50', '2026-11-30 01:41:50'),
(244, 'SKSU-2026-0082', '7371202600082', 'company', 'placement', 'FAHAD FAJAR MUSTIKA (Penempatan Malaysia)', 'Other Services', 'Panakkukang', 'Masale', 'pmi82@p3mi-makassar.co.id', '081241000082', 'Layanan Penempatan PMI Kota Makassar', '09', 2026, 0, 0, 0, 0, NULL, 'AKAN', 'CPMI / P3MI', 'Kontrak / PKWT', 2, 0, 2, 0, 'SMA/SMK', NULL, NULL, NULL, NULL, 'Malaysia', 'P TO P', 'FAHAD FAJAR MUSTIKA', 'Formal (Bekerja pada Pemberi Kerja Berbadan Hukum)', 'Luar Negeri — Malaysia', NULL, 0, 0, 0, 0, NULL, NULL, NULL, 'Data riil PMI BP3MI/Disnaker Kota Makassar Jan-Sept 2026 (P TO P)', 'verified', '2026-11-30 01:41:50', '2026-11-30 01:41:50'),
(245, 'SKSU-2026-0083', '7371202600083', 'company', 'placement', 'TIMURAYA JAYA LESTARI (Penempatan Arab Saudi)', 'Other Services', 'Panakkukang', 'Masale', 'pmi83@p3mi-makassar.co.id', '081241000083', 'Layanan Penempatan PMI Kota Makassar', '09', 2026, 0, 0, 0, 0, NULL, 'AKAN', 'CPMI / P3MI', 'Kontrak / PKWT', 0, 3, 3, 0, 'D3', NULL, NULL, NULL, NULL, 'Arab Saudi', 'P TO P', 'TIMURAYA JAYA LESTARI', 'Formal (Bekerja pada Pemberi Kerja Berbadan Hukum)', 'Luar Negeri — Arab Saudi', NULL, 0, 0, 0, 0, NULL, NULL, NULL, 'Data riil PMI BP3MI/Disnaker Kota Makassar Jan-Sept 2026 (P TO P)', 'verified', '2026-11-30 01:41:50', '2026-11-30 01:41:50'),
(246, 'SKSU-2026-0084', '7371202600084', 'company', 'placement', 'PERSEORANGAN (Penempatan Turki)', 'Other Services', 'Panakkukang', 'Masale', 'pmi84@p3mi-makassar.co.id', '081241000084', 'Layanan Penempatan PMI Kota Makassar', '09', 2026, 0, 0, 0, 0, NULL, 'AKAN', 'CPMI / P3MI', 'Kontrak / PKWT', 1, 2, 3, 0, 'SMA/SMK', NULL, NULL, NULL, NULL, 'Turki', 'REGULER', 'PERSEORANGAN', 'Formal (Bekerja pada Pemberi Kerja Berbadan Hukum)', 'Luar Negeri — Turki', NULL, 0, 0, 0, 0, NULL, NULL, NULL, 'Data riil PMI BP3MI/Disnaker Kota Makassar Jan-Sept 2026 (REGULER)', 'verified', '2026-11-30 01:41:50', '2026-11-30 01:41:50'),
(247, 'SKSU-2026-0085', '7371202600085', 'company', 'placement', 'DANAMON WAHANA TENAGA KERJA (Penempatan Taiwan)', 'Other Services', 'Panakkukang', 'Masale', 'pmi85@p3mi-makassar.co.id', '081241000085', 'Layanan Penempatan PMI Kota Makassar', '09', 2026, 0, 0, 0, 0, NULL, 'AKAN', 'CPMI / P3MI', 'Kontrak / PKWT', 0, 1, 1, 0, 'S1', NULL, NULL, NULL, NULL, 'Taiwan', 'P TO P', 'DANAMON WAHANA TENAGA KERJA', 'Formal (Bekerja pada Pemberi Kerja Berbadan Hukum)', 'Luar Negeri — Taiwan', NULL, 0, 0, 0, 0, NULL, NULL, NULL, 'Data riil PMI BP3MI/Disnaker Kota Makassar Jan-Sept 2026 (P TO P)', 'verified', '2026-11-30 01:41:50', '2026-11-30 01:41:50'),
(248, 'SKSU-2026-0086', '7371202600086', 'company', 'placement', 'TENRIAWARU ELIT INTERNASIONAL (Penempatan Kroasia)', 'Other Services', 'Panakkukang', 'Masale', 'pmi86@p3mi-makassar.co.id', '081241000086', 'Layanan Penempatan PMI Kota Makassar', '09', 2026, 0, 0, 0, 0, NULL, 'AKAN', 'CPMI / P3MI', 'Kontrak / PKWT', 0, 1, 1, 0, 'S1', NULL, NULL, NULL, NULL, 'Kroasia', 'P TO P', 'TENRIAWARU ELIT INTERNASIONAL', 'Formal (Bekerja pada Pemberi Kerja Berbadan Hukum)', 'Luar Negeri — Kroasia', NULL, 0, 0, 0, 0, NULL, NULL, NULL, 'Data riil PMI BP3MI/Disnaker Kota Makassar Jan-Sept 2026 (P TO P)', 'verified', '2026-11-30 01:41:50', '2026-11-30 01:41:50'),
(249, 'SKSU-2026-0087', '7371202600087', 'company', 'placement', 'ALFIRA PERDANA JAYA (Penempatan Taiwan)', 'Other Services', 'Panakkukang', 'Masale', 'pmi87@p3mi-makassar.co.id', '081241000087', 'Layanan Penempatan PMI Kota Makassar', '09', 2026, 0, 0, 0, 0, NULL, 'AKAN', 'CPMI / P3MI', 'Kontrak / PKWT', 1, 0, 1, 0, 'SMA/SMK', NULL, NULL, NULL, NULL, 'Taiwan', 'P TO P', 'ALFIRA PERDANA JAYA', 'Formal (Bekerja pada Pemberi Kerja Berbadan Hukum)', 'Luar Negeri — Taiwan', NULL, 0, 0, 0, 0, NULL, NULL, NULL, 'Data riil PMI BP3MI/Disnaker Kota Makassar Jan-Sept 2026 (P TO P)', 'verified', '2026-11-30 01:41:50', '2026-11-30 01:41:50'),
(250, 'SKSU-2026-0088', '7371202600088', 'company', 'placement', 'PERSEORANGAN (Penempatan Brunei Darussalam)', 'Other Services', 'Panakkukang', 'Masale', 'pmi88@p3mi-makassar.co.id', '081241000088', 'Layanan Penempatan PMI Kota Makassar', '09', 2026, 0, 0, 0, 0, NULL, 'AKAN', 'CPMI / P3MI', 'Kontrak / PKWT', 1, 0, 1, 0, 'SMA/SMK', NULL, NULL, NULL, NULL, 'Brunei Darussalam', 'REGULER', 'PERSEORANGAN', 'Formal (Bekerja pada Pemberi Kerja Berbadan Hukum)', 'Luar Negeri — Brunei Darussalam', NULL, 0, 0, 0, 0, NULL, NULL, NULL, 'Data riil PMI BP3MI/Disnaker Kota Makassar Jan-Sept 2026 (REGULER)', 'verified', '2026-11-30 01:41:50', '2026-11-30 01:41:50'),
(251, 'SKSU-2026-0089', '7371202600089', 'company', 'placement', 'NAYAKA KALYANA (Penempatan Taiwan)', 'Other Services', 'Panakkukang', 'Masale', 'pmi89@p3mi-makassar.co.id', '081241000089', 'Layanan Penempatan PMI Kota Makassar', '09', 2026, 0, 0, 0, 0, NULL, 'AKAN', 'CPMI / P3MI', 'Kontrak / PKWT', 0, 1, 1, 0, 'SMA/SMK', NULL, NULL, NULL, NULL, 'Taiwan', 'P TO P', 'NAYAKA KALYANA', 'Informal (Bekerja pada Pemberi Kerja Perseorangan atau Rumah Tangga)', 'Luar Negeri — Taiwan', NULL, 0, 0, 0, 0, NULL, NULL, NULL, 'Data riil PMI BP3MI/Disnaker Kota Makassar Jan-Sept 2026 (P TO P)', 'verified', '2026-11-30 01:41:50', '2026-11-30 01:41:50'),
(252, 'SKSU-2026-0090', '7371202600090', 'company', 'placement', 'TENRIAWARU ELIT INTERNASIONAL (Penempatan Bulgaria)', 'Other Services', 'Panakkukang', 'Masale', 'pmi90@p3mi-makassar.co.id', '081241000090', 'Layanan Penempatan PMI Kota Makassar', '09', 2026, 0, 0, 0, 0, NULL, 'AKAN', 'CPMI / P3MI', 'Kontrak / PKWT', 0, 1, 1, 0, 'S1', NULL, NULL, NULL, NULL, 'Bulgaria', 'P TO P', 'TENRIAWARU ELIT INTERNASIONAL', 'Formal (Bekerja pada Pemberi Kerja Berbadan Hukum)', 'Luar Negeri — Bulgaria', NULL, 0, 0, 0, 0, NULL, NULL, NULL, 'Data riil PMI BP3MI/Disnaker Kota Makassar Jan-Sept 2026 (P TO P)', 'verified', '2026-11-30 01:41:50', '2026-11-30 01:41:50'),
(253, 'SKSU-2026-0091', '7371202600091', 'company', 'placement', 'PERSEORANGAN (Penempatan Montenegro)', 'Other Services', 'Panakkukang', 'Masale', 'pmi91@p3mi-makassar.co.id', '081241000091', 'Layanan Penempatan PMI Kota Makassar', '09', 2026, 0, 0, 0, 0, NULL, 'AKAN', 'CPMI / P3MI', 'Kontrak / PKWT', 0, 1, 1, 0, 'SMA/SMK', NULL, NULL, NULL, NULL, 'Montenegro', 'REGULER', 'PERSEORANGAN', 'Formal (Bekerja pada Pemberi Kerja Berbadan Hukum)', 'Luar Negeri — Montenegro', NULL, 0, 0, 0, 0, NULL, NULL, NULL, 'Data riil PMI BP3MI/Disnaker Kota Makassar Jan-Sept 2026 (REGULER)', 'verified', '2026-11-30 01:41:50', '2026-11-30 01:41:50'),
(254, 'SKSU-2026-0092', '7371202600092', 'company', 'placement', 'PERSEORANGAN (Penempatan Uni Emirat Arab)', 'Transportation & Logistic', 'Panakkukang', 'Masale', 'pmi92@p3mi-makassar.co.id', '081241000092', 'Layanan Penempatan PMI Kota Makassar', '09', 2026, 0, 0, 0, 0, NULL, 'AKAN', 'CPMI / P3MI', 'Kontrak / PKWT', 2, 0, 2, 0, 'D3', NULL, NULL, NULL, NULL, 'Uni Emirat Arab', 'PERPANJANG MASA KERJA (INDONESIA)', 'PERSEORANGAN', 'Awak Kapal Niaga Migran', 'Luar Negeri — Uni Emirat Arab', NULL, 0, 0, 0, 0, NULL, NULL, NULL, 'Data riil PMI BP3MI/Disnaker Kota Makassar Jan-Sept 2026 (PERPANJANG MASA KERJA (INDONESIA))', 'verified', '2026-11-30 01:41:50', '2026-11-30 01:41:50'),
(255, 'SKSU-2026-0093', '7371202600093', 'company', 'placement', 'SEJAHTERA EKA PRATAMA (Penempatan Malaysia)', 'Other Services', 'Panakkukang', 'Masale', 'pmi93@p3mi-makassar.co.id', '081241000093', 'Layanan Penempatan PMI Kota Makassar', '09', 2026, 0, 0, 0, 0, NULL, 'AKAN', 'CPMI / P3MI', 'Kontrak / PKWT', 0, 1, 1, 0, 'SMA/SMK', NULL, NULL, NULL, NULL, 'Malaysia', 'P TO P', 'SEJAHTERA EKA PRATAMA', 'Informal (Bekerja pada Pemberi Kerja Perseorangan atau Rumah Tangga)', 'Luar Negeri — Malaysia', NULL, 0, 0, 0, 0, NULL, NULL, NULL, 'Data riil PMI BP3MI/Disnaker Kota Makassar Jan-Sept 2026 (P TO P)', 'verified', '2026-11-30 01:41:50', '2026-11-30 01:41:50'),
(256, 'SKSU-2026-0094', '7371202600094', 'company', 'placement', 'TENRIAWARU ELIT INTERNASIONAL (Penempatan Yunani)', 'Other Services', 'Panakkukang', 'Masale', 'pmi94@p3mi-makassar.co.id', '081241000094', 'Layanan Penempatan PMI Kota Makassar', '09', 2026, 0, 0, 0, 0, NULL, 'AKAN', 'CPMI / P3MI', 'Kontrak / PKWT', 0, 1, 1, 0, 'SMA/SMK', NULL, NULL, NULL, NULL, 'Yunani', 'P TO P', 'TENRIAWARU ELIT INTERNASIONAL', 'Formal (Bekerja pada Pemberi Kerja Berbadan Hukum)', 'Luar Negeri — Yunani', NULL, 0, 0, 0, 0, NULL, NULL, NULL, 'Data riil PMI BP3MI/Disnaker Kota Makassar Jan-Sept 2026 (P TO P)', 'verified', '2026-11-30 01:41:50', '2026-11-30 01:41:50'),
(257, 'SKSU-2026-0095', '7371202600095', 'company', 'placement', 'AL WIHDAH JAYA SENTOSA (Penempatan Malaysia)', 'Other Services', 'Panakkukang', 'Masale', 'pmi95@p3mi-makassar.co.id', '081241000095', 'Layanan Penempatan PMI Kota Makassar', '09', 2026, 0, 0, 0, 0, NULL, 'AKAN', 'CPMI / P3MI', 'Kontrak / PKWT', 2, 1, 3, 0, 'SD/SMP', NULL, NULL, NULL, NULL, 'Malaysia', 'P TO P', 'AL WIHDAH JAYA SENTOSA', 'Formal (Bekerja pada Pemberi Kerja Berbadan Hukum)', 'Luar Negeri — Malaysia', NULL, 0, 0, 0, 0, NULL, NULL, NULL, 'Data riil PMI BP3MI/Disnaker Kota Makassar Jan-Sept 2026 (P TO P)', 'verified', '2026-11-30 01:41:50', '2026-11-30 01:41:50'),
(258, 'SKSU-2026-0096', '7371202600096', 'company', 'placement', 'PERSEORANGAN (Penempatan Singapura)', 'Other Services', 'Panakkukang', 'Masale', 'pmi96@p3mi-makassar.co.id', '081241000096', 'Layanan Penempatan PMI Kota Makassar', '09', 2026, 0, 0, 0, 0, NULL, 'AKAN', 'CPMI / P3MI', 'Kontrak / PKWT', 2, 0, 2, 0, 'D3', NULL, NULL, NULL, NULL, 'Singapura', 'PERPANJANG MASA KERJA (INDONESIA)', 'PERSEORANGAN', 'Formal (Bekerja pada Pemberi Kerja Berbadan Hukum)', 'Luar Negeri — Singapura', NULL, 0, 0, 0, 0, NULL, NULL, NULL, 'Data riil PMI BP3MI/Disnaker Kota Makassar Jan-Sept 2026 (PERPANJANG MASA KERJA (INDONESIA))', 'verified', '2026-11-30 01:41:50', '2026-11-30 01:41:50'),
(259, 'SKSU-2026-0097', '7371202600097', 'company', 'placement', 'PERSEORANGAN (Penempatan Korea Selatan)', 'Transportation & Logistic', 'Panakkukang', 'Masale', 'pmi97@p3mi-makassar.co.id', '081241000097', 'Layanan Penempatan PMI Kota Makassar', '09', 2026, 0, 0, 0, 0, NULL, 'AKAN', 'CPMI / P3MI', 'Kontrak / PKWT', 1, 0, 1, 0, 'S1', NULL, NULL, NULL, NULL, 'Korea Selatan', 'PERPANJANG MASA KERJA (INDONESIA)', 'PERSEORANGAN', 'Awak Kapal Niaga Migran', 'Luar Negeri — Korea Selatan', NULL, 0, 0, 0, 0, NULL, NULL, NULL, 'Data riil PMI BP3MI/Disnaker Kota Makassar Jan-Sept 2026 (PERPANJANG MASA KERJA (INDONESIA))', 'verified', '2026-11-30 01:41:50', '2026-11-30 01:41:50'),
(260, 'SKSU-2026-0098', '7371202600098', 'company', 'placement', 'PERSEORANGAN (Penempatan Kuwait)', 'Transportation & Logistic', 'Panakkukang', 'Masale', 'pmi98@p3mi-makassar.co.id', '081241000098', 'Layanan Penempatan PMI Kota Makassar', '09', 2026, 0, 0, 0, 0, NULL, 'AKAN', 'CPMI / P3MI', 'Kontrak / PKWT', 2, 0, 2, 0, 'SMA/SMK', NULL, NULL, NULL, NULL, 'Kuwait', 'PERPANJANG MASA KERJA (INDONESIA)', 'PERSEORANGAN', 'Awak Kapal Niaga Migran', 'Luar Negeri — Kuwait', NULL, 0, 0, 0, 0, NULL, NULL, NULL, 'Data riil PMI BP3MI/Disnaker Kota Makassar Jan-Sept 2026 (PERPANJANG MASA KERJA (INDONESIA))', 'verified', '2026-11-30 01:41:50', '2026-11-30 01:41:50'),
(261, 'SKSU-2026-0099', '7371202600099', 'company', 'placement', 'NANGUMA SEJATI (Penempatan Arab Saudi)', 'Other Services', 'Panakkukang', 'Masale', 'pmi99@p3mi-makassar.co.id', '081241000099', 'Layanan Penempatan PMI Kota Makassar', '09', 2026, 0, 0, 0, 0, NULL, 'AKAN', 'CPMI / P3MI', 'Kontrak / PKWT', 1, 0, 1, 0, 'S1', NULL, NULL, NULL, NULL, 'Arab Saudi', 'P TO P', 'NANGUMA SEJATI', 'Formal (Bekerja pada Pemberi Kerja Berbadan Hukum)', 'Luar Negeri — Arab Saudi', NULL, 0, 0, 0, 0, NULL, NULL, NULL, 'Data riil PMI BP3MI/Disnaker Kota Makassar Jan-Sept 2026 (P TO P)', 'verified', '2026-11-30 01:41:50', '2026-11-30 01:41:50'),
(262, 'SKSU-2026-0100', '7371202600100', 'company', 'placement', 'PERSEORANGAN (Penempatan Kuwait)', 'Other Services', 'Panakkukang', 'Masale', 'pmi100@p3mi-makassar.co.id', '081241000100', 'Layanan Penempatan PMI Kota Makassar', '09', 2026, 0, 0, 0, 0, NULL, 'AKAN', 'CPMI / P3MI', 'Kontrak / PKWT', 2, 0, 2, 0, 'D3', NULL, NULL, NULL, NULL, 'Kuwait', 'AWAK KAPAL NIAGA MIGRAN PERSEORANGAN', 'PERSEORANGAN', 'Formal (Bekerja pada Pemberi Kerja Berbadan Hukum)', 'Luar Negeri — Kuwait', NULL, 0, 0, 0, 0, NULL, NULL, NULL, 'Data riil PMI BP3MI/Disnaker Kota Makassar Jan-Sept 2026 (AWAK KAPAL NIAGA MIGRAN PERSEORANGAN)', 'verified', '2026-11-30 01:41:50', '2026-11-30 01:41:50'),
(263, 'SKSU-2026-0101', '7371202600101', 'company', 'placement', 'PERSEORANGAN (Penempatan Kuwait)', 'Other Services', 'Panakkukang', 'Masale', 'pmi101@p3mi-makassar.co.id', '081241000101', 'Layanan Penempatan PMI Kota Makassar', '09', 2026, 0, 0, 0, 0, NULL, 'AKAN', 'CPMI / P3MI', 'Kontrak / PKWT', 0, 1, 1, 0, 'SMA/SMK', NULL, NULL, NULL, NULL, 'Kuwait', 'REGULER', 'PERSEORANGAN', 'Formal (Bekerja pada Pemberi Kerja Berbadan Hukum)', 'Luar Negeri — Kuwait', NULL, 0, 0, 0, 0, NULL, NULL, NULL, 'Data riil PMI BP3MI/Disnaker Kota Makassar Jan-Sept 2026 (REGULER)', 'verified', '2026-11-30 01:41:50', '2026-11-30 01:41:50'),
(264, 'SKSU-2026-0102', '7371202600102', 'company', 'placement', 'CITRA PUTRA INDARAB (Penempatan Taiwan)', 'Other Services', 'Panakkukang', 'Masale', 'pmi102@p3mi-makassar.co.id', '081241000102', 'Layanan Penempatan PMI Kota Makassar', '09', 2026, 0, 0, 0, 0, NULL, 'AKAN', 'CPMI / P3MI', 'Kontrak / PKWT', 1, 0, 1, 0, 'SMA/SMK', NULL, NULL, NULL, NULL, 'Taiwan', 'P TO P', 'CITRA PUTRA INDARAB', 'Formal (Bekerja pada Pemberi Kerja Berbadan Hukum)', 'Luar Negeri — Taiwan', NULL, 0, 0, 0, 0, NULL, NULL, NULL, 'Data riil PMI BP3MI/Disnaker Kota Makassar Jan-Sept 2026 (P TO P)', 'verified', '2026-11-30 01:41:50', '2026-11-30 01:41:50'),
(265, 'SKSU-2026-0103', '7371202600103', 'company', 'placement', 'PERSEORANGAN (Penempatan Arab Saudi)', 'Other Services', 'Panakkukang', 'Masale', 'pmi103@p3mi-makassar.co.id', '081241000103', 'Layanan Penempatan PMI Kota Makassar', '09', 2026, 0, 0, 0, 0, NULL, 'AKAN', 'CPMI / P3MI', 'Kontrak / PKWT', 0, 1, 1, 0, 'D3', NULL, NULL, NULL, NULL, 'Arab Saudi', 'PERPANJANG MASA KERJA (INDONESIA)', 'PERSEORANGAN', 'Formal (Bekerja pada Pemberi Kerja Berbadan Hukum)', 'Luar Negeri — Arab Saudi', NULL, 0, 0, 0, 0, NULL, NULL, NULL, 'Data riil PMI BP3MI/Disnaker Kota Makassar Jan-Sept 2026 (PERPANJANG MASA KERJA (INDONESIA))', 'verified', '2026-11-30 01:41:50', '2026-11-30 01:41:50'),
(266, 'SKSU-2026-0104', '7371202600104', 'company', 'placement', 'VITA MELATI INDONESIA (Penempatan Hong Kong)', 'Other Services', 'Panakkukang', 'Masale', 'pmi104@p3mi-makassar.co.id', '081241000104', 'Layanan Penempatan PMI Kota Makassar', '09', 2026, 0, 0, 0, 0, NULL, 'AKAN', 'CPMI / P3MI', 'Kontrak / PKWT', 0, 1, 1, 0, 'SD/SMP', NULL, NULL, NULL, NULL, 'Hong Kong', 'P TO P', 'VITA MELATI INDONESIA', 'Informal (Bekerja pada Pemberi Kerja Perseorangan atau Rumah Tangga)', 'Luar Negeri — Hong Kong', NULL, 0, 0, 0, 0, NULL, NULL, NULL, 'Data riil PMI BP3MI/Disnaker Kota Makassar Jan-Sept 2026 (P TO P)', 'verified', '2026-11-30 01:41:50', '2026-11-30 01:41:50'),
(267, 'SKSU-2026-0105', '7371202600105', 'company', 'placement', 'PERSEORANGAN (Penempatan Bosnia dan Herzegovina)', 'Other Services', 'Panakkukang', 'Masale', 'pmi105@p3mi-makassar.co.id', '081241000105', 'Layanan Penempatan PMI Kota Makassar', '09', 2026, 0, 0, 0, 0, NULL, 'AKAN', 'CPMI / P3MI', 'Kontrak / PKWT', 1, 0, 1, 0, 'D3', NULL, NULL, NULL, NULL, 'Bosnia dan Herzegovina', 'REGULER', 'PERSEORANGAN', 'Formal (Bekerja pada Pemberi Kerja Berbadan Hukum)', 'Luar Negeri — Bosnia dan Herzegovina', NULL, 0, 0, 0, 0, NULL, NULL, NULL, 'Data riil PMI BP3MI/Disnaker Kota Makassar Jan-Sept 2026 (REGULER)', 'verified', '2026-11-30 01:41:50', '2026-11-30 01:41:50'),
(268, 'SKSU-2026-0106', '7371202600106', 'company', 'placement', 'PERSEORANGAN (Penempatan Taiwan)', 'Other Services', 'Panakkukang', 'Masale', 'pmi106@p3mi-makassar.co.id', '081241000106', 'Layanan Penempatan PMI Kota Makassar', '09', 2026, 0, 0, 0, 0, NULL, 'AKAN', 'CPMI / P3MI', 'Kontrak / PKWT', 0, 1, 1, 0, 'SD/SMP', NULL, NULL, NULL, NULL, 'Taiwan', 'PEKERJA TINGKAT MENENGAH (TAIWAN)', 'PERSEORANGAN', 'Informal (Bekerja pada Pemberi Kerja Perseorangan atau Rumah Tangga)', 'Luar Negeri — Taiwan', NULL, 0, 0, 0, 0, NULL, NULL, NULL, 'Data riil PMI BP3MI/Disnaker Kota Makassar Jan-Sept 2026 (PEKERJA TINGKAT MENENGAH (TAIWAN))', 'verified', '2026-11-30 01:41:50', '2026-11-30 01:41:50'),
(269, 'SKSU-2026-0107', '7371202600107', 'company', 'placement', 'PERSEORANGAN (Penempatan Singapura)', 'Transportation & Logistic', 'Panakkukang', 'Masale', 'pmi107@p3mi-makassar.co.id', '081241000107', 'Layanan Penempatan PMI Kota Makassar', '09', 2026, 0, 0, 0, 0, NULL, 'AKAN', 'CPMI / P3MI', 'Kontrak / PKWT', 1, 0, 1, 0, 'SMA/SMK', NULL, NULL, NULL, NULL, 'Singapura', 'PERPANJANG MASA KERJA (INDONESIA)', 'PERSEORANGAN', 'Awak Kapal Perikanan Migran', 'Luar Negeri — Singapura', NULL, 0, 0, 0, 0, NULL, NULL, NULL, 'Data riil PMI BP3MI/Disnaker Kota Makassar Jan-Sept 2026 (PERPANJANG MASA KERJA (INDONESIA))', 'verified', '2026-11-30 01:41:50', '2026-11-30 01:41:50'),
(270, 'SKSU-2026-0108', '7371202600108', 'company', 'placement', 'PT EPITERMA MAS INDONESIA (Penempatan Zambia)', 'Other Services', 'Panakkukang', 'Masale', 'pmi108@p3mi-makassar.co.id', '081241000108', 'Layanan Penempatan PMI Kota Makassar', '09', 2026, 0, 0, 0, 0, NULL, 'AKAN', 'CPMI / P3MI', 'Kontrak / PKWT', 1, 0, 1, 0, 'SMA/SMK', NULL, NULL, NULL, NULL, 'Zambia', 'UKPS', 'PT EPITERMA MAS INDONESIA', 'Formal (Bekerja pada Pemberi Kerja Berbadan Hukum)', 'Luar Negeri — Zambia', NULL, 0, 0, 0, 0, NULL, NULL, NULL, 'Data riil PMI BP3MI/Disnaker Kota Makassar Jan-Sept 2026 (UKPS)', 'verified', '2026-11-30 01:41:50', '2026-11-30 01:41:50'),
(271, 'SKSU-2026-0109', '7371202600109', 'company', 'placement', 'PERSEORANGAN (Penempatan Maladewa)', 'Other Services', 'Panakkukang', 'Masale', 'pmi109@p3mi-makassar.co.id', '081241000109', 'Layanan Penempatan PMI Kota Makassar', '09', 2026, 0, 0, 0, 0, NULL, 'AKAN', 'CPMI / P3MI', 'Kontrak / PKWT', 1, 0, 1, 0, 'D3', NULL, NULL, NULL, NULL, 'Maladewa', 'PERPANJANG MASA KERJA (INDONESIA)', 'PERSEORANGAN', 'Formal (Bekerja pada Pemberi Kerja Berbadan Hukum)', 'Luar Negeri — Maladewa', NULL, 0, 0, 0, 0, NULL, NULL, NULL, 'Data riil PMI BP3MI/Disnaker Kota Makassar Jan-Sept 2026 (PERPANJANG MASA KERJA (INDONESIA))', 'verified', '2026-11-30 01:41:50', '2026-11-30 01:41:50'),
(272, 'SKSU-2026-WLLK1', '7371202690001', 'company', 'vacancies', 'PT. BANK SULSELBAR (CABANG UTAMA MAKASSAR)', 'Banking & Financial Services', 'Ujung Pandang', 'Losari', 'rekrutmen@banksulselbar.co.id', '0411-859171', 'Jl. Dr. Sam Ratulangi No. 16, Kota Makassar', '11', 2026, 0, 0, 0, 25, 'Domisili Kota Makassar, usia maksimal 27 tahun, berpenampilan menarik, terbuka untuk penyandang disabilitas fisik ringan pada posisi back-office.', NULL, NULL, NULL, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, 0, 0, NULL, NULL, NULL, 'Menunggu verifikasi staf Bidang Penta untuk publikasi bursa kerja.', 'submitted', '2026-11-30 01:41:50', '2026-11-30 01:41:50'),
(273, 'SKSU-2026-BKK01', '7371202690002', 'school', 'bkk', 'BKK SMK NEGERI 1 MAKASSAR', 'Education & Training', 'Rappocini', 'Banta-Bantaeng', 'bkk@smkn1makassar.sch.id', '0411-872310', 'Jl. Andi Mangerangi No. 38, Kota Makassar', '11', 2026, 0, 0, 0, 0, NULL, NULL, NULL, NULL, 0, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Teknik Komputer & Jaringan / Akuntansi', 340, 265, 198, 1, '560/042/DISNAKER-BKK/2026', '2029-08-17', '[\"Legalitas & SK Pendirian BKK\", \"Struktur Organisasi & Kelengkapan Personil\", \"Sekretariat / Kantor & Sarana Prasarana\", \"SOP Bursa Kerja & Layanan Informasi Pasar Kerja\", \"Kemitraan Perusahaan / Link & Match IDUKA\", \"Program Kerja BKK & Penyuluhan Jabatan\", \"Database & Tracer Alumni (Penelusuran Lulusan)\", \"Pelaporan & Evaluasi Kegiatan ke Disnaker\"]', 'Hasil pemantauan BKK aktif terakreditasi Bidang Penta.', 'verified', '2026-11-30 01:41:50', '2026-11-30 01:41:50'),
(274, 'SKSU-2026-AKSUS', '7371202690003', 'disability-organization', 'disability', 'PERKUMPULAN PENYANDANG DISABILITAS INDONESIA (PPDI) MAKASSAR', 'Government, Non Profit & Public Facilities', 'Tamalate', 'Tanjung Merdeka', 'sekretariat@ppdi-makassar.or.id', '081355442211', 'Jl. Metro Tanjung Bunga, Kota Makassar', '10', 2026, 0, 0, 24, 0, NULL, 'AKSUS', 'Walk-in Interview', 'Kontrak / PKWT', 10, 8, 18, 18, 'SMA/SMK', 'Sulawesi Selatan', 'Kota Makassar', 'Panakkukang', 'Masale', NULL, NULL, NULL, NULL, 'Kel. Masale, Kec. Panakkukang, Kota Makassar, Sulawesi Selatan', NULL, 0, 0, 0, 0, NULL, NULL, NULL, 'Penempatan tenaga kerja inklusi sektor ritel & perhotelan Makassar.', 'verified', '2026-11-30 01:41:50', '2026-11-30 01:41:50');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('super_admin','admin_penta') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'admin_penta',
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `role`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Super Admin Penta', 'superadmin@disnaker.makassarkota.go.id', 'super_admin', NULL, '$2y$12$ZP1TPvAK.eMPWaSSsSoQoOld/C4gfHES7BjBFN1QkOXxlCW3vL6.i', NULL, '2026-11-28 08:08:28', '2026-11-28 08:08:28'),
(2, 'Staf Bidang Penta', 'verifikator@disnaker.makassarkota.go.id', 'admin_penta', NULL, '$2y$12$mb0/NeijlUF1fdl9YivBwuRIjnBEBtQAvj0UvxnWzxzwLBDIJpAJS', 'nbFce2SjFmpeR1y7dZjgDZqEOXUaxpiiR62ZYpW2jw5eMPS6mBGoqISVRtxA', '2026-11-28 08:08:28', '2026-11-28 08:08:28');

-- --------------------------------------------------------

--
-- Table structure for table `vacancy_items`
--

CREATE TABLE `vacancy_items` (
  `id` bigint UNSIGNED NOT NULL,
  `submission_id` bigint UNSIGNED NOT NULL,
  `position_title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `vacancy_count` int UNSIGNED NOT NULL DEFAULT '1',
  `male_count` int UNSIGNED NOT NULL DEFAULT '0',
  `female_count` int UNSIGNED NOT NULL DEFAULT '0',
  `education_level` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'SMA/SMK',
  `disability_inclusive` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `vacancy_items`
--

INSERT INTO `vacancy_items` (`id`, `submission_id`, `position_title`, `vacancy_count`, `male_count`, `female_count`, `education_level`, `disability_inclusive`, `created_at`, `updated_at`) VALUES
(107, 272, 'Customer Service & Teller', 15, 6, 9, 'S1', 0, '2026-11-30 01:41:50', '2026-11-30 01:41:50'),
(108, 272, 'Staf Administrasi & Back Office', 10, 5, 5, 'D3', 1, '2026-11-30 01:41:50', '2026-11-30 01:41:50');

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
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  ADD KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`);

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
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `submissions`
--
ALTER TABLE `submissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `submissions_reference_code_unique` (`reference_code`),
  ADD KEY `submissions_official_id_index` (`official_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indexes for table `vacancy_items`
--
ALTER TABLE `vacancy_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `vacancy_items_submission_id_foreign` (`submission_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `submissions`
--
ALTER TABLE `submissions`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=275;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `vacancy_items`
--
ALTER TABLE `vacancy_items`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=109;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `vacancy_items`
--
ALTER TABLE `vacancy_items`
  ADD CONSTRAINT `vacancy_items_submission_id_foreign` FOREIGN KEY (`submission_id`) REFERENCES `submissions` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
