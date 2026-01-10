<?php
$dsKhuDat = KhuDatDao::getAllByNongTraiId($pdo, $currentFarmID, $_GET['search'] ?? '');
?> 

<style>
    .view-mode-group { display: flex; gap: 5px; background: #fff; padding: 4px; border-radius: 6px; border: 1px solid #ddd; margin-right: 10px; }
    .btn-mode { background: transparent; border: none; padding: 6px 12px; cursor: pointer; border-radius: 4px; color: #666; font-size: 1rem; }
    .btn-mode.active { background: var(--main); color: #fff; }
    .farm-table { width: 100%; border-collapse: collapse; background: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 5px rgba(0,0,0,0.05); border: 1px solid #eee; }
    .farm-table thead th { background: #f8f9fa; color: var(--main); padding: 12px 15px; text-align: left; font-weight: 700; border-bottom: 2px solid #eee; white-space: nowrap; }
    .farm-table tbody td { padding: 12px 15px; border-bottom: 1px solid #eee; vertical-align: middle; color: var(--sub); }
</style>

<div class="area-list-container"> 
    <?php display_flash_message(); ?> 
    <?php if (!$currentFarmID): ?> 
        <div style="text-align: center; padding: 50px; color: #666;">
            <i class="fa-solid fa-store-slash" style="font-size: 3rem; margin-bottom: 20px; color: #ccc;"></i>
            <h3>Vui lòng chọn một Nông trại để quản lý Khu đất</h3>
        </div> 
    <?php else: ?> 
        <div class="toolbar" style="display: flex; justify-content: space-between; align-items: center;">
            <div style="display: flex; align-items: center;">
                <h3 style="margin: 0; color: var(--main); margin-right: 20px;"><i class="fa-solid fa-wheat-awn"></i> <?= e($currentFarmName) ?></h3>
                <div class="view-mode-group">
                    <button type="button" class="btn-mode" id="btn-card" onclick="switchView('card')"><i class="fa-solid fa-border-all"></i></button>
                    <button type="button" class="btn-mode active" id="btn-table" onclick="switchView('table')"><i class="fa-solid fa-list"></i></button>
                </div>
            </div>
            <div class="search-wrapper">
                <form method="GET" action="">
                    <i class="fa-solid fa-magnifying-glass search-icon-pos"></i>
                    <input type="text" name="search" class="search-input" value="<?= htmlspecialchars($_GET['search'] ?? '') ?>" placeholder="Tìm khu đất...">
                </form>
            </div>
            <button class="btn-add-new" onclick="openModal('modal-add')"><i class="fa-solid fa-plus"></i> Thêm khu đất mới</button>
        </div> 

        <div class="cards" id="view-card" style="display: none;"> 
            <?php foreach ( $dsKhuDat as $khuDat ): ?> 
            <div class="card">
                <div class="card-icon-wrapper"><i class="fa-solid fa-layer-group"></i></div>
                <div class="card-info">
                    <h4><?= e($khuDat->tenkhudat) ?></h4>
                    <p class="card-detail">
                        <span><i class="fa-solid fa-ruler-combined"></i> <?= e($khuDat->dientich) ?></span>
                        <span><i class="fa-solid fa-warehouse"></i> <?= e($khuDat->loaiKhuDat) ?></span>
                    </p>
                </div>
                <div class="card-footer">
                    <span class="status-badge <?= $khuDat->trangThai == "Sẵn sàng" ? "active" : "inactive" ?>"><?= e($khuDat->trangThai) ?></span>
                    <div style="align-content: center;">
                        <button class="button btn-edit" onclick="openEditKhuDat(this)" 
                            data-id="<?= $khuDat->IDKhudat ?>" data-name="<?= e($khuDat->tenkhudat) ?>" 
                            data-dientich="<?= e($khuDat->dientich) ?>" data-loai="<?= e($khuDat->loaiKhuDat) ?>" 
                            data-tt="<?= e($khuDat->trangThai) ?>" data-vitri="<?= e($khuDat->viTri) ?>" 
                            data-dacdiem="<?= e($khuDat->dacDiemDat) ?>">
                            <i class="fa-solid fa-pen-to-square"></i>
                        </button>
                        <button class="button btn-delete" onclick="openDeleteModal('<?= $khuDat->IDKhudat ?>', '<?= e($khuDat->tenkhudat) ?>')">
                            <i class="fa-solid fa-trash"></i>
                        </button>
                    </div>
                </div>
            </div> 
            <?php endforeach; ?> 
        </div> 

        <div id="view-table" style="overflow-x: auto;">
            <table class="farm-table">
                <thead><tr><th>Tên khu đất</th><th>Loại</th><th>Vị trí</th><th>Trạng thái</th><th style="text-align: center;">Hành động</th></tr></thead>
                <tbody>
                    <?php foreach ( $dsKhuDat as $khuDat ): ?> 
                    <tr>
                        <td><b><?= e($khuDat->tenkhudat) ?></b><br><small><?= e($khuDat->dientich) ?></small></td>
                        <td><?= e($khuDat->loaiKhuDat) ?></td>
                        <td><?= e($khuDat->viTri) ?></td>
                        <td><span class="status-badge <?= $khuDat->trangThai == "Sẵn sàng" ? "active" : "inactive" ?>"><?= e($khuDat->trangThai) ?></span></td>
                        <td style="text-align: center;">
                            <button class="button btn-edit" onclick="openEditKhuDat(this)" 
                                data-id="<?= $khuDat->IDKhudat ?>" data-name="<?= e($khuDat->tenkhudat) ?>" 
                                data-dientich="<?= e($khuDat->dientich) ?>" data-loai="<?= e($khuDat->loaiKhuDat) ?>" 
                                data-tt="<?= e($khuDat->trangThai) ?>" data-vitri="<?= e($khuDat->viTri) ?>" 
                                data-dacdiem="<?= e($khuDat->dacDiemDat) ?>">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </button>
                            <button class="button btn-delete" onclick="openDeleteModal('<?= $khuDat->IDKhudat ?>', '<?= e($khuDat->tenkhudat) ?>')">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <?php require_once __DIR__ . '/../modals/modal_crud.php'; ?>
    <?php endif; ?>
</div>

<script>
    function openEditKhuDat(btn) {
        document.getElementById('edit-id').value = btn.dataset.id;
        document.getElementById('edit-name').value = btn.dataset.name;
        document.getElementById('edit-dientich').value = btn.dataset.dientich;
        document.getElementById('edit-loaikhudat').value = btn.dataset.loai;
        document.getElementById('edit-trangthai').value = btn.dataset.tt;
        document.getElementById('edit-vitri').value = btn.dataset.vitri;
        document.getElementById('edit-dacdiemdat').value = btn.dataset.dacdiem;
        openModal('modal-edit');
    }
    function openDeleteModal(id, name) {
        document.getElementById('delete-id').value = id;
        document.getElementById('delete-name').innerText = name;
        openModal('modal-delete');
    }
</script>