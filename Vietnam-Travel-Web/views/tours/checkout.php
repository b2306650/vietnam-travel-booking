<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<?php
$tourId       = $tour['matour'] ?? $tour['MaTour'] ?? $tour['id'] ?? '';
$tourTitle    = $tour['tentour'] ?? $tour['TenTour'] ?? $tour['title'] ?? '';
$coverImg     = !empty($tour['anhbia']) ? $tour['anhbia'] : (!empty($tour['cover_image']) ? $tour['cover_image'] : 'https://images.unsplash.com/photo-1559592413-7cec4d0cae2b?w=1200');
$ngayDiSch    = !empty($schedule['ngaydi']) ? date('d/m/Y', strtotime($schedule['ngaydi'])) : '';
$ngayVeSch    = !empty($schedule['ngayve']) ? date('d/m/Y', strtotime($schedule['ngayve'])) : '';
$soChoConNhan = (int)($schedule['sochotrong'] ?? 25);
$adultPrice   = (float)($adultPrice ?? 0);
$childPrice   = (float)($childPrice ?? 0);
$currentTotal = (float)($total_price ?? 0);
$discountVal  = (float)($discount ?? 0);

// Lấy danh sách điểm đón đã xử lý từ DB (ưu tiên điểm riêng, trống lấy từ diem_don_mac_dinh)
$startCity  = $tour['diem_khoi_hanh'] ?? $tour['diemkhoihanh'] ?? 'TP. Hồ Chí Minh';
$pickupList = $tour['pickup_points'] ?? [];

if (empty($pickupList)) {
    $rawPickupPoints = $tour['diem_don_chi_tiet'] ?? $tour['diemdonchitiet'] ?? '';
    if (!empty($rawPickupPoints)) {
        $pickupList = array_values(array_filter(array_map('trim', preg_split('/[,\|\n\r]+/', $rawPickupPoints))));
    }
}
if (empty($pickupList)) {
    $pickupList = ["Điểm tập trung trung tâm tại {$startCity}"];
}
?>

