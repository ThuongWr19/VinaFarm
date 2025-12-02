<?php
// ...
require_once __DIR__ . "/../../../../app/daos/TaiChinh_dao.php";

$data = TaiChinhDao::getDuLieuTaiChinh($pdo, $currentFarmID);

$tongThu = 0; 
$tongChi = 0;
foreach($data as $d) {
    if($d['loai'] == 'Thu') $tongThu += $d['sotien'];
    else $tongChi += $d['sotien'];
}
$loiNhuan = $tongThu - $tongChi;
?>

<table style="width:100%; border-collapse: collapse;">
    <tr style="background:#f5f5f5;">
        <th style="padding:10px;">Ngày</th>
        <th style="padding:10px;">Phân loại</th>
        <th style="padding:10px;">Diễn giải</th>
        <th style="padding:10px; text-align:right;">Số tiền</th>
    </tr>
    <?php foreach ($data as $item): ?>
    <tr style="border-bottom:1px solid #eee;">
        <td style="padding:10px;"><?php echo date('d/m/Y', strtotime($item['ngay'])); ?></td>
        <td style="padding:10px;">
            <span class="status-badge" style="background:<?php echo $item['loai']=='Thu'?'#e8f5e9':'#ffebee'; ?>; color:<?php echo $item['loai']=='Thu'?'#2e7d32':'#c62828'; ?>">
                <?php echo $item['phanloai']; ?>
            </span>
        </td>
        <td style="padding:10px;"><?php echo e($item['diengiai']); ?></td>
        <td style="padding:10px; text-align:right; font-weight:bold; color:<?php echo $item['loai']=='Thu'?'#2e7d32':'#c62828'; ?>">
            <?php echo $item['loai']=='Thu' ? '+' : '-'; ?>
            <?php echo number_format($item['sotien']); ?> đ
        </td>
    </tr>
    <?php endforeach; ?>
</table>