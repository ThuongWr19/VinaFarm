<?php
class Vattu
{
    public $IDVattu;
    public $ten_vattu;
    public $donvi_tinh;
    public $mota;
    public $anhdaidien_url;

    public function __construct($IDVattu, $ten_vattu, $donvi_tinh, $mota, $anhdaidien_url)
    {
        $this->IDVattu = $IDVattu;
        $this->ten_vattu = $ten_vattu;
        $this->donvi_tinh = $donvi_tinh;
        $this->mota = $mota;
        $this->anhdaidien_url = $anhdaidien_url;
    }

}
?>