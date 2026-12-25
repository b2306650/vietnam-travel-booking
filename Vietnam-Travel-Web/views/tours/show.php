<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<style>
    .tour-detail-container {
        padding-top: 105px;
        padding-bottom: 60px;
        background: #f8fafc;
        font-family: 'Be Vietnam Pro', sans-serif;
    }

    /* KHUNG ẢNH BÌA LỚN CỦA TOUR */
    .tour-main-img-box {
        position: relative;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        height: 440px;
        background: #e2e8f0;
    }

    .tour-main-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: 0.3s ease;
    }

    .gallery-thumbnails-strip {
        display: flex;
        gap: 12px;
        margin-top: 15px;
        overflow-x: auto;
        padding-bottom: 8px;
    }

    .gallery-thumb {
        width: 90px;
        height: 60px;
        border-radius: 10px;
        object-fit: cover;
        cursor: pointer;
        border: 2px solid transparent;
        transition: 0.2s;
        opacity: 0.7;
    }

    .gallery-thumb:hover,
    .gallery-thumb.active {
        opacity: 1;
        border-color: #559942;
        transform: translateY(-2px);
    }

    .tour-card-box {
        border: 1px solid #e2e8f0;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.03);
        border-radius: 20px;
        background: #fff;
    }

    .booking-sidebar-box {
        background: #ffffff;
        border: 1px solid #f1f5f9;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.04);
        border-radius: 20px;
        padding: 30px;
    }

    .booking-input-readonly {
        background-color: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 10px 15px;
        font-size: 13.5px;
        color: #334155;
        font-weight: 600;
        width: 100%;
    }

    .btn-green-book {
        background-color: #559942;
        color: white;
        border-radius: 12px;
        font-weight: 700;
        padding: 14px;
        border: none;
        width: 100%;
        font-size: 15px;
        transition: 0.3s;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        text-decoration: none;
    }

    .btn-green-book:hover {
        background-color: #448033;
        color: white;
        box-shadow: 0 4px 15px rgba(85, 153, 66, 0.3);
    }

    /* LỊCH TRÌNH TỪNG NGÀY */
    .custom-timeline-item {
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        margin-bottom: 10px;
        overflow: hidden;
        background: #fff;
    }

    .custom-timeline-header {
        padding: 15px 20px;
        font-weight: 700;
        color: #0f172a;
        cursor: pointer;
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: #fff;
    }

    .custom-timeline-header:hover {
        background: #f8fafc;
    }

    .custom-timeline-body {
        padding: 16px 20px;
        border-top: 1px solid #f1f5f9;
        font-size: 14px;
        line-height: 1.8;
        color: #475569;
        display: none;
        background: #fafafa;
    }

    .custom-timeline-item.active .custom-timeline-body {
        display: block;
    }

    .custom-timeline-item.active .fa-chevron-down {
        transform: rotate(180deg);
    }

    /* BADGE ĐIỂM KHỞI HÀNH & ĐIỂM ĐÓN */
    .pickup-meta-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 14px;
        border-radius: 50px;
        background: #f1f5f9;
        color: #334155;
        font-size: 12px;
        font-weight: 700;
        border: 1px solid #e2e8f0;
    }

    .pickup-meta-pill i {
        color: #0d9488;
    }
</style>

