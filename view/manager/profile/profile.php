<?php
$page_title = 'Thông tin cá nhân';

$user_id = get_current_user_id();
require_once __DIR__ . '/../../../models/NguoiDung.php';

$user = NguoiDung::getByUserID($pdo, $user_id);

if (!$user) {
    echo "<div class='error-message'>Lỗi: Không tìm thấy thông tin người dùng.</div>";
    exit;
}

$statusClass = ($user->trangThai == 'Hoạt động') ? 'status-active' : 'status-locked';
?>

<div class="profile-container">
    
    <h2 class="profile-title">Hồ Sơ Của Tôi</h2>
    
    <?php display_flash_message(); ?>

    <form action="?action=profile_submit" method="POST" class="profile-form">
        
        <h3 class="section-title">Thông tin chung</h3>
        
        <div class="form-group" style="display:flex; justify-content: space-between; flex:1; flex-wrap: wrap">
            <div style="width: 45%">
                <label>Tên đăng nhập:</label>
                <input type="text" value="<?php echo e($user->TenDangNhap); ?>" disabled class="input-disabled">
            </div>
            <div>
                <label>Trạng thái:</label>
                <input type="text" value="<?php echo ucfirst($user->trangThai); ?>" disabled 
                    class="input-disabled <?php echo $statusClass; ?>">
            </div>
        </div>

        <div class="form-group">
            <label for="hoten">Họ và tên:</label>
            <input type="text" name="hoten" id="hoten" value="<?php echo e($user->hoTen); ?>" required class="form-control">
        </div>

        <div class="form-group">
            <label for="email">Email:</label>
            <input type="email" name="email" id="email" value="<?php echo e($user->email); ?>" class="form-control">
        </div>

        <div class="form-group">
            <label for="sodienthoai">Số điện thoại:</label>
            <input type="text" name="sodienthoai" id="sodienthoai" value="<?php echo e($user->SDT); ?>" class="form-control">
        </div>

        <h3 class="section-title mt-40">Đổi mật khẩu</h3>
        <p class="help-text">Để trống nếu bạn không muốn đổi mật khẩu.</p>

        <div class="form-group">
            <label for="current_password">Mật khẩu hiện tại:</label>
            <input type="password" name="current_password" id="current_password" placeholder="Nhập mật khẩu cũ để xác nhận" class="form-control">
        </div>

        <div class="form-group">
            <label for="new_password">Mật khẩu mới:</label>
            <input type="password" name="new_password" id="new_password" class="form-control">
        </div>

        <div class="form-group">
            <label for="confirm_password">Nhập lại mật khẩu mới:</label>
            <input type="password" name="confirm_password" id="confirm_password" class="form-control">
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-save">Lưu Thay Đổi</button>
        </div>

    </form>
</div>

