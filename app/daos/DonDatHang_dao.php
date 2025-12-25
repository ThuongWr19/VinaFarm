<?php
class DonDatHangDao {
    public static function getAllByFarm($pdo, $farmId) {
        $sql = "SELECT d.*, n.tennongsan, n.donvitinh 
                FROM dondathang d
                JOIN nongsan n ON d.IDNongsan = n.IDNongsan
                WHERE d.IDNongtrai = ? ORDER BY d.NgayDat DESC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$farmId]);
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    public static function create($pdo, $data) {
        $sql = "INSERT INTO dondathang (IDNongtrai, IDNongsan, Loai, NguoiMua, SoLuong, DonGia, DaCoc, NgayDat, NgayGiaoDuKien, GhiChu, TrangThai) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Chờ giao')";
        $stmt = $pdo->prepare($sql);
        return $stmt->execute([
            $data['idnongtrai'], $data['idnongsan'], $data['loai'], $data['nguoimua'],
            $data['soluong'], $data['dongia'], $data['dacoc'], $data['ngaydat'], 
            $data['ngaygiao'], $data['ghichu']
        ]);
    }

    // --- MỚI: Hàm Cập nhật đơn hàng ---
    public static function update($pdo, $id, $data) {
        $sql = "UPDATE dondathang SET 
                IDNongsan = ?, Loai = ?, NguoiMua = ?, SoLuong = ?, 
                DonGia = ?, DaCoc = ?, NgayGiaoDuKien = ?, GhiChu = ?
                WHERE IDDonHang = ?";
        $stmt = $pdo->prepare($sql);
        return $stmt->execute([
            $data['idnongsan'], $data['loai'], $data['nguoimua'], $data['soluong'], 
            $data['dongia'], $data['dacoc'], $data['ngaygiao'], $data['ghichu'],
            $id
        ]);
    }

    // --- MỚI: Hàm Xóa đơn hàng ---
    public static function delete($pdo, $id) {
        $stmt = $pdo->prepare("DELETE FROM dondathang WHERE IDDonHang = ?");
        return $stmt->execute([$id]);
    }

    public static function updateStatus($pdo, $id, $status) {
        $stmt = $pdo->prepare("UPDATE dondathang SET TrangThai = ? WHERE IDDonHang = ?");
        return $stmt->execute([$status, $id]);
    }

    public static function getById($pdo, $id) {
        $stmt = $pdo->prepare("SELECT * FROM dondathang WHERE IDDonHang = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_OBJ);
    }
}
?>