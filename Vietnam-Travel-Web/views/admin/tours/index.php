<style>
    .pending-container {
        background: #fff;
        border-radius: 24px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.03);
        border: 1px solid rgba(226, 232, 240, 0.8);
        overflow: hidden;
    }

    .table-v5 {
        width: 100%;
        border-collapse: collapse;
    }

    .table-v5 thead {
        background: #f8fafc;
    }

    .table-v5 th {
        padding: 20px 25px;
        text-align: left;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: #94a3b8;
        font-weight: 800;
    }

    .table-v5 tr {
        transition: all 0.3s ease;
        border-bottom: 1px solid #f1f5f9;
    }

    .table-v5 tbody tr:hover {
        background: #fcfdfe;
        box-shadow: inset 4px 0 0 #0d9488;
    }

    .table-v5 td {
        padding: 20px 15px;
        vertical-align: middle;
    }

    .post-cell {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .post-thumb {
        width: 80px;
        height: 55px;
        border-radius: 12px;
        object-fit: cover;
        background: #f1f5f9;
        border: 1px solid #e2e8f0;
    }

    .post-content-meta h4 {
        font-size: 15px;
        font-weight: 700;
        color: #1e293b;
        margin: 0 0 4px 0;
        display: -webkit-box;
        -webkit-line-clamp: 1;
        line-clamp: 1;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .action-stack {
        display: flex;
        align-items: center;
        gap: 8px;
        justify-content: flex-end;
    }

    .btn-v5 {
        height: 38px;
        border-radius: 10px;
        font-size: 12.5px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 0 14px;
        border: none;
        cursor: pointer;
        transition: 0.2s;
        text-decoration: none;
        white-space: nowrap;
    }

    .btn-v5.schedule {
        background: #0ea5e9;
        color: #fff;
        box-shadow: 0 4px 12px rgba(14, 165, 233, 0.2);
    }

    .btn-v5.schedule:hover {
        background: #0284c7;
        transform: translateY(-2px);
    }

    .btn-v5.view {
        background: #f1f5f9;
        color: #475569;
    }

    .btn-v5.view:hover {
        background: #e2e8f0;
    }

    .btn-v5.detail {
        background: #ecfeff;
        color: #0e7490;
        padding: 0 11px;
    }

    .btn-v5.detail:hover {
        background: #cffafe;
    }

    .btn-v5.approve {
        background: #10b981;
        color: #fff;
    }

    .btn-v5.reject {
        background: #f43f5e;
        color: #fff;
    }

    .no-posts-v5 {
        padding: 80px 0;
        text-align: center;
    }

    .no-posts-v5 i {
        font-size: 50px;
        color: #cbd5e1;
        margin-bottom: 15px;
    }
</style>

<div class="pending-container">
    <?php if (($_GET['success'] ?? '') === 'updated'): ?>
        <div class="alert alert-success m-3 mb-0">Đã cập nhật thông tin tour.</div>
        <?php if (($_GET['warning'] ?? '') === 'price_not_updated'): ?>
            <div class="alert alert-warning m-3 mb-0">Thông tin tour đã lưu, nhưng giá chưa thay đổi vì đợt khởi hành đã có đơn đặt hoặc không còn hợp lệ.</div>
        <?php endif; ?>
    <?php elseif (($_GET['success'] ?? '') === 'created'): ?>
        <div class="alert alert-success m-3 mb-0">Đã thêm tour mới.</div>
    <?php elseif (($_GET['success'] ?? '') === 'status_updated'): ?>
        <div class="alert alert-success m-3 mb-0">Đã cập nhật trạng thái tour.</div>
    <?php elseif (($_GET['error'] ?? '') === 'not_found'): ?>
        <div class="alert alert-danger m-3 mb-0">Không tìm thấy tour cần thao tác.</div>
    <?php endif; ?>

    <?php if (!empty($tours)): ?>
        <table class="table-v5">
            <thead>
                <tr>
                    <th style="width: 70px;">MÃ</th>
                    <th>Nội dung Tour</th>
                    <th>Điểm đến & Vùng</th>
                    <th>Giá người lớn</th>
                    <th>Trạng thái</th>
                    <th style="width: 390px; text-align: right;">Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($tours as $t):
                    $tId = $t['id'] ?? $t['matour'] ?? $t['MaTour'] ?? '';
                    $title = $t['title'] ?? $t['tentour'] ?? $t['TenTour'] ?? '';
                    $destination = $t['destination'] ?? $t['diemden'] ?? $t['DiemDen'] ?? '';
                    $region = $t['region'] ?? $t['vungmien'] ?? $t['VungMien'] ?? '';
                    $duration = $t['duration_days'] ?? $t['songay'] ?? $t['SoNgay'] ?? 1;
                    $basePrice = (float)($t['base_price'] ?? $t['giatien'] ?? 0);
                    $coverImage = $t['cover_image'] ?? $t['anhbia'] ?? $t['Anhbia'] ?? '';
                    $status = $t['status'] ?? $t['trangthai'] ?? $t['TrangThai'] ?? 'DANG_BAN';
                ?>
                    <tr>
                        <td style="font-weight: 800; color: #0d9488;">#<?= htmlspecialchars($tId) ?></td>

                        <!-- Nội dung Tour -->
                        <td>
                            <div class="post-cell">
                                <img src="<?= !empty($coverImage) ? htmlspecialchars($coverImage) : 'https://via.placeholder.com/150x100?text=No+Image' ?>" class="post-thumb" alt="Thumb">
                                <div class="post-content-meta">
                                    <h4><?= htmlspecialchars($title) ?></h4>
                                    <span style="font-size: 12px; color: #94a3b8;"><i class="far fa-clock"></i> Thời gian: <?= $duration ?> ngày</span>
                                </div>
                            </div>
                        </td>

                        <!-- Điểm đến -->
                        <td>
                            <div style="font-weight: 700; color: #1e293b; font-size: 14px;"><?= htmlspecialchars($destination) ?></div>
                            <span class="badge bg-light text-dark border" style="font-size: 10px;"><?= htmlspecialchars($region) ?></span>
                        </td>

                        <!-- Giá cơ bản -->
                        <td>
                            <span style="font-weight: 800; color: #f43f5e; font-size: 15px;"><?= number_format($basePrice, 0, ',', '.') ?>đ</span>
                        </td>

                        <!-- Trạng thái -->
                        <td>
                            <?php if (in_array($status, ['published', 'DANG_BAN'])): ?>
                                <span class="badge px-3 py-2 rounded-pill fw-bold" style="background: #ecfdf5; color: #10b981; font-size: 11px;">Đang hoạt động</span>
                            <?php else: ?>
                                <span class="badge px-3 py-2 rounded-pill fw-bold" style="background: #fef2f2; color: #ef4444; font-size: 11px;">Tạm ngưng</span>
                            <?php endif; ?>
                        </td>

                        <!-- CỘT HÀNH ĐỘNG: CÓ THÊM NÚT "LỊCH KHỞI HÀNH" -->
                        <td>
                            <div class="action-stack">
                                <a href="/admin/tours/detail/<?= rawurlencode((string)$tId) ?>" class="btn-v5 detail" title="Xem chi tiết tour" aria-label="Xem chi tiết tour">
                                    <i class="fas fa-eye"></i>
                                </a>

                                <!-- NÚT MỚI: QUẢN LÝ LỊCH TRÌNH & GIÁ VÉ TỪNG ĐỢT -->
                                <a href="/admin/tours/schedules/<?= rawurlencode((string)$tId) ?>" class="btn-v5 schedule" title="Quản lý các đợt khởi hành & giá vé">
                                    <i class="fas fa-calendar-alt"></i> Lịch khởi hành
                                </a>

                                <!-- NÚT SỬA TOUR -->
                                <a href="/admin/tours/edit/<?= rawurlencode((string)$tId) ?>" class="btn-v5 view" title="Chỉnh sửa tour này">
                                    <i class="fas fa-edit"></i> Sửa
                                </a>

                                <!-- NÚT TẠM NGƯNG / KÍCH HOẠT -->
                                <form action="/admin/tours/toggle/<?= rawurlencode((string)$tId) ?>" method="POST">
                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token ?? '', ENT_QUOTES, 'UTF-8') ?>">
                                    <?php if (in_array($status, ['published', 'DANG_BAN'])): ?>
                                        <button type="submit" class="btn-v5 reject" title="Tạm ngưng hoạt động tour này">
                                            <i class="fas fa-ban"></i> Tạm ngưng
                                        </button>
                                    <?php else: ?>
                                        <button type="submit" class="btn-v5 approve" title="Kích hoạt lại tour này">
                                            <i class="fas fa-check"></i> Kích hoạt
                                        </button>
                                    <?php endif; ?>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div class="no-posts-v5">
            <i class="fas fa-map-marked-alt"></i>
            <h3 style="color: #475569;">Chưa có gói tour nào.</h3>
            <p style="color: #94a3b8;">Hãy thêm các gói tour mới để khách hàng bắt đầu đặt tour.</p>
        </div>
    <?php endif; ?>
</div>