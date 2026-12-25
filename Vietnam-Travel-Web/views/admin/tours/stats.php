<style>
    .stats-container-v5 {
        background: #fff;
        border-radius: 24px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.03);
        border: 1px solid rgba(226, 232, 240, 0.8);
        overflow: hidden;
    }

    .stats-header-v5 {
        padding: 30px;
        border-bottom: 1px solid #f1f5f9;
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: #fff;
    }

    .filter-bar-v5 {
        padding: 20px 30px;
        background: #f8fafc;
        border-bottom: 1px solid #f1f5f9;
        display: flex;
        gap: 15px;
        align-items: center;
        flex-wrap: wrap;
    }

    .input-v5 {
        background: #fff;
        border: 1px solid #e2e8f0;
        padding: 10px 18px;
        border-radius: 50px;
        font-size: 13.5px;
        outline: none;
        transition: 0.3s;
    }

    .btn-filter-v5 {
        background: #0d9488;
        color: white;
        border: none;
        padding: 10px 22px;
        border-radius: 50px;
        font-weight: 700;
        font-size: 13px;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .table-v5 {
        width: 100%;
        border-collapse: collapse;
    }

    .table-v5 thead {
        background: #f8fafc;
    }

    .table-v5 th {
        padding: 18px 25px;
        text-align: left;
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: #94a3b8;
        font-weight: 800;
    }

    .table-v5 tr {
        border-bottom: 1px solid #f1f5f9;
    }

    .table-v5 td {
        padding: 20px 25px;
        vertical-align: middle;
        font-size: 14px;
    }
</style>

<div class="stats-container-v5">
    <div class="stats-header-v5">
        <div>
            <h3 style="font-size: 20px; font-weight: 800; color: #0f172a; margin: 0 0 4px 0;">Báo Cáo Hiệu Quả Từng Tour</h3>
            <p style="font-size: 13px; color: #64748b; margin: 0;">Thống kê chi tiết số lượt đặt, lượng khách, điểm đánh giá sao và doanh thu của từng gói tour.</p>
        </div>
        <button onclick="window.print()" class="input-v5" style="cursor: pointer; font-weight: 700; color: #475569;">
            <i class="fas fa-print me-1"></i> Xuất Báo Cáo
        </button>
    </div>

    <!-- Thanh Lọc & Tìm kiếm -->
    <form action="/admin/tours/stats" method="GET" class="filter-bar-v5">
        <input type="text" name="tour_keyword" class="input-v5" style="flex: 1; min-width: 250px;" placeholder="Tìm theo tên tour hoặc điểm đến..." value="<?= htmlspecialchars($keyword ?? '') ?>">

        <select name="sort_by" class="input-v5" style="min-width: 240px; cursor: pointer;">
            <option value="revenue_desc" <?= (($sortBy ?? '') === 'revenue_desc') ? 'selected' : '' ?>>💰 Doanh thu cao nhất → Ít nhất</option>
            <option value="revenue_asc" <?= (($sortBy ?? '') === 'revenue_asc') ? 'selected' : '' ?>>📉 Doanh thu ít nhất → Cao nhất</option>
            <option value="booked_desc" <?= (($sortBy ?? '') === 'booked_desc') ? 'selected' : '' ?>>🔥 Được đặt nhiều nhất</option>
            <option value="booked_asc" <?= (($sortBy ?? '') === 'booked_asc') ? 'selected' : '' ?>>💤 Được đặt ít nhất</option>
        </select>

        <button type="submit" class="btn-filter-v5">
            <i class="fas fa-filter"></i> Lọc Dữ Liệu
        </button>
    </form>

    <div style="overflow-x: auto;">
        <table class="table-v5">
            <thead>
                <tr>
                    <th style="width: 70px;">Mã Tour</th>
                    <th style="width: 30%;">Tên Gói Tour</th>
                    <th style="width: 15%;">Điểm Đến</th>
                    <th style="width: 10%; text-align: center;">Lượt Đặt</th>
                    <th style="width: 10%; text-align: center;">Số Khách</th>
                    <th style="width: 15%; text-align: center;">Đánh Giá Sao</th>
                    <th style="width: 15%; text-align: right;">Doanh Thu</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($tourStats)): ?>
                    <?php foreach ($tourStats as $t):
                        $tId = $t['matour'] ?? $t['MaTour'] ?? '';
                        $title = $t['tentour'] ?? $t['TenTour'] ?? '';
                        $destination = $t['diemden'] ?? $t['DiemDen'] ?? '';
                        $totalBooked = (int)($t['total_booked'] ?? 0);
                        $totalPassengers = (int)($t['total_passengers'] ?? 0);
                        $tourRevenue = (float)($t['tour_revenue'] ?? 0);
                        $avgRating = (float)($t['avg_rating'] ?? 0);
                        $totalReviews = (int)($t['total_reviews'] ?? 0);
                    ?>
                        <tr>
                            <td style="font-weight: 800; color: #0d9488;">#<?= htmlspecialchars($tId) ?></td>

                            <td>
                                <strong style="color: #0f172a; font-size: 14.5px;"><?= htmlspecialchars($title) ?></strong>
                            </td>

                            <td style="color: #64748b; font-weight: 600;">
                                <i class="fas fa-map-marker-alt text-danger me-1"></i> <?= htmlspecialchars($destination) ?>
                            </td>

                            <td style="text-align: center;">
                                <?php if ($totalBooked > 0): ?>
                                    <span style="background: #e0f2fe; color: #0284c7; padding: 4px 12px; border-radius: 50px; font-weight: 700; font-size: 12px;">
                                        <?= $totalBooked ?> lượt
                                    </span>
                                <?php else: ?>
                                    <span style="color: #94a3b8; font-size: 13px;">0</span>
                                <?php endif; ?>
                            </td>

                            <td style="text-align: center; font-weight: 700; color: #334155;">
                                <?= $totalPassengers ?> khách
                            </td>

                            <!-- HIỂN THỊ ĐIỂM ĐÁNH GIÁ SAO CÓ THỂ CLICK -->
                            <td style="text-align: center;">
                                <?php if ($totalReviews > 0): ?>
                                    <a href="/admin/tours/reviews/<?= rawurlencode($tId) ?>"
                                        style="display: inline-block; font-weight: 800; color: #f59e0b; background: #fffbeb; padding: 4px 12px; border-radius: 50px; border: 1px solid #fde68a; font-size: 12.5px; text-decoration: none; transition: 0.2s;"
                                        onmouseover="this.style.background='#fef3c7'; this.style.transform='scale(1.05)';"
                                        onmouseout="this.style.background='#fffbeb'; this.style.transform='scale(1)';"
                                        title="Bấm để xem danh sách bình luận">
                                        ★ <?= $avgRating ?> <span style="font-size: 10px; color: #64748b;">(<?= $totalReviews ?>)</span>
                                    </a>
                                <?php else: ?>
                                    <span style="color: #94a3b8; font-size: 12px; font-style: italic;">Chưa có review</span>
                                <?php endif; ?>
                            </td>

                            <td style="text-align: right;">
                                <span style="font-weight: 850; font-size: 15px; color: <?= ($tourRevenue > 0) ? '#0d9488' : '#94a3b8' ?>;">
                                    <?= number_format($tourRevenue, 0, ',', '.') ?>đ
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 60px 0; color: #94a3b8;">
                            <i class="fas fa-search fa-2x mb-2 d-block"></i>
                            Không tìm thấy dữ liệu thống kê phù hợp.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>