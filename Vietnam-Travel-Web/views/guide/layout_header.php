<?php
if (session_status() === PHP_SESSION_NONE) session_start();
$currentUri = parse_url($_SERVER['REQUEST_URI'] ?? '/guide', PHP_URL_PATH);
$guideName = $guide['hoten'] ?? $_SESSION['username'] ?? 'Hướng dẫn viên';
$guideCode = $guide['mahdv'] ?? $guide['manhanvien'] ?? 'HDV';
$guideAvatar = !empty($guide['hinh_dai_dien'])
    ? $guide['hinh_dai_dien']
    : (!empty($_SESSION['avatar']) ? $_SESSION['avatar'] : '/assets/images/default-avatar.svg');

$weekdayLabels = [
    'Sunday'    => 'Chủ Nhật',
    'Monday'    => 'Thứ Hai',
    'Tuesday'   => 'Thứ Ba',
    'Wednesday' => 'Thứ Tư',
    'Thursday'  => 'Thứ Năm',
    'Friday'    => 'Thứ Sáu',
    'Saturday'  => 'Thứ Bảy'
];
$todayLabel = ($weekdayLabels[date('l')] ?? date('l')) . ', ' . date('d/m/Y');
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'Cổng Hướng Dẫn Viên - Vietnam Travel', ENT_QUOTES, 'UTF-8') ?></title>

    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" defer></script>

    <style>
        :root {
            --admin-primary: #0d9488;
            --admin-primary-dark: #0f766e;
            --admin-secondary: #0ea5e9;
            --admin-text-dark: #1e293b;
            --brand-teal: #0d9488;
            --brand-teal-hover: #0f766e;
            --text-dark: #0f172a;
            --text-gray: #64748b;
            --border-card: #e2e8f0;
            --sidebar-width: 280px;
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

        /* ================= SIDEBAR KIỂU ADMIN ================= */
        .guide-sidebar {
            width: var(--sidebar-width);
            background: #1e293b;
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            z-index: 1050;
            display: flex;
            flex-direction: column;
            box-shadow: 10px 0 30px rgba(0, 0, 0, 0.1);
            transition: transform 0.25s ease;
        }

        .sidebar-brand {
            padding: 30px 25px;
            display: flex;
            align-items: center;
            gap: 12px;
            flex-shrink: 0;
        }

        .brand-icon-logo {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: rgba(45, 212, 191, 0.15);
            color: #2dd4bf;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            border: 1px solid rgba(45, 212, 191, 0.35);
            box-shadow: 0 0 15px rgba(45, 212, 191, 0.25);
            flex-shrink: 0;
        }

        .sidebar-brand-text strong {
            display: block;
            color: #ffffff;
            font-weight: 900;
            font-size: 18px;
            line-height: 1.2;
        }

        .sidebar-brand-text span {
            display: block;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.5px;
            color: #2dd4bf;
            text-transform: uppercase;
            margin-top: 2px;
        }

        .sidebar-nav {
            padding: 0 15px;
            flex: 1;
            overflow-y: auto;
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

        .sidebar-links {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .sidebar-links a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 13px 18px;
            color: #94a3b8;
            text-decoration: none;
            border-radius: 16px;
            margin-bottom: 6px;
            transition: 0.25s;
            font-weight: 600;
            font-size: 14px;
        }

        .sidebar-links a i {
            font-size: 17px;
            width: 20px;
            text-align: center;
            opacity: 0.8;
        }

        .sidebar-links a:hover {
            background: rgba(255, 255, 255, 0.05);
            color: #ffffff;
            transform: translateX(5px);
        }

        .sidebar-links li.active a {
            background: rgba(45, 212, 191, 0.12);
            color: #2dd4bf;
            border: 1px solid rgba(45, 212, 191, 0.25);
        }

        .logout-section {
            padding: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.05);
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
            font-size: 14px;
            transition: 0.25s;
            border-radius: 12px;
        }

        .btn-logout:hover {
            background: rgba(244, 63, 94, 0.12);
            color: #fb7185;
        }

        /* ================= NỘI DUNG CHÍNH ================= */
        .app-main {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            padding: 35px 45px 60px;
        }

        .guide-top-header {
            height: 80px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 45px;
            margin: -35px -45px 30px;
            position: sticky;
            top: 0;
            z-index: 90;
            background: rgba(248, 250, 252, 0.72);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(15, 23, 42, 0.05);
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .mobile-menu-btn {
            display: none;
            width: 40px;
            height: 40px;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            background: #ffffff;
            color: #0f172a;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }

        .status-pill {
            background: #ecfdf5;
            color: #059669;
            border: 1px solid #a7f3d0;
            padding: 6px 14px;
            border-radius: 50px;
            font-size: 12px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 7px;
        }

        .status-pill::before {
            content: "";
            width: 8px;
            height: 8px;
            background: #10b981;
            border-radius: 50%;
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.2);
        }

        .date-str {
            font-size: 13px;
            color: #64748b;
            font-weight: 600;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .icon-btn {
            color: #64748b;
            font-size: 16px;
            text-decoration: none;
            transition: 0.25s;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            background: #ffffff;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
        }

        .icon-btn:hover {
            color: var(--admin-primary);
            transform: translateY(-2px);
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 12px;
            padding-left: 18px;
            border-left: 1px solid rgba(0, 0, 0, 0.06);
        }

        .user-profile-meta {
            text-align: right;
            line-height: 1.3;
        }

        .user-profile-meta strong {
            display: block;
            font-size: 13.5px;
            font-weight: 700;
            color: #1e293b;
        }

        .user-profile-meta small {
            font-size: 10.5px;
            color: #0d9488;
            font-weight: 700;
            text-transform: uppercase;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid rgba(13, 148, 136, 0.3);
            background: #e0f2fe;
            flex-shrink: 0;
        }

        .user-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .page-title-box {
            margin-bottom: 24px;
        }

        .page-title-box h1,
        .page-title-box h2 {
            font-size: 26px;
            font-weight: 850;
            color: #0f172a;
            letter-spacing: -0.5px;
            margin-bottom: 5px;
        }

        .page-title-box p {
            color: #64748b;
            font-size: 14px;
            margin-bottom: 0;
        }

        .sidebar-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.45);
            z-index: 1040;
        }

        @media (max-width: 991px) {
            .guide-sidebar {
                transform: translateX(-100%);
            }

            .guide-sidebar.open {
                transform: translateX(0);
            }

            .sidebar-backdrop.open {
                display: block;
            }

            .app-main {
                margin-left: 0;
                padding: 20px 18px 50px;
            }

            .guide-top-header {
                margin: -20px -18px 22px;
                padding: 0 18px;
                height: 70px;
            }

            .mobile-menu-btn {
                display: inline-flex;
            }

            .date-str {
                display: none;
            }
        }
    </style>
</head>

<body>

    <div class="sidebar-backdrop" id="guideSidebarBackdrop" onclick="toggleGuideSidebar(false)"></div>

    <aside class="guide-sidebar" id="guideSidebar">
        <div class="sidebar-brand">
            <div class="brand-icon-logo"><i class="fas fa-route"></i></div>
            <div class="sidebar-brand-text">
                <strong>Vietnam Travel</strong>
                <span>Hướng Dẫn Viên</span>
            </div>
        </div>

        <nav class="sidebar-nav">
            <span class="nav-label">Điều hành chuyến</span>
            <ul class="sidebar-links">
                <li class="<?= ($currentUri === '/guide') ? 'active' : '' ?>">
                    <a href="/guide"><i class="far fa-calendar-alt"></i> <span>Lịch dẫn tour</span></a>
                </li>
                <li class="<?= str_starts_with($currentUri, '/guide/checkin') ? 'active' : '' ?>">
                    <a href="/guide/checkin"><i class="fas fa-users"></i> <span>Điểm danh đoàn</span></a>
                </li>
                <li class="<?= str_starts_with($currentUri, '/guide/statistics') ? 'active' : '' ?>">
                    <a href="/guide/statistics"><i class="fas fa-chart-pie"></i> <span>Thống kê hoạt động</span></a>
                </li>
                <li class="<?= str_starts_with($currentUri, '/guide/reports') ? 'active' : '' ?>">
                    <a href="/guide/reports"><i class="fas fa-clipboard-list"></i> <span>Báo cáo sau tour</span></a>
                </li>
            </ul>
        </nav>

        <div class="logout-section">
            <a href="javascript:void(0)" onclick="handleGuideLogout()" class="btn-logout">
                <i class="fas fa-sign-out-alt"></i> <span>Đăng xuất</span>
            </a>
        </div>
    </aside>

    <div class="app-main">
        <header class="guide-top-header">
            <div class="topbar-left">
                <button type="button" class="mobile-menu-btn" onclick="toggleGuideSidebar(true)" aria-label="Mở menu">
                    <i class="fas fa-bars"></i>
                </button>
                <span class="status-pill">Đang trực tuyến</span>
                <span class="date-str"><?= htmlspecialchars($todayLabel, ENT_QUOTES, 'UTF-8') ?></span>
            </div>

            <div class="topbar-right">
                <a href="/" target="_blank" class="icon-btn" title="Xem Trang Chủ Khách Hàng">
                    <i class="fas fa-external-link-alt"></i>
                </a>

                <div class="user-profile">
                    <div class="user-profile-meta">
                        <strong><?= htmlspecialchars($guideName, ENT_QUOTES, 'UTF-8') ?></strong>
                        <small>HDV • #<?= htmlspecialchars(trim((string)$guideCode), ENT_QUOTES, 'UTF-8') ?></small>
                    </div>
                    <div class="user-avatar">
                        <img src="<?= htmlspecialchars($guideAvatar, ENT_QUOTES, 'UTF-8') ?>" alt="Avatar"
                            onerror="this.onerror=null;this.src='/assets/images/default-avatar.svg'">
                    </div>
                </div>
            </div>
        </header>

        <script>
            function toggleGuideSidebar(open) {
                document.getElementById('guideSidebar')?.classList.toggle('open', open);
                document.getElementById('guideSidebarBackdrop')?.classList.toggle('open', open);
            }

            function handleGuideLogout() {
                Swal.fire({
                    title: 'Đăng xuất?',
                    text: 'Bạn có chắc muốn rời khỏi cổng hướng dẫn viên?',
                    icon: 'info',
                    showCancelButton: true,
                    confirmButtonColor: '#0d9488',
                    cancelButtonColor: '#e2e8f0',
                    confirmButtonText: '<span style="color:#fff">Xác nhận</span>',
                    cancelButtonText: '<span style="color:#475569">Hủy</span>'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = '/logout';
                    }
                });
            }
        </script>