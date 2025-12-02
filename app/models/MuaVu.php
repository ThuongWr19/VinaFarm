<?php
class MuaVu
{
    public $IDMuavu;
    public $tenmuavu;
    public $ngaybatdau;
    public $ngaydukien_thuhoach;
    public $trangthai;
    public $sanluong_dukien;
    public $sanluong_thucte;
    public $IDKhudat;
    public $IDNongsan;
    public $TenKhuDatParent = null;

    public function __construct($IDMuavu, $tenmuavu, $ngaybatdau, $ngaydukien_thuhoach, $trangthai, $sanluong_dukien, $sanluong_thucte, $IDKhudat, $IDNongsan)
    {
        $this->IDMuavu = $IDMuavu;
        $this->tenmuavu = $tenmuavu;
        $this->ngaybatdau = $ngaybatdau;
        $this->ngaydukien_thuhoach = $ngaydukien_thuhoach;
        $this->trangthai = $trangthai;
        $this->sanluong_dukien = $sanluong_dukien;
        $this->sanluong_thucte = $sanluong_thucte;
        $this->IDKhudat = $IDKhudat;
        $this->IDNongsan = $IDNongsan;
    }

}
?>