<?php
require_once __DIR__ . '/../daos/KhuDat_dao.php';
require_once __DIR__ . '/../daos/NongTrai_dao.php';
require_once __DIR__ . '/../server/GlobalFunction.php';

class KhuDatController {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function handleRequest() {
        $currentFarmID = $_SESSION["currentFarmID"] ?? null;

        if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["action"])) {
            $action = $_POST["action"];

            if ($action == "delete") {
                $id = $_POST["id"];

                try {
                    KhuDatDao::delete($this->pdo, $id);
                    
                    set_flash_message("success", "Đã xóa khu đất thành công!");
                } catch (Exception $e) {
                    set_flash_message("error", "Lỗi: " . $e->getMessage());
                }

                redirect('/manager/khudat?tab=list');
            } 
            elseif ($action == "add") {
                $tenKhuDat = $_POST["tenKhuDat"];
                $dienTich = $_POST["dienTich"];
                $loaiKhuDat = $_POST["loaiKhuDat"];
                $trangThai = 'Sẵn sàng';
                $viTri = $_POST["viTri"];
                $dacDiemDat = $_POST["dacDiemDat"];
                $idNongTrai = $currentFarmID ?? $_POST["id_nong_trai"];

                if ($idNongTrai) {
                    KhuDatDao::create($this->pdo, $tenKhuDat, $dienTich, $loaiKhuDat, $trangThai, $viTri, $dacDiemDat, $idNongTrai);
                    set_flash_message("success", "Đã thêm khu đất!");
                }
            } 
            elseif ($action == "edit") {
                $id = $_POST["id"];
                $tenKhuDat = $_POST["tenKhuDat"];
                $dienTich = $_POST["dienTich"];
                $loaiKhuDat = $_POST["loaiKhuDat"];
                $trangThai = $_POST['trangThai'];
                $viTri = $_POST["viTri"];
                $dacDiemDat = $_POST["dacDiemDat"];

                KhuDatDao::update($this->pdo, $id, $tenKhuDat, $dienTich, $loaiKhuDat, $trangThai, $viTri, $dacDiemDat);
                set_flash_message("success", "Đã cập nhật khu đất!");
            }
            redirect('/manager/khudat');
        }
    }
}
?>