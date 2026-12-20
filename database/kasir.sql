-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               8.0.30 - MySQL Community Server - GPL
-- Server OS:                    Win64
-- HeidiSQL Version:             12.1.0.6537
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

-- Dumping structure for table kasir.menu
DROP TABLE IF EXISTS `menu`;
CREATE TABLE IF NOT EXISTS `menu` (
  `id_menu` int NOT NULL AUTO_INCREMENT,
  `nama_menu` varchar(100) DEFAULT NULL,
  `stok` int DEFAULT NULL,
  `harga` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `update_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_menu`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table kasir.menu: ~3 rows (approximately)
INSERT INTO `menu` (`id_menu`, `nama_menu`, `stok`, `harga`, `created_at`, `update_at`, `updated_at`) VALUES
	(2, 'Nasi goreng spesial', 15, 20000, '2026-12-17 04:36:16', '2026-12-20 05:05:51', '2026-12-20 05:05:51'),
	(3, 'Nasi Pecel ', 12, 10000, '2026-12-17 04:38:01', '2026-12-20 04:49:29', '2026-12-20 04:49:29'),
	(4, 'Ayam Bakar', 17, 18000, '2026-12-17 04:38:24', '2026-12-20 05:05:51', '2026-12-20 05:05:51'),
	(5, 'Nasi Goreng', 19, 15000, '2026-12-20 04:56:46', '2026-12-20 05:05:51', '2026-12-20 05:05:51');

-- Dumping structure for table kasir.pelanggan
DROP TABLE IF EXISTS `pelanggan`;
CREATE TABLE IF NOT EXISTS `pelanggan` (
  `idPelanggan` varchar(6) NOT NULL,
  `nama_pelanggan` varchar(100) DEFAULT NULL,
  `jenis_kelamin` enum('L','P') DEFAULT NULL,
  `no_hp` varchar(20) DEFAULT NULL,
  `alamat` text,
  PRIMARY KEY (`idPelanggan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table kasir.pelanggan: ~8 rows (approximately)
INSERT INTO `pelanggan` (`idPelanggan`, `nama_pelanggan`, `jenis_kelamin`, `no_hp`, `alamat`) VALUES
	('', 'Mahesa', 'L', '081229102112', 'Padangan'),
	('PLG001', 'Mahesa', 'L', '08123789102', 'Padangan'),
	('PLG002', 'Mahesa', 'L', '081229102112', 'Padangan'),
	('PLG003', 'Mahesa', 'L', '081229102112', 'Padangan'),
	('PLG004', 'Restu', 'L', '097287817812', 'Bojonegoro'),
	('PLG005', 'Kifa', 'L', '083117287223', 'Malang'),
	('PLG006', 'Angga', 'L', '082716728612', 'Kuncen'),
	('PLG007', 'Mahesa', 'L', '082651375131', 'Sumbersari'),
	('PLG008', 'Disa', 'P', '081276152651', 'Lowokwaru'),
	('PLG009', 'Rina', 'P', '072827291112', 'Malang'),
	('PLG010', 'Putra', 'L', '082217299129', 'Sumberarum'),
	('PLG011', 'Nika', 'P', '081212781911', 'Bekasi'),
	('PLG012', 'Ahmad', 'L', '01271829191', 'Malang'),
	('PLG013', 'April', 'P', '081219871212', 'Bandung');

-- Dumping structure for table kasir.pesanan
DROP TABLE IF EXISTS `pesanan`;
CREATE TABLE IF NOT EXISTS `pesanan` (
  `id_pesanan` int NOT NULL AUTO_INCREMENT,
  `id_menu` int DEFAULT NULL,
  `idPelanggan` varchar(6) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `jumlah` int DEFAULT NULL,
  `id_user` int DEFAULT NULL,
  `status` enum('0','1','2') DEFAULT NULL,
  `tanggal_pesanan` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_pesanan`),
  KEY `id_menu` (`id_menu`)
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table kasir.pesanan: ~11 rows (approximately)
INSERT INTO `pesanan` (`id_pesanan`, `id_menu`, `idPelanggan`, `jumlah`, `id_user`, `status`, `tanggal_pesanan`) VALUES
	(1, 2, 'PLG001', 2, 1, '2', '2026-12-17 04:39:12'),
	(2, 2, '', 2, 1, '2', '2026-12-17 05:01:00'),
	(3, 2, 'PLG002', 2, 1, '0', '2026-12-17 05:10:36'),
	(4, 2, 'PLG003', 2, 1, '0', '2026-12-17 05:11:51'),
	(5, 3, 'PLG004', 2, 1, '2', '2026-12-18 09:43:06'),
	(6, 4, 'PLG005', 5, 1, '2', '2026-12-18 09:52:10'),
	(7, 2, 'PLG006', 1, 1, '2', '2026-12-18 09:55:42'),
	(8, 2, 'PLG007', 1, 1, '2', '2026-12-18 09:56:26'),
	(9, 4, 'PLG008', 1, 1, '2', '2026-12-18 10:00:32'),
	(10, 2, 'PLG009', 2, 1, '2', '2026-12-18 10:02:38'),
	(11, 3, 'PLG009', 1, 1, '2', '2026-12-18 10:02:38'),
	(12, 2, 'PLG010', 2, 1, '2', '2026-12-20 04:13:59'),
	(13, 3, 'PLG010', 1, 1, '2', '2026-12-20 04:13:59'),
	(14, 2, 'PLG011', 1, 1, '2', '2026-12-20 04:48:38'),
	(15, 3, 'PLG011', 2, 1, '2', '2026-12-20 04:48:38'),
	(16, 4, 'PLG012', 1, 1, '2', '2026-12-20 04:49:29'),
	(17, 2, 'PLG012', 2, 1, '2', '2026-12-20 04:49:29'),
	(18, 3, 'PLG012', 5, 1, '2', '2026-12-20 04:49:29'),
	(19, 2, 'PLG013', 1, 2, '0', '2026-12-20 05:05:51'),
	(20, 4, 'PLG013', 2, 2, '0', '2026-12-20 05:05:51'),
	(21, 5, 'PLG013', 1, 2, '0', '2026-12-20 05:05:51');

-- Dumping structure for table kasir.transaksi
DROP TABLE IF EXISTS `transaksi`;
CREATE TABLE IF NOT EXISTS `transaksi` (
  `id_transaksi` varchar(20) NOT NULL,
  `id_pesanan` int DEFAULT NULL,
  `total` int DEFAULT NULL,
  `bayar` int DEFAULT NULL,
  `kembalian` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `idPelanggan` varchar(20) DEFAULT NULL,
  PRIMARY KEY (`id_transaksi`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table kasir.transaksi: ~8 rows (approximately)
INSERT INTO `transaksi` (`id_transaksi`, `id_pesanan`, `total`, `bayar`, `kembalian`, `created_at`, `idPelanggan`) VALUES
	('TRX001', 1, 30000, 30000, 0, '2026-12-18 09:41:01', 'PLG001'),
	('TRX002', 2, 30000, 50000, 20000, '2026-12-18 09:41:35', ''),
	('TRX003', 5, 20000, 50000, 30000, '2026-12-18 09:51:14', 'PLG004'),
	('TRX004', 6, 90000, 100000, 10000, '2026-12-18 10:01:17', 'PLG005'),
	('TRX005', 7, 15000, 20000, 5000, '2026-12-18 10:01:26', 'PLG006'),
	('TRX006', 8, 15000, 15000, 0, '2026-12-18 10:01:34', 'PLG007'),
	('TRX007', 9, 18000, 20000, 2000, '2026-12-18 10:01:40', 'PLG008'),
	('TRX008', NULL, 40000, 50000, 10000, '2026-12-20 04:06:05', 'PLG009'),
	('TRX009', NULL, 40000, 100000, 60000, '2026-12-20 04:14:16', 'PLG010'),
	('TRX010', NULL, 98000, 100000, 2000, '2026-12-20 04:54:50', 'PLG012'),
	('TRX011', NULL, 40000, 50000, 10000, '2026-12-20 05:07:25', 'PLG011');

-- Dumping structure for table kasir.user
DROP TABLE IF EXISTS `user`;
CREATE TABLE IF NOT EXISTS `user` (
  `id_user` int NOT NULL AUTO_INCREMENT,
  `username` varchar(100) DEFAULT NULL,
  `password` varchar(100) DEFAULT NULL,
  `level` enum('admin','waiter','kasir','pemilik') DEFAULT NULL,
  PRIMARY KEY (`id_user`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table kasir.user: ~4 rows (approximately)
INSERT INTO `user` (`id_user`, `username`, `password`, `level`) VALUES
	(1, 'admin', '0192023a7bbd73250516f069df18b500', 'admin'),
	(2, 'waiter', 'e82d611b52164e7474fd1f3b6d2c68db', 'waiter'),
	(3, 'kasir', 'de28f8f7998f23ab4194b51a6029416f', 'kasir'),
	(4, 'pemilik', '59e9eb8bcdc5d14ebb629d41e0613ffa', 'pemilik');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
