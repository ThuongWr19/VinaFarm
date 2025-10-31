<?php
require_once __DIR__ . '/database.php';
require_once __DIR__ . '/function.php';
require_once __DIR__ . '/controllers/users.php'; 

function register($pdo)
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        redirect('/index.php?page=register');
    }

    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $password_confirm = $_POST['password_confirm'] ?? '';

    if (empty($username) || empty($password)) {
        set_flash_message('error', 'Vui lòng điền đầy đủ thông tin.');
        redirect('/index.php?page=register');
    }

    if ($password !== $password_confirm) {
        set_flash_message('error', 'Mật khẩu nhập lại không khớp.');
        redirect('/index.php?page=register');
    }

    $existing_user = user_get_by_username($pdo, $username);
    if ($existing_user) {
        set_flash_message('error', 'Tên đăng nhập này đã tồn tại.');
        redirect('/index.php?page=register');
    }

    $hashed_password = password_hash($password, PASSWORD_BCRYPT);

    $success = user_create($pdo, $username, $hashed_password);

    if ($success) {
        set_flash_message('success', 'Đăng ký thành công! Vui lòng đăng nhập.');
        redirect('/index.php?page=login');
    } else {
        set_flash_message('error', 'Đã có lỗi xảy ra. Vui lòng thử lại.');
        redirect('/index.php?page=register');
    }
}

function login($pdo) {
     if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        redirect('/index.php?page=login');
    }
    
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    $user = user_get_by_username($pdo, $username);
    
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        
        redirect('/index.php?page=quanly');
    } else {
        set_flash_message('error', 'Sai tên đăng nhập hoặc mật khẩu.');
        redirect('/index.php?page=login');
    }
}

function logout() {
    session_unset();
    session_destroy();
    redirect('/index.php?page=home');
}
?>