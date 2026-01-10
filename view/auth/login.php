<?php
require_once __DIR__ . '/../components/header.php'; //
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
                    <div class="password-wrapper">
                        <input type="password" name="password" id="password" value="123" required>
                        <i class="fa-solid fa-eye toggle-password" onclick="togglePassword('password', this)"></i>
                    </div>
                    
                    <input type="submit" value="Đăng nhập">
                </form>  
                <div id="more">
                    <a href="./register" class="link">Đăng ký</a>
                </div>
            </div>
        </div>
    </main>

    <script>
        function togglePassword(inputId, icon) {
            const input = document.getElementById(inputId);
            if (input.type === "password") {
                input.type = "text";
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = "password";
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }
    </script>
<?php
require_once __DIR__ . '/../components/footer.php';
?>