<?php
$kho = [];
$activeSeasons = [];
if ($currentFarmID) {
    // Lấy tồn kho và mùa vụ đang hoạt động (để xuất kho)
    $kho = Kho_VatTuDao::getAllByNongTraiId($pdo, $currentFarmID, $search);
    $activeSeasons = MuaVuDao::getAllByNongTraiId($pdo, $currentFarmID);
}
?>

<style>
    .view-mode-group { display: inline-flex; gap: 5px; background: #fff; padding: 4px; border-radius: 6px; border: 1px solid #ddd; vertical-align: middle; }
    .btn-mode { background: transparent; border: none; padding: 6px 12px; cursor: pointer; border-radius: 4px; color: #666; font-size: 1rem; }
    .btn-mode.active { background: var(--main); color: #fff; }
    .farm-table { width: 100%; border-collapse: collapse; background: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 5px rgba(0,0,0,0.05); border: 1px solid #eee; margin-top: 10px; }
    .farm-table thead th { background: #f8f9fa; color: var(--main); padding: 12px 15px; text-align: left; font-weight: 700; border-bottom: 2px solid #eee; white-space: nowrap; }
    .farm-table tbody td { padding: 12px 15px; border-bottom: 1px solid #eee; vertical-align: middle; color: var(--sub); }
</style>

<?php if (!$currentFarmID): ?>
    <div style="text-align: center; padding: 30px;">Vui lòng chọn nông trại để xem kho.</div>
<?php else: ?>
    <div class="toolbar" style="display:flex; justify-content:space-between; align-items:center;">
         <div class="view-mode-group">
            <button type="button" class="btn-mode" id="btn-card" onclick="switchView('card')"><i class="fa-solid fa-border-all"></i></button>
            <button type="button" class="btn-mode active" id="btn-table" onclick="switchView('table')"><i class="fa-solid fa-list"></i></button>
        </div>
        <div class="search-wrapper">
            <form method="GET" action="">
                <input type="hidden" name="tab" value="kho">
                <i class="fa-solid fa-magnifying-glass search-icon-pos"></i>
                <input type="text" name="search" class="search-input" value="<?= htmlspecialchars($_GET['search'] ?? '') ?>" placeholder="Tìm trong kho...">
            </form>
        </div>
        <div>
            <button class="btn-add-new" onclick="openModal('modal-nhap')"><i class="fa-solid fa-arrow-down"></i> Nhập kho</button>
            <button class="btn-add-new" style="background-color: var(--warning); margin-left: 10px;" onclick="openModal('modal-xuat')"><i class="fa-solid fa-arrow-up"></i> Xuất kho</button>
        </div>
    </div>

    <div class="cards" id="view-card" style="display: none;">
        <?php foreach ($kho as $item): 
            $info = getVatTuInfo($item->IDVattu, $allVatTu);
            if(!$info) continue;
            $img = !empty($info->anhdaidien_url) ? BASE_PATH. '/public' . $info->anhdaidien_url : BASE_PATH. '/public/assets/logo.png';
        ?>
        <div class="card">
            <div class="card-icon-wrapper" style="height: 150px; overflow: hidden;">
                 <img src="<?= $img ?>" style="width: 100%; height: 100%; object-fit: cover;">
            </div>
            <div class="card-info">
                <h4><?= e($info->ten_vattu) ?></h4>
                <p class="card-detail">
                    <span><i class="fa-solid fa-box"></i> Tồn: <b><?= number_format($item->SoLuongTon) ?></b> <?= e($info->donvi_tinh) ?></span>
                    <span><i class="fa-solid fa-location-dot"></i> <?= e($item->mota_vitri) ?></span>
                </p>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <div id="view-table" style="overflow-x:auto;">
        <table class="farm-table">
            <thead>
                <tr>
                    <th style="width:50px;">Ảnh</th><th>Tên vật tư</th><th>Tồn kho</th><th>ĐVT</th><th>Vị trí</th><th>Cập nhật</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($kho as $item): 
                $info = getVatTuInfo($item->IDVattu, $allVatTu);
                if(!$info) continue;
                $img = !empty($info->anhdaidien_url) ? BASE_PATH. '/public' . $info->anhdaidien_url : BASE_PATH. '/public/assets/logo.png';
            ?>
                <tr>
                    <td><img src="<?= $img ?>" style="width:40px; height:40px; object-fit:cover;"></td>
                    <td><b><?= e($info->ten_vattu) ?></b></td>
                    <td style="color:var(--main); font-weight:bold;"><?= number_format($item->SoLuongTon) ?></td>
                    <td><?= e($info->donvi_tinh) ?></td>
                    <td><?= e($item->mota_vitri) ?></td>
                    <td><?= date('d/m/Y', strtotime($item->ngaycapnhat)) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <?php require_once __DIR__ . '/../modals/modal_nhap_xuat.php'; ?>
<?php endif; ?>