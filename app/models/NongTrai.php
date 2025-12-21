<?php
class NongTrai
{
    public $IDNongTrai;
    public $TenNongTrai;
    public $DiaChi;
    public $moTa;
    public $anhDaiDien_URL;
    public $trangThai;
    public $UserRole;
    public function __construct($IDNongTrai, $TenNongTrai, $DiaChi, $moTa, $anhDaiDien_URL, $trangThai)
    {
        $this->IDNongTrai = $IDNongTrai;
        $this->TenNongTrai = $TenNongTrai;
        $this->DiaChi = $DiaChi;
        $this->moTa = $moTa;
        $this->anhDaiDien_URL = $anhDaiDien_URL;
        $this->trangThai = $trangThai;
    }

}
?>