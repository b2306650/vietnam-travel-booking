<?php require_once __DIR__ . '/layout_header.php'; ?>

<?php
$detailAssignmentStatus = strtoupper(trim((string)($selectedTour['trangthaiphancong'] ?? '')));
$detailAccepted = ($detailAssignmentStatus === 'DA_DONG_Y');
$detailRejected = ($detailAssignmentStatus === 'TU_CHOI');

$passengersDetail = [];
if ($detailAccepted) {
    $dbDetail = Database::getInstance()->getConnection();
    $stmtPass = $dbDetail->prepare("
        SELECT dt.madattour, dt.tennguoilienhe, dt.sdtlienhe, ct.diemdon AS pickup_address,
               (ct.soluongnguoilon + ct.soluongtreem) AS total_guests
        FROM dat_tour dt
        JOIN chi_tiet_dat_tour ct ON dt.madattour = ct.madattour
        WHERE dt.malichtrinh = ? AND dt.trangthaidon NOT IN ('DA_HUY', 'CONG_TY_HUY')
        ORDER BY dt.ngaydat ASC
        LIMIT 5
    ");
    $stmtPass->execute([$selectedScheduleId]);
    $passengersDetail = $stmtPass->fetchAll(PDO::FETCH_ASSOC);
}
?>

<style>
    .guide-detail-hero {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 24px;
        padding: 24px 28px;
        margin-bottom: 24px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.03);
    }

    .guide-pill-code {
        background: #f1f5f9;
        color: #475569;
        border: 1px solid #e2e8f0;
        padding: 5px 12px;
        border-radius: 50px;
        font-size: 11.5px;
        font-weight: 700;
    }

    .guide-pill-status {
        padding: 5px 12px;
        border-radius: 50px;
        font-size: 11.5px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .guide-pill-status.accepted {
        background: #ecfdf5;
        color: #059669;
        border: 1px solid #a7f3d0;
    }

    .guide-pill-status.pending {
        background: #fff7ed;
        color: #ea580c;
        border: 1px solid #fed7aa;
    }

    .guide-pill-status.rejected {
        background: #fef2f2;
        color: #dc2626;
        border: 1px solid #fecaca;
    }

    .guide-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 24px;
        padding: 24px 28px;
        margin-bottom: 24px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.03);
    }

    .guide-cover-img {
        width: 100%;
        height: 260px;
        object-fit: cover;
        border-radius: 18px;
        border: 1px solid #e2e8f0;
        margin-bottom: 18px;
    }

    .guide-specs-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 12px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 14px 18px;
    }

    .guide-spec-item small {
        display: block;
        font-size: 11px;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 4px;
    }

    .guide-spec-item strong {
        font-size: 13.5px;
        font-weight: 800;
        color: #0f172a;
    }

    .day-schedule-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 16px 20px;
        margin-bottom: 12px;
    }

    .day-badge-teal {
        background: #0d9488;
        color: #ffffff;
        font-size: 11px;
        font-weight: 800;
        padding: 3px 10px;
        border-radius: 8px;
        margin-right: 8px;
    }

    .lock-icon-circle {
        width: 56px;
        height: 56px;
        border-radius: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        margin: 0 auto 14px;
    }

    .lock-icon-circle.locked {
        background: #fff7ed;
        color: #ea580c;
        border: 1px solid #fed7aa;
    }

    .lock-icon-circle.unlocked {
        background: #ecfdf5;
        color: #0d9488;
        border: 1px solid #a7f3d0;
    }

    .locked-row-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 11px 14px;
        font-size: 12.5px;
        color: #475569;
        margin-bottom: 8px;
    }

    .passenger-preview-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 10px 12px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        margin-bottom: 8px;
        font-size: 12.5px;
    }

    @media (max-width: 767px) {
        .guide-specs-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }
</style>

