<?php
require_once __DIR__ . '/../components/header.php';
?>
    <main>
        <div id="sign-in">
            <div>
                <h1>Đăng nhập</h1>

                <?php display_flash_message(); ?>

                <form action="?action=login_submit" method="POST">
                    <label for="username">Tên đăng nhập:</label>
                    <input type="text" name="username" id="username" value="test" required>
                    
                    <label for="password">Mật khẩu:</label>
                    <input type="password" name="password" id="password" value="1" required>
                    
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

