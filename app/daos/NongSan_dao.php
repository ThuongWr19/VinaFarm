<?php 
require_once __DIR__ . '/../models/NongSan.php';

class NongSanDao{
    public static function getAll($pdo)
    {
        $sql = "select * from nongsan where trangthai = 'Hoạt động'";
        $params = [];
        if(!empty($keyword)) {
            $sql .= " and (tennongsan like ?)";
            $params[] = "%$keyword%";
        }
        $stmt = $pdo->query($sql);
        $results = [];
        while ($data = $stmt->fetch()) {
            $results[] = new NongSan(
                $data['IDNongsan'],
                $data['tennongsan'], 
                $data['donvitinh'],
                $data['mota'],
                $data['anhdaidien_url']
            );
        }
        return $results;
    }

    public static function getById($pdo, $id)
    {
        $stmt = $pdo->prepare('select * from nongsan where IDNongsan = ?');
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

    public static function delete($pdo, $id)
    {
        try {
            $stmt = $pdo->prepare('delete from nongsan where IDNongsan = ?');
            return $stmt->execute([$id]);
        } catch (PDOException $e) {
            if ($e->getCode() == '23000') {
                throw new Exception("Không thể xóa nông sản này vì đang tồn kho hoặc đã có lịch sử giao dịch (Nhập, Xuất, Đơn hàng). Hãy chuyển trạng thái sang 'Ngưng hoạt động'!");
            }
            throw $e;
        }
    }
}
?>