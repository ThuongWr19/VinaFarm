<?php
require_once __DIR__ . '/layouts/header.php';
?>
    <main>
        <div id="sign-in">
            <div>
                <h1>Đăng nhập</h1>

                <?php display_flash_message(); ?>

                <form action="index.php?action=login_submit" method="POST">
                    <label for="username">Tên đăng nhập:</label>
                    <input type="text" name="username" id="username" required>
                    
                    <label for="password">Mật khẩu:</label>
                    <input type="password" name="password" id="password" required>
                    
                    <input type="submit" value="Đăng nhập">
                </form>  
                <div id="more">
                    <a href="index.php?action=register" class="link">Đăng ký</a>
                </div>
            </div>
        </div>
    </main>
<?php
require_once __DIR__ . '/layouts/footer.php';
?>