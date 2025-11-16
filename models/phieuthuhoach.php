<?php
class PhieuThuHoach
{
    public $IDPhieuthuhoach;
    public $ngaythuhoach;
    public $IDnguoidung;
    public $IDMuavu;
    public $ghichu;

    public function __construct($IDPhieuthuhoach, $ngaythuhoach, $IDnguoidung, $IDMuavu, $ghichu)
    {
        $this->IDPhieuthuhoach = $IDPhieuthuhoach;
        $this->ngaythuhoach = $ngaythuhoach;
        $this->IDnguoidung = $IDnguoidung;
        $this->IDMuavu = $IDMuavu;
        $this->ghichu = $ghichu;
    }

    public static function getAllByMuaVuId($pdo, $muaVuId)
    {
        $stmt = $pdo->prepare('SELECT * FROM PHIEUTHUHOACH WHERE IDMuavu = ? ORDER BY ngaythuhoach DESC');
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
        $stmt = $pdo->prepare('SELECT * FROM PHIEUTHUHOACH WHERE IDPhieuthuhoach = ?');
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
        $sql = "INSERT INTO PHIEUTHUHOACH (ngaythuhoach, IDnguoidung, IDMuavu, ghichu) 
                VALUES (?, ?, ?, ?)";

        $stmt = $pdo->prepare($sql);
        $success = $stmt->execute([$ngaythuhoach, $nguoiDungId, $muaVuId, $ghichu]);

        if ($success) {
            return $pdo->lastInsertId();
        }
        return false;
    }

    public static function update($pdo, $id, $ngaythuhoach, $ghichu)
    {
        $stmt = $pdo->prepare('UPDATE PHIEUTHUHOACH SET ngaythuhoach = ?, ghichu = ? WHERE IDPhieuthuhoach = ?');
        return $stmt->execute([$ngaythuhoach, $ghichu, $id]);
    }

    public static function delete($pdo, $id)
    {
        $stmt = $pdo->prepare('DELETE FROM PHIEUTHUHOACH WHERE IDPhieuthuhoach = ?');
        return $stmt->execute([$id]);
    }
}
?>