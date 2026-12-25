<?php
$bId           = $booking['id'] ?? $booking['madattour'] ?? $booking['MaDatTour'] ?? '';
$tourTitle     = $booking['tour_title'] ?? $booking['tentour'] ?? $booking['TenTour'] ?? '';
$contactName   = $booking['contact_name'] ?? $booking['tennguoilienhe'] ?? $booking['TenNguoiLienHe'] ?? '';
$email         = $booking['contact_email'] ?? $booking['emaillienhe'] ?? $booking['EmailLienHe'] ?? '';
$phone         = $booking['contact_phone'] ?? $booking['sdtlienhe'] ?? $booking['SDTLienHe'] ?? '';
$payMethodRaw  = strtolower(trim((string)($booking['payment_method'] ?? $booking['phuongthucthanhtoan'] ?? $booking['PhuongThucThanhToan'] ?? '')));
$statusRaw     = strtoupper(trim((string)($booking['status'] ?? $booking['trangthaidon'] ?? $booking['TrangThaiDon'] ?? '')));
$payStatusRaw  = strtoupper(trim((string)($booking['payment_status'] ?? $booking['trangthaithanhtoan'] ?? $booking['TrangThaiThanhToan'] ?? '')));
$totalPrice    = (float)($booking['total_price'] ?? $booking['tongtien'] ?? $booking['TongTien'] ?? 0);
$totalQty      = (int)($booking['quantity'] ?? $booking['tongsokhach'] ?? 1);
$numAdults     = (int)($booking['adults'] ?? $booking['songuoilon'] ?? 1);
$numChildren   = (int)($booking['children'] ?? $booking['sotreem'] ?? 0);
$coverImage    = $booking['cover_image'] ?? $booking['anhbia'] ?? '';
$destination   = $booking['destination'] ?? $booking['diemden'] ?? '';
$startCity     = trim((string)($booking['diem_khoi_hanh'] ?? ''));
$pickupAddress = trim((string)($booking['pickup_address'] ?? $booking['diemdon'] ?? ''));
$specialNote   = trim((string)($booking['special_requests'] ?? $booking['yeucaudacbiet'] ?? ''));
$promoCode     = trim((string)($booking['promo_code'] ?? ''));
$invoiceNumber = trim((string)($booking['invoice_number'] ?? ''));
$transactionId = trim((string)($booking['transaction_id'] ?? ''));
$createdAt     = $booking['created_at'] ?? $booking['ngaydat'] ?? date('Y-m-d H:i:s');
$startDate     = !empty($booking['start_date']) ? date('d/m/Y', strtotime($booking['start_date'])) : '';
$endDate       = !empty($booking['end_date']) ? date('d/m/Y', strtotime($booking['end_date'])) : '';
$adultPrice    = (float)($booking['adult_price'] ?? 0);
$childPrice    = (float)($booking['child_price'] ?? 0);

if ($pickupAddress === '') {
    $pickupAddress = $startCity !== '' ? "Điểm tập trung tại {$startCity}" : 'Điểm đón chính / Sân bay';
}

// Việt hóa nhãn trạng thái đơn
$statusLabel = match ($statusRaw) {
    'CHO_XAC_NHAN', 'PENDING'   => 'Chờ xác nhận',
    'DA_XAC_NHAN', 'CONFIRMED'  => 'Đã xác nhận',
    'YEU_CAU_HUY'               => 'Khách yêu cầu hủy',
    'TU_CHOI_HUY'               => 'Từ chối yêu cầu hủy',
    'DA_HUY', 'CANCELLED'       => 'Khách đã hủy',
    'CONG_TY_HUY'               => 'Công ty hủy',
    default                     => $statusRaw
};

$statusClass = in_array($statusRaw, ['DA_XAC_NHAN', 'CONFIRMED', 'TU_CHOI_HUY'], true)
    ? 'approved'
    : (in_array($statusRaw, ['DA_HUY', 'CONG_TY_HUY', 'CANCELLED'], true) ? 'cancelled' : '');

