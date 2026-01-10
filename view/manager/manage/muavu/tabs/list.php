<?php
$search = $_GET['search'] ?? '';
$muaVuList = [];
if ($currentFarmID) {
    $muaVuList = MuaVuDao::getAllByNongTraiId($pdo, $currentFarmID, $search);
}
?>

<div class="toolbar" style="display:flex; justify-content:space-between; align-items:center;">
    <div class="search-wrapper">
        <form method="GET">
            <i class="fa-solid fa-magnifying-glass search-icon-pos"></i>
            <input type="text" name="search" class="search-input" value="<?= htmlspecialchars($search) ?>" placeholder="Tìm mùa vụ...">
        </form>
    </div>
    <button class="btn-add-new" onclick="openModal('modal-add')">
        <i class="fa-solid fa-plus"></i> Tạo mùa vụ mới
    </button>
</div>

<div style="overflow-x:auto;">
    <table class="farm-table">
        <thead>
            <tr>
                <th>Tên mùa vụ</th>
                <th>Khu đất</th>
                <th>Cây trồng</th>
                <th>Ngày bắt đầu</th>
                <th>Dự kiến thu hoạch</th>
                <th>Trạng thái</th>
                <th>Thao tác</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($muaVuList)): ?>
                <tr><td colspan="7" style="text-align:center;">Chưa có dữ liệu mùa vụ.</td></tr>
            <?php else: ?>
                <?php foreach($muaVuList as $mv): 
                $nongsan = NongSanDao::getById($pdo, $muavu->IDNongsan);
                    ?>
                <tr>
                    <td><b><?= htmlspecialchars($mv->tenmuavu) ?></b></td>
                    <td><?= htmlspecialchars($mv->TenKhuDatParent) ?></td>
                    <td><?= htmlspecialchars($nongsan->tenNongSan) ?></td>
                    <td><?= date('d/m/Y', timestamp: strtotime($mv->ngaybatdau)) ?></td>
                    <td><?= $mv->ngaydukien_thuhoach ? date('d/m/Y', strtotime($mv->ngaydukien_thuhoach)) : '---' ?></td>
                    <td>
                        <span class="status-badge <?= $mv->trangthai == 'Đang canh tác' ? 'active' : 'inactive' ?>">
                            <?= $mv->trangthai ?>
                        </span>
                    </td>
                    <td>
                        <button type="button" class="button btn-edit" onclick="openEditMuaVu(this)"
                            data-id="<?= $mv->IDMuavu ?>" 
                            data-name="<?= htmlspecialchars($mv->tenmuavu) ?>"
                            data-start="<?= $mv->ngaybatdau ?>" 
                            data-end="<?= $mv->ngaydukien_thuhoach ?>"
                            data-status="<?= $mv->trangthai ?>">
                            <i class="fa-solid fa-pen"></i>
                        </button>
                        <button type="button" class="button btn-delete" onclick="openDeleteMuaVu('<?= $mv->IDMuavu ?>', '<?= htmlspecialchars($mv->tenmuavu) ?>')">
                            <i class="fa-solid fa-trash"></i>
                        </button>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require_once __DIR__ . '/../modals/modal_crud.php'; ?>

<script>
    function openEditMuaVu(btn) {
        document.getElementById('edit-id').value = btn.dataset.id;
        document.getElementById('edit-name').value = btn.dataset.name;
        document.getElementById('edit-start').value = btn.dataset.start;
        document.getElementById('edit-end').value = btn.dataset.end;
        document.getElementById('edit-status').value = btn.dataset.status;
        document.getElementById('edit-note').value = btn.dataset.note;
        openModal('modal-edit');
    }
    function openDeleteMuaVu(id, name) {
        document.getElementById('delete-id').value = id;
        document.getElementById('delete-name').innerText = name;
        openModal('modal-delete');
    }
</script>