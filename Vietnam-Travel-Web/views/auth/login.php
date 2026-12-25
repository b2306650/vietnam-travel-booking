<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<section class="auth-page-enhanced">
    <div class="auth-bg-overlay"></div>

    <div class="container">
        <div class="auth-wrapper">

            <div class="auth-info-side">
                <div class="auth-info-content">
                    <span class="welcome-badge">Chào mừng bạn trở lại</span>
                    <h2>Bắt đầu hành trình <br>mới cùng <span class="brand-text">Vietnam Travel</span></h2>
                    <p>Đăng nhập để đặt tour nhanh chóng, quản lý vé điện tử, theo dõi lịch khởi hành và nhận hỗ trợ trực tuyến 24/7.</p>
                    <div class="auth-features">
                        <div class="feat"><i class="fas fa-ticket-alt"></i> Đặt tour &amp; giữ chỗ tức thì</div>
                        <div class="feat"><i class="fas fa-shield-alt"></i> Thanh toán VNPAY / MoMo</div>
                        <div class="feat"><i class="fas fa-robot"></i> Gợi ý &amp; tìm tour bằng AI</div>
                    </div>
                </div>
            </div>

            <div class="auth-form-side">
                <div class="auth-glass-card">
                    <div class="auth-header-modern">
                        <div class="auth-icon">
                            <i class="fas fa-user-circle"></i>
                        </div>
                        <h1>Đăng Nhập</h1>
                        <p>Nhập thông tin tài khoản của bạn</p>
                    </div>

                    <?php if (isset($error)): ?>
                        <div class="modern-alert danger">
                            <i class="fas fa-exclamation-triangle"></i>
                            <span><?= $error ?></span>
                        </div>
                    <?php endif; ?>

                    <?php if (($_GET['reset'] ?? '') === 'success'): ?>
                        <div class="modern-alert"><i class="fas fa-check-circle"></i><span>Mật khẩu đã được cập nhật. Bạn có thể đăng nhập.</span></div>
                    <?php endif; ?>

                    <form action="/login" method="POST" class="modern-auth-form">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token ?? '', ENT_QUOTES, 'UTF-8') ?>">

                        <div class="input-group-modern">
                            <label>Email hoặc Tên đăng nhập</label>
                            <div class="input-wrapper">
                                <i class="fas fa-user"></i>
                                <input type="text" name="email" required placeholder="Nhập email hoặc tên đăng nhập">
                            </div>
                        </div>

                        <div class="input-group-modern">
                            <div class="label-row">
                                <label>Mật khẩu</label>
                                <a href="/forgot-password" class="forgot-link">Quên mật khẩu?</a>
                            </div>
                            <div class="input-wrapper password-wrapper">
                                <i class="fas fa-lock"></i>
                                <input type="password" id="passwordInput" name="password" required placeholder="••••••••">
                                <span class="toggle-password-btn" id="togglePassword" title="Hiện / Ẩn mật khẩu">
                                    <i class="fas fa-eye"></i>
                                </span>
                            </div>
                        </div>

                        <button type="submit" class="btn-auth-submit">
                            <span>Đăng Nhập Ngay</span>
                            <i class="fas fa-arrow-right"></i>
                        </button>
                    </form>

                    <div class="auth-footer-modern">
                        Chưa có tài khoản? <a href="/register">Đăng ký thành viên</a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<style>
    .input-wrapper.password-wrapper {
        position: relative !important;
        display: flex;
        align-items: center;
    }

    .input-wrapper.password-wrapper input {
        width: 100%;
        padding-right: 48px !important;
    }

    .toggle-password-btn {
        position: absolute !important;
        right: 16px !important;
        left: auto !important;
        top: 50% !important;
        transform: translateY(-50%) !important;
        cursor: pointer !important;
        z-index: 10 !important;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #8fa0ad;
        transition: color 0.2s ease;
    }

    .toggle-password-btn i {
        position: static !important;
        font-size: 1.05rem !important;
    }

    .toggle-password-btn:hover {
        color: #0d9488 !important;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const toggleBtn = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('passwordInput');

        if (toggleBtn && passwordInput) {
            toggleBtn.addEventListener('click', function() {
                const icon = this.querySelector('i');
                const isPassword = passwordInput.getAttribute('type') === 'password';

                passwordInput.setAttribute('type', isPassword ? 'text' : 'password');
                icon.classList.toggle('fa-eye', !isPassword);
                icon.classList.toggle('fa-eye-slash', isPassword);
            });
        }
    });
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>