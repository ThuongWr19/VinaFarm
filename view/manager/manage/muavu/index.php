<?php
   require_once __DIR__ . "/../../../../app/daos/MuaVu_dao.php";
   require_once __DIR__ . "/../../../../app/daos/NongTrai_dao.php";
   require_once __DIR__ . "/../../../../app/daos/KhuDat_dao.php";
   require_once __DIR__ . "/../../../../app/daos/NongSan_dao.php";
   require_once __DIR__ . "/../../../../app/daos/PhieuThuHoach_dao.php";
   
   require_once __DIR__ . "/../../../../app/controllers/MuaVuController.php";
   $controller = new MuaVuController($pdo);
   $controller->handleRequest();
   
   $currentFarmID = $_SESSION["currentFarmID"] ?? null;
   $tab = $_GET['tab'] ?? 'active';
   
   $listKhuDat = $currentFarmID ? KhuDatDao::getAllByNongTraiId($pdo, $currentFarmID) : [];
   $listNongSan = NongSanDao::getAll($pdo);
   $currentFarmName = "Nông trại";
   if ($currentFarmID) {
       $farm = NongTraiDao::getById($pdo, $currentFarmID);
       if ($farm) $currentFarmName = $farm->tennongtrai ?? $farm->TenNongTrai;
   }
   
   $activemuavus = [];
   $allmuavus = []; // Danh sách tất cả mùa vụ
   $farmHistory = [];
   $historyData = []; 
   $search = $_GET['search'] ?? '';
   if ($currentFarmID) {
       $allmuavus = MuaVuDao::getAllByNongTraiId($pdo, $currentFarmID, $search);
       
       // Lọc mùa vụ đang hoạt động (cho tab active)
       $activemuavus = array_filter($allmuavus, function($s) {
           return $s->trangthai === 'Đang trồng';
       });
       
       // Lấy lịch sử thu hoạch chi tiết của từng vụ (để hiện popup)
       foreach ($allmuavus as $s) {
           $historyData[$s->IDMuavu] = PhieuThuHoach_dao::getHistoryByMuaVuId($pdo, $s->IDMuavu);
       }
   
       // Nếu tab là lịch sử, lấy toàn bộ lịch sử thu hoạch của nông trại
       if ($tab == 'history') {
         $farmHistory = PhieuThuHoach_dao::getAllByNongTraiId($pdo, $currentFarmID, $search);
      }
   }
   ?>
