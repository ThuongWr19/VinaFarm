<?php
class Kho_VatTuDao{
    
    public static function getAllByNongTraiId($pdo, $nongTraiId)
    {
        $stmt = $pdo->prepare('select * from kho_vattu where IDNongtrai = ?');
        $stmt->execute([$nongTraiId]);

        $results = [];
        while ($data = $stmt->fetch()) {
            $results[] = new KhoVattu(
                $data['IDNongtrai'],
                $data['IDVattu'],
                $data['SoLuongTon'],
                $data['mota_vitri'],
                $data['ngaycapnhat']
            );
        }
        return $results;
    }

    public static function getById($pdo, $nongTraiId, $vattuId)
    {
        $stmt = $pdo->prepare('select * from kho_vattu where IDNongtrai = ? and IDVattu = ?');
        $stmt->execute([$nongTraiId, $vattuId]);
        $data = $stmt->fetch();

        if ($data) {
            return new KhoVattu(
                $data['IDNongtrai'],
                $data['IDVattu'],
                $data['SoLuongTon'],
                $data['mota_vitri'],
                $data['ngaycapnhat']
            );
        }
        return false;
    }

    public static function create($pdo, $IDNongtrai, $IDVattu, $SoLuongTon, $mota_vitri)
    {
        $stmt = $pdo->prepare('insert into kho_vattu (IDNongtrai, IDVattu, SoLuongTon, mota_vitri) VALUES (?, ?, ?, ?)');
        return $stmt->execute([$IDNongtrai, $IDVattu, $SoLuongTon, $mota_vitri]);
    }

    public static function update($pdo, $IDNongtrai, $IDVattu, $SoLuongTon, $mota_vitri)
    {
        $stmt = $pdo->prepare('update kho_vattu set SoLuongTon = ?, mota_vitri = ? where IDNongtrai = ? and IDVattu = ?');
        return $stmt->execute([$SoLuongTon, $mota_vitri, $IDNongtrai, $IDVattu]);
    }

    public static function updateStock($pdo, $nongTraiId, $vattuId, $soLuong)
    {
        $sql = "update kho_vattu set SoLuongTon = ? where IDNongtrai = ? and IDVattu = ?";
        $stmt = $pdo->prepare($sql);
        return $stmt->execute([$soLuong, $nongTraiId, $vattuId]);
    }

    public static function delete($pdo, $nongTraiId, $vattuId)
    {
        $stmt = $pdo->prepare('delete from kho_vattu where IDNongtrai = ? and IDVattu = ?');
        return $stmt->execute([$nongTraiId, $vattuId]);
    }
    public static function demSoLuongTonKhoVT($pdo, $IDNongtrai, $threshold = 10) {
        $sql = "select COUNT(IDVattu) 
                from kho_vattu 
                where IDNongtrai = ? and SoLuongTon < ?";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$IDNongtrai, $threshold]);
        return $stmt->fetchColumn() ?? 0;
    }

    public static function tonKhoSapHet($pdo, $nongTraiId, $threshold = 10, $limit = 5) {
        $sql = "select vt.ten_vattu, kv.SoLuongTon, vt.donvi_tinh
                from kho_vattu AS kv
                join vattu AS vt ON kv.IDVattu = vt.IDVattu
                where kv.IDNongtrai = ? and kv.SoLuongTon < ?
                order by kv.SoLuongTon asc
                limit ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nongTraiId, $threshold, $limit]);
        return $stmt->fetchAll();
    }
}

?>