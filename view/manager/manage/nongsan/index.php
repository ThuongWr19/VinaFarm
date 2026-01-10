<?php
require_once __DIR__ . '/../../../../app/daos/Kho_NongSan_dao.php';
require_once __DIR__ . '/../../../../app/daos/NongSan_dao.php'; 
require_once __DIR__ . '/../../../../app/daos/DonDatHang_dao.php'; 

$currentFarmID = $_SESSION["currentFarmID"] ?? null;
$tab = $_GET['tab'] ?? 'kho';
$allNongSan = NongSanDao::getAll($pdo);
$search = $_GET['search'] ?? '';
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

    <?php 
    if ($tab === 'kho') {
        require_once __DIR__ . '/tabs/kho.php';
    } elseif ($tab === 'dathang') {
        require_once __DIR__ . '/tabs/dathang.php';
    } elseif ($tab === 'danhmuc') {
        require_once __DIR__ . '/tabs/danhmuc.php';
    } elseif ($tab === 'lichsuxuat') {
        require_once __DIR__ . '/tabs/lichsuxuat.php';
    } elseif ($tab === 'lichsunhap') {
        require_once __DIR__ . '/tabs/lichsunhap.php';
    }
    ?>
    <?php 
    require_once __DIR__ . '/modals/modal_kho.php';
    require_once __DIR__ . '/modals/modal_donhang.php';
    require_once __DIR__ . '/modals/modal_danhmuc.php';
    require_once __DIR__ . '/modals/modal_confirm.php';
    ?>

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

    // Các hàm mở modal cụ thể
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

    // Logic Global Confirm
    let formToSubmit = null;
    function showGlobalConfirm(event, message) {
        event.preventDefault(); 
        formToSubmit = event.target;
        document.getElementById('global-confirm-msg').innerText = message;
        document.getElementById('modal-global-confirm').classList.add('show');
    }

    function submitGlobalForm() {
        if (formToSubmit) {
            formToSubmit.submit();
        }
    }
    function closeGlobalConfirm() {
        document.getElementById('modal-global-confirm').classList.remove('show');
        formToSubmit = null;
    }
</script>