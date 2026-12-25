<?php
require_once 'Controller.php';
require_once __DIR__ . '/../models/Tour.php';
require_once __DIR__ . '/../models/TourReview.php';

class TourController extends Controller
{
    private $tourModel;
    private $tourReviewModel;

    public function __construct()
    {
        $this->tourModel = new Tour();
        $this->tourReviewModel = new TourReview();
    }

    // 1. DANH SÁCH TOUR DU LỊCH (LỌC THEO VÙNG MIỀN, GIÁ, TỪ KHÓA)
    public function index()
    {
        $region     = $_GET['region'] ?? 'all';
        $priceRange = $_GET['price_range'] ?? '';
        $duration   = $_GET['duration'] ?? '';
        $keyword    = $_GET['keyword'] ?? '';

        $tours = $this->tourModel->filterTours($region, $priceRange, $duration, $keyword);

        $this->view('tours/index', [
            'tours'      => $tours,
            'region'     => $region,
            'priceRange' => $priceRange,
            'duration'   => $duration,
            'keyword'    => $keyword,
            'pageTitle'  => 'Danh Sách Tour Du Lịch Việt Nam'
        ]);
    }

    // 2. CHI TIẾT TOUR & TỰ ĐỘNG GHI LỊCH SỬ XEM ĐỂ AI GỢI Ý
    public function show($id)
    {
        $tour = $this->tourModel->getTourById($id);
        if (!$tour) {
            echo "Không tìm thấy tour này!";
            return;
        }

        $user = $this->getCurrentUser();
        $isCustomer = $user && ($user['role'] ?? '') !== 'admin';
        $reviewableBookingId = $isCustomer
            ? $this->tourReviewModel->getReviewableBookingId($user['id'], $id)
            : null;

        // Ghi nhận lịch sử xem vào bảng LICH_SU để AI học thói quen người dùng
        if ($isCustomer) {
            $db = Database::getInstance()->getConnection();
            $maLichSu = IdGenerator::generate($db, 'history');
            $stmtLS = $db->prepare("INSERT INTO LICH_SU (MaLichSu, MaKhachHang, MaTour, HanhDong) VALUES (?, ?, ?, 'XEM_TOUR')");
            $stmtLS->execute([$maLichSu, $user['id'], $id]);
        }

        $this->view('tours/show', [
            'tour'          => $tour,
            'user'          => $user,
            'reviews'       => $this->tourReviewModel->getByTourId($id),
            'reviewStats'   => $this->tourReviewModel->getStatsByTourId($id),
            'canReview'     => $reviewableBookingId !== null,
            'reviewableBookingId' => $reviewableBookingId,
            'reviewMessage' => $_GET['review'] ?? '',
            'bookingError'  => $_GET['booking_error'] ?? '',
            'pageTitle'     => $tour['TenTour'] ?? $tour['title']
        ]);
    }

    // 3. ĐÁNH GIÁ TOUR (QUY TẮC: MỖI ĐƠN ĐẶT CHỈ ĐÁNH GIÁ 1 LẦN & PHẢI ĐI VỀ RỒI)
    public function review()
    {
        $expectsJson = str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json')
            || (($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'XMLHttpRequest');

        if (!$this->isLoggedIn()) {
            if ($expectsJson) {
                $this->json(['success' => false, 'message' => 'Vui lòng đăng nhập để đánh giá tour.'], 401);
            }
            $this->redirect('/login');
        }

        $user = $this->getCurrentUser();
        $maTour    = trim($_POST['tour_id'] ?? '');
        $maDatTour = trim($_POST['booking_id'] ?? '');
        $rating    = filter_var($_POST['rating'] ?? null, FILTER_VALIDATE_INT);
        $comment   = trim($_POST['comment'] ?? '');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$this->validateCsrfForForm()) {
            if ($expectsJson) {
                $this->json(['success' => false, 'message' => 'Phiên làm việc không hợp lệ (CSRF).'], 403);
            }
            $this->redirect('/tours');
        }

        if ($maTour === '') {
            if ($expectsJson) {
                $this->json(['success' => false, 'message' => 'Thiếu thông tin tour.'], 400);
            }
            $this->redirect('/tours');
        }

        if ($maDatTour === '') {
            $maDatTour = $this->tourReviewModel->getReviewableBookingId($user['id'], $maTour) ?? '';
        }

        $commentLength = function_exists('mb_strlen') ? mb_strlen($comment, 'UTF-8') : strlen($comment);
        if (!$rating || $rating < 1 || $rating > 5 || $comment === '' || $commentLength > 2000) {
            if ($expectsJson) {
                $this->json(['success' => false, 'message' => 'Vui lòng chọn số sao (1-5) và nhập nội dung hợp lệ.'], 422);
            }
            $this->redirect('/tour/detail/' . rawurlencode($maTour) . '?review=invalid');
        }

        $saved = $maDatTour !== '' && $this->tourReviewModel->save(
            $user['id'],
            $maTour,
            $rating,
            $comment,
            $maDatTour
        );

        if (!$saved) {
            $db = Database::getInstance()->getConnection();
            $already = false;
            if ($maDatTour !== '') {
                $stmt = $db->prepare('SELECT 1 FROM DANH_GIA_TOUR WHERE MaDatTour = ?');
                $stmt->execute([$maDatTour]);
                $already = (bool)$stmt->fetchColumn();
            }

            if ($expectsJson) {
                $this->json([
                    'success' => false,
                    'message' => $already
                        ? 'Đơn đặt tour này đã được đánh giá trước đó.'
                        : 'Bạn chỉ có thể đánh giá sau khi đã thanh toán và hoàn thành chuyến đi.'
                ], 422);
            }
            $this->redirect('/tour/detail/' . rawurlencode($maTour) . '?review=' . ($already ? 'already_reviewed' : 'tour_not_finished'));
        }

        if ($expectsJson) {
            $this->json(['success' => true, 'message' => 'Đánh giá của bạn đã được ghi nhận.']);
        }
        $this->redirect('/tour/detail/' . rawurlencode($maTour) . '?review=saved');
    }

    public function checkout()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $tourId      = $_POST['tour_id'] ?? '';
            $scheduleId  = $_POST['schedule_id'] ?? '';
            $adults      = max(1, (int)($_POST['adults'] ?? 1));
            $children    = max(0, (int)($_POST['children'] ?? 0));
            $promoCode   = trim($_POST['promo_code'] ?? '');

            $tour = $this->tourModel->getTourById($tourId);
            if (!$tour) {
                header('Location: /tours');
                exit;
            }

            $db = Database::getInstance()->getConnection();

            $stmtAllSch = $db->prepare("
                SELECT lt.MaLichTrinh, lt.NgayDi, lt.NgayVe, lt.SoChoTrong,
                       COALESCE((SELECT GiaTien FROM GIA_VE_TOUR WHERE MaLichTrinh = lt.MaLichTrinh AND LoaiKhach = 'NGUOI_LON' LIMIT 1), 0) AS adult_price,
                       COALESCE((SELECT GiaTien FROM GIA_VE_TOUR WHERE MaLichTrinh = lt.MaLichTrinh AND LoaiKhach = 'TRE_EM' LIMIT 1), 0) AS child_price
                FROM LICH_TRINH_TOUR lt
                WHERE lt.MaTour = ? AND lt.NgayDi >= CURRENT_DATE
                  AND lt.SoChoTrong > 0 AND COALESCE(lt.TrangThai, '') NOT IN ('DA_HUY', 'HET_CHO')
                ORDER BY lt.NgayDi ASC
            ");
            $stmtAllSch->execute([$tourId]);
            $allSchedules = $stmtAllSch->fetchAll(PDO::FETCH_ASSOC);

            if (empty($allSchedules)) {
                $this->redirect('/tour/detail/' . rawurlencode($tourId) . '?booking_error=no_schedule');
                exit;
            }

            if (empty($scheduleId)) {
                $scheduleId = $allSchedules[0]['malichtrinh'];
            }

            $selectedSchedule = null;
            foreach ($allSchedules as $sch) {
                if ($sch['malichtrinh'] === $scheduleId) {
                    $selectedSchedule = $sch;
                    break;
                }
            }
            if (!$selectedSchedule) {
                $selectedSchedule = $allSchedules[0];
                $scheduleId = $selectedSchedule['malichtrinh'];
            }

            $adultPrice = (float)$selectedSchedule['adult_price'];
            $childPrice = (float)$selectedSchedule['child_price'];
            $total_price = ($adults * $adultPrice) + ($children * $childPrice);

            $discountAmount = 0;
            if (!empty($promoCode)) {
                $stmtKM = $db->prepare("
                    SELECT * FROM KHUYEN_MAI
                    WHERE UPPER(MaGiamGia) = UPPER(?)
                      AND DangHoatDong = TRUE
                      AND NgayBatDau <= CURRENT_DATE
                      AND NgayKetThuc >= CURRENT_DATE
                      AND SoLuotDung > 0
                ");
                $stmtKM->execute([$promoCode]);
                $km = $stmtKM->fetch(PDO::FETCH_ASSOC);

                if ($km) {
                    $donToiThieu  = (float)($km['dontoithieu'] ?? $km['DonToiThieu'] ?? 0);
                    $soTienGiam   = (float)($km['sotiengiam'] ?? $km['SoTienGiam'] ?? 0);
                    $phanTramGiam = (float)($km['phantramgiam'] ?? $km['PhanTramGiam'] ?? 0);
                    $giamToiDa    = (float)($km['giamtoida'] ?? $km['GiamToiDa'] ?? 0);

                    if ($total_price >= $donToiThieu) {
                        $discountAmount = $soTienGiam;
                        if ($phanTramGiam > 0) {
                            $discountAmount += $total_price * ($phanTramGiam / 100);
                        }
                        if ($giamToiDa > 0 && $discountAmount > $giamToiDa) {
                            $discountAmount = $giamToiDa;
                        }
                    }
                }
            }

            $total_price = max(0, $total_price - $discountAmount);

            $this->view('tours/checkout', [
                'tour'          => $tour,
                'schedule'      => $selectedSchedule,
                'allSchedules'  => $allSchedules,
                'schedule_id'   => $scheduleId,
                'adults'        => $adults,
                'children'      => $children,
                'adultPrice'    => $adultPrice,
                'childPrice'    => $childPrice,
                'total_price'   => $total_price,
                'promo_code'    => $promoCode,
                'discount'      => $discountAmount,
                'user'          => $this->getCurrentUser(),
                'pageTitle'     => 'Xác nhận đặt tour'
            ]);
        } else {
            header('Location: /tours');
            exit;
        }
    }