<div class="guide-detail-hero">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 pb-3 mb-3 border-bottom">
        <div class="d-flex align-items-center flex-wrap gap-2">
            <span class="guide-pill-code">MÃ CHUYẾN: #<?= htmlspecialchars(trim($selectedTour['malichtrinh']), ENT_QUOTES, 'UTF-8') ?></span>
            <span class="guide-pill-status <?= $detailAccepted ? 'accepted' : ($detailRejected ? 'rejected' : 'pending') ?>">
                <i class="fas <?= $detailAccepted ? 'fa-check-circle' : ($detailRejected ? 'fa-times-circle' : 'fa-clock') ?>"></i>
                <?= $detailAccepted ? 'Đã nhận tour' : ($detailRejected ? 'Đã từ chối' : 'Chờ nhận tour') ?>
            </span>
        </div>

        <div class="d-flex flex-wrap gap-2">
            <a href="/guide" class="btn btn-outline-secondary rounded-pill px-3 fw-bold" style="font-size: 13px;">
                <i class="fas fa-arrow-left me-1"></i> Lịch dẫn tour
            </a>
            <?php if (!$detailAccepted && !$detailRejected): ?>
                <button type="button" class="btn btn-outline-danger rounded-pill px-3 fw-bold" style="font-size: 13px;"
                    onclick="openRejectModal('<?= htmlspecialchars(trim($selectedScheduleId), ENT_QUOTES, 'UTF-8') ?>')">
                    <i class="fas fa-times-circle me-1"></i> Từ chối
                </button>
                <form action="/guide/accept" method="POST" class="d-inline m-0">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token ?? '', ENT_QUOTES, 'UTF-8') ?>">
                    <input type="hidden" name="schedule_id" value="<?= htmlspecialchars(trim($selectedScheduleId), ENT_QUOTES, 'UTF-8') ?>">
                    <button type="submit" class="btn text-white rounded-pill px-4 fw-bold" style="background: #0d9488; font-size: 13px;">
                        <i class="fas fa-check-circle me-1"></i> Nhận tour này
                    </button>
                </form>
            <?php elseif ($detailAccepted): ?>
                <a href="/guide/reports?schedule_id=<?= urlencode(trim($selectedScheduleId)) ?>" class="btn btn-light border rounded-pill px-3 fw-bold" style="font-size: 13px;">
                    <i class="fas fa-clipboard-list me-1"></i> Báo cáo sau tour
                </a>
                <a href="/guide/checkin?schedule_id=<?= urlencode(trim($selectedScheduleId)) ?>" class="btn text-white rounded-pill px-4 fw-bold" style="background: #0d9488; font-size: 13px;">
                    <i class="fas fa-users me-1"></i> Điểm danh đoàn
                </a>
            <?php endif; ?>
        </div>
    </div>

    <h1 class="h3 fw-bold text-dark mb-0" style="letter-spacing: -0.4px;">
        <?= htmlspecialchars($selectedTour['tentour'], ENT_QUOTES, 'UTF-8') ?>
    </h1>
</div>

