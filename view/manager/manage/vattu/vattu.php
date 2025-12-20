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
            <div class="toolbar" style="justify-content: flex-end; text-align: right;">
                 <button class="btn-add-new" onclick="openModal('modal-nhap')">
                    <i class="fa-solid fa-arrow-down"></i> Nhập kho
                </button>
                <button class="btn-add-new" style="background-color: var(--warning); margin-left: 10px;" onclick="openModal('modal-xuat')">
                    <i class="fa-solid fa-arrow-up"></i> Xuất kho
                </button>
            </div>
            <div class="cards">
                <?php foreach ($kho as $item): 
                    $info = getVatTuInfo($item->IDVattu, $allVatTu);
                    if(!$info) continue;
                    $img = !empty($info->anhdaidien_url) ? BASE_PATH. '/public' . $info->anhdaidien_url : BASE_PATH. '/public/assets/logo.png';
                ?>
                <div class="card">
                    <div class="card-icon-wrapper" style="height: 150px; overflow: hidden;">
                         <img src="<?php echo $img; ?>" style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                    <div class="card-info">
                        <h4 class="card-name"><?php echo e($info->ten_vattu); ?></h4>
                        <p class="card-detail">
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
            <div class="card">
                 <div class="card-icon-wrapper" style="height: 150px;">
                    <img src="<?php echo $img; ?>" style="width: 100%; height: 100%; object-fit: cover;">
                 </div>
                 <div class="card-info">
                    <h4 class="card-name"><?php echo e($vt->ten_vattu); ?></h4>
                    <p style="font-size: 0.9rem; margin-bottom: 5px;"><?php echo e($vt->mota); ?></p>
                    <small>Đơn vị tính: <b><?php echo e($vt->donvi_tinh); ?></b></small>
                 </div>
                 <div class="card-footer">
                    <div class="card-actions">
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

    <div id="modal-nhap" class="overlay-css">
        <div class="popup" style="max-width: 800px;">
            <div class="popup-header"><h3>Nhập Kho Vật Tư</h3><span class="close" onclick="closeModal('modal-nhap')">&times;</span></div>
            <div class="popup-content">
                <form method="POST" id="form-nhap-kho">
                    <input type="hidden" name="action" value="nhap_vattu">
                    <div style="display:grid; grid-template-columns: 1fr 1fr; gap:15px; margin-bottom:10px;">
                        <div>
                            <label>Nhà cung cấp (*)</label>
                            <input type="text" name="nha_cung_cap" required>
                        </div>
                        <div>
                            <label>Ghi chú chung</label>
                            <input type="text" name="ghi_chu">
                        </div>
                    </div>
                    <label>Chi tiết hàng hóa:</label>
                    <div id="list-nhap-vattu" class="w-100">
                        <div class="item-row mb-10 pb-10" style="border-bottom: 1px dashed #ddd; margin-bottom:10px; padding-bottom: 10px">
                            
                            <div style="display:flex; gap:10px; margin-bottom:10px; align-items:center;">
                                <select name="id_vattu[]" required class="form-input-full" style="flex:1;">
                                    <?php foreach($allVatTu as $vt): ?>
                                        <option value="<?php echo $vt->IDVattu; ?>">
                                            <?php echo e($vt->ten_vattu); ?> (<?php echo $vt->donvi_tinh; ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <i class="fa-solid fa-xmark text-error" onclick="removeTableRow(this, 'item-row')" style="cursor:pointer; font-size:1.2rem;"></i>
                            </div>

                            <div style="display:grid; grid-template-columns: 1fr 1fr 1fr; gap:10px;">
                                <div>
                                    <input type="number" name="so_luong[]" placeholder="Số lượng" required class="form-input-full" step="0.01">
                                </div>
                                <div>
                                    <input type="number" name="don_gia[]" placeholder="Đơn giá (VNĐ)" required class="form-input-full">
                                </div>
                                <div>
                                    <input type="text" name="vi_tri[]" placeholder="Vị trí kho" required class="form-input-full">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-10">
                        <button type="button" class="btn-add-new btn-blue" onclick="addTableRow('list-nhap-vattu', 'item-row')">
                            <i class="fa-solid fa-plus"></i> Thêm dòng
                        </button>
                    </div>
                    <div class="form-actions-btn">
                        <button type="button" class="btn-cancel" onclick="closeModal('modal-nhap')">Hủy</button>
                        <button type="submit" class="btn-submit">Lưu Phiếu</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div id="modal-xuat" class="overlay-css">
        <div class="popup" style="max-width: 850px;"> <div class="popup-header">
                <h3>Xuất Kho Vật Tư (Sử dụng)</h3>
                <span class="close" onclick="closeModal('modal-xuat')">&times;</span>
            </div>
            <div class="popup-content">
                <form method="POST" id="form-xuat-kho">
                    <input type="hidden" name="action" value="xuat_vattu">

                    <div style="display:flex; background: #f9f9f9; padding: 15px; border-radius: 5px; margin-bottom: 20px;">
                            <div>
                                <label>Sử dụng cho Mùa vụ (*)</label>
                                <select name="id_mua_vu" required style="width: 100%;">
                                    <option value="" disabled selected>-- Chọn mùa vụ --</option>
                                    <?php foreach($activeSeasons as $season): ?>
                                        <option value="<?php echo $season->IDMuavu; ?>">
                                            <?php echo e($season->tenmuavu); ?> (<?php echo e($season->trangthai); ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <?php if(empty($activeSeasons)): ?>
                                    <small style="color:red; display:block; margin-top:5px;">Cần tạo Mùa vụ đang hoạt động trước.</small>
                                <?php endif; ?>
                            </div>
                            <div>
                                <label>Lý do / Công việc (*)</label>
                                <input type="text" name="ly_do" required placeholder="VD: Bón lót đợt 1, Phun thuốc..." style="width: 100%;">
                            </div>
                    </div>

                    <label style="font-weight: bold; margin-bottom: 10px; display: block;">Danh sách vật tư:</label>
                    <table style="width:100%; border-collapse: collapse;" id="tbl-xuat-vattu">

                            <tr style="background:#eee; text-align:left;">
                                <th style="padding:8px;">Tên vật tư (Tồn kho)</th>
                                <th style="width:150px; padding:8px;">Số lượng xuất</th>
                                <th style="width:40px;"></th>
                            </tr>
                            <tr class="item-row-xuat" style="border-bottom: 1px solid #f0f0f0;">
                                <td style="padding: 8px;">
                                    <select name="id_vattu[]" required style="width:100%; padding: 8px;" onchange="capNhatGoiY(this)">
                                        <option value="" disabled selected>-- Chọn vật tư --</option>
                                        <?php foreach($kho as $item): 
                                            $info = getVatTuInfo($item->IDVattu, $allVatTu);
                                            if(!$info) continue;
                                        ?>
                                            <option value="<?php echo $item->IDVattu; ?>" 
                                                    data-max="<?php echo $item->SoLuongTon; ?>"
                                                    data-dvt="<?php echo $info->donvi_tinh; ?>">
                                                <?php echo e($info->ten_vattu); ?> 
                                                (Tồn: <?php echo number_format($item->SoLuongTon); ?> <?php echo $info->donvi_tinh; ?>)
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </td>
                                <td style="padding: 8px;">
                                    <input type="number" name="so_luong[]" min="0.01" step="0.01" required placeholder="0" style="width:100%;">
                                    <small class="goiY" style="color:#666; font-size:0.8rem; display:block; margin-top:2px;"></small>
                                </td>
                                <td style="text-align:center;">
                                    <i class="fa-solid fa-trash-can" onclick="removeTableRow(this, 'item-row-xuat')" style="color:#f44336; cursor:pointer;" title="Xóa dòng"></i>
                                </td>
                            </tr>
                    </table>

                    <div style="margin-top:10px;">
                        <button type="button" class="btn-add-new" onclick="addTableRow('tbl-xuat-vattu', 'item-row-xuat')" style="padding:6px 12px; font-size:0.85rem; background:#2196F3;">
                            <i class="fa-solid fa-plus"></i> Thêm dòng
                        </button>
                    </div>

                    <div class="form-actions-btn" style="margin-top: 25px; border-top: 1px solid #eee; padding-top: 15px;">
                        <button type="button" class="btn-cancel" onclick="closeModal('modal-xuat')">Hủy bỏ</button>
                        <button type="submit" class="btn-submit">Xác nhận Xuất kho</button>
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

    window.onclick = function(e) {
        if (e.target.classList.contains('overlay-css')) {
            e.target.classList.remove('show');
        }
    }

    function addTableRow(containerId, rowClass) {
        const container = document.getElementById(containerId);
        if (!container) return;

        const parent = container.tagName === 'TABLE' ? (container.querySelector('tbody') || container) : container;
        
        const templateRow = parent.querySelector(`.${rowClass}`);
        if (!templateRow) return;

        const newRow = templateRow.cloneNode(true);
        
        newRow.querySelectorAll('input').forEach(input => input.value = '');
        newRow.querySelectorAll('select').forEach(select => select.selectedIndex = 0);
        newRow.querySelectorAll('.goiY').forEach(el => el.innerText = ''); 

        parent.appendChild(newRow);
    }

    function removeTableRow(btn, rowClass) {
        const row = btn.closest(`.${rowClass}`);
        const parent = row.parentElement;
        
        if (parent.querySelectorAll(`.${rowClass}`).length > 1) {
            row.remove();
        } else {
            alert("Phải có ít nhất 1 dòng!");
        }
    }

    function capNhatGoiY(select) {
        const option = select.options[select.selectedIndex];
        const row = select.closest('tr');
        const hint = row.querySelector('.goiY');
        
        if (option && option.dataset.max) {
            const max = parseFloat(option.dataset.max);
            const dvt = option.dataset.dvt;
            hint.innerHTML = `Tối đa: <b>${max}</b> ${dvt}`;
        } else {
            hint.innerText = '';
        }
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