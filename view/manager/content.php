<div id="manager-page"> <?php
    require_once __DIR__ . '/../components/sidebar.php';
    require_once __DIR__ . '/../../app/daos/NongTrai_dao.php';
    require_once __DIR__ . '/../../app/daos/Kho_VatTu_dao.php';
    require_once __DIR__ . '/../../app/daos/Kho_NongSan_dao.php';
    require_once __DIR__ . '/../../app/daos/MuaVu_dao.php';
    require_once __DIR__ . '/../../app/daos/TaiChinh_dao.php';
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['farmIDSelect'])) {

        $_SESSION['currentFarmID'] = $_POST['farmIDSelect'];

        $sub_route = $_POST['sub_route'] ?? 'nongtrai';

        redirect('/manager/' . $sub_route);
    }
    $currentFarmID = $_SESSION['currentFarmID'] ?? null;
    
    $user_id = get_current_user_id();
    $farmList = NongTraiDao::getAllByUserId($pdo, $user_id);
    ?> <div id="content">
        <div id="top-bar">
            <button id="menu-toggle" class="sidebar-toggle-btn">
                <i class="fa fa-bars"></i>
            </button>
            <?php if(empty($farmList)): ?>
                <div>
                    <a href="<?php echo BASE_PATH; ?>/manager/nongtrai?tab=list">Xem danh sách nông trại</a>
                </div>
            <?php else:?>
                <form class="farm-dropdown" method="POST" action="">
                    <button type="button" class="farm-dropdown-button"> <?php
                    $selectedFarmName = "Chọn Nông Trại";
                    if ($currentFarmID && !empty($farmList)) {
                        foreach ($farmList as $farm) {
                            if ($farm->IDNongTrai == $currentFarmID) {
                                $selectedFarmName = e($farm->TenNongTrai);
                                break;
                            }
                        }
                    }
                    echo $selectedFarmName;
                    ?> <i class="fa fa-caret-down"></i>
                    </button>
                    <div class="farm-dropdown-content"> <?php
                        foreach ($farmList as $farm):?> 
                            <button type="submit" name="farmIDSelect" value="<?php echo e($farm->IDNongTrai); ?>"> <?php echo e($farm->TenNongTrai); ?> </button> 
                        <?php endforeach; ?> 
                    </div>
                </form>
            <?php endif; ?>
            <div id="top-bar-account">
                <ul>
                    <li><a href="<?php echo BASE_PATH; ?>/manager/profile"><i class="fa-solid fa-user"></i> <span class="hide-on-mobile">Tài khoản</span></a></li>
                    <li><a href="./?action=logout"><i class="fa-solid fa-arrow-right-from-bracket"></i> <span class="hide-on-mobile">Đăng xuất</span></a></li>
                </ul>
            </div>
        </div>
        <div id="main-content-area"> <?php
        switch ($sub_route) {
            case 'profile':
                require_once __DIR__ . '/profile/profile.php';
                break;
            case 'khudat':
                require_once __DIR__ . '/manage/khudat/index.php';
                break;
            case 'muavu':
                require_once __DIR__ . '/manage/muavu/index.php';
                break;
            case 'vattu':
                require_once __DIR__ . '/manage/vattu/index.php';
                break;
            case 'kho':
                require_once __DIR__ . '/manage/nongsan/index.php';
                break;
            case 'taichinh':
                require_once __DIR__ . '/manage/taichinh/index.php';
                break;
            case 'nhansu':
                require_once __DIR__ . '/manage/nhansu/index.php';
                break;
            
            case '':
            case 'nongtrai':
                require_once __DIR__ . '/manage/farm/index.php';
                break;
            default:
                require_once __DIR__ . '/../components/404.php';
                break;
        }
        ?> </div>
    </div>
</div>


