<?php
require_once __DIR__ . '/../daos/NongTrai_dao.php';
require_once __DIR__ . '/../daos/NguoiDung_dao.php';
require_once __DIR__ . '/../server/GlobalFunction.php';

class FarmController {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function handleRequest() {
        if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["action"])) {
            $action = $_POST["action"];

            if ($action == "delete") {
                $id = $_POST["id"];
                NongTraiDao::delete($this->pdo, $id);
                set_flash_message("success", "Đã xóa thành công!");
            } 
            elseif ($action == "add") {
                $owner_id = $_POST["owner_id"];
                $tenNongTrai = $_POST["ten_nong_trai"];
                $diaChi = $_POST["dia_chi"];
                $moTa = $_POST["mo_ta"];

                $anhDaiDien = handleUploadImage("anh_dai_dien");
                if (!$anhDaiDien) $anhDaiDien = "";

                $newFarmId = NongTraiDao::create($this->pdo, $tenNongTrai, $diaChi, $moTa, $anhDaiDien, "Hoạt động");

                if ($newFarmId) {
                    $sqlLink = "insert into NGUOIDUNG_NONGTRAI (IDNguoidung, IDNongtrai, Vaitro) values (?, ?, 'chủ')";
                    $stmtLink = $this->pdo->prepare($sqlLink);
                    $stmtLink->execute([$owner_id, $newFarmId]);
                }
                set_flash_message("success", "Đã thêm thành công!");
            } 
            elseif ($action == "edit") {
                $id = $_POST["id"];
                $tenNongTrai = $_POST["ten_nong_trai"];
                $diaChi = $_POST["dia_chi"];
                $moTa = $_POST["mo_ta"];
                $trangThai = $_POST["trang_thai"];

                $currentFarm = NongTraiDao::getById($this->pdo, $id);
                $anhDaiDien = $currentFarm->anhDaiDien_URL;

                $newImage = handleUploadImage("anh_dai_dien");
                if ($newImage) $anhDaiDien = $newImage;

                NongTraiDao::update($this->pdo, $id, $tenNongTrai, $diaChi, $moTa, $anhDaiDien, $trangThai);
                set_flash_message("success", "Đã sửa thành công!");
            }
            
            redirect('/manager/nongtrai?tab=farm-lists');
        }
    }
}
?>