    public function processBooking()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$this->validateCsrfForForm()) {
            http_response_code(403);
            return;
        }

        $user = $this->getCurrentUser();
        if (!$user) {
            $this->redirect('/login');
            exit;
        }

        $adults = filter_var($_POST['adults'] ?? null, FILTER_VALIDATE_INT);
        $children = filter_var($_POST['children'] ?? 0, FILTER_VALIDATE_INT);
        $tourId = trim($_POST['tour_id'] ?? '');
        $scheduleId = trim($_POST['schedule_id'] ?? '');
        $paymentMethod = strtolower(trim($_POST['payment_method'] ?? ''));

        if (
            $adults === false || $adults < 1 || $children === false || $children < 0 ||
            $tourId === '' || $scheduleId === '' || $paymentMethod !== 'office'
        ) {
            $this->redirect('/tours?error=invalid_booking_info');
            return;
        }

        // HỨNG ĐIỂM ĐÓN VÀ GHI CHÚ TỪ FORM CHECKOUT
        $pickupPoint = trim($_POST['pickup_point'] ?? '');
        $specialRequests = trim($_POST['special_requests'] ?? '');

        // Xử lý điểm đón cuối cùng: Nếu chọn 'custom' thì lấy nội dung ghi chú làm điểm đón
        $finalPickupAddress = ($pickupPoint !== 'custom' && !empty($pickupPoint)) ? $pickupPoint : 'Điểm đón chính / Sân bay';
        if ($pickupPoint === 'custom' && !empty($specialRequests)) {
            $finalPickupAddress = $specialRequests;
        }

        try {
            $reservation = $this->reserveGatewayBooking(
                $user,
                $tourId,
                $scheduleId,
                $adults,
                $children,
                strtoupper(trim($_POST['promo_code'] ?? '')),
                'office',
                trim($_POST['contact_name'] ?? ''),
                trim($_POST['contact_phone'] ?? ''),
                trim($_POST['contact_email'] ?? ''),
                $finalPickupAddress,  // <--- TRUYỀN THÊM ĐIỂM ĐÓN
                $specialRequests      // <--- TRUYỀN THÊM GHI CHÚ
            );
        } catch (Throwable $e) {
            error_log('Booking failed: ' . $e->getMessage());
            if (isset($bookingId)) {
                $this->releaseGatewayBooking($bookingId);
            }
            $this->view('tours/payment-error', [
                'message' => $e->getMessage() ?: 'Rất tiếc, đợt khởi hành không còn đủ chỗ. Vui lòng chọn đợt khác.'
            ]);
            return;
        }
        $_SESSION['booking_success_id'] = (string)$reservation['id'];
        $this->redirect('/tour/success/' . rawurlencode($reservation['id']));
    }
    // 6. TÍCH HỢP CỔNG THANH TOÁN PAYPAL TOÀN DIỆN
    public function confirmPayPalPayment()
    {
        $user = $this->getCurrentUser();
        if (!$user) {
            $this->json(['error' => 'Vui lòng đăng nhập để đặt tour.'], 401);
        }
        if (!$this->validateCsrfForForm()) {
            $this->json(['error' => 'Phiên đặt tour không hợp lệ.'], 403);
        }

        $clientId     = $_ENV['PAYPAL_CLIENT_ID'] ?? '';
        $clientSecret = $_ENV['PAYPAL_CLIENT_SECRET'] ?? '';
        $apiUrl       = 'https://api-m.sandbox.paypal.com';
        $orderId      = $_POST['paypal_order_id'] ?? '';

        if ($clientId === '' || $clientSecret === '' || !preg_match('/^[A-Z0-9]{8,40}$/', $orderId)) {
            $this->json(['error' => 'PayPal chưa được cấu hình hoặc mã giao dịch không hợp lệ.'], 503);
        }

        $tourId     = trim($_POST['tour_id'] ?? '');
        $scheduleId = trim($_POST['schedule_id'] ?? '');
        $adults     = filter_var($_POST['adults'] ?? 1, FILTER_VALIDATE_INT);
        $children   = filter_var($_POST['children'] ?? 0, FILTER_VALIDATE_INT);

        $contactName  = trim($_POST['contact_name'] ?? '');
        $contactPhone = trim($_POST['contact_phone'] ?? '');
        $contactEmail = trim($_POST['contact_email'] ?? '');
        $pickupPoint  = trim($_POST['pickup_point'] ?? '');
        $specialReq   = trim($_POST['special_requests'] ?? '');

        $finalPickupAddress = ($pickupPoint !== 'custom' && $pickupPoint !== '') ? $pickupPoint : 'Điểm đón chính / Sân bay';
        if ($pickupPoint === 'custom' && $specialReq !== '') {
            $finalPickupAddress = $specialReq;
        }

        if (
            $tourId === '' || $scheduleId === '' || $adults === false || $adults < 1 ||
            $children === false || $children < 0 || $contactName === '' ||
            $contactPhone === '' || !filter_var($contactEmail, FILTER_VALIDATE_EMAIL)
        ) {
            $this->json(['error' => 'Thông tin đặt tour chưa hợp lệ.'], 422);
        }

        try {
            $reservation = $this->reserveGatewayBooking(
                $user,
                $tourId,
                $scheduleId,
                $adults,
                $children,
                strtoupper(trim($_POST['promo_code'] ?? '')),
                'paypal',
                $contactName,
                $contactPhone,
                $contactEmail,
                $finalPickupAddress,
                $specialReq
            );
        } catch (Throwable $e) {
            $this->json(['error' => 'Không thể giữ chỗ hoặc áp dụng mã giảm giá. Vui lòng kiểm tra lại thông tin.'], 422);
        }
        $bookingId = $reservation['id'];
        $expectedUsd = number_format($reservation['total'] / 25000, 2, '.', '');

        $ch = curl_init($apiUrl . '/v1/oauth2/token');
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, 'grant_type=client_credentials');
        curl_setopt($ch, CURLOPT_USERPWD, $clientId . ':' . $clientSecret);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $tokenResponse = curl_exec($ch);
        $tokenHttpStatus = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $tokenError = curl_error($ch);
        curl_close($ch);
        $accessToken = $tokenHttpStatus === 200 && is_string($tokenResponse)
            ? (json_decode($tokenResponse, true)['access_token'] ?? '')
            : '';

        if ($accessToken === '') {
            $this->releaseGatewayBooking($bookingId);
            error_log('PayPal OAuth failed: ' . $tokenError);
            $this->json(['error' => 'Không thể xác thực với PayPal.'], 502);
        }

        $orderUrl = $apiUrl . '/v2/checkout/orders/' . rawurlencode($orderId) . '/capture';
        $ch = curl_init($apiUrl . '/v2/checkout/orders/' . rawurlencode($orderId));
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Authorization: Bearer ' . $accessToken]);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $orderResponse = curl_exec($ch);
        $orderHttpStatus = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $orderError = curl_error($ch);
        curl_close($ch);
        $order = $orderHttpStatus === 200 && is_string($orderResponse)
            ? json_decode($orderResponse, true)
            : null;
        $orderAmount = $order['purchase_units'][0]['amount']['value'] ?? null;
        $orderCurrency = $order['purchase_units'][0]['amount']['currency_code'] ?? null;
        if (
            !is_array($order) || !in_array($order['status'] ?? '', ['CREATED', 'APPROVED'], true) ||
            $orderCurrency !== 'USD' || !is_numeric($orderAmount) ||
            number_format((float)$orderAmount, 2, '.', '') !== $expectedUsd
        ) {
            $this->releaseGatewayBooking($bookingId);
            error_log('PayPal order verification failed: ' . $orderError);
            $this->json(['error' => 'Số tiền hoặc trạng thái đơn PayPal không khớp với đơn đặt tour.'], 422);
        }

        $ch = curl_init($orderUrl);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, '{}');
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Authorization: Bearer ' . $accessToken, 'Content-Type: application/json']);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $captureResponse = curl_exec($ch);
        $captureHttpStatus = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $captureError = curl_error($ch);
        curl_close($ch);
        $payment = $captureHttpStatus >= 200 && $captureHttpStatus < 300 && is_string($captureResponse)
            ? json_decode($captureResponse, true)
            : null;

        $capture = $payment['purchase_units'][0]['payments']['captures'][0] ?? [];
        $captureAmount = $capture['amount']['value'] ?? null;
        $captureCurrency = $capture['amount']['currency_code'] ?? null;
        if ($captureResponse === false || $captureHttpStatus >= 500) {
            error_log('PayPal capture result is unknown: ' . $captureError);
            $this->json(['error' => 'Chưa thể xác định kết quả thanh toán. Đơn được giữ chỗ để đối soát; vui lòng liên hệ hỗ trợ nếu tiền đã bị trừ.'], 502);
        }
        if (($payment['status'] ?? '') !== 'COMPLETED' || ($capture['status'] ?? '') !== 'COMPLETED') {
            if (in_array($capture['status'] ?? '', ['DECLINED', 'DENIED', 'FAILED', 'VOIDED'], true)) {
                $this->releaseGatewayBooking($bookingId);
                $this->json(['error' => 'PayPal đã từ chối giao dịch. Bạn có thể thử lại.'], 402);
            }
            error_log('PayPal capture is not final for booking ' . $bookingId);
            $this->json(['error' => 'Thanh toán PayPal đang được xử lý. Đơn vẫn được giữ chỗ; vui lòng kiểm tra lại trước khi thanh toán lần nữa.'], 202);
        }
        if (
            $captureCurrency !== 'USD' || !is_numeric($captureAmount) ||
            number_format((float)$captureAmount, 2, '.', '') !== $expectedUsd
        ) {
            error_log('PayPal completed capture amount mismatch for booking ' . $bookingId);
            $this->json(['error' => 'PayPal đã hoàn tất giao dịch nhưng số tiền không khớp. Đơn được giữ để đối soát; vui lòng liên hệ hỗ trợ.'], 500);
        }

        $captureId = (string)($capture['id'] ?? '');
        if ($captureId === '') {
            $this->json(['error' => 'PayPal không trả về mã giao dịch hợp lệ.'], 502);
        }
        $paid = $this->markGatewayBookingPaid(
            $bookingId,
            'paypal',
            (float)$reservation['total'],
            $captureId
        );
        if (!$paid) {
            error_log('PayPal capture completed but booking payment update failed for ' . $bookingId);
            $this->json(['error' => 'PayPal đã nhận tiền nhưng hệ thống chưa thể cập nhật đơn. Vui lòng liên hệ hỗ trợ.'], 500);
        }

        $_SESSION['booking_success_id'] = (string)$bookingId;
        $this->json(['redirect' => '/tour/success/' . rawurlencode($bookingId)]);
    }


    // 7. TRANG XEM CHI TIẾT ĐƠN HÀNG VỪA ĐẶT THÀNH CÔNG
    public function success($id)
    {
        $user = $this->getCurrentUser();
        if (!$user) {
            header('Location: /login');
            exit;
        }

        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("
            SELECT dt.MaDatTour AS id, t.MaTour AS tour_id,
                   (ct.SoLuongNguoiLon + ct.SoLuongTreEm) AS quantity,
                   ct.SoLuongNguoiLon AS adults, ct.SoLuongTreEm AS children,
                   dt.TongTien AS total_price, dt.TenNguoiLienHe AS contact_name,
                   dt.SDTLienHe AS contact_phone, dt.EmailLienHe AS contact_email,
                   dt.TrangThaiDon AS booking_status,
                   dt.TrangThaiThanhToan AS raw_payment_status,
                   hd.TrangThaiThanhToan AS invoice_payment_status,
                   dt.PhuongThucThanhToan AS payment_method,
                   ct.DiemDon AS pickup_address,
                   dt.YeuCauDacBiet AS special_request,
                   CASE
                       WHEN dt.TrangThaiDon = 'CONG_TY_HUY' THEN 100
                       ELSE 80
                   END AS refund_percent,
                   ROUND(dt.TongTien * (CASE WHEN dt.TrangThaiDon = 'CONG_TY_HUY' THEN 1.0 ELSE 0.8 END), 0) AS refund_amount,
                   (
                       SELECT km.MaGiamGia
                       FROM KHUYEN_MAI km
                       WHERE km.MaGiamGia = ('DENBU20_' || TRIM(dt.MaDatTour))
                       LIMIT 1
                   ) AS compensation_voucher,
                   CASE
                       WHEN COALESCE(hd.TrangThaiThanhToan, dt.TrangThaiThanhToan) IN ('HOAN_TIEN_80%', 'HOAN_TIEN_100%', 'DA_HOAN_TIEN') THEN 'refunded'
                       WHEN COALESCE(hd.TrangThaiThanhToan, dt.TrangThaiThanhToan) = 'CHO_HOAN_TIEN' THEN 'refund_pending'
                       WHEN dt.TrangThaiThanhToan = 'DA_THANH_TOAN' THEN 'paid'
                       ELSE 'unpaid'
                   END AS payment_status,
                   t.TenTour AS tour_title, t.DiemDen AS destination,
                   t.Anhbia AS cover_image, t.SoNgay AS duration_days,
                   lt.NgayDi AS tour_start_date, lt.NgayVe AS tour_end_date,
                   dt.NgayDat AS created_at,
                   u.Ten AS user_name, u.Email AS user_email
            FROM DAT_TOUR dt
            JOIN CHI_TIET_DAT_TOUR ct ON ct.MaDatTour = dt.MaDatTour
            JOIN LICH_TRINH_TOUR lt ON ct.MaLichTrinh = lt.MaLichTrinh
            JOIN TOUR t ON lt.MaTour = t.MaTour
            LEFT JOIN HOA_DON hd ON hd.MaDatTour = dt.MaDatTour
            LEFT JOIN KHACH_HANG u ON dt.MaKhachHang = u.MaKhachHang
            WHERE dt.MaDatTour = ? AND dt.MaKhachHang = ?
        ");
        $stmt->execute([$id, $user['id']]);
        $booking = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$booking) {
            echo "Không tìm thấy đơn hàng này!";
            return;
        }

        $showBookingSuccess = ($_SESSION['booking_success_id'] ?? '') === $id;
        unset($_SESSION['booking_success_id']);
        $this->view('tours/success', [
            'booking'            => $booking,
            'showBookingSuccess' => $showBookingSuccess,
            'user'               => $user,
            'pageTitle'          => 'Tour đã đặt - Thành công'
        ]);
    }
    public function myBookings()
    {
        $user = $this->getCurrentUser();
        if (!$user) {
            header('Location: /login');
            exit;
        }

        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("
            SELECT dt.MaDatTour AS id, t.MaTour AS tour_id,
                   (ct.SoLuongNguoiLon + ct.SoLuongTreEm) AS quantity,
                   ct.SoLuongNguoiLon AS adults, ct.SoLuongTreEm AS children,
                   dt.TongTien AS total_price, dt.PhuongThucThanhToan AS payment_method,
                   dt.TrangThaiDon AS raw_status,
                   dt.TrangThaiThanhToan AS raw_payment_status,
                   hd.TrangThaiThanhToan AS invoice_payment_status,
                   CASE
                       WHEN dt.TrangThaiDon = 'CONG_TY_HUY' THEN 100
                       ELSE 80
                   END AS refund_percent,
                   ROUND(dt.TongTien * (CASE WHEN dt.TrangThaiDon = 'CONG_TY_HUY' THEN 1.0 ELSE 0.8 END), 0) AS refund_amount,
                   (
                       SELECT km.MaGiamGia
                       FROM KHUYEN_MAI km
                       WHERE km.MaGiamGia = ('DENBU20_' || TRIM(dt.MaDatTour))
                       LIMIT 1
                   ) AS compensation_voucher,
                   CASE
                       WHEN dt.TrangThaiDon IN ('DA_HUY', 'CONG_TY_HUY') THEN 'cancelled'
                       WHEN dt.TrangThaiDon IN ('YEU_CAU_HUY', 'TU_CHOI_HUY') THEN 'confirmed'
                       WHEN dt.TrangThaiDon = 'DA_XAC_NHAN' THEN 'confirmed'
                       ELSE 'pending'
                   END AS status,
                   CASE
                       WHEN COALESCE(hd.TrangThaiThanhToan, dt.TrangThaiThanhToan) IN ('HOAN_TIEN_80%', 'HOAN_TIEN_100%', 'DA_HOAN_TIEN') THEN 'refunded'
                       WHEN COALESCE(hd.TrangThaiThanhToan, dt.TrangThaiThanhToan) = 'CHO_HOAN_TIEN' THEN 'refund_pending'
                       WHEN dt.TrangThaiThanhToan = 'DA_THANH_TOAN' THEN 'paid'
                       ELSE 'unpaid'
                   END AS payment_status,
                   CASE
                       WHEN dt.TrangThaiDon = 'YEU_CAU_HUY' THEN 'pending'
                       WHEN dt.TrangThaiDon = 'TU_CHOI_HUY' THEN 'rejected'
                       ELSE NULL
                   END AS cancellation_request_status,
                   t.TenTour AS tour_title, t.DiemDen AS destination,
                   t.SoNgay AS duration_days, t.Anhbia AS cover_image,
                   lt.NgayDi AS tour_start_date, lt.NgayVe AS tour_end_date,
                   dt.NgayDat AS created_at
            FROM DAT_TOUR dt
            JOIN CHI_TIET_DAT_TOUR ct ON ct.MaDatTour = dt.MaDatTour
            JOIN LICH_TRINH_TOUR lt ON ct.MaLichTrinh = lt.MaLichTrinh
            JOIN TOUR t ON lt.MaTour = t.MaTour
            LEFT JOIN HOA_DON hd ON hd.MaDatTour = dt.MaDatTour
            WHERE dt.MaKhachHang = ?
            ORDER BY dt.NgayDat DESC
        ");
        $stmt->execute([$user['id']]);
        $bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $this->view('tours/my-bookings', [
            'bookings'  => $bookings,
            'user'      => $user,
            'pageTitle' => 'Lịch sử tour đã đặt'
        ]);
    }

    // 9. HỦY TOUR - QUY TẮC: TRƯỚC 3 NGÀY HOÀN 80% TIỀN & NHẢ LẠI CHỖ
    public function cancelBooking()
    {
        $user = $this->getCurrentUser();
        if (!$user) {
            $this->redirect('/login');
        }
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$this->validateCsrfForForm()) {
            $this->redirect('/my-bookings?cancel=csrf');
        }

        $bookingId = $_POST['booking_id'] ?? '';
        if (empty($bookingId)) {
            $this->redirect('/my-bookings?cancel=invalid');
        }

        $db = Database::getInstance()->getConnection();
        $db->beginTransaction();

        try {
            $stmt = $db->prepare("
                SELECT dt.MaDatTour AS booking_id, dt.TrangThaiDon AS booking_status,
                       dt.TrangThaiThanhToan AS payment_status,
                       (ct.SoLuongNguoiLon + ct.SoLuongTreEm) AS passenger_count,
                       dt.MaKhuyenMai AS promotion_id,
                       lt.NgayDi AS departure_date, lt.MaLichTrinh AS schedule_id
                FROM DAT_TOUR dt
                JOIN CHI_TIET_DAT_TOUR ct ON ct.MaDatTour = dt.MaDatTour
                JOIN LICH_TRINH_TOUR lt ON ct.MaLichTrinh = lt.MaLichTrinh
                WHERE dt.MaDatTour = ? AND dt.MaKhachHang = ?
                FOR UPDATE OF dt, lt
            ");
            $stmt->execute([$bookingId, $user['id']]);
            $booking = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$booking) {
                $db->rollBack();
                $this->redirect('/my-bookings?cancel=not_found');
            }

            if (in_array($booking['booking_status'], ['DA_HUY', 'CONG_TY_HUY'], true)) {
                $db->rollBack();
                $this->redirect('/my-bookings?cancel=already_cancelled');
            }

            $today = new DateTimeImmutable('today');
            $departure = new DateTimeImmutable($booking['departure_date']);
            if ($departure < $today->modify('+3 days')) {
                $db->rollBack();
                $this->redirect('/my-bookings?cancel=too_late');
                return;
            }

            $cancelStmt = $db->prepare("
                UPDATE DAT_TOUR
                SET TrangThaiDon = 'DA_HUY',
                    TrangThaiThanhToan = CASE
                        WHEN TrangThaiThanhToan = 'DA_THANH_TOAN' THEN 'CHO_HOAN_TIEN'
                        ELSE TrangThaiThanhToan
                    END
                WHERE MaDatTour = ? AND TrangThaiDon NOT IN ('DA_HUY', 'CONG_TY_HUY')
                RETURNING MaDatTour
            ");
            $cancelStmt->execute([$bookingId]);
            if (!$cancelStmt->fetchColumn()) {
                $db->rollBack();
                $this->redirect('/my-bookings?cancel=already_cancelled');
            }

            if ($booking['payment_status'] === 'DA_THANH_TOAN') {
                $invoiceUpdate = $db->prepare("
                    UPDATE HOA_DON
                    SET TrangThaiThanhToan = 'CHO_HOAN_TIEN'
                    WHERE MaDatTour = ? AND TrangThaiThanhToan = 'DA_THANH_TOAN'
                ");
                $invoiceUpdate->execute([$bookingId]);
                if ($invoiceUpdate->rowCount() !== 1) {
                    throw new RuntimeException('Không thể ghi nhận yêu cầu hoàn tiền trên hóa đơn.');
                }
            }

            $db->prepare("
                UPDATE LICH_TRINH_TOUR
                SET SoChoTrong = SoChoTrong + ?,
                    TrangThai = 'CON_CHO'
                WHERE MaLichTrinh = ?
            ")->execute([
                (int)$booking['passenger_count'],
                $booking['schedule_id']
            ]);

            if (!empty($booking['promotion_id'])) {
                $db->prepare("UPDATE KHUYEN_MAI SET SoLuotDung = SoLuotDung + 1 WHERE MaKhuyenMai = ?")
                    ->execute([$booking['promotion_id']]);
            }

            $db->commit();
            $this->redirect('/my-bookings?cancel=success_refund_pending');
        } catch (Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            $this->redirect('/my-bookings?cancel=error');
        }
    }

    // 10. TÍCH HỢP THANH TOÁN VÍ MOMO (ĐÃ FIX LOCALHOST & LƯU ĐIỂM ĐÓN)
    public function processMomoPayment()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            return;
        }
        $user = $this->getCurrentUser();
        if (!$user) {
            $this->redirect('/login');
        }
        if (!$this->validateCsrfForForm()) {
            http_response_code(403);
            return;
        }

        $partnerCode = $_ENV['MOMO_PARTNER_CODE'] ?? '';
        $accessKey   = $_ENV['MOMO_ACCESS_KEY'] ?? '';
        $secretKey   = $_ENV['MOMO_SECRET_KEY'] ?? '';
        $appUrl      = rtrim($_ENV['APP_URL'] ?? '', '/');
        $appUrlParts = $appUrl !== '' ? parse_url($appUrl) : false;

        // Cho phép cả http (localhost) và https
        if (
            $partnerCode === '' || $accessKey === '' || $secretKey === '' ||
            !$appUrlParts || empty($appUrlParts['host']) ||
            !in_array(strtolower($appUrlParts['scheme'] ?? ''), ['http', 'https'], true)
        ) {
            $this->view('tours/payment-error', ['message' => 'Cổng MoMo chưa được cấu hình đầy đủ.']);
            return;
        }

        $tourId     = trim($_POST['tour_id'] ?? '');
        $scheduleId = trim($_POST['schedule_id'] ?? '');
        $adults     = filter_var($_POST['adults'] ?? null, FILTER_VALIDATE_INT);
        $children   = filter_var($_POST['children'] ?? 0, FILTER_VALIDATE_INT);

        if ($tourId === '' || $scheduleId === '' || $adults === false || $children === false) {
            $this->view('tours/payment-error', ['message' => 'Thông tin đặt tour không hợp lệ.']);
            return;
        }

        // Hứng Điểm Đón và Yêu cầu đặc biệt từ Form Checkout
        $pickupPoint = trim($_POST['pickup_point'] ?? '');
        $specialReq  = trim($_POST['special_requests'] ?? '');
        $finalPickupAddress = ($pickupPoint !== 'custom' && !empty($pickupPoint)) ? $pickupPoint : 'Điểm đón chính / Sân bay';
        if ($pickupPoint === 'custom' && !empty($specialReq)) {
            $finalPickupAddress = $specialReq;
        }

        try {
            $orderIdSuffix = strtoupper(bin2hex(random_bytes(4)));
            $requestId = strtoupper(bin2hex(random_bytes(8)));
            $reservation = $this->reserveGatewayBooking(
                $user,
                $tourId,
                $scheduleId,
                $adults,
                $children,
                strtoupper(trim($_POST['promo_code'] ?? '')),
                'momo',
                trim($_POST['contact_name'] ?? ''),
                trim($_POST['contact_phone'] ?? ''),
                trim($_POST['contact_email'] ?? ''),
                $finalPickupAddress, // <--- LƯU ĐIỂM ĐÓN
                $specialReq          // <--- LƯU GHI CHÚ ĐẶC BIỆT
            );
        } catch (Throwable $e) {
            error_log('Booking failed: ' . $e->getMessage());
            if (isset($bookingId)) {
                $this->releaseGatewayBooking($bookingId);
            }
            $this->view('tours/payment-error', [
                'message' => $e->getMessage() ?: 'Rất tiếc, đợt khởi hành không còn đủ chỗ. Vui lòng chọn đợt khác.'
            ]);
            return;
        }

        $bookingId   = $reservation['id'];
        $orderInfo   = 'Thanh toan don dat tour ' . $bookingId; // BỎ DẤU # để tránh lỗi ký tự
        $amount      = (string)(int)round($reservation['total']);
        $orderId     = $bookingId . '_' . $orderIdSuffix;
        $requestType = 'captureWallet';
        $extraData   = '';

        $redirectUrl = $appUrl . '/tour/momo-callback?return=1';
        $ipnUrl      = $appUrl . '/tour/momo-callback';

        // Tạo chuỗi Raw Hash theo đúng thứ tự Alphabet tài liệu MoMo v2
        $rawHash = "accessKey=" . $accessKey .
            "&amount=" . $amount .
            "&extraData=" . $extraData .
            "&ipnUrl=" . $ipnUrl .
            "&orderId=" . $orderId .
            "&orderInfo=" . $orderInfo .
            "&partnerCode=" . $partnerCode .
            "&redirectUrl=" . $redirectUrl .
            "&requestId=" . $requestId .
            "&requestType=" . $requestType;

        $signature = hash_hmac("sha256", $rawHash, $secretKey);

        $data = [
            'partnerCode' => $partnerCode,
            'partnerName' => 'Vietnam Travel',
            'storeId'     => 'MomoTravelStore',
            'requestId'   => $requestId,
            'amount'      => $amount,
            'orderId'     => $orderId,
            'orderInfo'   => $orderInfo,
            'redirectUrl' => $redirectUrl,
            'ipnUrl'      => $ipnUrl,
            'lang'        => 'vi',
            'extraData'   => $extraData,
            'requestType' => $requestType,
            'signature'   => $signature
        ];

        $db = Database::getInstance()->getConnection();
        try {
            $updateReference = $db->prepare("
                UPDATE HOA_DON
                SET MaGiaoDich = ?
                WHERE MaDatTour = ? AND TrangThaiThanhToan = 'CHUA_THANH_TOAN'
            ");
            $updateReference->execute([$orderId, $bookingId]);
            if ($updateReference->rowCount() !== 1) {
                throw new RuntimeException('Không thể gắn mã giao dịch MoMo vào hóa đơn.');
            }
        } catch (Throwable $e) {
            $this->releaseGatewayBooking($bookingId);
            error_log('MoMo reference save failed: ' . $e->getMessage());
            $this->view('tours/payment-error', ['message' => 'Không thể khởi tạo giao dịch MoMo. Vui lòng thử lại.']);
            return;
        }

        // GỌI ĐÚNG ENDPOINT TEST SANDBOX CỦA MOMO
        $ch = curl_init('https://test-payment.momo.vn/v2/gateway/api/create');
        if ($ch === false) {
            $this->releaseGatewayBooking($bookingId);
            error_log('MoMo payment initialization could not create a cURL handle.');
            $this->view('tours/payment-error', ['message' => 'Không thể khởi tạo kết nối MoMo. Vui lòng thử lại.']);
            return;
        }
        curl_setopt_array($ch, [
            CURLOPT_CUSTOMREQUEST  => 'POST',
            CURLOPT_POSTFIELDS     => json_encode($data),
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
            CURLOPT_TIMEOUT        => 30,
            CURLOPT_CONNECTTIMEOUT => 15
        ]);
        $result       = curl_exec($ch);
        $curlError    = curl_error($ch);
        $httpCode     = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        $gatewayResponse = $result ? json_decode($result, true) : null;

        if ($result === false) {
            error_log('MoMo payment result is unknown: ' . $curlError);
            $this->view('tours/payment-error', [
                'message' => 'Chưa thể xác định kết quả tạo thanh toán. Đơn vẫn được giữ chỗ để đối soát; vui lòng kiểm tra lại trước khi thanh toán lần nữa.'
            ]);
            return;
        }

        // Nếu gọi MoMo thành công và có link thanh toán payUrl
        if (
            $httpCode >= 200 && $httpCode < 300 &&
            (string)($gatewayResponse['resultCode'] ?? '') === '0' &&
            !empty($gatewayResponse['payUrl'])
        ) {
            header('Location: ' . $gatewayResponse['payUrl']);
            exit;
        }

        if (
            is_array($gatewayResponse) && isset($gatewayResponse['resultCode']) &&
            (string)$gatewayResponse['resultCode'] !== '0'
        ) {
            error_log('MoMo rejected payment creation with resultCode ' . (string)$gatewayResponse['resultCode']);
            $this->releaseGatewayBooking($bookingId);
            $this->view('tours/payment-error', ['message' => 'MoMo từ chối tạo giao dịch. Vui lòng thử lại hoặc chọn cổng thanh toán khác.']);
            return;
        }

        error_log('MoMo payment creation response was inconclusive (HTTP ' . $httpCode . ').');
        $this->view('tours/payment-error', [
            'message' => 'Chưa thể xác định kết quả tạo thanh toán. Đơn vẫn được giữ chỗ để đối soát; vui lòng kiểm tra lại trước khi thanh toán lần nữa.'
        ]);
    }
    // 11. NHẬN KẾT QUẢ PHẢN HỒI TỪ MOMO
    public function momoCallback()
    {
        $payload = $_SERVER['REQUEST_METHOD'] === 'POST'
            ? (json_decode(file_get_contents('php://input'), true) ?: $_POST)
            : $_GET;

        $secretKey = $_ENV['MOMO_SECRET_KEY'] ?? '';
        $accessKey = $_ENV['MOMO_ACCESS_KEY'] ?? '';
        $signedFields = [
            'accessKey',
            'amount',
            'extraData',
            'message',
            'orderId',
            'orderInfo',
            'orderType',
            'partnerCode',
            'payType',
            'requestId',
            'responseTime',
            'resultCode',
            'transId'
        ];
        $parts = [];
        foreach ($signedFields as $field) {
            $parts[] = $field . '=' . (string)($payload[$field] ?? '');
        }
        $expectedSignature = $secretKey !== ''
            ? hash_hmac('sha256', implode('&', $parts), $secretKey)
            : '';
        $signature = (string)($payload['signature'] ?? '');
        $orderId = (string)($payload['orderId'] ?? '');
        $bookingId = explode('_', $orderId, 2)[0] ?? '';
        $validSignature = $expectedSignature !== '' && $signature !== '' && hash_equals($expectedSignature, $signature);
        $validAccessKey = $accessKey !== '' && hash_equals($accessKey, (string)($payload['accessKey'] ?? ''));
        $validOrder = preg_match('/^DT[A-Z0-9]{3}_[A-F0-9]{8}$/', $orderId) === 1;
        $paid = false;

        if ($validSignature && $validAccessKey && $validOrder) {
            $db = Database::getInstance()->getConnection();
            $invoice = $db->prepare("
                SELECT MaGiaoDich, SoTien, TrangThaiThanhToan
                FROM HOA_DON WHERE MaDatTour = ?
            ");
            $invoice->execute([$bookingId]);
            $invoiceData = $invoice->fetch(PDO::FETCH_ASSOC);
            $transactionId = (string)($payload['transId'] ?? '');
            $referenceMatches = $invoiceData && (
                $invoiceData['magiaodich'] === $orderId ||
                ($invoiceData['trangthaithanhtoan'] === 'DA_THANH_TOAN' &&
                    $invoiceData['magiaodich'] === $transactionId)
            );
            $amountMatches = $invoiceData && ctype_digit((string)($payload['amount'] ?? '')) &&
                (int)round((float)$invoiceData['sotien']) === (int)$payload['amount'];
            if ($referenceMatches && $amountMatches) {
                if ((string)($payload['resultCode'] ?? '') === '0' && $transactionId !== '') {
                    $paid = $this->markGatewayBookingPaid(
                        $bookingId,
                        'momo',
                        (float)$payload['amount'],
                        $transactionId
                    );
                } elseif ((string)($payload['resultCode'] ?? '') !== '0') {
                    $this->releaseGatewayBooking($bookingId);
                }
            }
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->json(['resultCode' => $paid ? 0 : 1, 'message' => $paid ? 'Success' : 'Invalid payment notification']);
        }
        if ($paid) {
            $_SESSION['booking_success_id'] = $bookingId;
            $this->redirect('/tour/success/' . rawurlencode($bookingId));
        }
        $this->redirect('/my-bookings?payment=failed');
    }

    // 12. TÍCH HỢP CỔNG THANH TOÁN VNPAY SANDBOX THẬT
    public function processVnpayPayment()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$this->validateCsrfForForm()) {
            http_response_code($_SERVER['REQUEST_METHOD'] === 'POST' ? 403 : 405);
            return;
        }

        $user = $this->getCurrentUser();
        if (!$user) {
            $this->redirect('/login');
            exit;
        }

        $adults        = filter_var($_POST['adults'] ?? null, FILTER_VALIDATE_INT);
        $children      = filter_var($_POST['children'] ?? 0, FILTER_VALIDATE_INT);
        $tourId        = trim($_POST['tour_id'] ?? '');
        $scheduleId    = trim($_POST['schedule_id'] ?? '');
        $promoCode     = strtoupper(trim($_POST['promo_code'] ?? ''));
        $contactName   = trim($_POST['contact_name'] ?? '');
        $contactPhone  = trim($_POST['contact_phone'] ?? '');
        $contactEmail  = trim($_POST['contact_email'] ?? '');
        $pickupPoint   = trim($_POST['pickup_point'] ?? '');
        $specialReq    = trim($_POST['special_requests'] ?? '');

        $finalPickupAddress = ($pickupPoint !== 'custom' && !empty($pickupPoint)) ? $pickupPoint : 'Điểm đón chính / Sân bay';
        if ($pickupPoint === 'custom' && !empty($specialReq)) {
            $finalPickupAddress = $specialReq;
        }
        if (
            $tourId === '' || $scheduleId === '' || $adults === false || $adults < 1 ||
            $children === false || $children < 0 || $contactName === '' ||
            $contactPhone === '' || !filter_var($contactEmail, FILTER_VALIDATE_EMAIL)
        ) {
            $this->redirect('/tours?error=invalid_booking_info');
            exit;
        }

        $vnpTmnCode = trim($_ENV['VNPAY_TMN_CODE'] ?? '');
        $vnpHashSecret = trim($_ENV['VNPAY_HASH_SECRET'] ?? '');
        $appUrl = rtrim(trim($_ENV['APP_URL'] ?? ''), '/');
        $paymentUrl = trim($_ENV['VNPAY_URL'] ?? 'https://sandbox.vnpayment.vn/paymentv2/vpcpay.html');
        $appUrlParts = $appUrl !== '' ? parse_url($appUrl) : false;
        $paymentUrlParts = parse_url($paymentUrl);
        if (
            $vnpTmnCode === '' || $vnpHashSecret === '' || !$appUrlParts ||
            empty($appUrlParts['host']) ||
            (!in_array(strtolower($appUrlParts['scheme'] ?? ''), ['http', 'https'], true)) ||            !$paymentUrlParts || empty($paymentUrlParts['host']) ||
            strtolower($paymentUrlParts['scheme'] ?? '') !== 'https'
        ) {
            $this->view('tours/payment-error', [
                'message' => 'Cổng VNPAY chưa được cấu hình đầy đủ. Vui lòng liên hệ quản trị viên.'
            ]);
            return;
        }

        try {
            $reservation = $this->reserveGatewayBooking(
                $user,
                $tourId,
                $scheduleId,
                $adults,
                $children,
                $promoCode,
                'vnpay',
                $contactName,
                $contactPhone,
                $contactEmail,
                $finalPickupAddress, // <--- THÊM DÒNG NÀY
                $specialReq
            );
            $bookingId = $reservation['id'];
            $totalAmount = (float)$reservation['total'];
            $txnRef = $bookingId . '_' . strtoupper(bin2hex(random_bytes(6)));

            $db = Database::getInstance()->getConnection();
            $updateReference = $db->prepare("
                UPDATE HOA_DON
                SET MaGiaoDich = ?
                WHERE MaDatTour = ? AND TrangThaiThanhToan = 'CHUA_THANH_TOAN'
            ");
            $updateReference->execute([$txnRef, $bookingId]);
            if ($updateReference->rowCount() !== 1) {
                $this->releaseGatewayBooking($bookingId);
                throw new RuntimeException('Không thể gắn mã giao dịch VNPAY vào hóa đơn.');
            }
        } catch (Throwable $e) {
            error_log('VNPay booking initialization failed: ' . $e->getMessage());
            if (isset($bookingId)) {
                $this->releaseGatewayBooking($bookingId);
            }
            $this->view('tours/payment-error', [
                'message' => 'Không thể giữ chỗ hoặc khởi tạo thanh toán VNPAY. Vui lòng thử lại.'
            ]);
            return;
        }

        $inputData = [
            'vnp_Version' => '2.1.0',
            'vnp_TmnCode' => $vnpTmnCode,
            'vnp_Amount' => (int)round($totalAmount * 100),
            'vnp_Command' => 'pay',
            'vnp_CreateDate' => date('YmdHis'),
            'vnp_CurrCode' => 'VND',
            'vnp_IpAddr' => $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1',
            'vnp_Locale' => 'vn',
            'vnp_OrderInfo' => 'Thanh toan don dat tour ' . $bookingId,
            'vnp_OrderType' => 'billpayment',
            'vnp_ReturnUrl' => $appUrl . '/tour/vnpay-return',
            'vnp_TxnRef' => $txnRef
        ];
        ksort($inputData);
        $queryParts = [];
        foreach ($inputData as $key => $value) {
            $queryParts[] = urlencode($key) . '=' . urlencode((string)$value);
        }
        $hashData = implode('&', $queryParts);
        $secureHash = hash_hmac('sha512', $hashData, $vnpHashSecret);
        header('Location: ' . $paymentUrl . '?' . $hashData . '&vnp_SecureHash=' . $secureHash);
        exit;
    }
    // 13. NHẬN PHẢN HỒI KHI THANH TOÁN VNPAY XONG (ĐÃ FIX KHỚP CSDL MỚI)
    public function vnpayReturn()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
            http_response_code(405);
            return;
        }

        $hashSecret = trim($_ENV['VNPAY_HASH_SECRET'] ?? '');
        $merchantCode = trim($_ENV['VNPAY_TMN_CODE'] ?? '');
        $secureHash = (string)($_GET['vnp_SecureHash'] ?? '');
        $signedData = $_GET;
        unset($signedData['vnp_SecureHash'], $signedData['vnp_SecureHashType']);
        ksort($signedData);

        $queryParts = [];
        foreach ($signedData as $key => $value) {
            if (!is_scalar($value)) {
                $this->redirect('/my-bookings?payment=failed');
            }
            $queryParts[] = urlencode((string)$key) . '=' . urlencode((string)$value);
        }
        $expectedHash = $hashSecret !== ''
            ? hash_hmac('sha512', implode('&', $queryParts), $hashSecret)
            : '';

        $txnRef = (string)($_GET['vnp_TxnRef'] ?? '');
        $transactionNo = (string)($_GET['vnp_TransactionNo'] ?? '');
        $rawAmount = (string)($_GET['vnp_Amount'] ?? '');
        if (
            $merchantCode === '' || $expectedHash === '' ||
            !preg_match('/^[a-f0-9]{128}$/i', $secureHash) ||
            !hash_equals(strtolower($expectedHash), strtolower($secureHash)) ||
            strtoupper((string)($_GET['vnp_TmnCode'] ?? '')) !== strtoupper($merchantCode) ||
            ($_GET['vnp_ResponseCode'] ?? '') !== '00' ||
            ($_GET['vnp_TransactionStatus'] ?? '') !== '00' ||
            $transactionNo === '' || !ctype_digit($rawAmount) ||
            !preg_match('/^(DT[A-Z0-9]{3})_[A-F0-9]{12}$/', $txnRef, $txnMatches)
        ) {
            $this->redirect('/my-bookings?payment=failed');
        }

        $bookingId = $txnMatches[1];
        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("
            SELECT dt.MaDatTour AS booking_id, dt.TongTien AS booking_total,
                   dt.TrangThaiDon AS booking_status,
                   dt.TrangThaiThanhToan AS booking_payment_status,
                   dt.PhuongThucThanhToan AS payment_method,
                   hd.SoTien AS invoice_total,
                   hd.MaGiaoDich AS gateway_reference,
                   hd.TrangThaiThanhToan AS invoice_status
            FROM DAT_TOUR dt
            JOIN HOA_DON hd ON hd.MaDatTour = dt.MaDatTour
            WHERE dt.MaDatTour = ?
        ");
        $stmt->execute([$bookingId]);
        $booking = $stmt->fetch(PDO::FETCH_ASSOC);

        $referenceMatches = $booking && (
            $booking['gateway_reference'] === $txnRef ||
            (
                $booking['booking_payment_status'] === 'DA_THANH_TOAN' &&
                $booking['invoice_status'] === 'DA_THANH_TOAN' &&
                $booking['gateway_reference'] === $transactionNo
            )
        );
        $expectedAmount = $booking ? (int)round((float)$booking['invoice_total'] * 100) : 0;
        if (
            !$booking || !$referenceMatches ||
            strtolower((string)$booking['payment_method']) !== 'vnpay' ||
            in_array($booking['booking_status'], ['DA_HUY', 'CONG_TY_HUY'], true) ||
            (int)$rawAmount !== $expectedAmount
        ) {
            $this->redirect('/my-bookings?payment=failed');
        }

        $paid = $this->markGatewayBookingPaid(
            $bookingId,
            'vnpay',
            $expectedAmount / 100,
            $transactionNo
        );
        if (!$paid) {
            $this->redirect('/my-bookings?payment=failed');
        }

        $_SESSION['booking_success_id'] = $bookingId;
        $this->redirect('/tour/success/' . rawurlencode($bookingId));
    }

    public function searchByImage()
    {
        $searchLocation = null;
        $searchError = null;
        $tours = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['tour_image'])) {
            $file = $_FILES['tour_image'];

            if ($file['error'] === UPLOAD_ERR_OK) {
                $aiUrl = 'http://127.0.0.1:5000/api/search-by-image';
                $cfile = new CURLFile($file['tmp_name'], $file['type'], $file['name']);

                $ch = curl_init();
                curl_setopt($ch, CURLOPT_URL, $aiUrl);
                curl_setopt($ch, CURLOPT_POST, true);
                curl_setopt($ch, CURLOPT_POSTFIELDS, ['file' => $cfile]);
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($ch, CURLOPT_TIMEOUT, 30);

                $response = curl_exec($ch);
                $curlError = curl_error($ch);
                curl_close($ch);

                if ($curlError) {
                    $searchError = "Không thể kết nối đến máy chủ AI (Port 5000). Vui lòng đảm bảo AI Service đã được bật.";
                } else {
                    $result = json_decode((string)$response, true);

                    if (isset($result['status']) && $result['status'] === 'success' && !empty($result['data']['found'])) {
                        $rawName = $result['data']['tour_name'];

                        $locationDictionary = [
                            'Vinh_Ha_Long'        => 'Hạ Long',
                            'Cau_Vang_Ba_Na'      => 'Bà Nà',
                            'Phong_Nha_Ke_Bang'   => 'Phong Nha',
                            'Trang_An_Ninh_Binh'  => 'Ninh Bình',
                            'Phu_Quoc'            => 'Phú Quốc',
                            'Da_Lat'              => 'Đà Lạt'
                        ];

                        $searchLocation = $locationDictionary[$rawName] ?? str_replace('_', ' ', $rawName);

                        $db = $this->tourModel->getDb();
                        $sql = "
                            SELECT t.*,
                                   t.MaTour AS id,
                                   t.TenTour AS title,
                                   t.DiemDen AS destination,
                                   t.Anhbia AS cover_image,
                                   dd.VungMien AS region,
                                   COALESCE((
                                       SELECT MIN(gv.GiaTien)
                                       FROM GIA_VE_TOUR gv
                                       JOIN LICH_TRINH_TOUR lt ON lt.MaLichTrinh = gv.MaLichTrinh
                                       WHERE lt.MaTour = t.MaTour AND gv.LoaiKhach = 'NGUOI_LON'
                                   ), 0) AS base_price
                            FROM TOUR t
                            JOIN DIA_DIEM dd ON t.MaDiaDiem = dd.MaDiaDiem
                            WHERE t.TrangThai = 'DANG_BAN'
                              AND (t.TenTour ILIKE :kw OR t.DiemDen ILIKE :kw OR dd.TenDiaDiem ILIKE :kw)
                            ORDER BY t.NgayTao DESC
                        ";

                        $stmt = $db->prepare($sql);
                        $stmt->execute([':kw' => '%' . $searchLocation . '%']);
                        $tours = $stmt->fetchAll(PDO::FETCH_ASSOC);
                    } else {
                        $searchError = $result['data']['message'] ?? "AI không nhận diện được danh lam thắng cảnh nào trong bức ảnh này!";
                    }
                }
            } else {
                $searchError = "Lỗi khi tải ảnh lên. Mã lỗi: " . $file['error'];
            }
        } else {
            $searchError = "Vui lòng chọn một bức ảnh danh lam thắng cảnh để tìm kiếm.";
        }

        require_once __DIR__ . '/../views/tours/ai-search-results.php';
    }
    private function generateUniqueInvoiceNumber(PDO $db): string
    {
        $prefix = 'INV-' . date('Ymd') . '-';
        $exists = $db->prepare('SELECT 1 FROM HOA_DON WHERE SoHoaDon = ?');
        $alphabet = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        for ($attempt = 0; $attempt < 1000; $attempt++) {
            $candidate = $prefix;
            for ($i = 0; $i < 5; $i++) {
                $candidate .= $alphabet[random_int(0, strlen($alphabet) - 1)];
            }
            $exists->execute([$candidate]);
            if (!$exists->fetchColumn()) {
                return $candidate;
            }
        }

        throw new RuntimeException('Không thể tạo số hóa đơn duy nhất.');
    }

    private function calculateBookingPrice(PDO $db, string $tourId, string $scheduleId, int $adults, int $children, string $promoCode, bool $lockSchedule = false): ?array
    {
        $scheduleSql = "
            SELECT lt.MaTour AS tour_id, lt.MaLichTrinh AS schedule_id,
                   lt.NgayDi AS start_date, lt.NgayVe AS end_date,
                   lt.SoChoTrong AS remaining_seats, lt.TrangThai AS schedule_status,
                   (SELECT MIN(gv.GiaTien) FROM GIA_VE_TOUR gv
                    WHERE gv.MaLichTrinh = lt.MaLichTrinh
                      AND gv.LoaiKhach = 'NGUOI_LON') AS adult_price,
                   (SELECT MIN(gv.GiaTien) FROM GIA_VE_TOUR gv
                    WHERE gv.MaLichTrinh = lt.MaLichTrinh
                      AND gv.LoaiKhach = 'TRE_EM') AS child_price
            FROM LICH_TRINH_TOUR lt
            JOIN TOUR t ON t.MaTour = lt.MaTour
            WHERE lt.MaLichTrinh = ? AND lt.MaTour = ? AND t.TrangThai = 'DANG_BAN'
              AND lt.NgayDi >= CURRENT_DATE AND lt.SoChoTrong > 0
              AND COALESCE(lt.TrangThai, '') NOT IN ('DA_HUY', 'HET_CHO')
        ";
        if ($lockSchedule) {
            $scheduleSql .= ' FOR UPDATE OF lt';
        }
        $scheduleStmt = $db->prepare($scheduleSql);
        $scheduleStmt->execute([$scheduleId, $tourId]);
        $schedule = $scheduleStmt->fetch(PDO::FETCH_ASSOC);
        if (
            !$schedule ||
            $schedule['adult_price'] === null ||
            ($children > 0 && $schedule['child_price'] === null)
        ) {
            return null;
        }

        $baseTotal = ($adults * (float)$schedule['adult_price']) +
            ($children * (float)($schedule['child_price'] ?? 0));
        $discount = 0.0;
        $promotion = null;
        if ($promoCode !== '') {
            $promoSql = "
                SELECT MaKhuyenMai AS id, DonToiThieu AS minimum_order,
                       PhanTramGiam AS discount_percent, SoTienGiam AS discount_amount,
                       GiamToiDa AS maximum_discount
                FROM KHUYEN_MAI
                WHERE UPPER(MaGiamGia) = UPPER(?) AND DangHoatDong = TRUE
                  AND NgayBatDau <= CURRENT_DATE AND NgayKetThuc >= CURRENT_DATE
                  AND SoLuotDung > 0
            ";
            if ($lockSchedule) {
                $promoSql .= ' FOR UPDATE';
            }
            $promoStmt = $db->prepare($promoSql);
            $promoStmt->execute([$promoCode]);
            $promotion = $promoStmt->fetch(PDO::FETCH_ASSOC);
            if (!$promotion || $baseTotal < (float)$promotion['minimum_order']) {
                return [
                    'schedule' => $schedule,
                    'base_total' => $baseTotal,
                    'discount' => 0,
                    'total' => $baseTotal,
                    'promotion' => null
                ];
            }

            $discount = (float)$promotion['discount_amount'] +
                ($baseTotal * (float)$promotion['discount_percent'] / 100);
            if ((float)$promotion['maximum_discount'] > 0) {
                $discount = min($discount, (float)$promotion['maximum_discount']);
            }
            $discount = min($baseTotal, max(0, $discount));
        }

        return [
            'schedule' => $schedule,
            'base_total' => $baseTotal,
            'discount' => $discount,
            'total' => max(0, $baseTotal - $discount),
            'promotion' => $promotion
        ];
    }

    private function reserveGatewayBooking(
        array $user,
        string $tourId,
        string $scheduleId,
        int $adults,
        int $children,
        string $promoCode,
        string $paymentMethod,
        string $contactName,
        string $contactPhone,
        string $contactEmail,
        string $pickupAddress = '',   // <--- 1. Thêm tham số điểm đón
        string $specialRequests = ''  // <--- 2. Thêm tham số ghi chú
    ): array {
        $quantity = $adults + $children;
        if (
            $adults < 1 || $children < 0 || $quantity > 20 || $contactName === '' ||
            $contactPhone === '' || !filter_var($contactEmail, FILTER_VALIDATE_EMAIL)
        ) {
            throw new InvalidArgumentException('Thông tin đặt tour không hợp lệ.');
        }

        $db = Database::getInstance()->getConnection();
        $db->beginTransaction();
        try {
            $pricing = $this->calculateBookingPrice($db, $tourId, $scheduleId, $adults, $children, $promoCode, true);
            if (!$pricing || (int)$pricing['schedule']['remaining_seats'] < $quantity) {
                throw new RuntimeException('Đợt khởi hành không còn đủ chỗ.');
            }
            if ($promoCode !== '' && !$pricing['promotion']) {
                throw new RuntimeException('Mã giảm giá không hợp lệ hoặc đã hết lượt.');
            }

            $bookingId = IdGenerator::generate($db, 'booking');

            // LƯU ĐƠN ĐẶT TOUR: Thêm cột yeucaudacbiet để lưu ghi chú của khách
            $bookingStmt = $db->prepare("
                INSERT INTO DAT_TOUR (
                    MaDatTour, MaKhachHang, MaLichTrinh, MaKhuyenMai, TongTien, PhuongThucThanhToan,
                    TenNguoiLienHe, SDTLienHe, EmailLienHe, YeuCauDacBiet, TrangThaiDon, TrangThaiThanhToan
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'CHO_XAC_NHAN', 'CHUA_THANH_TOAN')
            ");
            $bookingStmt->execute([
                $bookingId,
                $user['id'],
                $scheduleId,
                $pricing['promotion']['id'] ?? null,
                $pricing['total'],
                $paymentMethod,
                $contactName,
                $contactPhone,
                $contactEmail,
                $specialRequests // <--- Lưu ghi chú yêu cầu đặc biệt vào bảng dat_tour
            ]);

            // LƯU CHI TIẾT ĐẶT TOUR: Lưu số lượng khách, giá tiền và Điểm Đón (DiemDon)
            $detailId = IdGenerator::generate($db, 'booking_detail');
            $detailStmt = $db->prepare("
                INSERT INTO CHI_TIET_DAT_TOUR
                    (MaChiTiet, MaDatTour, MaTour, MaLichTrinh, SoLuongNguoiLon, SoLuongTreEm, ThanhTien, DiemDon)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)
            ");
            $detailStmt->execute([
                $detailId,
                $bookingId,
                $tourId,
                $scheduleId,
                $adults,
                $children,
                $pricing['total'],
                $pickupAddress // <--- Lưu điểm đón khách vào bảng chi_tiet_dat_tour
            ]);

            // Trừ số chỗ còn nhận của lịch trình
            $seatStmt = $db->prepare("
                UPDATE LICH_TRINH_TOUR
                SET SoChoTrong = SoChoTrong - ?,
                    TrangThai = CASE WHEN SoChoTrong - ? = 0 THEN 'HET_CHO' ELSE TrangThai END
                WHERE MaLichTrinh = ? AND SoChoTrong >= ?
            ");
            $seatStmt->execute([$quantity, $quantity, $scheduleId, $quantity]);
            if ($seatStmt->rowCount() !== 1) {
                throw new RuntimeException('Không thể giữ chỗ cho đợt khởi hành.');
            }

            // Trừ số lượt sử dụng mã khuyến mãi nếu có
            if ($pricing['promotion']) {
                $promoStmt = $db->prepare("
                    UPDATE KHUYEN_MAI
                    SET SoLuotDung = SoLuotDung - 1
                    WHERE MaKhuyenMai = ? AND SoLuotDung > 0 AND DangHoatDong = TRUE
                      AND NgayBatDau <= CURRENT_DATE AND NgayKetThuc >= CURRENT_DATE
                ");
                $promoStmt->execute([$pricing['promotion']['id']]);
                if ($promoStmt->rowCount() !== 1) {
                    throw new RuntimeException('Mã giảm giá vừa hết lượt sử dụng.');
                }
            }

            // Tạo hóa đơn
            $invoiceStmt = $db->prepare("
                INSERT INTO HOA_DON (
                    MaHoaDon, MaDatTour, SoHoaDon, SoTien, PhuongThucThanhToan,
                    TrangThaiThanhToan, NgayXuat
                ) VALUES (?, ?, ?, ?, ?, 'CHUA_THANH_TOAN', CURRENT_TIMESTAMP)
            ");
            $invoiceStmt->execute([
                IdGenerator::generate($db, 'invoice'),
                $bookingId,
                $this->generateUniqueInvoiceNumber($db),
                $pricing['total'],
                $paymentMethod
            ]);

            $db->commit();
            return ['id' => $bookingId, 'total' => $pricing['total']];
        } catch (Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            throw $e;
        }
    }
    private function releaseGatewayBooking(string $bookingId): void
    {
        $db = Database::getInstance()->getConnection();
        $db->beginTransaction();
        try {
            $stmt = $db->prepare("
                SELECT ct.MaLichTrinh AS schedule_id,
                       (ct.SoLuongNguoiLon + ct.SoLuongTreEm) AS passenger_count,
                       dt.MaKhuyenMai AS promotion_id
                FROM DAT_TOUR dt
                JOIN CHI_TIET_DAT_TOUR ct ON ct.MaDatTour = dt.MaDatTour
                WHERE dt.MaDatTour = ? AND dt.TrangThaiThanhToan = 'CHUA_THANH_TOAN'
                  AND dt.TrangThaiDon NOT IN ('DA_HUY', 'CONG_TY_HUY')
                FOR UPDATE
            ");
            $stmt->execute([$bookingId]);
            $booking = $stmt->fetch(PDO::FETCH_ASSOC);
            if (!$booking) {
                $db->rollBack();
                return;
            }

            $db->prepare("UPDATE DAT_TOUR SET TrangThaiDon = 'DA_HUY' WHERE MaDatTour = ?")
                ->execute([$bookingId]);
            $db->prepare("
                UPDATE LICH_TRINH_TOUR
                SET SoChoTrong = SoChoTrong + ?, TrangThai = 'CON_CHO'
                WHERE MaLichTrinh = ?
            ")->execute([
                (int)$booking['passenger_count'],
                $booking['schedule_id']
            ]);
            if (!empty($booking['promotion_id'])) {
                $db->prepare("UPDATE KHUYEN_MAI SET SoLuotDung = SoLuotDung + 1 WHERE MaKhuyenMai = ?")
                    ->execute([$booking['promotion_id']]);
            }
            $db->commit();
        } catch (Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            throw $e;
        }
    }

    private function markGatewayBookingPaid(string $bookingId, string $paymentMethod, float $amount, string $transactionId): bool
    {
        $db = Database::getInstance()->getConnection();
        $db->beginTransaction();
        try {
            $stmt = $db->prepare("
                SELECT dt.TongTien AS amount, dt.TrangThaiThanhToan AS payment_status,
                       dt.TrangThaiDon AS booking_status,
                       dt.PhuongThucThanhToan AS payment_method,
                       hd.TrangThaiThanhToan AS invoice_status
                FROM DAT_TOUR dt
                JOIN HOA_DON hd ON hd.MaDatTour = dt.MaDatTour
                WHERE dt.MaDatTour = ?
                FOR UPDATE OF dt, hd
            ");
            $stmt->execute([$bookingId]);
            $booking = $stmt->fetch(PDO::FETCH_ASSOC);
            if (
                !$booking || $booking['payment_method'] !== $paymentMethod ||
                abs((float)$booking['amount'] - $amount) > 1
            ) {
                $db->rollBack();
                return false;
            }
            if (in_array($booking['booking_status'], ['DA_HUY', 'CONG_TY_HUY'], true)) {
                $db->rollBack();
                return false;
            }

            if ($booking['payment_status'] === 'DA_THANH_TOAN') {
                $db->commit();
                return true;
            }
            if ($booking['payment_status'] !== 'CHUA_THANH_TOAN' || $booking['invoice_status'] !== 'CHUA_THANH_TOAN') {
                $db->rollBack();
                return false;
            }

            $db->prepare("
                UPDATE DAT_TOUR
                SET TrangThaiThanhToan = 'DA_THANH_TOAN'
                WHERE MaDatTour = ?
            ")->execute([$bookingId]);
            $db->prepare("
                UPDATE HOA_DON
                SET TrangThaiThanhToan = 'DA_THANH_TOAN', MaGiaoDich = ?
                WHERE MaDatTour = ?
            ")->execute([$transactionId, $bookingId]);
            $db->commit();
            return true;
        } catch (Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            throw $e;
        }
    }
    // API KIỂM TRA SỐ CHỖ CÒN TRỐNG THEO THỜI GIAN THỰC (CHỐNG OVERBOOKING GIỮA 2 TAB)
    public function checkRemainingSeats()
    {
        header('Content-Type: application/json; charset=utf-8');
        $scheduleId = trim($_GET['schedule_id'] ?? '');
        if ($scheduleId === '') {
            echo json_encode(['success' => false, 'seats' => 0]);
            exit;
        }

        try {
            $db = Database::getInstance()->getConnection();
            $stmt = $db->prepare("
                SELECT SoChoTrong, TrangThai 
                FROM LICH_TRINH_TOUR 
                WHERE MaLichTrinh = ?
            ");
            $stmt->execute([$scheduleId]);
            $row = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$row || in_array(strtoupper($row['trangthai'] ?? ''), ['DA_HUY', 'HET_CHO'], true)) {
                echo json_encode(['success' => true, 'seats' => 0]);
            } else {
                echo json_encode(['success' => true, 'seats' => max(0, (int)$row['sochotrong'])]);
            }
        } catch (Throwable $e) {
            echo json_encode(['success' => false, 'seats' => 0]);
        }
        exit;
    }
}
