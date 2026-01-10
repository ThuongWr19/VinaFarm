<?php
require_once __DIR__ . '/../daos/Kho_NongSan_dao.php';
require_once __DIR__ . '/../server/GlobalFunction.php';
require_once __DIR__ . '/../daos/NongSan_dao.php';
require_once __DIR__ . '/../daos/TaiChinh_dao.php'; 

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
      if ($action == "ban_nongsan") {
        if (!$currentFarmID) redirect('/manager/kho');

        $idNongSan = $_POST["id_nongsan"];
        $loai = $_POST["loai"]; 
        $soLuongBan = (float) $_POST["so_luong_ban"];
        $donGia = (float) $_POST["don_gia"];
        $nguoiMua = $_POST["nguoi_mua"];
        $ghiChu = $_POST["ghi_chu"];
        $daThanhToan = isset($_POST["da_thanh_toan"]) && $_POST["da_thanh_toan"] !== '' ? (float) $_POST["da_thanh_toan"] : 0;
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

          $sql = "insert into phieuxuatnongsan 
                  (ngayxuat, idnguoidung, idnongtrai, idnongsan, loai, soluong, dongia, ghichu, tongtien, dathanhtoan, trangthaithanhtoan) 
                  values (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
          
          $stmt1 = $this->pdo->prepare($sql);
          $fullGhiChu = "Xuất bán cho $nguoiMua. $ghiChu";
          
          $stmt1->execute([
              $ngayBan, $userId, $currentFarmID, $idNongSan, 
              $loai, 
              $soLuongBan, $donGia, $fullGhiChu, $tongTien, $daThanhToan, $trangThai
          ]);
          
          $newQty = $khoNS->SoLuongTon - $soLuongBan;
          Kho_NongSanDao::updateKho($this->pdo, $currentFarmID, $idNongSan, $loai, $newQty);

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
      elseif ($action == "delete_phieuxuat") {
          $idPhieu = $_POST["id"];
          require_once __DIR__ . '/../daos/DonDatHang_dao.php';

          $stmt = $this->pdo->prepare("SELECT * FROM phieuxuatnongsan WHERE IDPhieuxuatns = ?");
          $stmt->execute([$idPhieu]);
          $phieu = $stmt->fetch(PDO::FETCH_OBJ);

          if ($phieu && $phieu->IDNongtrai == $currentFarmID) {
              try {
                  $this->pdo->beginTransaction();

                  if (!empty($phieu->loai)) {
                      $kho = Kho_NongSanDao::getById($this->pdo, $currentFarmID, $phieu->IDNongsan, $phieu->loai);
                      if ($kho) {
                          $qtyMoi = $kho->SoLuongTon + $phieu->soluong;
                          Kho_NongSanDao::updateKho($this->pdo, $currentFarmID, $phieu->IDNongsan, $phieu->loai, $qtyMoi);
                      }
                  }

                  if (preg_match('/Trả hàng đơn #(\d+)/', $phieu->ghichu, $matches)) {
                      $idDonHangGoc = $matches[1];
                      $donHang = DonDatHangDao::getById($this->pdo, $idDonHangGoc);
                      
                      if ($donHang && $donHang->TrangThai == 'Đã giao') {
                          DonDatHangDao::delete($this->pdo, $idDonHangGoc);
                      }
                  }

                  $this->pdo->prepare("delete from phieuxuatnongsan where IDPhieuxuatns = ?")->execute([$idPhieu]);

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

                  Kho_NongSanDao::importStock($this->pdo, $currentFarmID, $idNongSan, $loai, $soLuong, $viTri);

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
              $kho = Kho_NongSanDao::getById($this->pdo, $currentFarmID, $phieu->IDNongsan, $phieu->loai);
              
              if ($kho && $kho->SoLuongTon < $phieu->soluong) {
                  set_flash_message("error", "Không thể xóa phiếu nhập này vì hàng đã được xuất bán/tiêu thụ (Tồn kho < Số lượng nhập).");
              } else {
                  try {
                      $this->pdo->beginTransaction();

                      if ($kho) {
                          $qtyMoi = $kho->SoLuongTon - $phieu->soluong;
                          Kho_NongSanDao::updateKho($this->pdo, $currentFarmID, $phieu->IDNongsan, $phieu->loai, $qtyMoi);
                      }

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

      elseif ($action == "create_donhang") {
          if (!$currentFarmID) redirect('/manager/kho');
          require_once __DIR__ . '/../daos/DonDatHang_dao.php'; 

          $idNongSan = $_POST["id_nongsan"];
          $loai = $_POST["loai"];
          $nguoiMua = $_POST["nguoi_mua"];
          $soLuong = (float)$_POST["so_luong"];
          $donGia = (float)$_POST["don_gia"];
          $tienCoc = (float)$_POST["tien_coc"];
          $ngayGiao = $_POST["ngay_giao_du_kien"];
          $ghiChu = $_POST["ghi_chu"];
          $ngayDat = date('Y-m-d');

          $khoNS = Kho_NongSanDao::getById($this->pdo, $currentFarmID, $idNongSan, $loai);
          
          if (!$khoNS || $khoNS->SoLuongTon < $soLuong) {
              $tonHienTai = $khoNS ? $khoNS->SoLuongTon : 0;
              set_flash_message("error", "Không đủ hàng để giữ! Tồn kho: " . number_format($tonHienTai));
          } else {
              try {
                  $this->pdo->beginTransaction();
                  
                  $newQty = $khoNS->SoLuongTon - $soLuong;
                  Kho_NongSanDao::updateKho($this->pdo, $currentFarmID, $idNongSan, $loai, $newQty);

                  DonDatHangDao::create($this->pdo, [
                      'idnongtrai' => $currentFarmID, 'idnongsan' => $idNongSan, 'loai' => $loai,
                      'nguoimua' => $nguoiMua, 'soluong' => $soLuong, 'dongia' => $donGia,
                      'dacoc' => $tienCoc, 'ngaydat' => $ngayDat, 'ngaygiao' => $ngayGiao, 'ghichu' => $ghiChu
                  ]);
                  
                  $newOrderId = $this->pdo->lastinsertId();

                  if ($tienCoc > 0) {
                      TaiChinhDao::create($this->pdo, $ngayDat, 'Thu', 'Tiền cọc', $tienCoc, "Thu cọc đơn hàng #$newOrderId của $nguoiMua", $nguoiMua, $currentFarmID, $userId);
                  }

                  $this->pdo->commit();
                  set_flash_message("success", "Đã tạo đơn và giữ hàng thành công!");
              } catch (Exception $e) {
                  $this->pdo->rollBack();
                  set_flash_message("error", "Lỗi: " . $e->getMessage());
              }
          }
          redirect('/manager/kho?tab=dathang');
      }

      elseif ($action == "giao_donhang") {
          $idDonHang = $_POST["id_donhang"];
          require_once __DIR__ . '/../daos/DonDatHang_dao.php';
          $donHang = DonDatHangDao::getById($this->pdo, $idDonHang);

          if ($donHang && $donHang->IDNongtrai == $currentFarmID && $donHang->TrangThai == 'Chờ giao') {
              try {
                  $this->pdo->beginTransaction();
                  
                  $tongTien = $donHang->SoLuong * $donHang->DonGia;
                  $stmtXK = $this->pdo->prepare("insert into phieuxuatnongsan (ngayxuat, idnguoidung, idnongtrai, idnongsan, loai, soluong, dongia, ghichu, tongtien, dathanhtoan, trangthaithanhtoan) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                  
                  $stmtXK->execute([
                      date('Y-m-d'), $userId, $currentFarmID, $donHang->IDNongsan, $donHang->Loai, 
                      $donHang->SoLuong, $donHang->DonGia, 
                      "Trả hàng đơn #$idDonHang. " . $donHang->GhiChu, 
                      $tongTien, $tongTien, 'Đã thanh toán'
                  ]);

                  $conThieu = $tongTien - $donHang->DaCoc;
                  if ($conThieu > 0) {
                      TaiChinhDao::create($this->pdo, date('Y-m-d'), 'Thu', 'Bán nông sản', $conThieu, "Thu nốt tiền đơn #$idDonHang", $donHang->NguoiMua, $currentFarmID, $userId);
                  }
                  DonDatHangDao::updateStatus($this->pdo, $idDonHang, 'Đã giao');
                  
                  $this->pdo->commit();
                  set_flash_message("success", "Đã giao hàng và ghi nhận doanh thu!");
              } catch (Exception $e) {
                  $this->pdo->rollBack();
                  set_flash_message("error", "Lỗi: " . $e->getMessage());
              }
          }
          redirect('/manager/kho?tab=dathang');
      }
      elseif ($action == "edit_donhang") {
          $idDonHang = $_POST["id_donhang"];
          require_once __DIR__ . '/../daos/DonDatHang_dao.php';
          
          $donHang = DonDatHangDao::getById($this->pdo, $idDonHang);
          if ($donHang && $donHang->IDNongtrai == $currentFarmID) {
              if ($donHang->TrangThai == 'Đã giao') {
                  set_flash_message("error", "Không thể sửa đơn hàng đã giao hoàn tất!");
              } else {
                  $newIdNS = $_POST["id_nongsan"];
                  $newLoai = $_POST["loai"];
                  $newQty = (float)$_POST["so_luong"];
                  $newNguoiMua = $_POST["nguoi_mua"];
                  $newCoc = (float)$_POST["tien_coc"];
                  
                  if ($newIdNS != $donHang->IDNongsan || $newLoai != $donHang->Loai) {
                       set_flash_message("error", "Để thay đổi loại sản phẩm, vui lòng hủy đơn này và tạo đơn mới.");
                       redirect('/manager/kho?tab=dathang');
                       return;
                  }

                  $diff = $newQty - $donHang->SoLuong;

                  try {
                      $this->pdo->beginTransaction();

                      if ($diff != 0) {
                          $khoNS = Kho_NongSanDao::getById($this->pdo, $currentFarmID, $donHang->IDNongsan, $donHang->Loai);
                          if ($diff > 0) {
                              if (!$khoNS || $khoNS->SoLuongTon < $diff) throw new Exception("Không đủ hàng để tăng số lượng.");
                              Kho_NongSanDao::updateKho($this->pdo, $currentFarmID, $donHang->IDNongsan, $donHang->Loai, $khoNS->SoLuongTon - $diff);
                          } else {
                              $currentStock = $khoNS ? $khoNS->SoLuongTon : 0;
                              Kho_NongSanDao::updateKho($this->pdo, $currentFarmID, $donHang->IDNongsan, $donHang->Loai, $currentStock - $diff); // diff âm nên trừ là cộng
                          }
                      }

                      if ($donHang->DaCoc != $newCoc) {
                          $searchLydo = "Thu cọc đơn hàng #$idDonHang%";
                          $phieuThu = TaiChinhDao::getPhieuByLydo($this->pdo, $currentFarmID, $searchLydo);

                          if ($phieuThu) {
                              if ($newCoc == 0) {
                                  TaiChinhDao::delete($this->pdo, $phieuThu->IDPhieu, $currentFarmID);
                              } else {
                                  TaiChinhDao::update($this->pdo, $phieuThu->IDPhieu, $phieuThu->ngaylap, $phieuThu->loaiphieu, $phieuThu->phanloai, $newCoc, $phieuThu->lydo, $newNguoiMua, $currentFarmID);
                              }
                          } else {
                              if ($newCoc > 0) {
                                  TaiChinhDao::create($this->pdo, date('Y-m-d'), 'Thu', 'Tiền cọc', $newCoc, "Thu cọc đơn hàng #$idDonHang của $newNguoiMua", $newNguoiMua, $currentFarmID, $userId);
                              }
                          }
                      }

                      $data = [
                          'idnongsan' => $newIdNS,
                          'loai' => $newLoai,
                          'nguoimua' => $newNguoiMua,
                          'soluong' => $newQty,
                          'dongia' => (float)$_POST["don_gia"],
                          'dacoc' => $newCoc,
                          'ngaygiao' => $_POST["ngay_giao_du_kien"],
                          'ghichu' => $_POST["ghi_chu"]
                      ];
                      
                      DonDatHangDao::update($this->pdo, $idDonHang, $data);
                      $this->pdo->commit();
                      set_flash_message("success", "Đã cập nhật đơn hàng, kho và tài chính!");
                  } catch (Exception $e) {
                      $this->pdo->rollBack();
                      set_flash_message("error", "Lỗi: " . $e->getMessage());
                  }
              }
          }
          redirect('/manager/kho?tab=dathang');
      }

      elseif ($action == "delete_donhang") {
          $idDonHang = $_POST["id"];
          require_once __DIR__ . '/../daos/DonDatHang_dao.php';

          $donHang = DonDatHangDao::getById($this->pdo, $idDonHang);
          if ($donHang && $donHang->IDNongtrai == $currentFarmID) {
              if ($donHang->TrangThai == 'Đã giao') {
                  set_flash_message("error", "Không thể xóa đơn hàng đã giao.");
              } else {
                  try {
                      $this->pdo->beginTransaction();

                      if ($donHang->TrangThai == 'Chờ giao') {
                           $khoNS = Kho_NongSanDao::getById($this->pdo, $currentFarmID, $donHang->IDNongsan, $donHang->Loai);
                           if ($khoNS) {
                               $qtyMoi = $khoNS->SoLuongTon + $donHang->SoLuong;
                               Kho_NongSanDao::updateKho($this->pdo, $currentFarmID, $donHang->IDNongsan, $donHang->Loai, $qtyMoi);
                           } else {
                               Kho_NongSanDao::importNongSan($this->pdo, $currentFarmID, $donHang->IDNongsan, $donHang->Loai, $donHang->SoLuong);
                           }
                      }

                      $searchLydo = "Thu cọc đơn hàng #$idDonHang%";
                      $phieuThu = TaiChinhDao::getPhieuByLydo($this->pdo, $currentFarmID, $searchLydo);
                      if ($phieuThu) {
                          TaiChinhDao::delete($this->pdo, $phieuThu->IDPhieu, $currentFarmID);
                      }

                      DonDatHangDao::delete($this->pdo, $idDonHang);
                      
                      $this->pdo->commit();
                      set_flash_message("success", "Đã xóa đơn hàng, hoàn kho và xóa phiếu thu cọc!");
                  } catch (Exception $e) {
                      $this->pdo->rollBack();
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