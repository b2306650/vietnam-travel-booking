<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản trị hệ thống Đặt Tour</title>

    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="/assets/js/notifications.js?v=<?= filemtime(__DIR__ . '/../../public/assets/js/notifications.js') ?>"></script>

    <style>
        :root {
            --admin-primary: #0d9488;
            --admin-secondary: #0ea5e9;
            --admin-text-dark: #1e293b;
            --admin-text-light: #ffffff;
            --admin-bg: #f8fafc;
            --sidebar-width: 280px;
            --shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Be Vietnam Pro', sans-serif;
            background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 50%, #f1f5f9 100%);
            background-attachment: fixed;
            color: var(--admin-text-dark);
            min-height: 100vh;
            overflow-x: hidden;
        }

        .admin-wrapper {
            display: flex;
        }

        .admin-sidebar {
            width: var(--sidebar-width);
            background: #1e293b;
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            z-index: 100;
            display: flex;
            flex-direction: column;
            box-shadow: 10px 0 30px rgba(0, 0, 0, 0.1);
        }

        .sidebar-brand {
            padding: 30px 25px;
            display: flex;
            align-items: center;
            gap: 12px;
            flex-shrink: 0;
        }

        .brand-image-logo {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            object-fit: cover;
            box-shadow: 0 0 15px rgba(45, 212, 191, 0.4);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .sidebar-brand span {
            color: white;
            font-weight: 900;
            font-size: 19px;
        }

        .sidebar-nav {
            padding: 0 15px;
            flex: 1;
            overflow-y: auto;
            overflow-x: hidden;
        }

        .sidebar-nav::-webkit-scrollbar {
            width: 4px;
        }

        .sidebar-nav::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 10px;
        }

        .nav-group {
            margin-bottom: 25px;
        }

        .nav-label {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: #2dd4bf;
            margin-left: 15px;
            margin-bottom: 12px;
            display: block;
            font-weight: 800;
            opacity: 0.8;
        }

        .sidebar-nav a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 13px 18px;
            color: #94a3b8;
            text-decoration: none;
            border-radius: 16px;
            margin-bottom: 4px;
            transition: 0.3s;
            font-weight: 600;
            font-size: 14px;
        }

        .sidebar-nav a i {
            font-size: 17px;
            opacity: 0.7;
        }

        .sidebar-nav a:hover {
            background: rgba(255, 255, 255, 0.05);
            color: white;
            transform: translateX(5px);
        }

        .sidebar-nav a.active {
            background: rgba(45, 212, 191, 0.1);
            color: #2dd4bf;
            border: 1px solid rgba(45, 212, 191, 0.2);
        }

        .logout-section {
            padding: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.05);
            flex-shrink: 0;
            background: #1e293b;
        }

        .btn-logout {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 18px;
            color: #f43f5e;
            text-decoration: none;
            font-weight: 700;
            transition: 0.3s;
            border-radius: 12px;
        }

        .btn-logout:hover {
            background: rgba(244, 63, 94, 0.1);
        }

        .admin-main {
            margin-left: var(--sidebar-width);
            flex: 1;
        }

        .admin-top-header {
            height: 80px;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            padding: 0 40px;
            position: sticky;
            top: 0;
            z-index: 90;
            background: rgba(248, 250, 252, 0.6);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(0, 0, 0, 0.03);
        }

        .header-actions {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .icon-btn {
            color: #64748b;
            font-size: 17px;
            text-decoration: none;
            transition: 0.3s;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            background: white;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
        }

        .icon-btn:hover {
            color: var(--admin-primary);
            transform: translateY(-3px);
        }

        .bell-container {
            position: relative !important;
            display: inline-flex !important;
        }

        #admin-bell {
            border: 0;
            padding: 0;
            cursor: pointer;
        }

        .notification-wrap {
            position: relative;
        }

        .notification-dropdown {
            position: absolute;
            top: calc(100% + 12px);
            right: 0;
            width: min(340px, calc(100vw - 32px));
            padding: 8px;
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            box-shadow: 0 16px 40px rgba(15, 23, 42, .16);
            z-index: 120;
        }

        .notification-dropdown[hidden] {
            display: none !important;
        }

        .notification-heading {
            padding: 10px 12px;
            color: #0f172a;
            font-size: 13px;
            font-weight: 800;
        }

        .notification-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 11px 12px;
            color: #334155;
            font-size: 13px;
            text-decoration: none;
            border-radius: 10px;
        }

        .notification-item:hover {
            color: #0d9488;
            background: #f0fdfa;
        }

        .notification-item-count {
            min-width: 24px;
            padding: 2px 7px;
            color: #be123c;
            background: #fff1f2;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 800;
            text-align: center;
        }

        .notification-empty {
            padding: 12px;
            color: #64748b;
            font-size: 12px;
        }

        .bell-container.has-notification i {
            color: #e11d48;
            animation: bell-pulse .8s ease-in-out 2;
        }

        @keyframes bell-pulse {

            0%,
            100% {
                transform: rotate(0);
            }

            25% {
                transform: rotate(-14deg);
            }

            75% {
                transform: rotate(14deg);
            }
        }

        .badge-count {
            position: absolute;
            top: -2px;
            right: -2px;
            background: #f43f5e;
            color: white;
            font-size: 9px;
            font-weight: 800;
            min-width: 18px;
            height: 18px;
            padding: 0 5px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid #fff;
            box-shadow: 0 3px 6px rgba(244, 63, 94, 0.3);
            z-index: 10;
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 12px;
            padding-left: 20px;
            border-left: 1px solid rgba(0, 0, 0, 0.05);
        }

        .user-avatar {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: #e0f2fe;
            color: #0369a1;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            font-weight: 800;
            overflow: hidden;
            border: 1px solid rgba(14, 165, 233, 0.3);
        }

        .user-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .page-content {
            padding: 35px 45px;
        }

        .page-title-box {
            margin-bottom: 30px;
        }

        .page-title-box h2 {
            font-size: 26px;
            font-weight: 800;
            color: #0f172a;
            letter-spacing: -0.5px;
            margin-bottom: 6px;
        }

        .page-title-box p {
            color: #64748b;
            font-size: 14.5px;
        }

        .nav-dropdown-toggle {
            display: flex !important;
            align-items: center;
            justify-content: space-between;
        }

        .submenu-arrow {
            transition: transform 0.3s ease;
        }
    </style>
