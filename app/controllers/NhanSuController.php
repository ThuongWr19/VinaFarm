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

            if ($action == "add_user") {
                $username = $_POST["username"];
                $password = $_POST["password"];
                $hoten = $_POST["hoten"];
                $sdt = $_POST["sodienthoai"];
                $role = $_POST["role_nongtrai"];
                $farmIds = $_POST["farm_ids"] ?? []; 

                $existingUser = NguoiDungDao::getByUsername($this->pdo, $username);

                try {
                    $this->pdo->beginTransaction();
                    $newUserId = null;

                    if ($existingUser) {
                        $newUserId = $existingUser->IDNguoiDung;
                        $msg = "Đã thêm lại nhân viên cũ $username vào nông trại!";
                    } else {
                        $passwordHash = password_hash($password, PASSWORD_BCRYPT);
                        $newUserId = NguoiDungDao::create($this->pdo, $username, $passwordHash, $hoten, $sdt);
                        $msg = "Đã tạo tài khoản nhân viên mới thành công!";
                    }

                    if ($newUserId) {
                        foreach ($farmIds as $fid) {
                            if (!NguoiDungDao::checkUserInFarm($this->pdo, $newUserId, $fid)) {
                                NguoiDungDao::addLinkNongTrai($this->pdo, $newUserId, $fid, $role);
                            }
                        }
                        
                        $this->pdo->commit();
                        set_flash_message("success", $msg);
                    } else {
                        throw new Exception("Không thể tạo hoặc lấy thông tin người dùng.");
                    }

                } catch (Exception $e) {
                    $this->pdo->rollBack();
                    set_flash_message("error", "Lỗi: " . $e->getMessage());
                }
                redirect('/manager/nhansu');
            }

            elseif ($action == 'edit_user') {
                $id = $_POST['user_id'];
                $hoten = $_POST['hoten'];
                $sdt = $_POST['sodienthoai'];
                $role = $_POST['role_nongtrai'];
                $trangthai = $_POST['trangthai'];
                
                $postedFarmIDs = $_POST['farm_ids'] ?? [];

                try {
                    $this->pdo->beginTransaction();
                    
                    NguoiDungDao::updateNV($this->pdo, $id, $hoten, $sdt, null, $trangthai);

                    require_once __DIR__ . '/../daos/NongTrai_dao.php';
                    $myUserId = $_SESSION['user_id'];
                    $myOwnedFarms = NongTraiDao::getAllByUserId($this->pdo, $myUserId);

                    foreach ($myOwnedFarms as $farm) {
                        if ($farm->UserRole === 'chủ') {
                            $fID = $farm->IDNongTrai;
                            $isChecking = in_array($fID, $postedFarmIDs); 
                            $isCurrentlyIn = NguoiDungDao::checkUserInFarm($this->pdo, $id, $fID); 

                            if ($isChecking && !$isCurrentlyIn) {
                                NguoiDungDao::addLinkNongTrai($this->pdo, $id, $fID, $role);
                            } 
                            elseif (!$isChecking && $isCurrentlyIn) {
                                NguoiDungDao::removeLinkNongTrai($this->pdo, $id, $fID);
                            }
                            elseif ($isChecking && $isCurrentlyIn) {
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

            elseif ($action == 'add_task') {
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
            elseif ($action == "delete_nhansu") {
                $idNhanVien = $_POST["id_nhanvien"];
                
                $dangBan = MuaVuDao::countActiveByManager($this->pdo, $currentFarmID, $idNhanVien);

                if ($dangBan > 0) {
                    set_flash_message("warning", "Nhân viên này đang phụ trách $dangBan mùa vụ. Vui lòng bàn giao trước khi xóa!");
                    $_SESSION['transfer_required_for'] = $idNhanVien; 
                    redirect('/manager/nhansu');
                } else {
                    NguoiDungDao::removeUserFromFarm($this->pdo, $idNhanVien, $currentFarmID);
                    set_flash_message("success", "Đã xóa nhân viên và thu hồi quyền truy cập.");
                    redirect('/manager/nhansu');
                }
            }

            elseif ($action == "transfer_and_delete") {
                $idOld = $_POST["id_old"]; 
                $idNew = $_POST["id_new"];

                if ($idOld == $idNew) {
                    set_flash_message("error", "Người nhận bàn giao phải khác người bị xóa.");
                    redirect('/manager/nhansu');
                }

                try {
                    $this->pdo->beginTransaction();

                    MuaVuDao::transferResponsibility($this->pdo, $currentFarmID, $idOld, $idNew);
                    NguoiDungDao::removeUserFromFarm($this->pdo, $idOld, $currentFarmID);
                    
                    $this->pdo->commit();
                    set_flash_message("success", "Đã bàn giao công việc và xóa nhân viên thành công!");
                } catch (Exception $e) {
                    $this->pdo->rollBack();
                    set_flash_message("error", "Lỗi hệ thống: " . $e->getMessage());
                }
                redirect('/manager/nhansu');
            }
        }
    }
}
?>