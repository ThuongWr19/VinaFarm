<?php 
require_once __DIR__ . '/header.php'; 
?>

<main style="min-height: 80vh; display: flex; flex-direction: column; justify-content: center; align-items: center; text-align: center; padding: 20px;">
    <h1 style="font-size: clamp(6rem, 10vw, 10rem); color: var(--main); margin: 0; line-height: 1; text-shadow: 4px 4px 0px rgba(62, 95, 68, 0.2);">
        404
    </h1>
    
    <h2 style="font-size: clamp(1.5rem, 3vw, 2.5rem); color: var(--sub); margin-top: 10px; margin-bottom: 20px;">
        Oops! Không tìm thấy trang này
    </h2>
    
    <p style="font-size: 1.1rem; color: #666; max-width: 600px; margin-bottom: 40px; line-height: 1.6;">
        Có vẻ như trang bạn đang tìm kiếm không tồn tại, đã bị xóa hoặc đường dẫn không chính xác. 
        Hãy kiểm tra lại URL hoặc quay về trang chủ.
    </p>
    
    <a href="<?php echo defined('BASE_PATH') ? BASE_PATH : './' ?>" class="button btn-delete" style="display: inline-flex; align-items: center; gap: 10px; text-decoration: none;">
        <i class="fa-light fa-house"></i> Quay về trang chủ
    </a>
</main>

<?php 
require_once __DIR__ . '/footer.php'; 
?>