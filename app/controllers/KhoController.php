<?php
require_once __DIR__ . '/../daos/Kho_NongSan_dao.php';
require_once __DIR__ . '/../server/GlobalFunction.php';

class KhoController {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function handleRequest() {
        $currentFarmID = $_SESSION["currentFarmID"] ?? null;
        $userId = get_current_user_id();

        if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["action"])) {
            $action = $_POST["action"];

            if ($action == "ban_nongsan") {
                if(!$currentFarmID) redirect('/manager/kho');

                $idNongSan = $_POST["id_nongsan"];
                $loai = $_POST["loai"];
                $soLuongBan = (float)$_POST["so_luong_ban"];
                $donGia = (float)$_POST["don_gia"];
                $nguoiMua = $_POST["nguoi_mua"];
                $ghiChu = $_POST["ghi_chu"];
                
                $daThanhToan = isset($_POST["da_thanh_toan"]) && $_POST["da_thanh_toan"] !== '' ? (float)$_POST["da_thanh_toan"] : 0;
                
                $ngayBan = date('Y-m-d');

                $khoNS = Kho_NongSanDao::getById($this->pdo, $currentFarmID, $idNongSan, $loai);
                if (!$khoNS || $khoNS->SoLuongTon < $soLuongBan) {
                    set_flash_message("error", "Số lượng tồn kho không đủ để bán!");
                    redirect('/manager/kho?tab=kho');
                }

                $tongTien = $soLuongBan * $donGia;

                $trangThai = 'Chưa thanh toán';
                if ($daThanhToan >= $tongTien) {
                    $trangThai = 'Đã thanh toán'; 
                    $daThanhToan = $tongTien;
                } elseif ($daThanhToan > 0) {
                    $trangThai = 'Một phần';
                }

                try {
                    $this->pdo->beginTransaction();

                    $stmt1 = $this->pdo->prepare("insert into phieuxuatnongsan (ngayxuat, idnguoidung, idnongtrai, ghichu, tongtien, dathanhtoan, trangthaithanhtoan) VALUES (?, ?, ?, ?, ?, ?, ?)");
                    $fullGhiChu = "Xuất bán cho $nguoiMua. $ghiChu";
                    $stmt1->execute([$ngayBan, $userId, $currentFarmID, $fullGhiChu, $tongTien, $daThanhToan, $trangThai]);
                    $idPhieuXuat = $this->pdo->lastInsertId();

                    $stmt2 = $this->pdo->prepare("insert into chitietxuatnongsan (idphieuxuatns, idnongsan, soluong, dongia, lydo) VALUES (?, ?, ?, ?, ?)");
                    $stmt2->execute([$idPhieuXuat, $idNongSan, $soLuongBan, $donGia, "Bán hàng"]);

                    $newQty = $khoNS->SoLuongTon - $soLuongBan;
                    Kho_NongSanDao::updateKho($this->pdo, $currentFarmID, $idNongSan, $loai, $newQty);

                    $this->pdo->commit();
                    set_flash_message("success", "Xuất bán thành công! Đã thu: " . number_format($daThanhToan) . " VNĐ");

                } catch (Exception $e) {
                    $this->pdo->rollBack();
                    set_flash_message("error", "Lỗi giao dịch: " . $e->getMessage());
                }
            } elseif ($action == "them_nongsan") {
                $ten = $_POST["ten_nong_san"];
                $dvt = $_POST["don_vi_tinh"];
                $mota = $_POST["mo_ta"];
                $img = handleUploadImage("anh_dai_dien");

                NongSanDao::create($this->pdo, $ten, $dvt, $mota, $img);
                set_flash_message("success", "Đã thêm nông sản mới!");
            } elseif ($action == "edit_nongsan") {
                $id = $_POST["id"];
                $ten = $_POST["ten_nong_san"];
                $dvt = $_POST["don_vi_tinh"];
                $mota = $_POST["mo_ta"];
                
                $current = NongSanDao::getById($this->pdo, $id);
                $img = $current->anhDaiDien_URL;
                $newImg = handleUploadImage("anh_dai_dien");
                if($newImg) $img = $newImg;

                NongSanDao::update($this->pdo, $id, $ten, $dvt, $mota, $img);
                set_flash_message("success", "Đã cập nhật thông tin!");
            }

            redirect('/manager/kho?tab=danhmuc');
        }
    }
}
?>