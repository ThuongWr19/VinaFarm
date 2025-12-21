<?php
require_once __DIR__ . '/../components/header.php';

require_once __DIR__ . '/../../app/controllers/AuthController.php';
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST)){
    $authController = new AuthController($pdo);
    $authController->login();
}
?>
    <main>
        <div id="sign-in">
            <div>
                <h1>Đăng nhập</h1>

                <?php display_flash_message(); ?>

                <form action="" method="POST">
                    <label for="username">Tên đăng nhập:</label>
                    <input type="text" name="username" id="username" value="chu" required>
                    
                    <label for="password">Mật khẩu:</label>
                    <input type="password" name="password" id="password" value="123" required>
                    
                    <input type="submit" value="Đăng nhập">
                </form>  
                <div id="more">
                    <a href="./register" class="link">Đăng ký</a>
                </div>
            </div>
        </div>
    </main>
<?php
require_once __DIR__ . '/../components/footer.php';
?>

