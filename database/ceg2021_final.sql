-- phpMyAdmin SQL Dump
-- version 5.0.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 09, 2021 at 11:04 PM
-- Server version: 10.4.13-MariaDB
-- PHP Version: 7.4.8

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ceg2021_final`
--

-- --------------------------------------------------------

--
-- Table structure for table `barang`
--

CREATE TABLE `barang` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `harga_beli` double NOT NULL,
  `harga_jual` double NOT NULL,
  `keterangan` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis` enum('alat','bahan','produk') COLLATE utf8mb4_unicode_ci NOT NULL,
  `pembagi_waktu` double NOT NULL,
  `pengali_waktu` double NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `barang`
--

INSERT INTO `barang` (`id`, `nama`, `harga_beli`, `harga_jual`, `keterangan`, `jenis`, `pembagi_waktu`, `pengali_waktu`, `created_at`, `updated_at`) VALUES
(1, 'Cooker', 10000, 5000, 'unit', 'alat', 0, 0, '2021-01-27 08:24:41', '2021-01-28 01:07:10'),
(2, 'Packager', 35000, 17500, 'unit', 'alat', 0, 0, '2021-01-27 08:25:18', '2021-01-27 08:25:18'),
(3, 'Starch Mogul', 10000, 5000, 'unit', 'alat', 0, 0, '2021-01-27 15:25:31', '2021-01-27 15:25:31'),
(4, 'Washer', 30000, 15000, 'unit', 'alat', 0, 0, '2021-01-27 15:25:31', '2021-01-27 15:25:31'),
(5, 'Storage', 5000, 2500, 'unit', 'alat', 0, 0, '2021-01-27 15:25:31', '2021-01-27 15:25:31'),
(6, 'Heat Exchanger', 35000, 17500, 'unit', 'alat', 0, 0, '2021-01-27 15:25:31', '2021-01-27 15:25:31'),
(7, 'Mixer', 75000, 37500, 'unit', 'alat', 0, 0, '2021-01-27 15:25:31', '2021-01-27 15:25:31'),
(8, 'Pasteurizer', 80000, 40000, 'unit', 'alat', 0, 0, '2021-01-27 15:25:31', '2021-01-27 15:25:31'),
(9, 'Alat Pemindah', 15000, 7500, 'unit', 'alat', 0, 0, '2021-01-27 15:25:31', '2021-01-27 15:25:31'),
(10, 'Dryer', 40000, 20000, 'unit', 'alat', 0, 0, '2021-01-27 15:25:31', '2021-01-27 15:25:31'),
(11, 'Separator', 30000, 15000, 'unit', 'alat', 0, 0, '2021-01-27 15:25:31', '2021-01-27 15:25:31'),
(12, 'Size Reductor', 45000, 22500, 'unit', 'alat', 0, 0, '2021-01-27 15:25:31', '2021-01-27 15:25:31'),
(13, 'Air', 10, 5, 'Liter', 'bahan', 0, 0, '2021-01-27 15:25:31', '2021-01-27 15:25:31'),
(14, 'Kacang Kedelai terendam Air', 650, 325, 'Kg', 'bahan', 0, 0, '2021-01-27 15:25:31', '2021-01-27 15:25:31'),
(15, 'Stroberi', 330, 165, 'Kg', 'bahan', 0, 0, '2021-01-27 15:25:31', '2021-01-27 15:25:31'),
(16, 'Gula', 100, 50, 'Kg', 'bahan', 0, 0, '2021-01-27 15:25:31', '2021-01-27 15:25:31'),
(17, 'KCl', 1000, 500, 'Liter', 'bahan', 0, 0, '2021-01-27 15:25:31', '2021-01-27 15:25:31'),
(18, 'KOH', 65, 32.5, 'Liter', 'bahan', 0, 0, '2021-01-27 15:25:31', '2021-01-27 15:25:31'),
(19, 'Perisa', 670, 335, 'Liter', 'bahan', 0, 0, '2021-01-27 15:25:31', '2021-01-27 15:25:31'),
(20, 'Rumput Laut', 50, 25, 'Kg', 'bahan', 0, 0, '2021-01-27 15:25:31', '2021-01-27 15:25:31'),
(23, 'Asam Sitrat', 108, 54, 'Kg', 'bahan', 0, 0, '2021-01-27 15:25:31', '2021-01-27 15:25:31'),
(24, 'Sirup Glukosa', 450, 225, 'Liter', 'bahan', 0, 0, '2021-01-27 15:25:31', '2021-01-27 15:25:31'),
(25, 'Karagenan', 500, 0, '500 gram', 'produk', 1, 20, '2021-01-27 15:25:31', '2021-01-27 15:25:31'),
(27, 'Selai Stroberi', 350, 0, '350 gram', 'produk', 120, 30, '2021-01-27 15:25:31', '2021-01-27 15:25:31'),
(28, 'Susu Kedelai', 485, 0, '485 gram', 'produk', 24, 24, '2021-01-27 15:25:31', '2021-01-27 15:25:31'),
(29, 'Gummy Candy', 240, 0, '240 gram', 'produk', 30, 6, '2021-01-27 15:25:31', '2021-01-27 15:25:31'),
(30, 'Karagenan', 0, 0, 'Kg', 'bahan', 0, 0, '2021-01-27 10:35:04', '2021-01-27 10:35:04');

