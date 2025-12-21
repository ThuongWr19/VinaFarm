<?php
require_once __DIR__ . '/../../app/daos/NguoiDung_dao.php';

$currentFarmID = $_SESSION['currentFarmID'] ?? null;
$userId = get_current_user_id();
$userRole = '';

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
                        <span class="sidebar-text">Thiết lập nông trại</span>
                    </a>
                </li>
                <?php endif; ?>

                <?php if ($showKyThuat): ?>
                <li class="<?php echo ($sub_route === 'khudat') ? 'active' : ''; ?>">
                    <a href="<?php echo BASE_PATH; ?>/manager/khudat">
                        <i class="fa-solid fa-layer-group"></i>
                        <span class="sidebar-text">Quản lý khu đất</span>
                    </a>
                </li>
                <?php endif; ?>

                <?php if ($showKyThuat): ?>
                <li class="<?php echo ($sub_route === 'canhtac') ? 'active' : ''; ?>">
                    <a href="<?php echo BASE_PATH; ?>/manager/canhtac">
                        <i class="fa-solid fa-tree"></i>
                        <span class="sidebar-text">Quản lý canh tác</span>
                    </a>
                </li>
                <?php endif; ?>

                <?php if ($showKho): ?>
                <li class="<?php echo ($sub_route === 'vattu') ? 'active' : ''; ?>">
                    <a href="<?php echo BASE_PATH; ?>/manager/vattu">
                        <i class="fa-solid fa-screwdriver-wrench"></i>
                        <span class="sidebar-text">Quản lý kho vật tư</span>
                    </a>
                </li>
                <?php endif; ?>

                <?php if ($showKho): ?>
                <li class="<?php echo ($sub_route === 'nongsan') ? 'active' : ''; ?>">
                    <a href="<?php echo BASE_PATH; ?>/manager/kho">
                        <i class="fa-solid fa-wheat-awn"></i>
                        <span class="sidebar-text">Quản lý kho nông sản</span>
                    </a>
                </li>
                <?php endif; ?>

                <?php if ($showAll): ?>
                <li class="<?php echo ($sub_route === 'taichinh') ? 'active' : ''; ?>">
                    <a href="<?php echo BASE_PATH; ?>/manager/taichinh">
                        <i class="fa-solid fa-coins"></i>
                        <span class="sidebar-text">Quản lý tài chính</span></a>
                </li>
                <?php endif; ?>

                <?php if ($showAll): ?>
                <li class="<?php echo ($sub_route === 'nhansu') ? 'active' : ''; ?>">
                    <a href="<?php echo BASE_PATH; ?>/manager/nhansu">
                        <i class="fa-solid fa-people-line"></i>
                        <span class="sidebar-text">Quản lý nhân sự</span></a>
                </li>
                <?php endif; ?>
            </ul>
            
            <div style="margin-top: 20px; padding: 10px; text-align: center; color: rgba(255,255,255,0.6); font-size: 0.8rem; border-top: 1px solid rgba(255,255,255,0.1);">
                Vai trò: <b><?= ucfirst($userRole) ?></b>
            </div>
        <?php endif; ?>
    </div>
</div>