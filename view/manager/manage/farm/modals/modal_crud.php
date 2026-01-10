<div id="modal-add" class="overlay-css">
    <div class="popup">
        <div class="popup-header"><h3>Thêm nông trại mới</h3><span class="close" onclick="closeModal('modal-add')">&times;</span></div>
        <div class="popup-content">
            <form action="" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="action" value="add">
                <input type="hidden" name="owner_id" value="<?= $user_id ?>">
                <label>Tên nông trại</label><input type="text" name="ten_nong_trai" placeholder="Nhập tên..." required>
                <label>Địa chỉ</label><input type="text" name="dia_chi" placeholder="Nhập địa chỉ..." required>
                <label>Ảnh đại diện</label><input type="file" name="anh_dai_dien" accept="image/*" required>
                <label>Mô tả</label><textarea name="mo_ta" rows="3" placeholder="Mô tả ngắn..."></textarea>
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
        <div class="popup-header"><h3>Sửa thông tin</h3><span class="close" onclick="closeModal('modal-edit')">&times;</span></div>
        <div class="popup-content">
            <form action="" method="POST" enctype="multipart/form-data" id="form-edit">
                <input type="hidden" name="action" value="edit">
                <input type="hidden" name="id" id="edit-id">
                <label>Tên nông trại</label><input type="text" name="ten_nong_trai" id="edit-name" required>
                <label>Địa chỉ</label><input type="text" name="dia_chi" id="edit-address" required>
                <label>Ảnh đại diện</label>
                <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 5px;">
                    <img id="edit-img-preview" src="" style="width: 50px; height: 50px; object-fit: cover; border-radius: 4px; border: 1px solid #ddd;">
                    <span style="font-size: 0.8rem; color: #666;">Ảnh hiện tại</span>
                </div>
                <input type="file" name="anh_dai_dien" accept="image/*">
                <label>Mô tả</label><textarea name="mo_ta" id="edit-desc" rows="3"></textarea>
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
        <div class="popup-header"><h3 style="color: var(--error);">Xác nhận xóa</h3><span class="close" onclick="closeModal('modal-delete')">&times;</span></div>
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