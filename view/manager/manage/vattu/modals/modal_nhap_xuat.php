<div id="modal-nhap" class="overlay-css">
    <div class="popup" style="max-width: 800px;">
        <div class="popup-header"><h3>Nhập Kho Vật Tư</h3><span class="close" onclick="closeModal('modal-nhap')">&times;</span></div>
        <div class="popup-content">
            <form method="POST" id="form-nhap-kho">
                <input type="hidden" name="action" value="nhap_vattu">
                <div style="display:grid; grid-template-columns: 1fr 1fr; gap:15px; margin-bottom:10px;">
                    <div><label>Nhà cung cấp (*)</label><input type="text" name="nha_cung_cap" required></div>
                    <div><label>Ghi chú chung</label><input type="text" name="ghi_chu"></div>
                </div>
                <label>Chi tiết hàng hóa:</label>
                <div id="list-nhap-vattu">
                    <div class="item-row" style="border-bottom: 1px dashed #ddd; margin-bottom:10px; padding-bottom: 10px">
                        <div style="display:flex; gap:10px; margin-bottom:10px; align-items:center;">
                            <select name="id_vattu[]" required class="form-input-full" style="flex:1;">
                                <?php foreach($allVatTu as $vt): ?>
                                    <option value="<?= $vt->IDVattu ?>"><?= e($vt->ten_vattu) ?> (<?= $vt->donvi_tinh ?>)</option>
                                <?php endforeach; ?>
                            </select>
                            <i class="fa-solid fa-xmark text-error" onclick="removeTableRow(this, 'item-row')" style="cursor:pointer; font-size:1.2rem;"></i>
                        </div>
                        <div style="display:grid; grid-template-columns: 1fr 1fr 1fr; gap:10px;">
                            <input type="number" name="so_luong[]" placeholder="Số lượng" required class="form-input-full" step="0.01">
                            <input type="number" name="don_gia[]" placeholder="Đơn giá (VNĐ)" required class="form-input-full">
                            <input type="text" name="vi_tri[]" placeholder="Vị trí kho" required class="form-input-full">
                        </div>
                    </div>
                </div>
                <button type="button" class="btn-add-new btn-blue" onclick="addTableRow('list-nhap-vattu', 'item-row')"><i class="fa-solid fa-plus"></i> Thêm dòng</button>
                <div class="form-actions-btn">
                    <button type="button" class="btn-cancel" onclick="closeModal('modal-nhap')">Hủy</button>
                    <button type="submit" class="btn-submit">Lưu Phiếu</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div id="modal-xuat" class="overlay-css">
    <div class="popup" style="max-width: 850px;"> 
        <div class="popup-header"><h3>Xuất Kho Vật Tư (Sử dụng)</h3><span class="close" onclick="closeModal('modal-xuat')">&times;</span></div>
        <div class="popup-content">
            <form method="POST">
                <input type="hidden" name="action" value="xuat_vattu">
                <div style="display:flex; gap:15px; background: #f9f9f9; padding: 15px; border-radius: 5px; margin-bottom: 20px;">
                    <div style="flex:1;">
                        <label>Sử dụng cho Mùa vụ (*)</label>
                        <select name="id_mua_vu" required style="width: 100%;">
                            <option value="" disabled selected>-- Chọn mùa vụ --</option>
                            <?php foreach($activeSeasons as $season): ?>
                                <option value="<?= $season->IDMuavu ?>"><?= e($season->tenmuavu) ?> (<?= e($season->trangthai) ?>)</option>
                            <?php endforeach; ?>
                        </select>
                        <?php if(empty($activeSeasons)): ?><small style="color:red; display:block; margin-top:5px;">Cần tạo Mùa vụ hoạt động trước.</small><?php endif; ?>
                    </div>
                    <div style="flex:1;">
                        <label>Lý do / Công việc (*)</label>
                        <input type="text" name="ly_do" required placeholder="VD: Bón phân..." style="width: 100%;">
                    </div>
                </div>
                <label style="font-weight: bold; margin-bottom: 10px; display: block;">Danh sách vật tư:</label>
                <table style="width:100%; border-collapse: collapse;" id="tbl-xuat-vattu">
                    <tr style="background:#eee; text-align:left;">
                        <th style="padding:8px;">Tên vật tư (Tồn kho)</th>
                        <th style="width:150px; padding:8px;">Số lượng xuất</th>
                        <th style="width:40px;"></th>
                    </tr>
                    <tr class="item-row-xuat" style="border-bottom: 1px solid #f0f0f0;">
                        <td style="padding: 8px;">
                            <select name="id_vattu[]" required style="width:100%; padding: 8px;" onchange="capNhatGoiY(this)">
                                <option value="" disabled selected>-- Chọn vật tư --</option>
                                <?php foreach($kho as $item): $info = getVatTuInfo($item->IDVattu, $allVatTu); if(!$info) continue; ?>
                                    <option value="<?= $item->IDVattu ?>" data-max="<?= $item->SoLuongTon ?>" data-dvt="<?= $info->donvi_tinh ?>">
                                        <?= e($info->ten_vattu) ?> (Tồn: <?= number_format($item->SoLuongTon) ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </td>
                        <td style="padding: 8px;">
                            <input type="number" name="so_luong[]" min="0.01" step="0.01" required placeholder="SL" style="width:100%;">
                            <small class="goiY" style="color:#666; font-size:0.8rem; display:block; margin-top:2px;"></small>
                        </td>
                        <td style="text-align:center;">
                            <i class="fa-solid fa-trash-can text-error" onclick="removeTableRow(this, 'item-row-xuat')" style="cursor:pointer;" title="Xóa dòng"></i>
                        </td>
                    </tr>
                </table>
                <div style="margin-top:10px;">
                    <button type="button" class="btn-add-new" onclick="addTableRow('tbl-xuat-vattu', 'item-row-xuat')" style="padding:6px 12px; font-size:0.85rem; background:#2196F3;"><i class="fa-solid fa-plus"></i> Thêm dòng</button>
                </div>
                <div class="form-actions-btn" style="margin-top: 25px; border-top: 1px solid #eee; padding-top: 15px;">
                    <button type="button" class="btn-cancel" onclick="closeModal('modal-xuat')">Hủy bỏ</button>
                    <button type="submit" class="btn-submit">Xác nhận Xuất kho</button>
                </div>
            </form>
        </div>
    </div>
</div>
<script>
    function capNhatGoiY(select) {
        const option = select.options[select.selectedIndex];
        const row = select.closest('tr');
        const hint = row.querySelector('.goiY');
        if (option && option.dataset.max) {
            hint.innerHTML = `Tối đa: <b>${option.dataset.max}</b> ${option.dataset.dvt}`;
        } else {
            hint.innerText = '';
        }
    }
</script>