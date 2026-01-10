<?php

session_start();

function is_logged_in(){
    return isset($_SESSION['user_id']);
}

function get_current_user_id(){
    return $_SESSION['user_id'] ?? null;
}

function redirect($path){
    require_once __DIR__ . '/config.php';
    $location = BASE_PATH . $path;

    session_write_close();
    
    header('Location: ' . $location);
    exit;
}

function e($string) {
    // Ép kiểu (string) để chuyển null thành chuỗi rỗng '' tránh lỗi Deprecated
    return htmlspecialchars((string)$string, ENT_QUOTES, 'UTF-8');
}

function set_flash_message($type, $message){
    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message
    ];
}

function display_flash_message()
{
    if (isset($_SESSION['flash'])) {
        $type = $_SESSION['flash']['type'];
        $message = $_SESSION['flash']['message'];
        
        $toastClass = ($type === 'error') ? 'toast-error' : 'toast-success';
        $iconClass = ($type === 'error') ? 'fa-circle-exclamation' : 'fa-circle-check';

        echo "
        <div id='toast-notification' class='toast-container {$toastClass}'>
            <div class='toast-icon'>
                <i class='fa-solid {$iconClass}'></i>
            </div>
            <div class='toast-body'>
                <p>" . e($message) . "</p>
            </div>
            <div class='toast-close' onclick='removeToast()'>
                <i class='fa-solid fa-xmark'></i>
            </div>
        </div>

        <script>
            function removeToast() {
                const toast = document.getElementById('toast-notification');
                if (toast) {
                    toast.style.animation = 'slideOutRight 0.5s ease forwards';
                    setTimeout(() => {
                        if(toast.parentNode) toast.parentNode.removeChild(toast);
                    }, 500);
                }
            }
            (function() {
                const toast = document.getElementById('toast-notification');
                if (toast) {
                    document.body.appendChild(toast);
                    
                    // 8s
                    setTimeout(removeToast, 8000);
                }
            })();
        </script>
        ";

        unset($_SESSION['flash']);
    }
}

function handleUploadImage($fileInputName) {
    $target_dir = __DIR__ . '/../../public/assets/uploads/';
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    if (isset($_FILES[$fileInputName]) && $_FILES[$fileInputName]['error'] == 0) {
        $fileName = time() . '_' . basename($_FILES[$fileInputName]['name']);
        $target_file = $target_dir . $fileName;
        
        if (move_uploaded_file($_FILES[$fileInputName]['tmp_name'], $target_file)) {
            return '/assets/uploads/' . $fileName;
        }
    }
    return null;
}