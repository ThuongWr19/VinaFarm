<?php
$user_id = get_current_user_id();
$currentFarmName = $currentFarmID != null ? NongTraiDao::getById($pdo, $currentFarmID)->TenNongTrai : '';
$dsKhuDat = KhuDatDao::getAllByNongTraiId($pdo, $currentFarmID);
?> 

<style>
    .view-mode-group { display: flex; gap: 5px; background: #fff; padding: 4px; border-radius: 6px; border: 1px solid #ddd; margin-right: 10px; }
    .btn-mode { background: transparent; border: none; padding: 6px 12px; cursor: pointer; border-radius: 4px; color: #666; font-size: 1rem; transition: all 0.2s; }
    .btn-mode:hover { background: #f0f0f0; color: var(--main); }
    .btn-mode.active { background: var(--main); color: #fff; }
    .farm-table { width: 100%; border-collapse: collapse; background: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 5px rgba(0,0,0,0.05); border: 1px solid #eee; }
    .farm-table thead th { background: #f8f9fa; color: var(--main); padding: 12px 15px; text-align: left; font-weight: 700; border-bottom: 2px solid #eee; white-space: nowrap; }
    .farm-table tbody td { padding: 12px 15px; border-bottom: 1px solid #eee; vertical-align: middle; color: var(--sub); }
    .farm-table tbody tr:hover { background-color: #fafafa; }
</style>

<div id="manage-area-page">
    <div class="area-list-container"> 
    <?php display_flash_message(); ?> 
        <?php if (!$currentFarmID): ?> 
        <div style="text-align: center; padding: 50px; color: #666;">
            <i class="fa-solid fa-store-slash" style="font-size: 3rem; margin-bottom: 20px; color: #ccc;"></i>
            <h3>Vui lòng chọn một Nông trại để quản lý Khu đất</h3>
            <p>Bạn có thể chọn nông trại ở thanh menu hoặc trang danh sách nông trại.</p>
        </div> 
        <?php else: ?> 
        
        <div class="toolbar" style="display: flex; justify-content: space-between; align-items: center;">
            <div style="display: flex; align-items: center;">
                <h3 style="margin: 0; color: var(--main); margin-right: 20px;">
                    <i class="fa-solid fa-wheat-awn"></i> <?php echo e($currentFarmName); ?>
                </h3>

                
                <div class="view-mode-group">
                    <button type="button" class="btn-mode" id="btn-card" onclick="switchView('card')" title="Xem lưới"><i class="fa-solid fa-border-all"></i></button>
                    <button type="button" class="btn-mode active" id="btn-table" onclick="switchView('table')" title="Xem danh sách"><i class="fa-solid fa-list"></i></button>
                </div>
                
            </div>

            <div class="search-wrapper">
                    <i class="fa-solid fa-magnifying-glass search-icon-pos"></i>
                    <input type="text" class="search-input" onkeyup="globalSearch(this)" placeholder="Tìm khu đất...">
                </div>

            <button class="btn-add-new" onclick="openModal('modal-add')">
                <i class="fa-solid fa-plus"></i> Thêm khu đất mới 
            </button>
        </div> 
        
        <?php if (empty($dsKhuDat)): ?> 
            <div style="text-align: center; width: 100%; padding: 20px;">
                <p>Nông trại này chưa có khu đất nào.</p>
            </div> 
        
        <?php else: ?> 
            <div class="cards" id="view-card" style="display: none;"> 
                <?php foreach ( $dsKhuDat as $khuDat ): ?> 
                <div class="card">
                    <div class="card-icon-wrapper">
                        <i class="fa-solid fa-layer-group"></i>
                    </div>
                    <div class="card-info">
                        <h4 class="card-name clickable-name" 
                            onclick='showDetail("Thông tin Khu Đất", {
                                "Tên khu đất": "<?php echo e($khuDat->tenkhudat); ?>",
                                "Diện tích": "<?php echo e($khuDat->dientich); ?>",
                                "Loại hình": "<?php echo e($khuDat->loaiKhuDat); ?>",
                                "Vị trí": "<?php echo e($khuDat->viTri); ?>",
                                "Đặc điểm đất": "<?php echo e($khuDat->dacDiemDat); ?>",
                                "Trạng thái": "<?php echo e($khuDat->trangThai); ?>"
                            })'>
                            <?php echo e($khuDat->tenkhudat); ?>
                        </h4>
                        <p class="card-detail">
                            <span><i class="fa-solid fa-ruler-combined"></i> Diện tích: <b><?php echo e($khuDat->dientich); ?></b></span>
                            <span><i class="fa-solid fa-warehouse"></i> Loại: <b><?php echo e($khuDat->loaiKhuDat); ?></b></span>
                            <span><i class="fa-solid fa-location-dot"></i> Vị trí: <b><?php echo e($khuDat->viTri); ?></b></span>
                        </p>
                    </div>
                    <div class="card-footer">
                        <div class="card-actions" style="width: 100%; justify-content: space-between;">
                            <span class="status-badge <?php echo $khuDat->trangThai == "Đang xử lý đất" || $khuDat->trangThai == "Đang canh tác"  ? "inactive" : ($khuDat->trangThai == "Sẵn sàng" ? "active" : "decline"); ?>"> 
                                <?php echo e($khuDat->trangThai); ?> 
                            </span>
                            <div style="align-content: center;">
                                <button type="button" class="button btn-edit" onclick="openEditModal(this)" 
                                    data-id="<?php echo $khuDat->IDKhudat; ?>" data-name="<?php echo e($khuDat->tenkhudat); ?>" 
                                    data-dientich="<?php echo e($khuDat->dientich); ?>" data-loaikhudat="<?php echo e($khuDat->loaiKhuDat); ?>" 
                                    data-trangthai="<?php echo e($khuDat->trangThai); ?>" data-vitri="<?php echo e($khuDat->viTri); ?>" 
                                    data-dacdiemdat="<?php echo e($khuDat->dacDiemDat); ?>">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </button>
                                <button type="button" class="button btn-delete" onclick="openDeleteModal(this)" 
                                    data-id="<?php echo $khuDat->IDKhudat; ?>" data-name="<?php echo e($khuDat->tenkhudat); ?>">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div> 
                <?php endforeach; ?> 
            </div> 

            <div id="view-table" style="overflow-x: auto;">
                <table class="farm-table">
                    <thead>
                        <tr>
                            <th>Tên khu đất</th>
                            <th>Loại</th>
                            <th>Vị trí</th>
                            <th>Trạng thái</th>
                            <th style="text-align: center;">Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ( $dsKhuDat as $khuDat ): ?> 
                        <tr>
                            <td class="clickable-name" onclick='showDetail("Thông tin Khu Đất", {
                                    "Tên khu đất": "<?php echo e($khuDat->tenkhudat); ?>",
                                    "Diện tích": "<?php echo e($khuDat->dientich); ?> m2",
                                    "Loại hình": "<?php echo e($khuDat->loaiKhuDat); ?>",
                                    "Vị trí": "<?php echo e($khuDat->viTri); ?>",
                                    "Đặc điểm đất": "<?php echo e($khuDat->dacDiemDat); ?>",
                                    "Trạng thái": "<?php echo e($khuDat->trangThai); ?>"
                                })'>
                                <b><?php echo e($khuDat->tenkhudat); ?></b>
                            </td>
                            <td><?php echo e($khuDat->loaiKhuDat); ?></td>
                            <td><?php echo e($khuDat->viTri); ?></td>
                            <td><?php echo e($khuDat->dacDiemDat); ?></td>
                            <td>
                                <span class="status-badge <?php echo $khuDat->trangThai == "Đang xử lý đất" || $khuDat->trangThai == "Đang canh tác"  ? "inactive" : ($khuDat->trangThai == "Sẵn sàng" ? "active" : "decline"); ?>" style="font-size: 0.75rem; padding: 4px 8px;"> 
                                    <?php echo e($khuDat->trangThai); ?> 
                                </span>
                            </td>
                            <td style="text-align: center;">
                                <button type="button" class="button btn-edit" onclick="openEditModal(this)" 
                                    data-id="<?php echo $khuDat->IDKhudat; ?>" data-name="<?php echo e($khuDat->tenkhudat); ?>" 
                                    data-dientich="<?php echo e($khuDat->dientich); ?>" data-loaikhudat="<?php echo e($khuDat->loaiKhuDat); ?>" 
                                    data-trangthai="<?php echo e($khuDat->trangThai); ?>" data-vitri="<?php echo e($khuDat->viTri); ?>" 
                                    data-dacdiemdat="<?php echo e($khuDat->dacDiemDat); ?>">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </button>
                                <button type="button" class="button btn-delete" onclick="openDeleteModal(this)" 
                                    data-id="<?php echo $khuDat->IDKhudat; ?>" data-name="<?php echo e($khuDat->tenkhudat); ?>">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <?php endif; ?> 
        <?php endif; ?>
    
    <div id="modal-add" class="overlay-css">
            <div class="popup">
                <div class="popup-header">
                    <h3>Thêm khu đất mới</h3>
                    <span class="close" onclick="closeModal('modal-add')">&times;</span>
                </div>
                <div class="popup-content">
                    <form action="" method="POST">
                    <input type="hidden" name="action" value="add"> 
                        <input type="hidden" name="id_nong_trai" value="<?php echo $currentFarmID; ?>">
                        <label>Tên khu đất</label>
                        <input type="text" name="tenKhuDat" placeholder="Ví dụ: Khu A, Vườn ươm..." required>
                        <label>Diện tích (m2/ha)</label>
                        <input type="text" name="dienTich" placeholder="Ví dụ: 1000m2" required>
                        <label>Loại khu đất</label>
                        <select name="loaiKhuDat" id="">
                            <option value="Ngoài trời">Ngoài trời</option>
                            <option value="Nhà kính">Nhà kính</option>
                            <option value="Nhà lưới">Nhà lưới</option>
                            <option value="Thủy canh">Thủy canh</option>
                            <option value="Khác">Khác</option>
                        </select>
                        <label>Vị trí</label>
                        <input type="text" name="viTri" placeholder="Ví dụ: Cách 100m tính từ cổng vào" required>
                        <label>Đặc điểm đất</label>
                        <input type="text" name="dacDiemDat" placeholder="Ví dụ: Đất thịt, độ mùn cao" required>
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
                    <h3>Sửa khu đất</h3>
                    <span class="close" onclick="closeModal('modal-edit')">&times;</span>
                </div>
                <div class="popup-content">
                    <form action="" method="POST">
                        <input type="hidden" name="action" value="edit">
                        <input type="hidden" name="id" id="edit-id">
                        <label>Tên khu đất</label>
                        <input type="text" name="tenKhuDat" id="edit-name" required>
                        <label>Diện tích</label>
                        <input type="text" name="dienTich" id="edit-dientich" required>
                        <label>Loại khu đất</label>
                        <select name="loaiKhuDat" id="edit-loaikhudat">
                            <option value="Ngoài trời">Ngoài trời</option>
                            <option value="Nhà kính">Nhà kính</option>
                            <option value="Nhà lưới">Nhà lưới</option>
                            <option value="Thủy canh">Thủy canh</option>
                            <option value="Khác">Khác</option>
                        </select>
                        <label>Trạng thái</label>
                        <select name="trangThai" id="edit-trangthai">
                            <option value="Sẵn sàng">Sẵn sàng</option>
                            <option value="Đang canh tác">Đang canh tác</option>
                            <option value="Đang xử lý đất">Đang xử lý đất</option>
                            <option value="Bảo trì">Bảo trì</option>
                        </select>
                        <label>Vị trí</label>
                        <input type="text" name="viTri" id="edit-vitri" placeholder="Ví dụ: Cách 100m tính từ cổng vào" required>
                        <label>Đặc điểm đất</label>
                        <input type="text" name="dacDiemDat" id="edit-dacdiemdat" placeholder="Ví dụ: Đất thịt, độ mùn cao" required>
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
                    <p>Bạn có chắc chắn muốn xóa khu đất <b id="delete-name"></b>?</p>
                    <p class="warning-text"><small>Dữ liệu mùa vụ trên khu đất này có thể bị ảnh hưởng.</small></p>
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
</div>

<script>
// Switch View Script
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
    } else {
        if(cardView) cardView.style.display = 'none';
        if(tableView) tableView.style.display = 'block';
        btnCard.classList.remove('active');
        btnTable.classList.add('active');
    }
}

function openModal(id) { document.getElementById(id).classList.add('show'); }
function closeModal(id) { document.getElementById(id).classList.remove('show'); }
window.onclick = function(e) { if (e.target.classList.contains('overlay-css')) e.target.classList.remove('show'); }

function openEditModal(btn) {
    document.getElementById('edit-id').value = btn.getAttribute('data-id');
    document.getElementById('edit-name').value = btn.getAttribute('data-name');
    document.getElementById('edit-dientich').value = btn.getAttribute('data-dientich');
    document.getElementById('edit-loaikhudat').value = btn.getAttribute('data-loaikhudat');
    document.getElementById('edit-trangthai').value = btn.getAttribute('data-trangthai');
    document.getElementById('edit-vitri').value = btn.getAttribute('data-vitri');
    document.getElementById('edit-dacdiemdat').value = btn.getAttribute('data-dacdiemdat');
    openModal('modal-edit');
}

function openDeleteModal(btn) {
    document.getElementById('delete-id').value = btn.getAttribute('data-id');
    document.getElementById('delete-name').innerText = btn.getAttribute('data-name');
    openModal('modal-delete');
}
</script>