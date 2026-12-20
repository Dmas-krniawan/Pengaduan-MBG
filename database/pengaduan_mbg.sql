-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 20, 2026 at 01:56 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.5.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `pengaduan_mbg`
--

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('laravel-cache-5c785c036466adea360111aa28563bfd556b5fba', 'i:2;', 1797612083),
('laravel-cache-5c785c036466adea360111aa28563bfd556b5fba:timer', 'i:1797612083;', 1797612083);

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` varchar(255) NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jadwal_menu`
--

CREATE TABLE `jadwal_menu` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `sppg_id` bigint(20) UNSIGNED NOT NULL,
  `tanggal` date NOT NULL,
  `menu` varchar(200) NOT NULL,
  `keterangan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `jadwal_menu`
--

INSERT INTO `jadwal_menu` (`id`, `sppg_id`, `tanggal`, `menu`, `keterangan`, `created_at`, `updated_at`) VALUES
(1, 1, '2026-12-16', 'Nasi, ikan bakar, sayur bening, semangka', NULL, '2026-12-18 09:23:07', '2026-12-18 09:23:07'),
(2, 1, '2026-12-17', 'Nasi, telur balado, capcay, pisang', NULL, '2026-12-18 09:23:07', '2026-12-18 09:23:07'),
(3, 1, '2026-12-18', 'Nasi, ayam goreng, tumis sayur, jeruk', NULL, '2026-12-18 09:23:07', '2026-12-18 09:23:07'),
(4, 1, '2026-12-19', 'Nasi, telur balado, capcay, pisang', NULL, '2026-12-18 09:23:07', '2026-12-18 09:23:07'),
(5, 1, '2026-12-20', 'Nasi, ikan bakar, sayur bening, semangka', NULL, '2026-12-18 09:23:07', '2026-12-18 09:23:07'),
(6, 1, '2026-12-21', 'Nasi, tempe orek, sayur lodeh, pepaya', NULL, '2026-12-18 09:23:07', '2026-12-18 09:23:07'),
(7, 1, '2026-12-22', 'Nasi, daging semur, buncis, apel', NULL, '2026-12-18 09:23:07', '2026-12-18 09:23:07'),
(8, 2, '2026-12-16', 'Nasi, tempe orek, sayur lodeh, pepaya', NULL, '2026-12-18 09:23:07', '2026-12-18 09:23:07'),
(9, 2, '2026-12-17', 'Nasi, ikan bakar, sayur bening, semangka', NULL, '2026-12-18 09:23:07', '2026-12-18 09:23:07'),
(10, 2, '2026-12-18', 'Nasi, telur balado, capcay, pisang', NULL, '2026-12-18 09:23:07', '2026-12-18 09:23:07'),
(11, 2, '2026-12-19', 'Nasi, ikan bakar, sayur bening, semangka', NULL, '2026-12-18 09:23:07', '2026-12-18 09:23:07'),
(12, 2, '2026-12-20', 'Nasi, tempe orek, sayur lodeh, pepaya', NULL, '2026-12-18 09:23:07', '2026-12-18 09:23:07'),
(13, 2, '2026-12-21', 'Nasi, daging semur, buncis, apel', NULL, '2026-12-18 09:23:07', '2026-12-18 09:23:07'),
(14, 2, '2026-12-22', 'Nasi, ayam goreng, tumis sayur, jeruk', NULL, '2026-12-18 09:23:07', '2026-12-18 09:23:07'),
(15, 2, '2026-12-30', 'sate kambing', NULL, '2026-12-18 09:27:24', '2026-12-18 09:27:24'),
(16, 1, '2026-12-30', 'soto ayam', NULL, '2026-12-18 14:06:23', '2026-12-18 14:06:23');

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` smallint(5) UNSIGNED NOT NULL,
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
-- Table structure for table `kategori_makanan`
--

CREATE TABLE `kategori_makanan` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama` varchar(100) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kategori_makanan`
--

INSERT INTO `kategori_makanan` (`id`, `nama`, `created_at`, `updated_at`) VALUES
(1, 'Rasa atau aroma tidak layak', '2026-12-18 09:23:07', '2026-12-18 09:23:07'),
(2, 'Kebersihan', '2026-12-18 09:23:07', '2026-12-18 09:23:07'),
(3, 'Porsi kurang', '2026-12-18 09:23:07', '2026-12-18 09:23:07'),
(4, 'Keterlambatan pengiriman', '2026-12-18 09:23:07', '2026-12-18 09:23:07'),
(5, 'Makanan basi atau rusak', '2026-12-18 09:23:07', '2026-12-18 09:23:07'),
(6, 'Lainnya', '2026-12-18 09:23:07', '2026-12-18 09:23:07');