<div id="manage-area-page">
   <?php display_flash_message(); ?>
   <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
      <h3 style="color: var(--main); margin: 0;"><i class="fa-solid fa-wheat-awn"></i> Quản lý Mùa vụ - <?php echo e($currentFarmName) ?></h3>
      <button class="btn-add-new" onclick="openModal('modal-add')"><i class="fa-solid fa-plus"></i> Thêm mùa vụ mới</button>
   </div>
   <div class="nav-tabs">
      <a href="?tab=active" class="nav-item <?php echo $tab == 'active' ? 'active' : '' ?>">
      <i class="fa-solid fa-seedling"></i> Đang canh tác
      </a>
      <a href="?tab=all" class="nav-item <?php echo $tab == 'all' ? 'active' : '' ?>">
      <i class="fa-solid fa-list"></i> Tất cả mùa vụ
      </a>
      <a href="?tab=history" class="nav-item <?php echo $tab == 'history' ? 'active' : '' ?>">
      <i class="fa-solid fa-clock-rotate-left"></i> Lịch sử thu hoạch
      </a>
   </div>
   <?php if ($tab == 'active'): ?>
   <div style="display:flex;justify-content:space-between;text-align: right; margin-bottom: 10px;">
      <div class="search-wrapper">
         <form method="GET">
            <input type="hidden" name="tab" value="active">
            <i class="fa-solid fa-magnifying-glass search-icon-pos"></i>
            <input type="text" name="search" class="search-input" value="<?= e($search) ?>" placeholder="Tìm mùa vụ...">
         </form>
      </div>
      <div class="view-mode-group">
         <button type="button" class="btn-mode" id="btn-card" onclick="switchView('card')" title="Xem lưới"><i class="fa-solid fa-border-all"></i></button>
         <button type="button" class="btn-mode active" id="btn-table" onclick="switchView('table')" title="Xem danh sách"><i class="fa-solid fa-list"></i></button>
      </div>
   </div>
   <?php if (empty($activemuavus)): ?>
   <div style="text-align: center; padding: 40px; color: #888; background: #fff; border-radius: 8px;">
      <i class="fa-solid fa-cloud-sun" style="font-size: 3rem; margin-bottom: 10px;"></i>
      <p>Hiện không có mùa vụ nào đang canh tác.</p>
   </div>
   <?php else: ?>
   <div class="cards" id="view-card" style="display: none;">
      <?php foreach ($activemuavus as $muavu): ?>
      <div class="card">
         <div class="card-icon-wrapper"><i class="fa-solid fa-leaf"></i></div>
         <div class="card-info">
            <h4 class="card-name clickable-name" 
               onclick='showDetail("Chi tiết Mùa Vụ", {
               "Tên mùa vụ": "<?php echo e($muavu->tenmuavu) ?>",
               "Khu đất": "<?php echo e($muavu->TenKhuDatParent) ?>",
               "Ngày xuống giống": "<?php echo date("d/m/Y", strtotime($muavu->ngaybatdau)) ?>",
               "Dự kiến thu hoạch": "<?php echo date("d/m/Y", strtotime($muavu->ngaydukien_thuhoach)) ?>",
               "Sản lượng dự kiến": "<?php echo number_format($muavu->sanluong_dukien) ?> kg",
               "Sản lượng thực tế": "<?php echo $muavu->sanluong_thucte ? number_format($muavu->sanluong_thucte)." kg" : "Chưa có" ?>",
               "Trạng thái": "<?php echo $muavu->trangthai ?>"
               })'>
               <?php echo e($muavu->tenmuavu) ?>
            </h4>
            <p class="card-detail">
               <span><i class="fa-solid fa-location-dot"></i> <?php echo e($muavu->TenKhuDatParent) ?></span>
               <span><i class="fa-solid fa-calendar-days"></i> Thu hoạch: <?php echo date('d/m/Y', strtotime($muavu->ngaydukien_thuhoach)) ?></span>
               <span><i class="fa-solid fa-weight-hanging"></i> Dự kiến: <?php echo number_format($muavu->sanluong_dukien) ?> kg</span>
                <span class="status-badge <?php echo $muavu->trangthai == "Đang trồng"  ? "inactive" : ($muavu->trangthai == "Đã thu hoạch" ? "active" : "decline"); ?>" style="font-size: 0.75rem; padding: 4px 8px;"> 
                    <?php echo e($muavu->trangthai); ?> 
                </span>
            </p>
         </div>
         <div class="card-footer">
            <div class="card-actions">
               <button class="button" style="background:#17a2b8; color:#fff;" onclick='openHistoryModal(<?php echo json_encode($historyData[$muavu->IDMuavu] ?? []) ?>, "<?php echo e($muavu->tenmuavu) ?>")' title="Xem lịch sử"><i class="fa-solid fa-clock-rotate-left"></i></button>
               <button class="button btn-edit" style="background:#28a745; color:#fff;" onclick="openHarvestModal('<?php echo $muavu->IDMuavu ?>', '<?php echo e($muavu->tenmuavu) ?>', '<?php echo $muavu->IDNongsan ?>')" title="Thu hoạch & Nhập kho"><i class="fa-solid fa-basket-shopping"></i></button>
               <button class="button btn-edit" onclick="openEditModal(this)" 
                  data-id="<?php echo $muavu->IDMuavu ?>" 
                  data-name="<?php echo e($muavu->tenmuavu) ?>" 
                  data-ngaybatdau="<?php echo $muavu->ngaybatdau ?>" 
                  data-ngaydukien="<?php echo $muavu->ngaydukien_thuhoach ?>" 
                  data-trangthai="<?php echo $muavu->trangthai ?>" 
                  data-sanluong-dk="<?php echo $muavu->sanluong_dukien ?>" 
                  data-sanluong-tt="<?php echo $muavu->sanluong_thucte ?>" 
                  data-idkhudat="<?php echo $muavu->IDKhudat ?>"
                  data-idnongsan="<?php echo $muavu->IDNongsan ?>"  >
               <i class="fa-solid fa-pen-to-square"></i>
               </button>
               <button class="button btn-delete" onclick="openDeleteModal(this)" data-id="<?php echo $muavu->IDMuavu ?>" data-name="<?php echo e($muavu->tenmuavu) ?>"><i class="fa-solid fa-trash"></i></button>
            </div>
         </div>
      </div>
      <?php endforeach; ?>
   </div>
   <div id="view-table" style="overflow-x: auto;">
      <table class="farm-table" id="tableActive">
         <thead>
            <tr>
               <th>Mùa vụ</th>
               <th>Nông sản</th>
               <th>Ngày thực hiện</th>
               <th>Trạng thái</th>
               <th style="text-align:center;">Thao tác</th>
            </tr>
         </thead>
         <tbody>
            <?php foreach ($activemuavus as $muavu):
                $nongsan = NongSanDao::getById($pdo, $muavu->IDNongsan);
                 ?>
            <tr>
               <td class="clickable-name" onclick='showDetail("Chi tiết Mùa Vụ", {
                  "Tên mùa vụ": "<?php echo e($muavu->tenmuavu) ?>",
                  "Nông sản": "<?php echo e($nongsan->tenNongSan) ?>",
                  "Khu đất": "<?php echo e($muavu->TenKhuDatParent) ?>",
                  "Ngày xuống giống": "<?php echo date("d/m/Y", strtotime($muavu->ngaybatdau)) ?>",
                  "Dự kiến thu hoạch": "<?php echo date("d/m/Y", strtotime($muavu->ngaydukien_thuhoach)) ?>",
                  "Sản lượng dự kiến": "<?php echo number_format($muavu->sanluong_dukien) ?> kg",
                  "Sản lượng thực tế": "<?php echo $muavu->sanluong_thucte ? number_format($muavu->sanluong_thucte)." kg" : "Chưa có" ?>",
                  "Trạng thái": "<?php echo $muavu->trangthai ?>"
                  })'><b><?php echo e($muavu->tenmuavu) ?></b>
               </td>
               <td><?php echo e($nongsan->tenNongSan) ?></td>
               <td><?php echo date('d/m/Y', strtotime($muavu->ngaybatdau)) . '<br><small>' . date('d/m/Y', strtotime($muavu->ngaydukien_thuhoach)) . ' (Dự kiến)</small>' ?></td>
               <td>
                  <span class="status-badge <?php echo $muavu->trangthai == "Đang trồng"  ? "inactive" : ($muavu->trangthai == "Đã thu hoạch" ? "active" : "decline"); ?>" style="font-size: 0.75rem; padding: 4px 8px;"> 
                  <?php echo e($muavu->trangthai); ?> 
                  </span>
               </td>
               <td style="text-align: center; white-space: nowrap;">
                  <button class="button" style="background:#17a2b8; color:#fff; padding:6px 10px;" onclick='openHistoryModal(<?php echo json_encode($historyData[$muavu->IDMuavu] ?? []) ?>, "<?php echo e($muavu->tenmuavu) ?>")' title="Xem lịch sử"><i class="fa-solid fa-clock-rotate-left"></i></button>
                  <button class="button btn-edit" style="background:#28a745; color:#fff; padding:6px 10px;" onclick="openHarvestModal('<?php echo $muavu->IDMuavu ?>', '<?php echo e($muavu->tenmuavu) ?>', '<?php echo $muavu->IDNongsan ?>')" title="Thu hoạch & Nhập kho"><i class="fa-solid fa-basket-shopping"></i></button>
                  <button class="button btn-edit" style="padding:6px 10px;" onclick="openEditModal(this)" data-id="<?php echo $muavu->IDMuavu ?>" data-name="<?php echo e($muavu->tenmuavu) ?>" data-ngaybatdau="<?php echo $muavu->ngaybatdau ?>" data-ngaydukien="<?php echo $muavu->ngaydukien_thuhoach ?>" data-trangthai="<?php echo $muavu->trangthai ?>" data-sanluong-dk="<?php echo $muavu->sanluong_dukien ?>" data-sanluong-tt="<?php echo $muavu->sanluong_thucte ?>" data-idkhudat="<?php echo $muavu->IDKhudat ?>" data-idnongsan="<?php echo $muavu->IDNongsan ?>" title="Sửa"><i class="fa-solid fa-pen-to-square"></i></button>
                  <button class="button btn-delete" style="padding:6px 10px;" onclick="openDeleteModal(this)" data-id="<?php echo $muavu->IDMuavu ?>" data-name="<?php echo e($muavu->tenmuavu) ?>" title="Xóa"><i class="fa-solid fa-trash"></i></button>
               </td>
            </tr>
            <?php endforeach; ?>
         </tbody>
      </table>
   </div>
   <?php endif; ?>
   <?php elseif ($tab == 'all'): ?>
   <div class="toolbar" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
      <h3 style="color: var(--main); margin: 0;">Danh sách Tất cả Mùa vụ</h3>
      <div class="search-wrapper">
         <form method="GET">
            <input type="hidden" name="tab" value="all">
            <i class="fa-solid fa-magnifying-glass search-icon-pos"></i>
            <input type="text" name="search" class="search-input" value="<?= e($search) ?>" placeholder="Tìm mùa vụ...">
         </form>
      </div>
   </div>
   <div style="overflow-x: auto; background: #fff; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.05);">
      <table class="farm-table" id="tableAll">
         <thead>
            <tr>
               <th>Tên mùa vụ</th>
               <th>Nông sản</th>
               <th>Ngày bắt đầu</th>
               <th>Trạng thái</th>
               <th style="text-align:center;">Hành động</th>
            </tr>
         </thead>
         <tbody>
            <?php if(empty($allmuavus)): ?>
            <tr>
               <td colspan="7" style="text-align:center; padding:20px;">Chưa có dữ liệu.</td>
            </tr>
            <?php else: foreach ($allmuavus as $muavu): 
                $nongsan = NongSanDao::getById($pdo, $muavu->IDNongsan);
                ?>
            <tr>
               <td class="clickable-name" onclick='showDetail("Chi tiết Mùa Vụ", {
                  "Tên mùa vụ": "<?php echo e($muavu->tenmuavu) ?>",
                  "Nông sản": "<?php echo e($nongsan->tenNongSan) ?>",
                  "Khu đất": "<?php echo e($muavu->TenKhuDatParent) ?>",
                  "Ngày xuống giống": "<?php echo date("d/m/Y", strtotime($muavu->ngaybatdau)) ?>",
                  "Dự kiến thu hoạch": "<?php echo date("d/m/Y", strtotime($muavu->ngaydukien_thuhoach)) ?>",
                  "Sản lượng dự kiến": "<?php echo number_format($muavu->sanluong_dukien) ?> kg",
                  "Sản lượng thực tế": "<?php echo $muavu->sanluong_thucte ? number_format($muavu->sanluong_thucte)." kg" : "Chưa có" ?>",
                  "Trạng thái": "<?php echo $muavu->trangthai ?>"
                  })'><b><?php echo e($muavu->tenmuavu) ?></b>
               </td>
               <td><b><?php echo e($nongsan->tenNongSan) ?></b></td>
               <td><?php echo date('d/m/Y', strtotime($muavu->ngaybatdau)) ?></td>
               <td>
                  <span class="status-badge <?php echo $muavu->trangthai == "Đang trồng"  ? "inactive" : ($muavu->trangthai == "Đã thu hoạch" ? "active" : "decline"); ?>">
                  <?php echo $muavu->trangthai ?>
                  </span>
               </td>
               <td style="text-align:center;">
                  <button class="button" style="background:#17a2b8; color:#fff; padding:4px 8px;" onclick='openHistoryModal(<?php echo json_encode($historyData[$muavu->IDMuavu] ?? []) ?>, "<?php echo e($muavu->tenmuavu) ?>")' title="Xem lịch sử"><i class="fa-solid fa-clock-rotate-left"></i></button>
                  <button class="button btn-edit" style="padding:4px 8px;" onclick="openEditModal(this)" 
                     data-id="<?php echo $muavu->IDMuavu ?>" 
                     data-name="<?php echo e($muavu->tenmuavu) ?>" 
                     data-ngaybatdau="<?php echo $muavu->ngaybatdau ?>" 
                     data-ngaydukien="<?php echo $muavu->ngaydukien_thuhoach ?>" 
                     data-trangthai="<?php echo $muavu->trangthai ?>" 
                     data-sanluong-dk="<?php echo $muavu->sanluong_dukien ?>" 
                     data-sanluong-tt="<?php echo $muavu->sanluong_thucte ?>" 
                     data-idkhudat="<?php echo $muavu->IDKhudat ?>" 
                     data-idnongsan="<?php echo $muavu->IDNongsan ?>"
                     title="Sửa">
                  <i class="fa-solid fa-pen-to-square"></i>
                  </button>
                  <button class="button btn-delete" style="padding:4px 8px;" onclick="openDeleteModal(this)" data-id="<?php echo $muavu->IDMuavu ?>" data-name="<?php echo e($muavu->tenmuavu) ?>" title="Xóa"><i class="fa-solid fa-trash"></i></button>
               </td>
            </tr>
            <?php endforeach; endif; ?>
         </tbody>
      </table>
   </div>
   <?php elseif ($tab == 'history'): ?>
   <div>
      <div class="toolbar">
         <h3 style="color: var(--main); margin: 0;">Lịch sử Thu Hoạch</h3>
         <div class="search-wrapper">
            <form method="GET">
               <input type="hidden" name="tab" value="history">
               <i class="fa-solid fa-magnifying-glass search-icon-pos"></i>
               <input type="text" name="search" class="search-input" value="<?= e($search) ?>" placeholder="Tìm người thu, mùa vụ...">
            </form>
         </div>
      </div>
      <?php if (empty($farmHistory)): ?>
      <p style="text-align:center; color:#777; padding:20px;">Chưa có dữ liệu thu hoạch nào.</p>
      <?php else: ?>
      <table class="farm-table" id="tableHistory">
         <thead>
            <tr>
               <th>Ngày</th>
               <th>Mùa vụ</th>
               <th>Nông sản</th>
               <th>Phân loại</th>
               <th>Số lượng</th>
               <th>Người nhập</th>
               <th>Ghi chú</th>
            </tr>
         </thead>
         <tbody>
            <?php foreach ($farmHistory as $his): ?>
            <tr>
               <td><?php echo date('d/m/Y', strtotime($his->ngaythuhoach)) ?></td>
               <td><?php echo e($his->tenmuavu) ?></td>
               <td><b><?php echo e($his->tennongsan) ?></b></td>
               <td><span style="background:#e3f2fd; color:#1976D2; padding:2px 6px; border-radius:4px; font-size:0.85rem;"><?php echo e($his->loai) ?></span></td>
               <td style="color:var(--main); font-weight:bold; text-align:right;"><?php echo number_format($his->soluong, 2) ?> <?php echo $his->donvitinh ?></td>
               <td><?php echo e($his->NguoiThuHoach ?? '---') ?></td>
               <td><small><?php echo e($his->ghichu) ?></small></td>
            </tr>
            <?php endforeach; ?>
         </tbody>
      </table>
      <?php endif; ?>
   </div>
   <?php endif; ?>
   <div id="modal-add" class="overlay-css">
      <div class="popup">
         <div class="popup-header">
            <h3>Thêm mùa vụ</h3>
            <span class="close" onclick="closeModal('modal-add')">&times;</span>
         </div>
         <div class="popup-content">
            <form action="" method="POST">
               <input type="hidden" name="action" value="add">
               <label>Khu đất (*)</label>
               <select name="id_khu_dat" required>
                  <option value="">-- Chọn --</option>
                  <?php foreach ($listKhuDat as $kd): ?>
                  <option value="<?php echo $kd->IDKhudat ?>"><?php echo $kd->tenkhudat ?> (<?php echo $kd->dientich ?>)</option>
                  <?php endforeach; ?>
               </select>
               <label>Nông sản (*)</label>
               <select name="id_nong_san" required>
                  <option value="">-- Chọn --</option>
                  <?php foreach ($listNongSan as $ns): ?>
                  <option value="<?php echo $ns->IDNongsan ?>"><?php echo $ns->tenNongSan ?></option>
                  <?php endforeach; ?>
               </select>
               <label>Tên mùa vụ</label><input type="text" name="ten_mua_vu" required>
               <div style="display:flex; gap:10px;">
                  <div style="flex:1;"><label>Ngày bắt đầu</label><input type="date" name="ngay_bat_dau" required></div>
                  <div style="flex:1;"><label>Dự kiến thu</label><input type="date" name="ngay_du_kien" required></div>
               </div>
               <label>Sản lượng dự kiến (kg)</label><input type="number" name="san_luong_du_kien" required>
               <div class="form-actions-btn"><button type="button" class="btn-cancel" onclick="closeModal('modal-add')">Hủy</button><button type="submit" class="btn-submit">Tạo mới</button></div>
            </form>
         </div>
      </div>
   </div>
   <div id="modal-harvest" class="overlay-css">
      <div class="popup">
         <div class="popup-header">
            <h3 style="color:#28a745;"><i class="fa-solid fa-basket-shopping"></i> Thu Hoạch & Nhập Kho</h3>
            <span class="close" onclick="closeModal('modal-harvest')">&times;</span>
         </div>
         <div class="popup-content">
            <p>Mùa vụ: <b id="harvest-name" style="color:var(--main);"></b></p>
            <form action="" method="POST">
               <input type="hidden" name="action" value="thu_hoach">
               <input type="hidden" name="id_mua_vu" id="harvest-id">
               <input type="hidden" name="id_nong_san" id="harvest-ns-id">
               <label for="ngay_thu_hoach" class="form-label">Ngày thu hoạch</label>
                <input type="date" 
                    class="form-control" 
                    id="ngay_thu_hoach" 
                    name="ngay_thu_hoach" 
                    value="<?php echo date('Y-m-d'); ?>" 
                    max="<?php echo date('Y-m-d'); ?>" 
                    required>
                <small class="text-muted">Mặc định là hôm nay. Không được chọn ngày tương lai.</small>
               <label>Sản lượng thực tế (kg) <span style="color:red">*</span></label>
               <input type="number" name="so_luong_thu_hoach" step="0.01" min="0" required placeholder="Nhập số lượng thu được...">
               <label>Phân loại (Để nhập kho) <span style="color:red">*</span></label>
               <input type="text" name="loai" required list="loai_list" placeholder="VD: Loại 1, Loại 2...">
               <datalist id="loai_list">
                  <option value="Loại 1"></option>
                  <option value="Loại 2"></option>
                  <option value="Hàng xô"></option>
               </datalist>
               <label>Ghi chú</label>
               <textarea name="ghi_chu" rows="2" placeholder="Chất lượng, tình trạng..."></textarea>
               <div style="margin-top:15px; background:#f1f1f1; padding:10px; border-radius:4px;">
                  <input type="checkbox" id="finish_muavu" name="hoan_tat_vu" value="1">
                  <label for="finish_muavu" style="display:inline; cursor:pointer; font-weight:bold;"> Kết thúc mùa vụ này?</label>
                  <div style="font-size:0.85rem; color:#666; margin-left:20px;">(Chọn nếu đã thu hoạch xong hoàn toàn)</div>
               </div>
               <div class="form-actions-btn">
                  <button type="button" class="btn-cancel" onclick="closeModal('modal-harvest')">Hủy</button>
                  <button type="submit" class="btn-submit" style="background:#28a745;">Xác nhận</button>
               </div>
            </form>
         </div>
      </div>
   </div>
   <div id="modal-history" class="overlay-css">
      <div class="popup" style="max-width:700px; width:95%;">
         <div class="popup-header">
            <h3>Lịch sử: <span id="his_muavu_name"></span></h3>
            <span class="close" onclick="closeModal('modal-history')">&times;</span>
         </div>
         <div class="popup-content">
            <div style="max-height:300px; overflow-y:auto;">
               <table style="width:100%; border-collapse:collapse; font-size:0.9rem;">
                  <thead style="position:sticky; top:0; background:#f1f1f1;">
                     <tr>
                        <th style="padding:8px; border-bottom:1px solid #ddd;">Ngày</th>
                        <th style="padding:8px; border-bottom:1px solid #ddd;">Người làm</th>
                        <th style="padding:8px; border-bottom:1px solid #ddd;">Loại</th>
                        <th style="padding:8px; border-bottom:1px solid #ddd; text-align:right;">SL</th>
                        <th style="padding:8px; border-bottom:1px solid #ddd;">Ghi chú</th>
                     </tr>
                  </thead>
                  <tbody id="history_table_body"></tbody>
               </table>
               <p id="no_history_msg" style="text-align:center; padding:20px; color:#777; display:none;">Chưa có dữ liệu.</p>
            </div>
            <div style="text-align:right; margin-top:15px;"><button class="btn-cancel" onclick="closeModal('modal-history')">Đóng</button></div>
         </div>
      </div>
   </div>
   <div id="modal-edit" class="overlay-css">
      <div class="popup">
         <div class="popup-header">
            <h3>Sửa mùa vụ</h3>
            <span class="close" onclick="closeModal('modal-edit')">&times;</span>
         </div>
         <div class="popup-content">
            <form action="" method="POST" id="form-edit-muavu">
               <input type="hidden" name="action" value="edit">
               <input type="hidden" name="id" id="edit-id">
               <input type="hidden" id="edit-idnongsan">
               <label>Tên mùa vụ</label>
               <input type="text" name="ten_mua_vu" id="edit-name" required>
               <label>Khu đất</label>
               <select name="id_khu_dat" id="edit-idkhudat" required>
                  <?php foreach ($listKhuDat as $kd): ?>
                  <option value="<?php echo $kd->IDKhudat ?>"><?php echo $kd->tenkhudat ?></option>
                  <?php endforeach; ?>
               </select>
               <div style="display:flex; gap:10px;">
                  <div style="flex:1;">
                     <label>Bắt đầu</label>
                     <input type="date" name="ngay_bat_dau" id="edit-ngaybatdau" required>
                  </div>
                  <div style="flex:1;">
                     <label>Dự kiến thu</label>
                     <input type="date" name="ngay_du_kien" id="edit-ngaydukien" required>
                  </div>
               </div>
               <div style="display:flex; gap:10px;">
                  <div style="flex:1;">
                     <label>SL Dự kiến</label>
                     <input type="number" name="san_luong_du_kien" id="edit-sanluong-dk" required>
                  </div>
                  <div style="flex:1;">
                     <label>SL Thực tế</label>
                     <input type="number" name="san_luong_thuc_te" id="edit-sanluong-tt">
                  </div>
               </div>
               <label>Trạng thái</label>
               <select name="trang_thai" id="edit-trangthai">
                  <option value="Đang trồng">Đang trồng</option>
                  <option value="Đã thu hoạch">Đã thu hoạch</option>
                  <option value="Đã hủy">Đã hủy</option>
               </select>
               <div class="form-actions-btn">
                  <button type="button" class="btn-cancel" onclick="closeModal('modal-edit')">Hủy</button>
                  <button type="button" class="btn-submit" onclick="handleEditSave()">Lưu</button>
               </div>
            </form>
         </div>
      </div>
   </div>
   <div id="modal-delete" class="overlay-css">
      <div class="popup">
         <div class="popup-header">
            <h3 style="color:var(--error);">Xóa mùa vụ?</h3>
            <span class="close" onclick="closeModal('modal-delete')">&times;</span>
         </div>
         <div class="popup-content">
            <p>Xóa: <b id="delete-name"></b>?</p>
            <form action="" method="POST">
               <input type="hidden" name="action" value="delete"><input type="hidden" name="id" id="delete-id">
               <div class="form-actions-btn"><button type="button" class="btn-cancel" onclick="closeModal('modal-delete')">Hủy</button><button type="submit" class="btn-delete-confirm">Xóa</button></div>
            </form>
         </div>
      </div>
   </div>
