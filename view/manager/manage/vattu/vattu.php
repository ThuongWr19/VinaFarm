<?php
require_once __DIR__ . '/../../../../app/daos/VatTuDao.php';
require_once __DIR__ . '/../../../../app/daos/Kho_VatTu_dao.php';

$currentFarmID = $_SESSION["currentFarmID"] ?? null;
$tab = $_GET['tab'] ?? 'kho'; 

$allVatTu = VatTuDao::getAll($pdo); 
$kho = [];
if ($currentFarmID) {
    $kho = Kho_VatTuDao::getAllByNongTraiId($pdo, $currentFarmID);
}

$activeSeasons = [];
if ($currentFarmID) {
    $activeSeasons = MuaVuDao::getAllByNongTraiId($pdo, $currentFarmID);
}

function getVatTuInfo($id, $all) {
    foreach ($all as $v) { if ($v->IDVattu == $id) return $v; }
    return null;
}
?>

<div id="manage-area-page">
    <?php display_flash_message(); ?>
    
    <div class="tab">
        <button class="tablinks <?php echo ($tab === 'kho') ? 'active' : ''; ?>" onclick="location.href='?tab=kho'">
            <i class="fa-solid fa-warehouse"></i> Kho Vật Tư
        </button>
        <button class="tablinks <?php echo ($tab === 'danhmuc') ? 'active' : ''; ?>" onclick="location.href='?tab=danhmuc'">
            <i class="fa-solid fa-list"></i> Danh Mục Vật Tư
        </button>
    </div>

    <?php if ($tab === 'kho'): ?>
        <?php if (!$currentFarmID): ?>
             <div style="text-align: center; padding: 30px;">Vui lòng chọn nông trại.</div>
        <?php else: ?>
            <div class="toolbar" style="text-align: right;">
                 <button class="btn-add-new" onclick="openModal('modal-import')">
                    <i class="fa-solid fa-arrow-down"></i> Nhập kho
                </button>
            <button class="btn-add-new" style="background-color: #ff9800; margin-left: 10px;" onclick="openModal('modal-xuat')">
                <i class="fa-solid fa-arrow-up"></i> Xuất kho
            </button>
            </div>
            <div class="cards">
                <?php foreach ($kho as $item): 
                    $info = getVatTuInfo($item->IDVattu, $allVatTu);
                    if(!$info) continue;
                    $img = !empty($info->anhdaidien_url) ? BASE_PATH. '/public' . $info->anhdaidien_url : BASE_PATH. '/public/assets/logo.png';
                ?>
                <div class="season-card">
                    <div class="season-icon-wrapper" style="height: 150px; overflow: hidden;">
                         <img src="<?php echo $img; ?>" style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                    <div class="season-info">
                        <h4 class="season-name"><?php echo e($info->ten_vattu); ?></h4>
                        <p class="season-detail">
                            <span><i class="fa-solid fa-box"></i> Tồn kho: <b style="font-size: 1.2rem; color: var(--main);"><?php echo number_format($item->SoLuongTon); ?></b> <?php echo e($info->donvi_tinh); ?></span>
                            <span><i class="fa-solid fa-location-dot"></i> Vị trí: <?php echo e($item->mota_vitri); ?></span>
                            <small style="color: #888;">Cập nhật: <?php echo date('d/m/Y', strtotime($item->ngaycapnhat)); ?></small>
                        </p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    
    <?php elseif ($tab === 'danhmuc'): ?>
        <div class="toolbar" style="text-align: right;">
             <button class="btn-add-new" onclick="openModal('modal-add-vattu')">
                <i class="fa-solid fa-plus"></i> Thêm loại mới
            </button>
        </div>
        <div class="cards">
            <?php foreach ($allVatTu as $vt): 
                $img = !empty($vt->anhdaidien_url) ? BASE_PATH . '/public' . $vt->anhdaidien_url :  BASE_PATH. '/public/assets/logo.png';
            ?>
            <div class="season-card">
                 <div class="season-icon-wrapper" style="height: 150px;">
                    <img src="<?php echo $img; ?>" style="width: 100%; height: 100%; object-fit: cover;">
                 </div>
                 <div class="season-info">
                    <h4 class="season-name"><?php echo e($vt->ten_vattu); ?></h4>
                    <p style="font-size: 0.9rem; margin-bottom: 5px;"><?php echo e($vt->mota); ?></p>
                    <small>Đơn vị tính: <b><?php echo e($vt->donvi_tinh); ?></b></small>
                 </div>
                 <div class="season-footer">
                    <div class="season-actions">
                         <button class="btn-edit" onclick="openEditVattu(this)" 
                            data-id="<?php echo $vt->IDVattu; ?>"
                            data-name="<?php echo e($vt->ten_vattu); ?>"
                            data-dvt="<?php echo e($vt->donvi_tinh); ?>"
                            data-desc="<?php echo e($vt->mota); ?>">
                            <i class="fa-solid fa-pen"></i> Sửa
                         </button>
                         <button class="btn-delete" onclick="openDeleteModal('<?php echo $vt->IDVattu; ?>', '<?php echo e($vt->ten_vattu); ?>')">
                            <i class="fa-solid fa-trash"></i> Xóa
                         </button>
                    </div>
                 </div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <div id="modal-import" class="overlay-css">
        <div class="popup">
            <div class="popup-header"><h3>Nhập Vật Tư (Tạo Phiếu Nhập)</h3><span class="close" onclick="closeModal('modal-import')">&times;</span></div>
            <div class="popup-content">
                <form method="POST">
                    <input type="hidden" name="action" value="nhap_vattu">
                    <label>Chọn vật tư</label>
                    <select name="id_vattu" required>
                        <?php foreach($allVatTu as $vt): ?>
                            <option value="<?php echo $vt->IDVattu; ?>"><?php echo e($vt->ten_vattu); ?> (<?php echo $vt->donvi_tinh; ?>)</option>
                        <?php endforeach; ?>
                    </select>
                    <div style="display:flex; gap:10px;">
                        <div style="flex:1;">
                            <label>Số lượng nhập</label>
                            <input type="number" name="so_luong" min="0" step="0.01" required>
                        </div>
                        <div style="flex:1;">
                            <label>Đơn giá nhập (VNĐ)</label>
                            <input type="number" name="don_gia" min="0" required placeholder="0">
                        </div>
                    </div>
                    <label>Nhà cung cấp / Nguồn gốc</label>
                    <input type="text" name="nha_cung_cap" required placeholder="VD: Đại lý Phân bón A">
                    <label>Vị trí lưu kho</label>
                    <input type="text" name="vi_tri" required placeholder="VD: Kệ A1, Kho 2">
                    <div class="form-actions-btn">
                        <button type="button" class="btn-cancel" onclick="closeModal('modal-import')">Hủy</button>
                        <button type="submit" class="btn-submit">Lưu phiếu nhập</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div id="modal-xuat" class="overlay-css">
        <div class="popup">
            <div class="popup-header">
                <h3>Xuất Vật Tư (Sử dụng cho Mùa vụ)</h3>
                <span class="close" onclick="closeModal('modal-xuat')">&times;</span>
            </div>
            <div class="popup-content">
                <form method="POST">
                    <input type="hidden" name="action" value="xuat_vattu">

                    <label>Chọn vật tư cần xuất (*)</label>
                    <select name="id_vattu" id="xuat-vattu-select" required onchange="updateMaxQty()">
                        <option value="" disabled selected>-- Chọn vật tư --</option>
                        <?php foreach($kho as $item): 
                            $info = getVatTuInfo($item->IDVattu, $allVatTu);
                            if(!$info) continue;
                        ?>
                            <option value="<?php echo $item->IDVattu; ?>" 
                                    data-max="<?php echo $item->SoLuongTon; ?>"
                                    data-dvt="<?php echo $info->donvi_tinh; ?>">
                                <?php echo e($info->ten_vattu); ?> (Tồn: <?php echo number_format($item->SoLuongTon); ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <label>Sử dụng cho Mùa vụ (*)</label>
                    <select name="id_mua_vu" required>
                        <option value="" disabled selected>-- Chọn mùa vụ --</option>
                        <?php foreach($activeSeasons as $season): ?>
                            <option value="<?php echo $season->IDMuavu; ?>">
                                <?php echo e($season->tenmuavu); ?> (<?php echo e($season->trangthai); ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <?php if(empty($activeSeasons)): ?>
                        <small style="color:red;">Cần tạo Mùa vụ trước khi xuất vật tư.</small>
                    <?php endif; ?>

                    <div style="display:flex; gap:10px;">
                        <div style="flex:1;">
                            <label>Số lượng xuất</label>
                            <input type="number" name="so_luong" id="xuat-qty" min="0.01" step="0.01" required>
                            <small id="xuat-hint" style="color:#666;"></small>
                        </div>
                    </div>

                    <label>Lý do / Ghi chú</label>
                    <input type="text" name="ly_do" required placeholder="VD: Bón lót đợt 1, Phun thuốc trừ sâu...">

                    <div class="form-actions-btn">
                        <button type="button" class="btn-cancel" onclick="closeModal('modal-xuat')">Hủy</button>
                        <button type="submit" class="btn-submit">Xác nhận xuất</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div id="modal-add-vattu" class="overlay-css">
        <div class="popup">
            <div class="popup-header"><h3>Thêm Loại Vật Tư Mới</h3><span class="close" onclick="closeModal('modal-add-vattu')">&times;</span></div>
            <div class="popup-content">
                <form method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="action" value="add_vattu">
                    <label>Tên vật tư</label><input type="text" name="ten_vattu" required>
                    <label>Đơn vị tính</label><input type="text" name="donvi_tinh" required placeholder="Kg, Bao, Chai...">
                    <label>Ảnh đại diện</label><input type="file" name="anh_dai_dien">
                    <label>Mô tả</label><textarea name="mota" rows="2"></textarea>
                    <div class="form-actions-btn"><button type="submit" class="btn-submit">Thêm</button></div>
                </form>
            </div>
        </div>
    </div>

    <div id="modal-edit-vattu" class="overlay-css">
        <div class="popup">
            <div class="popup-header"><h3>Sửa Vật Tư</h3><span class="close" onclick="closeModal('modal-edit-vattu')">&times;</span></div>
            <div class="popup-content">
                <form method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="action" value="edit_vattu">
                    <input type="hidden" name="id" id="edit-id">
                    <label>Tên vật tư</label><input type="text" name="ten_vattu" id="edit-name" required>
                    <label>Đơn vị tính</label><input type="text" name="donvi_tinh" id="edit-dvt" required>
                    <label>Ảnh đại diện (Chọn để thay đổi)</label><input type="file" name="anh_dai_dien">
                    <label>Mô tả</label><textarea name="mota" id="edit-desc" rows="2"></textarea>
                    <div class="form-actions-btn"><button type="submit" class="btn-submit">Lưu</button></div>
                </form>
            </div>
        </div>
    </div>
    
    <div id="modal-delete" class="overlay-css">
        <div class="popup">
            <div class="popup-header"><h3 style="color:var(--error);">Xóa Vật Tư</h3><span class="close" onclick="closeModal('modal-delete')">&times;</span></div>
            <div class="popup-content">
                <p>Bạn có chắc muốn xóa <b id="delete-name"></b>? Dữ liệu tồn kho liên quan cũng sẽ bị xóa.</p>
                <form method="POST">
                    <input type="hidden" name="action" value="delete_vattu">
                    <input type="hidden" name="id" id="delete-id">
                    <div class="form-actions-btn">
                        <button type="button" class="btn-cancel" onclick="closeModal('modal-delete')">Hủy</button>
                        <button type="submit" class="btn-delete-confirm">Xóa</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    function openModal(id){ document.getElementById(id).classList.add('show'); }
    function closeModal(id){ document.getElementById(id).classList.remove('show'); }
    
    function openEditVattu(btn) {
        document.getElementById('edit-id').value = btn.dataset.id;
        document.getElementById('edit-name').value = btn.dataset.name;
        document.getElementById('edit-dvt').value = btn.dataset.dvt;
        document.getElementById('edit-desc').value = btn.dataset.desc;
        openModal('modal-edit-vattu');
    }

    function openDeleteModal(id, name) {
        document.getElementById('delete-id').value = id;
        document.getElementById('delete-name').innerText = name;
        openModal('modal-delete');
    }

    function updateMaxQty() {
    const select = document.getElementById('xuat-vattu-select');
    const qtyInput = document.getElementById('xuat-qty');
    const hint = document.getElementById('xuat-hint');

    const selectedOption = select.options[select.selectedIndex];
    if (selectedOption && selectedOption.dataset.max) {
        const max = parseFloat(selectedOption.dataset.max);
        const dvt = selectedOption.dataset.dvt;

        qtyInput.max = max;
        hint.innerText = `Tối đa có thể xuất: ${new Intl.NumberFormat('vi-VN').format(max)} ${dvt}`;
    } else {
        qtyInput.removeAttribute('max');
        hint.innerText = '';
    }
}
</script>