-- --------------------------------------------------------

--
-- Table structure for table `laporan`
--

CREATE TABLE `laporan` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `pelapor_id` bigint(20) UNSIGNED NOT NULL,
  `sekolah_id` bigint(20) UNSIGNED NOT NULL,
  `sppg_id` bigint(20) UNSIGNED NOT NULL,
  `kategori_makanan_id` bigint(20) UNSIGNED NOT NULL,
  `tanggal` date NOT NULL,
  `deskripsi` text NOT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'dikirim',
  `catatan_verifikasi` text DEFAULT NULL,
  `diverifikasi_oleh` bigint(20) UNSIGNED DEFAULT NULL,
  `diverifikasi_at` timestamp NULL DEFAULT NULL,
  `tanggapan_dapur` text DEFAULT NULL,
  `ditangani_oleh` bigint(20) UNSIGNED DEFAULT NULL,
  `selesai_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `laporan`
--

INSERT INTO `laporan` (`id`, `pelapor_id`, `sekolah_id`, `sppg_id`, `kategori_makanan_id`, `tanggal`, `deskripsi`, `foto`, `status`, `catatan_verifikasi`, `diverifikasi_oleh`, `diverifikasi_at`, `tanggapan_dapur`, `ditangani_oleh`, `selesai_at`, `created_at`, `updated_at`) VALUES
(1, 3, 1, 1, 3, '2026-12-18', 'Porsi nasi untuk kelas 4A kurang dari biasanya, beberapa siswa meminta tambahan.', NULL, 'dikirim', NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-18 09:23:08', '2026-12-18 09:23:08'),
(2, 3, 1, 1, 1, '2026-12-17', 'Sayur terasa asam dan berbau kurang sedap saat dibuka.', NULL, 'diteruskan', 'Sudah dicek, sampel masih ada di sekolah.', 2, '2026-12-18 09:23:08', NULL, NULL, NULL, '2026-12-18 09:23:08', '2026-12-18 09:23:08'),
(3, 3, 1, 1, 4, '2026-12-15', 'Makanan tiba pukul 11.30, melewati jam istirahat.', NULL, 'selesai', NULL, 2, '2026-12-18 09:23:08', 'Armada pengiriman ditambah, jadwal berangkat dimajukan 30 menit.', 4, '2026-12-18 09:23:08', '2026-12-18 09:23:08', '2026-12-18 09:23:08'),
(4, 3, 1, 1, 6, '2026-12-14', 'Menu hari ini kurang disukai.', NULL, 'ditolak', 'Bukan masalah mutu atau keamanan makanan.', 2, '2026-12-18 09:23:08', NULL, NULL, NULL, '2026-12-18 09:23:08', '2026-12-18 09:23:08'),
(5, 3, 1, 1, 5, '2026-12-18', 'basi dan tak enak', 'laporan/QKK5B4veNshuPY8EVGm6OCN3NGYre2OR9w0CkN3y.jpg', 'diproses', 'gimana nih', 2, '2026-12-18 09:31:31', 'oke akan kami ganti besok', 4, NULL, '2026-12-18 09:28:23', '2026-12-18 09:33:29'),
(6, 3, 1, 1, 5, '2026-12-18', 'bau tidak sedap', 'laporan/ypjAv7H1qTtAlXtoaotcAco5jluwBZdXwDsLwF5R.jpg', 'diproses', 'oke akan segera diajukan', 2, '2026-12-18 14:01:41', 'akan saya ganti besok makanan nya dan kami akan lebih detail lagi kedepannya', 4, NULL, '2026-12-18 14:00:14', '2026-12-18 14:04:31');

-- --------------------------------------------------------

--
-- Table structure for table `laporan_riwayat`
--

CREATE TABLE `laporan_riwayat` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `laporan_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `status` varchar(20) NOT NULL,
  `catatan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `laporan_riwayat`
--

INSERT INTO `laporan_riwayat` (`id`, `laporan_id`, `user_id`, `status`, `catatan`, `created_at`, `updated_at`) VALUES
(1, 1, 3, 'dikirim', NULL, '2026-12-18 09:23:08', '2026-12-18 09:23:08'),
(2, 2, 3, 'dikirim', NULL, '2026-12-18 09:23:08', '2026-12-18 09:23:08'),
(3, 2, 2, 'diverifikasi', NULL, '2026-12-18 09:23:08', '2026-12-18 09:23:08'),
(4, 2, 2, 'diteruskan', 'Sudah dicek, sampel masih ada di sekolah.', '2026-12-18 09:23:08', '2026-12-18 09:23:08'),
(5, 3, 3, 'dikirim', NULL, '2026-12-18 09:23:08', '2026-12-18 09:23:08'),
(6, 3, 2, 'diverifikasi', NULL, '2026-12-18 09:23:08', '2026-12-18 09:23:08'),
(7, 3, 2, 'diteruskan', NULL, '2026-12-18 09:23:08', '2026-12-18 09:23:08'),
(8, 3, 4, 'diproses', NULL, '2026-12-18 09:23:08', '2026-12-18 09:23:08'),
(9, 3, 4, 'selesai', 'Armada pengiriman ditambah, jadwal berangkat dimajukan 30 menit.', '2026-12-18 09:23:08', '2026-12-18 09:23:08'),
(10, 4, 3, 'dikirim', NULL, '2026-12-18 09:23:08', '2026-12-18 09:23:08'),
(11, 4, 2, 'ditolak', 'Bukan masalah mutu atau keamanan makanan.', '2026-12-18 09:23:08', '2026-12-18 09:23:08'),
(12, 5, 3, 'dikirim', NULL, '2026-12-18 09:28:23', '2026-12-18 09:28:23'),
(13, 5, 2, 'diverifikasi', 'mohon ditindak lanjuti', '2026-12-18 09:31:08', '2026-12-18 09:31:08'),
(14, 5, 2, 'diteruskan', 'gimana nih', '2026-12-18 09:31:31', '2026-12-18 09:31:31'),
(15, 5, 4, 'diproses', 'oke akan kami ganti besok', '2026-12-18 09:33:29', '2026-12-18 09:33:29'),
(16, 6, 3, 'dikirim', NULL, '2026-12-18 14:00:14', '2026-12-18 14:00:14'),
(17, 6, 2, 'diverifikasi', NULL, '2026-12-18 14:01:41', '2026-12-18 14:01:41'),
(18, 6, 2, 'diteruskan', 'oke akan segera diajukan', '2026-12-18 14:01:41', '2026-12-18 14:01:41'),
(19, 6, 4, 'diproses', 'akan saya ganti besok makanan nya dan kami akan lebih detail lagi kedepannya', '2026-12-18 14:04:31', '2026-12-18 14:04:31');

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
(4, '2026_12_18_000001_create_master_tables', 1),
(5, '2026_12_18_000002_create_laporan_tables', 1);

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
-- Table structure for table `sekolah`
--

CREATE TABLE `sekolah` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `sppg_id` bigint(20) UNSIGNED NOT NULL,
  `npsn` varchar(20) DEFAULT NULL,
  `nama` varchar(100) NOT NULL,
  `alamat` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sekolah`
