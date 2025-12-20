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
        if ($newImg)
          $img = $newImg;

        VatTuDao::update($this->pdo, $id, $ten, $dvt, $mota, $img);
        set_flash_message("success", "Đã cập nhật thông tin vật tư!");
      }
      elseif ($action == "delete_vattu") {
        $id = $_POST["id"];
        VatTuDao::delete($this->pdo, $id);
        set_flash_message("success", "Đã xóa vật tư!");
      }
      elseif ($action == "nhap_vattu") {
        if (!$currentFarmID)
          redirect('/manager/vattu');

        $arrIdVattu = $_POST["id_vattu"];
        $arrSoLuong = $_POST["so_luong"];
        $arrDonGia = $_POST["don_gia"];
        $arrViTri = $_POST["vi_tri"];
        $nhaCungCap = $_POST["nha_cung_cap"];
        $ngayNhap = date('Y-m-d');

        $tongTienPhieu = 0;
        for ($i = 0; $i < count($arrIdVattu); $i++) {
          $tongTienPhieu += (float) $arrSoLuong[$i] * (float) $arrDonGia[$i];
        }

        try {
          $this->pdo->beginTransaction();

          $sql1 = "insert into phieunhapvattu (ngaynhap, idnguoidung, idnongtrai, ghichu, tongtien, dathanhtoan, trangthaithanhtoan) 
                                                        values (?, ?, ?, ?, ?, ?, 'Đã thanh toán')";

          $stmt1 = $this->pdo->prepare($sql1);
          $stmt1->execute([$ngayNhap, $userId, $currentFarmID, "Nhập từ $nhaCungCap. " . $_POST["ghi_chu"], $tongTienPhieu, $tongTienPhieu]);
          $idPhieuNhap = $this->pdo->lastInsertId();

          for ($i = 0; $i < count($arrIdVattu); $i++) {
            $sl = (float) $arrSoLuong[$i];
            if ($sl <= 0)
              continue;

            $sql2 = "insert into chitietnhapvattu (idphieunhapvt, idvattu, soluong, dongia) values (?, ?, ?, ?)";
            $stmt2 = $this->pdo->prepare($sql2);
            $stmt2->execute([$idPhieuNhap, $arrIdVattu[$i], $sl, $arrDonGia[$i]]);

            $inStock = Kho_VatTuDao::getById($this->pdo, $currentFarmID, $arrIdVattu[$i]);
            if ($inStock) {
              $sqlUpdate = "update kho_vattu set soluongton = ?, mota_vitri = ? where idnongtrai = ? and idvattu = ?";
              $stmtUp = $this->pdo->prepare($sqlUpdate);
              $stmtUp->execute([$inStock->SoLuongTon + $sl, $arrViTri[$i], $currentFarmID, $arrIdVattu[$i]]);
            }
            else {
              Kho_VatTuDao::create($this->pdo, $currentFarmID, $arrIdVattu[$i], $sl, $arrViTri[$i]);
            }
          }
          if ($tongTienPhieu > 0) {
            require_once __DIR__ . '/../daos/TaiChinh_dao.php';

            TaiChinhDao::create(
              $this->pdo,
              $ngayNhap,
              'Chi',
              'Nhập vật tư',
              $tongTienPhieu,
              "Chi tiền nhập vật tư.",
              $nhaCungCap,
              $currentFarmID,
              $userId
            );
          }

          $this->pdo->commit();
          set_flash_message("success", "Nhập kho thành công! Tổng: " . number_format($tongTienPhieu) . "đ");
        }
        catch (Exception $e) {
          $this->pdo->rollBack();
          set_flash_message("error", "Lỗi: " . $e->getMessage());
        }
        redirect('/manager/vattu');
      }
      elseif ($action == "xuat_vattu") {
        if (!$currentFarmID)
          redirect('/manager/vattu');

        $idVattu = $_POST["id_vattu"];
        $idMuaVu = $_POST["id_mua_vu"];
        $soLuong = (float) $_POST["so_luong"];
        $lyDo = $_POST["ly_do"];
        $ngayXuat = date('Y-m-d');
        $muaVu = MuaVuDao::getById($this->pdo, $idMuaVu);

        $inStock = Kho_VatTuDao::getById($this->pdo, $currentFarmID, $idVattu);

        if (!$inStock || $inStock->SoLuongTon < $soLuong) {
          set_flash_message("error", "Lỗi: Số lượng tồn kho không đủ (Hiện có: " . ($inStock ? $inStock->SoLuongTon : 0) . ")!");
          redirect('/manager/vattu');
          return;
        }

        if ($muaVu->trangthai != 'Đang trồng') {
          set_flash_message("error", "Lỗi: Mùa vụ này đang " . $muaVu->trangthai . " nên không thể xuất vật tư!");
          redirect('/manager/vattu');
          return;
        }

        try {
          $this->pdo->beginTransaction();

          $stmt1 = $this->pdo->prepare("insert into phieuxuatvattu (ngayxuat, IDNguoidung, IDMuavu, ghichu) values (?, ?, ?, ?)");
          $stmt1->execute([$ngayXuat, $userId, $idMuaVu, "Xuất kho sử dụng: $lyDo"]);
          $idPhieuXuat = $this->pdo->lastInsertId();

          $stmt2 = $this->pdo->prepare("insert into chitietxuatvattu (IDPhieuxuatvt, IDVattu, soluong, lydo) values (?, ?, ?, ?)");
          $stmt2->execute([$idPhieuXuat, $idVattu, $soLuong, $lyDo]);

          $newQty = $inStock->SoLuongTon - $soLuong;
          $stmtUpdate = $this->pdo->prepare("update kho_vattu set SoLuongTon = ? where IDNongtrai = ? and IDVattu = ?");
          $stmtUpdate->execute([$newQty, $currentFarmID, $idVattu]);

          $this->pdo->commit();
          set_flash_message("success", "Đã xuất vật tư thành công!");

        }
        catch (Exception $e) {
          $this->pdo->rollBack();
          set_flash_message("error", "Lỗi xuất kho: " . $e->getMessage());
        }
      }

      redirect('/manager/vattu');
    }
  }

  public static function getChiTietNhapHang($pdo, $idPhieuNhap) {
    $sql = "select vt.ten_vattu, ctn.soluong, ctn.dongia, vt.donvi_tinh
                from chitietnhapvattu ctn
                join vattu vt ON ctn.idvattu = vt.idvattu
                where ctn.idphieunhapvt = ?";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$idPhieuNhap]);
    return $stmt->fetchAll();
  }
}
?>
