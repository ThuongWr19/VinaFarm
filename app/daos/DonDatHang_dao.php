<?php
class DonDatHangDao {
    public static function getAllByFarm($pdo, $farmId, $keyword = '') {
        $sql = "select d.*, n.tennongsan, n.donvitinh 
                from dondathang d
                join nongsan n on d.IDNongsan = n.IDNongsan
                where d.IDNongtrai = ?";
                
        $params = [$farmId];
        if (!empty($keyword)) {
            $sql .= " and (d.NguoiMua like ? or n.tennongsan like ? or d.TrangThai like ?)";
            $params[] = "%$keyword%";
            $params[] = "%$keyword%";
            $params[] = "%$keyword%";
        }

        $sql .= " order by d.NgayDat desc";
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    public static function create($pdo, $data) {
        $sql = "insert into dondathang (IDNongtrai, IDNongsan, Loai, NguoiMua, SoLuong, DonGia, DaCoc, NgayDat, NgayGiaoDuKien, GhiChu, TrangThai) 
                values (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Chờ giao')";
        $stmt = $pdo->prepare($sql);
        return $stmt->execute([
            $data['idnongtrai'], $data['idnongsan'], $data['loai'], $data['nguoimua'],
            $data['soluong'], $data['dongia'], $data['dacoc'], $data['ngaydat'], 
            $data['ngaygiao'], $data['ghichu']
        ]);
    }

    public static function update($pdo, $id, $data) {
        $sql = "update dondathang set 
                IDNongsan = ?, Loai = ?, NguoiMua = ?, SoLuong = ?, 
                DonGia = ?, DaCoc = ?, NgayGiaoDuKien = ?, GhiChu = ?
                where IDDonHang = ?";
        $stmt = $pdo->prepare($sql);
        return $stmt->execute([
            $data['idnongsan'], $data['loai'], $data['nguoimua'], $data['soluong'], 
            $data['dongia'], $data['dacoc'], $data['ngaygiao'], $data['ghichu'],
            $id
        ]);
    }

    public static function delete($pdo, $id) {
        $stmt = $pdo->prepare("delete from dondathang where IDDonHang = ?");
        return $stmt->execute([$id]);
    }

    public static function updateStatus($pdo, $id, $status) {
        $stmt = $pdo->prepare("update dondathang set TrangThai = ? where IDDonHang = ?");
        return $stmt->execute([$status, $id]);
    }

    public static function getById($pdo, $id) {
        $stmt = $pdo->prepare("select * from dondathang where IDDonHang = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_OBJ);
    }
}
?>