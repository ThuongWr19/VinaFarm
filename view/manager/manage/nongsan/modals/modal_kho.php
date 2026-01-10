<div id="modal-import-nongsan" class="overlay-css">
    <div class="popup">
        <div class="popup-header"><h3>Nhập Nông Sản Vào Kho</h3><span class="close" onclick="closeModal('modal-import-nongsan')">&times;</span></div>
        <div class="popup-content">
            <form method="POST">
                <input type="hidden" name="action" value="import_nongsan">
                
                <label>Chọn nông sản</label>
                <select name="id_nongsan" required>
                    <option value="">-- Chọn loại nông sản --</option>
                    <?php foreach ($allNongSan as $p): 
                        $pID = $p->IDNongsan ?? $p->idNongSan ?? $p->idnongsan ?? 0;
                    ?>
                        <option value="<?= $pID ?>"><?= e($p->tenNongSan) ?> (ĐVT: <?= $p->donViTinh ?>)</option>
                    <?php endforeach; ?>
                </select>

                <div style="display:flex; gap:10px;">
                    <div style="flex:1;">
                        <label>Phân loại</label>
                        <input type="text" name="loai" required placeholder="VD: Loại 1" list="loai_goi_y">
                        <datalist id="loai_goi_y">
                            <option value="Loại 1">
                            <option value="Loại 2">
                            <option value="Xô">
                        </datalist>
                    </div>
                    <div style="flex:1;">
                        <label>Số lượng nhập</label>
                        <input type="number" name="so_luong" min="0.01" step="0.01" required placeholder="Nhập số...">
                    </div>
                </div>

                <label>Vị trí lưu kho</label>
                <input type="text" name="vi_tri" required placeholder="VD: Kho lạnh A, Kệ B2...">

                <div class="form-actions-btn">
                    <button type="button" class="btn-cancel" onclick="closeModal('modal-import-nongsan')">Hủy</button>
                    <button type="submit" class="btn-submit">Nhập Kho</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div id="modal-ban" class="overlay-css">
    <div class="popup">
        <div class="popup-header"><h3>Xuất Bán Nông Sản</h3><span class="close" onclick="closeModal('modal-ban')">&times;</span></div>
        <div class="popup-content">
            <form method="POST">
                <input type="hidden" name="action" value="ban_nongsan">
                <input type="hidden" name="id_nongsan" id="ban-id">
                <input type="hidden" name="loai" id="ban-loai">
                
                <div style="background:#f5f5f5; padding:10px; border-radius:5px; margin-bottom:10px;">
                    <strong id="ban-name" style="font-size:1.1rem; color:var(--main);"></strong> - <span id="ban-loai-display"></span><br>
                    <small>Tồn kho hiện tại: <b id="ban-toida"></b> <span id="ban-dvt"></span></small>
                </div>

                <div style="display:flex; gap:10px;">
                    <div style="flex:1;">
                        <label>Số lượng bán</label>
                        <input type="number" name="so_luong_ban" id="ban-qty" min="0" step="0.01" required oninput="calcTotal()">
                    </div>
                    <div style="flex:1;">
                        <label>Đơn giá (VNĐ)</label>
                        <input type="number" name="don_gia" id="ban-price" min="0" required placeholder="VD: 25000" oninput="calcTotal()">
                    </div>
                </div>

                <div style="display:flex; gap:10px; margin-top: 10px;">
                    <div style="flex:1;">
                        <label>Thành tiền (Dự kiến)</label>
                        <input type="text" id="ban-total-preview" disabled style="background:#eee; font-weight:bold; color:var(--main);">
                    </div>
                    <div style="flex:1;">
                        <label>Khách trả trước (VNĐ)</label>
                        <input type="number" name="da_thanh_toan" id="ban-deposit" min="0" placeholder="0 = Bán nợ">
                    </div>
                </div>
                <label>Người mua / Đối tác</label>
                <input type="text" name="nguoi_mua" required placeholder="VD: Công ty thực phẩm sạch...">
                <label>Ghi chú</label>
                <textarea name="ghi_chu" rows="2" placeholder="Ghi chú thêm..."></textarea>

                <div class="form-actions-btn">
                    <button type="button" class="btn-cancel" onclick="closeModal('modal-ban')">Hủy</button>
                    <button type="submit" class="btn-submit">Xác nhận bán</button>
                </div>
            </form>
        </div>
    </div>
</div>