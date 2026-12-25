<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<?php
$bId            = trim((string)($booking['id'] ?? $booking['madattour'] ?? ''));
$tourId         = $booking['tour_id'] ?? $booking['matour'] ?? '';
$tourTitle      = $booking['tour_title'] ?? $booking['tentour'] ?? '';
$contactName    = $booking['contact_name'] ?? $booking['tennguoilienhe'] ?? $booking['user_name'] ?? 'Khách hàng';
$contactMail    = $booking['contact_email'] ?? $booking['emaillienhe'] ?? $booking['user_email'] ?? 'Chưa cập nhật';
$contactPhone   = !empty($booking['contact_phone']) ? $booking['contact_phone'] : ($booking['sdtlienhe'] ?? 'Chưa cập nhật');
$destination    = !empty($booking['destination']) ? $booking['destination'] : ($booking['diemden'] ?? 'Việt Nam');
$payMethod      = $booking['payment_method'] ?? $booking['phuongthucthanhtoan'] ?? 'office';
$payStatus      = strtolower(trim((string)($booking['payment_status'] ?? $booking['trangthaithanhtoan'] ?? 'unpaid')));
$coverImg       = $booking['cover_image'] ?? $booking['anhbia'] ?? 'https://images.unsplash.com/photo-1559592413-7cec4d0cae2b?w=800';
$startDateRaw   = $booking['tour_start_date'] ?? $booking['ngaydi'] ?? date('Y-m-d');
$endDateRaw     = $booking['tour_end_date'] ?? $booking['ngayve'] ?? $startDateRaw;
$bookingDateRaw = $booking['created_at'] ?? $booking['ngaydat'] ?? $startDateRaw;

$adults       = (int)($booking['adults'] ?? $booking['soluongnguoilon'] ?? 1);
$children     = (int)($booking['children'] ?? $booking['soluongtreem'] ?? 0);
$totalPrice   = (float)($booking['total_price'] ?? $booking['tongtien'] ?? 0);
$orderStatus  = strtoupper(trim((string)($booking['booking_status'] ?? $booking['status'] ?? $booking['trangthaidon'] ?? 'CHO_XAC_NHAN')));
$promoCode    = $booking['promo_code'] ?? $booking['magiamgia'] ?? '';

