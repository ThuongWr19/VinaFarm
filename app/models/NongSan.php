<?php
class NongSan
{
    public $IDNongsan;
    public $tenNongSan;
    public $donViTinh;
    public $moTa;
    public $anhDaiDien_URL;

    public function __construct($IDNongsan, $tenNongSan, $donViTinh, $moTa, $anhDaiDien_URL)
    {
        $this->IDNongsan = $IDNongsan;
        $this->tenNongSan = $tenNongSan;
        $this->donViTinh = $donViTinh;
        $this->moTa = $moTa;
        $this->anhDaiDien_URL = $anhDaiDien_URL;
    }

}
?>