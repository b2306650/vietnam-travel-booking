<style>
    .booking-container-v6 {
        background: #fff;
        border-radius: 24px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.03);
        border: 1px solid rgba(226, 232, 240, 0.8);
        overflow: hidden;
    }

    .booking-header-v6 {
        padding: 30px 35px 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: #fff;
    }

    .booking-header-v6 h3 {
        font-size: 22px;
        font-weight: 850;
        color: #0f172a;
        margin: 0 0 4px 0;
    }

    .booking-header-v6 p {
        font-size: 13.5px;
        color: #64748b;
        margin: 0;
    }

    .filter-tabs-wrapper {
        display: flex;
        gap: 8px;
        padding: 0 35px 15px;
        border-bottom: 1px solid #f1f5f9;
        overflow-x: auto;
    }

    .filter-tab-btn {
        background: transparent;
        border: none;
        padding: 10px 18px;
        border-radius: 50px;
        font-size: 13.5px;
        font-weight: 700;
        color: #64748b;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: 0.2s;
        white-space: nowrap;
    }

    .filter-tab-btn:hover {
        background: #f8fafc;
        color: #0f172a;
    }

    .filter-tab-btn.active {
        background: #f0fdfa;
        color: #0d9488;
        border: 1.5px solid #a7f3d0;
    }

    .tab-badge-count {
        background: #e2e8f0;
        color: #475569;
        padding: 2px 8px;
        border-radius: 50px;
        font-size: 11.5px;
        font-weight: 800;
    }

    .filter-tab-btn.active .tab-badge-count {
        background: #0d9488;
        color: white;
    }

    .tab-badge-count.urgent {
        background: #fee2e2;
        color: #ef4444;
    }

    .filter-toolbar-v6 {
        padding: 15px 35px;
        background: #f8fafc;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        border-bottom: 1px solid #f1f5f9;
        flex-wrap: wrap;
    }

    .search-input-v6 {
        background: #fff;
        border: 1px solid #cbd5e1;
        padding: 9px 18px;
        border-radius: 50px;
        font-size: 13px;
        outline: none;
        width: 280px;
        transition: 0.3s;
    }

    .search-input-v6:focus {
        border-color: #0d9488;
        box-shadow: 0 0 0 3px rgba(13, 148, 136, 0.1);
    }

    .select-payment-filter {
        background: #fff;
        border: 1px solid #cbd5e1;
        padding: 8px 16px;
        border-radius: 50px;
        font-size: 13px;
        font-weight: 600;
        color: #334155;
        outline: none;
        cursor: pointer;
    }

    .table-v6 {
        width: 100%;
        border-collapse: collapse;
    }

    .table-v6 thead {
        background: #ffffff;
    }

    .table-v6 th {
        padding: 16px 20px;
        text-align: left;
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #94a3b8;
        font-weight: 800;
        border-bottom: 1px solid #e2e8f0;
    }

    .table-v6 tr {
        transition: all 0.2s ease;
        border-bottom: 1px solid #f1f5f9;
    }

    .table-v6 tbody tr:hover {
        background: #fcfdfe;
        box-shadow: inset 4px 0 0 #0d9488;
    }

    .table-v6 td {
        padding: 18px 20px;
        vertical-align: middle;
        font-size: 13.5px;
    }

    .badge-v6 {
        display: inline-block;
        padding: 5px 12px;
        border-radius: 50px;
        font-size: 11px;
        font-weight: 700;
    }

    .badge-pending {
        background: #fff7ed;
        color: #ea580c;
        border: 1px solid #fed7aa;
    }

    .badge-approved {
        background: #ecfdf5;
        color: #10b981;
        border: 1px solid #a7f3d0;
    }

    .badge-cancelled {
        background: #fef2f2;
        color: #ef4444;
        border: 1px solid #fecaca;
    }

    .badge-sub {
        font-size: 10.5px;
        padding: 3px 8px;
        border-radius: 6px;
        text-transform: uppercase;
        font-weight: 700;
        background: #f1f5f9;
        color: #475569;
    }

    .refund-formula-pill {
        margin-top: 6px;
        padding: 5px 10px;
        border-radius: 10px;
        font-size: 11.5px;
        font-weight: 700;
        display: inline-block;
    }

    .refund-formula-pill.waiting {
        background: #fffbeb;
        color: #b45309;
        border: 1px solid #fde68a;
    }

    .refund-formula-pill.done {
        background: #ecfdf5;
        color: #047857;
        border: 1px solid #a7f3d0;
    }

    .action-stack-v6 {
        display: flex;
        align-items: center;
        gap: 8px;
        justify-content: flex-end;
        flex-wrap: wrap;
    }

    .btn-v6 {
        height: 34px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 0 14px;
        border: none;
        cursor: pointer;
        transition: 0.2s;
        text-decoration: none;
        white-space: nowrap;
    }

    .btn-v6.view {
        background: #f1f5f9;
        color: #475569;
        padding: 0 11px;
    }

    .btn-v6.view:hover {
        background: #e2e8f0;
        color: #1e293b;
    }

    .btn-v6.approve {
        background: #0d9488;
        color: #fff;
    }

    .btn-v6.approve:hover {
        background: #0f766e;
    }

    .btn-v6.cancel {
        background: #f43f5e;
        color: #fff;
    }

    .btn-v6.cancel:hover {
        background: #e11d48;
    }

    .row-just-highlighted {
        background: #f0fdf4 !important;
        box-shadow: inset 5px 0 0 #10b981, 0 4px 12px rgba(16, 185, 129, 0.12) !important;
        animation: pulseHighlight 2s ease-in-out;
    }

    @keyframes pulseHighlight {
        0% {
            background: #dcfce7;
        }

        100% {
            background: #f0fdf4;
        }
    }
