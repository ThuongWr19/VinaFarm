<?php
require_once __DIR__ . '/../../app/models/Kho_NongSan.php';

class Kho_NongSanDao{
    public static function getAllByNongTraiId($pdo, $nongTraiId)
    {
        $stmt = $pdo->prepare('select * from kho_nongsan where IDNongtrai = ?');
        $stmt->execute([$nongTraiId]);

        $results = [];
        while ($data = $stmt->fetch()) {
            $results[] = new KhoNongSan(
                $data['IDNongtrai'],
                $data['IDNongsan'],
                $data['Loai'],
                $data['SoLuongTon'],
                $data['mota_vitri'],
                $data['ngaycapnhat']
            );
        }
        return $results;
    }

    public static function getById($pdo, $nongTraiId, $nongSanId, $loai)
    {
        $stmt = $pdo->prepare('select * from kho_nongsan where IDNongtrai = ? and IDNongsan = ? and Loai = ?');
        $stmt->execute([$nongTraiId, $nongSanId, $loai]);
        $data = $stmt->fetch();

        if ($data) {
            return new KhoNongSan(
                $data['IDNongtrai'],
                $data['IDNongsan'],
                $data['Loai'],
                $data['SoLuongTon'],
                $data['mota_vitri'],
                $data['ngaycapnhat']
            );
        }
        return false;
    }

    public static function create($pdo, $IDNongtrai, $IDNongsan, $Loai, $SoLuongTon, $mota_vitri)
    {
        $stmt = $pdo->prepare('insert into kho_nongsan (IDNongtrai, IDNongsan, Loai, SoLuongTon, mota_vitri) VALUES (?, ?, ?, ?, ?)');
        return $stmt->execute([$IDNongtrai, $IDNongsan, $Loai, $SoLuongTon, $mota_vitri]);
    }

    public static function update($pdo, $IDNongtrai, $IDNongsan, $Loai, $SoLuongTon, $mota_vitri)
    {
        $stmt = $pdo->prepare('update kho_nongsan set SoLuongTon = ?, mota_vitri = ? where IDNongtrai = ? and IDNongsan = ? and Loai = ?');
        return $stmt->execute([$SoLuongTon, $mota_vitri, $IDNongtrai, $IDNongsan, $Loai]);
    }

    public static function delete($pdo, $nongTraiId, $nongSanId, $loai)
    {
        $stmt = $pdo->prepare('delete from kho_nongsan where IDNongtrai = ? and IDNongsan = ? and Loai = ?');
        return $stmt->execute([$nongTraiId, $nongSanId, $loai]);
    }

