<?php
require_once __DIR__ . '/../daos/MuaVu_dao.php';
require_once __DIR__ . '/../models/MuaVu.php';
require_once __DIR__ . '/../daos/NongTrai_dao.php';
require_once __DIR__ . '/../daos/KhuDat_dao.php';
require_once __DIR__ . '/../daos/NongSan_dao.php';
require_once __DIR__ . '/../server/GlobalFunction.php';

class CanhTacController {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function handleRequest() {
        if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["action"])) {
            $action = $_POST["action"];

            if ($action == "delete") {
                $id = $_POST["id"];
                MuaVuDao::delete($this->pdo, $id);
                set_flash_message("success", "Đã xóa mùa vụ!");
            } 
            elseif ($action == "add") {
                $tenMuaVu = $_POST["ten_mua_vu"];
                $ngayBatDau = $_POST["ngay_bat_dau"];
                $ngayDuKien = $_POST["ngay_du_kien"];
                $slDuKien = $_POST["san_luong_du_kien"];
                $idKhuDat = $_POST["id_khu_dat"];
                $idNongSan = $_POST["id_nong_san"];
                $trangThai = "Đang trồng";
                $slThucTe = 0;

                MuaVuDao::create($this->pdo, $tenMuaVu, $ngayBatDau, $ngayDuKien, $trangThai, $slDuKien, $slThucTe, $idKhuDat, $idNongSan);
                set_flash_message("success", "Đã thêm mùa vụ mới!");
            } 
            elseif ($action == "edit") {
                $id = $_POST["id"];
                $tenMuaVu = $_POST["ten_mua_vu"];
                $ngayBatDau = $_POST["ngay_bat_dau"];
                $ngayDuKien = $_POST["ngay_du_kien"];
                $trangThai = $_POST["trang_thai"];
                $slDuKien = $_POST["san_luong_du_kien"];
                $slThucTe = $_POST["san_luong_thuc_te"];

                MuaVuDao::update($this->pdo, $id, $tenMuaVu, $ngayBatDau, $ngayDuKien, $trangThai, $slDuKien, $slThucTe);
                set_flash_message("success", "Đã cập nhật mùa vụ!");
            }
            redirect('/manager/canhtac');
        }
    }
}
?>