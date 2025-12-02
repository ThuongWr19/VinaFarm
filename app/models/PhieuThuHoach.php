<?php
class PhieuThuHoach
{
    public $IDPhieuthuhoach;
    public $ngaythuhoach;
    public $IDnguoidung;
    public $IDMuavu;
    public $ghichu;

    public function __construct($IDPhieuthuhoach, $ngaythuhoach, $IDnguoidung, $IDMuavu, $ghichu)
    {
        $this->IDPhieuthuhoach = $IDPhieuthuhoach;
        $this->ngaythuhoach = $ngaythuhoach;
        $this->IDnguoidung = $IDnguoidung;
        $this->IDMuavu = $IDMuavu;
        $this->ghichu = $ghichu;
    }

}
?>