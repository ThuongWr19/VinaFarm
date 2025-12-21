<?php
require_once __DIR__ . "/../../../../app/daos/MuaVu_dao.php";
require_once __DIR__ . "/../../../../app/daos/NongTrai_dao.php";
require_once __DIR__ . "/../../../../app/daos/KhuDat_dao.php";
require_once __DIR__ . "/../../../../app/daos/NongSan_dao.php";
require_once __DIR__ . "/../../../../app/models/NongSan.php";
require_once __DIR__ . "/../../../../app/models/MuaVu.php";
require_once __DIR__ . "/../../../../app/models/KhuDat.php";

$currentFarmID = $_SESSION["currentFarmID"] ?? null;
$listKhuDat = [];
if ($currentFarmID) {
    $listKhuDat = KhuDatDao::getAllByNongTraiId($pdo, $currentFarmID);
}
$listNongSan = NongSanDao::getAll($pdo);

$user_id = get_current_user_id();
$currentFarmName = "Nông trại";

if ($currentFarmID) {
    $farm = NongTraiDao::getById($pdo, $currentFarmID);
    if ($farm) {
        $currentFarmName = $farm->TenNongTrai;
    }
    $allSeasons = MuaVuDao::getAllByNongTraiId($pdo, $currentFarmID);
} else {
    $allSeasons = [];
}
?> 

