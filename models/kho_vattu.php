<?php
class KhoVattu
{
    public $IDNongtrai;
    public $IDVattu;
    public $SoLuongTon;
    public $mota_vitri;
    public $ngaycapnhat;

    public function __construct($IDNongtrai, $IDVattu, $SoLuongTon, $mota_vitri, $ngaycapnhat)
    {
        $this->IDNongtrai = $IDNongtrai;
        $this->IDVattu = $IDVattu;
        $this->SoLuongTon = $SoLuongTon;
        $this->mota_vitri = $mota_vitri;
        $this->ngaycapnhat = $ngaycapnhat;
    }

    public static function getAllByNongTraiId($pdo, $nongTraiId)
    {
        $stmt = $pdo->prepare('SELECT * FROM KHO_VATTU WHERE IDNongtrai = ?');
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
        $stmt = $pdo->prepare('SELECT * FROM KHO_VATTU WHERE IDNongtrai = ? AND IDVattu = ?');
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
        $stmt = $pdo->prepare('INSERT INTO KHO_VATTU (IDNongtrai, IDVattu, SoLuongTon, mota_vitri) VALUES (?, ?, ?, ?)');
        return $stmt->execute([$IDNongtrai, $IDVattu, $SoLuongTon, $mota_vitri]);
    }

    public static function update($pdo, $IDNongtrai, $IDVattu, $SoLuongTon, $mota_vitri)
    {
        $stmt = $pdo->prepare('UPDATE KHO_VATTU SET SoLuongTon = ?, mota_vitri = ? WHERE IDNongtrai = ? AND IDVattu = ?');
        return $stmt->execute([$SoLuongTon, $mota_vitri, $IDNongtrai, $IDVattu]);
    }

    public static function updateStock($pdo, $nongTraiId, $vattuId, $soLuong)
    {
        $sql = "UPDATE KHO_VATTU SET SoLuongTon = ? WHERE IDNongtrai = ? AND IDVattu = ?";
        $stmt = $pdo->prepare($sql);
        return $stmt->execute([$soLuong, $nongTraiId, $vattuId]);
    }

    public static function delete($pdo, $nongTraiId, $vattuId)
    {
        $stmt = $pdo->prepare('DELETE FROM KHO_VATTU WHERE IDNongtrai = ? AND IDVattu = ?');
        return $stmt->execute([$nongTraiId, $vattuId]);
    }
    public static function countLowStockByNongTraiId($pdo, $IDNongtrai, $threshold = 10) {
        $sql = "SELECT COUNT(IDVattu) 
                FROM KHO_VATTU 
                WHERE IDNongtrai = ? AND SoLuongTon < ?";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$IDNongtrai, $threshold]);
        return $stmt->fetchColumn() ?? 0;
    }

    public static function getLowStockItems($pdo, $nongTraiId, $threshold = 10, $limit = 5) {
        $sql = "SELECT vt.ten_vattu, kv.SoLuongTon, vt.donvi_tinh
                FROM KHO_VATTU AS kv
                JOIN VATTU AS vt ON kv.IDVattu = vt.IDVattu
                WHERE kv.IDNongtrai = ? AND kv.SoLuongTon < ?
                ORDER BY kv.SoLuongTon ASC
                LIMIT ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nongTraiId, $threshold, $limit]);
        return $stmt->fetchAll();
    }
}
?>