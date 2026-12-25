<?php require_once __DIR__ . '/layout_header.php'; ?>

<?php
$todayTs = strtotime('today');

$filteredSchedules = [];
$acceptedUpcoming  = [];
$countAll          = 0;
$countPending      = 0;
$countAccepted     = 0;
$countCompleted    = 0;

foreach (($mySchedules ?? []) as $sch) {
    $stPhanCong = strtoupper(trim((string)($sch['trangthaiphancong'] ?? '')));
    $stTour     = strtoupper(trim((string)($sch['trangthai'] ?? '')));
    $isAccepted = ($stPhanCong === 'DA_DONG_Y');

    if ($stPhanCong === 'TU_CHOI' || $stTour === 'DA_HUY') {
        continue;
    }

    $rawStart = trim((string)($sch['ngaydi'] ?? ''));
    $rawEnd   = trim((string)($sch['ngayve'] ?? $rawStart));
    $startTs  = $rawStart !== '' ? strtotime($rawStart) : $todayTs;
    $endTs    = $rawEnd !== '' ? strtotime($rawEnd) : $startTs;
    $isPast   = ($endTs < $todayTs) || ($stTour === 'HOAN_THANH');

    if (!$isAccepted && $startTs < $todayTs) {
        continue;
    }

    if ($isAccepted && $isPast) {
        $sch['_tab_status'] = 'completed';
        $countCompleted++;
    } elseif ($isAccepted && !$isPast) {
        $sch['_tab_status'] = 'accepted';
        $countAccepted++;
        $acceptedUpcoming[] = $sch;
    } else {
        $sch['_tab_status'] = 'pending';
        $countPending++;
    }

    $sch['_img']        = !empty($sch['anhbia']) ? $sch['anhbia'] : 'https://images.unsplash.com/photo-1528127269322-539801943592?w=800';
    $sch['_date_range'] = date('d/m', $startTs) . ' – ' . date('d/m/Y', $endTs);
    $sch['_start_fmt']  = date('d/m/Y', $startTs);
    $sch['_days']       = (int)($sch['songay'] ?? 3);
    $sch['_nights']     = max(0, $sch['_days'] - 1);

    $filteredSchedules[] = $sch;
}

$mySchedules = $filteredSchedules;
$countAll    = count($mySchedules);

$pendingTour = null;
if (!empty($selectedTour) && strtoupper(trim((string)($selectedTour['trangthai'] ?? ''))) !== 'DA_HUY') {
    foreach ($mySchedules as $m) {
        if (trim((string)$m['malichtrinh']) === trim((string)$selectedTour['malichtrinh'])) {
            $pendingTour = $m;
            break;
        }
    }
}
if (!$pendingTour && !empty($mySchedules)) {
    foreach ($mySchedules as $sch) {
        if ($sch['_tab_status'] === 'pending') {
            $pendingTour = $sch;
            break;
        }
    }
    if (!$pendingTour) {
        $pendingTour = $acceptedUpcoming[0] ?? $mySchedules[0];
    }
}
?>

