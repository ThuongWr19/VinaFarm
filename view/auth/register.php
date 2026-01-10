<?php
require_once __DIR__ . '/../components/header.php'; //
?> 
<main>
    <div id="sign-up">
        <div>
            <h1>Đăng ký</h1> 
            <?php display_flash_message(); ?> 
            <form action="" method="POST">
                <label for="fullname">Họ và Tên:</label>
                <input type="text" name="fullname" id="fullname" required placeholder="Nguyễn Văn A">
                
                <label for="username">Tên đăng nhập:</label>
                <input type="text" name="username" id="username" required placeholder="username123">
                
                <label for="password">Mật khẩu:</label>
                <div class="password-wrapper">
                    <input type="password" name="password" id="password" required 
                           title="Mật khẩu phải có ít nhất 8 ký tự, bao gồm chữ hoa, số và ký tự đặc biệt."
                           placeholder="Nhập mật khẩu">
                    <i class="fa-solid fa-eye toggle-password" onclick="togglePassword('password', this)"></i>
                </div>
                <small style="color: #666; font-size: 0.7rem; display: block; margin-bottom: 10px;">
                    * Yêu cầu: Ít nhất 8 ký tự, gồm chữ hoa, số và ký tự đặc biệt.
                </small>

                <label for="password_confirm">Nhập lại mật khẩu:</label>
                <div class="password-wrapper">
                    <input type="password" name="password_confirm" id="password_confirm" required placeholder="Nhập lại mật khẩu">
                    <i class="fa-solid fa-eye toggle-password" onclick="togglePassword('password_confirm', this)"></i>
                </div>
                
                <input type="submit" value="Đăng ký">
            </form>
            <div id="more">
                <a href="./login" class="link">Đăng nhập</a>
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