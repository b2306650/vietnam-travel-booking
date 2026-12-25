<style>
    /* Top Header */
    .page-header-wrapper {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 25px;
    }

    .header-title-box h1 {
        font-size: 26px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 6px;
    }

    .header-title-box p {
        color: #64748b;
        font-size: 13.5px;
        margin: 0;
    }

    .btn-refresh {
        background: #ccfbf1;
        color: #0f766e;
        border: none;
        padding: 9px 18px;
        border-radius: 12px;
        font-weight: 700;
        font-size: 13px;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        text-decoration: none;
        transition: 0.2s;
    }

    .btn-refresh:hover {
        background: #0d9488;
        color: #fff;
    }

    /* 4 Thẻ thống kê */
    .stat-cards-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 18px;
        margin-bottom: 25px;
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

    /* Card Bảng danh sách */
    .admin-table-card {
        background: #fff;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.02);
        border: 1px solid #f1f5f9;
        overflow: hidden;
    }

    /* Toolbar lọc & Tìm kiếm */
    .filter-toolbar {
        padding: 18px 25px;
        background: #fff;
        border-bottom: 1px solid #f1f5f9;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
    }

    .filter-tabs {
        display: flex;
        gap: 8px;
    }

    .filter-tab-btn {
        padding: 7px 16px;
        border-radius: 20px;
        font-size: 12.5px;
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

    .search-box {
        display: flex;
        gap: 8px;
        align-items: center;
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
        width: 280px;
        padding: 9px 15px 9px 36px;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        font-size: 13px;
        outline: none;
    }

    .btn-search {
        padding: 9px 20px;
        background: #044e47;
        color: white;
        border-radius: 12px;
        font-weight: 700;
        font-size: 13px;
        border: none;
        cursor: pointer;
    }

    /* Bảng dữ liệu */
    .premium-table {
        width: 100%;
        border-collapse: collapse;
    }

    .premium-table th {
        padding: 16px 25px;
        text-align: left;
        color: #64748b;
        font-size: 11.5px;
        text-transform: uppercase;
        font-weight: 800;
        letter-spacing: 0.5px;
        border-bottom: 1px solid #f1f5f9;
    }

    .premium-table td {
        padding: 15px 25px;
        border-bottom: 1px solid #f8fafc;
        vertical-align: middle;
        font-size: 13.5px;
    }

    .user-item {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .avatar-img {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        object-fit: cover;
    }

    .avatar-letter {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        background: #ccfbf1;
        color: #0f766e;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        font-size: 14px;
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

    .status-banned {
        background: #ffe4e6;
        color: #e11d48;
    }

    .btn-action {
        padding: 7px 15px;
        border-radius: 10px;
        font-weight: 700;
        font-size: 12.5px;
        border: none;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: 0.2s;
    }

    .btn-lock {
        background: #f1f5f9;
        color: #475569;
    }

    .btn-lock:hover {
        background: #fee2e2;
        color: #ef4444;
    }

    .btn-unlock {
        background: #ecfdf5;
        color: #059669;
    }

    .btn-unlock:hover {
        background: #10b981;
        color: #fff;
    }

    /* Footer phân trang */
    .table-footer {
        padding: 16px 25px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: #fff;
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
</style>


<!-- 4 Thẻ thống kê đầu trang -->
<div class="stat-cards-grid">
    <div class="stat-card">
        <div class="stat-card-info">
            <span>Tổng khách hàng</span>
            <b><?= number_format($stats['tong_khach'] ?? 0, 0, ',', '.') ?></b>
        </div>
        <div class="stat-icon icon-teal"><i class="fas fa-user-friends"></i></div>
    </div>
    <div class="stat-card">
        <div class="stat-card-info">
            <span>Đang hoạt động</span>
            <b><?= number_format($stats['dang_hoat_dong'] ?? 0, 0, ',', '.') ?></b>
        </div>
        <div class="stat-icon icon-blue"><i class="fas fa-shield-alt"></i></div>
    </div>
    <div class="stat-card">
        <div class="stat-card-info">
            <span>Đã đặt tour</span>
            <b><?= number_format($stats['da_dat_tour'] ?? 0, 0, ',', '.') ?></b>
        </div>
        <div class="stat-icon icon-brown"><i class="fas fa-shopping-bag"></i></div>
    </div>
    <div class="stat-card">
        <div class="stat-card-info">
            <span>Tài khoản bị khóa</span>
            <b style="color: #e11d48;"><?= number_format($stats['bi_khoa'] ?? 0, 0, ',', '.') ?></b>
        </div>
        <div class="stat-icon icon-red"><i class="fas fa-lock"></i></div>
    </div>
</div>

<!-- Card Bảng danh sách -->
<div class="admin-table-card">
    <div class="filter-toolbar">
        <div class="filter-tabs">
            <a href="/admin/users?tab=all<?= !empty($search) ? '&search=' . urlencode($search) : '' ?>"
                class="filter-tab-btn <?= ($tab ?? 'all') === 'all' ? 'active' : '' ?>">
                Tất cả (<?= number_format($stats['tong_khach'] ?? 0, 0, ',', '.') ?>)
            </a>
            <a href="/admin/users?tab=active<?= !empty($search) ? '&search=' . urlencode($search) : '' ?>"
                class="filter-tab-btn <?= ($tab ?? '') === 'active' ? 'active' : '' ?>">
                Hoạt động
            </a>
            <a href="/admin/users?tab=locked<?= !empty($search) ? '&search=' . urlencode($search) : '' ?>"
                class="filter-tab-btn <?= ($tab ?? '') === 'locked' ? 'active' : '' ?>">
                Đã khóa
            </a>
        </div>

        <form action="/admin/users" method="GET" class="search-box">
            <input type="hidden" name="tab" value="<?= htmlspecialchars($tab ?? 'all') ?>">
            <div class="search-input-wrapper">
                <i class="fas fa-search"></i>
                <input type="text" name="search" class="search-input" placeholder="Tìm tên, email hoặc ID..." value="<?= htmlspecialchars($search ?? '') ?>">
            </div>
            <button type="submit" class="btn-search">Tìm kiếm</button>
        </form>
    </div>

    <table class="premium-table">
        <thead>
            <tr>
                <th style="width: 100px;">ID</th>
                <th>THÀNH VIÊN</th>
                <th>ĐƠN ĐÃ ĐẶT</th>
                <th>TRẠNG THÁI</th>
                <th style="text-align: right;">HÀNH ĐỘNG</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($users)): ?>
                <tr>
                    <td colspan="5" style="text-align: center; padding: 40px; color: #94a3b8;">
                        Không có khách hàng nào phù hợp!
                    </td>
                </tr>
            <?php else: ?>
                <?php foreach ($users as $u): ?>
                    <?php
                    $is_banned = ($u['status'] === 'banned');
                    $avatar_char = mb_strtoupper(mb_substr(trim($u['username'] ?? 'U'), 0, 1, 'UTF-8'), 'UTF-8');
                    ?>
                    <tr>
                        <td style="font-weight: 700; color: #334155;">#<?= htmlspecialchars($u['id']) ?></td>
                        <td>
                            <div class="user-item">
                                <?php if (!empty($u['avatar']) && $u['avatar'] !== '/assets/images/default-avatar.svg'): ?>
                                    <img src="<?= htmlspecialchars($u['avatar']) ?>" class="avatar-img" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                    <div class="avatar-letter" style="display:none;"><?= $avatar_char ?></div>
                                <?php else: ?>
                                    <div class="avatar-letter"><?= $avatar_char ?></div>
                                <?php endif; ?>
                                <div>
                                    <b style="display: block; color: #0f172a;"><?= htmlspecialchars($u['username'] ?? '') ?></b>
                                    <small style="color: #64748b;"><?= htmlspecialchars($u['email'] ?? '') ?></small>
                                </div>
                            </div>
                        </td>
                        <td style="color: #334155; font-weight: 500;">
                            <?= (int)($u['total_trips'] ?? 0) ?> chuyến đi
                        </td>
                        <td>
                            <div class="status-pill <?= !$is_banned ? 'status-active' : 'status-banned' ?>">
                                <i class="far <?= !$is_banned ? 'fa-check-circle' : 'fa-times-circle' ?>"></i>
                                <?= !$is_banned ? 'Hoạt động' : 'Đã khóa' ?>
                            </div>
                        </td>
                        <td style="text-align: right;">
                            <form action="/admin/users/ban/<?= rawurlencode($u['id']) ?>" method="POST" style="margin:0; display:inline;" onsubmit="return confirm('Bạn có chắc muốn <?= $is_banned ? 'mở khóa' : 'khóa' ?> tài khoản này?');">
                                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token ?? '') ?>">
                                <button type="submit" class="btn-action <?= $is_banned ? 'btn-unlock' : 'btn-lock' ?>">
                                    <i class="fas <?= $is_banned ? 'fa-unlock' : 'fa-lock' ?>"></i>
                                    <?= $is_banned ? 'Mở khóa tài khoản' : 'Khóa tài khoản' ?>
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>

    <div class="table-footer">
        <span style="color: #64748b; font-size: 13px;">
            Hiển thị <?= count($users) ?> trong tổng số <?= number_format($totalRecords ?? 0, 0, ',', '.') ?> khách hàng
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