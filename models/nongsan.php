<?php
class NongSan
{
    public $IDNongsan;
    public $tenNongSan;
    public $donViTinh;
    public $moTa;
    public $anhDaiDien_URL;

    public function __construct($IDNongsan, $tenNongSan, $donViTinh, $moTa, $anhDaiDien_URL)
    {
        $this->IDNongsan = $IDNongsan;
        $this->tenNongSan = $tenNongSan;
        $this->donViTinh = $donViTinh;
        $this->moTa = $moTa;
        $this->anhDaiDien_URL = $anhDaiDien_URL;
    }

    // Lấy tất cả nông sản
    public static function getAll($pdo)
    {
        $stmt = $pdo->query('SELECT * FROM NONGSAN');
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

    // Lấy thông tin nông sản theo ID
    public static function getById($pdo, $id)
    {
        $stmt = $pdo->prepare('SELECT * FROM NONGSAN WHERE IDNongsan = ?');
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

    // Thêm nông sản mới
    public static function create($pdo, $tenNongSan, $donViTinh, $moTa, $anhDaiDien_URL)
    {
        $sql = 'INSERT INTO NONGSAN (tennongsan, donvitinh, mota, anhdaidien_url) VALUES (?, ?, ?, ?)';
        $stmt = $pdo->prepare($sql);
        return $stmt->execute([$tenNongSan, $donViTinh, $moTa, $anhDaiDien_URL]);
    }

    // Cập nhật thông tin nông sản
    public static function update($pdo, $id, $tenNongSan, $donViTinh, $moTa, $anhDaiDien_URL)
    {
        $sql = 'UPDATE NONGSAN SET tennongsan = ?, donvitinh = ?, mota = ?, anhdaidien_url = ? WHERE IDNongsan = ?';
        $stmt = $pdo->prepare($sql);
        return $stmt->execute([$tenNongSan, $donViTinh, $moTa, $anhDaiDien_URL, $id]);
    }

    // Xóa nông sản
    public static function delete($pdo, $id)
    {
        $stmt = $pdo->prepare('DELETE FROM NONGSAN WHERE IDNongsan = ?');
        return $stmt->execute([$id]);
    }

}
?>