-- --------------------------------------------------------

--
-- Table structure for table `bulan`
--

CREATE TABLE `bulan` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `harga_spv` double NOT NULL,
  `harga_dist` double NOT NULL,
  `jam_mulai` time NOT NULL,
  `jam_selesai` time NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `bulan`
--

INSERT INTO `bulan` (`id`, `nama`, `harga_spv`, `harga_dist`, `jam_mulai`, `jam_selesai`, `created_at`, `updated_at`) VALUES
(1, 'Januari', 13000, 10000, '00:00:00', '04:00:00', '2021-01-27 08:00:46', '2021-01-27 08:00:46'),
(2, 'Februari', 13500, 10000, '04:00:00', '08:00:00', '2021-01-27 08:01:20', '2021-01-27 08:01:20'),
(3, 'Maret', 14000, 10000, '08:00:00', '13:00:00', '2021-01-27 08:01:53', '2021-01-27 08:01:53'),
(4, 'April', 12500, 10000, '13:00:00', '17:00:00', '2021-01-27 08:03:33', '2021-01-27 08:03:33'),
(5, 'Mei', 0, 0, '17:00:00', '21:00:00', '2021-01-27 08:05:01', '2021-01-28 01:06:06'),
(6, 'Juni', 13000, 10000, '21:00:00', '22:00:00', '2021-01-27 08:05:38', '2021-01-27 08:05:38'),
(7, 'Juli', 12000, 10000, '22:00:00', '23:00:00', '2021-01-27 08:06:05', '2021-01-27 08:06:05'),
(8, 'Agustus', 12500, 10000, '23:00:00', '23:59:59', '2021-01-27 08:06:49', '2021-01-27 08:06:49');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `harga_jual_produk`
--

