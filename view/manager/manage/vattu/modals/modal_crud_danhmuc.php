<div id="modal-add-vattu" class="overlay-css">
    <div class="popup">
        <div class="popup-header"><h3>Thêm Loại Vật Tư Mới</h3><span class="close" onclick="closeModal('modal-add-vattu')">&times;</span></div>
        <div class="popup-content">
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="action" value="add_vattu">
                <label>Tên vật tư</label><input type="text" name="ten_vattu" required>
                <label>Đơn vị tính</label><input type="text" name="donvi_tinh" required placeholder="Kg, Bao, Chai...">
                <label>Ảnh đại diện</label><input type="file" name="anh_dai_dien">
                <label>Mô tả</label><textarea name="mota" rows="2"></textarea>
                <div class="form-actions-btn"><button type="submit" class="btn-submit">Thêm</button></div>
            </form>
        </div>
    </div>
</div>

<div id="modal-edit-vattu" class="overlay-css">
    <div class="popup">
        <div class="popup-header"><h3>Sửa Vật Tư</h3><span class="close" onclick="closeModal('modal-edit-vattu')">&times;</span></div>
        <div class="popup-content">
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="action" value="edit_vattu">
                <input type="hidden" name="id" id="edit-id">
                <label>Tên vật tư</label><input type="text" name="ten_vattu" id="edit-name" required>
                <label>Đơn vị tính</label><input type="text" name="donvi_tinh" id="edit-dvt" required>
                <label>Ảnh đại diện (Chọn để thay đổi)</label><input type="file" name="anh_dai_dien">
                <label>Mô tả</label><textarea name="mota" id="edit-desc" rows="2"></textarea>
                <div class="form-actions-btn"><button type="submit" class="btn-submit">Lưu</button></div>
            </form>
        </div>
    </div>
</div>

<div id="modal-delete" class="overlay-css">
    <div class="popup">
        <div class="popup-header"><h3 style="color:var(--error);">Xóa Vật Tư</h3><span class="close" onclick="closeModal('modal-delete')">&times;</span></div>
        <div class="popup-content">
            <p>Bạn có chắc muốn xóa <b id="delete-name"></b>? Dữ liệu tồn kho liên quan cũng sẽ bị xóa.</p>
            <form method="POST">
                <input type="hidden" name="action" value="delete_vattu">
                <input type="hidden" name="id" id="delete-id">
                <div class="form-actions-btn">
                    <button type="button" class="btn-cancel" onclick="closeModal('modal-delete')">Hủy</button>
                    <button type="submit" class="btn-delete-confirm">Xóa</button>
                </div>
            </form>
        </div>
    </div>
</div>