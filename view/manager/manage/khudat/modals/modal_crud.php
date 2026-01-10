<div id="modal-add" class="overlay-css">
    <div class="popup">
        <div class="popup-header"><h3>Thêm khu đất mới</h3><span class="close" onclick="closeModal('modal-add')">&times;</span></div>
        <div class="popup-content">
            <form action="" method="POST">
                <input type="hidden" name="action" value="add"> 
                <input type="hidden" name="id_nong_trai" value="<?php echo $currentFarmID; ?>">
                <label>Tên khu đất</label><input type="text" name="tenKhuDat" placeholder="Ví dụ: Khu A..." required>
                <label>Diện tích (m2/ha)</label><input type="text" name="dienTich" placeholder="Ví dụ: 1000m2" required>
                <label>Loại khu đất</label>
                <select name="loaiKhuDat">
                    <option value="Ngoài trời">Ngoài trời</option>
                    <option value="Nhà kính">Nhà kính</option>
                    <option value="Nhà lưới">Nhà lưới</option>
                    <option value="Thủy canh">Thủy canh</option>
                    <option value="Khác">Khác</option>
                </select>
                <label>Vị trí</label><input type="text" name="viTri" required>
                <label>Đặc điểm đất</label><input type="text" name="dacDiemDat" required>
                <div class="form-actions-btn"><button type="button" class="btn-cancel" onclick="closeModal('modal-add')">Hủy</button><button type="submit" class="btn-submit">Tạo mới</button></div>
            </form>
        </div>
    </div>
</div>

<div id="modal-edit" class="overlay-css">
    <div class="popup">
        <div class="popup-header"><h3>Sửa khu đất</h3><span class="close" onclick="closeModal('modal-edit')">&times;</span></div>
        <div class="popup-content">
            <form action="" method="POST">
                <input type="hidden" name="action" value="edit">
                <input type="hidden" name="id" id="edit-id">
                <label>Tên khu đất</label><input type="text" name="tenKhuDat" id="edit-name" required>
                <label>Diện tích</label><input type="text" name="dienTich" id="edit-dientich" required>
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
                    <option value="Sẵn sàng">Sẵn sàng</option>
                    <option value="Đang canh tác">Đang canh tác</option>
                    <option value="Đang xử lý đất">Đang xử lý đất</option>
                    <option value="Bảo trì">Bảo trì</option>
                </select>
                <label>Vị trí</label><input type="text" name="viTri" id="edit-vitri" required>
                <label>Đặc điểm đất</label><input type="text" name="dacDiemDat" id="edit-dacdiemdat" required>
                <div class="form-actions-btn"><button type="button" class="btn-cancel" onclick="closeModal('modal-edit')">Hủy</button><button type="submit" class="btn-submit">Lưu</button></div>
            </form>
        </div>
    </div>
</div>

<div id="modal-delete" class="overlay-css">
    <div class="popup">
        <div class="popup-header"><h3 style="color: var(--error);">Xác nhận xóa</h3><span class="close" onclick="closeModal('modal-delete')">&times;</span></div>
        <div class="popup-content">
            <p>Bạn có chắc muốn xóa khu đất <b id="delete-name"></b>?</p>
            <form action="" method="POST">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" id="delete-id">
                <div class="form-actions-btn"><button type="button" class="btn-cancel" onclick="closeModal('modal-delete')">Hủy</button><button type="submit" class="btn-delete-confirm">Xóa</button></div>
            </form>
        </div>
    </div>
</div>