<style>
    .travela-top-hero {
        position: relative;
        background: url('<?= htmlspecialchars($coverImg) ?>') center center / cover no-repeat;
        height: 260px;
        display: flex;
        align-items: center;
        margin-top: 75px;
    }

    .travela-top-hero::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(15, 23, 42, 0.65);
    }

    .hero-content-inner {
        position: relative;
        z-index: 2;
        color: #ffffff;
    }

    .hero-content-inner h1 {
        font-size: 38px;
        font-weight: 850;
        margin-bottom: 8px;
        letter-spacing: -0.5px;
    }

    .travela-breadcrumb {
        font-size: 13.5px;
        color: #cbd5e1;
    }

    .travela-breadcrumb a {
        color: #ffffff;
        text-decoration: none;
    }

    .travela-checkout-page {
        padding: 50px 0 80px;
        background: #ffffff;
        font-family: 'Be Vietnam Pro', sans-serif;
    }

    .travela-input-blue {
        background-color: #f0f7ff !important;
        border: 1px solid #e0eeff !important;
        border-radius: 12px;
        padding: 13px 18px;
        font-size: 14px;
        color: #1e293b;
        font-weight: 500;
    }

    .travela-input-blue:focus {
        background-color: #ffffff !important;
        border-color: #0d9488 !important;
        box-shadow: 0 0 0 3px rgba(13, 148, 136, 0.1);
    }

    .schedule-select-box {
        background: #f0fdfa !important;
        border: 1.5px solid #0d9488 !important;
        color: #0f766e !important;
        font-weight: 700;
        border-radius: 12px;
        padding: 12px 16px;
        cursor: pointer;
    }

    .btn-qty-box {
        border: 1px solid #10b981;
        background: #fff;
        color: #10b981;
        width: 32px;
        height: 32px;
        border-radius: 6px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        font-weight: bold;
        transition: 0.2s;
    }

    .btn-qty-box:hover {
        background: #10b981;
        color: white;
    }

    .qty-display {
        width: 45px;
        text-align: center;
        border: none;
        background: transparent;
        font-weight: bold;
        font-size: 15px;
    }

    .sidebar-summary-box {
        background: #ffffff;
        border: 1px solid #f1f5f9;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.05);
        border-radius: 18px;
        padding: 30px;
    }

    .payment-method-card {
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 14px 18px;
        margin-bottom: 10px;
        cursor: pointer;
        background: #fff;
        display: flex;
        align-items: center;
        gap: 12px;
        transition: 0.2s;
    }

    .payment-method-card:hover {
        border-color: #0d9488;
        background: #fcfdfe;
    }

    .payment-method-card.selected {
        border-color: #0d9488;
        background: #f0fdfa;
    }

    .btn-orange-apply {
        background-color: #f97316;
        color: white;
        border: none;
        border-radius: 8px;
        font-weight: bold;
        padding: 10px 20px;
    }

    .btn-orange-submit {
        background-color: #f97316;
        color: white;
        border: none;
        border-radius: 8px;
        font-weight: bold;
        width: 100%;
        padding: 14px;
        font-size: 15px;
        transition: 0.2s;
        cursor: pointer;
    }

    .btn-orange-submit:hover {
        background-color: #ea580c;
        color: white;
    }

    .travela-checkout-page {
        padding: 34px 0 68px;
        background: #f4f8f7;
    }

    .checkout-grid {
        display: grid;
        grid-template-columns: minmax(0, 1.28fr) minmax(310px, .82fr);
        align-items: start;
        gap: 18px;
    }

    .checkout-left-stack {
        display: flex;
        flex-direction: column;
        gap: 12px;
        min-width: 0;
    }

    .checkout-section-card,
    .sidebar-summary-box {
        border: 1px solid #e3ebe9;
        border-radius: 15px;
        background: #fff;
        box-shadow: 0 5px 18px rgba(30, 65, 60, .035);
    }

    .checkout-section-card {
        padding: 16px 18px;
    }

    .checkout-section-heading {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        margin-bottom: 13px;
    }

    .checkout-section-icon {
        display: inline-flex;
        width: 30px;
        height: 30px;
        flex: 0 0 30px;
        align-items: center;
        justify-content: center;
        border-radius: 9px;
        background: #dff3ef;
        color: #0c8b7e;
        font-size: 12px;
    }

    .checkout-section-heading h2 {
        margin: 0;
        color: #203443;
        font-size: 13px;
        font-weight: 800;
    }

    .checkout-section-heading p {
        margin: 3px 0 0;
        color: #839098;
        font-size: 10px;
    }

    .checkout-field-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px 12px;
    }

    .checkout-field label {
        display: block;
        margin-bottom: 4px;
        color: #304653;
        font-size: 10px;
        font-weight: 700;
    }

    .travela-checkout-page .travela-input-blue,
    .checkout-promo-input {
        min-height: 38px;
        padding: 9px 11px;
        border: 1px solid #dce6e4 !important;
        border-radius: 8px;
        background: #f5f8f7 !important;
        color: #31434d;
        font-size: 11px;
        font-weight: 500;
    }

    .travela-checkout-page .travela-input-blue:focus,
    .checkout-promo-input:focus {
        border-color: #78bdb2 !important;
        background: #fff !important;
        box-shadow: 0 0 0 3px rgba(13, 148, 136, .1);
    }

    .checkout-schedule-select {
        width: 100%;
        min-height: 40px;
        padding: 8px 11px;
        border: 1px solid #dce6e4;
        border-radius: 8px;
        background: #f5f8f7;
        color: #31434d;
        font-size: 11px;
    }

    .checkout-passenger-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
    }

    .checkout-passenger-card {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        min-width: 0;
        padding: 11px 12px;
        border: 1px solid #e4ecea;
        border-radius: 10px;
        background: #f8faf9;
    }

    .checkout-passenger-info strong,
    .checkout-passenger-info small {
        display: block;
    }

    .checkout-passenger-info strong {
        color: #304653;
        font-size: 11px;
    }

    .checkout-passenger-info small {
        margin-top: 3px;
        color: #829098;
        font-size: 9px;
    }

    .checkout-qty-controls {
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .checkout-qty-controls .btn-qty-box {
        width: 27px;
        height: 27px;
        border-color: #dce6e4;
        border-radius: 7px;
        color: #0d8c7f;
        font-size: 12px;
    }

    .checkout-qty-controls .btn-qty-box:hover {
        border-color: #0d9488;
        background: #0d9488;
    }

    .checkout-qty-controls .qty-display {
        width: 20px;
        color: #233944;
        font-size: 12px;
    }

    .payment-method-card {
        min-height: 54px;
        margin-bottom: 8px;
        padding: 9px 11px;
        border-color: #e0e9e7;
        border-radius: 9px;
        gap: 9px;
    }

    .payment-method-card input[type="radio"] {
        accent-color: #0d9488;
    }

    .checkout-payment-icon {
        display: inline-flex;
        width: 29px;
        height: 29px;
        flex: 0 0 29px;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        background: #edf5f4;
        color: #0d8177;
        font-size: 13px;
    }

    .checkout-payment-copy strong,
    .checkout-payment-copy small {
        display: block;
    }

    .checkout-payment-copy strong {
        color: #2b3f4a;
        font-size: 10px;
    }

    .checkout-payment-copy small {
        margin-top: 3px;
        color: #829098;
        font-size: 9px;
        font-weight: 400;
    }

    .checkout-policy {
        margin: 9px 0 0;
        padding: 10px 11px;
        border-radius: 9px;
        background: #f3f7f6;
        color: #71818a;
        font-size: 9px;
        line-height: 1.55;
    }

    .checkout-policy .form-check {
        min-height: auto;
        margin: 7px 0 0;
        padding-left: 1.3em;
        color: #49616a;
        font-size: 9px;
    }

    .checkout-policy .form-check-input {
        margin-top: .13em;
    }

    .sidebar-summary-box {
        position: sticky;
        top: 94px;
        padding: 16px;
    }

    .checkout-summary-tour-id {
        display: inline-block;
        margin-bottom: 7px;
        padding: 4px 8px;
        border-radius: 999px;
        background: #e6f4f1;
        color: #087c71;
        font-size: 8px;
        font-weight: 800;
        letter-spacing: .3px;
    }

    .checkout-summary-image {
        width: 100%;
        height: 195px;
        margin-bottom: 10px;
        border-radius: 10px;
        object-fit: cover;
    }

    .checkout-summary-title {
        margin: 0 0 4px;
        color: #243a47;
        font-size: 14px;
        font-weight: 800;
        line-height: 1.35;
    }

    .checkout-summary-destination {
        margin: 0 0 11px;
        color: #7c8b92;
        font-size: 9px;
    }

    .checkout-summary-facts {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 7px;
        margin-bottom: 12px;
        padding: 10px 8px;
        border-radius: 9px;
        background: #f3f7f6;
    }

    .checkout-summary-facts div>span,
    .checkout-summary-facts div>strong {
        display: block;
    }

    .checkout-summary-facts div>span {
        margin-bottom: 4px;
        color: #859198;
        font-size: 8px;
    }

    .checkout-summary-facts div>strong {
        color: #344852;
        font-size: 9px;
    }

    .checkout-price-row {
        display: flex;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 7px;
        color: #73828a;
        font-size: 10px;
    }

    .checkout-price-row strong {
        color: #40515a;
        font-size: 10px;
    }

    .checkout-total-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        margin: 12px 0;
        padding-top: 11px;
        border-top: 1px solid #edf1f0;
        color: #263d48;
        font-size: 13px;
        font-weight: 800;
    }

    .checkout-total-row strong {
        color: #078679;
        font-size: 16px;
    }

    .checkout-promo-row {
        display: flex;
        gap: 7px;
        margin: 10px 0;
    }

    .checkout-promo-row .checkout-promo-input {
        min-width: 0;
        flex: 1;
        min-height: 34px;
        font-size: 9px;
    }

    .btn-orange-apply {
        padding: 7px 11px;
        border-radius: 8px;
        background: #dff3ef;
        color: #087c71;
        font-size: 9px;
    }

    .btn-orange-submit {
        padding: 11px 14px;
        border-radius: 9px;
        background: #087c71;
        font-size: 11px;
    }

    .btn-orange-submit:hover {
        background: #06685f;
    }

    .checkout-secure-note {
        margin: 9px 0 0;
        color: #839098;
        font-size: 8px;
        text-align: center;
    }

    @media (max-width: 991px) {
        .checkout-grid {
            grid-template-columns: minmax(0, 1fr) minmax(290px, .8fr);
            gap: 12px;
        }

        .checkout-section-card {
            padding: 14px;
        }

        .sidebar-summary-box {
            padding: 13px;
        }
    }

    @media (max-width: 767px) {
        .travela-checkout-page {
            padding: 30px 0 42px;
        }

        .checkout-grid {
            grid-template-columns: 1fr;
        }

        .checkout-left-stack {
            gap: 10px;
        }

        .checkout-section-card {
            padding: 14px 12px;
        }

        .sidebar-summary-box {
            position: static;
            padding: 14px;
        }

        .checkout-summary-image {
            height: 205px;
        }
    }

    @media (max-width: 420px) {

        .checkout-field-grid,
        .checkout-passenger-grid {
            grid-template-columns: 1fr;
        }

        .checkout-summary-facts {
            gap: 4px;
            padding: 9px 6px;
        }
    }
