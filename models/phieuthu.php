<?php
class PhieuThu
{
    public $IDPhieuthu;
    public $Ngaylapphieu;
    public $Sotien;
    public $Diengiaipthu;
    public $doituong_giaodich;
    public $IDNongtrai;
    public $IDNguoidung_lapphieu;
    public $IDPhieuxuatns;

    public function __construct($IDPhieuthu, $Ngaylapphieu, $Sotien, $Diengiaipthu, $doituong_giaodich, $IDNongtrai, $IDNguoidung_lapphieu, $IDPhieuxuatns)
    {
        $this->IDPhieuthu = $IDPhieuthu;
        $this->Ngaylapphieu = $Ngaylapphieu;
        $this->Sotien = $Sotien;
        $this->Diengiaipthu = $Diengiaipthu;
        $this->doituong_giaodich = $doituong_giaodich;
        $this->IDNongtrai = $IDNongtrai;
        $this->IDNguoidung_lapphieu = $IDNguoidung_lapphieu;
        $this->IDPhieuxuatns = $IDPhieuxuatns;
    }

    public static function getAllByNongTraiId($pdo, $nongTraiId)
    {
        $stmt = $pdo->prepare('SELECT * FROM PHIEUTHU WHERE IDNongtrai = ? ORDER BY Ngaylapphieu DESC');
        $stmt->execute([$nongTraiId]);

        $results = [];
        while ($data = $stmt->fetch()) {
            $results[] = new PhieuThu(
                $data['IDPhieuthu'],
                $data['Ngaylapphieu'],
                $data['Sotien'],
                $data['Diengiaipthu'],
                $data['doituong_giaodich'],
                $data['IDNongtrai'],
                $data['IDNguoidung_lapphieu'],
                $data['IDPhieuxuatns']
            );
        }
        return $results;
    }

    public static function getById($pdo, $id)
    {
        $stmt = $pdo->prepare('SELECT * FROM PHIEUTHU WHERE IDPhieuthu = ?');
        $stmt->execute([$id]);
        $data = $stmt->fetch();

        if ($data) {
            return new PhieuThu(
                $data['IDPhieuthu'],
                $data['Ngaylapphieu'],
                $data['Sotien'],
                $data['Diengiaipthu'],
                $data['doituong_giaodich'],
                $data['IDNongtrai'],
                $data['IDNguoidung_lapphieu'],
                $data['IDPhieuxuatns']
            );
        }
        return false;
    }

    public static function create($pdo, $ngaylap, $sotien, $diengiai, $doituong, $nongTraiId, $nguoiLapId, $phieuXuatId = null)
    {
        $sql = "INSERT INTO PHIEUTHU (Ngaylapphieu, Sotien, Diengiaipthu, doituong_giaodich, IDNongtrai, IDNguoidung_lapphieu, IDPhieuxuatns) 
                VALUES (?, ?, ?, ?, ?, ?, ?)";

        $stmt = $pdo->prepare($sql);
        return $stmt->execute([$ngaylap, $sotien, $diengiai, $doituong, $nongTraiId, $nguoiLapId, $phieuXuatId]);
    }

    public static function update($pdo, $id, $ngaylap, $sotien, $diengiai, $doituong)
    {
        $stmt = $pdo->prepare('UPDATE PHIEUTHU SET Ngaylapphieu = ?, Sotien = ?, Diengiaipthu = ?, doituong_giaodich = ? WHERE IDPhieuthu = ?');
        return $stmt->execute([$ngaylap, $sotien, $diengiai, $doituong, $id]);
    }

    public static function delete($pdo, $id)
    {
        $stmt = $pdo->prepare('DELETE FROM PHIEUTHU WHERE IDPhieuthu = ?');
        return $stmt->execute([$id]);
    }

    public static function getSumLast30DaysByNongTraiId($pdo, $nongTraiId) {
        $stmt = $pdo->prepare(
            "SELECT SUM(Sotien) FROM PHIEUTHU 
             WHERE IDNongtrai = ? AND Ngaylapphieu >= DATE_SUB(NOW(), INTERVAL 30 DAY)"
        );
        $stmt->execute([$nongTraiId]);
        
        return $stmt->fetchColumn() ?? 0;
    }
    public static function getMonthlySumLast6Months($pdo, $nongTraiId) {
        $sql = "SELECT 
                    YEAR(Ngaylapphieu) as Nam, 
                    MONTH(Ngaylapphieu) as Thang, 
                    SUM(Sotien) as TongTien
                FROM PHIEUTHU 
                WHERE IDNongtrai = ? AND Ngaylapphieu >= DATE_SUB(NOW(), INTERVAL 6 MONTH) 
                GROUP BY YEAR(Ngaylapphieu), MONTH(Ngaylapphieu)
                ORDER BY Nam, Thang";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nongTraiId]);
        return $stmt->fetchAll();
    }
}
?>