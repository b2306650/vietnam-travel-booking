<?php require_once __DIR__ . '/layout_header.php'; ?>

<?php
$selectedAssignmentStatus = strtoupper(trim((string)($selectedTour['trangthaiphancong'] ?? '')));
$selectedAssignmentAccepted = ($selectedAssignmentStatus === 'DA_DONG_Y');

$todayTs = strtotime('today');

$acceptedSchedules = [];
$pendingSchedules  = [];
$pastSchedules     = [];

foreach (($schedules ?? []) as $s) {
    $stPhanCong = strtoupper(trim((string)($s['trangthaiphancong'] ?? '')));
    $stTour     = strtoupper(trim((string)($s['trangthai'] ?? '')));
    $isAccepted = ($stPhanCong === 'DA_DONG_Y');

    if ($stPhanCong === 'TU_CHOI' || $stTour === 'DA_HUY') {
        continue;
    }

    $rawStart = trim((string)($s['ngaydi'] ?? ''));
    $rawEnd   = trim((string)($s['ngayve'] ?? $rawStart));
    $startTs  = $rawStart !== '' ? strtotime($rawStart) : $todayTs;
    $endTs    = $rawEnd !== '' ? strtotime($rawEnd) : $startTs;
    $isPast   = ($endTs < $todayTs) || ($stTour === 'HOAN_THANH');

    if (!$isAccepted && $startTs < $todayTs) {
        continue;
    }

    if ($isAccepted && !$isPast) {
        $acceptedSchedules[] = $s;
    } elseif (!$isAccepted && !$isPast) {
        $pendingSchedules[] = $s;
    } elseif ($isAccepted && $isPast) {
        $pastSchedules[] = $s;
    }
}

$totalPax = 0;
$boardedPax = 0;
$boardedBookingCount = 0;

if (!empty($passengers)) {
    foreach ($passengers as $passenger) {
        $paxCount = (int)($passenger['total_guests'] ?? 0);
        $totalPax += $paxCount;
        if (strtoupper(trim((string)($passenger['trangthaidiemdanh'] ?? ''))) === 'DA_LEN_XE') {
            $boardedPax += $paxCount;
            $boardedBookingCount++;
        }
    }
}
$waitingPax = max(0, $totalPax - $boardedPax);
$waitingBookingCount = max(0, count($passengers ?? []) - $boardedBookingCount);
?>