</style>

<div class="travela-top-hero">
    <div class="container hero-content-inner d-flex justify-content-between align-items-center">
        <h1>Đặt Tour</h1>
        <div class="travela-breadcrumb">
            <a href="/">Trang chủ</a> &rsaquo; <span>Đặt Tour</span>
        </div>
    </div>
</div>

<div class="travela-checkout-page">
    <div class="container">
        <form action="/tour/process-booking" method="POST" id="checkoutForm">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token ?? '', ENT_QUOTES, 'UTF-8') ?>">
            <input type="hidden" name="tour_id" value="<?= htmlspecialchars($tourId, ENT_QUOTES, 'UTF-8') ?>">
            <input type="hidden" name="schedule_id" id="inputScheduleId" value="<?= htmlspecialchars($schedule_id ?? '', ENT_QUOTES, 'UTF-8') ?>">
            <input type="hidden" name="adults" id="inputAdults" value="<?= (int)$adults ?>">
            <input type="hidden" name="children" id="inputChildren" value="<?= (int)$children ?>">
            <input type="hidden" name="total_price" id="inputTotalPrice" value="<?= (float)$currentTotal ?>">

            <div class="checkout-grid">
                <div class="checkout-left-stack">
                    <section class="checkout-section-card">
                        <div class="checkout-section-heading">
                            <span class="checkout-section-icon"><i class="far fa-calendar-alt"></i></span>
                            <div>
                                <h2>Đợt khởi hành mong muốn</h2>
                                <p>Chọn ngày đi và ngày về phù hợp với lịch trình của bạn.</p>
                            </div>
                        </div>
                        <select id="scheduleDropdown" class="checkout-schedule-select" onchange="onScheduleChange(this)">
                            <?php if (!empty($allSchedules)): ?>
                                <?php foreach ($allSchedules as $sch):
                                    $schId = $sch['malichtrinh'];
                                    $sDate = date('d/m/Y', strtotime($sch['ngaydi']));
                                    $eDate = date('d/m/Y', strtotime($sch['ngayve']));
                                    $adP   = (float)$sch['adult_price'];
                                    $chP   = (float)$sch['child_price'];
                                    $seats = (int)$sch['sochotrong'];
                                    $isSelected = ($schId === $schedule_id) ? 'selected' : '';
                                ?>
                                    <option value="<?= $schId ?>"
                                        data-start="<?= $sDate ?>"
                                        data-end="<?= $eDate ?>"
                                        data-seats="<?= $seats ?>"
                                        data-adult-price="<?= $adP ?>"
                                        data-child-price="<?= $chP ?>"
                                        <?= $isSelected ?>>
                                        Khởi hành: <?= $sDate ?> — <?= $eDate ?> (<?= number_format($adP, 0, ',', '.') ?>đ/người lớn · Còn <?= $seats ?> chỗ)
                                    </option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </section>

                    <!-- THÔNG TIN LIÊN LẠC & CHỌN ĐIỂM ĐÓN KHÁCH -->
                    <section class="checkout-section-card">
                        <div class="checkout-section-heading">
                            <span class="checkout-section-icon"><i class="far fa-address-card"></i></span>
                            <div>
                                <h2>Thông tin liên lạc & Điểm đón</h2>
                                <p>Nhân viên và hướng dẫn viên sẽ dùng thông tin này để đón đoàn.</p>
                            </div>
                        </div>
                        <div class="checkout-field-grid">
                            <div class="checkout-field">
                                <label for="contactName">Họ và tên *</label>
                                <input id="contactName" type="text" name="contact_name" class="form-control travela-input-blue" required placeholder="Nhập họ và tên" value="<?= htmlspecialchars($user['username'] ?? '') ?>">
                            </div>
                            <div class="checkout-field">
                                <label for="contactEmail">Email *</label>
                                <input id="contactEmail" type="email" name="contact_email" class="form-control travela-input-blue" required placeholder="sample@gmail.com" value="<?= htmlspecialchars($user['email'] ?? '') ?>">
                            </div>
                            <div class="checkout-field">
                                <label for="contactPhone">Số điện thoại *</label>
                                <input id="contactPhone" type="tel" name="contact_phone" class="form-control travela-input-blue" required placeholder="Nhập số điện thoại liên hệ" value="<?= htmlspecialchars($user['phone'] ?? '') ?>">
                            </div>

                            <!-- CHỌN ĐIỂM ĐÓN KHÁCH THỰC TẾ CỦA TOUR -->
                            <div class="checkout-field">
                                <label for="pickupSelect">Điểm hẹn đón khách *</label>
                                <select id="pickupSelect" name="pickup_point" class="form-control travela-input-blue" onchange="toggleCustomPickup(this)">
                                    <?php if (!empty($pickupList)): ?>
                                        <?php foreach ($pickupList as $idx => $point): ?>
                                            <option value="<?= htmlspecialchars($point) ?>" <?= $idx === 0 ? 'selected' : '' ?>>
                                                <?= htmlspecialchars($point) ?>
                                            </option>
                                        <?php endforeach; ?>
                                        <option value="custom">-- Điểm đón khác / Ghi chú riêng --</option>
                                    <?php else: ?>
                                        <option value="Sân bay / Bến xe trung tâm">Sân bay / Bến xe trung tâm</option>
                                        <option value="custom">-- Điểm đón khác / Ghi chú riêng --</option>
                                    <?php endif; ?>
                                </select>
                            </div>

                            <!-- Ô NHẬP GHI CHÚ BỔ SUNG / YÊU CẦU ĐẶC BIỆT -->
                            <div class="checkout-field" style="grid-column: span 2;">
                                <label for="pickupAddress">Ghi chú đón / Yêu cầu đặc biệt (Ăn chay, dị ứng, xe lăn...)</label>
                                <input id="pickupAddress" type="text" name="special_requests" class="form-control travela-input-blue" placeholder="Nhập ghi chú thêm cho hướng dẫn viên nếu có...">
                            </div>
                        </div>
                    </section>

                    <section class="checkout-section-card">
                        <div class="checkout-section-heading">
                            <span class="checkout-section-icon"><i class="fas fa-users"></i></span>
                            <div>
                                <h2>Số lượng hành khách</h2>
                                <p>Chọn số lượng người lớn và trẻ em tham gia (Tối đa <strong id="maxSeatsHint"><?= $soChoConNhan ?></strong> chỗ còn nhận).</p>
                            </div>
                        </div>
                        <div class="checkout-passenger-grid">
                            <div class="checkout-passenger-card">
                                <div class="checkout-passenger-info">
                                    <strong>Người lớn</strong>
                                    <small>Từ 12 tuổi · <span id="adultPriceDetail"><?= number_format($adultPrice, 0, ',', '.') ?></span>đ/người</small>
                                </div>
                                <div class="checkout-qty-controls">
                                    <button type="button" id="btnAdultMinus" class="btn-qty-box" aria-label="Giảm số người lớn" onclick="changeQty('adults', -1)">−</button>
                                    <input type="text" id="displayAdults" class="qty-display" value="<?= $adults ?>" readonly aria-label="Số người lớn">
                                    <button type="button" id="btnAdultPlus" class="btn-qty-box" aria-label="Tăng số người lớn" onclick="changeQty('adults', 1)">+</button>
                                </div>
                            </div>
                            <div class="checkout-passenger-card">
                                <div class="checkout-passenger-info">
                                    <strong>Trẻ em</strong>
                                    <small>2–11 tuổi · <span id="childPriceDetail"><?= number_format($childPrice, 0, ',', '.') ?></span>đ/người</small>
                                </div>
                                <div class="checkout-qty-controls">
                                    <button type="button" id="btnChildMinus" class="btn-qty-box" aria-label="Giảm số trẻ em" onclick="changeQty('children', -1)">−</button>
                                    <input type="text" id="displayChildren" class="qty-display" value="<?= $children ?>" readonly aria-label="Số trẻ em">
                                    <button type="button" id="btnChildPlus" class="btn-qty-box" aria-label="Tăng số trẻ em" onclick="changeQty('children', 1)">+</button>
                                </div>
                            </div>
                        </div>
                        <!-- Cảnh báo khi chạm giới hạn chỗ -->
                        <div id="seatLimitAlert" class="seat-limit-alert">
                            <i class="fas fa-exclamation-triangle"></i>
                            <span id="seatLimitText"></span>
                        </div>
                    </section>

                    <section class="checkout-section-card">
                        <div class="checkout-section-heading">
                            <span class="checkout-section-icon"><i class="far fa-credit-card"></i></span>
                            <div>
                                <h2>Phương thức thanh toán</h2>
                                <p>Chọn cách thanh toán phù hợp với bạn.</p>
                            </div>
                        </div>

                        <label class="payment-method-card selected" onclick="selectPayment(this, '/tour/process-booking', 'office')">
                            <input type="radio" name="payment_method" value="office" checked>
                            <span class="checkout-payment-icon"><i class="fas fa-store"></i></span>
                            <span class="checkout-payment-copy">
                                <strong>Thanh toán tại văn phòng công ty</strong>
                                <small>Nhân viên sẽ hướng dẫn bạn hoàn tất thanh toán.</small>
                            </span>
                        </label>

                        <label class="payment-method-card" onclick="selectPayment(this, '/tour/vnpay-payment', 'vnpay')">
                            <input type="radio" name="payment_method" value="vnpay">
                            <span class="checkout-payment-icon"><i class="fas fa-building-columns"></i></span>
                            <span class="checkout-payment-copy">
                                <strong>Thanh toán trực tuyến qua VNPAY</strong>
                                <small>Hỗ trợ thẻ ngân hàng và các phương thức nội địa.</small>
                            </span>
                        </label>

                        <label class="payment-method-card" onclick="selectPayment(this, '/tour/momo-payment', 'momo')">
                            <input type="radio" name="payment_method" value="momo">
                            <span class="checkout-payment-icon" style="color:#d82d8b;"><i class="fas fa-wallet"></i></span>
                            <span class="checkout-payment-copy">
                                <strong>Ví điện tử MoMo</strong>
                                <small>Thanh toán nhanh chóng qua ứng dụng MoMo.</small>
                            </span>
                        </label>

                        <label class="payment-method-card" onclick="selectPayment(this, '', 'paypal')">
                            <input type="radio" name="payment_method" value="paypal">
                            <span class="checkout-payment-icon" style="color:#003087;"><i class="fab fa-paypal"></i></span>
                            <span class="checkout-payment-copy">
                                <strong>PayPal</strong>
                                <small>Thanh toán quốc tế an toàn.</small>
                            </span>
                        </label>

                        <div class="checkout-policy">
                            Bằng cách xác nhận đặt tour, bạn đồng ý với điều khoản và chính sách hoàn hủy của Vietnam Travel.
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="agreeTerms" checked required>
                                <label class="form-check-label" for="agreeTerms">Tôi đã đọc và đồng ý với điều khoản thanh toán.</label>
                            </div>
                        </div>
                    </section>
                </div>

                <aside class="sidebar-summary-box">
                    <span class="checkout-summary-tour-id">MÃ TOUR: <?= htmlspecialchars($tourId, ENT_QUOTES, 'UTF-8') ?></span>
                    <img class="checkout-summary-image" src="<?= htmlspecialchars($coverImg, ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($tourTitle, ENT_QUOTES, 'UTF-8') ?>" onerror="this.onerror=null;this.src='/assets/images/default-tour.jpg'">
                    <h2 class="checkout-summary-title"><?= htmlspecialchars($tourTitle, ENT_QUOTES, 'UTF-8') ?></h2>
                    <p class="checkout-summary-destination"><?= htmlspecialchars($tour['diemden'] ?? $tour['destination'] ?? '', ENT_QUOTES, 'UTF-8') ?></p>

                    <div class="checkout-summary-facts">
                        <div>
                            <span>Khởi hành</span>
                            <strong id="summaryStartDate"><?= htmlspecialchars($ngayDiSch, ENT_QUOTES, 'UTF-8') ?></strong>
                        </div>
                        <div>
                            <span>Kết thúc</span>
                            <strong id="summaryEndDate"><?= htmlspecialchars($ngayVeSch, ENT_QUOTES, 'UTF-8') ?></strong>
                        </div>
                        <div>
                            <span>Còn nhận</span>
                            <strong><span id="summarySeats"><?= $soChoConNhan ?></span> chỗ</strong>
                        </div>
                    </div>

                    <div class="checkout-price-row">
                        <span>Người lớn (<span id="adultCountSummary"><?= $adults ?></span> × <span id="adultUnitSummary"><?= number_format($adultPrice, 0, ',', '.') ?></span>đ)</span>
                        <strong id="adultRowTxt"><?= number_format($adults * $adultPrice, 0, ',', '.') ?>đ</strong>
                    </div>
                    <div class="checkout-price-row">
                        <span>Trẻ em (<span id="childCountSummary"><?= $children ?></span> × <span id="childUnitSummary"><?= number_format($childPrice, 0, ',', '.') ?></span>đ)</span>
                        <strong id="childRowTxt"><?= number_format($children * $childPrice, 0, ',', '.') ?>đ</strong>
                    </div>
                    <div class="checkout-price-row">
                        <span>Giảm giá</span>
                        <strong id="discountTxt">−<?= number_format($discountVal, 0, ',', '.') ?>đ</strong>
                    </div>

                    <div class="checkout-total-row">
                        <span>Tổng cộng</span>
                        <strong id="grandTotalTxt"><?= number_format($currentTotal, 0, ',', '.') ?>đ</strong>
                    </div>

                    <div class="checkout-promo-row">
                        <input type="text" name="promo_code" class="form-control checkout-promo-input" placeholder="Mã giảm giá" value="<?= htmlspecialchars($promo_code ?? '', ENT_QUOTES, 'UTF-8') ?>">
                        <button type="submit" formaction="/tour/checkout" formmethod="POST" class="btn-orange-apply">Áp dụng</button>
                    </div>

                    <div id="normalSubmitBox">
                        <button type="submit" id="btnSubmitForm" class="btn-orange-submit">
                            Xác nhận đặt tour <i class="fas fa-arrow-right ms-1"></i>
                        </button>
                    </div>

                    <div id="paypal-button-container" style="display: none;" class="mt-2"></div>
                    <p class="checkout-secure-note"><i class="fas fa-lock me-1"></i> Bảo mật thanh toán SSL · Hỗ trợ tư vấn 24/7</p>
                </aside>
            </div>
        </form>
    </div>
