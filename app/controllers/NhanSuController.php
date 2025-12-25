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

            // --- 1. TẠO TÀI KHOẢN NHÂN VIÊN (Hỗ trợ nhiều nông trại) ---
            if ($action == 'add_user') {
                $username = trim($_POST['username']);
                $password = $_POST['password'];
                $hoten = $_POST['hoten'];
                $sdt = $_POST['sodienthoai'];
                $role = $_POST['role_nongtrai'];
                
                // MỚI: Nhận mảng các ID nông trại được tick chọn
                $selectedFarmIDs = $_POST['farm_ids'] ?? []; 

                if (NguoiDungDao::getByUsername($this->pdo, $username)) {
                    set_flash_message('error', 'Tên đăng nhập đã tồn tại!');
                    redirect('/manager/nhansu');
                    return;
                }

                try {
                    $this->pdo->beginTransaction();
                    $hashedPass = password_hash($password, PASSWORD_DEFAULT);
                    
                    // Tạo user
                    $newUserId = NguoiDungDao::create($this->pdo, $username, $hashedPass, $hoten, $sdt, null, 'user');
                    
                    if ($newUserId) {
                        // Nếu có chọn nông trại, thêm vào từng cái
                        if (!empty($selectedFarmIDs)) {
                            foreach ($selectedFarmIDs as $farmId) {
                                NguoiDungDao::addLinkNongTrai($this->pdo, $newUserId, $farmId, $role);
                            }
                        } else {
                            // Nếu không chọn gì, mặc định thêm vào nông trại hiện tại
                            if ($currentFarmID) {
                                NguoiDungDao::addLinkNongTrai($this->pdo, $newUserId, $currentFarmID, $role);
                            }
                        }
                        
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

            // --- 2. SỬA THÔNG TIN NHÂN VIÊN (Đồng bộ danh sách nông trại) ---
            elseif ($action == 'edit_user') {
                $id = $_POST['user_id'];
                $hoten = $_POST['hoten'];
                $sdt = $_POST['sodienthoai'];
                $role = $_POST['role_nongtrai'];
                $trangthai = $_POST['trangthai'];
                
                // MỚI: Lấy danh sách ID nông trại từ form (checkbox)
                $postedFarmIDs = $_POST['farm_ids'] ?? [];

                try {
                    $this->pdo->beginTransaction();
                    
                    // 1. Cập nhật thông tin cơ bản
                    NguoiDungDao::updateNV($this->pdo, $id, $hoten, $sdt, null, $trangthai);

                    // 2. Xử lý logic đồng bộ nông trại
                    // Lấy danh sách tất cả nông trại mà TÔI (người quản lý) sở hữu
                    require_once __DIR__ . '/../daos/NongTrai_dao.php';
                    $myUserId = $_SESSION['user_id'];
                    $myOwnedFarms = NongTraiDao::getAllByUserId($this->pdo, $myUserId);

                    foreach ($myOwnedFarms as $farm) {
                        // Chỉ can thiệp vào nông trại mà mình làm CHỦ
                        if ($farm->UserRole === 'chủ') {
                            $fID = $farm->IDNongTrai;
                            $isChecking = in_array($fID, $postedFarmIDs); // Người dùng có tick chọn farm này không?
                            $isCurrentlyIn = NguoiDungDao::checkUserInFarm($this->pdo, $id, $fID); // User có đang ở farm này không?

                            if ($isChecking && !$isCurrentlyIn) {
                                // Tick chọn nhưng chưa có -> THÊM VÀO
                                NguoiDungDao::addLinkNongTrai($this->pdo, $id, $fID, $role);
                            } 
                            elseif (!$isChecking && $isCurrentlyIn) {
                                // Không tick nhưng đang có -> XÓA ĐI (Gỡ nhân viên khỏi farm)
                                NguoiDungDao::removeLinkNongTrai($this->pdo, $id, $fID);
                            }
                            elseif ($isChecking && $isCurrentlyIn) {
                                // Đang có và vẫn tick -> Cập nhật vai trò (nếu đổi vai trò)
                                NguoiDungDao::updateFarmRole($this->pdo, $id, $fID, $role);
                            }
                        }
                    }
                    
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