<style>
    .guide-kpi-row {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }

    .guide-kpi-card {
        background: rgba(255, 255, 255, 0.88);
        backdrop-filter: blur(15px);
        border: 1px solid rgba(226, 232, 240, 0.9);
        border-radius: 20px;
        padding: 18px 22px;
        box-shadow: 0 10px 25px -10px rgba(0, 0, 0, 0.04);
    }

    .guide-kpi-label {
        font-size: 11px;
        font-weight: 800;
        color: #94a3b8;
        text-transform: uppercase;
        letter-spacing: 0.7px;
    }

    .guide-kpi-val {
        font-size: 24px;
        font-weight: 900;
        color: #0f172a;
        margin: 6px 0 2px;
    }

    .guide-surface-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 24px;
        padding: 22px 26px;
        margin-bottom: 24px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.03);
    }

    .notice-icon-bell {
        width: 40px;
        height: 40px;
        border-radius: 12px;
        background: #fff7ed;
        color: #ea580c;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        flex-shrink: 0;
    }

    .upcoming-pill-grid {
        display: flex;
        gap: 14px;
        overflow-x: auto;
        scroll-behavior: smooth;
        padding-bottom: 4px;
        scrollbar-width: none;
    }

    .upcoming-pill-grid::-webkit-scrollbar {
        display: none;
    }

    .upcoming-pill-item {
        flex: 0 0 calc(50% - 7px);
        min-width: 310px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 14px 18px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        transition: 0.2s;
    }

    .upcoming-pill-item:hover {
        background: #f0fdfa;
        border-color: #99f6e4;
    }

    .upcoming-pill-grid.expanded {
        display: grid !important;
        grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
        overflow-x: visible !important;
    }

    .upcoming-pill-grid.expanded .upcoming-pill-item {
        flex: unset !important;
        min-width: unset !important;
    }

    .btn-slider-arrow {
        width: 34px;
        height: 34px;
        border-radius: 50%;
        border: 1px solid #e2e8f0;
        background: #ffffff;
        color: #475569;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: 0.2s;
    }

    .btn-slider-arrow:hover {
        background: #0d9488;
        color: #ffffff;
        border-color: #0d9488;
    }

    .hero-tour-panel {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 24px;
        padding: 24px 28px;
        margin-bottom: 28px;
        display: grid;
        grid-template-columns: 340px 1fr;
        gap: 28px;
        align-items: center;
        box-shadow: 0 12px 32px rgba(15, 23, 42, 0.04);
        position: relative;
    }

    .btn-hero-close {
        position: absolute;
        top: 18px;
        right: 18px;
        width: 34px;
        height: 34px;
        border-radius: 50%;
        border: 1px solid #e2e8f0;
        background: #f8fafc;
        color: #64748b;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: 0.2s;
    }

    .btn-hero-close:hover {
        background: #fee2e2;
        color: #dc2626;
        border-color: #fecaca;
    }

    .hero-img-box {
        position: relative;
        height: 225px;
        border-radius: 18px;
        overflow: hidden;
        background: #f1f5f9;
        border: 1px solid #e2e8f0;
    }

    .hero-img-box img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .badge-hero-status {
        position: absolute;
        top: 12px;
        left: 12px;
        padding: 6px 13px;
        border-radius: 50px;
        font-size: 11.5px;
        font-weight: 700;
        color: #ffffff;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
    }

    .hero-specs-row {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 12px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 12px 16px;
        margin-bottom: 18px;
    }

    .hero-specs-row .spec-unit {
        font-size: 11.5px;
        color: #64748b;
    }

    .hero-specs-row .spec-unit strong {
        display: block;
        font-size: 13.5px;
        color: #0f172a;
        margin-top: 3px;
        font-weight: 800;
    }

    .tab-filter-group {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    .tab-btn {
        background: #ffffff;
        color: #475569;
        border: 1px solid #e2e8f0;
        padding: 8px 16px;
        border-radius: 50px;
        font-size: 12.5px;
        font-weight: 700;
        cursor: pointer;
        transition: 0.2s;
    }

    .tab-btn:hover {
        background: #f8fafc;
        color: #0f172a;
    }

    .tab-btn.active {
        background: #0d9488;
        color: #ffffff;
        border-color: #0d9488;
        box-shadow: 0 4px 12px rgba(13, 148, 136, 0.2);
    }

    .cards-3col-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 20px;
    }

    .tour-grid-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        overflow: hidden;
        transition: all 0.25s ease;
        box-shadow: 0 4px 16px rgba(15, 23, 42, 0.03);
    }

    .tour-grid-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 14px 28px rgba(15, 23, 42, 0.08);
    }

    .tour-grid-card.is-selected-card {
        border: 2px solid #0d9488;
        box-shadow: 0 8px 24px rgba(13, 148, 136, 0.14);
    }

    .grid-card-media {
        position: relative;
        height: 160px;
    }

    .grid-card-media img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .grid-tag-sch {
        position: absolute;
        top: 12px;
        left: 12px;
        background: rgba(255, 255, 255, 0.94);
        color: #0f172a;
        padding: 4px 10px;
        border-radius: 8px;
        font-size: 11px;
        font-weight: 800;
    }

    .grid-tag-status {
        position: absolute;
        top: 12px;
        right: 12px;
        padding: 4px 12px;
        border-radius: 50px;
        font-size: 11px;
        font-weight: 700;
    }

    .grid-tag-status.orange {
        background: #fff7ed;
        color: #c2410c;
        border: 1px solid #fed7aa;
    }

    .grid-tag-status.green {
        background: #ecfdf5;
        color: #059669;
        border: 1px solid #a7f3d0;
    }

    .grid-tag-status.gray {
        background: #f1f5f9;
        color: #475569;
        border: 1px solid #cbd5e1;
    }

    .grid-card-body {
        padding: 18px 20px;
    }

    .grid-card-body h4 {
        font-size: 14.5px;
        font-weight: 800;
        color: #0f172a;
        line-height: 1.45;
        margin-bottom: 12px;
        height: 42px;
        overflow: hidden;
    }

    @media (max-width: 1100px) {
        .guide-kpi-row {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .hero-tour-panel {
            grid-template-columns: 1fr;
        }

        .cards-3col-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 767px) {
        .upcoming-pill-item {
            flex: 0 0 100%;
            min-width: 260px;
        }

        .upcoming-pill-grid.expanded {
            grid-template-columns: 1fr !important;
        }

        .cards-3col-grid,
        .guide-kpi-row {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="page-title-box">
    <h1>Lịch dẫn tour được phân công</h1>
    <p>Xác nhận lịch trình điều hành phân công, theo dõi số lượng khách đón và mở khóa danh sách đoàn.</p>
</div>

<div class="guide-kpi-row">
    <div class="guide-kpi-card" style="border-left: 4px solid #0d9488;">
        <div class="guide-kpi-label">Tổng lịch phân công</div>
        <div class="guide-kpi-val" style="color: #0d9488;"><?= $countAll ?> chuyến</div>
        <div class="small text-muted fw-semibold">Đang hiệu lực</div>
    </div>
    <div class="guide-kpi-card" style="border-left: 4px solid #f59e0b;">
        <div class="guide-kpi-label">Chờ bạn xác nhận</div>
        <div class="guide-kpi-val" style="color: #d97706;"><?= $countPending ?> chuyến</div>
        <div class="small text-muted fw-semibold">Cần phản hồi sớm</div>
    </div>
    <div class="guide-kpi-card" style="border-left: 4px solid #0ea5e9;">
        <div class="guide-kpi-label">Đã nhận sắp đi</div>
        <div class="guide-kpi-val" style="color: #0284c7;"><?= $countAccepted ?> chuyến</div>
        <div class="small text-muted fw-semibold">Khách hôm nay: <?= (int)($totalGuestsToday ?? 0) ?></div>
    </div>
    <div class="guide-kpi-card" style="border-left: 4px solid #10b981;">
        <div class="guide-kpi-label">Đã hoàn thành</div>
        <div class="guide-kpi-val" style="color: #059669;"><?= $countCompleted ?> chuyến</div>
        <div class="small text-muted fw-semibold">Có thể lập báo cáo</div>
    </div>
</div>

<!-- 1. KHỐI NHẮC LỊCH SẮP KHỞI HÀNH -->
<section class="guide-surface-card">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-3">
        <div class="d-flex align-items-center gap-3">
            <span class="notice-icon-bell"><i class="fas fa-bell"></i></span>
            <div>
                <h3 class="h6 fw-bold text-dark mb-0">Tour đã nhận sắp đến ngày đi</h3>
                <p class="small text-muted mb-0">Nhắc lịch khởi hành sắp tới để bạn chuẩn bị đón đoàn.</p>
            </div>
        </div>

        <div class="d-flex align-items-center gap-2">
            <span class="badge rounded-pill px-3 py-2 fw-bold" style="background: #f0fdfa; color: #0d9488; border: 1px solid #ccfbf1;">
                <?= count($acceptedUpcoming) ?> chuyến sắp khởi hành
            </span>

            <?php if (count($acceptedUpcoming) > 2): ?>
                <button type="button" class="btn btn-sm btn-light border rounded-pill px-3 fw-bold" onclick="toggleExpandUpcoming(this)">
                    <i class="fas fa-th-large me-1"></i> Sổ ra xem hết
                </button>
                <button type="button" class="btn-slider-arrow" onclick="slideUpcoming(-1)" title="Xem tour trước">
                    <i class="fas fa-chevron-left"></i>
                </button>
                <button type="button" class="btn-slider-arrow" onclick="slideUpcoming(1)" title="Xem tour tiếp theo">
                    <i class="fas fa-chevron-right"></i>
                </button>
            <?php endif; ?>
        </div>
    </div>

    <div class="upcoming-pill-grid" id="upcomingPillSlider">
        <?php if (!empty($acceptedUpcoming)): ?>
            <?php foreach ($acceptedUpcoming as $sch): ?>
                <div class="upcoming-pill-item">
                    <div style="min-width: 0;">
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <span class="badge" style="background: #0d9488;"><?= htmlspecialchars(trim($sch['malichtrinh']), ENT_QUOTES, 'UTF-8') ?></span>
                            <span class="badge rounded-pill" style="background: #fff7ed; color: #ea580c; border: 1px solid #fed7aa;">Sắp khởi hành</span>
                        </div>
                        <div class="fw-bold text-dark text-truncate" style="font-size: 13.5px;" title="<?= htmlspecialchars($sch['tentour'], ENT_QUOTES, 'UTF-8') ?>">
                            <?= htmlspecialchars($sch['tentour'], ENT_QUOTES, 'UTF-8') ?>
                        </div>
                        <div class="small text-muted mt-1">
                            Khởi hành: <b><?= date('d/m/Y', strtotime($sch['ngaydi'])) ?></b> • Đoàn: <b><?= (int)$sch['total_passengers'] ?> khách</b>
                        </div>
                    </div>
                    <a href="/guide/checkin?schedule_id=<?= urlencode(trim($sch['malichtrinh'])) ?>" class="btn btn-sm fw-bold rounded-pill px-3 py-2 text-nowrap" style="background: #ccfbf1; color: #0f766e;">
                        <i class="fas fa-users me-1"></i> Điểm danh
                    </a>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="w-100 py-3 text-center text-muted small">
                Chưa có tour nào bạn đã nhận sắp khởi hành.
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- 2. HERO TOUR ĐANG CHỌN -->
<?php if ($pendingTour):
    $heroTabStatus   = $pendingTour['_tab_status'] ?? 'pending';
    $isHeroAccepted  = ($heroTabStatus === 'accepted');
    $isHeroCompleted = ($heroTabStatus === 'completed');
    $heroCode        = trim((string)$pendingTour['malichtrinh']);
?>
    <section class="hero-tour-panel" id="heroTourPanel">
        <button type="button" class="btn-hero-close" onclick="closeHeroPanel()" title="Đóng khung xem nhanh">
            <i class="fas fa-times"></i>
        </button>

        <div class="hero-img-box">
            <img id="heroImg" src="<?= htmlspecialchars($pendingTour['_img'] ?? 'https://images.unsplash.com/photo-1528127269322-539801943592?w=800', ENT_QUOTES, 'UTF-8') ?>" alt="Tour">
            <span class="badge-hero-status" id="heroBadge" style="background: <?= $isHeroCompleted ? '#475569' : ($isHeroAccepted ? '#0d9488' : '#d97706') ?>;">
                <i class="far <?= $isHeroCompleted ? 'fa-check-double' : ($isHeroAccepted ? 'fa-check-circle' : 'fa-clock') ?>"></i>
                <?= $isHeroCompleted ? 'Đã hoàn thành' : ($isHeroAccepted ? 'Đã nhận tour' : 'Chờ nhận tour') ?>
            </span>
        </div>

        <div>
            <div class="small text-muted fw-semibold mb-2 pe-4" id="heroMetaTop">
                MÃ CHUYẾN: <strong style="color: #0d9488;">#<?= htmlspecialchars($heroCode, ENT_QUOTES, 'UTF-8') ?></strong> &nbsp;•&nbsp; <?= htmlspecialchars($pendingTour['_date_range'] ?? '', ENT_QUOTES, 'UTF-8') ?>
            </div>
            <h2 class="h4 fw-bold text-dark mb-3" id="heroTitle"><?= htmlspecialchars($pendingTour['tentour'], ENT_QUOTES, 'UTF-8') ?></h2>

            <div class="hero-specs-row">
                <div class="spec-unit">
                    <i class="fas fa-location-dot" style="color: #0d9488;"></i> Điểm đến
                    <strong id="heroDestination"><?= htmlspecialchars($pendingTour['diemden'], ENT_QUOTES, 'UTF-8') ?></strong>
                </div>
                <div class="spec-unit">
                    <i class="fas fa-users" style="color: #0d9488;"></i> Quy mô đoàn
                    <strong id="heroPax"><?= (int)$pendingTour['total_passengers'] ?> khách</strong>
                </div>
                <div class="spec-unit">
                    <i class="far fa-clock" style="color: #0d9488;"></i> Thời lượng
                    <strong id="heroDuration"><?= $pendingTour['_days'] ?? 3 ?> ngày <?= $pendingTour['_nights'] ?? 2 ?> đêm</strong>
                </div>
            </div>

            <div class="d-flex flex-wrap align-items-center gap-2" id="heroActionsCluster">
                <?php if ($heroTabStatus === 'pending'): ?>
                    <form action="/guide/accept" method="POST" class="m-0">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token ?? '', ENT_QUOTES, 'UTF-8') ?>">
                        <input type="hidden" name="schedule_id" value="<?= htmlspecialchars($heroCode, ENT_QUOTES, 'UTF-8') ?>">
                        <button type="submit" class="btn text-white rounded-pill px-4 fw-bold" style="background: #0d9488; font-size: 13px;">
                            <i class="fas fa-check-circle me-1"></i> Nhận tour này
                        </button>
                    </form>
                    <button type="button" class="btn btn-outline-danger rounded-pill px-3 fw-bold" style="font-size: 13px;"
                        onclick="openRejectModal('<?= htmlspecialchars($heroCode, ENT_QUOTES, 'UTF-8') ?>')">
                        <i class="fas fa-times-circle me-1"></i> Từ chối
                    </button>
                <?php elseif ($heroTabStatus === 'accepted'): ?>
                    <a href="/guide/checkin?schedule_id=<?= urlencode($heroCode) ?>" class="btn text-white rounded-pill px-4 fw-bold" style="background: #0d9488; font-size: 13px;">
                        <i class="fas fa-users me-1"></i> Điểm danh đoàn khách
                    </a>
                <?php endif; ?>

                <a href="/guide?schedule_id=<?= urlencode($heroCode) ?>" class="btn btn-light border rounded-pill px-3 fw-bold" style="font-size: 13px;" id="heroDetailLink">
                    <i class="fas fa-eye me-1"></i> Xem chi tiết tour
                </a>
            </div>

            <div class="small mt-2 align-items-center gap-2" id="heroLockHint" style="color: #b45309; display: <?= $heroTabStatus === 'pending' ? 'flex' : 'none' ?>;">
                <i class="fas fa-lock"></i> Nhận tour để mở khóa danh sách đoàn và lịch trình chi tiết.
            </div>
        </div>
    </section>
<?php endif; ?>

<!-- 3. LƯỚI TẤT CẢ CÁC TOUR -->
<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-3">
    <h2 class="h5 fw-bold text-dark mb-0">Tất cả các tour của bạn</h2>
    <div class="tab-filter-group">
        <button class="tab-btn active" type="button" onclick="filterTours('all', this)">Tất cả (<?= $countAll ?>)</button>
        <button class="tab-btn" type="button" onclick="filterTours('pending', this)">Chờ nhận (<?= $countPending ?>)</button>
        <button class="tab-btn" type="button" onclick="filterTours('accepted', this)">Đã nhận sắp đi (<?= $countAccepted ?>)</button>
        <button class="tab-btn" type="button" onclick="filterTours('completed', this)">Đã hoàn thành (<?= $countCompleted ?>)</button>
    </div>
</div>

<div class="cards-3col-grid">
    <?php if (empty($mySchedules)): ?>
        <div class="guide-surface-card text-center text-muted" style="grid-column: 1 / -1;">
            Hiện tại không có tour nào cần bạn xử lý.
        </div>
    <?php else: ?>
        <?php foreach ($mySchedules as $sch):
            $tabStatus   = $sch['_tab_status'];
            $isAccepted  = ($tabStatus === 'accepted');
            $isDone      = ($tabStatus === 'completed');
            $schCode     = trim((string)$sch['malichtrinh']);
            $isHeroMatch = ($pendingTour && trim((string)$pendingTour['malichtrinh']) === $schCode);
        ?>
            <div class="tour-grid-card <?= $isHeroMatch ? 'is-selected-card' : '' ?>"
                id="card-<?= htmlspecialchars($schCode, ENT_QUOTES, 'UTF-8') ?>"
                data-status="<?= $tabStatus ?>">
                <div class="grid-card-media">
                    <img src="<?= htmlspecialchars($sch['_img'], ENT_QUOTES, 'UTF-8') ?>" alt="Tour">
                    <span class="grid-tag-sch">#<?= htmlspecialchars($schCode, ENT_QUOTES, 'UTF-8') ?></span>

                    <?php if ($isDone): ?>
                        <span class="grid-tag-status gray">Đã hoàn thành</span>
                    <?php elseif ($isAccepted): ?>
                        <span class="grid-tag-status green">Đã nhận</span>
                    <?php else: ?>
                        <span class="grid-tag-status orange">Chờ nhận</span>
                    <?php endif; ?>
                </div>

                <div class="grid-card-body">
                    <h4 title="<?= htmlspecialchars($sch['tentour'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($sch['tentour'], ENT_QUOTES, 'UTF-8') ?></h4>
                    <div class="d-flex justify-content-between small text-muted fw-semibold mb-3">
                        <span><i class="far fa-calendar-alt me-1"></i> <?= $sch['_start_fmt'] ?></span>
                        <span><i class="fas fa-users me-1"></i> <?= (int)$sch['total_passengers'] ?> khách</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center pt-3 border-top gap-2">
                        <button type="button" class="btn btn-sm rounded-pill px-3 fw-bold" style="background: #f0fdfa; border: 1px solid #ccfbf1; color: #0d9488;"
                            onclick='promoteToHero(<?= json_encode($sch, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>)'>
                            <i class="fas fa-arrow-up-right-from-square me-1"></i> Xem tour này
                        </button>

                        <?php if ($isDone): ?>
                            <a href="/guide?schedule_id=<?= urlencode($schCode) ?>" class="small text-muted fw-bold text-decoration-none">
                                Chi tiết &rarr;
                            </a>
                        <?php elseif ($isAccepted): ?>
                            <span class="small fw-bold" style="color: #0d9488;"><i class="fas fa-lock-open me-1"></i> Đã mở khóa</span>
                        <?php else: ?>
                            <span class="small fw-semibold" style="color: #d97706;"><i class="fas fa-lock me-1"></i> Chưa nhận</span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<form id="rejectForm" action="/guide/reject" method="POST" style="display: none;">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token ?? '', ENT_QUOTES, 'UTF-8') ?>">
    <input type="hidden" name="schedule_id" id="rejectScheduleId" value="">
    <input type="hidden" name="reason" id="rejectReasonInput" value="">
</form>

<script>
    const csrfTokenStr = <?= json_encode($csrf_token ?? '') ?>;

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = String(text ?? '');
        return div.innerHTML;
    }

    function promoteToHero(tour) {
        const panel = document.getElementById('heroTourPanel');
        if (!panel) return;

        panel.style.display = 'grid';

        const code = String(tour.malichtrinh || '').trim();
        document.querySelectorAll('.tour-grid-card').forEach(c => c.classList.remove('is-selected-card'));
        const activeCard = document.getElementById('card-' + code);
        if (activeCard) activeCard.classList.add('is-selected-card');

        document.getElementById('heroImg').src = tour._img || '';
        document.getElementById('heroMetaTop').innerHTML =
            `MÃ CHUYẾN: <strong style="color:#0d9488;">#${escapeHtml(code)}</strong> &nbsp;•&nbsp; ${escapeHtml(tour._date_range || '')}`;
        document.getElementById('heroTitle').textContent = tour.tentour || '';
        document.getElementById('heroDestination').textContent = tour.diemden || 'Việt Nam';
        document.getElementById('heroPax').textContent = (tour.total_passengers || 0) + ' khách';
        document.getElementById('heroDuration').textContent = `${tour._days || 1} ngày ${tour._nights || 0} đêm`;

        const badge = document.getElementById('heroBadge');
        const actions = document.getElementById('heroActionsCluster');
        const lockHint = document.getElementById('heroLockHint');
        const schEncoded = encodeURIComponent(code);

        if (tour._tab_status === 'completed') {
            badge.style.background = '#475569';
            badge.innerHTML = '<i class="far fa-check-double"></i> Đã hoàn thành';
            actions.innerHTML = `<a href="/guide?schedule_id=${schEncoded}" class="btn text-white rounded-pill px-4 fw-bold" style="background:#0d9488;font-size:13px;"><i class="fas fa-eye me-1"></i> Xem lại chi tiết &amp; lịch sử</a>`;
            lockHint.style.display = 'none';
        } else if (tour._tab_status === 'accepted') {
            badge.style.background = '#0d9488';
            badge.innerHTML = '<i class="far fa-check-circle"></i> Đã nhận tour';
            actions.innerHTML = `
                <a href="/guide/checkin?schedule_id=${schEncoded}" class="btn text-white rounded-pill px-4 fw-bold" style="background:#0d9488;font-size:13px;"><i class="fas fa-users me-1"></i> Điểm danh đoàn khách</a>
                <a href="/guide?schedule_id=${schEncoded}" class="btn btn-light border rounded-pill px-3 fw-bold" style="font-size:13px;"><i class="fas fa-eye me-1"></i> Xem chi tiết tour</a>
            `;
            lockHint.style.display = 'none';
        } else {
            badge.style.background = '#d97706';
            badge.innerHTML = '<i class="far fa-clock"></i> Chờ nhận tour';
            actions.innerHTML = `
                <form action="/guide/accept" method="POST" class="m-0">
                    <input type="hidden" name="csrf_token" value="${escapeHtml(csrfTokenStr)}">
                    <input type="hidden" name="schedule_id" value="${escapeHtml(code)}">
                    <button type="submit" class="btn text-white rounded-pill px-4 fw-bold" style="background:#0d9488;font-size:13px;"><i class="fas fa-check-circle me-1"></i> Nhận tour này</button>
                </form>
                <button type="button" class="btn btn-outline-danger rounded-pill px-3 fw-bold" style="font-size:13px;" onclick="openRejectModal('${escapeHtml(code)}')"><i class="fas fa-times-circle me-1"></i> Từ chối</button>
                <a href="/guide?schedule_id=${schEncoded}" class="btn btn-light border rounded-pill px-3 fw-bold" style="font-size:13px;"><i class="fas fa-eye me-1"></i> Xem chi tiết tour</a>
            `;
            lockHint.style.display = 'flex';
        }

        panel.scrollIntoView({
            behavior: 'smooth',
            block: 'center'
        });
    }

    function closeHeroPanel() {
        const panel = document.getElementById('heroTourPanel');
        if (panel) panel.style.display = 'none';
        document.querySelectorAll('.tour-grid-card').forEach(c => c.classList.remove('is-selected-card'));
    }

    function slideUpcoming(direction) {
        const slider = document.getElementById('upcomingPillSlider');
        const card = slider.querySelector('.upcoming-pill-item');
        const scrollDistance = card ? (card.offsetWidth + 14) : 340;
        slider.scrollBy({
            left: direction * scrollDistance,
            behavior: 'smooth'
        });
    }

    function toggleExpandUpcoming(btn) {
        const slider = document.getElementById('upcomingPillSlider');
        const isExpanded = slider.classList.toggle('expanded');
        btn.innerHTML = isExpanded ? '<i class="fas fa-compress-alt me-1"></i> Thu gọn lại' : '<i class="fas fa-th-large me-1"></i> Sổ ra xem hết';
    }

    function filterTours(status, btn) {
        document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        document.querySelectorAll('.tour-grid-card').forEach(card => {
            card.style.display = (status === 'all' || card.dataset.status === status) ? 'block' : 'none';
        });
    }

    function openRejectModal(schId) {
        Swal.fire({
            title: 'Từ chối nhận tour?',
            text: 'Nhập lý do để phòng điều hành bố trí HDV khác:',
            input: 'textarea',
            inputPlaceholder: 'Nhập lý do từ chối...',
            showCancelButton: true,
            confirmButtonText: 'Xác nhận từ chối',
            cancelButtonText: 'Đóng',
            confirmButtonColor: '#dc2626'
        }).then((res) => {
            if (res.isConfirmed && res.value && res.value.trim()) {
                document.getElementById('rejectScheduleId').value = schId;
                document.getElementById('rejectReasonInput').value = res.value.trim();
                document.getElementById('rejectForm').submit();
            }
        });
    }
</script>

<?php require_once __DIR__ . '/layout_footer.php'; ?>