<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php
$userName    = $profile['username'] ?? $profile['ten'] ?? $profile['Ten'] ?? $_SESSION['username'] ?? 'Thành viên';
$userEmail   = $profile['email'] ?? $profile['Email'] ?? $_SESSION['email'] ?? 'Chưa cập nhật email';
$userPhone   = !empty($profile['sodienthoai']) ? $profile['sodienthoai'] : (!empty($profile['phone']) ? $profile['phone'] : 'Chưa cập nhật SĐT');
$createdAt   = $profile['created_at'] ?? $profile['ngaytao'] ?? $profile['NgayTao'] ?? null;
$userAvatar  = !empty($profile['avatar']) ? $profile['avatar'] : '/assets/images/default-avatar.svg';
$userCover   = !empty($profile['cover_image']) ? $profile['cover_image'] : 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?w=1600&q=80';
$completedTours = (int)($profileStats['completed_tours'] ?? 0);
$totalSpent = (float)($profileStats['total_spent'] ?? 0);
$totalSpentCompact = $totalSpent >= 1000000
    ? number_format($totalSpent / 1000000, 1, ',', '.') . 'tr'
    : number_format($totalSpent, 0, ',', '.') . 'đ';
$tourProgress = min(100, (int)round($completedTours / 10 * 100));
$spendingProgress = min(100, (int)round($totalSpent / 50000000 * 100));
$tourRanks = [
    ['name' => 'Đồng · Người Mới', 'range' => '1–3 tour', 'min' => 1, 'max' => 3, 'tone' => 'bronze', 'icon' => 'fa-seedling'],
    ['name' => 'Bạc · Lữ Khách', 'range' => '4–9 tour', 'min' => 4, 'max' => 9, 'tone' => 'silver', 'icon' => 'fa-compass'],
    ['name' => 'Vàng · Nhà Thám Hiểm', 'range' => '10–19 tour', 'min' => 10, 'max' => 19, 'tone' => 'gold', 'icon' => 'fa-mountain'],
    ['name' => 'Kim Cương · Đại Sứ', 'range' => '20+ tour', 'min' => 20, 'max' => PHP_INT_MAX, 'tone' => 'diamond', 'icon' => 'fa-gem'],
];
$spendingRanks = [
    ['name' => 'Thành viên Đồng', 'range' => '< 10tr', 'min' => 0, 'max' => 9999999, 'tone' => 'bronze', 'icon' => 'fa-medal'],
    ['name' => 'Thành viên Bạc', 'range' => '10–25tr', 'min' => 10000000, 'max' => 24999999, 'tone' => 'silver', 'icon' => 'fa-award'],
    ['name' => 'Vàng · Thân Thiết', 'range' => '25–50tr', 'min' => 25000000, 'max' => 50000000, 'tone' => 'gold', 'icon' => 'fa-crown'],
    ['name' => 'Bạch Kim · Thượng Khách', 'range' => '> 50tr', 'min' => 50000001, 'max' => PHP_INT_MAX, 'tone' => 'platinum', 'icon' => 'fa-gem'],
];
$currentTourRankName = 'Chưa có danh hiệu';
$currentTourRankTone = 'unranked';
$currentTourRankIcon = 'fa-compass';
foreach ($tourRanks as $rank) {
    if ($completedTours >= $rank['min'] && $completedTours <= $rank['max']) {
        $currentTourRankName = $rank['name'];
        $currentTourRankTone = $rank['tone'];
        $currentTourRankIcon = $rank['icon'];
        break;
    }
}
$currentSpendingRankName = 'Thành viên Đồng';
$currentSpendingRankTone = 'bronze';
$currentSpendingRankIcon = 'fa-medal';
foreach ($spendingRanks as $rank) {
    if ($totalSpent >= $rank['min'] && $totalSpent <= $rank['max']) {
        $currentSpendingRankName = $rank['name'];
        $currentSpendingRankTone = $rank['tone'];
        $currentSpendingRankIcon = $rank['icon'];
        break;
    }
}
?>

