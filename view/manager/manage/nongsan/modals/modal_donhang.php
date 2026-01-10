<div id="modal-create-preorder" class="overlay-css">
    <div class="popup">
        <div class="popup-header"><h3>Tạo Đơn Đặt Hàng (Pre-order)</h3><span class="close" onclick="closeModal('modal-create-preorder')">&times;</span></div>
        <div class="popup-content">
            <form method="POST">
                <input type="hidden" name="action" value="create_donhang">
                
                <label>Chọn Nông Sản</label>
                <select name="id_nongsan" required>
                    <option value="">-- Chọn sản phẩm --</option>
                    <?php foreach ($allNongSan as $p): 
                         $pID = $p->IDNongsan ?? $p->idNongSan ?? $p->idnongsan ?? 0;
                    ?>
                        <option value="<?= $pID ?>"><?= e($p->tenNongSan) ?> (ĐVT: <?= $p->donViTinh ?>)</option>
                    <?php endforeach; ?>
                </select>

                <div style="display:flex; gap:10px;">
                    <div style="flex:1;">
                        <label>Loại / Quy cách</label>
                        <input type="text" name="loai" required placeholder="VD: Loại 1, Xuất khẩu...">
                    </div>
                    <div style="flex:1;">
                        <label>Số lượng đặt</label>
                        <input type="number" name="so_luong" min="0.1" step="0.01" required>
                    </div>
                </div>

                <div style="display:flex; gap:10px;">
                    <div style="flex:1;">
                        <label>Đơn giá (VNĐ)</label>
                        <input type="number" name="don_gia" min="0" required placeholder="VD: 50000">
                    </div>
                    <div style="flex:1;">
                        <label>Tiền cọc (VNĐ)</label>
                        <input type="number" name="tien_coc" min="0" value="0">
                    </div>
                </div>

                <label>Khách hàng</label>
                <input type="text" name="nguoi_mua" required placeholder="Tên khách hàng / Công ty...">
                
                <label>Ngày giao dự kiến</label>
                <input type="date" name="ngay_giao_du_kien">
                
                <label>Ghi chú</label>
                <textarea name="ghi_chu" rows="2" placeholder="Yêu cầu đặc biệt..."></textarea>

                <div class="form-actions-btn">
                    <button type="button" class="btn-cancel" onclick="closeModal('modal-create-preorder')">Hủy</button>
                    <button type="submit" class="btn-submit">Tạo Đơn</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div id="modal-edit-preorder" class="overlay-css">
    <div class="popup">
        <div class="popup-header"><h3>Cập Nhật Đơn Hàng</h3><span class="close" onclick="closeModal('modal-edit-preorder')">&times;</span></div>
        <div class="popup-content">
            <form method="POST">
                <input type="hidden" name="action" value="edit_donhang">
                <input type="hidden" name="id_donhang" id="edit-po-id">
                
                <label>Chọn Nông Sản</label>
                <select name="id_nongsan" id="edit-po-nongsan" required>
                    <option value="">-- Chọn sản phẩm --</option>
                    <?php foreach ($allNongSan as $p): 
                         $pID = $p->IDNongsan ?? $p->idNongSan ?? $p->idnongsan ?? 0;
                    ?>
                        <option value="<?= $pID ?>"><?= e($p->tenNongSan) ?> (ĐVT: <?= $p->donViTinh ?>)</option>
                    <?php endforeach; ?>
                </select>

                <div style="display:flex; gap:10px;">
                    <div style="flex:1;">
                        <label>Loại / Quy cách</label>
                        <input type="text" name="loai" id="edit-po-loai" required>
                    </div>
                    <div style="flex:1;">
                        <label>Số lượng đặt</label>
                        <input type="number" name="so_luong" id="edit-po-soluong" min="0.1" step="0.01" required>
                    </div>
                </div>

                <div style="display:flex; gap:10px;">
                    <div style="flex:1;">
                        <label>Đơn giá (VNĐ)</label>
                        <input type="number" name="don_gia" id="edit-po-dongia" min="0" required>
                    </div>
                    <div style="flex:1;">
                        <label>Tiền cọc (VNĐ)</label>
                        <input type="number" name="tien_coc" id="edit-po-tiencoc" min="0">
                    </div>
                </div>

                <label>Khách hàng</label>
                <input type="text" name="nguoi_mua" id="edit-po-khach" required>
                
                <label>Ngày giao dự kiến</label>
                <input type="date" name="ngay_giao_du_kien" id="edit-po-ngaygiao">
                
                <label>Ghi chú</label>
                <textarea name="ghi_chu" id="edit-po-ghichu" rows="2"></textarea>

                <div class="form-actions-btn">
                    <button type="button" class="btn-cancel" onclick="closeModal('modal-edit-preorder')">Hủy</button>
                    <button type="submit" class="btn-submit">Cập nhật</button>
                </div>
            </form>
        </div>
    </div>
</div>