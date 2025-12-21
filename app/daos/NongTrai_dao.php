<?php
require_once __DIR__ . '/../../app/models/NongTrai.php';
require_once __DIR__ . '/../../app/daos/NguoiDung_dao.php';
require_once __DIR__ . '/../controllers/TaiChinhController.php';

class NongTraiDao {
    public static function getAll($pdo){
        $stmt = $pdo->query('select * from nongtrai');
        $results = [];
        while ($data = $stmt->fetch()) {
            $results[] = new NongTrai(
                $data['IDNongtrai'],
                $data['tennongtrai'],
                $data['diachi'],
                $data['mota'],
                $data['anhdaidien_url'],
                $data['trangthai']
            );
        }
        return $results;
    }

    // public static function getAllByOwnerId($pdo, $owner_id)
    // {
    //     $sql = "select nt.*
    //             from nongtrai as nt
    //             join nguoidung_nongtrai as un
    //             on nt.IDNongtrai = un.IDNongtrai
    //             where un.IDNguoidung = ? and un.Vaitro = 'chủ'";

    //     $stmt = $pdo->prepare($sql);
    //     $stmt->execute([$owner_id]);

    //     $results = [];
    //     while ($data = $stmt->fetch()) {
    //         $results[] = new NongTrai(
    //             $data['IDNongtrai'],
    //             $data['tennongtrai'],
    //             $data['diachi'],
    //             $data['mota'],
    //             $data['anhdaidien_url'],
    //             $data['trangthai']
    //         );
    //     }
    //     return $results;
    // }
    public static function getAllByUserId($pdo, $user_id)
    {
        // Lấy thêm cột un.Vaitro as UserRole để biết vai trò của user trong farm đó
        $sql = "select nt.*, un.Vaitro as UserRole
                from nongtrai as nt
                join nguoidung_nongtrai as un
                on nt.IDNongtrai = un.IDNongtrai
                where un.IDNguoidung = ?";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$user_id]);

        $results = [];
        while ($data = $stmt->fetch()) {
            $farm = new NongTrai(
                $data['IDNongtrai'],
                $data['tennongtrai'],
                $data['diachi'],
                $data['mota'],
                $data['anhdaidien_url'],
                $data['trangthai']
            );
            // Gán thêm thuộc tính động UserRole để dùng bên View
            $farm->UserRole = $data['UserRole'];
            $results[] = $farm;
        }
        return $results;
    }

    public static function getById($pdo, $id)
    {
        $stmt = $pdo->prepare('select * from nongtrai where IDNongTrai = ?');
        $stmt->execute([$id]);
        $data = $stmt->fetch();

        if ($data) {
            return new NongTrai(
                $data['IDNongtrai'],
                $data['tennongtrai'],
                $data['diachi'],
                $data['mota'],
                $data['anhdaidien_url'],
                $data['trangthai']
            );
        }
        return false;
    }

    public static function create($pdo, $TenNongTrai, $DiaChi, $moTa, $anhDaiDien_URL, $trangThai = 'hoạt động')
    {
        $sql = 'insert into nongtrai (tennongtrai, diachi, mota, anhdaidien_url, trangthai) values (?, ?, ?, ?, ?)';
        $stmt = $pdo->prepare($sql);
        
        if ($stmt->execute([$TenNongTrai, $DiaChi, $moTa, $anhDaiDien_URL, $trangThai])) {
            return $pdo->lastInsertId(); 
        }
        return false;
    }

    public static function update($pdo, $id, $TenNongTrai, $DiaChi, $moTa, $anhDaiDien_URL, $trangThai)
    {
        $sql = 'update nongtrai set tennongtrai = ?, diachi = ?, mota = ?, anhdaidien_url = ?, trangthai = ? where IDNongtrai = ?';
        
        $stmt = $pdo->prepare($sql);
        
        return $stmt->execute([
            $TenNongTrai,     
            $DiaChi,            
            $moTa,              
            $anhDaiDien_URL,    
            $trangThai,     
            $id 
        ]);
    }

    public static function delete($pdo, $id)
    {
        $stmt = $pdo->prepare('delete from nongtrai where IDNongtrai = ?');
        return $stmt->execute([$id]);
    }

