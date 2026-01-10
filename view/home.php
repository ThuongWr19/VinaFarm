<?php
require_once __DIR__ . '/components/header.php';
?>

<main class="landing-page">
    <div class="hero-section" style="background-image: url('<?php echo BASE_PATH ?>/public/assets/banner.jpg');">
        <div class="hero-overlay"></div>
        <div class="hero-content">
            <h1>Hệ thống quản lý nông trại <br> <span>VinaFarm</span></h1>
            <p>Giải pháp toàn diện giúp nông dân quản lý hiệu quả quá trình sản xuất, thu hoạch, lưu trữ và tiêu thụ nông sản.</p>
            <?php if (!is_logged_in()): ?>
                <a href="./register" class="btn-cta">Bắt đầu ngay</a>
            <?php else: ?>
                <a href="./manager/nongtrai" class="btn-cta">Vào trang quản lý</a>
            <?php endif; ?>
        </div>
    </div>

    <div class="features-section" id="tinhnang">
        <div class="section-header">
            <h2>Tính năng nổi bật</h2>
            <p>Công cụ hỗ trợ đắc lực cho mọi hoạt động của nhà nông</p>
        </div>

        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-img">
                    <img src="<?php echo BASE_PATH ?>/public/assets/tinhnang.jpg" alt="Quản lý nông trại">
                </div>
                <div class="feature-info">
                    <h3>Quản lý nông trại</h3>
                    <p>Tạo hồ sơ số hóa, quản lý chi tiết diện tích, vị trí từng khu đất. Thiết lập bản đồ quản lý trực quan ngay từ bước đầu tiên.</p>
                </div>
            </div>

            <div class="feature-card">
                <div class="feature-img">
                    <img src="<?php echo BASE_PATH ?>/public/assets/vattu.png" alt="Quản lý vật tư">
                </div>
                <div class="feature-info">
                    <h3>Quản lý vật tư</h3>
                    <p>Kiểm soát chặt chẽ kho đầu vào. Theo dõi lượng phân bón, hạt giống nhập/xuất và tồn kho để tránh thất thoát lãng phí.</p>
                </div>
            </div>

            <div class="feature-card">
                <div class="feature-img">
                    <img src="<?php echo BASE_PATH ?>/public/assets/muavu.jpg" alt="Quản lý mùa vụ">
                </div>
                <div class="feature-info">
                    <h3>Quản lý mùa vụ</h3>
                    <p>Quy trình khép kín từ xuống giống đến thu hoạch. Ghi nhận sản lượng thực tế và tự động giải phóng đất sau mùa vụ.</p>
                </div>
            </div>

            <div class="feature-card">
                <div class="feature-img">
                    <img src="<?php echo BASE_PATH ?>/public/assets/khonongsan.jpeg" alt="Quản lý kho nông sản">
                </div>
                <div class="feature-info">
                    <h3>Quản lý kho nông sản</h3>
                    <p>Nắm bắt chính xác số lượng nông sản thu hoạch, nhập kho, lưu trữ và đã tiêu thụ một cách minh bạch.</p>
                </div>
            </div>

            <div class="feature-card">
                <div class="feature-img">
                    <img src="<?php echo BASE_PATH ?>/public/assets/taichinh.png" alt="Quản lý tài chính">
                </div>
                <div class="feature-info">
                    <h3>Quản lý tài chính</h3>
                    <p>Ghi chép thu chi minh bạch. Theo dõi chi phí vật tư, nhân công và doanh thu để tính toán lợi nhuận chính xác.</p>
                </div>
            </div>

            <div class="feature-card">
                <div class="feature-img">
                    <img src="<?php echo BASE_PATH ?>/public/assets/nhansu.png" alt="Quản lý nhân sự" onerror="this.src='<?php echo BASE_PATH ?>/public/assets/logo.png'">
                </div>
                <div class="feature-info">
                    <h3>Quản lý nhân sự</h3>
                    <p>Quản lý hồ sơ và phân quyền nhân viên (Kỹ thuật, Kho). Tính năng phân công nhiệm vụ chi tiết theo từng mùa vụ, khu đất và hỗ trợ quy trình bàn giao công việc thông minh.</p>
                </div>
            </div>
        </div>
    </div>
</main>

<?php
require_once __DIR__ . '/components/footer.php';
?>