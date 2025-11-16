<?php
class PhieuChi
{
    public $IDPhieuchi;
    public $Ngaylapphieu;
    public $Sotien;
    public $Diengiaipchi;
    public $doituong_giaodich;
    public $IDNongtrai;
    public $IDNguoidung_lapphieu;
    public $IDPhieunhapvt;

    public function __construct($IDPhieuchi, $Ngaylapphieu, $Sotien, $Diengiaipchi, $doituong_giaodich, $IDNongtrai, $IDNguoidung_lapphieu, $IDPhieunhapvt)
    {
        $this->IDPhieuchi = $IDPhieuchi;
        $this->Ngaylapphieu = $Ngaylapphieu;
        $this->Sotien = $Sotien;
        $this->Diengiaipchi = $Diengiaipchi;
        $this->doituong_giaodich = $doituong_giaodich;
        $this->IDNongtrai = $IDNongtrai;
        $this->IDNguoidung_lapphieu = $IDNguoidung_lapphieu;
        $this->IDPhieunhapvt = $IDPhieunhapvt;
    }

    public static function getAllByNongTraiId($pdo, $nongTraiId)
    {
        $stmt = $pdo->prepare('SELECT * FROM PHIEUCHI WHERE IDNongtrai = ? ORDER BY Ngaylapphieu DESC');
        $stmt->execute([$nongTraiId]);

        $results = [];
        while ($data = $stmt->fetch()) {
            $results[] = new PhieuChi(
                $data['IDPhieuchi'],
                $data['Ngaylapphieu'],
                $data['Sotien'],
                $data['Diengiaipchi'],
                $data['doituong_giaodich'],
                $data['IDNongtrai'],
                $data['IDNguoidung_lapphieu'],
                $data['IDPhieunhapvt']
            );
        }
        return $results;
    }

    public static function getById($pdo, $id)
    {
        $stmt = $pdo->prepare('SELECT * FROM PHIEUCHI WHERE IDPhieuchi = ?');
        $stmt->execute([$id]);
        $data = $stmt->fetch();

        if ($data) {
            return new PhieuChi(
                $data['IDPhieuchi'],
                $data['Ngaylapphieu'],
                $data['Sotien'],
                $data['Diengiaipchi'],
                $data['doituong_giaodich'],
                $data['IDNongtrai'],
                $data['IDNguoidung_lapphieu'],
                $data['IDPhieunhapvt']
            );
        }
        return false;
    }

    public static function create($pdo, $ngaylap, $sotien, $diengiai, $doituong, $nongTraiId, $nguoiLapId, $phieuNhapId = null)
    {
        $sql = "INSERT INTO PHIEUCHI (Ngaylapphieu, Sotien, Diengiaipchi, doituong_giaodich, IDNongtrai, IDNguoidung_lapphieu, IDPhieunhapvt) 
                VALUES (?, ?, ?, ?, ?, ?, ?)";

        $stmt = $pdo->prepare($sql);
        return $stmt->execute([$ngaylap, $sotien, $diengiai, $doituong, $nongTraiId, $nguoiLapId, $phieuNhapId]);
    }

    public static function update($pdo, $id, $ngaylap, $sotien, $diengiai, $doituong)
    {
        $stmt = $pdo->prepare('UPDATE PHIEUCHI SET Ngaylapphieu = ?, Sotien = ?, Diengiaipchi = ?, doituong_giaodich = ? WHERE IDPhieuchi = ?');
        return $stmt->execute([$ngaylap, $sotien, $diengiai, $doituong, $id]);
    }

    public static function delete($pdo, $id)
    {
        $stmt = $pdo->prepare('DELETE FROM PHIEUCHI WHERE IDPhieuchi = ?');
        return $stmt->execute([$id]);
    }
    public static function getSumLast30DaysByNongTraiId($pdo, $nongTraiId) {
        $stmt = $pdo->prepare(
            "SELECT SUM(Sotien) FROM PHIEUCHI 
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
                FROM PHIEUCHI 
                WHERE IDNongtrai = ? AND Ngaylapphieu >= DATE_SUB(NOW(), INTERVAL 6 MONTH) 
                GROUP BY YEAR(Ngaylapphieu), MONTH(Ngaylapphieu)
                ORDER BY Nam, Thang";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nongTraiId]);
        return $stmt->fetchAll();
    }
}
?>