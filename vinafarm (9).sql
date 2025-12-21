-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Dec 21, 2025 at 05:20 PM
-- Server version: 9.1.0
-- PHP Version: 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `vinafarm`
--

-- --------------------------------------------------------

--
-- Table structure for table `kho_nongsan`
--

DROP TABLE IF EXISTS `kho_nongsan`;
CREATE TABLE IF NOT EXISTS `kho_nongsan` (
  `IDNongtrai` int NOT NULL,
  `IDNongsan` int NOT NULL,
  `Loai` varchar(30) COLLATE utf8mb4_general_ci NOT NULL,
  `SoLuongTon` decimal(10,2) NOT NULL DEFAULT '0.00',
  `mota_vitri` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `ngaycapnhat` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`IDNongtrai`,`IDNongsan`,`Loai`),
  KEY `FK_KN_Nongsan` (`IDNongsan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kho_nongsan`
--

INSERT INTO `kho_nongsan` (`IDNongtrai`, `IDNongsan`, `Loai`, `SoLuongTon`, `mota_vitri`, `ngaycapnhat`) VALUES
(5, 1, '12', 0.00, 'Kho 1', '2025-12-21 09:24:33'),
(5, 1, '123', 123.00, 'Kho 3', '2025-12-21 17:05:27'),
(5, 1, 'Loại 1', 13344.00, 'Kho 2', '2025-12-21 17:06:29'),
(5, 1, 'Loại 2', 4445.00, '1', '2025-12-21 17:02:40'),
(5, 2, '111', 111111.00, 'Kho thu hoạch', '2025-12-21 17:20:22');

-- --------------------------------------------------------

--
-- Table structure for table `kho_vattu`
--

DROP TABLE IF EXISTS `kho_vattu`;
CREATE TABLE IF NOT EXISTS `kho_vattu` (
  `IDNongtrai` int NOT NULL,
  `IDVattu` int NOT NULL,
  `SoLuongTon` decimal(10,2) NOT NULL DEFAULT '0.00',
  `mota_vitri` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `ngaycapnhat` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`IDNongtrai`,`IDVattu`),
  KEY `FK_KV_Vattu` (`IDVattu`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kho_vattu`
--

INSERT INTO `kho_vattu` (`IDNongtrai`, `IDVattu`, `SoLuongTon`, `mota_vitri`, `ngaycapnhat`) VALUES
(5, 2, 100.00, 'Khu 1', '2025-12-21 16:54:59'),
(5, 3, 100.00, '13', '2025-12-21 16:54:59');

-- --------------------------------------------------------

--
-- Table structure for table `khudat`
--

DROP TABLE IF EXISTS `khudat`;
CREATE TABLE IF NOT EXISTS `khudat` (
  `IDKhudat` int NOT NULL AUTO_INCREMENT,
  `tenkhudat` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `dientich` decimal(10,2) DEFAULT NULL,
  `loaikhudat` enum('Ngoài trời','Nhà kính','Nhà lưới','Thủy canh','Khác') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'Ngoài trời',
  `trangthai` enum('Sẵn sàng','Đang canh tác','Đang xử lý đất','Bảo trì') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'Sẵn sàng',
  `vitri` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `dacdiemdat` text COLLATE utf8mb4_general_ci,
  `IDNongtrai` int NOT NULL,
  PRIMARY KEY (`IDKhudat`),
  KEY `FK_KhuDat_NongTrai` (`IDNongtrai`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `khudat`
--

INSERT INTO `khudat` (`IDKhudat`, `tenkhudat`, `dientich`, `loaikhudat`, `trangthai`, `vitri`, `dacdiemdat`, `IDNongtrai`) VALUES
(2, 'Khu B1 - Cánh đồng', 22.00, 'Nhà kính', 'Sẵn sàng', 'Khu trung tâm, gần cổng chính', 'Giá thể xơ dừa đã qua xử lý', 5);

-- --------------------------------------------------------

--
-- Table structure for table `muavu`
--

DROP TABLE IF EXISTS `muavu`;
CREATE TABLE IF NOT EXISTS `muavu` (
  `IDMuavu` int NOT NULL AUTO_INCREMENT,
  `tenmuavu` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `ngaybatdau` date DEFAULT NULL,
  `ngaydukien_thuhoach` date DEFAULT NULL,
  `trangthai` enum('Đang trồng','Đã thu hoạch','Đã hủy') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'Đang trồng',
  `sanluong_dukien` decimal(10,2) DEFAULT '0.00',
  `sanluong_thucte` decimal(10,2) DEFAULT '0.00',
  `IDKhudat` int NOT NULL,
  `IDNongsan` int NOT NULL,
  PRIMARY KEY (`IDMuavu`),
  KEY `FK_MuaVu_KhuDat` (`IDKhudat`),
  KEY `FK_MuaVu_NongSan` (`IDNongsan`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `muavu`
--

INSERT INTO `muavu` (`IDMuavu`, `tenmuavu`, `ngaybatdau`, `ngaydukien_thuhoach`, `trangthai`, `sanluong_dukien`, `sanluong_thucte`, `IDKhudat`, `IDNongsan`) VALUES
(4, 'Vụ Cà chua T12/2025', '2026-01-01', '2026-01-07', 'Đã thu hoạch', 111.00, 111111.00, 2, 2);

-- --------------------------------------------------------

--
-- Table structure for table `nguoidung`
--

DROP TABLE IF EXISTS `nguoidung`;
CREATE TABLE IF NOT EXISTS `nguoidung` (
  `IDNguoidung` int NOT NULL AUTO_INCREMENT,
  `Tendangnhap` varchar(30) COLLATE utf8mb4_general_ci NOT NULL,
  `Matkhau` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `hoten` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `sodienthoai` varchar(15) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `email` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `Vaitro` enum('user','admin') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'user',
  `trangthai` enum('Hoạt động','Bị khóa') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'Hoạt động',
  PRIMARY KEY (`IDNguoidung`),
  UNIQUE KEY `Tendangnhap` (`Tendangnhap`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `nguoidung`
--

INSERT INTO `nguoidung` (`IDNguoidung`, `Tendangnhap`, `Matkhau`, `hoten`, `sodienthoai`, `email`, `Vaitro`, `trangthai`) VALUES
(1, 'chu', '$2y$10$5Z9gkm1YGqY1ATguowuWPOqv4VdqZbuSX0ARepgvLsqK1.QHCjY5q', 'Nguyễn Văn Thưởng', '123', 'admin@gmail.com', 'user', 'Hoạt động'),
(2, 'nv1', '$2y$10$Z7Apy6fQY1nr7eotTihRxubAxKy98bZA.hqFC4wBAATD9UCuLd.oG', 'nhanvien1', NULL, NULL, 'user', 'Hoạt động'),
(3, 'kho', '$2y$10$.KWMcbH1PqEUiSwlnPn3ouM3cIvHXUIu4EU.hDwS5CBufyOrJRYdK', 'kho', NULL, NULL, 'user', 'Hoạt động'),
(4, 'kythuat', '$2y$10$k6xbgYG7nBHxUgWjlJFCZO3a4tFAhUbaHMYxAzPjVwy.I4pXm1XgW', 'Kỹ thuật', '12333333333333', NULL, 'user', 'Bị khóa');

-- --------------------------------------------------------

--
-- Table structure for table `nguoidung_nongtrai`
--

DROP TABLE IF EXISTS `nguoidung_nongtrai`;
CREATE TABLE IF NOT EXISTS `nguoidung_nongtrai` (
  `IDNguoidung` int NOT NULL,
  `IDNongtrai` int NOT NULL,
  `Vaitro` enum('chủ','kỹ thuật','kho') COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`IDNguoidung`,`IDNongtrai`),
  KEY `FK_NN_Nongtrai` (`IDNongtrai`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `nguoidung_nongtrai`
--

INSERT INTO `nguoidung_nongtrai` (`IDNguoidung`, `IDNongtrai`, `Vaitro`) VALUES
(1, 5, 'chủ'),
(3, 5, 'kho'),
(4, 5, 'kỹ thuật');

-- --------------------------------------------------------

--
-- Table structure for table `nongsan`
--

DROP TABLE IF EXISTS `nongsan`;
CREATE TABLE IF NOT EXISTS `nongsan` (
  `IDNongsan` int NOT NULL AUTO_INCREMENT,
  `tennongsan` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `donvitinh` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `mota` text COLLATE utf8mb4_general_ci,
  `anhdaidien_url` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `trangthai` enum('Hoạt động','Ngưng hoạt động') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'Hoạt động',
  PRIMARY KEY (`IDNongsan`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `nongsan`
--

INSERT INTO `nongsan` (`IDNongsan`, `tennongsan`, `donvitinh`, `mota`, `anhdaidien_url`, `trangthai`) VALUES
(1, 'LÚa', 'Bao', '123', '/assets/uploads/1766336912_629-removebg-preview.png', 'Ngưng hoạt động'),
(2, 'Cà chua', 'kg', '123', '/assets/uploads/1766337599_Bright_red_tomato_and_cross_section02.jpg', 'Hoạt động');

-- --------------------------------------------------------

--
-- Table structure for table `nongtrai`
--

DROP TABLE IF EXISTS `nongtrai`;
CREATE TABLE IF NOT EXISTS `nongtrai` (
  `IDNongtrai` int NOT NULL AUTO_INCREMENT,
  `tennongtrai` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `diachi` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `mota` text COLLATE utf8mb4_general_ci,
  `anhdaidien_url` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `trangthai` enum('Hoạt động','Ngưng hoạt động','Bảo trì') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'Hoạt động',
  PRIMARY KEY (`IDNongtrai`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `nongtrai`
--

INSERT INTO `nongtrai` (`IDNongtrai`, `tennongtrai`, `diachi`, `mota`, `anhdaidien_url`, `trangthai`) VALUES
(5, 'Nông trại VinaFarm', 'Xã Hàm Thuận, Lâm Đồng', 'Đây là nông trại VinaFarm\r\n', '/assets/uploads/1766303735_plant-field-farm-lawn-meadow-tea-1285572-pxhere.com.jpg', 'Hoạt động');

-- --------------------------------------------------------

--
-- Table structure for table `phancong`
--

DROP TABLE IF EXISTS `phancong`;
CREATE TABLE IF NOT EXISTS `phancong` (
  `IDPhanCong` int NOT NULL AUTO_INCREMENT,
  `IDNguoidung` int NOT NULL,
  `IDKhudat` int DEFAULT NULL,
  `IDMuavu` int DEFAULT NULL,
  `NhiemVu` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `NgayPhanCong` date DEFAULT (curdate()),
  `TrangThai` enum('Chưa thực hiện','Đang thực hiện','Đã hoàn thành') COLLATE utf8mb4_general_ci DEFAULT 'Chưa thực hiện',
  PRIMARY KEY (`IDPhanCong`),
  KEY `FK_PC_NguoiDung` (`IDNguoidung`),
  KEY `FK_PC_KhuDat` (`IDKhudat`),
  KEY `FK_PC_MuaVu` (`IDMuavu`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `phieunhapnongsan`
--

DROP TABLE IF EXISTS `phieunhapnongsan`;
CREATE TABLE IF NOT EXISTS `phieunhapnongsan` (
  `IDPhieunhapns` int NOT NULL AUTO_INCREMENT,
  `ngaynhap` date NOT NULL,
  `IDNguoidung` int NOT NULL,
  `IDNongtrai` int NOT NULL,
  `IDNongsan` int NOT NULL,
  `loai` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `soluong` decimal(10,2) NOT NULL DEFAULT '0.00',
  `ghichu` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  PRIMARY KEY (`IDPhieunhapns`),
  KEY `FK_PNNS_NongTrai` (`IDNongtrai`),
  KEY `FK_PNNS_NongSan` (`IDNongsan`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `phieunhapnongsan`
--

INSERT INTO `phieunhapnongsan` (`IDPhieunhapns`, `ngaynhap`, `IDNguoidung`, `IDNongtrai`, `IDNongsan`, `loai`, `soluong`, `ghichu`) VALUES
(1, '2025-12-21', 1, 5, 1, '123', 123.00, 'Nhập kho thủ công. Vị trí: Kho 3');

-- --------------------------------------------------------

--
-- Table structure for table `phieunhapvattu`
--

DROP TABLE IF EXISTS `phieunhapvattu`;
CREATE TABLE IF NOT EXISTS `phieunhapvattu` (
  `IDPhieunhapvt` int NOT NULL AUTO_INCREMENT,
  `ngaynhap` date NOT NULL,
  `IDNguoidung` int NOT NULL,
  `IDNongtrai` int NOT NULL,
  `IDVattu` int NOT NULL,
  `soluong` decimal(10,2) NOT NULL DEFAULT '0.00',
  `dongia` decimal(10,2) DEFAULT '0.00',
  `ghichu` text COLLATE utf8mb4_general_ci,
  `tongtien` decimal(15,2) DEFAULT '0.00',
  `dathanhtoan` decimal(15,2) DEFAULT '0.00',
  `trangthaithanhtoan` enum('Chưa thanh toán','Một phần','Đã thanh toán') COLLATE utf8mb4_general_ci DEFAULT 'Đã thanh toán',
  PRIMARY KEY (`IDPhieunhapvt`),
  KEY `FK_PNVT_NguoiDung` (`IDNguoidung`),
  KEY `FK_PNVT_NongTrai` (`IDNongtrai`),
  KEY `FK_PNVT_Vattu` (`IDVattu`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `phieunhapvattu`
--

INSERT INTO `phieunhapvattu` (`IDPhieunhapvt`, `ngaynhap`, `IDNguoidung`, `IDNongtrai`, `IDVattu`, `soluong`, `dongia`, `ghichu`, `tongtien`, `dathanhtoan`, `trangthaithanhtoan`) VALUES
(5, '2025-12-21', 1, 5, 2, 111.00, 11.00, 'Nhập từ Đại lý thuốc sinh học. 12', 1221.00, 1221.00, 'Đã thanh toán'),
(6, '2025-12-21', 1, 5, 3, 123.00, 123.00, 'Nhập từ MTP-Entertainment. 123', 15129.00, 15129.00, 'Đã thanh toán');

-- --------------------------------------------------------

--
-- Table structure for table `phieuthuhoach`
--

DROP TABLE IF EXISTS `phieuthuhoach`;
CREATE TABLE IF NOT EXISTS `phieuthuhoach` (
  `IDPhieuthuhoach` int NOT NULL AUTO_INCREMENT,
  `ngaythuhoach` date NOT NULL,
  `IDnguoidung` int NOT NULL,
  `IDMuavu` int NOT NULL,
  `IDNongsan` int NOT NULL,
  `soluong` decimal(10,2) NOT NULL DEFAULT '0.00',
  `loai` varchar(30) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `ghichu` text COLLATE utf8mb4_general_ci,
  PRIMARY KEY (`IDPhieuthuhoach`),
  KEY `FK_PTH_NguoiDung` (`IDnguoidung`),
  KEY `FK_PTH_MuaVu` (`IDMuavu`),
  KEY `FK_PTH_NongSan` (`IDNongsan`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `phieuthuhoach`
--

INSERT INTO `phieuthuhoach` (`IDPhieuthuhoach`, `ngaythuhoach`, `IDnguoidung`, `IDMuavu`, `IDNongsan`, `soluong`, `loai`, `ghichu`) VALUES
(3, '2025-12-21', 1, 4, 2, 111111.00, '111', '12222222');

-- --------------------------------------------------------

--
-- Table structure for table `phieuxuatnongsan`
--

DROP TABLE IF EXISTS `phieuxuatnongsan`;
CREATE TABLE IF NOT EXISTS `phieuxuatnongsan` (
  `IDPhieuxuatns` int NOT NULL AUTO_INCREMENT,
  `ngayxuat` date NOT NULL,
  `IDNguoidung` int NOT NULL,
  `IDNongtrai` int NOT NULL,
  `IDNongsan` int NOT NULL,
  `loai` varchar(30) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `soluong` decimal(10,2) NOT NULL DEFAULT '0.00',
  `dongia` decimal(10,2) DEFAULT '0.00',
  `ghichu` text COLLATE utf8mb4_general_ci,
  `tongtien` decimal(15,2) DEFAULT '0.00',
  `dathanhtoan` decimal(15,2) DEFAULT '0.00',
  `trangthaithanhtoan` enum('Chưa thanh toán','Một phần','Đã thanh toán') COLLATE utf8mb4_general_ci DEFAULT 'Đã thanh toán',
  PRIMARY KEY (`IDPhieuxuatns`),
  KEY `FK_PXNS_NguoiDung` (`IDNguoidung`),
  KEY `FK_PXNS_NongTrai` (`IDNongtrai`),
  KEY `FK_PXNS_NongSan` (`IDNongsan`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `phieuxuatnongsan`
--

INSERT INTO `phieuxuatnongsan` (`IDPhieuxuatns`, `ngayxuat`, `IDNguoidung`, `IDNongtrai`, `IDNongsan`, `loai`, `soluong`, `dongia`, `ghichu`, `tongtien`, `dathanhtoan`, `trangthaithanhtoan`) VALUES
(11, '2025-12-21', 1, 5, 1, 'Loại 1', 123.00, 12333.00, 'Xuất bán cho Nguyễn Hoàng Lợi. 11', 1516959.00, 1516959.00, 'Đã thanh toán');

-- --------------------------------------------------------

--
-- Table structure for table `phieuxuatvattu`
--

DROP TABLE IF EXISTS `phieuxuatvattu`;
CREATE TABLE IF NOT EXISTS `phieuxuatvattu` (
  `IDPhieuxuatvt` int NOT NULL AUTO_INCREMENT,
  `ngayxuat` date NOT NULL,
  `IDNguoidung` int NOT NULL,
  `IDMuavu` int NOT NULL,
  `IDVattu` int NOT NULL,
  `soluong` decimal(10,2) NOT NULL DEFAULT '0.00',
  `ghichu` text COLLATE utf8mb4_general_ci,
  PRIMARY KEY (`IDPhieuxuatvt`),
  KEY `FK_PXVT_NguoiDung` (`IDNguoidung`),
  KEY `FK_PXVT_MuaVu` (`IDMuavu`),
  KEY `FK_PXVT_Vattu` (`IDVattu`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `taichinh`
--

DROP TABLE IF EXISTS `taichinh`;
CREATE TABLE IF NOT EXISTS `taichinh` (
  `IDPhieu` int NOT NULL AUTO_INCREMENT,
  `ngaylap` date NOT NULL,
  `loaiphieu` enum('Thu','Chi') COLLATE utf8mb4_general_ci NOT NULL,
  `phanloai` varchar(50) COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'Khác',
  `sotien` decimal(15,0) NOT NULL,
  `lydo` text COLLATE utf8mb4_general_ci NOT NULL,
  `nguoi_lien_quan` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `IDNongtrai` int NOT NULL,
  `IDNguoidung` int NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`IDPhieu`),
  KEY `FK_PTC_NongTrai` (`IDNongtrai`),
  KEY `FK_PTC_NguoiDung` (`IDNguoidung`)
) ;

--
-- Dumping data for table `taichinh`
--

INSERT INTO `taichinh` (`IDPhieu`, `ngaylap`, `loaiphieu`, `phanloai`, `sotien`, `lydo`, `nguoi_lien_quan`, `IDNongtrai`, `IDNguoidung`, `created_at`) VALUES
(2, '2025-12-21', 'Chi', 'Nhập vật tư', 2222, 'Chi tiền nhập vật tư.', '123', 5, 1, '2025-12-21 09:13:44'),
(14, '2025-12-21', 'Chi', 'Nhập vật tư', 1221, 'Chi tiền nhập vật tư từ Đại lý thuốc sinh học', 'Đại lý thuốc sinh học', 5, 1, '2025-12-21 16:48:09'),
(15, '2025-12-21', 'Chi', 'Nhập vật tư', 15129, 'Chi tiền nhập vật tư từ MTP-Entertainment', 'MTP-Entertainment', 5, 1, '2025-12-21 16:54:41'),
(16, '2025-12-21', 'Thu', 'Bán nông sản', 1516959, 'Thu tiền bán nông sản (Xuất bán cho Nguyễn Hoàng Lợi. 11)', 'Nguyễn Hoàng Lợi', 5, 1, '2025-12-21 17:06:29');

-- --------------------------------------------------------

--
-- Table structure for table `vattu`
--

DROP TABLE IF EXISTS `vattu`;
CREATE TABLE IF NOT EXISTS `vattu` (
  `IDVattu` int NOT NULL AUTO_INCREMENT,
  `ten_vattu` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `donvi_tinh` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `mota` text COLLATE utf8mb4_general_ci,
  `anhdaidien_url` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `trangthai` enum('Hoạt động','Ngưng hoạt động') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'Hoạt động',
  PRIMARY KEY (`IDVattu`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `vattu`
--

INSERT INTO `vattu` (`IDVattu`, `ten_vattu`, `donvi_tinh`, `mota`, `anhdaidien_url`, `trangthai`) VALUES
(2, 'Thuốc trừ sâu sinh học', 'chai', 'thuốc', '/assets/uploads/1766332809_thuoc-tru-sau-benh-sinh-hoc-01.jpg', 'Hoạt động'),
(3, 'Hạt giống Lúa ST-MTP (Bao)', 'bao 50kg', '123', '/assets/uploads/1766336064_logo1.png', 'Ngưng hoạt động');

--
-- Constraints for dumped tables
--

--
-- Constraints for table `kho_nongsan`
--
ALTER TABLE `kho_nongsan`
  ADD CONSTRAINT `FK_KN_Nongsan` FOREIGN KEY (`IDNongsan`) REFERENCES `nongsan` (`IDNongsan`) ON DELETE CASCADE,
  ADD CONSTRAINT `FK_KN_Nongtrai` FOREIGN KEY (`IDNongtrai`) REFERENCES `nongtrai` (`IDNongtrai`) ON DELETE CASCADE;

--
-- Constraints for table `kho_vattu`
--
ALTER TABLE `kho_vattu`
  ADD CONSTRAINT `FK_KV_Nongtrai` FOREIGN KEY (`IDNongtrai`) REFERENCES `nongtrai` (`IDNongtrai`) ON DELETE CASCADE,
  ADD CONSTRAINT `FK_KV_Vattu` FOREIGN KEY (`IDVattu`) REFERENCES `vattu` (`IDVattu`) ON DELETE CASCADE;

--
-- Constraints for table `khudat`
--
ALTER TABLE `khudat`
  ADD CONSTRAINT `FK_KhuDat_NongTrai` FOREIGN KEY (`IDNongtrai`) REFERENCES `nongtrai` (`IDNongtrai`) ON DELETE CASCADE;

--
-- Constraints for table `muavu`
--
ALTER TABLE `muavu`
  ADD CONSTRAINT `FK_MuaVu_KhuDat` FOREIGN KEY (`IDKhudat`) REFERENCES `khudat` (`IDKhudat`) ON DELETE CASCADE,
  ADD CONSTRAINT `FK_MuaVu_NongSan` FOREIGN KEY (`IDNongsan`) REFERENCES `nongsan` (`IDNongsan`);

--
-- Constraints for table `nguoidung_nongtrai`
--
ALTER TABLE `nguoidung_nongtrai`
  ADD CONSTRAINT `FK_NN_Nguoidung` FOREIGN KEY (`IDNguoidung`) REFERENCES `nguoidung` (`IDNguoidung`) ON DELETE CASCADE,
  ADD CONSTRAINT `FK_NN_Nongtrai` FOREIGN KEY (`IDNongtrai`) REFERENCES `nongtrai` (`IDNongtrai`) ON DELETE CASCADE;

--
-- Constraints for table `phancong`
--
ALTER TABLE `phancong`
  ADD CONSTRAINT `FK_PC_KhuDat` FOREIGN KEY (`IDKhudat`) REFERENCES `khudat` (`IDKhudat`) ON DELETE CASCADE,
  ADD CONSTRAINT `FK_PC_MuaVu` FOREIGN KEY (`IDMuavu`) REFERENCES `muavu` (`IDMuavu`) ON DELETE CASCADE,
  ADD CONSTRAINT `FK_PC_NguoiDung` FOREIGN KEY (`IDNguoidung`) REFERENCES `nguoidung` (`IDNguoidung`) ON DELETE CASCADE;

--
-- Constraints for table `phieunhapvattu`
--
ALTER TABLE `phieunhapvattu`
  ADD CONSTRAINT `FK_PNVT_NguoiDung` FOREIGN KEY (`IDNguoidung`) REFERENCES `nguoidung` (`IDNguoidung`),
  ADD CONSTRAINT `FK_PNVT_NongTrai` FOREIGN KEY (`IDNongtrai`) REFERENCES `nongtrai` (`IDNongtrai`) ON DELETE CASCADE,
  ADD CONSTRAINT `FK_PNVT_Vattu` FOREIGN KEY (`IDVattu`) REFERENCES `vattu` (`IDVattu`);

--
-- Constraints for table `phieuthuhoach`
--
ALTER TABLE `phieuthuhoach`
  ADD CONSTRAINT `FK_PTH_MuaVu` FOREIGN KEY (`IDMuavu`) REFERENCES `muavu` (`IDMuavu`),
  ADD CONSTRAINT `FK_PTH_NguoiDung` FOREIGN KEY (`IDnguoidung`) REFERENCES `nguoidung` (`IDNguoidung`),
  ADD CONSTRAINT `FK_PTH_NongSan` FOREIGN KEY (`IDNongsan`) REFERENCES `nongsan` (`IDNongsan`);

--
-- Constraints for table `phieuxuatnongsan`
--
ALTER TABLE `phieuxuatnongsan`
  ADD CONSTRAINT `FK_PXNS_NguoiDung` FOREIGN KEY (`IDNguoidung`) REFERENCES `nguoidung` (`IDNguoidung`),
  ADD CONSTRAINT `FK_PXNS_NongSan` FOREIGN KEY (`IDNongsan`) REFERENCES `nongsan` (`IDNongsan`),
  ADD CONSTRAINT `FK_PXNS_NongTrai` FOREIGN KEY (`IDNongtrai`) REFERENCES `nongtrai` (`IDNongtrai`) ON DELETE CASCADE;

--
-- Constraints for table `phieuxuatvattu`
--
ALTER TABLE `phieuxuatvattu`
  ADD CONSTRAINT `FK_PXVT_MuaVu` FOREIGN KEY (`IDMuavu`) REFERENCES `muavu` (`IDMuavu`),
  ADD CONSTRAINT `FK_PXVT_NguoiDung` FOREIGN KEY (`IDNguoidung`) REFERENCES `nguoidung` (`IDNguoidung`),
  ADD CONSTRAINT `FK_PXVT_Vattu` FOREIGN KEY (`IDVattu`) REFERENCES `vattu` (`IDVattu`);

--
-- Constraints for table `taichinh`
--
ALTER TABLE `taichinh`
  ADD CONSTRAINT `FK_PTC_NguoiDung` FOREIGN KEY (`IDNguoidung`) REFERENCES `nguoidung` (`IDNguoidung`),
  ADD CONSTRAINT `FK_PTC_NongTrai` FOREIGN KEY (`IDNongtrai`) REFERENCES `nongtrai` (`IDNongtrai`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
