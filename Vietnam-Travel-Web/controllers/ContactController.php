<?php
require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../config/database.php';

class ContactController extends Controller
{
    public function __construct()
    {
        $this->requireLogin();
    }

    public function index()
    {
        $user = $this->getCurrentUser();
        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("
            SELECT LoaiNguoiGui AS sender, NoiDung AS content, NgayGui AS sent_at
            FROM TIN_NHAN
            WHERE MaKhachHang = ?
            ORDER BY NgayGui ASC
        ");
        $stmt->execute([$user['id']]);

        $this->view('contact/index', [
            'pageTitle' => 'Liên hệ hỗ trợ',
            'contactSuccess' => isset($_GET['success']),
            'contactMessages' => $stmt->fetchAll(PDO::FETCH_ASSOC)
        ]);
    }

    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            return;
        }

        if (!$this->validateCsrfForForm()) {
            $this->redirect('/contact?error=csrf');
        }

        $subject = trim($_POST['subject'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $bookingReference = trim($_POST['booking_reference'] ?? '');
        $message = trim($_POST['message'] ?? '');
        $isChatMessage = ($_POST['is_chat_message'] ?? '') === '1';
        $allowedSubjects = ['Tư vấn tour', 'Thanh toán', 'Hủy hoặc đổi tour', 'Khiếu nại', 'Khác'];

        if (
            !in_array($subject, $allowedSubjects, true) ||
            mb_strlen($phone, 'UTF-8') > 20 ||
            mb_strlen($bookingReference, 'UTF-8') > 50 ||
            $message === '' ||
            mb_strlen($message, 'UTF-8') > 4000
        ) {
            $this->redirect('/contact?error=invalid');
        }

        $user = $this->getCurrentUser();
        $db = Database::getInstance()->getConnection();
        if ($isChatMessage) {
            $content = $message;
        } else {
            $content = "Liên hệ: {$subject}\n";
            if ($phone !== '') {
                $content .= "Số điện thoại: {$phone}\n";
            }
            if ($bookingReference !== '') {
                $content .= "Mã đơn liên quan: {$bookingReference}\n";
            }
            $content .= "\n{$message}";
        }

        $db->beginTransaction();
        try {
            $messageId = IdGenerator::generate($db, 'message');
            $stmt = $db->prepare("
                INSERT INTO TIN_NHAN (MaTinNhan, MaKhachHang, LoaiNguoiGui, NoiDung)
                VALUES (?, ?, 'KHACH', ?)
            ");
            $stmt->execute([$messageId, $user['id'], $content]);
            $db->commit();
        } catch (Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            throw $e;
        }

        $this->redirect('/contact?success=1');
    }
}
