<?php

$userID = $_SESSION['user_id'] ?? 0;
$farmList = NongTraiDao::getAllByUserId($pdo, $userID);
$tab = $_GET['tab'] ?? 'overview';

$isFarmValid = false;
if ($currentFarmID) {
    foreach ($farmList as $farm) {
        if ($farm->IDNongTrai == $currentFarmID) {
            $isFarmValid = true;
            break;
        }
    }
}

if (!$isFarmValid) {
    $currentFarmID = null;
    if (($tab ?? '') === 'overview') {
        $tab = 'farm-lists';
    }
}

?> 

<div id="manage-farm-page">
    <div class="tab">
        <?php if($currentFarmID): ?>
            <button class="tablinks <?php echo ($tab === 'overview') ? 'active' : ''; ?>" onclick="self.location='?tab=overview'"> Tổng quan nông trại </button>
        <?php endif; ?>    
        
        <button class="tablinks <?php echo ($tab === 'farm-lists') ? 'active' : ''; ?>" onclick="self.location='?tab=farm-lists'"> Danh sách nông trại </button>
    </div>
    <hr>
    <div class="tab-content"> 
        <?php
        switch ($tab) {
            case 'farm-lists':
                require_once __DIR__ . '/farm_lists.php';
                break;
            case 'overview':
            default:
                if ($currentFarmID) {
                    require_once __DIR__ . '/farm_overview.php';
                } else {
                    echo "<p>Vui lòng chọn một nông trại từ danh sách.</p>";
                }
                break;
        }
        ?> 
    </div>
</div>