// Việt hóa phương thức thanh toán
$payMethodLabel = match ($payMethodRaw) {
    'office' => 'Thanh toán tại văn phòng',
    'vnpay'  => 'Thanh toán trực tuyến VNPAY',
    'momo'   => 'Ví điện tử MoMo',
    'paypal' => 'PayPal (Quốc tế)',
    default  => strtoupper($payMethodRaw)
};

// Nhãn trạng thái thanh toán
$isPaid = in_array($payStatusRaw, ['DA_THANH_TOAN', 'PAID'], true);
if ($isPaid) {
    $payStatusLabel = '✓ ĐÃ THANH TOÁN';
    $payStatusColor = '#10b981';
} elseif ($payStatusRaw === 'CHO_HOAN_TIEN') {
    $payStatusLabel = '⏳ CHỜ HOÀN TIỀN';
    $payStatusColor = '#d97706';
} elseif (in_array($payStatusRaw, ['DA_HOAN_TIEN', 'HOAN_TIEN_80%', 'HOAN_TIEN_100%'], true)) {
    $payStatusLabel = '✓ ĐÃ HOÀN TIỀN';
    $payStatusColor = '#0d9488';
} else {
    $payStatusLabel = '⚠ CHƯA THANH TOÁN';
    $payStatusColor = '#f43f5e';
}

// Nếu câu query cũ chưa có giá từng người, tự ước tính chia tỷ lệ
if ($adultPrice <= 0 && $totalPrice > 0) {
    $adultPrice = round($totalPrice / max(1, ($numAdults + ($numChildren * 0.7))));
    $childPrice = round($adultPrice * 0.7);
}

$adultSubtotal = $numAdults * $adultPrice;
$childSubtotal = $numChildren * $childPrice;
$rawTotal = $adultSubtotal + $childSubtotal;
$discountAmount = max(0, $rawTotal - $totalPrice);
?>

