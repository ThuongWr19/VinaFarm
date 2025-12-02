<?php
class PhieuThuHoach_dao{
    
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

    public static function create($pdo, $ngaythuhoach, $nguoiDungId, $muaVuId, $ghichu)
    {
        $sql = "insert into phieuthuhoach (ngaythuhoach, IDnguoidung, IDMuavu, ghichu) 
                values (?, ?, ?, ?)";

        $stmt = $pdo->prepare($sql);
        $success = $stmt->execute([$ngaythuhoach, $nguoiDungId, $muaVuId, $ghichu]);

        if ($success) {
            return $pdo->lastInsertId();
        }
        return false;
    }

    public static function update($pdo, $id, $ngaythuhoach, $ghichu)
    {
        $stmt = $pdo->prepare('update phieuthuhoach set ngaythuhoach = ?, ghichu = ? where IDPhieuthuhoach = ?');
        return $stmt->execute([$ngaythuhoach, $ghichu, $id]);
    }

    public static function delete($pdo, $id)
    {
        $stmt = $pdo->prepare('delete from phieuthuhoach where IDPhieuthuhoach = ?');
        return $stmt->execute([$id]);
    }
}
?>