</style>

<?php
$totalCount = count($bookings);
$pendingCount = 0;
$confirmedCount = 0;
$cancelledCount = 0;
$pendingRefundCount = 0;

if (!empty($bookings)) {
    foreach ($bookings as $item) {
        $st = strtoupper(trim((string)($item['status'] ?? $item['trangthaidon'] ?? '')));
        $paySt = strtoupper(trim((string)($item['payment_status'] ?? $item['trangthaithanhtoan'] ?? '')));
        if (in_array($st, ['CHO_XAC_NHAN', 'YEU_CAU_HUY', 'PENDING'], true)) {
            $pendingCount++;
        } elseif (in_array($st, ['DA_XAC_NHAN', 'TU_CHOI_HUY', 'CONFIRMED'], true)) {
            $confirmedCount++;
        } elseif (in_array($st, ['DA_HUY', 'CONG_TY_HUY', 'CANCELLED'], true)) {
            $cancelledCount++;
            if ($paySt === 'CHO_HOAN_TIEN') {
                $pendingRefundCount++;
            }
        }
    }
}
$curTab = $activeTab ?? 'all';
$successCode = $_GET['success'] ?? '';
$errorCode   = $_GET['error'] ?? '';
?>

<div class="booking-container-v6">
    <div class="booking-header-v6">
        <div>
            <h3>Quản lý Booking</h3>
            <p>Theo dõi, duyệt đơn và xác nhận hoàn tiền thủ công cho khách hàng.</p>
        </div>
    </div>

    <?php if ($successCode === 'refund_completed'): ?>
        <?php
        $rPct  = (int)($_GET['refund_percent'] ?? 0);
        $rBase = (int)($_GET['base_amount'] ?? 0);
        $rAmt  = (int)($_GET['refund_amount'] ?? 0);
        ?>
        <div class="alert alert-success mx-4 mt-1 mb-3 rounded-4 border-0 shadow-sm">
            <i class="fas fa-check-circle me-1"></i>
            <strong>Đã xác nhận hoàn tiền cho đơn #<?= htmlspecialchars($highlightId ?? '', ENT_QUOTES, 'UTF-8') ?>!</strong>
            <?php if ($rPct > 0 && $rBase > 0): ?>
                Mức hoàn: <b><?= $rPct ?>% của <?= number_format($rBase, 0, ',', '.') ?>đ = <?= number_format($rAmt, 0, ',', '.') ?>đ</b>. Trạng thái hoàn tiền đã được cập nhật về đơn của khách hàng.
            <?php endif; ?>
        </div>
    <?php elseif ($successCode === 'confirmed'): ?>
        <div class="alert alert-success mx-4 mt-1 mb-3 rounded-4 border-0 shadow-sm">
            <i class="fas fa-check-circle me-1"></i> Đã xác nhận đơn đặt tour #<?= htmlspecialchars($highlightId ?? '', ENT_QUOTES, 'UTF-8') ?>.
        </div>
    <?php elseif ($successCode === 'cancelled'): ?>
        <div class="alert alert-warning mx-4 mt-1 mb-3 rounded-4 border-0 shadow-sm">
            <i class="fas fa-info-circle me-1"></i> Đã hủy đơn #<?= htmlspecialchars($highlightId ?? '', ENT_QUOTES, 'UTF-8') ?> và nhả lại chỗ trống. Nếu đơn đã thanh toán, vui lòng kiểm tra tab <b>Đã hủy tour</b> để chuyển khoản hoàn tiền thủ công.
        </div>
    <?php elseif ($successCode === 'paid'): ?>
        <div class="alert alert-success mx-4 mt-1 mb-3 rounded-4 border-0 shadow-sm">
            <i class="fas fa-money-bill-wave me-1"></i> Đã xác nhận thu tiền mặt cho đơn #<?= htmlspecialchars($highlightId ?? '', ENT_QUOTES, 'UTF-8') ?>.
        </div>
    <?php elseif ($successCode === 'request_rejected'): ?>
        <div class="alert alert-info mx-4 mt-1 mb-3 rounded-4 border-0 shadow-sm">
            <i class="fas fa-info-circle me-1"></i> Đã từ chối yêu cầu hủy của đơn #<?= htmlspecialchars($highlightId ?? '', ENT_QUOTES, 'UTF-8') ?>.
        </div>
    <?php elseif ($errorCode !== ''): ?>
        <div class="alert alert-danger mx-4 mt-1 mb-3 rounded-4 border-0 shadow-sm">
            <i class="fas fa-exclamation-triangle me-1"></i> Không thể xử lý thao tác (<?= htmlspecialchars($errorCode, ENT_QUOTES, 'UTF-8') ?>). Vui lòng kiểm tra lại trạng thái đơn.
        </div>
    <?php endif; ?>

    <div class="filter-tabs-wrapper">
        <button type="button" class="filter-tab-btn <?= $curTab === 'all' ? 'active' : '' ?>" data-tab="all" onclick="filterByStatus('all', this)">
            <i class="fas fa-list-ul"></i> Tất cả đơn
            <span class="tab-badge-count"><?= $totalCount ?></span>
        </button>
        <button type="button" class="filter-tab-btn <?= $curTab === 'pending' ? 'active' : '' ?>" data-tab="pending" onclick="filterByStatus('pending', this)">
            <i class="fas fa-clock"></i> Chờ xác nhận
            <span class="tab-badge-count <?= $pendingCount > 0 ? 'urgent' : '' ?>"><?= $pendingCount ?></span>
        </button>
        <button type="button" class="filter-tab-btn <?= $curTab === 'confirmed' ? 'active' : '' ?>" data-tab="confirmed" onclick="filterByStatus('confirmed', this)">
            <i class="fas fa-check-circle"></i> Đã xác nhận
            <span class="tab-badge-count"><?= $confirmedCount ?></span>
        </button>
        <button type="button" class="filter-tab-btn <?= $curTab === 'cancelled' ? 'active' : '' ?>" data-tab="cancelled" onclick="filterByStatus('cancelled', this)">
            <i class="fas fa-times-circle"></i> Đã hủy tour
            <span class="tab-badge-count"><?= $cancelledCount ?></span>
            <?php if ($pendingRefundCount > 0): ?>
                <span class="tab-badge-count urgent"><?= $pendingRefundCount ?> chờ hoàn</span>
            <?php endif; ?>
        </button>
    </div>

    <div class="filter-toolbar-v6">
        <div class="d-flex align-items-center gap-2">
            <span class="small fw-bold text-muted">Phương thức:</span>
            <select id="paymentMethodFilter" class="select-payment-filter" onchange="applyAllFilters()">
                <option value="all">Tất cả phương thức</option>
                <option value="vnpay">Cổng VNPAY</option>
                <option value="momo">Ví MoMo</option>
                <option value="office">Tại văn phòng (Tiền mặt)</option>
                <option value="paypal">PayPal</option>
            </select>
        </div>
        <div>
            <input type="text" id="searchBookingPure" class="search-input-v6" placeholder="Tìm theo Mã đơn, Tên khách, SĐT...">
        </div>
    </div>

    <?php if (!empty($bookings)): ?>
        <div style="overflow-x: auto;">
            <table class="table-v6" style="min-width: 1200px;">
                <thead>
                    <tr>
                        <th style="width: 85px;">MÃ ĐƠN</th>
                        <th style="width: 24%;">Tên Tour &amp; Khách hàng</th>
                        <th style="width: 12%;">Ngày đặt</th>
                        <th style="width: 10%;">Số lượng</th>
                        <th style="width: 13%;">Tổng tiền</th>
                        <th style="width: 19%;">Trạng thái &amp; Hoàn tiền</th>
                        <th style="width: 20%; text-align: right;">Hành động</th>
                    </tr>
                </thead>
                <tbody id="bookingTableBody">
                    <?php foreach ($bookings as $b):
                        $bId          = $b['id'] ?? $b['madattour'] ?? $b['MaDatTour'] ?? '';
                        $tourTitle    = $b['tour_title'] ?? $b['tentour'] ?? $b['TenTour'] ?? '';
                        $contactName  = $b['contact_name'] ?? $b['tennguoilienhe'] ?? $b['TenNguoiLienHe'] ?? '';
                        $contactPhone = $b['contact_phone'] ?? $b['sdtlienhe'] ?? $b['SDTLienHe'] ?? '';
                        $createdAt    = $b['created_at'] ?? $b['ngaydat'] ?? $b['NgayDat'] ?? '';
                        $quantity     = (int)($b['quantity'] ?? $b['tongsokhach'] ?? 1);
                        $adults       = (int)($b['adults'] ?? 1);
                        $children     = (int)($b['children'] ?? 0);
                        $totalPrice   = (float)($b['total_price'] ?? $b['tongtien'] ?? 0);
                        $status       = strtoupper(trim((string)($b['status'] ?? $b['trangthaidon'] ?? '')));
                        $payStatus    = strtoupper(trim((string)($b['payment_status'] ?? $b['trangthaithanhtoan'] ?? '')));
                        $invStatus    = strtoupper(trim((string)($b['tthoadon'] ?? $b['TTHoaDon'] ?? '')));
                        $payMethod    = strtolower($b['payment_method'] ?? $b['phuongthucthanhtoan'] ?? 'office');

                        $statusGroup = 'pending';
                        if (in_array($status, ['DA_XAC_NHAN', 'TU_CHOI_HUY', 'CONFIRMED'], true)) {
                            $statusGroup = 'confirmed';
                        } elseif (in_array($status, ['DA_HUY', 'CONG_TY_HUY', 'CANCELLED'], true)) {
                            $statusGroup = 'cancelled';
                        }

                        $isCompanyCancel = ($status === 'CONG_TY_HUY');
                        $refundPct       = $isCompanyCancel ? 100 : 80;
                        $refundAmt       = round($totalPrice * ($refundPct / 100));
                        $isHighlighted   = (!empty($highlightId) && trim((string)$bId) === trim((string)$highlightId));
                    ?>
                        <tr class="booking-row <?= $isHighlighted ? 'row-just-highlighted' : '' ?>"
                            data-status="<?= $statusGroup ?>"
                            data-payment="<?= htmlspecialchars($payMethod, ENT_QUOTES, 'UTF-8') ?>">

                            <td style="font-weight: 800; color: #0d9488;">
                                #<?= htmlspecialchars($bId, ENT_QUOTES, 'UTF-8') ?>
                                <?php if ($isHighlighted): ?>
                                    <span style="display:block; font-size:9px; color:#10b981; font-weight:800;">VỪA XỬ LÝ</span>
                                <?php endif; ?>
                            </td>

                            <td>
                                <div style="font-weight: 700; color: #0f172a; font-size: 14.5px; margin-bottom: 3px;">
                                    <?= htmlspecialchars($tourTitle, ENT_QUOTES, 'UTF-8') ?>
                                </div>
                                <div style="font-size: 12.5px; color: #64748b;">
                                    <i class="far fa-user text-teal"></i> <strong><?= htmlspecialchars($contactName, ENT_QUOTES, 'UTF-8') ?></strong>
                                    | <i class="fas fa-phone-alt"></i> <?= htmlspecialchars($contactPhone, ENT_QUOTES, 'UTF-8') ?>
                                </div>
                            </td>

                            <td>
                                <div style="font-size: 13px; color: #475569; font-weight: 600;">
                                    <i class="far fa-calendar-alt"></i> <?= date('d/m/Y', strtotime($createdAt)) ?>
                                </div>
                                <div style="font-size: 11px; color: #94a3b8;"><?= date('H:i', strtotime($createdAt)) ?></div>
                            </td>

                            <td>
                                <span style="font-weight: 700; color: #1e293b;"><?= $quantity ?> khách</span>
                                <div style="font-size: 11px; color: #64748b;">(<?= $adults ?> Lớn, <?= $children ?> Trẻ)</div>
                            </td>

                            <td>
                                <span style="font-weight: 800; color: #f43f5e; font-size: 15px;"><?= number_format($totalPrice, 0, ',', '.') ?>đ</span>
                            </td>

                            <td>
                                <div style="margin-bottom: 4px;">
                                    <?php if ($status === 'YEU_CAU_HUY'): ?>
                                        <span class="badge-v6 badge-pending"><i class="fas fa-exclamation-circle me-1"></i> Khách yêu cầu hủy</span>
                                    <?php elseif ($statusGroup === 'pending'): ?>
                                        <span class="badge-v6 badge-pending">Chờ xác nhận</span>
                                    <?php elseif ($status === 'TU_CHOI_HUY'): ?>
                                        <span class="badge-v6 badge-approved">Đã xác nhận (Từ chối hủy)</span>
                                    <?php elseif ($statusGroup === 'confirmed'): ?>
                                        <span class="badge-v6 badge-approved">Đã xác nhận</span>
                                    <?php elseif ($isCompanyCancel): ?>
                                        <span class="badge-v6 badge-cancelled" style="background: #fee2e2; color: #dc2626; border-color: #fca5a5;">
                                            <i class="fas fa-user-shield me-1"></i> Công ty hủy (Hoàn 100%)
                                        </span>
                                    <?php else: ?>
                                        <span class="badge-v6 badge-cancelled">Khách đã hủy (Hoàn 80%)</span>
                                    <?php endif; ?>
                                </div>

                                <div>
                                    <span class="badge-sub"><?= htmlspecialchars(strtoupper($payMethod), ENT_QUOTES, 'UTF-8') ?></span>
                                    <?php if (in_array($payStatus, ['DA_THANH_TOAN', 'PAID'], true)): ?>
                                        <span style="font-size: 11px; color: #10b981; font-weight: 700; margin-left: 4px;">Đã thanh toán</span>
                                    <?php elseif ($payStatus === 'CHO_HOAN_TIEN'): ?>
                                        <span style="font-size: 11px; color: #d97706; font-weight: 700; margin-left: 4px;">Chờ hoàn tiền thủ công</span>
                                    <?php elseif (strpos($payStatus, 'HOAN_TIEN') !== false || $payStatus === 'DA_HOAN_TIEN'): ?>
                                        <span style="font-size: 11px; color: #0ea5e9; font-weight: 700; margin-left: 4px;">Đã hoàn tiền</span>
                                    <?php else: ?>
                                        <span style="font-size: 11px; color: #f43f5e; font-weight: 700; margin-left: 4px;">Chưa thanh toán</span>
                                    <?php endif; ?>
                                </div>

                                <?php if ($statusGroup === 'cancelled' && $payStatus === 'CHO_HOAN_TIEN'): ?>
                                    <div class="refund-formula-pill waiting">
                                        Hoàn <?= $refundPct ?>% của <?= number_format($totalPrice, 0, ',', '.') ?>đ = <b><?= number_format($refundAmt, 0, ',', '.') ?>đ</b>
                                    </div>
                                <?php elseif ($statusGroup === 'cancelled' && ($payStatus === 'DA_HOAN_TIEN' || strpos($invStatus, 'HOAN_TIEN') !== false)): ?>
                                    <div class="refund-formula-pill done">
                                        ✓ Đã hoàn <?= $refundPct ?>% của <?= number_format($totalPrice, 0, ',', '.') ?>đ = <b><?= number_format($refundAmt, 0, ',', '.') ?>đ</b>
                                    </div>
                                <?php endif; ?>
                            </td>

                            <td>
                                <div class="action-stack-v6">
                                    <?php if ($status === 'YEU_CAU_HUY'): ?>
                                        <form action="/admin/bookings/cancel/<?= htmlspecialchars($bId, ENT_QUOTES, 'UTF-8') ?>" method="POST" style="margin: 0;"
                                            data-confirm="Chấp nhận yêu cầu hủy đơn #<?= htmlspecialchars($bId, ENT_QUOTES, 'UTF-8') ?>? Nếu đã thanh toán, hệ thống sẽ chuyển sang chờ hoàn 80% thủ công.">
                                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token ?? '', ENT_QUOTES, 'UTF-8') ?>">
                                            <button type="submit" class="btn-v6 approve">
                                                <i class="fas fa-check"></i> Duyệt hủy
                                            </button>
                                        </form>
                                        <form action="/admin/bookings/reject-cancellation/<?= htmlspecialchars($bId, ENT_QUOTES, 'UTF-8') ?>" method="POST" style="margin: 0;"
                                            data-confirm="Từ chối yêu cầu hủy đơn #<?= htmlspecialchars($bId, ENT_QUOTES, 'UTF-8') ?>?">
                                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token ?? '', ENT_QUOTES, 'UTF-8') ?>">
                                            <button type="submit" class="btn-v6 cancel">
                                                <i class="fas fa-times"></i> Từ chối hủy
                                            </button>
                                        </form>
                                    <?php elseif ($statusGroup === 'pending'): ?>
                                        <form action="/admin/bookings/confirm/<?= htmlspecialchars($bId, ENT_QUOTES, 'UTF-8') ?>" method="POST" style="margin: 0;">
                                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token ?? '', ENT_QUOTES, 'UTF-8') ?>">
                                            <button type="submit" class="btn-v6 approve" title="Duyệt đơn">
                                                <i class="fas fa-check"></i> Duyệt
                                            </button>
                                        </form>

                                        <form action="/admin/bookings/cancel/<?= htmlspecialchars($bId, ENT_QUOTES, 'UTF-8') ?>" method="POST" style="margin: 0;"
                                            data-confirm="Xác nhận TỪ CHỐI đơn #<?= htmlspecialchars($bId, ENT_QUOTES, 'UTF-8') ?>? Nếu khách đã thanh toán, hệ thống sẽ ghi nhận chờ hoàn 100% thủ công.">
                                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token ?? '', ENT_QUOTES, 'UTF-8') ?>">
                                            <button type="submit" class="btn-v6 cancel" title="Từ chối đơn">
                                                <i class="fas fa-times"></i> Từ chối
                                            </button>
                                        </form>
                                    <?php endif; ?>

                                    <?php if ($statusGroup === 'cancelled' && $payStatus === 'CHO_HOAN_TIEN'): ?>
                                        <form action="/admin/bookings/refund-complete/<?= htmlspecialchars($bId, ENT_QUOTES, 'UTF-8') ?>" method="POST" style="margin: 0;"
                                            data-confirm="Xác nhận bạn ĐÃ CHUYỂN KHOẢN hoàn <?= $refundPct ?>% của <?= number_format($totalPrice, 0, ',', '.') ?>đ = <?= number_format($refundAmt, 0, ',', '.') ?>đ cho khách hàng?">
                                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token ?? '', ENT_QUOTES, 'UTF-8') ?>">
                                            <button type="submit" class="btn-v6 approve" title="Xác nhận đã chuyển tiền hoàn thủ công">
                                                <i class="fas fa-undo"></i> Đã hoàn <?= number_format($refundAmt, 0, ',', '.') ?>đ
                                            </button>
                                        </form>
                                    <?php endif; ?>

                                    <?php if ($statusGroup === 'confirmed' && !in_array($payStatus, ['DA_THANH_TOAN', 'PAID'], true)): ?>
                                        <form action="/admin/bookings/mark-paid/<?= htmlspecialchars($bId, ENT_QUOTES, 'UTF-8') ?>" method="POST" style="margin: 0;"
                                            data-confirm="Xác nhận đã nhận đủ tiền mặt từ khách cho đơn #<?= htmlspecialchars($bId, ENT_QUOTES, 'UTF-8') ?>?">
                                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token ?? '', ENT_QUOTES, 'UTF-8') ?>">
                                            <button type="submit" class="btn-v6 approve" title="Thu tiền"><i class="fas fa-money-bill-wave"></i> Thu tiền</button>
                                        </form>
                                    <?php endif; ?>

                                    <a href="/admin/bookings/detail/<?= htmlspecialchars($bId, ENT_QUOTES, 'UTF-8') ?>" class="btn-v6 view" title="Xem chi tiết">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="text-center py-5 text-muted">
            <i class="fas fa-inbox fa-3x mb-3 opacity-50"></i>
            <h5 style="color: #475569;">Chưa có đơn đặt tour nào.</h5>
        </div>
    <?php endif; ?>
