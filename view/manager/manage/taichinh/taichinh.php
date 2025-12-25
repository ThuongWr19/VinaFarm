<?php
require_once __DIR__ . "/../../../../app/daos/TaiChinh_dao.php";

$data = TaiChinhDao::getDuLieuTaiChinh($pdo, $currentFarmID);

$tongThu = 0;
$tongChi = 0;
foreach ($data as $d) {
  if ($d['loaiphieu'] == 'Thu')
    $tongThu += $d['sotien'];
  else
    $tongChi += $d['sotien'];
}
$loiNhuan = $tongThu - $tongChi;
$loiNhuanClass = $loiNhuan >= 0 ? 'loinhuan-duong' : 'loinhuan-am';
?>

<div id="manage-area-page">
    <?php display_flash_message(); ?>
    
    <div class="toolbar">
        <div>
            <span style="color: #666;"> Lợi nhuận ròng: 
                <span class="profit-text <?php echo $loiNhuanClass; ?>">
                    <?php echo number_format($loiNhuan); ?> đ 
                </span>
            </span>
        </div>

        <div class="search-wrapper">
            <i class="fa-solid fa-magnifying-glass search-icon-pos"></i>
            <input type="text" class="search-input" onkeyup="globalSearch(this)" placeholder="Tìm phiếu thu/chi...">
        </div>
        <button class="btn-add-new" onclick="openModal('modal-add-phieu')">
            <i class="fa-solid fa-pen-to-square"></i> Lập phiếu Thu/Chi 
        </button>
    </div>

    <div class="table-container">
        <table class="taichinh-table">
            <thead>
                <tr>
                    <th class="col-date">Ngày</th>
                    <th class="col-type">Phân loại</th>
                    <th class="col-desc">Diễn giải</th>
                    <th class="col-target">Đối tượng</th>
                    <th class="col-amount">Số tiền</th>
                    <th class="col-action">Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($data)): ?>
                  <tr>
                      <td colspan="6" class="empty-row">Chưa có dữ liệu tài chính.</td>
                  </tr>
                <?php else: ?>
                  <?php foreach ($data as $item): ?>
                    <?php 
                        $badgeClass = $item['loaiphieu'] == 'Thu' ? 'badge-thu' : 'badge-chi';
                        $amountClass = $item['loaiphieu'] == 'Thu' ? 'amount-plus' : 'amount-minus';
                        $sign = $item['loaiphieu'] == 'Thu' ? '+' : '-';
                    ?>
                    <tr>
                        <td><?php echo date('d/m/Y', strtotime($item['ngay'])); ?></td>
                        <td>
                            <span class="status-badge taichinh-badge <?php echo $badgeClass; ?>">
                                <?php echo $item['phanloai']; ?>
                            </span>
                        </td>
                        <td>
                            <?php echo e($item['lydo']); ?>
                        </td>
                        <td class="cell-target">
                            <?php echo !empty($item['nguoi_lien_quan']) ? e($item['nguoi_lien_quan']) : '-'; ?>
                        </td>
                        <td class="cell-amount <?php echo $amountClass; ?>">
                            <?php echo $sign; ?> <?php echo number_format($item['sotien']); ?> đ
                        </td>
                        <td class="cell-action">
                            <button type="button" class="button btn-edit" onclick="openEditModal(this)" 
                                data-id="<?php echo $item['id']; ?>" 
                                data-date="<?php echo $item['ngay']; ?>" 
                                data-type="<?php echo $item['loaiphieu']; ?>"
                                data-category="<?php echo e($item['phanloai']); ?>" 
                                data-amount="<?php echo $item['sotien']; ?>" 
                                data-reason="<?php echo e($item['lydo']); ?>" 
                                data-person="<?php echo e($item['nguoi_lien_quan']); ?>" 
                                title="Sửa phiếu">
                                <i class="fa-solid fa-pen"></i>
                            </button>
                            <button type="button" class="button btn-delete" onclick="openDeleteModal('<?php echo $item['id']; ?>', '<?php echo $item['phanloai']; ?>')" title="Xóa phiếu này">
                                <i class="fa-solid fa-trash-can" style="font-size: 1.1rem;"></i>
                            </button>
                        </td>
                    </tr>
                  <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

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
</div>

<script>
    function openModal(id) { document.getElementById(id).classList.add('show'); }
    function closeModal(id) { document.getElementById(id).classList.remove('show'); }

    function openEditModal(btn) {
        const id = btn.dataset.id;
        const date = btn.dataset.date;
        const category = btn.dataset.category;
        const type = btn.dataset.type;
        const amount = btn.dataset.amount;
        const reason = btn.dataset.reason;
        const person = btn.dataset.person;

        document.getElementById('edit-id').value = id;
        document.getElementById('edit-date').value = date;
        document.getElementById('edit-type').value = type;
        document.getElementById('edit-category').value = category;
        document.getElementById('edit-amount').value = amount;
        document.getElementById('edit-reason').value = reason;
        document.getElementById('edit-person').value = person;

        openModal('modal-edit-phieu');
    }

    function openDeleteModal(id, type) {
        document.getElementById('delete-id').value = id;
        document.getElementById('delete-type').value = type;
        openModal('modal-delete');
    }

    window.onclick = function (e) {
        if (e.target.classList.contains('overlay-css')) {
            e.target.classList.remove('show');
        }
    }
</script>