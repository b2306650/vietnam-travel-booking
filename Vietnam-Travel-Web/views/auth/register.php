<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<section class="auth-page-enhanced">
    <div class="auth-bg-overlay reg-bg"></div>

    <div class="container">
        <div class="auth-wrapper">

            <div class="auth-info-side">
                <div class="auth-info-content">
                    <span class="welcome-badge">Trở thành thành viên</span>
                    <h2>Khám phá Việt Nam <br>cùng <span class="brand-text">Vietnam Travel</span></h2>
                    <p>Đăng ký tài khoản để đặt tour trọn gói khắp 3 miền, nhận mã khuyến mãi độc quyền và tích lũy hạng thành viên thân thiết.</p>
                    <div class="auth-features">
                        <div class="feat"><i class="fas fa-gift"></i> Mã ưu đãi &amp; voucher thành viên</div>
                        <div class="feat"><i class="fas fa-calendar-check"></i> Quản lý lịch trình &amp; vé điện tử</div>
                        <div class="feat"><i class="fas fa-award"></i> Tích lũy hạng &amp; đánh giá tour</div>
                    </div>
                </div>
            </div>

            <div class="auth-form-side">
                <div class="auth-glass-card">
                    <div class="auth-header-modern">
                        <div class="auth-icon">
                            <i class="fas fa-user-plus"></i>
                        </div>
                        <h1>Tạo Tài Khoản</h1>
                        <p>Bắt đầu hành trình du lịch của bạn</p>
                    </div>

                    <?php if (!empty($errors)): ?>
                        <div class="modern-alert danger">
                            <i class="fas fa-exclamation-circle"></i>
                            <ul class="error-list">
                                <?php foreach ($errors as $error): ?>
                                    <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <form action="/register" method="POST" class="modern-auth-form">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token ?? '', ENT_QUOTES, 'UTF-8') ?>">

                        <div class="input-group-modern">
                            <label>Tên người dùng</label>
                            <div class="input-wrapper">
                                <i class="fas fa-user"></i>
                                <input type="text" name="username" required placeholder="Nhập tên hiển thị" minlength="3" maxlength="50">
                            </div>
                        </div>

                        <div class="input-group-modern">
                            <label>Email</label>
                            <div class="input-wrapper">
                                <i class="fas fa-envelope"></i>
                                <input type="email" name="email" required placeholder="name@example.com" maxlength="100">
                            </div>
                        </div>

                        <div class="input-group-modern">
                            <label>Mật khẩu</label>
                            <div class="input-wrapper password-wrapper">
                                <i class="fas fa-lock"></i>
                                <input type="password" id="regPasswordInput" name="password" required placeholder="Tối thiểu 6 ký tự" minlength="6" autocomplete="new-password">
                                <span class="toggle-password-btn" data-toggle-target="regPasswordInput" title="Hiện / Ẩn mật khẩu">
                                    <i class="fas fa-eye"></i>
                                </span>
                            </div>
                        </div>

                        <div class="input-group-modern">
                            <label>Xác nhận mật khẩu</label>
                            <div class="input-wrapper password-wrapper">
                                <i class="fas fa-shield-alt"></i>
                                <input type="password" id="regConfirmInput" name="confirm_password" required placeholder="Nhập lại mật khẩu" minlength="6" autocomplete="new-password">
                                <span class="toggle-password-btn" data-toggle-target="regConfirmInput" title="Hiện / Ẩn mật khẩu">
                                    <i class="fas fa-eye"></i>
                                </span>
                            </div>
                        </div>

                        <button type="submit" class="btn-auth-submit">
                            <span>Đăng Ký Thành Viên</span>
                            <i class="fas fa-paper-plane"></i>
                        </button>
                    </form>

                    <div class="auth-footer-modern">
                        Đã có tài khoản? <a href="/login">Đăng nhập ngay</a>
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
        document.querySelectorAll('.toggle-password-btn[data-toggle-target]').forEach(function(btn) {
            btn.addEventListener('click', function() {
                const input = document.getElementById(btn.getAttribute('data-toggle-target'));
                if (!input) return;
                const icon = btn.querySelector('i');
                const isPassword = input.getAttribute('type') === 'password';
                input.setAttribute('type', isPassword ? 'text' : 'password');
                icon.classList.toggle('fa-eye', !isPassword);
                icon.classList.toggle('fa-eye-slash', isPassword);
            });
        });
    });
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>