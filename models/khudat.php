<?php
class KhuDat
{
    public $IDKhudat;
    public $tenkhudat;
    public $dientich;
    public $loaiKhuDat;
    public $trangThai;
    public $viTri;
    public $dacDiemDat;
    public $IDNongtrai;

    public function __construct($IDKhudat, $tenkhudat, $dientich, $loaiKhuDat, $trangThai, $viTri, $dacDiemDat, $IDNongtrai)
    {
        $this->IDKhudat = $IDKhudat;
        $this->tenkhudat = $tenkhudat;
        $this->dientich = $dientich;
        $this->loaiKhuDat = $loaiKhuDat;
        $this->trangThai = $trangThai;
        $this->viTri = $viTri;
        $this->dacDiemDat = $dacDiemDat;
        $this->IDNongtrai = $IDNongtrai;
    }

    public static function getAllByNongTraiId($pdo, $nongTraiId)
    {
        $stmt = $pdo->prepare('SELECT * FROM KHUDAT WHERE IDNongtrai = ?');
        $stmt->execute([$nongTraiId]);

        $results = [];
        while ($data = $stmt->fetch()) {
            $results[] = new KhuDat(
                $data['IDKhudat'],
                $data['tenkhudat'],
                $data['dientich'],
                $data['loaikhudat'],
                $data['trangthai'],
                $data['vitri'],
                $data['dacdiemdat'],
                $data['IDNongtrai']
            );
        }
        return $results;
    }
    public static function getById($pdo, $id)
    {
        $stmt = $pdo->prepare('SELECT * FROM KHUDAT WHERE IDKhudat = ?');
        $stmt->execute([$id]);
        $data = $stmt->fetch();

        if ($data) {
            return new KhuDat(
                $data['IDKhudat'],
                $data['tenkhudat'],
                $data['dientich'],
                $data['loaikhudat'],
                $data['trangthai'],
                $data['vitri'],
                $data['dacdiemdat'],
                $data['IDNongtrai']
            );
        }
        return false;
    }

    public static function create($pdo, $tenkhudat, $dientich, $loaiKhuDat, $trangThai, $viTri, $dacDiemDat, $IDNongtrai)
    {
        $stmt = $pdo->prepare('INSERT INTO KHUDAT (tenkhudat, dientich, loaikhudat, trangthai, vitri, dacdiemdat, IDNongtrai) VALUES (?, ?, ?, ?, ?, ?, ?)');
        return $stmt->execute([$tenkhudat, $dientich, $loaiKhuDat, $trangThai, $viTri, $dacDiemDat, $IDNongtrai]);
    }
    public static function update($pdo, $id, $tenkhudat, $dientich, $loaiKhuDat, $trangThai, $viTri, $dacDiemDat)
    {
        $stmt = $pdo->prepare('UPDATE KHUDAT SET tenkhudat = ?, dientich = ?, loaikhudat = ?, trangthai = ?, vitri = ?, dacdiemdat = ? WHERE IDKhudat = ?');
        return $stmt->execute([$tenkhudat, $dientich, $loaiKhuDat, $trangThai, $viTri, $dacDiemDat, $id]);
    }
    public static function delete($pdo, $id)
    {
        $stmt = $pdo->prepare('DELETE FROM KHUDAT WHERE IDKhudat = ?');
        return $stmt->execute([$id]);
    }
}
?>