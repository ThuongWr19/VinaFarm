<div id="sidebar">
    <div id="top">
        <a href="<?php echo BASE_PATH; ?>/home">
            <img src="<?php echo BASE_PATH; ?>/public/assets/logo.png" alt="logo">
            <p>VinaFarm</p>
        </a>
        <!-- <form id="farm_select_form" action="./manager" method="GET">
                <select name="farm_id" onchange="this.form.submit();" id="farm">
                    <option value="">Chọn nông trại</option>
                    <option value="1">Farm 1</option>
                    <option value="2">Farm 2</option>
                    <option value="3">Farm 3</option>
                    <option value="4">Farm 4</option>
                </select>
            </form> -->
        <div class="farm-dropdown">
            <button class="farm-dropdown-button">
                <?php
                echo "Chọn Nông Trại";
                ?>
                <i class="fa fa-caret-down"></i> </button>
            <div class="farm-dropdown-content">
                <a href="<?php echo BASE_PATH; ?>/manager?farm_id=1">Farm 1</a>
                <a href="<?php echo BASE_PATH; ?>/manager?farm_id=2">Farm 2</a>
                <a href="<?php echo BASE_PATH; ?>/manager?farm_id=3">Farm 3</a>
                <a href="<?php echo BASE_PATH; ?>/manager?farm_id=4">Farm 4</a>
            </div>
        </div>
    </div>
    <div id="manager">
        <ul>
            <li><a href="<?php echo BASE_PATH; ?>/manager/nongtrai">Thông tin nông trại</a></li>
            <li><a href="<?php echo BASE_PATH; ?>/manager/canhtac">Quản lý canh tác</a></li>
            <li><a href="<?php echo BASE_PATH; ?>/manager/vattu">Quản lý vật tư</a></li>
            <li><a href="<?php echo BASE_PATH; ?>/manager/nongsan">Quản lý kho nông sản</a></li>
            <li><a href="<?php echo BASE_PATH; ?>/manager/taichinh">Quản lý tài chính</a></li>
        </ul>
    </div>
    <div id="account">
        <ul>
            <li><a href="#">Tài khoản</a></li>
            <li><a href="./?action=logout">Đăng xuất</a></li>
        </ul>
    </div>
</div>