<style>
    /* CSS cho nút chuyển đổi chế độ xem */
    .view-mode-group {
        display: inline-flex;
        gap: 5px;
        background: #fff;
        padding: 4px;
        border-radius: 6px;
        border: 1px solid #ddd;
        margin-right: 15px;
        vertical-align: middle;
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
        margin-top: 10px;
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
    .farm-table tbody tr:hover {
        background-color: #fafafa;
    }
    .small-text {
        font-size: 0.85rem;
        color: #666;
    }
</style>

<div id="manage-area-page">
    <div class="season-list-container"> 
    <?php display_flash_message(); ?> 
        <?php if (!$currentFarmID): ?> 
            <div style="text-align: center; padding: 50px; color: #666;">
            <i class="fa-solid fa-store-slash" style="font-size: 3rem; margin-bottom: 20px; color: #ccc;"></i>
            <h3>Vui lòng chọn một Nông trại để quản lý mùa vụ</h3>
            <p>Bạn có thể chọn nông trại ở thanh menu hoặc trang danh sách nông trại.</p>
        </div> 
        <?php else: ?> 
            <div class="toolbar" style="display: flex; justify-content: space-between; align-items: center;">
                <div style="display: flex; align-items: center;">
                    <h3 style="margin: 0; color: var(--main); margin-right: 20px;">
                        <i class="fa-solid fa-wheat-awn"></i> 
                        <?php echo e($currentFarmName); ?>
                    </h3>
                    
                    <div class="view-mode-group">
                        <button type="button" class="btn-mode" id="btn-card" onclick="switchView('card')" title="Xem lưới"><i class="fa-solid fa-border-all"></i></button>
                        <button type="button" class="btn-mode active" id="btn-table" onclick="switchView('table')" title="Xem danh sách"><i class="fa-solid fa-list"></i></button>
                    </div>
                </div>

                <button class="btn-add-new" onclick="openModal('modal-add')">
                    <i class="fa-solid fa-plus"></i> Thêm mùa vụ mới 
                </button>
            </div> 

            <?php if (empty($allSeasons)): ?> 
                <div style="text-align: center; width: 100%; padding: 20px;">
                    <p>Nông trại này chưa có mùa vụ nào.</p>
                </div> 
            <?php else: ?> 
                
                <div class="cards" id="view-card" style="display: none;"> 
                    <?php foreach ($allSeasons as $season): ?> 
                        <div class="card" style="padding: 0 5px;">
                            <div class="card-icon-wrapper">
                                <i class="fa-solid fa-leaf-maple"></i>
                            </div>
                            <div class="card-info">
                                <h4 class="card-name"><?php echo e($season->tenmuavu); ?></h4>
                                
                                <p class="card-detail">
                                    <span style="color: var(--sub); font-weight: 600;">
                                        <i class="fa-solid fa-map-location-dot"></i> 
                                        <?php echo e($season->TenKhuDatParent); ?>
                                    </span>
                                    <span>
                                        <i class="fa-solid fa-calendar"></i> Ngày bắt đầu: 
                                        <b><?php echo e(date('d/m/Y', strtotime($season->ngaybatdau))); ?></b>
                                    </span>
                                    <span>
                                        <i class="fa-solid fa-calendar-check"></i> Ngày thu hoạch (Dự kiến): 
                                        <b><?php echo e(date('d/m/Y', strtotime($season->ngaydukien_thuhoach))); ?></b>
                                    </span>
                                    <span>
                                        <i class="fa-solid fa-wheat-awn"></i> Sản lượng dự kiến: 
                                        <b><?php echo e(number_format($season->sanluong_dukien)); ?> <span style="font-size: 0.7rem;">(Kg)</span></b>
                                    </span>
                                    <span>
                                        <i class="fa-solid fa-plate-wheat"></i> Sản lượng thực tế: 
                                        <b><?php echo e(number_format($season->sanluong_thucte)); ?> <span style="font-size: 0.7rem;">(Kg)</span></b>
                                    </span>
                                </p>
                            </div>
                            <div class="card-footer">
                                <div class="card-actions" style="width: 100%; justify-content: space-around;">
                                    <span class="status-badge <?php echo $season->trangthai == "Đang trồng" ? "inactive" : ($season->trangthai == "Đã thu hoạch" ? "active" : "decline"); ?>"> 
                                        <?php echo e($season->trangthai); ?> 
                                    </span>
                                    <?php if ($season->trangthai == "Đang trồng"): ?>
                                        <button type="button" class="button btn-edit" style="background-color: #4CAF50; border-color: #4CAF50;"
                                                onclick="openHarvestModal(
                                                    '<?= $season->IDMuavu ?>', 
                                                    '<?= e($season->tenmuavu) ?>', 
                                                    '<?= $season->IDNongsan ?>'
                                                )">
                                            <i class="fa-solid fa-basket-shopping"></i> Thu hoạch
                                        </button>
                                        <button type="button" class="button btn-edit" onclick="openEditModal(this)" 
                                            data-id="<?php echo $season->IDMuavu; ?>" 
                                            data-name="<?php echo e($season->tenmuavu); ?>" 
                                            data-ngaybatdau="<?php echo e($season->ngaybatdau); ?>" 
                                            data-ngaydukien="<?php echo $season->ngaydukien_thuhoach; ?>" 
                                            data-trangthai="<?php echo $season->trangthai; ?>" 
                                            data-sanluong-dk="<?php echo $season->sanluong_dukien; ?>" 
                                            data-sanluong-tt="<?php echo $season->sanluong_thucte; ?>" 
                                            data-idkhudat="<?php echo $season->IDKhudat; ?>">
                                        <i class="fa-solid fa-pen-to-square"></i> Sửa 
                                    </button>
                                    <?php endif; ?>
                                    
                                    <button type="button" class="button btn-delete" 
                                            onclick="openDeleteModal(this)" 
                                            data-id="<?php echo $season->IDMuavu; ?>" 
                                            data-name="<?php echo e($season->tenmuavu); ?>"
                                    >
                                        <i class="fa-solid fa-trash"></i> Xóa </button>
                                </div>
                            </div>
                        </div> 
                    <?php endforeach; ?> 
                </div> 

                <div id="view-table" style="overflow-x: auto;">
                    <table class="farm-table">
                        <thead>
                            <tr>
                                <th>Tên mùa vụ</th>
                                <th>Khu đất</th>
                                <th>Thời gian</th>
                                <th>Sản lượng (Kg)</th>
                                <th>Trạng thái</th>
                                <th style="text-align: center;">Hành động</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($allSeasons as $season): ?>
                            <tr>
                                <td>
                                    <b><?php echo e($season->tenmuavu); ?></b>
                                </td>
                                <td>
                                    <?php echo e($season->TenKhuDatParent); ?>
                                </td>
                                <td>
                                    <div class="small-text">Bắt đầu: <?php echo date('d/m/Y', strtotime($season->ngaybatdau)); ?></div>
                                    <div class="small-text">Dự kiến: <?php echo date('d/m/Y', strtotime($season->ngaydukien_thuhoach)); ?></div>
                                </td>
                                <td>
                                    <div>Dự kiến: <b><?php echo number_format($season->sanluong_dukien); ?></b></div>
                                    <?php if($season->sanluong_thucte > 0): ?>
                                        <div style="color:var(--main);">Thực tế: <b><?php echo number_format($season->sanluong_thucte); ?></b></div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="status-badge <?php echo $season->trangthai == "Đang trồng" ? "inactive" : ($season->trangthai == "Đã thu hoạch" ? "active" : "decline"); ?>" style="font-size: 0.75rem; padding: 4px 8px;"> 
                                        <?php echo e($season->trangthai); ?> 
                                    </span>
                                </td>
                                <td style="text-align: center;">
                                    <?php if ($season->trangthai == "Đang trồng"): ?>
                                        <button type="button" class="button btn-edit" title="Thu hoạch" style="background-color: #4CAF50; border-color: #4CAF50; padding: 6px 10px;"
                                                onclick="openHarvestModal(
                                                    '<?= $season->IDMuavu ?>', 
                                                    '<?= e($season->tenmuavu) ?>', 
                                                    '<?= $season->IDNongsan ?>'
                                                )">
                                            <i class="fa-solid fa-basket-shopping"></i>
                                        </button>
                                        <button type="button" class="button btn-edit" title="Sửa" style="padding: 6px 10px;" onclick="openEditModal(this)" 
                                            data-id="<?php echo $season->IDMuavu; ?>" 
                                            data-name="<?php echo e($season->tenmuavu); ?>" 
                                            data-ngaybatdau="<?php echo e($season->ngaybatdau); ?>" 
                                            data-ngaydukien="<?php echo $season->ngaydukien_thuhoach; ?>" 
                                            data-trangthai="<?php echo $season->trangthai; ?>" 
                                            data-sanluong-dk="<?php echo $season->sanluong_dukien; ?>" 
                                            data-sanluong-tt="<?php echo $season->sanluong_thucte; ?>" 
                                            data-idkhudat="<?php echo $season->IDKhudat; ?>">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </button>
                                    <?php endif; ?>
                                    
                                    <button type="button" class="button btn-delete" title="Xóa" style="padding: 6px 10px;"
                                            onclick="openDeleteModal(this)" 
                                            data-id="<?php echo $season->IDMuavu; ?>" 
                                            data-name="<?php echo e($season->tenmuavu); ?>">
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
                    <h3>Thêm mùa vụ mới</h3>
                    <span class="close" onclick="closeModal('modal-add')">&times;</span>
                </div>
                <div class="popup-content">
                    <form action="" method="POST">
                        <input type="hidden" name="action" value="add"> 
                        <label>Chọn khu đất canh tác (*)</label>
                        <select name="id_khu_dat" required>
                            <option value="">-- Chọn khu đất --</option> 
                            <?php if (!empty($listKhuDat)): ?> 
                                <?php foreach ($listKhuDat as $kd): ?> 
                                    <option value="<?php echo $kd->IDKhudat; ?>"> 
                                        <?php echo e($kd->tenkhudat); ?> (<?php echo $kd->dientich; ?>) 
                                    </option> 
                                <?php endforeach; ?> 
                            <?php endif; ?>
                        </select>
                        <label>Chọn cây trồng/nông sản (*)</label>
                        <select name="id_nong_san" required>
                            <option value="">-- Chọn loại cây trồng --</option> 
                            <?php if (!empty($listNongSan)): ?> 
                                <?php foreach ($listNongSan as $ns): ?> 
                                    <option value="<?php echo $ns->IDNongsan; ?>"> 
                                        <?php echo e($ns->tenNongSan); ?> (<?php echo e($ns->donViTinh); ?>) 
                                    </option>
                                <?php endforeach; ?> 
                            <?php else: ?> 
                                <option value="" disabled>Chưa có dữ liệu nông sản</option> 
                            <?php endif; ?>
                        </select>
                        <label>Tên mùa vụ</label>
                        <input type="text" name="ten_mua_vu" placeholder="Ví dụ: Vụ lúa Đông Xuân..." required>
                        <div style="display: flex; gap: 10px;">
                            <div style="flex: 1;">
                                <label>Ngày bắt đầu</label>
                                <input type="date" name="ngay_bat_dau" required>
                            </div>
                            <div style="flex: 1;">
                                <label>Ngày dự kiến thu hoạch</label>
                                <input type="date" name="ngay_du_kien" required>
                            </div>
                        </div>
                        <label>Sản lượng dự kiến (kg)</label>
                        <input type="number" name="san_luong_du_kien" placeholder="Ví dụ: 1000" required>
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
                    <h3>Sửa thông tin mùa vụ</h3>
                    <span class="close" onclick="closeModal('modal-edit')">&times;</span>
                </div>
                <div class="popup-content">
                    <form action="" method="POST">
                        <input type="hidden" name="action" value="edit">
                        <input type="hidden" name="id" id="edit-id">
                        <label>Tên mùa vụ</label>
                        <input type="text" name="ten_mua_vu" id="edit-name" placeholder="Ví dụ: Vụ Đông Xuân 2025" required>
                        <label>Thuộc khu đất</label>
                        <select name="id_khu_dat" id="edit-idkhudat" required>
                            <option value="">-- Chọn khu đất --</option> 
                            <?php foreach ($listKhuDat as $kd): ?> 
                                <option value="<?php echo $kd->IDKhudat; ?>"> 
                                    <?php echo e($kd->tenkhudat); ?> 
                                </option> 
                            <?php endforeach; ?>
                        </select>
                        <div style="display: flex; gap: 10px;">
                            <div style="flex: 1;">
                                <label>Ngày bắt đầu</label>
                                <input type="date" name="ngay_bat_dau" id="edit-ngaybatdau" required>
                            </div>
                            <div style="flex: 1;">
                                <label>Ngày dự kiến thu hoạch</label>
                                <input type="date" name="ngay_du_kien" id="edit-ngaydukien" required>
                            </div>
                        </div>
                        <div style="display: flex; gap: 10px;">
                            <div style="flex: 1;">
                                <label>Sản lượng dự kiến (kg)</label>
                                <input type="number" name="san_luong_du_kien" id="edit-sanluong-dk" required>
                            </div>
                            <div style="flex: 1;">
                                <label>Sản lượng thực tế (kg)</label>
                                <input type="number" name="san_luong_thuc_te" id="edit-sanluong-tt">
                            </div>
                        </div>
                        <label>Trạng thái</label>
                        <select name="trang_thai" id="edit-trangthai">
                            <option value="Đang trồng">Đang trồng</option>
                            <option value="Đã thu hoạch">Đã thu hoạch</option>
                            <option value="Đã hủy">Đã hủy</option>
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
        <div id="modal-harvest" class="overlay-css">
            <div class="popup">
                <div class="popup-header">
                    <h3 style="color: #4CAF50;">Thu Hoạch Nông Sản</h3>
                    <span class="close" onclick="closeModal('modal-harvest')">&times;</span>
                </div>
                <div class="popup-content">
                    <p>Đang thu hoạch cho vụ: <b id="harvest-name" style="color:var(--main);"></b></p>
                    <form action="" method="POST">
                        <input type="hidden" name="action" value="thu_hoach">
                        <input type="hidden" name="id_mua_vu" id="harvest-id">
                        <input type="hidden" name="id_nong_san" id="harvest-ns-id">

                        <label>Sản lượng thu hoạch thực tế (kg) <span style="color:red">*</span></label>
                        <input type="number" name="so_luong_thu_hoach" min="0.1" step="0.01" required placeholder="Nhập số lượng...">

                        <label>Phân loại sản phẩm (để nhập kho)</label>
                        <input type="text" name="loai" required placeholder="VD: Loại 1, Loại 2, Hàng xô..." list="loai_list">
                        <datalist id="loai_list">
                            <option value="Loại 1"></option>
                            <option value="Loại 2"></option>
                        </datalist>

                        <label>Ghi chú</label>
                        <textarea name="ghi_chu" rows="2" placeholder="Ghi chú về chất lượng..."></textarea>

                        <div style="margin-top: 10px; display: inline-flex; gap:0;">
                            <input type="checkbox" id="finish_season" name="hoan_tat_vu" value="1" checked>
                            <label for="finish_season" style="display:inline; cursor:pointer;">Đánh dấu mùa vụ này là "Đã thu hoạch" (Kết thúc vụ)</label>
                        </div>

                        <div class="form-actions-btn">
                            <button type="button" class="btn-cancel" onclick="closeModal('modal-harvest')">Hủy</button>
                            <button type="submit" class="btn-submit" style="background-color: #4CAF50;">Xác nhận thu hoạch</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Switch View Function
