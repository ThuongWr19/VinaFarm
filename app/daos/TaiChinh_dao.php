<?php
class TaiChinhDao {
  private $pdo;
  public function __construct($pdo) {
    $this->pdo = $pdo;
  }

  public static function create($pdo, $ngaylap, $loaiphieu, $phanloai, $sotien, $lydo, $nguoi_lien_quan, $idnongtrai, $idnguoidung) {
    $sql = "insert into taichinh (ngaylap, loaiphieu, phanloai, sotien, lydo, nguoi_lien_quan, idnongtrai, idnguoidung) 
                values (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([$ngaylap, $loaiphieu, $phanloai, $sotien, $lydo, $nguoi_lien_quan, $idnongtrai, $idnguoidung]);
  }

  public static function delete($pdo, $id, $nongtraiid) {
    $stmt = $pdo->prepare("delete from taichinh where idphieu = ? and idnongtrai = ?");
    return $stmt->execute([$id, $nongtraiid]);
  }

  // --- HÀM MỚI: Xóa dòng tài chính dựa trên thuộc tính (Dùng khi xóa phiếu xuất kho) ---
  public static function deleteByAttributes($pdo, $idnongtrai, $sotien, $ngaylap, $lydoLike) {
    $sql = "DELETE FROM taichinh 
            WHERE idnongtrai = ? 
            AND sotien = ? 
            AND ngaylap = ? 
            AND lydo LIKE ? 
            LIMIT 1";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([$idnongtrai, $sotien, $ngaylap, "%$lydoLike%"]);
  }
  // -----------------------------------------------------------------------------------

  public static function update($pdo, $id, $ngaylap, $loaiphieu, $phanloai, $sotien, $lydo, $nguoi_lien_quan, $idnongtrai) {
    $sql = "update taichinh set ngaylap=?, loaiphieu=?, phanloai=?, sotien=?, lydo=?, nguoi_lien_quan=? 
                where idphieu=? and idnongtrai=?";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([$ngaylap, $loaiphieu, $phanloai, $sotien, $lydo, $nguoi_lien_quan, $id, $idnongtrai]);
  }

  public static function getById($pdo, $id) {
    $stmt = $pdo->prepare("select * from taichinh where idphieu = ?");
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_OBJ);
  }

  public static function getDuLieuTaiChinh($pdo, $farmid) {
    if (!$farmid)
      return [];

    $sql = "select idphieu as id, ngaylap as ngay, sotien, lydo, loaiphieu, 
                       phanloai, nguoi_lien_quan
                from taichinh 
                where idnongtrai = ?
                order by ngay desc";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$farmid]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
  }

  public static function thongKe6Thang($pdo, $nongtraiid, $loai) {
    if ($loai === 'Thu') {
      $table = 'phieuxuatnongsan';
      $datecol = 'ngayxuat';
    }
    elseif ($loai === 'Chi') {
      $table = 'phieunhapvattu';
      $datecol = 'ngaynhap';
    }
    else {
      return [];
    }

    $sql = "select 
                    year(ngay) as Nam, 
                    month(ngay) as Thang, 
                    sum(sotien) as TongTien
                from (
                    select $datecol as ngay, dathanhtoan as sotien 
                    from $table 
                    where idnongtrai = ? and $datecol >= date_sub(now(), interval 6 month)
                    
                    union all
                    
                    select ngaylap as ngay, sotien 
                    from taichinh 
                    where idnongtrai = ? and loaiphieu = ? and ngaylap >= date_sub(now(), interval 6 month)
                ) as t
                group by year(ngay), month(ngay)
                order by nam, thang";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$nongtraiid, $nongtraiid, $loai]);

    return $stmt->fetchAll();
  }
}
?>