<?php
require_once __DIR__ . '/layouts/header.php';
require_once __DIR__ . '/source/core/database.php';
?>
    <main>
        <div id="sign-up">
            <div>
                <h1>Đăng ký</h1>
            <form action="#">
                <label for="username">Tên đăng nhập:</label>
                <input type="text" name="username" id="" required>
                  <label for="password">Mật khẩu:</label>
                <input type="password" name="password" id="" required>
                <label for="password">Nhập lại mật khẩu:</label>
                <input type="password" name="password" id="" required>
                <input type="submit" value="Đăng ký">
            </form>  
            <div id="more">
                <a href="#">Đăng nhập</a>
            </div>
            </div>
        </div>

    </main>
<?php
require_once __DIR__ . '/layouts/footer.php';
?>
