<?php 
require_once __DIR__ . '/../models/NongSan.php';

class NongSanDao{
    public static function getAll($pdo) {
        $stmt = $pdo->query('select * from nongsan');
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

    public static function delete($pdo, $id)
    {
        $stmt = $pdo->prepare('delete from nongsan where IDNongsan = ?');
        return $stmt->execute([$id]);
    }
}

?>