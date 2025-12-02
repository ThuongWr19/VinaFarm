<?php
class KhoVattu
{
    public $IDNongtrai;
    public $IDVattu;
    public $SoLuongTon;
    public $mota_vitri;
    public $ngaycapnhat;

    public function __construct($IDNongtrai, $IDVattu, $SoLuongTon, $mota_vitri, $ngaycapnhat)
    {
        $this->IDNongtrai = $IDNongtrai;
        $this->IDVattu = $IDVattu;
        $this->SoLuongTon = $SoLuongTon;
        $this->mota_vitri = $mota_vitri;
        $this->ngaycapnhat = $ngaycapnhat;
    }

}
?>