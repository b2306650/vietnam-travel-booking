<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<?php
// Xử lý phân trang (Mỗi trang 6 tour)
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 6;
$totalTours = count($tours);
$totalPages = max(1, (int)ceil($totalTours / $perPage));
$page = min($page, $totalPages);
$paginatedTours = array_slice($tours, ($page - 1) * $perPage, $perPage);

function getPageLink($pageNum)
{
    $params = $_GET;
    $params['page'] = $pageNum;
    return '/tours?' . http_build_query($params);
}
?>

<style>
    :root {
        --primary: #0d9488;
        --primary-hover: #0f766e;
        --dark-slate: #0f172a;
        --text-muted: #64748b;
        --border-color: #e2e8f0;
    }

    body {
        background-color: #f8fafc;
        font-family: 'Be Vietnam Pro', -apple-system, sans-serif;
    }

    .catalog-wrapper-clean {
        padding-top: 115px;
        padding-bottom: 80px;
    }

    /* 1. HEADER TITLE */
    .catalog-header-title {
        text-align: center;
        margin-bottom: 30px;
    }

    .catalog-header-title h1 {
        font-size: 32px;
        font-weight: 900;
        color: var(--dark-slate);
        letter-spacing: -0.5px;
        margin-bottom: 8px;
    }

    .catalog-header-title p {
        font-size: 15px;
        color: var(--text-muted);
        margin: 0;
    }

    /* 2. THANH LỌC NẰM NGANG */
    .horizontal-filter-card {
        background: white;
        border-radius: 20px;
        padding: 20px 24px;
        border: 1px solid var(--border-color);
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
        margin-bottom: 35px;
    }

    .region-pills-nav {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
        padding-bottom: 16px;
        margin-bottom: 16px;
        border-bottom: 1px solid #f1f5f9;
    }

    .region-pill-item {
        padding: 7px 18px;
        border-radius: 50px;
        font-size: 13px;
        font-weight: 700;
        color: #475569;
        text-decoration: none;
        background: #f1f5f9;
        transition: 0.2s;
    }

    .region-pill-item:hover {
        background: #e2e8f0;
        color: var(--dark-slate);
    }

    .region-pill-item.active {
        background: var(--primary);
        color: white;
    }

    .filter-fields-row {
        display: grid;
        grid-template-columns: 2fr 1.2fr 1.2fr auto auto;
        gap: 12px;
        align-items: center;
    }

    .filter-input-clean {
        width: 100%;
        border: 1px solid var(--border-color);
        background: #f8fafc;
        border-radius: 12px;
        padding: 9px 14px;
        font-size: 13.5px;
        outline: none;
        font-family: inherit;
    }

    .filter-input-clean:focus {
        border-color: var(--primary);
        background: white;
    }

    .btn-submit-filter {
        background: var(--primary);
        color: white;
        border: none;
        padding: 9px 22px;
        border-radius: 12px;
        font-weight: 700;
        font-size: 13.5px;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: 0.2s;
    }

    .btn-submit-filter:hover {
        background: var(--primary-hover);
    }

    .btn-reset-clean {
        background: #f1f5f9;
        color: var(--text-muted);
        border: 1px solid var(--border-color);
        padding: 9px 16px;
        border-radius: 12px;
        font-weight: 600;
        font-size: 13px;
        text-decoration: none;
    }

    /* 3. LƯỚI TOUR OVERLAY GIỮ NGUYÊN KÍCH THƯỚC VÀ PHONG CÁCH CỦA BẠN */
    .tours-grid-3cols {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 28px;
        margin-bottom: 45px;
    }

    .catalog-tour-card {
        position: relative;
        height: 470px;
        /* Chiều cao lý tưởng, thanh thoát */
        border-radius: 24px;
        overflow: hidden;
        display: block;
        text-decoration: none;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
        transition: transform 0.4s ease, box-shadow 0.4s ease;
    }

    .catalog-tour-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 40px rgba(13, 148, 136, 0.25);
    }

    .catalog-tour-card img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.6s ease;
    }

    .catalog-tour-card:hover img {
        transform: scale(1.08);
    }

    /* LỚP PHỦ GRADIENT Ở ĐÁY */
    .card-bottom-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(180deg, transparent 40%, rgba(15, 23, 42, 0.45) 60%, rgba(15, 23, 42, 0.95) 100%);
        display: flex;
        flex-direction: column;
        justify-content: flex-end;
        padding: 22px;
        z-index: 2;
    }

    /* HUY HIỆU GÓC TRÊN */
    /* 1. NÂNG CẤP HUY HIỆU GÓC TRÊN TRÁI: NỀN XANH NGỌC ĐẬM NỔI BẬT NHƯ ẢNH MẪU */
    .card-badge-loc {
        position: absolute;
        top: 16px;
        left: 16px;
        background: rgba(15, 23, 42, 0.6);
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
        color: #ffffff;
        padding: 5px 12px;
        border-radius: 50px;
        font-size: 11.5px;
        font-weight: 750;
        z-index: 2;
        border: 1px solid rgba(255, 255, 255, 0.2);
        display: inline-flex;
        align-items: center;
        gap: 5px;
        white-space: nowrap;
    }

    /* 2. HUY HIỆU SỐ NGÀY GÓC TRÊN PHẢI */
    .card-badge-days {
        position: absolute;
        top: 14px;
        right: 14px;
        background: rgba(15, 23, 42, 0.75);
        backdrop-filter: blur(6px);
        color: #2dd4bf;
        padding: 5px 12px;
        border-radius: 50px;
        font-size: 11px;
        font-weight: 800;
        z-index: 2;
        border: 1px solid rgba(255, 255, 255, 0.25);
        display: inline-flex;
        align-items: center;
        gap: 5px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
    }

    /* 3. LÀM SÁNG CHỮ MÔ TẢ ĐỂ KHÔNG BỊ CHÌM VÀO GRADIENT */
    .card-desc-snippet {
        font-size: 12px;
        color: #e2e8f0;
        /* Đổi sang màu sáng rõ ràng hơn */
        line-height: 1.5;
        margin-bottom: 12px;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        text-shadow: 0 1px 3px rgba(0, 0, 0, 0.9);
    }

    /* 4. CHỮ BÁO CHỖ RÕ RÀNG */
    .badge-seats-available {
        display: inline-block;
        font-size: 11px;
        color: #2dd4bf;
        font-weight: 800;
        margin-top: 2px;
        text-shadow: 0 1px 2px rgba(0, 0, 0, 0.8);
    }

    .badge-seats-out {
        display: inline-block;
        font-size: 11px;
        color: #f87171;
        font-weight: 800;
        margin-top: 2px;
        text-shadow: 0 1px 2px rgba(0, 0, 0, 0.8);
    }

    /* DÒNG THÔNG TIN KHỞI HÀNH & ĐÁNH GIÁ (MỚI BỔ SUNG TRỰC QUAN) */
    .card-meta-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 6px;
        font-size: 11.5px;
        text-shadow: 0 1px 3px rgba(0, 0, 0, 0.8);
    }

    .card-dep-text {
        color: #cbd5e1;
        font-weight: 600;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        max-width: 65%;
    }

    .card-rating-text {
        color: #fbbf24;
        font-weight: 750;
        display: inline-flex;
        align-items: center;
        gap: 3px;
        white-space: nowrap;
    }

    .card-rating-text span {
        color: #94a3b8;
        font-size: 10.5px;
    }

    /* TIÊU ĐỀ TOUR */
    .card-title-text {
        font-size: 16px;
        font-weight: 800;
        line-height: 1.4;
        color: #ffffff;
        margin: 0 0 6px 0;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        text-shadow: 0 2px 4px rgba(0, 0, 0, 0.6);
    }

    /* MÔ TẢ ĐIỂM NHẤN (MỚI BỔ SUNG GỌN GÀNG) */
    .card-desc-snippet {
        font-size: 11.5px;
        color: #94a3b8;
        line-height: 1.45;
        margin-bottom: 12px;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        text-shadow: 0 1px 2px rgba(0, 0, 0, 0.8);
    }

    /* THANH HÀNH ĐỘNG ĐÁY CARD */
    .card-action-bar {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        padding-top: 10px;
        border-top: 1px solid rgba(255, 255, 255, 0.18);
    }

    .price-box-overlay strong {
        display: block;
        font-size: 18.5px;
        font-weight: 900;
        color: #fbbf24;
        /* Vàng kim chuẩn ảnh của bạn */
        line-height: 1.1;
    }

    .price-box-overlay small {
        display: block;
        font-size: 10.5px;
        color: #2dd4bf;
        font-weight: 700;
        margin-top: 2px;
    }

    .card-btn-text {
        font-size: 12.5px;
        font-weight: 750;
        color: #2dd4bf;
        white-space: nowrap;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        transition: 0.2s;
    }

    .catalog-tour-card:hover .card-btn-text {
        color: #ffffff;
        transform: translateX(4px);
    }

    /* 4. PHÂN TRANG */
    .pagination-bar {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
        margin-top: 25px;
    }

    .page-btn {
        padding: 7px 16px;
        border-radius: 10px;
        background: white;
        border: 1px solid var(--border-color);
        color: var(--dark-slate);
        font-weight: 700;
        font-size: 13px;
        text-decoration: none;
        transition: 0.2s;
    }

    .page-btn:hover {
        border-color: var(--primary);
        color: var(--primary);
    }

    .page-btn.active {
        background: var(--primary);
        border-color: var(--primary);
        color: white;
    }

    .page-btn.disabled {
        opacity: 0.4;
        cursor: not-allowed;
        pointer-events: none;
    }

    @media (max-width: 1024px) {
        .tours-grid-3cols {
            grid-template-columns: repeat(2, 1fr);
        }

        .filter-fields-row {
            grid-template-columns: 1fr 1fr;
        }
    }

    @media (max-width: 768px) {
        .tours-grid-3cols {
            grid-template-columns: 1fr;
        }

        .filter-fields-row {
            grid-template-columns: 1fr;
        }

        .catalog-tour-card {
            height: 420px;
        }
    }
