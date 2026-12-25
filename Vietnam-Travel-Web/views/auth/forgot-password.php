<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<section class="auth-page-enhanced">
    <div class="auth-bg-overlay"></div>
    <div class="container">
        <div class="auth-wrapper">
            <div class="auth-info-side">
                <div class="auth-info-content">
                    <span class="welcome-badge">Khôi phục tài khoản</span>
                    <h2>Trở lại với <span class="brand-text">hành trình của bạn</span></h2>
                    <p>Nhập email đã đăng ký để nhận liên kết tạo mật khẩu mới.</p>
                </div>
            </div>
            <div class="auth-form-side">
                <div class="auth-glass-card">
                    <div class="auth-header-modern">
                        <div class="auth-icon"><i class="fas fa-key"></i></div>
                        <h1>Quên mật khẩu</h1>
                        <p>Liên kết khôi phục có hiệu lực trong 1 giờ</p>
                    </div>
                    <?php if (!empty($error)): ?><div class="modern-alert danger"><i class="fas fa-exclamation-circle"></i><span><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></span></div><?php endif; ?>
                    <?php if (!empty($notice)): ?><div class="modern-alert"><i class="fas fa-envelope-circle-check"></i><span><?= htmlspecialchars($notice, ENT_QUOTES, 'UTF-8') ?></span></div><?php endif; ?>
                    <form action="/forgot-password" method="POST" class="modern-auth-form">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token, ENT_QUOTES, 'UTF-8') ?>">
                        <div class="input-group-modern">
                            <label>Email</label>
                            <div class="input-wrapper"><i class="fas fa-envelope"></i><input type="email" name="email" required maxlength="100" placeholder="name@example.com"></div>
                        </div>
                        <button type="submit" class="btn-auth-submit"><span>Gửi liên kết khôi phục</span><i class="fas fa-paper-plane"></i></button>
                    </form>
                    <div class="auth-footer-modern"><a href="/login">Quay lại đăng nhập</a></div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>