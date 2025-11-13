<div id="manager-page">
    <?php
    require_once __DIR__ . '/../components/sidebar.php'
        ?>
    <div id="content">
        <?php
 
    
    switch ($sub_route) {
        case 'nongtrai':
            echo "Đây là trang Quản lý Nông trại (farm.php)";
            // require_once __DIR__ . '/farm.php';
            break;

        case 'canhtac':
            echo "Đây là trang Quản lý canh tác (canhtac.php)";
            break;
            
        case 'dashboard':
        case '':
        default:
            echo "Đây là Bảng điều khiển (dashboard.php)";
            break;
    }
    
    ?>
    </div>
</div>