$dbRow = [];
try {
    $db = Database::getInstance()->getConnection();
    if (!empty($bId)) {
        $stmtExtra = $db->prepare("
            SELECT dt.*, t.diem_khoi_hanh, t.songay, dd.vungmien, lt.ngaydi, lt.ngayve,
                   km.magiamgia AS promo_db,
                   hd.trangthaithanhtoan AS invoice_pay_status
            FROM dat_tour dt
            JOIN lich_trinh_tour lt ON dt.malichtrinh = lt.malichtrinh
            JOIN tour t ON lt.matour = t.matour
            LEFT JOIN dia_diem dd ON t.madiadiem = dd.madiadiem
            LEFT JOIN khuyen_mai km ON dt.makhuyenmai = km.makhuyenmai
            LEFT JOIN hoa_don hd ON hd.madattour = dt.madattour
            WHERE dt.madattour = ?
        ");
        $stmtExtra->execute([$bId]);
        $dbRow = $stmtExtra->fetch(PDO::FETCH_ASSOC) ?: [];
    }
} catch (Throwable $e) {
}

$departureCity  = $booking['diem_khoi_hanh'] ?? $dbRow['diem_khoi_hanh'] ?? 'TP. Hồ Chí Minh';
$durationDays   = (int)($booking['songay'] ?? $dbRow['songay'] ?? 2);
$regionName     = $booking['vungmien'] ?? $dbRow['vungmien'] ?? 'Việt Nam';
$bookingDateRaw = $dbRow['ngaydat'] ?? $bookingDateRaw;
$startDateRaw   = $dbRow['ngaydi'] ?? $startDateRaw;
$endDateRaw     = $dbRow['ngayve'] ?? $endDateRaw;
$promoCode      = $promoCode ?: ($dbRow['promo_db'] ?? '');

$startDate  = date('d/m/Y', strtotime($startDateRaw));
$endDate    = date('d/m/Y', strtotime($endDateRaw));
$bookedDate = date('d/m/Y', strtotime($bookingDateRaw));
$bookedTime = date('H:i, d/m/Y', strtotime($bookingDateRaw));

$pickupAddress = trim((string)($booking['pickup_address'] ?? $booking['diemdon'] ?? $dbRow['diemdon'] ?? ''));
$specialNotes  = trim((string)($booking['special_request'] ?? $booking['yeucaudacbiet'] ?? $dbRow['yeucaudacbiet'] ?? ''));

if (empty($pickupAddress) && preg_match('/Điểm đón:\s*([^|\r\n]+)/iu', $specialNotes, $m)) {
    $pickupAddress = trim($m[1]);
    $specialNotes = trim(preg_replace('/Điểm đón:\s*[^|\r\n]+[\|\r\n]*/iu', '', $specialNotes));
    $specialNotes = trim(preg_replace('/^Ghi chú:\s*/iu', '', $specialNotes));
}
if (empty($pickupAddress)) {
    $pickupAddress = "Điểm hẹn tập trung khởi hành tại {$departureCity}";
}
if (empty($specialNotes)) {
    $specialNotes = "Không có ghi chú thêm.";
}

$todayStr     = date('Y-m-d');
$tourEndStr   = date('Y-m-d', strtotime($endDateRaw));
$tourStartStr = date('Y-m-d', strtotime($startDateRaw));

$isCancelled     = in_array($orderStatus, ['DA_HUY', 'CONG_TY_HUY', 'CANCELLED'], true);
$isCompanyCancel = ($orderStatus === 'CONG_TY_HUY');
$isCompleted     = !$isCancelled && (($tourEndStr < $todayStr) || in_array($orderStatus, ['HOAN_THANH', 'COMPLETED'], true));
$isPaid          = in_array($payStatus, ['paid', 'da_thanh_toan'], true);
$isRefundPending = in_array($payStatus, ['refund_pending', 'cho_hoan_tien'], true);
$isRefunded      = in_array($payStatus, ['refunded', 'da_hoan_tien'], true) || strpos($payStatus, 'hoan_tien') !== false;
$isDeparted      = !$isCancelled && ($tourStartStr <= $todayStr);

$refundPercent = (int)($booking['refund_percent'] ?? ($isCompanyCancel ? 100 : 80));
$refundAmount  = (float)($booking['refund_amount'] ?? round($totalPrice * ($refundPercent / 100)));
$compVoucher   = trim((string)($booking['compensation_voucher'] ?? ''));

$departureDate = new DateTimeImmutable($tourStartStr);
$canCancel     = !$isCompleted && !$isCancelled && ($departureDate >= (new DateTimeImmutable($todayStr))->modify('+3 days'));

$existingReview = null;
try {
    $userId = $_SESSION['user_id'] ?? $dbRow['makhachhang'] ?? $booking['makhachhang'] ?? '';
    if ($userId && $tourId && isset($db)) {
        $checkReviewStmt = $db->prepare("
            SELECT sosao, binhluan, ngaydanhgia
            FROM danh_gia_tour
            WHERE matour = ? AND makhachhang = ?
            ORDER BY ngaydanhgia DESC LIMIT 1
        ");
        $checkReviewStmt->execute([$tourId, $userId]);
        $existingReview = $checkReviewStmt->fetch(PDO::FETCH_ASSOC);
    }
} catch (Throwable $e) {
}

$adultPrice = (float)($booking['adult_price'] ?? $booking['gianguoilon'] ?? 0);
$childPrice = (float)($booking['child_price'] ?? $booking['giatreem'] ?? 0);
if ($adultPrice <= 0 && isset($db)) {
    try {
        $schId = $booking['malichtrinh'] ?? $dbRow['malichtrinh'] ?? $booking['schedule_id'] ?? '';
        if ($schId) {
            $stmtGia = $db->prepare("SELECT LoaiKhach, GiaTien FROM GIA_VE_TOUR WHERE MaLichTrinh = ?");
            $stmtGia->execute([$schId]);
            while ($r = $stmtGia->fetch(PDO::FETCH_ASSOC)) {
                $type = strtoupper($r['loaikhach'] ?? $r['LoaiKhach'] ?? '');
                $val  = (float)($r['giatien'] ?? $r['GiaTien'] ?? 0);
                if ($type === 'NGUOI_LON') $adultPrice = $val;
                if ($type === 'TRE_EM')    $childPrice = $val;
            }
        }
    } catch (Exception $e) {
    }
}

$adultSubtotal  = $adults * $adultPrice;
$childSubtotal  = $children * $childPrice;
$originalTotal  = $adultSubtotal + $childSubtotal;
$discountAmount = (float)($booking['discount_amount'] ?? $booking['sotiengiam'] ?? 0);
if ($discountAmount <= 0 && $originalTotal > $totalPrice) {
    $discountAmount = $originalTotal - $totalPrice;
}
?>

<style>
    .order-detail-page {
        padding-top: 105px;
        padding-bottom: 70px;
        background-color: #f8fafc;
        font-family: 'Be Vietnam Pro', sans-serif;
        min-height: 85vh;
    }

    .back-link-top {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        color: #0d9488;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        margin-bottom: 10px;
    }

    .back-link-top:hover {
        color: #0f766e;
    }

    .order-title-row {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 20px;
    }

    .order-main-h1 {
        font-size: 28px;
        font-weight: 850;
        color: #0f172a;
        margin: 0;
        display: inline-flex;
        align-items: center;
        gap: 12px;
    }

    .status-pill-top {
        padding: 5px 14px;
        border-radius: 50px;
        font-size: 12px;
        font-weight: 800;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .status-pill-top.completed {
        background: #ccfbf1;
        color: #0f766e;
        border: 1px solid #99f6e4;
    }

    .status-pill-top.confirmed {
        background: #e0f2fe;
        color: #0369a1;
        border: 1px solid #bae6fd;
    }

    .status-pill-top.pending {
        background: #fef3c7;
        color: #b45309;
        border: 1px solid #fde68a;
    }

    .status-pill-top.cancelled {
        background: #fee2e2;
        color: #b91c1c;
        border: 1px solid #fca5a5;
    }

    .order-meta-sub {
        font-size: 13px;
        color: #64748b;
        margin-top: 5px;
    }

    .btn-support-order {
        background: #e6fffa;
        color: #0d9488;
        border: 1px solid #ccfbf1;
        padding: 9px 18px;
        border-radius: 12px;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: 0.2s;
    }

    .btn-support-order:hover {
        background: #0d9488;
        color: #fff;
    }

    .refund-banner-card {
        border-radius: 18px;
        padding: 18px 22px;
        margin-bottom: 22px;
        display: flex;
        align-items: flex-start;
        gap: 14px;
    }

    .refund-banner-card.waiting {
        background: #fffbeb;
        border: 1.5px solid #fde68a;
        color: #92400e;
    }

    .refund-banner-card.done {
        background: #ecfdf5;
        border: 1.5px solid #a7f3d0;
        color: #065f46;
    }

    .refund-banner-icon {
        width: 40px;
        height: 40px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        flex-shrink: 0;
        background: rgba(255, 255, 255, 0.8);
    }

    .stepper-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 18px;
        padding: 20px 26px;
        margin-bottom: 24px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.02);
    }

    .stepper-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 16px;
    }

    .step-item {
        display: flex;
        align-items: center;
        gap: 12px;
        position: relative;
    }

    .step-circle {
        width: 30px;
        height: 30px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        font-weight: 800;
        flex-shrink: 0;
    }

    .step-item.done .step-circle {
        background: #0d9488;
        color: #fff;
    }

    .step-item.waiting .step-circle {
        background: #f1f5f9;
        color: #64748b;
        border: 1px solid #cbd5e1;
    }

    .step-title {
        font-size: 13px;
        font-weight: 700;
        color: #0f172a;
        line-height: 1.3;
    }

    .step-item.waiting .step-title {
        color: #64748b;
    }

    .step-sub {
        font-size: 11.5px;
        color: #64748b;
    }

    .detail-white-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 26px 28px;
        margin-bottom: 22px;
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.02);
    }

    .card-header-flex {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        gap: 10px;
    }

    .card-header-title {
        font-size: 17.5px;
        font-weight: 800;
        color: #0f172a;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .card-header-title-icon {
        width: 34px;
        height: 34px;
        border-radius: 10px;
        background: #ccfbf1;
        color: #0f766e;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
    }

    .badge-soft-teal {
        background: #f0fdfa;
        color: #0d9488;
        border: 1px solid #ccfbf1;
        padding: 5px 12px;
        border-radius: 50px;
        font-size: 11.5px;
        font-weight: 700;
    }

    .info-box-tile {
        background: #f8fafc;
        border: 1px solid #f1f5f9;
        border-radius: 14px;
        padding: 14px 18px;
        height: 100%;
    }

    .info-box-label {
        font-size: 10.5px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        margin-bottom: 5px;
    }

    .info-box-val {
        font-size: 14.5px;
        font-weight: 700;
        color: #0f172a;
    }

    .pickup-highlight-box {
        background: #f0fdfa;
        border: 1.5px solid #99f6e4;
        border-radius: 16px;
        padding: 16px 18px;
        display: flex;
        align-items: flex-start;
        gap: 14px;
        margin-top: 14px;
        margin-bottom: 14px;
    }

    .pickup-pin-circle {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        background: #0d9488;
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 15px;
        flex-shrink: 0;
    }

    .pickup-title-row {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 4px;
    }

    .pickup-title-row strong {
        font-size: 14px;
        color: #0f172a;
    }

    .pickup-time-tag {
        background: #ccfbf1;
        color: #0f766e;
        padding: 2px 9px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
    }

    .pickup-address-text {
        font-size: 13.5px;
        font-weight: 700;
        color: #0f766e;
        margin-bottom: 2px;
    }

    .payment-inner-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px 18px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
    }

    .btn-invoice-dl {
        background: #ccfbf1;
        color: #0f766e;
        border: none;
        padding: 8px 15px;
        border-radius: 10px;
        font-size: 12.5px;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: 0.2s;
    }

    .btn-invoice-dl:hover {
        background: #0d9488;
        color: #fff;
    }

    .summary-sticky-box {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 24px 26px;
        position: sticky;
        top: 105px;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.03);
    }

    .summary-dates-grid {
        background: #f8fafc;
        border: 1px solid #f1f5f9;
        border-radius: 12px;
        padding: 12px 16px;
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
        margin: 14px 0;
    }

    .summary-date-item span {
        display: block;
        font-size: 11px;
        color: #64748b;
        margin-bottom: 2px;
    }

    .summary-date-item strong {
        font-size: 13.5px;
        color: #0f172a;
        font-weight: 800;
    }

    .reviewed-box {
        background: #f0fdfa;
        border: 1px solid #ccfbf1;
        border-radius: 14px;
        padding: 14px 16px;
        margin-bottom: 16px;
    }

    .btn-teal-review {
        background: #0d9488;
        color: white;
        border-radius: 12px;
        font-weight: 800;
        padding: 13px;
        border: none;
        width: 100%;
        font-size: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        cursor: pointer;
        transition: 0.2s;
    }

    .btn-teal-review:hover {
        background: #0f766e;
    }

    .btn-orange-cancel {
        background: #f97316;
        color: white;
        border-radius: 12px;
        font-weight: 800;
        padding: 13px;
        border: none;
        width: 100%;
        font-size: 14px;
        cursor: pointer;
    }

    @media (max-width: 991px) {
        .stepper-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 576px) {
        .stepper-grid {
            grid-template-columns: 1fr;
        }
    }

    @media print {

        header,
        footer,
        .back-link-top,
        .btn-support-order,
        .btn-invoice-dl,
        .no-print {
            display: none !important;
        }

        .order-detail-page {
            padding-top: 20px;
            background: #fff;
        }
    }

    .swal-review-popup {
        border-radius: 24px !important;
        padding: 28px 26px 24px !important;
        width: 450px !important;
        max-width: 94vw !important;
    }

    .swal-review-close {
        background: #f1f5f9 !important;
        color: #64748b !important;
        border-radius: 50% !important;
        width: 32px !important;
        height: 32px !important;
        font-size: 18px !important;
        margin: 12px 12px 0 0 !important;
    }

    .review-modal-icon-circle {
        width: 48px;
        height: 48px;
        border-radius: 50%;
        background: #ccfbf1;
        color: #0d9488;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        margin-bottom: 12px;
    }

    .review-rating-pill {
        display: inline-block;
        background: #ccfbf1;
        color: #0f766e;
        font-size: 12px;
        font-weight: 800;
        padding: 5px 16px;
        border-radius: 50px;
        margin-bottom: 16px;
    }

    .review-quick-tags {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 8px;
        margin-bottom: 18px;
    }

    .review-tag-chip {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        color: #475569;
        font-size: 11.5px;
        font-weight: 700;
        padding: 6px 13px;
        border-radius: 50px;
        cursor: pointer;
        transition: 0.2s;
    }

    .review-tag-chip:hover,
    .review-tag-chip.active {
        background: #f0fdfa;
        border-color: #0d9488;
        color: #0f766e;
    }

    .review-modal-footer {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 10px;
        margin-top: 18px;
    }

    .btn-review-later {
        background: #f1f5f9;
        color: #475569;
        border: none;
        padding: 10px 20px;
        border-radius: 12px;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
    }

    .btn-review-later:hover {
        background: #e2e8f0;
    }

    .btn-review-submit {
        background: #0d9488;
        color: #fff;
        border: none;
        padding: 10px 22px;
        border-radius: 12px;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 7px;
        transition: 0.2s;
    }

    .btn-review-submit:hover {
        background: #0f766e;
    }
