<?php
require_once __DIR__ . '/../../../../app/daos/NguoiDung_dao.php';
require_once __DIR__ . '/../../../../app/daos/KhuDat_dao.php'; 
require_once __DIR__ . '/../../../../app/daos/MuaVu_dao.php';
require_once __DIR__ . '/../../../../app/daos/PhanCong_dao.php';
require_once __DIR__ . '/../../../../app/daos/NongTrai_dao.php'; 

$currentFarmID = $_SESSION['currentFarmID'] ?? null;
$myUserId = $_SESSION['user_id'];
$tab = $_GET['tab'] ?? 'list';
?>

<div id="manage-area-page">
    <div class="tab">
        <button class="tablinks active">Danh sách Nhân viên</button>
    </div>
    <hr>
    <div class="tab-content">
        <?php
        switch ($tab) {
            case 'list':
            default:
                require_once __DIR__ . '/tabs/list.php';
                break;
        }
        ?>
    </div>
</div>
<script src="<?= BASE_PATH ?>/public/javascripts/manager_scripts.js"></script>