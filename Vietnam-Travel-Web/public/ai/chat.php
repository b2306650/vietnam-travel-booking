<?php
header('Content-Type: application/json; charset=utf-8');

// Nhận dữ liệu từ request
$message   = trim($_POST['message'] ?? '');
$image     = $_FILES['image'] ?? null;
$sessionId = trim($_REQUEST['session_id'] ?? 'guest_default');

// Kết nối CSDL thông qua Model Tour
require_once __DIR__ . '/../../models/Tour.php';
$tourModel = new Tour();
$db = $tourModel->getDb();

// ==========================================
// 1. API LẤY LẠI LỊCH SỬ TIN NHẮN (KHI MỞ LẠI HỘP CHAT HOẶC F5 TRANG)
// ==========================================
if (isset($_GET['action']) && $_GET['action'] === 'get_history') {
    try {
        $stmt = $db->prepare("
            SELECT nguoi_gui, noi_dung, to_char(thoi_gian, 'HH24:MI') as gio 
            FROM lich_su_chat_ai 
            WHERE session_id = :sid 
            ORDER BY id ASC 
            LIMIT 30
        ");
        $stmt->execute([':sid' => $sessionId]);
        $history = $stmt->fetchAll(PDO::FETCH_ASSOC);

        echo json_encode(['status' => 'success', 'history' => $history]);
    } catch (Exception $e) {
        echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    }
    exit;
}

// ==========================================
// 2. NẾU CÓ GỬI ẢNH -> GỌI SANG AI SERVICE PYTHON (PORT 5000)
// ==========================================
if ($image && $image['error'] === UPLOAD_ERR_OK) {
    $aiUrl = 'http://127.0.0.1:5000/api/search-by-image';
    $cfile = new CURLFile($image['tmp_name'], $image['type'], $image['name']);

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $aiUrl);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, ['file' => $cfile]);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 20);
    $aiResponse = curl_exec($ch);
    $curlErr = curl_error($ch);
    curl_close($ch);

    if ($curlErr) {
        echo json_encode(['status' => 'error', 'reply' => '⚠️ Dịch vụ nhận diện ảnh AI đang bảo trì. Vui lòng thử lại sau!']);
        exit;
    }

    $result = json_decode($aiResponse, true);

    if ($result && isset($result['status']) && $result['status'] === 'success' && !empty($result['data']['found'])) {
        $rawName = $result['data']['tour_name'];

        $locationMap = [
            'Vinh_Ha_Long'        => 'Hạ Long',
            'Cau_Vang_Ba_Na'      => 'Bà Nà',
            'Phong_Nha_Ke_Bang'   => 'Phong Nha',
            'Trang_An_Ninh_Binh'  => 'Ninh Bình',
            'Phu_Quoc'            => 'Phú Quốc',
            'Da_Lat'              => 'Đà Lạt'
        ];
        $searchName = $locationMap[$rawName] ?? str_replace('_', ' ', $rawName);

        $sql = "SELECT t.MaTour, t.TenTour, t.DiemDen,
                       COALESCE((SELECT MIN(gv.GiaTien) 
                                 FROM GIA_VE_TOUR gv 
                                 JOIN LICH_TRINH_TOUR lt ON lt.MaLichTrinh = gv.MaLichTrinh 
                                 WHERE lt.MaTour = t.MaTour AND gv.LoaiKhach = 'NGUOI_LON'), 0) AS GiaVe
                FROM TOUR t
                WHERE t.TrangThai = 'DANG_BAN' AND (t.TenTour ILIKE :kw OR t.DiemDen ILIKE :kw)
                LIMIT 1";
        $stmt = $db->prepare($sql);
        $stmt->execute([':kw' => '%' . $searchName . '%']);
        $matchedTour = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($matchedTour) {
            $giaTien = number_format($matchedTour['giave'], 0, ',', '.') . ' VNĐ';
            $reply = "🐼 Gấu nhận diện được đây là danh thắng <b>{$matchedTour['diemden']}</b>!<br><br>"
                . "Hiện tại bên mình đang có tour: <strong>{$matchedTour['tentour']}</strong><br>"
                . "💰 Giá ưu đãi từ: <strong style='color:#e11d48;'>{$giaTien}</strong>.<br>"
                . "👉 <a href='/tour/detail/{$matchedTour['matour']}' style='color:#0d9488; font-weight:bold; text-decoration:underline;'>Bấm vào đây để xem chi tiết & Đặt vé ngay</a>";
        } else {
            $reply = "🐼 Gấu nhận ra bức ảnh này là địa danh <b>{$searchName}</b>! Nhưng hiện tại bên mình tạm thời chưa mở tour đến đây. Bạn thử tham khảo các điểm đến khác nhé!";
        }

        // Lưu vết tin nhắn nhận diện ảnh vào database
        $insertStmt = $db->prepare("
            INSERT INTO lich_su_chat_ai (session_id, nguoi_gui, noi_dung) 
            VALUES (:sid, 'user', '[Đã gửi một hình ảnh]'), (:sid, 'model', :bot_msg)
        ");
        $insertStmt->execute([
            ':sid'     => $sessionId,
            ':bot_msg' => $reply
        ]);

        echo json_encode(['status' => 'success', 'reply' => $reply]);
        exit;
    } else {
        echo json_encode([
            'status' => 'success',
            'reply'  => '🐼 Bức ảnh này Gấu nhìn chưa rõ địa danh du lịch nào. Bạn thử chụp góc rõ hơn hoặc gửi ảnh phong cảnh danh thắng khác xem sao nhé!'
        ]);
        exit;
    }
}

