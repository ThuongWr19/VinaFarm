<style>
    .view-mode-group { display: inline-flex; gap: 5px; background: #fff; padding: 4px; border-radius: 6px; border: 1px solid #ddd; margin-right: 15px; vertical-align: middle; }
    .btn-mode { background: transparent; border: none; padding: 6px 12px; cursor: pointer; border-radius: 4px; color: #666; font-size: 1rem; }
    .btn-mode.active { background: var(--main); color: #fff; }
    .farm-table { width: 100%; border-collapse: collapse; background: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 5px rgba(0,0,0,0.05); border: 1px solid #eee; margin-top: 10px; }
    .farm-table thead th { background: #f8f9fa; color: var(--main); padding: 12px 15px; text-align: left; font-weight: 700; border-bottom: 2px solid #eee; white-space: nowrap; }
    .farm-table tbody td { padding: 12px 15px; border-bottom: 1px solid #eee; vertical-align: middle; color: var(--sub); }
</style>

<div class="toolbar" style="display:flex; justify-content:space-between; align-items:center;">
    <div class="view-mode-group">
        <button type="button" class="btn-mode" id="btn-card" onclick="switchView('card')"><i class="fa-solid fa-border-all"></i></button>
        <button type="button" class="btn-mode active" id="btn-table" onclick="switchView('table')"><i class="fa-solid fa-list"></i></button>
    </div>
    <div class="search-wrapper">
        <form method="GET" action="">
            <input type="hidden" name="tab" value="danhmuc">
            <i class="fa-solid fa-magnifying-glass search-icon-pos"></i>
            <input type="text" name="search" class="search-input" value="<?= htmlspecialchars($_GET['search'] ?? '') ?>" placeholder="Tìm danh mục...">
        </form>
    </div>
    <button class="btn-add-new" onclick="openModal('modal-add-vattu')"><i class="fa-solid fa-plus"></i> Thêm loại mới</button>
</div>

<div class="cards" id="view-card" style="display: none;">
    <?php foreach ($allVatTu as $vt): 
        $img = !empty($vt->anhdaidien_url) ? BASE_PATH . '/public' . $vt->anhdaidien_url :  BASE_PATH. '/public/assets/logo.png';
    ?>
    <div class="card">
        <div class="card-icon-wrapper" style="height: 150px;">
            <img src="<?= $img ?>" style="width: 100%; height: 100%; object-fit: cover;">
        </div>
        <div class="card-info">
            <h4><?= e($vt->ten_vattu) ?></h4>
            <p style="font-size: 0.9rem; margin-bottom: 5px;"><?= e($vt->mota) ?></p>
            <small>ĐVT: <b><?= e($vt->donvi_tinh) ?></b></small>
        </div>
        <div class="card-footer">
            <div class="card-actions">
                <button class="button btn-edit" onclick="openEditVattu(this)" 
                    data-id="<?= $vt->IDVattu ?>" data-name="<?= e($vt->ten_vattu) ?>"
                    data-dvt="<?= e($vt->donvi_tinh) ?>" data-desc="<?= e($vt->mota) ?>">
                    <i class="fa-solid fa-pen"></i> Sửa
                </button>
                <button class="button btn-delete" onclick="openDeleteVattu('<?= $vt->IDVattu ?>', '<?= e($vt->ten_vattu) ?>')">
                    <i class="fa-solid fa-trash"></i> Xóa
                </button>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<div id="view-table" style="overflow-x:auto;">
    <table class="farm-table">
        <thead>
            <tr><th style="width:50px;">Ảnh</th><th>Tên vật tư</th><th>ĐVT</th><th>Mô tả</th><th style="text-align:center;">Hành động</th></tr>
        </thead>
        <tbody>
        <?php foreach ($allVatTu as $vt): 
            $img = !empty($vt->anhdaidien_url) ? BASE_PATH . '/public' . $vt->anhdaidien_url :  BASE_PATH. '/public/assets/logo.png';
        ?>
            <tr>
                <td><img src="<?= $img ?>" style="width:40px; height:40px; object-fit:cover;"></td>
                <td><b><?= e($vt->ten_vattu) ?></b></td>
                <td><?= e($vt->donvi_tinh) ?></td>
                <td><small><?= e($vt->mota) ?></small></td>
                <td style="text-align:center;">
                    <button class="button btn-edit" onclick="openEditVattu(this)" 
                        data-id="<?= $vt->IDVattu ?>" data-name="<?= e($vt->ten_vattu) ?>"
                        data-dvt="<?= e($vt->donvi_tinh) ?>" data-desc="<?= e($vt->mota) ?>">
                        <i class="fa-solid fa-pen"></i>
                    </button>
                    <button class="button btn-delete" onclick="openDeleteVattu('<?= $vt->IDVattu ?>', '<?= e($vt->ten_vattu) ?>')">
                        <i class="fa-solid fa-trash"></i>
                    </button>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once __DIR__ . '/../modals/modal_crud_danhmuc.php'; ?>

<script>
    function openEditVattu(btn) {
        document.getElementById('edit-id').value = btn.dataset.id;
        document.getElementById('edit-name').value = btn.dataset.name;
        document.getElementById('edit-dvt').value = btn.dataset.dvt;
        document.getElementById('edit-desc').value = btn.dataset.desc;
        openModal('modal-edit-vattu');
    }
    function openDeleteVattu(id, name) {
        document.getElementById('delete-id').value = id;
        document.getElementById('delete-name').innerText = name;
        openModal('modal-delete');
    }
</script>