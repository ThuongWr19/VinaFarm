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

    public static function updateKho($pdo, $nongTraiId, $nongSanId, $loai, $soLuong)
    {
        $sql = "update kho_nongsan set SoLuongTon = ? where IDNongtrai = ? and IDNongsan = ? and Loai = ?";
        $stmt = $pdo->prepare($sql);
        return $stmt->execute([$soLuong, $nongTraiId, $nongSanId, $loai]);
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
}

?>