<?php
class KhuDat
{
    public $IDKhudat;
    public $tenkhudat;
    public $dientich;
    public $IDNongtrai;

    public function __construct($IDKhudat, $tenkhudat, $dientich, $IDNongtrai)
    {
        $this->IDKhudat = $IDKhudat;
        $this->tenkhudat = $tenkhudat;
        $this->dientich = $dientich;
        $this->IDNongtrai = $IDNongtrai;
    }

    public static function getAllByNongTraiId($pdo, $nongTraiId)
    {
        $stmt = $pdo->prepare('SELECT * FROM KHUDAT WHERE IDNongtrai = ?');
        $stmt->execute([$nongTraiId]);

        $results = [];
        while ($data = $stmt->fetch()) {
            $results[] = new KhuDat(
                $data['IDKhudat'],
                $data['tenkhudat'],
                $data['dientich'],
                $data['IDNongtrai']
            );
        }
        return $results;
    }
    public static function getById($pdo, $id)
    {
        $stmt = $pdo->prepare('SELECT * FROM KHUDAT WHERE IDKhudat = ?');
        $stmt->execute([$id]);
        $data = $stmt->fetch();

        if ($data) {
            return new KhuDat(
                $data['IDKhudat'],
                $data['tenkhudat'],
                $data['dientich'],
                $data['IDNongtrai']
            );
        }
        return false;
    }

    public static function create($pdo, $tenkhudat, $dientich, $IDNongtrai)
    {
        $stmt = $pdo->prepare('INSERT INTO KHUDAT (tenkhudat, dientich, IDNongtrai) VALUES (?, ?, ?)');
        return $stmt->execute([$tenkhudat, $dientich, $IDNongtrai]);
    }
    public static function update($pdo, $id, $tenkhudat, $dientich)
    {
        $stmt = $pdo->prepare('UPDATE KHUDAT SET tenkhudat = ?, dientich = ? WHERE IDKhudat = ?');
        return $stmt->execute([$tenkhudat, $dientich, $id]);
    }
    public static function delete($pdo, $id)
    {
        $stmt = $pdo->prepare('DELETE FROM KHUDAT WHERE IDKhudat = ?');
        return $stmt->execute([$id]);
    }
}
?>