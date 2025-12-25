<?php
class PhieuNhapNongSanDao {
    public static function create($pdo, $data) {
        $sql = "INSERT INTO phieunhapnongsan (ngaynhap, IDNguoidung, IDNongtrai, IDNongsan, loai, soluong, ghichu) 
                VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        return $stmt->execute([
            $data['ngaynhap'],
            $data['id_nguoidung'],
            $data['id_nongtrai'],
            $data['id_nongsan'],
            $data['loai'],
            $data['soluong'],
            $data['ghichu']
        ]);
    }
}
?>