<style>
    .promo-dashboard {
        padding: 5px 0 25px;
    }

    .promo-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 24px;
    }

    .promo-header-info h1 {
        font-size: 26px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 6px;
    }

    .promo-header-info p {
        color: #64748b;
        font-size: 13.5px;
        margin: 0;
    }

    .btn-create-toggle {
        background: #044e47;
        color: #ffffff;
        border: none;
        padding: 10px 22px;
        border-radius: 25px;
        font-weight: 700;
        font-size: 13.5px;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        cursor: pointer;
        transition: 0.2s;
    }

    .btn-create-toggle:hover {
        background: #0d9488;
        color: #fff;
    }

    .stat-cards-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 18px;
        margin-bottom: 24px;
    }

    .stat-card {
        background: #fff;
        border-radius: 18px;
        padding: 18px 22px;
        border: 1px solid #f1f5f9;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.02);
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .stat-card-info span {
        font-size: 12px;
        font-weight: 700;
        color: #64748b;
        display: block;
        margin-bottom: 6px;
    }

    .stat-card-info b {
        font-size: 26px;
        font-weight: 800;
        color: #0f172a;
    }

    .stat-icon {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
    }

    .icon-teal {
        background: #f0fdfa;
        color: #0d9488;
    }

    .icon-blue {
        background: #ecfeff;
        color: #0891b2;
    }

    .icon-brown {
        background: #fdf4ff;
        color: #a21caf;
    }

    .icon-red {
        background: #fff1f2;
        color: #e11d48;
    }

    .form-card {
        background: #fff;
        border-radius: 20px;
        padding: 24px 28px;
        border: 1px solid #f1f5f9;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.02);
        margin-bottom: 24px;
        position: relative;
    }

    .form-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 22px;
    }

    .form-header-title {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .form-icon-badge {
        width: 38px;
        height: 38px;
        background: #ccfbf1;
        color: #0f766e;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
    }

    .form-header-title h3 {
        font-size: 17px;
        font-weight: 800;
        color: #0f172a;
        margin: 0 0 2px 0;
    }

    .form-header-title p {
        font-size: 12.5px;
        color: #64748b;
        margin: 0;
    }

    .btn-close-form {
        background: none;
        border: none;
        font-size: 18px;
        color: #94a3b8;
        cursor: pointer;
    }

    .promo-form-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 16px;
    }

    .span-2 {
        grid-column: span 2;
    }

    .form-group label {
        display: block;
        font-size: 12.5px;
        font-weight: 700;
        color: #334155;
        margin-bottom: 6px;
    }

    .form-control-custom {
        width: 100%;
        padding: 9px 14px;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        font-size: 13px;
        outline: none;
        background: #f8fafc;
        transition: 0.2s;
    }

    .form-control-custom:focus {
        background: #fff;
        border-color: #0d9488;
        box-shadow: 0 0 0 3px rgba(13, 148, 136, 0.1);
    }

    .form-submit-row {
        display: flex;
        justify-content: flex-end;
        margin-top: 16px;
    }

    .btn-submit-promo {
        background: #044e47;
        color: white;
        border: none;
        padding: 10px 24px;
        border-radius: 10px;
        font-weight: 700;
        font-size: 13px;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .btn-submit-promo:hover {
        background: #0d9488;
    }

    .admin-table-card {
        background: #fff;
        border-radius: 20px;
        border: 1px solid #f1f5f9;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.02);
        overflow: hidden;
    }

    .filter-toolbar {
        padding: 20px 25px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        border-bottom: 1px solid #f1f5f9;
    }

    .toolbar-left {
        display: flex;
        align-items: center;
        gap: 16px;
    }

    .toolbar-left h3 {
        font-size: 17px;
        font-weight: 800;
        color: #0f172a;
        margin: 0;
    }

    .filter-tabs {
        display: flex;
        gap: 8px;
    }

    .filter-tab-btn {
        padding: 6px 15px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        color: #64748b;
        background: #f1f5f9;
        transition: 0.2s;
    }

    .filter-tab-btn.active {
        background: #044e47;
        color: #fff;
    }

    .search-input-wrapper {
        position: relative;
    }

    .search-input-wrapper i {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
        font-size: 13px;
    }

    .search-input {
        width: 260px;
        padding: 8px 14px 8px 36px;
        border-radius: 10px;
        border: 1px solid #e2e8f0;
        font-size: 12.5px;
        outline: none;
    }

    .premium-table {
        width: 100%;
        border-collapse: collapse;
    }

    .premium-table th {
        padding: 15px 25px;
        text-align: left;
        color: #64748b;
        font-size: 11.5px;
        text-transform: uppercase;
        font-weight: 800;
        letter-spacing: 0.5px;
        border-bottom: 1px solid #f1f5f9;
    }

    .premium-table td {
        padding: 16px 25px;
        border-bottom: 1px solid #f8fafc;
        vertical-align: middle;
        font-size: 13px;
    }

    .code-pill {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 6px;
        font-weight: 800;
        font-size: 12px;
        letter-spacing: 0.5px;
        background: #ccfbf1;
        color: #0f766e;
    }

    .code-pill.inactive {
        background: #ffe4e6;
        color: #e11d48;
    }

    .discount-val {
        font-weight: 800;
        color: #0f172a;
    }

    .discount-sub {
        font-size: 11.5px;
        color: #64748b;
        margin-top: 3px;
    }

    .status-pill {
        padding: 5px 12px;
        border-radius: 100px;
        font-size: 11.5px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .status-active {
        background: #e6fffa;
        color: #0d9488;
    }

    .status-inactive {
        background: #ffe4e6;
        color: #e11d48;
    }

    .btn-toggle-promo {
        padding: 6px 14px;
        border-radius: 10px;
        font-weight: 700;
        font-size: 12px;
        border: 1px solid transparent;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #f1f5f9;
        color: #475569;
        transition: 0.2s;
    }

    .btn-toggle-promo:hover {
        background: #e2e8f0;
    }

    .btn-toggle-promo.btn-turn-on {
        background: #ccfbf1;
        color: #0f766e;
    }

    .btn-toggle-promo.btn-turn-on:hover {
        background: #99f6e4;
    }

    .table-footer {
        padding: 16px 25px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .pagination-pills {
        display: flex;
        gap: 6px;
        align-items: center;
    }

    .page-pill {
        padding: 6px 12px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 700;
        color: #64748b;
        text-decoration: none;
        background: #f8fafc;
    }

    .page-pill.active {
        background: #044e47;
        color: #fff;
    }

    @media (max-width: 992px) {
        .stat-cards-grid {
            grid-template-columns: repeat(2, 1fr);
        }

        .promo-form-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 600px) {
        .stat-cards-grid {
            grid-template-columns: 1fr;
        }

        .promo-form-grid {
            grid-template-columns: 1fr;
        }

        .span-2 {
            grid-column: span 1;
        }
    }
</style>

<div class="promo-dashboard">
    <div class="promo-header">
        <div class="promo-header-info">
            <h1>Quản lý mã khuyến mãi &amp; giảm giá</h1>
            <p>Hệ thống Quản trị Thương mại điện tử Du lịch Việt Nam — khởi tạo mã ưu đãi, cấu hình mức giảm và kiểm soát lượt sử dụng.</p>
        </div>
        <button type="button" class="btn-create-toggle" onclick="togglePromoForm()">
            <i class="fas fa-plus"></i> Tạo mã khuyến mãi
        </button>
    </div>

    <div class="stat-cards-grid">
        <div class="stat-card">
            <div class="stat-card-info">
                <span>Tổng mã ưu đãi</span>
                <b><?= number_format($stats['tong_ma'] ?? 0, 0, ',', '.') ?></b>
            </div>
            <div class="stat-icon icon-teal"><i class="fas fa-ticket-alt"></i></div>
        </div>
        <div class="stat-card">
            <div class="stat-card-info">
                <span>Đang kích hoạt</span>
                <b><?= number_format($stats['dang_kich_hoat'] ?? 0, 0, ',', '.') ?></b>
            </div>
            <div class="stat-icon icon-blue"><i class="fas fa-shield-alt"></i></div>
        </div>
        <div class="stat-card">
            <div class="stat-card-info">
                <span>Lượt đã dùng</span>
                <b><?= number_format($stats['luot_da_dung'] ?? 0, 0, ',', '.') ?></b>
            </div>
            <div class="stat-icon icon-brown"><i class="fas fa-gift"></i></div>
        </div>
        <div class="stat-card">
            <div class="stat-card-info">
                <span>Sắp hết hạn</span>
                <b style="color: #e11d48;"><?= number_format($stats['sap_het_han'] ?? 0, 0, ',', '.') ?></b>
            </div>
            <div class="stat-icon icon-red"><i class="fas fa-clock"></i></div>
        </div>
    </div>

    <?php if (($_GET['success'] ?? '') === 'created'): ?>
        <div class="alert alert-success py-2 px-3 mb-3 rounded-3" style="font-size:13.5px;"><i class="fas fa-check-circle me-1"></i> Đã tạo thành công mã khuyến mãi mới.</div>
    <?php elseif (($_GET['success'] ?? '') === 'status_updated'): ?>
        <div class="alert alert-success py-2 px-3 mb-3 rounded-3" style="font-size:13.5px;"><i class="fas fa-check-circle me-1"></i> Đã cập nhật trạng thái mã khuyến mãi.</div>
    <?php elseif (($_GET['error'] ?? '') === 'duplicate'): ?>
        <div class="alert alert-danger py-2 px-3 mb-3 rounded-3" style="font-size:13.5px;"><i class="fas fa-exclamation-circle me-1"></i> Mã giảm giá này đã tồn tại trên hệ thống.</div>
    <?php elseif (($_GET['error'] ?? '') === 'invalid'): ?>
        <div class="alert alert-danger py-2 px-3 mb-3 rounded-3" style="font-size:13.5px;"><i class="fas fa-exclamation-circle me-1"></i> Dữ liệu gửi lên không hợp lệ, vui lòng kiểm tra lại.</div>
    <?php endif; ?>

    <div class="form-card" id="promoFormContainer">
        <div class="form-card-header">
            <div class="form-header-title">
                <div class="form-icon-badge"><i class="fas fa-tag"></i></div>
                <div>
                    <h3>Tạo mã khuyến mãi</h3>
                    <p>Thiết lập mức giảm phần trăm hoặc số tiền cố định kèm điều kiện áp dụng</p>
                </div>
            </div>
            <button type="button" class="btn-close-form" onclick="togglePromoForm()"><i class="fas fa-times"></i></button>
        </div>

        <form action="/admin/promotions/store" method="POST">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token ?? '', ENT_QUOTES, 'UTF-8') ?>">

            <div class="promo-form-grid">
                <div class="form-group">
                    <label>Mã giảm giá *</label>
                    <input type="text" name="code" class="form-control-custom text-uppercase" placeholder="VD: HETHU20" required maxlength="50">
                </div>
                <div class="form-group">
                    <label>Số lượt sử dụng *</label>
                    <input type="number" name="quantity" class="form-control-custom" value="100" min="1" required>
                </div>
                <div class="form-group">
                    <label>Giảm theo phần trăm (%)</label>
                    <input type="number" name="discount_percent" class="form-control-custom" value="0" min="0" max="100" step="0.1">
                </div>
                <div class="form-group">
                    <label>Giảm số tiền (VND)</label>
                    <input type="number" name="discount_amount" class="form-control-custom" value="0" min="0" step="1000">
                </div>

                <div class="form-group span-2">
                    <label>Mô tả *</label>
                    <textarea name="description" class="form-control-custom" rows="2" placeholder="VD: Ưu đãi tri ân khách hàng đặt tour mùa hè..." required></textarea>
                </div>
                <div class="form-group">
                    <label>Giá trị đơn tối thiểu (VND)</label>
                    <input type="number" name="minimum_order" class="form-control-custom" value="0" min="0" step="1000">
                </div>
                <div class="form-group">
                    <label>Giảm tối đa (VND, 0 = không giới hạn)</label>
                    <input type="number" name="maximum_discount" class="form-control-custom" value="0" min="0" step="1000">
                </div>

                <div class="form-group">
                    <label>Ngày bắt đầu *</label>
                    <input type="date" name="start_date" class="form-control-custom" value="<?= date('Y-m-d') ?>" required>
                </div>
                <div class="form-group">
                    <label>Ngày kết thúc *</label>
                    <input type="date" name="end_date" class="form-control-custom" value="<?= date('Y-m-d', strtotime('+30 days')) ?>" required>
                </div>
                <div class="form-group span-2 form-submit-row">
                    <button type="submit" class="btn-submit-promo">
                        <i class="fas fa-plus"></i> Tạo mã
                    </button>
                </div>
            </div>
        </form>
    </div>

    <div class="admin-table-card">
        <div class="filter-toolbar">
            <div class="toolbar-left">
                <h3>Danh sách mã khuyến mãi</h3>
                <div class="filter-tabs">
                    <a href="/admin/promotions?tab=all<?= !empty($search) ? '&search=' . urlencode($search) : '' ?>"
                        class="filter-tab-btn <?= ($tab ?? 'all') === 'all' ? 'active' : '' ?>">
                        Tất cả (<?= number_format($stats['tong_ma'] ?? 0, 0, ',', '.') ?>)
                    </a>
                    <a href="/admin/promotions?tab=active<?= !empty($search) ? '&search=' . urlencode($search) : '' ?>"
                        class="filter-tab-btn <?= ($tab ?? '') === 'active' ? 'active' : '' ?>">
                        Đang bật
                    </a>
                    <a href="/admin/promotions?tab=inactive<?= !empty($search) ? '&search=' . urlencode($search) : '' ?>"
                        class="filter-tab-btn <?= ($tab ?? '') === 'inactive' ? 'active' : '' ?>">
                        Đã tắt
                    </a>
                </div>
            </div>

            <form action="/admin/promotions" method="GET" class="search-box">
                <input type="hidden" name="tab" value="<?= htmlspecialchars($tab ?? 'all', ENT_QUOTES, 'UTF-8') ?>">
                <div class="search-input-wrapper">
                    <i class="fas fa-search"></i>
                    <input type="text" name="search" class="search-input" placeholder="Tìm mã hoặc mô tả..." value="<?= htmlspecialchars($search ?? '', ENT_QUOTES, 'UTF-8') ?>">
                </div>
            </form>
        </div>

        <div style="overflow-x: auto;">
            <table class="premium-table">
                <thead>
                    <tr>
                        <th style="width: 130px;">MÃ</th>
                        <th>MÔ TẢ</th>
                        <th>MỨC GIẢM</th>
                        <th>THỜI HẠN</th>
                        <th>LƯỢT CÒN</th>
                        <th>TRẠNG THÁI</th>
                        <th style="text-align: right;">THAO TÁC</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($promotions)): ?>
                        <tr>
                            <td colspan="7" style="text-align: center; padding: 40px; color: #94a3b8;">
                                Không tìm thấy mã khuyến mãi nào.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($promotions as $p): ?>
                            <?php
                            $isActive = in_array($p['danghoatdong'] ?? false, [true, 1, '1', 't', 'true'], true);
                            $percent = (float)($p['phantramgiam'] ?? 0);
                            $amount = (float)($p['sotiengiam'] ?? 0);
                            $maxDiscount = (float)($p['giamtoida'] ?? 0);
                            $minOrder = (float)($p['dontoithieu'] ?? $p['DonToiThieu'] ?? 0);
                            $remaining = (int)($p['luot_con'] ?? $p['soluotdung'] ?? 0);
                            ?>
                            <tr>
                                <td>
                                    <span class="code-pill <?= !$isActive ? 'inactive' : '' ?>">
                                        <?= htmlspecialchars($p['magiamgia'], ENT_QUOTES, 'UTF-8') ?>
                                    </span>
                                </td>
                                <td>
                                    <div style="max-width: 260px; font-weight: 500; color: #1e293b; line-height: 1.4;">
                                        <?= htmlspecialchars($p['mota'], ENT_QUOTES, 'UTF-8') ?>
                                    </div>
                                </td>
                                <td>
                                    <div class="discount-val">
                                        <?php if ($percent > 0 && $amount > 0): ?>
                                            <?= rtrim(rtrim(number_format($percent, 2, '.', ''), '0'), '.') ?>% + <?= number_format($amount, 0, ',', '.') ?>đ
                                        <?php elseif ($percent > 0): ?>
                                            <?= rtrim(rtrim(number_format($percent, 2, '.', ''), '0'), '.') ?>%
                                        <?php elseif ($amount > 0): ?>
                                            <?= number_format($amount, 0, ',', '.') ?>đ
                                        <?php else: ?>
                                            0đ
                                        <?php endif; ?>
                                    </div>
                                    <?php if ($maxDiscount > 0): ?>
                                        <div class="discount-sub">Tối đa <?= number_format($maxDiscount, 0, ',', '.') ?>đ</div>
                                    <?php elseif ($minOrder > 0): ?>
                                        <div class="discount-sub">Đơn từ <?= number_format($minOrder, 0, ',', '.') ?>đ</div>
                                    <?php endif; ?>
                                </td>
                                <td style="color: #475569; font-size: 12.5px;">
                                    <?= date('d/m/Y', strtotime($p['ngaybatdau'])) ?> - <?= date('d/m/Y', strtotime($p['ngayketthuc'])) ?>
                                </td>
                                <td style="font-weight: 700; color: #0f172a;">
                                    <?= number_format($remaining, 0, ',', '.') ?>
                                </td>
                                <td>
                                    <span class="status-pill <?= $isActive ? 'status-active' : 'status-inactive' ?>">
                                        <i class="far <?= $isActive ? 'fa-check-circle' : 'fa-times-circle' ?>"></i>
                                        <?= $isActive ? 'Đang bật' : 'Đã tắt' ?>
                                    </span>
                                </td>
                                <td style="text-align: right;">
                                    <form action="/admin/promotions/toggle/<?= rawurlencode($p['makhuyenmai']) ?>" method="POST" style="margin:0; display:inline;">
                                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token ?? '', ENT_QUOTES, 'UTF-8') ?>">
                                        <button type="submit" class="btn-toggle-promo <?= !$isActive ? 'btn-turn-on' : '' ?>">
                                            <i class="fas <?= $isActive ? 'fa-ban' : 'fa-check' ?>"></i>
                                            <?= $isActive ? 'Tắt mã' : 'Bật mã' ?>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="table-footer">
            <span style="color: #64748b; font-size: 13px;">
                Hiển thị <?= count($promotions) ?> trong tổng số <?= number_format($totalRecords ?? 0, 0, ',', '.') ?> mã khuyến mãi
            </span>
            <?php if (($totalPages ?? 1) > 1): ?>
                <div class="pagination-pills">
                    <?php if ($currentPage > 1): ?>
                        <a href="?page=<?= $currentPage - 1 ?>&tab=<?= urlencode($tab) ?>&search=<?= urlencode($search) ?>" class="page-pill">Trước</a>
                    <?php endif; ?>

                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                        <a href="?page=<?= $i ?>&tab=<?= urlencode($tab) ?>&search=<?= urlencode($search) ?>" class="page-pill <?= $i == $currentPage ? 'active' : '' ?>"><?= $i ?></a>
                    <?php endfor; ?>

                    <?php if ($currentPage < $totalPages): ?>
                        <a href="?page=<?= $currentPage + 1 ?>&tab=<?= urlencode($tab) ?>&search=<?= urlencode($search) ?>" class="page-pill">Sau</a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
    function togglePromoForm() {
        const formBox = document.getElementById('promoFormContainer');
        if (formBox.style.display === 'none') {
            formBox.style.display = 'block';
            formBox.scrollIntoView({
                behavior: 'smooth'
            });
        } else {
            formBox.style.display = 'none';
        }
    }
</script>