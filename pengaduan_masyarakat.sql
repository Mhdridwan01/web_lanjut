-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 17, 2025 at 04:41 AM
-- Server version: 8.4.3
-- PHP Version: 8.3.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `pengaduan_masyarakat`
--

-- --------------------------------------------------------

--
-- Table structure for table `kategori`
--

CREATE TABLE `kategori` (
  `id` int NOT NULL,
  `nama_kategori` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `kategori`
--

INSERT INTO `kategori` (`id`, `nama_kategori`) VALUES
(3, 'Keamanan'),
(5, 'Infrastruktur'),
(6, 'Lingkungan'),
(8, 'Administrasi');

-- --------------------------------------------------------

--
-- Table structure for table `masyarakat`
--

CREATE TABLE `masyarakat` (
  `id` int NOT NULL,
  `nik` varchar(20) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `telp` varchar(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `masyarakat`
--

INSERT INTO `masyarakat` (`id`, `nik`, `nama`, `username`, `password`, `telp`, `created_at`) VALUES
(1, '3210011122334455', 'Ridwan', 'ridwan', '$2y$10$N3m1GQ7ELP2OyI1uUI0L5uNQJfzil5ZpP7U0Ru0OIJzM99VtCj3Q6', '081234567890', '2025-12-12 07:31:40'),
(2, '3210019988776655', 'Ahmad', 'ahmad', '$2y$10$N3m1GQ7ELP2OyI1uUI0L5uNQJfzil5ZpP7U0Ru0OIJzM99VtCj3Q6', '082345678901', '2025-12-12 07:31:40'),
(3, '3210015566778899', 'Siti', 'siti', '$2y$10$N3m1GQ7ELP2OyI1uUI0L5uNQJfzil5ZpP7U0Ru0OIJzM99VtCj3Q6', '083456789012', '2025-12-12 07:31:40'),
(4, '1272990', 'ridwan', 'wan', '$2y$10$lBI0Kt0soR10rNmgFXhLqeRuOtRehgSYmmR5o.GzzenjSf1FezQWi', '099777', '2025-12-12 10:52:01'),
(5, '777777', 'sep', 'sep', '$2y$10$VCu6yukv9Xn8HQYOMiePT.Z393d8YS0MGBZyjKxFyuz/maDmzMDG.', '111111111', '2025-12-12 11:33:37'),
(6, 'wwww', 'www', 'www', '$2y$10$jUvDO28RDVpCcOug4OgKDuOCBLnp2XC9jmaXHDR8gOLulmnm94lUi', 'www', '2025-12-16 18:50:26');

-- --------------------------------------------------------

--
-- Table structure for table `pengaduan`
--

CREATE TABLE `pengaduan` (
  `id` int NOT NULL,
  `id_masyarakat` int NOT NULL,
  `id_kategori` int DEFAULT NULL,
  `judul` varchar(150) NOT NULL,
  `isi` text NOT NULL,
  `lokasi` varchar(255) DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `status` enum('pending','proses','selesai') DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `pengaduan`
--

INSERT INTO `pengaduan` (`id`, `id_masyarakat`, `id_kategori`, `judul`, `isi`, `lokasi`, `foto`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, NULL, 'Jalan berlubang', 'Jalan utama depan sekolah rusak parah dan membahayakan.', NULL, NULL, 'selesai', '2025-12-12 07:32:08', '2025-12-12 11:22:45'),
(2, 2, NULL, 'Sampah menumpuk', 'Tumpukan sampah di pinggir sungai sudah 3 hari tidak diangkut.', NULL, NULL, 'selesai', '2025-12-12 07:32:08', '2025-12-12 11:22:38'),
(3, 3, 3, 'Pencurian motor', 'Terjadi pencurian motor pada malam hari di RT 05.', NULL, NULL, 'selesai', '2025-12-12 07:32:08', NULL),
(4, 4, NULL, 'wdaw', 'wdawd', 'dwada', '1765537715_Screenshot 2024-10-09 162237.png', 'proses', '2025-12-12 11:08:35', '2025-12-12 11:25:14'),
(5, 4, NULL, 'wdaw', 'wdawd', 'dwada', '1765538054_Screenshot 2024-10-09 162237.png', 'proses', '2025-12-12 11:14:14', '2025-12-12 11:24:53'),
(6, 4, 8, 'sdsd', 'sda', 'add', '1765538830_Screenshot 2025-12-12 144521.png', 'selesai', '2025-12-12 11:27:10', '2025-12-16 19:03:47'),
(7, 4, 8, 'sdsd', 'sda', 'add', '1765538963_Screenshot 2025-12-12 144521.png', 'selesai', '2025-12-12 11:29:23', '2025-12-12 11:32:37'),
(8, 6, 5, 'jalan', 'shdhhsd', 'diddsdw', '1765911146_Screenshot 2024-10-09 162237.png', 'selesai', '2025-12-16 18:52:26', '2025-12-16 19:00:23'),
(9, 6, 6, 'lingkungan', 'adad', 'dwdaw', '1765915409_Screenshot 2024-10-14 091444.png', 'selesai', '2025-12-16 20:03:29', '2025-12-16 20:04:22'),
(10, 6, 8, 'aaa', 'aaaaaaa', 'aaa', '1765940880_Screenshot 2024-10-17 121513.png', 'selesai', '2025-12-17 03:08:00', '2025-12-17 03:09:04'),
(11, 6, 3, 'addwddwd', 'wd', 'wd', '1765946357_Screenshot 2024-10-14 091444.png', 'pending', '2025-12-17 04:39:17', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tanggapan`
--

CREATE TABLE `tanggapan` (
  `id` int NOT NULL,
  `id_pengaduan` int NOT NULL,
  `id_petugas` int NOT NULL,
  `tanggapan` text NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tanggapan`
--

INSERT INTO `tanggapan` (`id`, `id_pengaduan`, `id_petugas`, `tanggapan`, `created_at`) VALUES
(4, 5, 1, 'ya', '2025-12-12 11:14:51'),
(5, 5, 1, 'ya', '2025-12-12 11:24:53'),
(6, 4, 1, 'ya', '2025-12-12 11:25:14'),
(7, 6, 1, 'oke', '2025-12-12 11:32:50'),
(8, 9, 1, 'ya', '2025-12-16 20:04:14'),
(9, 10, 1, 'ya', '2025-12-17 03:08:57');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `nama` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `telp` varchar(20) DEFAULT NULL,
  `level` enum('admin','petugas') NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `nama`, `username`, `password`, `telp`, `level`, `created_at`) VALUES
(1, 'Admin', 'admin', '$2y$10$B2piyYJEap0/JDIcSco9p.Tqj/Mz34uBVgmUFoa.yG2gpJNSuVJVW', '081111111111', 'admin', '2025-12-12 07:57:54'),
(2, 'Petugas', 'petugas', '$2y$10$QRbKs14CQqxS2OqhOnem/.4YyqCcjzu.2EKCllSLBkdKpKZJImPvK', '082222222222', 'petugas', '2025-12-12 07:57:54');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `masyarakat`
--
ALTER TABLE `masyarakat`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nik` (`nik`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `pengaduan`
--
ALTER TABLE `pengaduan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_masyarakat` (`id_masyarakat`),
  ADD KEY `id_kategori` (`id_kategori`);

--
-- Indexes for table `tanggapan`
--
ALTER TABLE `tanggapan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_pengaduan` (`id_pengaduan`),
  ADD KEY `id_petugas` (`id_petugas`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `masyarakat`
--
ALTER TABLE `masyarakat`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `pengaduan`
--
ALTER TABLE `pengaduan`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `tanggapan`
--
ALTER TABLE `tanggapan`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `pengaduan`
--
ALTER TABLE `pengaduan`
  ADD CONSTRAINT `pengaduan_ibfk_1` FOREIGN KEY (`id_masyarakat`) REFERENCES `masyarakat` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `pengaduan_ibfk_2` FOREIGN KEY (`id_kategori`) REFERENCES `kategori` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `tanggapan`
--
ALTER TABLE `tanggapan`
  ADD CONSTRAINT `tanggapan_ibfk_1` FOREIGN KEY (`id_pengaduan`) REFERENCES `pengaduan` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `tanggapan_ibfk_2` FOREIGN KEY (`id_petugas`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
