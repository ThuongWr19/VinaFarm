<?php
require_once __DIR__ . '/layouts/header.php';
?>
    <main>
        <div id="sign-in">
            <div>
                <h1>Đăng ký</h1>
                
                <?php display_flash_message(); ?>

                <form action="index.php?action=register_submit" method="POST">
                    <label for="username">Tên đăng nhập:</label>
                    <input type="text" name="username" id="username" required>
                    
                    <label for="password">Mật khẩu:</label>
                    <input type="password" name="password" id="password" required>
                    
                    <label for="password_confirm">Nhập lại mật khẩu:</label>
                    <input type="password" name="password_confirm" id="password_confirm" required>
                    
                    <input type="submit" value="Đăng ký">
                </form>  
                <div id="more">
                    <a href="index.php?action=login" class="link">Đăng nhập</a>
                </div>
            </div>
        </div>
    </main>
<?php
require_once __DIR__ . '/layouts/footer.php';
?>