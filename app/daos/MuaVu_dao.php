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
        $stmt = $pdo->prepare('select * from muavu where IDKhudat = ?');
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

    public static function getAllByNongTraiId($pdo, $nongTraiId) {
        $sql = "select mv.*, kd.tenkhudat 
                from muavu mv
                join khudat kd on mv.IDKhudat = kd.IDKhudat
                where kd.IDNongtrai = ?
                order by mv.ngaybatdau desc";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nongTraiId]);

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
    
    public static function create($pdo, $tenmuavu, $ngaybatdau, $ngaydukien_thuhoach, $trangthai, $sanluong_dukien, $sanluong_thucte, $IDKhudat, $IDNongsan)
    {
        $stmt = $pdo->prepare('insert into muavu (tenmuavu, ngaybatdau, ngaydukien_thuhoach, trangthai, sanluong_dukien, sanluong_thucte, IDKhudat, IDNongsan) values (?, ?, ?, ?, ?, ?, ?, ?)');
        return $stmt->execute([$tenmuavu, $ngaybatdau, $ngaydukien_thuhoach, $trangthai, $sanluong_dukien, $sanluong_thucte, $IDKhudat, $IDNongsan]);
    }

    public static function update($pdo, $id, $tenmuavu, $ngaybatdau, $ngaydukien_thuhoach, $trangthai, $sanluong_dukien, $sanluong_thucte){
        $stmt = $pdo->prepare('update muavu set tenmuavu = ?, ngaybatdau = ?, ngaydukien_thuhoach = ?, trangthai = ?, sanluong_dukien = ?, sanluong_thucte = ? where IDMuavu = ?');
        return $stmt->execute([$tenmuavu, $ngaybatdau, $ngaydukien_thuhoach, $trangthai, $sanluong_dukien, $sanluong_thucte, $id]);
    }
    
    // Đã sửa để fix lỗi Foreign Key (1451)
    public static function delete($pdo, $id)
    {
        // 1. Xóa các Phiếu thu hoạch liên quan
        $stmtPTH = $pdo->prepare('delete from phieuthuhoach where IDMuavu = ?');
        $stmtPTH->execute([$id]);

        // 2. Xóa các Phân công công việc liên quan
        $stmtPC = $pdo->prepare('delete from phancong where IDMuavu = ?');
        $stmtPC->execute([$id]);

        // 3. [MỚI] Xóa các Phiếu xuất vật tư liên quan (Nguyên nhân gây lỗi 1451)
        // Lưu ý: Việc xóa này sẽ làm mất lịch sử sử dụng vật tư của mùa vụ này.
        $stmtPXV = $pdo->prepare('delete from phieuxuatvattu where IDMuavu = ?');
        $stmtPXV->execute([$id]);

        // 4. Sau khi sạch dữ liệu liên quan, mới xóa Mùa vụ
        $stmt = $pdo->prepare('delete from muavu where IDMuavu = ?');
        return $stmt->execute([$id]);
    }

    public static function soLuongVMHoatDong($pdo, $IDNongtrai) {
        $sql = "select COUNT(mv.IDMuavu) 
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
}
?>