<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<?php
$todayStr = date('Y-m-d');

function getBookingCardInfo($b, $todayStr)
{
    $rawStatus = strtoupper(trim((string)($b['raw_status'] ?? $b['status'] ?? $b['trangthaidon'] ?? 'CHO_XAC_NHAN')));

    $startDateRaw = $b['tour_start_date'] ?? $b['ngaydi'] ?? $b['created_at'] ?? '';
    $startDateStr = !empty($startDateRaw)
        ? date('Y-m-d', strtotime(str_replace('/', '-', (string)$startDateRaw)))
        : $todayStr;

    $durationDays = max(1, (int)($b['duration_days'] ?? $b['songay'] ?? 1));
    $endDateRaw   = $b['tour_end_date'] ?? $b['ngayve'] ?? '';
    if (empty($endDateRaw)) {
        $endDateStr = date('Y-m-d', strtotime("$startDateStr + " . max(0, $durationDays - 1) . " days"));
    } else {
        $endDateStr = date('Y-m-d', strtotime(str_replace('/', '-', (string)$endDateRaw)));
    }

    if (in_array($rawStatus, ['CANCELLED', 'DA_HUY', 'CONG_TY_HUY'], true)) {
        $status = 'cancelled';
        $label  = ($rawStatus === 'CONG_TY_HUY') ? 'Công ty hủy chuyến' : 'Đã hủy';
    } elseif ($endDateStr < $todayStr || in_array($rawStatus, ['HOAN_THANH', 'COMPLETED'], true)) {
        $status = 'completed';
        $label  = 'Đã hoàn thành';
    } elseif (in_array($rawStatus, ['CONFIRMED', 'DA_XAC_NHAN', 'YEU_CAU_HUY', 'TU_CHOI_HUY'], true)) {
        $status = 'confirmed';
        $label  = ($rawStatus === 'YEU_CAU_HUY') ? 'Đang yêu cầu hủy' : 'Đã xác nhận';
    } else {
        $status = 'pending';
        $label  = 'Chờ xác nhận';
    }

    return [
        'status'     => $status,
        'raw_status' => $rawStatus,
        'label'      => $label,
        'start_date' => $startDateStr,
        'end_date'   => $endDateStr
    ];
}

$totalBookings      = count($bookings ?? []);
$pendingCount       = 0;
$confirmedCount     = 0;
$completedCount     = 0;
$cancelledCount     = 0;
$refundPendingCount = 0;
$refundedCount      = 0;

if (!empty($bookings)) {
    foreach ($bookings as $item) {
        $cardInfo = getBookingCardInfo($item, $todayStr);
        if ($cardInfo['status'] === 'pending') {
            $pendingCount++;
        } elseif ($cardInfo['status'] === 'confirmed') {
            $confirmedCount++;
        } elseif ($cardInfo['status'] === 'completed') {
            $completedCount++;
        } elseif ($cardInfo['status'] === 'cancelled') {
            $cancelledCount++;
        }

        $pSt = strtolower((string)($item['payment_status'] ?? ''));
        if ($pSt === 'refund_pending') {
            $refundPendingCount++;
        } elseif ($pSt === 'refunded') {
            $refundedCount++;
        }
    }
}

$cancelAlert  = $_GET['cancel'] ?? '';
$paymentAlert = $_GET['payment'] ?? '';
?>

