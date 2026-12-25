<?php
$field = static function ($upper, $lower, $default = '') use ($tour) {
    return $tour[$upper] ?? $tour[$lower] ?? $default;
};
$tourId      = $field('MaTour', 'matour');
$status      = $field('TrangThai', 'trangthai');
$tourName    = $field('TenTour', 'tentour');
$coverImage  = $field('Anhbia', 'anhbia');
$days        = (int)$field('SoNgay', 'songay', 1);
$nights      = max(0, $days - 1);
$startCity   = $field('diem_khoi_hanh', 'diem_khoi_hanh', 'TP. Hồ Chí Minh');
$pickupRaw   = $field('diem_don_chi_tiet', 'diem_don_chi_tiet', '');

$itinerary = json_decode($field('LichTrinh', 'lichtrinh', '[]'), true);
if (!is_array($itinerary)) {
    $itinerary = [];
}

$db = null;
try {
    $db = Database::getInstance()->getConnection();
} catch (Throwable $e) {
}

// Tách danh sách điểm đón (ưu tiên điểm riêng của tour, trống thì lấy từ bảng diem_don_mac_dinh đang hoạt động)
$pickupPoints = [];
if (!empty(trim((string)$pickupRaw))) {
    $pickupPoints = array_values(array_filter(array_map('trim', preg_split('/[\r\n,;\|]+/', $pickupRaw))));
}

