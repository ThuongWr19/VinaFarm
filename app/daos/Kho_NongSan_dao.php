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
        $stmt = $pdo->prepare('insert into kho_nongsan (IDNongtrai, IDNongsan, Loai, SoLuongTon, mota_vitri) values (?, ?, ?, ?, ?)');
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
        $sql = "select p.*, n.tennongsan, n.donvitinh 
                from phieuxuatnongsan p
                join nongsan n on p.IDNongsan = n.IDNongsan
                where p.IDNongtrai = ? 
                order by p.ngayxuat desc";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$farmId]);
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }


    public static function updateKho($pdo, $nongTraiId, $nongSanId, $loai, $soLuong)
    {
        $sql = "update kho_nongsan set SoLuongTon = ?, ngaycapnhat = now() where IDNongtrai = ? and IDNongsan = ? and Loai = ?";
        $stmt = $pdo->prepare($sql);
        return $stmt->execute([$soLuong, $nongTraiId, $nongSanId, $loai]);
    }

    public static function importStock($pdo, $IDNongtrai, $IDNongsan, $Loai, $SoLuongThem, $mota_vitri)
    {
        $current = self::getById($pdo, $IDNongtrai, $IDNongsan, $Loai);

        if ($current) {
            $sql = "update kho_nongsan 
                    set soluongton = soluongton + ?, mota_vitri = ?, ngaycapnhat = now() 
                    where idnongtrai = ? and idnongsan = ? and loai = ?";
            $stmt = $pdo->prepare($sql);
            return $stmt->execute([$SoLuongThem, $mota_vitri, $IDNongtrai, $IDNongsan, $Loai]);
        } else {
            $sql = "insert into kho_nongsan (idnongtrai, idnongsan, loai, soluongton, mota_vitri, ngaycapnhat) 
                    values (?, ?, ?, ?, ?, now())";
            $stmt = $pdo->prepare($sql);
            return $stmt->execute([$IDNongtrai, $IDNongsan, $Loai, $SoLuongThem, $mota_vitri]);
        }
    }

    public static function importNongSan($pdo, $farmId, $nongSanId, $loai, $soLuong) {
        $sqlCheck = "select SoLuongTon from kho_nongsan where IDNongtrai = ? and IDNongsan = ? and Loai = ?";
        $stmt = $pdo->prepare($sqlCheck);
        $stmt->execute([$farmId, $nongSanId, $loai]);
        $exists = $stmt->fetch(PDO::FETCH_OBJ);

        if ($exists) {
            $sqlUpdate = "update kho_nongsan set SoLuongTon = SoLuongTon + ?, ngaycapnhat = now() 
                          where IDNongtrai = ? and IDNongsan = ? and Loai = ?";
            $stmtUpdate = $pdo->prepare($sqlUpdate);
            return $stmtUpdate->execute([$soLuong, $farmId, $nongSanId, $loai]);
        } else {
            $sqlInsert = "insert into kho_nongsan (IDNongtrai, IDNongsan, Loai, SoLuongTon, mota_vitri) 
                          values (?, ?, ?, ?, 'Kho mặc định')";
            $stmtInsert = $pdo->prepare($sqlInsert);
            return $stmtInsert->execute([$farmId, $nongSanId, $loai, $soLuong]);
        }
    }

    public static function getInStockByNongTraiId($pdo, $nongTraiId, $keyword = '') {
        $sql = "select kns.IDNongsan, ns.tennongsan, kns.SoLuongTon, kns.Loai, kns.mota_vitri, ns.donvitinh
                from kho_nongsan kns
                join nongsan ns on kns.IDNongsan = ns.IDNongsan 
                where kns.IDNongtrai = ? and kns.SoLuongTon > 0";
        
        $params = [$nongTraiId];
        if (!empty($keyword)) {
            $sql .= " and (ns.tennongsan like ? or kns.Loai like ?)";
            $params[] = "%$keyword%";
            $params[] = "%$keyword%";
        }
        
        $sql .= " order by kns.SoLuongTon desc";
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function getLichSuNhapHang($pdo, $farmId) {
        $sql = "select p.*, n.tennongsan, n.donvitinh 
                from phieunhapnongsan p
                join nongsan n on p.IDNongsan = n.IDNongsan
                where p.IDNongtrai = ? 
                order by p.ngaynhap desc";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$farmId]);
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    public static function createPhieuNhap($pdo, $data) {
        $sql = "insert into phieunhapnongsan (ngaynhap, idnguoidung, idnongtrai, idnongsan, loai, soluong, ghichu) 
                values (?, ?, ?, ?, ?, ?, ?)";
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

    public static function getPhieuNhapById($pdo, $id) {
        $stmt = $pdo->prepare("select * from phieunhapnongsan where IDPhieunhapns = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    public static function deletePhieuNhap($pdo, $id) {
        $stmt = $pdo->prepare("delete from phieunhapnongsan where IDPhieunhapns = ?");
        return $stmt->execute([$id]);
    }
}
?>