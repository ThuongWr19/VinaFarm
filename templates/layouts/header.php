

        <header>
            <ul id="nav">
                <li id="logo">
                    <a href="./index.php">
                        <img src="./assets/logo.png" alt="logo">
                        <p>VinaFarm</p>
                    </a>
                </li>
                <li id="right">
                    <?php if (is_logged_in()): ?>
                        <a href="./index.php?action=manager" class="link">Quản lý</a>
                        <a href="./index.php?action=logout" class="link">Đăng xuất</a>
                    <?php else: ?>
                        <a href="./index.php?action=login" class="link"><i class="fa-solid fa-arrow-right-to-bracket"></i> Đăng nhập</a>
                        <a href="./index.php?action=register" class="link">Đăng ký</a>
                    <?php endif; ?>
                </li>
            </ul>
        </header>

