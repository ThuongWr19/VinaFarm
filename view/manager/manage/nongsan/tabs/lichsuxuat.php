<?php
$lichSuXuat = Kho_NongSanDao::getLichSuXuatHang($pdo, $currentFarmID);
?>
<div class="toolbar" style="display: flex; justify-content: space-between; align-items: center;">
    <h3 style="color: var(--main); margin: 0;">Nhật Ký Xuất Hàng</h3>
    <div class="search-wrapper">
        <i class="fa-solid fa-magnifying-glass search-icon-pos"></i>
        <input type="text" id="searchXuat" class="search-input" onkeyup="searchTable('searchXuat', 'tableXuat')" placeholder="Tìm lịch sử xuất...">
    </div>
</div>

<table class="farm-table" id="tableXuat">
    <thead>
        <tr>
            <th>Ngày xuất</th>
            <th>Nông sản</th>
            <th>Loại</th>
            <th>Số lượng</th>
            <th>Đơn giá</th>
            <th>Thành tiền</th>
            <th>Ghi chú</th>
            <th>Trạng thái</th>
            <th>Hành động</th>
        </tr>
    </thead>
    <tbody>
        <?php if(!empty($lichSuXuat)): foreach ($lichSuXuat as $phieu): ?>
        <tr>
            <td><?= date('d/m/Y', strtotime($phieu->ngayxuat)) ?></td>
            <td><b><?= e($phieu->tennongsan) ?></b></td>
            <td><?= e($phieu->loai ?? '-') ?></td>
            <td><?= number_format($phieu->soluong, 1) ?> <?= $phieu->donvitinh ?></td>
            <td><?= number_format($phieu->dongia) ?> đ</td>
            <td style="color:green; font-weight:bold"><?= number_format($phieu->tongtien) ?> đ</td>
            <td><?= e($phieu->ghichu) ?></td>
            <td>
                <span class="status-badge" style="color: <?= $phieu->trangthaithanhtoan == 'Đã thanh toán' ? '#e6f7ed' : '#fff3cd' ?>; color: <?= $phieu->trangthaithanhtoan == 'Đã thanh toán' ? '#00b894' : '#856404' ?>">
                    <?= $phieu->trangthaithanhtoan ?>
                </span>
            </td>
            <td>
                <form method="POST" action="" 
                    onsubmit="showGlobalConfirm(event, 'CẢNH BÁO: Bạn có chắc muốn xóa phiếu này?\n\n- Kho sẽ được CỘNG LẠI <?= number_format($phieu->soluong, 1) ?> <?= $phieu->donvitinh ?>.\n- Doanh thu <?= number_format($phieu->dathanhtoan) ?>đ sẽ bị HỦY.\n\nHành động này không thể hoàn tác!')">
                    
                    <input type="hidden" name="action" value="delete_phieuxuat">
                    <input type="hidden" name="id" value="<?= $phieu->IDPhieuxuatns ?>">
                    <button type="submit" class="button btn-delete" title="Xóa phiếu & Hoàn kho">
                        <i class="fas fa-trash"></i> Xóa
                    </button>
                </form>
            </td>
        </tr>
        <?php endforeach; else: ?>
            <tr><td colspan="9" style="text-align:center; padding:20px;">Chưa có dữ liệu.</td></tr>
        <?php endif; ?>
    </tbody>
</table>