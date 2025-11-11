<div id="sidebar">
    <div id="top">
        <a href="./home">
            <img src="./public/assets/logo.png" alt="logo">
            <p>VinaFarm</p>
        </a>
        <form id="farm_select_form" action="./manager" method="GET">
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
            <li><a href="?type=farm-manager">Thông tin nông trại</a></li>
            <li><a href="?type=farm-manager">Quản lý canh tác</a></li>
            <li><a href="?type=farm-manager">Quản lý vật tư</a></li>
            <li><a href="?type=farm-manager">Quản lý kho nông sản</a></li>
            <li><a href="?type=farm-manager">Quản lý tài chính</a></li>
        </ul>
    </div>
    <div id="account">
        <ul>
            <li><a href="#">Tài khoản</a></li>
            <li><a href="./?action=logout">Đăng xuất</a></li>
        </ul>
    </div>
</div>