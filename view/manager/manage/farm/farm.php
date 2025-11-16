<?php
$tab = $_GET['tab'] ?? 'overview';
?> <div id="manage-farm-page">
    <div class="tab">
        <button class="tablinks <?php echo ($tab === 'overview') ? 'active' : ''; ?>" onclick="self.location='?tab=overview'"> Tổng quan nông trại </button>
        <button class="tablinks <?php echo ($tab === 'farm-lists') ? 'active' : ''; ?>" onclick="self.location='?tab=farm-lists'"> Danh sách nông trại </button>
        <button class="tablinks <?php echo ($tab === 'farm-users') ? 'active' : ''; ?>" onclick="self.location='?tab=farm-users'"> Quản lý nhân sự </button>
    </div>
    <hr>
    <div class="tab-content"> <?php
        switch ($tab) {
            case 'farm-lists':
                require_once __DIR__ . '/farm_lists.php';
                break;
            case 'farm-users':
                require_once __DIR__ . '/farm_users.php';
                break;
            case 'overview':
            default:
                require_once __DIR__ . '/farm_overview.php';
                break;
        }
        ?> </div>
</div>