CREATE TABLE `harga_jual_produk` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `harga` double NOT NULL,
  `bulan_id` bigint(20) UNSIGNED NOT NULL,
  `produk_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `harga_jual_produk`
--

INSERT INTO `harga_jual_produk` (`id`, `harga`, `bulan_id`, `produk_id`, `created_at`, `updated_at`) VALUES
(1, 1300, 1, 25, '2021-01-27 10:43:07', '2021-01-28 01:21:49'),
(2, 970, 1, 27, '2021-01-27 10:43:25', '2021-01-28 01:21:59'),
(4, 1230, 1, 28, '2021-01-27 10:43:50', '2021-01-28 01:21:59'),
(5, 260, 1, 29, '2021-01-27 10:44:01', '2021-01-28 01:21:59'),
(6, 1700, 2, 25, '2021-01-27 10:44:25', '2021-01-27 10:44:25'),
(7, 1140, 2, 27, '2021-01-27 10:44:38', '2021-01-27 10:44:38'),
(9, 1520, 2, 28, '2021-01-27 10:45:27', '2021-01-27 10:45:27'),
(10, 300, 2, 29, '2021-01-27 10:45:37', '2021-01-27 10:45:37'),
(11, 1000, 3, 25, '2021-01-31 17:18:20', '2021-01-31 17:18:20'),
(12, 860, 3, 27, '2021-01-31 17:18:37', '2021-01-31 17:18:37'),
(14, 1170, 3, 28, '2021-01-31 17:19:02', '2021-01-31 17:19:02'),
(15, 700, 3, 29, '2021-01-31 17:19:18', '2021-01-31 17:19:18'),
(16, 1050, 4, 25, '2021-01-31 17:19:56', '2021-01-31 17:19:56'),
(17, 800, 4, 27, '2021-01-31 17:20:15', '2021-01-31 17:20:15'),
(19, 1480, 4, 28, '2021-01-31 17:20:48', '2021-01-31 17:20:48'),
(20, 320, 4, 29, '2021-01-31 17:20:58', '2021-01-31 17:20:58'),
(21, 0, 5, 25, '2021-01-31 17:21:13', '2021-01-31 17:21:13'),
(22, 0, 5, 27, '2021-01-31 17:21:34', '2021-01-31 17:21:34'),
(24, 0, 5, 28, '2021-01-31 17:21:51', '2021-01-31 17:21:51'),
(25, 0, 5, 29, '2021-01-31 17:22:00', '2021-01-31 17:22:00'),
(26, 1300, 6, 25, '2021-01-31 17:22:16', '2021-01-31 17:22:16'),
(27, 1110, 6, 27, '2021-01-31 17:22:25', '2021-01-31 17:22:25'),
(29, 1550, 6, 28, '2021-01-31 17:22:44', '2021-01-31 17:22:44'),
(30, 350, 6, 29, '2021-01-31 17:22:55', '2021-01-31 17:22:55'),
(31, 1750, 7, 25, '2021-01-31 17:23:10', '2021-01-31 17:23:10'),
(32, 1160, 7, 27, '2021-01-31 17:23:21', '2021-01-31 17:23:21'),
(34, 1610, 7, 28, '2021-01-31 17:23:51', '2021-01-31 17:23:51'),
(35, 290, 7, 29, '2021-01-31 17:24:05', '2021-01-31 17:24:05'),
(36, 2000, 8, 25, '2021-01-31 17:24:21', '2021-01-31 17:24:21'),
(37, 700, 8, 27, '2021-01-31 17:24:33', '2021-01-31 17:24:33'),
(39, 1320, 8, 28, '2021-01-31 17:24:59', '2021-01-31 17:24:59'),
(40, 270, 8, 29, '2021-01-31 17:25:06', '2021-01-31 17:25:06');

-- --------------------------------------------------------

--
-- Table structure for table `history_bank`
--

CREATE TABLE `history_bank` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `users_id` bigint(20) UNSIGNED NOT NULL,
  `bulan_id` bigint(20) UNSIGNED NOT NULL,
  `transaksi_ke` int(11) NOT NULL,
  `status` enum('pinjam','bayar') COLLATE utf8mb4_unicode_ci NOT NULL,
  `harga` double NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `history_dist`
--

CREATE TABLE `history_dist` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `users_id` bigint(20) UNSIGNED NOT NULL,
  `barang_id` bigint(20) UNSIGNED NOT NULL,
  `bulan_id` bigint(20) UNSIGNED NOT NULL,
  `jml` double NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `subtotal` double NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `history_factory`
--

CREATE TABLE `history_factory` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `users_id` bigint(20) UNSIGNED NOT NULL,
  `barang_id` bigint(20) UNSIGNED NOT NULL,
  `bulan_id` bigint(20) UNSIGNED NOT NULL,
  `status` enum('pakai','hasil') COLLATE utf8mb4_unicode_ci NOT NULL,
  `jml` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `kunjungan` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `history_grocery`
--

CREATE TABLE `history_grocery` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `users_id` bigint(20) UNSIGNED NOT NULL,
  `barang_id` bigint(20) UNSIGNED NOT NULL,
  `bulan_id` bigint(20) UNSIGNED NOT NULL,
  `status` enum('beli','jual') COLLATE utf8mb4_unicode_ci NOT NULL,
  `jml` int(11) NOT NULL,
  `harga` double NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `history_saldo`
--

CREATE TABLE `history_saldo` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `users_id` bigint(20) UNSIGNED NOT NULL,
  `type` enum('add','minus') COLLATE utf8mb4_unicode_ci NOT NULL,
  `saldo` double NOT NULL,
  `saldo_lama` double NOT NULL,
  `saldo_baru` double NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `history_spv_rnd`
--

CREATE TABLE `history_spv_rnd` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `users_id` bigint(20) UNSIGNED NOT NULL,
  `bulan_id` bigint(20) UNSIGNED NOT NULL,
  `produk_id` bigint(20) UNSIGNED DEFAULT NULL,
  `status` enum('spv','rnd') COLLATE utf8mb4_unicode_ci NOT NULL,
  `harga` double DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `value` enum('benar','salah') COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `inventoris`
--

CREATE TABLE `inventoris` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `users_id` bigint(20) UNSIGNED NOT NULL,
  `barang_id` bigint(20) UNSIGNED NOT NULL,
  `tdk_terpakai` double DEFAULT NULL,
  `terpakai` double DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_resets_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2021_01_26_032029_create_barang_table', 1),
(5, '2021_01_26_032454_create_resep_table', 1),
(6, '2021_01_26_033352_create_inventoris_table', 1),
(7, '2021_01_26_033643_create_bulan_table', 1),
(8, '2021_01_26_034142_create_harga_jual_produk_table', 1),
(9, '2021_01_26_034320_create_minus_rnd_table', 1),
(10, '2021_01_26_034620_create_history_grocery_table', 1),
(11, '2021_01_26_034851_create_history_factory_table', 1),
(12, '2021_01_26_035703_create_history_bank_table', 1),
(13, '2021_01_26_035939_create_history_dist_table', 1),
(14, '2021_01_26_040146_create_history_spv_rnd_table', 1),
(15, '2021_01_26_152818_create_setting_table', 2),
(16, '2021_01_27_041555_add_column_to_harga_jual_produk_table', 3),
(21, '2021_02_01_210648_add_column_to_history_grocery_table', 4),
(22, '2021_02_01_211020_add_column_to_history_spv_rnd_2_table', 4),
(23, '2021_02_01_211818_add_column_to_history_spv_rnd_table', 4),
(24, '2021_02_01_224908_add_column_to_history_factory_table', 5),
(25, '2021_02_02_122914_add_column_to_history_dist_table', 6),
(26, '2021_02_02_130753_add_column_to_history_spv_rnd_3_table', 7),
(27, '2021_02_02_164030_create_history_saldo_table', 8),
(28, '2021_02_02_164330_add_column_to_history_saldo_table', 9);

-- --------------------------------------------------------

--
-- Table structure for table `minus_rnd`
--

CREATE TABLE `minus_rnd` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `jml` int(11) NOT NULL,
  `harga` double NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `minus_rnd`
--

INSERT INTO `minus_rnd` (`id`, `jml`, `harga`, `created_at`, `updated_at`) VALUES
(1, 3, 200, '2021-01-27 10:03:46', '2021-01-28 01:07:31'),
(2, 4, 300, '2021-01-27 10:04:19', '2021-01-27 10:04:19'),
(3, 5, 400, '2021-01-27 10:04:29', '2021-01-27 10:04:29'),
(4, 6, 500, '2021-01-27 10:04:35', '2021-01-27 10:04:35'),
(5, 7, 600, '2021-01-27 10:04:42', '2021-01-27 10:04:42'),
(6, 8, 700, '2021-01-27 10:04:50', '2021-01-27 10:04:50'),
(7, 9, 800, '2021-01-27 10:04:57', '2021-01-27 10:04:57'),
(8, 10, 900, '2021-01-27 10:05:04', '2021-01-27 10:05:04'),
(9, 11, 1000, '2021-01-27 10:05:10', '2021-01-27 10:05:10'),
(10, 12, 1100, '2021-01-27 10:05:19', '2021-01-27 10:05:19');

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `resep`
--

CREATE TABLE `resep` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `produk_id` bigint(20) UNSIGNED NOT NULL,
  `bahan_id` bigint(20) UNSIGNED NOT NULL,
  `jml` double NOT NULL,
  `status` enum('primer','sekunder') COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `resep`
--

INSERT INTO `resep` (`id`, `produk_id`, `bahan_id`, `jml`, `status`, `created_at`, `updated_at`) VALUES
(1, 29, 16, 1, 'primer', '2021-01-27 10:32:11', '2021-01-27 10:32:11'),
(2, 29, 24, 1.692574601, 'sekunder', '2021-01-27 10:32:53', '2021-01-28 01:35:45'),
(3, 29, 13, 0.4163775156, 'sekunder', '2021-01-27 10:33:30', '2021-01-28 01:35:45'),
(4, 29, 30, 0.2775850104, 'sekunder', '2021-01-27 10:35:28', '2021-01-28 01:35:45'),
(5, 29, 23, 0.02775850104, 'sekunder', '2021-01-27 10:35:51', '2021-01-28 01:35:45'),
(6, 29, 19, 0.05551700208, 'sekunder', '2021-01-27 10:36:10', '2021-01-28 01:35:45'),
(7, 28, 14, 1, 'primer', '2021-02-09 09:02:13', '2021-02-09 09:02:13'),
(8, 28, 16, 0.2308260495, 'sekunder', '2021-02-09 09:02:34', '2021-02-09 09:02:34'),
(9, 28, 30, 0.0002462144528, 'sekunder', '2021-02-09 09:03:01', '2021-02-09 09:03:01'),
(10, 27, 15, 1, 'primer', '2021-02-09 09:04:02', '2021-02-09 09:04:02'),
(11, 27, 16, 1.3, 'sekunder', '2021-02-09 09:04:15', '2021-02-09 09:04:15'),
(12, 27, 23, 0.04, 'sekunder', '2021-02-09 09:04:29', '2021-02-09 09:04:29'),
(13, 27, 13, 1, 'sekunder', '2021-02-09 09:04:44', '2021-02-09 09:04:44'),
(14, 27, 30, 0.5, 'sekunder', '2021-02-09 09:05:02', '2021-02-09 09:05:02'),
(19, 25, 20, 1, 'primer', '2021-02-09 09:32:05', '2021-02-09 09:32:05'),
(20, 25, 13, 10, 'sekunder', '2021-02-09 09:32:13', '2021-02-09 09:32:13'),
(21, 25, 17, 0.1, 'sekunder', '2021-02-09 09:32:32', '2021-02-09 09:32:32'),
(22, 25, 18, 0.1, 'sekunder', '2021-02-09 09:32:48', '2021-02-09 09:32:48');

-- --------------------------------------------------------

--
-- Table structure for table `setting`
--

CREATE TABLE `setting` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tipe` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `setting`
--

