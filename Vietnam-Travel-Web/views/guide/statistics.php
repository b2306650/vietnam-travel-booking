<?php require_once __DIR__ . '/layout_header.php'; ?>

<?php
$completedTours = (int)($completedTours ?? 0);
$passengerCount = (int)($passengerCount ?? 0);
$reviewCount = (int)($reviewCount ?? 0);
$averageRating = $averageRating !== null ? number_format((float)$averageRating, 1) : '—';
$completionRate = number_format((float)($completionRate ?? 0), 1);

$chartLabels = array_map(static fn($p) => $p['label'] ?? '', $chart ?? []);
$chartValues = array_map(static fn($p) => (int)($p['count'] ?? 0), $chart ?? []);

$totalDestinationTrips = array_sum(array_map(
    static fn($item) => (int)($item['trip_count'] ?? 0),
    $destinations ?? []
));
?>

<style>
    .stats-grid-4 {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 18px;
        margin-bottom: 28px;
    }

    .stat-card-v5 {
        background: rgba(255, 255, 255, 0.88);
        backdrop-filter: blur(15px);
        padding: 22px 24px;
        border-radius: 24px;
        border: 1px solid rgba(226, 232, 240, 0.9);
        box-shadow: 0 10px 30px -10px rgba(0, 0, 0, 0.04);
        transition: 0.25s ease;
    }

    .stat-card-v5:hover {
        transform: translateY(-4px);
        box-shadow: 0 18px 36px -14px rgba(13, 148, 136, 0.16);
        background: #ffffff;
    }

    .card-label-v5 {
        font-size: 11px;
        font-weight: 800;
        color: #94a3b8;
        text-transform: uppercase;
        letter-spacing: 0.8px;
    }

    .card-value-v5 {
        font-size: 26px;
        font-weight: 900;
        color: #0f172a;
        margin: 8px 0 4px;
        letter-spacing: -0.5px;
    }

    .card-meta-v5 {
        font-size: 12px;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .guide-panel-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 24px;
        padding: 26px 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.03);
    }

    .filter-pill-bar {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 16px 22px;
        margin-bottom: 24px;
        display: flex;
        align-items: flex-end;
        flex-wrap: wrap;
        gap: 14px;
        box-shadow: 0 4px 16px rgba(15, 23, 42, 0.02);
    }

    .filter-pill-bar label {
        font-size: 11.5px;
        font-weight: 700;
        color: #64748b;
        display: grid;
        gap: 5px;
    }

    .filter-pill-bar select {
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        background: #f8fafc;
        padding: 8px 14px;
        font-size: 13px;
        font-weight: 600;
        color: #0f172a;
    }

    @media (max-width: 1100px) {
        .stats-grid-4 {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 600px) {
        .stats-grid-4 {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="page-title-box">
    <h1>Thống kê hoạt động dẫn tour</h1>
    <p>Số liệu được tổng hợp từ lịch trình, đơn đặt và đánh giá thực tế của du khách.</p>
</div>

<form class="filter-pill-bar" method="GET" action="/guide/statistics">
    <label>
        Năm
        <select name="year">
            <?php foreach ($availableYears as $optionYear): ?>
                <option value="<?= (int)$optionYear ?>" <?= (int)$optionYear === (int)$year ? 'selected' : '' ?>>Năm <?= (int)$optionYear ?></option>
            <?php endforeach; ?>
        </select>
    </label>

    <label>
        Kỳ thống kê
        <select name="period" id="statsPeriodSelect" onchange="togglePeriodControls(this.value)">
            <option value="year" <?= $period === 'year' ? 'selected' : '' ?>>Cả năm</option>
            <option value="quarter" <?= $period === 'quarter' ? 'selected' : '' ?>>Theo quý</option>
            <option value="month" <?= $period === 'month' ? 'selected' : '' ?>>Theo tháng</option>
        </select>
    </label>

    <label id="quarterSelectWrap" style="<?= $period === 'quarter' ? '' : 'display:none;' ?>">
        Quý
        <select name="quarter">
            <?php for ($q = 1; $q <= 4; $q++): ?>
                <option value="<?= $q ?>" <?= (int)$quarter === $q ? 'selected' : '' ?>>Quý <?= $q ?></option>
            <?php endfor; ?>
        </select>
    </label>

    <label id="monthSelectWrap" style="<?= $period === 'month' ? '' : 'display:none;' ?>">
        Tháng
        <select name="month">
            <?php for ($m = 1; $m <= 12; $m++): ?>
                <option value="<?= $m ?>" <?= (int)$month === $m ? 'selected' : '' ?>>Tháng <?= $m ?></option>
            <?php endfor; ?>
        </select>
    </label>

    <button type="submit" class="btn text-white rounded-pill px-4 fw-bold" style="background: #0d9488; font-size: 13px; height: 39px;">
        <i class="fas fa-filter me-1"></i> Lọc số liệu
    </button>

    <div class="ms-auto small text-muted fw-semibold">
        Từ <?= date('d/m/Y', strtotime($dateFrom)) ?> đến <?= date('d/m/Y', strtotime($dateTo . ' -1 day')) ?>
    </div>
</form>

<div class="stats-grid-4">
    <div class="stat-card-v5" style="border-left: 4px solid #0d9488;">
        <span class="card-label-v5">Tour hoàn thành</span>
        <div class="card-value-v5" style="color: #0d9488;"><?= number_format($completedTours) ?> chuyến</div>
        <div class="card-meta-v5" style="color: #0d9488;"><i class="fas fa-flag-checkered"></i> Theo kỳ đã chọn</div>
    </div>

    <div class="stat-card-v5" style="border-left: 4px solid #0ea5e9;">
        <span class="card-label-v5">Khách phục vụ</span>
        <div class="card-value-v5" style="color: #0ea5e9;"><?= number_format($passengerCount) ?> khách</div>
        <div class="card-meta-v5" style="color: #0ea5e9;"><i class="fas fa-users"></i> Tổng hành khách trong đoàn</div>
    </div>

    <div class="stat-card-v5" style="border-left: 4px solid #f59e0b;">
        <span class="card-label-v5">Đánh giá trung bình</span>
        <div class="card-value-v5" style="color: #d97706;"><?= $averageRating ?><small style="font-size: 15px;">/5</small></div>
        <div class="card-meta-v5" style="color: #d97706;"><i class="fas fa-star"></i> <?= $reviewCount ?> lượt phản hồi</div>
    </div>

    <div class="stat-card-v5" style="border-left: 4px solid #10b981;">
        <span class="card-label-v5">Tỷ lệ hoàn thành</span>
        <div class="card-value-v5" style="color: #059669;"><?= $completionRate ?>%</div>
        <div class="card-meta-v5" style="color: #10b981;"><i class="fas fa-check-circle"></i> Đúng tiến độ cam kết</div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-7">
        <div class="guide-panel-card h-100">
            <h3 class="h5 fw-bold text-dark mb-1">Biểu đồ tour hoàn thành theo tháng</h3>
            <p class="small text-muted mb-3">Xu hướng số chuyến đi hoàn thành trong kỳ đã chọn</p>
            <div style="height: 290px; position: relative;">
                <canvas id="guideStatsChart"></canvas>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="guide-panel-card h-100">
            <h3 class="h5 fw-bold text-dark mb-1">Tuyến điểm dẫn nhiều nhất</h3>
            <p class="small text-muted mb-4">Top địa danh bạn phụ trách trong kỳ</p>

            <?php if (!empty($destinations)): ?>
                <div class="d-grid gap-3">
                    <?php foreach ($destinations as $destination): ?>
                        <?php
                        $count = (int)$destination['trip_count'];
                        $percent = $totalDestinationTrips > 0 ? round(($count / $totalDestinationTrips) * 100) : 0;
                        ?>
                        <div>
                            <div class="d-flex justify-content-between small fw-bold mb-1">
                                <span class="text-dark"><?= htmlspecialchars($destination['destination'], ENT_QUOTES, 'UTF-8') ?></span>
                                <span style="color: #0d9488;"><?= $count ?> chuyến (<?= $percent ?>%)</span>
                            </div>
                            <div style="height: 9px; background: #e2e8f0; border-radius: 50px; overflow: hidden;">
                                <div style="width: <?= $percent ?>%; height: 100%; background: #0d9488; border-radius: inherit;"></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="text-center py-5 text-muted small">Chưa có dữ liệu tuyến điểm trong kỳ này.</div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php if (!empty($recentTrips)): ?>
    <div class="guide-panel-card">
        <h3 class="h5 fw-bold text-dark mb-3">Các chuyến đi hoàn thành gần đây</h3>
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr style="font-size: 11.5px; text-transform: uppercase; color: #64748b;">
                        <th>Mã đợt</th>
                        <th>Tên Tour</th>
                        <th>Điểm đến</th>
                        <th>Thời gian</th>
                        <th class="text-center">Số khách</th>
                        <th class="text-end">Đánh giá</th>
                    </tr>
                </thead>
                <tbody style="font-size: 13.5px;">
                    <?php foreach ($recentTrips as $trip): ?>
                        <tr>
                            <td class="fw-bold" style="color: #0d9488;">#<?= htmlspecialchars(trim($trip['schedule_id']), ENT_QUOTES, 'UTF-8') ?></td>
                            <td class="fw-bold text-dark"><?= htmlspecialchars($trip['tour_name'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td class="text-muted"><?= htmlspecialchars($trip['destination'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td class="text-muted"><?= date('d/m/Y', strtotime($trip['start_date'])) ?> → <?= date('d/m/Y', strtotime($trip['end_date'])) ?></td>
                            <td class="text-center fw-bold"><?= (int)$trip['passenger_count'] ?> khách</td>
                            <td class="text-end">
                                <?php if ($trip['average_rating'] !== null): ?>
                                    <span class="badge rounded-pill bg-warning-subtle text-warning-emphasis px-3 py-1">
                                        ★ <?= htmlspecialchars((string)$trip['average_rating'], ENT_QUOTES, 'UTF-8') ?>
                                    </span>
                                <?php else: ?>
                                    <span class="text-muted small">Chưa có</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    function togglePeriodControls(period) {
        document.getElementById('quarterSelectWrap').style.display = period === 'quarter' ? '' : 'none';
        document.getElementById('monthSelectWrap').style.display = period === 'month' ? '' : 'none';
    }

    const guideCtx = document.getElementById('guideStatsChart').getContext('2d');
    const guideGradient = guideCtx.createLinearGradient(0, 0, 0, 280);
    guideGradient.addColorStop(0, 'rgba(13, 148, 136, 0.85)');
    guideGradient.addColorStop(1, 'rgba(13, 148, 136, 0.2)');

    new Chart(guideCtx, {
        type: 'bar',
        data: {
            labels: <?= json_encode($chartLabels, JSON_UNESCAPED_UNICODE) ?>,
            datasets: [{
                label: 'Số tour hoàn thành',
                data: <?= json_encode($chartValues) ?>,
                backgroundColor: guideGradient,
                borderColor: '#0d9488',
                borderWidth: 2,
                borderRadius: 10,
                maxBarThickness: 36
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                x: {
                    grid: {
                        display: false
                    },
                    ticks: {
                        color: '#64748b',
                        font: {
                            size: 12,
                            weight: '600'
                        }
                    }
                },
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1,
                        precision: 0,
                        color: '#64748b'
                    },
                    grid: {
                        color: '#f1f5f9'
                    }
                }
            }
        }
    });
</script>

<?php require_once __DIR__ . '/layout_footer.php'; ?>