</div>

<script src="https://www.paypal.com/sdk/js?client-id=<?= $_ENV['PAYPAL_CLIENT_ID'] ?? 'test' ?>&currency=USD"></script>
<script>
    let pricePerAdult = <?= (float)$adultPrice ?>;
    let pricePerChild = <?= (float)$childPrice ?>;
    let maxSeats = <?= (int)$soChoConNhan ?>;
    const discountAmount = <?= (float)$discountVal ?>;

    function toggleCustomPickup(selectElement) {
        const noteInput = document.getElementById('pickupAddress');
        if (selectElement.value === 'custom') {
            noteInput.placeholder = 'Vui lòng ghi rõ địa chỉ đón cụ thể của bạn...';
            noteInput.required = true;
            noteInput.focus();
        } else {
            noteInput.placeholder = 'Nhập ghi chú thêm cho hướng dẫn viên nếu có...';
            noteInput.required = false;
        }
    }

    function onScheduleChange(selectElement) {
        const option = selectElement.options[selectElement.selectedIndex];
        maxSeats = parseInt(option.dataset.seats || '0');

        document.getElementById('inputScheduleId').value = option.value;
        document.getElementById('summaryStartDate').innerText = option.dataset.start;
        document.getElementById('summaryEndDate').innerText = option.dataset.end;
        document.getElementById('summarySeats').innerText = maxSeats;

        pricePerAdult = parseFloat(option.dataset.adultPrice || '0');
        pricePerChild = parseFloat(option.dataset.childPrice || '0');
        document.getElementById('adultPriceDetail').innerText = pricePerAdult.toLocaleString('vi-VN');
        document.getElementById('childPriceDetail').innerText = pricePerChild.toLocaleString('vi-VN');
        document.getElementById('adultUnitSummary').innerText = pricePerAdult.toLocaleString('vi-VN');
        document.getElementById('childUnitSummary').innerText = pricePerChild.toLocaleString('vi-VN');

        // Nếu đổi sang đợt ít chỗ hơn số khách đang chọn -> tự động giảm bớt cho vừa đủ chỗ
        let adults = parseInt(document.getElementById('displayAdults').value) || 1;
        let children = parseInt(document.getElementById('displayChildren').value) || 0;

        if (maxSeats > 0 && (adults + children) > maxSeats) {
            let excess = (adults + children) - maxSeats;
            if (children >= excess) {
                children -= excess;
            } else {
                excess -= children;
                children = 0;
                adults = Math.max(1, adults - excess);
            }
            document.getElementById('displayAdults').value = adults;
            document.getElementById('inputAdults').value = adults;
            document.getElementById('displayChildren').value = children;
            document.getElementById('inputChildren').value = children;
            showSeatWarning(`Đợt khởi hành này chỉ còn ${maxSeats} chỗ. Hệ thống đã tự điều chỉnh lại số khách.`);
        } else {
            hideSeatWarning();
        }

        recalculateTotal();
        updateQtyButtonStates();
    }

    function changeQty(type, val) {
        let adults = parseInt(document.getElementById('displayAdults').value) || 1;
        let children = parseInt(document.getElementById('displayChildren').value) || 0;

        // 👉 CHẶN TĂNG SỐ LƯỢNG NẾU ĐÃ CHẠM GIỚI HẠN CHỖ CÒN NHẬN
        if (val > 0 && (adults + children) >= maxSeats) {
            showSeatWarning(`Đã đạt tối đa ${maxSeats} chỗ còn trống của đợt khởi hành này!`);
            updateQtyButtonStates();
            return;
        }

        if (type === 'adults') {
            adults += val;
            if (adults < 1) adults = 1;
            document.getElementById('displayAdults').value = adults;
            document.getElementById('inputAdults').value = adults;
        } else {
            children += val;
            if (children < 0) children = 0;
            document.getElementById('displayChildren').value = children;
            document.getElementById('inputChildren').value = children;
        }

        if ((adults + children) < maxSeats) {
            hideSeatWarning();
        }

        recalculateTotal();
        updateQtyButtonStates();
    }

    function updateQtyButtonStates() {
        const adults = parseInt(document.getElementById('displayAdults').value) || 1;
        const children = parseInt(document.getElementById('displayChildren').value) || 0;
        const total = adults + children;

        // Tự động tìm 4 nút +/- theo thuộc tính onclick
        const btnAdultPlus = document.querySelector("button[onclick=\"changeQty('adults', 1)\"]");
        const btnChildPlus = document.querySelector("button[onclick=\"changeQty('children', 1)\"]");
        const btnAdultMinus = document.querySelector("button[onclick=\"changeQty('adults', -1)\"]");
        const btnChildMinus = document.querySelector("button[onclick=\"changeQty('children', -1)\"]");
        const btnSubmit = document.getElementById('btnSubmitForm');

        const isMaxReached = (total >= maxSeats);

        // Khóa nút + khi đủ chỗ
        [btnAdultPlus, btnChildPlus].forEach(btn => {
            if (!btn) return;
            btn.disabled = isMaxReached;
            btn.style.opacity = isMaxReached ? '0.35' : '1';
            btn.style.cursor = isMaxReached ? 'not-allowed' : 'pointer';
        });

        // Khóa nút - khi ở mức tối thiểu
        if (btnAdultMinus) {
            btnAdultMinus.disabled = (adults <= 1);
            btnAdultMinus.style.opacity = (adults <= 1) ? '0.35' : '1';
            btnAdultMinus.style.cursor = (adults <= 1) ? 'not-allowed' : 'pointer';
        }
        if (btnChildMinus) {
            btnChildMinus.disabled = (children <= 0);
            btnChildMinus.style.opacity = (children <= 0) ? '0.35' : '1';
            btnChildMinus.style.cursor = (children <= 0) ? 'not-allowed' : 'pointer';
        }

        if (isMaxReached && maxSeats > 0) {
            showSeatWarning(`Đã đạt giới hạn tối đa ${maxSeats} chỗ còn nhận cho đợt này.`);
        }

        // Khóa nút Đặt tour nếu hết sạch chỗ
        if (btnSubmit) {
            if (maxSeats <= 0) {
                btnSubmit.disabled = true;
                btnSubmit.innerText = 'Đợt khởi hành đã hết chỗ';
                btnSubmit.style.background = '#94a3b8';
                showSeatWarning('Đợt khởi hành này đã hết chỗ trống. Vui lòng chọn ngày khác.');
            } else {
                btnSubmit.disabled = false;
                btnSubmit.innerHTML = 'Xác nhận đặt tour <i class="fas fa-arrow-right ms-1"></i>';
                btnSubmit.style.background = '';
            }
        }
    }

    function showSeatWarning(msg) {
        let alertBox = document.getElementById('autoSeatLimitAlert');
        if (!alertBox) {
            const passengerGrid = document.querySelector('.checkout-passenger-grid');
            if (!passengerGrid) return;
            alertBox = document.createElement('div');
            alertBox.id = 'autoSeatLimitAlert';
            alertBox.style.cssText = 'margin-top:10px;padding:9px 12px;border-radius:9px;background:#fff7ed;border:1px solid #fed7aa;color:#c2410c;font-size:11px;font-weight:700;display:flex;align-items:center;gap:6px;';
            passengerGrid.parentNode.appendChild(alertBox);
        }
        alertBox.innerHTML = `<i class="fas fa-exclamation-triangle"></i> <span>${msg}</span>`;
        alertBox.style.display = 'flex';
    }

    function hideSeatWarning() {
        const alertBox = document.getElementById('autoSeatLimitAlert');
        if (alertBox) alertBox.style.display = 'none';
    }

    function recalculateTotal() {
        let a = parseInt(document.getElementById('displayAdults').value) || 1;
        let c = parseInt(document.getElementById('displayChildren').value) || 0;
        let rawTotal = (a * pricePerAdult) + (c * pricePerChild);
        let total = Math.max(0, rawTotal - discountAmount);

        document.getElementById('childRowTxt').innerText = `${(c * pricePerChild).toLocaleString('vi-VN')}đ`;
        document.getElementById('adultRowTxt').innerText = `${(a * pricePerAdult).toLocaleString('vi-VN')}đ`;
        document.getElementById('adultCountSummary').innerText = a;
        document.getElementById('childCountSummary').innerText = c;
        document.getElementById('grandTotalTxt').innerText = `${total.toLocaleString('vi-VN')}đ`;
        document.getElementById('inputTotalPrice').value = total;
    }

    function selectPayment(cardElement, targetAction, method) {
        document.querySelectorAll('.payment-method-card').forEach(c => c.classList.remove('selected'));
        cardElement.classList.add('selected');

        const radio = cardElement.querySelector('input[type="radio"]');
        if (radio) radio.checked = true;

        const checkoutForm = document.getElementById('checkoutForm');
        const normalBox = document.getElementById('normalSubmitBox');
        const paypalBox = document.getElementById('paypal-button-container');

        if (method === 'paypal') {
            if (normalBox) normalBox.style.display = 'none';
            if (paypalBox) paypalBox.style.display = 'block';
        } else {
            if (normalBox) normalBox.style.display = 'block';
            if (paypalBox) paypalBox.style.display = 'none';
            if (checkoutForm && targetAction) {
                checkoutForm.action = targetAction;
            }
        }
    }

    // 1. KIỂM TRA SỐ CHỖ REALTIME MỖI 4 GIÂY (ĐỒNG BỘ KHI TAB KHÁC VỪA ĐẶT HẾT CHỖ)
    async function syncLiveSeats() {
        const scheduleId = document.getElementById('inputScheduleId')?.value;
        if (!scheduleId) return;

        try {
            const res = await fetch('/tour/check-seats?schedule_id=' + encodeURIComponent(scheduleId), {
                cache: 'no-store'
            });
            const data = await res.json();
            if (!data.success) return;

            const liveSeats = parseInt(data.seats);
            if (liveSeats !== maxSeats) {
                maxSeats = liveSeats;

                // Cập nhật số chỗ hiển thị trên giao diện ngay lập tức
                const maxHint = document.getElementById('maxSeatsHint');
                const sumSeats = document.getElementById('summarySeats');
                if (maxHint) maxHint.innerText = maxSeats;
                if (sumSeats) sumSeats.innerText = maxSeats;

                // Cập nhật lại text trong option của dropdown đợt khởi hành
                const dropdown = document.getElementById('scheduleDropdown');
                if (dropdown) {
                    const opt = dropdown.options[dropdown.selectedIndex];
                    if (opt) {
                        opt.dataset.seats = maxSeats;
                        opt.text = opt.text.replace(/Còn \d+ chỗ/, 'Còn ' + maxSeats + ' chỗ');
                    }
                }

                // Kiểm tra số khách hiện tại của Tab này so với số chỗ thực tế vừa cập nhật
                const adults = parseInt(document.getElementById('displayAdults').value) || 1;
                const children = parseInt(document.getElementById('displayChildren').value) || 0;

                if (maxSeats <= 0) {
                    showSeatWarning('Rất tiếc! Khách hàng khác vừa đặt hết những chỗ cuối cùng của đợt khởi hành này.');
                } else if ((adults + children) > maxSeats) {
                    showSeatWarning(`Số chỗ trống vừa thay đổi! Hiện chỉ còn đúng ${maxSeats} chỗ trống, vui lòng giảm số lượng khách.`);
                } else {
                    hideSeatWarning();
                }

                updateQtyButtonStates();
            }
        } catch (err) {
            console.warn('Không thể kiểm tra chỗ realtime:', err);
        }
    }

    // 2. KIỂM TRA LẦN CUỐI TRƯỚC KHI CHO SUBMIT FORM ĐẶT TOUR
    let isSubmittingVerified = false;
    document.getElementById('checkoutForm')?.addEventListener('submit', async function(e) {
        if (isSubmittingVerified) return; // Đã kiểm tra xong -> Cho submit thật

        // Nếu đang bấm nút "Áp dụng" mã giảm giá thì cho qua bình thường
        if (e.submitter && e.submitter.formAction && e.submitter.formAction.includes('/tour/checkout')) {
            return;
        }

        e.preventDefault(); // Tạm dừng 0.2s để hỏi server lần cuối

        const scheduleId = document.getElementById('inputScheduleId')?.value;
        const adults = parseInt(document.getElementById('displayAdults').value) || 1;
        const children = parseInt(document.getElementById('displayChildren').value) || 0;
        const requestedQty = adults + children;

        try {
            const res = await fetch('/tour/check-seats?schedule_id=' + encodeURIComponent(scheduleId), {
                cache: 'no-store'
            });
            const data = await res.json();
            if (data.success) {
                maxSeats = parseInt(data.seats);
                document.getElementById('summarySeats').innerText = maxSeats;
                if (document.getElementById('maxSeatsHint')) {
                    document.getElementById('maxSeatsHint').innerText = maxSeats;
                }
            }
        } catch (err) {}

        if (maxSeats <= 0 || requestedQty > maxSeats) {
            updateQtyButtonStates();
            Swal.fire({
                icon: 'warning',
                title: maxSeats <= 0 ? 'Đợt khởi hành đã hết chỗ!' : 'Không đủ chỗ trống!',
                text: maxSeats <= 0 ?
                    'Rất tiếc, vừa có khách hàng khác đặt hết chỗ của đợt này. Vui lòng chọn ngày khởi hành khác.' : `Hiện tại đợt này chỉ còn ${maxSeats} chỗ trống (bạn đang chọn ${requestedQty} khách). Vui lòng điều chỉnh lại số lượng!`,
                confirmButtonColor: '#0d9488',
                customClass: {
                    popup: 'rounded-4'
                }
            });
            return;
        }

        // Còn đủ chỗ -> Cho phép gửi form đi (Lúc này ở Backend vẫn có khóa FOR UPDATE bảo vệ thêm 1 lớp nữa!)
        isSubmittingVerified = true;
        this.submit();
    });

    // Khởi tạo trạng thái nút và bật vòng lặp kiểm tra chỗ mỗi 4 giây
    document.addEventListener('DOMContentLoaded', function() {
        updateQtyButtonStates();
        setInterval(syncLiveSeats, 4000);
    });
</script>


<?php require_once __DIR__ . '/../layouts/footer.php'; ?>