<?php
// Logic lấy dữ liệu thống kê
$hoatDongGanDay = NongTraiDao::hoatDongGanDay($pdo, $currentFarmID); 
$vuMuaSapThuHoach = MuaVuDao::vuMuaSapThuHoach($pdo, $currentFarmID);
$tonKhoSapHet = Kho_VatTuDao::tonKhoSapHet($pdo, $currentFarmID, 10);
$data = TaiChinhDao::getDuLieuTaiChinh($pdo, $currentFarmID);
$khoNongSanData = Kho_NongSanDao::getInStockByNongTraiId($pdo, $currentFarmID);
$farm = NongTraiDao::getById($pdo, $currentFarmID);
$currentFarmName = $farm->TenNongTrai;

// Tính toán lợi nhuận
$tongThu = 0; $tongChi = 0;
foreach($data as $d) {
    if($d['loaiphieu'] == 'Thu') $tongThu += $d['sotien'];
    else $tongChi += $d['sotien'];
}
$loiNhuan = $tongThu - $tongChi;
$loiNhuanColor = $loiNhuan > 0 ? 'var(--main)': 'var(--error)';

// Chuẩn bị dữ liệu biểu đồ 6 tháng
$labels = []; $thuData = []; $chiData = []; $lookupMap = [];
for ($i = 5; $i >= 0; $i--) {
    $date = new DateTime("first day of -$i month");
    $monthYearKey = $date->format("Y-n");
    $labels[] = $date->format("n/y");
    $lookupMap[$monthYearKey] = 5 - $i;
    $thuData[] = 0; $chiData[] = 0;
}
$thuSQL = TaiChinhDao::thongKe6Thang($pdo, $currentFarmID, 'Thu');
$chiSQL = TaiChinhDao::thongKe6Thang($pdo, $currentFarmID, 'Chi');

foreach ($thuSQL as $row) {
    if (isset($lookupMap[$row["Nam"] . "-" . $row["Thang"]])) $thuData[$lookupMap[$row["Nam"] . "-" . $row["Thang"]]] = $row["TongTien"];
}
foreach ($chiSQL as $row) {
    if (isset($lookupMap[$row["Nam"] . "-" . $row["Thang"]])) $chiData[$lookupMap[$row["Nam"] . "-" . $row["Thang"]]] = $row["TongTien"];
}
?>

<style>
    .cards { display: grid; grid-template-columns: repeat(4, 1fr) !important; gap: 20px; color: var(--main); padding: 10px; }
    @media screen and (max-width: 1024px) { .cards { grid-template-columns: repeat(2, 1fr) !important; } }
    @media screen and (max-width: 600px) { .cards { grid-template-columns: 1fr !important; } }
</style>

<h3 style="margin: 10px; color: var(--main);"><i class="fa-solid fa-wheat-awn"></i> <?= e($currentFarmName) ?></h3>

<div class="cards on-mobile">
    <div class="card">
        <a href="<?= BASE_PATH ?>/manager/taichinh">
            <div class="card-icon"><i class="fa-solid fa-wallet"></i></div>
            <div class="card-Info">
                <h4>Lợi nhuận ròng <br>(30 ngày)</h4> <p style="color:<?= $loiNhuanColor ?>"><?= number_format($loiNhuan) ?> đ</p>
            </div>
        </a>
    </div>
    <div class="card">
        <a href="<?= BASE_PATH ?>/manager/muavu">
            <div class="card-icon"><i class="fa-solid fa-seedling"></i></div>
            <div class="card-Info">
                <h4>Mùa vụ<br>đang canh tác</h4> <p><?= MuaVuDao::soLuongVMHoatDong($pdo, $currentFarmID) ?> Mùa</p>
            </div>
        </a>
    </div>
    <div class="card">
        <a href="<?= BASE_PATH ?>/manager/nhansu">
            <div class="card-icon"><i class="fa-solid fa-people-group"></i></div>
            <div class="card-Info">
                <h4>Nhân sự<br>tại trang trại</h4> <p><?= NongTraiDao::demSoLuongNV($pdo, $currentFarmID) ?> Người</p>
            </div>
        </a>
    </div>
    <div class="card">
        <a href="<?= BASE_PATH ?>/manager/vattu">
            <div class="card-icon"><i class="fa-solid fa-box-archive"></i></div>
            <div class="card-Info">
                <h4>Số vật tư</h4> <p><?= Kho_VatTuDao::demSoLuongTonKhoVT($pdo, $currentFarmID) ?> cảnh báo</p>
            </div>
        </a>
    </div>
