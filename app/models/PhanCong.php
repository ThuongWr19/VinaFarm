<?php
class PhanCong {
    public $IDPhanCong;
    public $IDNguoidung;
    public $IDKhudat;
    public $IDMuavu;
    public $NhiemVu;
    public $NgayPhanCong;
    public $TrangThai;
    
    // Các thuộc tính mở rộng để hiển thị tên
    public $tenkhudat;
    public $tenmuavu;

    public function __construct($id, $uid, $kid, $mid, $task, $date, $status, $tDat = null, $tVu = null) {
        $this->IDPhanCong = $id;
        $this->IDNguoidung = $uid;
        $this->IDKhudat = $kid;
        $this->IDMuavu = $mid;
        $this->NhiemVu = $task;
        $this->NgayPhanCong = $date;
        $this->TrangThai = $status;
        $this->tenkhudat = $tDat;
        $this->tenmuavu = $tVu;
    }
}
?>