INSERT INTO `setting` (`id`, `nama`, `tipe`, `value`, `created_at`, `updated_at`) VALUES
(1, 'modul', 'file', 'MODUL FINAL.pdf', '2021-01-27 17:06:16', '2021-02-02 08:22:06'),
(2, 'game', 'text', 'available', '2021-01-28 15:56:09', '2021-02-02 08:28:18'),
(3, 'maintenance', 'text', 'no', '2021-01-28 15:58:28', '2021-01-28 15:58:28'),
(4, 'bank_max_1', 'number', '300000', '2021-02-01 16:49:27', '2021-02-02 08:28:07'),
(5, 'bank_max_2', 'number', '200000', '2021-02-01 16:49:27', '2021-02-01 16:49:27'),
(6, 'bank_max_3', 'number', '100000', '2021-02-01 16:49:27', '2021-02-01 16:49:27'),
(7, 'disc_karagenan', 'number', '10', '2021-02-02 05:23:45', '2021-02-02 05:23:45');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `saldo` double NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `saldo`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'tim1', 'tim1@gmail.com', NULL, '$2y$12$cLZCAKwYnoAo.SiOfAEi9.3ghpmX4kWsiaZcT.J5tQ3t5z.5wekz6', 'peserta', 1250000, NULL, '2021-01-26 06:57:32', '2021-02-03 04:40:24'),
(2, 'tim2', 'tim2@gmail.com', NULL, '$2y$12$cLZCAKwYnoAo.SiOfAEi9.3ghpmX4kWsiaZcT.J5tQ3t5z.5wekz6', 'peserta', 1250000, NULL, '2021-01-26 06:57:32', '2021-02-03 04:40:30'),
(3, 'tim3', 'tim3@gmail.com', NULL, '$2y$12$cLZCAKwYnoAo.SiOfAEi9.3ghpmX4kWsiaZcT.J5tQ3t5z.5wekz6', 'peserta', 1250000, NULL, '2021-01-26 06:57:32', '2021-02-03 04:41:08'),
(4, 'tim4', 'tim4@gmail.com', NULL, '$2y$12$cLZCAKwYnoAo.SiOfAEi9.3ghpmX4kWsiaZcT.J5tQ3t5z.5wekz6', 'peserta', 1250000, NULL, '2021-01-26 06:57:32', '2021-01-26 06:57:32'),
(5, 'tim5', 'tim5@gmail.com', NULL, '$2y$12$cLZCAKwYnoAo.SiOfAEi9.3ghpmX4kWsiaZcT.J5tQ3t5z.5wekz6', 'peserta', 1250000, NULL, '2021-01-26 06:57:32', '2021-01-26 06:57:32'),
(6, 'tim6', 'tim6@gmail.com', NULL, '$2y$12$cLZCAKwYnoAo.SiOfAEi9.3ghpmX4kWsiaZcT.J5tQ3t5z.5wekz6', 'peserta', 1250000, NULL, '2021-01-26 06:57:32', '2021-01-26 06:57:32'),
(7, 'tim7', 'tim7@gmail.com', NULL, '$2y$12$cLZCAKwYnoAo.SiOfAEi9.3ghpmX4kWsiaZcT.J5tQ3t5z.5wekz6', 'peserta', 1250000, NULL, '2021-01-26 06:57:32', '2021-01-26 06:57:32'),
(8, 'tim8', 'tim8@gmail.com', NULL, '$2y$12$cLZCAKwYnoAo.SiOfAEi9.3ghpmX4kWsiaZcT.J5tQ3t5z.5wekz6', 'peserta', 1250000, NULL, '2021-01-26 06:57:32', '2021-01-26 06:57:32'),
(9, 'tim9', 'tim9@gmail.com', NULL, '$2y$12$cLZCAKwYnoAo.SiOfAEi9.3ghpmX4kWsiaZcT.J5tQ3t5z.5wekz6', 'peserta', 1250000, NULL, '2021-01-26 06:57:32', '2021-01-26 06:57:32'),
(10, 'tim10', 'tim10@gmail.com', NULL, '$2y$12$cLZCAKwYnoAo.SiOfAEi9.3ghpmX4kWsiaZcT.J5tQ3t5z.5wekz6', 'peserta', 1250000, NULL, '2021-01-26 06:57:32', '2021-01-26 06:57:32'),
(11, 'grocery', 'grocery@gmail.com', NULL, '$2y$12$Q/NRqxhrvuNz4LbqGOczmuA9hkG7NDKGlbvaK5cWGq0ZcATUIuYe2', 'grocery', 0, NULL, '2021-01-26 07:02:33', '2021-01-26 07:02:33'),
(12, 'bank', 'bank@gmail.com', NULL, '$2y$12$Q/NRqxhrvuNz4LbqGOczmuA9hkG7NDKGlbvaK5cWGq0ZcATUIuYe2', 'bank', 0, NULL, '2021-01-26 07:02:33', '2021-01-26 07:02:33'),
(13, 'rnd', 'rnd@gmail.com', NULL, '$2y$12$Q/NRqxhrvuNz4LbqGOczmuA9hkG7NDKGlbvaK5cWGq0ZcATUIuYe2', 'rnd', 0, NULL, '2021-01-26 07:02:33', '2021-01-26 07:02:33'),
(14, 'distributor', 'distributor@gmail.com', NULL, '$2y$12$Q/NRqxhrvuNz4LbqGOczmuA9hkG7NDKGlbvaK5cWGq0ZcATUIuYe2', 'distributor', 0, NULL, '2021-01-26 07:02:33', '2021-01-26 07:02:33'),
(15, 'supervisor', 'supervisor@gmail.com', NULL, '$2y$12$Q/NRqxhrvuNz4LbqGOczmuA9hkG7NDKGlbvaK5cWGq0ZcATUIuYe2', 'supervisor', 0, NULL, '2021-01-26 07:02:33', '2021-01-26 07:02:33'),
(16, 'factory', 'factory@gmail.com', NULL, '$2y$12$Q/NRqxhrvuNz4LbqGOczmuA9hkG7NDKGlbvaK5cWGq0ZcATUIuYe2', 'factory', 0, NULL, '2021-01-26 07:02:33', '2021-01-26 07:02:33'),
(17, 'acara', 'acara@gmail.com', NULL, '$2y$12$Q/NRqxhrvuNz4LbqGOczmuA9hkG7NDKGlbvaK5cWGq0ZcATUIuYe2', 'acara', 0, NULL, '2021-01-26 07:08:43', '2021-01-26 07:08:43');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `barang`
--
ALTER TABLE `barang`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `bulan`
--
ALTER TABLE `bulan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `harga_jual_produk`
--
ALTER TABLE `harga_jual_produk`
  ADD PRIMARY KEY (`id`),
  ADD KEY `harga_jual_produk_bulan_id_foreign` (`bulan_id`),
  ADD KEY `harga_jual_produk_produk_id_foreign` (`produk_id`);

--
-- Indexes for table `history_bank`
--
ALTER TABLE `history_bank`
  ADD PRIMARY KEY (`id`),
  ADD KEY `history_bank_users_id_foreign` (`users_id`),
  ADD KEY `history_bank_bulan_id_foreign` (`bulan_id`);

--
-- Indexes for table `history_dist`
--
ALTER TABLE `history_dist`
  ADD PRIMARY KEY (`id`),
  ADD KEY `history_dist_users_id_foreign` (`users_id`),
  ADD KEY `history_dist_barang_id_foreign` (`barang_id`),
  ADD KEY `history_dist_bulan_id_foreign` (`bulan_id`);

--
-- Indexes for table `history_factory`
--
ALTER TABLE `history_factory`
  ADD PRIMARY KEY (`id`),
  ADD KEY `history_factory_users_id_foreign` (`users_id`),
  ADD KEY `history_factory_barang_id_foreign` (`barang_id`),
  ADD KEY `history_factory_bulan_id_foreign` (`bulan_id`);

--
-- Indexes for table `history_grocery`
--
ALTER TABLE `history_grocery`
  ADD PRIMARY KEY (`id`),
  ADD KEY `history_grocery_users_id_foreign` (`users_id`),
  ADD KEY `history_grocery_barang_id_foreign` (`barang_id`),
  ADD KEY `history_grocery_bulan_id_foreign` (`bulan_id`);

--
-- Indexes for table `history_saldo`
--
ALTER TABLE `history_saldo`
  ADD PRIMARY KEY (`id`),
  ADD KEY `history_saldo_users_id_foreign` (`users_id`);

--
-- Indexes for table `history_spv_rnd`
--
ALTER TABLE `history_spv_rnd`
  ADD PRIMARY KEY (`id`),
  ADD KEY `history_spv_rnd_users_id_foreign` (`users_id`),
  ADD KEY `history_spv_rnd_bulan_id_foreign` (`bulan_id`),
  ADD KEY `history_spv_rnd_produk_id_foreign` (`produk_id`);

--
-- Indexes for table `inventoris`
--
ALTER TABLE `inventoris`
  ADD PRIMARY KEY (`id`),
  ADD KEY `inventoris_users_id_foreign` (`users_id`),
  ADD KEY `inventoris_barang_id_foreign` (`barang_id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `minus_rnd`