</style>

<div class="catalog-wrapper-clean">
    <div class="container">

        <!-- TIÊU ĐỀ TRANG -->
        <div class="catalog-header-title">
            <h1>Khám Phá Các Hành Trình Du Lịch</h1>
            <p>Tuyển chọn những tour du lịch chất lượng cao khắp mọi miền Việt Nam — minh bạch lịch trình, giá trọn gói và số chỗ còn trống.</p>
        </div>

        <!-- 1. BỘ LỌC NẰM NGANG -->
        <div class="horizontal-filter-card">
            <?php
            $currRegion = $_GET['region'] ?? 'all';
            $currKeyword = $_GET['keyword'] ?? '';
            $currPrice = $_GET['price_range'] ?? '';
            $currDuration = $_GET['duration'] ?? '';
            ?>
            <div class="region-pills-nav">
                <span style="font-size: 12.5px; font-weight: 700; color: var(--text-muted); margin-right: 5px;">Vùng miền:</span>
                <a href="/tours?region=all" class="region-pill-item <?= $currRegion === 'all' || empty($currRegion) ? 'active' : '' ?>">Tất cả</a>
                <a href="/tours?region=Miền+Bắc" class="region-pill-item <?= $currRegion === 'Miền Bắc' ? 'active' : '' ?>">Miền Bắc</a>
                <a href="/tours?region=Miền+Trung" class="region-pill-item <?= $currRegion === 'Miền Trung' ? 'active' : '' ?>">Miền Trung</a>
                <a href="/tours?region=Miền+Nam" class="region-pill-item <?= $currRegion === 'Miền Nam' ? 'active' : '' ?>">Miền Nam</a>
                <a href="/tours?region=Tây+Nguyên" class="region-pill-item <?= $currRegion === 'Tây Nguyên' ? 'active' : '' ?>">Tây Nguyên</a>
            </div>

            <!-- FORM LỌC -->
            <form action="/tours" method="GET" class="filter-fields-row">
                <input type="hidden" name="region" value="<?= htmlspecialchars($currRegion) ?>">

                <div>
                    <input type="text" name="keyword" class="filter-input-clean" placeholder="Tìm tên tour, điểm đến..." value="<?= htmlspecialchars($currKeyword) ?>">
                </div>

                <div>
                    <select name="price_range" class="filter-input-clean" style="cursor: pointer;">
                        <option value="">Tất cả mức giá</option>
                        <option value="under_3m" <?= $currPrice === 'under_3m' ? 'selected' : '' ?>>Dưới 3.000.000đ</option>
                        <option value="3m_to_5m" <?= $currPrice === '3m_to_5m' ? 'selected' : '' ?>>3.000.000đ - 5.000.000đ</option>
                        <option value="over_5m" <?= $currPrice === 'over_5m' ? 'selected' : '' ?>>Trên 5.000.000đ</option>
                    </select>
                </div>

                <div>
                    <select name="duration" class="filter-input-clean" style="cursor: pointer;">
                        <option value="">Tất cả thời lượng</option>
                        <option value="1_3" <?= $currDuration === '1_3' ? 'selected' : '' ?>>1 đến 3 ngày</option>
                        <option value="4_7" <?= $currDuration === '4_7' ? 'selected' : '' ?>>4 đến 7 ngày</option>
                    </select>
                </div>

                <button type="submit" class="btn-submit-filter">
                    <i class="fas fa-filter"></i> Lọc Tour
                </button>

                <a href="/tours" class="btn-reset-clean">Đặt lại</a>
            </form>
        </div>

        <!-- 2. THỐNG KÊ KẾT QUẢ -->
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <span style="font-size: 13.5px; color: var(--text-muted); font-weight: 600;">
                Tìm thấy <strong><?= $totalTours ?></strong> tour phù hợp (Trang <?= $page ?>/<?= $totalPages ?>)
            </span>
            <div style="display: flex; align-items: center; gap: 8px;">
                <span style="font-size: 12.5px; color: var(--text-muted); font-weight: 600;">Sắp xếp:</span>
                <select class="filter-input-clean" style="width: auto; padding: 5px 12px; font-size: 12.5px;" onchange="location.href='/tours?sort=' + this.value">
                    <option value="popular">Phổ biến nhất</option>
                    <option value="price_asc">Giá tăng dần</option>
                    <option value="price_desc">Giá giảm dần</option>
                </select>
            </div>
        </div>

        <!-- 3. LƯỚI TOUR 3 CỘT OVERLAY NGHỆ THUẬT (GIỮ TRỌN VẸN STYLE CỦA BẠN + THÊM DỮ LIỆU THẬT) -->
        <div class="tours-grid-3cols">
            <?php if (!empty($paginatedTours)): ?>
                <?php foreach ($paginatedTours as $tour):
                    $tourId      = $tour['id'] ?? $tour['matour'] ?? '';
                    $tourTitle   = $tour['title'] ?? $tour['tentour'] ?? '';
                    $numDays     = (int)($tour['duration_days'] ?? $tour['songay'] ?? 3);
                    $coverImage  = !empty($tour['cover_image']) ? $tour['cover_image'] : (!empty($tour['anhbia']) ? $tour['anhbia'] : 'https://images.unsplash.com/photo-1559592413-7cec4d0cae2b?w=800');
                    $depLoc      = !empty($tour['diem_khoi_hanh']) ? $tour['diem_khoi_hanh'] : 'Trung tâm';
                    $destLoc     = !empty($tour['destination']) ? $tour['destination'] : (!empty($tour['tendiadiem']) ? $tour['tendiadiem'] : 'Việt Nam');
                    $descText    = !empty($tour['description']) ? $tour['description'] : (!empty($tour['mota']) ? $tour['mota'] : '');

                    // Số liệu thật từ DB
                    $ratingScore = number_format((float)($tour['avg_rating'] ?? 5.0), 1);
                    $reviewCount = (int)($tour['total_reviews'] ?? 0);
                    $remSeats    = (int)($tour['remaining_seats'] ?? 0);
                    $priceVal    = (float)($tour['base_price'] ?? 0);
                ?>
                    <a href="/tour/detail/<?= htmlspecialchars($tourId) ?>" class="catalog-tour-card">
                        <!-- ẢNH COVER ĐẸP NGUYÊN BẢN -->
                        <img src="<?= htmlspecialchars($coverImage) ?>" alt="<?= htmlspecialchars($tourTitle) ?>" onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1559592413-7cec4d0cae2b?w=800'">

                        <!-- GÓC TRÊN TRÁI: ĐỊA DANH / ĐIỂM ĐẾN -->
                        <span class="card-badge-loc" title="<?= htmlspecialchars($destLoc) ?>">
                            <i class="fas fa-map-marker-alt" style="color: #2dd4bf;"></i>
                            <?= htmlspecialchars($destLoc) ?>
                        </span>

                        <!-- GÓC TRÊN PHẢI: SỐ NGÀY -->
                        <span class="card-badge-days">
                            <i class="far fa-clock"></i> <?= $numDays ?> Ngày
                        </span>

                        <!-- LỚP PHỦ DƯỚI ĐÁY -->
                        <div class="card-bottom-overlay">
                            <!-- DÒNG META: ĐIỂM KHỞI HÀNH & SAO ĐÁNH GIÁ -->
                            <div class="card-meta-row">
                                <span class="card-dep-text">
                                    <i class="fas fa-paper-plane me-1" style="font-size: 10px;"></i> Khởi hành: <?= htmlspecialchars($depLoc) ?>
                                </span>
                                <span class="card-rating-text">
                                    <i class="fas fa-star"></i> <?= $ratingScore ?> <span>(<?= $reviewCount ?>)</span>
                                </span>
                            </div>

                            <!-- TIÊU ĐỀ TOUR -->
                            <h3 class="card-title-text"><?= htmlspecialchars($tourTitle) ?></h3>

                            <!-- MÔ TẢ ĐIỂM NHẤN -->
                            <?php if (!empty($descText)): ?>
                                <p class="card-desc-snippet"><?= htmlspecialchars($descText) ?></p>
                            <?php endif; ?>

                            <!-- THANH HÀNH ĐỘNG: GIÁ VÀNG KIM & NÚT CHI TIẾT -->
                            <div class="card-action-bar">
                                <div class="price-box-overlay">
                                    <strong><?= number_format($priceVal, 0, ',', '.') ?>đ</strong>
                                    <?php if ($remSeats > 0): ?>
                                        <small class="badge-seats-available"><i class="fas fa-check-circle me-1"></i>Còn <?= $remSeats ?> chỗ</small>
                                    <?php else: ?>
                                        <small class="badge-seats-out"><i class="fas fa-ban me-1"></i>Hết chỗ</small>
                                    <?php endif; ?>
                                </div>
                                <span class="card-btn-text">
                                    Chi tiết <i class="fas fa-arrow-right ms-1"></i>
                                </span>
                            </div>
                        </div>
                    </a>
                <?php endforeach; ?>
            <?php else: ?>
                <div style="grid-column: 1 / -1; text-align: center; padding: 60px 20px; background: white; border-radius: 20px; border: 1px solid var(--border-color);">
                    <i class="fas fa-search-location fa-3x text-muted mb-3" style="color: #cbd5e1;"></i>
                    <h4 style="font-weight: 800; color: var(--dark-slate);">Không tìm thấy tour phù hợp!</h4>
                    <p style="color: var(--text-muted); font-size: 13.5px; margin-bottom: 20px;">Hãy thử chọn vùng miền khác hoặc đặt lại bộ lọc nhé.</p>
                    <a href="/tours" class="btn-submit-filter" style="text-decoration: none; display: inline-flex;">Xem tất cả tour</a>
                </div>
            <?php endif; ?>
        </div>

        <!-- 4. THANH PHÂN TRANG -->
        <?php if ($totalPages > 1): ?>
            <div class="pagination-bar">
                <a href="<?= getPageLink($page - 1) ?>" class="page-btn <?= $page <= 1 ? 'disabled' : '' ?>">Trước</a>

                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <a href="<?= getPageLink($i) ?>" class="page-btn <?= $i === $page ? 'active' : '' ?>">
                        <?= $i ?>
                    </a>
                <?php endfor; ?>

                <a href="<?= getPageLink($page + 1) ?>" class="page-btn <?= $page >= $totalPages ? 'disabled' : '' ?>">Sau</a>
            </div>
        <?php endif; ?>

    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>