if (empty($pickupPoints) && $db) {
    $lowerCity = mb_strtolower(trim((string)$startCity), 'UTF-8');
    $searchCity = $startCity;
    if (strpos($lowerCity, 'hồ chí minh') !== false || strpos($lowerCity, 'hcm') !== false || strpos($lowerCity, 'sài gòn') !== false) {
        $searchCity = 'Hồ Chí Minh';
    } elseif (strpos($lowerCity, 'hà nội') !== false || strpos($lowerCity, 'ha noi') !== false) {
        $searchCity = 'Hà Nội';
    } elseif (strpos($lowerCity, 'đà nẵng') !== false || strpos($lowerCity, 'da nang') !== false) {
        $searchCity = 'Đà Nẵng';
    }

    try {
        $pickupStmt = $db->prepare("
            SELECT ten_diem_don
            FROM diem_don_mac_dinh
            WHERE thanh_pho ILIKE ?
              AND COALESCE(dang_hoat_dong, TRUE) = TRUE
            ORDER BY id ASC
        ");
        $pickupStmt->execute(['%' . trim($searchCity) . '%']);
        $pickupPoints = $pickupStmt->fetchAll(PDO::FETCH_COLUMN);
    } catch (Throwable $e) {
    }
}

if (empty($pickupPoints)) {
    $pickupPoints = ["Điểm tập trung trung tâm tại {$startCity}"];
}

// Lấy bộ sưu tập ảnh
$galleryImages = [];
if (!empty($coverImage)) {
    $galleryImages[] = $coverImage;
}
if ($db) {
    try {
        $imgStmt = $db->prepare("SELECT DuongDanAnh FROM HINH_ANH_TOUR WHERE MaTour = ?");
        $imgStmt->execute([$tourId]);
        while ($row = $imgStmt->fetch(PDO::FETCH_ASSOC)) {
            $url = $row['duongdananh'] ?? $row['DuongDanAnh'] ?? '';
            if ($url && !in_array($url, $galleryImages, true)) {
                $galleryImages[] = $url;
            }
        }
    } catch (Throwable $e) {
    }
}

$todayStr = date('Y-m-d');

$classifySchedule = static function ($sch) use ($todayStr) {
    $st = strtoupper(trim((string)($sch['TrangThai'] ?? $sch['trangthai'] ?? '')));
    $startRaw = $sch['NgayDi'] ?? $sch['ngaydi'] ?? '';
    $endRaw   = $sch['NgayVe'] ?? $sch['ngayve'] ?? $startRaw;
    $startStr = $startRaw ? date('Y-m-d', strtotime($startRaw)) : '';
    $endStr   = $endRaw ? date('Y-m-d', strtotime($endRaw)) : $startStr;
    $remSeats = (int)($sch['SoChoTrong'] ?? $sch['sochotrong'] ?? 0);

    if ($st === 'DA_HUY') {
        return ['prio' => 4, 'group' => 'cancelled', 'label' => 'Đã hủy', 'pill' => 'bg-danger-subtle text-danger', 'start' => $startStr, 'active_sale' => false];
    }
    if ($st === 'HOAN_THANH' || ($endStr !== '' && $endStr < $todayStr)) {
        return ['prio' => 3, 'group' => 'completed', 'label' => 'Hoàn thành', 'pill' => 'bg-secondary-subtle text-secondary', 'start' => $startStr, 'active_sale' => false];
    }
    if ($st === 'DANG_DI' || $st === 'DANG_DIEN_RA' || ($startStr !== '' && $startStr <= $todayStr && $todayStr <= $endStr)) {
        return ['prio' => 1, 'group' => 'upcoming', 'label' => 'Đang diễn ra', 'pill' => 'bg-info-subtle text-info-emphasis', 'start' => $startStr, 'active_sale' => true];
    }
    if ($st === 'HET_CHO' || $st === 'DU_KHACH' || $remSeats <= 0) {
        return ['prio' => 2, 'group' => 'upcoming', 'label' => 'Đủ khách', 'pill' => 'bg-warning-subtle text-warning-emphasis', 'start' => $startStr, 'active_sale' => true];
    }
    return ['prio' => 2, 'group' => 'upcoming', 'label' => 'Còn chỗ', 'pill' => 'bg-success-subtle text-success', 'start' => $startStr, 'active_sale' => true];
};

if (!empty($schedules)) {
    usort($schedules, static function ($a, $b) use ($classifySchedule) {
        $infoA = $classifySchedule($a);
        $infoB = $classifySchedule($b);

        if ($infoA['prio'] !== $infoB['prio']) {
            return $infoA['prio'] <=> $infoB['prio'];
        }
        if ($infoA['prio'] <= 2) {
            return strcmp($infoA['start'], $infoB['start']);
        }
        return strcmp($infoB['start'], $infoA['start']);
    });
}

$activeSchedulesCount = 0;
$totalSeatsRemaining  = 0;
$totalSeatsCapacity   = 0;
$maxTourSeats         = (int)$field('SoChoToiDa', 'sochotoida', 25);

foreach ($schedules as $sch) {
    $info = $classifySchedule($sch);
    if ($info['active_sale']) {
        $activeSchedulesCount++;
        $rem         = (int)($sch['SoChoTrong'] ?? $sch['sochotrong'] ?? 0);
        $bookedInSch = (int)($sch['SoKhachDaDat'] ?? $sch['sokhachdadat'] ?? 0);
        $cap         = $rem + $bookedInSch;
        $totalSeatsRemaining += $rem;
        $totalSeatsCapacity  += $cap;
    }
}

$bookedSeats = (int)$field('TongSoKhach', 'tongsokhach', 0);
$fillPercent = ($totalSeatsCapacity > 0) ? min(100, max(0, round(($totalSeatsRemaining / $totalSeatsCapacity) * 100))) : 0;
?>

<style>
    .saas-detail-wrap {
        font-family: 'Be Vietnam Pro', sans-serif;
        color: #0f172a;
    }

    .saas-hero-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 24px 28px;
        margin-bottom: 20px;
        box-shadow: 0 4px 20px rgba(15, 23, 42, 0.03);
    }

    .pill-tag {
        font-size: 11.5px;
        font-weight: 700;
        padding: 4px 12px;
        border-radius: 50px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .pill-code {
        background: #f1f5f9;
        color: #475569;
        border: 1px solid #e2e8f0;
    }

    .pill-active {
        background: #ecfdf5;
        color: #059669;
        border: 1px solid #a7f3d0;
    }

    .pill-paused {
        background: #fef2f2;
        color: #dc2626;
        border: 1px solid #fecaca;
    }

    .pill-duration {
        background: #f0fdfa;
        color: #0d9488;
        border: 1px solid #ccfbf1;
    }

    .btn-saas {
        border-radius: 10px;
        padding: 7px 14px;
        font-size: 12.5px;
        font-weight: 700;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: 0.2s;
    }

    .btn-saas-light {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        color: #334155;
    }

    .btn-saas-light:hover {
        background: #f8fafc;
        color: #0f172a;
    }

    .btn-saas-soft-teal {
        background: #ccfbf1;
        border: 1px solid #99f6e4;
        color: #0f766e;
    }

    .btn-saas-soft-teal:hover {
        background: #99f6e4;
    }

    .btn-saas-teal {
        background: #0d9488;
        border: 1px solid #0d9488;
        color: #ffffff;
    }

    .btn-saas-teal:hover {
        background: #0f766e;
        color: #ffffff;
    }

    .hero-split-body {
        display: flex;
        align-items: center;
        gap: 22px;
    }

    .hero-main-thumb {
        width: 215px;
        height: 132px;
        flex-shrink: 0;
        border-radius: 14px;
        overflow: hidden;
        border: 1px solid #e2e8f0;
        cursor: pointer;
        background: #f1f5f9;
    }

    .hero-main-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.25s ease;
    }

    .hero-main-thumb:hover img {
        transform: scale(1.04);
    }

    .hero-info-col {
        flex: 1;
        min-width: 0;
    }

    .hero-mini-thumbs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    .hero-mini-thumb-item {
        width: 54px;
        height: 40px;
        border-radius: 8px;
        overflow: hidden;
        border: 2px solid transparent;
        cursor: pointer;
        opacity: 0.65;
        transition: 0.2s;
    }

    .hero-mini-thumb-item:hover,
    .hero-mini-thumb-item.active {
        opacity: 1;
        border-color: #0d9488;
        box-shadow: 0 2px 8px rgba(13, 148, 136, 0.2);
    }

    .hero-mini-thumb-item img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    @media (max-width: 767px) {
        .hero-split-body {
            flex-direction: column;
            align-items: flex-start;
        }

        .hero-main-thumb {
            width: 100%;
            height: 185px;
        }
    }

    .saas-kpi-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 18px;
        margin-bottom: 20px;
    }

    .saas-kpi-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 18px;
        padding: 20px 24px;
        box-shadow: 0 2px 10px rgba(15, 23, 42, 0.02);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .kpi-top-label {
        font-size: 12.5px;
        color: #64748b;
        font-weight: 600;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .kpi-big-num {
        font-size: 24px;
        font-weight: 850;
        color: #0d9488;
        margin: 8px 0 4px;
        letter-spacing: -0.5px;
    }

    .kpi-big-num.dark {
        color: #0f172a;
    }

    .kpi-sub-note {
        font-size: 12px;
        color: #64748b;
    }

    .kpi-progress-track {
        height: 6px;
        background: #e2e8f0;
        border-radius: 10px;
        overflow: hidden;
        margin-top: 10px;
    }

    .kpi-progress-fill {
        height: 100%;
        background: #0d9488;
        border-radius: 10px;
    }

    .saas-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 24px 26px;
        margin-bottom: 20px;
        box-shadow: 0 2px 12px rgba(15, 23, 42, 0.02);
    }

    .saas-tabs-bar {
        display: flex;
        gap: 24px;
        border-bottom: 1px solid #e2e8f0;
        margin-bottom: 22px;
        flex-wrap: wrap;
    }

    .saas-tab-btn {
        background: none;
        border: none;
        padding: 0 0 12px 0;
        font-size: 13.5px;
        font-weight: 700;
        color: #64748b;
        cursor: pointer;
        position: relative;
        transition: 0.2s;
    }

    .saas-tab-btn:hover {
        color: #0f172a;
    }

    .saas-tab-btn.active {
        color: #0d9488;
    }

    .saas-tab-btn.active::after {
        content: '';
        position: absolute;
        bottom: -1px;
        left: 0;
        right: 0;
        height: 2.5px;
        background: #0d9488;
        border-radius: 2px;
    }

    .day-schedule-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px 20px;
        margin-bottom: 12px;
    }

    .day-badge-teal {
        background: #0d9488;
        color: #ffffff;
        font-size: 11px;
        font-weight: 800;
        padding: 3px 10px;
        border-radius: 6px;
        margin-right: 8px;
    }

    .meta-row-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 10px 0;
        border-bottom: 1px solid #f1f5f9;
        font-size: 13px;
    }

    .meta-row-item:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }

    .meta-row-item span {
        color: #64748b;
    }

    .meta-row-item strong {
        color: #0f172a;
        font-weight: 700;
        text-align: right;
    }

    .pickup-dot-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .pickup-dot-list li {
        position: relative;
        padding-left: 18px;
        font-size: 13px;
        color: #334155;
        margin-bottom: 9px;
        line-height: 1.4;
    }

    .pickup-dot-list li::before {
        content: '';
        position: absolute;
        left: 0;
        top: 6px;
        width: 7px;
        height: 7px;
        border-radius: 50%;
        border: 2px solid #0d9488;
        background: #ffffff;
    }

    .sch-filter-pills {
        display: flex;
        gap: 6px;
        flex-wrap: wrap;
        margin-bottom: 14px;
    }

    .sch-filter-pill {
        border: 1px solid #e2e8f0;
        background: #f8fafc;
        color: #475569;
        padding: 4px 12px;
        border-radius: 50px;
        font-size: 11.5px;
        font-weight: 700;
        cursor: pointer;
        transition: 0.2s;
    }

    .sch-filter-pill.active {
        background: #ccfbf1;
        color: #0f766e;
        border-color: #99f6e4;
    }

    .sch-scroll-box {
        max-height: 440px;
        overflow-y: auto;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
    }

    .sch-scroll-box thead th {
        position: sticky;
        top: 0;
        z-index: 2;
        background: #f8fafc;
        box-shadow: inset 0 -1px 0 #e2e8f0;
    }

    @media (max-width: 991px) {
        .saas-kpi-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="saas-detail-wrap">
    <div class="saas-hero-card">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 pb-3 mb-4 border-bottom">
            <div class="d-flex flex-wrap align-items-center gap-2">
                <span class="pill-tag pill-code">TOUR : <?= htmlspecialchars($tourId, ENT_QUOTES, 'UTF-8') ?></span>
                <span class="pill-tag <?= $status === 'DANG_BAN' ? 'pill-active' : 'pill-paused' ?>">
                    <i class="far fa-check-circle"></i> <?= $status === 'DANG_BAN' ? 'Đang mở bán' : 'Tạm ngưng' ?>
                </span>
                <span class="pill-tag pill-duration">
                    <?= $days ?> ngày <?= $nights ?> đêm
                </span>
            </div>

            <div class="d-flex flex-wrap gap-2">
                <a href="/admin/tours" class="btn-saas btn-saas-light">
                    <i class="fas fa-arrow-left"></i> Danh sách
                </a>
                <a href="/tour/detail/<?= rawurlencode($tourId) ?>" target="_blank" class="btn-saas btn-saas-light">
                    <i class="fas fa-external-link-alt"></i> Xem trang khách
                </a>
                <a href="/admin/tours/schedules/<?= rawurlencode($tourId) ?>" class="btn-saas btn-saas-soft-teal">
                    <i class="far fa-calendar-alt"></i> Lịch khởi hành
                </a>
                <a href="/admin/tours/edit/<?= rawurlencode($tourId) ?>" class="btn-saas btn-saas-teal">
                    <i class="far fa-edit"></i> Chỉnh sửa Tour
                </a>
            </div>
        </div>

        <div class="hero-split-body">
            <div class="hero-main-thumb" onclick="previewSaasImage(document.getElementById('heroMainImg').src)" title="Bấm để phóng to ảnh">
                <img id="heroMainImg" src="<?= htmlspecialchars($galleryImages[0] ?? 'https://images.unsplash.com/photo-1559592413-7cec4d0cae2b?w=800', ENT_QUOTES, 'UTF-8') ?>" alt="Tour image">
            </div>

            <div class="hero-info-col">
                <h1 class="h4 fw-bold text-dark mb-2" style="letter-spacing: -0.4px; font-size: 23px;">
                    <?= htmlspecialchars($tourName, ENT_QUOTES, 'UTF-8') ?>
                </h1>

                <div class="d-flex flex-wrap gap-3 text-secondary mb-3" style="font-size: 13px;">
                    <span><i class="fas fa-plane-departure me-1 text-teal" style="color:#0d9488;"></i> Khởi hành: <strong class="text-dark"><?= htmlspecialchars($startCity, ENT_QUOTES, 'UTF-8') ?></strong></span>
                    <span><i class="fas fa-map-marker-alt me-1 text-danger"></i> Điểm đến: <strong class="text-dark"><?= htmlspecialchars($field('DiemDen', 'diemden'), ENT_QUOTES, 'UTF-8') ?></strong></span>
                </div>

                <?php if (!empty($galleryImages)): ?>
                    <div class="hero-mini-thumbs">
                        <?php foreach (array_slice($galleryImages, 0, 5) as $idx => $imgUrl): ?>
                            <div class="hero-mini-thumb-item <?= $idx === 0 ? 'active' : '' ?>" onclick="switchHeroPhoto(this, '<?= htmlspecialchars($imgUrl, ENT_QUOTES, 'UTF-8') ?>')">
                                <img src="<?= htmlspecialchars($imgUrl, ENT_QUOTES, 'UTF-8') ?>" alt="Thumbnail">
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="saas-kpi-grid">
        <div class="saas-kpi-card">
            <div class="kpi-top-label">
                <span>Đợt khởi hành</span>
                <i class="far fa-calendar-check text-teal" style="color:#0d9488;"></i>
            </div>
            <div class="kpi-big-num"><?= $activeSchedulesCount ?> đợt mở bán</div>
            <div class="kpi-sub-note">
                Giá người lớn từ <strong class="text-dark"><?= number_format((float)$field('GiaNguoiLon', 'gianguoilon', 0), 0, ',', '.') ?>đ</strong>
                • Trẻ em: <strong class="text-dark"><?= number_format((float)$field('GiaTreEm', 'giatreem', 0), 0, ',', '.') ?>đ</strong>
            </div>
        </div>

        <div class="saas-kpi-card">
            <div class="kpi-top-label">
                <span>Đơn đặt hiệu lực</span>
                <i class="far fa-file-alt text-primary"></i>
            </div>
            <div class="kpi-big-num dark"><?= (int)$field('SoDonDat', 'sodondat', 0) ?> đơn</div>
            <div class="kpi-sub-note">
                Tổng <strong><?= $bookedSeats ?> hành khách</strong> đã đặt giữ chỗ
            </div>
        </div>

        <div class="saas-kpi-card">
            <div class="kpi-top-label">
                <span>Chỗ còn nhận</span>
                <i class="fas fa-users text-secondary"></i>
            </div>
            <?php if ($totalSeatsCapacity > 0): ?>
                <div class="kpi-big-num dark"><?= $totalSeatsRemaining ?> <span style="font-size: 16px; font-weight: 600; color: #64748b;">/ <?= $totalSeatsCapacity ?> chỗ</span></div>
                <div class="kpi-progress-track">
                    <div class="kpi-progress-fill" style="width: <?= $fillPercent ?>%;"></div>
                </div>
            <?php else: ?>
                <div class="kpi-big-num dark">0 chỗ</div>
                <div class="kpi-sub-note">Chưa có đợt nào đang mở bán</div>
            <?php endif; ?>
        </div>
    </div>

    <div class="row g-4 align-items-start">
        <div class="col-lg-8">
            <div class="saas-card">
                <div class="saas-tabs-bar">
                    <button type="button" class="saas-tab-btn active" onclick="switchSaasTab('tab-itinerary', this)">
                        <i class="fas fa-route me-1"></i> Lịch trình theo ngày (<?= count($itinerary) ?>)
                    </button>
                    <button type="button" class="saas-tab-btn" onclick="switchSaasTab('tab-description', this)">
                        <i class="far fa-file-alt me-1"></i> Mô tả chi tiết
                    </button>
                    <button type="button" class="saas-tab-btn" onclick="switchSaasTab('tab-schedules', this)">
                        <i class="far fa-calendar-alt me-1"></i> Danh sách đợt khởi hành (<?= count($schedules) ?>)
                    </button>
                </div>

                <div id="tab-itinerary" class="saas-tab-pane">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold mb-0">Lịch trình chi tiết theo ngày</h5>
                        <span class="text-muted small fw-bold text-uppercase"><?= $days ?> NGÀY • <?= $nights ?> ĐÊM</span>
                    </div>

                    <?php if ($itinerary): ?>
                        <?php foreach ($itinerary as $index => $day): ?>
                            <div class="day-schedule-box">
                                <div class="d-flex justify-content-between align-items-center mb-2 flex-wrap gap-2">
                                    <div class="fw-bold text-dark" style="font-size: 14.5px;">
                                        <span class="day-badge-teal">Ngày <?= (int)($day['day'] ?? $index + 1) ?></span>
                                        <?= htmlspecialchars($day['title'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                                    </div>
                                    <?php if (!empty($day['meals'])): ?>
                                        <span class="text-muted small fst-italic"><?= htmlspecialchars($day['meals'], ENT_QUOTES, 'UTF-8') ?></span>
                                    <?php endif; ?>
                                </div>
                                <p class="mb-0 text-secondary" style="font-size: 13.5px; line-height: 1.65; white-space: pre-line;">
                                    <?= htmlspecialchars($day['content'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                                </p>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="text-center py-4 text-muted small bg-light rounded-3">
                            Chưa cập nhật lịch trình chi tiết từng ngày cho tour này.
                        </div>
                    <?php endif; ?>
                </div>

                <div id="tab-description" class="saas-tab-pane" style="display: none;">
                    <h5 class="fw-bold mb-3">Giới thiệu tổng quan về Tour</h5>
                    <div class="p-3 rounded-3 bg-light border text-secondary" style="font-size: 14px; line-height: 1.8; white-space: pre-line;">
                        <?= htmlspecialchars($field('MoTa', 'mota', 'Chưa có mô tả cho tour này.'), ENT_QUOTES, 'UTF-8') ?>
                    </div>
                </div>

                <div id="tab-schedules" class="saas-tab-pane" style="display: none;">
                    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                        <h5 class="fw-bold mb-0">Các đợt khởi hành</h5>
                        <a href="/admin/tours/schedules/<?= rawurlencode($tourId) ?>" class="btn btn-sm btn-outline-success rounded-pill px-3 fw-bold">
                            + Quản lý đợt
                        </a>
                    </div>

                    <?php if (!empty($schedules)): ?>
                        <div class="sch-filter-pills">
                            <button type="button" class="sch-filter-pill active" onclick="filterTourSchedules('all', this)">Tất cả (<?= count($schedules) ?>)</button>
                            <button type="button" class="sch-filter-pill" onclick="filterTourSchedules('upcoming', this)">Đang đi &amp; Sắp đi</button>
                            <button type="button" class="sch-filter-pill" onclick="filterTourSchedules('completed', this)">Hoàn thành</button>
                            <button type="button" class="sch-filter-pill" onclick="filterTourSchedules('cancelled', this)">Đã hủy</button>
                        </div>
                    <?php endif; ?>

                    <div class="sch-scroll-box">
                        <table class="table table-hover align-middle mb-0" style="font-size: 13px;">
                            <thead>
                                <tr>
                                    <th class="ps-3">Mã đợt</th>
                                    <th>Ngày đi</th>
                                    <th>Ngày về</th>
                                    <th>Chỗ trống</th>
                                    <th>Giá NL / TE</th>
                                    <th class="pe-3">Trạng thái</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($schedules as $sch):
                                    $schId    = $sch['MaLichTrinh'] ?? $sch['malichtrinh'] ?? '';
                                    $schInfo  = $classifySchedule($sch);
                                    $isCanc   = ($schInfo['group'] === 'cancelled');
                                    $remSeats = (int)($sch['SoChoTrong'] ?? $sch['sochotrong'] ?? 0);
                                ?>
                                    <tr class="detail-schedule-row" data-group="<?= $schInfo['group'] ?>" style="<?= $isCanc ? 'opacity: 0.65;' : '' ?>">
                                        <td class="ps-3 fw-bold">
                                            <a href="/admin/tours/schedules/passengers/<?= rawurlencode($schId) ?>" class="text-decoration-none" style="color:#0d9488;">
                                                #<?= htmlspecialchars($schId, ENT_QUOTES, 'UTF-8') ?>
                                            </a>
                                        </td>
                                        <td><?= date('d/m/Y', strtotime($sch['NgayDi'] ?? $sch['ngaydi'])) ?></td>
                                        <td><?= date('d/m/Y', strtotime($sch['NgayVe'] ?? $sch['ngayve'])) ?></td>
                                        <td>
                                            <?php if ($isCanc): ?>
                                                <span class="text-muted">—</span>
                                            <?php else: ?>
                                                <span class="badge bg-light text-dark border"><?= $remSeats ?></span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <strong class="text-danger"><?= number_format((float)($sch['GiaNguoiLon'] ?? $sch['gianguoilon'] ?? 0), 0, ',', '.') ?>đ</strong>
                                            <div class="small text-muted"><?= number_format((float)($sch['GiaTreEm'] ?? $sch['giatreem'] ?? 0), 0, ',', '.') ?>đ</div>
                                        </td>
                                        <td class="pe-3">
                                            <span class="badge rounded-pill <?= $schInfo['pill'] ?>">
                                                <?= htmlspecialchars($schInfo['label'], ENT_QUOTES, 'UTF-8') ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                                <?php if (!$schedules): ?>
                                    <tr>
                                        <td colspan="6" class="text-center py-4 text-muted">Chưa có đợt khởi hành nào.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="saas-card">
                <h6 class="fw-bold text-dark mb-3 d-flex align-items-center gap-2">
                    <i class="fas fa-sliders-h text-teal" style="color:#0d9488;"></i> Thông tin phân loại
                </h6>

                <div class="meta-row-item">
                    <span>Địa danh liên kết</span>
                    <strong><?= htmlspecialchars($field('TenDiaDiem', 'tendiadiem'), ENT_QUOTES, 'UTF-8') ?></strong>
                </div>
                <div class="meta-row-item">
                    <span>Khu vực / Vùng miền</span>
                    <strong><?= htmlspecialchars($field('VungMien', 'vungmien'), ENT_QUOTES, 'UTF-8') ?></strong>
                </div>
                <div class="meta-row-item">
                    <span>Chủ đề du lịch</span>
                    <strong><?= htmlspecialchars($field('ChuDe', 'chude'), ENT_QUOTES, 'UTF-8') ?></strong>
                </div>
                <div class="meta-row-item">
                    <span>Điểm khởi hành</span>
                    <strong><?= htmlspecialchars($startCity, ENT_QUOTES, 'UTF-8') ?></strong>
                </div>
            </div>

            <div class="saas-card">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold text-dark mb-0 d-flex align-items-center gap-2">
                        <i class="fas fa-map-pin text-teal" style="color:#0d9488;"></i> Điểm đón mặc định
                    </h6>
                    <span class="badge rounded-pill bg-light text-dark border"><?= count($pickupPoints) ?></span>
                </div>

                <ul class="pickup-dot-list">
                    <?php foreach ($pickupPoints as $pt): ?>
                        <li><?= htmlspecialchars($pt, ENT_QUOTES, 'UTF-8') ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </div>
</div>

<script>
    function switchSaasTab(tabId, btn) {
        document.querySelectorAll('.saas-tab-pane').forEach(p => p.style.display = 'none');
        document.querySelectorAll('.saas-tab-btn').forEach(b => b.classList.remove('active'));
        document.getElementById(tabId).style.display = 'block';
        btn.classList.add('active');
    }

    function filterTourSchedules(group, btn) {
        document.querySelectorAll('.sch-filter-pill').forEach(b => b.classList.remove('active'));
        if (btn) btn.classList.add('active');

        document.querySelectorAll('.detail-schedule-row').forEach(row => {
            row.style.display = (group === 'all' || row.dataset.group === group) ? '' : 'none';
        });
    }

    function previewSaasImage(src) {
        Swal.fire({
            imageUrl: src,
            imageAlt: 'Ảnh Tour',
            showConfirmButton: false,
            showCloseButton: true,
            width: '720px',
            padding: '10px',
            background: '#ffffff',
            customClass: {
                popup: 'rounded-4'
            }
        });
    }

    function switchHeroPhoto(thumbEl, imgUrl) {
        const mainImg = document.getElementById('heroMainImg');
        if (mainImg) mainImg.src = imgUrl;
        document.querySelectorAll('.hero-mini-thumb-item').forEach(el => el.classList.remove('active'));
        thumbEl.classList.add('active');
    }
</script>