    public static function getLichSuXuatHang($pdo, $farmId) {
        $sql = "SELECT p.*, n.tennongsan, n.donvitinh 
                FROM phieuxuatnongsan p
                JOIN nongsan n ON p.IDNongsan = n.IDNongsan
                WHERE p.IDNongtrai = ? 
                ORDER BY p.ngayxuat DESC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$farmId]);
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }


    public static function updateKho($pdo, $nongTraiId, $nongSanId, $loai, $soLuong)
    {
        $sql = "update kho_nongsan set SoLuongTon = ?, ngaycapnhat = NOW() where IDNongtrai = ? and IDNongsan = ? and Loai = ?";
        $stmt = $pdo->prepare($sql);
        return $stmt->execute([$soLuong, $nongTraiId, $nongSanId, $loai]);
    }

    public static function importStock($pdo, $IDNongtrai, $IDNongsan, $Loai, $SoLuongThem, $mota_vitri)
    {
        // 1. Kiểm tra xem đã có hàng này trong kho chưa
        $current = self::getById($pdo, $IDNongtrai, $IDNongsan, $Loai);

        if ($current) {
            // 2. Nếu có rồi -> Cộng dồn số lượng
            $sql = "update kho_nongsan 
                    set soluongton = soluongton + ?, mota_vitri = ?, ngaycapnhat = now() 
                    where idnongtrai = ? and idnongsan = ? and loai = ?";
            $stmt = $pdo->prepare($sql);
            return $stmt->execute([$SoLuongThem, $mota_vitri, $IDNongtrai, $IDNongsan, $Loai]);
        } else {
            // 3. Nếu chưa có -> Tạo mới
            $sql = "insert into kho_nongsan (idnongtrai, idnongsan, loai, soluongton, mota_vitri, ngaycapnhat) 
                    values (?, ?, ?, ?, ?, now())";
            $stmt = $pdo->prepare($sql);
            return $stmt->execute([$IDNongtrai, $IDNongsan, $Loai, $SoLuongThem, $mota_vitri]);
        }
    }

    /**
     * MỚI: Nhập nông sản vào kho (Dùng cho chức năng Thu hoạch)
     * Logic: Nếu đã có (Nông trại + Nông sản + Loại) thì cộng thêm số lượng. Nếu chưa thì thêm mới.
     */
    public static function importNongSan($pdo, $farmId, $nongSanId, $loai, $soLuong) {
        // 1. Kiểm tra tồn tại
        $sqlCheck = "SELECT SoLuongTon FROM kho_nongsan WHERE IDNongtrai = ? AND IDNongsan = ? AND Loai = ?";
        $stmt = $pdo->prepare($sqlCheck);
        $stmt->execute([$farmId, $nongSanId, $loai]);
        $exists = $stmt->fetch(PDO::FETCH_OBJ);

        if ($exists) {
            // 2a. Đã có -> Cập nhật cộng thêm
            $sqlUpdate = "UPDATE kho_nongsan SET SoLuongTon = SoLuongTon + ?, ngaycapnhat = NOW() 
                          WHERE IDNongtrai = ? AND IDNongsan = ? AND Loai = ?";
            $stmtUpdate = $pdo->prepare($sqlUpdate);
            return $stmtUpdate->execute([$soLuong, $farmId, $nongSanId, $loai]);
        } else {
            // 2b. Chưa có -> Thêm mới
            $sqlInsert = "INSERT INTO kho_nongsan (IDNongtrai, IDNongsan, Loai, SoLuongTon, mota_vitri) 
                          VALUES (?, ?, ?, ?, 'Kho mặc định')";
            $stmtInsert = $pdo->prepare($sqlInsert);
            return $stmtInsert->execute([$farmId, $nongSanId, $loai, $soLuong]);
        }
    }

    public static function getInStockByNongTraiId($pdo, $nongTraiId) {
        $sql = "select kns.IDNongsan, ns.tennongsan, kns.SoLuongTon, kns.Loai, kns.mota_vitri, ns.donvitinh
                from kho_nongsan kns
                join nongsan ns ON kns.IDNongsan = ns.IDNongsan 
                where kns.IDNongtrai = ? and kns.SoLuongTon > 0
                order by kns.SoLuongTon desc";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nongTraiId]);
        return $stmt->fetchAll();
    }

    public static function getLichSuNhapHang($pdo, $farmId) {
        $sql = "SELECT p.*, n.tennongsan, n.donvitinh 
                FROM phieunhapnongsan p
                JOIN nongsan n ON p.IDNongsan = n.IDNongsan
                WHERE p.IDNongtrai = ? 
                ORDER BY p.ngaynhap DESC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$farmId]);
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    // 2. Tạo phiếu nhập (Lưu log)
    public static function createPhieuNhap($pdo, $data) {
        $sql = "INSERT INTO phieunhapnongsan (ngaynhap, idnguoidung, idnongtrai, idnongsan, loai, soluong, ghichu) 
                VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        return $stmt->execute([
            $data['ngaynhap'], 
            $data['idnguoidung'], 
            $data['idnongtrai'], 
            $data['idnongsan'], 
            $data['loai'], 
            $data['soluong'], 
            $data['ghichu']
        ]);
    }

    // 3. Lấy thông tin 1 phiếu nhập (để xóa)
    public static function getPhieuNhapById($pdo, $id) {
        $stmt = $pdo->prepare("SELECT * FROM phieunhapnongsan WHERE IDPhieunhapns = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    // 4. Xóa phiếu nhập
    public static function deletePhieuNhap($pdo, $id) {
        $stmt = $pdo->prepare("DELETE FROM phieunhapnongsan WHERE IDPhieunhapns = ?");
        return $stmt->execute([$id]);
    }
}

?>