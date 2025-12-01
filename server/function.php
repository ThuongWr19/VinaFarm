<?php

session_start();

function is_logged_in()
{
    return isset($_SESSION['user_id']);
}

function get_current_user_id()
{
    return $_SESSION['user_id'] ?? null;
}

function redirect($path)
{
    require_once __DIR__ . '/config.php';
    $location = BASE_PATH . $path;

    header('Location: ' . $location);
    exit;
}

function e($string)
{
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

function set_flash_message($type, $message)
{
    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message
    ];
}

function display_flash_message()
{
    if (isset($_SESSION['flash'])) {
        $type = $_SESSION['flash']['type'] === 'error' ? 'flash-error' : 'flash-success';
        $message = $_SESSION['flash']['message'];

        $modalId = 'flash-modal-toggle';

        echo "
            <input type='checkbox' id='{$modalId}' class='modal-toggle' checked>
            
            <div class='modal-overlay'>
                
                <div class='modal-content {$type}'>
                    <p>" . e($message) . "</p>
                    
                    <label for='{$modalId}' class='modal-close-btn'>Đã hiểu</label>
                </div>
            </div>
        ";

        unset($_SESSION['flash']);
    }
}

function loiNhuan30Ngay($pdo, $IDNongtrai)
{
    $tongThu = PhieuThu::tienTongThu30Ngay($pdo, $IDNongtrai);
    
    $tongChi = PhieuChi::tienTongChi30Ngay($pdo, $IDNongtrai);

    $loiNhuan = $tongThu - $tongChi;
    
    $formatted = number_format($loiNhuan, 0, ',', '.') . 'đ';
    
    return '<p style="color:' . ($loiNhuan > 0 ? '#3e5f44':'#f44336') . ';">' . ($loiNhuan > 0 ? '+': '') . $formatted . '</p>';
}

function soVuMuaCanhTac($pdo, $IDNongtrai)
{
    $count = MuaVu::countActiveByNongTraiId($pdo, $IDNongtrai);
    return $count . ' Vụ';
}

function soNhanSu($pdo, $IDNongtrai)
{
    $count = NguoiDung::demSoLuongNV($pdo, $IDNongtrai);
    return $count . ' Người';
}

function soVatTuSapHet($pdo, $IDNongtrai)
{
    $count = KhoVattu::demSoLuongTonKhoVT($pdo, $IDNongtrai, 10);
    return $count . ' Cảnh báo';
}

function handleUploadImage($fileInputName) {
    $target_dir = __DIR__ . '/../../../../public/assets/images/'; 
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    if (isset($_FILES[$fileInputName]) && $_FILES[$fileInputName]['error'] == 0) {
        $fileName = time() . '_' . basename($_FILES[$fileInputName]['name']);
        $target_file = $target_dir . $fileName;
        
        if (move_uploaded_file($_FILES[$fileInputName]['tmp_name'], $target_file)) {
            return '/public/assets/images/' . $fileName;
        }
    }
    return null;
}