<?php

require_once __DIR__ . '/../../app/models/NguoiDung.php';

class NguoiDungDao{

    public static function getByUsername($pdo, $username)
    {
        $stmt = $pdo->prepare('select * from nguoidung where tendangnhap = ?');
        $stmt->execute([$username]);
        $data = $stmt->fetch();

        if ($data) {
            return new NguoiDung(
                $data['IDNguoidung'],
                $data['Tendangnhap'],
                $data['Matkhau'],
                $data['hoten'],
                $data['sodienthoai'],
                $data['email'],
                $data['Vaitro'],
                $data['trangthai']
            );
        }
        return false;
    }
    public static function getByUserID($pdo, $userID)
    {
        $stmt = $pdo->prepare('select * from nguoidung where IDNguoiDung = ?');
        $stmt->execute([$userID]);
        $data = $stmt->fetch();

        if ($data) {
            return new NguoiDung(
                $data['IDNguoidung'],
                $data['Tendangnhap'],
                $data['Matkhau'],
                $data['hoten'],
                $data['sodienthoai'],
                $data['email'],
                $data['Vaitro'],
                $data['trangthai']
            );
        }
        return false;
    }
    public static function create($pdo, $username, $hashed_password)
    {
        $stmt = $pdo->prepare('insert into nguoidung (tendangnhap, matkhau) values (?, ?)');
        return $stmt->execute([$username, $hashed_password]);
    }

    public static function updateInfo($pdo, $id, $hoten, $sdt, $email) {
        $sql = "update nguoidung set hoten = ?, sodienthoai = ?, email = ? where IDNguoidung = ?";
        $stmt = $pdo->prepare($sql);
        return $stmt->execute([$hoten, $sdt, $email, $id]);
    }

    public static function changePassword($pdo, $id, $new_password_hash) {
        $sql = "update nguoidung set Matkhau = ? where IDNguoidung = ?";
        $stmt = $pdo->prepare($sql);
        return $stmt->execute([$new_password_hash, $id]);
    }
    

}

?>