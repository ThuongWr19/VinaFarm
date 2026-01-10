<?php
require_once __DIR__ . '/../daos/TaiChinh_dao.php';
require_once __DIR__ . '/../server/GlobalFunction.php';

class TaiChinhController {
  private $pdo;
  public function __construct($pdo) {
    $this->pdo = $pdo;
  }

  public function handleRequest() {
    $currentFarmID = $_SESSION["currentFarmID"] ?? NULL;
    $userId = get_current_user_id();

    if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["action"])) {
      $action = $_POST["action"];
      if (!$currentFarmID) redirect('/manager/taichinh');

      if ($action == "add_taichinh") {
        $phanLoai = $_POST["phan_loai"] ?? 'Khác';
        TaiChinhDao::create($this->pdo, $_POST["ngay_lap"], $_POST["loai_phieu"], $phanLoai, (float) $_POST["so_tien"], $_POST["ly_do"], $_POST["nguoi_lien_quan"], $currentFarmID, $userId);
        set_flash_message("success", "Đã lưu phiếu thành công!");
        redirect('/manager/taichinh');
      }

      elseif ($action == "delete_phieu") {
        $phanLoai = $_POST["phan_loai"] ?? '';
        $systemTypes = ['Bán nông sản', 'Nhập vật tư', 'Mua vật tư', 'Xuất vật tư']; 

        if (!in_array($phanLoai, $systemTypes)) {
          try {
            TaiChinhDao::delete($this->pdo, $_POST["id"], $currentFarmID);
            set_flash_message("success", "Đã xóa phiếu tài chính thành công!");
          } catch (Exception $e) {
            set_flash_message("error", "Lỗi khi xóa: " . $e->getMessage());
          }
        } 
        else {
          set_flash_message("error", "Không thể xóa phiếu hệ thống ($phanLoai) tại đây! Vui lòng vào menu Kho hoặc Vật tư để xóa phiếu gốc (Hệ thống sẽ tự động hoàn kho và hủy dòng tiền).");
        }
        redirect('/manager/taichinh');
      }

      elseif ($action == "edit_phieuthuchi") {
        $id = $_POST["id"];
        $loai = $_POST["loai_phieu"];
        $ngayLap = $_POST["ngay_lap"];
        $soTien = (float) $_POST["so_tien"];
        $phanLoai = $_POST["phan_loai"] ?? 'Khác';
        $lyDo = $_POST["ly_do"];
        $nguoiLienQuan = $_POST["nguoi_lien_quan"];

        if ($soTien <= 0) {
             set_flash_message("error", "Số tiền phải lớn hơn 0!");
        } else {
             TaiChinhDao::update($this->pdo, $id, $ngayLap, $loai, $phanLoai, $soTien, $lyDo, $nguoiLienQuan, $currentFarmID);
             set_flash_message("success", "Đã cập nhật phiếu thành công!");
        }
        redirect('/manager/taichinh');
      }
    }
  }
}
?>