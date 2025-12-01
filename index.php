<?php
require_once __DIR__ . '/server/database.php'; 
require_once __DIR__ . '/server/auth.php';
require_once __DIR__ . '/server/function.php';

$pdo = getDBConnection();

$request_uri = $_SERVER['REQUEST_URI'];


$route = str_replace(BASE_PATH, '', $request_uri);
$route = strtok($route, '?');


$parts = explode('/', $route);

$main_route = $parts[1] ?? '';
$sub_route = $parts[2] ?? ''; 
$sub_id = $parts[3] ?? ''; 
$action = $_GET['action'] ?? '';

switch($action){
    case 'register_submit':
        register($pdo);
        break;
    case 'login_submit':
        login($pdo);
        break;
    case 'profile_submit':
        profile_update($pdo);
        break;
    case 'logout':
        logout();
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
        <title>VinaFarm</title>
        <link rel="icon" href="<?php echo BASE_PATH ?>/public/assets/favicon.ico" type="image/x-icon">
        <link rel="stylesheet" href="<?php echo BASE_PATH; ?>/public/styles/styles.css">
        <link rel="stylesheet" href="https://site-assets.fontawesome.com/releases/v7.1.0/css/all.css"/>
        
    </head>

    <body> <?php
        switch ($main_route) { 
            case 'login':
                require_once __DIR__ . '/view/auth/login.php';
                break;
            case 'register':
                require_once __DIR__ . '/view/auth/register.php';
                break;
            
            case 'manager':
                if (!is_logged_in()) {
                     set_flash_message('error', 'Bạn phải đăng nhập để xem trang này!');
                     redirect('/login');
                }
                require_once __DIR__ . '/view/manager/content.php';
                break;
            case 'home':
            case '':
            default:
                require_once __DIR__ . '/view/home.php';
                break;
        }
        ?> </body>

</html>