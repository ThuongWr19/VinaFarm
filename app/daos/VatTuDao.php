<?php

require_once __DIR__ . '/../../app/models/VatTu.php';
require_once __DIR__ . '/../../app/models/Kho_VatTu.php';

class VatTuDao{
    
    public static function getAll($pdo)
    {
        $stmt = $pdo->query('select * from vattu');
        $results = [];
        while ($data = $stmt->fetch()) {
            $results[] = new Vattu(
                $data['IDVattu'],
                $data['ten_vattu'],
                $data['donvi_tinh'],
                $data['mota'],
                $data['anhdaidien_url']
            );
        }
        return $results;
    }

    public static function getById($pdo, $id)
    {
        $stmt = $pdo->prepare('select * from vattu where idvattu = ?');
        $stmt->execute([$id]);
        $data = $stmt->fetch();

        if ($data) {
            return new Vattu(
                $data['IDVattu'],
                $data['ten_vattu'],
                $data['donvi_tinh'],
                $data['mota'],
                $data['anhdaidien_url']
            );
        }
        return false;
    }

    public static function create($pdo, $ten_vattu, $donvi_tinh, $mota, $anhdaidien_url)
    {
        $stmt = $pdo->prepare('insert into vattu (ten_vattu, donvi_tinh, mota, anhdaidien_url) values (?, ?, ?, ?)');
        return $stmt->execute([$ten_vattu, $donvi_tinh, $mota, $anhdaidien_url]);
    }

    public static function update($pdo, $id, $ten_vattu, $donvi_tinh, $mota, $anhdaidien_url)
    {
        $stmt = $pdo->prepare('update vattu set ten_vattu = ?, donvi_tinh = ?, mota = ?, anhdaidien_url = ? where idvattu = ?');
        return $stmt->execute([$ten_vattu, $donvi_tinh, $mota, $anhdaidien_url, $id]);
    }

    public static function delete($pdo, $id)
    {
        $stmt = $pdo->prepare('delete from vattu where idvattu = ?');
        return $stmt->execute([$id]);
    }
}
?>