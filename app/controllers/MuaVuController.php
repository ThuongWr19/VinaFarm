<?php
require_once __DIR__ . '/../daos/PhieuThuHoach_dao.php';
require_once __DIR__ . '/../daos/Kho_NongSan_dao.php';
require_once __DIR__ . '/../daos/MuaVu_dao.php';
// THÊM DÒNG NÀY ĐỂ SỬ DỤNG DAO KHU ĐẤT
require_once __DIR__ . '/../daos/KhuDat_dao.php'; 

class CanhTacController {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function handleRequest() {
        $currentFarmID = $_SESSION["currentFarmID"] ?? NULL;
        $userId = get_current_user_id();

        if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["action"])) {
            $action = $_POST["action"];

            // 1. XÓA MÙA VỤ -> GIẢI PHÓNG ĐẤT
            if ($action == "delete") {
                $id = $_POST["id"];
                
                // Lấy thông tin mùa vụ trước khi xóa
                $muaVu = MuaVuDao::getById($this->pdo, $id);
                if ($muaVu && $muaVu->trangthai == 'Đang trồng') {
                    // Nếu đang trồng mà bị xóa -> Trả đất về trạng thái Sẵn sàng
                    KhuDatDao::updateTrangThai($this->pdo, $muaVu->IDKhudat, 'Sẵn sàng');
                }

                MuaVuDao::delete($this->pdo, $id);
                set_flash_message("success", "Đã xóa mùa vụ và cập nhật trạng thái đất!");
            } 
            
            // 2. THÊM MÙA VỤ -> KHÓA ĐẤT (ĐANG CANH TÁC)
            elseif ($action == "add") {
                $tenMuaVu = $_POST["ten_mua_vu"];
                $ngayBatDau = $_POST["ngay_bat_dau"];
                $ngayDuKien = $_POST["ngay_du_kien"];
                $slDuKien = $_POST["san_luong_du_kien"];
                $idKhuDat = $_POST["id_khu_dat"];
                $idNongSan = $_POST["id_nong_san"];
                $trangThai = "Đang trồng";
                $slThucTe = 0;

                // Kiểm tra xem đất có đang bận không
                $khuDat = KhuDatDao::getById($this->pdo, $idKhuDat);
                if ($khuDat && $khuDat->trangThai == 'Đang canh tác') {
                    set_flash_message("error", "Lỗi: Khu đất này đang có vụ mùa khác hoạt động!");
                    redirect('/manager/canhtac');
                    return;
                }

                try {
                    $this->pdo->beginTransaction();
                    
                    // Tạo mùa vụ
                    MuaVuDao::create($this->pdo, $tenMuaVu, $ngayBatDau, $ngayDuKien, $trangThai, $slDuKien, $slThucTe, $idKhuDat, $idNongSan);
                    
                    // Cập nhật đất -> Đang canh tác
                    KhuDatDao::updateTrangThai($this->pdo, $idKhuDat, 'Đang canh tác');

                    $this->pdo->commit();
                    set_flash_message("success", "Đã thêm mùa vụ mới và cập nhật trạng thái đất!");
                } catch (Exception $e) {
                    $this->pdo->rollBack();
                    set_flash_message("error", "Lỗi: " . $e->getMessage());
                }
            } 

            // 3. SỬA MÙA VỤ (XỬ LÝ KHI ĐỔI TRẠNG THÁI THỦ CÔNG)
            elseif ($action == "edit") {
                $id = $_POST["id"];
                $tenMuaVu = $_POST["ten_mua_vu"];
                $ngayBatDau = $_POST["ngay_bat_dau"];
                $ngayDuKien = $_POST["ngay_du_kien"];
                $trangThaiMoi = $_POST["trang_thai"]; // Trạng thái mới từ form
                $slDuKien = $_POST["san_luong_du_kien"];
                $slThucTe = $_POST["san_luong_thuc_te"];

                $muaVuCu = MuaVuDao::getById($this->pdo, $id);
                
                try {
                    $this->pdo->beginTransaction();

                    MuaVuDao::update($this->pdo, $id, $tenMuaVu, $ngayBatDau, $ngayDuKien, $trangThaiMoi, $slDuKien, $slThucTe);

                    // Logic đồng bộ trạng thái
                    if ($muaVuCu) {
                        // Nếu chuyển từ "Đang trồng" sang "Đã thu hoạch/Hủy" -> Đất Sẵn sàng
                        if ($muaVuCu->trangthai == 'Đang trồng' && ($trangThaiMoi == 'Đã thu hoạch' || $trangThaiMoi == 'Đã hủy')) {
                            KhuDatDao::updateTrangThai($this->pdo, $muaVuCu->IDKhudat, 'Sẵn sàng');
                        }
                        // Nếu chuyển ngược lại sang "Đang trồng" -> Đất Đang canh tác
                        elseif ($muaVuCu->trangthai != 'Đang trồng' && $trangThaiMoi == 'Đang trồng') {
                             KhuDatDao::updateTrangThai($this->pdo, $muaVuCu->IDKhudat, 'Đang canh tác');
                        }
                    }

                    $this->pdo->commit();
                    set_flash_message("success", "Đã cập nhật mùa vụ!");
                } catch (Exception $e) {
                    $this->pdo->rollBack();
                    set_flash_message("error", "Lỗi: " . $e->getMessage());
                }
            }

            // 4. THU HOẠCH -> NẾU HOÀN TẤT THÌ TRẢ ĐẤT
            elseif ($action == "thu_hoach") {
                $idMuaVu = $_POST["id_mua_vu"];
                $idNongSan = $_POST["id_nong_san"];
                $soLuong = (float)$_POST["so_luong_thu_hoach"];
                $loai = $_POST["loai"]; 
                $ghiChu = $_POST["ghi_chu"];
                $ngayThuHoach = date('Y-m-d');
                $hoanTatVu = isset($_POST["hoan_tat_vu"]) ? true : false;

                try {
                    $this->pdo->beginTransaction();

                    // Tạo phiếu thu hoạch
                    PhieuThuHoach_dao::create($this->pdo, $ngayThuHoach, $userId, $idMuaVu, $idNongSan, $soLuong, $loai, $ghiChu);

                    // Nhập nông sản vào Kho
                    Kho_NongSanDao::importStock($this->pdo, $currentFarmID, $idNongSan, $loai, $soLuong, "Kho thu hoạch");

                    // Cập nhật sản lượng thực tế
                    $sqlUp = "UPDATE muavu SET sanluong_thucte = sanluong_thucte + ? WHERE IDMuavu = ?";
                    $stmtUp = $this->pdo->prepare($sqlUp);
                    $stmtUp->execute([$soLuong, $idMuaVu]);

                    // Nếu chọn hoàn tất vụ
                    if ($hoanTatVu) {
                        // 1. Đổi trạng thái mùa vụ
                        $sqlFinish = "UPDATE muavu SET trangthai = 'Đã thu hoạch' WHERE IDMuavu = ?";
                        $stmtFinish = $this->pdo->prepare($sqlFinish);
                        $stmtFinish->execute([$idMuaVu]);

                        // 2. TRẢ ĐẤT VỀ TRẠNG THÁI SẴN SÀNG (Lấy IDKhudat từ MuaVu)
                        $muaVu = MuaVuDao::getById($this->pdo, $idMuaVu);
                        if ($muaVu) {
                            KhuDatDao::updateTrangThai($this->pdo, $muaVu->IDKhudat, 'Sẵn sàng');
                        }
                    }

                    $this->pdo->commit();
                    set_flash_message("success", "Đã thu hoạch thành công " . number_format($soLuong) . "kg!");

                } catch (Exception $e) {
                    $this->pdo->rollBack();
                    set_flash_message("error", "Lỗi thu hoạch: " . $e->getMessage());
                }
                redirect('/manager/canhtac');
            }
            redirect('/manager/canhtac');
        }
    }
}
?>