</div>
<style>
   /* CSS Tabs */
   .nav-tabs { display: flex; border-bottom: 2px solid #ddd; margin-bottom: 20px; gap: 5px; }
   .nav-item { text-decoration: none; color: #555; padding: 10px 20px; border-radius: 5px 5px 0 0; background: #f8f9fa; border: 1px solid transparent; font-weight: 600; transition: all 0.2s; }
   .nav-item:hover { background: #e9ecef; }
   .nav-item.active { background: var(--main); color: #fff; border-color: var(--main); }
   /* CSS Table & Mode */
   .view-mode-group { display: inline-flex; gap: 5px; background: #fff; padding: 4px; border-radius: 6px; border: 1px solid #ddd; vertical-align: middle; }
   .btn-mode { background: transparent; border: none; padding: 6px 12px; cursor: pointer; border-radius: 4px; color: #666; font-size: 1rem; }
   .btn-mode.active { background: var(--main); color: #fff; }
   .farm-table { width: 100%; border-collapse: collapse; background: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 5px rgba(0,0,0,0.05); border: 1px solid #eee; }
   .farm-table thead th { background: #f8f9fa; color: var(--main); padding: 12px 15px; text-align: left; border-bottom: 2px solid #eee; white-space: nowrap; }
   .farm-table tbody td { padding: 12px 15px; border-bottom: 1px solid #eee; vertical-align: middle; color: #444; }
   .farm-table tbody tr:hover { background-color: #fafafa; }
   .small-text { font-size: 0.85rem; color: #666; }
</style>
<script>
   function switchView(mode) {
       document.getElementById('view-card').style.display = (mode === 'card') ? '' : 'none';
       const tblActive = document.getElementById('tableActive'); // Chỉ ẩn hiện bảng Active nếu đang ở tab active
       if(tblActive) document.getElementById('view-table').style.display = (mode === 'table') ? '' : 'none';
       
       document.getElementById('btn-card').classList.toggle('active', mode === 'card');
       document.getElementById('btn-table').classList.toggle('active', mode === 'table');
   }
   function openModal(id) { document.getElementById(id).classList.add('show'); }
   function closeModal(id) { document.getElementById(id).classList.remove('show'); }
   window.onclick = function(e) { if (e.target.classList.contains('overlay-css')) e.target.classList.remove('show'); }
   
   function openDeleteModal(btn) {
       document.getElementById('delete-id').value = btn.dataset.id;
       document.getElementById('delete-name').innerText = btn.dataset.name;
       openModal('modal-delete');
   }
   function openEditModal(btn) {
       document.getElementById('edit-id').value = btn.dataset.id;
       document.getElementById('edit-name').value = btn.dataset.name;
       document.getElementById('edit-ngaybatdau').value = btn.dataset.ngaybatdau;
       document.getElementById('edit-ngaydukien').value = btn.dataset.ngaydukien;
       document.getElementById('edit-trangthai').value = btn.dataset.trangthai;
       document.getElementById('edit-sanluong-dk').value = btn.dataset.sanluongDk;
       document.getElementById('edit-sanluong-tt').value = btn.dataset.sanluongTt;
       document.getElementById('edit-idkhudat').value = btn.dataset.idkhudat;
       document.getElementById('edit-idnongsan').value = btn.dataset.idnongsan;
       openModal('modal-edit');
   }
   function openHarvestModal(id, name, nsId) {
       document.getElementById('harvest-id').value = id;
       document.getElementById('harvest-name').innerText = name;
       document.getElementById('harvest-ns-id').value = nsId;
       openModal('modal-harvest');
   }
   function openHistoryModal(data, name) {
       document.getElementById('his_muavu_name').innerText = name;
       const tbody = document.getElementById('history_table_body');
       const msg = document.getElementById('no_history_msg');
       tbody.innerHTML = '';
       if (!data || data.length === 0) { msg.style.display = 'block'; } else {
           msg.style.display = 'none';
           data.forEach(item => {
               const tr = document.createElement('tr');
               tr.innerHTML = `<td style="padding:8px; border-bottom:1px solid #eee;">${item.ngaythuhoach}</td><td style="padding:8px; border-bottom:1px solid #eee;"><b>${item.NguoiThuHoach || '--'}</b></td><td style="padding:8px; border-bottom:1px solid #eee;">${item.loai || ''}</td><td style="padding:8px; border-bottom:1px solid #eee; text-align:right; color:#28a745;">${parseFloat(item.soluong).toLocaleString('vi-VN')} kg</td><td style="padding:8px; border-bottom:1px solid #eee;">${item.ghichu || ''}</td>`;
               tbody.appendChild(tr);
           });
       }
       openModal('modal-history');
   }
   
   function handleEditSave() {
       const status = document.getElementById('edit-trangthai').value;
       if (status === 'Đã thu hoạch') {
           const id = document.getElementById('edit-id').value;
           const name = document.getElementById('edit-name').value;
           const nsId = document.getElementById('edit-idnongsan').value;
           closeModal('modal-edit');
           setTimeout(() => { openHarvestModal(id, name, nsId); }, 200);
       } 
       else {
           document.getElementById('form-edit-muavu').submit();
       }
   }
</script>