<?php
require_once __DIR__ . '/../models/KhuDat.php';
class KhuDatDao{
    
    public static function getAllByNongTraiId($pdo, $nongTraiId, $keyword = ''){
        $sql = "select * from khudat where IDNongtrai = ?";
        $params = [$nongTraiId];

        if (!empty($keyword)) {
            $sql .= " and (tenkhudat like ? or vitri like ? or loaikhudat like ?)";
            $params[] = "%$keyword%";
            $params[] = "%$keyword%";
            $params[] = "%$keyword%";
        }

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        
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
        $stmt = $pdo->prepare('insert into khudat (tenkhudat, dientich, loaikhudat, trangthai, vitri, dacdiemdat, IDNongtrai) values (?, ?, ?, ?, ?, ?, ?)');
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
        try {
            $stmt = $pdo->prepare('delete from khudat where IDKhudat = ?');
            return $stmt->execute([$id]);
        } catch (PDOException $e) {
            if ($e->getCode() == '23000') {
                throw new Exception("Không thể xóa khu đất này vì đang có mùa vụ canh tác hoặc lịch sử mùa vụ. Vui lòng xóa các mùa vụ liên quan trước!");
            }
            throw $e;
        }
    }

    public static function updateTrangThai($pdo, $id, $trangThai)
    {
        $stmt = $pdo->prepare('update khudat set trangthai = ? where IDKhudat = ?');
        return $stmt->execute([$trangThai, $id]);
    }
}
?>