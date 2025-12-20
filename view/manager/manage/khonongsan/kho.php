<?php
require_once __DIR__ . '/../../../../app/daos/Kho_NongSan_dao.php';
require_once __DIR__ . '/../../../../app/daos/NongSan_dao.php'; 

$currentFarmID = $_SESSION["currentFarmID"] ?? null;
$tab = $_GET['tab'] ?? 'kho';
$allNongSan = NongSanDao::getAll($pdo);

$kho = [];
if ($currentFarmID) {
    $kho = Kho_NongSanDao::getInStockByNongTraiId($pdo, $currentFarmID);
}
?>

<div id="manage-area-page">
    <?php display_flash_message(); ?>
    
    <div class="tab">
        <button class="tablinks <?php echo ($tab === 'kho') ? 'active' : ''; ?>" onclick="location.href='?tab=kho'">
            <i class="fa-solid fa-warehouse"></i> Kho & Tiêu Thụ
        </button>
        <button class="tablinks <?php echo ($tab === 'danhmuc') ? 'active' : ''; ?>" onclick="location.href='?tab=danhmuc'">
            <i class="fa-solid fa-seedling"></i> Danh Mục Nông Sản
        </button>
    </div>

    <?php if ($tab === 'kho'): ?>
        <div class="toolbar">
            <h3 style="color: var(--main); margin: 0; float:left;">Kho Hàng Hiện Tại</h3>
            <div style="clear:both;"></div>
        </div>

        <?php if (!$currentFarmID): ?>
            <div style="text-align:center; padding:30px;">Vui lòng chọn nông trại.</div>
        <?php elseif (empty($kho)): ?>
            <div style="text-align:center; padding:30px; color:#666;">
                <i class="fa-solid fa-wheat-awn" style="font-size:3rem; margin-bottom:10px;"></i>
                <p>Kho nông sản đang trống.</p>
            </div>
        <?php else: ?>
            <div class="cards">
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
        <?php endif; ?>

    <?php elseif ($tab === 'danhmuc'): ?>
        <div class="toolbar" style="display:flex; justify-content:space-between; align-items:center;">
            <h3 style="color: var(--main); margin: 0;">Định Nghĩa Loại Nông Sản</h3>
            <button class="btn-add-new" onclick="openModal('modal-add-nongsan')">
                <i class="fa-solid fa-plus"></i> Thêm nông sản mới
            </button>
        </div>
        <div class="cards">
            <?php foreach ($allNongSan as $ns): 
                $img = !empty($ns->anhDaiDien_URL) ? BASE_PATH. '/public' . $ns->anhDaiDien_URL :  BASE_PATH. '/public/assets/logo.png';
            ?>
            <div class="card">
                 <div class="card-icon-wrapper" style="height: 150px; padding:0; overflow:hidden;">
                    <img src="<?php echo $img; ?>" style="width: 100%; height: 100%; object-fit: cover;">
                 </div>
                 <div class="card-info">
                    <h4 class="card-name"><?php echo e($ns->tenNongSan); ?></h4>
                    <small>Đơn vị tính: <b><?php echo e($ns->donViTinh); ?></b></small>
                    <p style="font-size: 0.9rem; margin-top: 5px; color:#666;"><?php echo e($ns->moTa); ?></p>
                 </div>
                 <div class="card-footer">
                    <div class="card-actions" style="width:100%; justify-content: flex-end;">
                         <button class="btn-edit" onclick="openEditNongSan(this)" 
                            data-id="<?php echo $ns->IDNongsan; ?>"
                            data-name="<?php echo e($ns->tenNongSan); ?>"
                            data-dvt="<?php echo e($ns->donViTinh); ?>"
                            data-desc="<?php echo e($ns->moTa); ?>">
                            <i class="fa-solid fa-pen"></i> Sửa
                         </button>
                         <button class="btn-delete" onclick="openDeleteNongSan('<?php echo $ns->IDNongsan; ?>', '<?php echo e($ns->tenNongSan); ?>')">
                            <i class="fa-solid fa-trash"></i> Xóa
                         </button>
                    </div>
                 </div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <div id="modal-ban" class="overlay-css">
        <div class="popup">
            <div class="popup-header"><h3>Xuất Bán Nông Sản</h3><span class="close" onclick="closeModal('modal-ban')">&times;</span></div>
            <div class="popup-content">
                <form method="POST">
                    <input type="hidden" name="action" value="ban_nongsan">
                    <input type="hidden" name="id_nongsan" id="ban-id">
                    <input type="hidden" name="loai" id="ban-loai">
                    
                    <div style="background:#f5f5f5; padding:10px; border-radius:5px; margin-bottom:10px;">
                        <strong id="ban-name" style="font-size:1.1rem; color:var(--main);"></strong> - <span id="ban-loai-display"></span><br>
                        <small>Tồn kho hiện tại: <b id="ban-toida"></b> <span id="ban-dvt"></span></small>
                    </div>

                    <div style="display:flex; gap:10px;">
                        <div style="flex:1;">
                            <label>Số lượng bán</label>
                            <input type="number" name="so_luong_ban" id="ban-qty" min="0" step="0.01" required oninput="calcTotal()">
                        </div>
                        <div style="flex:1;">
                            <label>Đơn giá (VNĐ)</label>
                            <input type="number" name="don_gia" id="ban-price" min="0" required placeholder="VD: 25000" oninput="calcTotal()">
                        </div>
                    </div>

                    <div style="display:flex; gap:10px; margin-top: 10px;">
                        <div style="flex:1;">
                            <label>Thành tiền (Dự kiến)</label>
                            <input type="text" id="ban-total-preview" disabled style="background:#eee; font-weight:bold; color:var(--main);">
                        </div>
                        <div style="flex:1;">
                            <label>Khách trả trước / Cọc (VNĐ)</label>
                            <input type="number" name="da_thanh_toan" id="ban-deposit" min="0" placeholder="0 = Bán nợ">
                        </div>
                    </div>
                    <label>Người mua / Đối tác</label>
                    <input type="text" name="nguoi_mua" required placeholder="VD: Công ty thực phẩm sạch...">

                    <label>Ghi chú</label>
                    <textarea name="ghi_chu" rows="2" placeholder="Ghi chú thêm..."></textarea>

                    <div class="form-actions-btn">
                        <button type="button" class="btn-cancel" onclick="closeModal('modal-ban')">Hủy</button>
                        <button type="submit" class="btn-submit">Xác nhận bán</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div id="modal-add-nongsan" class="overlay-css">
        <div class="popup">
            <div class="popup-header"><h3>Thêm Loại Nông Sản Mới</h3><span class="close" onclick="closeModal('modal-add-nongsan')">&times;</span></div>
            <div class="popup-content">
                <form method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="action" value="them_nongsan">
                    <label>Tên nông sản</label><input type="text" name="ten_nong_san" required placeholder="VD: Cà chua bi, Dưa lưới...">
                    <label>Đơn vị tính</label><input type="text" name="don_vi_tinh" required placeholder="Kg, Tấn, Trái...">
                    <label>Ảnh đại diện</label><input type="file" name="anh_dai_dien">
                    <label>Mô tả</label><textarea name="mo_ta" rows="2"></textarea>
                    <div class="form-actions-btn"><button type="submit" class="btn-submit">Thêm mới</button></div>
                </form>
            </div>
        </div>
    </div>

    <div id="modal-edit-nongsan" class="overlay-css">
        <div class="popup">
            <div class="popup-header"><h3>Sửa Thông Tin Nông Sản</h3><span class="close" onclick="closeModal('modal-edit-nongsan')">&times;</span></div>
            <div class="popup-content">
                <form method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="action" value="edit_nongsan">
                    <input type="hidden" name="id" id="edit-ns-id">
                    <label>Tên nông sản</label><input type="text" name="ten_nong_san" id="edit-ns-name" required>
                    <label>Đơn vị tính</label><input type="text" name="don_vi_tinh" id="edit-ns-dvt" required>
                    <label>Ảnh đại diện (Chọn nếu thay đổi)</label><input type="file" name="anh_dai_dien">
                    <label>Mô tả</label><textarea name="mo_ta" id="edit-ns-desc" rows="2"></textarea>
                    <div class="form-actions-btn"><button type="submit" class="btn-submit">Lưu thay đổi</button></div>
                </form>
            </div>
        </div>
    </div>

    <div id="modal-delete-nongsan" class="overlay-css">
        <div class="popup">
            <div class="popup-header"><h3 style="color:var(--error);">Xóa Nông Sản</h3><span class="close" onclick="closeModal('modal-delete-nongsan')">&times;</span></div>
            <div class="popup-content">
                <p>Bạn có chắc muốn xóa <b id="delete-ns-name"></b>? Các dữ liệu về vụ mùa cũ liên quan có thể bị ảnh hưởng.</p>
                <form method="POST">
                    <input type="hidden" name="action" value="delete_nongsan">
                    <input type="hidden" name="id" id="delete-ns-id">
                    <div class="form-actions-btn">
                        <button type="button" class="btn-cancel" onclick="closeModal('modal-delete-nongsan')">Hủy</button>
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

    function openSellModal(id, name, loai, dvt, maxQty) {
        document.getElementById('ban-id').value = id;
        document.getElementById('ban-loai').value = loai;
        document.getElementById('ban-name').innerText = name;
        document.getElementById('ban-loai-display').innerText = loai;
        document.getElementById('ban-toida').innerText = new Intl.NumberFormat('vi-VN').format(maxQty);
        document.getElementById('ban-dvt').innerText = dvt;
        document.getElementById('ban-qty').max = maxQty;
        openModal('modal-ban');
    }

    
    window.onclick = function(e) {
        if (e.target.classList.contains('overlay-css')) {
            e.target.classList.remove('show');
        }
    }

    function calcTotal() {
        const q = parseFloat(document.getElementById('ban-qty').value) || 0;
        const p = parseFloat(document.getElementById('ban-price').value) || 0;
        const total = q * p;
        document.getElementById('ban-total-preview').value = new Intl.NumberFormat('vi-VN').format(total) + ' đ';
        const depositInput = document.getElementById('ban-deposit');
        if (document.activeElement !== depositInput) depositInput.value = total;
    }

    function openEditNongSan(btn) {
        document.getElementById('edit-ns-id').value = btn.dataset.id;
        document.getElementById('edit-ns-name').value = btn.dataset.name;
        document.getElementById('edit-ns-dvt').value = btn.dataset.dvt;
        document.getElementById('edit-ns-desc').value = btn.dataset.desc;
        openModal('modal-edit-nongsan');
    }

    function openDeleteNongSan(id, name) {
        document.getElementById('delete-ns-id').value = id;
        document.getElementById('delete-ns-name').innerText = name;
        openModal('modal-delete-nongsan');
    }
</script>