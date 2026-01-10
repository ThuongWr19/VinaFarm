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

      if ($action == "add_vattu") {
        $ten = $_POST["ten_vattu"];
        $dvt = $_POST["donvi_tinh"];
        $mota = $_POST["mota"];
        $img = handleUploadImage("anh_dai_dien");
        VatTuDao::create($this->pdo, $ten, $dvt, $mota, $img);
        set_flash_message("success", "Đã thêm loại vật tư mới!");
      }
      elseif ($action == "edit_vattu") {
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
        $id = $_POST["id"];
        try {
            VatTuDao::delete($this->pdo, $id);
            
            set_flash_message("success", "Đã xóa vật tư thành công!");
        } catch (Exception $e) {
            set_flash_message("error", "Lỗi: " . $e->getMessage());
        }

        redirect('/manager/vattu?tab=vattu-lists');
      }

      elseif ($action == "delete_phieunhap") {
          $idPhieu = $_POST["id"];
          
          $stmt = $this->pdo->prepare("SELECT * FROM phieunhapvattu WHERE IDPhieunhapvt = ?");
          $stmt->execute([$idPhieu]);
          $phieu = $stmt->fetch(PDO::FETCH_OBJ);

          if ($phieu && $phieu->IDNongtrai == $currentFarmID) {
              $kho = Kho_VatTuDao::getById($this->pdo, $currentFarmID, $phieu->IDVattu);
              
              if ($kho && $kho->SoLuongTon < $phieu->soluong) {
                  set_flash_message("error", "Không thể xóa phiếu nhập này vì vật tư đã được sử dụng (Tồn kho < Số lượng nhập).");
              } else {
                  try {
                      $this->pdo->beginTransaction();
                      if ($kho) {
                          $qtyMoi = $kho->SoLuongTon - $phieu->soluong;
                          Kho_VatTuDao::updateStock($this->pdo, $currentFarmID, $phieu->IDVattu, $qtyMoi);
                      }

                      $this->pdo->prepare("DELETE FROM phieunhapvattu WHERE IDPhieunhapvt = ?")->execute([$idPhieu]);

                      if ($phieu->dathanhtoan > 0) {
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

      elseif ($action == "nhap_vattu") {
        if (!$currentFarmID) redirect('/manager/vattu');

        $arrIdVattu = $_POST["id_vattu"];
        $arrSoLuong = $_POST["so_luong"];
        $arrDonGia = $_POST["don_gia"];
        $arrViTri = $_POST["vi_tri"];
        $nhaCungCap = $_POST["nha_cung_cap"];
        $ghiChuChung = $_POST["ghi_chu"];
        $ngayNhap = date('Y-m-d');

        try {
          $this->pdo->beginTransaction();
          $totalMoney = 0;

          for ($i = 0; $i < count($arrIdVattu); $i++) {
             $sl = (float)$arrSoLuong[$i];
             $dg = (float)$arrDonGia[$i];
             $idVT = $arrIdVattu[$i];
             $viTri = $arrViTri[$i];
             
             if ($sl <= 0) continue;

             $thanhTien = $sl * $dg;
             $totalMoney += $thanhTien;

             $sql = "INSERT INTO phieunhapvattu (ngaynhap, idnguoidung, idnongtrai, idvattu, soluong, dongia, ghichu, tongtien, dathanhtoan, trangthaithanhtoan) 
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'Đã thanh toán')";
             
             $ghiChuChiTiet = "Nhập từ $nhaCungCap. $ghiChuChung";
             $stmt = $this->pdo->prepare($sql);
             $stmt->execute([$ngayNhap, $userId, $currentFarmID, $idVT, $sl, $dg, $ghiChuChiTiet, $thanhTien, $thanhTien]);

             $inStock = Kho_VatTuDao::getById($this->pdo, $currentFarmID, $idVT);
             if ($inStock) {
                $sqlUpdate = "UPDATE kho_vattu SET soluongton = soluongton + ?, mota_vitri = ?, ngaycapnhat = NOW() WHERE idnongtrai = ? AND idvattu = ?";
                $stmtUp = $this->pdo->prepare($sqlUpdate);
                $stmtUp->execute([$sl, $viTri, $currentFarmID, $idVT]);
             } else {
                Kho_VatTuDao::create($this->pdo, $currentFarmID, $idVT, $sl, $viTri);
             }
          }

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

        $arrIdVattu = $_POST["id_vattu"]; 
        $arrSoLuong = $_POST["so_luong"];
        
        $idMuaVu = $_POST["id_mua_vu"];
        $lyDo = $_POST["ly_do"];
        $ngayXuat = date('Y-m-d H:i:s');

        $muaVu = MuaVuDao::getById($this->pdo, $idMuaVu);
        if (!$muaVu || $muaVu->trangthai != 'Đang trồng') {
           set_flash_message("error", "Lỗi: Mùa vụ không khả dụng hoặc đã kết thúc!");
           redirect('/manager/vattu?tab=lichsuxuat'); return;
        }

        try {
          $this->pdo->beginTransaction();
          
          for ($i = 0; $i < count($arrIdVattu); $i++) {
              $idVT = $arrIdVattu[$i];
              $sl = (float)$arrSoLuong[$i];

              if ($sl <= 0) continue;

              $inStock = Kho_VatTuDao::getById($this->pdo, $currentFarmID, $idVT);
              
              $tenVattu = "Vật tư ID $idVT";
              if ($inStock) {
                  // Gọi VatTuDao để lấy thông tin chi tiết (bao gồm tên vật tư)
                  $vattuInfo = VatTuDao::getById($this->pdo, $idVT);
                  if ($vattuInfo) {
                      $tenVattu = $vattuInfo->ten_vattu;
                  }
              }

              if (!$inStock) {
                  throw new Exception("Vật tư '$tenVattu' không tìm thấy trong kho.");
              }
              
              if ($inStock->SoLuongTon < $sl) {
                  throw new Exception("Tồn kho không đủ cho vật tư '$tenVattu'. Hiện có: " . number_format($inStock->SoLuongTon) . ", Muốn xuất: " . number_format($sl));
              }

              // 2. Trừ kho
              $newQty = $inStock->SoLuongTon - $sl;
              Kho_VatTuDao::updateStock($this->pdo, $currentFarmID, $idVT, $newQty);

              VatTuDao::createPhieuXuat($this->pdo, [
                  'ngayxuat' => $ngayXuat,
                  'idnguoidung' => $userId,
                  'idnongtrai' => $currentFarmID,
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
      elseif ($action == "delete_phieuxuat") {
          $idPhieu = $_POST['id'];
          $phieu = VatTuDao::getPhieuXuatById($this->pdo, $idPhieu);

          if ($phieu && $phieu->IDNongtrai == $currentFarmID) {
              try {
                  $this->pdo->beginTransaction();

                  $kho = Kho_VatTuDao::getById($this->pdo, $currentFarmID, $phieu->IDVattu);
                  if ($kho) {
                      $newQty = $kho->SoLuongTon + $phieu->soluong;
                      Kho_VatTuDao::updateStock($this->pdo, $currentFarmID, $phieu->IDVattu, $newQty);
                  }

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