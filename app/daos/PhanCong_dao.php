<?php
require_once __DIR__ . '/../models/PhanCong.php';

class PhanCongDao {
    
    public static function getAllByUser($pdo, $userId) {
        $sql = "select pc.*, kd.tenkhudat, mv.tenmuavu 
                from phancong pc
                left join khudat kd on pc.IDKhudat = kd.IDKhudat
                left join muavu mv on pc.IDMuavu = mv.IDMuavu
                where pc.IDNguoidung = ?
                order by pc.NgayPhanCong desc";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$userId]);
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function create($pdo, $idUser, $idDat, $idVu, $task, $date) {
        $sql = "insert into phancong (IDNguoidung, IDKhudat, IDMuavu, NhiemVu, NgayPhanCong, TrangThai) 
                values (?, ?, ?, ?, ?, 'Chưa thực hiện')";
        
        $idDat = !empty($idDat) ? $idDat : null;
        $idVu = !empty($idVu) ? $idVu : null;

        $stmt = $pdo->prepare($sql);
        return $stmt->execute([$idUser, $idDat, $idVu, $task, $date]);
    }

    public static function delete($pdo, $id) {
        $stmt = $pdo->prepare("delete from phancong where IDPhanCong = ?");
        return $stmt->execute([$id]);
    }
}
?>