<?php

require_once __DIR__ . '/../../app/models/VatTu.php';
require_once __DIR__ . '/../../app/models/Kho_VatTu.php';

class VatTuDao{
    
    public static function getAll($pdo)
    {
        // THÊM: WHERE trangthai = 'Hoạt động'
        $stmt = $pdo->query("SELECT * FROM vattu WHERE trangthai = 'Hoạt động'");
        $results = [];
        while ($data = $stmt->fetch()) {
            $results[] = new Vattu(
                $data['IDVattu'],
                $data['ten_vattu'],
                $data['donvi_tinh'],
                $data['mota'],
                $data['anhdaidien_url']
            );
        }
        return $results;
    }

    public static function getById($pdo, $id)
    {
        $stmt = $pdo->prepare('select * from vattu where idvattu = ?');
        $stmt->execute([$id]);
        $data = $stmt->fetch();

        if ($data) {
            return new Vattu(
                $data['IDVattu'],
                $data['ten_vattu'],
                $data['donvi_tinh'],
                $data['mota'],
                $data['anhdaidien_url']
            );
        }
        return false;
    }

    public static function create($pdo, $ten_vattu, $donvi_tinh, $mota, $anhdaidien_url)
    {
        $stmt = $pdo->prepare('insert into vattu (ten_vattu, donvi_tinh, mota, anhdaidien_url) values (?, ?, ?, ?)');
        return $stmt->execute([$ten_vattu, $donvi_tinh, $mota, $anhdaidien_url]);
    }

    public static function update($pdo, $id, $ten_vattu, $donvi_tinh, $mota, $anhdaidien_url)
    {
        $stmt = $pdo->prepare('update vattu set ten_vattu = ?, donvi_tinh = ?, mota = ?, anhdaidien_url = ? where idvattu = ?');
        return $stmt->execute([$ten_vattu, $donvi_tinh, $mota, $anhdaidien_url, $id]);
    }

    public static function delete($pdo, $id)
    {
        // 1. Tuyệt đối KHÔNG xóa kho, KHÔNG xóa phiếu nhập/xuất như code cũ
        
        // 2. Chỉ cập nhật trạng thái thành 'Ngưng hoạt động'
        $stmt = $pdo->prepare("UPDATE vattu SET trangthai = 'Ngưng hoạt động' WHERE IDVattu = ?");
        return $stmt->execute([$id]);
    }
    // --- CÁC HÀM MỚI ---

    public static function getLichSuNhap($pdo, $farmId) {
        $sql = "SELECT p.*, v.ten_vattu, v.donvi_tinh 
                FROM phieunhapvattu p
                JOIN vattu v ON p.IDVattu = v.IDVattu
                WHERE p.IDNongtrai = ? 
                ORDER BY p.ngaynhap DESC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$farmId]);
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    public static function getLichSuXuat($pdo, $farmId) {
        // SỬA LỖI: Join qua bảng Muavu -> Khudat để lọc theo IDNongtrai
        $sql = "SELECT p.*, v.ten_vattu, v.donvi_tinh 
                FROM phieuxuatvattu p
                JOIN vattu v ON p.IDVattu = v.IDVattu
                JOIN muavu m ON p.IDMuavu = m.IDMuavu
                JOIN khudat k ON m.IDKhudat = k.IDKhudat
                WHERE k.IDNongtrai = ? 
                ORDER BY p.ngayxuat DESC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$farmId]);
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }
    
    // Hàm lấy thông tin 1 phiếu xuất (dùng khi xóa)
    public static function getPhieuXuatById($pdo, $id) {
        // SỬA LỖI: Join để lấy IDNongtrai phục vụ kiểm tra quyền trong Controller
        $sql = "SELECT p.*, k.IDNongtrai 
                FROM phieuxuatvattu p
                LEFT JOIN muavu m ON p.IDMuavu = m.IDMuavu
                LEFT JOIN khudat k ON m.IDKhudat = k.IDKhudat
                WHERE p.IDPhieuxuatvt = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    // Hàm tạo phiếu xuất
    public static function createPhieuXuat($pdo, $data) {
        // SỬA LỖI: Bỏ cột idnongtrai trong câu lệnh INSERT
        $sql = "INSERT INTO phieuxuatvattu (ngayxuat, idnguoidung, idvattu, soluong, ghichu, idmuavu) 
                VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        return $stmt->execute([
            $data['ngayxuat'], 
            $data['idnguoidung'], 
            // $data['idnongtrai'], // Bỏ dòng này
            $data['idvattu'], 
            $data['soluong'], 
            $data['ghichu'],
            $data['idmuavu'] ?? null
        ]);
    }
    
    // Hàm xóa phiếu xuất
    public static function deletePhieuXuat($pdo, $id) {
        $stmt = $pdo->prepare("DELETE FROM phieuxuatvattu WHERE IDPhieuxuatvt = ?");
        return $stmt->execute([$id]);
    }
}
?>