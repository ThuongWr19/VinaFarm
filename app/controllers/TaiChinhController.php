<?php
require_once __DIR__ . '/../server/GlobalFunction.php';

class TaiChinhController {
    private $pdo;
    public function __construct($pdo) { $this->pdo = $pdo; }

    public function handleRequest() {
        $currentFarmID = $_SESSION["currentFarmID"] ?? null;
        $userId = get_current_user_id();

        if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["action"])) {
            $action = $_POST["action"];
            if (!$currentFarmID) redirect('/manager/taichinh');

            if ($action == "add_thuchi_khac") {
                $loai       = $_POST["loai_phieu"]; 
                $ngayLap    = $_POST["ngay_lap"];
                $soTien     = (float)$_POST["so_tien"];
                $lyDo       = $_POST["ly_do"];
                $doiTuong   = $_POST["doi_tuong"];

                $sql = "insert into thuchi_khac (ngaylap, loaiphieu, sotien, lydo, doituong, idnongtrai) values (?, ?, ?, ?, ?, ?)";
                $stmt = $this->pdo->prepare($sql);
                $stmt->execute([$ngayLap, $loai, $soTien, $lyDo, $doiTuong, $currentFarmID]);
                
                set_flash_message("success", "Đã thêm phiếu $loai thành công!");
                redirect('/manager/taichinh');
            }
        }
    }

    
}
?>