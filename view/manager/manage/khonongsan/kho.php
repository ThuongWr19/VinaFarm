<?php
require_once __DIR__ . '/../../../../app/daos/Kho_NongSan_dao.php';
require_once __DIR__ . '/../../../../app/daos/NongSan_dao.php'; 
// --- MỚI: Import DAO Đơn đặt hàng ---
require_once __DIR__ . '/../../../../app/daos/DonDatHang_dao.php'; 

$currentFarmID = $_SESSION["currentFarmID"] ?? null;
$tab = $_GET['tab'] ?? 'kho';
$allNongSan = NongSanDao::getAll($pdo);

$kho = [];
if ($currentFarmID) {
    $kho = Kho_NongSanDao::getInStockByNongTraiId($pdo, $currentFarmID);
}
?>

<style>
    .view-mode-group { display: inline-flex; gap: 5px; background: #fff; padding: 4px; border-radius: 6px; border: 1px solid #ddd; margin-right: 15px; vertical-align: middle; }
    .btn-mode { background: transparent; border: none; padding: 6px 12px; cursor: pointer; border-radius: 4px; color: #666; font-size: 1rem; transition: all 0.2s; }
    .btn-mode:hover { background: #f0f0f0; color: var(--main); }
    .btn-mode.active { background: var(--main); color: #fff; }
    .farm-table { width: 100%; border-collapse: collapse; background: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 5px rgba(0,0,0,0.05); border: 1px solid #eee; margin-top: 10px; }
    .farm-table thead th { background: #f8f9fa; color: var(--main); padding: 12px 15px; text-align: left; font-weight: 700; border-bottom: 2px solid #eee; white-space: nowrap; }
    .farm-table tbody td { padding: 12px 15px; border-bottom: 1px solid #eee; vertical-align: middle; color: var(--sub); }
    .farm-table tbody tr:hover { background-color: #fafafa; }
    
    .tab { overflow: hidden; border-bottom: 2px solid #eee; margin-bottom: 20px; display: flex; gap: 10px; flex-wrap: wrap; }
    .tab button { background-color: inherit; float: left; border: none; outline: none; cursor: pointer; padding: 10px 15px; transition: 0.3s; font-size: 16px; color: #666; font-weight: 500; border-bottom: 3px solid transparent; }
    .tab button:hover { color: var(--main); }
    .tab button.active { color: var(--main); border-bottom: 3px solid var(--main); }
    
    .badge-status { padding: 4px 8px; border-radius: 12px; font-size: 0.85rem; font-weight: 500; }
    .status-wait { background: #fff3cd; color: #856404; }
    .status-done { background: #d4edda; color: #155724; }
    .status-cancel { background: #f8d7da; color: #721c24; }
</style>

<div id="manage-area-page">
    <?php display_flash_message(); ?>
    
    <div class="tab">
        <button class="tablinks <?php echo ($tab === 'kho') ? 'active' : ''; ?>" onclick="location.href='?tab=kho'">
            <i class="fa-solid fa-warehouse"></i> Kho & Tiêu Thụ
        </button>
        <button class="tablinks <?php echo ($tab === 'dathang') ? 'active' : ''; ?>" onclick="location.href='?tab=dathang'">
            <i class="fa-solid fa-clipboard-list"></i> Đơn Đặt Hàng
        </button>
        <button class="tablinks <?php echo ($tab === 'danhmuc') ? 'active' : ''; ?>" onclick="location.href='?tab=danhmuc'">
            <i class="fa-solid fa-seedling"></i> Danh Mục Nông Sản
        </button>
        <button class="tablinks <?php echo ($tab === 'lichsuxuat') ? 'active' : ''; ?>" onclick="location.href='?tab=lichsuxuat'">
            <i class="fa-solid fa-clock-rotate-left"></i> Lịch sử Xuất
        </button>
        <button class="tablinks <?php echo ($tab === 'lichsunhap') ? 'active' : ''; ?>" onclick="location.href='?tab=lichsunhap'">
            <i class="fa-solid fa-file-import"></i> Lịch sử Nhập
        </button>
    </div>

    <?php if ($tab === 'kho'): ?>
        <div class="toolbar" style="display: flex; justify-content: space-between; align-items: center;">
             <div style="display: flex; align-items: center;">
                 <h3 style="color: var(--main); margin: 0; margin-right: 20px;">Kho Hàng Hiện Tại</h3>
                 <div class="view-mode-group">
                    <button type="button" class="btn-mode" id="btn-card" onclick="switchView('card')"><i class="fa-solid fa-border-all"></i></button>
                    <button type="button" class="btn-mode active" id="btn-table" onclick="switchView('table')"><i class="fa-solid fa-list"></i></button>
                </div>
            </div>
            <div class="search-wrapper">
                <i class="fa-solid fa-magnifying-glass search-icon-pos"></i>
                <input type="text" class="search-input" onkeyup="globalSearch(this)" placeholder="Tìm nông sản...">
            </div>
            <?php if ($currentFarmID): ?>
            <button class="btn-add-new" onclick="openModal('modal-import-nongsan')">
                <i class="fa-solid fa-download"></i> Nhập Kho
            </button>
            <?php endif; ?>
        </div>

        <?php if (!$currentFarmID): ?>
            <div style="text-align:center; padding:30px;">Vui lòng chọn nông trại.</div>
        <?php elseif (empty($kho)): ?>
            <div style="text-align:center; padding:30px; color:#666;">
                <i class="fa-solid fa-wheat-awn" style="font-size:3rem; margin-bottom:10px;"></i>
                <p>Kho nông sản đang trống. Hãy nhập hàng!</p>
            </div>
        <?php else: ?>
            <div class="cards" id="view-card" style="display: none;">
                <?php foreach ($kho as $item): ?>
                <div class="card">
                    <div class="card-icon-wrapper" style="background:#fff3e0; color: #ff9800;">
                        <i class="fa-solid fa-sack-dollar" style="font-size:3rem;"></i>
                    </div>
                    <div class="card-info">
                        <h4 class="card-name"><?php echo e($item['tennongsan']); ?></h4>
                        <span class="status-badge active" style="width:fit-content; margin-bottom:5px;"><?php echo e($item['Loai']); ?></span>
                        <p class="card-detail">
                            <span><i class="fa-solid fa-weight-scale"></i> Tồn kho: 
                                <b style="font-size:1.2rem; color:var(--main);"><?php echo number_format($item['SoLuongTon']); ?> <?php echo e($item['donvitinh']); ?></b>
                            </span>
                            <span><i class="fa-solid fa-location-dot"></i> Vị trí: <?php echo e($item['mota_vitri']); ?></span>
                        </p>
                    </div>
                    <div class="card-footer">
                        <button class="btn-add-new" style="width:100%; justify-content:center; background-color:#ff9800;" 
                            onclick="openSellModal('<?php echo $item['IDNongsan']; ?>', '<?php echo e($item['tennongsan']); ?>', '<?php echo $item['Loai']; ?>', '<?php echo e($item['donvitinh']); ?>', '<?php echo $item['SoLuongTon']; ?>')">
                            <i class="fa-solid fa-cart-shopping"></i> Xuất Bán
                        </button>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <div id="view-table" style="overflow-x:auto;">
                <table class="farm-table">
                    <thead>
                        <tr>
                            <th>Tên nông sản</th>
                            <th>Phân loại</th>
                            <th>Tồn kho</th>
                            <th>ĐVT</th>
                            <th>Vị trí</th>
                            <th style="text-align:center;">Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($kho as $item): ?>
                        <tr>
                            <td><b><?php echo e($item['tennongsan']); ?></b></td>
                            <td><span class="status-badge active"><?php echo e($item['Loai']); ?></span></td>
                            <td style="color:var(--main); font-weight:bold;"><?php echo number_format($item['SoLuongTon']); ?></td>
                            <td><?php echo e($item['donvitinh']); ?></td>
                            <td><?php echo e($item['mota_vitri']); ?></td>
                            <td style="text-align:center;">
                                <button class="btn-add-new" style="background-color:#ff9800; padding: 6px 12px; font-size: 0.8rem;" 
                                    onclick="openSellModal('<?php echo $item['IDNongsan']; ?>', '<?php echo e($item['tennongsan']); ?>', '<?php echo $item['Loai']; ?>', '<?php echo e($item['donvitinh']); ?>', '<?php echo $item['SoLuongTon']; ?>')">
                                    <i class="fa-solid fa-cart-shopping"></i> Xuất Bán
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>

    <?php elseif ($tab === 'dathang'): 
        $orders = DonDatHangDao::getAllByFarm($pdo, $currentFarmID);
    ?>
        <div class="toolbar" style="display: flex; justify-content: space-between; align-items: center;">
             <h3 style="color: var(--main); margin: 0;">Quản Lý Đặt Hàng (Pre-order)</h3>
             
            <div class="search-wrapper">
                <i class="fa-solid fa-magnifying-glass search-icon-pos"></i>
                <input type="text" class="search-input" onkeyup="globalSearch(this)" placeholder="Tìm nông sản...">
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
                                    <input type="hidden" name="action" value="fulfill_preorder">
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
                    <?php endforeach; else: ?>
                        <tr><td colspan="9" style="text-align:center; padding:20px;">Chưa có đơn đặt hàng nào.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    <?php elseif ($tab === 'danhmuc'): ?>
        <div class="toolbar" style="display:flex; justify-content:space-between; align-items:center;">
            <div style="display: flex; align-items: center;">
                <h3 style="color: var(--main); margin: 0; margin-right: 20px;">Định Nghĩa Loại Nông Sản</h3>
            </div>
            <div class="search-wrapper">
                <i class="fa-solid fa-magnifying-glass search-icon-pos"></i>
                <input type="text" class="search-input" onkeyup="globalSearch(this)" placeholder="Tìm nông sản...">
            </div>
            <button class="btn-add-new" onclick="openModal('modal-add-nongsan')">
                <i class="fa-solid fa-plus"></i> Thêm nông sản mới
            </button>
        </div>

        <div id="view-table" style="overflow-x:auto;">
            <table class="farm-table">
                <thead>
                    <tr>
                        <th style="width:50px;">Ảnh</th>
                        <th>Tên nông sản</th>
                        <th>ĐVT</th>
                        <th>Mô tả</th>
                        <th style="text-align:center;">Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($allNongSan as $ns): 
                        $img = !empty($ns->anhDaiDien_URL) ? BASE_PATH. '/public' . $ns->anhDaiDien_URL :  BASE_PATH. '/public/assets/logo.png';
                        $nsID = $ns->IDNongsan ?? $ns->idNongSan ?? $ns->idnongsan ?? 0;
                    ?>
                    <tr>
                        <td><img src="<?= $img ?>" style="width:40px; height:40px; object-fit:cover; border-radius:4px;"></td>
                        <td><b><?= e($ns->tenNongSan) ?></b></td>
                        <td><?= e($ns->donViTinh) ?></td>
                        <td><small><?= e($ns->moTa) ?></small></td>
                        <td style="text-align:center;">
                            <button class="button btn-edit" onclick="openEditNongSan(this)" 
                                data-id="<?php echo $nsID; ?>"
                                data-name="<?php echo e($ns->tenNongSan); ?>"
                                data-dvt="<?php echo e($ns->donViTinh); ?>"
                                data-desc="<?php echo e($ns->moTa); ?>">
                                <i class="fa-solid fa-pen"></i>
                            </button>
                            <button class="button btn-delete" onclick="openDeleteNongSan('<?php echo $nsID; ?>', '<?php echo e($ns->tenNongSan); ?>')">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

    <?php elseif ($tab === 'lichsuxuat'): 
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

    <?php elseif ($tab === 'lichsunhap'): 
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
    <?php endif; ?>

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

    <div id="modal-create-preorder" class="overlay-css">
        <div class="popup">
            <div class="popup-header"><h3>Tạo Đơn Đặt Hàng (Pre-order)</h3><span class="close" onclick="closeModal('modal-create-preorder')">&times;</span></div>
            <div class="popup-content">
                <form method="POST">
                    <input type="hidden" name="action" value="create_preorder">
                    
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

    <div id="modal-add-nongsan" class="overlay-css">
        <div class="popup">
            <div class="popup-header"><h3>Thêm Loại Nông Sản Mới</h3><span class="close" onclick="closeModal('modal-add-nongsan')">&times;</span></div>
            <div class="popup-content">
                <form method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="action" value="them_nongsan">
                    <label>Tên nông sản</label><input type="text" name="ten_nong_san" required placeholder="VD: Cà chua bi...">
                    <label>Đơn vị tính</label><input type="text" name="don_vi_tinh" required placeholder="Kg, Tấn...">
                    <label>Ảnh đại diện</label><input type="file" name="anh_dai_dien">
                    <label>Mô tả</label><textarea name="mo_ta" rows="2"></textarea>
                    <div class="form-actions-btn"><button type="submit" class="btn-submit">Thêm mới</button></div>
                </form>
            </div>
        </div>
    </div>

    <div id="modal-edit-nongsan" class="overlay-css">
        <div class="popup">
            <div class="popup-header"><h3>Sửa Thông Tin Nông Sản</h3><span class="close" onclick="closeModal('modal-edit-nongsan')">&times;</span></div>
            <div class="popup-content">
                <form method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="action" value="edit_nongsan">
                    <input type="hidden" name="id" id="edit-ns-id">
                    <label>Tên nông sản</label><input type="text" name="ten_nong_san" id="edit-ns-name" required>
                    <label>Đơn vị tính</label><input type="text" name="don_vi_tinh" id="edit-ns-dvt" required>
                    <label>Ảnh đại diện (Chọn nếu thay đổi)</label><input type="file" name="anh_dai_dien">
                    <label>Mô tả</label><textarea name="mo_ta" id="edit-ns-desc" rows="2"></textarea>
                    <div class="form-actions-btn"><button type="submit" class="btn-submit">Lưu thay đổi</button></div>
                </form>
            </div>
        </div>
    </div>

    <div id="modal-delete-nongsan" class="overlay-css">
        <div class="popup">
            <div class="popup-header"><h3 style="color:var(--error);">Xóa Nông Sản</h3><span class="close" onclick="closeModal('modal-delete-nongsan')">&times;</span></div>
            <div class="popup-content">
                <p>Bạn có chắc muốn xóa <b id="delete-ns-name"></b>? Dữ liệu tồn kho và mùa vụ cũ có thể bị ảnh hưởng.</p>
                <form method="POST">
                    <input type="hidden" name="action" value="delete_nongsan">
                    <input type="hidden" name="id" id="delete-ns-id">
                    <div class="form-actions-btn">
                        <button type="button" class="btn-cancel" onclick="closeModal('modal-delete-nongsan')">Hủy</button>
                        <button type="submit" class="btn-delete-confirm">Xóa</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div id="modal-global-confirm" class="overlay-css">
    <div class="popup" style="max-width: 450px;">
        <div class="popup-header">
            <h3 style="color: #dc3545; display: flex; align-items: center; gap: 10px;">
                <i class="fas fa-exclamation-triangle"></i> Xác nhận hành động
            </h3>
            <span class="close" onclick="closeGlobalConfirm()">&times;</span>
        </div>
        <div class="popup-content">
            <p id="global-confirm-msg" style="font-size: 1rem; color: #555; white-space: pre-line; line-height: 1.5;"></p>
            
            <div class="form-actions-btn">
                <button type="button" class="btn-cancel" onclick="closeGlobalConfirm()">Hủy bỏ</button>
                <button type="button" class="btn-delete-confirm" onclick="submitGlobalForm()">Đồng ý</button>
            </div>
        </div>
    </div>
</div>

<div id="modal-edit-preorder" class="overlay-css">
        <div class="popup">
            <div class="popup-header"><h3>Cập Nhật Đơn Hàng</h3><span class="close" onclick="closeModal('modal-edit-preorder')">&times;</span></div>
            <div class="popup-content">
                <form method="POST">
                    <input type="hidden" name="action" value="edit_preorder">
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

<script>
    function switchView(mode) {
        const cardView = document.getElementById('view-card');
        const tableView = document.getElementById('view-table');
        const btnCard = document.getElementById('btn-card');
        const btnTable = document.getElementById('btn-table');
        if (mode === 'card') {
            if(cardView) cardView.style.display = '';
            if(tableView) tableView.style.display = 'none';
            if(btnCard) btnCard.classList.add('active');
            if(btnTable) btnTable.classList.remove('active');
        } else {
            if(cardView) cardView.style.display = 'none';
            if(tableView) tableView.style.display = 'block';
            if(btnCard) btnCard.classList.remove('active');
            if(btnTable) btnTable.classList.add('active');
        }
    }

    function openModal(id){ document.getElementById(id).classList.add('show'); }
    function closeModal(id){ document.getElementById(id).classList.remove('show'); }

    function openSellModal(id, name, loai, dvt, maxQty) {
        document.getElementById('ban-id').value = id;
        document.getElementById('ban-loai').value = loai;
        document.getElementById('ban-name').innerText = name;
        document.getElementById('ban-loai-display').innerText = loai;
        document.getElementById('ban-toida').innerText = new Intl.NumberFormat('vi-VN').format(maxQty);
        document.getElementById('ban-dvt').innerText = dvt;
        document.getElementById('ban-qty').max = maxQty;
        openModal('modal-ban');
    }

    function openEditNongSan(btn) {
        document.getElementById('edit-ns-id').value = btn.dataset.id;
        document.getElementById('edit-ns-name').value = btn.dataset.name;
        document.getElementById('edit-ns-dvt').value = btn.dataset.dvt;
        document.getElementById('edit-ns-desc').value = btn.dataset.desc;
        openModal('modal-edit-nongsan');
    }

    function openDeleteNongSan(id, name) {
        document.getElementById('delete-ns-id').value = id;
        document.getElementById('delete-ns-name').innerText = name;
        openModal('modal-delete-nongsan');
    }
    
    window.onclick = function(e) {
        if (e.target.classList.contains('overlay-css')) {
            e.target.classList.remove('show');
        }
    }

    function calcTotal() {
        const q = parseFloat(document.getElementById('ban-qty').value) || 0;
        const p = parseFloat(document.getElementById('ban-price').value) || 0;
        const total = q * p;
        document.getElementById('ban-total-preview').value = new Intl.NumberFormat('vi-VN').format(total) + ' đ';
        const depositInput = document.getElementById('ban-deposit');
        if (document.activeElement !== depositInput) {
            depositInput.value = total;
        }
    }
    // Biến lưu trữ form đang cần submit
    let formToSubmit = null;

    // Hàm gọi khi nhấn nút Xóa
    function showGlobalConfirm(event, message) {
        event.preventDefault(); // Ngăn form submit ngay lập tức
        formToSubmit = event.target; // Lưu lại form đó
        
        // Gán nội dung thông báo vào modal
        document.getElementById('global-confirm-msg').innerText = message;
        
        // Hiển thị modal
        document.getElementById('modal-global-confirm').classList.add('show');
    }

    // Hàm gọi khi nhấn "Đồng ý" trong modal
    function submitGlobalForm() {
        if (formToSubmit) {
            formToSubmit.submit();
        }
    }
    function closeGlobalConfirm() {
        document.getElementById('modal-global-confirm').classList.remove('show');
        formToSubmit = null;
    }

    function openEditPreorder(id, idNongSan, loai, khach, soluong, dongia, coc, ngaygiao, ghichu) {
        document.getElementById('edit-po-id').value = id;
        document.getElementById('edit-po-nongsan').value = idNongSan;
        document.getElementById('edit-po-loai').value = loai;
        document.getElementById('edit-po-khach').value = khach;
        document.getElementById('edit-po-soluong').value = soluong;
        document.getElementById('edit-po-dongia').value = dongia;
        document.getElementById('edit-po-tiencoc').value = coc;
        document.getElementById('edit-po-ngaygiao').value = ngaygiao;
        document.getElementById('edit-po-ghichu').value = ghichu;
        openModal('modal-edit-preorder');
    }
</script>