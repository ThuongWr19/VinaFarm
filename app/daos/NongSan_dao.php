<?php 
require_once __DIR__ . '/../models/NongSan.php';

class NongSanDao{
    public static function getAll($pdo)
    {
        // THÊM: WHERE trangthai = 'Hoạt động'
        $stmt = $pdo->query("SELECT * FROM nongsan WHERE trangthai = 'Hoạt động'");
        $results = [];
        while ($data = $stmt->fetch()) {
            // ... (Phần map dữ liệu giữ nguyên như cũ) ...
            $results[] = new NongSan(
                $data['IDNongsan'],
                $data['tennongsan'], // Lưu ý kiểm tra đúng tên cột trong DB của bạn
                $data['donvitinh'],
                $data['mota'],
                $data['anhdaidien_url']
            );
        }
        return $results;
    }

    public static function getById($pdo, $id)
    {
        $stmt = $pdo->prepare('select * from nongsan WHERE IDNongsan = ?');
        $stmt->execute([$id]);
        $data = $stmt->fetch();

        if ($data) {
            return new NongSan(
                $data['IDNongsan'],
                $data['tennongsan'],
                $data['donvitinh'],
                $data['mota'],
                $data['anhdaidien_url']
            );
        }
        return null;
    }

    public static function create($pdo, $tenNongSan, $donViTinh, $moTa, $anhDaiDien_URL)
    {
        $sql = 'insert into nongsan (tennongsan, donvitinh, mota, anhdaidien_url) values (?, ?, ?, ?)';
        $stmt = $pdo->prepare($sql);
        return $stmt->execute([$tenNongSan, $donViTinh, $moTa, $anhDaiDien_URL]);
    }

    public static function update($pdo, $id, $tenNongSan, $donViTinh, $moTa, $anhDaiDien_URL)
    {
        $sql = 'update nongsan set tennongsan = ?, donvitinh = ?, mota = ?, anhdaidien_url = ? where IDNongsan = ?';
        $stmt = $pdo->prepare($sql);
        return $stmt->execute([$tenNongSan, $donViTinh, $moTa, $anhDaiDien_URL, $id]);
    }

    // Đã cập nhật: Xóa dữ liệu liên quan trước khi xóa nông sản
    // public static function delete($pdo, $id)
    // {
    //     // 1. Xóa chi tiết xuất bán (chitietxuatnongsan)
    //     $stmt1 = $pdo->prepare('delete from chitietxuatnongsan where idnongsan = ?');
    //     $stmt1->execute([$id]);

    //     // 2. Xóa tồn kho (kho_nongsan)
    //     $stmt2 = $pdo->prepare('delete from kho_nongsan where IDNongsan = ?');
    //     $stmt2->execute([$id]);

    //     // 3. Xóa phiếu thu hoạch liên quan trực tiếp đến nông sản
    //     $stmt3 = $pdo->prepare('delete from phieuthuhoach where IDNongsan = ?');
    //     $stmt3->execute([$id]);

    //     // 4. Xử lý xóa Mùa vụ (Muavu) có trồng nông sản này
    //     // Mùa vụ lại có con là Phân công (Phancong) và Phiếu thu hoạch (theo IDMuavu), nên phải xóa con trước.
        
    //     // Lấy danh sách ID các mùa vụ liên quan
    //     $stmtGetMV = $pdo->prepare('select IDMuavu from muavu where IDNongsan = ?');
    //     $stmtGetMV->execute([$id]);
    //     $muavuIds = $stmtGetMV->fetchAll(PDO::FETCH_COLUMN);

    //     if (!empty($muavuIds)) {
    //         // Tạo chuỗi tham số cho câu lệnh IN (?,?,?)
    //         $placeholders = implode(',', array_fill(0, count($muavuIds), '?'));

    //         // 4a. Xóa Phân công thuộc các mùa vụ này
    //         $stmtDelPC = $pdo->prepare("delete from phancong where IDMuavu IN ($placeholders)");
    //         $stmtDelPC->execute($muavuIds);

    //         // 4b. Xóa Phiếu thu hoạch thuộc các mùa vụ này (nếu chưa xóa hết ở bước 3)
    //         $stmtDelPTH = $pdo->prepare("delete from phieuthuhoach where IDMuavu IN ($placeholders)");
    //         $stmtDelPTH->execute($muavuIds);

    //         // 4c. Xóa Mùa vụ
    //         $stmtDelMV = $pdo->prepare("delete from muavu where IDMuavu IN ($placeholders)");
    //         $stmtDelMV->execute($muavuIds);
    //     }

    //     // 5. Cuối cùng mới xóa Nông sản
    //     $stmt = $pdo->prepare('delete from nongsan where IDNongsan = ?');
    //     return $stmt->execute([$id]);
    // }

    public static function delete($pdo, $id)
    {
        // Thay vì DELETE FROM ..., ta dùng UPDATE
        $stmt = $pdo->prepare("UPDATE nongsan SET trangthai = 'Ngưng hoạt động' WHERE IDNongsan = ?");
        return $stmt->execute([$id]);
    }
}
?>