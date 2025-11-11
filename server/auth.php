<?php
require_once __DIR__ . '/database.php';
require_once __DIR__ . '/function.php';
require_once __DIR__ . '/../controllers/users.php'; 

function register($pdo)
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        redirect('/register');
    }

    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $password_confirm = $_POST['password_confirm'] ?? '';

    if (empty($username) || empty($password)) {
        set_flash_message('error', 'Vui lòng điền đầy đủ thông tin.');
        redirect('/register');
    }

    if ($password !== $password_confirm) {
        set_flash_message('error', 'Mật khẩu nhập lại không khớp.');
        redirect('/register');
    }

    $existing_user = user_get_by_username($pdo, $username);
    if ($existing_user) {
        set_flash_message('error', 'Tên đăng nhập này đã tồn tại.');
        redirect('/register');
    }

    $hashed_password = password_hash($password, PASSWORD_BCRYPT);

    $success = user_create($pdo, $username, $hashed_password);

    if ($success) {
        set_flash_message('success', 'Đăng ký thành công! Vui lòng đăng nhập.');
        redirect('/login');
    } else {
        set_flash_message('error', 'Đã có lỗi xảy ra. Vui lòng thử lại.');
        redirect('/register');
    }
}

function login($pdo) {
     if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        redirect('/login');
    }
    
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    $user = user_get_by_username($pdo, $username);
    
    if ($user && isset($user['Matkhau']) && password_verify($password, $user['Matkhau'])) {
        $_SESSION['user_id'] = $user['IDNguoidung'];
        $_SESSION['username'] = $user['Tendangnhap'];
        $_SESSION['role'] = $user['Vaitro'];
        
        redirect('/manager');
    } else {
        set_flash_message('error', 'Sai tên đăng nhập hoặc mật khẩu.');
        redirect('/login');
    }
}

function logout() {
    session_unset();
    session_destroy();
    redirect('/home');
}
?>