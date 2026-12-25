<?php
require_once __DIR__ . '/Controller.php';

class AdminBookingController extends Controller
{
    public function __construct()
    {
        if (!$this->isAdmin()) {
            if (($_SESSION['role'] ?? '') === 'admin') {
                $this->clearCurrentUserSession();
                $this->redirect('/login');
            }
            $this->redirect('/admin/verify-pin');
        }
        if (!isset($_SESSION['pin_verified']) || $_SESSION['pin_verified'] !== true) {
            $this->redirect('/admin/verify-pin');
        }
    }

    // 1. DANH SÁCH TẤT CẢ ĐƠN ĐẶT TOUR (ƯU TIÊN ĐƠN VỪA THAO TÁC LÊN ĐẦU TIÊN)
    public function index()
    {
        $db = Database::getInstance()->getConnection();
        $highlightId = trim($_GET['highlight'] ?? '');
        $activeTab   = trim($_GET['tab'] ?? 'all');

        $sql = "
            SELECT dt.*, 
                   kh.Ten AS customer_name, 
                   t.TenTour AS tour_title,
                   lt.NgayDi, lt.NgayVe,
                   hd.SoTien, hd.TrangThaiThanhToan AS TTHoaDon,
                   COALESCE((SELECT SUM(ct.SoLuongNguoiLon + ct.SoLuongTreEm) FROM CHI_TIET_DAT_TOUR ct WHERE ct.MaDatTour = dt.MaDatTour), 1) AS quantity,
                   COALESCE((SELECT SUM(ct.SoLuongNguoiLon) FROM CHI_TIET_DAT_TOUR ct WHERE ct.MaDatTour = dt.MaDatTour), 1) AS adults,
                   COALESCE((SELECT SUM(ct.SoLuongTreEm) FROM CHI_TIET_DAT_TOUR ct WHERE ct.MaDatTour = dt.MaDatTour), 0) AS children,
                   CASE 
                       WHEN dt.TrangThaiDon IN ('YEU_CAU_HUY', 'CHO_XAC_NHAN') THEN 'pending'
                       WHEN dt.TrangThaiDon = 'TU_CHOI_HUY' THEN 'rejected'
                       ELSE NULL 
                   END AS cancellation_request_status
            FROM DAT_TOUR dt 
            JOIN KHACH_HANG kh ON dt.MaKhachHang = kh.MaKhachHang 
            LEFT JOIN CHI_TIET_DAT_TOUR ctdt ON dt.MaDatTour = ctdt.MaDatTour
            LEFT JOIN LICH_TRINH_TOUR lt ON ctdt.MaLichTrinh = lt.MaLichTrinh
            LEFT JOIN TOUR t ON lt.MaTour = t.MaTour
            LEFT JOIN HOA_DON hd ON dt.MaDatTour = hd.MaDatTour
        ";

        // Nếu có đơn vừa thao tác -> Đẩy lên đầu bảng (ORDER BY)
        if (!empty($highlightId)) {
            $sql .= " ORDER BY (CASE WHEN dt.MaDatTour = ? THEN 0 ELSE 1 END), dt.NgayDat DESC";
            $stmt = $db->prepare($sql);
            $stmt->execute([$highlightId]);
        } else {
            $sql .= " ORDER BY dt.NgayDat DESC";
            $stmt = $db->query($sql);
        }

        $bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $this->view('admin/layout', [
            'bookings'    => $bookings,
            'activeTab'   => $activeTab,
            'highlightId' => $highlightId,
            'view'        => 'bookings/index'
        ]);
    }

