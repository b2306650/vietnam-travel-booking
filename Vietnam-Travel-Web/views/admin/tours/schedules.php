<style>
    .schedule-wrapper {
        background: #fff;
        border-radius: 24px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.03);
        border: 1px solid rgba(226, 232, 240, 0.8);
        overflow: hidden;
    }

    .schedule-header {
        padding: 30px;
        border-bottom: 1px solid #f1f5f9;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .form-create-schedule {
        background: #f8fafc;
        border-radius: 18px;
        padding: 25px;
        margin: 25px 30px;
        border: 1px solid #e2e8f0;
    }

    .table-schedule {
        width: 100%;
        border-collapse: collapse;
    }

    .table-schedule thead {
        background: #f1f5f9;
    }

    .table-schedule th {
        padding: 16px 20px;
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: #64748b;
        font-weight: 800;
        text-align: left;
    }

    .table-schedule td {
        padding: 20px;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
        font-size: 13.5px;
    }

    .badge-status {
        padding: 5px 12px;
        border-radius: 50px;
        font-size: 11px;
        font-weight: 700;
        display: inline-flex;
        white-space: nowrap;
        align-items: center;
    }

    .badge-con-cho {
        background: #ecfdf5;
        color: #10b981;
    }

    .badge-het-cho {
        background: #fef2f2;
        color: #ef4444;
    }

    .badge-da-huy {
        background: #f1f5f9;
        color: #64748b;
    }

    /* Trạng thái phân công HDV */
    .badge-assign-pending {
        background: #fef9c3;
        color: #854d0e;
        border: 1px solid #fde047;
    }

    .badge-assign-accepted {
        background: #dcfce7;
        color: #166534;
        border: 1px solid #86efac;
    }

    .badge-assign-rejected {
        background: #fee2e2;
        color: #991b1b;
        border: 1px solid #fca5a5;
    }

    .warning-box-danger {
        background: #fff1f2;
        color: #e11d48;
        padding: 6px 12px;
        border-radius: 8px;
        font-size: 11.5px;
        font-weight: 700;
        border: 1px solid #fecdd3;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        margin-top: 6px;
    }

    .btn-cancel-tour {
        background: #f43f5e;
        color: white;
        border: none;
        padding: 8px 14px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        transition: 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        white-space: nowrap;
    }

    .btn-cancel-tour:hover {
        background: #e11d48;
        transform: translateY(-2px);
    }
</style>