    public static function hoatDongGanDay($pdo, $nongTraiId, $limit = 5) {
        $limit = (int)$limit;

        $sql = "
            (SELECT 
                pxn.ngayxuat as Ngay, 
                CONCAT(nd.hoten, ' đã xuất bán ', pxn.soluong, ' ', ns.donvitinh, ' ', ns.tennongsan) as MoTa,
                'ban' as Loai
            FROM phieuxuatnongsan as pxn
            JOIN nongsan as ns ON pxn.IDNongsan = ns.IDNongsan
            JOIN nguoidung as nd ON pxn.IDNguoidung = nd.IDNguoidung
            WHERE pxn.IDNongtrai = ?)
            
            UNION
            
            (SELECT 
                pth.ngaythuhoach as Ngay,
                CONCAT(nd.hoten, ' đã thu hoạch ', pth.soluong, ' ', ns.donvitinh, ' ', ns.tennongsan) as MoTa,
                'thuhoach' as Loai
            FROM phieuthuhoach as pth
            JOIN nongsan as ns ON pth.IDNongsan = ns.IDNongsan
            JOIN nguoidung as nd ON pth.IDnguoidung = nd.IDNguoidung
            JOIN muavu as mv ON pth.IDMuavu = mv.IDMuavu
            JOIN khudat as kd ON mv.IDKhudat = kd.IDKhudat
            WHERE kd.IDNongtrai = ?)
            
            UNION
            
            (SELECT 
                pxv.ngayxuat as Ngay,
                CONCAT(nd.hoten, ' đã xuất ', pxv.soluong, ' ', vt.donvi_tinh, ' ', vt.ten_vattu) as MoTa,
                'xuat_vattu' as Loai
            FROM phieuxuatvattu as pxv
            JOIN vattu as vt ON pxv.IDVattu = vt.IDVattu
            JOIN nguoidung as nd ON pxv.IDNguoidung = nd.IDNguoidung
            JOIN muavu as mv ON pxv.IDMuavu = mv.IDMuavu
            JOIN khudat as kd ON mv.IDKhudat = kd.IDKhudat
            WHERE kd.IDNongtrai = ?)
            
            UNION
            
            (SELECT 
                pnv.ngaynhap as Ngay,
                CONCAT(nd.hoten, ' đã nhập ', pnv.soluong, ' ', vt.donvi_tinh, ' ', vt.ten_vattu) as MoTa,
                'nhap_vattu' as Loai
            FROM phieunhapvattu as pnv
            JOIN vattu as vt ON pnv.IDVattu = vt.IDVattu
            JOIN nguoidung as nd ON pnv.IDNguoidung = nd.IDNguoidung
            WHERE pnv.IDNongtrai = ?)
            
            ORDER BY Ngay DESC
            LIMIT $limit"; 
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nongTraiId, $nongTraiId, $nongTraiId, $nongTraiId]);
        
        return $stmt->fetchAll();
    }

    public static function demSoLuongNV($pdo, $IDNongtrai) {
        $sql = "select count(IDNguoidung) 
                from nguoidung_nongtrai 
                where IDNongtrai = ?";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$IDNongtrai]);
        return $stmt->fetchColumn() ?? 0;
    }

    public static function loiNhuan30Ngay($pdo, $nongTraiId) {
        $stmtThu = $pdo->prepare("select sum(val) from (
            select dathanhtoan as val from phieuxuatnongsan where idnongtrai = ? and ngayxuat >= date_sub(now(), interval 30 day)
            union all
            select sotien as val from taichinh where idnongtrai = ? and loaiphieu = 'Thu' and ngaylap >= date_sub(now(), interval 30 day)
        ) as t");
        $stmtThu->execute([$nongTraiId, $nongTraiId]);
        $tongThu = $stmtThu->fetchColumn() ?? 0;

        $stmtChi = $pdo->prepare("select sum(val) from (
            select dathanhtoan as val from phieunhapvattu where idnongtrai = ? and ngaynhap >= date_sub(now(), interval 30 day)
            union all
            select sotien as val from taichinh where idnongtrai = ? and loaiphieu = 'Chi' and ngaylap >= date_sub(now(), interval 30 day)
        ) as t");
        $stmtChi->execute([$nongTraiId, $nongTraiId]);
        $tongChi = $stmtChi->fetchColumn() ?? 0;

        // tính lợi nhuận ròng
        $loiNhuan = $tongThu - $tongChi;
        $color = $loiNhuan >= 0 ? '#3e5f44' : '#f44336';
        $dau = $loiNhuan > 0 ? '+' : '';
        
        return "<p style='color: $color; font-weight: bold;'>$dau" . number_format($loiNhuan) . " đ</p>";
    }
}

?>