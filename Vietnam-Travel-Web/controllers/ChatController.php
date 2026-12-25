<?php
require_once __DIR__ . '/Controller.php';

class ChatController extends Controller
{
    public function getMessages()
    {
        $this->requireLogin();
        $user = $this->getCurrentUser();

        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("
            SELECT MaTinNhan AS id, LoaiNguoiGui AS sender, NoiDung AS content, NgayGui AS sent_at
            FROM TIN_NHAN
            WHERE MaKhachHang = ?
            ORDER BY NgayGui ASC
        ");
        $stmt->execute([$user['id']]);
        $this->json(['messages' => $stmt->fetchAll(PDO::FETCH_ASSOC)]);
    }

    public function sendMessage()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$this->validateCsrfForForm()) {
            $this->json(['error' => 'Phiên chat không hợp lệ.'], 403);
        }

        $message = trim($_POST['message'] ?? '');
        $image = $_FILES['image'] ?? null;
        if ($message === '' && (!$image || $image['error'] === UPLOAD_ERR_NO_FILE)) {
            $this->json(['error' => 'Vui lòng nhập tin nhắn hoặc chọn ảnh.'], 400);
        }

        if ($image && $image['error'] !== UPLOAD_ERR_NO_FILE) {
            if ($image['error'] !== UPLOAD_ERR_OK || $image['size'] > 5 * 1024 * 1024) {
                $this->json(['error' => 'Ảnh tải lên không hợp lệ hoặc vượt quá 5 MB.'], 422);
            }
            $mime = (new finfo(FILEINFO_MIME_TYPE))->file($image['tmp_name']);
            if (!in_array($mime, ['image/jpeg', 'image/png', 'image/webp'], true)) {
                $this->json(['error' => 'Chỉ hỗ trợ ảnh JPG, PNG hoặc WebP.'], 422);
            }
        }

        $skipBot = !empty($_POST['skip_bot']); // Nhận cờ không gọi bot trả lời tự động
        $reply = '';
        $user = $this->getCurrentUser();
        if ($user) {
            $db = Database::getInstance()->getConnection();
            $db->beginTransaction();
            try {
                // 1. Lưu tin nhắn của Khách hàng
                $this->storeMessage($db, $user['id'], 'KHACH', $message !== '' ? $message : '[Đã gửi ảnh]');

                // 2. Chỉ trả lời tự động nếu không có cờ skip_bot
                if (!$skipBot) {
                    $reply = $this->generateReply($message, $image);
                    $this->storeMessage($db, $user['id'], 'BOT', $reply);
                } else {
                    // Nếu là yêu cầu gửi trực tiếp cho nhân viên -> KHÔNG gọi bot trả lời bừa, 
                    // hoặc để trống để hiện bên Admin là "Khách chưa được trả lời" (unresponded)!
                    $reply = 'Yêu cầu của bạn đã được chuyển tới bộ phận CSKH.';
                }

                $db->commit();
            } catch (Throwable $e) {
                if ($db->inTransaction()) {
                    $db->rollBack();
                }
                throw $e;
            }
        }

