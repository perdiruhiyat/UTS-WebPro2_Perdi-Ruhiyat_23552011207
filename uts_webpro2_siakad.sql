-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Apr 21, 2026 at 01:41 PM
-- Server version: 8.0.30
-- PHP Version: 8.2.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `uts_webpro2_siakad`
--

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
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
  `attempts` tinyint UNSIGNED NOT NULL,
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
-- Table structure for table `jurusan`
--

CREATE TABLE `jurusan` (
  `id_jurusan` bigint UNSIGNED NOT NULL,
  `nama_jurusan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `akreditasi` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `jurusan`
--

INSERT INTO `jurusan` (`id_jurusan`, `nama_jurusan`, `akreditasi`, `created_at`, `updated_at`) VALUES
(1, 'Teknik Informatika', 'A', '2026-04-21 11:50:16', '2026-04-21 11:50:16'),
(2, 'Teknik Industri', 'B', '2026-04-21 11:50:16', '2026-04-21 11:50:16'),
(3, 'Bisnis Digital', 'A', '2026-04-21 11:50:16', '2026-04-21 13:22:33'),
(4, 'Manajemen Ritel', 'B', '2026-04-21 11:50:16', '2026-04-21 06:23:50'),
(5, 'Desain Komunikasi Visual', 'A', '2026-04-21 11:50:16', '2026-04-21 13:22:33');

-- --------------------------------------------------------

--
-- Table structure for table `mahasiswa`
--

CREATE TABLE `mahasiswa` (
  `id_mahasiswa` bigint UNSIGNED NOT NULL,
  `nim` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_jurusan` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `mahasiswa`
--

INSERT INTO `mahasiswa` (`id_mahasiswa`, `nim`, `nama`, `email`, `id_jurusan`, `created_at`, `updated_at`) VALUES
(1, '23552011207', 'Perdi Ruhiyat', 'perdiruhiyat@mhs.siakad.ac.id', 1, '2026-04-21 11:50:16', '2026-04-21 11:50:16'),
(2, '23552011208', 'Wendi Rahmawan', 'wendirahmawan@mhs.siakad.ac.id', 1, '2026-04-21 11:50:16', '2026-04-21 11:50:16'),
(3, '23552011203', 'Rizky Fadillah', 'rizkyfadillah@mhs.siakad.ac.id', 1, '2026-04-21 11:50:16', '2026-04-21 11:50:16'),
(4, '23552011204', 'Annisa Nur Azizah', 'annisaazizah@mhs.siakad.ac.id', 1, '2026-04-21 11:50:16', '2026-04-21 11:50:16'),
(5, '23552011205', 'Dimas Arya Pratama', 'dimasarya@mhs.siakad.ac.id', 1, '2026-04-21 11:50:16', '2026-04-21 11:50:16'),
(6, '23552012201', 'Sari Dewi Anggraini', 'saridewi@mhs.siakad.ac.id', 2, '2026-04-21 11:50:16', '2026-04-21 11:50:16'),
(7, '23552012202', 'Bagas Kurniawan', 'bagaskurniawan@mhs.siakad.ac.id', 2, '2026-04-21 11:50:16', '2026-04-21 11:50:16'),
(8, '23552012203', 'Nadia Putri Lestari', 'nadiaputri@mhs.siakad.ac.id', 2, '2026-04-21 11:50:16', '2026-04-21 11:50:16'),
(9, '23552013201', 'Farhan Maulana', 'farhanmaulana@mhs.siakad.ac.id', 3, '2026-04-21 11:50:16', '2026-04-21 11:50:16'),
(10, '23552013202', 'Putri Rahayu', 'putrirahayu@mhs.siakad.ac.id', 3, '2026-04-21 11:50:16', '2026-04-21 11:50:16'),
(11, '23552013203', 'Ilham Saputra', 'ilhamsaputra@mhs.siakad.ac.id', 3, '2026-04-21 11:50:16', '2026-04-21 11:50:16'),
(12, '23552014201', 'Yoga Pratama', 'yogapratama@mhs.siakad.ac.id', 4, '2026-04-21 11:50:16', '2026-04-21 11:50:16'),
(13, '23552014202', 'Rini Handayani', 'rinihandayani@mhs.siakad.ac.id', 4, '2026-04-21 11:50:16', '2026-04-21 11:50:16'),
(14, '23552015201', 'Andi Setiawan', 'andisetiawan@mhs.siakad.ac.id', 5, '2026-04-21 11:50:16', '2026-04-21 11:50:16'),
(15, '23552015202', 'Lina Marlina', 'linamarlina@mhs.siakad.ac.id', 5, '2026-04-21 11:50:16', '2026-04-21 11:50:16');

-- --------------------------------------------------------

--
-- Table structure for table `matakuliah`
--

CREATE TABLE `matakuliah` (
  `id_matakuliah` bigint UNSIGNED NOT NULL,
  `nama_matakuliah` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sks` int NOT NULL,
  `id_jurusan` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `matakuliah`
--

INSERT INTO `matakuliah` (`id_matakuliah`, `nama_matakuliah`, `sks`, `id_jurusan`, `created_at`, `updated_at`) VALUES
(1, 'Pemrograman Web 1', 3, 1, '2026-04-21 11:50:16', '2026-04-21 11:50:16'),
(2, 'Pemrograman Web 2', 3, 1, '2026-04-21 11:50:16', '2026-04-21 11:50:16'),
(3, 'Pemrograman Berbasis Objek', 3, 1, '2026-04-21 11:50:16', '2026-04-21 11:50:16'),
(4, 'Struktur Data dan Algoritma', 3, 1, '2026-04-21 11:50:16', '2026-04-21 11:50:16'),
(5, 'Basis Data', 3, 1, '2026-04-21 11:50:16', '2026-04-21 11:50:16'),
(6, 'Jaringan Komputer', 3, 1, '2026-04-21 11:50:16', '2026-04-21 11:50:16'),
(7, 'Kecerdasan Buatan', 3, 1, '2026-04-21 11:50:16', '2026-04-21 11:50:16'),
(8, 'Sistem Mikrokontroler', 3, 1, '2026-04-21 11:50:16', '2026-04-21 11:50:16'),
(9, 'Statistika Industri', 3, 2, '2026-04-21 11:50:16', '2026-04-21 11:50:16'),
(10, 'Manajemen Produksi', 3, 2, '2026-04-21 11:50:16', '2026-04-21 11:50:16'),
(11, 'Ergonomi dan Perancangan Kerja', 3, 2, '2026-04-21 11:50:16', '2026-04-21 11:50:16'),
(12, 'Sistem Informasi Manufaktur', 3, 2, '2026-04-21 11:50:16', '2026-04-21 11:50:16'),
(13, 'Pengantar Bisnis Digital', 3, 3, '2026-04-21 11:50:16', '2026-04-21 13:23:08'),
(14, 'Digital Marketing', 3, 3, '2026-04-21 11:50:16', '2026-04-21 13:23:08'),
(15, 'Manajemen E-Commerce', 3, 3, '2026-04-21 11:50:16', '2026-04-21 13:23:08'),
(16, 'Analisis Data Bisnis', 3, 3, '2026-04-21 11:50:16', '2026-04-21 13:23:08'),
(17, 'Manajemen Ritel Modern', 3, 4, '2026-04-21 11:50:16', '2026-04-21 13:23:18'),
(18, 'Manajemen Persediaan', 3, 4, '2026-04-21 11:50:16', '2026-04-21 13:23:18'),
(19, 'Perilaku Konsumen', 3, 4, '2026-04-21 11:50:16', '2026-04-21 13:23:18'),
(20, 'Dasar Desain Grafis', 3, 5, '2026-04-21 11:50:16', '2026-04-21 13:23:30'),
(21, 'Tipografi', 3, 5, '2026-04-21 11:50:16', '2026-04-21 13:23:30'),
(22, 'Desain Branding', 3, 5, '2026-04-21 11:50:16', '2026-04-21 13:23:30');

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
(4, '2026_04_14_154625_create_jurusans_table', 1),
(5, '2026_04_14_154638_create_matakuliahs_table', 1),
(6, '2026_04_14_182823_create_mahasiswas_table', 1);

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
('MspMWKInq0Y5ZhDL585nFw4VTLTZEX9meRPU41TX', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiRW5zTjRPQTJqMllSUFRzTEJrWWZXSVE2bnlNYndycmVFVUJ0bWs0cyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9tYWhhc2lzd2EiO3M6NToicm91dGUiO3M6MTU6Im1haGFzaXN3YS5pbmRleCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6MzoidXJsIjthOjE6e3M6ODoiaW50ZW5kZWQiO3M6MzE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9kYXNoYm9hcmQiO31zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO30=', 1776777977);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Admin', 'administrator@siakad.com', '2026-04-14 18:52:20', '$2y$12$3WG.beJlxJ65vqvaGesR5Ov5TpftXqde2ib5DgWH7KAlRRmt..KJC', 'd2of8peV2KkMiF0Q79Ddmh2SmgodIKhzcG0eAzE8STkv8u4XxM2lMzyBf9Jf', '2026-04-14 18:52:20', '2026-04-14 18:52:20');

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
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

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
-- Indexes for table `jurusan`
--
ALTER TABLE `jurusan`
  ADD PRIMARY KEY (`id_jurusan`);

--
-- Indexes for table `mahasiswa`
--
ALTER TABLE `mahasiswa`
  ADD PRIMARY KEY (`id_mahasiswa`),
  ADD KEY `mahasiswa_id_jurusan_foreign` (`id_jurusan`);

--
-- Indexes for table `matakuliah`
--
ALTER TABLE `matakuliah`
  ADD PRIMARY KEY (`id_matakuliah`),
  ADD KEY `matakuliah_id_jurusan_foreign` (`id_jurusan`);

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
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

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
-- AUTO_INCREMENT for table `jurusan`
--
ALTER TABLE `jurusan`
  MODIFY `id_jurusan` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `mahasiswa`
--
ALTER TABLE `mahasiswa`
  MODIFY `id_mahasiswa` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `matakuliah`
--
ALTER TABLE `matakuliah`
  MODIFY `id_matakuliah` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `mahasiswa`
--
ALTER TABLE `mahasiswa`
  ADD CONSTRAINT `mahasiswa_id_jurusan_foreign` FOREIGN KEY (`id_jurusan`) REFERENCES `jurusan` (`id_jurusan`) ON DELETE CASCADE;

--
-- Constraints for table `matakuliah`
--
ALTER TABLE `matakuliah`
  ADD CONSTRAINT `matakuliah_id_jurusan_foreign` FOREIGN KEY (`id_jurusan`) REFERENCES `jurusan` (`id_jurusan`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
