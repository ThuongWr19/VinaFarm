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

    public static function getAllByOwnerId($pdo, $owner_id)
    {
        $sql = "select nt.*
                from nongtrai as nt
                join nguoidung_nongtrai as un
                on nt.IDNongtrai = un.IDNongtrai
                where un.IDNguoidung = ? and un.Vaitro = 'chủ'";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$owner_id]);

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
        $sql = "(select 
                    pxn.ngayxuat as Ngay, 
                    concat(nd.hoten, ' đã xuất bán ', ctp.soluong, ' ', ns.donvitinh, ' ', ns.tennongsan) as MoTa,
                    'ban' as Loai
                from phieuxuatnongsan as pxn
                join chitietxuatnongsan as ctp on pxn.IDPhieuxuatns = ctp.IDPhieuxuatns
                join nongsan as ns on ctp.IDNongsan = ns.IDNongsan
                join nguoidung as nd on pxn.IDNguoidung = nd.IDNguoidung
                where pxn.IDNongtrai = ?
                )
                union
                (select 
                    pth.ngaythuhoach as Ngay,
                    concat(nd.hoten, ' đã thu hoạch ', cth.soluong, ' ', ns.donvitinh, ' ', ns.tennongsan) as MoTa,
                    'thuhoach' as Loai
                from phieuthuhoach as pth
                join chitietphieuthuhoach as cth on pth.IDPhieuthuhoach = cth.IDPhieuthuhoach
                join nongsan as ns on cth.IDNongsan = ns.IDNongsan
                join nguoidung as nd on pth.IDnguoidung = nd.IDNguoidung
                join muavu as mv on pth.IDMuavu = mv.IDMuavu
                join khudat as kd on mv.IDKhudat = kd.IDKhudat
                where kd.IDNongtrai = ?
                )
                union
                (select 
                    pxv.ngayxuat as Ngay,
                    concat(nd.hoten, ' đã xuất ', ctx.soluong, ' ', vt.donvi_tinh, ' ', vt.ten_vattu) as MoTa,
                    'xuat_vattu' as Loai
                from phieuxuatvattu as pxv
                join chitietxuatvattu as ctx on pxv.IDPhieuxuatvt = ctx.IDPhieuxuatvt
                join vattu as vt on ctx.IDVattu = vt.IDVattu
                join nguoidung as nd on pxv.IDNguoidung = nd.IDNguoidung
                join muavu as mv on pxv.IDMuavu = mv.IDMuavu
                join khudat as kd on mv.IDKhudat = kd.IDKhudat
                where kd.IDNongtrai = ?
                )
                union
                (select 
                    pnv.ngaynhap as Ngay,
                    concat(nd.hoten, ' đã nhập ', ctn.soluong, ' ', vt.donvi_tinh, ' ', vt.ten_vattu) as MoTa,
                    'nhap_vattu' as Loai
                from phieunhapvattu as pnv
                join chitietnhapvattu as ctn on pnv.IDPhieunhapvt = ctn.IDPhieunhapvt
                join vattu as vt on ctn.IDVattu = vt.IDVattu
                join nguoidung as nd on pnv.IDNguoidung = nd.IDNguoidung
                where pnv.IDNongtrai = ?
                )
                order by Ngay desc
                limit ?"; 
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nongTraiId, $nongTraiId, $nongTraiId, $nongTraiId, $limit]);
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