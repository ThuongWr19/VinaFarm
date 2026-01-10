<?php
require_once __DIR__ . '/../models/PhieuThuHoach.php';

class PhieuThuHoach_dao {
    

    public static function getAllByNongTraiId($pdo, $farmId, $keyword = '') {
        $sql = "select p.*, mv.tenmuavu, u.hoten as NguoiThuHoach, ns.tennongsan, ns.donvitinh
                from phieuthuhoach p
                join muavu mv on p.IDMuavu = mv.IDMuavu
                join khudat kd on mv.IDKhudat = kd.IDKhudat
                left join nguoidung u on p.IDnguoidung = u.IDNguoidung
                left join nongsan ns on p.IDNongsan = ns.IDNongsan
                where kd.IDNongtrai = ?";
                
        $params = [$farmId];
        if (!empty($keyword)) {
            $sql .= " and (mv.tenmuavu like ? or ns.tennongsan like ? or u.hoten like ?)";
            $params[] = "%$keyword%";
            $params[] = "%$keyword%";
            $params[] = "%$keyword%";
        }

        $sql .= " order by p.ngaythuhoach desc";
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }
    public static function getHistoryByMuaVuId($pdo, $idMuavu) {
        $sql = "select p.*, u.hoten as NguoiThuHoach
                from phieuthuhoach p
                left join nguoidung u on p.IDnguoidung = u.IDNguoidung
                where p.IDMuavu = ?
                order by p.ngaythuhoach desc, p.IDPhieuthuhoach desc";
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
        $sql = "insert into phieuthuhoach (ngaythuhoach, IDnguoidung, IDMuavu, IDNongsan, soluong, loai, ghichu) 
                values (?, ?, ?, ?, ?, ?, ?)";

        $stmt = $pdo->prepare($sql);
        $success = $stmt->execute([$ngaythuhoach, $nguoiDungId, $muaVuId, $idNongSan, $soLuong, $loai, $ghichu]);

        if ($success) {
            return $pdo->lastInsertId();
        }
        return false;
    }
}
?>