<style>
    .invoice-detail-wrap {
        max-width: 1120px;
        margin: 0 auto;
        background: #fff;
        border-radius: 24px;
        overflow: hidden;
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.04);
        border: 1px solid #e2e8f0;
        font-family: 'Be Vietnam Pro', sans-serif;
    }

    .article-header {
        padding: 36px 44px 26px;
        border-bottom: 1px solid #f1f5f9;
        background: linear-gradient(180deg, #f0fdfa 0%, #ffffff 100%);
    }

    .cat-tag {
        display: inline-block;
        background: #ffffff;
        color: #0d9488;
        border: 1px solid #a7f3d0;
        padding: 6px 16px;
        border-radius: 50px;
        font-weight: 800;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 12px;
    }

    .article-header h1 {
        font-size: 25px;
        font-weight: 900;
        line-height: 1.3;
        margin-bottom: 16px;
        color: #0f172a;
    }

    .meta-pills {
        display: flex;
        gap: 10px;
        align-items: center;
        flex-wrap: wrap;
    }

    .meta-pill {
        display: flex;
        align-items: center;
        gap: 7px;
        background: #ffffff;
        padding: 7px 15px;
        border-radius: 50px;
        font-size: 13px;
        color: #475569;
        font-weight: 600;
        border: 1px solid #e2e8f0;
    }

    .status-badge {
        background: #fff7ed;
        color: #ea580c;
        border-color: #fed7aa;
    }

    .status-badge.approved {
        background: #ecfdf5;
        color: #10b981;
        border-color: #a7f3d0;
    }

    .status-badge.cancelled {
        background: #fef2f2;
        color: #ef4444;
        border-color: #fecaca;
    }

    .article-body {
        padding: 34px 44px;
        display: grid;
        grid-template-columns: 1.35fr 0.85fr;
        gap: 36px;
        align-items: start;
    }

    .info-card-block {
        background: #f8fafc;
        border-radius: 18px;
        padding: 20px 22px;
        border: 1px solid #e2e8f0;
        margin-bottom: 26px;
    }

    .info-card-block p {
        margin-bottom: 10px;
        font-size: 13.5px;
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 16px;
    }

    .info-card-block p span {
        color: #64748b;
        white-space: nowrap;
    }

    .info-card-block p strong {
        color: #0f172a;
        text-align: right;
    }

    .info-card-block p:last-child {
        margin-bottom: 0;
    }

    .invoice-table-v5 {
        width: 100%;
        border-collapse: collapse;
        margin-top: 12px;
        background: #ffffff;
        border-radius: 16px;
        overflow: hidden;
        border: 1px solid #e2e8f0;
    }

    .invoice-table-v5 th {
        background: #f1f5f9;
        padding: 12px 16px;
        font-size: 11.5px;
        text-transform: uppercase;
        color: #64748b;
        font-weight: 800;
    }

    .invoice-table-v5 td {
        padding: 14px 16px;
        border-top: 1px solid #f1f5f9;
        font-size: 13.5px;
    }

    .visual-assets {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    .main-img {
        width: 100%;
        height: 215px;
        border-radius: 18px;
        object-fit: cover;
        border: 1px solid #e2e8f0;
    }

    .admin-footer-bar {
        background: #1e293b;
        padding: 22px 44px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
    }

    .btn-base {
        padding: 10px 22px;
        border-radius: 50px;
        font-weight: 800;
        cursor: pointer;
        border: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        text-decoration: none;
        transition: 0.25s;
        font-size: 13px;
    }

    .btn-approve {
        background: #10b981;
        color: white;
    }

    .btn-print {
        background: #0d9488;
        color: white;
    }

    .btn-back {
        background: rgba(255, 255, 255, 0.15);
        color: white;
    }

    .btn-base:hover {
        transform: translateY(-2px);
        opacity: 0.95;
        color: white;
    }

    @media (max-width: 991px) {
        .article-body {
            grid-template-columns: 1fr;
        }
    }

    @media print {
        body {
            padding: 0 !important;
            background: #fff !important;
        }

        .admin-main {
            margin-left: 0 !important;
        }

        .page-content {
            padding: 0 !important;
        }

        .invoice-detail-wrap {
            margin: 0 !important;
            border: none !important;
            box-shadow: none !important;
        }

        .admin-footer-bar,
        .admin-sidebar,
        .admin-top-header,
        .page-title-box {
            display: none !important;
        }

        .article-header {
            padding: 20px 0 !important;
            background: transparent !important;
        }

        .article-body {
            padding: 20px 0 !important;
        }
    }
</style>

<div class="invoice-detail-wrap">
    <header class="article-header">
        <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
            <span class="cat-tag mb-0"><i class="fas fa-file-invoice me-1"></i> Phiếu Xác Nhận Đặt Tour #<?= htmlspecialchars($bId) ?></span>
            <?php if ($invoiceNumber !== ''): ?>
                <span class="cat-tag mb-0" style="background:#f8fafc; color:#475569; border-color:#cbd5e1;">
                    Số HĐ: <?= htmlspecialchars($invoiceNumber) ?>
                </span>
            <?php endif; ?>
        </div>
        <h1><?= htmlspecialchars($tourTitle) ?></h1>

        <div class="meta-pills">
            <div class="meta-pill">
                <i class="far fa-user" style="color: #0d9488;"></i>
                <span>Khách đặt: <strong><?= htmlspecialchars($contactName) ?></strong></span>
            </div>
            <div class="meta-pill">
                <i class="far fa-calendar-alt"></i>
                Ngày đặt: <?= date('d/m/Y H:i', strtotime($createdAt)) ?>
            </div>
            <div class="meta-pill status-badge <?= $statusClass ?>">
                <i class="fas <?= $statusClass === 'approved' ? 'fa-check-circle' : ($statusClass === 'cancelled' ? 'fa-times-circle' : 'fa-clock') ?>"></i>
                <?= htmlspecialchars($statusLabel) ?>
            </div>
        </div>
    </header>

    <div class="article-body">
        <!-- CỘT TRÁI: THÔNG TIN CHI TIẾT & BẢNG GIÁ ĐẦY ĐỦ -->
        <div class="content-left">
            <h4 style="font-weight: 800; color: #0f172a; margin-bottom: 14px; font-size: 15.5px;">
                <i class="fas fa-id-card me-1" style="color: #0d9488;"></i> Thông Tin Khách Hàng &amp; Chuyến Đi
            </h4>

            <div class="info-card-block">
                <p><span>Họ và tên:</span> <strong><?= htmlspecialchars($contactName) ?></strong></p>
                <p><span>Email liên hệ:</span> <strong><?= htmlspecialchars($email) ?></strong></p>
                <p><span>Số điện thoại:</span> <strong><?= htmlspecialchars($phone) ?></strong></p>

                <?php if ($startDate && $endDate): ?>
                    <p style="border-top: 1px dashed #cbd5e1; padding-top: 10px;">
                        <span>Đợt khởi hành:</span>
                        <strong style="color: #0d9488;"><?= $startDate ?> ➔ <?= $endDate ?></strong>
                    </p>
                <?php endif; ?>

                <?php if ($startCity !== ''): ?>
                    <p>
                        <span>Khởi hành từ:</span>
                        <strong><?= htmlspecialchars($startCity) ?></strong>
                    </p>
                <?php endif; ?>

                <p>
                    <span>Điểm hẹn đón khách:</span>
                    <strong style="color: #0d9488;">
                        <i class="fas fa-map-marker-alt me-1"></i><?= htmlspecialchars($pickupAddress) ?>
                    </strong>
                </p>

                <?php if ($specialNote !== ''): ?>
                    <p>
                        <span>Yêu cầu / Ghi chú:</span>
                        <strong style="color: #c2410c;"><?= htmlspecialchars($specialNote) ?></strong>
                    </p>
                <?php endif; ?>

                <p style="border-top: 1px dashed #cbd5e1; padding-top: 10px;">
                    <span>Phương thức thanh toán:</span>
                    <strong style="color: #0d9488;"><?= htmlspecialchars($payMethodLabel) ?></strong>
                </p>

                <?php if ($transactionId !== ''): ?>
                    <p>
                        <span>Mã giao dịch:</span>
                        <strong><?= htmlspecialchars($transactionId) ?></strong>
                    </p>
                <?php endif; ?>

                <p>
                    <span>Trạng thái thanh toán:</span>
                    <strong style="color: <?= $payStatusColor ?>;">
                        <?= htmlspecialchars($payStatusLabel) ?>
                    </strong>
                </p>
            </div>

            <!-- BẢNG CHI TIẾT HÓA ĐƠN 4 CỘT TÀI CHÍNH -->
            <h4 style="font-weight: 800; color: #0f172a; margin-bottom: 12px; font-size: 15.5px;">
                <i class="fas fa-receipt me-1" style="color: #0d9488;"></i> Chi Tiết Hóa Đơn Dịch Vụ
            </h4>

            <table class="invoice-table-v5">
                <thead>
                    <tr>
                        <th style="width: 40%;">Khoản mục</th>
                        <th style="text-align: center; width: 15%;">Số lượng</th>
                        <th style="text-align: right; width: 22%;">Đơn giá</th>
                        <th style="text-align: right; width: 23%;">Thành tiền</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong>Vé Người lớn</strong></td>
                        <td style="text-align: center;"><?= $numAdults ?></td>
                        <td style="text-align: right;"><?= number_format($adultPrice, 0, ',', '.') ?>đ</td>
                        <td style="text-align: right; font-weight: 700;"><?= number_format($adultSubtotal, 0, ',', '.') ?>đ</td>
                    </tr>

                    <?php if ($numChildren > 0): ?>
                        <tr>
                            <td><strong>Vé Trẻ em (2 - 11 tuổi)</strong></td>
                            <td style="text-align: center;"><?= $numChildren ?></td>
                            <td style="text-align: right;"><?= number_format($childPrice, 0, ',', '.') ?>đ</td>
                            <td style="text-align: right; font-weight: 700;"><?= number_format($childSubtotal, 0, ',', '.') ?>đ</td>
                        </tr>
                    <?php endif; ?>

                    <?php if ($discountAmount > 0): ?>
                        <tr style="background: #f0fdfa; color: #0d9488;">
                            <td colspan="3">
                                <strong>Khuyến mãi voucher<?= $promoCode !== '' ? ' (' . htmlspecialchars($promoCode) . ')' : '' ?>:</strong>
                            </td>
                            <td style="text-align: right; font-weight: 700;">-<?= number_format($discountAmount, 0, ',', '.') ?>đ</td>
                        </tr>
                    <?php endif; ?>

                    <tr style="background: #ffffff; border-top: 2px solid #0d9488;">
                        <td colspan="2" style="font-weight: 800; font-size: 14.5px; color: #0f172a;">
                            TỔNG THANH TOÁN (<?= $totalQty ?> KHÁCH):
                        </td>
                        <td colspan="2" style="text-align: right; font-weight: 900; font-size: 19px; color: #f43f5e;">
                            <?= number_format($totalPrice, 0, ',', '.') ?> VND
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- CỘT PHẢI: ẢNH TOUR & ĐỊA DANH + ĐIỂM ĐÓN -->
        <div class="visual-assets">
            <strong style="color: #0f172a; font-size: 15px;">
                <i class="fas fa-map-marked-alt me-1" style="color: #0d9488;"></i> Tour Du Lịch Đã Đặt
            </strong>

            <?php if ($coverImage): ?>
                <img src="<?= htmlspecialchars($coverImage) ?>" class="main-img" alt="Tour Cover">
            <?php endif; ?>

            <div style="border-radius: 18px; border: 1px solid #e2e8f0; padding: 20px; background: #f8fafc;">
                <span style="display: block; color: #64748b; font-size: 11.5px; margin-bottom: 4px; text-transform: uppercase; font-weight: 700;">Điểm đến hành trình</span>
                <strong style="color: #0f172a; font-size: 15.5px; line-height: 1.4; display: block; margin-bottom: 14px;"><?= htmlspecialchars($destination) ?></strong>

                <span style="display: block; color: #64748b; font-size: 11.5px; margin-bottom: 4px; text-transform: uppercase; font-weight: 700;">Điểm đón khách đã chọn</span>
                <strong style="color: #0d9488; font-size: 13.5px; line-height: 1.45; display: block;">
                    <i class="fas fa-map-pin me-1"></i><?= htmlspecialchars($pickupAddress) ?>
                </strong>
            </div>
        </div>
    </div>

    <!-- FOOTER BAR CÓ NÚT IN VÀ THAO TÁC -->
    <footer class="admin-footer-bar">
        <div class="d-flex gap-3 align-items-center flex-wrap">
            <?php if (in_array($statusRaw, ['CHO_XAC_NHAN', 'PENDING'], true)): ?>
                <form action="/admin/bookings/confirm/<?= htmlspecialchars($bId) ?>" method="POST">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token ?? '', ENT_QUOTES, 'UTF-8') ?>">
                    <button type="submit" class="btn-base btn-approve"><i class="fas fa-check"></i> Xác Nhận Đơn Này</button>
                </form>
            <?php endif; ?>

            <?php if (in_array($statusRaw, ['DA_XAC_NHAN', 'CONFIRMED'], true) && !$isPaid): ?>
                <form action="/admin/bookings/mark-paid/<?= htmlspecialchars($bId) ?>" method="POST" onsubmit="return confirm('Xác nhận đã nhận đủ tiền mặt từ khách?');">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token ?? '', ENT_QUOTES, 'UTF-8') ?>">
                    <button type="submit" class="btn-base btn-approve"><i class="fas fa-money-bill-wave"></i> Thu Tiền Mặt</button>
                </form>
            <?php endif; ?>

            <button onclick="window.print()" class="btn-base btn-print">
                <i class="fas fa-print"></i> In Hóa Đơn (PDF)
            </button>
        </div>

        <a href="/admin/bookings" class="btn-base btn-back">
            <i class="fas fa-arrow-left"></i> Quay Lại
        </a>
    </footer>
</div>