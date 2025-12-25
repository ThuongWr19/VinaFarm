<?php
require_once __DIR__ . '/../daos/PhieuThuHoach_dao.php';
require_once __DIR__ . '/../daos/Kho_NongSan_dao.php';
require_once __DIR__ . '/../daos/MuaVu_dao.php';
require_once __DIR__ . '/../daos/KhuDat_dao.php'; 

class MuaVuController {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function handleRequest() {
        $currentFarmID = $_SESSION["currentFarmID"] ?? NULL;
        $userId = $_SESSION['user_id'] ?? 0;

        if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["action"])) {
            $action = $_POST["action"];

            if ($action == "delete") {
                $id = $_POST["id"];
                $muaVu = MuaVuDao::getById($this->pdo, $id);
                if ($muaVu && $muaVu->trangthai == 'Đang trồng') {
                    KhuDatDao::updateTrangThai($this->pdo, $muaVu->IDKhudat, 'Sẵn sàng');
                }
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

                $khuDat = KhuDatDao::getById($this->pdo, $idKhuDat);
                if ($khuDat && $khuDat->trangThai == 'Đang canh tác') {
                    set_flash_message("error", "Lỗi: Khu đất này đang bận!");
                } else {
                    try {
                        $this->pdo->beginTransaction();
                        MuaVuDao::create($this->pdo, $tenMuaVu, $ngayBatDau, $ngayDuKien, $trangThai, $slDuKien, 0, $idKhuDat, $idNongSan);
                        KhuDatDao::updateTrangThai($this->pdo, $idKhuDat, 'Đang canh tác');
                        $this->pdo->commit();
                        set_flash_message("success", "Đã thêm mùa vụ mới!");
                    } catch (Exception $e) {
                        $this->pdo->rollBack();
                        set_flash_message("error", "Lỗi: " . $e->getMessage());
                    }
                }
            } 

            // 3. SỬA MÙA VỤ
            elseif ($action == "edit") {
                $id = $_POST["id"];
                $tenMuaVu = $_POST["ten_mua_vu"];
                $ngayBatDau = $_POST["ngay_bat_dau"];
                $ngayDuKien = $_POST["ngay_du_kien"];
                $trangThaiMoi = $_POST["trang_thai"];
                $slDuKien = $_POST["san_luong_du_kien"];
                $slThucTe = $_POST["san_luong_thuc_te"];

                $muaVuCu = MuaVuDao::getById($this->pdo, $id);
                try {
                    $this->pdo->beginTransaction();
                    MuaVuDao::update($this->pdo, $id, $tenMuaVu, $ngayBatDau, $ngayDuKien, $trangThaiMoi, $slDuKien, $slThucTe);
                    
                    // Đồng bộ trạng thái đất
                    if ($muaVuCu) {
                        if ($muaVuCu->trangthai == 'Đang trồng' && ($trangThaiMoi != 'Đang trồng')) {
                            KhuDatDao::updateTrangThai($this->pdo, $muaVuCu->IDKhudat, 'Sẵn sàng');
                        } elseif ($muaVuCu->trangthai != 'Đang trồng' && $trangThaiMoi == 'Đang trồng') {
                             KhuDatDao::updateTrangThai($this->pdo, $muaVuCu->IDKhudat, 'Đang canh tác');
                        }
                    }
                    $this->pdo->commit();
                    set_flash_message("success", "Cập nhật thành công!");
                } catch (Exception $e) {
                    $this->pdo->rollBack();
                    set_flash_message("error", "Lỗi: " . $e->getMessage());
                }
            }

            // 4. THU HOẠCH (Quan trọng: Tạo phiếu nhập + Cộng kho)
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

                    // A. Tạo phiếu thu hoạch (Ghi nhận hoạt động sản xuất)
                    PhieuThuHoach_dao::create($this->pdo, $ngayThuHoach, $userId, $idMuaVu, $idNongSan, $soLuong, $loai, $ghiChu);

                    // B. Tạo phiếu nhập kho (Ghi nhận nhập hàng vào kho)
                    $dataNhap = [
                        'ngaynhap' => $ngayThuHoach,
                        'idnguoidung' => $userId,
                        'idnongtrai' => $currentFarmID,
                        'idnongsan' => $idNongSan,
                        'loai' => $loai,
                        'soluong' => $soLuong,
                        'ghichu' => "Thu hoạch từ mùa vụ #$idMuaVu. $ghiChu"
                    ];
                    Kho_NongSanDao::createPhieuNhap($this->pdo, $dataNhap);

                    // C. Cộng tồn kho thực tế
                    Kho_NongSanDao::importStock($this->pdo, $currentFarmID, $idNongSan, $loai, $soLuong, "Kho thu hoạch");

                    // D. Cập nhật sản lượng thực tế vào Mùa vụ
                    $stmtUp = $this->pdo->prepare("UPDATE muavu SET sanluong_thucte = sanluong_thucte + ? WHERE IDMuavu = ?");
                    $stmtUp->execute([$soLuong, $idMuaVu]);

                    // E. Nếu hoàn tất vụ -> Đổi trạng thái & Trả đất
                    if ($hoanTatVu) {
                        $this->pdo->prepare("UPDATE muavu SET trangthai = 'Đã thu hoạch' WHERE IDMuavu = ?")->execute([$idMuaVu]);
                        $muaVu = MuaVuDao::getById($this->pdo, $idMuaVu);
                        if ($muaVu) {
                            KhuDatDao::updateTrangThai($this->pdo, $muaVu->IDKhudat, 'Sẵn sàng');
                        }
                    }

                    $this->pdo->commit();
                    set_flash_message("success", "Đã thu hoạch và nhập kho thành công " . number_format($soLuong) . "kg!");

                } catch (Exception $e) {
                    $this->pdo->rollBack();
                    set_flash_message("error", "Lỗi thu hoạch: " . $e->getMessage());
                }
            }
            redirect('/manager/muavu');
        }
    }
}
?>