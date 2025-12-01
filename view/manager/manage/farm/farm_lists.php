<?php

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["action"])) {
    if ($_POST["action"] == "delete") {
        $id = $_POST["id"];
        NongTrai::delete($pdo, $id);
        set_flash_message("success", "Đã xóa thành công!");
    } elseif ($_POST["action"] == "add") {
        $owner_id = $_POST["owner_id"];
        $tenNongTrai = $_POST["ten_nong_trai"];
        $diaChi = $_POST["dia_chi"];
        $moTa = $_POST["mo_ta"];

        $anhDaiDien = handleUploadImage("anh_dai_dien");
        if (!$anhDaiDien) {
            $anhDaiDien = "";
        }

        $newFarmId = NongTrai::create(
            $pdo,
            $tenNongTrai,
            $diaChi,
            $moTa,
            $anhDaiDien,
            "Hoạt động"
        );

        if ($newFarmId) {
            $sqlLink = "INSERT INTO NGUOIDUNG_NONGTRAI (IDNguoidung, IDNongtrai, Vaitro) VALUES (?, ?, 'chủ')";
            $stmtLink = $pdo->prepare($sqlLink);
            $stmtLink->execute([$owner_id, $newFarmId]);
        }
        set_flash_message("success", "Đã thêm thành công!");
    } elseif ($_POST["action"] == "edit") {
        $id = $_POST["id"];
        $tenNongTrai = $_POST["ten_nong_trai"];
        $diaChi = $_POST["dia_chi"];
        $moTa = $_POST["mo_ta"];
        $trangThai = $_POST["trang_thai"];

        $currentFarm = NongTrai::getById($pdo, $id);
        $anhDaiDien = $currentFarm->anhDaiDien_URL;

        $newImage = handleUploadImage("anh_dai_dien");
        if ($newImage)
            $anhDaiDien = $newImage;

        NongTrai::update(
            $pdo,
            $id,
            $tenNongTrai,
            $diaChi,
            $moTa,
            $anhDaiDien,
            $trangThai
        );
        set_flash_message("success", "Đã sửa thành công!");
    }
}

$user_id = get_current_user_id();
$farms = NongTrai::getAllByOwnerId($pdo, $user_id);

?> 

<div class="farm-list-container"> 
    <?php display_flash_message(); ?> 
    <div class="toolbar">
        <button class="btn-add-new" onclick="openModal('modal-add')">
            <i class="fa-solid fa-plus"></i> Thêm trang trại mới 
        </button>
    </div> 
    
    <?php if (empty($farms)): ?> 
        <div style="text-align: center; width: 100%; padding: 20px;">
            <p>Không có nông trại nào được sở hữu.</p>
        </div> 
    <?php else: ?> 
        <div class="cards" > 
            <?php foreach ($farms as $farm):
                $imgUrl = !empty($farm->anhDaiDien_URL) ? BASE_PATH . $farm->anhDaiDien_URL : "https://placehold.co/600x400?text=No+Image";
                $farmID = isset($farm->maNongTrai) ? $farm->maNongTrai : (isset($farm->IDNongTrai) ? $farm->IDNongTrai : $farm->IDNongTrai);
            ?> 
            <div class="farm-card">
                <div class="farm-img">
                    <img src="<?php echo $imgUrl; ?>" alt="<?php echo e($farm->TenNongTrai); ?>">
                </div>
                <div class="farm-info">
                    <h4 class="farm-name"><?php echo e($farm->TenNongTrai); ?></h4>
                    <p class="farm-address">
                        <i class="fa-solid fa-location-dot"></i> 
                        <?php echo e($farm->DiaChi); ?>
                    </p>
                    <p class="farm-desc"><?php echo e($farm->moTa); ?></p>
                </div>
                <div class="farm-footer">
                    <span class="status-badge <?php echo $farm->trangThai == "Hoạt động" ? "active" : ($farm->trangThai == "Ngưng hoạt động" ? "inactive" : "maintenance"); ?>"> 
                        <?php echo e($farm->trangThai); ?> 
                    </span>
                    <div class="farm-actions">
                        <button type="button" class="btn-edit" 
                                onclick="openEditModal(this)" 
                                data-id="<?php echo $farmID; ?>" 
                                data-name="<?php echo e($farm->TenNongTrai); ?>" 
                                data-address="<?php echo e($farm->DiaChi); ?>" 
                                data-desc="<?php echo e($farm->moTa); ?>" 
                                data-img="<?php echo $imgUrl; ?>" 
                                data-status="<?php echo e($farm->trangThai); ?>">
                            <i class="fa-solid fa-pen-to-square"></i> Sửa 
                        </button>
                        <button type="button" class="btn-delete" 
                                onclick="openDeleteModal(this)" 
                                data-id="<?php echo $farmID; ?>" 
                                data-name="<?php echo e($farm->TenNongTrai); ?>"
                        >
                            <i class="fa-solid fa-trash"></i> Xóa </button>
                    </div>
                </div>
            </div> 
            <?php endforeach; ?> 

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
function openModal(modalId) {
    document.getElementById(modalId).classList.add('show');
}

function closeModal(modalId) {
    document.getElementById(modalId).classList.remove('show');
}
window.onclick = function(event) {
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
</script>
