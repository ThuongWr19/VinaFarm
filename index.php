<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>VinaFarm</title>
        <link rel="icon" href="./public/assets/favicon.ico" type="image/x-icon">
        <link rel="stylesheet" href="./public/styles/styles.css">
        <script src="https://kit.fontawesome.com/7602b1c77b.js" crossorigin="anonymous"></script>
    </head>

    <body>
<?php
require_once __DIR__ . '/server/database.php'; 
require_once __DIR__ . '/server/auth.php';
require_once __DIR__ . '/server/function.php';

$pdo = getDBConnection();
$request_uri = $_SERVER['REQUEST_URI'];
$route = str_replace(BASE_PATH, '', $request_uri);

$route = strtok($route, '?');

if (empty($route)) {
    $route = '/';
}

$action = $_GET['action'] ?? '';

switch ($route) { 
    case '/login':
        require_once __DIR__ . '/view/auth/login.php';
        break;
    case '/register':
        require_once __DIR__ . '/view/auth/register.php';
        break;
    
    case '/manager':
        if (!is_logged_in()) {
             set_flash_message('error', 'Bạn phải đăng nhập để xem trang này!');
             redirect('/login');
        }
        require_once __DIR__ . '/view/manager/content.php';
        break;
    case '/home':
    case '/':
    default:
        require_once __DIR__ . '/view/home.php';
        break;
}
switch($action){
    case 'register_submit':
        register($pdo);
        break;
    case 'login_submit':
        login($pdo);
        break;
    case 'logout':
        logout();
        break;
    case '':
    default:
        break;
}
?>