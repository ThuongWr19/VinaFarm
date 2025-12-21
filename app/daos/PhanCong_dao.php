<?php
require_once __DIR__ . '/../models/PhanCong.php';

class PhanCongDao {
    
    // Lấy danh sách nhiệm vụ của 1 nhân viên
    public static function getAllByUser($pdo, $userId) {
        // LEFT JOIN để lấy tên Khu đất và Mùa vụ
        $sql = "SELECT pc.*, kd.tenkhudat, mv.tenmuavu 
                FROM phancong pc
                LEFT JOIN khudat kd ON pc.IDKhudat = kd.IDKhudat
                LEFT JOIN muavu mv ON pc.IDMuavu = mv.IDMuavu
                WHERE pc.IDNguoidung = ?
                ORDER BY pc.NgayPhanCong DESC";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$userId]);
        
        // Trả về mảng dạng mảng kết hợp (Associative Array) để dễ dùng json_encode cho JS
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Tạo phân công mới
    public static function create($pdo, $idUser, $idDat, $idVu, $task, $date) {
        // SQL insert vào bảng gộp
        $sql = "INSERT INTO phancong (IDNguoidung, IDKhudat, IDMuavu, NhiemVu, NgayPhanCong, TrangThai) 
                VALUES (?, ?, ?, ?, ?, 'Chưa thực hiện')";
        
        // Xử lý giá trị NULL nếu rỗng
        $idDat = !empty($idDat) ? $idDat : null;
        $idVu = !empty($idVu) ? $idVu : null;

        $stmt = $pdo->prepare($sql);
        return $stmt->execute([$idUser, $idDat, $idVu, $task, $date]);
    }

    // Xóa phân công
    public static function delete($pdo, $id) {
        $stmt = $pdo->prepare("DELETE FROM phancong WHERE IDPhanCong = ?");
        return $stmt->execute([$id]);
    }
}
?>