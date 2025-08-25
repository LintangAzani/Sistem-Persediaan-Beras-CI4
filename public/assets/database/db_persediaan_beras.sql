-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jul 21, 2025 at 02:22 AM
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
-- Database: `db_persediaan_beras`
--

-- --------------------------------------------------------

--
-- Table structure for table `tbl_beras`
--

CREATE TABLE `tbl_beras` (
  `id_beras` int NOT NULL,
  `nama_beras` varchar(100) NOT NULL,
  `jenis_beras` varchar(50) NOT NULL,
  `stok` int DEFAULT '0',
  `harga_satuan` int NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tbl_beras`
--

INSERT INTO `tbl_beras` (`id_beras`, `nama_beras`, `jenis_beras`, `stok`, `harga_satuan`, `created_at`, `updated_at`) VALUES
(3248, 'Beras a', 'premium', 1413, 12000, '2025-06-21 15:08:48', '2025-07-20 18:35:17'),
(3249, 'beras b', 'premium', 860, 15000, '2025-06-21 15:14:41', '2025-07-20 18:35:17'),
(3250, 'beras c', 'ketan', 500, 23000, '2025-06-21 15:15:03', '2025-07-20 08:11:07'),
(3251, 'beras d', 'premium', 50, 16000, '2025-06-22 04:28:09', '2025-07-20 09:09:16'),
(3252, 'tes1', 'tes1', 100, 10000, '2025-07-20 09:09:44', '2025-07-20 09:10:40'),
(3253, 'tes2', 'tes2', 200, 12000, '2025-07-20 09:10:04', '2025-07-20 09:10:04'),
(3254, 'tes 3', 'tes 3', 2000, 14000, '2025-07-20 09:10:23', '2025-07-20 09:10:23');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_detail_transaksi_keluar`
--

CREATE TABLE `tbl_detail_transaksi_keluar` (
  `id_detail_keluar` int NOT NULL,
  `id_transaksi_keluar` int DEFAULT NULL,
  `id_beras` int DEFAULT NULL,
  `jumlah` int NOT NULL,
  `harga_satuan` decimal(10,2) DEFAULT NULL,
  `subtotal` decimal(12,2) DEFAULT NULL,
  `status_pembayaran` enum('belum_bayar','dp','lunas') DEFAULT 'belum_bayar',
  `jumlah_terbayar` decimal(12,2) DEFAULT '0.00',
  `sisa_pembayaran` decimal(12,2) DEFAULT '0.00',
  `keterangan` text,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tbl_detail_transaksi_keluar`
--

INSERT INTO `tbl_detail_transaksi_keluar` (`id_detail_keluar`, `id_transaksi_keluar`, `id_beras`, `jumlah`, `harga_satuan`, `subtotal`, `status_pembayaran`, `jumlah_terbayar`, `sisa_pembayaran`, `keterangan`, `updated_at`, `created_at`) VALUES
(16, 135, 3248, 10, '12000.00', '120000.00', 'lunas', '120000.00', '0.00', 'keluarrr', '2025-07-06 00:08:52', '2025-07-02 05:52:07'),
(17, 135, 3250, 500, '12000.00', '6000000.00', 'lunas', '6000000.00', '0.00', 'keeee', '2025-07-06 00:08:52', '2025-07-02 05:52:07'),
(18, 136, 3250, 100, '240000.00', '24000000.00', 'lunas', '24000000.00', '0.00', 'keluarr', '2025-07-20 08:10:13', '2025-07-02 08:53:08'),
(19, 136, 3248, 300, '25000.00', '7500000.00', 'lunas', '7500000.00', '0.00', 'keluarrrr', '2025-07-20 08:10:29', '2025-07-02 08:53:08'),
(20, 137, 3250, 100, '23000.00', '2300000.00', 'lunas', '2300000.00', '0.00', 'keluar', '2025-07-20 18:36:01', '2025-07-06 00:18:13'),
(21, 137, 3249, 1000, '25000.00', '25000000.00', 'lunas', '25000000.00', '0.00', 'tes', '2025-07-20 18:36:01', '2025-07-06 00:18:13'),
(23, 139, 3250, 300, '25000.00', '7500000.00', 'lunas', '7500000.00', '0.00', 'keluar', '2025-07-16 20:13:53', '2025-07-16 20:13:01'),
(24, 139, 3250, 500, '30000.00', '15000000.00', 'lunas', '15000000.00', '0.00', 'useme', '2025-07-16 20:13:33', '2025-07-16 20:13:01'),
(25, 140, 3249, 1000, '23500.00', '23500000.00', 'belum_bayar', '0.00', '23500000.00', 'tes', '2025-07-20 09:24:13', '2025-07-20 09:24:13'),
(26, 141, 3248, 100, '32443243.00', '3244324300.00', 'belum_bayar', '0.00', '3244324300.00', 'tes', '2025-07-20 18:35:17', '2025-07-20 18:35:17'),
(27, 141, 3249, 343, '200000.00', '68600000.00', 'belum_bayar', '0.00', '68600000.00', 'tes', '2025-07-20 18:35:17', '2025-07-20 18:35:17');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_detail_transaksi_masuk`
--

CREATE TABLE `tbl_detail_transaksi_masuk` (
  `id_detail_masuk` int NOT NULL,
  `id_transaksi_masuk` int DEFAULT NULL,
  `id_beras` int DEFAULT NULL,
  `jumlah` int NOT NULL,
  `harga_satuan` decimal(10,2) DEFAULT NULL,
  `subtotal` decimal(12,2) DEFAULT NULL,
  `keterangan` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tbl_detail_transaksi_masuk`
--

INSERT INTO `tbl_detail_transaksi_masuk` (`id_detail_masuk`, `id_transaksi_masuk`, `id_beras`, `jumlah`, `harga_satuan`, `subtotal`, `keterangan`, `created_at`, `updated_at`) VALUES
(17, 148, 3249, 100, '32313.00', '3231300.00', 'masuk b', '2025-06-30 05:16:32', '2025-06-30 23:36:30'),
(18, 149, 3248, 1200, '20000.00', '24000000.00', 'masukkkkk', '2025-06-30 05:27:44', '2025-06-30 05:27:44'),
(19, 149, 3250, 1200, '125000.00', '150000000.00', 'masukkmase', '2025-06-30 05:27:44', '2025-06-30 05:27:44'),
(20, 150, 3248, 200, '14000.00', '2800000.00', 'masukkk', '2025-06-30 23:35:44', '2025-07-02 05:22:06'),
(21, 150, 3250, 200, '13000.00', '2600000.00', 'masuk', '2025-06-30 23:35:44', '2025-07-02 05:20:26'),
(22, 151, 3250, 500, '23500.00', '11750000.00', 'masuk', '2025-07-01 20:23:39', '2025-07-20 08:11:07'),
(23, 151, 3249, 2000, '25000.00', '50000000.00', 'masuk pak ', '2025-07-01 20:23:39', '2025-07-02 05:27:13'),
(24, 152, 3251, 2000, '24500.00', '49000000.00', 'masuk ketan', '2025-07-20 08:55:10', '2025-07-20 08:55:10'),
(25, 153, 3248, 123, '23000.00', '2829000.00', 'tftyi', '2025-07-20 18:33:46', '2025-07-20 18:33:46'),
(26, 153, 3249, 203, '43243.00', '8778329.00', 'gtes', '2025-07-20 18:33:46', '2025-07-20 18:33:46');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_pelanggan`
--

CREATE TABLE `tbl_pelanggan` (
  `id_pelanggan` int NOT NULL,
  `nama_pelanggan` varchar(100) NOT NULL,
  `alamat` text,
  `no_telepon` varchar(15) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tbl_pelanggan`
--

INSERT INTO `tbl_pelanggan` (`id_pelanggan`, `nama_pelanggan`, `alamat`, `no_telepon`, `email`, `created_at`, `updated_at`) VALUES
(123, 'Pelanggan A', 'Rumahnya', '08345671242', 'pelanggan@gmail.com', '2025-06-24 08:30:16', '2025-06-24 08:30:16'),
(124, 'Pelanggan B', 'Kelapa Tujuh', '08345678912', 'pelanggan2@gmail.com', '2025-06-24 01:46:36', '2025-06-24 01:46:36');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_pemasok`
--

CREATE TABLE `tbl_pemasok` (
  `id_pemasok` int NOT NULL,
  `nama_pemasok` varchar(100) NOT NULL,
  `alamat` text,
  `no_telepon` varchar(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tbl_pemasok`
--

INSERT INTO `tbl_pemasok` (`id_pemasok`, `nama_pemasok`, `alamat`, `no_telepon`, `created_at`, `updated_at`) VALUES
(1, 'Pemasok A', 'Medan Magnet', '085885678932', '2025-06-21 22:19:28', '2025-06-23 23:39:45'),
(4, 'Pemasok B', 'Bangka Belitung', '081234729384', '2025-06-21 23:02:01', '2025-06-21 23:02:01'),
(7, 'Pemasok C', 'Bangka Belitung', '085885678932', '2025-06-23 23:39:29', '2025-06-27 04:23:43');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_pengguna`
--

CREATE TABLE `tbl_pengguna` (
  `id_pengguna` int NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama_lengkap` varchar(100) DEFAULT NULL,
  `role` enum('admin','staff') NOT NULL,
  `images` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tbl_pengguna`
--

INSERT INTO `tbl_pengguna` (`id_pengguna`, `username`, `password`, `nama_lengkap`, `role`, `images`, `created_at`, `updated_at`) VALUES
(1, 'admin', 'admin1', 'Jo and Jhon', 'admin', '1750746945_6fe1e479e3d3e4aead17.png', '2025-06-17 11:47:59', '2025-06-23 23:35:45'),
(8, 'Mr L', '$2y$10$E/9zCWa4GGhu0VEGnP7/SeXfZ/A/2UtPDd.m0l8nqhf1G1C60DJ6K', 'Lintang Azani', 'admin', '1751209269_17586bbc72ca2b52f0f5.png', '2025-06-20 08:19:48', '2025-06-29 08:01:09');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_transaksi_keluar`
--

CREATE TABLE `tbl_transaksi_keluar` (
  `id_transaksi_keluar` int NOT NULL,
  `id_pengguna` int DEFAULT NULL,
  `id_pelanggan` int DEFAULT NULL,
  `tanggal_transaksi` date NOT NULL,
  `tujuan_keluar` varchar(100) DEFAULT NULL,
  `keterangan` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tbl_transaksi_keluar`
--

INSERT INTO `tbl_transaksi_keluar` (`id_transaksi_keluar`, `id_pengguna`, `id_pelanggan`, `tanggal_transaksi`, `tujuan_keluar`, `keterangan`, `created_at`, `updated_at`) VALUES
(135, 8, 123, '2025-07-02', 'rumah', 'keluar', '2025-07-02 05:52:07', '2025-07-02 05:52:07'),
(136, 8, 124, '2025-07-02', 'rumahmu', 'keluarr', '2025-07-02 08:53:08', '2025-07-02 08:53:08'),
(137, 8, 124, '2025-07-06', 'jalan blablabla', 'keluar', '2025-07-06 00:18:13', '2025-07-06 00:18:13'),
(139, 8, 123, '2025-07-17', 'rumahnya', 'keluar', '2025-07-16 20:13:01', '2025-07-16 20:13:01'),
(140, 8, 123, '2025-07-20', 'tes', 'tes', '2025-07-20 09:24:13', '2025-07-20 09:24:13'),
(141, 8, 123, '2025-07-21', 'tes', 'tes', '2025-07-20 18:35:17', '2025-07-20 18:35:17');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_transaksi_masuk`
--

CREATE TABLE `tbl_transaksi_masuk` (
  `id_transaksi_masuk` int NOT NULL,
  `id_pemasok` int DEFAULT NULL,
  `id_pengguna` int DEFAULT NULL,
  `tanggal_transaksi` date NOT NULL,
  `keterangan` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tbl_transaksi_masuk`
--

INSERT INTO `tbl_transaksi_masuk` (`id_transaksi_masuk`, `id_pemasok`, `id_pengguna`, `tanggal_transaksi`, `keterangan`, `created_at`, `updated_at`) VALUES
(148, 4, 8, '2025-06-30', 'masuk b', '2025-06-30 05:16:32', '2025-06-30 05:16:32'),
(149, 1, 8, '2025-06-30', 'masukkkkk', '2025-06-30 05:27:44', '2025-06-30 05:27:44'),
(150, 4, 8, '2025-07-01', NULL, '2025-06-30 23:35:44', '2025-07-02 05:07:27'),
(151, 1, 1, '2025-07-02', 'masuk', '2025-07-01 20:23:39', '2025-07-01 20:23:39'),
(152, 1, 8, '2025-07-20', 'masuk ketan', '2025-07-20 08:55:10', '2025-07-20 08:55:10'),
(153, 1, 8, '2025-07-21', 'tftyi', '2025-07-20 18:33:46', '2025-07-20 18:33:46');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbl_beras`
--
ALTER TABLE `tbl_beras`
  ADD PRIMARY KEY (`id_beras`);

--
-- Indexes for table `tbl_detail_transaksi_keluar`
--
ALTER TABLE `tbl_detail_transaksi_keluar`
  ADD PRIMARY KEY (`id_detail_keluar`),
  ADD KEY `id_transaksi_keluar` (`id_transaksi_keluar`),
  ADD KEY `id_beras` (`id_beras`);

--
-- Indexes for table `tbl_detail_transaksi_masuk`
--
ALTER TABLE `tbl_detail_transaksi_masuk`
  ADD PRIMARY KEY (`id_detail_masuk`),
  ADD KEY `id_transaksi_masuk` (`id_transaksi_masuk`),
  ADD KEY `id_beras` (`id_beras`);

--
-- Indexes for table `tbl_pelanggan`
--
ALTER TABLE `tbl_pelanggan`
  ADD PRIMARY KEY (`id_pelanggan`);

--
-- Indexes for table `tbl_pemasok`
--
ALTER TABLE `tbl_pemasok`
  ADD PRIMARY KEY (`id_pemasok`);

--
-- Indexes for table `tbl_pengguna`
--
ALTER TABLE `tbl_pengguna`
  ADD PRIMARY KEY (`id_pengguna`);

--
-- Indexes for table `tbl_transaksi_keluar`
--
ALTER TABLE `tbl_transaksi_keluar`
  ADD PRIMARY KEY (`id_transaksi_keluar`),
  ADD KEY `id_pengguna` (`id_pengguna`),
  ADD KEY `fk_transaksi_keluar_pelanggan` (`id_pelanggan`);

--
-- Indexes for table `tbl_transaksi_masuk`
--
ALTER TABLE `tbl_transaksi_masuk`
  ADD PRIMARY KEY (`id_transaksi_masuk`),
  ADD KEY `id_pemasok` (`id_pemasok`),
  ADD KEY `id_pengguna` (`id_pengguna`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tbl_beras`
--
ALTER TABLE `tbl_beras`
  MODIFY `id_beras` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3255;

--
-- AUTO_INCREMENT for table `tbl_detail_transaksi_keluar`
--
ALTER TABLE `tbl_detail_transaksi_keluar`
  MODIFY `id_detail_keluar` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `tbl_detail_transaksi_masuk`
--
ALTER TABLE `tbl_detail_transaksi_masuk`
  MODIFY `id_detail_masuk` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `tbl_pelanggan`
--
ALTER TABLE `tbl_pelanggan`
  MODIFY `id_pelanggan` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=125;

--
-- AUTO_INCREMENT for table `tbl_pemasok`
--
ALTER TABLE `tbl_pemasok`
  MODIFY `id_pemasok` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `tbl_pengguna`
--
ALTER TABLE `tbl_pengguna`
  MODIFY `id_pengguna` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `tbl_transaksi_keluar`
--
ALTER TABLE `tbl_transaksi_keluar`
  MODIFY `id_transaksi_keluar` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=142;

--
-- AUTO_INCREMENT for table `tbl_transaksi_masuk`
--
ALTER TABLE `tbl_transaksi_masuk`
  MODIFY `id_transaksi_masuk` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=154;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `tbl_detail_transaksi_keluar`
--
ALTER TABLE `tbl_detail_transaksi_keluar`
  ADD CONSTRAINT `tbl_detail_transaksi_keluar_ibfk_1` FOREIGN KEY (`id_transaksi_keluar`) REFERENCES `tbl_transaksi_keluar` (`id_transaksi_keluar`),
  ADD CONSTRAINT `tbl_detail_transaksi_keluar_ibfk_2` FOREIGN KEY (`id_beras`) REFERENCES `tbl_beras` (`id_beras`);

--
-- Constraints for table `tbl_detail_transaksi_masuk`
--
ALTER TABLE `tbl_detail_transaksi_masuk`
  ADD CONSTRAINT `tbl_detail_transaksi_masuk_ibfk_1` FOREIGN KEY (`id_transaksi_masuk`) REFERENCES `tbl_transaksi_masuk` (`id_transaksi_masuk`),
  ADD CONSTRAINT `tbl_detail_transaksi_masuk_ibfk_2` FOREIGN KEY (`id_beras`) REFERENCES `tbl_beras` (`id_beras`);

--
-- Constraints for table `tbl_transaksi_keluar`
--
ALTER TABLE `tbl_transaksi_keluar`
  ADD CONSTRAINT `fk_transaksi_keluar_pelanggan` FOREIGN KEY (`id_pelanggan`) REFERENCES `tbl_pelanggan` (`id_pelanggan`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `tbl_transaksi_keluar_ibfk_1` FOREIGN KEY (`id_pengguna`) REFERENCES `tbl_pengguna` (`id_pengguna`);

--
-- Constraints for table `tbl_transaksi_masuk`
--
ALTER TABLE `tbl_transaksi_masuk`
  ADD CONSTRAINT `tbl_transaksi_masuk_ibfk_1` FOREIGN KEY (`id_pemasok`) REFERENCES `tbl_pemasok` (`id_pemasok`),
  ADD CONSTRAINT `tbl_transaksi_masuk_ibfk_2` FOREIGN KEY (`id_pengguna`) REFERENCES `tbl_pengguna` (`id_pengguna`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
