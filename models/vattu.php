<?php
class Vattu
{
    public $IDVattu;
    public $ten_vattu;
    public $donvi_tinh;
    public $mota;
    public $anhdaidien_url;

    public function __construct($IDVattu, $ten_vattu, $donvi_tinh, $mota, $anhdaidien_url)
    {
        $this->IDVattu = $IDVattu;
        $this->ten_vattu = $ten_vattu;
        $this->donvi_tinh = $donvi_tinh;
        $this->mota = $mota;
        $this->anhdaidien_url = $anhdaidien_url;
    }

    public static function getAll($pdo)
    {
        $stmt = $pdo->query('SELECT * FROM VATTU');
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
        $stmt = $pdo->prepare('SELECT * FROM VATTU WHERE IDVattu = ?');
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
        $stmt = $pdo->prepare('INSERT INTO VATTU (ten_vattu, donvi_tinh, mota, anhdaidien_url) VALUES (?, ?, ?, ?)');
        return $stmt->execute([$ten_vattu, $donvi_tinh, $mota, $anhdaidien_url]);
    }

    public static function update($pdo, $id, $ten_vattu, $donvi_tinh, $mota, $anhdaidien_url)
    {
        $stmt = $pdo->prepare('UPDATE VATTU SET ten_vattu = ?, donvi_tinh = ?, mota = ?, anhdaidien_url = ? WHERE IDVattu = ?');
        return $stmt->execute([$ten_vattu, $donvi_tinh, $mota, $anhdaidien_url, $id]);
    }

    public static function delete($pdo, $id)
    {
        $stmt = $pdo->prepare('DELETE FROM VATTU WHERE IDVattu = ?');
        return $stmt->execute([$id]);
    }
}
?>