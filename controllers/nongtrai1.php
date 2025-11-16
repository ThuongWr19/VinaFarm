<?php
    function nongtrai_get_all($pdo) {
        $stmt = $pdo->query('SELECT * FROM NONGTRAI');
        return $stmt->fetchAll();
    }

    function nongtrai_get_by_id($pdo, $id) {
        $stmt = $pdo->prepare('SELECT * FROM NONGTRAI WHERE IDNongTrai = ?');
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    function nongtrai_create($pdo, $tenNongTrai, $diaChi) {
        $stmt = $pdo->prepare('INSERT INTO NONGTRAI (TenNongTrai, DiaChi) VALUES (?, ?)');
        return $stmt->execute([$tenNongTrai, $diaChi]);
    }

    function nongtrai_update($pdo, $id, $tenNongTrai, $diaChi) {
        $stmt = $pdo->prepare('UPDATE NONGTRAI SET TenNongTrai = ?, DiaChi = ? WHERE IDNongTrai = ?');
        return $stmt->execute([$tenNongTrai, $diaChi, $id]);
    }

    function nongtrai_delete($pdo, $id) {
        $stmt = $pdo->prepare('DELETE FROM NONGTRAI WHERE IDNongTrai = ?');
        return $stmt->execute([$id]);
    }

    
?>