<div class="tour-detail-container">
    <div class="container">
        <?php
        $tourId          = $tour['matour'] ?? $tour['MaTour'] ?? $tour['id'] ?? '';
        $title           = $tour['tentour'] ?? $tour['TenTour'] ?? $tour['title'] ?? '';
        $coverImg        = !empty($tour['anhbia']) ? $tour['anhbia'] : (!empty($tour['cover_image']) ? $tour['cover_image'] : 'https://images.unsplash.com/photo-1559592413-7cec4d0cae2b?w=800');
        $desc            = $tour['mota'] ?? $tour['MoTa'] ?? $tour['description'] ?? '';
        $dest            = $tour['diemden'] ?? $tour['DiemDen'] ?? $tour['destination'] ?? '';
        $departurePoint  = $tour['diem_khoi_hanh'] ?? $tour['diemkhoihanh'] ?? $tour['DiemKhoiHanh'] ?? 'TP. Hồ Chí Minh';
        $durationDays    = (int)($tour['songay'] ?? $tour['SoNgay'] ?? $tour['duration_days'] ?? 4);
        $schedules       = $tour['schedules'] ?? [];
        $gallery         = $tour['gallery'] ?? [];

        // Lấy ngày và giá của đợt đầu tiên
        $firstSch       = $schedules[0] ?? [];
        $startDate      = !empty($firstSch['start_date']) ? date('d-m-Y', strtotime($firstSch['start_date'])) : (!empty($firstSch['ngaydi']) ? date('d-m-Y', strtotime($firstSch['ngaydi'])) : '09-12-2026');
        $endDate        = !empty($firstSch['end_date']) ? date('d-m-Y', strtotime($firstSch['end_date'])) : (!empty($firstSch['ngayve']) ? date('d-m-Y', strtotime($firstSch['ngayve'])) : '12-12-2026');
        $remainingSeats = (int)($firstSch['remaining_seats'] ?? $firstSch['sochotrong'] ?? 24);
        $adultPrice     = (float)($firstSch['adult_price'] ?? 300000);
        $childPrice     = (float)($firstSch['child_price'] ?? 200000);
        ?>

        <div class="row g-5">
            <!-- ================= CỘT TRÁI: TIÊU ĐỀ, ẢNH BÌA LỚN VÀ THÔNG TIN ================= -->
            <div class="col-lg-8">
                <!-- SAO ĐÁNH GIÁ -->
                <div class="mb-2 text-warning fs-5">
                    <?php for ($star = 1; $star <= 5; $star++): ?>
                        <i class="fas fa-star <?= $star <= (int)round((float)($reviewStats['average'] ?? 0)) ? '' : 'text-secondary opacity-25' ?>"></i>
                    <?php endfor; ?>
                    <span class="text-muted small ms-2 fs-6"><?= number_format((float)($reviewStats['average'] ?? 0), 1) ?> / 5 (<?= (int)($reviewStats['total'] ?? 0) ?> đánh giá)</span>
                </div>

                <h1 class="fw-bold mb-3" style="color: #0f172a; font-size: 30px;"><?= htmlspecialchars($title) ?></h1>

                <!-- 👉 BỔ SUNG: HUY HIỆU ĐIỂM KHỞI HÀNH & ĐIỂM ĐÓN KHÁCH -->
                <div class="d-flex flex-wrap gap-2 mb-4">
                    <span class="pickup-meta-pill">
                        <i class="fas fa-map-pin text-danger"></i> Khởi hành: <b><?= htmlspecialchars($departurePoint) ?></b>
                    </span>
                    <span class="pickup-meta-pill">
                        <i class="fas fa-bus text-success"></i> Điểm đón: <b>Sân bay / Khách sạn trung tâm</b>
                    </span>
                    <span class="pickup-meta-pill">
                        <i class="fas fa-location-arrow text-primary"></i> Điểm đến: <b><?= htmlspecialchars($dest) ?></b>
                    </span>
                </div>

                <!-- ẢNH CHÍNH & ALBUM ẢNH -->
                <div class="mb-5">
                    <div class="tour-main-img-box">
                        <img id="mainTourPhoto" src="<?= htmlspecialchars($coverImg) ?>" class="tour-main-img" alt="Tour Cover">
                    </div>

                    <?php if (!empty($gallery)): ?>
                        <div class="gallery-thumbnails-strip">
                            <img src="<?= htmlspecialchars($coverImg) ?>" class="gallery-thumb active" onclick="switchPhoto(this, '<?= htmlspecialchars($coverImg) ?>')">
                            <?php foreach ($gallery as $img):
                                $imgPath = $img['duongdananh'] ?? $img['DuongDanAnh'] ?? '';
                            ?>
                                <?php if ($imgPath): ?>
                                    <img src="<?= htmlspecialchars($imgPath) ?>" class="gallery-thumb" onclick="switchPhoto(this, '<?= htmlspecialchars($imgPath) ?>')">
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- ĐIỂM NHẤN -->
                <div class="mb-5">
                    <h3 class="fw-bold mb-3" style="color: #1e293b;">Khám phá Tours</h3>
                    <h6 class="fw-bold text-uppercase text-secondary mb-2" style="font-size: 12px; letter-spacing: 0.5px;">ĐIỂM NHẤN</h6>
                    <div class="p-4 bg-white rounded-4 border text-muted" style="line-height: 1.8; font-size: 14.5px;">
                        <?= nl2br(htmlspecialchars($desc)) ?>
                    </div>
                </div>

                <!-- BAO GỒM VÀ KHÔNG BAO GỒM -->
                <div class="row g-4 mb-5">
                    <div class="col-md-6">
                        <div class="p-4 border rounded-4 bg-white h-100 shadow-sm">
                            <h5 class="fw-bold text-dark mb-3" style="font-size: 16px;">Bao gồm và không bao gồm</h5>
                            <ul class="list-unstyled mb-0" style="font-size: 13.5px; line-height: 2.2; color: #475569;">
                                <li><i class="fas fa-check text-success me-2"></i> Xe đời mới đưa đón tại điểm hẹn cố định / Sân bay</li>
                                <li><i class="fas fa-check text-success me-2"></i> Dịch vụ đón và trả khách theo lịch trình</li>
                                <li><i class="fas fa-check text-success me-2"></i> 1 bữa ăn mỗi ngày kèm nước uống</li>
                                <li><i class="fas fa-check text-success me-2"></i> Vé tham quan trọn gói các danh thắng trong tour</li>
                                <li><i class="fas fa-check text-success me-2"></i> Hướng dẫn viên suốt tuyến tận tình chăm sóc</li>
                            </ul>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="p-4 border rounded-4 bg-white h-100 shadow-sm">
                            <h5 class="fw-bold text-dark mb-3" style="font-size: 16px;">Không bao gồm</h5>
                            <ul class="list-unstyled mb-0" style="font-size: 13.5px; line-height: 2.2; color: #475569;">
                                <li><i class="fas fa-times text-warning me-2"></i> Tiền boa (tip) cho tài xế và Hướng dẫn viên</li>
                                <li><i class="fas fa-times text-warning me-2"></i> Đón và trả khách tại khách sạn nằm ngoài phạm vi</li>
                                <li><i class="fas fa-times text-warning me-2"></i> Đồ ăn &amp; đồ uống gọi thêm ngoài suất</li>
                                <li><i class="fas fa-times text-warning me-2"></i> Chi phí cá nhân phát sinh ngoài chương trình</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- LỊCH TRÌNH CHI TIẾT TỪNG NGÀY -->
                <div class="mb-5">
                    <h3 class="fw-bold mb-4" style="color: #1e293b;">Lịch trình chi tiết từng ngày</h3>
                    <div id="itineraryContainer">
                        <?php
                        $itineraryDays = json_decode($tour['lichtrinh'] ?? $tour['LichTrinh'] ?? '[]', true);
                        if (!empty($itineraryDays)):
                            foreach ($itineraryDays as $index => $item):
                        ?>
                                <div class="custom-timeline-item <?= $index === 0 ? 'active' : '' ?>">
                                    <div class="custom-timeline-header" onclick="toggleTimeline(this)">
                                        <span>
                                            <i class="fas fa-calendar-check text-success me-2"></i>
                                            Ngày <?= $item['day'] ?? ($index + 1) ?> - <?= htmlspecialchars($item['title'] ?? '') ?>
                                        </span>
                                        <i class="fas fa-chevron-down text-muted" style="transition: 0.3s;"></i>
                                    </div>
                                    <div class="custom-timeline-body">
                                        <?= nl2br(htmlspecialchars($item['content'] ?? '')) ?>
                                    </div>
                                </div>
                            <?php endforeach;
                        else: ?>
                            <div class="p-4 bg-white rounded-4 border text-muted">Chưa có lịch trình chi tiết cho tour này.</div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- ĐÁNH GIÁ CỦA KHÁCH HÀNG -->
                <div class="tour-card-box p-4 mb-5" id="tour-reviews">
                    <h4 class="fw-bold text-dark mb-4"><i class="fas fa-comments text-success me-2"></i> Đánh giá từ du khách</h4>
                    <div class="d-flex flex-column gap-3">
                        <?php if (!empty($reviews)): ?>
                            <?php foreach ($reviews as $review): ?>
                                <article id="review-<?= htmlspecialchars($review['review_id'] ?? $review['id'] ?? $review['madanhgia'] ?? '', ENT_QUOTES, 'UTF-8') ?>" class="p-3 rounded-4 bg-light d-flex gap-3" style="scroll-margin-top: 100px;">
                                    <div style="width:44px;height:44px;border-radius:50%;background:#559942;color:#fff;display:flex;align-items:center;justify-content:center;font-weight:bold;">
                                        <?= strtoupper(substr($review['username'] ?? 'K', 0, 1)) ?>
                                    </div>
                                    <div>
                                        <div class="d-flex align-items-center gap-2">
                                            <h6 class="fw-bold text-dark mb-0"><?= htmlspecialchars($review['username'] ?? 'Khách hàng') ?></h6>
                                            <span class="text-warning small">
                                                <?php for ($star = 1; $star <= 5; $star++): ?>
                                                    <i class="fas fa-star <?= $star <= (int)($review['rating'] ?? 5) ? '' : 'text-secondary opacity-25' ?>"></i>
                                                <?php endfor; ?>
                                            </span>
                                        </div>
                                        <small class="text-muted"><?= date('d/m/Y', strtotime($review['created_at'] ?? 'now')) ?></small>
                                        <p class="text-secondary small mt-2 mb-0"><?= nl2br(htmlspecialchars($review['comment'] ?? '')) ?></p>
                                    </div>
                                </article>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p class="text-muted mb-0">Tour này chưa có đánh giá nào.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- ================= CỘT PHẢI: KHUNG ĐẶT TOUR ================= -->
            <div class="col-lg-4">
                <div class="booking-sidebar-box sticky-top" style="top: 105px;">
                    <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom">
                        <h4 class="fw-bold text-dark mb-0" style="font-size: 18px;">Đặt Tour</h4>
                        <span class="small text-success fw-bold">Còn <span id="bookingRemainingSeats"><?= $remainingSeats ?></span> chỗ</span>
                    </div>

                    <form action="/tour/checkout" method="POST">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token ?? '', ENT_QUOTES, 'UTF-8') ?>">
                        <input type="hidden" name="tour_id" value="<?= htmlspecialchars($tourId, ENT_QUOTES, 'UTF-8') ?>">

                        <!-- CHỌN ĐỢT KHỞI HÀNH -->
                        <div class="mb-3">
                            <label class="form-label text-muted small fw-bold">Chọn đợt khởi hành *</label>
                            <select name="schedule_id" class="form-select booking-input-readonly" required onchange="updateBookingDates(this)">
                                <?php foreach ($schedules as $s):
                                    $sId    = $s['id'] ?? $s['malichtrinh'] ?? '';
                                    $sStart = !empty($s['start_date']) ? date('d-m-Y', strtotime($s['start_date'])) : (!empty($s['ngaydi']) ? date('d-m-Y', strtotime($s['ngaydi'])) : '09-12-2026');
                                    $sEnd   = !empty($s['end_date']) ? date('d-m-Y', strtotime($s['end_date'])) : (!empty($s['ngayve']) ? date('d-m-Y', strtotime($s['ngayve'])) : '12-12-2026');
                                    $sSeats = (int)($s['remaining_seats'] ?? $s['sochotrong'] ?? 24);
                                    $sAdult = (float)($s['adult_price'] ?? $adultPrice);
                                    $sChild = (float)($s['child_price'] ?? $childPrice);
                                ?>
                                    <option value="<?= htmlspecialchars($sId) ?>"
                                        data-start="<?= $sStart ?>"
                                        data-end="<?= $sEnd ?>"
                                        data-seats="<?= $sSeats ?>"
                                        data-adult="<?= number_format($sAdult, 0, ',', '.') ?>"
                                        data-child="<?= number_format($sChild, 0, ',', '.') ?>">
                                        <?= $sStart ?> &rarr; <?= $sEnd ?> (Còn <?= $sSeats ?> chỗ)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label class="small text-muted fw-bold mb-1">Ngày bắt đầu</label>
                                <input type="text" id="displayStartDate" class="booking-input-readonly" value="<?= $startDate ?>" readonly>
                            </div>
                            <div class="col-6">
                                <label class="small text-muted fw-bold mb-1">Ngày kết thúc</label>
                                <input type="text" id="displayEndDate" class="booking-input-readonly" value="<?= $endDate ?>" readonly>
                            </div>
                        </div>

                        <!-- 👉 BỔ SUNG: THÔNG TIN KHỞI HÀNH & ĐIỂM ĐÓN TRONG KHUNG ĐẶT TOUR -->
                        <div class="d-flex justify-content-between align-items-center mb-2 pt-2">
                            <span class="small text-muted fw-bold">Thời gian :</span>
                            <span class="small fw-bold text-dark"><?= $durationDays ?> ngày <?= max(1, $durationDays - 1) ?> đêm</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="small text-muted fw-bold">Điểm khởi hành :</span>
                            <span class="small fw-bold text-dark"><i class="fas fa-map-pin text-danger me-1"></i><?= htmlspecialchars($departurePoint) ?></span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="small text-muted fw-bold">Điểm đón khách :</span>
                            <span class="small fw-bold text-success"><i class="fas fa-bus me-1"></i>Điểm hẹn / Sân bay</span>
                        </div>

                        <hr class="text-muted opacity-25 my-3">

                        <!-- BẢNG GIÁ VÉ -->
                        <div class="mb-4">
                            <div class="small fw-bold text-muted mb-2">Giá vé tham khảo</div>
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="small text-muted">Người lớn</span>
                                <span class="small fw-bold text-dark" id="dispAdultPrice"><?= number_format($adultPrice, 0, ',', '.') ?> VND</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="small text-muted">Trẻ em</span>
                                <span class="small fw-bold text-dark" id="dispChildPrice"><?= number_format($childPrice, 0, ',', '.') ?> VND</span>
                            </div>
                        </div>

                        <input type="hidden" name="adults" value="1">
                        <input type="hidden" name="children" value="0">

                        <button type="submit" class="btn-green-book">
                            Đặt Ngay <i class="fas fa-location-arrow"></i>
                        </button>

                        <div class="text-center mt-3">
                            <small class="text-muted">Bạn cần trợ giúp không?</small>
                        </div>
                    </form>
                </div>

                <div class="booking-sidebar-box mt-4 p-4">
                    <h5 class="fw-bold text-dark mb-3" style="font-size: 16px;">Cần trợ giúp?</h5>
                    <p class="small text-muted mb-2"><i class="fas fa-envelope text-warning me-2"></i> hello@vietnamtravel.vn</p>
                    <p class="small text-muted mb-0"><i class="fas fa-phone-alt text-success me-2"></i> +84 123 456 789</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function switchPhoto(thumbElement, fullUrl) {
        document.getElementById('mainTourPhoto').src = fullUrl;
        document.querySelectorAll('.gallery-thumb').forEach(el => el.classList.remove('active'));
        thumbElement.classList.add('active');
    }

    function toggleTimeline(headerElement) {
        const item = headerElement.closest('.custom-timeline-item');
        item.classList.toggle('active');
    }

    function updateBookingDates(select) {
        const option = select.options[select.selectedIndex];
        if (option) {
            document.getElementById('displayStartDate').value = option.getAttribute('data-start');
            document.getElementById('displayEndDate').value = option.getAttribute('data-end');
            document.getElementById('bookingRemainingSeats').innerText = option.getAttribute('data-seats');
            if (option.getAttribute('data-adult')) {
                document.getElementById('dispAdultPrice').innerText = option.getAttribute('data-adult') + ' VND';
            }
            if (option.getAttribute('data-child')) {
                document.getElementById('dispChildPrice').innerText = option.getAttribute('data-child') + ' VND';
            }
        }
    }
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>