<style>
    :root {
        --teal-primary: #0d9488;
        --teal-dark: #0f766e;
        --teal-light: #f0fdfa;
        --teal-accent: #2dd4bf;
        --dark-slate: #0f172a;
        --text-gray: #64748b;
        --border-ui: #e2e8f0;
        --bg-soft: #f8fafc;
    }

    body {
        background-color: var(--bg-soft);
        font-family: 'Be Vietnam Pro', -apple-system, sans-serif;
        color: var(--dark-slate);
    }

    .profile-page-wrapper {
        padding-top: 110px;
        padding-bottom: 80px;
    }

    .profile-banner-card {
        background: white;
        border-radius: 28px;
        overflow: hidden;
        border: 1px solid var(--border-ui);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.03);
        margin-bottom: 35px;
    }

    .profile-cover-area {
        position: relative;
        height: 240px;
        background: linear-gradient(135deg, #0d9488, #0f766e);
        overflow: hidden;
    }

    .profile-cover-area img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: 0.3s;
    }

    .btn-edit-cover-photo {
        position: absolute;
        bottom: 16px;
        right: 24px;
        background: rgba(15, 23, 42, 0.7);
        backdrop-filter: blur(8px);
        color: #ffffff;
        border: 1px solid rgba(255, 255, 255, 0.3);
        border-radius: 50px;
        padding: 8px 18px;
        font-size: 12.5px;
        font-weight: 750;
        cursor: pointer;
        transition: 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .btn-edit-cover-photo:hover {
        background: rgba(13, 148, 136, 0.9);
        color: white;
    }

    .profile-info-strip {
        padding: 0 35px 25px;
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        position: relative;
        flex-wrap: wrap;
        gap: 20px;
    }

    .avatar-name-cluster {
        display: flex;
        align-items: flex-end;
        gap: 25px;
    }

    .avatar-super-wrap {
        position: relative;
        width: 120px;
        height: 120px;
        border-radius: 50%;
        border: 5px solid #ffffff;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.12);
        margin-top: -60px;
        background: #ffffff;
        flex-shrink: 0;
    }

    .avatar-super-wrap img {
        width: 100%;
        height: 100%;
        border-radius: 50%;
        object-fit: cover;
    }

    .btn-camera-avatar {
        position: absolute;
        bottom: 4px;
        right: 4px;
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: var(--teal-primary);
        color: white;
        border: 2.5px solid #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 13px;
        cursor: pointer;
        box-shadow: 0 3px 10px rgba(0, 0, 0, 0.2);
        transition: 0.2s;
    }

    .btn-camera-avatar:hover {
        background: var(--teal-dark);
        transform: scale(1.1);
    }

    .user-text-details h1 {
        font-size: 25px;
        font-weight: 900;
        color: var(--dark-slate);
        margin: 0 0 4px 0;
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .badge-member-rank {
        background: #ecfdf5;
        color: var(--teal-primary);
        border: 1px solid #a7f3d0;
        padding: 4px 9px;
        border-radius: 50px;
        font-size: 9px;
        font-weight: 800;
        letter-spacing: 0;
        white-space: normal;
    }

    .profile-rank-badges {
        display: inline-flex;
        flex-wrap: wrap;
        gap: 5px;
    }

    .profile-rank-badges .badge-member-rank {
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }

    .user-text-details p {
        font-size: 13.5px;
        color: var(--text-gray);
        margin: 0;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .header-btns {
        display: flex;
        gap: 12px;
        margin-bottom: 5px;
    }

    .btn-edit-all {
        background: #f1f5f9;
        color: #334155;
        border: 1px solid var(--border-ui);
        padding: 10px 22px;
        border-radius: 50px;
        font-weight: 700;
        font-size: 13.5px;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: 0.2s;
    }

    .btn-edit-all:hover {
        background: #e2e8f0;
        color: var(--teal-primary);
    }

    .btn-tours-nav {
        background: var(--teal-primary);
        color: white !important;
        padding: 10px 24px;
        border-radius: 50px;
        font-weight: 800;
        font-size: 13.5px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        box-shadow: 0 4px 15px rgba(13, 148, 136, 0.25);
        transition: 0.2s;
    }

    .btn-tours-nav:hover {
        background: var(--teal-dark);
        transform: translateY(-2px);
    }

    .profile-content-grid {
        display: grid;
        grid-template-columns: 320px 1fr;
        gap: 30px;
        align-items: flex-start;
    }

    .profile-card-box {
        background: white;
        border-radius: 24px;
        padding: 26px;
        border: 1px solid var(--border-ui);
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.02);
        margin-bottom: 25px;
    }

    .box-title-sm {
        font-size: 15.5px;
        font-weight: 850;
        color: var(--dark-slate);
        margin-bottom: 18px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .stats-2col-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
        margin-bottom: 22px;
    }

    .stat-badge-box {
        padding: 14px 10px;
        border-radius: 16px;
        text-align: center;
        background: #f8fafc;
        border: 1px solid var(--border-ui);
    }

    .stat-badge-box.teal {
        background: var(--teal-light);
        border-color: #ccfbf1;
    }

    .stat-badge-box strong {
        display: block;
        font-size: 22px;
        font-weight: 900;
        color: var(--teal-primary);
        line-height: 1;
        margin-bottom: 4px;
    }

    .stat-badge-box span {
        font-size: 11px;
        font-weight: 700;
        color: var(--text-gray);
        text-transform: uppercase;
    }

    .account-meta-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .account-meta-list li {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 11px 0;
        border-bottom: 1px solid #f8fafc;
        font-size: 13.5px;
        color: #475569;
    }

    .account-meta-list li:last-child {
        border-bottom: none;
    }

    .account-meta-list i {
        color: var(--teal-primary);
        width: 18px;
        text-align: center;
    }

    .rank-category+.rank-category {
        margin-top: 20px;
    }

    .rank-category-title {
        margin-bottom: 9px;
        color: var(--text-gray);
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .25px;
        text-transform: uppercase;
    }

    .rank-list {
        display: grid;
        gap: 7px;
    }

    .rank-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 8px 10px;
        border: 1px solid var(--border-ui);
        border-radius: 12px;
        background: var(--bg-soft);
        color: #475569;
        font-size: 11px;
    }

    .rank-item strong {
        color: inherit;
        font-size: 11px;
    }

    .rank-item.current {
        box-shadow: 0 0 0 1px currentColor;
        font-weight: 750;
    }

    .rank-current-label {
        flex-shrink: 0;
        font-size: 9px;
        font-weight: 800;
    }

    .rank-item.rank-bronze,
    .badge-member-rank.rank-bronze {
        color: #a45116;
        border-color: #fed7aa;
        background: #fff7ed;
    }

    .rank-item.rank-silver,
    .badge-member-rank.rank-silver {
        color: #475569;
        border-color: #cbd5e1;
        background: #f1f5f9;
    }

    .rank-item.rank-gold,
    .badge-member-rank.rank-gold {
        color: #9a6700;
        border-color: #fde68a;
        background: #fefce8;
    }

    .rank-item.rank-diamond,
    .badge-member-rank.rank-diamond {
        color: #0e7490;
        border-color: #a5f3fc;
        background: #ecfeff;
    }

    .rank-item.rank-platinum,
    .badge-member-rank.rank-platinum {
        color: #6d28d9;
        border-color: #ddd6fe;
        background: #f5f3ff;
    }

    .badge-member-rank.rank-unranked {
        color: var(--text-gray);
        border-color: var(--border-ui);
        background: var(--bg-soft);
    }

    .action-banner-flex {
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: linear-gradient(135deg, #0d9488, #0f766e);
        color: white;
        border-radius: 24px;
        padding: 28px;
        margin-bottom: 25px;
        box-shadow: 0 10px 25px rgba(13, 148, 136, 0.2);
    }

    .action-banner-flex h3 {
        font-size: 20px;
        font-weight: 900;
        margin-bottom: 4px;
    }

    .action-banner-flex p {
        font-size: 13.5px;
        opacity: 0.9;
        margin: 0;
    }

    .member-progress-card {
        background: white;
        border: 1px solid var(--border-ui);
        border-radius: 24px;
        padding: 26px;
        margin-bottom: 25px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.02);
    }

    .member-progress-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px;
    }

    .member-progress-item {
        padding: 18px;
        border: 1px solid var(--border-ui);
        border-radius: 16px;
        background: var(--bg-soft);
    }

    .member-progress-heading {
        display: flex;
        justify-content: space-between;
        gap: 10px;
        color: var(--text-gray);
        font-size: 12px;
        margin-bottom: 10px;
    }

    .member-progress-item h4 {
        margin: 0 0 10px;
        color: var(--dark-slate);
        font-size: 15px;
        font-weight: 800;
    }

    .member-progress-track {
        height: 7px;
        overflow: hidden;
        border-radius: 99px;
        background: #e2e8f0;
    }

    .member-progress-fill {
        height: 100%;
        border-radius: inherit;
        background: var(--teal-primary);
    }

    .member-progress-note {
        margin: 9px 0 0;
        color: var(--text-gray);
        font-size: 11.5px;
    }

    .btn-banner-white {
        background: white;
        color: var(--teal-primary);
        padding: 10px 24px;
        border-radius: 50px;
        font-weight: 800;
        font-size: 13px;
        text-decoration: none;
        white-space: nowrap;
        transition: 0.2s;
    }

    .btn-banner-white:hover {
        background: var(--teal-accent);
        color: var(--dark-slate);
    }

    .dashboard-action-card {
        background: white;
        border-radius: 24px;
        padding: 28px;
        border: 1px solid var(--border-ui);
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.02);
    }

    .shortcuts-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px;
    }

    .shortcut-item {
        background: #f8fafc;
        border-radius: 18px;
        padding: 20px 18px;
        border: 1px solid var(--border-ui);
        text-decoration: none;
        color: inherit;
        transition: 0.3s;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .shortcut-item:hover {
        background: white;
        transform: translateY(-4px);
        box-shadow: 0 12px 25px rgba(13, 148, 136, 0.08);
        border-color: rgba(13, 148, 136, 0.3);
    }

    .shortcut-icon {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        background: white;
        color: var(--teal-primary);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 19px;
        margin-bottom: 14px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.04);
    }

    .shortcut-item h4 {
        font-size: 15px;
        font-weight: 800;
        color: var(--dark-slate);
        margin-bottom: 4px;
    }

    .shortcut-item p {
        font-size: 12.5px;
        color: var(--text-gray);
        margin: 0;
        line-height: 1.5;
    }

    .modal-backdrop-custom {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(15, 23, 42, 0.6);
        backdrop-filter: blur(5px);
        z-index: 9999;
        align-items: center;
        justify-content: center;
    }

    .modal-box-edit {
        background: white;
        border-radius: 26px;
        padding: 30px;
        width: 90%;
        max-width: 500px;
        max-height: 90vh;
        overflow-y: auto;
        box-shadow: 0 25px 60px rgba(0, 0, 0, 0.2);
    }

    @media (max-width: 991px) {
        .profile-content-grid {
            grid-template-columns: 1fr;
        }

        .profile-info-strip {
            flex-direction: column;
            align-items: flex-start;
        }

        .shortcuts-grid {
            grid-template-columns: 1fr;
        }

        .member-progress-grid {
            grid-template-columns: 1fr;
        }

        .action-banner-flex {
            flex-direction: column;
            text-align: center;
            gap: 15px;
        }
    }
