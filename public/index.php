<?php

$page = $_GET['page'] ?? 'home';
switch ($page) {
    case 'login':
        require_once __DIR__ . '/../templates/login.php';
        break;
    case 'register':
        require_once __DIR__ . '/../templates/register.php';
        break;
    case 'home':
    default:
        require_once __DIR__ . '/../templates/home.php';
        break;
}

?>