function switchView(mode) {
    const cardView = document.getElementById('view-card');
    const tableView = document.getElementById('view-table');
    const btnCard = document.getElementById('btn-card');
    const btnTable = document.getElementById('btn-table');

    if (mode === 'card') {
        if(cardView) cardView.style.display = '';
        if(tableView) tableView.style.display = 'none';
        if(btnCard) btnCard.classList.add('active');
        if(btnTable) btnTable.classList.remove('active');
    } else {
        if(cardView) cardView.style.display = 'none';
        if(tableView) tableView.style.display = 'block';
        if(btnCard) btnCard.classList.remove('active');
        if(btnTable) btnTable.classList.add('active');
    }
}

function openModal(id) {
    document.getElementById(id).classList.add('show');
}

function closeModal(id) {
    document.getElementById(id).classList.remove('show');
}
window.onclick = function(e) {
    if (e.target.classList.contains('overlay-css')) {
        e.target.classList.remove('show');
    }
}

function openEditModal(btn) {
    document.getElementById('edit-id').value = btn.getAttribute('data-id');
    document.getElementById('edit-name').value = btn.getAttribute('data-name');
    document.getElementById('edit-ngaybatdau').value = btn.getAttribute('data-ngaybatdau');
    document.getElementById('edit-ngaydukien').value = btn.getAttribute('data-ngaydukien');
    document.getElementById('edit-trangthai').value = btn.getAttribute('data-trangthai');
    document.getElementById('edit-sanluong-dk').value = btn.getAttribute('data-sanluong-dk');
    document.getElementById('edit-sanluong-tt').value = btn.getAttribute('data-sanluong-tt');
    document.getElementById('edit-idkhudat').value = btn.getAttribute('data-idkhudat');
    openModal('modal-edit');
}

function openDeleteModal(btn) {
    document.getElementById('delete-id').value = btn.getAttribute('data-id');
    document.getElementById('delete-name').innerText = btn.getAttribute('data-name');
    openModal('modal-delete');
}

function openHarvestModal(id, name, nsId) {
    document.getElementById('harvest-id').value = id;
    document.getElementById('harvest-name').innerText = name;
    document.getElementById('harvest-ns-id').value = nsId;
    openModal('modal-harvest');
}
</script>