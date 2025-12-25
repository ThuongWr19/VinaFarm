<?php
require_once __DIR__ . '/../daos/Kho_NongSan_dao.php';
require_once __DIR__ . '/../server/GlobalFunction.php';
require_once __DIR__ . '/../daos/NongSan_dao.php';
require_once __DIR__ . '/../daos/TaiChinh_dao.php'; // Import để xóa dòng tiền

class KhoController {
  private $pdo;

  public function __construct($pdo) {
    $this->pdo = $pdo;
  }

  public function handleRequest() {
    $currentFarmID = $_SESSION["currentFarmID"] ?? NULL;
    $userId = get_current_user_id();

    if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["action"])) {
      $action = $_POST["action"];

      // --- 1. NHẬP KHO NÔNG SẢN ---

      // --- 2. BÁN NÔNG SẢN (Sửa: Lưu thêm cột 'loai') ---
      if ($action == "ban_nongsan") {
        if (!$currentFarmID) redirect('/manager/kho');

        $idNongSan = $_POST["id_nongsan"];
        $loai = $_POST["loai"]; // Lấy loại sản phẩm
        $soLuongBan = (float) $_POST["so_luong_ban"];
        $donGia = (float) $_POST["don_gia"];
        $nguoiMua = $_POST["nguoi_mua"];
        $ghiChu = $_POST["ghi_chu"];
        $daThanhToan = isset($_POST["da_thanh_toan"]) && $_POST["da_thanh_toan"] !== '' ? (float) $_POST["da_thanh_toan"] : 0;
        $ngayBan = date('Y-m-d');

        // Kiểm tra tồn kho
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

          // Lưu phiếu xuất (Lưu cả LOẠI)
          $sql = "INSERT INTO phieuxuatnongsan 
                  (ngayxuat, idnguoidung, idnongtrai, idnongsan, loai, soluong, dongia, ghichu, tongtien, dathanhtoan, trangthaithanhtoan) 
                  VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
          
          $stmt1 = $this->pdo->prepare($sql);
          $fullGhiChu = "Xuất bán cho $nguoiMua. $ghiChu";
          
          $stmt1->execute([
              $ngayBan, $userId, $currentFarmID, $idNongSan, 
              $loai, 
              $soLuongBan, $donGia, $fullGhiChu, $tongTien, $daThanhToan, $trangThai
          ]);
          
          // Trừ kho
          $newQty = $khoNS->SoLuongTon - $soLuongBan;
          Kho_NongSanDao::updateKho($this->pdo, $currentFarmID, $idNongSan, $loai, $newQty);

          // Tạo phiếu thu tài chính
          if ($daThanhToan > 0) {
            TaiChinhDao::create($this->pdo, $ngayBan, 'Thu', 'Bán nông sản', $daThanhToan, "Thu tiền bán nông sản ($fullGhiChu)", $nguoiMua, $currentFarmID, $userId);
          }

          $this->pdo->commit();
          set_flash_message("success", "Xuất bán thành công! Đã thu: " . number_format($daThanhToan) . " VNĐ");

        } catch (Exception $e) {
          $this->pdo->rollBack();
          set_flash_message("error", "Lỗi giao dịch: " . $e->getMessage());
        }
        redirect('/manager/kho?tab=kho');
      }

      // --- 3. XÓA PHIẾU XUẤT (Logic mới: Hoàn kho + Xóa tiền) ---
      elseif ($action == "delete_phieuxuat") {
          $idPhieu = $_POST["id"];

          // Import DAO Đơn đặt hàng
          require_once __DIR__ . '/../daos/DonDatHang_dao.php';

          // Lấy thông tin phiếu xuất
          $stmt = $this->pdo->prepare("SELECT * FROM phieuxuatnongsan WHERE IDPhieuxuatns = ?");
          $stmt->execute([$idPhieu]);
          $phieu = $stmt->fetch(PDO::FETCH_OBJ);

          if ($phieu && $phieu->IDNongtrai == $currentFarmID) {
              try {
                  $this->pdo->beginTransaction();

                  // 1. Cộng lại kho (Hoàn kho)
                  if (!empty($phieu->loai)) {
                      $kho = Kho_NongSanDao::getById($this->pdo, $currentFarmID, $phieu->IDNongsan, $phieu->loai);
                      if ($kho) {
                          $qtyMoi = $kho->SoLuongTon + $phieu->soluong;
                          Kho_NongSanDao::updateKho($this->pdo, $currentFarmID, $phieu->IDNongsan, $phieu->loai, $qtyMoi);
                      }
                  }

                  // 2. Xử lý Đơn đặt hàng liên quan (Logic Mới)
                  // Kiểm tra ghi chú có chứa "Trả hàng đơn #ID" không
                  if (preg_match('/Trả hàng đơn #(\d+)/', $phieu->ghichu, $matches)) {
                      $idDonHangGoc = $matches[1];
                      $donHang = DonDatHangDao::getById($this->pdo, $idDonHangGoc);
                      
                      // Nếu đơn hàng tồn tại và đang ở trạng thái 'Đã giao' -> Xóa luôn
                      if ($donHang && $donHang->TrangThai == 'Đã giao') {
                          DonDatHangDao::delete($this->pdo, $idDonHangGoc);
                      }
                  }

                  // 3. Xóa phiếu xuất
                  $this->pdo->prepare("DELETE FROM phieuxuatnongsan WHERE IDPhieuxuatns = ?")->execute([$idPhieu]);

                  // 4. Xóa doanh thu bên Tài chính (Nếu đã thanh toán)
                  if ($phieu->dathanhtoan > 0) {
                      TaiChinhDao::deleteByAttributes($this->pdo, $currentFarmID, $phieu->dathanhtoan, $phieu->ngayxuat, "Thu tiền bán nông sản");
                  }

                  $this->pdo->commit();
                  set_flash_message("success", "Đã xóa phiếu xuất, hoàn kho và xóa đơn đặt hàng tương ứng!");
              } catch (Exception $e) {
                  $this->pdo->rollBack();
                  set_flash_message("error", "Lỗi: " . $e->getMessage());
              }
          }
          redirect('/manager/kho?tab=lichsuxuat'); 
      }
      elseif ($action == "import_nongsan") {
          if (!$currentFarmID) redirect('/manager/kho');

          $idNongSan = $_POST["id_nongsan"];
          $loai = $_POST["loai"]; 
          $soLuong = (float)$_POST["so_luong"];
          $viTri = $_POST["vi_tri"];
          $ngayNhap = date('Y-m-d');

          if ($soLuong <= 0) {
              set_flash_message("error", "Số lượng nhập phải lớn hơn 0");
          } else {
              try {
                  $this->pdo->beginTransaction();

                  // 1. Tăng tồn kho (Logic cũ)
                  Kho_NongSanDao::importStock($this->pdo, $currentFarmID, $idNongSan, $loai, $soLuong, $viTri);

                  // 2. Lưu lịch sử nhập (Logic MỚI)
                  Kho_NongSanDao::createPhieuNhap($this->pdo, [
                      'ngaynhap' => $ngayNhap,
                      'idnguoidung' => $userId,
                      'idnongtrai' => $currentFarmID,
                      'idnongsan' => $idNongSan,
                      'loai' => $loai,
                      'soluong' => $soLuong,
                      'ghichu' => "Nhập kho thủ công. Vị trí: " . $viTri
                  ]);

                  $this->pdo->commit();
                  set_flash_message("success", "Đã nhập kho và lưu lịch sử thành công!");

              } catch (Exception $e) {
                  $this->pdo->rollBack();
                  set_flash_message("error", "Lỗi: " . $e->getMessage());
              }
          }
          redirect('/manager/kho?tab=kho');
      }

      elseif ($action == "delete_phieunhap") {
          $idPhieu = $_POST["id"];
          
          $phieu = Kho_NongSanDao::getPhieuNhapById($this->pdo, $idPhieu);

          if ($phieu && $phieu->IDNongtrai == $currentFarmID) {
              // Kiểm tra kho hiện tại có đủ để trừ không (tránh âm kho nếu hàng đã bán)
              $kho = Kho_NongSanDao::getById($this->pdo, $currentFarmID, $phieu->IDNongsan, $phieu->loai);
              
              if ($kho && $kho->SoLuongTon < $phieu->soluong) {
                  set_flash_message("error", "Không thể xóa phiếu nhập này vì hàng đã được xuất bán/tiêu thụ (Tồn kho < Số lượng nhập).");
              } else {
                  try {
                      $this->pdo->beginTransaction();

                      // 1. Trừ kho
                      if ($kho) {
                          $qtyMoi = $kho->SoLuongTon - $phieu->soluong;
                          Kho_NongSanDao::updateKho($this->pdo, $currentFarmID, $phieu->IDNongsan, $phieu->loai, $qtyMoi);
                      }

                      // 2. Xóa phiếu nhập
                      Kho_NongSanDao::deletePhieuNhap($this->pdo, $idPhieu);

                      $this->pdo->commit();
                      set_flash_message("success", "Đã xóa phiếu nhập và cập nhật lại kho!");
                  } catch (Exception $e) {
                      $this->pdo->rollBack();
                      set_flash_message("error", "Lỗi: " . $e->getMessage());
                  }
              }
          }
          redirect('/manager/kho?tab=lichsunhap');
      }

      // --- CÁC HÀM QUẢN LÝ DANH MỤC NÔNG SẢN (Giữ nguyên) ---
      elseif ($action == "them_nongsan") {
        $ten = $_POST["ten_nong_san"];
        $dvt = $_POST["don_vi_tinh"];
        $mota = $_POST["mo_ta"];
        $img = handleUploadImage("anh_dai_dien");
        NongSanDao::create($this->pdo, $ten, $dvt, $mota, $img);
        set_flash_message("success", "Đã thêm nông sản mới!");
        redirect('/manager/kho?tab=danhmuc');
      }
      elseif ($action == "edit_nongsan") {
        $id = $_POST["id"];
        $ten = $_POST["ten_nong_san"];
        $dvt = $_POST["don_vi_tinh"];
        $mota = $_POST["mo_ta"];
        $current = NongSanDao::getById($this->pdo, $id);
        $img = $current->anhDaiDien_URL;
        $newImg = handleUploadImage("anh_dai_dien");
        if ($newImg) $img = $newImg;
        NongSanDao::update($this->pdo, $id, $ten, $dvt, $mota, $img);
        set_flash_message("success", "Đã cập nhật thông tin!");
        redirect('/manager/kho?tab=danhmuc');
      }
      elseif ($action == "delete_nongsan") {
        $id = $_POST["id"];
        
        try {
            NongSanDao::delete($this->pdo, $id);
            set_flash_message("success", "Đã xóa nông sản thành công!");
        } catch (PDOException $e) {
            if ($e->getCode() == '23000') {
                set_flash_message("error", "Không thể xóa: Nông sản này đang có trong dữ liệu Mùa vụ hoặc Kho hàng.");
            } else {
                set_flash_message("error", "Lỗi hệ thống: " . $e->getMessage());
            }
        }
        redirect('/manager/kho?tab=danhmuc');
      }

      elseif ($action == "create_preorder") {
          if (!$currentFarmID) redirect('/manager/kho');
          require_once __DIR__ . '/../daos/DonDatHang_dao.php'; // Import DAO

          $idNongSan = $_POST["id_nongsan"];
          $loai = $_POST["loai"];
          $nguoiMua = $_POST["nguoi_mua"];
          $soLuong = (float)$_POST["so_luong"];
          $donGia = (float)$_POST["don_gia"];
          $tienCoc = (float)$_POST["tien_coc"];
          $ngayGiao = $_POST["ngay_giao_du_kien"];
          $ghiChu = $_POST["ghi_chu"];
          $ngayDat = date('Y-m-d');

          try {
              $this->pdo->beginTransaction();
              DonDatHangDao::create($this->pdo, [
                  'idnongtrai' => $currentFarmID, 'idnongsan' => $idNongSan, 'loai' => $loai,
                  'nguoimua' => $nguoiMua, 'soluong' => $soLuong, 'dongia' => $donGia,
                  'dacoc' => $tienCoc, 'ngaydat' => $ngayDat, 'ngaygiao' => $ngayGiao, 'ghichu' => $ghiChu
              ]);
              if ($tienCoc > 0) {
                  TaiChinhDao::create($this->pdo, $ngayDat, 'Thu', 'Tiền cọc', $tienCoc, "Thu cọc của $nguoiMua", $nguoiMua, $currentFarmID, $userId);
              }
              $this->pdo->commit();
              set_flash_message("success", "Đã tạo đơn đặt hàng!");
          } catch (Exception $e) {
              $this->pdo->rollBack();
              set_flash_message("error", "Lỗi: " . $e->getMessage());
          }
          redirect('/manager/kho?tab=dathang');
      }

      elseif ($action == "fulfill_preorder") {
          $idDonHang = $_POST["id_donhang"];
          require_once __DIR__ . '/../daos/DonDatHang_dao.php';
          $donHang = DonDatHangDao::getById($this->pdo, $idDonHang);

          if ($donHang && $donHang->IDNongtrai == $currentFarmID && $donHang->TrangThai == 'Chờ giao') {
              $khoNS = Kho_NongSanDao::getById($this->pdo, $currentFarmID, $donHang->IDNongsan, $donHang->Loai);
              
              // Kiểm tra tồn kho trước khi trả hàng
              if (!$khoNS || $khoNS->SoLuongTon < $donHang->SoLuong) {
                  set_flash_message("error", "Kho không đủ hàng (Cần: $donHang->SoLuong, Có: " . ($khoNS->SoLuongTon ?? 0) . ")");
              } else {
                  try {
                      $this->pdo->beginTransaction();
                      
                      // 1. Trừ kho
                      $newQty = $khoNS->SoLuongTon - $donHang->SoLuong;
                      Kho_NongSanDao::updateKho($this->pdo, $currentFarmID, $donHang->IDNongsan, $donHang->Loai, $newQty);

                      // 2. Tạo phiếu xuất kho
                      $tongTien = $donHang->SoLuong * $donHang->DonGia;
                      $stmtXK = $this->pdo->prepare("INSERT INTO phieuxuatnongsan (ngayxuat, idnguoidung, idnongtrai, idnongsan, loai, soluong, dongia, ghichu, tongtien, dathanhtoan, trangthaithanhtoan) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                      $stmtXK->execute([date('Y-m-d'), $userId, $currentFarmID, $donHang->IDNongsan, $donHang->Loai, $donHang->SoLuong, $donHang->DonGia, "Trả hàng đơn #$idDonHang. " . $donHang->GhiChu, $tongTien, $tongTien, 'Đã thanh toán']);

                      // 3. Thu nốt tiền (nếu còn thiếu)
                      $conThieu = $tongTien - $donHang->DaCoc;
                      if ($conThieu > 0) {
                          TaiChinhDao::create($this->pdo, date('Y-m-d'), 'Thu', 'Bán nông sản', $conThieu, "Thu nốt tiền đơn #$idDonHang", $donHang->NguoiMua, $currentFarmID, $userId);
                      }

                      // 4. Cập nhật trạng thái
                      DonDatHangDao::updateStatus($this->pdo, $idDonHang, 'Đã giao');
                      
                      $this->pdo->commit();
                      set_flash_message("success", "Đã xuất kho và hoàn tất đơn hàng!");
                  } catch (Exception $e) {
                      $this->pdo->rollBack();
                      set_flash_message("error", "Lỗi: " . $e->getMessage());
                  }
              }
          }
          redirect('/manager/kho?tab=dathang');
      }
      elseif ($action == "edit_preorder") {
          $idDonHang = $_POST["id_donhang"];
          require_once __DIR__ . '/../daos/DonDatHang_dao.php';
          
          // Kiểm tra quyền sở hữu
          $donHang = DonDatHangDao::getById($this->pdo, $idDonHang);
          if ($donHang && $donHang->IDNongtrai == $currentFarmID) {
              if ($donHang->TrangThai == 'Đã giao') {
                  set_flash_message("error", "Không thể sửa đơn hàng đã giao hoàn tất!");
              } else {
                  $data = [
                      'idnongsan' => $_POST["id_nongsan"],
                      'loai' => $_POST["loai"],
                      'nguoimua' => $_POST["nguoi_mua"],
                      'soluong' => (float)$_POST["so_luong"],
                      'dongia' => (float)$_POST["don_gia"],
                      'dacoc' => (float)$_POST["tien_coc"],
                      'ngaygiao' => $_POST["ngay_giao_du_kien"],
                      'ghichu' => $_POST["ghi_chu"]
                  ];
                  
                  try {
                      DonDatHangDao::update($this->pdo, $idDonHang, $data);
                      set_flash_message("success", "Đã cập nhật thông tin đơn hàng!");
                  } catch (Exception $e) {
                      set_flash_message("error", "Lỗi: " . $e->getMessage());
                  }
              }
          }
          redirect('/manager/kho?tab=dathang');
      }

      // --- MỚI: XÓA ĐƠN ĐẶT HÀNG ---
      elseif ($action == "delete_preorder") {
          $idDonHang = $_POST["id"];
          require_once __DIR__ . '/../daos/DonDatHang_dao.php';

          $donHang = DonDatHangDao::getById($this->pdo, $idDonHang);
          if ($donHang && $donHang->IDNongtrai == $currentFarmID) {
              if ($donHang->TrangThai == 'Đã giao') {
                  set_flash_message("error", "Không thể xóa đơn hàng đã giao (liên quan đến lịch sử xuất kho).");
              } else {
                  try {
                      DonDatHangDao::delete($this->pdo, $idDonHang);
                      // Lưu ý: Nếu muốn xóa cả dòng tiền 'Thu cọc' trong bảng taichinh thì cần xử lý thêm ở đây.
                      // Hiện tại chỉ xóa đơn để giữ an toàn dữ liệu tài chính.
                      set_flash_message("success", "Đã xóa đơn đặt hàng!");
                  } catch (Exception $e) {
                      set_flash_message("error", "Lỗi: " . $e->getMessage());
                  }
              }
          }
          redirect('/manager/kho?tab=dathang');
      }
    }
  }
}
?>