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
        public function verifyPassword($password_to_check)
    {
        return password_verify($password_to_check, $this->MatKhau);
    }

}
?>