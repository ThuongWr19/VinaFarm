<?php
require_once __DIR__ . '/../../app/daos/NguoiDung_dao.php';

$currentFarmID = $_SESSION['currentFarmID'] ?? null;
$userId = get_current_user_id();
$userRole = '';
$isSystemAdmin = false; // Biến kiểm tra admin hệ thống

if ($userId) {
    // Lấy thông tin đầy đủ để check vai trò hệ thống (admin/user)
    $userObj = NguoiDungDao::getById($pdo, $userId);
    if ($userObj) {
        // Vai trò trong nông trại (nếu đang ở mode nông trại)
        if ($currentFarmID) {
            $userRole = NguoiDungDao::getRoleInFarm($pdo, $userId, $currentFarmID);
        }
        // Vai trò hệ thống
        if ($userObj->VaiTro === 'admin') {
            $isSystemAdmin = true;
        }
    }
}

if ($currentFarmID && $userId) {
    $userRole = NguoiDungDao::getRoleInFarm($pdo, $userId, $currentFarmID);
}

$showAll = ($userRole === 'chủ');
$showKyThuat = ($userRole === 'chủ' || $userRole === 'kỹ thuật');
$showKho = ($userRole === 'chủ' || $userRole === 'kho');

?>

<div id="sidebar">
    <div id="top">
        <button id="sidebar-close" class="sidebar-toggle-btn">
            <i class="fa fa-times"></i>
        </button>
        <a href="<?php echo BASE_PATH; ?>/home">
            <img src="<?php echo BASE_PATH; ?>/public/assets/logo.png" alt="logo">
            <p><span class="sidebar-text">VinaFarm</span></p>
        </a>
    </div>
    
    <div id="manager">
        <?php if (!$isSystemAdmin): ?>
            <?php if (!$currentFarmID): ?>
                <div style="padding: 20px; color: white; font-size: 0.9rem;">
                    Vui lòng chọn nông trại để thấy menu quản lý.
                </div>
            <?php else: ?>
                <ul>
                    <?php if ($showAll): ?>
                    <li class="<?php echo ($sub_route === 'nongtrai') ? 'active' : ''; ?>">
                        <a href="<?php echo BASE_PATH; ?>/manager/nongtrai">
                            <i class="fa-solid fa-house-chimney-window"></i>
                            <span class="sidebar-text">Thiết lập Nông trại</span>
                        </a>
                    </li>
                    <?php endif; ?>

                    <?php if ($showKyThuat): ?>
                    <li class="<?php echo ($sub_route === 'khudat') ? 'active' : ''; ?>">
                        <a href="<?php echo BASE_PATH; ?>/manager/khudat">
                            <i class="fa-solid fa-layer-group"></i>
                            <span class="sidebar-text">Quản lý Khu đất</span>
                        </a>
                    </li>
                    <?php endif; ?>

                    <?php if ($showKyThuat): ?>
                    <li class="<?php echo ($sub_route === 'canhtac') ? 'active' : ''; ?>">
                        <a href="<?php echo BASE_PATH; ?>/manager/canhtac">
                            <i class="fa-solid fa-tree"></i>
                            <span class="sidebar-text">Quản lý Mùa vụ</span>
                        </a>
                    </li>
                    <?php endif; ?>

                    <?php if ($showKho): ?>
                    <li class="<?php echo ($sub_route === 'vattu') ? 'active' : ''; ?>">
                        <a href="<?php echo BASE_PATH; ?>/manager/vattu">
                            <i class="fa-solid fa-screwdriver-wrench"></i>
                            <span class="sidebar-text">Quản lý Vật tư</span>
                        </a>
                    </li>
                    <?php endif; ?>

                    <?php if ($showKho): ?>
                    <li class="<?php echo ($sub_route === 'nongsan') ? 'active' : ''; ?>">
                        <a href="<?php echo BASE_PATH; ?>/manager/kho">
                            <i class="fa-solid fa-wheat-awn"></i>
                            <span class="sidebar-text">Quản lý Nông sản</span>
                        </a>
                    </li>
                    <?php endif; ?>

                    <?php if ($showAll): ?>
                    <li class="<?php echo ($sub_route === 'taichinh') ? 'active' : ''; ?>">
                        <a href="<?php echo BASE_PATH; ?>/manager/taichinh">
                            <i class="fa-solid fa-coins"></i>
                            <span class="sidebar-text">Quản lý Tài chính</span></a>
                    </li>
                    <?php endif; ?>

                    <?php if ($showAll): ?>
                    <li class="<?php echo ($sub_route === 'nhansu') ? 'active' : ''; ?>">
                        <a href="<?php echo BASE_PATH; ?>/manager/nhansu">
                            <i class="fa-solid fa-people-line"></i>
                            <span class="sidebar-text">Quản lý Nhân sự</span></a>
                    </li>
                    <?php endif; ?>
                </ul>
                
                <div style="margin-top: 20px; padding: 10px; text-align: center; color: rgba(255,255,255,0.6); font-size: 0.8rem; border-top: 1px solid rgba(255,255,255,0.1);">
                    Vai trò: <b><?= ucfirst($userRole) ?></b>
                </div>
            <?php endif; ?>
        <?php elseif ($isSystemAdmin): ?>
            <div style="margin-top: 15px; border-top: 1px solid rgba(255,255,255,0.1); padding-top: 15px;">
                <p style="padding-left: 20px; font-size: 0.75rem; color: #aaa; text-transform: uppercase; margin-bottom: 5px; font-weight:bold;">
                    Quản trị hệ thống
                </p>
                <ul>
                    <li class="<?php echo ($sub_route === 'system_users') ? 'active' : ''; ?>">
                        <a href="<?php echo BASE_PATH; ?>/admin/users">
                            <i class="fa-solid fa-user-shield"></i>
                            <span class="sidebar-text">Tài khoản & Phân quyền</span>
                        </a>
                    </li>
                </ul>
            </div>
        <?php endif; ?>
    </div>
</div>