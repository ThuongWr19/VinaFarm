<?php
$search = $_GET['search'] ?? '';
$orders = DonDatHangDao::getAllByFarm($pdo, $currentFarmID, $search);
?>
<div class="toolbar" style="display: flex; justify-content: space-between; align-items: center;">
        <h3 style="color: var(--main); margin: 0;">Quản Lý Đặt Hàng (Pre-order)</h3>
        
        <div class="search-wrapper">
            <form method="GET">
            <i class="fa-solid fa-magnifying-glass search-icon-pos"></i>
            <input type="hidden" name="tab" value="dathang">
            <input type="text" name="search" class="search-input" value="<?= htmlspecialchars($search) ?>" placeholder="Tìm khách hàng, đơn hàng...">
        </form>
    </div>
        
        <button class="btn-add-new" onclick="openModal('modal-create-preorder')">
        <i class="fa-solid fa-plus"></i> Tạo Đơn Mới
    </button>
</div>

<div style="overflow-x:auto;">
    <table class="farm-table">
        <thead>
            <tr>
                <th>Ngày đặt</th>
                <th>Khách hàng</th>
                <th>Nông sản</th>
                <th>Số lượng</th>
                <th>Đơn giá</th>
                <th>Đã cọc</th>
                <th>Ngày giao (DK)</th>
                <th>Trạng thái</th>
                <th style="text-align:center;">Hành động</th>
            </tr>
        </thead>
        <tbody>
            <?php if(!empty($orders)): foreach ($orders as $order): 
                $tongTien = $order->SoLuong * $order->DonGia;
                $conThieu = $tongTien - $order->DaCoc;
            ?>
            <tr>
                <td><?= date('d/m/Y', strtotime($order->NgayDat)) ?></td>
                <td>
                    <b><?= e($order->NguoiMua) ?></b><br>
                    <small><?= e($order->GhiChu) ?></small>
                </td>
                <td><?= e($order->tennongsan) ?> <br> <small>(<?= $order->Loai ?>)</small></td>
                <td><?= number_format($order->SoLuong) ?> <?= $order->donvitinh ?></td>
                <td><?= number_format($order->DonGia) ?></td>
                <td style="color:var(--main)"><?= number_format($order->DaCoc) ?></td>
                <td><?= $order->NgayGiaoDuKien ? date('d/m/Y', strtotime($order->NgayGiaoDuKien)) : '-' ?></td>
                <td>
                    <?php 
                        $statusClass = 'status-wait';
                        if($order->TrangThai == 'Đã giao') $statusClass = 'status-done';
                        if($order->TrangThai == 'Đã hủy') $statusClass = 'status-cancel';
                    ?>
                    <span class="badge-status <?= $statusClass ?>"><?= $order->TrangThai ?></span>
                </td>
                <td style="text-align:center; white-space:nowrap;">
                    <?php if($order->TrangThai == 'Chờ giao'): ?>
                        <form method="POST" action="" style="display:inline-block;"
                            onsubmit="showGlobalConfirm(event, 'XÁC NHẬN TRẢ HÀNG?\n\n- Khách: <?= e($order->NguoiMua) ?>\n- SL: <?= number_format($order->SoLuong) ?> <?= $order->donvitinh ?>\n- Tổng tiền: <?= number_format($tongTien) ?> đ\n- Đã cọc: <?= number_format($order->DaCoc) ?> đ\n\n-> Cần thu thêm: <?= number_format($conThieu) ?> đ\n\nHệ thống sẽ TRỪ KHO và tạo phiếu xuất ngay lập tức.')">
                            <input type="hidden" name="action" value="giao_donhang">
                            <input type="hidden" name="id_donhang" value="<?= $order->IDDonHang ?>">
                            <button type="submit" class="button btn-edit" title="Trả hàng (Xuất kho)" style="background:#28a745; border:none;">
                                <i class="fa-solid fa-check"></i>
                            </button>
                        </form>

                        <button class="button btn-edit" onclick="openEditPreorder(
                            '<?= $order->IDDonHang ?>', 
                            '<?= $order->IDNongsan ?>', 
                            '<?= e($order->Loai) ?>', 
                            '<?= e($order->NguoiMua) ?>', 
                            '<?= $order->SoLuong ?>', 
                            '<?= $order->DonGia ?>', 
                            '<?= $order->DaCoc ?>', 
                            '<?= $order->NgayGiaoDuKien ?>', 
                            '<?= e($order->GhiChu) ?>'
                        )" title="Sửa đơn">
                            <i class="fa-solid fa-pen"></i>
                        </button>

                        <form method="POST" action="" style="display:inline-block;"
                            onsubmit="showGlobalConfirm(event, 'Bạn có chắc muốn xóa đơn hàng của <?= e($order->NguoiMua) ?> không?\n\nLưu ý: Nếu đã thu tiền cọc, bạn cần xử lý hoàn tiền thủ công trong mục Tài chính.')">
                            <input type="hidden" name="action" value="delete_preorder">
                            <input type="hidden" name="id" value="<?= $order->IDDonHang ?>">
                            <button type="submit" class="button btn-delete" title="Xóa đơn">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </form>
                    <?php else: ?>
                        <span style="color:#aaa;"><i class="fa-solid fa-lock"></i> Đã khóa</span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; 
            else: ?>
                <tr><td colspan="9" style="text-align:center; padding:20px;">Chưa có đơn đặt hàng nào.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>