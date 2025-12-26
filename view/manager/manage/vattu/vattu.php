<?php
require_once __DIR__ . '/../../../../app/daos/VatTuDao.php';
require_once __DIR__ . '/../../../../app/daos/Kho_VatTu_dao.php';

$currentFarmID = $_SESSION["currentFarmID"] ?? null;
$tab = $_GET['tab'] ?? 'kho'; 

$allVatTu = VatTuDao::getAll($pdo); 
$kho = [];
if ($currentFarmID) {
    $kho = Kho_VatTuDao::getAllByNongTraiId($pdo, $currentFarmID);
}

$activeSeasons = [];
if ($currentFarmID) {
    $activeSeasons = MuaVuDao::getAllByNongTraiId($pdo, $currentFarmID);
}

function getVatTuInfo($id, $all) {
    foreach ($all as $v) { if ($v->IDVattu == $id) return $v; }
    return null;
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
</style>

<div id="manage-area-page">
    <?php display_flash_message(); ?>
    
    <div class="tab">
        <button class="tablinks <?php echo ($tab === 'kho') ? 'active' : ''; ?>" onclick="location.href='?tab=kho'">
            <i class="fa-solid fa-warehouse"></i> Kho Vật Tư
        </button>
        <button class="tablinks <?php echo ($tab === 'danhmuc') ? 'active' : ''; ?>" onclick="location.href='?tab=danhmuc'">
            <i class="fa-solid fa-list"></i> Danh Mục Vật Tư
        </button>
        <button class="tablinks <?php echo ($tab === 'lichsunhap') ? 'active' : ''; ?>" onclick="location.href='?tab=lichsunhap'">
            <i class="fa-solid fa-list"></i> Lịch sử nhập
        </button>
        <button class="tablinks <?= $tab == 'lichsuxuat' ? 'active' : '' ?>" onclick="location.href='?tab=lichsuxuat'">
            <i class="fa-solid fa-upload"></i> Lịch sử Xuất
        </button>
    </div>

    <?php if ($tab === 'kho'): ?>
        <?php if (!$currentFarmID): ?>
             <div style="text-align: center; padding: 30px;">Vui lòng chọn nông trại.</div>
        <?php else: ?>
            <div class="toolbar" style="justify-content: space-between; text-align: right; display: flex; align-items: center;">
                 <div class="view-mode-group">
                    <button type="button" class="btn-mode" id="btn-card" onclick="switchView('card')"><i class="fa-solid fa-border-all"></i></button>
                    <button type="button" class="btn-mode active" id="btn-table" onclick="switchView('table')"><i class="fa-solid fa-list"></i></button>
                </div>
                <div class="search-wrapper">
                    <i class="fa-solid fa-magnifying-glass search-icon-pos"></i>
                    <input type="text" class="search-input" onkeyup="globalSearch(this)" placeholder="Tìm vật tư...">
                </div>
                 <div>
                    <button class="btn-add-new" onclick="openModal('modal-nhap')">
                        <i class="fa-solid fa-arrow-down"></i> Nhập kho
                    </button>
                    <button class="btn-add-new" style="background-color: var(--warning); margin-left: 10px;" onclick="openModal('modal-xuat')">
                        <i class="fa-solid fa-arrow-up"></i> Xuất kho
                    </button>
                
                </div>
            </div>

            <div class="cards" id="view-card" style="display: none;">
                <?php foreach ($kho as $item): 
                    $info = getVatTuInfo($item->IDVattu, $allVatTu);
                    if(!$info) continue;
                    $img = !empty($info->anhdaidien_url) ? BASE_PATH. '/public' . $info->anhdaidien_url : BASE_PATH. '/public/assets/logo.png';
                ?>
                <div class="card">
                    <div class="card-icon-wrapper" style="height: 150px; overflow: hidden;">
                         <img src="<?php echo $img; ?>" style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                    <div class="card-info">
                        <h4 class="card-name"><?php echo e($info->ten_vattu); ?></h4>
                        <p class="card-detail">
                            <span><i class="fa-solid fa-box"></i> Tồn kho: <b style="font-size: 1.2rem; color: var(--main);"><?php echo number_format($item->SoLuongTon); ?></b> <?php echo e($info->donvi_tinh); ?></span>
                            <span><i class="fa-solid fa-location-dot"></i> Vị trí: <?php echo e($item->mota_vitri); ?></span>
                            <small style="color: #888;">Cập nhật: <?php echo date('d/m/Y', strtotime($item->ngaycapnhat)); ?></small>
                        </p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <div id="view-table" style="overflow-x:auto;">
                <table class="farm-table">
                    <thead>
                        <tr>
                            <th style="width:50px;">Ảnh</th>
                            <th>Tên vật tư</th>
                            <th>Tồn kho</th>
                            <th>ĐVT</th>
                            <th>Vị trí</th>
                            <th>Ngày cập nhật</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($kho as $item): 
                        $info = getVatTuInfo($item->IDVattu, $allVatTu);
                        if(!$info) continue;
                        $img = !empty($info->anhdaidien_url) ? BASE_PATH. '/public' . $info->anhdaidien_url : BASE_PATH. '/public/assets/logo.png';
                    ?>
                        <tr>
                            <td><img src="<?= $img ?>" style="width:40px; height:40px; object-fit:cover; border-radius:4px;"></td>
                            <td><b><?= e($info->ten_vattu) ?></b></td>
                            <td style="color:var(--main); font-weight:bold;"><?= number_format($item->SoLuongTon) ?></td>
                            <td><?= $info->donvi_tinh ?></td>
                            <td><?= e($item->mota_vitri) ?></td>
                            <td><?= date('d/m/Y', strtotime($item->ngaycapnhat)) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    
    <?php elseif ($tab === 'danhmuc'): ?>
        <div class="toolbar">
             <div class="view-mode-group">
                <button type="button" class="btn-mode" id="btn-card" onclick="switchView('card')"><i class="fa-solid fa-border-all"></i></button>
                <button type="button" class="btn-mode active" id="btn-table" onclick="switchView('table')"><i class="fa-solid fa-list"></i></button>
            </div>
            <div class="search-wrapper" style="margin-right:15px;">
                <i class="fa-solid fa-magnifying-glass search-icon-pos"></i>
                <input type="text" class="search-input" onkeyup="globalSearch(this)" placeholder="Tìm vật tư...">
            </div>
             <button class="btn-add-new" onclick="openModal('modal-add-vattu')">
                <i class="fa-solid fa-plus"></i> Thêm loại mới
            </button>
        </div>

        <div class="cards" id="view-card" style="display: none;">
            <?php foreach ($allVatTu as $vt): 
                $img = !empty($vt->anhdaidien_url) ? BASE_PATH . '/public' . $vt->anhdaidien_url :  BASE_PATH. '/public/assets/logo.png';
            ?>
            <div class="card">
                 <div class="card-icon-wrapper" style="height: 150px;">
                    <img src="<?php echo $img; ?>" style="width: 100%; height: 100%; object-fit: cover;">
                 </div>
                 <div class="card-info">
                    <h4 class="card-name"><?php echo e($vt->ten_vattu); ?></h4>
                    <p style="font-size: 0.9rem; margin-bottom: 5px;"><?php echo e($vt->mota); ?></p>
                    <small>Đơn vị tính: <b><?php echo e($vt->donvi_tinh); ?></b></small>
                 </div>
                 <div class="card-footer"  style="display:flex; justify-content: end;">
                    <div class="card-actions">
                         <button class="button btn-edit" onclick="openEditVattu(this)" 
                            data-id="<?php echo $vt->IDVattu; ?>"
                            data-name="<?php echo e($vt->ten_vattu); ?>"
                            data-dvt="<?php echo e($vt->donvi_tinh); ?>"
                            data-desc="<?php echo e($vt->mota); ?>">
                            <i class="fa-solid fa-pen"></i> Sửa
                         </button>
                         <button class="button btn-delete" onclick="openDeleteModal('<?php echo $vt->IDVattu; ?>', '<?php echo e($vt->ten_vattu); ?>')">
                            <i class="fa-solid fa-trash"></i> Xóa
                         </button>
                    </div>
                 </div>
            </div>
            <?php endforeach; ?>
        </div>

        <div id="view-table" style="overflow-x:auto;">
            <table class="farm-table">
                <thead>
                    <tr>
                        <th style="width:50px;">Ảnh</th>
                        <th>Tên vật tư</th>
                        <th>ĐVT</th>
                        <th>Mô tả</th>
                        <th style="text-align:center;">Hành động</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($allVatTu as $vt): 
                    $img = !empty($vt->anhdaidien_url) ? BASE_PATH . '/public' . $vt->anhdaidien_url :  BASE_PATH. '/public/assets/logo.png';
                ?>
                    <tr>
                        <td><img src="<?= $img ?>" style="width:40px; height:40px; object-fit:cover; border-radius:4px;"></td>
                        <td><b><?= e($vt->ten_vattu) ?></b></td>
                        <td><?= e($vt->donvi_tinh) ?></td>
                        <td><small><?= e($vt->mota) ?></small></td>
                        <td style="text-align:center;">
                            <button class="button btn-edit" onclick="openEditVattu(this)" 
                                data-id="<?php echo $vt->IDVattu; ?>"
                                data-name="<?php echo e($vt->ten_vattu); ?>"
                                data-dvt="<?php echo e($vt->donvi_tinh); ?>"
                                data-desc="<?php echo e($vt->mota); ?>">
                                <i class="fa-solid fa-pen"></i>
                            </button>
                            <button class="button btn-delete" onclick="openDeleteModal('<?php echo $vt->IDVattu; ?>', '<?php echo e($vt->ten_vattu); ?>')">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>

    <?php elseif (($tab??'') == 'lichsunhap'): 
        require_once __DIR__ . '/../../../../app/daos/VatTuDao.php';
        $lichSuNhap = VatTuDao::getLichSuNhap($pdo, $currentFarmID);
    ?>
        <div class="toolbar" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
            <h3>Lịch sử Nhập Vật Tư</h3>
            <div class="search-wrapper">
                <i class="fa-solid fa-magnifying-glass search-icon-pos"></i>
                <input type="text" id="searchVtNhap" class="search-input" onkeyup="searchTable('searchVtNhap', 'tableVtNhap')" placeholder="Tìm phiếu nhập...">
            </div>
        </div>

        <table class="farm-table" id="tableVtNhap">
            <thead>
                <tr>
                    <th>Ngày</th>
                    <th>Vật tư</th>
                    <th>Số lượng</th>
                    <th>Đơn giá</th>
                    <th>Tổng chi</th>
                    <th>Ghi chú</th>
                    <th></th>
                </tr>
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
                        <form method="POST" action="" 
                            onsubmit="showGlobalConfirm(event, 'Xóa phiếu nhập này sẽ:\n- TRỪ <?= number_format($p->soluong, 1) ?> <?= $p->donvi_tinh ?> trong kho vật tư.\n- Hủy chi phí <?= number_format($p->tongtien) ?>đ bên tài chính.\n\nBạn chắc chắn muốn tiếp tục?')">
                            
                            <input type="hidden" name="action" value="delete_phieunhap">
                            <input type="hidden" name="id" value="<?= $p->IDPhieunhapvt ?>">
                            <button class="btn-delete"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
            <?php elseif ($tab === 'lichsuxuat'): 
        require_once __DIR__ . '/../../../../app/daos/VatTuDao.php';
        $lichSuXuat = VatTuDao::getLichSuXuat($pdo, $currentFarmID);
    ?>
        <div class="toolbar" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
            <h3>Lịch sử Xuất Kho (Sử dụng)</h3>
            <div class="search-wrapper">
                <i class="fa-solid fa-magnifying-glass search-icon-pos"></i>
                <input type="text" id="searchVtXuat" class="search-input" onkeyup="searchTable('searchVtXuat', 'tableVtXuat')" placeholder="Tìm phiếu xuất...">
            </div>
        </div>

        <div style="overflow-x:auto;">
            <table class="farm-table" id="tableVtXuat">
                <thead>
                    <tr>
                        <th>Ngày xuất</th>
                        <th>Vật tư</th>
                        <th>Số lượng xuất</th>
                        <th>Ghi chú / Mục đích</th>
                        <th style="width: 100px; text-align: center;">Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($lichSuXuat)): ?>
                        <tr><td colspan="5" style="text-align:center; padding: 20px;">Chưa có dữ liệu xuất kho.</td></tr>
                    <?php else: ?>
                        <?php foreach ($lichSuXuat as $x): ?>
                        <tr>
                            <td><?= date('d/m/Y', strtotime($x->ngayxuat)) ?></td>
                            <td><?= htmlspecialchars($x->ten_vattu) ?></td>
                            <td style="color: #d9534f; font-weight:bold;">
                                - <?= number_format($x->soluong, 1) ?> <?= $x->donvi_tinh ?>
                            </td>
                            <td><?= htmlspecialchars($x->ghichu) ?></td>
                            <td style="text-align: center;">
                                <form method="POST" action="" 
                                    onsubmit="showGlobalConfirm(event, 'Hoàn tác phiếu xuất này sẽ:\n- CỘNG LẠI <?= number_format($x->soluong, 1) ?> <?= $x->donvi_tinh ?> vào kho.\n\nBạn chắc chắn muốn hoàn tác (xóa phiếu xuất)?')">
                                    
                                    <input type="hidden" name="action" value="delete_phieuxuat">
                                    <input type="hidden" name="id" value="<?= $x->IDPhieuxuatvt ?>">
                                    <button class="btn-delete" title="Hoàn tác / Xóa phiếu"><i class="fas fa-undo"></i> Hoàn tác</button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>

    <div id="modal-nhap" class="overlay-css">
        <div class="popup" style="max-width: 800px;">
            <div class="popup-header"><h3>Nhập Kho Vật Tư</h3><span class="close" onclick="closeModal('modal-nhap')">&times;</span></div>
            <div class="popup-content">
                <form method="POST" id="form-nhap-kho">
                    <input type="hidden" name="action" value="nhap_vattu">
                    <div style="display:grid; grid-template-columns: 1fr 1fr; gap:15px; margin-bottom:10px;">
                        <div>
                            <label>Nhà cung cấp (*)</label>
                            <input type="text" name="nha_cung_cap" required>
                        </div>
                        <div>
                            <label>Ghi chú chung</label>
                            <input type="text" name="ghi_chu">
                        </div>
                    </div>
                    <label>Chi tiết hàng hóa:</label>
                    <div id="list-nhap-vattu">
                        <div class="item-row" style="border-bottom: 1px dashed #ddd; margin-bottom:10px; padding-bottom: 10px">
                            
                            <div style="display:flex; gap:10px; margin-bottom:10px; align-items:center;">
                                <select name="id_vattu[]" required class="form-input-full" style="flex:1;">
                                    <?php foreach($allVatTu as $vt): ?>
                                        <option value="<?php echo $vt->IDVattu; ?>">
                                            <?php echo e($vt->ten_vattu); ?> (<?php echo $vt->donvi_tinh; ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <i class="fa-solid fa-xmark text-error" onclick="removeTableRow(this, 'item-row')" style="cursor:pointer; font-size:1.2rem;"></i>
                            </div>

                            <div style="display:grid; grid-template-columns: 1fr 1fr 1fr; gap:10px;">
                                <div>
                                    <input type="number" name="so_luong[]" placeholder="Số lượng" required class="form-input-full" step="0.01">
                                </div>
                                <div>
                                    <input type="number" name="don_gia[]" placeholder="Đơn giá (VNĐ)" required class="form-input-full">
                                </div>
                                <div>
                                    <input type="text" name="vi_tri[]" placeholder="Vị trí kho" required class="form-input-full">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-10">
                        <button type="button" class="btn-add-new btn-blue" onclick="addTableRow('list-nhap-vattu', 'item-row')">
                            <i class="fa-solid fa-plus"></i> Thêm dòng
                        </button>
                    </div>
                    <div class="form-actions-btn">
                        <button type="button" class="btn-cancel" onclick="closeModal('modal-nhap')">Hủy</button>
                        <button type="submit" class="btn-submit">Lưu Phiếu</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div id="modal-xuat" class="overlay-css">
        <div class="popup" style="max-width: 850px;"> <div class="popup-header">
                <h3>Xuất Kho Vật Tư (Sử dụng)</h3>
                <span class="close" onclick="closeModal('modal-xuat')">&times;</span>
            </div>
            <div class="popup-content">
                <form method="POST" id="form-xuat-kho">
                    <input type="hidden" name="action" value="xuat_vattu">

                    <div style="display:flex; background: #f9f9f9; padding: 15px; border-radius: 5px; margin-bottom: 20px;">
                            <div>
                                <label>Sử dụng cho Mùa vụ (*)</label>
                                <select name="id_mua_vu" required style="width: 100%;">
                                    <option value="" disabled selected>-- Chọn mùa vụ --</option>
                                    <?php foreach($activeSeasons as $season): ?>
                                        <option value="<?php echo $season->IDMuavu; ?>">
                                            <?php echo e($season->tenmuavu); ?> (<?php echo e($season->trangthai); ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <?php if(empty($activeSeasons)): ?>
                                    <small style="color:red; display:block; margin-top:5px;">Cần tạo Mùa vụ đang hoạt động trước.</small>
                                <?php endif; ?>
                            </div>
                            <div>
                                <label>Lý do / Công việc (*)</label>
                                <input type="text" name="ly_do" required placeholder="VD: Bón lót đợt 1, Phun thuốc..." style="width: 100%;">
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
                                        <?php foreach($kho as $item): 
                                            $info = getVatTuInfo($item->IDVattu, $allVatTu);
                                            if(!$info) continue;
                                        ?>
                                            <option value="<?php echo $item->IDVattu; ?>" 
                                                    data-max="<?php echo $item->SoLuongTon; ?>"
                                                    data-dvt="<?php echo $info->donvi_tinh; ?>">
                                                <?php echo e($info->ten_vattu); ?> 
                                                (Tồn: <?php echo number_format($item->SoLuongTon); ?> <?php echo $info->donvi_tinh; ?>)
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </td>
                                <td style="padding: 8px;">
                                    <input type="number" name="so_luong[]" min="0.01" step="0.01" required placeholder="0" style="width:100%;">
                                    <small class="goiY" style="color:#666; font-size:0.8rem; display:block; margin-top:2px;"></small>
                                </td>
                                <td style="text-align:center;">
                                    <i class="fa-solid fa-trash-can" onclick="removeTableRow(this, 'item-row-xuat')" style="color:#f44336; cursor:pointer;" title="Xóa dòng"></i>
                                </td>
                            </tr>
                    </table>

                    <div style="margin-top:10px;">
                        <button type="button" class="btn-add-new" onclick="addTableRow('tbl-xuat-vattu', 'item-row-xuat')" style="padding:6px 12px; font-size:0.85rem; background:#2196F3;">
                            <i class="fa-solid fa-plus"></i> Thêm dòng
                        </button>
                    </div>

                    <div class="form-actions-btn" style="margin-top: 25px; border-top: 1px solid #eee; padding-top: 15px;">
                        <button type="button" class="btn-cancel" onclick="closeModal('modal-xuat')">Hủy bỏ</button>
                        <button type="submit" class="btn-submit">Xác nhận Xuất kho</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div id="modal-add-vattu" class="overlay-css">
        <div class="popup">
            <div class="popup-header"><h3>Thêm Loại Vật Tư Mới</h3><span class="close" onclick="closeModal('modal-add-vattu')">&times;</span></div>
            <div class="popup-content">
                <form method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="action" value="add_vattu">
                    <label>Tên vật tư</label><input type="text" name="ten_vattu" required>
                    <label>Đơn vị tính</label><input type="text" name="donvi_tinh" required placeholder="Kg, Bao, Chai...">
                    <label>Ảnh đại diện</label><input type="file" name="anh_dai_dien">
                    <label>Mô tả</label><textarea name="mota" rows="2"></textarea>
                    <div class="form-actions-btn"><button type="submit" class="btn-submit">Thêm</button></div>
                </form>
            </div>
        </div>
    </div>

    <div id="modal-edit-vattu" class="overlay-css">
        <div class="popup">
            <div class="popup-header"><h3>Sửa Vật Tư</h3><span class="close" onclick="closeModal('modal-edit-vattu')">&times;</span></div>
            <div class="popup-content">
                <form method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="action" value="edit_vattu">
                    <input type="hidden" name="id" id="edit-id">
                    <label>Tên vật tư</label><input type="text" name="ten_vattu" id="edit-name" required>
                    <label>Đơn vị tính</label><input type="text" name="donvi_tinh" id="edit-dvt" required>
                    <label>Ảnh đại diện (Chọn để thay đổi)</label><input type="file" name="anh_dai_dien">
                    <label>Mô tả</label><textarea name="mota" id="edit-desc" rows="2"></textarea>
                    <div class="form-actions-btn"><button type="submit" class="btn-submit">Lưu</button></div>
                </form>
            </div>
        </div>
    </div>
    
    <div id="modal-delete" class="overlay-css">
        <div class="popup">
            <div class="popup-header"><h3 style="color:var(--error);">Xóa Vật Tư</h3><span class="close" onclick="closeModal('modal-delete')">&times;</span></div>
            <div class="popup-content">
                <p>Bạn có chắc muốn xóa <b id="delete-name"></b>? Dữ liệu tồn kho liên quan cũng sẽ bị xóa.</p>
                <form method="POST">
                    <input type="hidden" name="action" value="delete_vattu">
                    <input type="hidden" name="id" id="delete-id">
                    <div class="form-actions-btn">
                        <button type="button" class="btn-cancel" onclick="closeModal('modal-delete')">Hủy</button>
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

<script>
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
            formToSubmit.submit(); // Submit form gốc
        }
    }

    // Hàm đóng modal
    function closeGlobalConfirm() {
        document.getElementById('modal-global-confirm').classList.remove('show');
        formToSubmit = null;
    }
    // Switch View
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
    
    function openEditVattu(btn) {
        document.getElementById('edit-id').value = btn.dataset.id;
        document.getElementById('edit-name').value = btn.dataset.name;
        document.getElementById('edit-dvt').value = btn.dataset.dvt;
        document.getElementById('edit-desc').value = btn.dataset.desc;
        openModal('modal-edit-vattu');
    }

    function openDeleteModal(id, name) {
        document.getElementById('delete-id').value = id;
        document.getElementById('delete-name').innerText = name;
        openModal('modal-delete');
    }

    window.onclick = function(e) {
        if (e.target.classList.contains('overlay-css')) {
            e.target.classList.remove('show');
        }
    }

    function addTableRow(containerId, rowClass) {
        const container = document.getElementById(containerId);
        if (!container) return;

        const parent = container.tagName === 'TABLE' ? (container.querySelector('tbody') || container) : container;
        
        const templateRow = parent.querySelector(`.${rowClass}`);
        if (!templateRow) return;

        const newRow = templateRow.cloneNode(true);
        
        newRow.querySelectorAll('input').forEach(input => input.value = '');
        newRow.querySelectorAll('select').forEach(select => select.selectedIndex = 0);
        newRow.querySelectorAll('.goiY').forEach(el => el.innerText = ''); 

        parent.appendChild(newRow);
    }

    function removeTableRow(btn, rowClass) {
        const row = btn.closest(`.${rowClass}`);
        const parent = row.parentElement;
        
        if (parent.querySelectorAll(`.${rowClass}`).length > 1) {
            row.remove();
        } else {
            alert("Phải có ít nhất 1 dòng!");
        }
    }

    function capNhatGoiY(select) {
        const option = select.options[select.selectedIndex];
        const row = select.closest('tr');
        const hint = row.querySelector('.goiY');
        
        if (option && option.dataset.max) {
            const max = parseFloat(option.dataset.max);
            const dvt = option.dataset.dvt;
            hint.innerHTML = `Tối đa: <b>${max}</b> ${dvt}`;
        } else {
            hint.innerText = '';
        }
    }
</script>