// ==========================================
// 3. NẾU CHAT BẰNG CHỮ -> GỌI GEMINI CÓ CƠ CHẾ DỰ PHÒNG CHỐNG QUÁ TẢI (FALLBACK)
// ==========================================
$geminiApiKey = trim(getenv('GEMINI_API_KEY') ?: 'YOUR_GEMINI_API_KEY_HERE');

if (!empty($message)) {
    // 3.1. Lấy 4 tin nhắn gần nhất từ Database theo Session ID
    $historyStmt = $db->prepare("
        SELECT nguoi_gui, noi_dung 
        FROM lich_su_chat_ai 
        WHERE session_id = :sid 
        ORDER BY id DESC 
        LIMIT 4
    ");
    $historyStmt->execute([':sid' => $sessionId]);
    $oldMessages = array_reverse($historyStmt->fetchAll(PDO::FETCH_ASSOC));

    // 3.2. Đọc danh sách tour thực tế từ Database để nạp ngữ cảnh (kèm giá vé & lịch trình)
    $tourStmt = $db->prepare("
        SELECT t.tentour, t.diemden, t.songay,
               COALESCE((SELECT MIN(gv.giatien) 
                         FROM gia_ve_tour gv 
                         JOIN lich_trinh_tour lt ON lt.malichtrinh = gv.malichtrinh 
                         WHERE lt.matour = t.matour AND gv.loaikhach = 'NGUOI_LON'), 0) AS giave
        FROM tour t 
        WHERE t.trangthai = 'DANG_BAN' 
        LIMIT 30
    ");
    $tourStmt->execute();
    $activeTours = $tourStmt->fetchAll(PDO::FETCH_ASSOC);

    $tourText = "";
    foreach ($activeTours as $t) {
        $gia = number_format($t['giave'], 0, ',', '.') . ' VNĐ';
        $tourText .= "- {$t['tentour']} (Điểm đến: {$t['diemden']}, Thời lượng: {$t['songay']} ngày, Giá từ: {$gia})\n";
    }

    // 3.3. Xây dựng mảng "contents" bao gồm toàn bộ lịch sử trò chuyện
    $contents = [];
    foreach ($oldMessages as $msg) {
        $contents[] = [
            'role'  => $msg['nguoi_gui'],
            'parts' => [['text' => $msg['noi_dung']]]
        ];
    }

    // Đưa câu hỏi hiện tại vào cuối mảng
    $contents[] = [
        'role'  => 'user',
        'parts' => [['text' => $message]]
    ];

    $systemInstruction = "Bạn là Gấu Phượt Thủ 🐼 - trợ lý du lịch của Vietnam Travel. 
Tính cách: Thân thiện, vui vẻ, xưng 'Gấu' hoặc 'mình', gọi khách là 'bạn'.
Các tour hiện có của công ty:
" . ($tourText ?: "Đang cập nhật các tour mới.") . "
Hãy trả lời ngắn gọn 2-3 câu, định dạng HTML đơn giản (như <b>, <br>), chèn emoji sinh động.";

    // Đưa hướng dẫn hệ thống vào đầu nội dung cuộc trò chuyện
    $finalContents = [];
    $finalContents[] = [
        'role'  => 'user',
        'parts' => [['text' => "[CHỈ DẪN HỆ THỐNG]: " . $systemInstruction]]
    ];
    $finalContents[] = [
        'role'  => 'model',
        'parts' => [['text' => "Dạ Gấu đã sẵn sàng hỗ trợ khách hàng theo danh sách tour này ạ! 🐼"]]
    ];

    foreach ($contents as $c) {
        $finalContents[] = $c;
    }

    $payload = [
        'contents' => $finalContents,
        'generationConfig' => [
            'maxOutputTokens' => 350,
            'temperature'     => 0.7
        ]
    ];

    // ========================================================
    // CƠ CHẾ DỰ PHÒNG TỰ ĐỘNG (FAILOVER / FALLBACK):
    // Thử model mới nhất, nếu quá tải thì tự động đổi model khác
    // ========================================================
    $modelsToTry = [
        'gemini-3.5-flash-lite',
        'gemini-2.5-flash',
        'gemini-1.5-flash'
    ];

    $replyText = '';
    $lastError = '';

    foreach ($modelsToTry as $modelName) {
        $endpoint = "https://generativelanguage.googleapis.com/v1beta/models/{$modelName}:generateContent?key=" . $geminiApiKey;

        $ch = curl_init($endpoint);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => json_encode($payload),
            CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
            CURLOPT_TIMEOUT        => 20
        ]);

        $response = curl_exec($ch);
        $curlErr  = curl_error($ch);
        curl_close($ch);

        if ($curlErr) {
            $lastError = $curlErr;
            continue; // Lỗi mạng -> thử model tiếp theo
        }

        $data = json_decode($response, true);

        // Nếu Google trả về lỗi (quá tải high demand / không tìm thấy model) -> thử model kế tiếp
        if (isset($data['error'])) {
            $lastError = $data['error']['message'] ?? '';
            continue;
        }

        // Lấy câu trả lời
        if (isset($data['candidates'][0]['content']['parts'])) {
            foreach ($data['candidates'][0]['content']['parts'] as $part) {
                if (isset($part['text'])) {
                    $replyText .= $part['text'];
                }
            }
            if (!empty($replyText)) {
                break; // Thành công rồi thì thoát vòng lặp
            }
        }
    }

    // Nếu cả 3 model đều bận
    if (empty($replyText)) {
        echo json_encode([
            'status' => 'success',
            'reply'  => '🐼 Dạ hiện tại máy chủ AI đang hơi bận một chút, bạn chờ 5 giây rồi bấm hỏi lại giúp Gấu nhé!'
        ]);
        exit;
    }

    // Xóa định dạng markdown ```html nếu có
    $replyText = trim(str_replace(['```html', '```'], '', $replyText));

    // Lưu câu hỏi và câu trả lời vào database
    $insertStmt = $db->prepare("
        INSERT INTO lich_su_chat_ai (session_id, nguoi_gui, noi_dung) 
        VALUES (:sid, 'user', :user_msg), (:sid, 'model', :bot_msg)
    ");
    $insertStmt->execute([
        ':sid'      => $sessionId,
        ':user_msg' => $message,
        ':bot_msg'  => $replyText
    ]);

    echo json_encode(['status' => 'success', 'reply' => $replyText]);
    exit;
}

// 4. TRẢ LỜI MẶC ĐỊNH NẾU KHÔNG CÓ THAM SỐ GÌ
echo json_encode([
    'status' => 'success',
    'reply'  => 'Chào bạn! Mình là Gấu Phượt Thủ 🐼. Bạn cần tư vấn tour gì hay muốn gửi ảnh cho Gấu tìm địa điểm nè?'
]);
