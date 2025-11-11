

        <header>
            <ul id="nav">
                <li id="logo">
                    <a href="./">
                        <img src="./public/assets/logo.png" alt="logo">
                        <p>VinaFarm</p>
                    </a>
                </li>
                <li id="right">
                    <?php if (is_logged_in()): ?>
                        <a href="./manager" class="link">Quản lý</a>
                        <a href="./?action=logout" class="link">Đăng xuất</a>
                    <?php else: ?>
                        <a href="./login" class="link"><i class="fa-solid fa-arrow-right-to-bracket"></i> Đăng nhập</a>
                        <a href="./register" class="link">Đăng ký</a>
                    <?php endif; ?>
                </li>
            </ul>
        </header>

