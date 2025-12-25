<?php
require_once __DIR__ . '/../models/PhieuThuHoach.php';

class PhieuThuHoach_dao {
    

    public static function getAllByNongTraiId($pdo, $farmId) {
        $sql = "SELECT p.*, mv.tenmuavu, u.hoten as NguoiThuHoach, ns.tennongsan, ns.donvitinh
                FROM phieuthuhoach p
                JOIN muavu mv ON p.IDMuavu = mv.IDMuavu
                JOIN khudat kd ON mv.IDKhudat = kd.IDKhudat
                LEFT JOIN nguoidung u ON p.IDnguoidung = u.IDNguoidung
                LEFT JOIN nongsan ns ON p.IDNongsan = ns.IDNongsan
                WHERE kd.IDNongtrai = ?
                ORDER BY p.ngaythuhoach DESC, p.IDPhieuthuhoach DESC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$farmId]);
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }
    public static function getHistoryByMuaVuId($pdo, $idMuavu) {
        $sql = "SELECT p.*, u.hoten as NguoiThuHoach
                FROM phieuthuhoach p
                LEFT JOIN nguoidung u ON p.IDnguoidung = u.IDNguoidung
                WHERE p.IDMuavu = ?
                ORDER BY p.ngaythuhoach DESC, p.IDPhieuthuhoach DESC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$idMuavu]);
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    public static function getAllByMuaVuId($pdo, $muaVuId)
    {
        $stmt = $pdo->prepare('select * from phieuthuhoach where IDMuavu = ? order by ngaythuhoach desc');
        $stmt->execute([$muaVuId]);

        $results = [];
        while ($data = $stmt->fetch()) {
            $results[] = new PhieuThuHoach(
                $data['IDPhieuthuhoach'],
                $data['ngaythuhoach'],
                $data['IDnguoidung'],
                $data['IDMuavu'],
                $data['ghichu']
            );
        }
        return $results;
    }

    public static function getById($pdo, $id)
    {
        $stmt = $pdo->prepare('select * from phieuthuhoach where IDPhieuthuhoach = ?');
        $stmt->execute([$id]);
        $data = $stmt->fetch();

        if ($data) {
            return new PhieuThuHoach(
                $data['IDPhieuthuhoach'],
                $data['ngaythuhoach'],
                $data['IDnguoidung'],
                $data['IDMuavu'],
                $data['ghichu']
            );
        }
        return false;
    }

    public static function create($pdo, $ngaythuhoach, $nguoiDungId, $muaVuId, $idNongSan, $soLuong, $loai, $ghichu)
    {
        $sql = "INSERT INTO phieuthuhoach (ngaythuhoach, IDnguoidung, IDMuavu, IDNongsan, soluong, loai, ghichu) 
                VALUES (?, ?, ?, ?, ?, ?, ?)";

        $stmt = $pdo->prepare($sql);
        $success = $stmt->execute([$ngaythuhoach, $nguoiDungId, $muaVuId, $idNongSan, $soLuong, $loai, $ghichu]);

        if ($success) {
            return $pdo->lastInsertId();
        }
        return false;
    }
}
?>