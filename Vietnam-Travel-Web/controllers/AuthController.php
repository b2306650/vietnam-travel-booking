<?php
require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/User.php';

class AuthController extends Controller
{
    private $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }

    public function showLogin()
    {
        if (($_SESSION['role'] ?? '') === 'admin' && !$this->isAdmin()) {
            $this->clearCurrentUserSession();
        }
        if ($this->isLoggedIn()) $this->redirect('/');
        $this->view('auth/login', ['pageTitle' => 'Đăng Nhập']);
    }

    public function showRegister()
    {
        if ($this->isLoggedIn()) $this->redirect('/');
        $this->view('auth/register', ['pageTitle' => 'Đăng Ký Thành Viên']);
    }

    public function showForgotPassword()
    {
        $this->view('auth/forgot-password', ['pageTitle' => 'Khôi phục mật khẩu']);
    }

    public function requestPasswordReset()
    {
        if (!$this->validateCsrfForForm()) {
            $this->view('auth/forgot-password', [
                'error'     => 'Yêu cầu không hợp lệ. Vui lòng tải lại trang và thử lại.',
                'pageTitle' => 'Khôi phục mật khẩu'
            ]);
            return;
        }

        $email = strtolower(trim($_POST['email'] ?? ''));
        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("SELECT Email AS email, MatKhau AS password_hash FROM KHACH_HANG WHERE LOWER(Email) = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        $appUrl = rtrim($_ENV['APP_URL'] ?? '', '/');
        $mailFrom = $_ENV['MAIL_FROM'] ?? '';
        $secret = $_ENV['APP_KEY'] ?? getenv('APP_KEY') ?: ($_ENV['VNPAY_HASH_SECRET'] ?? 'vietnam_travel_reset_secret');

        if ($user && filter_var($mailFrom, FILTER_VALIDATE_EMAIL)) {
            $expires = time() + 3600;
            $payload = base64_encode(json_encode([
                'email' => $user['email'],
                'exp'   => $expires
            ], JSON_UNESCAPED_UNICODE));
            $payloadUrl = rtrim(strtr($payload, '+/', '-_'), '=');
            $sig = hash_hmac('sha256', $payloadUrl . '|' . substr((string)$user['password_hash'], 0, 20), $secret);
            $token = $payloadUrl . '.' . $sig;

            $resetUrl = $appUrl . '/reset-password?token=' . rawurlencode($token);
            $subject = 'Khôi phục mật khẩu Vietnam Travel';
            $message = "Bạn đã yêu cầu đặt lại mật khẩu. Mở liên kết sau trong vòng 1 giờ:\n\n" . $resetUrl;
            $headers = "From: Vietnam Travel <{$mailFrom}>\r\nContent-Type: text/plain; charset=UTF-8\r\n";
            @mail($user['email'], $subject, $message, $headers);
        }

        $this->view('auth/forgot-password', [
            'notice'    => 'Nếu email tồn tại trong hệ thống, hướng dẫn khôi phục sẽ được gửi trong ít phút.',
            'pageTitle' => 'Khôi phục mật khẩu'
        ]);
    }


    public function showResetPassword()
    {
        $token = $_GET['token'] ?? '';
        $this->view('auth/reset-password', [
            'token'     => $token,
            'pageTitle' => 'Đặt mật khẩu mới'
        ]);
    }

    public function resetPassword()
    {
        $token = trim($_POST['token'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';
        $secret = $_ENV['APP_KEY'] ?? getenv('APP_KEY') ?: ($_ENV['VNPAY_HASH_SECRET'] ?? 'vietnam_travel_reset_secret');

        if (!$this->validateCsrfForForm()) {
            $error = 'Yêu cầu không hợp lệ.';
        } elseif (strlen($password) < 8) {
            $error = 'Mật khẩu mới cần có ít nhất 8 ký tự.';
        } elseif ($password !== $confirmPassword) {
            $error = 'Mật khẩu xác nhận không khớp.';
        } elseif ($token === '' || substr_count($token, '.') !== 1) {
            $error = 'Liên kết khôi phục không hợp lệ hoặc đã hết hạn.';
        } else {
            [$payloadUrl, $sig] = explode('.', $token, 2);
            $padded = str_pad(strtr($payloadUrl, '-_', '+/'), strlen($payloadUrl) + (4 - strlen($payloadUrl) % 4) % 4, '=');
            $data = json_decode((string)base64_decode($padded, true), true);

            if (!is_array($data) || empty($data['email']) || empty($data['exp']) || (int)$data['exp'] < time()) {
                $error = 'Liên kết khôi phục đã hết hạn hoặc không hợp lệ.';
            } else {
                $db = Database::getInstance()->getConnection();
                $stmt = $db->prepare("SELECT MaKhachHang, MatKhau FROM KHACH_HANG WHERE LOWER(Email) = LOWER(?)");
                $stmt->execute([$data['email']]);
                $user = $stmt->fetch(PDO::FETCH_ASSOC);

                if (!$user) {
                    $error = 'Tài khoản không tồn tại.';
                } else {
                    $currentHash = (string)($user['matkhau'] ?? $user['MatKhau'] ?? '');
                    $expectedSig = hash_hmac('sha256', $payloadUrl . '|' . substr($currentHash, 0, 20), $secret);

                    if (!hash_equals($expectedSig, $sig)) {
                        $error = 'Liên kết khôi phục không hợp lệ hoặc đã được sử dụng.';
                    } else {
                        $newHash = password_hash($password, PASSWORD_DEFAULT);
                        $customerId = $user['makhachhang'] ?? $user['MaKhachHang'];
                        $update = $db->prepare("UPDATE KHACH_HANG SET MatKhau = ? WHERE MaKhachHang = ?");
                        $update->execute([$newHash, $customerId]);
                        $this->redirect('/login?reset=success');
                    }
                }
            }
        }

        $this->view('auth/reset-password', [
            'token'     => $token,
            'error'     => $error ?? '',
            'pageTitle' => 'Đặt mật khẩu mới'
        ]);
    }

    // 1. XỬ LÝ ĐĂNG NHẬP (ĐÃ CẬP NHẬT TÁCH BẢNG HUONG_DAN_VIEN)
    public function login()
    {
        if (!$this->validateCsrfForForm()) {
            $this->view('auth/login', ['error' => 'Yêu cầu không hợp lệ', 'pageTitle' => 'Đăng Nhập']);
            return;
        }

        $username = trim($_POST['email'] ?? $_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($username) || empty($password)) {
            $this->view('auth/login', ['error' => 'Vui lòng điền đầy đủ thông tin', 'pageTitle' => 'Đăng Nhập']);
            return;
        }

        $db = Database::getInstance()->getConnection();
        $user = null;
        $adminDefaultPass = $_ENV['ADMIN_DEFAULT_PASSWORD'] ?? getenv('ADMIN_DEFAULT_PASSWORD') ?: 'admin123';

        // BƯỚC 1: NHAN_VIEN (chỉ Admin, bảng NHAN_VIEN chưa có cột MatKhau trên ERD)
        $stmtAdmin = $db->prepare("
            SELECT MaNhanVien AS ma_nguoi_dung, HoTen AS ten_dang_nhap, Email AS email,
                   '' AS mat_khau, '/assets/images/default-avatar.svg' AS hinh_dai_dien,
                   TRUE AS is_admin,
                   VaiTro AS vai_tro,
                   COALESCE(TrangThaiNhanVien, 'HOAT_DONG') AS trang_thai,
                   'NHAN_VIEN' AS account_type
            FROM NHAN_VIEN
            WHERE (LOWER(Email) = LOWER(?) OR LOWER(HoTen) = LOWER(?))
              AND UPPER(TRIM(VaiTro)) = 'ADMIN'
            LIMIT 1
        ");
        $stmtAdmin->execute([$username, $username]);
        $user = $stmtAdmin->fetch(PDO::FETCH_ASSOC);

        // BƯỚC 2: HUONG_DAN_VIEN
        if (!$user) {
            $stmtGuide = $db->prepare("
                SELECT mahdv AS ma_nguoi_dung, hoten AS ten_dang_nhap, email,
                       COALESCE(NULLIF(matkhau, ''), '') AS mat_khau,
                       COALESCE(NULLIF(hinh_dai_dien, ''), '/assets/images/default-avatar.svg') AS hinh_dai_dien,
                       FALSE AS is_admin,
                       'HDV' AS vai_tro,
                       COALESCE(trangthai, 'HOAT_DONG') AS trang_thai,
                       'HUONG_DAN_VIEN' AS account_type
                FROM huong_dan_vien
                WHERE LOWER(email) = LOWER(?) OR LOWER(hoten) = LOWER(?)
                LIMIT 1
            ");
            $stmtGuide->execute([$username, $username]);
            $user = $stmtGuide->fetch(PDO::FETCH_ASSOC);
        }

        // BƯỚC 3: KHACH_HANG
        if (!$user) {
            $stmtKhach = $db->prepare("
                SELECT MaKhachHang AS ma_nguoi_dung,
                       Ten         AS ten_dang_nhap,
                       Email       AS email,
                       MatKhau     AS mat_khau,
                       COALESCE(NULLIF(hinh_dai_dien, ''), '/assets/images/default-avatar.svg') AS hinh_dai_dien,
                       FALSE       AS is_admin,
                       'KHACH_HANG' AS vai_tro,
                       TrangThai   AS trang_thai,
                       'KHACH_HANG' AS account_type
                FROM KHACH_HANG
                WHERE LOWER(Ten) = LOWER(?) OR LOWER(Email) = LOWER(?)
                LIMIT 1
            ");
            $stmtKhach->execute([$username, $username]);
            $user = $stmtKhach->fetch(PDO::FETCH_ASSOC);
        }

        $passwordValid = false;
        if ($user) {
            $accountType = $user['account_type'] ?? '';
            $dbPassword = (string)($user['mat_khau'] ?? '');

            if ($accountType === 'NHAN_VIEN') {
                $passwordValid = hash_equals($adminDefaultPass, $password);
            } elseif ($accountType === 'HUONG_DAN_VIEN') {
                if ($dbPassword === '') {
                    $passwordValid = hash_equals('admin123', $password);
                } elseif (password_get_info($dbPassword)['algo'] !== null) {
                    $passwordValid = password_verify($password, $dbPassword);
                } else {
                    $passwordValid = hash_equals($dbPassword, $password);
                }
            } else {
                if ($dbPassword !== '' && password_get_info($dbPassword)['algo'] !== null) {
                    $passwordValid = password_verify($password, $dbPassword);
                } elseif ($dbPassword !== '') {
                    $passwordValid = hash_equals($dbPassword, $password);
                }
            }
        }

        if ($user && $passwordValid) {
            $accountType = $user['account_type'] ?? '';
            $isGuide = ($accountType === 'HUONG_DAN_VIEN') || ($user['vai_tro'] === 'HDV');
            $isAdmin = ($user['is_admin'] === true) || (strtoupper(trim((string)($user['vai_tro'] ?? ''))) === 'ADMIN');

            if (in_array(strtoupper((string)($user['trang_thai'] ?? '')), ['KHOA', 'BANNED', 'LOCKED', 'NGHI_PHEP'], true)) {
                $this->view('auth/login', [
                    'error'     => '<b>Tài khoản đang bị khóa hoặc tạm ngưng!</b>',
                    'pageTitle' => 'Tài khoản tạm ngưng'
                ]);
                return;
            }

            session_regenerate_id(true);
            $_SESSION['user_id']  = trim($user['ma_nguoi_dung']);
            $_SESSION['username'] = $user['ten_dang_nhap'];
            $_SESSION['email']    = $user['email'];
            $_SESSION['role']     = $isAdmin ? 'admin' : ($isGuide ? 'guide' : 'user');
            $_SESSION['avatar']   = !empty($user['hinh_dai_dien']) ? $user['hinh_dai_dien'] : '/assets/images/default-avatar.svg';

            if ($isGuide) {
                $this->redirect('/guide');
            } elseif ($isAdmin) {
                $this->redirect('/admin/verify-pin');
            } else {
                $this->redirect('/');
            }
        } else {
            $this->view('auth/login', [
                'error'     => 'Tên đăng nhập hoặc mật khẩu không chính xác',
                'pageTitle' => 'Đăng Nhập'
            ]);
        }
    }

    // 2. XỬ LÝ ĐĂNG KÝ
    public function register()
    {
        if (!$this->validateCsrfForForm()) {
            $this->view('auth/register', ['errors' => ['Yêu cầu không hợp lệ'], 'pageTitle' => 'Đăng Ký']);
            return;
        }

        $username = trim($_POST['username'] ?? '');
        $email    = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm  = $_POST['confirm_password'] ?? '';

        $errors = [];
        if (empty($username) || empty($email) || empty($password)) $errors[] = 'Vui lòng điền đầy đủ thông tin';
        if ($password !== $confirm) $errors[] = 'Mật khẩu xác nhận không khớp';
        if (strlen($password) < 6) $errors[] = 'Mật khẩu phải có ít nhất 6 ký tự';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Email không hợp lệ';

        $db = Database::getInstance()->getConnection();
        $stmtCheck = $db->prepare("SELECT COUNT(*) FROM KHACH_HANG WHERE Ten = ? OR Email = ?");
        $stmtCheck->execute([$username, $email]);
        if ((int)$stmtCheck->fetchColumn() > 0) {
            $errors[] = 'Tên đăng nhập hoặc Email đã tồn tại';
        }

        if (!empty($errors)) {
            $this->view('auth/register', ['errors' => $errors, 'pageTitle' => 'Đăng Ký']);
            return;
        }

        try {
            $maNguoiDung = IdGenerator::generate($db, 'customer');
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $db->prepare("
                INSERT INTO KHACH_HANG (MaKhachHang, Ten, Email, MatKhau, TrangThai)
                VALUES (?, ?, ?, ?, 'HOAT_DONG')
            ");
            $stmt->execute([$maNguoiDung, $username, $email, $hashedPassword]);

            $_SESSION['user_id']  = $maNguoiDung;
            $_SESSION['username'] = $username;
            $_SESSION['email']    = $email;
            $_SESSION['avatar']   = '/assets/images/default-avatar.svg';
            $_SESSION['role']     = 'user';

            $this->redirect('/');
        } catch (Exception $e) {
            $this->view('auth/register', ['errors' => ['Có lỗi xảy ra, vui lòng thử lại sau'], 'pageTitle' => 'Đăng Ký']);
        }
    }

    public function logout()
    {
        session_unset();
        session_destroy();
        $this->redirect('/');
    }
}
