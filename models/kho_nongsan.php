<?php
class KhoNongSan
{
    public $IDNongtrai;
    public $IDNongsan;
    public $Loai;
    public $SoLuongTon;
    public $mota_vitri;
    public $ngaycapnhat;

    public function __construct($IDNongtrai, $IDNongsan, $Loai, $SoLuongTon, $mota_vitri, $ngaycapnhat)
    {
        $this->IDNongtrai = $IDNongtrai;
        $this->IDNongsan = $IDNongsan;
        $this->Loai = $Loai;
        $this->SoLuongTon = $SoLuongTon;
        $this->mota_vitri = $mota_vitri;
        $this->ngaycapnhat = $ngaycapnhat;
    }

    public static function getAllByNongTraiId($pdo, $nongTraiId)
    {
        $stmt = $pdo->prepare('SELECT * FROM KHO_NONGSAN WHERE IDNongtrai = ?');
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
        $stmt = $pdo->prepare('SELECT * FROM KHO_NONGSAN WHERE IDNongtrai = ? AND IDNongsan = ? AND Loai = ?');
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
        $stmt = $pdo->prepare('INSERT INTO KHO_NONGSAN (IDNongtrai, IDNongsan, Loai, SoLuongTon, mota_vitri) VALUES (?, ?, ?, ?, ?)');
        return $stmt->execute([$IDNongtrai, $IDNongsan, $Loai, $SoLuongTon, $mota_vitri]);
    }

    public static function updateStock($pdo, $nongTraiId, $nongSanId, $loai, $soLuong)
    {
        $sql = "UPDATE KHO_NONGSAN SET SoLuongTon = ? WHERE IDNongtrai = ? AND IDNongsan = ? AND Loai = ?";
        $stmt = $pdo->prepare($sql);
        return $stmt->execute([$soLuong, $nongTraiId, $nongSanId, $loai]);
    }

    public static function update($pdo, $IDNongtrai, $IDNongsan, $Loai, $SoLuongTon, $mota_vitri)
    {
        $stmt = $pdo->prepare('UPDATE KHO_NONGSAN SET SoLuongTon = ?, mota_vitri = ? WHERE IDNongtrai = ? AND IDNongsan = ? AND Loai = ?');
        return $stmt->execute([$SoLuongTon, $mota_vitri, $IDNongtrai, $IDNongsan, $Loai]);
    }

    public static function delete($pdo, $nongTraiId, $nongSanId, $loai)
    {
        $stmt = $pdo->prepare('DELETE FROM KHO_NONGSAN WHERE IDNongtrai = ? AND IDNongsan = ? AND Loai = ?');
        return $stmt->execute([$nongTraiId, $nongSanId, $loai]);
    }

    public static function getInStockByNongTraiId($pdo, $nongTraiId) {
        $sql = "SELECT ns.tennongsan, kn.SoLuongTon, ns.donvitinh, kn.Loai, kn.mota_vitri 
                FROM KHO_NONGSAN kn 
                JOIN NONGSAN ns ON kn.IDNongsan = ns.IDNongsan 
                WHERE kn.IDNongtrai = ? AND kn.SoLuongTon > 0
                ORDER BY kn.SoLuongTon DESC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nongTraiId]);
        return $stmt->fetchAll();
    }
}
?>