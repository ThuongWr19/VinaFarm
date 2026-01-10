<div id="modal-add-phieu" class="overlay-css">
    <div class="popup">
        <div class="popup-header">
            <h3>Lập Phiếu Thu / Chi Ngoài</h3>
            <span class="close" onclick="closeModal('modal-add-phieu')">&times;</span>
        </div>
        <div class="popup-content">
            <form method="POST">
                <input type="hidden" name="action" value="add_taichinh">
                
                <div class="form-row">
                    <div class="form-col">
                        <label>Loại phiếu (*)</label>
                        <select name="loai_phieu" required>
                            <option value="Thu">Phiếu Thu (Tiền vào)</option>
                            <option value="Chi">Phiếu Chi (Tiền ra)</option>
                        </select>
                    </div>
                    <div class="form-col">
                        <label>Hạng mục (*)</label>
                        <input type="text" name="phan_loai" list="list-phanloai" class="form-input-full" placeholder="VD: Tiền điện, Lương..." required>
                        <datalist id="list-phanloai">
                            <option value="Tiền điện"></option>
                            <option value="Tiền nước"></option>
                            <option value="Trả lương nhân viên"></option>
                            <option value="Mua thiết bị"></option>
                            <option value="Khác"></option>
                        </datalist>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-col">
                        <label>Ngày lập (*)</label>
                        <input type="date" name="ngay_lap" value="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                    <div class="form-col">
                        <label>Số tiền (VNĐ) (*)</label>
                        <input type="number" name="so_tien" min="1000" step="1000" required placeholder="0">
                    </div>
                </div>

                <label>Người nộp / Người nhận</label>
                <input type="text" name="nguoi_lien_quan" placeholder="VD: Tiền điện lực, Khách lẻ...">
                
                <label>Lý do / Diễn giải (*)</label>
                <textarea name="ly_do" rows="3" required placeholder="VD: Trả tiền điện tháng 10..."></textarea>
                
                <div class="form-actions-btn">
                    <button type="button" class="btn-cancel" onclick="closeModal('modal-add-phieu')">Hủy</button>
                    <button type="submit" class="btn-submit">Lưu Phiếu</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div id="modal-edit-phieu" class="overlay-css">
    <div class="popup">
        <div class="popup-header">
            <h3>Chỉnh Sửa Phiếu</h3>
            <span class="close" onclick="closeModal('modal-edit-phieu')">&times;</span>
        </div>
        <div class="popup-content">
            <form method="POST">
                <input type="hidden" name="action" value="edit_phieuthuchi">
                <input type="hidden" name="id" id="edit-id">
                
                <div class="form-row">
                    <div class="form-col">
                        <label>Loại phiếu (*)</label>
                        <select name="loai_phieu" id="edit-type" required class="form-input-full">
                            <option value="Thu">Phiếu Thu (Tiền vào)</option>
                            <option value="Chi">Phiếu Chi (Tiền ra)</option>
                        </select>
                    </div>
                    <div class="form-col">
                        <label>Hạng mục (*)</label>
                        <input type="text" name="phan_loai" id="edit-category" list="list-phanloai" class="form-input-full" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-col">
                        <label>Ngày lập (*)</label>
                        <input type="date" name="ngay_lap" id="edit-date" required class="form-input-full">
                    </div>
                    <div class="form-col">
                        <label>Số tiền (VNĐ) (*)</label>
                        <input type="number" name="so_tien" id="edit-amount" min="1000" step="1000" required class="form-input-full">
                    </div>
                </div>

                <label>Người nộp / Người nhận</label>
                <input type="text" name="nguoi_lien_quan" id="edit-person" class="form-input-full">
                
                <label>Lý do / Diễn giải (*)</label>
                <textarea name="ly_do" id="edit-reason" rows="3" required class="form-input-full"></textarea>
                
                <div class="form-actions-btn">
                    <button type="button" class="btn-cancel" onclick="closeModal('modal-edit-phieu')">Hủy</button>
                    <button type="submit" class="btn-submit">Lưu Thay Đổi</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div id="modal-delete" class="overlay-css">
    <div class="popup">
        <div class="popup-header">
            <h3 style="color:var(--error);">Xác nhận xóa</h3>
            <span class="close" onclick="closeModal('modal-delete')">&times;</span>
        </div>
        <div class="popup-content">
            <p>Bạn có chắc chắn muốn xóa phiếu này không?</p>
            <p class="warning-text"><small>Dữ liệu doanh thu/chi phí sẽ thay đổi ngay lập tức.</small></p>
            <form method="POST">
                <input type="hidden" name="action" value="delete_phieu">
                <input type="hidden" name="id" id="delete-id">
                <input type="hidden" name="phan_loai" id="delete-type">
                <div class="form-actions-btn">
                    <button type="button" class="btn-cancel" onclick="closeModal('modal-delete')">Hủy</button>
                    <button type="submit" class="btn-delete-confirm">Xóa ngay</button>
                </div>
            </form>
        </div>
    </div>
</div>