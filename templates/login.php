<?php
require_once __DIR__ . '/layouts/header.php';
?>
    <main>
        <div id="sign-in">
            <div>
                <h1>Đăng nhập</h1>
            <form action="#">
                <label for="username">Tên đăng nhập:</label>
                <input type="text" name="username" id="" required>
                  <label for="password">Mật khẩu:</label>
                <input type="password" name="password" id="" required>
                <input type="submit" value="Đăng nhập">
            </form>  
            <div id="more">
                <a href="#">Đăng ký</a>
            </div>
            </div>
        </div>

    </main>
<?php
require_once __DIR__ . '/layouts/footer.php';
?>