<?php
require_once __DIR__ . '/../daos/NguoiDung_dao.php';
require_once __DIR__ . '/../server/GlobalFunction.php';

class AuthController {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = $_POST['username'] ?? '';
            $password = $_POST['password'] ?? '';
            
            $user = NguoiDungDao::getByUsername($this->pdo, $username);
            
            if ($user && $user->verifyPassword($password)) {
                if ($user->trangThai === 'Bị khóa') {
                    set_flash_message('error', 'Tài khoản của bạn đã bị khóa. Vui lòng liên hệ quản trị viên.');
                    redirect('/login');
                    return;
                }
                $_SESSION['user_id'] = $user->IDNguoiDung;
                $_SESSION['username'] = $user->TenDangNhap;
                $_SESSION['role'] = $user->VaiTro;
                
                if($user->VaiTro == 'admin') redirect('/admin/users'); 
                else redirect('/manager/nongtrai');
            } else {
                set_flash_message('error', 'Sai tên đăng nhập hoặc mật khẩu.');
                redirect('/login');
            }
        }
    }

    public function register() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = $_POST['username'] ?? '';
            $fullname = $_POST['fullname'] ?? '';
            $password = $_POST['password'] ?? '';
            $password_confirm = $_POST['password_confirm'] ?? '';

            if (empty($username) || empty($password)) {
                set_flash_message('error', 'Vui lòng điền đầy đủ thông tin.');
                redirect('/register');
            }
            
            if (strlen($password) < 8) {
                set_flash_message('error', 'Mật khẩu phải có ít nhất 8 ký tự.');
                redirect('/register');
            }

            if (!preg_match('/[A-Z]/', $password) || 
                !preg_match('/[0-9]/', $password) || 
                !preg_match('/[\W_]/', $password)) {
                set_flash_message('error', 'Mật khẩu quá yếu. Cần có ít nhất 1 chữ hoa, 1 số và 1 ký tự đặc biệt.');
                redirect('/register');
            }
            

            if ($password !== $password_confirm) {
                set_flash_message('error', 'Mật khẩu nhập lại không khớp.');
                redirect('/register');
            }

            $existing_user = NguoiDungDao::getByUsername($this->pdo, $username);
            if ($existing_user) {
                set_flash_message('error', 'Tên đăng nhập này đã tồn tại.');
                redirect('/register');
            }

            $hashed_password = password_hash($password, PASSWORD_BCRYPT);
            $success = NguoiDungDao::create($this->pdo, $username, $hashed_password, $fullname); //

            if ($success) {
                set_flash_message('success', 'Đăng ký thành công! Vui lòng đăng nhập.');
                redirect('/login');
            } else {
                set_flash_message('error', 'Đã có lỗi xảy ra. Vui lòng thử lại.');
                redirect('/register');
            }
        }
    }

    public function updateProfile() {
        if (!is_logged_in()) redirect('/login');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $user_id = get_current_user_id();
            $hoten = $_POST['hoten'] ?? '';
            $sdt = $_POST['sodienthoai'] ?? '';
            $email = $_POST['email'] ?? '';
            
            $current_password = $_POST['current_password'] ?? '';
            $new_password = $_POST['new_password'] ?? '';
            $confirm_password = $_POST['confirm_password'] ?? '';
            
            NguoiDungDao::updateUser($this->pdo, $user_id, $hoten, $sdt, $email);

            if (!empty($current_password) && !empty($new_password)) {
                $currentUser = NguoiDungDao::getById($this->pdo, $user_id);
                
                if (!$currentUser->verifyPassword($current_password)) {
                    set_flash_message('error', 'Mật khẩu hiện tại không đúng.');
                    redirect('/manager/profile');
                }

                if ($new_password !== $confirm_password) {
                    set_flash_message('error', 'Mật khẩu mới không khớp.');
                    redirect('/manager/profile');
                }

                if (strlen($new_password) < 8 || !preg_match('/[A-Z]/', $new_password) || !preg_match('/[0-9]/', $new_password)) {
                    set_flash_message('error', 'Mật khẩu mới không đủ mạnh (Cần 8 ký tự, có chữ hoa và số).');
                    redirect('/manager/profile');
                }

                $new_hash = password_hash($new_password, PASSWORD_BCRYPT);
                NguoiDungDao::changePassword($this->pdo, $user_id, $new_hash);
            }

            set_flash_message('success', 'Cập nhật thông tin thành công!');
            redirect('/manager/profile');
        }
    }
    
    public function logout() {
        session_unset();
        session_destroy();
        redirect('/home');
    }
}
?>