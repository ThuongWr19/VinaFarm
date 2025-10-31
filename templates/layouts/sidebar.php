<div id="sidebar">
    <div id="top">
        <a href="./index.php">
            <img src="./assets/logo.png" alt="logo">
            <p>VinaFarm</p>
        </a>
        <form id="farm_select_form" action="index.php?action=manager" method="GET">
            <input type="hidden" name="action" value="manager">
            <select name="farm_id" onchange="this.form.submit();" id="farm">
                <option value="">Chọn nông trại</option>
                <option value="1">Farm 1</option>
                <option value="2">Farm 2</option>
                <option value="3">Farm 3</option>
                <option value="4">Farm 4</option>
            </select>
        </form>
    </div>
    <div id="manager">
        <ul>
            <li><a href="#">Thông tin nông trại</a></li>
            <li><a href="#">Quản lý canh tác</a></li>
            <li><a href="#">Quản lý vật tư</a></li>
            <li><a href="#">Quản lý kho nông sản</a></li>
            <li><a href="#">Quản lý tài chính</a></li>
        </ul>
    </div>
    <div id="account">
        <ul>
            <li><a href="#">Tài khoản</a></li>
            <li><a href="#">Đăng xuất</a></li>
        </ul>
    </div>
</div>