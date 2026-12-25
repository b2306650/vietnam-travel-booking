<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Xác minh Quản trị | Vietnam Travel</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #0d9488;
            --primary-glow: #2dd4bf;
            --glass: rgba(15, 23, 42, 0.58);
            --glass-border: rgba(255, 255, 255, 0.14);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Be Vietnam Pro', sans-serif;
        }

        body {
            height: 100vh;
            display: flex;
            background: linear-gradient(135deg, rgba(15, 23, 42, 0.82), rgba(13, 148, 136, 0.45)),
                url('https://images.unsplash.com/photo-1528127269322-539801943592?auto=format&fit=crop&w=1600&q=80') center/cover no-repeat;
            color: #fff;
            overflow: hidden;
        }

        .main-auth-wrapper {
            display: flex;
            width: 100%;
            height: 100%;
        }

        .hero-section {
            flex: 1.3;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 0 9%;
            animation: fadeInLeft 0.8s ease-out;
        }

        @keyframes fadeInLeft {
            from {
                opacity: 0;
                transform: translateX(-40px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: rgba(45, 212, 191, 0.15);
            color: var(--primary-glow);
            padding: 10px 22px;
            border-radius: 50px;
            font-size: 13px;
            font-weight: 800;
            margin-bottom: 30px;
            width: fit-content;
            border: 1px solid rgba(45, 212, 191, 0.35);
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .hero-title {
            font-size: 54px;
            font-weight: 900;
            line-height: 1.15;
            margin-bottom: 24px;
            letter-spacing: -1.5px;
        }

        .hero-title span {
            color: var(--primary-glow);
        }

        .hero-desc {
            font-size: 16.5px;
            color: #cbd5e1;
            margin-bottom: 45px;
            max-width: 560px;
            line-height: 1.75;
        }

        .feature-items {
            list-style: none;
        }

        .feature-items li {
            display: flex;
            align-items: center;
            gap: 16px;
            margin-bottom: 20px;
            font-size: 16px;
            font-weight: 600;
            color: #f8fafc;
        }

        .feature-items li i {
            color: var(--primary-glow);
            font-size: 20px;
            background: rgba(45, 212, 191, 0.12);
            border: 1px solid rgba(45, 212, 191, 0.25);
            width: 44px;
            height: 44px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 14px;
            flex-shrink: 0;
        }

        .form-section {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px 7% 24px 24px;
        }

        .glass-card-large {
            background: var(--glass);
            backdrop-filter: blur(32px);
            -webkit-backdrop-filter: blur(32px);
            padding: 60px 48px;
            border-radius: 36px;
            border: 1px solid var(--glass-border);
            width: 100%;
            max-width: 480px;
            text-align: center;
            box-shadow: 0 40px 90px rgba(0, 0, 0, 0.45);
            animation: fadeInRight 0.7s ease-out;
        }

        @keyframes fadeInRight {
            from {
                opacity: 0;
                transform: translateX(40px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .user-shield-icon {
            width: 80px;
            height: 80px;
            background: rgba(45, 212, 191, 0.12);
            border-radius: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 24px;
            color: var(--primary-glow);
            font-size: 34px;
            border: 1px solid rgba(45, 212, 191, 0.28);
        }

        .glass-card-large h2 {
            font-size: 28px;
            margin-bottom: 10px;
            font-weight: 900;
            letter-spacing: -0.5px;
        }

        .glass-card-large p {
            font-size: 14.5px;
            color: #94a3b8;
            margin-bottom: 36px;
        }

        .pin-container {
            display: flex;
            gap: 10px;
            justify-content: center;
            margin-bottom: 34px;
        }

        .pin-digit {
            width: 54px;
            height: 66px;
            background: rgba(15, 23, 42, 0.55);
            border: 2px solid var(--glass-border);
            border-radius: 16px;
            color: #fff;
            font-size: 26px;
            font-weight: 800;
            text-align: center;
            outline: none;
            transition: 0.25s;
        }

        .pin-digit:focus {
            border-color: var(--primary-glow);
            background: rgba(13, 148, 136, 0.14);
            box-shadow: 0 0 18px rgba(45, 212, 191, 0.3);
            transform: translateY(-2px);
        }

        .btn-action-large {
            width: 100%;
            padding: 18px;
            background: linear-gradient(135deg, #0d9488, #0f766e);
            border: none;
            border-radius: 16px;
            color: #fff;
            font-size: 16px;
            font-weight: 800;
            cursor: pointer;
            transition: 0.25s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            text-transform: uppercase;
            letter-spacing: 0.8px;
        }

        .btn-action-large:hover {
            filter: brightness(1.08);
            transform: translateY(-2px);
            box-shadow: 0 15px 30px rgba(13, 148, 136, 0.4);
        }

        .footer-links {
            margin-top: 32px;
            padding-top: 24px;
            border-top: 1px solid var(--glass-border);
        }

        .back-home-btn {
            color: #94a3b8;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            transition: 0.25s;
        }

        .back-home-btn:hover {
            color: #fff;
        }

        @media (max-width: 1100px) {
            .hero-section {
                display: none;
            }

            .form-section {
                padding: 20px;
            }
        }

        @media (max-width: 480px) {
            .glass-card-large {
                padding: 40px 24px;
            }

            .pin-digit {
                width: 44px;
                height: 56px;
                font-size: 22px;
            }
        }
    </style>
</head>

<body>

    <div class="main-auth-wrapper">
        <div class="hero-section">
            <span class="status-badge">
                <i class="fas fa-lock-open"></i> Hệ Thống Quản Trị Sàn Tour
            </span>
            <h1 class="hero-title">Điều hành an toàn <br>tại <span>Vietnam Travel</span></h1>
            <p class="hero-desc">Khu vực giới hạn dành riêng cho Quản trị viên. Vui lòng xác minh danh tính bằng mã PIN 6 chữ số để truy cập bảng điều khiển đặt tour và doanh thu.</p>

            <ul class="feature-items">
                <li><i class="fas fa-map-marked-alt"></i> Quản lý gói tour, lịch khởi hành &amp; giá vé</li>
                <li><i class="fas fa-receipt"></i> Kiểm duyệt booking, thanh toán &amp; hoàn tiền</li>
                <li><i class="fas fa-user-tie"></i> Điều phối hướng dẫn viên &amp; CSKH trực tuyến</li>
            </ul>
        </div>

        <div class="form-section">
            <div class="glass-card-large">
                <div class="user-shield-icon">
                    <i class="fas fa-fingerprint"></i>
                </div>
                <h2>Xác Minh Quản Trị</h2>
                <p>Nhập mã PIN bảo mật 6 chữ số</p>

                <?php if (isset($error)): ?>
                    <div style="background: rgba(244, 63, 94, 0.16); border: 1px solid rgba(251, 113, 133, 0.35); color: #fda4af; padding: 12px; border-radius: 12px; margin-bottom: 24px; font-size: 13px; font-weight: 600;">
                        <i class="fas fa-exclamation-circle me-1"></i> <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
                    </div>
                <?php endif; ?>

                <div id="pinClientError" style="display: none; background: rgba(244, 63, 94, 0.16); border: 1px solid rgba(251, 113, 133, 0.35); color: #fda4af; padding: 10px; border-radius: 12px; margin-bottom: 20px; font-size: 13px; font-weight: 600;"></div>

                <form method="POST" action="/admin/verify-pin" id="pinForm">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token ?? '', ENT_QUOTES, 'UTF-8') ?>">
                    <input type="hidden" name="pin" id="finalPinValue">
                    <div class="pin-container">
                        <input type="password" class="pin-digit" maxlength="1" inputmode="numeric" pattern="[0-9]" autofocus aria-label="PIN 1">
                        <input type="password" class="pin-digit" maxlength="1" inputmode="numeric" pattern="[0-9]" aria-label="PIN 2">
                        <input type="password" class="pin-digit" maxlength="1" inputmode="numeric" pattern="[0-9]" aria-label="PIN 3">
                        <input type="password" class="pin-digit" maxlength="1" inputmode="numeric" pattern="[0-9]" aria-label="PIN 4">
                        <input type="password" class="pin-digit" maxlength="1" inputmode="numeric" pattern="[0-9]" aria-label="PIN 5">
                        <input type="password" class="pin-digit" maxlength="1" inputmode="numeric" pattern="[0-9]" aria-label="PIN 6">
                    </div>

                    <button type="submit" class="btn-action-large">
                        Mở khóa hệ thống <i class="fas fa-chevron-right"></i>
                    </button>
                </form>

                <div class="footer-links">
                    <a href="/" class="back-home-btn"><i class="fas fa-arrow-left me-1"></i> Quay lại trang chủ</a>
                </div>
            </div>
        </div>
    </div>

    <script>
        const digits = Array.from(document.querySelectorAll('.pin-digit'));
        const finalInput = document.getElementById('finalPinValue');
        const pinForm = document.getElementById('pinForm');
        const pinClientError = document.getElementById('pinClientError');

        digits.forEach((digit, index) => {
            digit.addEventListener('input', (e) => {
                const cleaned = e.target.value.replace(/\D/g, '');
                e.target.value = cleaned.slice(-1);
                pinClientError.style.display = 'none';
                if (e.target.value.length === 1 && index < digits.length - 1) {
                    digits[index + 1].focus();
                }
            });

            digit.addEventListener('keydown', (e) => {
                if (e.key === 'Backspace' && !e.target.value && index > 0) {
                    digits[index - 1].focus();
                } else if (e.key === 'ArrowLeft' && index > 0) {
                    digits[index - 1].focus();
                } else if (e.key === 'ArrowRight' && index < digits.length - 1) {
                    digits[index + 1].focus();
                }
            });

            digit.addEventListener('paste', (e) => {
                const pasted = (e.clipboardData || window.clipboardData).getData('text').replace(/\D/g, '');
                if (!pasted) return;
                e.preventDefault();
                for (let i = 0; i < digits.length && i < pasted.length; i++) {
                    digits[i].value = pasted[i];
                }
                const nextIndex = Math.min(digits.length - 1, pasted.length);
                digits[nextIndex].focus();
            });
        });

        pinForm.addEventListener('submit', (e) => {
            let fullPin = '';
            digits.forEach(d => fullPin += d.value);
            if (fullPin.length !== 6) {
                e.preventDefault();
                pinClientError.textContent = 'Vui lòng nhập đủ 6 chữ số mã PIN.';
                pinClientError.style.display = 'block';
                const firstEmpty = digits.find(d => !d.value) || digits[0];
                firstEmpty.focus();
                return;
            }
            finalInput.value = fullPin;
        });
    </script>
</body>

</html>