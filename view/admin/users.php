<?php
require_once __DIR__ . '/../../app/daos/NguoiDung_dao.php';

// 1. Kiểm tra quyền Admin
$currentUserId = get_current_user_id();
$currentUser = $currentUserId ? NguoiDungDao::getById($pdo, $currentUserId) : null;

if (!$currentUser || $currentUser->VaiTro !== 'admin') {
    echo "<div style='padding:20px; text-align:center;'>Bạn không có quyền truy cập trang này. <a href='".BASE_PATH."/home'>Về trang chủ</a></div>";
    exit;
}

// 2. Xử lý logic Submit Form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    // -- THÊM TÀI KHOẢN --
    if ($action === 'add_user') {
        $username = trim($_POST['username']);
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT); 
        $hoten = trim($_POST['hoten']);
        $sdt = trim($_POST['sodienthoai']);
        $email = trim($_POST['email']);
        $role = $_POST['vaitro'];

        if (NguoiDungDao::getByUsername($pdo, $username)) {
            $_SESSION['error'] = "Tên đăng nhập '$username' đã tồn tại!";
        } else {
            $newId = NguoiDungDao::create($pdo, $username, $password, $hoten, $sdt, $email, $role);
            if ($newId) {
                // Cập nhật role nếu hàm create mặc định là user
                $stmt = $pdo->prepare("UPDATE nguoidung SET Vaitro = ? WHERE IDNguoidung = ?");
                $stmt->execute([$role, $newId]);
                set_flash_message("success", "Đã thêm tài khoản mới!");
            } else {
                set_flash_message("error", "Lỗi hệ thống, không thể tạo tài khoản.");
            }
        }
    } 
    // -- SỬA TÀI KHOẢN --
    elseif ($action === 'edit_user') {
        $uid = $_POST['user_id'];
        $hoten = $_POST['hoten'];
        $sdt = $_POST['sodienthoai'];
        $email = $_POST['email'];
        $trangthai = $_POST['trangthai'];
        $role = $_POST['vaitro'];

        NguoiDungDao::updateNV($pdo, $uid, $hoten, $sdt, $email, $trangthai);
        
        $stmt = $pdo->prepare("UPDATE nguoidung SET Vaitro = ? WHERE IDNguoidung = ?");
        $stmt->execute([$role, $uid]);

        set_flash_message("success", "Cập nhật thông tin thành công!");
    }
    // -- KHÓA TÀI KHOẢN --
    elseif ($action === 'lock_user') {
        $uid = $_POST['user_id'];
        if ($uid == $currentUserId) {
            set_flash_message("error", "Không thể khóa tài khoản đang đăng nhập!");
        } else {
            NguoiDungDao::lockUser($pdo, $uid);
            set_flash_message("success", "Đã khóa tài khoản thành công!");
        }
    }
    // -- MỞ KHÓA TÀI KHOẢN --
    elseif ($action === 'unlock_user') {
        $uid = $_POST['user_id'];
        NguoiDungDao::unlockUser($pdo, $uid);
        set_flash_message("success", "Đã mở khóa tài khoản thành công!");
    }
    // -- XÓA VĨNH VIỄN TÀI KHOẢN --
    elseif ($action === 'delete_user') {
        $uid = $_POST['user_id'];
        if ($uid == $currentUserId) {
            set_flash_message("error", "Không thể xóa tài khoản đang đăng nhập!");
        } else {
            try {
                NguoiDungDao::delete($pdo, $uid);
        set_flash_message("success", "Đã XÓA VĨNH VIỄN tài khoản khỏi hệ thống!");
            } catch (Exception $e) {
                set_flash_message("error", $e->getMessage());
            }
        }
    }
    // -- ĐỔI MẬT KHẨU --
    elseif ($action === 'change_pass') {
        $uid = $_POST['user_id'];
        $newPass = password_hash($_POST['new_password'], PASSWORD_DEFAULT);
        NguoiDungDao::changePassword($pdo, $uid, $newPass);
        set_flash_message("success", "Đổi mật khẩu thành công!");
    }

    header("Location: " . $_SERVER['REQUEST_URI']);
    exit;
}