</style>

<div class="order-detail-page">
    <div class="container">

        <a href="/my-bookings" class="back-link-top">
            <i class="fas fa-arrow-left"></i> Quay lại danh sách đơn đặt tour
        </a>

        <div class="order-title-row">
            <div>
                <div class="d-flex align-items-center flex-wrap gap-2">
                    <h1 class="order-main-h1">Chi tiết đơn đặt tour</h1>
                    <?php if ($isCompleted): ?>
                        <span class="status-pill-top completed"><i class="far fa-check-circle"></i> Đã hoàn thành</span>
                    <?php elseif ($isCancelled): ?>
                        <span class="status-pill-top cancelled"><i class="far fa-times-circle"></i> <?= $isCompanyCancel ? 'Công ty hủy chuyến' : 'Đã hủy' ?></span>
                    <?php elseif (in_array($orderStatus, ['DA_XAC_NHAN', 'TU_CHOI_HUY', 'CONFIRMED'], true)): ?>
                        <span class="status-pill-top confirmed"><i class="fas fa-check"></i> Đã xác nhận</span>
                    <?php else: ?>
                        <span class="status-pill-top pending"><i class="far fa-clock"></i> Chờ xác nhận</span>
                    <?php endif; ?>
                </div>
                <div class="order-meta-sub">
                    Mã đơn: <strong>#<?= htmlspecialchars($bId, ENT_QUOTES, 'UTF-8') ?></strong> &nbsp;•&nbsp; Ngày đặt: <?= $bookedDate ?>
                </div>
            </div>

            <a href="/contact" class="btn-support-order">
                <i class="fas fa-headset"></i> Hỗ trợ đơn này
            </a>
        </div>

        <!-- BANNER THÔNG BÁO HOÀN TIỀN NỔI BẬT TRỰC TIẾP TRÊN ĐƠN -->
        <?php if ($isCancelled && $isRefundPending): ?>
            <div class="refund-banner-card waiting">
                <div class="refund-banner-icon text-warning"><i class="fas fa-hourglass-half"></i></div>
                <div>
                    <div class="fw-bold mb-1" style="font-size: 15px;">
                        Đơn đã hủy — Đang chờ nhân viên xác nhận hoàn tiền thủ công
                    </div>
                    <div style="font-size: 13.5px;">
                        Số tiền được hoàn: <strong>Hoàn <?= $refundPercent ?>% của <?= number_format($totalPrice, 0, ',', '.') ?>đ = <?= number_format($refundAmount, 0, ',', '.') ?>đ</strong>
                        <?= $isCompanyCancel ? '(Do công ty hủy chuyến).' : '(Theo chính sách khách hủy trước 3 ngày).' ?>
                    </div>
                    <?php if ($compVoucher !== ''): ?>
                        <div class="mt-2 small">
                            Mã ưu đãi đền bù 20% cho lần đặt sau: <code class="fw-bold bg-white px-2 py-1 rounded border"><?= htmlspecialchars($compVoucher, ENT_QUOTES, 'UTF-8') ?></code>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php elseif ($isCancelled && $isRefunded): ?>
            <div class="refund-banner-card done">
                <div class="refund-banner-icon text-success"><i class="fas fa-check-circle"></i></div>
                <div>
                    <div class="fw-bold mb-1" style="font-size: 15px;">
                        Đã hoàn tiền thành công cho đơn #<?= htmlspecialchars($bId, ENT_QUOTES, 'UTF-8') ?>
                    </div>
                    <div style="font-size: 13.5px;">
                        Vietnam Travel đã chuyển khoản hoàn <strong><?= $refundPercent ?>% của <?= number_format($totalPrice, 0, ',', '.') ?>đ = <?= number_format($refundAmount, 0, ',', '.') ?>đ</strong> về tài khoản/ví thanh toán của bạn.
                    </div>
                    <?php if ($compVoucher !== ''): ?>
                        <div class="mt-2 small">
                            Mã ưu đãi đền bù 20% cho lần đặt sau: <code class="fw-bold bg-white px-2 py-1 rounded border"><?= htmlspecialchars($compVoucher, ENT_QUOTES, 'UTF-8') ?></code>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>

        <section class="stepper-card">
            <div class="stepper-grid">
                <div class="step-item <?= !$isCancelled ? 'done' : 'waiting' ?>">
                    <div class="step-circle"><i class="fas fa-check"></i></div>
                    <div>
                        <div class="step-title">1. Giữ chỗ thành công</div>
                        <div class="step-sub"><?= $bookedDate ?></div>
                    </div>
                </div>

                <div class="step-item <?= (($isPaid || $isRefundPending || $isRefunded) && !$isCancelled) ? 'done' : 'waiting' ?>">
                    <div class="step-circle"><?= $isPaid ? '<i class="fas fa-check"></i>' : '2' ?></div>
                    <div>
                        <div class="step-title">
                            2. <?= $isRefunded ? 'Đã hoàn tiền' : ($isRefundPending ? 'Chờ hoàn tiền' : ($isPaid ? 'Đã thanh toán' : 'Thanh toán')) ?>
                        </div>
                        <div class="step-sub"><?= htmlspecialchars(strtoupper($payMethod), ENT_QUOTES, 'UTF-8') ?> • <?= $isPaid ? $bookedDate : ($isRefunded ? "Hoàn {$refundPercent}%" : ($isRefundPending ? 'Đang xử lý' : 'Chờ thanh toán')) ?></div>
                    </div>
                </div>

                <div class="step-item <?= $isDeparted ? 'done' : 'waiting' ?>">
                    <div class="step-circle"><?= $isDeparted ? '<i class="fas fa-check"></i>' : '3' ?></div>
                    <div>
                        <div class="step-title">3. Khởi hành</div>
                        <div class="step-sub"><?= $startDate ?></div>
                    </div>
                </div>

                <div class="step-item <?= $isCompleted ? 'done' : 'waiting' ?>">
                    <div class="step-circle"><?= $isCompleted ? '<i class="fas fa-check"></i>' : '4' ?></div>
                    <div>
                        <div class="step-title">4. Hoàn thành chuyến đi</div>
                        <div class="step-sub"><?= $endDate ?></div>
                    </div>
                </div>
            </div>
        </section>

        <div class="row g-4 align-items-start">

            <div class="col-lg-7">

                <section class="detail-white-card">
                    <div class="card-header-flex">
                        <h2 class="card-header-title">
                            <span class="card-header-title-icon"><i class="far fa-id-card"></i></span>
                            Thông tin đặt tour &amp; Điểm đón
                        </h2>
                        <span class="badge-soft-teal">Khởi hành tại <?= htmlspecialchars($departureCity, ENT_QUOTES, 'UTF-8') ?></span>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="info-box-tile">
                                <div class="info-box-label">Họ và tên khách hàng</div>
                                <div class="info-box-val"><?= htmlspecialchars($contactName, ENT_QUOTES, 'UTF-8') ?></div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-box-tile">
                                <div class="info-box-label">Địa chỉ email</div>
                                <div class="info-box-val text-truncate"><?= htmlspecialchars($contactMail, ENT_QUOTES, 'UTF-8') ?></div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-box-tile">
                                <div class="info-box-label">Số điện thoại liên hệ</div>
                                <div class="info-box-val"><?= htmlspecialchars($contactPhone, ENT_QUOTES, 'UTF-8') ?></div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-box-tile">
                                <div class="info-box-label">Điểm đến hành trình</div>
                                <div class="info-box-val"><?= htmlspecialchars($destination, ENT_QUOTES, 'UTF-8') ?></div>
                            </div>
                        </div>
                    </div>

                    <div class="pickup-highlight-box">
                        <div class="pickup-pin-circle"><i class="fas fa-map-marker-alt"></i></div>
                        <div style="flex: 1;">
                            <div class="pickup-title-row">
                                <strong>Điểm hẹn đón khách đã chọn</strong>
                                <span class="pickup-time-tag">08:00 • <?= $startDate ?></span>
                            </div>
                            <div class="pickup-address-text"><?= htmlspecialchars($pickupAddress, ENT_QUOTES, 'UTF-8') ?></div>
                            <small style="font-size: 11px; color: #64748b;">
                                Điểm đón đã được lưu vào danh sách điểm danh của Hướng dẫn viên cho chuyến đi tại <?= htmlspecialchars($departureCity, ENT_QUOTES, 'UTF-8') ?>.
                            </small>
                        </div>
                    </div>

                    <div class="info-box-tile">
                        <div class="info-box-label">Ghi chú &amp; Yêu cầu đặc biệt</div>
                        <div class="info-box-val" style="font-size: 13.5px; font-weight: 500; color: #475569;">
                            <?= htmlspecialchars($specialNotes, ENT_QUOTES, 'UTF-8') ?>
                        </div>
                    </div>
                </section>

                <section class="detail-white-card">
                    <div class="card-header-flex">
                        <h2 class="card-header-title">
                            <span class="card-header-title-icon"><i class="fas fa-wallet"></i></span>
                            Phương thức thanh toán
                        </h2>
                        <?php if ($isRefunded): ?>
                            <span class="badge-soft-teal" style="background:#ecfdf5;color:#047857;border-color:#a7f3d0;">
                                <i class="fas fa-check-circle me-1"></i> Đã hoàn <?= $refundPercent ?>% (<?= number_format($refundAmount, 0, ',', '.') ?>đ)
                            </span>
                        <?php elseif ($isRefundPending): ?>
                            <span class="badge-soft-teal" style="background:#fffbeb;color:#b45309;border-color:#fde68a;">
                                <i class="fas fa-hourglass-half me-1"></i> Chờ hoàn <?= $refundPercent ?>% (<?= number_format($refundAmount, 0, ',', '.') ?>đ)
                            </span>
                        <?php elseif ($isPaid): ?>
                            <span class="badge-soft-teal"><i class="far fa-check-circle me-1"></i> Đã thanh toán</span>
                        <?php else: ?>
                            <span class="badge-soft-teal" style="background:#fff7ed;color:#d97706;border-color:#fde68a;">Chưa thanh toán</span>
                        <?php endif; ?>
                    </div>

                    <div class="payment-inner-box">
                        <div class="d-flex align-items-center gap-3">
                            <div style="font-size: 24px; color: #0d9488;">
                                <?php if (strtolower($payMethod) === 'vnpay'): ?>
                                    <i class="fas fa-qrcode"></i>
                                <?php elseif (strtolower($payMethod) === 'paypal'): ?>
                                    <i class="fab fa-paypal"></i>
                                <?php elseif (strtolower($payMethod) === 'momo'): ?>
                                    <i class="fas fa-wallet"></i>
                                <?php else: ?>
                                    <i class="fas fa-building"></i>
                                <?php endif; ?>
                            </div>
                            <div>
                                <div style="font-size: 14px; font-weight: 800; color: #0f172a;">
                                    <?php
                                    if (strtolower($payMethod) === 'vnpay') echo 'Thanh toán qua cổng VNPAY';
                                    elseif (strtolower($payMethod) === 'paypal') echo 'Thanh toán qua PayPal';
                                    elseif (strtolower($payMethod) === 'momo') echo 'Thanh toán bằng Ví MoMo';
                                    else echo 'Thanh toán tại văn phòng công ty';
                                    ?>
                                </div>
                                <div style="font-size: 11.5px; color: #64748b;">
                                    Mã đơn: #<?= htmlspecialchars($bId, ENT_QUOTES, 'UTF-8') ?> •
                                    <?php if ($isRefunded): ?>
                                        Đã hoàn <?= $refundPercent ?>% của <?= number_format($totalPrice, 0, ',', '.') ?>đ = <?= number_format($refundAmount, 0, ',', '.') ?>đ
                                    <?php elseif ($isRefundPending): ?>
                                        Đang chờ Admin xác nhận hoàn <?= $refundPercent ?>% của <?= number_format($totalPrice, 0, ',', '.') ?>đ = <?= number_format($refundAmount, 0, ',', '.') ?>đ
                                    <?php elseif ($isPaid): ?>
                                        Xác nhận lúc <?= $bookedTime ?>
                                    <?php else: ?>
                                        Chờ xác nhận thanh toán
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <button type="button" class="btn-invoice-dl" onclick="window.print()">
                            <i class="fas fa-file-invoice"></i> Tải hóa đơn
                        </button>
                    </div>
                </section>

            </div>

            <div class="col-lg-5">
                <div class="summary-sticky-box">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="badge-soft-teal" style="font-size: 11px;">MÃ TOUR : #<?= htmlspecialchars($tourId, ENT_QUOTES, 'UTF-8') ?></span>
                        <span style="font-size: 12px; font-weight: 700; color: #64748b;">
                            <?= htmlspecialchars($regionName, ENT_QUOTES, 'UTF-8') ?> • <?= $durationDays ?>N<?= max(0, $durationDays - 1) ?>Đ
                        </span>
                    </div>

                    <div class="rounded-4 overflow-hidden mb-3" style="height: 190px;">
                        <img src="<?= htmlspecialchars($coverImg, ENT_QUOTES, 'UTF-8') ?>" style="width: 100%; height: 100%; object-fit: cover;" alt="Tour">
                    </div>

                    <h3 style="font-size: 19px; font-weight: 800; color: #0f172a; line-height: 1.4; margin-bottom: 4px;">
                        <?= htmlspecialchars($tourTitle, ENT_QUOTES, 'UTF-8') ?>
                    </h3>
                    <div style="font-size: 12px; color: #64748b;">
                        Điểm đến: <?= htmlspecialchars($destination, ENT_QUOTES, 'UTF-8') ?>
                    </div>

                    <div class="summary-dates-grid">
                        <div class="summary-date-item">
                            <span>Ngày khởi hành</span>
                            <strong><?= $startDate ?></strong>
                        </div>
                        <div class="summary-date-item">
                            <span>Ngày kết thúc</span>
                            <strong><?= $endDate ?></strong>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between mb-2" style="font-size: 13px;">
                        <span style="color: #64748b;">
                            Vé Người lớn (<?= $adults ?><?= $adultPrice > 0 ? ' × ' . number_format($adultPrice, 0, ',', '.') . 'đ' : ' khách' ?>)
                        </span>
                        <strong style="color: #0f172a;">
                            <?= $adultSubtotal > 0 ? number_format($adultSubtotal, 0, ',', '.') . 'đ' : $adults . ' khách' ?>
                        </strong>
                    </div>

                    <?php if ($children > 0): ?>
                        <div class="d-flex justify-content-between mb-2" style="font-size: 13px;">
                            <span style="color: #64748b;">
                                Vé Trẻ em (<?= $children ?><?= $childPrice > 0 ? ' × ' . number_format($childPrice, 0, ',', '.') . 'đ' : ' khách' ?>)
                            </span>
                            <strong style="color: #0f172a;">
                                <?= $childSubtotal > 0 ? number_format($childSubtotal, 0, ',', '.') . 'đ' : $children . ' khách' ?>
                            </strong>
                        </div>
                    <?php endif; ?>

                    <div class="d-flex justify-content-between mb-3 pb-3 border-bottom" style="font-size: 13px;">
                        <span style="color: #64748b;">Giảm giá khuyến mãi <?= $promoCode ? '(' . htmlspecialchars($promoCode, ENT_QUOTES, 'UTF-8') . ')' : '' ?></span>
                        <strong style="color: <?= $discountAmount > 0 ? '#059669' : '#0f172a' ?>;">
                            <?= $discountAmount > 0 ? '-' . number_format($discountAmount, 0, ',', '.') . 'đ' : '0đ' ?>
                        </strong>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span style="font-size: 16px; font-weight: 800; color: #0f172a;">Tổng cộng</span>
                        <span style="font-size: 24px; font-weight: 850; color: #0d9488;"><?= number_format($totalPrice, 0, ',', '.') ?>đ</span>
                    </div>

                    <?php if ($isCancelled && ($isRefundPending || $isRefunded)): ?>
                        <div class="p-3 rounded-4 mb-3" style="background: <?= $isRefunded ? '#ecfdf5' : '#fffbeb' ?>; border: 1px solid <?= $isRefunded ? '#a7f3d0' : '#fde68a' ?>; font-size: 13px;">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="fw-bold" style="color: <?= $isRefunded ? '#047857' : '#b45309' ?>;">
                                    <?= $isRefunded ? 'Số tiền đã hoàn:' : 'Dự kiến hoàn:' ?>
                                </span>
                                <strong style="font-size: 16px; color: <?= $isRefunded ? '#047857' : '#b45309' ?>;">
                                    <?= number_format($refundAmount, 0, ',', '.') ?>đ
                                </strong>
                            </div>
                            <div class="small" style="color: #475569;">
                                Công thức: <b><?= $refundPercent ?>% × <?= number_format($totalPrice, 0, ',', '.') ?>đ = <?= number_format($refundAmount, 0, ',', '.') ?>đ</b>
                            </div>
                        </div>
                    <?php endif; ?>

                    <div class="no-print">
                        <?php if ($isCompleted): ?>
                            <?php if ($existingReview): ?>
                                <div class="reviewed-box">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span style="font-size: 12.5px; font-weight: 800; color: #0f766e;">
                                            <i class="far fa-check-circle me-1"></i> Bạn đã đánh giá chuyến đi này
                                        </span>
                                        <span class="text-warning" style="font-size: 12px;">
                                            <?php for ($s = 1; $s <= 5; $s++): ?>
                                                <i class="fas fa-star <?= $s <= (int)$existingReview['sosao'] ? '' : 'text-secondary opacity-25' ?>"></i>
                                            <?php endfor; ?>
                                        </span>
                                    </div>
                                    <p class="mb-0 fst-italic" style="font-size: 12.5px; color: #475569;">
                                        "<?= htmlspecialchars($existingReview['binhluan'], ENT_QUOTES, 'UTF-8') ?>"
                                    </p>
                                </div>
                            <?php else: ?>
                                <div class="p-3 rounded-4 mb-3 text-center" style="background: #f0fdfa; border: 1.5px dashed #0d9488;">
                                    <p class="small text-dark fw-bold mb-2">Chuyến đi đã hoàn thành! Hãy chia sẻ đánh giá của bạn.</p>
                                    <button type="button" class="btn-teal-review"
                                        onclick='openReviewModal(<?= json_encode((string)$tourId) ?>, <?= json_encode((string)$tourTitle) ?>)'>
                                        <i class="fas fa-star text-warning"></i> Đánh giá chuyến đi
                                    </button>
                                </div>
                            <?php endif; ?>

                        <?php elseif ($isCancelled): ?>
                            <div class="alert <?= $isRefunded ? 'alert-success' : ($isRefundPending ? 'alert-warning' : 'alert-secondary') ?> text-center rounded-4 py-2 small fw-bold mb-3">
                                <?php if ($isRefunded): ?>
                                    Đơn đã hủy &amp; đã hoàn tiền <?= $refundPercent ?>% (<?= number_format($refundAmount, 0, ',', '.') ?>đ)
                                <?php elseif ($isRefundPending): ?>
                                    Đơn đã hủy — Đang chờ xác nhận hoàn tiền thủ công
                                <?php else: ?>
                                    Đơn đặt tour này đã được hủy (không phát sinh hoàn tiền)
                                <?php endif; ?>
                            </div>

                        <?php else: ?>
                            <?php if ($canCancel): ?>
                                <form id="cancel-booking-form" action="/tour/cancel" method="POST" class="mb-3">
                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token ?? '', ENT_QUOTES, 'UTF-8') ?>">
                                    <input type="hidden" name="booking_id" value="<?= htmlspecialchars($bId, ENT_QUOTES, 'UTF-8') ?>">
                                    <button type="button" class="btn-orange-cancel" onclick="openCancelPolicyModal()">Hủy Tour</button>
                                </form>
                            <?php else: ?>
                                <div class="alert alert-warning text-center rounded-3 py-2 small fw-bold mb-3">
                                    Tour này không thể hủy vì đã trong vòng 3 ngày trước ngày khởi hành
                                </div>
                            <?php endif; ?>
                        <?php endif; ?>

                        <div class="text-center">
                            <a href="/my-bookings" style="font-size: 13px; font-weight: 700; color: #0f172a; text-decoration: none;">
                                Xem Tất Cả Tour Đã Đặt &rarr;
                            </a>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<script>
    function escapeReviewHtml(str) {
        const div = document.createElement('div');
        div.textContent = String(str ?? '');
        return div.innerHTML;
    }

    function openReviewModal(tourId, tourTitle) {
        let selectedRating = 5;

        Swal.fire({
            showConfirmButton: false,
            showCancelButton: false,
            showCloseButton: true,
            customClass: {
                popup: 'swal-review-popup',
                closeButton: 'swal-review-close'
            },
            html: `
                <div style="text-align: center; font-family: 'Be Vietnam Pro', sans-serif;">
                    <div class="review-modal-icon-circle">
                        <i class="fas fa-star"></i>
                    </div>

                    <h3 style="font-size: 21px; font-weight: 850; color: #0f172a; margin: 0 0 8px;">Đánh Giá Chuyến Đi</h3>
                    <div style="font-size: 13px; color: #475569; line-height: 1.5; margin-bottom: 16px;">
                        Bạn cảm thấy chuyến đi <b style="color: #0f172a;">${escapeReviewHtml(tourTitle)}</b> như thế nào?
                    </div>

                    <div id="starPickerGroup" style="font-size: 28px; color: #f59e0b; margin-bottom: 12px; cursor: pointer; display: flex; justify-content: center; gap: 8px;">
                        <i class="fas fa-star star-item" data-value="1"></i>
                        <i class="fas fa-star star-item" data-value="2"></i>
                        <i class="fas fa-star star-item" data-value="3"></i>
                        <i class="fas fa-star star-item" data-value="4"></i>
                        <i class="fas fa-star star-item" data-value="5"></i>
                    </div>

                    <div id="ratingTextDesc" class="review-rating-pill">Tuyệt vời (5/5 sao)</div>

                    <div class="review-quick-tags">
                        <button type="button" class="review-tag-chip" data-tag="Hướng dẫn viên nhiệt tình">Hướng dẫn viên nhiệt tình</button>
                        <button type="button" class="review-tag-chip" data-tag="Lịch trình đúng giờ">Lịch trình đúng giờ</button>
                        <button type="button" class="review-tag-chip" data-tag="Khách sạn sạch đẹp">Khách sạn sạch đẹp</button>
                    </div>

                    <div style="text-align: left;">
                        <label for="reviewCommentText" style="font-size: 12px; font-weight: 700; color: #334155; display: block; margin-bottom: 6px;">
                            Chia sẻ trải nghiệm của bạn
                        </label>
                        <textarea id="reviewCommentText" class="form-control" rows="4" maxlength="1000"
                            placeholder="Chia sẻ trải nghiệm về hướng dẫn viên, xe cộ, khách sạn, điểm tham quan..."
                            style="border-radius: 12px; font-size: 13px; background: #f8fafc; border-color: #e2e8f0; padding: 12px;"></textarea>
                        <div id="reviewErrorMsg" style="color: #dc2626; font-size: 11.5px; font-weight: 700; margin-top: 5px; display: none;"></div>
                    </div>

                    <div class="review-modal-footer">
                        <button type="button" class="btn-review-later" onclick="Swal.close()">Để sau</button>
                        <button type="button" class="btn-review-submit" id="btnSubmitReviewNow">
                            <i class="fas fa-paper-plane"></i> Gửi đánh giá
                        </button>
                    </div>
                </div>
            `,
            didOpen: () => {
                const stars = document.querySelectorAll('.star-item');
                const desc = document.getElementById('ratingTextDesc');
                const textarea = document.getElementById('reviewCommentText');
                const errorBox = document.getElementById('reviewErrorMsg');
                const submitBtn = document.getElementById('btnSubmitReviewNow');

                const descMap = {
                    1: 'Rất tệ (1/5 sao)',
                    2: 'Không hài lòng (2/5 sao)',
                    3: 'Bình thường (3/5 sao)',
                    4: 'Hài lòng (4/5 sao)',
                    5: 'Tuyệt vời (5/5 sao)'
                };

                stars.forEach(star => {
                    star.addEventListener('click', () => {
                        selectedRating = parseInt(star.getAttribute('data-value'));
                        desc.innerText = descMap[selectedRating];
                        stars.forEach((s, idx) => {
                            s.className = (idx < selectedRating) ? 'fas fa-star star-item' : 'far fa-star star-item text-muted';
                        });
                    });
                });

                document.querySelectorAll('.review-tag-chip').forEach(chip => {
                    chip.addEventListener('click', () => {
                        chip.classList.toggle('active');
                        const tagText = chip.getAttribute('data-tag');
                        let currentVal = textarea.value.trim();

                        if (chip.classList.contains('active')) {
                            if (!currentVal.includes(tagText)) {
                                textarea.value = currentVal ? (currentVal + ', ' + tagText) : tagText;
                            }
                        } else {
                            textarea.value = currentVal
                                .replace(', ' + tagText, '')
                                .replace(tagText + ', ', '')
                                .replace(tagText, '')
                                .trim();
                        }
                        errorBox.style.display = 'none';
                    });
                });

                submitBtn.addEventListener('click', async () => {
                    const comment = textarea.value.trim();
                    if (!comment) {
                        errorBox.innerText = 'Vui lòng viết vài lời nhận xét hoặc chọn thẻ gợi ý ở trên nhé!';
                        errorBox.style.display = 'block';
                        textarea.focus();
                        return;
                    }

                    errorBox.style.display = 'none';
                    submitBtn.disabled = true;
                    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Đang gửi...';

                    const formData = new FormData();
                    formData.append('tour_id', tourId);
                    formData.append('booking_id', <?= json_encode($bId) ?>);
                    formData.append('rating', selectedRating);
                    formData.append('comment', comment);
                    formData.append('csrf_token', <?= json_encode($csrf_token ?? '') ?>);

                    try {
                        const res = await fetch('/tour/review', {
                            method: 'POST',
                            headers: {
                                'Accept': 'application/json'
                            },
                            body: formData
                        });
                        const data = await res.json();

                        if (data.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Đánh giá thành công!',
                                text: 'Cảm ơn bạn! Đang chuyển đến trang chi tiết tour...',
                                timer: 1600,
                                showConfirmButton: false
                            }).then(() => {
                                window.location.href = '/tour/detail/' + encodeURIComponent(tourId) + '#tour-reviews';
                            });
                        } else {
                            submitBtn.disabled = false;
                            submitBtn.innerHTML = '<i class="fas fa-paper-plane"></i> Gửi đánh giá';
                            errorBox.innerText = data.message || 'Có lỗi xảy ra, vui lòng thử lại.';
                            errorBox.style.display = 'block';
                        }
                    } catch (err) {
                        submitBtn.disabled = false;
                        submitBtn.innerHTML = '<i class="fas fa-paper-plane"></i> Gửi đánh giá';
                        errorBox.innerText = 'Lỗi kết nối: ' + err.message;
                        errorBox.style.display = 'block';
                    }
                });
            }
        });
    }
