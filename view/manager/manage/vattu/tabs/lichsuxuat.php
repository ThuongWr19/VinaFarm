<?php
$lichSuXuat = VatTuDao::getLichSuXuat($pdo, $currentFarmID, $search);
?>
<style>.farm-table { width: 100%; border-collapse: collapse; background: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 5px rgba(0,0,0,0.05); border: 1px solid #eee; margin-top: 10px; } .farm-table thead th { background: #f8f9fa; color: var(--main); padding: 12px 15px; text-align: left; font-weight: 700; border-bottom: 2px solid #eee; white-space: nowrap; } .farm-table tbody td { padding: 12px 15px; border-bottom: 1px solid #eee; vertical-align: middle; color: var(--sub); } .farm-table tbody tr:hover { background-color: #fafafa; }</style>

<div class="toolbar" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
    <h3>Lịch sử Xuất Kho (Sử dụng)</h3>
    <div class="search-wrapper">
        <form method="GET" action="">
            <input type="hidden" name="tab" value="lichsuxuat">
            <i class="fa-solid fa-magnifying-glass search-icon-pos"></i>
            <input type="text" name="search" class="search-input" value="<?= htmlspecialchars($_GET['search'] ?? '') ?>" placeholder="Tìm phiếu...">
        </form>
    </div>
</div>

<div style="overflow-x:auto;">
    <table class="farm-table">
        <thead>
            <tr><th>Ngày xuất</th><th>Vật tư</th><th>Số lượng xuất</th><th>Ghi chú / Mục đích</th><th></th></tr>
        </thead>
        <tbody>
            <?php if (empty($lichSuXuat)): ?>
                <tr><td colspan="5" style="text-align:center; padding: 20px;">Chưa có dữ liệu xuất kho.</td></tr>
            <?php else: ?>
                <?php foreach ($lichSuXuat as $x): ?>
                <tr>
                    <td><?= date('d/m/Y', strtotime($x->ngayxuat)) ?></td>
                    <td><?= htmlspecialchars($x->ten_vattu) ?></td>
                    <td style="color: #d9534f; font-weight:bold;">- <?= number_format($x->soluong, 1) ?> <?= $x->donvi_tinh ?></td>
                    <td><?= htmlspecialchars($x->ghichu) ?></td>
                    <td style="text-align: center;">
                        <form method="POST" action="" onsubmit="showGlobalConfirm(event, 'Hoàn tác phiếu xuất này sẽ:\n- CỘNG LẠI <?= number_format($x->soluong, 1) ?> vào kho.\nTiếp tục?')">
                            <input type="hidden" name="action" value="delete_phieuxuat">
                            <input type="hidden" name="id" value="<?= $x->IDPhieuxuatvt ?>">
                            <button class="button btn-delete" title="Hoàn tác"><i class="fas fa-undo"></i> Hoàn tác</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>