$search = $_GET['search'] ?? '';
$listUsers = NguoiDungDao::getAll($pdo, $search);
?>

<div id="admin-users-page" style="padding: 20px; max-width: 1200px; margin: 0 auto;">
    
    <?php display_flash_message(); ?>

    <div style="display:flex; justify-content:flex-end; gap:10px; margin-bottom:15px;">
        <a href="<?php echo BASE_PATH; ?>/home" style="display:inline-flex; align-items:center; gap:5px; text-decoration:none; color:#555; padding:8px 15px; border:1px solid #ccc; border-radius:4px; background:#fff; font-size:0.9rem; font-weight:500; transition:all 0.2s;" onmouseover="this.style.background='#f0f0f0'" onmouseout="this.style.background='#fff'">
            <i class="fa-solid fa-house"></i> Trang chủ
        </a>
        <a href="?action=logout" style="display:inline-flex; align-items:center; gap:5px; text-decoration:none; color:#fff; padding:8px 15px; border:1px solid #d32f2f; border-radius:4px; background:#d32f2f; font-size:0.9rem; font-weight:500; transition:all 0.2s;" onmouseover="this.style.background='#b71c1c'" onmouseout="this.style.background='#d32f2f'">
            <i class="fa-solid fa-right-from-bracket"></i> Đăng xuất
        </a>
    </div>
    <div class="toolbar" style="display:flex; justify-content:space-between; align-items:center; margin-bottom: 20px;">
        <h3 style="color: var(--main);"><i class="fa-solid fa-users-gear"></i> Quản lý Hệ thống</h3>
        
        <div class="search-wrapper">
            <form method="GET" action="">
                <i class="fa-solid fa-magnifying-glass search-icon-pos"></i>
                <input type="text" name="search" class="search-input" value="<?= htmlspecialchars($search) ?>" placeholder="Tìm User hệ thống... (Enter)">
            </form>
        </div>
        
        <button class="btn-add-new" onclick="openModal('modal-add-user')">
            <i class="fa-solid fa-plus"></i> Thêm tài khoản
        </button>
    </div>

    <div style="background:#fff; border-radius:8px; box-shadow:0 2px 5px rgba(0,0,0,0.05); overflow-x:auto;">
        <table style="width:100%; border-collapse:collapse; min-width: 900px;">
            <thead>
                <tr style="background:#f8f9fa; border-bottom:2px solid #eee; text-align: left; color: #555;">
                    <th style="padding:15px;">ID</th>
                    <th style="padding:15px;">Tài khoản</th>
                    <th style="padding:15px;">Thông tin cá nhân</th>
                    <th style="padding:15px;">Vai trò</th>
                    <th style="padding:15px;">Trạng thái</th>
                    <th style="padding:15px; text-align:center; min-width: 180px;">Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($listUsers as $u): 
                    $isMe = ($u['IDNguoidung'] == $currentUserId);
                    $isLocked = ($u['trangthai'] === 'Bị khóa');
                ?>
                <tr style="border-bottom:1px solid #eee; background: <?= $isLocked ? '#fcfcfc' : 'white' ?>;">
                    <td style="padding:15px; color: #888;">#<?= $u['IDNguoidung'] ?></td>
                    <td style="padding:15px;">
                        <div style="font-weight: bold; color: var(--main);"><?= e($u['Tendangnhap']) ?></div>
                        <?php if($isMe): ?> <small style="color:green;">(Bạn)</small> <?php endif; ?>
                    </td>
                    <td style="padding:15px;">
                        <div style="font-weight:500;"><?= e($u['hoten']) ?></div>
                        <div style="font-size:0.85rem; color:#666; margin-top:4px;">
                            <i class="fa-solid fa-envelope" style="width:15px;"></i> <?= e($u['email'] ?? '---') ?><br>
                            <i class="fa-solid fa-phone" style="width:15px;"></i> <?= e($u['sodienthoai'] ?? '---') ?>
                        </div>
                    </td>
                    <td style="padding:15px;">
                        <?php if($u['Vaitro'] === 'admin'): ?>
                            <span class="badge badge-red" style="background:#ffebee; color:#c62828; padding:4px 8px; border-radius:4px; font-weight:bold;">ADMIN</span>
                        <?php else: ?>
                            <span class="badge badge-blue" style="background:#e3f2fd; color:#1976D2; padding:4px 8px; border-radius:4px;">USER</span>
                        <?php endif; ?>
                    </td>
                    <td style="padding:15px;">
                        <?php if($isLocked): ?>
                            <span style="color:#c62828; font-weight:500;"><i class="fa-solid fa-lock"></i> Bị khóa</span>
                        <?php else: ?>
                            <span style="color:#2e7d32; font-weight:500;"><i class="fa-solid fa-check-circle"></i> Hoạt động</span>
                        <?php endif; ?>
                    </td>
                    <td style="padding:15px; text-align:center;">
                        <button type="button" class="button btn-edit" title="Sửa thông tin"
                            onclick='openEditUser(<?= json_encode($u) ?>)'>
                            <i class="fa-solid fa-pen"></i>
                        </button>
                        
                        <button type="button" class="button btn-warning" style="color:#F57C00;" title="Đổi mật khẩu"
                            onclick="openPassModal('<?= $u['IDNguoidung'] ?>', '<?= e($u['Tendangnhap']) ?>')">
                            <i class="fa-solid fa-key"></i>
                        </button>
                        
                        <?php if(!$isMe): ?>
                            <?php if($isLocked): ?>
                                <button type="button" class="button" style="color:#2e7d32;" title="Mở khóa tài khoản"
                                    onclick="openUnlockModal('<?= $u['IDNguoidung'] ?>', '<?= e($u['Tendangnhap']) ?>')">
                                    <i class="fa-solid fa-lock-open"></i>
                                </button>
                            <?php else: ?>
                                <button type="button" class="button" style="color:#f0ad4e;" title="Khóa tài khoản"
                                    onclick="openLockModal('<?= $u['IDNguoidung'] ?>', '<?= e($u['Tendangnhap']) ?>')">
                                    <i class="fa-solid fa-lock"></i>
                                </button>
                            <?php endif; ?>

                            <button type="button" class="button btn-delete" title="Xóa VĨNH VIỄN"
                                onclick="openDeleteModal('<?= $u['IDNguoidung'] ?>', '<?= e($u['Tendangnhap']) ?>')">
                                <i class="fa-solid fa-trash-can"></i>
                            </button>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div id="modal-add-user" class="overlay-css">
        <div class="popup">
            <div class="popup-header">
                <h3>Thêm tài khoản mới</h3>
                <span class="close" onclick="closeModal('modal-add-user')">&times;</span>
            </div>
            <div class="popup-content">
                <form action="" method="POST">
                    <input type="hidden" name="action" value="add_user">
                    
                    <div style="display:grid; grid-template-columns: 1fr 1fr; gap:15px;">
                        <div>
                            <label>Tên đăng nhập <span style="color:red">*</span></label>
                            <input type="text" name="username" required placeholder="VD: admin_02">
                        </div>
                        <div>
                            <label>Mật khẩu <span style="color:red">*</span></label>
                            <input type="password" name="password" required>
                        </div>
                    </div>

                    <label>Họ và tên <span style="color:red">*</span></label>
                    <input type="text" name="hoten" required placeholder="VD: Trần Văn B">

                    <div style="display:grid; grid-template-columns: 1fr 1fr; gap:15px;">
                        <div>
                            <label>Email</label>
                            <input type="email" name="email" placeholder="abc@gmail.com">
                        </div>
                        <div>
                            <label>Số điện thoại</label>
                            <input type="text" name="sodienthoai" placeholder="09xxxx">
                        </div>
                    </div>

                    <label>Vai trò hệ thống</label>
                    <select name="vaitro">
                        <option value="user">User (Người dùng thường)</option>
                        <option value="admin">Admin (Quản trị viên)</option>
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
            <div class="popup-header">
                <h3>Cập nhật thông tin</h3>
                <span class="close" onclick="closeModal('modal-edit-user')">&times;</span>
            </div>
            <div class="popup-content">
                <form action="" method="POST">
                    <input type="hidden" name="action" value="edit_user">
                    <input type="hidden" name="user_id" id="edit_user_id">
                    
                    <label>Họ và tên</label>
                    <input type="text" name="hoten" id="edit_hoten" required>

                    <div style="display:grid; grid-template-columns: 1fr 1fr; gap:15px;">
                        <div>
                            <label>Email</label>
                            <input type="email" name="email" id="edit_email">
                        </div>
                        <div>
                            <label>Số điện thoại</label>
                            <input type="text" name="sodienthoai" id="edit_sdt">
                        </div>
                    </div>

                    <div style="display:grid; grid-template-columns: 1fr 1fr; gap:15px;">
                        <div>
                            <label>Vai trò hệ thống</label>
                            <select name="vaitro" id="edit_vaitro">
                                <option value="user">User</option>
                                <option value="admin">Admin</option>
                            </select>
                        </div>
                        <div>
                            <label>Trạng thái</label>
                            <select name="trangthai" id="edit_trangthai">
                                <option value="Hoạt động">Hoạt động</option>
                                <option value="Bị khóa">Bị khóa</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-actions-btn">
                        <button type="button" class="btn-cancel" onclick="closeModal('modal-edit-user')">Hủy</button>
                        <button type="submit" class="btn-submit">Lưu thay đổi</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div id="modal-pass" class="overlay-css">
        <div class="popup">
            <div class="popup-header">
                <h3>Đổi mật khẩu</h3>
                <span class="close" onclick="closeModal('modal-pass')">&times;</span>
            </div>
            <div class="popup-content">
                <p>Tài khoản: <b id="pass_username" style="color:var(--main);"></b></p>
                <form action="" method="POST">
                    <input type="hidden" name="action" value="change_pass">
                    <input type="hidden" name="user_id" id="pass_user_id">

                    <label>Mật khẩu mới</label>
                    <input type="password" name="new_password" required placeholder="Nhập mật khẩu mới...">

                    <div class="form-actions-btn">
                        <button type="button" class="btn-cancel" onclick="closeModal('modal-pass')">Hủy</button>
                        <button type="submit" class="btn-submit">Xác nhận</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div id="modal-lock-user" class="overlay-css">
        <div class="popup">
            <div class="popup-header">
                <h3>Khóa tài khoản</h3>
                <span class="close" onclick="closeModal('modal-lock-user')">&times;</span>
            </div>
            <div class="popup-content">
                <div style="text-align: center; margin-bottom: 20px;">
                    <i class="fa-solid fa-lock" style="font-size: 3rem; color: #f0ad4e; margin-bottom: 15px;"></i>
                    <p>Tạm thời khóa truy cập của tài khoản này?</p>
                    <p style="color: var(--main); font-weight: bold; font-size: 1.1rem; margin-top:5px;" id="lock_username_display"></p>
                </div>
                
                <form action="" method="POST">
                    <input type="hidden" name="action" value="lock_user">
                    <input type="hidden" name="user_id" id="lock_user_id">

                    <div class="form-actions-btn" style="justify-content: center;">
                        <button type="button" class="btn-cancel" onclick="closeModal('modal-lock-user')">Hủy bỏ</button>
                        <button type="submit" class="btn-submit" style="background-color: #f0ad4e; border-color: #eea236;">Xác nhận Khóa</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div id="modal-unlock-user" class="overlay-css">
        <div class="popup">
            <div class="popup-header">
                <h3>Mở khóa tài khoản</h3>
                <span class="close" onclick="closeModal('modal-unlock-user')">&times;</span>
            </div>
            <div class="popup-content">
                <div style="text-align: center; margin-bottom: 20px;">
                    <i class="fa-solid fa-lock-open" style="font-size: 3rem; color: #2e7d32; margin-bottom: 15px;"></i>
                    <p>Khôi phục quyền truy cập cho tài khoản này?</p>
                    <p style="color: var(--main); font-weight: bold; font-size: 1.1rem; margin-top:5px;" id="unlock_username_display"></p>
                </div>
                
                <form action="" method="POST">
                    <input type="hidden" name="action" value="unlock_user">
                    <input type="hidden" name="user_id" id="unlock_user_id">

                    <div class="form-actions-btn" style="justify-content: center;">
                        <button type="button" class="btn-cancel" onclick="closeModal('modal-unlock-user')">Hủy bỏ</button>
                        <button type="submit" class="btn-submit" style="background-color: #2e7d32; border-color: #2e7d32;">Mở khóa ngay</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div id="modal-delete-user" class="overlay-css">
        <div class="popup">
            <div class="popup-header">
                <h3 style="color: #d9534f;">Xóa tài khoản</h3>
                <span class="close" onclick="closeModal('modal-delete-user')">&times;</span>
            </div>
            <div class="popup-content">
                <div style="text-align: center; margin-bottom: 20px;">
                    <i class="fa-solid fa-triangle-exclamation" style="font-size: 3rem; color: #d9534f; margin-bottom: 15px;"></i>
                    <p style="font-weight:bold; color:#333;">Hành động này không thể hoàn tác!</p>
                    <p>Bạn có chắc chắn muốn xóa VĨNH VIỄN tài khoản:</p>
                    <p style="color: var(--main); font-weight: bold; font-size: 1.2rem; margin-top:5px;" id="delete_username_display"></p>
                    <small style="display:block; margin-top:10px; color:#666;">Dữ liệu sẽ bị xóa hoàn toàn khỏi cơ sở dữ liệu.</small>
                </div>
                
                <form action="" method="POST">
                    <input type="hidden" name="action" value="delete_user">
                    <input type="hidden" name="user_id" id="delete_user_id">

                    <div class="form-actions-btn" style="justify-content: center;">
                        <button type="button" class="btn-cancel" onclick="closeModal('modal-delete-user')">Hủy bỏ</button>
                        <button type="submit" class="btn-submit" style="background-color: #d9534f; border-color: #d43f3a;">XÓA VĨNH VIỄN</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>

