<?php
class KhoNongSan
{
    public $IDNongtrai;
    public $IDNongsan;
    public $Loai;
    public $SoLuongTon;
    public $mota_vitri;
    public $ngaycapnhat;

    public function __construct($IDNongtrai, $IDNongsan, $Loai, $SoLuongTon, $mota_vitri, $ngaycapnhat)
    {
        $this->IDNongtrai = $IDNongtrai;
        $this->IDNongsan = $IDNongsan;
        $this->Loai = $Loai;
        $this->SoLuongTon = $SoLuongTon;
        $this->mota_vitri = $mota_vitri;
        $this->ngaycapnhat = $ngaycapnhat;
    }
}
?>