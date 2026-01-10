<?php
$kho = [];
if ($currentFarmID) {
    $kho = Kho_NongSanDao::getInStockByNongTraiId($pdo, $currentFarmID, $search);
}
?>

<div class="toolbar" style="display: flex; justify-content: space-between; align-items: center;">
        <div style="display: flex; align-items: center;">
            <h3 style="color: var(--main); margin: 0; margin-right: 20px;">Kho Hàng Hiện Tại</h3>
            <div class="view-mode-group">
            <button type="button" class="btn-mode" id="btn-card" onclick="switchView('card')"><i class="fa-solid fa-border-all"></i></button>
            <button type="button" class="btn-mode active" id="btn-table" onclick="switchView('table')"><i class="fa-solid fa-list"></i></button>
        </div>
    </div>
    <div class="search-wrapper">
        <form method="GET" action="">
            <input type="hidden" name="tab" value="kho">
            <i class="fa-solid fa-magnifying-glass search-icon-pos"></i>
            <input type="text" name="search" class="search-input" value="<?= htmlspecialchars($search) ?>" placeholder="Tìm tên, loại... (Enter)">
        </form>
    </div>
    <?php if ($currentFarmID): ?>
    <button class="btn-add-new" onclick="openModal('modal-import-nongsan')">
        <i class="fa-solid fa-download"></i> Nhập Kho
    </button>
    <?php endif; ?>
</div>

<?php if (!$currentFarmID): ?>
    <div style="text-align:center; padding:30px;">Vui lòng chọn nông trại.</div>
<?php elseif (empty($kho)): ?>
    <div style="text-align:center; padding:30px; color:#666;">
        <i class="fa-solid fa-wheat-awn" style="font-size:3rem; margin-bottom:10px;"></i>
        <p>Kho nông sản đang trống. Hãy nhập hàng!</p>
    </div>
<?php else: ?>
    <div class="cards" id="view-card" style="display: none;">
        <?php foreach ($kho as $item): ?>
        <div class="card">
            <div class="card-icon-wrapper" style="background:#fff3e0; color: #ff9800;">
                <i class="fa-solid fa-sack-dollar" style="font-size:3rem;"></i>
            </div>
            <div class="card-info">
                <h4 class="card-name"><?php echo e($item['tennongsan']); ?></h4>
                <span class="status-badge active" style="width:fit-content; margin-bottom:5px;"><?php echo e($item['Loai']); ?></span>
                <p class="card-detail">
                    <span><i class="fa-solid fa-weight-scale"></i> Tồn kho: 
                        <b style="font-size:1.2rem; color:var(--main);"><?php echo number_format($item['SoLuongTon']); ?> <?php echo e($item['donvitinh']); ?></b>
                    </span>
                    <span><i class="fa-solid fa-location-dot"></i> Vị trí: <?php echo e($item['mota_vitri']); ?></span>
                </p>
            </div>
            <div class="card-footer">
                <button class="btn-add-new" style="width:100%; justify-content:center; background-color:#ff9800;" 
                    onclick="openSellModal('<?php echo $item['IDNongsan']; ?>', '<?php echo e($item['tennongsan']); ?>', '<?php echo $item['Loai']; ?>', '<?php echo e($item['donvitinh']); ?>', '<?php echo $item['SoLuongTon']; ?>')">
                    <i class="fa-solid fa-cart-shopping"></i> Xuất Bán
                </button>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <div id="view-table" style="overflow-x:auto;">
        <table class="farm-table">
            <thead>
                <tr>
                    <th>Tên nông sản</th>
                    <th>Phân loại</th>
                    <th>Tồn kho</th>
                    <th>ĐVT</th>
                    <th>Vị trí</th>
                    <th style="text-align:center;">Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($kho as $item): ?>
                <tr>
                    <td><b><?php echo e($item['tennongsan']); ?></b></td>
                    <td><span class="status-badge active"><?php echo e($item['Loai']); ?></span></td>
                    <td style="color:var(--main); font-weight:bold;"><?php echo number_format($item['SoLuongTon']); ?></td>
                    <td><?php echo e($item['donvitinh']); ?></td>
                    <td><?php echo e($item['mota_vitri']); ?></td>
                    <td style="text-align:center;">
                        <button class="btn-add-new" style="background-color:#ff9800; padding: 6px 12px; font-size: 0.8rem;" 
                            onclick="openSellModal('<?php echo $item['IDNongsan']; ?>', '<?php echo e($item['tennongsan']); ?>', '<?php echo $item['Loai']; ?>', '<?php echo e($item['donvitinh']); ?>', '<?php echo $item['SoLuongTon']; ?>')">
                            <i class="fa-solid fa-cart-shopping"></i> Xuất Bán
                        </button>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>