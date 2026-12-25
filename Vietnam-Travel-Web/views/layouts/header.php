<?php
// Tự động khôi phục biến $user nếu Controller quên truyền
if (!isset($user) && isset($_SESSION['user'])) {
    $user = $_SESSION['user'];
} elseif (!isset($user) && isset($_SESSION['user_id'])) {
    // Nếu session lưu id riêng lẻ
    $user = [
        'id'       => $_SESSION['user_id'] ?? '',
        'username' => $_SESSION['username'] ?? '',
        'email'    => $_SESSION['email'] ?? '',
        'avatar'   => $_SESSION['avatar'] ?? ''
    ];
}
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'Du Lịch Việt Nam') ?> | Vietnam Travel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@700&family=Be+Vietnam+Pro:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="/assets/css/style.css">

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="/assets/js/main.js"></script>
    <script src="/assets/js/notifications.js?v=<?= filemtime(__DIR__ . '/../../public/assets/js/notifications.js') ?>"></script>
</head>

<body>

    <header class="navbar-premium" id="mainNavbar">
        <div class="container nav-content-grid">

            <a href="/" class="brand-logo">
                <div class="logo-icon"><i class="fas fa-map-marked-alt"></i></div>
                <div class="logo-text">
                    <span class="text-top">Vietnam</span>
                    <span class="text-bottom">Travel</span>
                </div>
            </a>

            <div class="nav-search-box">
                <div style="display: flex; align-items: center; gap: 8px;">
                    <!-- Form tìm kiếm bằng chữ thông thường -->
                    <form action="/tours" method="GET" class="search-glass-form" style="margin: 0;">
                        <i class="fas fa-search search-meta-icon"></i>
                        <input type="text" name="keyword" placeholder="Bạn muốn đi đâu?..." value="<?= htmlspecialchars($_GET['keyword'] ?? '') ?>">
                        <button type="button" class="voice-search-button" id="voiceSearchButton" aria-label="Tìm kiếm bằng giọng nói" title="Tìm kiếm bằng giọng nói">
                            <i class="fas fa-microphone" aria-hidden="true"></i>
                        </button>
                        <button type="submit" class="search-submit-pill">Tìm kiếm</button>
                    </form>

                    <form id="aiSearchForm" action="/tour/searchByImage" method="POST" enctype="multipart/form-data" style="display: inline-block;">
                        <label for="aiImageUpload" class="btn btn-outline-teal rounded-pill px-3 py-2" style="cursor: pointer; border: 1.5px dashed #0d9488; color: #0d9488; font-weight: 600; font-size: 14px;">
                            <i class="fas fa-camera me-1"></i>
                        </label>
                        <input type="file" id="aiImageUpload" name="tour_image" accept="image/*" style="display: none;" onchange="submitAiForm()">
                    </form>
                </div>
            </div>

            <script>
                function submitAiForm() {
                    const fileInput = document.getElementById('aiImageUpload');
                    if (fileInput.files && fileInput.files.length > 0) {
                        Swal.fire({
                            title: 'Trí tuệ nhân tạo (AI Vision)',
                            text: 'Đang trích xuất đặc trưng và nhận diện địa danh từ ảnh của bạn...',
                            allowOutsideClick: false,
                            showConfirmButton: false,
                            didOpen: () => {
                                Swal.showLoading();
                            }
                        });
                        document.getElementById('aiSearchForm').submit();
                    }
                }
            </script>

            <nav class="nav-links-wrapper">
                <ul class="nav-pills">
                    <li><a href="/" class="<?= $uri === '/' ? 'active' : '' ?>">Trang Chủ</a></li>
                    <li><a href="/tours" class="<?= ($uri ?? '') === '/tours' ? 'active' : '' ?>">Tours</a></li>
                    <li><a href="/community" class="<?= $uri === '/community' ? 'active' : '' ?>">Cộng Đồng</a></li>
                    <li><a href="/about" class="<?= $uri === '/about' ? 'active' : '' ?>">Giới Thiệu</a></li>
                    <li><a href="/contact" class="<?= $uri === '/contact' ? 'active' : '' ?>">Liên Hệ</a></li>
                </ul>
            </nav>

            <div class="nav-auth-wrapper">
                <?php if (isset($user) && $user): ?>
                    <div class="user-action-dropdown">
                        <div class="user-trigger">
                            <img src="<?= htmlspecialchars(!empty($user['avatar']) ? $user['avatar'] : '/assets/images/default-avatar.svg', ENT_QUOTES, 'UTF-8') ?>" class="user-nav-avatar" alt="Avatar" onerror="this.onerror=null;this.src='/assets/images/default-avatar.svg'">
                            <span class="user-nav-name"><?= htmlspecialchars($user['username']) ?></span>
                            <i class="fas fa-angle-down"></i>
                        </div>

                        <div class="user-dropdown-pane">
                            <div class="pane-header">
                                <strong><?= htmlspecialchars($user['username']) ?></strong>
                                <span><?= htmlspecialchars($user['email'] ?? '') ?></span>
                            </div>

                            <div class="pane-links">
                                <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                                    <a href="/admin/dashboard" class="admin-link-special">
                                        <i class="fas fa-user-shield"></i> <span>Quản trị hệ thống</span>
                                    </a>
                                    <hr>
                                <?php endif; ?>

                                <a href="/profile"><i class="far fa-user-circle"></i> Trang cá nhân</a>
                                <a href="/my-bookings"><i class="fas fa-suitcase-rolling"></i> Tour đã đặt</a>
                                <a href="/contact"><i class="far fa-envelope"></i> Liên hệ hỗ trợ</a>
                            </div>

                            <div class="pane-footer">
                                <a href="/logout" class="logout-pill"><i class="fas fa-sign-out-alt"></i> Đăng xuất</a>
                            </div>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="guest-actions">
                        <a href="/login" class="link-login">Đăng nhập</a>
                        <a href="/register" class="btn btn-primary btn-glow">Tham gia ngay</a>
                    </div>
                <?php endif; ?>
            </div>

        </div>
    </header>

    <main class="main-content">

        <script>
            window.addEventListener('scroll', function() {
                const navbar = document.getElementById('mainNavbar');
                if (window.scrollY > 50) {
                    navbar.classList.add('scrolled');
                } else {
                    navbar.classList.remove('scrolled');
                }
            });
        </script>