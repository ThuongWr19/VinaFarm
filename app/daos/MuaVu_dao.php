<?php

require_once __DIR__ . '/../../app/models/MuaVu.php';

class MuaVuDao {
    
    public static function getAll($pdo)
    {
        $stmt = $pdo->prepare('select * from muavu');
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
        $stmt = $pdo->prepare('select * from muavu where IDKhudat = ? order by ngaybatdau desc');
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

    public static function getById($pdo, $idMuaVu)
    {
        $stmt = $pdo->prepare('select * from muavu where IDMuavu = ?');
        $stmt->execute([$idMuaVu]);
        $data = $stmt->fetch();
        if($data){
            return new MuaVu(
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
        return false;
    }

    public static function getAllByNongTraiId($pdo, $nongTraiId, $keyword = '') {
        $sql = "select mv.*, kd.tenkhudat 
                from muavu mv
                join khudat kd on mv.IDKhudat = kd.IDKhudat
                where kd.IDNongtrai = ?";
        
        $params = [$nongTraiId];
        if (!empty($keyword)) {
            $sql .= " and (mv.tenmuavu like ? or kd.tenkhudat like ?)";
            $params[] = "%$keyword%";
            $params[] = "%$keyword%";
        }
        
        $sql .= " order by mv.ngaybatdau desc";
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);

        $results = [];
        while ($data = $stmt->fetch()) {
            $muaVu = new MuaVu(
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
            $muaVu->TenKhuDatParent = $data['tenkhudat']; 
            $results[] = $muaVu;
        }
        return $results;
    }
    
    public static function checkKhuDatDangBan($pdo, $IDKhudat) {
        $stmt = $pdo->prepare("select count(*) from muavu where IDKhudat = ? and trangthai = 'Đang trồng'");
        $stmt->execute([$IDKhudat]);
        return $stmt->fetchColumn() > 0;
    }

    public static function create($pdo, $tenmuavu, $ngaybatdau, $ngaydukien_thuhoach, $trangthai, $sanluong_dukien, $sanluong_thucte, $IDKhudat, $IDNongsan)
    {
        $stmt = $pdo->prepare('insert into muavu (tenmuavu, ngaybatdau, ngaydukien_thuhoach, trangthai, sanluong_dukien, sanluong_thucte, IDKhudat, IDNongsan) values (?, ?, ?, ?, ?, ?, ?, ?)');
        $result = $stmt->execute([$tenmuavu, $ngaybatdau, $ngaydukien_thuhoach, $trangthai, $sanluong_dukien, $sanluong_thucte, $IDKhudat, $IDNongsan]);
        
        if ($result && $trangthai == 'Đang trồng') {
            $pdo->prepare("update khudat set trangthai = 'Đang canh tác' where IDKhudat = ?")->execute([$IDKhudat]);
        }
        return $result;
    }

    public static function update($pdo, $id, $tenmuavu, $ngaybatdau, $ngaydukien_thuhoach, $trangthai, $sanluong_dukien, $sanluong_thucte){
        $stmtGet = $pdo->prepare("select IDKhudat from muavu where IDMuavu = ?");
        $stmtGet->execute([$id]);
        $IDKhudat = $stmtGet->fetchColumn();

        $stmt = $pdo->prepare('update muavu set tenmuavu = ?, ngaybatdau = ?, ngaydukien_thuhoach = ?, trangthai = ?, sanluong_dukien = ?, sanluong_thucte = ? where IDMuavu = ?');
        $result = $stmt->execute([$tenmuavu, $ngaybatdau, $ngaydukien_thuhoach, $trangthai, $sanluong_dukien, $sanluong_thucte, $id]);

        if ($IDKhudat) {
            $activeCount = self::countActiveSeasons($pdo, $IDKhudat);
            
            if ($activeCount > 0) {
                $pdo->prepare("update khudat set trangthai = 'Đang canh tác' where IDKhudat = ?")->execute([$IDKhudat]);
            } else {
                $pdo->prepare("update khudat set trangthai = 'Sẵn sàng' where IDKhudat = ?")->execute([$IDKhudat]);
            }
        }
        return $result;
    }

    public static function countActiveSeasons($pdo, $IDKhudat) {
        $stmt = $pdo->prepare("select count(*) from muavu where IDKhudat = ? and trangthai = 'Đang trồng'");
        $stmt->execute([$IDKhudat]);
        return $stmt->fetchColumn();
    }
    
    public static function delete($pdo, $id)
    {
        try {
            $stmt = $pdo->prepare('delete from muavu where IDMuavu = ?');
            return $stmt->execute([$id]);
        } catch (PDOException $e) {
            if ($e->getCode() == '23000') {
                throw new Exception("Không thể xóa mùa vụ này vì đã phát sinh dữ liệu Thu hoạch hoặc Xuất vật tư. Hãy xóa phiếu liên quan trước!");
            }
            throw $e;
        }
    }

    public static function soLuongVMHoatDong($pdo, $IDNongtrai) {
        $sql = "select count(mv.IDMuavu) 
                from muavu as mv
                join khudat as kd on mv.IDKhudat = kd.IDKhudat
                where kd.IDNongtrai = ? and mv.trangthai = 'Đang trồng'";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$IDNongtrai]);
        return $stmt->fetchColumn() ?? 0;
    }

    public static function vuMuaSapThuHoach($pdo, $nongTraiId, $limit = 5) {
        $sql = "select mv.tenmuavu, kd.tenkhudat, mv.ngaydukien_thuhoach
                from muavu as mv
                join khudat as kd on mv.IDKhudat = kd.IDKhudat
                where kd.IDNongtrai = ? 
                  and mv.trangthai = 'Đang trồng' 
                  and mv.ngaydukien_thuhoach is not null
                order by mv.ngaydukien_thuhoach asc
                limit ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nongTraiId, $limit]);
        return $stmt->fetchAll();
    }

    public static function countActiveByManager($pdo, $farmId, $userId) {
        $sql = "select count(pc.IDPhanCong) as total 
                from phancong pc
                join muavu mv on pc.IDMuavu = mv.IDMuavu
                join khudat kd on mv.IDKhudat = kd.IDKhudat
                where kd.IDNongtrai = ? 
                  and pc.IDNguoidung = ? 
                  and mv.trangthai = 'Đang trồng'";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$farmId, $userId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        
        $sql2 = "select count(pc.IDPhanCong) as total 
                 from phancong pc
                 join khudat kd on pc.IDKhudat = kd.IDKhudat
                 where kd.IDNongtrai = ? 
                   and pc.IDNguoidung = ?
                   and pc.IDMuavu is null"; 
        $stmt2 = $pdo->prepare($sql2);
        $stmt2->execute([$farmId, $userId]);
        $row2 = $stmt2->fetch(PDO::FETCH_ASSOC);

        return ($row['total'] + $row2['total']);
    }

    public static function transferResponsibility($pdo, $farmId, $oldUserId, $newUserId) {
        
        $sql1 = "update phancong pc
                 inner join muavu mv on pc.IDMuavu = mv.IDMuavu
                 inner join khudat kd on mv.IDKhudat = kd.IDKhudat
                 set pc.IDNguoidung = ?
                 where kd.IDNongtrai = ? and pc.IDNguoidung = ?";
        
        $sql2 = "update phancong pc
                 inner join khudat kd on pc.IDKhudat = kd.IDKhudat
                 set pc.IDNguoidung = ?
                 where kd.IDNongtrai = ? and pc.IDNguoidung = ?";
        
        try {
            $stmt1 = $pdo->prepare($sql1);
            $r1 = $stmt1->execute([$newUserId, $farmId, $oldUserId]);

            $stmt2 = $pdo->prepare($sql2);
            $r2 = $stmt2->execute([$newUserId, $farmId, $oldUserId]);

            return $r1 && $r2;
        } catch (Exception $e) {
            return false;
        }
    }
}
?>