--

INSERT INTO `sekolah` (`id`, `sppg_id`, `npsn`, `nama`, `alamat`, `created_at`, `updated_at`) VALUES
(1, 1, '10000001', 'SDN 1', 'Jl. Pendidikan No. 10, Palembang', '2026-12-18 09:23:07', '2026-12-18 09:35:33'),
(2, 3, '10000002', 'SDN 2 Contoh', 'Jl. Pendidikan No. 20, Palembang', '2026-12-18 09:23:07', '2026-12-18 09:36:56'),
(3, 2, '10000003', 'SMPN 1 Contoh', 'Jl. Merdeka No. 5, Indralaya', '2026-12-18 09:23:07', '2026-12-18 09:23:07'),
(5, 4, '1000000290', 'SMA N1 KAYUANGUNG', 'JLAN KAYUANGUNG', '2026-12-18 14:09:10', '2026-12-18 14:09:10');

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
('5DnaPbII4tABuMPhg92OH6VA2D73kgLW18h4NpBO', 9, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJ1NWFxeWQ1dFo5RlBIQnMwa0hQU3JJMUx0d1hWUnJxa044QWlWbTBKIiwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL3dhbGkta2VsYXNcL2xhcG9yYW4iLCJyb3V0ZSI6IndhbGkubGFwb3Jhbi5pbmRleCJ9LCJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI6OSwicGFzc3dvcmRfaGFzaF93ZWIiOiJhOGMyNTVhMjU1YmFhMjg5NzJjYjk3ZmNlMjI5OTNjN2NmOTQyMjkzNDhiMmUxMjA1MTYzMzA0MmVhOGUzODdlIn0=', 1797604308),
('NPyBu4NxkvFe5ytFLpUptCloCLmIX6RtXSqRrqPy', 7, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJoUFVneHpqbTZUWmlET0VxWW5RWWI1RjlDMXhTNktrNGZDS3EyZ05UIiwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2FkbWluLXNla29sYWhcL2Rhc2hib2FyZCIsInJvdXRlIjoiYWRtaW5zZWtvbGFoLmRhc2hib2FyZCJ9LCJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI6NywicGFzc3dvcmRfaGFzaF93ZWIiOiI3ODc2MzVmODUxZjFjNmUwZDJhMDZlYWI1Mjc0ZmRlMzVkNjIwNmM5ZGI1ZWQzZWM2NGQ2NGRkZjY5NzE5Zjk1In0=', 1797612031);

-- --------------------------------------------------------

--
-- Table structure for table `sppg`
--

CREATE TABLE `sppg` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kode` varchar(30) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `alamat` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sppg`
--

INSERT INTO `sppg` (`id`, `kode`, `nama`, `alamat`, `created_at`, `updated_at`) VALUES
(1, 'SPPG-001', 'SPPG sako Palembang', 'Jl.  No. 1, Palembang', '2026-12-18 09:23:07', '2026-12-18 09:37:22'),
(2, 'SPPG-002', 'SPPG Ogan Ilir', 'Jl. No. 2, Indralaya', '2026-12-18 09:23:07', '2026-12-18 09:37:35'),
(3, 'ALT008909090', 'SPPG Kota Palembang Seberang Ulu Satu Lima Ulu 3', 'Jalan panca usaha', '2026-12-18 09:36:32', '2026-12-18 09:36:32'),
(4, 'SPPG-00203', 'SPPG KOTA KAYUANGUNG', 'JLN KAYUAGUNG', '2026-12-18 14:08:09', '2026-12-18 14:08:09');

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
  `role` varchar(20) NOT NULL DEFAULT 'wali_kelas',
  `aktif` tinyint(1) NOT NULL DEFAULT 1,
  `sekolah_id` bigint(20) UNSIGNED DEFAULT NULL,
  `sppg_id` bigint(20) UNSIGNED DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `aktif`, `sekolah_id`, `sppg_id`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Super Admin Pusat', 'superadmin@mbg.test', NULL, '$2y$12$HHENYdA.zCINPV9h4XcBEO8JTLHja/fFrtYJdaKYzC4Iv8dsVQyNa', 'super_admin', 1, NULL, NULL, NULL, '2026-12-18 09:23:07', '2026-12-18 09:23:07'),
(2, 'Admin SDN 1', 'adminsekolah@mbg.test', NULL, '$2y$12$CzSOgcvqJ5KFMHk.ickKiOhncrllI0uGzlaicR5xH8h/9EpqjkvC6', 'admin_sekolah', 1, 1, NULL, NULL, '2026-12-18 09:23:08', '2026-12-18 09:23:08'),
(3, 'Wali Kelas 4A', 'walikelas@mbg.test', NULL, '$2y$12$/QxAxwz9Ym1N9aareDODl.f/ZzR4C2Mvn6jrGaRLFTEz07zeOfwI2', 'wali_kelas', 1, 1, NULL, NULL, '2026-12-18 09:23:08', '2026-12-18 09:23:08'),
(4, 'Petugas Dapur 1', 'petugas@mbg.test', NULL, '$2y$12$lqiNhTjc26vGzH7LwMEfM.WGpoxuBZ6cLgbSQrQULMQrAlrcIeuzG', 'petugas_dapur', 1, NULL, 1, NULL, '2026-12-18 09:23:08', '2026-12-18 09:23:08'),
(5, 'Dimas Kurniawan', 'marlong210806@gmail.com', NULL, '$2y$12$PNfeIQ7AZnrboa0X.9.J5.oDhOwgfBR2K9kiuuxbAc6.35UD0ZNIK', 'wali_kelas', 1, 1, NULL, NULL, '2026-12-18 09:32:27', '2026-12-18 09:32:27'),
(6, 'pak tejo', 'tejo123@gmail.com', NULL, '$2y$12$pueX0JKBKnCj8Un5MrE2QOS4HQNrBpQkYaZ.rB08R5Cp7x/z7Nu1m', 'wali_kelas', 1, 1, NULL, NULL, '2026-12-18 14:02:47', '2026-12-18 14:02:47'),
(7, 'SMAN 1 KAYUANGUNG', 'SMAN1KAYUANGUNG@gmail.com', NULL, '$2y$12$OJA8Huy7lBmRswCPINmXLOOfgnH82luwfKjCJbDvFS/YkgwRVEpKW', 'admin_sekolah', 1, 5, NULL, NULL, '2026-12-18 14:12:16', '2026-12-18 14:12:16'),
(9, 'pak harto', 'harto@gmail.com', NULL, '$2y$12$nxQW.goeCcxMI22Za.BXde8p/yp6cxqgDzneOLsMjpPiDMOfVnpKC', 'wali_kelas', 1, 5, NULL, NULL, '2026-12-18 14:31:21', '2026-12-18 14:31:21');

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
-- Indexes for table `jadwal_menu`
--
ALTER TABLE `jadwal_menu`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `jadwal_menu_sppg_id_tanggal_unique` (`sppg_id`,`tanggal`);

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
-- Indexes for table `kategori_makanan`
--
ALTER TABLE `kategori_makanan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kategori_makanan_nama_unique` (`nama`);

--
-- Indexes for table `laporan`
--
ALTER TABLE `laporan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `laporan_kategori_makanan_id_foreign` (`kategori_makanan_id`),
  ADD KEY `laporan_diverifikasi_oleh_foreign` (`diverifikasi_oleh`),
  ADD KEY `laporan_ditangani_oleh_foreign` (`ditangani_oleh`),
  ADD KEY `laporan_sekolah_id_status_index` (`sekolah_id`,`status`),
  ADD KEY `laporan_sppg_id_status_index` (`sppg_id`,`status`),
  ADD KEY `laporan_pelapor_id_status_index` (`pelapor_id`,`status`);

--
-- Indexes for table `laporan_riwayat`
--
ALTER TABLE `laporan_riwayat`
  ADD PRIMARY KEY (`id`),
  ADD KEY `laporan_riwayat_laporan_id_foreign` (`laporan_id`),
  ADD KEY `laporan_riwayat_user_id_foreign` (`user_id`);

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
-- Indexes for table `sekolah`
--
ALTER TABLE `sekolah`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `sekolah_npsn_unique` (`npsn`),
  ADD KEY `sekolah_sppg_id_foreign` (`sppg_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `sppg`
--
ALTER TABLE `sppg`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `sppg_kode_unique` (`kode`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD KEY `users_sekolah_id_foreign` (`sekolah_id`),
  ADD KEY `users_sppg_id_foreign` (`sppg_id`),
  ADD KEY `users_role_index` (`role`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jadwal_menu`
--
ALTER TABLE `jadwal_menu`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `kategori_makanan`
--
ALTER TABLE `kategori_makanan`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `laporan`
--
ALTER TABLE `laporan`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `laporan_riwayat`
--
ALTER TABLE `laporan_riwayat`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `sekolah`
--
ALTER TABLE `sekolah`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `sppg`
--
ALTER TABLE `sppg`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `jadwal_menu`
--
ALTER TABLE `jadwal_menu`
  ADD CONSTRAINT `jadwal_menu_sppg_id_foreign` FOREIGN KEY (`sppg_id`) REFERENCES `sppg` (`id`);

--
-- Constraints for table `laporan`
--
ALTER TABLE `laporan`
  ADD CONSTRAINT `laporan_ditangani_oleh_foreign` FOREIGN KEY (`ditangani_oleh`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `laporan_diverifikasi_oleh_foreign` FOREIGN KEY (`diverifikasi_oleh`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `laporan_kategori_makanan_id_foreign` FOREIGN KEY (`kategori_makanan_id`) REFERENCES `kategori_makanan` (`id`),
  ADD CONSTRAINT `laporan_pelapor_id_foreign` FOREIGN KEY (`pelapor_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `laporan_sekolah_id_foreign` FOREIGN KEY (`sekolah_id`) REFERENCES `sekolah` (`id`),
  ADD CONSTRAINT `laporan_sppg_id_foreign` FOREIGN KEY (`sppg_id`) REFERENCES `sppg` (`id`);

--
-- Constraints for table `laporan_riwayat`
--
ALTER TABLE `laporan_riwayat`
  ADD CONSTRAINT `laporan_riwayat_laporan_id_foreign` FOREIGN KEY (`laporan_id`) REFERENCES `laporan` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `laporan_riwayat_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `sekolah`
--
ALTER TABLE `sekolah`
  ADD CONSTRAINT `sekolah_sppg_id_foreign` FOREIGN KEY (`sppg_id`) REFERENCES `sppg` (`id`);

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_sekolah_id_foreign` FOREIGN KEY (`sekolah_id`) REFERENCES `sekolah` (`id`),
  ADD CONSTRAINT `users_sppg_id_foreign` FOREIGN KEY (`sppg_id`) REFERENCES `sppg` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
