<?php
require_once __DIR__ . '/../daos/NguoiDung_dao.php';
require_once __DIR__ . '/../daos/PhanCong_dao.php';

class NhanSuController {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function handleRequest() {
        if (!isset($_SESSION['user_id'])) redirect('/login');
        $currentFarmID = $_SESSION['currentFarmID'] ?? null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
            $action = $_POST['action'];

            // --- 1. TẠO TÀI KHOẢN NHÂN VIÊN ---
            if ($action == 'add_user') {
                $username = trim($_POST['username']);
                $password = $_POST['password'];
                $hoten = $_POST['hoten'];
                $sdt = $_POST['sodienthoai'];
                $role = $_POST['role_nongtrai']; // kĩ thuật, kho, nhân viên...

                // Kiểm tra trùng tên đăng nhập
                if (NguoiDungDao::getByUsername($this->pdo, $username)) {
                    set_flash_message('error', 'Tên đăng nhập đã tồn tại!');
                    redirect('/manager/nhansu');
                    return;
                }

                try {
                    $this->pdo->beginTransaction();
                    // Hash mật khẩu
                    $hashedPass = password_hash($password, PASSWORD_DEFAULT);
                    
                    // Tạo user
                    $newUserId = NguoiDungDao::create($this->pdo, $username, $hashedPass, $hoten, $sdt, null, 'user');
                    
                    if ($newUserId && $currentFarmID) {
                        // Liên kết vào nông trại hiện tại
                        NguoiDungDao::addLinkNongTrai($this->pdo, $newUserId, $currentFarmID, $role);
                        $this->pdo->commit();
                        set_flash_message('success', 'Đã thêm nhân viên mới!');
                    } else {
                        $this->pdo->rollBack();
                        set_flash_message('error', 'Lỗi khi tạo tài khoản.');
                    }
                } catch (Exception $e) {
                    $this->pdo->rollBack();
                    set_flash_message('error', 'Lỗi hệ thống: ' . $e->getMessage());
                }
                redirect('/manager/nhansu');
            }

            // --- 2. SỬA THÔNG TIN NHÂN VIÊN ---
            elseif ($action == 'edit_user') {
                $id = $_POST['user_id'];
                $hoten = $_POST['hoten'];
                $sdt = $_POST['sodienthoai'];
                $role = $_POST['role_nongtrai'];
                $trangthai = $_POST['trangthai'];

                try {
                    $this->pdo->beginTransaction();
                    // Update bảng user
                    NguoiDungDao::updateNV($this->pdo, $id, $hoten, $sdt, null, $trangthai);
                    // Update vai trò trong nông trại
                    NguoiDungDao::updateFarmRole($this->pdo, $id, $currentFarmID, $role);
                    
                    $this->pdo->commit();
                    set_flash_message('success', 'Cập nhật thông tin thành công!');
                } catch (Exception $e) {
                    $this->pdo->rollBack();
                    set_flash_message('error', 'Lỗi cập nhật: ' . $e->getMessage());
                }
                redirect('/manager/nhansu');
            }

            // --- 3. ĐỔI MẬT KHẨU NHÂN VIÊN ---
            elseif ($action == 'change_pass') {
                $id = $_POST['user_id'];
                $newPass = $_POST['new_password'];
                
                if (strlen($newPass) < 6) {
                    set_flash_message('error', 'Mật khẩu phải từ 6 ký tự trở lên.');
                } else {
                    $hashed = password_hash($newPass, PASSWORD_DEFAULT);
                    if (NguoiDungDao::changePassword($this->pdo, $id, $hashed)) {
                        set_flash_message('success', 'Đã đổi mật khẩu cho nhân viên.');
                    } else {
                        set_flash_message('error', 'Lỗi đổi mật khẩu.');
                    }
                }
                redirect('/manager/nhansu');
            }

            // --- 4. CÁC LOGIC PHÂN CÔNG (Giữ nguyên) ---
            elseif ($action == 'add_task') {
               // ... (Code phân công cũ giữ nguyên)
                $nhanVienID = $_POST['nhan_vien_id'];
                $ngayPC = $_POST['ngay_phan_cong'];
                $nhiemVu = $_POST['nhiem_vu'];
                $loaiPC = $_POST['loai_phan_cong']; 
                $doiTuongID = $_POST['doi_tuong_id'];
                $idDat = ($loaiPC == 'khudat') ? $doiTuongID : null;
                $idVu = ($loaiPC == 'muavu') ? $doiTuongID : null;
                PhanCongDao::create($this->pdo, $nhanVienID, $idDat, $idVu, $nhiemVu, $ngayPC);
                set_flash_message('success', 'Đã phân công nhiệm vụ!');
                redirect('/manager/nhansu');
            }
            elseif ($action == 'delete_task') {
                $taskID = $_POST['task_id'];
                PhanCongDao::delete($this->pdo, $taskID);
                set_flash_message('success', 'Đã xóa nhiệm vụ.');
                redirect('/manager/nhansu');
            }
        }
    }
}
?>