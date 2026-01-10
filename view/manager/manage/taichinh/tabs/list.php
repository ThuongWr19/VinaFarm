<div class="toolbar">
    <div>
        <span style="color: #666;"> Lợi nhuận ròng: 
            <span class="profit-text <?php echo $loiNhuanClass; ?>">
                <?php echo number_format($loiNhuan); ?> đ 
            </span>
        </span>
    </div>

    <div class="search-wrapper">
        <form method="GET">
            <i class="fa-solid fa-magnifying-glass search-icon-pos"></i>
            <input type="text" name="search" class="search-input" value="<?= e($search) ?>" placeholder="Tìm lý do, người liên quan...">
        </form>
    </div>
    <button class="btn-add-new" onclick="openModal('modal-add-phieu')">
        <i class="fa-solid fa-pen-to-square"></i> Lập phiếu Thu/Chi 
    </button>
</div>

<div class="table-container">
    <table class="taichinh-table">
        <thead>
            <tr>
                <th class="col-date">Ngày</th>
                <th class="col-type">Phân loại</th>
                <th class="col-desc">Diễn giải</th>
                <th class="col-target">Đối tượng</th>
                <th class="col-amount">Số tiền</th>
                <th class="col-action">Hành động</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($data)): ?>
              <tr>
                  <td colspan="6" class="empty-row">Chưa có dữ liệu tài chính.</td>
              </tr>
            <?php else: ?>
              <?php foreach ($data as $item): ?>
                <?php 
                    $badgeClass = $item['loaiphieu'] == 'Thu' ? 'badge-thu' : 'badge-chi';
                    $amountClass = $item['loaiphieu'] == 'Thu' ? 'amount-plus' : 'amount-minus';
                    $sign = $item['loaiphieu'] == 'Thu' ? '+' : '-';
                ?>
                <tr>
                    <td><?php echo date('d/m/Y', strtotime($item['ngay'])); ?></td>
                    <td>
                        <span class="status-badge taichinh-badge <?php echo $badgeClass; ?>">
                            <?php echo $item['phanloai']; ?>
                        </span>
                    </td>
                    <td>
                        <?php echo e($item['lydo']); ?>
                    </td>
                    <td class="cell-target">
                        <?php echo !empty($item['nguoi_lien_quan']) ? e($item['nguoi_lien_quan']) : '-'; ?>
                    </td>
                    <td class="cell-amount <?php echo $amountClass; ?>">
                        <?php echo $sign; ?> <?php echo number_format($item['sotien']); ?> đ
                    </td>
                    <td class="cell-action">
                        <button type="button" class="button btn-edit" onclick="openEditModal(this)" 
                            data-id="<?php echo $item['id']; ?>" 
                            data-date="<?php echo $item['ngay']; ?>" 
                            data-type="<?php echo $item['loaiphieu']; ?>"
                            data-category="<?php echo e($item['phanloai']); ?>" 
                            data-amount="<?php echo $item['sotien']; ?>" 
                            data-reason="<?php echo e($item['lydo']); ?>" 
                            data-person="<?php echo e($item['nguoi_lien_quan']); ?>" 
                            title="Sửa phiếu">
                            <i class="fa-solid fa-pen"></i>
                        </button>
                        <button type="button" class="button btn-delete" onclick="openDeleteModal('<?php echo $item['id']; ?>', '<?php echo $item['phanloai']; ?>')" title="Xóa phiếu này">
                            <i class="fa-solid fa-trash-can" style="font-size: 1.1rem;"></i>
                        </button>
                    </td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>