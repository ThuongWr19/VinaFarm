<?php
    require_once(__DIR__ . '/../../../../models/nongtrai.php');
    $user_id = get_current_user_id();
    $farms = NongTrai::getAllByOwnerId($pdo, $user_id);

    foreach ($farms as $farm) {
        echo "<p>Nông trại: " . htmlspecialchars($farm->TenNongTrai) . " - Địa chỉ: " . htmlspecialchars($farm->DiaChi) . "</p>";
    }
?> <h1>Chưa làm xong :(</h1>