<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>VinaFarm</title>
        <link rel="Logo" href="./assets/favicon.ico" type="image/x-icon">
        <link rel="stylesheet" href="./styles/styles.css">
        <script src="https://kit.fontawesome.com/7602b1c77b.js" crossorigin="anonymous"></script>
    </head>

    <body>
<?php
require_once __DIR__ . '/../database.php';
require_once __DIR__ . '/../auth.php';
require_once __DIR__ . '/../function.php';

$pdo = getDBConnection();
$action = $_GET['action'] ?? 'home';

switch ($action) {
    case 'login':
        require_once __DIR__ . '/../templates/login.php';
        break;
    case 'register':
        require_once __DIR__ . '/../templates/register.php';
        break;
    
    case 'manager':
        if (!is_logged_in()) {
             set_flash_message('error', 'Bạn phải đăng nhập để xem trang này!');
             redirect('/index.php?page=login');
        }
        require_once __DIR__ . '/../templates/quanly.php';
        break;

    case 'register_submit':
        register($pdo);
        break;
    case 'login_submit':
        login($pdo);
        break;
    case 'logout':
        logout();
        break;

    case 'home':
    default:
        require_once __DIR__ . '/../templates/home.php';
        break;
}
?>