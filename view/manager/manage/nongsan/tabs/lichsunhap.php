<?php
$lichSuNhap = Kho_NongSanDao::getLichSuNhapHang($pdo, $currentFarmID);
?>
<div class="toolbar" style="display: flex; justify-content: space-between; align-items: center;">
    <h3 style="color: var(--main); margin: 0;">Nhật Ký Nhập Kho</h3>
    <div class="search-wrapper">
        <i class="fa-solid fa-magnifying-glass search-icon-pos"></i>
        <input type="text" id="searchNhap" class="search-input" onkeyup="searchTable('searchNhap', 'tableNhap')" placeholder="Tìm lịch sử nhập...">
    </div>
</div>

<table class="farm-table" id="tableNhap">
    <thead>
        <tr>
            <th>Ngày nhập</th>
            <th>Nông sản</th>
            <th>Loại</th>
            <th>Số lượng</th>
            <th>Ghi chú</th>
            <th style="text-align:center;">Hành động</th>
        </tr>
    </thead>
    <tbody>
        <?php if(!empty($lichSuNhap)): foreach ($lichSuNhap as $p): ?>
        <tr>
            <td><?= date('d/m/Y', strtotime($p->ngaynhap)) ?></td>
            <td><b><?= e($p->tennongsan) ?></b></td>
            <td><span class="status-badge active"><?= e($p->loai) ?></span></td>
            <td style="color:green; font-weight:bold">+ <?= number_format($p->soluong, 1) ?> <?= $p->donvitinh ?></td>
            <td><?= e($p->ghichu) ?></td>
            <td style="text-align:center;">
                <form method="POST" action="" 
                    onsubmit="showGlobalConfirm(event, 'CẢNH BÁO: Hoàn tác nhập kho?\n\n- Kho sẽ bị TRỪ <?= number_format($p->soluong, 1) ?> <?= $p->donvitinh ?>.\n\nChỉ thực hiện được nếu số lượng tồn kho còn đủ.')">

                    <input type="hidden" name="action" value="delete_phieunhap">
                    <input type="hidden" name="id" value="<?= $p->IDPhieunhapns ?>">
                    <button type="submit" class="button btn-delete" title="Hoàn tác / Xóa phiếu">
                        <i class="fas fa-trash"></i> Xóa
                    </button>
                </form>
            </td>
        </tr>
        <?php endforeach; else: ?>
            <tr><td colspan="6" style="text-align:center; padding:20px;">Chưa có dữ liệu nhập.</td></tr>
        <?php endif; ?>
    </tbody>
</table>