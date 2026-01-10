<?php
$userRole = NguoiDungDao::getRoleInFarm($pdo, $myUserId, $currentFarmID);

// 1. Lấy dữ liệu
$listNhanVien = NguoiDungDao::getNhanVienByNongTrai($pdo, $currentFarmID, $_GET['search'] ?? '');
$allMyFarms = NongTraiDao::getAllByUserId($pdo, $myUserId);

// 2. Chuẩn bị map dữ liệu
$employeeFarmMap = [];
$tasksData = [];
foreach ($listNhanVien as $nv) {
    $uid = $nv['IDNguoidung'];
    $tasksData[$uid] = PhanCongDao::getAllByUser($pdo, $uid);
    $employeeFarmMap[$uid] = NguoiDungDao::getFarmIDsByUserId($pdo, $uid);
}

// 3. Xử lý logic chuyển giao công việc (nếu có yêu cầu từ Controller)
if (isset($_SESSION['transfer_required_for'])) {
    $tid = $_SESSION['transfer_required_for'];
    echo "<script>window.onload = function() { openTransferModal('$tid'); };</script>";
    unset($_SESSION['transfer_required_for']); 
}
?>

<style>
    .view-mode-group { display: flex; gap: 5px; background: #fff; padding: 4px; border-radius: 6px; border: 1px solid #ddd; margin-right: 15px; }
    .btn-mode { background: transparent; border: none; padding: 6px 12px; cursor: pointer; border-radius: 4px; color: #666; font-size: 1rem; }
    .btn-mode.active { background: var(--main); color: #fff; }
</style>

<div class="area-list-container">
    <?php display_flash_message(); ?>
    
    <div class="toolbar" style="display:flex; justify-content:space-between; align-items:center;">
        <div style="display:flex; align-items:center;">
            <h3 style="margin-right:20px;"><i class="fa-solid fa-users"></i> Quản lý Nhân sự</h3>
            <div class="view-mode-group">
                <button type="button" class="btn-mode" id="btn-card" onclick="switchView('card')"><i class="fa-solid fa-border-all"></i></button>
                <button type="button" class="btn-mode active" id="btn-table" onclick="switchView('table')"><i class="fa-solid fa-list"></i></button>
            </div>
        </div>
        <div class="search-wrapper">
            <form method="GET"><input type="text" name="search" class="search-input" value="<?= htmlspecialchars($_GET['search']??'') ?>" placeholder="Tìm nhân viên..."></form>
        </div>
        <?php if($userRole == 'chủ'): ?>
            <button class="btn-add-new" onclick="openModal('modal-add-user')"><i class="fa-solid fa-user-plus"></i> Thêm</button>
        <?php endif; ?>
    </div>

    <div id="view-table" style="overflow-x:auto; background:#fff; border-radius:8px; box-shadow:0 2px 5px rgba(0,0,0,0.05);">
        <table style="width:100%; border-collapse:collapse;" class="farm-table">
            <thead>
                <tr style="background:#f8f9fa; border-bottom:2px solid #eee;">
                    <th style="padding:12px;">Họ và tên</th><th>Tài khoản</th><th>SĐT</th><th>Trạng thái</th><th>Thao tác</th><th>Phân công</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($listNhanVien as $nv): 
                     $role = $nv['VaitroNongTrai'] ?? 'nhân viên';
                     $uid = $nv['IDNguoidung'];
                     $farms = $employeeFarmMap[$uid] ?? [];
                ?>
                <tr style="border-bottom:1px solid #eee;">
                    <td style="padding:12px;">
                        <div style="display:flex; align-items:center; gap:10px;">
                            <div style="width:30px; height:30px; background:#e3f2fd; color:#2196F3; border-radius:50%; display:flex; align-items:center; justify-content:center;"><i class="fa-solid fa-user"></i></div>
                            <b><?= e($nv['hoten']) ?></b>
                        </div>
                    </td>
                    <td style="padding:12px;"><?= e($nv['Tendangnhap']) ?></td>
                    <td style="padding:12px;"><?= e($nv['sodienthoai']) ?></td>
                    <td style="padding:12px;"><span class="status-badge"><?= e($nv['trangthai']) ?></span></td>
                    <td style="padding:12px;">
                        <button class="button btn-edit" onclick='openEditUser(<?= json_encode($nv) ?>, <?= json_encode($farms) ?>)'><i class="fa-solid fa-pen"></i></button>
                        <button class="button btn-delete" onclick="openPassModal('<?= $uid ?>', '<?= e($nv['Tendangnhap']) ?>')"><i class="fa-solid fa-key"></i></button>
                        <button class="button btn-delete" style="background: #ff4757; color: white;" onclick="openDeleteModal('<?= $uid ?>', '<?= e($nv['hoten']) ?>')"><i class="fa-solid fa-trash"></i></button>
                    </td>
                    <td style="padding:12px; text-align:center;">
                        <button class="btn-edit button" style="background:#e3f2fd; color:#1976D2; border:none;" onclick="showTasks(<?= $uid ?>, '<?= e($nv['hoten']) ?>')"><i class="fa-solid fa-list-check"></i></button>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    
    <div class="cards" id="view-card" style="display: none;">
         <?php foreach ($listNhanVien as $nv): $uid = $nv['IDNguoidung']; $farms = $employeeFarmMap[$uid] ?? []; ?>
        <div class="card">
            <div class="card-icon-wrapper" style="background: #e3f2fd; color: #2196F3;"><i class="fa-solid fa-user"></i></div>
            <div class="card-info">
                <h4><?= e($nv['hoten']) ?></h4>
                <p>@<?= e($nv['Tendangnhap']) ?></p>
            </div>
            <div class="card-footer">
                <span class="status-badge"><?= e($nv['trangthai']) ?></span>
                <div class="card-actions">
                     <button class="button btn-edit" onclick='openEditUser(<?= json_encode($nv) ?>, <?= json_encode($farms) ?>)'><i class="fa-solid fa-pen"></i></button>
                     <button class="button btn-delete" onclick="openPassModal('<?= $uid ?>', '<?= e($nv['Tendangnhap']) ?>')"><i class="fa-solid fa-key"></i></button>
                     <button class="btn-edit button" onclick="showTasks(<?= $uid ?>, '<?= e($nv['hoten']) ?>')"><i class="fa-solid fa-list-check"></i></button>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<?php 
require_once __DIR__ . '/../modals/modal_crud.php';
require_once __DIR__ . '/../modals/modal_tasks.php'; 
?>

<script>
    const tasksData = <?= json_encode($tasksData) ?>;

    function openEditUser(user, farmIds) {
        document.getElementById('edit_user_id').value = user.IDNguoidung;
        document.getElementById('edit_hoten').value = user.hoten;
        document.getElementById('edit_sdt').value = user.sodienthoai;
        document.getElementById('edit_role').value = (user.VaitroNongTrai || 'kỹ thuật').toLowerCase(); 
        document.getElementById('edit_status').value = user.trangthai;
        
        document.querySelectorAll('.edit-farm-checkbox').forEach(cb => cb.checked = false);
        if (Array.isArray(farmIds)) {
            farmIds.forEach(fid => {
                const cb = document.getElementById('edit_farm_' + fid);
                if(cb) cb.checked = true;
            });
        }
        openModal('modal-edit-user');
    }

    function openDeleteModal(id, name) {
        document.getElementById('del_user_id').value = id;
        document.getElementById('del_user_name').innerText = name;
        openModal('modal-delete-user');
    }
    
    function openPassModal(id, username) {
        document.getElementById('pass_user_id').value = id;
        document.getElementById('pass_username').innerText = username;
        openModal('modal-pass');
    }
</script>