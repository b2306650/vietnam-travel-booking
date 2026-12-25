<?php
$year = $year ?? date('Y');
$monthlyRevenue = $monthlyRevenue ?? array_fill(0, 12, 0);
$revenueJsData = implode(',', array_values($monthlyRevenue));
?>

<style>
    .db-container {
        animation: fadeIn 1s ease;
    }

    /* Lưới 6 thẻ thống kê Glassmorphism */
    .stats-grid-6 {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
        margin-bottom: 35px;
    }

    .stat-card-v5 {
        background: rgba(255, 255, 255, 0.85);
        backdrop-filter: blur(15px);
        padding: 25px;
        border-radius: 24px;
        border: 1px solid rgba(226, 232, 240, 0.8);
        box-shadow: 0 10px 30px -10px rgba(0, 0, 0, 0.03);
        transition: 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }

    .stat-card-v5:hover {
        transform: translateY(-6px);
        box-shadow: 0 20px 40px -15px rgba(13, 148, 136, 0.15);
        background: #fff;
    }

    .card-label-v5 {
        font-size: 11px;
        font-weight: 800;
        color: #94a3b8;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .card-value-v5 {
        font-size: 26px;
        font-weight: 900;
        color: #0f172a;
        margin: 8px 0;
        letter-spacing: -0.5px;
    }

    .card-meta-v5 {
        font-size: 12px;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .text-teal {
        color: #0d9488;
    }

    .text-blue {
        color: #0ea5e9;
    }

    .text-purple {
        color: #8b5cf6;
    }

    /* Khung biểu đồ tăng trưởng doanh thu */
    .main-chart-wrapper {
        background: #ffffff;
        padding: 35px;
        border-radius: 28px;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.03);
        border: 1px solid rgba(226, 232, 240, 0.8);
        position: relative;
        overflow: hidden;
    }

    .chart-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 25px;
    }

    .dashboard-year-filter {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-shrink: 0;
        padding: 8px 10px 8px 14px;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        background: #f8fafc;
    }

    .dashboard-year-filter label {
        color: #64748b;
        font-size: 13px;
        font-weight: 700;
    }

    .dashboard-year-input {
        width: 92px;
        height: 36px;
        padding: 0 10px;
        border: 1px solid #cbd5e1;
        border-radius: 9px;
        background: #fff;
        color: #1e293b;
        font: inherit;
        font-size: 14px;
        font-weight: 700;
        outline: none;
        transition: border-color .2s ease, box-shadow .2s ease;
    }

    .dashboard-year-input:focus {
        border-color: #0d9488;
        box-shadow: 0 0 0 3px rgba(13, 148, 136, .14);
    }

    .dashboard-year-submit {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        min-width: 40px;
        height: 36px;
        padding: 0 11px;
        border: 0;
        border-radius: 9px;
        background: #0d9488;
        color: #fff;
        font: inherit;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        transition: background .2s ease, transform .2s ease, box-shadow .2s ease;
    }

    .dashboard-year-submit:hover {
        background: #0f766e;
        box-shadow: 0 4px 12px rgba(13, 148, 136, .22);
        transform: translateY(-1px);
    }

    .dashboard-year-submit:focus-visible {
        outline: 3px solid rgba(13, 148, 136, .3);
        outline-offset: 2px;
    }

    .chart-title h3 {
        font-size: 20px;
        font-weight: 850;
        color: #1e293b;
        margin: 0;
    }

    .chart-title p {
        color: #94a3b8;
        font-size: 13.5px;
        margin-top: 4px;
        margin-bottom: 0;
    }

    .chart-legend {
        display: flex;
        gap: 20px;
    }

    .legend-item {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 12.5px;
        font-weight: 700;
        color: #64748b;
    }

    .dot-legend {
        width: 10px;
        height: 10px;
        border-radius: 50%;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(20px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>

<div class="db-container">

    <!-- ================= LƯỚI 6 THẺ THỐNG KÊ TỔNG QUAN ================= -->
    <div class="stats-grid-6">
        <!-- 1. Tổng Doanh Thu Tour -->
        <div class="stat-card-v5" style="border-left: 4px solid #0d9488;">
            <span class="card-label-v5">Doanh Thu Tour</span>
            <div class="card-value-v5 text-teal"><?= number_format($totalRevenue ?? 0, 0, ',', '.') ?>đ</div>
            <div class="card-meta-v5 text-teal"><i class="fas fa-wallet"></i> Tiền thực thu từ khách</div>
        </div>

        <!-- 2. Tổng Lượt Đặt Tour -->
        <div class="stat-card-v5" style="border-left: 4px solid #0ea5e9;">
            <span class="card-label-v5">Đơn Hàng Đặt Tour</span>
            <div class="card-value-v5 text-blue"><?= number_format($totalBookings ?? 0) ?> đơn</div>
            <div class="card-meta-v5 text-blue"><i class="fas fa-shopping-cart"></i> Đơn chưa bị hủy</div>
        </div>

        <!-- 3. Tổng Hành Khách -->
        <div class="stat-card-v5" style="border-left: 4px solid #8b5cf6;">
            <span class="card-label-v5">Tổng Hành Khách</span>
            <div class="card-value-v5 text-purple"><?= number_format($totalPassengers ?? 0) ?> người</div>
            <div class="card-meta-v5 text-purple"><i class="fas fa-users"></i> Khách tham gia tour</div>
        </div>

        <!-- 4. Gói Tour Đang Bán -->
        <div class="stat-card-v5">
            <span class="card-label-v5">Gói Tour Hiện Có</span>
            <div class="card-value-v5"><?= number_format($totalToursCount ?? 0) ?> tour</div>
            <div class="card-meta-v5" style="color: #10b981;"><i class="fas fa-map-marked-alt"></i> Đang mở bán</div>
        </div>

        <!-- 5. Bài Viết Hỏi Đáp Cộng Đồng -->
        <div class="stat-card-v5">
            <span class="card-label-v5">Bài Viết Cộng Đồng</span>
            <div class="card-value-v5"><?= $totalPosts ?? 0 ?> bài</div>
            <div class="card-meta-v5" style="color: #6366f1;"><i class="fas fa-comments"></i> Chia sẻ kinh nghiệm</div>
        </div>

        <!-- 6. Thành Viên Đăng Ký -->
        <div class="stat-card-v5">
            <span class="card-label-v5">Thành Viên Sàn</span>
            <div class="card-value-v5"><?= $totalUsers ?? 0 ?> tài khoản</div>
            <div class="card-meta-v5" style="color: #f97316;"><i class="fas fa-user-check"></i> Khách hàng đã đăng ký</div>
        </div>
    </div>

    <!-- ================= BIỂU ĐỒ TĂNG TRƯỞNG DOANH THU NĂM ================= -->
    <div class="main-chart-wrapper">
        <div class="chart-header">
            <div class="chart-title">
                <h3>Biểu Đồ Tăng Trưởng Doanh Thu Năm <?= $year ?></h3>
                <p>Thống kê xu hướng doanh thu đặt tour trực tuyến qua các tháng (Đơn vị: Triệu VNĐ)</p>
            </div>
            <form action="/admin/dashboard" method="GET" class="dashboard-year-filter">
                <label for="dashboard-year">Năm</label>
                <input id="dashboard-year" name="year" type="number" min="2000" max="<?= (int)date('Y') + 1 ?>" value="<?= (int)$year ?>" class="dashboard-year-input">
                <button type="submit" class="dashboard-year-submit" aria-label="Lọc theo năm">
                    <i class="fas fa-filter" aria-hidden="true"></i>
                    <span>Lọc</span>
                </button>
            </form>
        </div>

        <div style="height: 380px; position: relative;">
            <canvas id="luxChart"></canvas>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('luxChart').getContext('2d');

    // Gradient màu xanh ngọc thương mại điện tử
    const fillGradient = ctx.createLinearGradient(0, 0, 0, 400);
    fillGradient.addColorStop(0, 'rgba(13, 148, 136, 0.25)');
    fillGradient.addColorStop(0.5, 'rgba(13, 148, 136, 0.08)');
    fillGradient.addColorStop(1, 'rgba(13, 148, 136, 0)');

    const revenueData = [<?= $revenueJsData ?>];

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Tháng 1', 'Tháng 2', 'Tháng 3', 'Tháng 4', 'Tháng 5', 'Tháng 6', 'Tháng 7', 'Tháng 8', 'Tháng 9', 'Tháng 10', 'Tháng 11', 'Tháng 12'],
            datasets: [{
                label: 'Doanh thu (Triệu VNĐ)',
                data: revenueData,
                borderColor: '#0d9488',
                borderWidth: 4,
                pointBackgroundColor: '#fff',
                pointBorderColor: '#0d9488',
                pointBorderWidth: 3,
                pointRadius: 4,
                pointHoverRadius: 8,
                pointHoverBorderWidth: 4,
                tension: 0.45,
                fill: true,
                backgroundColor: fillGradient,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    backgroundColor: '#1e293b',
                    padding: 12,
                    titleFont: {
                        size: 14,
                        weight: 'bold'
                    },
                    bodyFont: {
                        size: 13
                    },
                    displayColors: false,
                    cornerRadius: 10,
                    intersect: false,
                    callbacks: {
                        label: function(context) {
                            return 'Doanh thu: ' + context.parsed.y + ' Triệu VNĐ';
                        }
                    }
                }
            },
            scales: {
                x: {
                    grid: {
                        display: false
                    },
                    ticks: {
                        color: '#94a3b8',
                        font: {
                            size: 12,
                            weight: '600'
                        }
                    }
                },
                y: {
                    beginAtZero: true,
                    grid: {
                        color: 'rgba(241, 245, 249, 1)',
                        drawBorder: false
                    },
                    ticks: {
                        color: '#94a3b8',
                        font: {
                            size: 12
                        },
                        stepSize: 15,
                        padding: 10,
                        callback: function(value) {
                            return value + ' Tr';
                        }
                    }
                }
            },
            interaction: {
                mode: 'index',
                intersect: false,
            }
        }
    });
</script>