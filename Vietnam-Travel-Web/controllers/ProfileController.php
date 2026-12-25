<?php
require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../config/database.php';

class ProfileController extends Controller
{
    public function __construct()
    {
        $this->requireLogin();
    }

    public function index()
    {
        $userId = $_SESSION['user_id'];
        $db = Database::getInstance()->getConnection();
        $coverSelect = $this->hasProfileCoverColumn($db)
            ? "COALESCE(NULLIF(anh_bia, ''), 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?w=1600&q=80')"
            : "'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?w=1600&q=80'";

        $stmt = $db->prepare("
            SELECT MaKhachHang AS id,
                   Ten AS username,
                   Email AS email,
                   COALESCE(SoDienThoai, '') AS phone,
                   COALESCE(
                       NULLIF(hinh_dai_dien, ''),
                       '/assets/images/default-avatar.svg'
                   ) AS avatar,
                   {$coverSelect} AS cover_image,
                   NgayTao AS created_at
            FROM KHACH_HANG
            WHERE MaKhachHang = ?
        ");
        $stmt->execute([$userId]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user) {
            $this->redirect('/logout');
        }

        $statsStmt = $db->prepare("
            SELECT
                COUNT(DISTINCT dt.MaDatTour) FILTER (
                    WHERE dt.TrangThaiDon NOT IN ('DA_HUY', 'CONG_TY_HUY')
                      AND dt.TrangThaiThanhToan = 'DA_THANH_TOAN'
                      AND EXISTS (
                          SELECT 1
                          FROM CHI_TIET_DAT_TOUR ct
                          JOIN LICH_TRINH_TOUR lt ON lt.MaLichTrinh = ct.MaLichTrinh
                          WHERE ct.MaDatTour = dt.MaDatTour
                            AND lt.NgayVe < CURRENT_DATE
                      )
                ) AS completed_tours,
                COALESCE(SUM(
                    CASE
                        WHEN dt.TrangThaiThanhToan = 'DA_THANH_TOAN'
                         AND dt.TrangThaiDon NOT IN ('DA_HUY', 'CONG_TY_HUY')
                        THEN dt.TongTien
                        ELSE 0
                    END
                ), 0) AS total_spent
            FROM DAT_TOUR dt
            WHERE dt.MaKhachHang = ?
        ");
        $statsStmt->execute([$userId]);
        $profileStats = $statsStmt->fetch(PDO::FETCH_ASSOC) ?: [
            'completed_tours' => 0,
            'total_spent' => 0
        ];

        $this->view('profile/index', [
            'profile'        => $user,
            'profileStats'   => $profileStats,
            'profileSuccess' => $_GET['success'] ?? '',
            'profileError'   => $_GET['error'] ?? '',
            'pageTitle'      => 'Trang cá nhân của tôi'
        ]);
    }

    public function update()
    {
        $this->requireLogin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            return;
        }
        if (!$this->validateCsrfForForm()) {
            http_response_code(403);
            return;
        }

        $userId = $_SESSION['user_id'];
        $username = trim($_POST['username'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $hasUsername = array_key_exists('username', $_POST);
        $usernameLength = function_exists('mb_strlen') ? mb_strlen($username, 'UTF-8') : strlen($username);

        if (!$hasUsername || $username === '' || $usernameLength > 50) {
            $this->redirect('/profile?error=username');
        }

        if ($phone !== '' && (!preg_match('/^[0-9+\s.-]{8,15}$/', $phone) || strlen($phone) > 15)) {
            $this->redirect('/profile?error=phone');
        }

        $db = Database::getInstance()->getConnection();
        $duplicate = $db->prepare("
            SELECT 1 FROM KHACH_HANG
            WHERE LOWER(Ten) = LOWER(?) AND MaKhachHang <> ?
            LIMIT 1
        ");
        $duplicate->execute([$username, $userId]);
        if ($duplicate->fetchColumn()) {
            $this->redirect('/profile?error=username_taken');
        }

        $stmt = $db->prepare("UPDATE KHACH_HANG SET Ten = ?, SoDienThoai = ? WHERE MaKhachHang = ?");
        $stmt->execute([$username, $phone !== '' ? $phone : null, $userId]);
        $_SESSION['username'] = $username;

        $this->redirect('/profile?success=1');
    }

    // Tính năng upload Avatar mới khi khách bấm đổi ảnh
    public function uploadAvatar()
    {
        $this->uploadProfileImage('avatar', 'hinh_dai_dien', 'avatar_updated', 'avatars');
    }

    public function uploadCover()
    {
        $db = Database::getInstance()->getConnection();
        if (!$this->hasProfileCoverColumn($db)) {
            $this->redirect('/profile?error=cover_storage_not_ready');
        }
        $this->uploadProfileImage('cover', 'anh_bia', 'cover_updated', 'covers');
    }

    private function hasProfileCoverColumn(PDO $db): bool
    {
        $stmt = $db->prepare("
            SELECT EXISTS (
                SELECT 1
                FROM information_schema.columns
                WHERE table_schema = current_schema()
                  AND table_name = 'khach_hang'
                  AND column_name = 'anh_bia'
            )
        ");
        $stmt->execute();
        return (bool)$stmt->fetchColumn();
    }

    private function uploadProfileImage(string $field, string $column, string $successKey, string $folder): void
    {
        $this->requireLogin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$this->validateCsrfForForm() || empty($_FILES[$field]['name'])) {
            $this->redirect('/profile?error=invalid_image');
        }

        $file = $_FILES[$field];
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            $this->redirect('/profile?error=upload_failed');
        }

        if (($file['size'] ?? 0) > 10 * 1024 * 1024 || empty($file['tmp_name']) || !is_uploaded_file($file['tmp_name'])) {
            $this->redirect('/profile?error=invalid_image');
        }

        $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
        if (!isset($allowed[$mime])) {
            $this->redirect('/profile?error=unsupported_format');
        }

        $relativeDirectory = '/uploads/' . $folder . '/';
        $uploadDir = __DIR__ . '/../public' . $relativeDirectory;
        if (!is_dir($uploadDir) && !mkdir($uploadDir, 0755, true) && !is_dir($uploadDir)) {
            $this->redirect('/profile?error=upload_failed');
        }

        $fileName = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
        $targetFile = $uploadDir . $fileName;

        if (move_uploaded_file($file['tmp_name'], $targetFile)) {
            $imageUrl = $relativeDirectory . $fileName;

            $db = Database::getInstance()->getConnection();
            $stmt = $db->prepare("UPDATE KHACH_HANG SET {$column} = ? WHERE MaKhachHang = ?");
            $stmt->execute([$imageUrl, $_SESSION['user_id']]);

            if ($field === 'avatar') {
                $_SESSION['avatar'] = $imageUrl;
            }
            $this->redirect('/profile?success=' . rawurlencode($successKey));
        } else {
            $this->redirect('/profile?error=upload_failed');
        }
    }
}
