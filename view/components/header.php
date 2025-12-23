<?php
$userId = get_current_user_id();
$userRole = '';
$isSystemAdmin = false; 

if ($userId) {
    $userObj = NguoiDungDao::getById($pdo, $userId);
    if ($userObj) {
        if ($userObj->VaiTro === 'admin') {
            $isSystemAdmin = true;
        }
    }
}
?>

<header>
    <ul id="nav">
        <li id="logo">
            <a href="./">
                <img src="<?php echo BASE_PATH ?>/public/assets/logo.png" alt="logo">
                <p>VinaFarm</p>
            </a>
        </li>
        <li id="right"> 
            <?php if (is_logged_in()): ?> 
                <?php if(!$isSystemAdmin): ?>
                    <a href="./manager/nongtrai" class="link">
                        <i class="fa-light fa-house-chimney-window"></i> Quản lý
                    </a>
                <?php elseif($isSystemAdmin): ?>
                    <a href="./admin/user" class="link">
                        <i class="fa-light fa-house-chimney-window"></i> Quản lý hệ thống
                    </a>
                <?php endif; ?>
                <a href="./?action=logout" class="link">
                    <i class="fa-light fa-arrow-right-to-bracket"></i> Đăng xuất
                </a> 
            <?php else: ?> 
                <a href="./login" class="link">
                    <i class="fa-light fa-arrow-right-to-bracket"></i> Đăng nhập
                </a>
                <a href="./register" class="link">
                    <i class="fa-light fa-user-circle-plus"></i> Đăng ký</a> 
            <?php endif; ?>
        </li>
    </ul>
</header>