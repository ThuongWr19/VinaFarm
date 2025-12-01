<link rel="stylesheet" href="<?php echo BASE_PATH; ?>/public/styles/khudat.css">

<?php
require_once __DIR__ . "/../../../../models/khudat.php";
require_once __DIR__ . "/../../../../models/nongtrai.php";

$currentFarmID = $_SESSION["currentFarmID"] ?? null;

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["action"])) {
    if ($_POST["action"] == "delete") {
        $id = $_POST["id"];
        KhuDat::delete($pdo, $id);
    } elseif ($_POST["action"] == "add") {
        $tenKhuDat = $_POST["tenKhuDat"];
        $dienTich = $_POST["dienTich"];
        $loaiKhuDat = $_POST["loaiKhuDat"];
        $trangThai = 'Sẵn sàng';
        $viTri = $_POST["viTri"];
        $dacDiemDat = $_POST["dacDiemDat"];

        $idNongTrai = $currentFarmID ?? $_POST["id_nong_trai"];

        if ($idNongTrai) {
            KhuDat::create($pdo, 
                    $tenKhuDat, 
                    $dienTich, 
                    $loaiKhuDat, 
                    $trangThai, 
                    $viTri, 
                    $dacDiemDat, 
                    $idNongTrai
            );
        }
    } elseif ($_POST["action"] == "edit") {
        $id = $_POST["id"];
        $tenKhuDat = $_POST["tenKhuDat"];
        $dienTich = $_POST["dienTich"];
        $loaiKhuDat = $_POST["loaiKhuDat"];
        $trangThai = $_POST['trangThai'];
        $viTri = $_POST["viTri"];
        $dacDiemDat = $_POST["dacDiemDat"];

        KhuDat::update($pdo, $id, 
            $tenKhuDat, 
            $dienTich, 
          $loaiKhuDat,
            $trangThai, 
                $viTri, 
                $dacDiemDat
        );
    }
}

$user_id = get_current_user_id();
$currentFarmName = $currentFarmID != null ? NongTrai::getById($pdo, $currentFarmID)->TenNongTrai : '';
$dsKhuDat = KhuDat::getAllByNongTraiId($pdo, $currentFarmID);

?> 

<div id="manage-area-page">
    <div class="area-list-container"> 
        <?php if (!$currentFarmID): ?> 
        <div style="text-align: center; padding: 50px; color: #666;">
            <i class="fa-solid fa-store-slash" style="font-size: 3rem; margin-bottom: 20px; color: #ccc;"></i>
            <h3>Vui lòng chọn một Nông trại để quản lý Khu đất</h3>
            <p>Bạn có thể chọn nông trại ở thanh menu hoặc trang danh sách nông trại.</p>
        </div> 
        <?php else: ?> 
            <div class="toolbar" style="display: flex; justify-content: space-between; align-items: center;">
            <h3 style="margin: 0; color: var(--main);">
                <i class="fa-solid fa-wheat-awn"></i>    
                <?php echo e($currentFarmName); ?>
            </h3>
            <button class="btn-add-new" onclick="openModal('modal-add')">
                <i class="fa-solid fa-plus"></i> Thêm khu đất mới 
            </button>
        </div> 
        
        <?php if (empty($dsKhuDat)): ?> 
            <div style="text-align: center; width: 100%; padding: 20px;">
                <p>Nông trại này chưa có khu đất nào.</p>
            </div> 
        
        <?php else: ?> 
            <div class="cards"> 
                <?php foreach ( $dsKhuDat as $khuDat ): ?> 
                <div class="area-card">
                    <div class="area-icon-wrapper">
                        <i class="fa-solid fa-layer-group"></i>
                    </div>
                    <div class="area-info">
                        <h4 class="area-name"><?php echo e($khuDat->tenkhudat); ?></h4>
                        <p class="area-detail">
                            <span>
                                <i class="fa-solid fa-ruler-combined"></i> Diện tích: 
                                <b>
                                    <?php echo e($khuDat->dientich); ?>
                                </b>
                            </span>
                            <span>
                                <i class="fa-solid fa-ruler-combined"></i> Loại khu đất: 
                                <b>
                                    <?php echo e($khuDat->loaiKhuDat); ?>
                                </b>
                            </span>
                            <span>
                                <i class="fa-solid fa-ruler-combined"></i> Vị trí:
                                <b>
                                    <?php echo e($khuDat->viTri); ?>
                                </b>
                            </span>
                            <span>
                                <i class="fa-solid fa-ruler-combined"></i> Đặc điểm đất:
                                <b>
                                    <?php echo e($khuDat->dacDiemDat); ?>
                                </b>
                            </span>
                        </p>
                    </div>
                    <div class="area-footer">
                        <div class="area-actions" style="width: 100%; justify-content: space-between;">
                            <span class="status-badge <?php echo $khuDat->trangThai == "Đang xử lý đất" || $khuDat->trangThai == "Đang canh tác"  ? "inactive" : ($khuDat->trangThai == "Sẵn sàng" ? "active" : "decline"); ?>"> 
                                        <?php echo e($khuDat->trangThai); ?> 
                            </span>
                            <div style="align-content: center;">
                                <button type="button" class="btn-edit" 
                                    onclick="openEditModal(this)" 
                                    data-id="<?php echo $khuDat->IDKhudat; ?>" 
                                    data-name="<?php echo e($khuDat->tenkhudat); ?>" 
                                    data-dientich="<?php echo e($khuDat->dientich); ?>" 
                                    data-loaikhudat="<?php echo e($khuDat->loaiKhuDat); ?>" 
                                    data-trangthai="<?php echo e($khuDat->trangThai); ?>" 
                                    data-vitri="<?php echo e($khuDat->viTri); ?>" 
                                    data-dacdiemdat="<?php echo e($khuDat->dacDiemDat); ?>" 
                                    data-farmid="<?php echo $khuDat->IDNongtrai; ?>"
                            >
                                <i class="fa-solid fa-pen-to-square"></i> Sửa 
                            </button>
                            <button type="button" class="btn-delete" 
                                    onclick="openDeleteModal(this)" 
                                    data-id="<?php echo $khuDat->IDKhudat; ?>" 
                                    data-name="<?php echo e($khuDat->tenkhudat); ?>"
                            >
                                <i class="fa-solid fa-trash"></i> Xóa 
                            </button>
                            </div>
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
                            <option value="Đang canh tác">Sẵn sàng</option>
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
function openModal(id) {
    document.getElementById(id).classList.add('show');
}

function closeModal(id) {
    document.getElementById(id).classList.remove('show');
}
window.onclick = function(e) {
    if (e.target.classList.contains('overlay-css')) 
        e.target.classList.remove('show');
}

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

