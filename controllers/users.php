<?php

function user_get_by_username($pdo, $username) {
    $stmt = $pdo->prepare('SELECT * FROM NGUOIDUNG WHERE tendangnhap = ?');
    $stmt->execute([$username]);
    return $stmt->fetch();
}

function user_create($pdo, $username, $hashed_password) {
    $stmt = $pdo->prepare('INSERT INTO NGUOIDUNG (tendangnhap, matkhau) VALUES (?, ?)');
    return $stmt->execute([$username, $hashed_password]);
}
?>