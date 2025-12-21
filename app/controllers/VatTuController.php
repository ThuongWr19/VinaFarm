<?php
require_once __DIR__ . '/../daos/VatTuDao.php';
require_once __DIR__ . '/../daos/Kho_VatTu_dao.php';
require_once __DIR__ . '/../server/GlobalFunction.php';

class VatTuController {
  private $pdo;

  public function __construct($pdo) {
    $this->pdo = $pdo;
  }

  public function handleRequest() {
    $currentFarmID = $_SESSION["currentFarmID"] ?? NULL;
    $userId = get_current_user_id();

    if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["action"])) {
      $action = $_POST["action"];

      // ... (Các action add, edit, delete giữ nguyên) ...
      if ($action == "add_vattu") {
        // Code cũ giữ nguyên
        $ten = $_POST["ten_vattu"];
        $dvt = $_POST["donvi_tinh"];
        $mota = $_POST["mota"];
        $img = handleUploadImage("anh_dai_dien");
        VatTuDao::create($this->pdo, $ten, $dvt, $mota, $img);
        set_flash_message("success", "Đã thêm loại vật tư mới!");
      }
      elseif ($action == "edit_vattu") {
          // Code cũ giữ nguyên...
          $id = $_POST["id"];
          $ten = $_POST["ten_vattu"];
          $dvt = $_POST["donvi_tinh"];
          $mota = $_POST["mota"];
          $current = VatTuDao::getById($this->pdo, $id);
          $img = $current->anhdaidien_url;
          $newImg = handleUploadImage("anh_dai_dien");
          if ($newImg) $img = $newImg;
          VatTuDao::update($this->pdo, $id, $ten, $dvt, $mota, $img);
          set_flash_message("success", "Đã cập nhật thông tin vật tư!");
      }
      elseif ($action == "delete_vattu") {
          // Code cũ giữ nguyên...
          $id = $_POST["id"];
          VatTuDao::delete($this->pdo, $id);
          set_flash_message("success", "Đã xóa vật tư!");
      }

      elseif ($action == "delete_phieunhap") {
          $idPhieu = $_POST["id"];
          
          $stmt = $this->pdo->prepare("SELECT * FROM phieunhapvattu WHERE IDPhieunhapvt = ?");
          $stmt->execute([$idPhieu]);
          $phieu = $stmt->fetch(PDO::FETCH_OBJ);

          if ($phieu && $phieu->IDNongtrai == $currentFarmID) {
              // Kiểm tra kho hiện tại có đủ để trừ không?
              $kho = Kho_VatTuDao::getById($this->pdo, $currentFarmID, $phieu->IDVattu);
              
              if ($kho && $kho->SoLuongTon < $phieu->soluong) {
                  set_flash_message("error", "Không thể xóa phiếu nhập này vì vật tư đã được sử dụng (Tồn kho < Số lượng nhập).");
              } else {
                  try {
                      $this->pdo->beginTransaction();

                      // 1. Trừ kho
                      if ($kho) {
                          $qtyMoi = $kho->SoLuongTon - $phieu->soluong;
                          Kho_VatTuDao::updateStock($this->pdo, $currentFarmID, $phieu->IDVattu, $qtyMoi);
                      }

                      // 2. Xóa phiếu nhập
                      $this->pdo->prepare("DELETE FROM phieunhapvattu WHERE IDPhieunhapvt = ?")->execute([$idPhieu]);

                      // 3. Xóa chi phí bên Tài chính (Nếu đã thanh toán)
                      if ($phieu->dathanhtoan > 0) {
                         // Lưu ý: Lý do bên VatTuController khi tạo phiếu là gì thì phải điền giống vậy vào LIKE
                         // Thường là "Chi tiền nhập vật tư..."
                         TaiChinhDao::deleteByAttributes($this->pdo, $currentFarmID, $phieu->dathanhtoan, $phieu->ngaynhap, "nhập vật tư");
                      }

                      $this->pdo->commit();
                      set_flash_message("success", "Đã xóa phiếu nhập, cập nhật kho và hủy chi phí!");
                  } catch (Exception $e) {
                      $this->pdo->rollBack();
                      set_flash_message("error", "Lỗi: " . $e->getMessage());
                  }
              }
          }
          redirect('/manager/vattu?tab=lichsunhap');
      }

      // --- SỬA LOGIC NHẬP VẬT TƯ ---
      elseif ($action == "nhap_vattu") {
        if (!$currentFarmID) redirect('/manager/vattu');

        $arrIdVattu = $_POST["id_vattu"]; // Mảng ID
        $arrSoLuong = $_POST["so_luong"]; // Mảng Số lượng
        $arrDonGia = $_POST["don_gia"];   // Mảng Đơn giá
        $arrViTri = $_POST["vi_tri"];
        $nhaCungCap = $_POST["nha_cung_cap"];
        $ghiChuChung = $_POST["ghi_chu"];
        $ngayNhap = date('Y-m-d');

        try {
          $this->pdo->beginTransaction();
          $totalMoney = 0;

          // Vòng lặp: Mỗi vật tư tạo 1 phiếu nhập riêng
          for ($i = 0; $i < count($arrIdVattu); $i++) {
             $sl = (float)$arrSoLuong[$i];
             $dg = (float)$arrDonGia[$i];
             $idVT = $arrIdVattu[$i];
             $viTri = $arrViTri[$i];
             
             if ($sl <= 0) continue;

             $thanhTien = $sl * $dg;
             $totalMoney += $thanhTien;

             // 1. Insert thẳng vào bảng PHIEUNHAPVATTU (đã gộp)
             $sql = "INSERT INTO phieunhapvattu (ngaynhap, idnguoidung, idnongtrai, idvattu, soluong, dongia, ghichu, tongtien, dathanhtoan, trangthaithanhtoan) 
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'Đã thanh toán')";
             
             $ghiChuChiTiet = "Nhập từ $nhaCungCap. $ghiChuChung";
             $stmt = $this->pdo->prepare($sql);
             $stmt->execute([$ngayNhap, $userId, $currentFarmID, $idVT, $sl, $dg, $ghiChuChiTiet, $thanhTien, $thanhTien]);

             // 2. Cập nhật Kho (Giữ nguyên logic)
             $inStock = Kho_VatTuDao::getById($this->pdo, $currentFarmID, $idVT);
             if ($inStock) {
                $sqlUpdate = "UPDATE kho_vattu SET soluongton = soluongton + ?, mota_vitri = ?, ngaycapnhat = NOW() WHERE idnongtrai = ? AND idvattu = ?";
                $stmtUp = $this->pdo->prepare($sqlUpdate);
                $stmtUp->execute([$sl, $viTri, $currentFarmID, $idVT]);
             } else {
                Kho_VatTuDao::create($this->pdo, $currentFarmID, $idVT, $sl, $viTri);
             }
          }

          // 3. Tạo phiếu Chi Tài Chính (Gộp chung 1 phiếu chi cho gọn, hoặc có thể tách nếu muốn)
          if ($totalMoney > 0) {
            require_once __DIR__ . '/../daos/TaiChinh_dao.php';
            TaiChinhDao::create($this->pdo, $ngayNhap, 'Chi', 'Nhập vật tư', $totalMoney, "Chi tiền nhập vật tư từ $nhaCungCap", $nhaCungCap, $currentFarmID, $userId);
          }

          $this->pdo->commit();
          set_flash_message("success", "Nhập kho thành công! Tổng: " . number_format($totalMoney) . "đ");
        }
        catch (Exception $e) {
          $this->pdo->rollBack();
          set_flash_message("error", "Lỗi: " . $e->getMessage());
        }
        redirect('/manager/vattu');
      }

        elseif ($action == "xuat_vattu") {
        if (!$currentFarmID) redirect('/manager/vattu');

        // Lấy dữ liệu từ form (Dạng mảng)
        $arrIdVattu = $_POST["id_vattu"]; 
        $arrSoLuong = $_POST["so_luong"];
        
        // Dữ liệu chung
        $idMuaVu = $_POST["id_mua_vu"];
        $lyDo = $_POST["ly_do"]; // hoặc $_POST["ghi_chu"] tùy theo name bên view
        $ngayXuat = date('Y-m-d H:i:s');

        // Kiểm tra mùa vụ
        $muaVu = MuaVuDao::getById($this->pdo, $idMuaVu);
        if (!$muaVu || $muaVu->trangthai != 'Đang trồng') {
           set_flash_message("error", "Lỗi: Mùa vụ không khả dụng hoặc đã kết thúc!");
           redirect('/manager/vattu?tab=lichsuxuat'); return;
        }

        try {
          $this->pdo->beginTransaction();
          
          // Lặp qua từng dòng vật tư để xử lý
          for ($i = 0; $i < count($arrIdVattu); $i++) {
              $idVT = $arrIdVattu[$i];
              $sl = (float)$arrSoLuong[$i];

              if ($sl <= 0) continue;

              // 1. Kiểm tra tồn kho cho từng món
              $inStock = Kho_VatTuDao::getById($this->pdo, $currentFarmID, $idVT);
              
              // Lấy tên vật tư để thông báo lỗi rõ ràng hơn
              $tenVattu = "Vật tư ID $idVT";
              if ($inStock) {
                  // Giả sử Kho_VatTuDao join lấy tên, nếu chưa có thì query thêm hoặc chấp nhận hiển thị ID
                  // Code đơn giản hóa kiểm tra:
              }

              if (!$inStock) {
                  throw new Exception("Vật tư (ID: $idVT) không tìm thấy trong kho.");
              }
              
              if ($inStock->SoLuongTon < $sl) {
                  throw new Exception("Tồn kho không đủ cho vật tư (ID: $idVT). Hiện có: " . number_format($inStock->SoLuongTon) . ", Muốn xuất: " . number_format($sl));
              }

              // 2. Trừ kho
              $newQty = $inStock->SoLuongTon - $sl;
              Kho_VatTuDao::updateStock($this->pdo, $currentFarmID, $idVT, $newQty);

              // 3. Tạo phiếu xuất (Sử dụng hàm createPhieuXuat đã sửa ở bước trước)
              // Lưu ý: Hàm createPhieuXuat ở VatTuDao cần khớp với tham số
              VatTuDao::createPhieuXuat($this->pdo, [
                  'ngayxuat' => $ngayXuat,
                  'idnguoidung' => $userId,
                  'idnongtrai' => $currentFarmID, // Dòng này có thể thừa nếu DAO đã bỏ, nhưng để an toàn cứ truyền
                  'idvattu' => $idVT,
                  'soluong' => $sl,
                  'ghichu' => $lyDo,
                  'idmuavu' => $idMuaVu
              ]);
          }

          $this->pdo->commit();
          set_flash_message("success", "Đã xuất vật tư thành công!");
        }
        catch (Exception $e) {
          $this->pdo->rollBack();
          set_flash_message("error", "Lỗi: " . $e->getMessage());
        }
        redirect('/manager/vattu?tab=lichsuxuat');
      }

            // --- 2. XÓA PHIẾU XUẤT (HOÀN TÁC) ---
            elseif ($action == "delete_phieuxuat") {
                $idPhieu = $_POST['id'];
                $phieu = VatTuDao::getPhieuXuatById($this->pdo, $idPhieu);

                if ($phieu && $phieu->IDNongtrai == $currentFarmID) {
                    try {
                        $this->pdo->beginTransaction();

                        // Cộng lại kho
                        $kho = Kho_VatTuDao::getById($this->pdo, $currentFarmID, $phieu->IDVattu);
                        if ($kho) {
                            $newQty = $kho->SoLuongTon + $phieu->soluong;
                            Kho_VatTuDao::updateStock($this->pdo, $currentFarmID, $phieu->IDVattu, $newQty);
                        }

                        // Xóa phiếu
                        VatTuDao::deletePhieuXuat($this->pdo, $idPhieu);

                        $this->pdo->commit();
                        set_flash_message("success", "Đã xóa phiếu xuất và hoàn lại kho!");
                    } catch (Exception $e) {
                        $this->pdo->rollBack();
                        set_flash_message("error", "Lỗi: " . $e->getMessage());
                    }
                }
                redirect('/manager/vattu?tab=lichsuxuat');
            }
    }
  }
}
?>