--
ALTER TABLE `minus_rnd`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD KEY `password_resets_email_index` (`email`);

--
-- Indexes for table `resep`
--
ALTER TABLE `resep`
  ADD PRIMARY KEY (`id`),
  ADD KEY `resep_produk_id_foreign` (`produk_id`),
  ADD KEY `resep_bahan_id_foreign` (`bahan_id`);

--
-- Indexes for table `setting`
--
ALTER TABLE `setting`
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
-- AUTO_INCREMENT for table `barang`
--
ALTER TABLE `barang`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `bulan`
--
ALTER TABLE `bulan`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `harga_jual_produk`
--
ALTER TABLE `harga_jual_produk`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT for table `history_bank`
--
ALTER TABLE `history_bank`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `history_dist`
--
ALTER TABLE `history_dist`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `history_factory`
--
ALTER TABLE `history_factory`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `history_grocery`
--
ALTER TABLE `history_grocery`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `history_saldo`
--
ALTER TABLE `history_saldo`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `history_spv_rnd`
--
ALTER TABLE `history_spv_rnd`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `inventoris`
--
ALTER TABLE `inventoris`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `minus_rnd`
--
ALTER TABLE `minus_rnd`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `resep`
--
ALTER TABLE `resep`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `setting`
--
ALTER TABLE `setting`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `harga_jual_produk`
--
ALTER TABLE `harga_jual_produk`
  ADD CONSTRAINT `harga_jual_produk_bulan_id_foreign` FOREIGN KEY (`bulan_id`) REFERENCES `bulan` (`id`),
  ADD CONSTRAINT `harga_jual_produk_produk_id_foreign` FOREIGN KEY (`produk_id`) REFERENCES `barang` (`id`);

