<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<main class="container py-5" style="min-height:70vh; padding-top:120px !important;">
    <div class="mx-auto text-center bg-white border rounded-3 p-4 p-md-5" style="max-width:640px; margin-top:100px;">
        <i class="fas fa-circle-exclamation text-warning fs-1 mb-3"></i>
        <h1 class="h4 fw-bold">Chưa thể tiếp tục thanh toán</h1>
        <p class="text-muted mb-4"><?= htmlspecialchars($message ?? 'Đã xảy ra lỗi khi tạo giao dịch.', ENT_QUOTES, 'UTF-8') ?></p>
        <a href="/tours" class="btn btn-outline-success">Quay lại danh sách tour</a>
    </div>
</main>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>