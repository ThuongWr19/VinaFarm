<?php
class NguoiDung
{
    public $IDNguoiDung;
    public $TenDangNhap;
    public $MatKhau; 
    public $VaiTro;
    public $hoTen;
    public $SDT;
    public $email;
    public $vaiTro;
    public $trangThai;

    public function __construct($IDNguoiDung, $TenDangNhap, $MatKhau, $hoTen, $SDT, $email, $VaiTro, $trangThai)
    {
        $this->IDNguoiDung = $IDNguoiDung;
        $this->TenDangNhap = $TenDangNhap;
        $this->MatKhau = $MatKhau;
        $this->hoTen = $hoTen;
        $this->SDT = $SDT;
        $this->email = $email;
        $this->VaiTro = $VaiTro;
        $this->trangThai = $trangThai;
    }

    public function getID()
    {
        return $this->IDNguoiDung;
    }

    public function getUsername()
    {
        return $this->TenDangNhap;
    }

    public function getRole()
    {
        return $this->VaiTro;
    }

    public function getEmail()
    {
        return $this->email;
    }

    public function getSDT()
    {
        return $this->SDT;
    }

    public function getTrangThai()
    {
        return $this->trangThai;
    }

    public function verifyPassword($password_to_check)
    {
        return password_verify($password_to_check, $this->MatKhau);
    }
    public static function getByUsername($pdo, $username)
    {
        $stmt = $pdo->prepare('SELECT * FROM NGUOIDUNG WHERE tendangnhap = ?');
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
        $stmt = $pdo->prepare('SELECT * FROM NGUOIDUNG WHERE IDNguoiDung = ?');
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
        $stmt = $pdo->prepare('INSERT INTO NGUOIDUNG (tendangnhap, matkhau) VALUES (?, ?)');
        return $stmt->execute([$username, $hashed_password]);
    }

    public static function updateInfo($pdo, $id, $hoten, $sdt, $email) {
        $sql = "UPDATE NGUOIDUNG SET hoten = ?, sodienthoai = ?, email = ? WHERE IDNguoidung = ?";
        $stmt = $pdo->prepare($sql);
        return $stmt->execute([$hoten, $sdt, $email, $id]);
    }

    public static function changePassword($pdo, $id, $new_password_hash) {
        $sql = "UPDATE NGUOIDUNG SET Matkhau = ? WHERE IDNguoidung = ?";
        $stmt = $pdo->prepare($sql);
        return $stmt->execute([$new_password_hash, $id]);
    }
    
    public static function demSoLuongNV($pdo, $IDNongtrai) {
        $sql = "SELECT COUNT(IDNguoidung) 
                FROM NGUOIDUNG_NONGTRAI 
                WHERE IDNongtrai = ?";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$IDNongtrai]);
        return $stmt->fetchColumn() ?? 0;
    }
}
?>