-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 31, 2025 at 10:38 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `sistem_penjualan`
--

-- --------------------------------------------------------

--
-- Table structure for table `pengguna`
--

CREATE TABLE `pengguna` (
  `id_pengguna` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','user') NOT NULL,
  `status` enum('aktif','nonaktif') DEFAULT 'aktif',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pengguna`
--

INSERT INTO `pengguna` (`id_pengguna`, `nama`, `username`, `password`, `role`, `status`, `created_at`) VALUES
(1, 'Citra', 'admin', '12345', 'admin', 'aktif', '2025-06-01 05:35:13'),
(2, 'Bima', 'user1', '12345', 'user', 'aktif', '2025-06-01 05:35:13');

-- --------------------------------------------------------

--
-- Table structure for table `produk_terjual`
--

CREATE TABLE `produk_terjual` (
  `id` int(11) NOT NULL,
  `tanggal` date DEFAULT NULL,
  `nama_barang` varchar(100) DEFAULT NULL,
  `harga_satuan` int(11) DEFAULT NULL,
  `jumlah` int(11) DEFAULT NULL,
  `total_harga` int(11) DEFAULT NULL,
  `id_penjualan` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `produk_terjual`
--

INSERT INTO `produk_terjual` (`id`, `tanggal`, `nama_barang`, `harga_satuan`, `jumlah`, `total_harga`, `id_penjualan`) VALUES
(1001, '2025-04-01', 'Plastik Lorek', 9500, 1, 9500, NULL),
(1004, '2025-04-01', 'Plastik Boyo 1/2 ons', 1500, 2, 3000, NULL),
(1006, '2025-04-01', 'Tusuk Sate', 6500, 1, 6500, NULL),
(1007, '2025-04-01', 'Cup 22/7', 14000, 2, 28000, NULL),
(1008, '2025-04-01', 'Tutup Cup Datar', 4000, 1, 4000, NULL),
(1009, '2025-04-01', 'Cup 16', 8500, 1, 8500, NULL),
(1010, '2025-04-01', 'Kertas Minyak Panda', 28000, 1, 28000, NULL),
(1011, '2025-04-01', 'Cup Ager Biasa', 7000, 1, 7000, NULL),
(1012, '2025-04-02', 'Sendok Bebek Warna', 5500, 1, 5500, NULL),
(1013, '2025-04-02', 'Kertas Minyak Panda', 28000, 1, 28000, NULL),
(1014, '2025-04-02', 'Plastik Tomat', 7500, 1, 7500, NULL),
(1015, '2025-04-02', 'Plastik Bambu', 6500, 3, 19500, NULL),
(1016, '2025-04-02', 'Sedotan Biasa', 4000, 1, 4000, NULL),
(1017, '2025-04-02', 'Sendok bebek Warna', 5500, 1, 5500, NULL),
(1018, '2025-04-02', 'Plastik Tomat', 7500, 1, 7500, NULL),
(1019, '2025-04-02', 'Plastik Lorek', 9500, 1, 9500, NULL),
(1020, '2025-04-02', 'Plastik Cup Adipeni', 4000, 1, 4000, NULL),
(1021, '2025-04-02', 'Tutup Cup Datar', 4000, 1, 4000, NULL),
(1022, '2025-04-03', 'Sendok Makan', 12000, 1, 12000, NULL),
(1023, '2025-04-03', 'Sedotan Biasa', 4000, 1, 4000, NULL),
(1024, '2025-04-03', 'Sendok Ager Bening', 5500, 1, 5500, NULL),
(1025, '2025-04-03', 'Plastik Boyo 10x25', 3000, 2, 6000, NULL),
(1026, '2025-04-03', 'Cup Ager Biasa', 7000, 2, 14000, NULL),
(1027, '2025-04-03', 'Plastik Bambu ', 6500, 3, 19500, NULL),
(1028, '2025-04-03', 'Contong Kacang', 3500, 2, 7000, NULL),
(1029, '2025-04-03', 'Tutup Cup Datar', 4000, 2, 8000, NULL),
(1030, '2025-04-04', 'Sendok Makan', 12000, 1, 12000, NULL),
(1031, '2025-04-04', 'Cup 22/8', 15000, 1, 15000, NULL),
(1032, '2025-04-04', 'Sedotan Hitam', 11000, 1, 11000, NULL),
(1033, '2025-04-04', 'Plastik Pasukan Besar', 3000, 4, 12000, NULL),
(1034, '2025-04-04', 'Tutup Cup Datar', 4000, 1, 4000, NULL),
(1035, '2025-04-04', 'Plastik Bambu', 6500, 1, 6500, NULL),
(1036, '2025-04-04', 'Sendok Pink', 8000, 1, 8000, NULL),
(1037, '2025-04-04', 'Plastik Tomat', 7500, 2, 15000, NULL),
(1038, '2025-04-04', 'Sedotan Hitam ', 11000, 1, 11000, NULL),
(1039, '2025-04-04', 'Cup 22/7', 14000, 1, 14000, NULL),
(1040, '2025-04-04', 'Sedotan Hitam', 11000, 1, 11000, NULL),
(1041, '2025-04-04', 'Plastik Cup Adipeni', 4000, 1, 4000, NULL),
(1042, '2025-04-04', 'Kertas Minyak Panda', 28000, 1, 28000, NULL),
(1043, '2025-04-04', 'Plastik Boyo 10x25', 3000, 1, 3000, NULL),
(1044, '2025-04-04', 'Plastik Boyo 13x30', 4000, 1, 4000, NULL),
(1045, '2025-04-04', 'Plastik Tomat', 7500, 1, 7500, NULL),
(1046, '2025-04-04', 'Plastik Cup Adipeni', 4000, 2, 8000, NULL),
(1054, '2025-04-04', 'Cup 18/8', 15000, 2, 30000, NULL),
(1055, '2025-04-05', 'Plastik Bambu', 6500, 1, 6500, NULL),
(1056, '2025-04-05', 'Kertas Nasi KFC', 9000, 2, 18000, NULL),
(1057, '2025-04-05', 'Plastik Boyo 10x25', 3000, 2, 6000, NULL),
(1058, '2025-04-05', 'Kertas Minyak Panda', 28000, 1, 28000, NULL),
(1059, '2025-04-05', 'Cup Ager Biasa', 7000, 3, 21000, NULL),
(1060, '2025-04-05', 'Plastik Bambu', 6500, 2, 13000, NULL),
(1061, '2025-04-05', 'Cup Ager Biasa', 7000, 2, 14000, NULL),
(1062, '2025-04-05', 'Plastik Lorek', 9000, 1, 9000, NULL),
(1063, '2025-04-05', 'Plastik Bambu', 6500, 1, 6500, NULL),
(1064, '2025-04-05', 'Cup 22/8', 15000, 2, 30000, NULL),
(1065, '2025-04-06', 'Plastik Boyo 18x27', 5000, 2, 10000, NULL),
(1066, '2025-04-06', 'Plastik Bambu', 6500, 3, 19500, NULL),
(1067, '2025-04-06', 'Tusuk Sate', 6500, 4, 26000, NULL),
(1068, '2025-04-07', 'Plastik Tomat', 7500, 2, 15000, NULL),
(1069, '2025-04-06', 'Cup 22/8', 15000, 1, 15000, NULL),
(1070, '2025-04-06', 'Plastik Boyo 10x25', 3000, 1, 3000, NULL),
(1071, '2025-04-06', 'Cup Ager Biasa', 7000, 7, 49000, NULL),
(1072, '2025-04-06', 'Kertas Nasi KFC', 9000, 1, 9000, NULL),
(1073, '2025-04-06', 'Tutup Cup Datar', 4000, 1, 4000, NULL),
(1074, '2025-04-06', 'Plastik Bambu', 6500, 1, 6500, NULL),
(1075, '2025-04-06', 'Plastik Tomat', 7500, 1, 7500, NULL),
(1076, '2025-04-07', 'Plastik Boyo 10x25', 3000, 1, 3000, NULL),
(1077, '2025-04-07', 'Cup 22/7', 14000, 1, 14000, NULL),
(1078, '2025-04-07', 'Plastik Boyo 18x27', 5000, 1, 5000, NULL),
(1079, '2025-04-07', 'Plastik Bambu', 6500, 1, 6500, NULL),
(1080, '2025-04-07', 'Cup Ager Biasa', 7000, 1, 7000, NULL),
(1081, '2025-04-07', 'Plastik Boyo 13x30', 4000, 1, 4000, NULL),
(1082, '2025-04-07', 'Plastik Boyo 10x25', 3000, 1, 3000, NULL),
(1083, '2025-04-07', 'Plastik Bambu', 6500, 1, 6500, NULL),
(1084, '2025-04-07', 'Cup 22/8', 15000, 1, 15000, NULL),
(1085, '2025-04-07', 'Tutup Cup Datar', 4000, 1, 4000, NULL),
(1086, '2025-04-07', 'Tusuk Sate', 6500, 1, 6500, NULL),
(1087, '2025-04-07', 'Plastik Tomat', 7500, 2, 15000, NULL),
(1088, '2025-04-08', 'Plastik Tomat', 7500, 2, 15000, NULL),
(1089, '2025-04-08', 'Plastik Bambu', 6500, 2, 13000, NULL),
(1090, '2025-04-08', 'Cup Ager Biasa', 7000, 2, 14000, NULL),
(1091, '2025-04-08', 'Cup 22/8', 15000, 1, 15000, NULL),
(1092, '2025-04-08', 'Plastik Bambu', 6500, 1, 6500, NULL),
(1093, '2025-04-08', 'Plastik Cup Adipeni', 4000, 1, 4000, NULL),
(1094, '2025-04-08', 'Cup 22/8', 15000, 1, 15000, NULL),
(1095, '2025-04-08', 'Sedotan Hitam', 11000, 1, 11000, NULL),
(1096, '2025-04-09', 'Plastik Tomat', 7500, 2, 15000, NULL),
(1097, '2025-04-09', 'Plastik Bambu', 6500, 1, 6500, NULL),
(1098, '2025-04-09', 'Sedotan Hitam', 11000, 1, 11000, NULL),
(1099, '2025-04-09', 'Plastik Tomat', 7500, 1, 7500, NULL),
(1100, '2025-04-09', 'Plastik Boyo 13x30', 4000, 1, 4000, NULL),
(1101, '2025-04-09', 'Plastik Boyo 10x25', 3000, 1, 3000, NULL),
(1102, '2025-04-09', 'Plastik Boyo 8x20', 2000, 1, 2000, NULL),
(1103, '2025-04-09', 'Plastik Bambu', 6500, 2, 13000, NULL),
(1104, '2025-04-09', 'Plastik Boyo 13x30', 4000, 1, 4000, NULL),
(1105, '2025-04-09', 'Cup Ager Biasa', 7000, 2, 14000, NULL),
(1106, '2025-04-09', 'Cup 22/8', 15000, 2, 30000, NULL),
(1107, '2025-04-10', 'Cup Ager Biasa', 7000, 4, 28000, NULL),
(1108, '2025-04-10', 'Plastik Boyo 13x30', 4000, 3, 12000, NULL),
(1109, '2025-04-10', 'Kertas Minyak Panda', 28000, 1, 28000, NULL),
(1110, '2025-04-10', 'Karet', 7500, 1, 7500, NULL),
(1111, '2025-04-10', 'Plastik Boyo 13x30', 4000, 1, 4000, NULL),
(1112, '2025-04-10', 'Plastik Boyo 10x25', 3000, 1, 3000, NULL),
(1113, '2025-04-10', 'Cup Ager Biasa', 7000, 3, 21000, NULL),
(1114, '2025-04-10', 'Plastik Bambu', 6500, 2, 13000, NULL),
(1115, '2025-04-10', 'Cup 22/7', 14000, 1, 14000, NULL),
(1116, '2025-04-10', 'Cup 22/8', 15000, 1, 15000, NULL),
(1117, '2025-04-10', 'Tutup Cup Datar', 4000, 1, 4000, NULL),
(1118, '2025-04-12', 'Cup Ager Biasa', 7000, 3, 21000, NULL),
(1119, '2025-04-11', 'Cup 22/7', 14000, 1, 14000, NULL),
(1120, '2025-04-11', 'Cup 22/8', 15000, 1, 15000, NULL),
(1121, '2025-04-11', 'Cup 18/8', 15000, 1, 15000, NULL),
(1122, '2025-04-11', 'Sedotan Pink', 8000, 1, 8000, NULL),
(1123, '2025-04-11', 'Plastik Cup Adipeni', 4000, 1, 4000, NULL),
(1124, '2025-04-12', 'Karet', 7500, 1, 7500, NULL),
(1125, '2025-04-12', 'Plastik Boyo 13x30', 4000, 1, 4000, NULL),
(1126, '2025-04-12', 'Plastik Boyo 10x25', 3000, 1, 3000, NULL),
(1127, '2025-04-12', 'Plastik Tomat', 7500, 2, 15000, NULL),
(1128, '2025-04-12', 'Plastik Bambu', 6500, 1, 6500, NULL),
(1129, '2025-04-12', 'Plastik Boyo 13x30', 4000, 1, 4000, NULL),
(1130, '2025-04-13', 'Cup Ager Biasa', 7000, 1, 7000, NULL),
(1131, '2025-04-13', 'Plastik Bambu', 6500, 1, 6500, NULL),
(1132, '2025-04-13', 'Plastik Boyo 18x27', 5000, 1, 5000, NULL),
(1133, '2025-04-13', 'Plastik Boyo 8x20', 2000, 1, 2000, NULL),
(1134, '2025-04-14', 'Plastik Lorek', 9000, 2, 18000, NULL),
(1135, '2025-04-13', 'Plastik Bambu', 6500, 2, 13000, NULL),
(1136, '2025-04-13', 'Cup Ager Biasa', 7000, 2, 14000, NULL),
(1137, '2025-04-13', 'Plastik Boyo 13x30', 4000, 1, 4000, NULL),
(1138, '2025-04-13', 'Plastik Boyo 10x25', 3000, 1, 3000, NULL),
(1139, '2025-04-13', 'Plastik Boyo 8x20', 2000, 1, 2000, NULL),
(1140, '2025-04-13', 'Cup Ager Biasa', 7000, 1, 7000, NULL),
(1141, '2025-04-13', 'Plastik Cup Adipeni', 4000, 1, 4000, NULL),
(1142, '2025-04-13', 'Karet', 7500, 1, 7500, NULL),
(1143, '2025-04-14', 'Plastik Boyo 13x30', 4000, 1, 4000, NULL),
(1144, '2025-04-14', 'Plastik Boyo 10x25', 3000, 1, 3000, NULL),
(1145, '2025-04-14', 'Plastik Cup Adipeni', 4000, 1, 4000, NULL),
(1146, '2025-04-14', 'Plastik Bambu', 6500, 1, 6500, NULL),
(1147, '2025-04-14', 'Plastik Boyo 13x30', 4000, 1, 4000, NULL),
(1148, '2025-04-14', 'Plastik Bambu', 6500, 1, 6500, NULL),
(1149, '2025-04-14', 'Plastik Tomat', 7500, 1, 7500, NULL),
(1150, '2025-04-14', 'Cup 22/8', 15000, 1, 15000, NULL),
(1151, '2025-04-14', 'Cup 22/7', 14000, 1, 14000, NULL),
(1152, '2025-04-14', 'Kertas Nasi KFC', 9000, 1, 9000, NULL),
(1153, '2025-04-14', 'Plastik Cup Adipeni', 4000, 1, 4000, NULL),
(1154, '2025-04-14', 'Cup 22/8', 15000, 2, 30000, NULL),
(1155, '2025-04-14', 'Cup 22/8', 15000, 3, 45000, NULL),
(1156, '2025-04-15', 'Sendok Makan', 12000, 1, 12000, NULL),
(1157, '2025-04-15', 'Cup Ager Biasa', 7000, 1, 7000, NULL),
(1158, '2025-04-15', 'Tutup Cup Datar', 4000, 1, 4000, NULL),
(1159, '2025-04-15', 'Cup 22/8', 15000, 1, 15000, NULL),
(1160, '2025-04-15', 'Sedotan Hitam', 11000, 3, 33000, NULL),
(1161, '2025-04-15', 'Cup 22/7', 14000, 1, 14000, NULL),
(1162, '2025-04-15', 'Plastik Cup Adipeni', 4000, 1, 4000, NULL),
(1163, '2025-04-15', 'Kertas Minyak Panda', 28000, 1, 28000, NULL),
(1164, '2025-04-15', 'Plastik Boyo 13x30', 4000, 3, 12000, NULL),
(1165, '2025-04-15', 'Plastik Boyo 10x25', 3000, 3, 9000, NULL),
(1166, '2025-04-15', 'Kertas Minyak Panda', 28000, 1, 28000, NULL),
(1167, '2025-04-15', 'Sendok Makan', 12000, 1, 12000, NULL),
(1168, '2025-04-15', 'Karet', 7500, 1, 7500, NULL),
(1169, '2025-04-15', 'Plastik Boyo 10x25', 3000, 1, 3000, NULL),
(1170, '2025-04-15', 'Plastik Boyo 13x30', 4000, 1, 4000, NULL),
(1171, '2025-04-15', 'Plastik Cup Adipeni', 4000, 1, 4000, NULL),
(1172, '2025-04-15', 'Plastik Bambu', 6500, 1, 6500, NULL),
(1173, '2025-04-16', 'Cup 22/8', 15000, 1, 15000, NULL),
(1174, '2025-04-16', 'Cup 22/7', 14000, 1, 14000, NULL),
(1175, '2025-04-16', 'Karet', 7500, 1, 7500, NULL),
(1176, '2025-04-16', 'Plastik Boyo 10x25', 3000, 1, 3000, NULL),
(1177, '2025-04-16', 'Plastik Boyo 13x30', 4000, 1, 4000, NULL),
(1178, '2025-04-16', 'Plastik Cup Adipeni', 4000, 1, 4000, NULL),
(1179, '2025-04-16', 'Plastik Bambu', 6500, 1, 6500, NULL),
(1180, '2025-04-16', 'Cup 22/7', 14000, 1, 14000, NULL),
(1181, '2025-04-16', 'Cup 22/8', 15000, 1, 15000, NULL),
(1182, '2025-04-16', 'Karet', 7500, 1, 7500, NULL),
(1183, '2025-04-16', 'Cup Ager Biasa', 7000, 1, 7000, NULL),
(1184, '2025-04-16', 'Cup 22/7', 14000, 1, 14000, NULL),
(1185, '2025-04-16', 'Plastik Boyo 13x30', 4000, 1, 4000, NULL),
(1186, '2025-04-16', 'Plastik Boyo 8x20', 2000, 1, 2000, NULL),
(1187, '2025-04-17', 'Plastik Bambu', 6500, 1, 6500, NULL),
(1188, '2025-04-17', 'Plastik Boyo 10x25', 3000, 1, 3000, NULL),
(1189, '2025-04-17', 'Plastik Tomat', 7500, 1, 7500, NULL),
(1190, '2025-04-17', 'Karet', 7500, 1, 7500, NULL),
(1191, '2025-04-17', 'Plastik Bambu', 6500, 3, 19500, NULL),
(1192, '2025-04-17', 'Kertas Nasi KFC', 9000, 1, 9000, NULL),
(1193, '2025-04-17', 'Plastik Tomat', 7500, 1, 7500, NULL),
(1194, '2025-04-17', 'Cup 22/7', 14000, 1, 14000, NULL),
(1195, '2025-04-17', 'Plastik Boyo 13x30', 4000, 1, 4000, NULL),
(1196, '2025-04-17', 'Plastik Tomat', 7500, 1, 7500, NULL),
(1197, '2025-04-18', 'Cup 22/8', 15000, 2, 30000, NULL),
(1198, '2025-04-18', 'Sedotan Hitam', 11000, 1, 11000, NULL),
(1199, '2025-04-18', 'Cup 22/8', 15000, 1, 15000, NULL),
(1200, '2025-04-18', 'Cup 22/8', 15000, 1, 15000, NULL),
(1201, '2025-04-18', 'Tutup Cup Datar', 4000, 2, 8000, NULL),
(1202, '2025-04-18', 'Plastik Boyo 13x30', 4000, 1, 4000, NULL),
(1203, '2025-04-18', 'Sendok Bebek Bening ', 8500, 1, 8500, NULL),
(1204, '2025-04-18', 'Plastik Bambu', 6500, 2, 13000, NULL),
(1205, '2025-04-18', 'Cup 22/8', 15000, 1, 15000, NULL),
(1206, '2025-04-18', 'Cup Ager Biasa', 7000, 1, 7000, NULL),
(1207, '2025-04-18', 'Kertas Minyak Panda', 28000, 1, 28000, NULL),
(1208, '2025-04-18', 'Plastik Cup Adipeni', 4000, 1, 4000, NULL),
(1209, '2025-04-18', 'Plastik Boyo 10x25', 3000, 1, 3000, NULL),
(1210, '2025-04-19', 'Plastik Bambu', 6500, 1, 6500, NULL),
(1211, '2025-04-19', 'Plastik Tomat', 7500, 2, 15000, NULL),
(1212, '2025-04-19', 'Plastik Boyo 8x20', 2000, 1, 2000, NULL),
(1213, '2025-04-19', 'Plastik Tomat', 7500, 2, 15000, NULL),
(1214, '2025-04-19', 'Cup 22/7', 14000, 1, 14000, NULL),
(1215, '2025-04-19', 'Cup 22/8', 15000, 1, 15000, NULL),
(1216, '2025-04-19', 'Tutup Cup Datar', 4000, 2, 8000, NULL),
(1217, '2025-04-19', 'Plastik Bambu', 6500, 1, 6500, NULL),
(1218, '2025-04-19', 'Plastik Boyo 13x30', 4000, 1, 4000, NULL),
(1219, '2025-04-19', 'Plastik Boyo 10x25', 3000, 1, 3000, NULL),
(1220, '2025-04-20', 'Cup 22/8', 15000, 3, 45000, NULL),
(1221, '2025-04-20', 'Cup Ager Biasa', 7000, 1, 7000, NULL),
(1222, '2025-04-20', 'Sedotan Pink', 8000, 1, 8000, NULL),
(1223, '2025-04-20', 'Plastik Boyo 13x30', 4000, 1, 4000, NULL),
(1224, '2025-04-20', 'Plastik Boyo 10x25', 3000, 1, 3000, NULL),
(1225, '2025-04-21', 'plastik bambu', 6500, 1, 6500, NULL),
(1226, '2025-04-21', 'cup 22/8', 15000, 1, 15000, NULL),
(1227, '2025-04-21', 'plastik cup adipeni', 4000, 1, 4000, NULL),
(1228, '2025-04-21', 'cup 22/7', 14000, 1, 14000, NULL),
(1229, '2025-04-21', 'cup 22/7', 14000, 1, 14000, NULL),
(1230, '2025-04-21', 'karet', 7500, 1, 7500, NULL),
(1231, '2025-04-21', 'sendok makan', 12000, 1, 12000, NULL),
(1232, '2025-04-21', 'plastik bambu', 6500, 2, 13000, NULL),
(1233, '2025-04-21', 'plastik cup adipeni', 4000, 1, 4000, NULL),
(1234, '2025-04-21', 'plastik boyo 13x30', 4000, 1, 4000, NULL),
(1235, '2025-04-21', 'plastik boyo 10x25', 3000, 1, 3000, NULL),
(1236, '2025-04-21', 'sendok makan', 14000, 2, 28000, NULL),
(1237, '2025-04-21', 'plastik cup adipeni', 4000, 2, 8000, NULL),
(1238, '2025-04-22', 'sendok bebek', 8000, 1, 8000, NULL),
(1239, '2025-04-22', 'plastik cup adipeni', 4000, 2, 8000, NULL),
(1240, '2025-04-22', 'sedotan hitam', 11000, 2, 11000, NULL),
(1241, '2025-04-22', 'plastik bambu', 6500, 1, 6500, NULL),
(1242, '2025-04-22', 'tusuk sate', 6500, 2, 13000, NULL),
(1243, '2025-04-22', 'plastik tomat', 7500, 1, 7500, NULL),
(1244, '2025-04-22', 'plastik boyo 8x20', 2000, 1, 2000, NULL),
(1245, '2025-04-22', 'sedotan biasa', 4000, 1, 4000, NULL),
(1246, '2025-04-22', 'tutup datar', 4000, 1, 4000, NULL),
(1247, '2025-04-22', 'kertas minyak panda', 28000, 1, 28000, NULL),
(1248, '2025-04-22', 'plastik bambu', 6500, 2, 13000, NULL),
(1249, '2025-04-22', 'plastik boyo 13x30', 4000, 1, 4000, NULL),
(1250, '2025-04-22', 'plastik boyo 10x25', 3000, 1, 3000, NULL),
(1251, '2025-04-22', 'plastik tomat', 7500, 1, 7500, NULL),
(1252, '2025-04-23', 'plastik boyo 10x25', 3000, 1, 3000, NULL),
(1253, '2025-04-23', 'plastik bambu', 6500, 1, 6500, NULL),
(1254, '2025-04-23', 'cup ager biasa', 7000, 1, 7000, NULL),
(1255, '2025-04-23', 'tusuk sate', 6500, 1, 6500, NULL),
(1256, '2025-04-23', 'sendok makan', 12000, 2, 24000, NULL),
(1257, '2025-04-23', 'sedotan biasa', 4000, 1, 4000, NULL),
(1258, '2025-04-23', 'tusuk sate', 6500, 3, 19500, NULL),
(1259, '2025-04-23', 'tutup datar', 4000, 1, 4000, NULL),
(1260, '2025-04-24', 'cup 22/8', 15000, 1, 15000, NULL),
(1261, '2025-04-24', 'cup 22/7', 14000, 1, 14000, NULL),
(1262, '2025-04-24', 'plastik boyo 10x25', 3000, 1, 3000, NULL),
(1263, '2025-04-24', 'plastik boyo 8x20', 2000, 1, 2000, NULL),
(1264, '2025-04-24', 'cup ager biasa', 7000, 1, 7000, NULL),
(1265, '2025-04-24', 'plastik tomat', 7500, 2, 15000, NULL),
(1266, '2025-04-24', 'plastik tomat', 7500, 1, 7500, NULL),
(1267, '2025-04-24', 'plastik boyo 10x25', 3000, 1, 3000, NULL),
(1268, '2025-04-24', 'plastik tomat', 7500, 1, 7500, NULL),
(1269, '2025-04-24', 'plastik boyo 13x30', 4000, 1, 4000, NULL),
(1270, '2025-04-24', 'kertas nasi kfc', 9000, 1, 9000, NULL),
(1271, '2025-04-25', 'plastik tomat', 7500, 1, 7500, NULL),
(1272, '2025-04-25', 'plastik boyo 13x30', 4000, 1, 4000, NULL),
(1273, '2025-04-25', 'plastik tomat', 7500, 1, 7500, NULL),
(1274, '2025-04-25', 'cup 22/8', 15000, 1, 15000, NULL),
(1275, '2025-04-25', 'kertas minyak panda', 28000, 1, 28000, NULL),
(1276, '2025-04-25', 'plastik pasukan besar', 3000, 4, 12000, NULL),
(1277, '2025-04-25', 'sedotan hitam', 11000, 1, 11000, NULL),
(1278, '2025-04-26', 'sendok ager bening', 5500, 1, 5500, NULL),
(1279, '2025-04-26', 'plastik boyo 13x30', 4000, 1, 4000, NULL),
(1280, '2025-04-26', 'plastik bambu', 6500, 1, 6500, NULL),
(1281, '2025-04-26', 'mika 6gs', 7500, 1, 7500, NULL),
(1282, '2025-04-26', 'mika 7c', 6500, 1, 6500, NULL),
(1283, '2025-04-26', 'plastik boyo 13x30', 4000, 1, 4000, NULL),
(1284, '2025-04-26', 'plastik boyo 8x20', 2000, 1, 2000, NULL),
(1285, '2025-04-26', 'cup ager biasa', 7000, 2, 14000, NULL),
(1286, '2025-04-27', 'sendok makan', 12000, 1, 12000, NULL),
(1287, '2025-04-27', 'plastik boyo 10x25', 3000, 1, 3000, NULL),
(1288, '2025-04-27', 'plastik boyo 8x20', 2000, 1, 2000, NULL),
(1289, '2025-04-27', 'kertas nasi kfc', 9000, 1, 9000, NULL),
(1290, '2025-04-27', 'plastik cup adipeni', 4000, 1, 4000, NULL),
(1291, '2025-04-27', 'cup ager biasa', 7000, 1, 7000, NULL),
(1292, '2025-04-27', 'sendok makan', 12000, 1, 12000, NULL),
(1293, '2025-04-27', 'plastik tomat', 7500, 1, 7500, NULL),
(1294, '2025-04-27', 'karet', 7500, 1, 7500, NULL),
(1295, '2025-04-27', 'plastik pasukan besar', 3000, 4, 12000, NULL),
(1296, '2025-04-27', 'kertas minyak panda', 28000, 1, 28000, NULL),
(1297, '2025-04-27', 'sendok makan', 12000, 1, 12000, NULL),
(1298, '2025-04-27', 'plastik boyo 13x30', 4000, 1, 4000, NULL),
(1299, '2025-04-27', 'plastik boyo 10x25', 3000, 1, 3000, NULL),
(1300, '2025-04-27', 'plastik boyo 8x20', 2000, 1, 2000, NULL),
(1301, '2025-04-27', 'plastik bambu', 6500, 1, 6500, NULL),
(1302, '2025-04-28', 'plastik tomat', 7500, 1, 7500, NULL),
(1303, '2025-04-28', 'plastik bambu', 6500, 1, 6500, NULL),
(1304, '2025-04-28', 'plastik bambu', 6500, 1, 6500, NULL),
(1305, '2025-04-28', 'kertas nasi kfc', 9000, 2, 18000, NULL),
(1306, '2025-04-28', 'plastik boyo 8x20', 2000, 1, 2000, NULL),
(1307, '2025-04-28', 'cup 22/8', 15000, 1, 15000, NULL),
(1308, '2025-04-28', 'sedotan pink', 8000, 1, 8000, NULL),
(1309, '2025-04-28', 'sendok makan', 12000, 1, 12000, NULL),
(1310, '2025-04-28', 'cup 22/8', 15000, 1, 15000, NULL),
(1311, '2025-04-29', 'cup 22/8', 15000, 1, 15000, NULL),
(1312, '2025-04-29', 'plastik bambu', 6500, 1, 6500, NULL),
(1313, '2025-04-29', 'plastik cup adipeni', 4000, 1, 4000, NULL),
(1314, '2025-04-29', 'tusuk sate', 6500, 1, 6500, NULL),
(1315, '2025-04-29', 'cup 22/7', 14000, 1, 14000, NULL),
(1316, '2025-04-29', 'sendok makan', 12000, 1, 12000, NULL),
(1317, '2025-04-29', 'plastik bambu', 6500, 1, 6500, NULL),
(1318, '2025-04-29', 'sedotan pink', 8000, 1, 8000, NULL),
(1319, '2025-04-30', 'kertas minyak panda', 28000, 1, 28000, NULL),
(1320, '2025-04-30', 'plastik bambu', 6500, 1, 6500, NULL),
(1321, '2025-04-30', 'plastik cup adipeni', 4000, 1, 4000, NULL),
(1322, '2025-04-30', 'karet', 7500, 1, 7500, NULL),
(1323, '2025-04-30', 'plastik boyo 10x25', 3000, 2, 6000, NULL),
(1324, '2025-04-30', 'plastik boyo 13x30', 4000, 1, 4000, NULL),
(1325, '2025-04-30', 'plastik tomat', 7500, 1, 7500, NULL),
(1326, '2025-04-30', 'cup ager biasa', 7000, 1, 7000, NULL),
(1327, '2025-04-30', 'sedotan biasa', 4000, 1, 4000, NULL),
(1328, '2025-04-30', 'plastik bambu', 6500, 1, 6500, NULL),
(1329, '2025-04-30', 'tusuk sate', 6500, 1, 6500, NULL),
(1330, '2025-04-30', 'plastik boyo 13x30', 4000, 1, 4000, NULL),
(1331, '2025-04-30', 'sendok makan', 12000, 1, 12000, NULL),
(1332, '2025-04-30', 'plastik tomat', 7500, 1, 7500, NULL),
(1333, '2025-08-19', 'Plastik Bambu', 6500, 2, 13000, NULL),
(1334, '2025-08-19', 'Kertas Nasi KFC', 9000, 1, 9000, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `produk_toko`
--

CREATE TABLE `produk_toko` (
  `id` int(11) NOT NULL,
  `nama_barang` varchar(100) DEFAULT NULL,
  `harga` int(11) DEFAULT NULL,
  `stok` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `produk_toko`
--

INSERT INTO `produk_toko` (`id`, `nama_barang`, `harga`, `stok`) VALUES
(2, 'Plastik Tomat', 7500, 479),
(3, 'Plastik Bambu', 6500, 464),
(5, 'Plastik Boyo 1/2 ons', 1500, 500),
(6, 'Sendok Bebek Bening ', 8500, 499),
(7, 'Tusuk Sate', 6500, 495),
(8, 'Tutup Cup Datar', 4000, 492),
(9, 'Kertas Minyak Panda', 28000, 495),
(10, 'Sedotan Pink', 8000, 498),
(11, 'Kertas Nasi KFC', 9000, 494),
(12, 'Cup Ager Biasa', 7000, 470),
(13, 'Cup 22/7', 14000, 490),
(14, 'Cup 22/8', 15000, 472),
(15, 'Karet', 7500, 493),
(16, 'Plastik Boyo 13x30', 4000, 478),
(17, 'Plastik Boyo 10x25', 3000, 481),
(18, 'Plastik Boyo 8x20', 2000, 495),
(19, 'Plastik Cup Adipeni', 4000, 491),
(20, 'Cup 18/8', 15000, 499),
(21, 'Plastik Lorek', 9000, 497),
(22, 'Plastik Boyo 18x27', 5000, 496),
(23, 'Sedotan Hitam', 11000, 494),
(24, 'Sendok Makan', 12000, 498),
(25, 'tepung terigu', 12000, 30);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `pengguna`
--
ALTER TABLE `pengguna`
  ADD PRIMARY KEY (`id_pengguna`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `produk_terjual`
--
ALTER TABLE `produk_terjual`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `produk_toko`
--
ALTER TABLE `produk_toko`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `pengguna`
--
ALTER TABLE `pengguna`
  MODIFY `id_pengguna` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `produk_terjual`
--
ALTER TABLE `produk_terjual`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1335;

--
-- AUTO_INCREMENT for table `produk_toko`
--
ALTER TABLE `produk_toko`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