        $this->json(['success' => true, 'reply' => $reply, 'userMsg' => $message]);
    }

    public function adminChat()
    {
        $this->requireAdminChatAccess();
        $db = Database::getInstance()->getConnection();
        $statusFilter = trim($_GET['status'] ?? 'all');
        $fromDate = trim($_GET['from'] ?? '');
        $toDate = trim($_GET['to'] ?? '');
        if (!in_array($statusFilter, ['all', 'responded', 'unresponded'], true)) {
            $statusFilter = 'all';
        }

        $users = $db->query("
            SELECT nd.MaKhachHang AS user_id, nd.Ten AS username,
                   nd.Email AS email, nd.SoDienThoai AS phone,
                   COALESCE(NULLIF(nd.hinh_dai_dien, ''), '/assets/images/default-avatar.svg') AS avatar,
                   MAX(tn.NgayGui) AS last_message_at,
                   MAX(CASE WHEN UPPER(tn.LoaiNguoiGui) = 'ADMIN' THEN tn.NgayGui END) AS last_admin_at,
                   MAX(CASE WHEN UPPER(tn.LoaiNguoiGui) IN ('KHACH', 'CUSTOMER') THEN tn.NgayGui END) AS last_customer_at,
                   (
                       SELECT tn2.NoiDung
                       FROM TIN_NHAN tn2
                       WHERE tn2.MaKhachHang = nd.MaKhachHang
                       ORDER BY tn2.NgayGui DESC, tn2.MaTinNhan DESC
                       LIMIT 1
                   ) AS last_message
            FROM TIN_NHAN tn
            JOIN KHACH_HANG nd ON nd.MaKhachHang = tn.MaKhachHang
            GROUP BY nd.MaKhachHang, nd.Ten, nd.Email, nd.SoDienThoai, nd.hinh_dai_dien
            ORDER BY MAX(tn.NgayGui) DESC
        ")->fetchAll(PDO::FETCH_ASSOC);

        $filteredUsers = [];
        $conversationStats = [
            'total' => count($users),
            'unresponded' => 0,
            'responded' => 0
        ];
        foreach ($users as $chatUser) {
            $lastMessageAt = $chatUser['last_message_at'] ?? '';
            $lastAdminAt = $chatUser['last_admin_at'] ?? null;
            $lastCustomerAt = $chatUser['last_customer_at'] ?? null;
            $isResponded = $lastCustomerAt === null
                || ($lastAdminAt !== null && strtotime($lastAdminAt) >= strtotime($lastCustomerAt));
            $chatUser['response_status'] = $isResponded ? 'responded' : 'unresponded';
            $conversationStats[$chatUser['response_status']]++;

            if ($statusFilter === 'responded' && !$isResponded) continue;
            if ($statusFilter === 'unresponded' && $isResponded) continue;

            if ($fromDate !== '' && strtotime(substr($lastMessageAt, 0, 10)) < strtotime($fromDate)) continue;
            if ($toDate !== '' && strtotime(substr($lastMessageAt, 0, 10)) > strtotime($toDate)) continue;

            $filteredUsers[] = $chatUser;
        }
        $users = $filteredUsers;
        $todayMessages = (int)$db->query("
            SELECT COUNT(*)
            FROM TIN_NHAN
            WHERE DATE(NgayGui) = CURRENT_DATE
        ")->fetchColumn();

        $selectedUserId = trim($_GET['user_id'] ?? '');
        $selectedUser = null;
        $messages = [];
        if ($selectedUserId !== '') {
            $userStmt = $db->prepare("
                SELECT MaKhachHang AS user_id, Ten AS username,
                       Email AS email, SoDienThoai AS phone,
                       COALESCE(NULLIF(hinh_dai_dien, ''), '/assets/images/default-avatar.svg') AS avatar
                FROM KHACH_HANG
                WHERE MaKhachHang = ?
            ");
            $userStmt->execute([$selectedUserId]);
            $selectedUser = $userStmt->fetch(PDO::FETCH_ASSOC) ?: null;

            $stmt = $db->prepare("
                SELECT LoaiNguoiGui AS sender, NoiDung AS content, NgayGui AS sent_at
                FROM TIN_NHAN
                WHERE MaKhachHang = ?
                ORDER BY NgayGui ASC
            ");
            $stmt->execute([$selectedUserId]);
            $messages = $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        $this->view('admin/layout', [
            'view' => 'chat',
            'users' => $users,
            'selectedUser' => $selectedUser,
            'messages' => $messages,
            'selectedUserId' => $selectedUserId,
            'chatStatusFilter' => $statusFilter,
            'chatFromDate' => $fromDate,
            'chatToDate' => $toDate,
            'chatStats' => $conversationStats,
            'todayMessages' => $todayMessages
        ]);
    }

    public function adminSendMessage()
    {
        $expectsJson = (($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'XMLHttpRequest');
        if (!$this->isAdmin() || ($_SESSION['pin_verified'] ?? false) !== true) {
            if ($expectsJson) {
                $this->json(['success' => false, 'message' => 'Phiên quản trị đã hết hạn. Vui lòng xác minh PIN rồi gửi lại phản hồi.'], 403);
            }
            $this->redirect('/admin/verify-pin');
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$this->validateCsrfForForm()) {
            if ($expectsJson) {
                $this->json(['success' => false, 'message' => 'Phiên làm việc đã hết hạn. Vui lòng tải lại trang và gửi lại phản hồi.'], 403);
            }
            http_response_code(403);
            return;
        }

        $userId = trim($_POST['user_id'] ?? '');
        $message = trim($_POST['message'] ?? '');
        if ($userId === '' || $message === '' || mb_strlen($message, 'UTF-8') > 4000) {
            if ($expectsJson) {
                $this->json(['success' => false, 'message' => 'Nội dung phản hồi không hợp lệ hoặc vượt quá 4.000 ký tự.'], 422);
            }
            $this->redirect('/admin/chat?error=invalid');
        }

        $db = Database::getInstance()->getConnection();
        $userExists = $db->prepare('SELECT 1 FROM KHACH_HANG WHERE MaKhachHang = ?');
        $userExists->execute([$userId]);
        if (!$userExists->fetchColumn()) {
            if ($expectsJson) {
                $this->json(['success' => false, 'message' => 'Không tìm thấy khách hàng cần phản hồi.'], 404);
            }
            $this->redirect('/admin/chat?error=not_found');
        }

        $messageId = $this->storeMessage($db, $userId, 'ADMIN', $message);
        $savedMessage = $db->prepare("
            SELECT NoiDung AS content, NgayGui AS sent_at
            FROM TIN_NHAN
            WHERE MaTinNhan = ?
        ");
        $savedMessage->execute([$messageId]);
        $savedMessage = $savedMessage->fetch(PDO::FETCH_ASSOC);
        if (!$savedMessage) {
            throw new RuntimeException('Không thể xác nhận phản hồi đã được lưu.');
        }

        $chatQuery = [
            'user_id' => $userId,
            'status' => trim($_POST['status'] ?? $_GET['status'] ?? 'all'),
            'from' => trim($_POST['from'] ?? $_GET['from'] ?? ''),
            'to' => trim($_POST['to'] ?? $_GET['to'] ?? '')
        ];
        $redirectUrl = '/admin/chat?' . http_build_query($chatQuery);
        if ($expectsJson) {
            $this->json([
                'success' => true,
                'message' => 'Đã gửi phản hồi cho khách hàng.',
                'content' => $savedMessage['content'],
                'sent_at' => $savedMessage['sent_at'],
                'display_time' => date('H:i, d/m/Y', strtotime($savedMessage['sent_at'])),
                'display_short_time' => date('H:i • d/m', strtotime($savedMessage['sent_at'])),
                'day_key' => date('Y-m-d', strtotime($savedMessage['sent_at'])),
                'day_label' => date('Y-m-d', strtotime($savedMessage['sent_at'])) === date('Y-m-d')
                    ? 'Hôm nay • ' . date('d/m/Y', strtotime($savedMessage['sent_at']))
                    : date('d/m/Y', strtotime($savedMessage['sent_at']))
            ]);
        }
        $this->redirect($redirectUrl);
    }

    private function requireAdminChatAccess()
    {
        if (!$this->isAdmin() || ($_SESSION['pin_verified'] ?? false) !== true) {
            $this->redirect('/admin/verify-pin');
        }
    }

    private function storeMessage(PDO $db, string $userId, string $sender, string $content): string
    {
        $messageId = IdGenerator::generate($db, 'message');
        $stmt = $db->prepare("
            INSERT INTO TIN_NHAN (MaTinNhan, MaKhachHang, LoaiNguoiGui, NoiDung)
            VALUES (?, ?, ?, ?)
        ");
        $stmt->execute([$messageId, $userId, $sender, $content]);
        return $messageId;
    }

    private function generateReply(string $message, ?array $image): string
    {
        // TRƯỜNG HỢP 1: KHÁCH GỬI KÈM ẢNH -> DÙNG AI SERVICE PYTHON ĐỂ NHẬN DIỆN VÀ GỢI Ý TOUR
        if ($image && $image['error'] === UPLOAD_ERR_OK) {
            $aiUrl = 'http://127.0.0.1:5000/api/search-by-image';
            $cfile = new CURLFile($image['tmp_name'], $image['type'], $image['name']);

            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $aiUrl);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, ['file' => $cfile]);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_TIMEOUT, 15);
            $aiResponse = curl_exec($ch);
            curl_close($ch);

            $result = json_decode($aiResponse, true);

            if ($result && isset($result['status']) && $result['status'] === 'success' && $result['data']['found']) {
                $rawName = $result['data']['tour_name'];

                // Từ điển đổi tên sang tiếng Việt
                $locationMap = [
                    'Vinh_Ha_Long'        => 'Hạ Long',
                    'Cau_Vang_Ba_Na'      => 'Bà Nà',
                    'Phong_Nha_Ke_Bang'   => 'Phong Nha',
                    'Trang_An_Ninh_Binh'  => 'Ninh Bình',
                    'Phu_Quoc'            => 'Phú Quốc',
                    'Da_Lat'              => 'Đà Lạt'
                ];
                $searchName = $locationMap[$rawName] ?? str_replace('_', ' ', $rawName);

                // Query lấy tour liên quan trong database
                require_once __DIR__ . '/../models/Tour.php';
                $tourModel = new Tour();
                $db = $tourModel->getDb();
                $sql = "SELECT MaTour, TenTour, DiemDen, 
                               COALESCE((SELECT MIN(gv.GiaTien) FROM GIA_VE_TOUR gv JOIN LICH_TRINH_TOUR lt ON lt.MaLichTrinh = gv.MaLichTrinh WHERE lt.MaTour = t.MaTour AND gv.LoaiKhach = 'NGUOI_LON'), 0) AS GiaVe
                        FROM TOUR t 
                        WHERE t.TrangThai = 'DANG_BAN' AND (TenTour ILIKE :kw OR DiemDen ILIKE :kw)
                        LIMIT 1";
                $stmt = $db->prepare($sql);
                $stmt->execute([':kw' => '%' . $searchName . '%']);
                $matchedTour = $stmt->fetch(PDO::FETCH_ASSOC);

                if ($matchedTour) {
                    $giaTien = number_format($matchedTour['giave'], 0, ',', '.') . ' VNĐ';
                    return " Gấu nhận diện được đây là danh thắng **{$matchedTour['diemden']}**!\n\nHiện tại hệ thống đang có gói: **{$matchedTour['tentour']}**\n Giá chỉ từ: **{$giaTien}**.\n👉 Bạn có thể nhấn vào đây để xem chi tiết: <a href='/tour/detail/{$matchedTour['matour']}' class='text-teal fw-bold' style='color:#0d9488; text-decoration:underline;'>Xem & Đặt Tour Ngay</a>";
                }

                return " Gấu nhận ra bức ảnh này là địa danh **{$searchName}**! Tuy nhiên hiện tại bên mình tạm hết các gói tour đến đây. Bạn có muốn tham khảo các điểm đến khác không?";
            } else {
                return " Gấu chưa nhận diện được địa danh du lịch trong ảnh này. Bạn thử chụp góc rõ hơn hoặc ảnh phong cảnh danh thắng khác nhé!";
            }
        }

        // TRƯỜNG HỢP 2: KHÁCH CHỈ CHAT CHỮ -> DÙNG GEMINI HOẶC LUẬT CƠ BẢN
        $apiKey = $_ENV['GEMINI_API_KEY'] ?? getenv('GEMINI_API_KEY') ?: '';
        if ($apiKey === '' || !function_exists('curl_init')) {
            return $this->ruleBasedReply($message);
        }

        $systemInstruction = "Bạn là Gấu Phượt Thủ, trợ lý tư vấn du lịch Việt Nam thân thiện. Trả lời ngắn gọn, nhiệt tình bằng tiếng Việt.";
        $parts = [['text' => $systemInstruction . "\n\nKhách hỏi: " . $message]];

        $endpoint = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent?key=' . rawurlencode($apiKey);
        $ch = curl_init($endpoint);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => json_encode(['contents' => [['parts' => $parts]], 'generationConfig' => ['maxOutputTokens' => 500]]),
            CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
            CURLOPT_TIMEOUT => 15
        ]);
        $response = curl_exec($ch);
        curl_close($ch);

        $data = json_decode($response, true);
        $reply = $data['candidates'][0]['content']['parts'][0]['text'] ?? '';

        return (!empty($reply)) ? trim($reply) : $this->ruleBasedReply($message);
    }

    private function ruleBasedReply(string $message): string
    {
        $lowerMessage = mb_strtolower($message, 'UTF-8');
        if (strpos($lowerMessage, 'giá') !== false || strpos($lowerMessage, 'bao nhiêu') !== false) {
            return 'Giá tour được niêm yết theo từng đợt khởi hành và loại khách. Bạn có thể xem giá tại trang chi tiết tour.';
        }
        if (strpos($lowerMessage, 'hủy tour') !== false) {
            return 'Bạn có thể gửi yêu cầu hủy trước ngày khởi hành ít nhất 3 ngày; vui lòng xem điều kiện hoàn tiền trong đơn đặt tour.';
        }
        if (strpos($lowerMessage, 'khuyến mãi') !== false || strpos($lowerMessage, 'giảm giá') !== false) {
            return 'Nhập mã giảm giá ở bước đặt tour. Hệ thống sẽ kiểm tra thời hạn và điều kiện áp dụng trước khi xác nhận đơn.';
        }
        return 'Cảm ơn bạn đã nhắn tin. Hãy hỏi Gấu về tour, giá vé hoặc chính sách đặt tour nhé!';
    }
}
