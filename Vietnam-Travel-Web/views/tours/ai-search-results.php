<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<!-- CSS RIÊNG DÀNH CHO TRANG KẾT QUẢ AI -->
<style>
    .ai-results-page {
        padding-top: 110px;
        /* Hạ khoảng cách xuống để không bị Navbar che */
        padding-bottom: 80px;
        background: linear-gradient(180deg, #f0fdfa 0%, #f8fafc 100%);
        min-height: 85vh;
    }

    .ai-banner-box {
        background: #ffffff;
        border: 1px solid rgba(13, 148, 136, 0.2);
        border-radius: 30px;
        padding: 35px 25px;
        box-shadow: 0 15px 35px rgba(13, 148, 136, 0.08);
        max-width: 800px;
        margin: 0 auto 50px;
        text-align: center;
        position: relative;
    }

    .ai-badge-pulse {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: #ecfdf5;
        color: #0d9488;
        border: 1px solid #a7f3d0;
        padding: 8px 20px;
        border-radius: 50px;
        font-weight: 800;
        font-size: 13px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 15px;
    }

    .tour-card-ai {
        background: #ffffff;
        border-radius: 24px;
        overflow: hidden;
        border: 1px solid #f1f5f9;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.04);
        transition: all 0.3s ease;
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .tour-card-ai:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 40px rgba(13, 148, 136, 0.15);
        border-color: rgba(13, 148, 136, 0.3);
    }

    .tour-img-wrap {
        position: relative;
        height: 230px;
        overflow: hidden;
    }

    .tour-img-wrap img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }

    .tour-card-ai:hover .tour-img-wrap img {
        transform: scale(1.08);
    }

    .btn-book-ai {
        background-color: #0d9488;
        color: white;
        border-radius: 50px;
        padding: 8px 24px;
        font-weight: 700;
        text-decoration: none;
        border: none;
        transition: 0.3s;
    }

    .btn-book-ai:hover {
        background-color: #0f766e;
        color: white;
        box-shadow: 0 6px 15px rgba(13, 148, 136, 0.3);
    }
</style>

<div class="ai-results-page">
    <div class="container">

        <?php if (!empty($searchError)): ?>
            <div class="alert alert-warning d-flex align-items-start gap-3 mx-auto mb-5" role="alert" style="max-width: 800px;">
                <i class="fas fa-circle-exclamation mt-1"></i>
                <div>
                    <strong>Chưa thể tìm tour bằng ảnh</strong>
                    <div><?= htmlspecialchars($searchError, ENT_QUOTES, 'UTF-8') ?></div>
                    <a class="alert-link" href="/tours">Tìm tour bằng bộ lọc</a>
                </div>
            </div>
        <?php else: ?>
            <div class="ai-banner-box">
                <div class="ai-badge-pulse">
                    <i class="fas fa-robot text-teal"></i> Trí tuệ nhân tạo (AI Vision)
                </div>

                <h2 class="fw-bold mb-2" style="color: #0f172a; font-size: 28px;">
                    Địa danh nhận diện: <span style="color: #0d9488;"><?= htmlspecialchars($searchLocation ?? 'Việt Nam', ENT_QUOTES, 'UTF-8') ?></span>
                </h2>
                <p class="text-muted mb-0" style="font-size: 14.5px;">
                    Hệ thống AI đã phân tích thành công bức ảnh của bạn và tìm thấy các hành trình du lịch phù hợp nhất bên dưới:
                </p>
            </div>
        <?php endif; ?>

        <div class="row">
            <?php if (!empty($tours)): ?>
                <?php foreach ($tours as $tour): ?>
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="tour-card-ai">
                            <div class="tour-img-wrap">
                                <img src="<?= htmlspecialchars($tour['cover_image'] ?? 'https://via.placeholder.com/400x250') ?>" alt="Tour">
                                <span class="badge bg-white text-dark position-absolute top-0 start-0 m-3 px-3 py-2 rounded-pill shadow-sm fw-bold" style="font-size: 11px;">
                                    <?= htmlspecialchars($tour['region'] ?? 'Việt Nam') ?>
                                </span>
                            </div>

                            <div class="card-body p-4 d-flex flex-column flex-grow-1">
                                <h5 class="fw-bold text-dark mb-2" style="font-size: 17px; line-height: 1.4;">
                                    <?= htmlspecialchars($tour['title']) ?>
                                </h5>

                                <p class="text-muted small mb-3">
                                    <i class="fas fa-map-marker-alt text-danger me-1"></i> Điểm đến: <strong><?= htmlspecialchars($tour['destination']) ?></strong>
                                </p>

                                <div class="d-flex justify-content-between align-items-center mt-auto pt-3 border-top">
                                    <div>
                                        <span class="text-muted small d-block">Giá trọn gói</span>
                                        <span class="text-danger fw-bold fs-5"><?= number_format($tour['base_price'], 0, ',', '.') ?> VND</span>
                                    </div>
                                    <a href="/tour/detail/<?= $tour['id'] ?>" class="btn-book-ai">
                                        Đặt Tour
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php elseif (empty($searchError)): ?>
                <div class="col-12 text-center py-5">
                    <div style="background: white; border-radius: 30px; padding: 50px; max-width: 600px; margin: 0 auto; box-shadow: 0 10px 30px rgba(0,0,0,0.03);">
                        <i class="fas fa-map-marked-alt fa-3x text-muted mb-3" style="color: #cbd5e1 !important;"></i>
                        <h4 class="fw-bold text-dark mb-2">Chưa có tour cho "<?= htmlspecialchars($searchLocation ?? 'địa điểm này', ENT_QUOTES, 'UTF-8') ?>"</h4>
                        <p class="text-muted small mb-4">Địa danh này hiện tại hệ thống chưa mở gói tour đặt chỗ trực tuyến. Bạn có thể thử với bức ảnh danh lam thắng cảnh khác nhé!</p>
                        <a href="/" class="btn btn-outline-secondary rounded-pill px-4 fw-bold">← Quay lại Trang Chủ</a>
                    </div>
                </div>
            <?php endif; ?>
        </div>

    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>