</style>

<form id="avatarUploadForm" action="/profile/avatar" method="POST" enctype="multipart/form-data" style="display:none;">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token ?? '', ENT_QUOTES, 'UTF-8') ?>">
    <input type="file" id="directAvatarInput" name="avatar" accept="image/jpeg,image/png,image/webp" onchange="document.getElementById('avatarUploadForm').submit();">
</form>

<form id="coverUploadForm" action="/profile/cover" method="POST" enctype="multipart/form-data" style="display:none;">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token ?? '', ENT_QUOTES, 'UTF-8') ?>">
    <input type="file" id="directCoverInput" name="cover" accept="image/jpeg,image/png,image/webp" onchange="document.getElementById('coverUploadForm').submit();">
</form>

<main class="profile-page-wrapper">
    <div class="container">

        <?php if (!empty($profileSuccess)): ?>
            <div class="alert alert-success rounded-4 mb-4 shadow-sm" role="status"><i class="fas fa-check-circle me-2"></i><?= htmlspecialchars(match ($profileSuccess) {
                                                                                                                                'avatar_updated' => 'Cập nhật ảnh đại diện thành công!',
                                                                                                                                'cover_updated'  => 'Cập nhật ảnh bìa thành công!',
                                                                                                                                default          => 'Cập nhật thông tin thành công!'
                                                                                                                            }, ENT_QUOTES, 'UTF-8') ?></div>
        <?php elseif (!empty($profileError)): ?>
            <div class="alert alert-danger rounded-4 mb-4 shadow-sm" role="alert"><i class="fas fa-exclamation-triangle me-2"></i><?= htmlspecialchars(match ($profileError) {
                                                                                                                                        'unsupported_format'      => 'Ảnh không đúng định dạng. Hãy chọn JPG, PNG hoặc WebP.',
                                                                                                                                        'upload_failed'           => 'Tải ảnh lên thất bại. Vui lòng thử lại.',
                                                                                                                                        'invalid_image'           => 'Ảnh không hợp lệ hoặc vượt quá 10 MB.',
                                                                                                                                        'cover_storage_not_ready' => 'Chưa cập nhật cấu trúc cơ sở dữ liệu ảnh bìa. Vui lòng chạy migration trước.',
                                                                                                                                        'username'                => 'Tên hiển thị không được để trống và tối đa 50 ký tự.',
                                                                                                                                        'username_taken'          => 'Tên hiển thị này đã có người sử dụng.',
                                                                                                                                        'phone'                   => 'Số điện thoại không hợp lệ (chỉ gồm 8–15 chữ số).',
                                                                                                                                        default                   => 'Có lỗi xảy ra, vui lòng thử lại!'
                                                                                                                                    }, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>

        <section class="profile-banner-card">
            <div class="profile-cover-area">
                <img id="liveCoverImg" src="<?= htmlspecialchars($userCover, ENT_QUOTES, 'UTF-8') ?>" alt="Cover Photo" onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1507525428034-b723cf961d3e?w=1600&q=80'">
                <button type="button" class="btn-edit-cover-photo" onclick="document.getElementById('directCoverInput').click();">
                    <i class="fas fa-camera"></i> Đổi Ảnh Bìa
                </button>
            </div>

            <div class="profile-info-strip">
                <div class="avatar-name-cluster">
                    <div class="avatar-super-wrap">
                        <img id="liveAvatarImg" src="<?= htmlspecialchars($userAvatar, ENT_QUOTES, 'UTF-8') ?>" alt="Avatar" onerror="this.onerror=null;this.src='/assets/images/default-avatar.svg'">
                        <button type="button" class="btn-camera-avatar" onclick="document.getElementById('directAvatarInput').click();" title="Đổi ảnh đại diện">
                            <i class="fas fa-camera"></i>
                        </button>
                    </div>

                    <div class="user-text-details">
                        <h1>
                            <?= htmlspecialchars($userName, ENT_QUOTES, 'UTF-8') ?>
                            <span class="profile-rank-badges">
                                <span class="badge-member-rank rank-<?= htmlspecialchars($currentTourRankTone, ENT_QUOTES, 'UTF-8') ?>"><i class="fas <?= htmlspecialchars($currentTourRankIcon, ENT_QUOTES, 'UTF-8') ?>"></i> Danh hiệu: <?= htmlspecialchars($currentTourRankName, ENT_QUOTES, 'UTF-8') ?></span>
                                <span class="badge-member-rank rank-<?= htmlspecialchars($currentSpendingRankTone, ENT_QUOTES, 'UTF-8') ?>"><i class="fas <?= htmlspecialchars($currentSpendingRankIcon, ENT_QUOTES, 'UTF-8') ?>"></i> Cấp độ: <?= htmlspecialchars($currentSpendingRankName, ENT_QUOTES, 'UTF-8') ?></span>
                            </span>
                        </h1>
                        <p>
                            <i class="far fa-envelope"></i> <?= htmlspecialchars($userEmail, ENT_QUOTES, 'UTF-8') ?>
                        </p>
                    </div>
                </div>

                <div class="header-btns">
                    <button type="button" class="btn-edit-all" onclick="document.getElementById('editProfileModal').style.display='flex';">
                        <i class="far fa-edit"></i> Chỉnh Sửa Profile
                    </button>
                    <a href="/my-bookings" class="btn-tours-nav">
                        <i class="fas fa-ticket-alt"></i> Tour Đã Đặt
                    </a>
                </div>
            </div>
        </section>

        <div class="profile-content-grid">

            <aside class="profile-sidebar">
                <div class="profile-card-box">
                    <div class="box-title-sm">
                        <i class="fas fa-chart-pie text-teal" style="color: var(--teal-primary);"></i> Chỉ Số Hành Trình
                    </div>

                    <div class="stats-2col-row">
                        <div class="stat-badge-box teal">
                            <strong><?= number_format($completedTours) ?></strong>
                            <span>Tour hoàn thành</span>
                        </div>
                        <div class="stat-badge-box">
                            <strong><?= htmlspecialchars($totalSpentCompact, ENT_QUOTES, 'UTF-8') ?></strong>
                            <span>Chi tiêu chuyến đi</span>
                        </div>
                    </div>

                    <div class="box-title-sm border-top pt-3">
                        <i class="fas fa-id-card text-teal" style="color: var(--teal-primary);"></i> Chi Tiết Tài Khoản
                    </div>

                    <ul class="account-meta-list">
                        <li>
                            <i class="fas fa-phone"></i>
                            <span>SĐT: <strong><?= htmlspecialchars($userPhone, ENT_QUOTES, 'UTF-8') ?></strong></span>
                        </li>
                        <li>
                            <i class="far fa-calendar-check"></i>
                            <span>Gia nhập: <strong><?= !empty($createdAt) ? date('d/m/Y', strtotime($createdAt)) : date('d/m/Y') ?></strong></span>
                        </li>
                        <li>
                            <i class="fas fa-map-marker-alt"></i>
                            <span>Khu vực: <strong>Việt Nam</strong></span>
                        </li>
                        <li>
                            <i class="fas fa-shield-alt"></i>
                            <span>Trạng thái: <strong class="text-success">Đang hoạt động</strong></span>
                        </li>
                    </ul>
                </div>

                <section class="profile-card-box">
                    <div class="box-title-sm">
                        <i class="fas fa-trophy" style="color: var(--teal-primary);"></i> Phân Hạng Danh Hiệu
                    </div>

                    <div class="rank-category">
                        <div class="rank-category-title">Danh hiệu theo số tour hoàn thành</div>
                        <div class="rank-list">
                            <?php foreach ($tourRanks as $rank): ?>
                                <?php $isCurrentRank = $completedTours >= $rank['min'] && $completedTours <= $rank['max']; ?>
                                <div class="rank-item rank-<?= htmlspecialchars($rank['tone'], ENT_QUOTES, 'UTF-8') ?> <?= $isCurrentRank ? 'current' : '' ?>">
                                    <strong><i class="fas <?= htmlspecialchars($rank['icon'], ENT_QUOTES, 'UTF-8') ?> me-1"></i><?= htmlspecialchars($rank['name'], ENT_QUOTES, 'UTF-8') ?></strong>
                                    <span>
                                        <?= htmlspecialchars($rank['range'], ENT_QUOTES, 'UTF-8') ?>
                                        <?php if ($isCurrentRank): ?>
                                            <span class="rank-current-label">(Hiện tại)</span>
                                        <?php endif; ?>
                                    </span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="rank-category">
                        <div class="rank-category-title">Cấp độ theo chi tiêu</div>
                        <div class="rank-list">
                            <?php foreach ($spendingRanks as $rank): ?>
                                <?php $isCurrentRank = $totalSpent >= $rank['min'] && $totalSpent <= $rank['max']; ?>
                                <div class="rank-item rank-<?= htmlspecialchars($rank['tone'], ENT_QUOTES, 'UTF-8') ?> <?= $isCurrentRank ? 'current' : '' ?>">
                                    <strong><i class="fas <?= htmlspecialchars($rank['icon'], ENT_QUOTES, 'UTF-8') ?> me-1"></i><?= htmlspecialchars($rank['name'], ENT_QUOTES, 'UTF-8') ?></strong>
                                    <span>
                                        <?= htmlspecialchars($rank['range'], ENT_QUOTES, 'UTF-8') ?>
                                        <?php if ($isCurrentRank): ?>
                                            <span class="rank-current-label">(Hiện tại)</span>
                                        <?php endif; ?>
                                    </span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </section>
            </aside>

            <main class="profile-main-area">

                <div class="action-banner-flex">
                    <div>
                        <h3>Lịch Trình Của Bạn</h3>
                        <p>Xem danh sách vé điện tử, tình trạng thanh toán và ngày khởi hành các tour bạn đã đặt.</p>
                    </div>
                    <a href="/my-bookings" class="btn-banner-white">
                        Xem Vé Của Tôi <i class="fas fa-arrow-right ms-1"></i>
                    </a>
                </div>

                <section class="member-progress-card">
                    <div class="box-title-sm">
                        <i class="fas fa-award" style="color: var(--teal-primary);"></i> Cấp Độ Thành Viên
                    </div>
                    <div class="member-progress-grid">
                        <div class="member-progress-item">
                            <div class="member-progress-heading">
                                <span><i class="fas fa-route me-1"></i> Hành trình</span>
                                <strong><?= number_format($completedTours) ?> / 10 tour</strong>
                            </div>
                            <h4>Lữ Khách Khám Phá</h4>
                            <div class="member-progress-track" role="progressbar" aria-label="Tiến độ hoàn thành 10 tour" aria-valuenow="<?= $tourProgress ?>" aria-valuemin="0" aria-valuemax="100">
                                <div class="member-progress-fill" style="width: <?= $tourProgress ?>%;"></div>
                            </div>
                            <p class="member-progress-note">Mốc tham khảo: hoàn thành 10 tour.</p>
                        </div>
                        <div class="member-progress-item">
                            <div class="member-progress-heading">
                                <span><i class="fas fa-wallet me-1"></i> Chi tiêu đã thanh toán</span>
                                <strong><?= htmlspecialchars($totalSpentCompact, ENT_QUOTES, 'UTF-8') ?> / 50tr</strong>
                            </div>
                            <h4>Khách Thân Thiết</h4>
                            <div class="member-progress-track" role="progressbar" aria-label="Tiến độ chi tiêu 50 triệu đồng" aria-valuenow="<?= $spendingProgress ?>" aria-valuemin="0" aria-valuemax="100">
                                <div class="member-progress-fill" style="width: <?= $spendingProgress ?>%;"></div>
                            </div>
                            <p class="member-progress-note">Chỉ tính đơn đã thanh toán thành công.</p>
                        </div>
                    </div>
                </section>

                <div class="dashboard-action-card">
                    <div class="box-title-sm">
                        <i class="fas fa-bolt text-teal" style="color: var(--teal-primary);"></i> Tiện Ích Trải Nghiệm 4.0
                    </div>

                    <div class="shortcuts-grid">
                        <a href="javascript:void(0)" onclick="if(typeof togglePandaChat === 'function') togglePandaChat();" class="shortcut-item">
                            <div>
                                <div class="shortcut-icon"><i class="fas fa-robot"></i></div>
                                <h4>Gấu Phượt Thủ AI</h4>
                                <p>Tư vấn lịch trình, ẩm thực và giá vé tức thì 24/7.</p>
                            </div>
                        </a>

                        <a href="/tours" class="shortcut-item">
                            <div>
                                <div class="shortcut-icon"><i class="fas fa-camera"></i></div>
                                <h4>Tìm Tour Bằng Ảnh</h4>
                                <p>Sử dụng AI nhận diện danh lam thắng cảnh qua ảnh chụp.</p>
                            </div>
                        </a>

                        <a href="/community" class="shortcut-item">
                            <div>
                                <div class="shortcut-icon"><i class="fas fa-comments"></i></div>
                                <h4>Diễn Đàn Du Lịch</h4>
                                <p>Chia sẻ khoảnh khắc và kinh nghiệm xê dịch cùng bạn bè.</p>
                            </div>
                        </a>

                        <a href="/contact" class="shortcut-item">
                            <div>
                                <div class="shortcut-icon"><i class="fas fa-headset"></i></div>
                                <h4>Liên Hệ Hỗ Trợ</h4>
                                <p>Gửi yêu cầu trực tiếp cho nhân viên Vietnam Travel.</p>
                            </div>
                        </a>
                    </div>
                </div>

            </main>
        </div>

    </div>
</main>

<div id="editProfileModal" class="modal-backdrop-custom">
    <div class="modal-box-edit">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="fw-bold m-0" style="color: var(--dark-slate);">Chỉnh Sửa Thông Tin</h4>
            <button type="button" class="btn-close" onclick="document.getElementById('editProfileModal').style.display='none';"></button>
        </div>

        <form action="/profile/update" method="POST">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token ?? '', ENT_QUOTES, 'UTF-8') ?>">

            <div class="mb-3">
                <label class="form-label small fw-bold text-muted">Họ và tên hiển thị *</label>
                <input type="text" name="username" class="form-control rounded-pill px-3 py-2" maxlength="50" required value="<?= htmlspecialchars($userName, ENT_QUOTES, 'UTF-8') ?>">
            </div>

            <div class="mb-4">
                <label class="form-label small fw-bold text-muted">Số điện thoại liên hệ</label>
                <input type="text" name="phone" class="form-control rounded-pill px-3 py-2" maxlength="15" placeholder="VD: 0912345678" value="<?= htmlspecialchars($userPhone !== 'Chưa cập nhật SĐT' ? $userPhone : '', ENT_QUOTES, 'UTF-8') ?>">
            </div>

            <div class="d-flex justify-content-end gap-2 pt-2 border-top">
                <button type="button" class="btn btn-light rounded-pill px-4 fw-bold" onclick="document.getElementById('editProfileModal').style.display='none';">Hủy</button>
                <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold" style="background: var(--teal-primary); border: none;">Lưu Thay Đổi</button>
            </div>
        </form>
    </div>
</div>

<script>
    window.onclick = function(event) {
        const modal = document.getElementById('editProfileModal');
        if (event.target === modal) {
            modal.style.display = "none";
        }
    }
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>