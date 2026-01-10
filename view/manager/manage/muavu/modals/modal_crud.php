<?php
// Lấy dữ liệu hỗ trợ cho dropdown modal
$khuDatList = [];
$nongSanList = [];
if ($currentFarmID) {
    $khuDatList = KhuDatDao::getAllByNongTraiId($pdo, $currentFarmID);
    $nongSanList = NongSanDao::getAll($pdo);
}
?>

<div id="modal-add" class="overlay-css">
    <div class="popup">
        <div class="popup-header"><h3>Khởi tạo Mùa vụ mới</h3><span class="close" onclick="closeModal('modal-add')">&times;</span></div>
        <div class="popup-content">
            <form method="POST">
                <input type="hidden" name="action" value="add_muavu">
                <label>Tên mùa vụ (*)</label>
                <input type="text" name="ten_mua_vu" required placeholder="VD: Vụ lúa Đông Xuân 2025">
                
                <div style="display:grid; grid-template-columns: 1fr 1fr; gap:10px;">
                    <div>
                        <label>Khu đất (*)</label>
                        <select name="id_khu_dat" required>
                            <option value="">-- Chọn khu đất --</option>
                            <?php foreach($khuDatList as $kd): ?>
                                <option value="<?= $kd->IDKhudat ?>"><?= htmlspecialchars($kd->tenkhudat) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label>Loại cây trồng (*)</label>
                        <select name="id_nong_san" required>
                            <option value="">-- Chọn cây trồng --</option>
                             <?php foreach($nongSanList as $ns): ?>
                                <option value="<?= $ns->IDNongsan ?>"><?= htmlspecialchars($ns->tenNongSan) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div style="display:grid; grid-template-columns: 1fr 1fr; gap:10px;">
                    <div><label>Ngày bắt đầu</label><input type="date" name="ngay_bat_dau" value="<?= date('Y-m-d') ?>" required></div>
                    <div><label>Dự kiến thu hoạch</label><input type="date" name="ngay_du_kien"></div>
                </div>
                <label>Ghi chú</label><textarea name="ghi_chu"></textarea>
                <div class="form-actions-btn">
                    <button type="button" class="btn-cancel" onclick="closeModal('modal-add')">Hủy</button>
                    <button type="submit" class="btn-submit">Khởi tạo</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div id="modal-edit" class="overlay-css">
    <div class="popup">
        <div class="popup-header"><h3>Cập nhật Mùa vụ</h3><span class="close" onclick="closeModal('modal-edit')">&times;</span></div>
        <div class="popup-content">
            <form method="POST">
                <input type="hidden" name="action" value="edit_muavu">
                <input type="hidden" name="id" id="edit-id">
                <label>Tên mùa vụ</label><input type="text" name="ten_mua_vu" id="edit-name" required>
                <div style="display:grid; grid-template-columns: 1fr 1fr; gap:10px;">
                    <div><label>Ngày bắt đầu</label><input type="date" name="ngay_bat_dau" id="edit-start" required></div>
                    <div><label>Dự kiến thu hoạch</label><input type="date" name="ngay_du_kien" id="edit-end"></div>
                </div>
                <label>Trạng thái</label>
                <select name="trang_thai" id="edit-status">
                    <option value="Đang canh tác">Đang canh tác</option>
                    <option value="Sắp thu hoạch">Sắp thu hoạch</option>
                    <option value="Đã kết thúc">Đã kết thúc</option>
                    <option value="Hủy bỏ">Hủy bỏ</option>
                </select>
                <label>Ghi chú</label><textarea name="ghi_chu" id="edit-note"></textarea>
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
        <div class="popup-header"><h3 style="color:var(--error);">Xóa mùa vụ</h3><span class="close" onclick="closeModal('modal-delete')">&times;</span></div>
        <div class="popup-content">
            <p>Bạn có chắc muốn xóa <b id="delete-name"></b>?</p>
            <form method="POST">
                <input type="hidden" name="action" value="delete_muavu">
                <input type="hidden" name="id" id="delete-id">
                <div class="form-actions-btn">
                    <button type="button" class="btn-cancel" onclick="closeModal('modal-delete')">Hủy</button>
                    <button type="submit" class="btn-delete-confirm">Xóa</button>
                </div>
            </form>
        </div>
    </div>
</div>