<?php
$user_id = get_current_user_id();
$farms = NongTraiDao::getAllByUserId($pdo, $user_id);
?>

<style>
    .view-mode-group {
        display: flex;
        gap: 5px;
        background: #fff;
        padding: 4px;
        border-radius: 6px;
        border: 1px solid #ddd;
    }
    .btn-mode {
        background: transparent;
        border: none;
        padding: 6px 12px;
        cursor: pointer;
        border-radius: 4px;
        color: #666;
        font-size: 1rem;
        transition: all 0.2s;
    }
    .btn-mode:hover {
        background: #f0f0f0;
        color: var(--main);
    }
    .btn-mode.active {
        background: var(--main);
        color: #fff;
    }

    /* CSS cho Table View */
    .farm-table {
        width: 100%;
        border-collapse: collapse;
        background: #fff;
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        border: 1px solid #eee;
    }
    .farm-table thead th {
        background: #f8f9fa;
        color: var(--main);
        padding: 12px 15px;
        text-align: left;
        font-weight: 700;
        border-bottom: 2px solid #eee;
        white-space: nowrap;
    }
    .farm-table tbody td {
        padding: 12px 15px;
        border-bottom: 1px solid #eee;
        vertical-align: middle;
        color: var(--sub);
    }
    .farm-table tbody tr:last-child td {
        border-bottom: none;
    }
    .farm-table tbody tr:hover {
        background-color: #fafafa;
    }
    .farm-thumb {
        width: 40px;
        height: 40px;
        object-fit: cover;
        border-radius: 4px;
        border: 1px solid #ddd;
    }
    .farm-name-link {
        color: var(--main);
        font-weight: 600;
        text-decoration: none;
    }
    .farm-name-link:hover {
        text-decoration: underline;
    }
</style>

