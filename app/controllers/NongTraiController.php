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
                
                // 1. Thực hiện xóa trong DB
                NongTraiDao::delete($this->pdo, $id);
                
                // Nếu nông trại vừa xóa trùng với nông trại đang được chọn trong Session
                if (isset($_SESSION['currentFarmID']) && $_SESSION['currentFarmID'] == $id) {
                    unset($_SESSION['currentFarmID']); // Xóa khỏi session để tránh lỗi
                }

                set_flash_message("success", "Đã xóa thành công!");
                
                // 3. Bắt buộc chuyển hướng về danh sách để làm mới dữ liệu
                redirect('/manager/nongtrai?tab=farm-lists');
            }
            elseif ($action == "add") {
                $owner_id = $_POST["owner_id"] ?? null;
            
                if (!$owner_id && isset($_SESSION['user_id'])) {
                    $owner_id = $_SESSION['user_id'];
                }

                if (!$owner_id) {
                     set_flash_message("error", "Lỗi: Không xác định được người sở hữu nông trại.");
                     return;
                }

                $tenNongTrai = $_POST["ten_nong_trai"];
                $diaChi = $_POST["dia_chi"];
                $moTa = $_POST["mo_ta"];

                $anhDaiDien = handleUploadImage("anh_dai_dien");
                if (!$anhDaiDien) $anhDaiDien = "";

                try {
                    $this->pdo->beginTransaction();

                    $newFarmId = NongTraiDao::create($this->pdo, $tenNongTrai, $diaChi, $moTa, $anhDaiDien, "Hoạt động");

                    if ($newFarmId) {
                        $sqlLink = "INSERT INTO nguoidung_nongtrai (IDNguoidung, IDNongtrai, Vaitro) VALUES (?, ?, 'chủ')";
                        $stmtLink = $this->pdo->prepare($sqlLink);
                        $linkSuccess = $stmtLink->execute([$owner_id, $newFarmId]);

                        if ($linkSuccess) {
                            $this->pdo->commit(); 
                            set_flash_message("success", "Đã thêm nông trại thành công!");
                        } else {
                            $this->pdo->rollBack(); 
                            set_flash_message("error", "Lỗi: Không thể liên kết người dùng với nông trại.");
                        }
                    } else {
                        $this->pdo->rollBack();
                        set_flash_message("error", "Lỗi: Không thể tạo nông trại.");
                    }
                } catch (Exception $e) {
                    $this->pdo->rollBack();
                    set_flash_message("error", "Lỗi hệ thống: " . $e->getMessage());
                }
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