</head>

<body>

    <aside class="admin-sidebar">
        <div class="sidebar-brand">
            <img src="https://hinhnenpowerpoint.app/wp-content/uploads/2025/06/Anh-Avatar-Capybara-Cute.jpg" class="brand-image-logo" alt="Logo">
            <span>Vietnam Travel</span>
        </div>

        <nav class="sidebar-nav">
            <!-- 1. DASHBOARD TỔNG QUAN -->
            <div class="nav-group">
                <span class="nav-label">Thống kê sàn</span>
                <a href="/admin/dashboard" class="<?= ($view ?? '') === 'dashboard' ? 'active' : '' ?>">
                    <i class="fas fa-chart-pie"></i> <span>Bảng Thống Kê</span>
                </a>
            </div>

            <!-- 2. PHÂN HỆ QUẢN LÝ TOURS & THƯƠNG MẠI ĐIỆN TỬ -->
            <div class="nav-group">
                <span class="nav-label">Thương mại điện tử</span>

                <a href="javascript:void(0)" class="nav-dropdown-toggle active" onclick="toggleSubMenu('tourSubMenu', this)">
                    <div style="display: flex; align-items: center; gap: 12px;">
                        <i class="fas fa-map-marked-alt"></i> <span>Quản lý Tours</span>
                    </div>
                    <i class="fas fa-angle-down submenu-arrow"></i>
                </a>

                <div class="submenu-list" id="tourSubMenu" style="display: block; padding-left: 15px; margin-top: 5px;">
                    <a href="/admin/tours" class="<?= ($view ?? '') === 'tours/index' ? 'active' : '' ?>">
                        <i class="fas fa-list-ul"></i> <span>Danh sách Tours</span>
                    </a>
                    <a href="/admin/tours/create" class="<?= ($view ?? '') === 'tours/create' ? 'active' : '' ?>">
                        <i class="fas fa-plus-circle"></i> <span>Thêm Tours Mới</span>
                    </a>
                    <a href="/admin/tours/stats" class="<?= ($view ?? '') === 'tours/stats' ? 'active' : '' ?>">
                        <i class="fas fa-chart-line"></i> <span>Báo cáo Doanh thu</span>
                    </a>
                    <a href="/admin/bookings" class="<?= ($view ?? '') === 'bookings/index' ? 'active' : '' ?>">
                        <i class="fas fa-shopping-cart"></i> <span>Quản lý Booking</span>

                    </a>
                    <!-- THÊM DÒNG NÀY -->
                    <a href="/admin/schedules/assignments" class="<?= ($view ?? '') === 'tours/assignments' ? 'active' : '' ?>">
                        <i class="fas fa-calendar-check"></i> <span>Phân công HDV</span>
                    </a>
                    <a href="/admin/pickup-points" class="<?= ($view ?? '') === 'tours/pickup-points' ? 'active' : '' ?>">
                        <i class="fas fa-map-signs"></i> <span>Điểm khởi hành &amp; Đón</span>
                    </a>
                    <a href="/admin/promotions" class="<?= ($view ?? '') === 'promotions' ? 'active' : '' ?>">
                        <i class="fas fa-ticket-alt"></i> <span>Mã Khuyến Mãi</span>
                    </a>
                </div>
            </div>

            <!-- 3. HỆ THỐNG & CỘNG ĐỒNG -->
            <div class="nav-group">
                <span class="nav-label">Quản trị cộng đồng</span>
                <a href="/admin/users" class="<?= ($view ?? '') === 'users' ? 'active' : '' ?>">
                    <i class="fas fa-users-cog"></i> <span>Khách hàng</span>
                </a>
                <a href="/admin/employees" class="<?= ($view ?? '') === 'employees' ? 'active' : '' ?>">
                    <i class="fas fa-user-tie"></i> <span>Nhân viên</span>
                </a>
                <a href="/admin/locations" class="<?= ($view ?? '') === 'locations' ? 'active' : '' ?>">
                    <i class="fas fa-map-pin"></i> <span>Địa danh du lịch</span>
                </a>
                <a href="/admin/reports" class="<?= ($view ?? '') === 'reports' ? 'active' : '' ?>">
                    <i class="fas fa-flag-checkered text-warning"></i> <span>Báo cáo vi phạm</span>
                </a>
                <a href="/admin/guide-reports" class="<?= ($view ?? '') === 'guide-reports' ? 'active' : '' ?>">
                    <i class="fas fa-clipboard-check"></i> <span>Báo cáo HDV</span>
                </a>
                <a href="/admin/chat" class="<?= ($view ?? '') === 'chat' ? 'active' : '' ?>">
                    <i class="fas fa-comments"></i> <span>Tư vấn khách hàng</span>
                </a>
            </div>
        </nav>

        <div class="logout-section">
            <a href="javascript:void(0)" onclick="handleLogout()" class="btn-logout">
                <i class="fas fa-sign-out-alt"></i> <span>Rời hệ thống</span>
            </a>
        </div>
    </aside>

    <main class="admin-main">
        <header class="admin-top-header">
            <div class="header-actions">
                <a href="/" target="_blank" class="icon-btn" title="Xem Trang Chủ Khách Hàng">
                    <i class="fas fa-external-link-alt"></i>
                </a>

                <div class="notification-wrap">
                    <button type="button" id="admin-bell" class="icon-btn bell-container"
                        title="Thông báo quản trị" aria-label="Thông báo quản trị" aria-expanded="false"
                        aria-controls="admin-notification-panel">
                        <i class="far fa-bell"></i>
                        <span class="badge-count" id="bell-count" style="display: none;">0</span>
                    </button>
                    <div class="notification-dropdown" id="admin-notification-panel" hidden>
                        <div class="notification-heading">Thông báo cần xử lý</div>
                        <a class="notification-item" href="/admin/bookings?tab=pending" id="booking-notification">
                            <span>Đơn đặt tour / yêu cầu hủy</span>
                            <span class="notification-item-count" id="booking-notification-count">0</span>
                        </a>
                        <a class="notification-item" href="/admin/chat?status=unresponded" id="chat-notification">
                            <span>Tin nhắn khách chưa trả lời</span>
                            <span class="notification-item-count" id="chat-notification-count">0</span>
                        </a>
                        <a class="notification-item" href="/admin/reports" id="report-notification">
                            <span>Báo cáo vi phạm chờ xử lý</span>
                            <span class="notification-item-count" id="report-notification-count">0</span>
                        </a>
                        <a class="notification-item" href="/admin/guide-reports" id="guide-report-notification">
                            <span>Báo cáo HDV mới</span>
                            <span class="notification-item-count" id="guide-report-notification-count">0</span>
                        </a>
                        <div class="notification-empty" id="notification-empty" hidden>Hiện chưa có thông báo mới.</div>
                    </div>
                </div>

                <!-- PROFILE ADMIN LẤY TỰ ĐỘNG TỪ SESSION -->
                <div class="user-profile">
                    <div style="text-align: right;">
                        <p style="font-size: 13px; font-weight: 700; color: #1e293b;">
                            <?= htmlspecialchars($_SESSION['username'] ?? 'Quản trị viên') ?>
                        </p>
                        <p style="font-size: 10px; color: #0d9488; font-weight: 600; text-transform: uppercase;">
                            <?= htmlspecialchars($_SESSION['role'] ?? 'ADMIN') ?>
                        </p>
                    </div>
                    <div class="user-avatar">
                        <?php if (!empty($_SESSION['avatar'])): ?>
                            <img src="<?= htmlspecialchars($_SESSION['avatar'], ENT_QUOTES, 'UTF-8') ?>" alt="Avatar" onerror="this.onerror=null;this.src='/assets/images/default-avatar.svg'">
                        <?php else: ?>
                            <?= strtoupper(substr($_SESSION['username'] ?? 'AD', 0, 2)) ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </header>

        <div class="page-content">
            <?php if (!in_array(($view ?? ''), ['employees', 'chat', 'guide-reports'], true)): ?>
                <div class="page-title-box">
                    <h2>
                        <?php echo match ($view ?? '') {
                            'dashboard'       => 'Thống kê tổng quan sàn',
                            'tours/index'     => 'Quản lý danh sách Tours',
                            'tours/create'    => 'Thêm mới gói Tour du lịch',
                            'tours/edit'      => 'Chỉnh sửa thông tin Tour',
                            'tours/detail'    => 'Chi tiết Tour du lịch',
                            'tours/stats'     => 'Báo cáo hiệu quả & Doanh thu Tour',
                            'bookings/index'  => 'Quản lý đơn đặt tour (Booking)',
                            'bookings/detail' => 'Chi tiết hóa đơn Booking',
                            'promotions'      => 'Quản lý mã khuyến mãi & giảm giá',
                            'users'           => 'Quản lý thông tin khách hàng',
                            'locations'       => 'Danh sách địa danh du lịch',
                            'reports'         => 'Quản lý báo cáo vi phạm cộng đồng',
                            'guide-reports'   => 'Báo cáo hoàn thành từ HDV',
                            'chat'            => 'Trung tâm tư vấn khách hàng',
                            'tours/pickup-points' => 'Quản lý Điểm khởi hành & Điểm đón',
                            default           => ''
                        }; ?>
                    </h2>
                    <p>Hệ thống Quản trị Thương mại điện tử Du lịch Việt Nam.</p>
                </div>
            <?php endif; ?>

            <div class="view-container">
                <?php if (isset($view)) {
                    $viewFile = __DIR__ . '/' . $view . '.php';
                    if (file_exists($viewFile)) {
                        require $viewFile;
                    } else {
                        echo "<div style='padding:20px;background:#fee2e2;color:#b91c1c;border-radius:12px;'>Chưa có file view: <b>{$view}.php</b></div>";
                    }
                } ?>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function handleLogout() {
            Swal.fire({
                title: 'Đăng xuất?',
                text: "Bạn có chắc muốn rời khỏi hệ thống quản trị?",
                icon: 'info',
                showCancelButton: true,
                confirmButtonColor: '#0d9488',
                cancelButtonColor: '#f1f5f9',
                confirmButtonText: '<span style="color:white">Xác nhận</span>',
                cancelButtonText: '<span style="color:#64748b">Hủy</span>',
                padding: '2em',
                borderRadius: '24px'
            }).then((result) => {
                if (result.isConfirmed) window.location.href = '/admin/logout';
            });
        }

        function toggleSubMenu(menuId, element) {
            const submenu = document.getElementById(menuId);
            if (submenu.style.display === 'none' || submenu.style.display === '') {
                submenu.style.display = 'block';
                element.classList.add('submenu-open');
            } else {
                submenu.style.display = 'none';
                element.classList.remove('submenu-open');
            }
        }

        let lastNotificationCounts = null;
        let notificationRequestInProgress = false;

        function updateNotificationItem(linkId, countId, count) {
            const link = document.getElementById(linkId);
            const countElement = document.getElementById(countId);
            link.hidden = count === 0;
            countElement.textContent = count > 99 ? '99+' : String(count);
        }

        async function checkAdminNotifications() {
            if (notificationRequestInProgress || document.visibilityState !== 'visible') return;
            notificationRequestInProgress = true;

            try {
                const response = await fetch('/admin/api/notifications', {
                    cache: 'no-store',
                    headers: {
                        'Accept': 'application/json'
                    }
                });
                if (!response.ok) {
                    throw new Error('Notification request failed with status ' + response.status);
                }

                const data = await response.json();
                const total = Number(data.pendingCount);
                const reports = Number(data.reports);
                const chats = Number(data.unansweredChats);
                const bookings = Number(data.pendingBookings);
                const guideReports = Number(data.guideReports);
                if (![total, reports, chats, bookings, guideReports].every(Number.isFinite)) {
                    throw new Error('Invalid notification response');
                }

                const badge = document.getElementById('bell-count');
                badge.textContent = total > 99 ? '99+' : String(total);
                badge.style.display = total > 0 ? 'flex' : 'none';
                document.getElementById('admin-bell').setAttribute('aria-label', total > 0 ?
                    'Thông báo quản trị: ' + total + ' mục cần xử lý' :
                    'Thông báo quản trị: không có mục mới');

                updateNotificationItem('booking-notification', 'booking-notification-count', bookings);
                updateNotificationItem('chat-notification', 'chat-notification-count', chats);
                updateNotificationItem('report-notification', 'report-notification-count', reports);
                updateNotificationItem('guide-report-notification', 'guide-report-notification-count', guideReports);
                const emptyMessage = document.getElementById('notification-empty');
                emptyMessage.textContent = 'Hiện chưa có thông báo mới.';
                emptyMessage.hidden = total > 0;

                const hasNewNotifications = lastNotificationCounts !== null && (
                    reports > lastNotificationCounts.reports ||
                    chats > lastNotificationCounts.chats ||
                    bookings > lastNotificationCounts.bookings ||
                    guideReports > lastNotificationCounts.guideReports
                );
                if (hasNewNotifications) {
                    const bell = document.getElementById('admin-bell');
                    bell.classList.remove('has-notification');
                    void bell.offsetWidth;
                    bell.classList.add('has-notification');
                    window.setTimeout(() => bell.classList.remove('has-notification'), 1800);
                }
                lastNotificationCounts = {
                    reports,
                    chats,
                    bookings,
                    guideReports
                };
            } catch (error) {
                console.error('Không thể cập nhật thông báo quản trị:', error);
                if (lastNotificationCounts === null) {
                    const empty = document.getElementById('notification-empty');
                    empty.textContent = 'Không thể tải thông báo. Hệ thống sẽ thử lại.';
                    empty.hidden = false;
                }
            } finally {
                notificationRequestInProgress = false;
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            const bell = document.getElementById('admin-bell');
            const panel = document.getElementById('admin-notification-panel');
            bell.addEventListener('click', () => {
                const isOpen = !panel.hidden;
                panel.hidden = isOpen;
                bell.setAttribute('aria-expanded', String(!isOpen));
            });
            document.addEventListener('click', (event) => {
                if (!event.target.closest('.notification-wrap')) {
                    panel.hidden = true;
                    bell.setAttribute('aria-expanded', 'false');
                }
            });
            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape') {
                    panel.hidden = true;
                    bell.setAttribute('aria-expanded', 'false');
                }
            });

            checkAdminNotifications();
            setInterval(checkAdminNotifications, 5000);
            document.addEventListener('visibilitychange', () => {
                if (document.visibilityState === 'visible') checkAdminNotifications();
            });
        });
    </script>
</body>

</html>