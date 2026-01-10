<?php

require_once __DIR__ . '/app/server/database.php'; 
require_once __DIR__ . '/app/server/GlobalFunction.php';

require_once __DIR__ . '/app/controllers/AuthController.php';
require_once __DIR__ . '/app/controllers/MuaVuController.php';
require_once __DIR__ . '/app/controllers/NongTraiController.php';
require_once __DIR__ . '/app/controllers/KhuDatController.php';
require_once __DIR__ . '/app/controllers/VatTuController.php';
require_once __DIR__ . '/app/controllers/KhoController.php';
require_once __DIR__ . '/app/controllers/TaiChinhController.php';
require_once __DIR__ . '/app/controllers/NhanSuController.php';
$pdo = getDBConnection();
$authController = new AuthController($pdo);

$request_uri = $_SERVER['REQUEST_URI'];


$route = str_replace(BASE_PATH, '', $request_uri);
$route = strtok($route, '?');


$parts = explode('/', $route);

$main_route = $parts[1] ?? '';
$sub_route = $parts[2] ?? ''; 
$action = $_GET['action'] ?? '';

switch($action){
    case 'logout':
        $authController->logout();
        break;
    case '':
    default:
        break;
}

?>
<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
        <title>VinaFarm</title>
        <link rel="icon" href="<?php echo BASE_PATH ?>/public/assets/favicon.ico" type="image/x-icon">
        <link rel="stylesheet" href="<?php echo BASE_PATH; ?>/public/styles/styles.css">
        <link rel="stylesheet" href="https://site-assets.fontawesome.com/releases/v7.1.0/css/all.css"/>
        
    </head>

    <body> 
        <?php display_flash_message(); ?>
<?php
        switch ($main_route) { 
    case 'login':
        $authController->login();
        require_once __DIR__ . '/view/auth/login.php';
        break;
        
    case 'register':
        $authController->register();
        require_once __DIR__ . '/view/auth/register.php';
        break;
    
    case 'manager':
        if (!is_logged_in()) {
                set_flash_message('error', 'Bạn phải đăng nhập để xem trang này!');
                redirect('/login');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['farmIDSelect'])) {
            $_SESSION['currentFarmID'] = $_POST['farmIDSelect'];
            
            if (isset($_POST['redirect_overview']) && $_POST['redirect_overview'] == 1) {
                redirect('/manager/nongtrai?tab=overview');
            } else {
                redirect('/manager/' . ($sub_route ?: 'nongtrai'));
            }
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if ($action === 'profile_submit') {
                $authController->updateProfile();
            }
            switch ($sub_route) {
                case 'nongtrai':
                    $farmController = new FarmController($pdo);
                    $farmController->handleRequest();
                    break;
                case 'khudat':
                    $khuDatController = new KhuDatController($pdo);
                    $khuDatController->handleRequest();
                    break;
                case 'muavu':
                    $muaVuController = new MuaVuController($pdo);
                    $muaVuController->handleRequest();
                    break;
                case 'vattu':
                    $vatTuController = new VatTuController($pdo);
                    $vatTuController->handleRequest();
                    break;
                case 'kho':
                    $khoController = new KhoController($pdo);
                    $khoController->handleRequest();
                    break;
                case 'taichinh':
                    $taiChinhController = new TaiChinhController($pdo);
                    $taiChinhController->handleRequest();
                    break;
                case 'nhansu':
                    $NhanSuController = new NhanSuController($pdo);
                    $NhanSuController->handleRequest();
                    break;
            }
        }
        require_once __DIR__ . '/view/manager/content.php';
        break;

    case 'admin':
            require_once __DIR__ . '/view/admin/users.php';
            break;
    case 'home':
    case '':
        require_once __DIR__ . '/view/home.php';
        break;
    default:
        require_once __DIR__ . '/view/components/404.php';
        break;
}

?> 
<?php
require_once __DIR__ . '/view/components/footer.php';
?>