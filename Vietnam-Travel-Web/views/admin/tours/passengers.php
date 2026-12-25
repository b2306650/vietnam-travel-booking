<?php
$schId = $schedule['malichtrinh'] ?? $schedule['MaLichTrinh'] ?? '';
$tName = $schedule['tentour'] ?? $schedule['TenTour'] ?? '';
$ngayDi = $schedule['ngaydi'] ?? $schedule['NgayDi'] ?? '';
$ngayVe = $schedule['ngayve'] ?? $schedule['NgayVe'] ?? '';
$maTour = $schedule['matour'] ?? $schedule['MaTour'] ?? '';
?>

<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-dark mb-1">Danh sách khách hàng đăng ký đợt #<?= htmlspecialchars($schId) ?></h3>
            <p class="text-muted mb-0">Tour: <strong><?= htmlspecialchars($tName) ?></strong> (Khởi hành: <?= date('d/m/Y', strtotime($ngayDi)) ?> → <?= date('d/m/Y', strtotime($ngayVe)) ?>)</p>
        </div>
        <a href="/admin/tours/schedules/<?= rawurlencode($maTour) ?>" class="btn btn-outline-secondary rounded-pill px-4 fw-bold">
            ← Quay lại lịch trình
        </a>
    </div>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white">
        <div class="card-body p-4">
            <?php if (empty($passengers)): ?>
                <div class="text-center py-5 text-muted">
                    <i class="fas fa-users-slash fa-3x mb-3 text-secondary"></i>
                    <p class="mb-0">Chưa có khách hàng nào đặt chỗ trong đợt khởi hành này.</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Mã Đơn</th>
                                <th>Tên Khách Hàng</th>
                                <th>Số Điện Thoại</th>
                                <th class="text-center">Người Lớn</th>
                                <th class="text-center">Trẻ Em</th>
                                <th class="text-right">Tổng Tiền</th>
                                <th>Trạng Thái Đơn</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($passengers as $p):
                                $maDatTour = $p['madattour'] ?? $p['MaDatTour'] ?? '';
                                $tenKh = $p['TenKhachHang'] ?? $p['tenkhachhang'] ?? $p['tennguoilienhe'] ?? $p['ten'] ?? 'Khách lẻ';
                                $sdt   = $p['SoDienThoai'] ?? $p['sodienthoai'] ?? $p['sdtlienhe'] ?? 'N/A';
                                $nl = (int)($p['soluongnguoilon'] ?? $p['SoLuongNguoiLon'] ?? 0);
                                $te = (int)($p['soluongtreem'] ?? $p['SoLuongTreEm'] ?? 0);
                                $tien = (float)($p['thanhtien'] ?? $p['ThanhTien'] ?? 0);
                                $trangThaiDon = $p['trangthaidon'] ?? $p['TrangThaiDon'] ?? 'CHO_XAC_NHAN';
                            ?>
                                <tr>
                                    <td class="fw-bold text-teal" style="color: #0d9488;">#<?= htmlspecialchars($maDatTour) ?></td>
                                    <td><strong class="text-dark"><?= htmlspecialchars($tenKh) ?></strong></td>
                                    <td><?= htmlspecialchars($sdt) ?></td>
                                    <td class="text-center"><span class="badge bg-light text-dark"><?= $nl ?></span></td>
                                    <td class="text-center"><span class="badge bg-light text-dark"><?= $te ?></span></td>
                                    <td class="fw-bold text-success"><?= number_format($tien, 0, ',', '.') ?>đ</td>
                                    <td>
                                        <?php if ($trangThaiDon === 'DA_XAC_NHAN'): ?>
                                            <span class="badge bg-success">Đã xác nhận</span>
                                        <?php elseif ($trangThaiDon === 'DA_HUY'): ?>
                                            <span class="badge bg-danger">Đã hủy</span>
                                        <?php else: ?>
                                            <span class="badge bg-warning text-dark">Chờ xác nhận</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>