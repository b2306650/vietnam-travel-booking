<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<section class="auth-page-enhanced">
    <div class="auth-bg-overlay"></div>
    <div class="container">
        <div class="auth-wrapper">
            <div class="auth-info-side">
                <div class="auth-info-content">
                    <span class="welcome-badge">Bảo mật tài khoản</span>
                    <h2>Tạo mật khẩu <span class="brand-text">mới</span></h2>
                    <p>Liên kết chỉ sử dụng được một lần và sẽ hết hạn sau 1 giờ.</p>
                </div>
            </div>
            <div class="auth-form-side">
                <div class="auth-glass-card">
                    <div class="auth-header-modern">
                        <div class="auth-icon"><i class="fas fa-lock"></i></div>
                        <h1>Đặt mật khẩu mới</h1>
                        <p>Chọn mật khẩu có ít nhất 8 ký tự</p>
                    </div>
                    <?php if (!empty($error)): ?><div class="modern-alert danger"><i class="fas fa-exclamation-circle"></i><span><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></span></div><?php endif; ?>
                    <form action="/reset-password" method="POST" class="modern-auth-form">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token, ENT_QUOTES, 'UTF-8') ?>">
                        <input type="hidden" name="token" value="<?= htmlspecialchars($token ?? '', ENT_QUOTES, 'UTF-8') ?>">
                        <div class="input-group-modern">
                            <label>Mật khẩu mới</label>
                            <div class="input-wrapper"><i class="fas fa-lock"></i><input type="password" name="password" required minlength="8" autocomplete="new-password"></div>
                        </div>
                        <div class="input-group-modern">
                            <label>Xác nhận mật khẩu</label>
                            <div class="input-wrapper"><i class="fas fa-shield-alt"></i><input type="password" name="confirm_password" required minlength="8" autocomplete="new-password"></div>
                        </div>
                        <button type="submit" class="btn-auth-submit"><span>Cập nhật mật khẩu</span><i class="fas fa-check"></i></button>
                    </form>
                    <div class="auth-footer-modern"><a href="/login">Quay lại đăng nhập</a></div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>