</div>

<script>
    let currentStatusFilter = <?= json_encode($curTab) ?>;

    function filterByStatus(status, buttonElement) {
        currentStatusFilter = status;
        document.querySelectorAll('.filter-tab-btn').forEach(btn => btn.classList.remove('active'));
        if (buttonElement) buttonElement.classList.add('active');
        applyAllFilters();
    }

    function applyAllFilters() {
        const paymentFilter = document.getElementById('paymentMethodFilter').value.toLowerCase();
        const searchKeyword = document.getElementById('searchBookingPure').value.toLowerCase().trim();
        const rows = document.querySelectorAll('.booking-row');

        rows.forEach(row => {
            const rowStatus = row.dataset.status;
            const rowPayment = row.dataset.payment;
            const rowText = row.innerText.toLowerCase();

            const matchStatus = (currentStatusFilter === 'all' || rowStatus === currentStatusFilter);
            const matchPayment = (paymentFilter === 'all' || rowPayment.includes(paymentFilter));
            const matchSearch = (searchKeyword === '' || rowText.includes(searchKeyword));

            row.style.display = (matchStatus && matchPayment && matchSearch) ? '' : 'none';
        });
    }

    document.addEventListener('DOMContentLoaded', function() {
        applyAllFilters();

        const searchInput = document.getElementById('searchBookingPure');
        if (searchInput) {
            searchInput.addEventListener('keyup', applyAllFilters);
        }

        document.querySelectorAll('.action-stack-v6 form').forEach(function(form) {
            form.addEventListener('submit', function(e) {
                e.stopPropagation();
                const msg = form.getAttribute('data-confirm');
                if (msg && !window.confirm(msg)) {
                    e.preventDefault();
                }
            });
        });
    });
</script>