</script>

<?php if (!empty($showBookingSuccess)):
    $paymentCompleted = in_array(strtolower((string)$payStatus), ['paid', 'da_thanh_toan'], true);
    $successTitle = $paymentCompleted ? 'Thanh toán thành công!' : 'Đặt tour thành công!';
    $successText = $paymentCompleted
        ? 'Thanh toán cho đơn #' . $bId . ' đã được ghi nhận.'
        : 'Mã xác nhận dịch vụ của bạn là #' . $bId . '. Bạn có thể xem thông tin đơn hàng bên dưới.';
?>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                title: <?= json_encode($successTitle, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>,
                text: <?= json_encode($successText, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>,
                icon: 'success',
                confirmButtonText: 'Đã hiểu',
                confirmButtonColor: '#0d9488'
            });
        });
    </script>
<?php endif; ?>

<script>
    function openCancelPolicyModal() {
        const totalFormatted = <?= json_encode(number_format($totalPrice, 0, ',', '.') . 'đ') ?>;
        const refund80Formatted = <?= json_encode(number_format(round($totalPrice * 0.8), 0, ',', '.') . 'đ') ?>;
        const isPaidOrder = <?= $isPaid ? 'true' : 'false' ?>;

        Swal.fire({
            showConfirmButton: false,
            showCancelButton: false,
            showCloseButton: true,
            width: '460px',
            padding: '22px 24px',
            customClass: {
                popup: 'rounded-4',
                closeButton: 'swal-review-close'
            },
            html: `
                <div style="text-align: center; font-family: 'Be Vietnam Pro', sans-serif;">
                    <div style="width: 44px; height: 44px; border-radius: 50%; background: #fef3c7; color: #d97706; display: inline-flex; align-items: center; justify-content: center; font-size: 18px; margin-bottom: 10px;">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>

                    <h4 style="font-size: 18px; font-weight: 800; color: #0f172a; margin: 0 0 5px;">Chính Sách Hủy Tour</h4>
                    <p style="font-size: 12.5px; color: #64748b; margin-bottom: 14px;">
                        Áp dụng cho đơn đặt tour <b>#<?= htmlspecialchars($bId, ENT_QUOTES, 'UTF-8') ?></b>
                    </p>

                    <div style="text-align: left; background: #fffbeb; border: 1px solid #fde68a; border-radius: 12px; padding: 11px 14px; margin-bottom: 10px;">
                        <div style="font-weight: 700; font-size: 12.5px; color: #b45309; margin-bottom: 3px;">
                            <i class="fas fa-info-circle me-1"></i> Tự hủy trước 3 ngày: Hoàn 80% tiền vé
                        </div>
                        <p style="margin: 0; font-size: 12px; color: #78350f; line-height: 1.45;">
                            ${isPaidOrder
                                ? `Bạn sẽ được ghi nhận hoàn <b>80% của ${totalFormatted} = ${refund80Formatted}</b> (chờ nhân viên xác nhận chuyển khoản thủ công).`
                                : `Đơn chưa thanh toán nên sẽ hủy trực tiếp và nhả lại chỗ trống.`}
                        </p>
                    </div>

                    <div style="text-align: left; background: #f0fdfa; border: 1px solid #99f6e4; border-radius: 12px; padding: 11px 14px; margin-bottom: 16px;">
                        <div style="font-weight: 700; font-size: 12.5px; color: #0f766e; margin-bottom: 3px;">
                            <i class="fas fa-headset me-1"></i> Muốn hoàn 100% tiền vé?
                        </div>
                        <p style="margin: 0; font-size: 12px; color: #115e59; line-height: 1.45;">
                            Trường hợp bất khả kháng, vui lòng gửi yêu cầu để <b>nhân viên kiểm tra và duyệt hoàn 100% (${totalFormatted})</b>.
                        </p>
                    </div>

                    <div style="display: flex; flex-direction: column; gap: 7px;">
                        <button type="button" onclick="document.getElementById('cancel-booking-form').submit()"
                            style="background: #ea580c; color: #fff; border: none; padding: 10px; border-radius: 10px; font-weight: 700; font-size: 13px; cursor: pointer;">
                            <i class="fas fa-check-circle me-1"></i> ${isPaidOrder ? `Đồng ý tự hủy (Hoàn ${refund80Formatted})` : 'Đồng ý hủy đơn'}
                        </button>

                        <button type="button" onclick="openSupportRequestModal()"
                            style="background: #0d9488; color: #fff; border: none; padding: 10px; border-radius: 10px; font-weight: 700; font-size: 13px; cursor: pointer;">
                            <i class="fas fa-paper-plane me-1"></i> Gửi yêu cầu hoàn 100% cho Nhân viên
                        </button>

                        <button type="button" onclick="Swal.close()"
                            style="background: #f1f5f9; color: #475569; border: none; padding: 9px; border-radius: 10px; font-weight: 600; font-size: 12.5px; cursor: pointer;">
                            Đóng lại
                        </button>
                    </div>
                </div>
            `
        });
    }

    function openSupportRequestModal() {
        const orderCode = <?= json_encode($bId) ?>;
        const tourName = <?= json_encode($tourTitle) ?>;
        const cusName = <?= json_encode($contactName) ?>;
        const cusPhone = <?= json_encode($contactPhone) ?>;
        const totalMoney = <?= json_encode(number_format($totalPrice, 0, ',', '.') . 'đ') ?>;

        const defaultMessage = `Yêu cầu hỗ trợ duyệt HỦY TOUR & HOÀN 100% tiền vé.\n- Mã đơn: #${orderCode}\n- Tour: ${tourName}\n- Tổng tiền: ${totalMoney}\n- Lý do: `;

        Swal.fire({
            showConfirmButton: false,
            showCloseButton: true,
            width: '480px',
            padding: '22px 24px',
            customClass: {
                popup: 'rounded-4',
                closeButton: 'swal-review-close'
            },
            html: `
                <div style="text-align: left; font-family: 'Be Vietnam Pro', sans-serif;">
                    <h4 style="font-size: 17.5px; font-weight: 800; color: #0f172a; margin-bottom: 4px; text-align: center;">
                        Gửi Yêu Cầu Duyệt Hoàn 100%
                    </h4>
                    <p style="font-size: 12.5px; color: #64748b; text-align: center; margin-bottom: 14px;">
                        Thông tin đơn hàng của bạn đã được điền sẵn tự động.
                    </p>

                    <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 12px 14px; font-size: 13px; margin-bottom: 14px; line-height: 1.6;">
                        <div><b>Khách hàng:</b> ${escapeReviewHtml(cusName)} (${escapeReviewHtml(cusPhone)})</div>
                        <div><b>Đơn hàng:</b> <span style="color:#0d9488; font-weight:700;">#${escapeReviewHtml(orderCode)}</span> — <strong style="color:#e11d48;">${escapeReviewHtml(totalMoney)}</strong></div>
                    </div>

                    <label style="font-size: 12.5px; font-weight: 700; color: #334155; display: block; margin-bottom: 6px;">
                        Nội dung gửi nhân viên (Điền thêm lý do của bạn):
                    </label>
                    <textarea id="supportCancelReason" rows="6" class="form-control" style="font-size: 13px; border-radius: 12px; background: #fff; padding: 12px; line-height: 1.5; margin-bottom: 16px;"></textarea>

                    <button type="button" id="btnSendSupportReq" onclick="submitRefundRequest()"
                        style="width: 100%; background: #0d9488; color: #fff; border: none; padding: 11px; border-radius: 12px; font-weight: 700; font-size: 13.5px; cursor: pointer;">
                        <i class="fas fa-paper-plane me-1"></i> Gửi yêu cầu ngay
                    </button>
                </div>
            `,
            didOpen: () => {
                const ta = document.getElementById('supportCancelReason');
                if (ta) ta.value = defaultMessage;
            }
        });
    }

    async function submitRefundRequest() {
        const msg = document.getElementById('supportCancelReason').value.trim();
        const btn = document.getElementById('btnSendSupportReq');
        if (!msg) {
            Swal.showValidationMessage('Vui lòng nhập nội dung lý do trước khi gửi!');
            return;
        }

        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Đang gửi...';

        const formData = new FormData();
        formData.append('message', msg);
        formData.append('noi_dung', msg);
        formData.append('skip_bot', '1');
        formData.append('csrf_token', <?= json_encode($csrf_token ?? '') ?>);

        try {
            await fetch('/chat/send', {
                method: 'POST',
                body: formData
            });

            Swal.fire({
                icon: 'success',
                title: 'Đã gửi yêu cầu thành công!',
                text: 'Yêu cầu duyệt hoàn 100% cho đơn #<?= htmlspecialchars($bId, ENT_QUOTES, 'UTF-8') ?> đã được chuyển vào hộp thư hỗ trợ nhân viên.',
                showCancelButton: true,
                confirmButtonText: '<i class="fas fa-comments me-1"></i> Vào cuộc trò chuyện',
                cancelButtonText: 'Đóng (Ở lại trang này)',
                confirmButtonColor: '#0d9488',
                cancelButtonColor: '#64748b',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = '/contact';
                }
            });
        } catch (err) {
            window.location.href = '/contact?subject=' + encodeURIComponent('Yêu cầu duyệt hoàn 100% đơn #<?= htmlspecialchars($bId, ENT_QUOTES, 'UTF-8') ?>');
        }
    }
</script>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>