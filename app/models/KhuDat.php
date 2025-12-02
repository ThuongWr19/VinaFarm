<?php
class KhuDat
{
    public $IDKhudat;
    public $tenkhudat;
    public $dientich;
    public $loaiKhuDat;
    public $trangThai;
    public $viTri;
    public $dacDiemDat;
    public $IDNongtrai;

    public function __construct($IDKhudat, $tenkhudat, $dientich, $loaiKhuDat, $trangThai, $viTri, $dacDiemDat, $IDNongtrai)
    {
        $this->IDKhudat = $IDKhudat;
        $this->tenkhudat = $tenkhudat;
        $this->dientich = $dientich;
        $this->loaiKhuDat = $loaiKhuDat;
        $this->trangThai = $trangThai;
        $this->viTri = $viTri;
        $this->dacDiemDat = $dacDiemDat;
        $this->IDNongtrai = $IDNongtrai;
    }

}
?>