<style>
    .checkin-surface {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 24px;
        padding: 22px 26px;
        margin-bottom: 22px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.03);
    }

    .checkin-stats-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 18px;
        margin-bottom: 22px;
    }

    .stat-card-v5 {
        background: rgba(255, 255, 255, 0.9);
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 20px 24px;
        box-shadow: 0 10px 25px -10px rgba(0, 0, 0, 0.04);
    }

    .manifest-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 24px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.03);
    }

    .manifest-toolbar {
        padding: 16px 24px;
        background: #f8fafc;
        border-bottom: 1px solid #f1f5f9;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
    }

    .manifest-tab {
        padding: 7px 15px;
        border: 1px solid #e2e8f0;
        border-radius: 50px;
        background: #ffffff;
        color: #64748b;
        font-size: 12.5px;
        font-weight: 700;
        cursor: pointer;
        transition: 0.2s;
    }

    .manifest-tab.active {
        background: #0d9488;
        color: #ffffff;
        border-color: #0d9488;
    }

    .manifest-search {
        position: relative;
        width: 280px;
    }

    .manifest-search i {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
        font-size: 13px;
    }

    .manifest-search input {
        width: 100%;
        border: 1px solid #cbd5e1;
        border-radius: 50px;
        padding: 8px 16px 8px 36px;
        font-size: 13px;
        outline: none;
        background: #ffffff;
    }

    .manifest-search input:focus {
        border-color: #0d9488;
        box-shadow: 0 0 0 3px rgba(13, 148, 136, 0.1);
    }

    .table-v5 {
        width: 100%;
        border-collapse: collapse;
    }

    .table-v5 th {
        padding: 16px 22px;
        background: #f8fafc;
        color: #64748b;
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: 0.7px;
        font-weight: 800;
        border-bottom: 1px solid #e2e8f0;
    }

    .table-v5 td {
        padding: 16px 22px;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
        font-size: 13.5px;
    }

    .table-v5 tbody tr:hover {
        background: #fcfdfe;
        box-shadow: inset 4px 0 0 #0d9488;
    }

    .passenger-avatar {
        width: 38px;
        height: 38px;
        border-radius: 12px;
        background: #ccfbf1;
        color: #0f766e;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        font-size: 14px;
        flex-shrink: 0;
    }

    .badge-checkin-tag {
        padding: 5px 12px;
        border-radius: 50px;
        font-size: 11.5px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    .badge-checkin-tag.boarded {
        background: #ecfdf5;
        color: #059669;
        border: 1px solid #a7f3d0;
    }

    .badge-checkin-tag.waiting {
        background: #fff7ed;
        color: #c2410c;
        border: 1px solid #fed7aa;
    }

    .lock-panel {
        background: #fffbeb;
        border: 1px solid #fde68a;
        border-radius: 24px;
        padding: 40px 24px;
        text-align: center;
    }

    .lock-panel.rejected {
        background: #fef2f2;
        border-color: #fecaca;
    }

    @media (max-width: 991px) {
        .checkin-stats-grid {
            grid-template-columns: 1fr;
        }

        .manifest-search {
            width: 100%;
        }
    }
</style>

<div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-4">
    <div class="page-title-box mb-0">
        <h1>Điểm danh đoàn khách</h1>
        <p>Xác nhận hành khách có mặt tại điểm đón, ghi chú hỗ trợ đặc biệt và chốt danh sách xuất phát.</p>
    </div>

    <?php if (!empty($schedules)): ?>
        <div class="d-flex flex-wrap align-items-center gap-2">
            <select id="schedule-select" class="form-select rounded-pill px-3 fw-semibold" style="max-width: 380px; font-size: 13px;"
                onchange="location.href='/guide/checkin?schedule_id=' + encodeURIComponent(this.value)">
                <optgroup label="TOUR ĐÃ NHẬN (SẴN SÀNG ĐIỂM DANH)">
                    <?php if (!empty($acceptedSchedules)): ?>
                        <?php foreach ($acceptedSchedules as $s): ?>
                            <option value="<?= htmlspecialchars(trim($s['malichtrinh']), ENT_QUOTES, 'UTF-8') ?>" <?= trim($s['malichtrinh']) === trim((string)$selectedScheduleId) ? 'selected' : '' ?>>
                                [ĐÃ NHẬN] #<?= htmlspecialchars(trim($s['malichtrinh']), ENT_QUOTES, 'UTF-8') ?> - <?= htmlspecialchars($s['tentour'], ENT_QUOTES, 'UTF-8') ?> (<?= date('d/m', strtotime($s['ngaydi'])) ?>)
                            </option>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <option disabled>-- Chưa có tour nào sắp đi --</option>
                    <?php endif; ?>
                </optgroup>

                <?php if (!empty($pendingSchedules)): ?>
                    <optgroup label="TOUR ĐƯỢC GIAO (CHỜ BẠN NHẬN)">
                        <?php foreach ($pendingSchedules as $s): ?>
                            <option value="<?= htmlspecialchars(trim($s['malichtrinh']), ENT_QUOTES, 'UTF-8') ?>" <?= trim($s['malichtrinh']) === trim((string)$selectedScheduleId) ? 'selected' : '' ?>>
                                [CHỜ NHẬN] #<?= htmlspecialchars(trim($s['malichtrinh']), ENT_QUOTES, 'UTF-8') ?> - <?= htmlspecialchars($s['tentour'], ENT_QUOTES, 'UTF-8') ?> (<?= date('d/m', strtotime($s['ngaydi'])) ?>)
                            </option>
                        <?php endforeach; ?>
                    </optgroup>
                <?php endif; ?>

                <?php if (!empty($pastSchedules)): ?>
                    <optgroup label="TOUR ĐÃ HOÀN THÀNH (LỊCH SỬ)">
                        <?php foreach ($pastSchedules as $s): ?>
                            <option value="<?= htmlspecialchars(trim($s['malichtrinh']), ENT_QUOTES, 'UTF-8') ?>" <?= trim($s['malichtrinh']) === trim((string)$selectedScheduleId) ? 'selected' : '' ?>>
                                #<?= htmlspecialchars(trim($s['malichtrinh']), ENT_QUOTES, 'UTF-8') ?> - <?= htmlspecialchars($s['tentour'], ENT_QUOTES, 'UTF-8') ?> (<?= date('d/m/Y', strtotime($s['ngaydi'])) ?>)
                            </option>
                        <?php endforeach; ?>
                    </optgroup>
                <?php endif; ?>
            </select>

            <?php if ($selectedAssignmentAccepted): ?>
                <button class="btn text-white rounded-pill px-4 fw-bold" style="background: #0d9488; font-size: 13px;" type="button" onclick="checkinAll()">
                    <i class="fas fa-user-check me-1"></i> Điểm danh tất cả
                </button>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>

<?php if ($selectedTour): ?>
    <?php
    $stPhanCong = trim(strtoupper((string)($selectedTour['trangthaiphancong'] ?? '')));
    $isDaNhan = ($stPhanCong === 'DA_DONG_Y');
    $isTuChoi = ($stPhanCong === 'TU_CHOI');
    $percentBoarded = $totalPax > 0 ? round(($boardedPax / $totalPax) * 100, 1) : 0;
    ?>

    <div class="checkin-surface d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <span class="badge rounded-pill px-3 py-1 mb-2" style="background: #f0fdfa; color: #0d9488; border: 1px solid #ccfbf1;">
                #<?= htmlspecialchars(trim($selectedTour['malichtrinh']), ENT_QUOTES, 'UTF-8') ?>
            </span>
            <h3 class="h5 fw-bold text-dark mb-1"><?= htmlspecialchars($selectedTour['tentour'], ENT_QUOTES, 'UTF-8') ?></h3>
            <div class="small text-muted">
                Khởi hành: <b><?= date('d/m/Y', strtotime($selectedTour['ngaydi'])) ?></b> • Điểm đến: <b><?= htmlspecialchars($selectedTour['diemden'] ?? 'N/A', ENT_QUOTES, 'UTF-8') ?></b>
            </div>
        </div>

        <div class="text-end" style="min-width: 190px;">
            <?php if ($isDaNhan): ?>
                <span class="small fw-bold text-muted d-block">Tiến độ đón khách</span>
                <strong style="font-size: 24px; font-weight: 900; color: #0d9488;">
                    <span id="heroBoardedCount"><?= $boardedPax ?></span>/<span id="heroTotalCount"><?= $totalPax ?></span> khách
                </strong>
                <div class="progress mt-2" style="height: 8px; border-radius: 50px; background: #e2e8f0;">
                    <div class="progress-bar" id="paxProgressBar" style="width: <?= $percentBoarded ?>%; background: #0d9488;"></div>
                </div>
            <?php else: ?>
                <span class="badge rounded-pill bg-warning-subtle text-warning-emphasis px-3 py-2">Danh sách khách đang khóa</span>
            <?php endif; ?>
        </div>
    </div>

    <?php if (!$isDaNhan): ?>
        <div class="lock-panel <?= $isTuChoi ? 'rejected' : '' ?>">
            <div class="mb-3"><i class="fas <?= $isTuChoi ? 'fa-times-circle text-danger' : 'fa-user-shield text-warning' ?> fa-3x"></i></div>
            <h4 class="h5 fw-bold text-dark mb-2">
                <?= $isTuChoi ? 'Bạn đã từ chối phân công này' : 'Thông tin đoàn khách đang được bảo mật' ?>
            </h4>
            <p class="text-muted small mx-auto mb-3" style="max-width: 520px;">
                Bạn chưa nhận tour này. Vui lòng bấm nhận tour để mở khóa danh sách và thông tin liên hệ hành khách.
            </p>
            <?php if (!$isTuChoi): ?>
                <form action="/guide/accept" method="POST">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token ?? '', ENT_QUOTES, 'UTF-8') ?>">
                    <input type="hidden" name="schedule_id" value="<?= htmlspecialchars(trim((string)$selectedScheduleId), ENT_QUOTES, 'UTF-8') ?>">
                    <button type="submit" class="btn text-white rounded-pill px-4 fw-bold" style="background: #0d9488;">
                        <i class="fas fa-check-circle me-1"></i> Nhận tour này ngay
                    </button>
                </form>
            <?php endif; ?>
        </div>
    <?php else: ?>
        <div class="checkin-stats-grid">
            <div class="stat-card-v5" style="border-left: 4px solid #0ea5e9;">
                <span class="small fw-bold text-muted text-uppercase">Tổng số khách</span>
                <div class="h3 fw-bold text-dark mt-2 mb-0" id="statTotalPax"><?= number_format($totalPax) ?> khách</div>
            </div>
            <div class="stat-card-v5" style="border-left: 4px solid #10b981;">
                <span class="small fw-bold text-muted text-uppercase">Đã có mặt</span>
                <div class="h3 fw-bold mt-2 mb-0" style="color: #059669;" id="statBoardedPax"><?= number_format($boardedPax) ?> khách</div>
            </div>
            <div class="stat-card-v5" style="border-left: 4px solid #f59e0b;">
                <span class="small fw-bold text-muted text-uppercase">Chưa có mặt</span>
                <div class="h3 fw-bold mt-2 mb-0" style="color: #d97706;" id="statWaitingPax"><?= number_format($waitingPax) ?> khách</div>
            </div>
        </div>

        <div class="manifest-card">
            <div class="d-flex justify-content-between align-items-center px-4 py-3 border-bottom">
                <h2 class="h6 fw-bold text-dark mb-0">Danh sách đoàn khách chi tiết</h2>
                <span class="small text-muted fw-semibold"><?= count($passengers) ?> booking · <span id="headerTotalPaxNum"><?= $totalPax ?></span> khách</span>
            </div>

            <div class="manifest-toolbar">
                <div class="d-flex flex-wrap gap-2">
                    <button class="manifest-tab active" type="button" onclick="filterManifest('all', this)">Tất cả (<span id="tabCountAll"><?= count($passengers) ?></span>)</button>
                    <button class="manifest-tab" type="button" onclick="filterManifest('DA_LEN_XE', this)">Đã có mặt (<span id="tabCountBoarded"><?= $boardedBookingCount ?></span>)</button>
                    <button class="manifest-tab" type="button" onclick="filterManifest('CHO_DON', this)">Chưa có mặt (<span id="tabCountWaiting"><?= $waitingBookingCount ?></span>)</button>
                </div>
                <div class="manifest-search">
                    <i class="fas fa-search"></i>
                    <input id="passengerSearchInput" type="search" placeholder="Tìm tên khách, số điện thoại..." oninput="searchManifest()">
                </div>
            </div>

            <div class="table-responsive">
                <table class="table-v5" id="manifestTable">
                    <thead>
                        <tr>
                            <th>Hành khách</th>
                            <th>Số điện thoại</th>
                            <th>Điểm đón &amp; Ghi chú</th>
                            <th>Trạng thái</th>
                            <th class="text-end">Điểm danh</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($passengers)): ?>
                            <?php foreach ($passengers as $p):
                                $isBoarded = (trim(strtoupper((string)($p['trangthaidiemdanh'] ?? ''))) === 'DA_LEN_XE');
                                $paxCount = (int)($p['total_guests'] ?? 1);
                                $adults = (int)($p['soluongnguoilon'] ?? $paxCount);
                                $children = (int)($p['soluongtreem'] ?? 0);
                                $detailId = trim((string)$p['machitiet']);

                                $pickupText = trim((string)($p['pickup_address'] ?? ''));
                                if ($pickupText === '') {
                                    $depCity = trim((string)($p['diem_khoi_hanh'] ?? ''));
                                    $pickupText = $depCity !== '' ? "Điểm tập trung tại {$depCity}" : 'Điểm đón chính / Sân bay';
                                }
                                $note = trim((string)($p['yeucaudacbiet'] ?? ''));
                            ?>
                                <tr class="passenger-row"
                                    data-status="<?= $isBoarded ? 'DA_LEN_XE' : 'CHO_DON' ?>"
                                    data-pax="<?= $paxCount ?>"
                                    data-name="<?= htmlspecialchars(strtolower($p['tennguoilienhe']), ENT_QUOTES, 'UTF-8') ?>"
                                    data-phone="<?= htmlspecialchars($p['sdtlienhe'], ENT_QUOTES, 'UTF-8') ?>">
                                    <td>
                                        <div class="d-flex align-items-center gap-3">
                                            <span class="passenger-avatar"><?= htmlspecialchars(mb_strtoupper(mb_substr($p['tennguoilienhe'], 0, 1, 'UTF-8')), ENT_QUOTES, 'UTF-8') ?></span>
                                            <div>
                                                <strong class="text-dark d-block"><?= htmlspecialchars($p['tennguoilienhe'], ENT_QUOTES, 'UTF-8') ?></strong>
                                                <small class="text-muted">#<?= htmlspecialchars(trim($p['madattour']), ENT_QUOTES, 'UTF-8') ?> · <?= $adults ?> người lớn<?= $children > 0 ? ", $children trẻ em" : "" ?></small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <a href="tel:<?= htmlspecialchars($p['sdtlienhe'], ENT_QUOTES, 'UTF-8') ?>" class="fw-bold text-decoration-none" style="color: #0d9488;">
                                            <i class="fas fa-phone-alt me-1 small"></i> <?= htmlspecialchars($p['sdtlienhe'], ENT_QUOTES, 'UTF-8') ?>
                                        </a>
                                    </td>
                                    <td>
                                        <div class="fw-semibold text-dark" style="font-size: 13px;">
                                            <i class="fas fa-map-marker-alt me-1" style="color: #0d9488;"></i>
                                            <?= htmlspecialchars($pickupText, ENT_QUOTES, 'UTF-8') ?>
                                        </div>
                                        <?php if ($note !== '' && $note !== $pickupText): ?>
                                            <div class="mt-1 px-2 py-1 rounded-2 d-inline-block small" style="background: #fff7ed; border: 1px solid #fed7aa; color: #c2410c;">
                                                <i class="fas fa-sticky-note me-1"></i> <?= htmlspecialchars($note, ENT_QUOTES, 'UTF-8') ?>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <span class="badge-checkin-tag <?= $isBoarded ? 'boarded' : 'waiting' ?>" id="badge-<?= htmlspecialchars($detailId, ENT_QUOTES, 'UTF-8') ?>">
                                            <?= $isBoarded ? 'Đã có mặt' : 'Chưa có mặt' ?>
                                        </span>
                                    </td>
                                    <td class="text-end">
                                        <button type="button"
                                            class="btn btn-sm rounded-pill px-3 fw-bold text-white"
                                            id="btn-<?= htmlspecialchars($detailId, ENT_QUOTES, 'UTF-8') ?>"
                                            style="background: <?= $isBoarded ? '#64748b' : '#0d9488' ?>;"
                                            onclick="toggleCheckin('<?= htmlspecialchars($detailId, ENT_QUOTES, 'UTF-8') ?>', this)">
                                            <?= $isBoarded ? '<i class="fas fa-rotate-left me-1"></i> Hoàn tác' : '<i class="fas fa-check me-1"></i> Xác nhận' ?>
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center py-5 text-muted">
                                    Chưa có đơn đặt tour nào trong chuyến đi này.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>
