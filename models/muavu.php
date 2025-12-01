<?php
class MuaVu
{
    public $IDMuavu;
    public $tenmuavu;
    public $ngaybatdau;
    public $ngaydukien_thuhoach;
    public $trangthai;
    public $sanluong_dukien;
    public $sanluong_thucte;
    public $IDKhudat;
    public $IDNongsan;
    public $TenKhuDatParent = null;

    public function __construct($IDMuavu, $tenmuavu, $ngaybatdau, $ngaydukien_thuhoach, $trangthai, $sanluong_dukien, $sanluong_thucte, $IDKhudat, $IDNongsan)
    {
        $this->IDMuavu = $IDMuavu;
        $this->tenmuavu = $tenmuavu;
        $this->ngaybatdau = $ngaybatdau;
        $this->ngaydukien_thuhoach = $ngaydukien_thuhoach;
        $this->trangthai = $trangthai;
        $this->sanluong_dukien = $sanluong_dukien;
        $this->sanluong_thucte = $sanluong_thucte;
        $this->IDKhudat = $IDKhudat;
        $this->IDNongsan = $IDNongsan;
    }

    public static function getAll($pdo)
    {
        $stmt = $pdo->prepare('SELECT * FROM MUAVU');
        $stmt->execute();

        $results = [];
        while ($data = $stmt->fetch()) {
            $results[] = new MuaVu(
                $data['IDMuavu'],
                $data['tenmuavu'],
                $data['ngaybatdau'],
                $data['ngaydukien_thuhoach'],
                $data['trangthai'],
                $data['sanluong_dukien'],
                $data['sanluong_thucte'],
                $data['IDKhudat'],
                $data['IDNongsan']
            );
        }
        return $results;
    }

    public static function getAllByKhuDatId($pdo, $khuDatId)
    {
        $stmt = $pdo->prepare('SELECT * FROM MUAVU WHERE IDKhudat = ?');
        $stmt->execute([$khuDatId]);

        $results = [];
        while ($data = $stmt->fetch()) {
            $results[] = new MuaVu(
                $data['IDMuavu'],
                $data['tenmuavu'],
                $data['ngaybatdau'],
                $data['ngaydukien_thuhoach'],
                $data['trangthai'],
                $data['sanluong_dukien'],
                $data['sanluong_thucte'],
                $data['IDKhudat'],
                $data['IDNongsan']
            );
        }
        return $results;
    }
    
    public static function create($pdo, $tenmuavu, $ngaybatdau, $ngaydukien_thuhoach, $trangthai, $sanluong_dukien, $sanluong_thucte, $IDKhudat, $IDNongsan)
    {
        $stmt = $pdo->prepare('INSERT INTO MUAVU (tenmuavu, ngaybatdau, ngaydukien_thuhoach, trangthai, sanluong_dukien, sanluong_thucte, IDKhudat, IDNongsan) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
        return $stmt->execute([$tenmuavu, $ngaybatdau, $ngaydukien_thuhoach, $trangthai, $sanluong_dukien, $sanluong_thucte, $IDKhudat, $IDNongsan]);
    }
    public static function update($pdo, $id, $tenmuavu, $ngaybatdau, $ngaydukien_thuhoach, $trangthai, $sanluong_dukien, $sanluong_thucte)
    {
        $stmt = $pdo->prepare('UPDATE MUAVU SET tenmuavu = ?, ngaybatdau = ?, ngaydukien_thuhoach = ?, trangthai = ?, sanluong_dukien = ?, sanluong_thucte = ? WHERE IDKhudat = ?');
        return $stmt->execute([$tenmuavu, $ngaybatdau, $ngaydukien_thuhoach, $trangthai, $sanluong_dukien, $sanluong_thucte, $id]);
    }
    public static function delete($pdo, $id)
    {
        $stmt = $pdo->prepare('DELETE FROM MUAVU WHERE IDMuavu = ?');
        return $stmt->execute([$id]);
    }

    public static function countActiveByNongTraiId($pdo, $IDNongtrai) {
        $sql = "SELECT COUNT(mv.IDMuavu) 
                FROM MUAVU AS mv
                JOIN KHUDAT AS kd ON mv.IDKhudat = kd.IDKhudat
                WHERE kd.IDNongtrai = ? AND mv.trangthai = 'Đang trồng'";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$IDNongtrai]);
        return $stmt->fetchColumn() ?? 0;
    }

    public static function getUpcomingHarvests($pdo, $nongTraiId, $limit = 5) {
        $sql = "SELECT mv.tenmuavu, kd.tenkhudat, mv.ngaydukien_thuhoach
                FROM MUAVU AS mv
                JOIN KHUDAT AS kd ON mv.IDKhudat = kd.IDKhudat
                WHERE kd.IDNongtrai = ? 
                  AND mv.trangthai = 'Đang trồng' 
                  AND mv.ngaydukien_thuhoach IS NOT NULL
                ORDER BY mv.ngaydukien_thuhoach ASC
                LIMIT ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nongTraiId, $limit]);
        return $stmt->fetchAll();
    }
}
?>