<?php
$tName = $tour['TenTour'] ?? $tour['tentour'] ?? 'Tour du lịch';
$tId = $tour['MaTour'] ?? $tour['matour'] ?? '';
?>

<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-dark mb-1">Đánh giá & Bình luận Tour</h3>
            <p class="text-muted mb-0">Tour: <strong><?= htmlspecialchars($tName) ?></strong> (#<?= htmlspecialchars($tId) ?>)</p>
        </div>
        <a href="/admin/tours/stats" class="btn btn-outline-secondary rounded-pill px-4 fw-bold">
            ← Quay lại báo cáo
        </a>
    </div>

    <!-- KHU VỰC THÔNG BÁO TRẠNG THÁI -->
    <?php if (($_GET['success'] ?? '') === 'replied'): ?>
        <div class="alert alert-success rounded-4 mb-4 shadow-sm">Đã gửi phản hồi đánh giá thành công!</div>
    <?php elseif (($_GET['success'] ?? '') === 'reply_deleted'): ?>
        <div class="alert alert-warning rounded-4 mb-4 shadow-sm">Đã xóa phản hồi thành công!</div>
    <?php endif; ?>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white">
        <div class="card-body p-4">
            <?php if (empty($reviews)): ?>
                <div class="text-center py-5 text-muted">
                    <i class="fas fa-comment-slash fa-3x mb-3 text-secondary"></i>
                    <p class="mb-0">Tour này hiện chưa có đánh giá hoặc bình luận nào từ khách hàng.</p>
                </div>
            <?php else: ?>
                <div class="list-group list-group-flush">
                    <?php foreach ($reviews as $rev):
                        $reviewId = $rev['MaDanhGia'] ?? $rev['madanhgia'] ?? '';
                        $customerName = $rev['TenKhachHang'] ?? $rev['ten'] ?? $rev['hoten'] ?? 'Khách hàng';
                        $reviewDate = $rev['NgayDanhGia'] ?? $rev['ngaydanhgia'] ?? '';
                        $stars = (int)($rev['SoSao'] ?? $rev['sosao'] ?? $rev['so_sao'] ?? 5);
                        $comment = $rev['BinhLuan'] ?? $rev['binhluan'] ?? $rev['noidung'] ?? 'Không có nội dung bình luận.';
                        $adminReply = $rev['PhanHoi'] ?? $rev['phanhoi'] ?? '';
                    ?>
                        <div class="list-group-item px-0 py-4 border-bottom">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <h6 class="fw-bold mb-0 text-dark">
                                    <i class="fas fa-user-circle me-1" style="color: #0d9488;"></i>
                                    <?= htmlspecialchars($customerName) ?>
                                </h6>
                                <span class="text-muted small">
                                    <i class="far fa-clock me-1"></i> <?= htmlspecialchars($reviewDate) ?>
                                </span>
                            </div>
                            <div class="mb-2 text-warning">
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <i class="fas fa-star <?= $i <= $stars ? '' : 'text-secondary opacity-25' ?>"></i>
                                <?php endfor; ?>
                                <span class="ms-2 badge bg-light text-dark fw-bold"><?= $stars ?>/5 sao</span>
                            </div>
                            <p class="mb-3 text-secondary" style="font-size: 14.5px;">
                                "<?= nl2br(htmlspecialchars($comment)) ?>"
                            </p>

                            <!-- KHU VỰC HIỂN THỊ HOẶC NHẬP PHẢN HỒI CỦA ADMIN -->
                            <?php if (!empty($adminReply)): ?>
                                <div class="p-3 rounded-4 bg-light border ms-4 mt-2 position-relative">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <div>
                                            <span class="badge text-white me-2" style="background: #0d9488;">Quản trị viên (Admin)</span>
                                            <span class="text-muted small">Phản hồi chính thức</span>
                                        </div>
                                        <!-- NÚT XÓA PHẢN HỒI -->
                                        <form action="/admin/tours/reviews/delete-reply" method="POST" onsubmit="return confirm('Bạn có chắc chắn muốn xóa phản hồi này không?');" class="d-inline">
                                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token ?? '', ENT_QUOTES, 'UTF-8') ?>">
                                            <input type="hidden" name="ma_danh_gia" value="<?= htmlspecialchars($reviewId) ?>">
                                            <input type="hidden" name="tour_id" value="<?= htmlspecialchars($tId) ?>">
                                            <button type="submit" class="btn btn-sm btn-link text-danger p-0 fw-bold" style="font-size: 12px; text-decoration: none;" title="Xóa phản hồi">
                                                <i class="fas fa-trash-alt me-1"></i> Xóa phản hồi
                                            </button>
                                        </form>
                                    </div>
                                    <p class="mb-0 text-dark small"><?= nl2br(htmlspecialchars($adminReply)) ?></p>
                                </div>
                            <?php else: ?>
                                <div class="ms-4 mt-2">
                                    <button class="btn btn-sm btn-outline-teal rounded-pill px-3 fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#replyBox-<?= $reviewId ?>" style="color: #0d9488; border-color: #0d9488; font-size: 12px;">
                                        <i class="fas fa-reply me-1"></i> Phản hồi đánh giá này
                                    </button>
                                    <div class="collapse mt-2" id="replyBox-<?= $reviewId ?>">
                                        <form action="/admin/tours/reviews/<?= rawurlencode((string)$tId) ?>" method="POST" class="p-3 bg-light rounded-4 border">
                                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token ?? '', ENT_QUOTES, 'UTF-8') ?>">
                                            <input type="hidden" name="ma_danh_gia" value="<?= htmlspecialchars($reviewId) ?>">
                                            <input type="hidden" name="tour_id" value="<?= htmlspecialchars($tId) ?>">
                                            <div class="mb-2">
                                                <textarea name="phan_hoi" rows="2" class="form-control form-control-sm rounded-3" placeholder="Nhập nội dung phản hồi của quản trị viên..." required style="font-size: 13px;"></textarea>
                                            </div>
                                            <button type="submit" class="btn btn-sm btn-success rounded-pill px-3 fw-bold" style="background: #0d9488; border: none; font-size: 12px;">
                                                Gửi phản hồi
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>