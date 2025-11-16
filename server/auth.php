<?php
require_once __DIR__ . '/database.php';
require_once __DIR__ . '/function.php';
require_once __DIR__ . '/../models/NguoiDung.php';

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

    $existing_user = NguoiDung::getByUsername($pdo, $username);
    if ($existing_user) {
        set_flash_message('error', 'Tên đăng nhập này đã tồn tại.');
        redirect('/register');
    }

    $hashed_password = password_hash($password, PASSWORD_BCRYPT);

    $success = NguoiDung::create($pdo, $username, $hashed_password);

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
    
    $user = NguoiDung::getByUsername($pdo, $username);
    
    if ($user && $user->verifyPassword($password)) {
        
        $_SESSION['user_id'] = $user->getID();
        $_SESSION['username'] = $user->getUsername();
        $_SESSION['role'] = $user->getRole();
        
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