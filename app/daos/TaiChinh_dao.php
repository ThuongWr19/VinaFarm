<?php
class TaiChinhDao{
    private $pdo;
    public function __construct($pdo) { $this->pdo = $pdo; }
    public static function tienTong30Ngay($pdo, $nongTraiId, $loai) {
        if ($loai === 'Thu') {
            $table = 'phieuxuatnongsan';
            $dateCol = 'ngayxuat';
        } elseif ($loai === 'Chi') {
            $table = 'phieunhapvattu';
            $dateCol = 'ngaynhap';
        } else {
            return 0;
        }

        $sql = "select SUM(sotien) from (
                    select dathanhtoan as sotien 
                    from $table 
                    where idnongtrai = ? and $dateCol >= DATE_SUB(NOW(), INTERVAL 30 DAY)
                    
                    union all
                    select sotien 
                    from thuchi_khac 
                    where idnongtrai = ? and loaiphieu = ? and ngaylap >= DATE_SUB(NOW(), INTERVAL 30 DAY)
                ) as t";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nongTraiId, $nongTraiId, $loai]);
        
        return $stmt->fetchColumn() ?? 0;
    }

    public static function tienTong6THang($pdo, $nongTraiId, $loai) {
        if ($loai === 'Thu') {
            $tableName = 'phieuxuatnongsan';
            $dateCol = 'ngayxuat';
        } elseif ($loai === 'Chi') {
            $tableName = 'phieunhapvattu';
            $dateCol = 'ngaynhap';
        } else {
            return [];
        }

        $sql = "select 
                    YEAR(ngay) as Nam, 
                    MONTH(ngay) as Thang, 
                    SUM(sotien) as TongTien
                from (
                    select $dateCol as ngay, dathanhtoan as sotien 
                    from $tableName 
                    where idnongtrai = ? and $dateCol >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
                    
                    union all
                    
                    select ngaylap as ngay, sotien 
                    from thuchi_khac 
                    where idnongtrai = ? and loaiphieu = ? and ngaylap >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
                ) as t
                GROUP BY YEAR(ngay), MONTH(ngay)
                ORDER BY Nam, Thang";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nongTraiId, $nongTraiId, $loai]);
        
        return $stmt->fetchAll();
    }

    public static function getDuLieuTaiChinh($pdo, $farmId) {
        if (!$farmId) return [];
        
        $sql = "
            select ngayxuat as ngay, dathanhtoan as sotien, ghichu as diengiai, 'Thu' as loai, 'Bán hàng' as phanloai 
            from phieuxuatnongsan where idnongtrai = ? and dathanhtoan > 0
            
            union all
            
            select ngaynhap as ngay, dathanhtoan as sotien, ghichu as diengiai, 'Chi' as loai, 'Nhập kho' as phanloai 
            from phieunhapvattu where idnongtrai = ? and dathanhtoan > 0
            
            union all
            
            select ngaylap as ngay, sotien, lydo as diengiai, loaiphieu as loai, 'Khác' as phanloai 
            from thuchi_khac where idnongtrai = ?
            
            order by ngay desc
        ";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$farmId, $farmId, $farmId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC); 
    }

    public static function thongKe6Thang($pdo, $nongTraiId, $loai) {
    if ($loai === 'Thu') {
        $tableName = 'phieuxuatnongsan'; 
        $dateCol = 'ngayxuat';
    } elseif ($loai === 'Chi') {
        $tableName = 'phieunhapvattu'; 
        $dateCol = 'ngaynhap';
    } else {
        return []; 
    }

    $sql = "select 
                YEAR(ngay) as Nam, 
                MONTH(ngay) as Thang, 
                SUM(sotien) as TongTien
            from (
                select $dateCol as ngay, dathanhtoan as sotien 
                from $tableName 
                where idnongtrai = ? and $dateCol >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
                
                union all
                
                select ngaylap as ngay, sotien 
                from thuchi_khac 
                where idnongtrai = ? and loaiphieu = ? and ngaylap >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
            ) as T
            group by YEAR(ngay), MONTH(ngay)
            order by Nam, Thang";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$nongTraiId, $nongTraiId, $loai]);
    
    return $stmt->fetchAll();
}
}
?>