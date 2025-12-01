<div id="sidebar">
    <div id="top">
        <button id="sidebar-close" class="sidebar-toggle-btn">
            <i class="fa fa-times"></i>
        </button>
        <a href="<?php echo BASE_PATH; ?>/home">
            <img src="<?php echo BASE_PATH; ?>/public/assets/logo.png" alt="logo">
            <p><span class="sidebar-text">VinaFarm</span></p>
        </a>
    </div>
    <div id="manager">
        <ul>
            <li class="<?php echo ($sub_route === 'khudat') ? 'active' : ''; ?>">
                <a href="<?php echo BASE_PATH; ?>/manager/nongtrai">
                    <i class="fa-solid fa-house-chimney-window"></i>
                    <span class="sidebar-text">Thiết lập nông trại</span>
                </a>
            </li>
            <li class="<?php echo ($sub_route === 'khudat') ? 'active' : ''; ?>">
                <a href="<?php echo BASE_PATH; ?>/manager/khudat">
                    <i class="fa-solid fa-layer-group"></i>
                    <span class="sidebar-text">Quản lý khu đất</span>
                </a>
            </li>
            <li class="<?php echo ($sub_route === 'canhtac') ? 'active' : ''; ?>">
                <a href="<?php echo BASE_PATH; ?>/manager/canhtac">
                    <i class="fa-solid fa-tree"></i>
                    <span class="sidebar-text">Quản lý canh tác</span>
                </a>
            </li>
            <li class="<?php echo ($sub_route === 'vattu') ? 'active' : ''; ?>">
                <a href="<?php echo BASE_PATH; ?>/manager/vattu">
                    <i class="fa-solid fa-screwdriver-wrench"></i>
                    <span class="sidebar-text">Quản lý vật tư</span>
                </a>
            </li>
            <li class="<?php echo ($sub_route === 'nongsan') ? 'active' : ''; ?>">
                <a href="<?php echo BASE_PATH; ?>/manager/kho">
                    <i class="fa-solid fa-wheat-awn"></i>
                    <span class="sidebar-text">Quản lý kho & tiêu thụ</span>
                </a>
            </li>
            <li class="<?php echo ($sub_route === 'taichinh') ? 'active' : ''; ?>">
                <a href="<?php echo BASE_PATH; ?>/manager/taichinh">
                    <i class="fa-solid fa-coins"></i>
                    <span class="sidebar-text">Quản lý tài chính</span></a>
            </li>
            <li class="<?php echo ($sub_route === 'taichinh') ? 'active' : ''; ?>">
                <a href="<?php echo BASE_PATH; ?>/manager/nhansu">
                    <i class="fa-solid fa-people-line"></i>
                    <span class="sidebar-text">Quản lý nhân sự</span></a>
            </li>
        </ul>
    </div>
</div>