<?php
require_once __DIR__ . '/../components/header.php';
require_once __DIR__ . '/../../app/controllers/AuthController.php';
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST)){
    $authController = new AuthController($pdo);
    $authController->register();
}
?> <main>
    <div id="sign-up">
        <div>
            <h1>Đăng ký</h1> 
            <?php display_flash_message(); ?> 
            <form action="" method="POST">
                <label for="username">Họ và Tên:</label>
                <input type="text" name="fullname" id="fullname" required>
                <label for="username">Tên đăng nhập:</label>
                <input type="text" name="username" id="username" required>
                <label for="password">Mật khẩu:</label>
                <input type="password" name="password" id="password" required>
                <label for="password_confirm">Nhập lại mật khẩu:</label>
                <input type="password" name="password_confirm" id="password_confirm" required>
                <input type="submit" value="Đăng ký">
            </form>
            <div id="more">
                <a href="./login" class="link">Đăng nhập</a>
            </div>
        </div>
    </div>
</main> <?php
require_once __DIR__ . '/../components/footer.php';
?>

