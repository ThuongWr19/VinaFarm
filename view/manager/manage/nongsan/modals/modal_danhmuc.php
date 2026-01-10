<div id="modal-add-nongsan" class="overlay-css">
    <div class="popup">
        <div class="popup-header"><h3>Thêm Loại Nông Sản Mới</h3><span class="close" onclick="closeModal('modal-add-nongsan')">&times;</span></div>
        <div class="popup-content">
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="action" value="them_nongsan">
                <label>Tên nông sản</label><input type="text" name="ten_nong_san" required placeholder="VD: Cà chua bi...">
                <label>Đơn vị tính</label><input type="text" name="don_vi_tinh" required placeholder="Kg, Tấn...">
                <label>Ảnh đại diện</label><input type="file" name="anh_dai_dien">
                <label>Mô tả</label><textarea name="mo_ta" rows="2"></textarea>
                <div class="form-actions-btn"><button type="submit" class="btn-submit">Thêm mới</button></div>
            </form>
        </div>
    </div>
</div>

<div id="modal-edit-nongsan" class="overlay-css">
    <div class="popup">
        <div class="popup-header"><h3>Sửa Thông Tin Nông Sản</h3><span class="close" onclick="closeModal('modal-edit-nongsan')">&times;</span></div>
        <div class="popup-content">
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="action" value="edit_nongsan">
                <input type="hidden" name="id" id="edit-ns-id">
                <label>Tên nông sản</label><input type="text" name="ten_nong_san" id="edit-ns-name" required>
                <label>Đơn vị tính</label><input type="text" name="don_vi_tinh" id="edit-ns-dvt" required>
                <label>Ảnh đại diện (Chọn nếu thay đổi)</label><input type="file" name="anh_dai_dien">
                <label>Mô tả</label><textarea name="mo_ta" id="edit-ns-desc" rows="2"></textarea>
                <div class="form-actions-btn"><button type="submit" class="btn-submit">Lưu thay đổi</button></div>
            </form>
        </div>
    </div>
</div>

<div id="modal-delete-nongsan" class="overlay-css">
    <div class="popup">
        <div class="popup-header"><h3 style="color:var(--error);">Xóa Nông Sản</h3><span class="close" onclick="closeModal('modal-delete-nongsan')">&times;</span></div>
        <div class="popup-content">
            <p>Bạn có chắc muốn xóa <b id="delete-ns-name"></b>? Dữ liệu tồn kho và mùa vụ cũ có thể bị ảnh hưởng.</p>
            <form method="POST">
                <input type="hidden" name="action" value="delete_nongsan">
                <input type="hidden" name="id" id="delete-ns-id">
                <div class="form-actions-btn">
                    <button type="button" class="btn-cancel" onclick="closeModal('modal-delete-nongsan')">Hủy</button>
                    <button type="submit" class="btn-delete-confirm">Xóa</button>
                </div>
            </form>
        </div>
    </div>
</div>