<div class="farm-list-container">
    <?php display_flash_message(); ?>
    
    <div class="toolbar" style="justify-content: space-between; align-items: center;">
        <div class="view-mode-group">
            <button type="button" class="btn-mode active" id="btn-card" onclick="switchView('card')" title="Xem dạng lưới">
                <i class="fa-solid fa-border-all"></i>
            </button>
            <button type="button" class="btn-mode" id="btn-table" onclick="switchView('table')" title="Xem dạng danh sách">
                <i class="fa-solid fa-list"></i>
            </button>
        </div>
        <div class="search-wrapper">
            <i class="fa-solid fa-magnifying-glass search-icon-pos"></i>
            <input type="text" class="search-input" onkeyup="globalSearch(this)" placeholder="Tìm kiếm nông trại...">
        </div>
        <button class="btn-add-new" onclick="openModal('modal-add')">
            <i class="fa-solid fa-plus"></i> Thêm trang trại mới 
        </button>
    </div>
    
    <form id="form-select-farm" action="" method="POST" style="display: none;">
        <input type="hidden" name="farmIDSelect" id="input-select-farm-id" value="">
        <input type="hidden" name="redirect_overview" value="1"> 
    </form>

    <?php if (empty($farms)): ?>
        <div style="text-align: center; width: 100%; padding: 20px;">
            <p>Không có nông trại nào.</p>
        </div>
    <?php else: ?>
        
        <div class="cards" id="view-card">
            <?php foreach ($farms as $farm):
                $imgUrl = !empty($farm->anhDaiDien_URL) ? BASE_PATH . '/public' . $farm->anhDaiDien_URL : "/public/assets/logo.png";
                $farmID = $farm->IDNongtrai ?? $farm->IDNongTrai ?? $farm->maNongTrai ?? $farm->id ?? 0;
                $isOwner = (isset($farm->UserRole) && $farm->UserRole === 'chủ');
                ?>
                <div class="card">
                    <a href="javascript:void(0)" onclick="selectFarm(<?= $farmID ?>)" title="Nhấn để chọn nông trại này">
                        <div class="farm-img">
                            <img src="<?php echo $imgUrl; ?>" alt="<?php echo e($farm->TenNongTrai); ?>">
                        </div>
                        <div class="card-info">
                            <h4 class="card-name" onclick="selectFarm(<?= $farmID ?>)" style="cursor: pointer;" title="Nhấn để chọn nông trại này">
                                <?php echo e($farm->TenNongTrai); ?>
                            </h4>
                            <p class="farm-address">
                                <i class="fa-solid fa-location-dot"></i>
                                <?php echo e($farm->DiaChi); ?>
                            </p>
                            <p class="farm-desc"><?php echo e($farm->moTa); ?></p>
                        </div>
                    </a>
                    <div class="card-footer">
                        <span class="status-badge <?php echo $farm->trangThai == "Hoạt động" ? "active" : ($farm->trangThai == "Ngưng hoạt động" ? "inactive" : "maintenance"); ?>">
                            <?php echo e($farm->trangThai); ?>
                        </span>
                        
                        <?php if ($isOwner): ?>
                        <div class="card-actions">
                            <button type="button" class="button btn-edit" onclick="openEditModal(this)" data-id="<?php echo e($farm->IDNongTrai); ?>" data-name="<?php echo e($farm->TenNongTrai); ?>" data-address="<?php echo e($farm->DiaChi); ?>" data-desc="<?php echo e($farm->moTa); ?>" data-img="<?php echo $imgUrl; ?>" data-status="<?php echo e($farm->trangThai); ?>">
                                <i class="fa-solid fa-pen-to-square"></i> Sửa </button>
                            <button type="button" class="button btn-delete" style="padding: 5px;" onclick="openDeleteModal(this)" data-id="<?php echo e($farm->IDNongTrai); ?>" data-name="<?php echo e($farm->TenNongTrai); ?>">
                                <i class="fa-solid fa-trash"></i> Xóa </button>
                        </div>
                        <?php else: ?>
                            <span style="font-size: 0.85rem; color: #666; margin-left: auto;">
                                Vai trò: <b><?= ucfirst($farm->UserRole ?? 'Nhân viên') ?></b>
                            </span>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div id="view-table" style="display: none; overflow-x: auto;">
            <table class="farm-table">
                <thead>
                    <tr>
                        <th style="width: 60px; text-align: center;">Ảnh</th>
                        <th>Tên nông trại</th>
                        <th>Địa chỉ</th>
                        <th>Trạng thái</th>
                        <th>Vai trò</th>
                        <th style="width: 150px; text-align: center;">Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($farms as $farm):
                        $imgUrl = !empty($farm->anhDaiDien_URL) ? BASE_PATH . '/public' . $farm->anhDaiDien_URL : "/public/assets/logo.png";
                        $farmID = $farm->IDNongtrai ?? $farm->IDNongTrai ?? $farm->maNongTrai ?? $farm->id ?? 0;
                        $isOwner = (isset($farm->UserRole) && $farm->UserRole === 'chủ');
                    ?>
                    <tr>
                        <td style="text-align: center;">
                            <img src="<?php echo $imgUrl; ?>" class="farm-thumb" alt="Logo">
                        </td>
                        <td>
                            <a href="javascript:void(0)" onclick="selectFarm(<?= $farmID ?>)" class="farm-name-link" title="Nhấn để chọn">
                                <?php echo e($farm->TenNongTrai); ?>
                            </a>
                            <div style="font-size: 0.85rem; color: #888; margin-top: 4px; max-width: 250px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                <?php echo e($farm->moTa); ?>
                            </div>
                        </td>
                        <td>
                            <div style="display: flex; align-items: center; gap: 5px; font-size: 0.9rem;">
                                <i class="fa-solid fa-location-dot" style="color: #888;"></i>
                                <?php echo e($farm->DiaChi); ?>
                            </div>
                        </td>
                        <td>
                            <span class="status-badge <?php echo $farm->trangThai == "Hoạt động" ? "active" : ($farm->trangThai == "Ngưng hoạt động" ? "inactive" : "maintenance"); ?>" style="font-size: 0.75rem; padding: 4px 8px;">
                                <?php echo e($farm->trangThai); ?>
                            </span>
                        </td>
                        <td>
                             <span style="font-size: 0.9rem; color: #555;">
                                <?= ucfirst($farm->UserRole ?? ($isOwner ? 'Chủ' : 'Nhân viên')) ?>
                            </span>
                        </td>
                        <td style="text-align: center;">
                            <?php if ($isOwner): ?>
                                <button type="button" class="button btn-edit" style="padding: 6px 10px;" onclick="openEditModal(this)" data-id="<?php echo e($farm->IDNongTrai); ?>" data-name="<?php echo e($farm->TenNongTrai); ?>" data-address="<?php echo e($farm->DiaChi); ?>" data-desc="<?php echo e($farm->moTa); ?>" data-img="<?php echo $imgUrl; ?>" data-status="<?php echo e($farm->trangThai); ?>" title="Sửa">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </button>
                                <button type="button" class="button btn-delete" style="padding: 6px 10px;" onclick="openDeleteModal(this)" data-id="<?php echo e($farm->IDNongTrai); ?>" data-name="<?php echo e($farm->TenNongTrai); ?>" title="Xóa">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            <?php else: ?>
                                <span style="font-size: 0.8rem; color: #999; font-style: italic;">Chỉ xem</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

    <?php endif; ?>
    
    <div id="modal-add" class="overlay-css">
        <div class="popup">
            <div class="popup-header">
                <h3>Thêm nông trại mới</h3>
                <span class="close" onclick="closeModal('modal-add')">&times;</span>
            </div>
            <div class="popup-content">
                <form action="" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="action" value="add">
                    <input type="hidden" name="owner_id" value="<?php echo $user_id; ?>">
                    <label>Tên nông trại</label>
                    <input type="text" name="ten_nong_trai" placeholder="Nhập tên..." required>
                    <label>Địa chỉ</label>
                    <input type="text" name="dia_chi" placeholder="Nhập địa chỉ..." required>
                    <label>Ảnh đại diện</label>
                    <input type="file" name="anh_dai_dien" accept="image/*" required>
                    <label>Mô tả</label>
                    <textarea name="mo_ta" rows="3" placeholder="Mô tả ngắn..."></textarea>
                    <div class="form-actions-btn">
                        <button type="button" class="btn-cancel" onclick="closeModal('modal-add')">Hủy</button>
                        <button type="submit" class="btn-submit">Tạo mới</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div id="modal-edit" class="overlay-css">
        <div class="popup">
            <div class="popup-header">
                <h3>Sửa thông tin</h3>
                <span class="close" onclick="closeModal('modal-edit')">&times;</span>
            </div>
            <div class="popup-content">
                <form action="" method="POST" enctype="multipart/form-data" id="form-edit">
                    <input type="hidden" name="action" value="edit">
                    <input type="hidden" name="id" id="edit-id">
                    <label>Tên nông trại</label>
                    <input type="text" name="ten_nong_trai" id="edit-name" required>
                    <label>Địa chỉ</label>
                    <input type="text" name="dia_chi" id="edit-address" required>
                    <label>Ảnh đại diện</label>
                    <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 5px;">
                        <img id="edit-img-preview" src="" style="width: 50px; height: 50px; object-fit: cover; border-radius: 4px; border: 1px solid #ddd;">
                        <span style="font-size: 0.8rem; color: #666;">Ảnh hiện tại</span>
                    </div>
                    <input type="file" name="anh_dai_dien" accept="image/*">
                    <small style="color: #666; font-size: 0.8rem;">Chỉ chọn nếu muốn thay ảnh mới</small>
                    <label>Mô tả</label>
                    <textarea name="mo_ta" id="edit-desc" rows="3"></textarea>
                    <label>Trạng thái</label>
                    <select name="trang_thai" id="edit-status">
                        <option value="Hoạt động">Hoạt động</option>
                        <option value="Ngưng hoạt động">Ngưng hoạt động</option>
                        <option value="Bảo trì">Bảo trì</option>
                    </select>
                    <div class="form-actions-btn">
                        <button type="button" class="btn-cancel" onclick="closeModal('modal-edit')">Hủy</button>
                        <button type="submit" class="btn-submit">Lưu thay đổi</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div id="modal-delete" class="overlay-css">
        <div class="popup">
            <div class="popup-header">
                <h3 style="color: var(--error);">Xác nhận xóa</h3>
                <span class="close" onclick="closeModal('modal-delete')">&times;</span>
            </div>
            <div class="popup-content">
                <p>Bạn có chắc chắn muốn xóa nông trại <b id="delete-name"></b>?</p>
                <p class="warning-text"><small>Hành động này không thể hoàn tác.</small></p>
                <form action="" method="POST">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" id="delete-id">
                    <div class="form-actions-btn">
                        <button type="button" class="btn-cancel" onclick="closeModal('modal-delete')">Hủy</button>
                        <button type="submit" class="btn-delete-confirm">Xóa ngay</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    // Hàm chuyển đổi chế độ xem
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
            // Hiển thị Table, ẩn Card
            if(cardView) cardView.style.display = 'none';
            if(tableView) tableView.style.display = 'block';
            
            // Update trạng thái nút
            btnCard.classList.remove('active');
            btnTable.classList.add('active');
            
            localStorage.setItem('farmViewMode', 'table');
        }
    }

    function selectFarm(farmId) {
        document.getElementById('input-select-farm-id').value = farmId;
        document.getElementById('form-select-farm').submit();
    }

    function openModal(modalId) {
        document.getElementById(modalId).classList.add('show');
    }

    function closeModal(modalId) {
        document.getElementById(modalId).classList.remove('show');
    }
    window.onclick = function (event) {
        if (event.target.classList.contains('overlay-css')) {
            event.target.classList.remove('show');
        }
    }

    function openEditModal(button) {
        const id = button.getAttribute('data-id');
        const name = button.getAttribute('data-name');
        const address = button.getAttribute('data-address');
        const desc = button.getAttribute('data-desc');
        const imgUrl = button.getAttribute('data-img');
        const status = button.getAttribute('data-status');
        document.getElementById('edit-id').value = id;
        document.getElementById('edit-name').value = name;
        document.getElementById('edit-address').value = address;
        document.getElementById('edit-desc').value = desc;
        document.getElementById('edit-img-preview').src = imgUrl;
        document.getElementById('edit-status').value = status;
        openModal('modal-edit');
    }

    function openDeleteModal(button) {
        const id = button.getAttribute('data-id');
        const name = button.getAttribute('data-name');
        document.getElementById('delete-id').value = id;
        document.getElementById('delete-name').innerText = name;
        openModal('modal-delete');
    }
    
    const savedMode = localStorage.getItem('farmViewMode');
    if (savedMode) switchView(savedMode);
</script>