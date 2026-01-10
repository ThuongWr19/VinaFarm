<?php
$lichSuNhap = VatTuDao::getLichSuNhap($pdo, $currentFarmID, $search);
?>
<style>.farm-table { width: 100%; border-collapse: collapse; background: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 5px rgba(0,0,0,0.05); border: 1px solid #eee; margin-top: 10px; } .farm-table thead th { background: #f8f9fa; color: var(--main); padding: 12px 15px; text-align: left; font-weight: 700; border-bottom: 2px solid #eee; white-space: nowrap; } .farm-table tbody td { padding: 12px 15px; border-bottom: 1px solid #eee; vertical-align: middle; color: var(--sub); } .farm-table tbody tr:hover { background-color: #fafafa; }</style>

<div class="toolbar" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
    <h3>Lịch sử Nhập Vật Tư</h3>
    <div class="search-wrapper">
        <form method="GET" action="">
            <input type="hidden" name="tab" value="lichsunhap">
            <i class="fa-solid fa-magnifying-glass search-icon-pos"></i>
            <input type="text" name="search" class="search-input" value="<?= htmlspecialchars($_GET['search'] ?? '') ?>" placeholder="Tìm phiếu...">
        </form>
    </div>
</div>

<div style="overflow-x:auto;">
    <table class="farm-table">
        <thead>
            <tr><th>Ngày</th><th>Vật tư</th><th>Số lượng</th><th>Đơn giá</th><th>Tổng chi</th><th>Ghi chú</th><th></th></tr>
        </thead>
        <tbody>
            <?php foreach ($lichSuNhap as $p): ?>
            <tr>
                <td><?= date('d/m/Y', strtotime($p->ngaynhap)) ?></td>
                <td><?= htmlspecialchars($p->ten_vattu) ?></td>
                <td><?= number_format($p->soluong, 1) ?> <?= $p->donvi_tinh ?></td>
                <td><?= number_format($p->dongia) ?></td>
                <td style="color:red; font-weight:bold"><?= number_format($p->tongtien) ?></td>
                <td><?= htmlspecialchars($p->ghichu) ?></td>
                <td>
                    <form method="POST" action="" onsubmit="showGlobalConfirm(event, 'Xóa phiếu nhập này sẽ:\n- TRỪ <?= number_format($p->soluong, 1) ?> trong kho.\n- Hủy chi phí <?= number_format($p->tongtien) ?>đ.\nTiếp tục?')">
                        <input type="hidden" name="action" value="delete_phieunhap">
                        <input type="hidden" name="id" value="<?= $p->IDPhieunhapvt ?>">
                        <button class="button btn-delete"><i class="fas fa-trash"></i></button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>