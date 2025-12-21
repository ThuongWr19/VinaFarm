<?php
require_once __DIR__ . '/../models/KhuDat.php';
class KhuDatDao{
    
    public static function getAllByNongTraiId($pdo, $nongTraiId)
    {
        $stmt = $pdo->prepare('select * from khudat where IDNongtrai = ?');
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
        $stmt = $pdo->prepare('select * from khudat where IDKhudat = ?');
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
        $stmt = $pdo->prepare('insert into khudat (tenkhudat, dientich, loaikhudat, trangthai, vitri, dacdiemdat, IDNongtrai) VALUES (?, ?, ?, ?, ?, ?, ?)');
        return $stmt->execute([$tenkhudat, $dientich, $loaiKhuDat, $trangThai, $viTri, $dacDiemDat, $IDNongtrai]);
    }
    public static function update($pdo, $id, $tenkhudat, $dientich, $loaiKhuDat, $trangThai, $viTri, $dacDiemDat)
    {
        $stmt = $pdo->prepare('update khudat 
                                set tenkhudat = ?, dientich = ?, loaikhudat = ?, 
                                    trangthai = ?, vitri = ?, dacdiemdat = ? 
                                where IDKhudat = ?');

        return $stmt->execute([$tenkhudat, $dientich, $loaiKhuDat, 
                                $trangThai, $viTri, $dacDiemDat, 
                                $id]);
    }
    public static function delete($pdo, $id)
    {
        $stmt = $pdo->prepare('delete from khudat where IDKhudat = ?');
        return $stmt->execute([$id]);
    }

    public static function updateTrangThai($pdo, $id, $trangThai)
    {
        $stmt = $pdo->prepare('update khudat set trangthai = ? where IDKhudat = ?');
        return $stmt->execute([$trangThai, $id]);
    }
}

?>