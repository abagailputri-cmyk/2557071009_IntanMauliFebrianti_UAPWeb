-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 14, 2026 at 06:13 AM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_uap_simlab`
--

-- --------------------------------------------------------

--
-- Table structure for table `peminjaman`
--

CREATE TABLE `peminjaman` (
  `id` int NOT NULL,
  `kode_alat` varchar(20) NOT NULL,
  `nama_alat` varchar(100) NOT NULL,
  `kategori` varchar(50) NOT NULL,
  `jumlah` int NOT NULL,
  `kondisi` varchar(30) NOT NULL,
  `perlengkapan` varchar(150) NOT NULL,
  `tanggal_pinjam` date NOT NULL,
  `jam_pinjam` time NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `peminjaman`
--

INSERT INTO `peminjaman` (`id`, `kode_alat`, `nama_alat`, `kategori`, `jumlah`, `kondisi`, `perlengkapan`, `tanggal_pinjam`, `jam_pinjam`, `created_at`) VALUES
(1, 'LAB-PRJ-01', 'Proyektor Epson EB-X500', 'Proyektor & Display', 2, 'Baik', 'Kabel Power, Tas/Case, Manual Book', '2026-12-14', '08:30:00', '2026-12-14 04:27:25'),
(2, 'LAB-RTR-02', 'Router MikroTik RB750Gr3', 'Jaringan & Router', 4, 'Baik', 'Kabel Power, Manual Book', '2026-12-14', '09:15:00', '2026-12-14 04:27:25'),
(3, 'LAB-MLT-04', 'Multimeter Digital Sanwa', 'Alat Ukur & Elektronika', 3, 'Perlu Kalibrasi', 'Tas/Case, Manual Book', '2026-12-14', '10:00:00', '2026-12-14 04:27:25'),
(4, 'LAB-RTR-02', 'cpu lenovo', 'Jaringan & Router', 1, 'Baik', 'Kabel Power, Tas/Case', '2026-12-14', '05:49:00', '2026-12-14 05:49:26');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `nama` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `nama`, `email`, `password`) VALUES
(1, 'intan_cantik', 'abagailputri@email.com', '$2y$10$v64F5wxB/5VJwE5EcKuh5Or1MteE6wSLKfUaiX58jlWwOpT214dDq');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `peminjaman`
--
ALTER TABLE `peminjaman`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nama` (`nama`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `peminjaman`
--
ALTER TABLE `peminjaman`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
