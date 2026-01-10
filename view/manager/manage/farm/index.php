<?php
$userID = $_SESSION['user_id'] ?? 0;
// Lấy danh sách nông trại để kiểm tra quyền truy cập
$farmList = NongTraiDao::getAllByUserId($pdo, $userID);
$tab = $_GET['tab'] ?? 'overview';

// Logic kiểm tra nông trại hiện tại có hợp lệ với user không
$isFarmValid = false;
if ($currentFarmID) {
    foreach ($farmList as $farm) {
        if ($farm->IDNongTrai == $currentFarmID) {
            $isFarmValid = true;
            break;
        }
    }
}

// Nếu nông trại không hợp lệ (hoặc chưa chọn), ép về tab danh sách
if (!$isFarmValid) {
    $currentFarmID = null;
    if ($tab === 'overview') {
        $tab = 'list';
    }
}
?> 

<div id="manage-farm-page">
    <?php display_flash_message(); ?>

    <div class="tab">
        <?php if($currentFarmID): ?>
            <button class="tablinks <?php echo ($tab === 'overview') ? 'active' : ''; ?>" onclick="location.href='?tab=overview'">
                <i class="fa-solid fa-chart-pie"></i> Tổng quan
            </button>
        <?php endif; ?>    
        
        <button class="tablinks <?php echo ($tab === 'list') ? 'active' : ''; ?>" onclick="location.href='?tab=list'">
            <i class="fa-solid fa-list-ul"></i> Danh sách nông trại
        </button>
    </div>
    <hr>
    
    <div class="tab-content"> 
        <?php
        // Gọi file trong thư mục tabs/
        switch ($tab) {
            case 'list':
                require_once __DIR__ . '/tabs/list.php';
                break;
            case 'overview':
            default:
                if ($currentFarmID) {
                    require_once __DIR__ . '/tabs/overview.php';
                } else {
                    echo "<div style='padding:20px; text-align:center;'>Vui lòng chọn một nông trại từ danh sách.</div>";
                }
                break;
        }
        ?> 
    </div>
</div>

<script src="<?= BASE_PATH ?>/public/javascripts/manager_scripts.js"></script>