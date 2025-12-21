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

    public static function create($pdo, $ngaythuhoach, $nguoiDungId, $muaVuId, $idNongSan, $soLuong, $loai, $ghichu)
    {
        $sql = "INSERT INTO phieuthuhoach (ngaythuhoach, IDnguoidung, IDMuavu, IDNongsan, soluong, loai, ghichu) 
                VALUES (?, ?, ?, ?, ?, ?, ?)";

        $stmt = $pdo->prepare($sql);
        // Execute với đầy đủ tham số
        $success = $stmt->execute([$ngaythuhoach, $nguoiDungId, $muaVuId, $idNongSan, $soLuong, $loai, $ghichu]);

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