<?php else: ?>
    <div class="checkin-surface text-center text-muted py-5">Chưa có thông tin chuyến đi được chọn.</div>
<?php endif; ?>

<script>
    let currentFilter = 'all';

    async function toggleCheckin(detailId, buttonEl) {
        buttonEl.disabled = true;
        const rowEl = buttonEl.closest('tr');
        const currentStatus = rowEl.dataset.status;
        const newStatus = (currentStatus === 'DA_LEN_XE') ? 'CHO_DON' : 'DA_LEN_XE';

        const formData = new FormData();
        formData.append('detail_id', detailId);
        formData.append('schedule_id', <?= json_encode(trim((string)($selectedScheduleId ?? ''))) ?>);
        formData.append('status', newStatus);
        formData.append('csrf_token', <?= json_encode($csrf_token ?? '') ?>);

        try {
            const response = await fetch('/guide/toggle-checkin', {
                method: 'POST',
                body: formData
            });
            const result = await response.json();

            if (result.success) {
                rowEl.dataset.status = newStatus;
                const badgeEl = document.getElementById('badge-' + detailId);

                if (newStatus === 'DA_LEN_XE') {
                    badgeEl.className = 'badge-checkin-tag boarded';
                    badgeEl.innerText = 'Đã có mặt';
                    buttonEl.innerHTML = '<i class="fas fa-rotate-left me-1"></i> Hoàn tác';
                    buttonEl.style.background = '#64748b';
                } else {
                    badgeEl.className = 'badge-checkin-tag waiting';
                    badgeEl.innerText = 'Chưa có mặt';
                    buttonEl.innerHTML = '<i class="fas fa-check me-1"></i> Xác nhận';
                    buttonEl.style.background = '#0d9488';
                }

                recalculateStats();
                filterManifest(currentFilter);
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Lỗi',
                    text: result.message || 'Không thể cập nhật điểm danh.'
                });
            }
        } catch (err) {
            console.error(err);
            Swal.fire({
                icon: 'error',
                title: 'Lỗi',
                text: 'Lỗi kết nối đến máy chủ.'
            });
        } finally {
            buttonEl.disabled = false;
        }
    }

    function recalculateStats() {
        let totalPax = 0;
        let boardedPax = 0;
        let boardedBookings = 0;
        let totalBookings = 0;

        document.querySelectorAll('.passenger-row').forEach(row => {
            totalBookings++;
            const pax = parseInt(row.dataset.pax) || 0;
            totalPax += pax;
            if (row.dataset.status === 'DA_LEN_XE') {
                boardedPax += pax;
                boardedBookings++;
            }
        });

        const waitingPax = Math.max(0, totalPax - boardedPax);
        const waitingBookings = Math.max(0, totalBookings - boardedBookings);

        const setText = (id, text) => {
            const el = document.getElementById(id);
            if (el) el.innerText = text;
        };

        setText('statTotalPax', totalPax.toLocaleString() + ' khách');
        setText('statBoardedPax', boardedPax.toLocaleString() + ' khách');
        setText('statWaitingPax', waitingPax.toLocaleString() + ' khách');
        setText('heroBoardedCount', boardedPax);
        setText('heroTotalCount', totalPax);
        setText('headerTotalPaxNum', totalPax);
        setText('tabCountAll', totalBookings);
        setText('tabCountBoarded', boardedBookings);
        setText('tabCountWaiting', waitingBookings);

        const progressBar = document.getElementById('paxProgressBar');
        if (progressBar) {
            progressBar.style.width = (totalPax > 0 ? (boardedPax / totalPax) * 100 : 0) + '%';
        }
    }

    function filterManifest(status, tabEl = null) {
        if (tabEl) {
            document.querySelectorAll('.manifest-tab').forEach(t => t.classList.remove('active'));
            tabEl.classList.add('active');
            currentFilter = status;
        }

        const query = (document.getElementById('passengerSearchInput')?.value || '').toLowerCase().trim();

        document.querySelectorAll('.passenger-row').forEach(row => {
            const rowStatus = row.dataset.status;
            const name = row.dataset.name || '';
            const phone = row.dataset.phone || '';

            const matchesStatus = (currentFilter === 'all' || rowStatus === currentFilter);
            const matchesSearch = (name.includes(query) || phone.includes(query));

            row.style.display = (matchesStatus && matchesSearch) ? '' : 'none';
        });
    }

    function searchManifest() {
        filterManifest(currentFilter);
    }

    async function checkinAll() {
        const res = await Swal.fire({
            title: 'Điểm danh tất cả?',
            text: 'Xác nhận toàn bộ hành khách trong đoàn này đã có mặt?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#0d9488',
            cancelButtonColor: '#e2e8f0',
            confirmButtonText: 'Xác nhận tất cả',
            cancelButtonText: '<span style="color:#475569">Hủy</span>'
        });

        if (!res.isConfirmed) return;

        const rows = document.querySelectorAll('.passenger-row');
        for (const row of rows) {
            const btn = row.querySelector('button[onclick^="toggleCheckin"]');
            if (btn && row.dataset.status !== 'DA_LEN_XE') {
                const match = btn.getAttribute('onclick').match(/'([^']+)'/);
                if (match) {
                    await toggleCheckin(match[1], btn);
                }
            }
        }
    }
</script>

<?php require_once __DIR__ . '/layout_footer.php'; ?>