</div> 

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<div class="dashboard-row">
    <div class="dashboard-col-1">
        <h3>Biểu đồ dòng tiền (6 tháng qua)</h3>
        <canvas id="cashFlowChart"></canvas>
    </div>
    <div class="dashboard-col-2">
        <h3>Nông sản tồn kho (Sẵn sàng bán)</h3>
        <ul class="stock-list"> 
            <?php if (empty($khoNongSanData)): ?><li>Không có nông sản nào tồn kho.</li><?php else: ?> 
                <?php foreach ($khoNongSanData as $item): ?> 
                    <li>
                        <div class="stock-name"><?= e($item["tennongsan"]) ?> (<?= e($item["Loai"]) ?>) <span>Vị trí: <?= e($item["mota_vitri"]) ?></span></div>
                        <div class="stock-qty"><?= number_format($item["SoLuongTon"]) ?> <?= e($item["donvitinh"]) ?></div>
                    </li> 
                <?php endforeach; ?>
            <?php endif; ?> 
        </ul>
    </div>
</div> 

<div class="dashboard-row">
    <div class="dashboard-col-1">
        <h3>Vụ mùa sắp thu hoạch</h3>
        <ul class="stock-list"> 
            <?php if (empty($vuMuaSapThuHoach)): ?><li>Không có vụ mùa nào sắp thu hoạch.</li><?php else: ?> 
                <?php foreach ($vuMuaSapThuHoach as $vuMua): ?> 
                    <li>
                        <div class="stock-name"><?= e($vuMua["tenmuavu"]) ?> <span>Khu: <?= e($vuMua["tenkhudat"]) ?></span></div>
                        <div class="stock-qty" style="color:var(--sub); font-size:var(--font-size-sm); text-align:right;"> 
                            Dự kiến: <br><span style="font-weight: bold;"><?= date("d/m/Y", strtotime($vuMua["ngaydukien_thuhoach"])) ?></span>
                        </div>
                    </li> 
                <?php endforeach; ?>
            <?php endif; ?> 
        </ul>
    </div>
    <div class="dashboard-col-2">
        <h3>Cảnh báo tồn kho Vật tư</h3>
        <ul class="stock-list"> 
            <?php if (empty($tonKhoSapHet)): ?><li>Kho vật tư đã đầy đủ.</li><?php else: ?> 
                <?php foreach ($tonKhoSapHet as $item): ?> 
                    <li>
                        <div class="stock-name"><?= e($item["ten_vattu"]) ?></div>
                        <div class="stock-qty" style="color:var(--error);"><?= number_format($item["SoLuongTon"]) ?> <?= e($item["donvi_tinh"]) ?></div>
                    </li> 
                <?php endforeach; ?> 
            <?php endif; ?> 
        </ul>
    </div>
</div> 

<div class="timeline">
    <h3>Nhật ký hoạt động gần đây</h3> 
    <?php if (empty($hoatDongGanDay)): ?><p>Không có hoạt động nào gần đây.</p><?php else: ?> 
        <?php foreach ($hoatDongGanDay as $activity): ?> 
            <div class="timeline-item">
                <div class="timeline-date"><?= date("d/m/Y", strtotime($activity["Ngay"])) ?></div>
                <div class="timeline-content"><?= e($activity["MoTa"]) ?></div>
            </div> 
        <?php endforeach; ?> 
    <?php endif; ?>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    new Chart(document.getElementById('cashFlowChart').getContext('2d'), {
        type: 'bar',
        data: {
            labels: <?= json_encode($labels) ?>,
            datasets: [
                { label: 'Tổng Thu', data: <?= json_encode($thuData) ?>, backgroundColor: 'rgba(109, 212, 0, 0.7)', borderColor: 'rgba(109, 212, 0, 1)', borderWidth: 1 },
                { label: 'Tổng Chi', data: <?= json_encode($chiData) ?>, backgroundColor: 'rgba(244, 67, 54, 0.7)', borderColor: 'rgba(244, 67, 54, 1)', borderWidth: 1 }
            ]
        },
        options: {
            responsive: true,
            scales: { y: { beginAtZero: true, ticks: { callback: function(value) { return new Intl.NumberFormat('vi-VN', { style: 'currency', currency: 'VND' }).format(value); } } } }
        }
    });
});
</script>