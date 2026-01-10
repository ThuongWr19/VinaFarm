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