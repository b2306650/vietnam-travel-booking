<style>
    .guide-reports-page { --report-teal: #0d9488; --report-ink: #0f172a; --report-muted: #64748b; --report-line: #e2e8f0; }
    .guide-reports-page .report-header { display:flex; justify-content:space-between; align-items:flex-start; gap:16px; margin-bottom:18px; }
    .guide-reports-page h2 { margin:0; color:var(--report-ink); font-size:22px; font-weight:850; }
    .guide-reports-page .subtitle { margin-top:5px; color:var(--report-muted); font-size:12px; }
    .guide-reports-page .report-filters { display:flex; flex-wrap:wrap; gap:8px; margin:0 0 16px; }
    .guide-reports-page .report-filters a { padding:7px 12px; border:1px solid var(--report-line); border-radius:999px; background:#fff; color:#475569; font-size:11px; font-weight:750; text-decoration:none; }
    .guide-reports-page .report-filters a.active { border-color:var(--report-teal); background:#e9f8f5; color:var(--report-teal); }
    .guide-reports-page .report-card { margin-bottom:12px; overflow:hidden; border:1px solid var(--report-line); border-radius:16px; background:#fff; box-shadow:0 4px 16px rgba(15,23,42,.03); }
    .guide-reports-page .report-card-head { display:flex; justify-content:space-between; align-items:center; gap:12px; padding:15px 18px; border-bottom:1px solid #eef2f1; }
    .guide-reports-page .report-card-head h3 { margin:0; color:var(--report-ink); font-size:14px; font-weight:850; }
    .guide-reports-page .report-meta { margin-top:4px; color:var(--report-muted); font-size:10px; }
    .guide-reports-page .report-status { display:inline-flex; padding:5px 10px; border-radius:999px; background:#e9f8f5; color:#087a6d; font-size:9px; font-weight:850; }
    .guide-reports-page .report-status.draft { background:#fff4dc; color:#9a6508; }
    .guide-reports-page .report-body { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:12px 20px; padding:16px 18px; }
    .guide-reports-page .report-field label { display:block; margin-bottom:5px; color:var(--report-muted); font-size:9px; font-weight:850; text-transform:uppercase; }
    .guide-reports-page .report-field p { margin:0; color:#334155; font-size:11px; line-height:1.55; white-space:pre-wrap; overflow-wrap:anywhere; }
    .guide-reports-page .report-actions { display:flex; justify-content:flex-end; align-items:center; gap:8px; padding:0 18px 16px; }
    .guide-reports-page .report-tour-link { color:inherit; text-decoration:none; }
    .guide-reports-page .report-tour-link:hover { color:var(--report-teal); }
    .guide-reports-page .report-empty { padding:45px 20px; border:1px dashed #cbd5e1; border-radius:15px; color:var(--report-muted); background:#fff; text-align:center; }
    @media(max-width:700px) { .guide-reports-page .report-body { grid-template-columns:1fr; } .guide-reports-page .report-header { flex-direction:column; } }
</style>

<section class="guide-reports-page">
    <div class="report-header">
        <div>
            <h2>Báo cáo hoàn thành từ hướng dẫn viên</h2>
            <div class="subtitle">Xem tình hình chuyến đi, chi phí phát sinh và kiến nghị được gửi từ cổng HDV.</div>
        </div>
        <span class="badge rounded-pill px-3 py-2" style="background:#e9f8f5;color:#087a6d;font-weight:800">
            <?= count($guideReports ?? []) ?> báo cáo
        </span>
    </div>

    <?php if (($_GET['success'] ?? '') === 'guide_report_reviewed'): ?>
        <div class="alert alert-success">Đã đánh dấu báo cáo là đã xem.</div>
    <?php endif; ?>

    <?php if (!empty($reportSchemaMissing)): ?>
        <div class="alert alert-warning">
            Chức năng báo cáo HDV chưa được khởi tạo trong cơ sở dữ liệu. Vui lòng chạy migration
            <code>migrations/20261204_create_guide_reports.sql</code> trên database của website rồi tải lại trang.
        </div>
    <?php endif; ?>

    <nav class="report-filters" aria-label="Lọc báo cáo HDV">
        <?php
        $reportFilters = [
            'DA_GUI' => 'Chờ xem',
            'DA_XEM' => 'Đã xem',
            'NHAP' => 'Bản nháp',
            'ALL' => 'Tất cả'
        ];
        ?>
        <?php foreach ($reportFilters as $filterValue => $filterLabel): ?>
            <a href="/admin/guide-reports?status=<?= urlencode($filterValue) ?>" class="<?= ($reportStatus ?? '') === $filterValue ? 'active' : '' ?>">
                <?= htmlspecialchars($filterLabel, ENT_QUOTES, 'UTF-8') ?>
            </a>
        <?php endforeach; ?>
    </nav>

    <?php if (!empty($guideReports)): ?>
        <?php foreach ($guideReports as $report): ?>
            <?php
            $status = strtoupper((string)($report['report_status'] ?? ''));
            $statusLabel = $status === 'DA_XEM' ? 'Đã xem' : ($status === 'DA_GUI' ? 'Chờ xem' : 'Bản nháp');
            $qualityLabels = [
                'HOAN_THANH_TOT' => 'Hoàn thành tốt theo kế hoạch',
                'PHAT_SINH_NHE' => 'Có phát sinh nhỏ',
                'CAN_LUU_Y' => 'Cần lưu ý khắc phục',
                'CAN_XU_LY_GAP' => 'Cần xử lý gấp'
            ];
            $departmentLabels = [
                'QUAN_TRI_VIEN' => 'Quản trị viên',
                'DIEU_HANH' => 'Điều hành tour',
                'KE_TOAN' => 'Kế toán'
            ];
            ?>
            <article class="report-card">
                <header class="report-card-head">
                    <div>
                        <h3><a class="report-tour-link" href="/admin/tours/detail/<?= rawurlencode((string)$report['tour_id']) ?>"><?= htmlspecialchars($report['tour_name'], ENT_QUOTES, 'UTF-8') ?></a></h3>
                        <div class="report-meta">
                            Chuyến #<?= htmlspecialchars($report['schedule_id'], ENT_QUOTES, 'UTF-8') ?>
                            · HDV: <?= htmlspecialchars($report['guide_name'], ENT_QUOTES, 'UTF-8') ?>
                            · <?= date('d/m/Y', strtotime($report['start_date'])) ?>–<?= date('d/m/Y', strtotime($report['end_date'])) ?>
                            · <?= number_format((int)$report['passenger_count'], 0, ',', '.') ?> khách
                        </div>
                    </div>
                    <span class="report-status <?= $status === 'NHAP' ? 'draft' : '' ?>"><?= $statusLabel ?></span>
                </header>
                <div class="report-body">
                    <div class="report-field"><label>Đánh giá chất lượng</label><p><?= htmlspecialchars($qualityLabels[$report['quality_rating'] ?? ''] ?? 'Chưa chọn', ENT_QUOTES, 'UTF-8') ?></p></div>
                    <div class="report-field"><label>Gửi tới bộ phận</label><p><?= htmlspecialchars($departmentLabels[$report['recipient_department'] ?? ''] ?? '—', ENT_QUOTES, 'UTF-8') ?></p></div>
                    <div class="report-field"><label>Tình hình đoàn và điểm tham quan</label><p><?= htmlspecialchars($report['group_notes'] ?? 'Chưa có nội dung', ENT_QUOTES, 'UTF-8') ?></p></div>
                    <div class="report-field"><label>Chi phí phát sinh</label><p><?= number_format((float)($report['extra_cost'] ?? 0), 0, ',', '.') ?> VND</p></div>
                    <div class="report-field"><label>Kiến nghị</label><p><?= htmlspecialchars($report['recommendation'] ?? 'Không có kiến nghị', ENT_QUOTES, 'UTF-8') ?></p></div>
                    <div class="report-field"><label>Thời gian gửi</label><p><?= !empty($report['sent_at']) ? date('d/m/Y H:i', strtotime($report['sent_at'])) : 'Chưa gửi' ?></p></div>
                </div>
                <div class="report-actions">
                    <a class="btn btn-sm btn-outline-primary fw-bold" href="/admin/tours/detail/<?= rawurlencode((string)$report['tour_id']) ?>">
                        <i class="fas fa-eye me-1"></i> Xem chi tiết tour
                    </a>
                    <?php if ($status === 'DA_GUI'): ?>
                        <form action="/admin/guide-reports/review/<?= urlencode($report['report_id']) ?>" method="POST">
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token ?? '', ENT_QUOTES, 'UTF-8') ?>">
                            <button class="btn btn-sm btn-success fw-bold" type="submit"><i class="fas fa-check me-1"></i> Đánh dấu đã xem</button>
                        </form>
                    <?php endif; ?>
                </div>
            </article>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="report-empty">
            <i class="fas fa-clipboard-check fa-2x mb-3"></i>
            <div>Không có báo cáo HDV trong mục này.</div>
        </div>
    <?php endif; ?>
</section>
