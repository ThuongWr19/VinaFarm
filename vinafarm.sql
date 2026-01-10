-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Jan 08, 2026 at 02:49 PM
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
-- Table structure for table `dondathang`
--

DROP TABLE IF EXISTS `dondathang`;
CREATE TABLE IF NOT EXISTS `dondathang` (
  `IDDonHang` int NOT NULL AUTO_INCREMENT,
  `IDNongtrai` int NOT NULL,
  `IDNongsan` int NOT NULL,
  `Loai` varchar(30) NOT NULL,
  `NguoiMua` varchar(100) NOT NULL,
  `SoLuong` decimal(10,2) NOT NULL,
  `DonGia` decimal(10,2) NOT NULL,
  `DaCoc` decimal(15,2) DEFAULT '0.00',
  `NgayDat` date NOT NULL,
  `NgayGiaoDuKien` date DEFAULT NULL,
  `GhiChu` text,
  `TrangThai` enum('Chờ giao','Đã giao','Đã hủy') DEFAULT 'Chờ giao',
  PRIMARY KEY (`IDDonHang`),
  KEY `FK_DonHang_NongSan` (`IDNongsan`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `dondathang`
--

INSERT INTO `dondathang` (`IDDonHang`, `IDNongtrai`, `IDNongsan`, `Loai`, `NguoiMua`, `SoLuong`, `DonGia`, `DaCoc`, `NgayDat`, `NgayGiaoDuKien`, `GhiChu`, `TrangThai`) VALUES
(1, 1, 2, 'Lúa ST25', 'Cty Lương Thực Miền Nam', 100.00, 9500000.00, 200000000.00, '2026-01-03', '2026-01-23', NULL, 'Chờ giao'),
(2, 1, 1, 'Hàng xuất khẩu', 'Thương lái Trung Quốc', 10000.00, 25000.00, 50000000.00, '2025-12-29', '2026-01-06', NULL, 'Đã giao'),
(3, 2, 5, 'Dưa lưới VIP', 'Siêu thị BigC', 500.00, 45000.00, 0.00, '2026-01-07', '2026-01-09', NULL, 'Đã hủy');

-- --------------------------------------------------------

--
-- Table structure for table `kho_nongsan`
--

DROP TABLE IF EXISTS `kho_nongsan`;
CREATE TABLE IF NOT EXISTS `kho_nongsan` (
  `IDNongtrai` int NOT NULL,
  `IDNongsan` int NOT NULL,
  `Loai` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `SoLuongTon` decimal(10,2) NOT NULL DEFAULT '0.00',
  `mota_vitri` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `ngaycapnhat` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`IDNongtrai`,`IDNongsan`,`Loai`),
  KEY `FK_KN_Nongsan` (`IDNongsan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kho_nongsan`
--

INSERT INTO `kho_nongsan` (`IDNongtrai`, `IDNongsan`, `Loai`, `SoLuongTon`, `mota_vitri`, `ngaycapnhat`) VALUES
(1, 1, 'Xuất khẩu', 5000.00, 'Kho lạnh A', '2026-01-08 12:38:18'),
(1, 2, 'Lúa giống', 2000.00, 'Kho B', '2026-01-08 12:38:18'),
(2, 5, 'Loại 1', 500.00, 'Kệ mát', '2026-01-08 12:38:18');

-- --------------------------------------------------------

--
-- Table structure for table `kho_vattu`
--

DROP TABLE IF EXISTS `kho_vattu`;
CREATE TABLE IF NOT EXISTS `kho_vattu` (
  `IDNongtrai` int NOT NULL,
  `IDVattu` int NOT NULL,
  `SoLuongTon` decimal(10,2) NOT NULL DEFAULT '0.00',
  `mota_vitri` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `ngaycapnhat` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`IDNongtrai`,`IDVattu`),
  KEY `FK_KV_Vattu` (`IDVattu`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kho_vattu`
--

INSERT INTO `kho_vattu` (`IDNongtrai`, `IDVattu`, `SoLuongTon`, `mota_vitri`, `ngaycapnhat`) VALUES
(1, 1, 100.00, 'Kho VTNN', '2026-01-08 12:38:18'),
(1, 3, 500.00, 'Kho Điện', '2026-01-08 12:38:18'),
(1, 4, 1.00, 'Kho Rơm', '2026-01-08 13:23:04');

-- --------------------------------------------------------

--
-- Table structure for table `khudat`
--

DROP TABLE IF EXISTS `khudat`;
CREATE TABLE IF NOT EXISTS `khudat` (
  `IDKhudat` int NOT NULL AUTO_INCREMENT,
  `tenkhudat` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `dientich` decimal(10,2) DEFAULT NULL,
  `loaikhudat` enum('Ngoài trời','Nhà kính','Nhà lưới','Thủy canh','Khác') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'Ngoài trời',
  `trangthai` enum('Sẵn sàng','Đang canh tác','Đang xử lý đất','Bảo trì') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'Sẵn sàng',
  `vitri` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `dacdiemdat` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `IDNongtrai` int NOT NULL,
  PRIMARY KEY (`IDKhudat`),
  KEY `FK_KhuDat_NongTrai` (`IDNongtrai`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `khudat`
--

INSERT INTO `khudat` (`IDKhudat`, `tenkhudat`, `dientich`, `loaikhudat`, `trangthai`, `vitri`, `dacdiemdat`, `IDNongtrai`) VALUES
(1, 'Lô A1 - Cánh đồng mẫu', 50000.00, 'Ngoài trời', 'Đang canh tác', 'Khu Bắc Bình Thuận', 'Đất phù sa', 1),
(2, 'Lô A2 - Vườn Thanh Long', 20000.00, 'Ngoài trời', 'Sẵn sàng', 'Khu Nam Bình Thuận', 'Đất pha cát', 1),
(3, 'Nhà kính công nghệ cao', 2000.00, 'Nhà kính', 'Đang canh tác', 'Khu Củ Chi', 'Hệ thống tưới nhỏ giọt', 2),
(4, 'Khu xử lý giá thể', 1000.00, 'Nhà lưới', 'Đang xử lý đất', 'Khu Củ Chi', 'Đang ủ phân', 2),
(5, 'Vườn Vải Cổ Thụ', 30000.00, 'Khác', 'Bảo trì', 'Khu Thủ Đức', 'Đang cải tạo đường đi', 3),
(6, 'Vườn Nhãn Lâu Năm', 15000.00, 'Khác', '', 'Khu Thủ Đức', 'Đất thịt nhẹ', 3),
(7, 'Khu B1 - Cánh đồng', 2000.00, 'Nhà lưới', 'Bảo trì', 'Khu trung tâm, gần cổng chính', 'Đất thịt, độ mùn cao', 1);

-- --------------------------------------------------------

--
-- Table structure for table `muavu`
--

DROP TABLE IF EXISTS `muavu`;
CREATE TABLE IF NOT EXISTS `muavu` (
  `IDMuavu` int NOT NULL AUTO_INCREMENT,
  `tenmuavu` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `ngaybatdau` date DEFAULT NULL,
  `ngaydukien_thuhoach` date DEFAULT NULL,
  `trangthai` enum('Đang trồng','Đã thu hoạch','Đã hủy') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'Đang trồng',
  `sanluong_dukien` decimal(10,2) DEFAULT '0.00',
  `sanluong_thucte` decimal(10,2) DEFAULT '0.00',
  `IDKhudat` int NOT NULL,
  `IDNongsan` int NOT NULL,
  PRIMARY KEY (`IDMuavu`),
  KEY `FK_MuaVu_KhuDat` (`IDKhudat`),
  KEY `FK_MuaVu_NongSan` (`IDNongsan`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `muavu`
--

INSERT INTO `muavu` (`IDMuavu`, `tenmuavu`, `ngaybatdau`, `ngaydukien_thuhoach`, `trangthai`, `sanluong_dukien`, `sanluong_thucte`, `IDKhudat`, `IDNongsan`) VALUES
(1, 'Lúa Đông Xuân 2025', '2025-10-10', '2026-01-18', 'Đang trồng', 350.00, 0.00, 1, 2),
(2, 'Thanh Long Chạy Đèn T11', '2025-11-09', '2026-01-03', 'Đã thu hoạch', 50.00, 52.50, 2, 1),
(3, 'Dưa Lưới Tết', '2025-11-24', '2026-01-28', 'Đang trồng', 5.00, 0.00, 3, 5),
(4, 'Vải Thiều Mất Mùa', '2025-06-22', '2025-09-30', 'Đã hủy', 100.00, 0.00, 5, 3),
(5, 'Nhãn Lồng Vụ Nghịch', '2025-09-10', '2025-12-09', 'Đã thu hoạch', 20.00, 18.50, 6, 4);

-- --------------------------------------------------------

--
-- Table structure for table `nguoidung`
--

DROP TABLE IF EXISTS `nguoidung`;
CREATE TABLE IF NOT EXISTS `nguoidung` (
  `IDNguoidung` int NOT NULL AUTO_INCREMENT,
  `Tendangnhap` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `Matkhau` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `hoten` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `sodienthoai` varchar(15) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `email` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `Vaitro` enum('user','admin') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'user',
  `trangthai` enum('Hoạt động','Bị khóa') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'Hoạt động',
  PRIMARY KEY (`IDNguoidung`),
  UNIQUE KEY `Tendangnhap` (`Tendangnhap`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `nguoidung`
--

INSERT INTO `nguoidung` (`IDNguoidung`, `Tendangnhap`, `Matkhau`, `hoten`, `sodienthoai`, `email`, `Vaitro`, `trangthai`) VALUES
(1, 'admin', '$2y$10$5Z9gkm1YGqY1ATguowuWPOqv4VdqZbuSX0ARepgvLsqK1.QHCjY5q', 'Super Admin', '0900000000', 'admin@vinafarm.vn', 'admin', 'Hoạt động'),
(2, 'thuong', '$2y$10$5Z9gkm1YGqY1ATguowuWPOqv4VdqZbuSX0ARepgvLsqK1.QHCjY5q', 'Nguyễn Văn Thưởng', '0912345678', 'thuong@gmail.com', 'user', 'Hoạt động'),
(3, 'loi', '$2y$10$5Z9gkm1YGqY1ATguowuWPOqv4VdqZbuSX0ARepgvLsqK1.QHCjY5q', 'Nguyễn Hoàng Lợi', '0988888888', 'loi@gmail.com', 'user', 'Hoạt động'),
(4, 'kythuat', '$2y$10$5Z9gkm1YGqY1ATguowuWPOqv4VdqZbuSX0ARepgvLsqK1.QHCjY5q', 'Nhân viên Kỹ Thuật', '0911223344', NULL, 'user', 'Hoạt động'),
(5, 'kho', '$2y$10$5Z9gkm1YGqY1ATguowuWPOqv4VdqZbuSX0ARepgvLsqK1.QHCjY5q', 'Nhân viên Kho', '0955667788', NULL, 'user', 'Hoạt động');

-- --------------------------------------------------------

--
-- Table structure for table `nguoidung_nongtrai`
--

DROP TABLE IF EXISTS `nguoidung_nongtrai`;
CREATE TABLE IF NOT EXISTS `nguoidung_nongtrai` (
  `IDNguoidung` int NOT NULL,
  `IDNongtrai` int NOT NULL,
  `Vaitro` enum('chủ','kỹ thuật','kho') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`IDNguoidung`,`IDNongtrai`),
  KEY `FK_NN_Nongtrai` (`IDNongtrai`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `nguoidung_nongtrai`
--

INSERT INTO `nguoidung_nongtrai` (`IDNguoidung`, `IDNongtrai`, `Vaitro`) VALUES
(2, 1, 'chủ'),
(2, 4, 'chủ'),
(2, 5, 'chủ'),
(3, 2, 'chủ'),
(3, 3, 'chủ'),
(4, 1, 'kỹ thuật'),
(4, 2, 'kỹ thuật'),
(5, 1, 'kho'),
(5, 3, 'kho');

-- --------------------------------------------------------

--
-- Table structure for table `nongsan`
--

DROP TABLE IF EXISTS `nongsan`;
CREATE TABLE IF NOT EXISTS `nongsan` (
  `IDNongsan` int NOT NULL AUTO_INCREMENT,
  `tennongsan` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `donvitinh` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `mota` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `anhdaidien_url` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `trangthai` enum('Hoạt động','Ngưng hoạt động') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'Hoạt động',
  PRIMARY KEY (`IDNongsan`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `nongsan`
--

INSERT INTO `nongsan` (`IDNongsan`, `tennongsan`, `donvitinh`, `mota`, `anhdaidien_url`, `trangthai`) VALUES
(1, 'Thanh Long Ruột Đỏ', 'Kg', 'Đặc sản Bình Thuận, đạt chuẩn xuất khẩu.', '/assets/uploads/1767880393_thanh-long-600x600.jpg', 'Hoạt động'),
(2, 'Lúa ST25 (Gạo Ông Cua)', 'Tấn', 'Gạo ngon nhất thế giới, hạt dài, thơm.', '/assets/uploads/1767880415_logo1.png', 'Hoạt động'),
(3, 'Vải Thiều Lục Ngạn', 'Kg', 'Quả to, hạt nhỏ, vỏ đỏ, cùi dày.', '/assets/uploads/1767880453_vai-thieu-tuoi-1.png', 'Hoạt động'),
(4, 'Nhãn Lồng', 'Kg', 'Cùi dày, ráo nước, ngọt đậm.', '/assets/uploads/1767880527_nhan-1690790468.jpg', 'Hoạt động'),
(5, 'Dưa Lưới Taki', 'Trái', 'Trồng nhà màng, vân lưới đẹp.', '/assets/uploads/1767880547_img-1341-637211684505191942.jpg', 'Hoạt động');

-- --------------------------------------------------------

--
-- Table structure for table `nongtrai`
--

DROP TABLE IF EXISTS `nongtrai`;
CREATE TABLE IF NOT EXISTS `nongtrai` (
  `IDNongtrai` int NOT NULL AUTO_INCREMENT,
  `tennongtrai` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `diachi` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `mota` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `anhdaidien_url` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `trangthai` enum('Hoạt động','Ngưng hoạt động','Bảo trì') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'Hoạt động',
  PRIMARY KEY (`IDNongtrai`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `nongtrai`
--

INSERT INTO `nongtrai` (`IDNongtrai`, `tennongtrai`, `diachi`, `mota`, `anhdaidien_url`, `trangthai`) VALUES
(1, 'Vinafarm Bình Thuận', 'Hàm Thuận Bắc, Bình Thuận', 'Chuyên canh Thanh Long và Lúa chất lượng cao.', '/assets/uploads/1767878377_1766860203_plant-field-farm-lawn-meadow-tea-1285572-pxhere.com.jpg', 'Hoạt động'),
(2, 'Nông trại A (Organic)', 'Củ Chi, TP. HCM', 'Trang trại rau sạch và dưa lưới công nghệ cao.', '/assets/uploads/farm-hcm.jpg', 'Hoạt động'),
(3, 'Nông trại B (Vườn Cây)', 'Thủ Đức, TP. HCM', 'Vườn cây ăn trái kết hợp du lịch sinh thái.', '/assets/uploads/farm-thuduc.jpg', 'Bảo trì'),
(4, 'Nông trại A', 'Xã Hàm Thuận, Lâm Đồng', 'Đây là nông trại A', '/assets/uploads/1767881135_cau_dat_farm-edited.jpg', 'Hoạt động'),
(5, 'Nông trại B', '180 Cao Lỗ, Q8, TP. HCM', 'Đây là nông trại B', '/assets/uploads/1767881159_509803935_1661574085232066_2605709976405526431_n.jpg', 'Hoạt động');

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
  `TrangThai` enum('Chưa thực hiện','Đang thực hiện','Đã hoàn thành') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT 'Chưa thực hiện',
  PRIMARY KEY (`IDPhanCong`),
  KEY `FK_PC_NguoiDung` (`IDNguoidung`),
  KEY `FK_PC_KhuDat` (`IDKhudat`),
  KEY `FK_PC_MuaVu` (`IDMuavu`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `phancong`
--

INSERT INTO `phancong` (`IDPhanCong`, `IDNguoidung`, `IDKhudat`, `IDMuavu`, `NhiemVu`, `NgayPhanCong`, `TrangThai`) VALUES
(1, 4, 1, 1, 'Kiểm tra mực nước ruộng lúa', '2026-01-08', 'Chưa thực hiện'),
(2, 4, 1, 1, 'Phun thuốc ngừa đạo ôn', '2026-01-06', 'Đang thực hiện'),
(3, 2, 2, 2, 'Giám sát thu hoạch Thanh Long', '2026-01-03', 'Đã hoàn thành'),
(4, 5, 4, NULL, 'Trộn giá thể mới', '2026-01-07', 'Đang thực hiện');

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
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `phieunhapnongsan`
--

INSERT INTO `phieunhapnongsan` (`IDPhieunhapns`, `ngaynhap`, `IDNguoidung`, `IDNongtrai`, `IDNongsan`, `loai`, `soluong`, `ghichu`) VALUES
(1, '2025-12-29', 5, 1, 1, 'Xuất khẩu', 5000.00, 'Nhập kho từ đợt thu hoạch T11 (Lô A2)'),
(2, '2025-12-29', 5, 1, 1, 'Hàng nội địa', 2000.00, 'Nhập kho hàng phân loại 2'),
(3, '2026-01-06', 5, 1, 2, 'Lúa giống', 1500.00, 'Nhập lúa giống xác nhận từ Viện Lúa'),
(4, '2026-01-03', 5, 2, 5, 'Loại 1', 300.00, 'Thu hoạch dưa lưới nhà màng 1'),
(5, '2026-01-03', 5, 2, 5, 'Loại 2', 50.00, 'Dưa lưới loại 2 (trái nhỏ)'),
(6, '2025-12-09', 5, 3, 4, 'Xô', 1200.00, 'Thu hoạch nhãn cuối vụ');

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
  `ghichu` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `tongtien` decimal(15,2) DEFAULT '0.00',
  `dathanhtoan` decimal(15,2) DEFAULT '0.00',
  `trangthaithanhtoan` enum('Chưa thanh toán','Một phần','Đã thanh toán') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT 'Đã thanh toán',
  PRIMARY KEY (`IDPhieunhapvt`),
  KEY `FK_PNVT_NguoiDung` (`IDNguoidung`),
  KEY `FK_PNVT_NongTrai` (`IDNongtrai`),
  KEY `FK_PNVT_Vattu` (`IDVattu`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `phieunhapvattu`
--

INSERT INTO `phieunhapvattu` (`IDPhieunhapvt`, `ngaynhap`, `IDNguoidung`, `IDNongtrai`, `IDVattu`, `soluong`, `dongia`, `ghichu`, `tongtien`, `dathanhtoan`, `trangthaithanhtoan`) VALUES
(1, '2025-10-10', 5, 1, 1, 200.00, 550000.00, 'Nhập 200 bao NPK đầu vụ lúa', 110000000.00, 110000000.00, 'Đã thanh toán'),
(2, '2025-11-09', 5, 1, 3, 500.00, 35000.00, 'Mua bóng đèn LED chong thanh long', 17500000.00, 10000000.00, 'Một phần'),
(3, '2025-11-24', 5, 2, 2, 20.00, 120000.00, 'Nhập chế phẩm sinh học trừ sâu', 2400000.00, 2400000.00, 'Đã thanh toán'),
(4, '2026-01-08', 2, 1, 4, 1.00, 2222.00, 'Nhập từ Chủ Vựa Rơm. Nhập vật tư ngày 08/01/2026', 2222.00, 2222.00, 'Đã thanh toán');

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
  `loai` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `ghichu` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  PRIMARY KEY (`IDPhieuthuhoach`),
  KEY `FK_PTH_NguoiDung` (`IDnguoidung`),
  KEY `FK_PTH_MuaVu` (`IDMuavu`),
  KEY `FK_PTH_NongSan` (`IDNongsan`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `phieuthuhoach`
--

INSERT INTO `phieuthuhoach` (`IDPhieuthuhoach`, `ngaythuhoach`, `IDnguoidung`, `IDMuavu`, `IDNongsan`, `soluong`, `loai`, `ghichu`) VALUES
(1, '2025-12-29', 2, 2, 1, 15000.00, 'Hàng xuất khẩu', 'Trái đẹp, tai xanh, size lớn'),
(2, '2025-12-29', 2, 2, 1, 5000.00, 'Hàng nội địa', 'Size trung bình'),
(3, '2026-01-03', 4, 2, 1, 2000.00, 'Hàng dạt', 'Trái nhỏ, nứt vỏ dùng làm nước ép'),
(4, '2026-01-06', 4, 3, 5, 50.00, 'Loại 1', 'Thu hoạch thử nghiệm độ ngọt'),
(5, '2025-12-09', 3, 5, 4, 1200.00, 'Xô', 'Thu hoạch nhãn cuối mùa');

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
  `loai` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `soluong` decimal(10,2) NOT NULL DEFAULT '0.00',
  `dongia` decimal(10,2) DEFAULT '0.00',
  `ghichu` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `tongtien` decimal(15,2) DEFAULT '0.00',
  `dathanhtoan` decimal(15,2) DEFAULT '0.00',
  `trangthaithanhtoan` enum('Chưa thanh toán','Một phần','Đã thanh toán') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT 'Đã thanh toán',
  PRIMARY KEY (`IDPhieuxuatns`),
  KEY `FK_PXNS_NguoiDung` (`IDNguoidung`),
  KEY `FK_PXNS_NongTrai` (`IDNongtrai`),
  KEY `FK_PXNS_NongSan` (`IDNongsan`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `phieuxuatnongsan`
--

INSERT INTO `phieuxuatnongsan` (`IDPhieuxuatns`, `ngayxuat`, `IDNguoidung`, `IDNongtrai`, `IDNongsan`, `loai`, `soluong`, `dongia`, `ghichu`, `tongtien`, `dathanhtoan`, `trangthaithanhtoan`) VALUES
(1, '2025-12-31', 2, 1, 1, 'Xuất khẩu', 10000.00, 25000.00, 'Xuất container đi Trung Quốc (Đã thanh toán)', 250000000.00, 250000000.00, 'Đã thanh toán'),
(2, '2026-01-05', 2, 1, 1, 'Hàng nội địa', 1000.00, 10000.00, 'Bán cho lái buôn chợ đầu mối', 10000000.00, 5000000.00, 'Một phần'),
(3, '2026-01-06', 3, 2, 5, 'Loại 1', 200.00, 45000.00, 'Giao siêu thị CoopMart (Công nợ 30 ngày)', 9000000.00, 0.00, 'Chưa thanh toán'),
(4, '2025-12-14', 3, 3, 4, 'Xô', 1200.00, 15000.00, 'Bán hết lô nhãn', 18000000.00, 18000000.00, 'Đã thanh toán');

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
  `ghichu` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  PRIMARY KEY (`IDPhieuxuatvt`),
  KEY `FK_PXVT_NguoiDung` (`IDNguoidung`),
  KEY `FK_PXVT_MuaVu` (`IDMuavu`),
  KEY `FK_PXVT_Vattu` (`IDVattu`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `phieuxuatvattu`
--

INSERT INTO `phieuxuatvattu` (`IDPhieuxuatvt`, `ngayxuat`, `IDNguoidung`, `IDMuavu`, `IDVattu`, `soluong`, `ghichu`) VALUES
(1, '2025-10-20', 4, 1, 1, 50.00, 'Bón lót cho ruộng lúa (Lô A1)'),
(2, '2025-11-29', 4, 1, 1, 50.00, 'Bón thúc đợt 1 cho lúa'),
(3, '2025-11-14', 4, 2, 3, 500.00, 'Mang ra vườn lắp đặt chong đèn (Lô A2)'),
(4, '2025-12-09', 4, 3, 2, 5.00, 'Phun ngừa bọ trĩ cho dưa lưới');

-- --------------------------------------------------------

--
-- Table structure for table `taichinh`
--

DROP TABLE IF EXISTS `taichinh`;
CREATE TABLE IF NOT EXISTS `taichinh` (
  `IDPhieu` int NOT NULL AUTO_INCREMENT,
  `ngaylap` date NOT NULL,
  `loaiphieu` enum('Thu','Chi') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `phanloai` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'Khác',
  `sotien` decimal(15,0) NOT NULL,
  `lydo` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `nguoi_lien_quan` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `IDNongtrai` int NOT NULL,
  `IDNguoidung` int NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`IDPhieu`),
  KEY `FK_PTC_NongTrai` (`IDNongtrai`),
  KEY `FK_PTC_NguoiDung` (`IDNguoidung`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `taichinh`
--

INSERT INTO `taichinh` (`IDPhieu`, `ngaylap`, `loaiphieu`, `phanloai`, `sotien`, `lydo`, `nguoi_lien_quan`, `IDNongtrai`, `IDNguoidung`, `created_at`) VALUES
(1, '2025-12-24', 'Chi', 'Nhập vật tư', 15000000, 'Mua 300 bóng đèn chong điện', 'Cửa hàng Điện Quang', 1, 2, '2026-01-08 12:38:18'),
(2, '2025-12-27', 'Thu', 'Bán nông sản', 250000000, 'Thanh toán tiền Thanh Long đợt 1', 'Lái buôn Tùng', 1, 2, '2026-01-08 12:38:18'),
(3, '2025-12-29', 'Chi', 'Tiền công', 8000000, 'Trả công vuốt tai Thanh Long', 'Tổ nhân công', 1, 2, '2026-01-08 12:38:18'),
(4, '2026-01-03', 'Thu', 'Tiền cọc', 200000000, 'Cọc hợp đồng Lúa ST25', 'Cty Lương Thực', 1, 2, '2026-01-08 12:38:18'),
(5, '2026-01-08', 'Chi', 'Điện nước', 12000000, 'Tiền điện trạm bơm và đèn', 'Điện lực Bình Thuận', 1, 2, '2026-01-08 12:38:18'),
(6, '2025-12-19', 'Chi', 'Khác', 5000000, 'Sửa chữa mái nhà kính bị dột', 'Thợ cơ khí', 2, 3, '2026-01-08 12:38:18'),
(7, '2026-01-06', 'Thu', 'Bán nông sản', 15000000, 'Bán rau thủy canh cho CoopMart', 'CoopMart Củ Chi', 2, 3, '2026-01-08 12:38:18'),
(8, '2026-01-08', 'Chi', 'Nhập vật tư', 2222, 'Chi tiền nhập vật tư từ Chủ Vựa Rơm', 'Chủ Vựa Rơm', 1, 2, '2026-01-08 13:23:04');

-- --------------------------------------------------------

--
-- Table structure for table `vattu`
--

DROP TABLE IF EXISTS `vattu`;
CREATE TABLE IF NOT EXISTS `vattu` (
  `IDVattu` int NOT NULL AUTO_INCREMENT,
  `ten_vattu` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `donvi_tinh` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `mota` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `anhdaidien_url` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `trangthai` enum('Hoạt động','Ngưng hoạt động') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'Hoạt động',
  PRIMARY KEY (`IDVattu`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `vattu`
--

INSERT INTO `vattu` (`IDVattu`, `ten_vattu`, `donvi_tinh`, `mota`, `anhdaidien_url`, `trangthai`) VALUES
(1, 'Phân NPK Phú Mỹ', 'Bao 50kg', 'Dùng bón thúc cho cây ăn trái.', '/assets/uploads/1767878439_npk-phu-my-20-5-5te-mat-truocpng-1738825560.webp', 'Hoạt động'),
(2, 'Thuốc trừ sâu sinh học', 'Chai', 'An toàn, chiết xuất thảo mộc.', '/assets/uploads/1767878462_thuoc-tru-sau-benh-sinh-hoc-01.jpg', 'Hoạt động'),
(3, 'Bóng đèn LED 9W', 'Bóng', 'Chuyên dùng chong đèn thanh long.', '/assets/uploads/1767878496_den-led-bup-9w-rang-dong-ha-noi-one-light-1-wQVzcaEAsGZTCbv8WnC34BnHVfXQSWENhHJMiSCn.jpeg', 'Hoạt động'),
(4, 'Rơm cuộn', 'Cuộn', 'Phủ gốc cây giữ ẩm.', '/assets/uploads/1767878538_z3294027155951d53d59576618435714a95eae329cb7f6-7531.jpg', 'Hoạt động');

--
-- Constraints for dumped tables
--

--
-- Constraints for table `dondathang`
--
ALTER TABLE `dondathang`
  ADD CONSTRAINT `FK_DonHang_NongSan` FOREIGN KEY (`IDNongsan`) REFERENCES `nongsan` (`IDNongsan`) ON DELETE RESTRICT;

--
-- Constraints for table `kho_nongsan`
--
ALTER TABLE `kho_nongsan`
  ADD CONSTRAINT `FK_KN_Nongsan` FOREIGN KEY (`IDNongsan`) REFERENCES `nongsan` (`IDNongsan`) ON DELETE RESTRICT,
  ADD CONSTRAINT `FK_KN_Nongtrai` FOREIGN KEY (`IDNongtrai`) REFERENCES `nongtrai` (`IDNongtrai`) ON DELETE CASCADE;

--
-- Constraints for table `kho_vattu`
--
ALTER TABLE `kho_vattu`
  ADD CONSTRAINT `FK_KV_Nongtrai` FOREIGN KEY (`IDNongtrai`) REFERENCES `nongtrai` (`IDNongtrai`) ON DELETE CASCADE,
  ADD CONSTRAINT `FK_KV_Vattu` FOREIGN KEY (`IDVattu`) REFERENCES `vattu` (`IDVattu`) ON DELETE RESTRICT;

--
-- Constraints for table `khudat`
--
ALTER TABLE `khudat`
  ADD CONSTRAINT `FK_KhuDat_NongTrai` FOREIGN KEY (`IDNongtrai`) REFERENCES `nongtrai` (`IDNongtrai`) ON DELETE RESTRICT;

--
-- Constraints for table `muavu`
--
ALTER TABLE `muavu`
  ADD CONSTRAINT `FK_MuaVu_KhuDat` FOREIGN KEY (`IDKhudat`) REFERENCES `khudat` (`IDKhudat`) ON DELETE RESTRICT,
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
  ADD CONSTRAINT `FK_PTH_MuaVu` FOREIGN KEY (`IDMuavu`) REFERENCES `muavu` (`IDMuavu`) ON DELETE RESTRICT,
  ADD CONSTRAINT `FK_PTH_NguoiDung` FOREIGN KEY (`IDnguoidung`) REFERENCES `nguoidung` (`IDNguoidung`),
  ADD CONSTRAINT `FK_PTH_NongSan` FOREIGN KEY (`IDNongsan`) REFERENCES `nongsan` (`IDNongsan`);

--
-- Constraints for table `phieuxuatnongsan`
--
ALTER TABLE `phieuxuatnongsan`
  ADD CONSTRAINT `FK_PXNS_NguoiDung` FOREIGN KEY (`IDNguoidung`) REFERENCES `nguoidung` (`IDNguoidung`),
  ADD CONSTRAINT `FK_PXNS_NongSan` FOREIGN KEY (`IDNongsan`) REFERENCES `nongsan` (`IDNongsan`),
  ADD CONSTRAINT `FK_PXNS_NongTrai` FOREIGN KEY (`IDNongtrai`) REFERENCES `nongtrai` (`IDNongtrai`) ON DELETE RESTRICT;

--
-- Constraints for table `phieuxuatvattu`
--
ALTER TABLE `phieuxuatvattu`
  ADD CONSTRAINT `FK_PXVT_MuaVu` FOREIGN KEY (`IDMuavu`) REFERENCES `muavu` (`IDMuavu`) ON DELETE RESTRICT,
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