--
-- Constraints for table `history_bank`
--
ALTER TABLE `history_bank`
  ADD CONSTRAINT `history_bank_bulan_id_foreign` FOREIGN KEY (`bulan_id`) REFERENCES `bulan` (`id`),
  ADD CONSTRAINT `history_bank_users_id_foreign` FOREIGN KEY (`users_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `history_dist`
--
ALTER TABLE `history_dist`
  ADD CONSTRAINT `history_dist_barang_id_foreign` FOREIGN KEY (`barang_id`) REFERENCES `barang` (`id`),
  ADD CONSTRAINT `history_dist_bulan_id_foreign` FOREIGN KEY (`bulan_id`) REFERENCES `bulan` (`id`),
  ADD CONSTRAINT `history_dist_users_id_foreign` FOREIGN KEY (`users_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `history_factory`
--
ALTER TABLE `history_factory`
  ADD CONSTRAINT `history_factory_barang_id_foreign` FOREIGN KEY (`barang_id`) REFERENCES `barang` (`id`),
  ADD CONSTRAINT `history_factory_bulan_id_foreign` FOREIGN KEY (`bulan_id`) REFERENCES `bulan` (`id`),
  ADD CONSTRAINT `history_factory_users_id_foreign` FOREIGN KEY (`users_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `history_grocery`
--
ALTER TABLE `history_grocery`
  ADD CONSTRAINT `history_grocery_barang_id_foreign` FOREIGN KEY (`barang_id`) REFERENCES `barang` (`id`),
  ADD CONSTRAINT `history_grocery_bulan_id_foreign` FOREIGN KEY (`bulan_id`) REFERENCES `bulan` (`id`),
  ADD CONSTRAINT `history_grocery_users_id_foreign` FOREIGN KEY (`users_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `history_saldo`
--
ALTER TABLE `history_saldo`
  ADD CONSTRAINT `history_saldo_users_id_foreign` FOREIGN KEY (`users_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `history_spv_rnd`
--
ALTER TABLE `history_spv_rnd`
  ADD CONSTRAINT `history_spv_rnd_bulan_id_foreign` FOREIGN KEY (`bulan_id`) REFERENCES `bulan` (`id`),
  ADD CONSTRAINT `history_spv_rnd_produk_id_foreign` FOREIGN KEY (`produk_id`) REFERENCES `barang` (`id`),
  ADD CONSTRAINT `history_spv_rnd_users_id_foreign` FOREIGN KEY (`users_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `inventoris`
--
ALTER TABLE `inventoris`
  ADD CONSTRAINT `inventoris_barang_id_foreign` FOREIGN KEY (`barang_id`) REFERENCES `barang` (`id`),
  ADD CONSTRAINT `inventoris_users_id_foreign` FOREIGN KEY (`users_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `resep`
--
ALTER TABLE `resep`
  ADD CONSTRAINT `resep_bahan_id_foreign` FOREIGN KEY (`bahan_id`) REFERENCES `barang` (`id`),
  ADD CONSTRAINT `resep_produk_id_foreign` FOREIGN KEY (`produk_id`) REFERENCES `barang` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
