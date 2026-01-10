<?php
$user_id = get_current_user_id();
$search = $_GET['search'] ?? '';
$farms = NongTraiDao::getAllByUserId($pdo, $user_id, $search);
?>

<style>
    .view-mode-group { display: flex; gap: 5px; background: #fff; padding: 4px; border-radius: 6px; border: 1px solid #ddd; }
    .btn-mode { background: transparent; border: none; padding: 6px 12px; cursor: pointer; border-radius: 4px; color: #666; font-size: 1rem; transition: all 0.2s; }
    .btn-mode:hover { background: #f0f0f0; color: var(--main); }
    .btn-mode.active { background: var(--main); color: #fff; }
    .farm-table { width: 100%; border-collapse: collapse; background: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 5px rgba(0,0,0,0.05); border: 1px solid #eee; }
    .farm-table thead th { background: #f8f9fa; color: var(--main); padding: 12px 15px; text-align: left; font-weight: 700; border-bottom: 2px solid #eee; white-space: nowrap; }
    .farm-table tbody td { padding: 12px 15px; border-bottom: 1px solid #eee; vertical-align: middle; color: var(--sub); }
    .farm-thumb { width: 40px; height: 40px; object-fit: cover; border-radius: 4px; border: 1px solid #ddd; }
    .farm-name-link { color: var(--main); font-weight: 600; text-decoration: none; cursor: pointer; }
    .farm-name-link:hover { text-decoration: underline; }
</style>

<div class="farm-list-container">
    <div class="toolbar" style="justify-content: space-between; align-items: center;">
        <div class="view-mode-group">
            <button type="button" class="btn-mode active" id="btn-card" onclick="switchView('card')" title="Xem dạng lưới"><i class="fa-solid fa-border-all"></i></button>
            <button type="button" class="btn-mode" id="btn-table" onclick="switchView('table')" title="Xem dạng danh sách"><i class="fa-solid fa-list"></i></button>
        </div>

        <div class="search-wrapper">
            <form method="GET" action="">
                <input type="hidden" name="tab" value="list">
                <i class="fa-solid fa-magnifying-glass search-icon-pos"></i>
                <input type="text" name="search" class="search-input" value="<?= htmlspecialchars($search) ?>" placeholder="Tìm tên, địa chỉ... (Enter)">
            </form>
        </div>
        <button class="btn-add-new" onclick="openModal('modal-add')">
            <i class="fa-solid fa-plus"></i> Thêm trang trại
        </button>
    </div>
    
    <form id="form-select-farm" action="" method="POST" style="display: none;">
        <input type="hidden" name="farmIDSelect" id="input-select-farm-id" value="">
        <input type="hidden" name="redirect_overview" value="1"> 
    </form>

    <?php if (empty($farms)): ?>
        <div style="text-align: center; width: 100%; padding: 20px;"><p>Không có nông trại nào.</p></div>
    <?php else: ?>
        
        <div class="cards" id="view-card">
            <?php foreach ($farms as $farm):
                $imgUrl = !empty($farm->anhDaiDien_URL) ? BASE_PATH . '/public' . $farm->anhDaiDien_URL : BASE_PATH . "/public/assets/logo.png";
                $farmID = $farm->IDNongtrai ?? $farm->IDNongTrai ?? $farm->maNongTrai ?? $farm->id ?? 0;
                $isOwner = (isset($farm->UserRole) && $farm->UserRole === 'chủ');
                ?>
                <div class="card">
                    <a href="javascript:void(0)" onclick="selectFarm(<?= $farmID ?>)" title="Chọn nông trại này">
                        <div class="farm-img"><img src="<?= $imgUrl ?>" alt="<?= e($farm->TenNongTrai) ?>"></div>
                        <div class="card-info">
                            <h4 class="card-name"><?= e($farm->TenNongTrai) ?></h4>
                            <p class="farm-address"><i class="fa-solid fa-location-dot"></i> <?= e($farm->DiaChi) ?></p>
                            <p class="farm-desc"><?= e($farm->moTa) ?></p>
                        </div>
                    </a>
                    <div class="card-footer">
                        <span class="status-badge <?= $farm->trangThai == "Hoạt động" ? "active" : ($farm->trangThai == "Ngưng hoạt động" ? "inactive" : "maintenance") ?>">
                            <?= e($farm->trangThai) ?>
                        </span>
                        <?php if ($isOwner): ?>
                        <div class="card-actions">
                            <button type="button" class="button btn-edit" onclick="openEditFarm(this)" 
                                data-id="<?= $farm->IDNongTrai ?>" data-name="<?= e($farm->TenNongTrai) ?>" 
                                data-address="<?= e($farm->DiaChi) ?>" data-desc="<?= e($farm->moTa) ?>" 
                                data-img="<?= $imgUrl ?>" data-status="<?= e($farm->trangThai) ?>">
                                <i class="fa-solid fa-pen-to-square"></i> Sửa 
                            </button>
                            <button type="button" class="button btn-delete" onclick="openDeleteFarm(this)" 
                                data-id="<?= $farm->IDNongTrai ?>" data-name="<?= e($farm->TenNongTrai) ?>">
                                <i class="fa-solid fa-trash"></i> Xóa 
                            </button>
                        </div>
                        <?php else: ?>
                            <span style="font-size: 0.85rem; color: #666; margin-left: auto;">Vai trò: <b><?= ucfirst($farm->UserRole ?? 'Nhân viên') ?></b></span>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div id="view-table" style="display: none; overflow-x: auto;">
            <table class="farm-table">
                <thead><tr><th style="width:60px; text-align:center;">Ảnh</th><th>Tên nông trại</th><th>Địa chỉ</th><th>Trạng thái</th><th>Vai trò</th><th style="text-align:center;">Hành động</th></tr></thead>
                <tbody>
                    <?php foreach ($farms as $farm):
                        $imgUrl = !empty($farm->anhDaiDien_URL) ? BASE_PATH . '/public' . $farm->anhDaiDien_URL : BASE_PATH . "/public/assets/logo.png";
                        $farmID = $farm->IDNongtrai ?? $farm->IDNongTrai ?? $farm->maNongTrai ?? $farm->id ?? 0;
                        $isOwner = (isset($farm->UserRole) && $farm->UserRole === 'chủ');
                    ?>
                    <tr>
                        <td style="text-align: center;"><img src="<?= $imgUrl ?>" class="farm-thumb"></td>
                        <td>
                            <a href="javascript:void(0)" onclick="selectFarm(<?= $farmID ?>)" class="farm-name-link"><?= e($farm->TenNongTrai) ?></a>
                            <div style="font-size: 0.85rem; color: #888; margin-top: 4px;"><?= e($farm->moTa) ?></div>
                        </td>
                        <td><i class="fa-solid fa-location-dot" style="color: #888;"></i> <?= e($farm->DiaChi) ?></td>
                        <td><span class="status-badge <?= $farm->trangThai == "Hoạt động" ? "active" : ($farm->trangThai == "Ngưng hoạt động" ? "inactive" : "maintenance") ?>"><?= e($farm->trangThai) ?></span></td>
                        <td><span style="font-size: 0.9rem; color: #555;"><?= ucfirst($farm->UserRole ?? ($isOwner ? 'Chủ' : 'Nhân viên')) ?></span></td>
                        <td style="text-align: center;">
                            <?php if ($isOwner): ?>
                                <button type="button" class="button btn-edit" onclick="openEditFarm(this)" 
                                    data-id="<?= $farm->IDNongTrai ?>" data-name="<?= e($farm->TenNongTrai) ?>" 
                                    data-address="<?= e($farm->DiaChi) ?>" data-desc="<?= e($farm->moTa) ?>" 
                                    data-img="<?= $imgUrl ?>" data-status="<?= e($farm->trangThai) ?>">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </button>
                                <button type="button" class="button btn-delete" onclick="openDeleteFarm(this)" 
                                    data-id="<?= $farm->IDNongTrai ?>" data-name="<?= e($farm->TenNongTrai) ?>">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
    
    <?php require_once __DIR__ . '/../modals/modal_crud.php'; ?>
</div>

<script>
    function switchView(mode) {
        const cardView = document.getElementById('view-card');
        const tableView = document.getElementById('view-table');
        const btnCard = document.getElementById('btn-card');
        const btnTable = document.getElementById('btn-table');

        if (mode === 'card') {
            if(cardView) cardView.style.display = '';
            if(tableView) tableView.style.display = 'none';
            btnCard.classList.add('active');
            btnTable.classList.remove('active');
            localStorage.setItem('farmViewMode', 'card');
        } else {
            if(cardView) cardView.style.display = 'none';
            if(tableView) tableView.style.display = 'block';
            btnCard.classList.remove('active');
            btnTable.classList.add('active');
            localStorage.setItem('farmViewMode', 'table');
        }
    }

    function selectFarm(farmId) {
        document.getElementById('input-select-farm-id').value = farmId;
        document.getElementById('form-select-farm').submit();
    }

    // Các hàm mở modal gọi từ nút bấm
    function openEditFarm(button) {
        document.getElementById('edit-id').value = button.dataset.id;
        document.getElementById('edit-name').value = button.dataset.name;
        document.getElementById('edit-address').value = button.dataset.address;
        document.getElementById('edit-desc').value = button.dataset.desc;
        document.getElementById('edit-img-preview').src = button.dataset.img;
        document.getElementById('edit-status').value = button.dataset.status;
        openModal('modal-edit');
    }

    function openDeleteFarm(button) {
        document.getElementById('delete-id').value = button.dataset.id;
        document.getElementById('delete-name').innerText = button.dataset.name;
        openModal('modal-delete');
    }
    
    // Khôi phục chế độ xem đã lưu
    const savedMode = localStorage.getItem('farmViewMode');
    if (savedMode) switchView(savedMode);
</script>