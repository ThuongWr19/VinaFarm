
<?php
require_once __DIR__ . "/../../../../models/muavu.php";
require_once __DIR__ . "/../../../../models/nongtrai.php";
require_once __DIR__ . "/../../../../models/khudat.php";
require_once __DIR__ . "/../../../../models/nongsan.php";
$currentFarmID = $_SESSION["currentFarmID"] ?? null;
$listKhuDat = [];
if ($currentFarmID) {
    $listKhuDat = KhuDat::getAllByNongTraiId($pdo, $currentFarmID);
}
$listNongSan = NongSan::getAll($pdo);

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["action"])) {
    if ($_POST["action"] == "delete") {
        $id = $_POST["id"];
        MuaVu::delete($pdo, $id);
    } elseif ($_POST["action"] == "add") {
        $tenMuaVu = $_POST["ten_mua_vu"];
        $ngayBatDau = $_POST["ngay_bat_dau"];
        $ngayDuKien = $_POST["ngay_du_kien"];
        $slDuKien = $_POST["san_luong_du_kien"];
        $idKhuDat = $_POST["id_khu_dat"];

        $idNongSan = $_POST["id_nong_san"];

        $trangThai = "Đang trồng";
        $slThucTe = 0;

        MuaVu::create(
            $pdo,
            $tenMuaVu,
            $ngayBatDau,
            $ngayDuKien,
            $trangThai,
            $slDuKien,
            $slThucTe,
            $idKhuDat,
            $idNongSan
        );
    } elseif ($_POST["action"] == "edit") {
        $id = $_POST["id"];
        $tenMuaVu = $_POST["ten_mua_vu"];
        $ngayBatDau = $_POST["ngay_bat_dau"];
        $ngayDuKien = $_POST["ngay_du_kien"];
        $trangThai = $_POST["trang_thai"];
        $slDuKien = $_POST["san_luong_du_kien"];
        $slThucTe = $_POST["san_luong_thuc_te"];
        $idKhuDat = $_POST["id_khu_dat"];

        MuaVu::update(
            $pdo,
            $id,
            $tenMuaVu,
            $ngayBatDau,
            $ngayDuKien,
            $trangThai,
            $slDuKien,
            $slThucTe
        );
    }
}

$user_id = get_current_user_id();
$myFarms = NongTrai::getAllByOwnerId($pdo, $user_id);
$allseasons = [];
$currentFarmName = "Nông trại";

if ($currentFarmID) {
    foreach ($myFarms as $farm) {
        if (($farm->maNongTrai ?? $farm->IDNongTrai) == $currentFarmID) {
            $currentFarmName = $farm->TenNongTrai;
            break;
        }
    }

    $seasonsInFarm = MuaVu::getAll($pdo);
    foreach ($seasonsInFarm as $season) {
        $season->TenKhuDatParent = $currentFarmName;
        $allSeasons[] = $season;
    }
}
?> 
<div id="manage-area-page">
    <div class="season-list-container"> 
        <?php if (!$currentFarmID): ?> 
            <div style="text-align: center; padding: 50px; color: #666;">
            <i class="fa-solid fa-store-slash" style="font-size: 3rem; margin-bottom: 20px; color: #ccc;"></i>
            <h3>Vui lòng chọn một Nông trại để quản lý mùa vụ</h3>
            <p>Bạn có thể chọn nông trại ở thanh menu hoặc trang danh sách nông trại.</p>
        </div> 
        <?php else: ?> 
            <div class="toolbar" style="display: flex; justify-content: space-between; align-items: center;">
                <h3 style="margin: 0; color: var(--main);">
                    <i class="fa-solid fa-wheat-awn"></i> 
                    <?php echo e($currentFarmName); ?>
                </h3>
                <button class="btn-add-new" onclick="openModal('modal-add')">
                    <i class="fa-solid fa-plus"></i> Thêm mùa vụ mới 
                </button>
            </div> 
            <?php if (empty($allSeasons)): ?> 
                <div style="text-align: center; width: 100%; padding: 20px;">
                    <p>Nông trại này chưa có mùa vụ nào.</p>
                </div> 
            <?php else: ?> 
                <div class="cards"> 
                    <?php foreach ($allSeasons as $season): ?> 
                        <div class="season-card">
                            <div class="season-icon-wrapper">
                                <i class="fa-solid fa-layer-group"></i>
                            </div>
                            <div class="season-info">
                                <h4 class="season-name"><?php echo e($season->tenmuavu); ?></h4>
                                <p class="season-detail">
                                    <span>
                                        <i class="fa-solid fa-calendar"></i> Ngày bắt đầu: 
                                        <b><?php echo e($season->ngaybatdau); ?></b>
                                    </span>
                                    <span>
                                        <i class="fa-solid fa-calendar-check"></i> Ngày dự kiến thu hoạch: 
                                        <b><?php echo e($season->ngaydukien_thuhoach); ?></b>
                                    </span>
                                    <span>
                                        <i class="fa-solid fa-wheat-awn"></i> Sản lượng dự kiến: 
                                        <b><?php echo e($season->sanluong_dukien); ?></b>
                                    </span>
                                    <span>
                                        <i class="fa-solid fa-plate-wheat"></i> Sản lượng thực tế: 
                                        <b><?php echo e($season->sanluong_thucte); ?></b>
                                    </span>
                                </p>
                            </div>
                            <div class="season-footer">
                                <div class="season-actions" style="width: 100%; justify-content: space-around;">
                                    <span class="status-badge <?php echo $season->trangthai == "Đang trồng" ? "inactive" : ($season->trangthai == "Đã thu hoạch" ? "active" : "decline"); ?>"> 
                                        <?php echo e($season->trangthai); ?> 
                                    </span>
                                    <button type="button" class="btn-edit" onclick="openEditModal(this)" 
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
                                    <button type="button" class="btn-delete" 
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
                        <?php if (isset($currentFarmName)): ?> 
                            <div style="margin-bottom: 15px; padding: 10px; background: #e8f5e9; border: 1px solid #c8e6c9; border-radius: 5px; color: #2e7d32;">
                                <i class="fa-solid fa-seedling"></i> Đang thêm vào: 
                                <b><?php echo e($currentFarmName); ?></b>
                            </div> 
                        <?php endif; ?> 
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
    </div>
</div>
<script>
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
</script>