<script>
    // Hàm chung mở/đóng modal
    function openModal(id) { document.getElementById(id).classList.add('show'); }
    function closeModal(id) { document.getElementById(id).classList.remove('show'); }

    // Đổ dữ liệu vào form Edit
    function openEditUser(user) {
        document.getElementById('edit_user_id').value = user.IDNguoidung;
        document.getElementById('edit_hoten').value = user.hoten;
        document.getElementById('edit_email').value = user.email || '';
        document.getElementById('edit_sdt').value = user.sodienthoai || '';
        document.getElementById('edit_vaitro').value = user.Vaitro;
        document.getElementById('edit_trangthai').value = user.trangthai;
        openModal('modal-edit-user');
    }

    // Mở modal đổi pass
    function openPassModal(id, username) {
        document.getElementById('pass_user_id').value = id;
        document.getElementById('pass_username').innerText = username;
        openModal('modal-pass');
    }

    // Mở modal khóa tài khoản
    function openLockModal(id, username) {
        document.getElementById('lock_user_id').value = id;
        document.getElementById('lock_username_display').innerText = username;
        openModal('modal-lock-user');
    }

    // Mở modal MỞ khóa tài khoản
    function openUnlockModal(id, username) {
        document.getElementById('unlock_user_id').value = id;
        document.getElementById('unlock_username_display').innerText = username;
        openModal('modal-unlock-user');
    }

    // Mở modal XÓA tài khoản
    function openDeleteModal(id, username) {
        document.getElementById('delete_user_id').value = id;
        document.getElementById('delete_username_display').innerText = username;
        openModal('modal-delete-user');
    }
    
    // Đóng modal khi click ra ngoài
    window.onclick = function(e) {
        if (e.target.classList.contains('overlay-css')) {
            e.target.classList.remove('show');
        }
    }
</script>