<?php require_once __DIR__ . '/layout_header.php'; ?>

<?php
$reportIsSubmitted = $selectedSchedule
    && in_array($selectedSchedule['report_status'] ?? '', ['DA_GUI', 'DA_XEM'], true);
$qualityLabels = [
    'HOAN_THANH_TOT' => 'Hoàn thành tốt theo kế hoạch',
    'PHAT_SINH_NHE'  => 'Có phát sinh nhỏ',
    'CAN_LUU_Y'      => 'Cần lưu ý khắc phục',
    'CAN_XU_LY_GAP'  => 'Cần xử lý gấp'
];
$departmentLabels = [
    'QUAN_TRI_VIEN' => 'Quản trị viên (Admin)',
    'DIEU_HANH'     => 'Điều hành tour',
    'KE_TOAN'       => 'Kế toán'
];
?>

<style>
    .report-surface {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 24px;
        padding: 26px 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.03);
    }

    .report-meta-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 12px;
        padding: 16px;
        margin-bottom: 20px;
        border-radius: 16px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
    }

    .report-meta-label {
        display: block;
        margin-bottom: 4px;
        color: #64748b;
        font-size: 11px;
        text-transform: uppercase;
        font-weight: 800;
    }

    .report-meta-value {
        font-size: 13.5px;
        font-weight: 800;
        color: #0f172a;
    }

    .rating-options {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
    }

    .rating-option {
        position: relative;
        margin: 0;
    }

    .rating-option input {
        position: absolute;
        opacity: 0;
        pointer-events: none;
    }

    .rating-option span {
        min-height: 44px;
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 10px 14px;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        color: #475569;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        background: #f8fafc;
        transition: 0.2s;
    }

    .rating-option input:checked+span {
        background: #f0fdfa;
        color: #0d9488;
        border-color: #0d9488;
        font-weight: 700;
    }

    .recent-report-card {
        display: block;
        padding: 15px 18px;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        text-decoration: none;
        color: inherit;
        background: #ffffff;
        transition: 0.2s;
    }

    .recent-report-card:hover {
        border-color: #0d9488;
        transform: translateY(-2px);
    }

    .recent-report-card.active {
        border-color: #0d9488;
        background: #f0fdfa;
    }

    .report-form-control {
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        background: #f8fafc;
        padding: 10px 14px;
        font-size: 13.5px;
    }

    .report-form-control:focus {
        background: #ffffff;
        border-color: #0d9488;
        box-shadow: 0 0 0 3px rgba(13, 148, 136, 0.1);
    }

    @media (max-width: 767px) {

        .report-meta-grid,
        .rating-options {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="page-title-box">
    <h1>Báo cáo hoàn thành lịch trình</h1>
    <p>Gửi tổng kết chuyến đi và các phát sinh thực tế về cho ban quản trị và bộ phận điều hành.</p>
</div>

<?php if (($_GET['error'] ?? '') === 'already_submitted'): ?>
    <div class="alert alert-warning rounded-4 mb-4">Báo cáo này đã được gửi chính thức, không thể chỉnh sửa thêm.</div>
<?php elseif (($_GET['error'] ?? '') !== ''): ?>
    <div class="alert alert-danger rounded-4 mb-4">Không thể lưu báo cáo (<?= htmlspecialchars($_GET['error'], ENT_QUOTES, 'UTF-8') ?>). Vui lòng kiểm tra lại thông tin.</div>
<?php elseif (($_GET['success'] ?? '') === 'report_submitted'): ?>
    <div class="alert alert-success rounded-4 mb-4">Đã gửi báo cáo hoàn thành đến quản trị viên thành công!</div>
<?php elseif (($_GET['success'] ?? '') === 'report_saved'): ?>
    <div class="alert alert-success rounded-4 mb-4">Đã lưu bản nháp báo cáo thành công.</div>
<?php endif; ?>

<div class="row g-4 align-items-start">
    <div class="col-lg-8">
        <section class="report-surface">
            <h2 class="h5 fw-bold text-dark mb-3">Thông tin chuyến đi</h2>

            <?php if ($selectedSchedule): ?>
                <form class="mb-4" action="/guide/reports" method="GET">
                    <label for="schedule-select" class="form-label small fw-bold text-muted">Chọn chuyến hoàn thành</label>
                    <select id="schedule-select" name="schedule_id" class="form-select report-form-control fw-semibold" onchange="this.form.submit()">
                        <?php foreach ($reportableSchedules as $schedule): ?>
                            <option value="<?= htmlspecialchars($schedule['schedule_id'], ENT_QUOTES, 'UTF-8') ?>" <?= $schedule['schedule_id'] === $selectedScheduleId ? 'selected' : '' ?>>
                                #<?= htmlspecialchars($schedule['schedule_id'] . ' — ' . $schedule['tour_name'], ENT_QUOTES, 'UTF-8') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </form>

                <?php
                $tourStatus = strtoupper(trim((string)($selectedSchedule['tour_status'] ?? '')));
                $tourStatusLabel = ($tourStatus === 'HOAN_THANH' || $selectedSchedule['end_date'] < date('Y-m-d'))
                    ? 'Đã hoàn thành'
                    : $tourStatus;
                ?>
                <div class="report-meta-grid">
                    <div>
                        <span class="report-meta-label">Mã chuyến</span>
                        <span class="report-meta-value" style="color: #0d9488;">#<?= htmlspecialchars($selectedSchedule['schedule_id'], ENT_QUOTES, 'UTF-8') ?></span>
                    </div>
                    <div>
                        <span class="report-meta-label">Khách thực tế</span>
                        <span class="report-meta-value"><?= number_format((int)$selectedSchedule['passenger_count'], 0, ',', '.') ?> khách</span>
                    </div>
                    <div>
                        <span class="report-meta-label">Ngày kết thúc</span>
                        <span class="report-meta-value"><?= date('d/m/Y', strtotime($selectedSchedule['end_date'])) ?></span>
                    </div>
                    <div>
                        <span class="report-meta-label">Trạng thái</span>
                        <span class="report-meta-value"><?= htmlspecialchars($tourStatusLabel, ENT_QUOTES, 'UTF-8') ?></span>
                    </div>
                </div>

                <?php if ($reportIsSubmitted): ?>
                    <div class="alert alert-success rounded-4 mb-4">
                        <i class="fas fa-check-circle me-1"></i>
                        Báo cáo đã <?= $selectedSchedule['report_status'] === 'DA_XEM' ? 'được quản trị viên xem' : 'gửi đến quản trị viên' ?>.
                        <?= !empty($selectedSchedule['report_sent_at']) ? ' • Thời gian: ' . date('d/m/Y H:i', strtotime($selectedSchedule['report_sent_at'])) : '' ?>
                    </div>
                <?php endif; ?>

                <form action="/guide/reports/save" method="POST">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token ?? '', ENT_QUOTES, 'UTF-8') ?>">
                    <input type="hidden" name="schedule_id" value="<?= htmlspecialchars($selectedScheduleId, ENT_QUOTES, 'UTF-8') ?>">

                    <div class="mb-3">
                        <label class="form-label small fw-bold text-dark">Đánh giá chất lượng chuyến đi *</label>
                        <div class="rating-options">
                            <?php foreach ($qualityLabels as $value => $label): ?>
                                <label class="rating-option">
                                    <input type="radio" name="quality_rating" value="<?= $value ?>" <?= ($selectedSchedule['quality_rating'] ?? '') === $value ? 'checked' : '' ?> <?= $reportIsSubmitted ? 'disabled' : '' ?>>
                                    <span><i class="fas fa-check-circle"></i> <?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?></span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="group-notes" class="form-label small fw-bold text-dark">Tình hình đoàn và các điểm tham quan *</label>
                        <textarea id="group-notes" name="group_notes" rows="4" maxlength="10000"
                            class="form-control report-form-control"
                            placeholder="Ghi nhận tình hình khách, lịch trình thực tế và các vấn đề phát sinh..."
                            <?= $reportIsSubmitted ? 'readonly' : '' ?>><?= htmlspecialchars($selectedSchedule['group_notes'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="extra-cost" class="form-label small fw-bold text-dark">Chi phí phát sinh (VND)</label>
                            <input id="extra-cost" type="number" name="extra_cost" min="0" step="1000"
                                class="form-control report-form-control"
                                value="<?= htmlspecialchars((string)($selectedSchedule['extra_cost'] ?? '0'), ENT_QUOTES, 'UTF-8') ?>"
                                <?= $reportIsSubmitted ? 'readonly' : '' ?>>
                        </div>
                        <div class="col-md-6">
                            <label for="recipient-department" class="form-label small fw-bold text-dark">Gửi tới bộ phận</label>
                            <select id="recipient-department" name="recipient_department"
                                class="form-select report-form-control"
                                <?= $reportIsSubmitted ? 'disabled' : '' ?>>
                                <?php foreach ($departmentLabels as $value => $label): ?>
                                    <option value="<?= $value ?>" <?= ($selectedSchedule['recipient_department'] ?? 'QUAN_TRI_VIEN') === $value ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="recommendation" class="form-label small fw-bold text-dark">Kiến nghị Quản trị viên</label>
                        <textarea id="recommendation" name="recommendation" rows="3" maxlength="5000"
                            class="form-control report-form-control"
                            placeholder="Đề xuất cải thiện dịch vụ hoặc hỗ trợ cần thiết..."
                            <?= $reportIsSubmitted ? 'readonly' : '' ?>><?= htmlspecialchars($selectedSchedule['recommendation'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
                    </div>

                    <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                        <?php if (!$reportIsSubmitted): ?>
                            <button class="btn rounded-pill px-4 fw-bold" style="background: #ccfbf1; color: #0f766e; font-size: 13px;" type="submit" name="report_action" value="draft">
                                <i class="fas fa-save me-1"></i> Lưu nháp
                            </button>
                            <button class="btn text-white rounded-pill px-4 fw-bold" style="background: #0d9488; font-size: 13px;" type="submit" name="report_action" value="submit">
                                <i class="fas fa-paper-plane me-1"></i> Gửi báo cáo
                            </button>
                        <?php else: ?>
                            <button class="btn text-white rounded-pill px-4 fw-bold" style="background: #0d9488; font-size: 13px;" type="button" disabled>
                                <i class="fas fa-check me-1"></i> Đã gửi báo cáo
                            </button>
                        <?php endif; ?>
                    </div>
                </form>
            <?php else: ?>
                <div class="text-center py-5 text-muted">
                    <i class="fas fa-clipboard-check fa-3x mb-3 opacity-50"></i>
                    <p class="mb-0">Chưa có chuyến hoàn thành đủ điều kiện để lập báo cáo.</p>
                </div>
            <?php endif; ?>
        </section>
    </div>

    <div class="col-lg-4">
        <aside class="report-surface">
            <h2 class="h5 fw-bold text-dark mb-3">Báo cáo gần đây</h2>
            <?php if (!empty($recentReports)): ?>
                <div class="d-grid gap-3">
                    <?php foreach ($recentReports as $report): ?>
                        <?php
                        $reportStatus = $report['report_status'] ?? 'NHAP';
                        $statusLabel = $reportStatus === 'DA_XEM' ? 'Đã xem' : ($reportStatus === 'DA_GUI' ? 'Đã gửi' : 'Bản nháp');
                        $statusBadgeClass = $reportStatus === 'NHAP'
                            ? 'bg-warning-subtle text-warning-emphasis'
                            : 'bg-success-subtle text-success';
                        ?>
                        <a class="recent-report-card <?= $report['schedule_id'] === $selectedScheduleId ? 'active' : '' ?>"
                            href="/guide/reports?schedule_id=<?= urlencode($report['schedule_id']) ?>">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="fw-bold small" style="color: #0d9488;">#<?= htmlspecialchars($report['schedule_id'], ENT_QUOTES, 'UTF-8') ?></span>
                                <span class="badge rounded-pill <?= $statusBadgeClass ?>"><?= $statusLabel ?></span>
                            </div>
                            <div class="fw-bold text-dark small mb-1"><?= htmlspecialchars($report['tour_name'], ENT_QUOTES, 'UTF-8') ?></div>
                            <div class="text-muted" style="font-size: 12px;">
                                <?= date('d/m/Y', strtotime($report['end_date'])) ?> · <?= number_format((int)$report['passenger_count'], 0, ',', '.') ?> khách
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="text-center py-4 text-muted small">Chưa có báo cáo nào được lưu gần đây.</div>
            <?php endif; ?>
        </aside>
    </div>
</div>

<?php require_once __DIR__ . '/layout_footer.php'; ?>