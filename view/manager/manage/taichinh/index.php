<?php
require_once __DIR__ . "/../../../../app/daos/TaiChinh_dao.php";

$currentFarmID = $_SESSION["currentFarmID"] ?? null;
$search = $_GET['search'] ?? '';

// 1. Lấy dữ liệu
$data = TaiChinhDao::getDuLieuTaiChinh($pdo, $currentFarmID, $search);

// 2. Tính toán tổng quan (Logic cũ)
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
    
    <?php require_once __DIR__ . '/tabs/list.php'; ?>

    <?php require_once __DIR__ . '/modals/modal_crud.php'; ?>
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