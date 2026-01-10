<div id="modal-add-user" class="overlay-css">
    <div class="popup">
        <div class="popup-header"><h3>Thêm nhân viên mới</h3><span class="close" onclick="closeModal('modal-add-user')">&times;</span></div>
        <div class="popup-content">
            <form action="" method="POST">
                <input type="hidden" name="action" value="add_user">
                <div style="display:flex; gap:10px;">
                    <div style="flex:1;">
                        <label>Tên đăng nhập <span style="color:red">*</span></label>
                        <input type="text" name="username" required>
                    </div>
                    <div style="flex:1;">
                        <label>Mật khẩu <span style="color:red">*</span></label>
                        <input type="password" name="password" required>
                    </div>
                </div>
                <label>Họ và tên</label><input type="text" name="hoten" required>
                <label>Số điện thoại</label><input type="text" name="sodienthoai">
                <label style="margin-top:10px; font-weight:bold;">Làm việc tại:</label>
                <div class="farm-checkbox-list" style="border:1px solid #ddd; padding:10px; max-height:100px; overflow-y:auto;">
                    <?php foreach ($allMyFarms as $farm): if ($farm->UserRole !== 'chủ') continue; ?>
                    <div style="margin-bottom:5px;">
                        <input type="checkbox" name="farm_ids[]" value="<?= $farm->IDNongTrai ?>" id="add_farm_<?= $farm->IDNongTrai ?>" <?= $farm->IDNongTrai == $currentFarmID ? 'checked' : '' ?>>
                        <label for="add_farm_<?= $farm->IDNongTrai ?>"><?= e($farm->TenNongTrai) ?></label>
                    </div>
                    <?php endforeach; ?>
                </div>
                <label>Vai trò</label>
                <select name="role_nongtrai">
                    <option value="kỹ thuật">Kỹ thuật</option><option value="kho">Thủ kho</option>
                </select>
                <div class="form-actions-btn"><button type="button" class="btn-cancel" onclick="closeModal('modal-add-user')">Hủy</button><button type="submit" class="btn-submit">Tạo mới</button></div>
            </form>
        </div>
    </div>
</div>

<div id="modal-edit-user" class="overlay-css">
    <div class="popup">
        <div class="popup-header"><h3>Sửa nhân viên</h3><span class="close" onclick="closeModal('modal-edit-user')">&times;</span></div>
        <div class="popup-content">
            <form action="" method="POST">
                <input type="hidden" name="action" value="edit_user">
                <input type="hidden" name="user_id" id="edit_user_id">
                <label>Họ tên</label><input type="text" name="hoten" id="edit_hoten" required>
                <label>SĐT</label><input type="text" name="sodienthoai" id="edit_sdt">
                <label>Nơi làm việc:</label>
                <div class="farm-checkbox-list" style="border:1px solid #ddd; padding:10px; max-height:100px; overflow-y:auto;">
                    <?php foreach ($allMyFarms as $farm): if ($farm->UserRole !== 'chủ') continue; ?>
                    <div style="margin-bottom:5px;">
                        <input type="checkbox" name="farm_ids[]" value="<?= $farm->IDNongTrai ?>" class="edit-farm-checkbox" id="edit_farm_<?= $farm->IDNongTrai ?>">
                        <label for="edit_farm_<?= $farm->IDNongTrai ?>"><?= e($farm->TenNongTrai) ?></label>
                    </div>
                    <?php endforeach; ?>
                </div>
                <div style="display:flex; gap:10px;">
                    <div style="flex:1;"><label>Vai trò</label><select name="role_nongtrai" id="edit_role"><option value="kỹ thuật">Kỹ thuật</option><option value="kho">Kho</option></select></div>
                    <div style="flex:1;"><label>Trạng thái</label><select name="trangthai" id="edit_status"><option value="Hoạt động">Hoạt động</option><option value="Bị khóa">Khóa</option></select></div>
                </div>
                <div class="form-actions-btn"><button type="button" class="btn-cancel" onclick="closeModal('modal-edit-user')">Hủy</button><button type="submit" class="btn-submit">Lưu</button></div>
            </form>
        </div>
    </div>
</div>

<div id="modal-pass" class="overlay-css">
    <div class="popup">
        <div class="popup-header"><h3>Đổi mật khẩu</h3><span class="close" onclick="closeModal('modal-pass')">&times;</span></div>
        <div class="popup-content">
            <p>User: <b id="pass_username"></b></p>
            <form action="" method="POST">
                <input type="hidden" name="action" value="change_pass">
                <input type="hidden" name="user_id" id="pass_user_id">
                <label>Mật khẩu mới</label><input type="password" name="new_password" required>
                <div class="form-actions-btn"><button type="submit" class="btn-submit">Xác nhận</button></div>
            </form>
        </div>
    </div>
</div>

<div id="modal-delete-user" class="overlay-css">
    <div class="popup">
        <div class="popup-header"><h3 style="color:#ff4757;">Xác nhận xóa</h3><span class="close" onclick="closeModal('modal-delete-user')">&times;</span></div>
        <div class="popup-content">
            <p>Bạn có chắc muốn xóa <b id="del_user_name"></b>?</p>
            <p class="warning-text"><small>Nếu nhân viên đang phụ trách Mùa vụ, bạn sẽ được yêu cầu bàn giao công việc.</small></p>
            <form action="" method="POST">
                <input type="hidden" name="action" value="delete_nhansu">
                <input type="hidden" name="id_nhanvien" id="del_user_id">
                <div class="form-actions-btn"><button type="button" class="btn-cancel" onclick="closeModal('modal-delete-user')">Hủy</button><button type="submit" class="btn-delete-confirm">Xóa</button></div>
            </form>
        </div>
    </div>
</div>