<div class="row g-4 align-items-start">
    <div class="col-lg-8">
        <section class="guide-card">
            <img class="guide-cover-img" src="<?= htmlspecialchars(!empty($selectedTour['anhbia']) ? $selectedTour['anhbia'] : 'https://images.unsplash.com/photo-1528127269322-539801943592?w=800', ENT_QUOTES, 'UTF-8') ?>" alt="Tour">

            <div class="guide-specs-grid">
                <div class="guide-spec-item">
                    <small>Khởi hành</small>
                    <strong><?= date('d/m/Y', strtotime($selectedTour['ngaydi'])) ?></strong>
                </div>
                <div class="guide-spec-item">
                    <small>Kết thúc</small>
                    <strong><?= date('d/m/Y', strtotime($selectedTour['ngayve'])) ?></strong>
                </div>
                <div class="guide-spec-item">
                    <small>Quy mô đoàn</small>
                    <strong style="color: #0d9488;"><?= (int)$selectedTour['total_passengers'] ?> khách</strong>
                </div>
                <div class="guide-spec-item">
                    <small>Điểm khởi hành</small>
                    <strong><?= htmlspecialchars($selectedTour['diem_khoi_hanh'] ?: 'Sân bay / Trung tâm', ENT_QUOTES, 'UTF-8') ?></strong>
                </div>
            </div>
        </section>

        <section class="guide-card">
            <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                <h3 class="h5 fw-bold text-dark mb-0">
                    <?= $detailAccepted ? 'Lịch trình chi tiết từng ngày' : 'Lịch trình tóm tắt (xem trước)' ?>
                </h3>
                <span class="badge rounded-pill px-3 py-2" style="background: #f0fdfa; color: #0d9488; border: 1px solid #ccfbf1;">
                    <?= (int)($selectedTour['songay'] ?? 3) ?> ngày <?= max(0, (int)($selectedTour['songay'] ?? 3) - 1) ?> đêm
                </span>
            </div>

            <?php
            $lichTrinhRaw = $selectedTour['lichtrinh'] ?? '';
            $lichTrinhArr = [];
            $isJson = false;

            if (!empty($lichTrinhRaw)) {
                $decoded = json_decode($lichTrinhRaw, true);
                if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                    $lichTrinhArr = $decoded;
                    $isJson = true;
                }
            }
            ?>

            <?php if (!empty($lichTrinhArr) && $isJson): ?>
                <?php foreach ($lichTrinhArr as $index => $item): ?>
                    <div class="day-schedule-box">
                        <div class="fw-bold text-dark mb-2" style="font-size: 14.5px;">
                            <span class="day-badge-teal">Ngày <?= htmlspecialchars((string)($item['day'] ?? ($index + 1)), ENT_QUOTES, 'UTF-8') ?></span>
                            <?= htmlspecialchars($item['title'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                        </div>
                        <div class="text-secondary" style="font-size: 13.5px; line-height: 1.65;">
                            <?= nl2br(htmlspecialchars($item['content'] ?? '', ENT_QUOTES, 'UTF-8')) ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php elseif (!empty($lichTrinhRaw)): ?>
                <div class="p-3 rounded-4 bg-light border text-secondary" style="font-size: 13.5px; line-height: 1.7; white-space: pre-line;">
                    <?= htmlspecialchars($lichTrinhRaw, ENT_QUOTES, 'UTF-8') ?>
                </div>
            <?php else: ?>
                <div class="text-center py-4 text-muted small">Chưa có lịch trình chi tiết.</div>
            <?php endif; ?>
        </section>
    </div>

    <div class="col-lg-4">
        <aside class="guide-card text-center">
            <?php if (!$detailAccepted): ?>
                <div class="lock-icon-circle locked"><i class="fas fa-lock"></i></div>
                <h3 class="h6 fw-bold text-dark mb-2">Danh sách đoàn đang khóa</h3>
                <p class="text-muted small mb-3" style="line-height: 1.6;">
                    Để bảo mật thông tin hành khách, họ tên, số điện thoại và điểm đón chi tiết chỉ hiển thị sau khi bạn bấm "Nhận tour này".
                </p>

                <div class="text-start small fw-bold text-muted text-uppercase mb-2" style="font-size: 10.5px;">Dữ liệu sẽ mở khóa:</div>
                <div class="locked-row-item">
                    <span><i class="fas fa-users me-2 text-secondary"></i> <?= (int)$selectedTour['total_passengers'] ?> hành khách</span>
                    <i class="fas fa-lock text-muted"></i>
                </div>
                <div class="locked-row-item">
                    <span><i class="fas fa-phone me-2 text-secondary"></i> SĐT &amp; điểm đón chi tiết</span>
                    <i class="fas fa-lock text-muted"></i>
                </div>
                <div class="locked-row-item">
                    <span><i class="fas fa-clipboard-check me-2 text-secondary"></i> Bảng điểm danh đoàn</span>
                    <i class="fas fa-lock text-muted"></i>
                </div>

                <?php if (!$detailRejected): ?>
                    <form action="/guide/accept" method="POST" class="mt-3">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token ?? '', ENT_QUOTES, 'UTF-8') ?>">
                        <input type="hidden" name="schedule_id" value="<?= htmlspecialchars(trim($selectedScheduleId), ENT_QUOTES, 'UTF-8') ?>">
                        <button type="submit" class="btn w-100 text-white rounded-pill py-2 fw-bold" style="background: #0d9488;">
                            <i class="fas fa-lock-open me-1"></i> Nhận tour để mở khóa
                        </button>
                    </form>
                <?php endif; ?>
            <?php else: ?>
                <div class="lock-icon-circle unlocked"><i class="fas fa-unlock"></i></div>
                <h3 class="h6 fw-bold text-dark mb-1">Danh sách đoàn (<?= (int)$selectedTour['total_passengers'] ?> khách)</h3>
                <p class="text-muted small mb-3">Xem nhanh thông tin hành khách hoặc mở bảng điểm danh đầy đủ.</p>

                <div class="text-start mb-3">
                    <?php if (!empty($passengersDetail)): ?>
                        <?php foreach ($passengersDetail as $p): ?>
                            <div class="passenger-preview-row">
                                <div style="min-width: 0; padding-right: 8px;">
                                    <strong class="d-block text-dark text-truncate"><?= htmlspecialchars($p['tennguoilienhe'], ENT_QUOTES, 'UTF-8') ?></strong>
                                    <small class="text-muted d-block text-truncate">
                                        <?= htmlspecialchars($p['sdtlienhe'], ENT_QUOTES, 'UTF-8') ?> • <?= htmlspecialchars($p['pickup_address'] ?: 'Điểm đón chính', ENT_QUOTES, 'UTF-8') ?>
                                    </small>
                                </div>
                                <span class="badge rounded-pill px-2 py-1" style="background: #ecfdf5; color: #0d9488; border: 1px solid #a7f3d0;">
                                    <?= (int)$p['total_guests'] ?> khách
                                </span>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="text-center py-3 text-muted small bg-light rounded-3">Chưa có booking nào.</div>
                    <?php endif; ?>
                </div>

                <a href="/guide/checkin?schedule_id=<?= urlencode(trim($selectedScheduleId)) ?>" class="btn w-100 text-white rounded-pill py-2 fw-bold" style="background: #0d9488;">
                    <i class="fas fa-users me-1"></i> Mở bảng điểm danh đầy đủ
                </a>
            <?php endif; ?>
        </aside>
    </div>
</div>

<form id="rejectForm" action="/guide/reject" method="POST" style="display: none;">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token ?? '', ENT_QUOTES, 'UTF-8') ?>">
    <input type="hidden" name="schedule_id" id="rejectScheduleId" value="">
    <input type="hidden" name="reason" id="rejectReasonInput" value="">
</form>

<script>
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