<?php
class NongTrai
{
    public $IDNongTrai;
    public $TenNongTrai;
    public $DiaChi;
    public $moTa;
    public $anhDaiDien_URL;
    public $trangThai;

    public function __construct($IDNongTrai, $TenNongTrai, $DiaChi, $moTa, $anhDaiDien_URL, $trangThai)
    {
        $this->IDNongTrai = $IDNongTrai;
        $this->TenNongTrai = $TenNongTrai;
        $this->DiaChi = $DiaChi;
        $this->moTa = $moTa;
        $this->anhDaiDien_URL = $anhDaiDien_URL;
        $this->trangThai = $trangThai;
    }
    public static function getAll($pdo)
    {
        $stmt = $pdo->query('SELECT * FROM NONGTRAI');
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
        $sql = "SELECT nt.*
                FROM NONGTRAI AS nt
                JOIN NGUOIDUNG_NONGTRAI AS un
                ON nt.IDNongtrai = un.IDNongtrai
                WHERE un.IDNguoidung = ? AND un.Vaitro = 'chủ'";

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
        $stmt = $pdo->prepare('SELECT * FROM NONGTRAI WHERE IDNongTrai = ?');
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

    public static function create($pdo, $tenNongTrai, $diaChi, $moTa, $anhDaiDien_URL, $trangThai)
    {
        $stmt = $pdo->prepare('INSERT INTO NONGTRAI (tennongtrai, diachi, mota, anhdaidien_url, trangthai) VALUES (?, ?, ?, ?, ?)');
        return $stmt->execute([$tenNongTrai, $diaChi, $moTa, $anhDaiDien_URL, $trangThai]);
    }

    public static function update($pdo, $id, $tenNongTrai, $diaChi, $moTa, $anhDaiDien_URL, $trangThai)
    {
        $stmt = $pdo->prepare('UPDATE NONGTRAI SET tennongtrai = ?, diachi = ?, mota = ?, anhdaidien = ?, trangthai = ? WHERE IDNongtrai = ?');
        return $stmt->execute([$tenNongTrai, $diaChi, $id, $moTa, $anhDaiDien_URL, $trangThai]);
    }

    public static function delete($pdo, $id)
    {
        $stmt = $pdo->prepare('DELETE FROM NONGTRAI WHERE IDNongtrai = ?');
        return $stmt->execute([$id]);
    }

    public static function getRecentActivity($pdo, $nongTraiId, $limit = 5) {
        $sql = "(SELECT 
                    pxn.ngayxuat AS Ngay, 
                    CONCAT(nd.hoten, ' đã xuất bán ', ctp.soluong, ' ', ns.donvitinh, ' ', ns.tennongsan) AS MoTa,
                    'sell' AS Loai
                FROM PHIEUXUATNONGSAN AS pxn
                JOIN CHITIETXUATNONGSAN AS ctp ON pxn.IDPhieuxuatns = ctp.IDPhieuxuatns
                JOIN NONGSAN AS ns ON ctp.IDNongsan = ns.IDNongsan
                JOIN NGUOIDUNG AS nd ON pxn.IDNguoidung = nd.IDNguoidung
                WHERE pxn.IDNongtrai = ?
                )
                UNION
                (SELECT 
                    pth.ngaythuhoach AS Ngay,
                    CONCAT(nd.hoten, ' đã thu hoạch ', cth.soluong, ' ', ns.donvitinh, ' ', ns.tennongsan) AS MoTa,
                    'harvest' AS Loai
                FROM PHIEUTHUHOACH AS pth
                JOIN CHITIETPHIEUTHUHOACH AS cth ON pth.IDPhieuthuhoach = cth.IDPhieuthuhoach
                JOIN NONGSAN AS ns ON cth.IDNongsan = ns.IDNongsan
                JOIN NGUOIDUNG AS nd ON pth.IDnguoidung = nd.IDNguoidung
                JOIN MUAVU AS mv ON pth.IDMuavu = mv.IDMuavu
                JOIN KHUDAT AS kd ON mv.IDKhudat = kd.IDKhudat
                WHERE kd.IDNongtrai = ?
                )
                UNION
                (SELECT 
                    pxv.ngayxuat AS Ngay,
                    CONCAT(nd.hoten, ' đã xuất ', ctx.soluong, ' ', vt.donvi_tinh, ' ', vt.ten_vattu) AS MoTa,
                    'use_supply' AS Loai
                FROM PHIEUXUATVATTU AS pxv
                JOIN CHITIETXUATVATTU AS ctx ON pxv.IDPhieuxuatvt = ctx.IDPhieuxuatvt
                JOIN VATTU AS vt ON ctx.IDVattu = vt.IDVattu
                JOIN NGUOIDUNG AS nd ON pxv.IDNguoidung = nd.IDNguoidung
                JOIN MUAVU AS mv ON pxv.IDMuavu = mv.IDMuavu
                JOIN KHUDAT AS kd ON mv.IDKhudat = kd.IDKhudat
                WHERE kd.IDNongtrai = ?
                )
                UNION
                (SELECT 
                    pnv.ngaynhap AS Ngay,
                    CONCAT(nd.hoten, ' đã nhập ', ctn.soluong, ' ', vt.donvi_tinh, ' ', vt.ten_vattu) AS MoTa,
                    'buy_supply' AS Loai
                FROM PHIEUNHAPVATTU AS pnv
                JOIN CHITIETNHAPVATTU AS ctn ON pnv.IDPhieunhapvt = ctn.IDPhieunhapvt
                JOIN VATTU AS vt ON ctn.IDVattu = vt.IDVattu
                JOIN NGUOIDUNG AS nd ON pnv.IDNguoidung = nd.IDNguoidung
                WHERE pnv.IDNongtrai = ?
                )
                ORDER BY Ngay DESC
                LIMIT ?";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nongTraiId, $nongTraiId, $nongTraiId, $nongTraiId, $limit]);
        return $stmt->fetchAll();
    }
}
?>