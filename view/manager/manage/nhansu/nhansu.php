<?php
// ... (Các require giữ nguyên)
require_once __DIR__ . '/../../../../app/daos/NguoiDung_dao.php';
require_once __DIR__ . '/../../../../app/daos/KhuDat_dao.php'; 
require_once __DIR__ . '/../../../../app/daos/MuaVu_dao.php';
require_once __DIR__ . '/../../../../app/daos/PhanCong_dao.php';

$currentFarmID = $_SESSION['currentFarmID'] ?? null;
$listNhanVien = NguoiDungDao::getNhanVienByNongTrai($pdo, $currentFarmID);
$listKhuDat = KhuDatDao::getAllByNongTraiId($pdo, $currentFarmID); 
$listMuaVu = MuaVuDao::getAllByNongTraiId($pdo, $currentFarmID);

$tasksData = [];
foreach ($listNhanVien as $nv) {
    $uid = $nv['IDNguoidung'];
    $tasksData[$uid] = PhanCongDao::getAllByUser($pdo, $uid);
}
?>

<style>
    .view-mode-group { display: flex; gap: 5px; background: #fff; padding: 4px; border-radius: 6px; border: 1px solid #ddd; margin-right: 15px; }
    .btn-mode { background: transparent; border: none; padding: 6px 12px; cursor: pointer; border-radius: 4px; color: #666; font-size: 1rem; transition: all 0.2s; }
    .btn-mode:hover { background: #f0f0f0; color: var(--main); }
    .btn-mode.active { background: var(--main); color: #fff; }
</style>

<div id="manage-area-page">
    <?php display_flash_message(); ?>
    
    <div class="toolbar" style="display:flex; justify-content:space-between; align-items:center;">
        <div style="display: flex; align-items: center;">
             <h3 style="margin-right: 20px;"><i class="fa-solid fa-users"></i> Quản lý Nhân sự</h3>
             <div class="view-mode-group">
                <button type="button" class="btn-mode" id="btn-card" onclick="switchView('card')" title="Xem lưới"><i class="fa-solid fa-border-all"></i></button>
                <button type="button" class="btn-mode active" id="btn-table" onclick="switchView('table')" title="Xem danh sách"><i class="fa-solid fa-list"></i></button>
            </div>
        </div>
       
        <button class="btn-add-new" onclick="openModal('modal-add-user')">
            <i class="fa-solid fa-user-plus"></i> Thêm nhân viên
        </button>
    </div>

    <?php if (empty($listNhanVien)): ?>
        <div style="text-align:center; padding:30px; background:#fff; border-radius:8px;">
            <p>Chưa có nhân viên nào.</p>
        </div>
    <?php else: ?>
        
        <div class="cards" id="view-card" style="display: none;">
            <?php foreach ($listNhanVien as $nv): 
                 $role = $nv['VaitroNongTrai'] ?? 'nhân viên';
            ?>
            <div class="card">
                <div class="card-icon-wrapper" style="background: #e3f2fd; color: #2196F3;">
                    <i class="fa-solid fa-user"></i>
                </div>
                <div class="card-info">
                    <h4 class="card-name"><?= htmlspecialchars($nv['hoten']) ?></h4>
                    <p style="font-size:0.9rem; color:#666;">@<?= htmlspecialchars($nv['Tendangnhap']) ?></p>
                    <p class="card-detail">
                         <span><i class="fa-solid fa-phone"></i> <?= $nv['sodienthoai'] ?></span>
                         <span><i class="fa-solid fa-id-badge"></i> <?= ucfirst($role) ?></span>
                    </p>
                </div>
                <div class="card-footer">
                    <span class="status-badge badge <?= $nv['trangthai'] == 'Hoạt động' ? 'badge-green' : 'badge-red' ?>">
                        <?= $nv['trangthai'] ?>
                    </span>
                    <div class="card-actions">
                         <button type="button" class="button btn-edit" title="Sửa thông tin" 
                                onclick="openEditUser('<?= $nv['IDNguoidung'] ?>', '<?= htmlspecialchars($nv['hoten']) ?>', '<?= $nv['sodienthoai'] ?>', '<?= $role ?>', '<?= $nv['trangthai'] ?>')">
                                <i class="fa-solid fa-pen"></i>
                        </button>
                        <button type="button" class="button btn-delete" title="Đổi mật khẩu" 
                                onclick="openPassModal('<?= $nv['IDNguoidung'] ?>', '<?= htmlspecialchars($nv['Tendangnhap']) ?>')">
                                <i class="fa-solid fa-key"></i>
                        </button>
                        <?php if($role !== 'chủ'): ?>
                        <button class="btn-edit button" style="background:#e3f2fd; color:#1976D2; border:none;" onclick="showTasks(<?= $nv['IDNguoidung'] ?>, '<?= htmlspecialchars($nv['hoten']) ?>')">
                                <i class="fa-solid fa-list-check"></i>
                        </button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <div id="view-table" style="overflow-x:auto; background:#fff; border-radius:8px; box-shadow:0 2px 5px rgba(0,0,0,0.05);">
            <table style="width:100%; border-collapse:collapse;">
                <thead>
                    <tr style="background:#f8f9fa; border-bottom:2px solid #eee;">
                        <th style="padding:12px;">Họ và tên</th>
                        <th style="padding:12px;">Tên tài khoản</th>
                        <th style="padding:12px;">SĐT</th>
                        <th style="padding:12px; width: 150px;">Trạng thái</th>
                        <th style="padding:12px; width: 150px;">Vai trò</th>
                        <th style="padding:12px; text-align:center;">Thao tác</th>
                        <th style="padding:12px; text-align:center;">Phân công</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($listNhanVien as $nv): 
                         $role = $nv['VaitroNongTrai'] ?? 'nhân viên';
                    ?>
                    <tr style="border-bottom:1px solid #eee;">
                        <td style="padding:12px;">
                            <div style="display:flex; align-items:center; gap:10px;">
                                <div style="width:30px; height:30px; background:#e3f2fd; color:#2196F3; border-radius:50%; display:flex; align-items:center; justify-content:center; font-size: 0.8rem;">
                                    <i class="fa-solid fa-user"></i>
                                </div>
                                <b><?= htmlspecialchars($nv['hoten']) ?></b>
                            </div>
                        </td>
                        <td style="padding:12px; text-align:center;"><?= htmlspecialchars($nv['Tendangnhap']) ?></td>
                        <td style="padding:12px;"><?= $nv['sodienthoai'] ?></td>
                        <td style="padding:12px;">
                            <small class="status-badge badge <?= $nv['trangthai'] == 'Hoạt động' ? 'badge-green' : 'badge-red' ?>">
                                <?= $nv['trangthai'] ?>
                            </small>
                        </td>
                        <td style="padding:12px;">
                            <span style="background:#f1f1f1; padding:4px 8px; border-radius:4px; font-size:0.85rem; border:1px solid #ddd;">
                                <?= ucfirst($role) ?>
                            </span>
                        </td>
                        <td style="padding:12px; text-align:center;">
                            <button type="button" class="button btn-edit" title="Sửa thông tin" 
                                onclick="openEditUser('<?= $nv['IDNguoidung'] ?>', '<?= htmlspecialchars($nv['hoten']) ?>', '<?= $nv['sodienthoai'] ?>', '<?= $role ?>', '<?= $nv['trangthai'] ?>')">
                                <i class="fa-solid fa-pen"></i>
                            </button>
                            <button type="button" class="button btn-delete" title="Đổi mật khẩu" 
                                onclick="openPassModal('<?= $nv['IDNguoidung'] ?>', '<?= htmlspecialchars($nv['Tendangnhap']) ?>')">
                                <i class="fa-solid fa-key"></i>
                            </button>
                        </td>
                        <td style="padding:12px; text-align:center;">
                        <?php if($role !== 'chủ'): ?>
                            <button class="btn-edit button" style="background:#e3f2fd; color:#1976D2; border:none;" onclick="showTasks(<?= $nv['IDNguoidung'] ?>, '<?= htmlspecialchars($nv['hoten']) ?>')">
                                <i class="fa-solid fa-list-check"></i> Chi tiết
                            </button>
                        <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>

    <div id="modal-add-user" class="overlay-css">
        <div class="popup">
            <div class="popup-header"><h3>Thêm nhân viên mới</h3><span class="close" onclick="closeModal('modal-add-user')">&times;</span></div>
            <div class="popup-content">
                <form action="" method="POST">
                    <input type="hidden" name="action" value="add_user">
                    
                    <label>Tên đăng nhập <span style="color:red">*</span></label>
                    <input type="text" name="username" required placeholder="VD: nhanvien_a">

                    <label>Mật khẩu <span style="color:red">*</span></label>
                    <input type="password" name="password" required placeholder="Nhập mật khẩu...">

                    <label>Họ và tên</label>
                    <input type="text" name="hoten" required placeholder="VD: Nguyễn Văn A">

                    <label>Số điện thoại</label>
                    <input type="text" name="sodienthoai" placeholder="09xxxx...">

                    <label>Vai trò trong nông trại</label>
                    <select name="role_nongtrai" required>
                        <option value="nhân viên">Nhân viên (Lao động)</option>
                        <option value="kỹ thuật">Kỹ thuật viên</option>
                        <option value="kho">Thủ kho</option>
                    </select>

                    <div class="form-actions-btn">
                        <button type="button" class="btn-cancel" onclick="closeModal('modal-add-user')">Hủy</button>
                        <button type="submit" class="btn-submit">Tạo tài khoản</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div id="modal-edit-user" class="overlay-css">
        <div class="popup">
            <div class="popup-header"><h3>Sửa thông tin</h3><span class="close" onclick="closeModal('modal-edit-user')">&times;</span></div>
            <div class="popup-content">
                <form action="" method="POST">
                    <input type="hidden" name="action" value="edit_user">
                    <input type="hidden" name="user_id" id="edit_user_id">

                    <label>Họ và tên</label>
                    <input type="text" name="hoten" id="edit_hoten" required>

                    <label>Số điện thoại</label>
                    <input type="text" name="sodienthoai" id="edit_sdt">

                    <div style="display:flex; gap:10px;">
                        <div style="flex:1;">
                            <label>Vai trò</label>
                            <select name="role_nongtrai" id="edit_role">
                                <option value="nhân viên">Nhân viên</option>
                                <option value="kỹ thuật">Kỹ thuật</option>
                                <option value="kho">Kho</option>
                            </select>
                        </div>
                        <div style="flex:1;">
                            <label>Trạng thái</label>
                            <select name="trangthai" id="edit_status">
                                <option value="Hoạt động">Hoạt động</option>
                                <option value="Bị khóa">Khóa tài khoản</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-actions-btn">
                        <button type="button" class="btn-cancel" onclick="closeModal('modal-edit-user')">Hủy</button>
                        <button type="submit" class="btn-submit">Cập nhật</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div id="modal-pass" class="overlay-css">
        <div class="popup">
            <div class="popup-header"><h3>Đổi mật khẩu</h3><span class="close" onclick="closeModal('modal-pass')">&times;</span></div>
            <div class="popup-content">
                <p>Đổi mật khẩu cho: <b id="pass_username"></b></p>
                <form action="" method="POST">
                    <input type="hidden" name="action" value="change_pass">
                    <input type="hidden" name="user_id" id="pass_user_id">

                    <label>Mật khẩu mới</label>
                    <input type="password" name="new_password" required placeholder="Nhập mật khẩu mới...">

                    <div class="form-actions-btn">
                        <button type="button" class="btn-cancel" onclick="closeModal('modal-pass')">Hủy</button>
                        <button type="submit" class="btn-submit">Xác nhận đổi</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div id="modal-tasks" class="overlay-css">
        <div class="popup" style="max-width: 800px; width:95%;">
            <div class="popup-header">
                <h3>Phân công: <span id="task_user_name" style="color:var(--main);"></span></h3>
                <span class="close" onclick="closeModal('modal-tasks')">&times;</span>
            </div>
            <div class="popup-content">
                <h4 style="margin-bottom:10px; color:#555;">Công việc hiện tại</h4>
                <div style="max-height: 250px; overflow-y: auto; border: 1px solid #eee; border-radius: 4px; margin-bottom: 20px;">
                    <table style="width: 100%; border-collapse: collapse; font-size: 0.9rem;">
                        <thead style="background: #f9f9f9; position: sticky; top: 0;">
                            <tr>
                                <th style="padding: 10px; text-align: left; border-bottom: 1px solid #ddd;">Loại</th>
                                <th style="padding: 10px; text-align: left; border-bottom: 1px solid #ddd;">Đối tượng</th>
                                <th style="padding: 10px; text-align: left; border-bottom: 1px solid #ddd;">Nhiệm vụ</th>
                                <th style="padding: 10px; text-align: left; border-bottom: 1px solid #ddd;">Ngày giao</th>
                                <th style="padding: 10px; text-align: center; border-bottom: 1px solid #ddd;">Xóa</th>
                            </tr>
                        </thead>
                        <tbody id="task_table_body"></tbody>
                    </table>
                </div>

                <div style="background:#f5f7fa; padding:15px; border-radius:8px; border:1px dashed #ccc;">
                    <h4 style="margin-top:0; color:var(--main);"><i class="fa-solid fa-plus-circle"></i> Giao việc mới</h4>
                    <form action="" method="POST">
                        <input type="hidden" name="action" value="add_task">
                        <input type="hidden" name="nhan_vien_id" id="nhan_vien_id_assign">
                        <input type="hidden" name="doi_tuong_id" id="doi_tuong_id_input">

                        <div style="display:flex; gap:15px; flex-wrap:wrap;">
                            <div style="flex:1;">
                                <label>Loại công việc</label>
                                <select name="loai_phan_cong" id="taskTypeSelect" onchange="toggleTaskInputs()" required style="width:100%; padding:8px;">
                                    <option value="">-- Chọn loại --</option>
                                    <option value="khudat">Khu đất / Chuồng trại</option>
                                    <option value="muavu">Mùa vụ / Cây trồng</option>
                                </select>
                            </div>
                            <div style="flex:1;">
                                <label>Ngày thực hiện</label>
                                <input type="date" name="ngay_phan_cong" value="<?= date('Y-m-d') ?>" required style="width:100%; padding:8px;">
                            </div>
                        </div>

                        <div id="groupKhuDat" style="display:none; margin-top:10px;">
                            <label>Chọn Khu đất</label>
                            <select id="selectKhuDat" onchange="updateDoiTuongId(this)" style="width:100%; padding:8px;">
                                <option value="">-- Chọn khu đất --</option>
                                <?php foreach($listKhuDat as $kd): ?>
                                    <option value="<?= $kd->IDKhudat ?>"><?= $kd->tenkhudat ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div id="groupMuaVu" style="display:none; margin-top:10px;">
                            <label>Chọn Mùa vụ</label>
                            <select id="selectMuaVu" onchange="updateDoiTuongId(this)" style="width:100%; padding:8px;">
                                <option value="">-- Chọn mùa vụ --</option>
                                <?php foreach($listMuaVu as $mv): ?>
                                    <option value="<?= $mv->IDMuavu ?>"><?= $mv->tenmuavu ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div style="margin-top:10px;">
                            <label>Nội dung</label>
                            <textarea name="nhiem_vu" rows="2" required style="width:100%; padding:8px;"></textarea>
                        </div>

                        <button type="submit" class="btn-submit" style="width:100%; margin-top:15px; padding:10px;">Lưu phân công</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <form id="deleteTaskForm" action="" method="POST" style="display:none;">
        <input type="hidden" name="action" value="delete_task">
        <input type="hidden" name="task_id" id="del_task_id">
    </form>
</div>

<script>
    const tasksData = <?= json_encode($tasksData) ?>;

    // Toggle View Script
    function switchView(mode) {
        const cardView = document.getElementById('view-card');
        const tableView = document.getElementById('view-table');
        const btnCard = document.getElementById('btn-card');
        const btnTable = document.getElementById('btn-table');

        if (mode === 'card') {
            cardView.style.display = '';
            tableView.style.display = 'none';
            btnCard.classList.add('active');
            btnTable.classList.remove('active');
        } else {
            cardView.style.display = 'none';
            tableView.style.display = 'block';
            btnCard.classList.remove('active');
            btnTable.classList.add('active');
        }
    }

    function openModal(id) { document.getElementById(id).classList.add('show'); }
    function closeModal(id) { document.getElementById(id).classList.remove('show'); }
    
    // JS Mở modal Sửa
    function openEditUser(id, name, phone, role, status) {
        document.getElementById('edit_user_id').value = id;
        document.getElementById('edit_hoten').value = name;
        document.getElementById('edit_sdt').value = phone;
        document.getElementById('edit_role').value = role.toLowerCase(); 
        document.getElementById('edit_status').value = status;
        openModal('modal-edit-user');
    }

    // JS Mở modal Đổi pass
    function openPassModal(id, username) {
        document.getElementById('pass_user_id').value = id;
        document.getElementById('pass_username').innerText = username;
        openModal('modal-pass');
    }

    // JS Hiển thị Task (Giữ nguyên logic cũ)
    function showTasks(userId, userName) {
        document.getElementById('task_user_name').innerText = userName;
        document.getElementById('nhan_vien_id_assign').value = userId;
        const tbody = document.getElementById('task_table_body');
        tbody.innerHTML = '';
        const tasks = tasksData[userId] || [];
        
        if (tasks.length === 0) {
            tbody.innerHTML = '<tr><td colspan="5" style="text-align:center; padding:15px; color:#999;">Chưa có nhiệm vụ nào.</td></tr>';
        } else {
            tasks.forEach(t => {
                let badge = t.IDKhudat ? '<span class="status-badge maintenance">Đất</span>' : (t.IDMuavu ? '<span class="status-badge active">Vụ</span>' : 'Khác');
                let target = t.tenkhudat || t.tenmuavu || '---';
                let tr = document.createElement('tr');
                tr.innerHTML = `<td style="padding:10px;">${badge}</td>
                                <td style="padding:10px;"><b>${target}</b></td>
                                <td style="padding:10px;">${t.NhiemVu}</td>
                                <td style="padding:10px;">${t.NgayPhanCong}</td>
                                <td style="padding:10px; text-align:center;">
                                    <button type="button" onclick="deleteTask(${t.IDPhanCong})" style="color:red; border:none; cursor:pointer;"><i class="fa-solid fa-trash-can"></i></button>
                                </td>`;
                tbody.appendChild(tr);
            });
        }
        openModal('modal-tasks');
    }

    function deleteTask(id) {
        if(confirm('Xóa nhiệm vụ này?')) {
            document.getElementById('del_task_id').value = id;
            document.getElementById('deleteTaskForm').submit();
        }
    }

    function toggleTaskInputs() {
        const type = document.getElementById('taskTypeSelect').value;
        document.getElementById('groupKhuDat').style.display = (type === 'khudat') ? 'block' : 'none';
        document.getElementById('groupMuaVu').style.display = (type === 'muavu') ? 'block' : 'none';
        document.getElementById('selectKhuDat').value = '';
        document.getElementById('selectMuaVu').value = '';
        document.getElementById('doi_tuong_id_input').value = '';
    }

    function updateDoiTuongId(select) {
        document.getElementById('doi_tuong_id_input').value = select.value;
    }
    
    window.onclick = function(e) { if (e.target.classList.contains('overlay-css')) e.target.classList.remove('show'); }
</script>