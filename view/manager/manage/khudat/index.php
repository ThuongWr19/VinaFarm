<?php
$currentFarmName = $currentFarmID != null ? NongTraiDao::getById($pdo, $currentFarmID)->TenNongTrai : '';
$tab = $_GET['tab'] ?? 'list';
?>

<div id="manage-area-page">
    <div class="tab">
        <button class="tablinks active">Danh sách Khu đất</button>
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