<div id="modal-global-detail" class="overlay-css">
    <div class="popup" style="max-width: 600px;">
        <div class="popup-header">
            <h3 id="detail-title" style="color: var(--main); border-bottom: 2px solid var(--main); padding-bottom: 10px;">Chi tiết</h3>
            <span class="close" onclick="closeDetailModal()">&times;</span>
        </div>
        <div class="popup-content">
            <table class="detail-table" id="detail-table-body" style="width: 100%; border-collapse: collapse;">
                </table>
            
            <div style="text-align: right; margin-top: 20px;">
                <button class="btn-cancel" onclick="closeDetailModal()">Đóng</button>
            </div>
        </div>
    </div>
</div>


<script>
// Hàm mở Modal và hiển thị dữ liệu
function showDetail(title, dataObj) {
    // 1. Set tiêu đề
    document.getElementById('detail-title').innerText = title;

    // 2. Tạo nội dung bảng
    let html = '';
    for (const [label, value] of Object.entries(dataObj)) {
        // Kiểm tra nếu value là null hoặc undefined thì để trống
        let displayValue = (value === null || value === undefined) ? '' : value;
        html += `<tr>
                    <th>${label}</th>
                    <td>${displayValue}</td>
                </tr>`;
    }
    document.getElementById('detail-table-body').innerHTML = html;

    // 3. Hiển thị modal
    document.getElementById('modal-global-detail').classList.add('show');
}

function closeDetailModal() {
    document.getElementById('modal-global-detail').classList.remove('show');
}

const sidebar = document.getElementById('sidebar');
const menuToggle = document.getElementById('menu-toggle');
const sidebarClose = document.getElementById('sidebar-close');
const managerPage = document.getElementById('manager-page');
const mobileBreakpoint = 768;
const storageKey = 'vinafarmSidebarState';

function applySidebarState() {
    document.body.classList.add('preload-transitions');
    if (window.innerWidth > mobileBreakpoint) {
        const currentState = localStorage.getItem(storageKey);
        if (currentState === 'collapsed') {
            managerPage.classList.add('sidebar-collapsed');
        }
    }
    setTimeout(function() {
        document.body.classList.remove('preload-transitions');
    }, 50);
}

function toggleSidebar() {
    if (window.innerWidth <= mobileBreakpoint) {
        sidebar.classList.add('sidebar-active');
        menuToggle.classList.add('hidden');
    } else {
        managerPage.classList.toggle('sidebar-collapsed');
        if (managerPage.classList.contains('sidebar-collapsed')) {
            localStorage.setItem(storageKey, 'collapsed');
        } else {
            localStorage.setItem(storageKey, 'expanded');
        }
    }
}

function closeMobileSidebar() {
    sidebar.classList.remove('sidebar-active');
    menuToggle.classList.remove('hidden');
}

function applyActiveLink() {
    const currentPath = window.location.pathname;
    const navLinks = document.querySelectorAll('#manager ul li a');
    let bestMatch = null;
    let maxMatchLength = 0;
    navLinks.forEach(link => {
        const linkPath = new URL(link.href).pathname;
        const cleanCurrent = currentPath.replace(/\/$/, "");
        const cleanLink = linkPath.replace(/\/$/, "");
        if (cleanCurrent.startsWith(cleanLink)) {
            if (cleanLink.length > maxMatchLength) {
                maxMatchLength = cleanLink.length;
                bestMatch = link.parentElement;
            }
        }
    });
    navLinks.forEach(link => link.parentElement.classList.remove('active'));
    if (bestMatch) {
        bestMatch.classList.add('active');
    }
}
if (menuToggle) {
    menuToggle.onclick = toggleSidebar;
}
if (sidebarClose) {
    sidebarClose.onclick = closeMobileSidebar;
}
window.addEventListener('resize', () => {
    if (window.innerWidth > mobileBreakpoint) {
        sidebar.classList.remove('sidebar-active');
        menuToggle.classList.remove('hidden');
    } else {
        managerPage.classList.remove('sidebar-collapsed');
    }
});
applySidebarState();
document.addEventListener('DOMContentLoaded', applyActiveLink);
</script>