    // 2. XÁC NHẬN ĐƠN -> TỰ ĐỘNG CHUYỂN SANG TAB 'confirmed' & ĐẨY LÊN ĐẦU
    public function confirm($id)
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$this->validateCsrfForForm()) {
            http_response_code(403);
            return;
        }
        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("UPDATE DAT_TOUR SET TrangThaiDon = 'DA_XAC_NHAN' WHERE MaDatTour = ? AND TrangThaiDon = 'CHO_XAC_NHAN'");
        $stmt->execute([$id]);

        // Chuyển thẳng sang tab 'confirmed' và đưa id lên đầu
        $this->redirect('/admin/bookings?tab=confirmed&highlight=' . urlencode($id));
    }

    // 3. TỪ CHỐI / HỦY BỞI NHÂN VIÊN -> HOÀN TIỀN 100% -> CHUYỂN SANG TAB 'cancelled' & ĐẨY LÊN ĐẦU
    public function cancel($id)
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$this->validateCsrfForForm()) {
            http_response_code(403);
            return;
        }
        $db = Database::getInstance()->getConnection();
        $db->beginTransaction();

        try {
            $stmt = $db->prepare("
                SELECT ct.MaLichTrinh AS schedule_id,
                       (ct.SoLuongNguoiLon + ct.SoLuongTreEm) AS passenger_count,
                       dt.MaKhuyenMai AS promotion_id, 
                       dt.TrangThaiDon AS booking_status,
                       dt.TrangThaiThanhToan AS payment_status
                FROM DAT_TOUR dt
                JOIN CHI_TIET_DAT_TOUR ct ON dt.MaDatTour = ct.MaDatTour
                WHERE dt.MaDatTour = ? AND dt.TrangThaiDon NOT IN ('DA_HUY', 'CONG_TY_HUY')
                FOR UPDATE OF dt
            ");
            $stmt->execute([$id]);
            $b = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($b) {
                $isPaid = in_array(strtoupper(trim((string)$b['payment_status'])), ['DA_THANH_TOAN', 'PAID'], true);
                $newPayStatus = $isPaid ? 'CHO_HOAN_TIEN' : $b['payment_status'];

                // Lưu trạng thái CONG_TY_HUY
                $db->prepare("
                    UPDATE DAT_TOUR 
                    SET TrangThaiDon = 'CONG_TY_HUY', 
                        TrangThaiThanhToan = ? 
                    WHERE MaDatTour = ?
                ")->execute([$newPayStatus, $id]);

                // Ghi nhận khoản hoàn cần xử lý; việc đổi trạng thái hoàn tất diễn ra sau khi chuyển tiền.
                if ($isPaid) {
                    $invoiceUpdate = $db->prepare("
                        UPDATE HOA_DON 
                        SET TrangThaiThanhToan = 'CHO_HOAN_TIEN'
                        WHERE MaDatTour = ? AND TrangThaiThanhToan = 'DA_THANH_TOAN'
                    ");
                    $invoiceUpdate->execute([$id]);
                    if ($invoiceUpdate->rowCount() !== 1) {
                        throw new RuntimeException('Không thể ghi nhận yêu cầu hoàn tiền trên hóa đơn.');
                    }
                }

                // Nhả lại chỗ ngồi cho tour
                $db->prepare("
                    UPDATE LICH_TRINH_TOUR
                    SET SoChoTrong = SoChoTrong + ?, TrangThai = 'CON_CHO'
                    WHERE MaLichTrinh = ?
                ")->execute([(int)$b['passenger_count'], $b['schedule_id']]);

                // Hoàn lại voucher nếu có
                if (!empty($b['promotion_id'])) {
                    $db->prepare("UPDATE KHUYEN_MAI SET SoLuotDung = SoLuotDung + 1 WHERE MaKhuyenMai = ?")
                        ->execute([$b['promotion_id']]);
                }

                $db->commit();
                // Chuyển thẳng sang tab 'cancelled' và đưa id lên đầu
                $this->redirect('/admin/bookings?tab=cancelled&highlight=' . urlencode($id));
            } else {
                $db->rollBack();
                $this->redirect('/admin/bookings?error=cannot_cancel');
            }
        } catch (Exception $e) {
            $db->rollBack();
            $this->redirect('/admin/bookings?error=system');
        }
    }
    public function completeCancellationRefund($id)
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$this->validateCsrfForForm()) {
            http_response_code(403);
            return;
        }

        $db = Database::getInstance()->getConnection();
        $db->beginTransaction();
        try {
            $stmt = $db->prepare("
                SELECT dt.MaKhachHang AS user_id,
                       dt.TongTien AS total_amount,
                       dt.TrangThaiDon AS booking_status,
                       dt.TrangThaiThanhToan AS payment_status,
                       hd.MaHoaDon AS invoice_id,
                       hd.TrangThaiThanhToan AS invoice_status,
                       hd.SoTien AS original_amount
                FROM DAT_TOUR dt
                LEFT JOIN HOA_DON hd ON hd.MaDatTour = dt.MaDatTour
                WHERE dt.MaDatTour = ?
                FOR UPDATE OF dt
            ");
            $stmt->execute([$id]);
            $booking = $stmt->fetch(PDO::FETCH_ASSOC);

            if (
                !$booking ||
                !in_array($booking['booking_status'], ['DA_HUY', 'CONG_TY_HUY'], true) ||
                !in_array($booking['payment_status'], ['CHO_HOAN_TIEN', 'DA_THANH_TOAN'], true)
            ) {
                $db->rollBack();
                $this->redirect('/admin/bookings?tab=cancelled&error=cannot_process_refund');
                return;
            }

            $refundPercent = $booking['booking_status'] === 'CONG_TY_HUY' ? 1.0 : 0.8;
            $percentInt    = $refundPercent === 1.0 ? 100 : 80;
            $refundStatus  = $refundPercent === 1.0 ? 'HOAN_TIEN_100%' : 'HOAN_TIEN_80%';
            $baseAmount    = (float)($booking['original_amount'] ?: $booking['total_amount']);
            $refundAmount  = round($baseAmount * $refundPercent);

            if (!empty($booking['invoice_id'])) {
                $stmtInvoice = $db->prepare("
                    UPDATE HOA_DON
                    SET TrangThaiThanhToan = ?
                    WHERE MaDatTour = ? AND TrangThaiThanhToan IN ('CHO_HOAN_TIEN', 'DA_THANH_TOAN')
                ");
                $stmtInvoice->execute([$refundStatus, $id]);
                if ($stmtInvoice->rowCount() !== 1) {
                    throw new RuntimeException('Không thể xác nhận trạng thái hoàn tiền trên hóa đơn.');
                }
            }

            $stmtBooking = $db->prepare("
                UPDATE DAT_TOUR
                SET TrangThaiThanhToan = 'DA_HOAN_TIEN'
                WHERE MaDatTour = ? AND TrangThaiThanhToan IN ('CHO_HOAN_TIEN', 'DA_THANH_TOAN')
            ");
            $stmtBooking->execute([$id]);
            if ($stmtBooking->rowCount() !== 1) {
                throw new RuntimeException('Không thể xác nhận trạng thái hoàn tiền trên đơn đặt tour.');
            }

            $formattedBase   = number_format($baseAmount, 0, ',', '.');
            $formattedRefund = number_format($refundAmount, 0, ',', '.');
            $customerMsg = "Vietnam Travel xác nhận đã hoàn {$percentInt}% của {$formattedBase} VNĐ = {$formattedRefund} VNĐ cho đơn đặt tour #{$id}. Quý khách có thể kiểm tra trực tiếp trên đơn tại mục Tour đã đặt.";
            $msgId = IdGenerator::generate($db, 'message');
            $db->prepare("
                INSERT INTO TIN_NHAN (MaTinNhan, MaKhachHang, LoaiNguoiGui, NoiDung)
                VALUES (?, ?, 'ADMIN', ?)
            ")->execute([$msgId, $booking['user_id'], $customerMsg]);

            $db->commit();
            $this->redirect(
                '/admin/bookings?tab=cancelled&highlight=' . urlencode($id) .
                    '&success=refund_completed&refund_percent=' . $percentInt .
                    '&base_amount=' . (int)round($baseAmount) .
                    '&refund_amount=' . (int)$refundAmount
            );
        } catch (Throwable $exception) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            $this->redirect('/admin/bookings?tab=cancelled&error=system');
        }
    }

    // 5. TỪ CHỐI YÊU CẦU HỦY
    public function rejectCancellationRequest($id)
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$this->validateCsrfForForm()) {
            http_response_code(403);
            return;
        }

        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("UPDATE DAT_TOUR SET TrangThaiDon = 'TU_CHOI_HUY' WHERE MaDatTour = ? AND TrangThaiDon = 'YEU_CAU_HUY'");
        $stmt->execute([$id]);
        $this->redirect('/admin/bookings?success=' . ($stmt->rowCount() ? 'request_rejected' : 'cannot_reject_request'));
    }

    // 6. XÁC NHẬN ĐÃ THU TIỀN MẶT
    public function markPaid($id)
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$this->validateCsrfForForm()) {
            http_response_code(403);
            return;
        }

        $db = Database::getInstance()->getConnection();
        $db->beginTransaction();
        try {
            $stmt1 = $db->prepare("
                UPDATE DAT_TOUR SET TrangThaiThanhToan = 'DA_THANH_TOAN'
                WHERE MaDatTour = ? AND TrangThaiThanhToan = 'CHUA_THANH_TOAN'
            ");
            $stmt1->execute([$id]);

            $stmt2 = $db->prepare("UPDATE HOA_DON SET TrangThaiThanhToan = 'DA_THANH_TOAN' WHERE MaDatTour = ?");
            $stmt2->execute([$id]);

            $db->commit();
            $this->redirect('/admin/bookings?success=' . ($stmt1->rowCount() ? 'paid' : 'cannot_mark_paid'));
        } catch (Exception $e) {
            $db->rollBack();
            $this->redirect('/admin/bookings?error=system');
        }
    }

    // 7. CHI TIẾT HÓA ĐƠN & ĐƠN ĐẶT TOUR
    // 7. CHI TIẾT HÓA ĐƠN & ĐƠN ĐẶT TOUR
    public function detail($id)
    {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("
            SELECT dt.*, 
                   dt.MaDatTour AS id, dt.TongTien AS total_price, dt.TenNguoiLienHe AS contact_name,
                   dt.EmailLienHe AS contact_email, dt.SDTLienHe AS contact_phone,
                   dt.YeuCauDacBiet AS special_requests,
                   dt.TrangThaiDon AS status, dt.PhuongThucThanhToan AS payment_method,
                   dt.TrangThaiThanhToan AS payment_status, dt.NgayDat AS created_at,
                   ct.SoLuongNguoiLon AS adults, ct.SoLuongTreEm AS children,
                   (ct.SoLuongNguoiLon + ct.SoLuongTreEm) AS quantity,
                   ct.DiemDon AS pickup_address,
                   t.MaTour AS tour_id, t.TenTour AS tour_title, t.DiemDen AS destination,
                   t.diem_khoi_hanh, t.Anhbia AS cover_image,
                   lt.NgayDi AS start_date, lt.NgayVe AS end_date,
                   COALESCE((SELECT GiaTien FROM GIA_VE_TOUR WHERE MaLichTrinh = lt.MaLichTrinh AND LoaiKhach = 'NGUOI_LON' LIMIT 1), 0) AS adult_price,
                   COALESCE((SELECT GiaTien FROM GIA_VE_TOUR WHERE MaLichTrinh = lt.MaLichTrinh AND LoaiKhach = 'TRE_EM' LIMIT 1), 0) AS child_price,
                   km.MaGiamGia AS promo_code,
                   hd.SoHoaDon AS invoice_number,
                   hd.MaGiaoDich AS transaction_id
            FROM DAT_TOUR dt
            LEFT JOIN CHI_TIET_DAT_TOUR ct ON ct.MaDatTour = dt.MaDatTour
            LEFT JOIN LICH_TRINH_TOUR lt ON lt.MaLichTrinh = ct.MaLichTrinh
            LEFT JOIN TOUR t ON t.MaTour = ct.MaTour
            LEFT JOIN KHUYEN_MAI km ON km.MaKhuyenMai = dt.MaKhuyenMai
            LEFT JOIN HOA_DON hd ON hd.MaDatTour = dt.MaDatTour
            WHERE dt.MaDatTour = ?
        ");
        $stmt->execute([$id]);
        $booking = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$booking) {
            $this->redirect('/admin/bookings?error=not_found');
        }

        $this->view('admin/layout', [
            'booking'    => $booking,
            'csrf_token' => $this->getCsrfToken(),
            'view'       => 'bookings/detail'
        ]);
    }
}
