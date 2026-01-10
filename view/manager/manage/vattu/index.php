<?php
require_once __DIR__ . '/../../../../app/daos/VatTuDao.php';
require_once __DIR__ . '/../../../../app/daos/Kho_VatTu_dao.php';
require_once __DIR__ . '/../../../../app/daos/MuaVu_dao.php';

$currentFarmID = $_SESSION["currentFarmID"] ?? null;
$tab = $_GET['tab'] ?? 'kho'; 
$search = $_GET['search'] ?? '';

// Dữ liệu dùng chung cho các tab (Danh sách vật tư gốc)
$allVatTu = VatTuDao::getAll($pdo, $search);

// Hàm helper lấy thông tin vật tư từ ID (để hiển thị tên, ảnh, đvt...)
if (!function_exists('getVatTuInfo')) {
    function getVatTuInfo($id, $all) {
        foreach ($all as $v) { if ($v->IDVattu == $id) return $v; }
        return null;
    }
}
?>

<div id="manage-area-page">
    <?php display_flash_message(); ?>
    
    <div class="tab">
        <button class="tablinks <?= $tab === 'kho' ? 'active' : '' ?>" onclick="location.href='?tab=kho'">
            <i class="fa-solid fa-warehouse"></i> Kho Vật Tư
        </button>
        <button class="tablinks <?= $tab === 'danhmuc' ? 'active' : '' ?>" onclick="location.href='?tab=danhmuc'">
            <i class="fa-solid fa-list"></i> Danh Mục Vật Tư
        </button>
        <button class="tablinks <?= $tab === 'lichsunhap' ? 'active' : '' ?>" onclick="location.href='?tab=lichsunhap'">
            <i class="fa-solid fa-file-import"></i> Lịch sử nhập
        </button>
        <button class="tablinks <?= $tab === 'lichsuxuat' ? 'active' : '' ?>" onclick="location.href='?tab=lichsuxuat'">
            <i class="fa-solid fa-file-export"></i> Lịch sử Xuất
        </button>
    </div>
    <hr>

    <div class="tab-content">
        <?php
        $tabFile = __DIR__ . '/tabs/' . $tab . '.php';
        if (file_exists($tabFile)) {
            require_once $tabFile;
        } else {
            echo "<p>Tab không tồn tại.</p>";
        }
        ?>
    </div>

    <div id="modal-global-confirm" class="overlay-css">
        <div class="popup" style="max-width: 450px;">
            <div class="popup-header">
                <h3 style="color: #dc3545;"><i class="fas fa-exclamation-triangle"></i> Xác nhận</h3>
                <span class="close" onclick="closeGlobalConfirm()">&times;</span>
            </div>
            <div class="popup-content">
                <p id="global-confirm-msg" style="white-space: pre-line; margin-bottom: 20px;"></p>
                <div class="form-actions-btn">
                    <button type="button" class="btn-cancel" onclick="closeGlobalConfirm()">Hủy</button>
                    <button type="button" class="btn-delete-confirm" onclick="submitGlobalForm()">Đồng ý</button>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="<?= BASE_PATH ?>/public/javascripts/manager_scripts.js"></script>