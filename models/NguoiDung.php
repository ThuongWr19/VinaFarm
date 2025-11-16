<?php
class NguoiDung
{
    public $IDNguoiDung;
    public $TenDangNhap;
    public $MatKhau; 
    public $VaiTro;
    public $SDT;
    public $email;
    public $trangThai;

    public function __construct($IDNguoiDung, $TenDangNhap, $MatKhau, $VaiTro, $SDT, $email, $trangThai)
    {
        $this->IDNguoiDung = $IDNguoiDung;
        $this->TenDangNhap = $TenDangNhap;
        $this->MatKhau = $MatKhau;
        $this->VaiTro = $VaiTro;
        $this->SDT = $SDT;
        $this->email = $email;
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
                $data['Vaitro'],
                $data['SDT'],
                $data['email'],
                $data['trangThai']
            );
        }
        return false;
    }
    public static function create($pdo, $username, $hashed_password)
    {
        $stmt = $pdo->prepare('INSERT INTO NGUOIDUNG (tendangnhap, matkhau) VALUES (?, ?)');
        return $stmt->execute([$username, $hashed_password]);
    }
    
    public static function countStaffByNongTraiId($pdo, $IDNongtrai) {
        $sql = "SELECT COUNT(IDNguoidung) 
                FROM NGUOIDUNG_NONGTRAI 
                WHERE IDNongtrai = ?";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$IDNongtrai]);
        return $stmt->fetchColumn() ?? 0;
    }
}
?>