<style>
    .bookings-page {
        min-height: 85vh;
        padding: 110px 0 80px;
        background: #f8fafc;
        font-family: 'Be Vietnam Pro', sans-serif;
    }

    .breadcrumb-nav {
        font-size: 13px;
        color: #64748b;
        margin-bottom: 12px;
    }

    .breadcrumb-nav a {
        color: #0d9488;
        text-decoration: none;
        font-weight: 600;
    }

    .bookings-heading h1 {
        margin: 0;
        color: #0f172a;
        font-size: 28px;
        font-weight: 850;
        letter-spacing: -0.5px;
    }

    .bookings-heading p {
        margin: 4px 0 0;
        color: #64748b;
        font-size: 13.5px;
    }

    .btn-explore-glow {
        background: #004d40;
        color: white !important;
        border-radius: 50px;
        padding: 9px 22px;
        font-weight: 700;
        font-size: 13px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: 0.2s;
    }

    .btn-explore-glow:hover {
        background: #00332c;
    }

    .filter-bar-wrap {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin: 25px 0 20px;
        gap: 15px;
        flex-wrap: wrap;
    }

    .tab-pills-group {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }

    .tab-pill-btn {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        padding: 7px 16px;
        border-radius: 50px;
        font-size: 12.5px;
        font-weight: 700;
        color: #475569;
        cursor: pointer;
        transition: 0.2s;
    }

    .tab-pill-btn.active {
        background: #004d40;
        color: white;
        border-color: #004d40;
    }

    .search-booking-input {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 50px;
        padding: 8px 18px 8px 36px;
        font-size: 13px;
        outline: none;
        width: 260px;
    }

    .booking-card-modern {
        display: grid;
        grid-template-columns: 210px 1fr;
        background: #ffffff;
        border-radius: 20px;
        border: 1px solid #edf2f7;
        overflow: hidden;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.02);
        margin-bottom: 18px;
        transition: 0.2s;
    }

    .booking-card-modern:hover {
        border-color: #cbd5e1;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.05);
    }

    .booking-img-wrap {
        position: relative;
        height: 100%;
        min-height: 195px;
    }

    .booking-img-wrap img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .badge-booking-id {
        position: absolute;
        top: 12px;
        left: 12px;
        background: rgba(15, 23, 42, 0.72);
        backdrop-filter: blur(4px);
        color: white;
        font-size: 10.5px;
        font-weight: 800;
        padding: 3px 9px;
        border-radius: 6px;
        letter-spacing: 0.3px;
    }

    .booking-body-modern {
        padding: 18px 22px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .booking-title {
        font-size: 16px;
        font-weight: 800;
        color: #0f172a;
        margin: 4px 0 6px 0;
        line-height: 1.35;
    }

    .status-badge-styled {
        padding: 4px 12px;
        border-radius: 50px;
        font-size: 11px;
        font-weight: 800;
        white-space: nowrap;
    }

    .status-badge-styled.pending {
        background: #854d0e;
        color: white;
    }

    .status-badge-styled.confirmed {
        background: #e6f6f4;
        color: #0d9488;
    }

    .status-badge-styled.completed {
        background: #dcfce7;
        color: #15803d;
        border: 1px solid #bbf7d0;
    }

    .status-badge-styled.cancelled {
        background: #fee2e2;
        color: #dc2626;
    }

    .booking-meta-text {
        font-size: 11.5px;
        color: #64748b;
        margin-bottom: 5px;
    }

    .booking-meta-sub {
        font-size: 11.5px;
        color: #64748b;
    }

    .refund-notice-box {
        margin-top: 10px;
        padding: 10px 14px;
        border-radius: 12px;
        font-size: 12px;
        line-height: 1.5;
    }

    .refund-notice-box.pending {
        background: #fffbeb;
        border: 1px solid #fde68a;
        color: #92400e;
    }

    .refund-notice-box.done {
        background: #ecfdf5;
        border: 1px solid #a7f3d0;
        color: #065f46;
    }

    .refund-notice-box.rejected {
        background: #fef2f2;
        border: 1px solid #fecaca;
        color: #991b1b;
    }

    .booking-price {
        font-size: 17.5px;
        font-weight: 850;
        color: #b91c1c;
    }

    .btn-action-small {
        padding: 6px 14px;
        border-radius: 8px;
        font-size: 11.5px;
        font-weight: 700;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        border: none;
        cursor: pointer;
        transition: 0.2s;
    }

    .btn-action-detail {
        background: #f1f5f9;
        color: #475569;
    }

    .btn-action-detail:hover {
        background: #e2e8f0;
    }

    .btn-action-cancel {
        background: #fee2e2;
        color: #dc2626;
    }

    .btn-action-cancel:hover {
        background: #fca5a5;
    }

    .btn-action-ticket {
        background: #ccfbf1;
        color: #0f766e;
    }

    .btn-action-ticket:hover {
        background: #0d9488;
        color: white;
    }

    .btn-action-review {
        background: #fef3c7;
        color: #92400e;
        border: 1px solid #fde68a;
    }

    .btn-action-review:hover {
        background: #f59e0b;
        color: white;
    }

    .sidebar-widget {
        background: #ffffff;
        border-radius: 20px;
        border: 1px solid #edf2f7;
        padding: 20px;
        margin-bottom: 18px;
    }

    .recommend-item {
        display: flex;
        gap: 12px;
        padding: 10px;
        border-radius: 12px;
        text-decoration: none;
        color: inherit;
        transition: 0.2s;
    }

    .recommend-item:hover {
        background: #f8fafc;
    }

    .recommend-thumb {
        width: 72px;
        height: 56px;
        border-radius: 10px;
        object-fit: cover;
    }

    @media (max-width: 767px) {
        .booking-card-modern {
            grid-template-columns: 1fr;
        }

        .booking-img-wrap {
            height: 180px;
        }
    }
</style>

<main class="bookings-page">
    <div class="container">

        <div class="d-flex justify-content-between align-items-center mb-2">
            <div class="breadcrumb-nav">
                <a href="/profile"><i class="fas fa-arrow-left me-1"></i> Quay lại hồ sơ cá nhân</a>
            </div>
            <div class="breadcrumb-nav">
                <a href="/">Trang chủ</a> &rsaquo; <span>Tour đã đặt</span>
            </div>
        </div>

        <header class="d-flex justify-content-between align-items-end flex-wrap gap-3 mb-3">
            <div class="bookings-heading">
                <h1>Tour Đã Đặt</h1>
                <p>Quản lý toàn bộ các gói tour du lịch bạn đã đăng ký giữ chỗ, theo dõi trạng thái thanh toán và hoàn tiền.</p>
            </div>
            <a href="/tours" class="btn-explore-glow">
                <i class="fas fa-compass"></i> Khám phá thêm tour
            </a>
        </header>

        <!-- THÔNG BÁO KẾT QUẢ THAO TÁC / HOÀN TIỀN -->
        <?php if ($cancelAlert === 'success_refund_pending'): ?>
            <div class="alert alert-warning rounded-4 border-0 shadow-sm mb-3">
                <i class="fas fa-clock me-2"></i>
                <strong>Đã hủy đơn thành công!</strong> Đơn đã thanh toán của bạn đang <b>chờ nhân viên xác nhận hoàn tiền 80% thủ công</b>. Số tiền hoàn chi tiết được hiển thị ngay trên đơn bên dưới.
            </div>
        <?php elseif ($cancelAlert === 'success'): ?>
            <div class="alert alert-success rounded-4 border-0 shadow-sm mb-3">
                <i class="fas fa-check-circle me-2"></i> Đã hủy đơn đặt tour và nhả lại chỗ trống thành công.
            </div>
        <?php elseif ($cancelAlert === 'too_late'): ?>
            <div class="alert alert-danger rounded-4 border-0 shadow-sm mb-3">
                <i class="fas fa-exclamation-triangle me-2"></i> Không thể tự hủy vì đơn đang nằm trong vòng 3 ngày trước ngày khởi hành. Vui lòng liên hệ hỗ trợ để được xem xét.
            </div>
        <?php elseif ($paymentAlert === 'failed'): ?>
            <div class="alert alert-danger rounded-4 border-0 shadow-sm mb-3">
                <i class="fas fa-times-circle me-2"></i> Thanh toán không thành công hoặc đã bị hủy. Chỗ ngồi và mã giảm giá (nếu có) đã được hoàn lại.
            </div>
        <?php endif; ?>

        <?php if ($refundPendingCount > 0 || $refundedCount > 0): ?>
            <div class="alert alert-info rounded-4 border-0 shadow-sm mb-3 d-flex align-items-center justify-content-between flex-wrap gap-2" style="background: #f0fdfa; color: #0f766e; border: 1px solid #99f6e4 !important;">
                <div>
                    <i class="fas fa-money-check-alt me-2"></i>
                    <strong>Thông báo hoàn tiền:</strong>
                    <?php if ($refundPendingCount > 0): ?>
                        Bạn có <b><?= $refundPendingCount ?> đơn đang chờ xác nhận hoàn tiền</b>.
                    <?php endif; ?>
                    <?php if ($refundedCount > 0): ?>
                        Bạn có <b><?= $refundedCount ?> đơn đã được hoàn tiền thành công</b>.
                    <?php endif; ?>
                    Xem chi tiết số tiền hoàn ngay trên thẻ đơn bên dưới.
                </div>
                <button type="button" class="btn btn-sm rounded-pill px-3 fw-bold" style="background: #0d9488; color: #fff;" onclick="filterBookings('cancelled', document.getElementById('tabCancelledBtn'))">
                    Xem đơn đã hủy
                </button>
            </div>
        <?php endif; ?>

        <div class="filter-bar-wrap">
            <div class="tab-pills-group">
                <button type="button" class="tab-pill-btn active" onclick="filterBookings('all', this)">Tất cả (<?= $totalBookings ?>)</button>
                <button type="button" class="tab-pill-btn" onclick="filterBookings('pending', this)">Chờ xác nhận (<?= $pendingCount ?>)</button>
                <button type="button" class="tab-pill-btn" onclick="filterBookings('confirmed', this)">Đã xác nhận (<?= $confirmedCount ?>)</button>
                <button type="button" class="tab-pill-btn" onclick="filterBookings('completed', this)">Đã hoàn thành (<?= $completedCount ?>)</button>
                <button type="button" class="tab-pill-btn" id="tabCancelledBtn" onclick="filterBookings('cancelled', this)">Đã hủy (<?= $cancelledCount ?>)</button>
            </div>

            <div style="position: relative;">
                <i class="fas fa-search" style="position: absolute; left: 14px; top: 11px; color: #94a3b8; font-size: 12px;"></i>
                <input type="text" id="searchBookingInput" class="search-booking-input" placeholder="Tìm mã đơn hoặc tên tour..." onkeyup="searchBookings()">
            </div>
        </div>

        <div class="row g-4 align-items-start">
            <section class="col-lg-8">
                <?php if (!empty($bookings)): ?>
                    <div id="bookingListContainer">
                        <?php foreach ($bookings as $b): ?>
                            <?php
                            $bId        = trim((string)($b['id'] ?? $b['madattour'] ?? ''));
                            $tourTitle  = $b['tour_title'] ?? $b['tentour'] ?? '';
                            $dest       = $b['destination'] ?? $b['diemden'] ?? 'Việt Nam';
                            $img        = !empty($b['cover_image']) ? $b['cover_image'] : (!empty($b['anhbia']) ? $b['anhbia'] : 'https://images.unsplash.com/photo-1528127269322-539801943592?w=800');

                            $cardInfo    = getBookingCardInfo($b, $todayStr);
                            $statusGroup = $cardInfo['status'];
                            $rawStatus   = $cardInfo['raw_status'];
                            $statusLabel = $cardInfo['label'];
                            $startDate   = $cardInfo['start_date'];

                            $totalPrice  = (float)($b['total_price'] ?? 0);
                            $payStatus   = strtolower((string)($b['payment_status'] ?? 'unpaid'));
                            $isPaid      = ($payStatus === 'paid');
                            $isRefundPending = ($payStatus === 'refund_pending');
                            $isRefunded  = ($payStatus === 'refunded');

                            $refundPercent = (int)($b['refund_percent'] ?? ($rawStatus === 'CONG_TY_HUY' ? 100 : 80));
                            $refundAmount  = (float)($b['refund_amount'] ?? round($totalPrice * $refundPercent / 100));
                            $compVoucher   = trim((string)($b['compensation_voucher'] ?? ''));
                            $cancelReqSt   = $b['cancellation_request_status'] ?? null;

                            $canCancelRow = in_array($statusGroup, ['pending', 'confirmed'], true)
                                && (new DateTimeImmutable($startDate) >= (new DateTimeImmutable($todayStr))->modify('+3 days'));

                            if ($isRefunded) {
                                $payText  = "Đã hoàn tiền ({$refundPercent}%)";
                                $payColor = '#047857';
                            } elseif ($isRefundPending) {
                                $payText  = "Đang chờ xác nhận hoàn tiền ({$refundPercent}%)";
                                $payColor = '#d97706';
                            } elseif ($isPaid) {
                                $payText  = 'Đã thanh toán';
                                $payColor = '#0d9488';
                            } else {
                                $payText  = 'Chưa thanh toán';
                                $payColor = '#b91c1c';
                            }
                            ?>
                            <article class="booking-card-modern" data-status="<?= $statusGroup ?>" data-keyword="<?= htmlspecialchars(strtolower($bId . ' ' . $tourTitle), ENT_QUOTES, 'UTF-8') ?>">
                                <div class="booking-img-wrap">
                                    <span class="badge-booking-id">#<?= htmlspecialchars($bId, ENT_QUOTES, 'UTF-8') ?></span>
                                    <img src="<?= htmlspecialchars($img, ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($tourTitle, ENT_QUOTES, 'UTF-8') ?>" onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1528127269322-539801943592?w=800'">
                                </div>

                                <div class="booking-body-modern">
                                    <div>
                                        <div class="d-flex justify-content-between align-items-start gap-2">
                                            <span class="text-muted small fw-bold" style="font-size: 11px;">
                                                <i class="fas fa-map-marker-alt text-teal me-1" style="color: #0d9488;"></i><?= htmlspecialchars($dest, ENT_QUOTES, 'UTF-8') ?>
                                            </span>
                                            <span class="status-badge-styled <?= $statusGroup ?>">
                                                <?= htmlspecialchars($statusLabel, ENT_QUOTES, 'UTF-8') ?>
                                            </span>
                                        </div>

                                        <h3 class="booking-title"><?= htmlspecialchars($tourTitle, ENT_QUOTES, 'UTF-8') ?></h3>

                                        <div class="booking-meta-text">
                                            <span><i class="fas fa-users me-1"></i> <?= (int)($b['quantity'] ?? 1) ?> khách (<?= (int)($b['adults'] ?? 1) ?> Lớn, <?= (int)($b['children'] ?? 0) ?> Trẻ)</span>
                                            <span class="mx-2">•</span>
                                            <span><i class="far fa-calendar-alt me-1"></i> Khởi hành: <?= date('d/m/Y', strtotime($startDate)) ?></span>
                                        </div>

                                        <div class="booking-meta-sub">
                                            Phương thức: <strong><?= htmlspecialchars(strtoupper($b['payment_method'] ?? 'OFFICE'), ENT_QUOTES, 'UTF-8') ?></strong>
                                            • Thanh toán: <strong style="color: <?= $payColor ?>;"><?= htmlspecialchars($payText, ENT_QUOTES, 'UTF-8') ?></strong>
                                        </div>

                                        <!-- THÔNG BÁO HOÀN TIỀN HIỂN THỊ TRỰC TIẾP TRÊN ĐƠN -->
                                        <?php if ($statusGroup === 'cancelled' && $isRefundPending): ?>
                                            <div class="refund-notice-box pending">
                                                <div><i class="fas fa-hourglass-half me-1"></i> <strong>Đang chờ Admin xác nhận hoàn tiền thủ công</strong></div>
                                                <div>
                                                    Mức hoàn: <b><?= $refundPercent ?>% của <?= number_format($totalPrice, 0, ',', '.') ?>đ = <?= number_format($refundAmount, 0, ',', '.') ?>đ</b>
                                                    <?= $rawStatus === 'CONG_TY_HUY' ? ' (Do công ty hủy chuyến)' : ' (Khách hủy trước 3 ngày)' ?>.
                                                </div>
                                                <?php if ($compVoucher !== ''): ?>
                                                    <div class="mt-1">Voucher đền bù 20%: <code class="fw-bold bg-white px-2 py-1 rounded border"><?= htmlspecialchars($compVoucher, ENT_QUOTES, 'UTF-8') ?></code></div>
                                                <?php endif; ?>
                                            </div>
                                        <?php elseif ($statusGroup === 'cancelled' && $isRefunded): ?>
                                            <div class="refund-notice-box done">
                                                <div><i class="fas fa-check-circle me-1"></i> <strong>Đã hoàn tiền thành công</strong></div>
                                                <div>
                                                    Số tiền đã hoàn: <b><?= $refundPercent ?>% của <?= number_format($totalPrice, 0, ',', '.') ?>đ = <?= number_format($refundAmount, 0, ',', '.') ?>đ</b> về tài khoản/ví của bạn.
                                                </div>
                                                <?php if ($compVoucher !== ''): ?>
                                                    <div class="mt-1">Voucher đền bù 20%: <code class="fw-bold bg-white px-2 py-1 rounded border"><?= htmlspecialchars($compVoucher, ENT_QUOTES, 'UTF-8') ?></code></div>
                                                <?php endif; ?>
                                            </div>
                                        <?php elseif ($statusGroup === 'cancelled'): ?>
                                            <div class="refund-notice-box rejected" style="background: #f8fafc; border-color: #e2e8f0; color: #475569;">
                                                <i class="fas fa-info-circle me-1"></i> Đơn chưa thanh toán nên không phát sinh khoản hoàn tiền.
                                            </div>
                                        <?php elseif ($cancelReqSt === 'rejected'): ?>
                                            <div class="refund-notice-box rejected">
                                                <i class="fas fa-exclamation-circle me-1"></i> Yêu cầu hủy đơn đã bị từ chối. Chuyến đi vẫn giữ hiệu lực bình thường.
                                            </div>
                                        <?php endif; ?>
                                    </div>

                                    <div class="d-flex justify-content-between align-items-end pt-3 border-top mt-3 flex-wrap gap-2">
                                        <div>
                                            <span class="text-muted d-block" style="font-size: 11px;">Tổng thanh toán:</span>
                                            <div class="booking-price"><?= number_format($totalPrice, 0, ',', '.') ?>đ</div>
                                        </div>

                                        <div class="d-flex gap-2 flex-wrap">
                                            <a href="/tour/success/<?= rawurlencode($bId) ?>" class="btn-action-small btn-action-detail">
                                                <i class="fas fa-eye"></i> Chi tiết đơn
                                            </a>

                                            <?php if ($statusGroup === 'completed'): ?>
                                                <a href="/tour/success/<?= rawurlencode($bId) ?>" class="btn-action-small btn-action-review">
                                                    <i class="fas fa-star text-warning"></i> Đánh giá
                                                </a>
                                            <?php elseif ($statusGroup === 'confirmed'): ?>
                                                <a href="/tour/success/<?= rawurlencode($bId) ?>" class="btn-action-small btn-action-ticket">
                                                    <i class="fas fa-ticket-alt"></i> Vé điện tử
                                                </a>
                                            <?php endif; ?>

                                            <?php if ($canCancelRow): ?>
                                                <form action="/tour/cancel" method="POST"
                                                    onsubmit="return confirm('Xác nhận hủy đơn #<?= htmlspecialchars($bId, ENT_QUOTES, 'UTF-8') ?>?\n<?= $isPaid ? "Vì đã thanh toán, bạn sẽ được ghi nhận hoàn 80% của " . number_format($totalPrice, 0, ',', '.') . "đ = " . number_format(round($totalPrice * 0.8), 0, ',', '.') . "đ và chờ Admin xác nhận chuyển khoản." : "Đơn chưa thanh toán sẽ được hủy ngay và nhả chỗ." ?>');"
                                                    style="margin: 0;">
                                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token ?? '', ENT_QUOTES, 'UTF-8') ?>">
                                                    <input type="hidden" name="booking_id" value="<?= htmlspecialchars($bId, ENT_QUOTES, 'UTF-8') ?>">
                                                    <button type="submit" class="btn-action-small btn-action-cancel">
                                                        <i class="fas fa-times"></i> Hủy đặt chỗ
                                                    </button>
                                                </form>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="text-center py-5 bg-white rounded-4 border p-5">
                        <i class="fas fa-suitcase-rolling fa-3x text-muted mb-3"></i>
                        <h4 class="fw-bold text-dark">Bạn chưa đặt tour du lịch nào</h4>
                        <p class="text-muted small mb-3">Hãy chọn cho mình một chuyến hành trình thú vị ngay hôm nay!</p>
                        <a href="/tours" class="btn-explore-glow">Khám phá danh sách tour</a>
                    </div>
                <?php endif; ?>
            </section>

            <aside class="col-lg-4">
                <div class="sidebar-widget">
                    <h5 class="fw-bold text-dark mb-1 d-flex align-items-center" style="font-size: 15px;">
                        <i class="fas fa-magic me-2" style="color: #0d9488;"></i> Gợi Ý Cho Bạn
                    </h5>
                    <p class="text-muted small mb-3" style="font-size: 11.5px;">Các hành trình hấp dẫn được yêu thích nhất</p>

                    <a href="/tours" class="recommend-item">
                        <img class="recommend-thumb" src="https://latravel.com.vn/wp-content/uploads/2024/11/4-14-1024x768.png" alt="Tour">
                        <div>
                            <span class="badge bg-light text-primary border" style="font-size: 9px;">Miền Bắc</span>
                            <h6 class="fw-bold text-dark mb-1" style="font-size: 12.5px;">Sa Pa – Đỉnh Fansipan 3N2Đ</h6>
                            <span class="text-danger fw-bold" style="font-size: 12.5px;">3.450.000đ</span>
                        </div>
                    </a>

                    <a href="/tours" class="recommend-item">
                        <img class="recommend-thumb" src="https://images.unsplash.com/photo-1559592413-7cec4d0cae2b?w=300" alt="Tour">
                        <div>
                            <span class="badge bg-light text-primary border" style="font-size: 9px;">Miền Trung</span>
                            <h6 class="fw-bold text-dark mb-1" style="font-size: 12.5px;">Đà Nẵng – Hội An 3N2Đ</h6>
                            <span class="text-danger fw-bold" style="font-size: 12.5px;">4.290.000đ</span>
                        </div>
                    </a>
                </div>

                <div class="sidebar-widget" style="background: #f0fdfa; border-color: #ccfbf1;">
                    <div class="d-flex align-items-center gap-3 mb-2">
                        <div style="width: 38px; height: 38px; border-radius: 50%; background: #004d40; color: white; display: flex; align-items: center; justify-content: center; font-size: 16px;">
                            <i class="fas fa-headset"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold text-dark mb-0" style="font-size: 13px;">Cần đổi lịch hoặc hỗ trợ hoàn tiền?</h6>
                            <small class="text-muted" style="font-size: 10.5px;">Hỗ trợ trực tuyến 08:00 – 22:00</small>
                        </div>
                    </div>
                    <a href="/contact" class="btn btn-sm w-100 mt-2" style="background: white; border: 1px solid #cbd5e1; font-weight: 700; font-size: 12px; color: #334155; border-radius: 8px;">
                        <i class="far fa-comment-dots me-1"></i> Liên hệ nhân viên tư vấn
                    </a>
                </div>
            </aside>
        </div>
    </div>
</main>

<script>
    let currentFilter = 'all';

    function filterBookings(status, btnElement) {
        currentFilter = status;
        document.querySelectorAll('.tab-pill-btn').forEach(btn => btn.classList.remove('active'));
        if (btnElement) btnElement.classList.add('active');
        applyFilters();
    }

    function searchBookings() {
        applyFilters();
    }

    function applyFilters() {
        const query = document.getElementById('searchBookingInput').value.toLowerCase().trim();
        const cards = document.querySelectorAll('.booking-card-modern');

        cards.forEach(card => {
            const cardStatus = card.dataset.status;
            const cardKeyword = card.dataset.keyword || '';

            const matchTab = (currentFilter === 'all' || cardStatus === currentFilter);
            const matchSearch = (query === '' || cardKeyword.includes(query));

            card.style.display = (matchTab && matchSearch) ? 'grid' : 'none';
        });
    }
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>