<div class="schedule-wrapper">
    <div class="schedule-header">
        <div>
            <span style="display:inline-block; background:#f0fdfa; color:#0d9488; padding:4px 12px; border-radius:50px; font-size:11px; font-weight:700; margin-bottom:6px;">
                Mã Tour: #<?= htmlspecialchars($tour['matour'] ?? $tour['MaTour']) ?>
            </span>
            <h3 style="font-size: 20px; font-weight: 800; color: #0f172a; margin: 0;">
                Giám sát Đợt Khởi Hành &amp; Phân Công Hướng Dẫn Viên
            </h3>
            <p style="font-size: 13.5px; color: #64748b; margin: 4px 0 0 0;">
                Tour: <strong><?= htmlspecialchars($tour['tentour'] ?? $tour['TenTour']) ?></strong>
            </p>
        </div>
        <a href="/admin/tours" class="btn btn-outline-secondary rounded-pill px-4 fw-bold" style="font-size: 13px;">
            ← Quay lại danh sách Tour
        </a>
    </div>

    <?php if (($_GET['success'] ?? '') === 'assignment_updated'): ?>
        <div class="alert alert-success mx-4 mt-4 mb-0">Đã cập nhật phân công. Hướng dẫn viên mới cần xác nhận lại lịch trình.</div>
    <?php elseif (($_GET['error'] ?? '') === 'invalid_guide'): ?>
        <div class="alert alert-danger mx-4 mt-4 mb-0">Hướng dẫn viên được chọn không hợp lệ.</div>
    <?php elseif (($_GET['error'] ?? '') === 'schedule_closed'): ?>
        <div class="alert alert-warning mx-4 mt-4 mb-0">Không thể đổi phân công cho đợt đã hủy hoặc đã hoàn thành.</div>
    <?php endif; ?>

    <!-- FORM THÊM ĐỢT KHỞI HÀNH MỚI + PHÂN CÔNG HƯỚNG DẪN VIÊN -->
    <div class="form-create-schedule">
        <h5 style="font-weight: 800; color: #0f172a; margin-bottom: 15px; font-size: 15px;">
            <i class="fas fa-plus-circle text-teal" style="color: #0d9488;"></i> Mở bán đợt khởi hành mới &amp; Phân công dẫn đoàn
        </h5>

        <form action="/admin/tours/schedules/store/<?= htmlspecialchars($tour['matour'] ?? $tour['MaTour']) ?>" method="POST"> <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token ?? '', ENT_QUOTES, 'UTF-8') ?>">

            <div class="row">
                <div class="col-md-3 mb-3">
                    <label style="font-size: 12px; font-weight: 700; color: #475569; margin-bottom: 4px;">Ngày khởi hành (Đi) *</label>
                    <input type="date" name="start_date" class="form-control" required style="border-radius: 10px; font-size: 13px;">
                </div>
                <div class="col-md-3 mb-3">
                    <label style="font-size: 12px; font-weight: 700; color: #475569; margin-bottom: 4px;">Ngày kết thúc (Về) *</label>
                    <input type="date" name="end_date" class="form-control" required style="border-radius: 10px; font-size: 13px;">
                </div>
                <div class="col-md-2 mb-3">
                    <label style="font-size: 12px; font-weight: 700; color: #475569; margin-bottom: 4px;">Số chỗ mở bán *</label>
                    <input type="number" name="seats" class="form-control" value="30" min="1" required style="border-radius: 10px; font-size: 13px;">
                </div>
                <div class="col-md-2 mb-3">
                    <label style="font-size: 12px; font-weight: 700; color: #475569; margin-bottom: 4px;">Giá người lớn (VND) *</label>
                    <input type="number" name="adult_price" class="form-control" placeholder="VD: 3500000" required style="border-radius: 10px; font-size: 13px;">
                </div>
                <div class="col-md-2 mb-3">
                    <label style="font-size: 12px; font-weight: 700; color: #475569; margin-bottom: 4px;">Giá trẻ em (VND) *</label>
                    <input type="number" name="child_price" class="form-control" placeholder="VD: 2450000" required style="border-radius: 10px; font-size: 13px;">
                </div>

                <!-- Ô CHỌN HƯỚNG DẪN VIÊN -->
                <div class="col-md-6 mb-3">
                    <label style="font-size: 12px; font-weight: 700; color: #0d9488; margin-bottom: 4px;">
                        <i class="fas fa-user-tie me-1"></i> Phân công Hướng dẫn viên dẫn đoàn
                    </label>
                    <select name="tour_guide" class="form-select" style="border-radius: 10px; font-size: 13px;">
                        <option value="">-- Chưa phân công (Chọn sau) --</option>
                        <?php if (!empty($guides)): ?>
                            <?php foreach ($guides as $g):
                                $gId = $g['manhanvien'] ?? $g['MaNhanVien'];
                                $gName = $g['hoten'] ?? $g['HoTen'];
                                $gPhone = $g['sodienthoai'] ?? $g['SoDienThoai'];
                            ?>
                                <option value="<?= htmlspecialchars($gId) ?>">
                                    <?= htmlspecialchars($gName) ?> (SĐT: <?= htmlspecialchars($gPhone) ?>)
                                </option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                    <small class="text-muted" style="font-size: 11px;">Hướng dẫn viên sẽ nhận được thông báo để xác nhận "Đồng ý" hoặc "Từ chối".</small>
                </div>
            </div>

            <div style="text-align: right;">
                <button type="submit" class="btn btn-success px-4 fw-bold" style="background: #0d9488; border: none; border-radius: 50px; font-size: 13px;">
                    <i class="fas fa-calendar-check me-1"></i> Lưu &amp; Mở Bán Đợt Này
                </button>
            </div>
        </form>
    </div>

    <!-- BẢNG LỊCH TRÌNH -->
    <div style="overflow-x: auto;">
        <table class="table-schedule">
            <thead>
                <tr>
                    <th style="width: 70px;">Mã Đợt</th>
                    <th>Thời gian &amp; Đếm ngược</th>
                    <th>Hướng dẫn viên &amp; Phân công</th>
                    <th>Tình trạng gom khách</th>
                    <th>Giá (NL / TE)</th>
                    <th style="text-align: right;">Doanh thu đợt</th>
                    <th>Trạng thái</th>
                    <th style="text-align: right;">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($schedules)): ?>
                    <?php foreach ($schedules as $s):
                        $stt = $s['trangthai'] ?? $s['TrangThai'] ?? 'CON_CHO';
                        $ngayDiStr = $s['ngaydi'] ?? $s['NgayDi'];
                        $ngayVeStr = $s['ngayve'] ?? $s['NgayVe'];
                        $soChoConLai = (int)($s['sochotrong'] ?? $s['SoChoTrong']);
                        $daDatKhach = (int)($s['sokhachdadat'] ?? $s['SoKhachDaDat'] ?? 0);
                        $today = new DateTimeImmutable('today');
                        $startDate = new DateTimeImmutable((string)$ngayDiStr);
                        $endDate = new DateTimeImmutable((string)$ngayVeStr);
                        $daysUntilStart = (int)$today->diff($startDate)->format('%r%a');
                        $daysSinceEnd = (int)$endDate->diff($today)->format('%r%a');
                        $normalizedStatus = strtoupper(trim((string)$stt));
                        $isCancelled = $normalizedStatus === 'DA_HUY';
                        $isCompleted = $normalizedStatus === 'HOAN_THANH' || (!$isCancelled && $endDate < $today);
                        $isInProgress = !$isCancelled && !$isCompleted && (
                            $normalizedStatus === 'DANG_DI' || ($startDate <= $today && $endDate >= $today)
                        );
                        $isReassignable = !$isCancelled && !$isCompleted;
                        $doanhThuDot = (float)($s['doanhthudot'] ?? $s['DoanhThuDot'] ?? 0);

                        $tenHDV = $s['TenHuongDanVien'] ?? $s['tenhuongdanvien'] ?? null;
                        $ttPhanCong = $s['trangthaiphancong'] ?? $s['TrangThaiPhanCong'] ?? null;
                        $lyDoTuChoi = $s['lydotuchoi'] ?? $s['LyDoTuChoi'] ?? null;
                        $currentGuideId = $s['mahuongdanvien'] ?? $s['MaHuongDanVien'] ?? '';
                    ?>
                        <tr>
                            <td style="font-weight: 800; color: #0d9488;">#<?= htmlspecialchars($s['malichtrinh'] ?? $s['MaLichTrinh']) ?></td>

                            <!-- THỜI GIAN -->
                            <td>
                                <div style="font-weight: 700; color: #0f172a;">
                                    <i class="far fa-calendar-alt text-teal"></i> <?= date('d/m/Y', strtotime($ngayDiStr)) ?> &rarr; <?= date('d/m/Y', strtotime($ngayVeStr)) ?>
                                </div>
                                <?php if ($isCancelled): ?>
                                    <span style="font-size: 11.5px; color: #64748b;">Đợt khởi hành đã hủy</span>
                                <?php elseif ($isCompleted): ?>
                                    <span style="font-size: 11.5px; color: #0284c7;">
                                        Đã hoàn thành<?= $daysSinceEnd > 0 ? ' (' . $daysSinceEnd . ' ngày trước)' : '' ?>
                                    </span>
                                <?php elseif ($daysUntilStart === 0): ?>
                                    <span style="font-size: 11.5px; color: #10b981; font-weight: 800;">
                                        🚀 KHỞI HÀNH HÔM NAY!
                                    </span>
                                <?php elseif ($isInProgress): ?>
                                    <span style="font-size: 11.5px; color: #10b981; font-weight: 700;">
                                        <i class="fas fa-route"></i> Đang diễn ra
                                    </span>
                                <?php elseif ($daysUntilStart > 0): ?>
                                    <span style="font-size: 11.5px; color: #0284c7; font-weight: 600;">
                                        <i class="far fa-clock"></i> Khởi hành sau <?= $daysUntilStart ?> ngày
                                    </span>
                                <?php endif; ?>
                            </td>

                            <!-- HƯỚNG DẪN VIÊN & PHÂN CÔNG (ĐÃ SỬA LUÔN HIỂN THỊ TÊN HDV KỂ CẢ KHI HOÀN THÀNH) -->
                            <td>
                                <?php if (!empty($tenHDV)): ?>
                                    <div style="font-weight: 700; color: #1e293b; margin-bottom: 4px;">
                                        <i class="fas fa-user-check text-success me-1"></i> <?= htmlspecialchars($tenHDV) ?>
                                        <?php if (!empty($s['SdtHuongDanVien'] ?? $s['sdthuongdanvien'] ?? '')): ?>
                                            <span style="font-size: 11.5px; color: #64748b; font-weight: normal;">(<?= htmlspecialchars($s['SdtHuongDanVien'] ?? $s['sdthuongdanvien']) ?>)</span>
                                        <?php endif; ?>
                                    </div>
                                <?php endif; ?>

                                <div style="margin-top: 4px;">
                                    <?php if ($isCancelled): ?>
                                        <span class="badge-status badge-da-huy">Đợt đã hủy</span>
                                    <?php elseif ($isCompleted): ?>
                                        <span class="badge-status" style="background: #e0f2fe; color: #0284c7;">
                                            <i class="fas fa-flag-checkered me-1"></i> Đã hoàn thành
                                        </span>
                                    <?php elseif (!empty($tenHDV) && strtoupper(trim((string)$ttPhanCong)) === 'DA_DONG_Y'): ?>
                                        <span class="badge-status badge-assign-accepted">
                                            <i class="fas fa-check-circle me-1"></i> Đã nhận tour
                                        </span>
                                    <?php elseif (!empty($tenHDV) && strtoupper(trim((string)$ttPhanCong)) === 'TU_CHOI'): ?>
                                        <span class="badge-status badge-assign-rejected" title="Lý do: <?= htmlspecialchars($lyDoTuChoi ?? 'Bận lịch') ?>">
                                            <i class="fas fa-times-circle me-1"></i> Từ chối
                                        </span>
                                        <?php if (!empty($lyDoTuChoi)): ?>
                                            <div style="font-size: 11px; color: #dc2626; margin-top: 2px;">
                                                Lý do: <?= htmlspecialchars($lyDoTuChoi) ?>
                                            </div>
                                        <?php endif; ?>
                                    <?php elseif (!empty($tenHDV)): ?>
                                        <span class="badge-status badge-assign-pending">
                                            <i class="fas fa-hourglass-half me-1"></i> Chờ HDV duyệt
                                        </span>
                                    <?php else: ?>
                                        <span style="font-size: 12px; color: #94a3b8; font-style: italic;">
                                            <i class="fas fa-exclamation-circle text-warning me-1"></i> Chưa phân công
                                        </span>
                                    <?php endif; ?>
                                </div>

                                <?php if ($isReassignable): ?>
                                    <form action="/admin/tours/schedules/assign/<?= rawurlencode(trim($s['malichtrinh'] ?? $s['MaLichTrinh'])) ?>" method="POST" class="mt-2 d-flex gap-2">
                                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token ?? '', ENT_QUOTES, 'UTF-8') ?>">
                                        <select name="tour_guide" class="form-select form-select-sm" aria-label="Phân công hoặc đổi hướng dẫn viên">
                                            <option value="">-- Chưa phân công --</option>
                                            <?php foreach ($guides as $g):
                                                $gId = $g['manhanvien'] ?? $g['MaNhanVien'];
                                                $gName = $g['hoten'] ?? $g['HoTen'];
                                            ?>
                                                <option value="<?= htmlspecialchars($gId, ENT_QUOTES, 'UTF-8') ?>" <?= (string)$currentGuideId === (string)$gId ? 'selected' : '' ?>>
                                                    <?= htmlspecialchars($gName, ENT_QUOTES, 'UTF-8') ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                        <button type="submit" class="btn btn-sm btn-outline-success" title="Lưu phân công">
                                            <i class="fas fa-user-pen"></i>
                                        </button>
                                    </form>
                                <?php endif; ?>
                            </td>

                            <!-- TIẾN ĐỘ KHÁCH -->
                            <td>
                                <div style="font-weight: 700; color: #1e293b; font-size: 13px; margin-bottom: 6px;">
                                    <?= $daDatKhach ?> khách đã đặt (Còn <?= $soChoConLai ?> chỗ)
                                </div>
                                <?php if ($daDatKhach > 0): ?>
                                    <a href="/admin/tours/schedules/passengers/<?= rawurlencode(trim($s['malichtrinh'] ?? $s['MaLichTrinh'])) ?>" class="btn btn-sm btn-outline-info rounded-pill px-3 fw-bold" style="font-size: 11.5px; border-color: #0284c7; color: #0284c7;">
                                        <i class="fas fa-users me-1"></i> Xem danh sách khách
                                    </a>
                                <?php endif; ?>
                                <?php if (!$isCancelled && !$isCompleted && $daysUntilStart >= 0 && $daysUntilStart <= 1 && $daDatKhach < 10): ?>
                                    <div>
                                        <span class="warning-box-danger">
                                            <i class="fas fa-exclamation-triangle"></i> Cảnh báo: Chưa đủ 10 khách!
                                        </span>
                                    </div>
                                <?php endif; ?>
                            </td>

                            <!-- GIÁ VÉ -->
                            <td style="font-size: 13px;">
                                <div style="font-weight: 700; color: #f43f5e;">
                                    <?= number_format((float)($s['gianguoilon'] ?? $s['GiaNguoiLon']), 0, ',', '.') ?>đ
                                </div>
                                <div style="font-size: 11.5px; color: #64748b;">
                                    TE: <?= number_format((float)($s['giatreem'] ?? $s['GiaTreEm']), 0, ',', '.') ?>đ
                                </div>
                            </td>

                            <!-- DOANH THU -->
                            <td style="text-align: right;">
                                <span style="font-weight: 850; font-size: 15px; color: <?= ($doanhThuDot > 0) ? '#0d9488' : '#94a3b8' ?>;">
                                    <?= number_format($doanhThuDot, 0, ',', '.') ?>đ
                                </span>
                            </td>

                            <!-- TRẠNG THÁI TOUR -->
                            <td>
                                <?php
                                if ($isCancelled):
                                ?>
                                    <span class="badge-status badge-da-huy">Đã hủy</span>
                                <?php elseif ($isCompleted): ?>
                                    <span class="badge-status" style="background: #e0f2fe; color: #0284c7;">Đã hoàn thành</span>
                                <?php elseif ($isInProgress): ?>
                                    <span class="badge-status" style="background: #dcfce7; color: #166534;">Đang diễn ra</span>
                                <?php elseif ($soChoConLai <= 0): ?>
                                    <span class="badge-status badge-het-cho">Hết chỗ</span>
                                <?php else: ?>
                                    <span class="badge-status badge-con-cho">Mở bán</span>
                                <?php endif; ?>
                            </td>

                            <!-- THAO TÁC HỦY TOUR -->
                            <td style="text-align: right;">
                                <?php if (!$isCancelled && !$isCompleted && !$isInProgress && $daysUntilStart > 0): ?>
                                    <!-- Tour sắp tới: HIỆN NÚT HỦY CHUYẾN -->
                                    <form action="/admin/tours/schedules/cancel/<?= htmlspecialchars($s['malichtrinh'] ?? $s['MaLichTrinh']) ?>" method="POST" onsubmit="return confirm('CẢNH BÁO: Hủy đợt tour này sẽ ghi nhận yêu cầu hoàn 100% cho khách đã thanh toán và tặng voucher đền bù. Nhân viên cần chuyển tiền hoàn rồi xác nhận trong Quản lý đơn. Xác nhận hủy?');">
                                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token ?? '', ENT_QUOTES, 'UTF-8') ?>">
                                        <button type="submit" class="btn-cancel-tour" title="Hủy đợt tour">
                                            <i class="fas fa-times-circle"></i> Hủy chuyến
                                        </button>
                                    </form>
                                <?php elseif ($isInProgress): ?>
                                    <!-- Tour đang diễn ra: KHÔNG CHO HỦY, HIỆN CHỮ ĐANG PHỤC VỤ -->
                                    <span style="font-size: 11.5px; color: #10b981; font-weight: 700; background: #ecfdf5; padding: 4px 10px; border-radius: 50px;">
                                        <i class="fas fa-shield-alt"></i> Đang phục vụ
                                    </span>
                                <?php else: ?>
                                    <!-- Tour đã hoàn thành hoặc đã hủy -->
                                    <span style="font-size: 11.5px; color: #94a3b8; font-style: italic;">Đã đóng</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="8" style="text-align: center; padding: 40px; color: #94a3b8;">
                            Tour này chưa có đợt khởi hành nào. Hãy nhập thông tin ở khung trên để mở bán đợt đầu tiên!
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>