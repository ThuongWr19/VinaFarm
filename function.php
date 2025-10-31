<?php

session_start();

function is_logged_in() {
    return isset($_SESSION['user_id']);
}

function get_current_user_id() {
    return $_SESSION['user_id'] ?? null;
}

function redirect($path) {
    require_once __DIR__ . '/config.php';
    header('Location: ' . BASE_URL . $path);
    exit;
}

function e($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

function set_flash_message($type, $message) {
    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message
    ];
}

function display_flash_message() {
    if (isset($_SESSION['flash'])) {
        $type = $_SESSION['flash']['type'] === 'error' ? 'flash-error' : 'flash-success';
        $message = $_SESSION['flash']['message'];

        echo '<div class="flash-message ' . $type . '">' . e($message) . '</div>';

        unset($_SESSION['flash']);
    }
}