<?php require_once __DIR__ . '/layouts/header.php'; ?>

<?php
$openPostId = $_GET['open_post'] ?? 0;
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

    /* ĐẨY TRANG XUỐNG DƯỚI THANH MENU ĐỂ KHÔNG BỊ CHE */
    .community-page-wrapper {
        padding-top: 100px;
        padding-bottom: 80px;
    }

    /* 1. HERO BANNER CỘNG ĐỒNG BO TRÒN SANG TRỌNG */
    .community-hero {
        display: grid;
        grid-template-columns: minmax(0, 1fr) minmax(260px, .82fr);
        min-height: 175px;
        margin-bottom: 14px;
        overflow: hidden;
        border: 1px solid var(--border-ui);
        border-radius: 22px;
        background: #fff;
        box-shadow: 0 8px 26px rgba(15, 23, 42, .04);
    }

    .community-hero-copy {
        align-self: center;
        padding: 22px 28px;
    }

    .community-hero-image {
        width: 100%;
        height: 100%;
        min-height: 175px;
        object-fit: cover;
    }

    .community-hero-stats {
        display: flex;
        flex-wrap: wrap;
        gap: 20px;
        margin-top: 15px;
    }

    .community-hero-stat strong {
        display: block;
        color: var(--teal-dark);
        font-size: 15px;
        font-weight: 850;
        line-height: 1.15;
    }

    .community-hero-stat span {
        color: var(--text-gray);
        font-size: 9px;
    }

    .community-tag-filter {
        display: flex;
        flex-wrap: wrap;
        gap: 7px;
        margin: 0 0 20px;
        padding: 10px 12px;
        border: 1px solid var(--border-ui);
        border-radius: 15px;
        background: rgba(255, 255, 255, .92);
    }

    .hero-badge-tag {
        background: var(--teal-light);
        color: var(--teal-dark);
        padding: 5px 11px;
        border-radius: 50px;
        font-size: 10px;
        font-weight: 800;
        margin-bottom: 9px;
        display: inline-block;
        border: 1px solid #ccfbf1;
    }

    .community-hero h1 {
        color: var(--dark-slate);
        font-size: 30px;
        font-weight: 900;
        letter-spacing: -.5px;
        margin-bottom: 6px;
    }

    .community-hero p {
        font-size: 12px;
        color: var(--text-gray);
        max-width: 550px;
        margin: 0;
    }

    /* 2. BỐ CỤC 2 CỘT */
    .comm-layout-grid {
        display: grid;
        grid-template-columns: 1fr 340px;
        gap: 30px;
        align-items: flex-start;
    }

    /* 3. KHUNG SOẠN BÀI VIẾT */
    .post-composer-card {
        background: white;
        border-radius: 24px;
        padding: 25px;
        border: 1px solid var(--border-ui);
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.02);
        margin-bottom: 30px;
    }

    .composer-header {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 15px;
    }

    .composer-avatar {
        width: 44px;
        height: 44px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid #ccfbf1;
    }

    .post-textarea {
        width: 100%;
        border: 1px solid var(--border-ui);
        outline: none;
        background: #f8fafc;
        border-radius: 16px;
        padding: 16px 20px;
        font-size: 14.5px;
        font-family: inherit;
        resize: none;
        transition: 0.3s;
    }

    .post-textarea:focus {
        background: white;
        border-color: var(--teal-primary);
        box-shadow: 0 0 0 4px rgba(13, 148, 136, 0.08);
    }

    /* KHUNG XEM TRƯỚC ẢNH UPLOAD */
    .composer-img-preview-box {
        position: relative;
        display: inline-block;
        margin-top: 12px;
        border-radius: 12px;
        overflow: hidden;
        max-height: 160px;
        border: 1px solid var(--border-ui);
    }

    .composer-img-preview-box img {
        height: 140px;
        width: auto;
        display: block;
    }

    .btn-remove-preview {
        position: absolute;
        top: 6px;
        right: 6px;
        width: 24px;
        height: 24px;
        background: rgba(239, 68, 68, 0.9);
        color: white;
        border-radius: 50%;
        border: none;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 11px;
        cursor: pointer;
    }

    .composer-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 15px;
        padding-top: 15px;
        border-top: 1px solid #f1f5f9;
    }

    .composer-tag-picker {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 7px;
        margin-top: 12px;
    }

    .composer-tag-label {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        margin: 0;
        padding: 6px 10px;
        border: 1px solid var(--border-ui);
        border-radius: 999px;
        background: #f8fafc;
        color: #475569;
        font-size: 11px;
        font-weight: 700;
        cursor: pointer;
        transition: .2s;
    }

    .composer-tag-label.selected {
        border-color: #99f6e4;
        background: var(--teal-light);
        color: var(--teal-dark);
    }

    .composer-tag-label input {
        accent-color: var(--teal-primary);
        margin: 0;
    }

    .community-tag-filter-button {
        display: inline-flex;
        align-items: center;
        border: 1px solid var(--border-ui);
        border-radius: 999px;
        padding: 7px 13px;
        background: #fff;
        color: #475569;
        font-size: 11px;
        font-weight: 750;
        text-decoration: none;
        transition: .2s;
    }

    .community-tag-filter-button:hover,
    .community-tag-filter-button.active {
        border-color: var(--teal-primary);
        background: var(--teal-primary);
        color: #fff;
    }

    .post-tag-list {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        margin: -4px 0 12px;
    }

    .post-tag-chip {
        display: inline-flex;
        border: 1px solid #ccebe7;
        border-radius: 999px;
        padding: 4px 9px;
        background: #effaf8;
        color: #0f766e;
        font-size: 10px;
        font-weight: 750;
        text-decoration: none;
    }

    .post-tag-chip:hover {
        background: #d7f0ee;
        color: #115e59;
    }

    .btn-attach {
        background: #f1f5f9;
        color: #475569;
        border: none;
        padding: 8px 18px;
        border-radius: 50px;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: 0.2s;
    }

    .btn-attach:hover {
        background: #ccfbf1;
        color: var(--teal-primary);
    }

    .btn-submit-post {
        background: var(--teal-primary);
        color: white;
        border: none;
        padding: 10px 28px;
        border-radius: 50px;
        font-weight: 800;
        font-size: 13.5px;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: 0.2s;
        box-shadow: 0 4px 15px rgba(13, 148, 136, 0.3);
    }

    .btn-submit-post:hover {
        background: var(--teal-dark);
        transform: translateY(-2px);
    }

    /* 4. POST CARD STYLE */
    .post-card-item {
        background: white;
        border-radius: 24px;
        padding: 26px;
        border: 1px solid var(--border-ui);
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.02);
        margin-bottom: 25px;
        transition: 0.3s;
    }

    .post-card-item:hover {
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.06);
    }

    .community-feed-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin: 0 0 16px;
        padding: 12px 14px;
        border: 1px solid var(--border-ui);
        border-radius: 18px;
        background: rgba(255, 255, 255, 0.92);
        box-shadow: 0 4px 16px rgba(15, 23, 42, 0.03);
    }

    .community-feed-toolbar strong {
        color: var(--dark-slate);
        font-size: 14px;
    }

    .community-sort-select {
        min-width: 170px;
        border: 1px solid #cbd5e1;
        border-radius: 50px;
        background: #f8fafc;
        color: #334155;
        padding: 8px 36px 8px 14px;
        font-size: 12.5px;
        font-weight: 700;
    }

    .community-sort-select:focus {
        border-color: var(--teal-primary);
        box-shadow: 0 0 0 3px rgba(13, 148, 136, 0.10);
    }

    .post-author-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 16px;
    }

    .author-info-wrap {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .author-avatar {
        width: 46px;
        height: 46px;
        border-radius: 50%;
        object-fit: cover;
    }

    .author-name {
        font-weight: 800;
        font-size: 15px;
        color: var(--dark-slate);
        margin-bottom: 2px;
    }

    .post-time {
        font-size: 12px;
        color: var(--text-gray);
    }

    .post-body-text {
        font-size: 15px;
        line-height: 1.65;
        color: #334155;
        margin-bottom: 18px;
        white-space: pre-line;
    }

    /* ĐOẠN MỚI: GIỮ NGUYÊN 100% TỶ LỆ ẢNH GỐC, KHÔNG BAO GIỜ BỊ XÉN */
    .post-image-attachment {
        border-radius: 18px;
        overflow: hidden;
        margin-bottom: 18px;
        background: #f8fafc;
        border: 1px solid var(--border-ui);
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .post-image-attachment img {
        width: 100%;
        height: auto;
        /* Tự động co giãn theo tỷ lệ thực của ảnh */
        max-height: 580px;
        /* Không để ảnh quá dài chiếm hết màn hình */
        object-fit: contain;
        /* Đảm bảo nhìn thấy trọn vẹn toàn bộ bức ảnh */
        display: block;
        cursor: pointer;
        transition: transform 0.25s ease;
    }

    .post-image-attachment img:hover {
        opacity: 0.96;
    }

    /* THANH HÀNH ĐỘNG DƯỚI BÀI VIẾT */
    .post-actions-bar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding-top: 14px;
        border-top: 1px solid #f1f5f9;
    }

    .action-pill-btn {
        background: #f8fafc;
        border: 1px solid var(--border-ui);
        padding: 7px 16px;
        border-radius: 50px;
        color: #475569;
        font-weight: 700;
        font-size: 13px;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: 0.2s;
    }

    .action-pill-btn:hover {
        background: #ccfbf1;
        color: var(--teal-primary);
        border-color: #2dd4bf;
    }

    /* 5. SIDEBAR */
    .comm-sidebar {
        position: sticky;
        top: 100px;
    }

    .sidebar-widget {
        background: white;
        border-radius: 22px;
        padding: 24px;
        border: 1px solid var(--border-ui);
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.02);
        margin-bottom: 24px;
    }

    .widget-title {
        font-size: 16px;
        font-weight: 850;
        color: var(--dark-slate);
        margin-bottom: 16px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .rule-item {
        display: flex;
        gap: 10px;
        margin-bottom: 12px;
        font-size: 13px;
        color: #475569;
        line-height: 1.5;
    }

    .rule-num {
        width: 20px;
        height: 20px;
        border-radius: 50%;
        background: #ccfbf1;
        color: var(--teal-primary);
        font-weight: 800;
        font-size: 10.5px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .tag-cloud {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    .tag-item {
        background: #f1f5f9;
        color: #475569;
        padding: 5px 12px;
        border-radius: 50px;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        transition: 0.2s;
    }

    .tag-item:hover {
        background: var(--teal-primary);
        color: white;
    }

    @media (max-width: 991px) {
        .comm-layout-grid {
            grid-template-columns: 1fr;
        }

        .comm-sidebar {
            display: none;
        }
    }

    @media (max-width: 767px) {
        .community-hero {
            grid-template-columns: 1fr;
        }

        .community-hero-copy {
            padding: 20px;
        }

        .community-hero h1 {
            font-size: 25px;
        }

        .community-hero-image {
            height: 130px;
            min-height: 130px;
        }

        .community-tag-filter {
            flex-wrap: nowrap;
            overflow-x: auto;
            scrollbar-width: thin;
        }

        .community-tag-filter-button {
            flex: 0 0 auto;
        }
    }
</style>

<main class="community-page-wrapper">
    <div class="container">

        <!-- 1. HERO BANNER -->
        <section class="community-hero">
            <div class="community-hero-copy">
                <span class="hero-badge-tag"><i class="fas fa-users me-1"></i> Diễn đàn lữ hành Việt Nam</span>
                <h1>Cộng Đồng <span style="color: #2dd4bf;">Xê Dịch</span></h1>
                <p>Không gian giao lưu, sẻ chia kinh nghiệm và những khoảnh khắc đẹp trên mọi nẻo đường hình chữ S.</p>
                <div class="community-hero-stats">
                    <div class="community-hero-stat">
                        <strong><?= number_format(count($posts ?? [])) ?></strong>
                        <span>Bài viết đang hiển thị</span>
                    </div>
                    <div class="community-hero-stat">
                        <strong><?= number_format(count($communityTags ?? [])) ?></strong>
                        <span>Chủ đề khám phá</span>
                    </div>
                </div>
            </div>
            <img class="community-hero-image" src="https://cdn.vntrip.vn/cam-nang/wp-content/uploads/2021/02/xu-huong-du-lich-cong-dong-o-viet-nam-nam-2021-7-1536x1048.jpg" alt="Cảnh đẹp Việt Nam" onerror="this.style.display='none'">
        </section>

        <nav class="community-tag-filter" aria-label="Lọc bài viết theo chủ đề">
            <a href="/community" class="community-tag-filter-button <?= empty($selectedTagSlug) ? 'active' : '' ?>" data-community-filter="">Tất cả</a>
            <?php foreach (($communityTags ?? []) as $communityTag): ?>
                <a href="/community?tag=<?= rawurlencode($communityTag['slug']) ?>" class="community-tag-filter-button <?= ($selectedTagSlug ?? '') === $communityTag['slug'] ? 'active' : '' ?>" data-community-filter="<?= htmlspecialchars($communityTag['slug'], ENT_QUOTES, 'UTF-8') ?>">
                    <?= htmlspecialchars($communityTag['name'], ENT_QUOTES, 'UTF-8') ?>
                </a>
            <?php endforeach; ?>
        </nav>

        <?php if (($_GET['success'] ?? '') === 'commented'): ?>
            <div class="alert alert-success rounded-4 mt-3" role="status">Bình luận của bạn đã được đăng.</div>
        <?php elseif (($_GET['error'] ?? '') === 'empty_comment'): ?>
            <div class="alert alert-warning rounded-4 mt-3" role="alert">Vui lòng nhập nội dung bình luận.</div>
        <?php elseif (($_GET['error'] ?? '') === 'post_not_found'): ?>
            <div class="alert alert-danger rounded-4 mt-3" role="alert">Bài viết không còn tồn tại hoặc đã bị ẩn.</div>
        <?php elseif (($_GET['error'] ?? '') === 'invalid_tags'): ?>
            <div class="alert alert-warning rounded-4 mt-3" role="alert">Tag đã chọn không hợp lệ. Vui lòng tải lại trang và thử lại.</div>
        <?php endif; ?>

        <!-- 2. BỐ CỤC 2 CỘT -->
        <div class="comm-layout-grid">

            <!-- CỘT CHÍNH: FEED BÀI VIẾT -->
            <div class="feed-column">

                <!-- KHUNG SOẠN BÀI VIẾT -->
                <?php if (isset($_SESSION['user_id'])): ?>
                    <div class="post-composer-card">
                        <div class="composer-header">
                            <img src="<?= htmlspecialchars(!empty($_SESSION['avatar']) ? $_SESSION['avatar'] : '/assets/images/default-avatar.svg', ENT_QUOTES, 'UTF-8') ?>" class="composer-avatar" alt="Avatar" onerror="this.onerror=null;this.src='/assets/images/default-avatar.svg'">
                            <div>
                                <strong style="color: var(--dark-slate);"><?= htmlspecialchars($_SESSION['username'] ?? 'Thành viên') ?></strong>
                                <span class="d-block text-muted" style="font-size: 12px;">Chia sẻ hành trình của bạn</span>
                            </div>
                        </div>

                        <form id="communityPostForm" action="/community/store" method="POST" enctype="multipart/form-data">
                            <input type="hidden" name="csrf_token" value="<?= $csrf_token ?? '' ?>">
                            <textarea name="content" class="post-textarea" placeholder="Hôm nay bạn vừa đặt chân đến vùng đất nào? Kể cho mọi người nghe nhé..." rows="3" required></textarea>

                            <div class="composer-tag-picker" aria-label="Chọn tag cho bài viết">
                                <span class="small text-muted fw-bold me-1">Chủ đề:</span>
                                <?php foreach (($communityTags ?? []) as $communityTag): ?>
                                    <label class="composer-tag-label">
                                        <input type="checkbox" name="tags[]" value="<?= (int)$communityTag['id'] ?>">
                                        <span><?= htmlspecialchars($communityTag['name'], ENT_QUOTES, 'UTF-8') ?></span>
                                    </label>
                                <?php endforeach; ?>
                                <span class="small text-muted">Chọn tối đa 5</span>
                            </div>

                            <!-- Khung xem trước ảnh tải lên -->
                            <div id="imagePreviewContainer" class="composer-img-preview-box d-none">
                                <img id="previewImgElement" src="" alt="Preview">
                                <button type="button" class="btn-remove-preview" onclick="cancelImageUpload()" title="Hủy ảnh">✕</button>
                            </div>

                            <div class="composer-footer">
                                <div class="attach-btn-group">
                                    <label for="postImageUpload" class="btn-attach" style="margin: 0; cursor: pointer;">
                                        <i class="fas fa-image text-teal" style="color: var(--teal-primary);"></i> Thêm Ảnh
                                    </label>
                                    <input type="file" id="postImageUpload" name="post_image" accept="image/jpeg,image/png,image/gif,image/webp" style="display: none;" onchange="previewUploadImage(this)">
                                </div>

                                <button type="submit" class="btn-submit-post">
                                    <span>Đăng Bài</span> <i class="fas fa-paper-plane"></i>
                                </button>
                            </div>
                        </form>
                    </div>
                <?php else: ?>
                    <div class="post-composer-card text-center py-4">
                        <p class="text-muted mb-3"><i class="fas fa-lock me-2"></i> Hãy đăng nhập để cùng thảo luận và chia sẻ hành trình du lịch của bạn!</p>
                        <a href="/login" class="btn btn-primary rounded-pill px-4 fw-bold" style="background: var(--teal-primary); border: none;">Đăng Nhập Ngay</a>
                    </div>
                <?php endif; ?>

                <!-- DANH SÁCH BÀI ĐĂNG -->
                <div class="community-feed-toolbar">
                    <strong><i class="fas fa-stream me-2 text-teal" style="color: var(--teal-primary);"></i>Bài viết cộng đồng</strong>
                    <form action="/community" method="GET" class="m-0" onsubmit="return false">
                        <select name="sort" class="community-sort-select" onchange="sortCommunityPosts(this.value)" aria-label="Sắp xếp bài viết">
                            <option value="newest" <?= ($postSort ?? 'newest') === 'newest' ? 'selected' : '' ?>>Mới nhất trước</option>
                            <option value="oldest" <?= ($postSort ?? 'newest') === 'oldest' ? 'selected' : '' ?>>Cũ nhất trước</option>
                        </select>
                    </form>
                </div>

                <div class="community-posts-list">
                    <?php if (!empty($posts)): ?>
                        <?php foreach ($posts as $post):
                            $postId = $post['id'] ?? $post['mabaiviet'] ?? '';
                            $postUserId = $post['user_id'] ?? $post['makhachhang'] ?? '';
                            $postContent = $post['content'] ?? $post['noidung'] ?? '';
                            $postImg = $post['duongdananh'] ?? $post['image'] ?? '';
                            $postTime = $post['created_at'] ?? $post['ngaydang'] ?? 'now';
                            $authorName = $post['username'] ?? $post['ten'] ?? 'Ẩn danh';
                            $authorAvatar = !empty($post['avatar']) ? $post['avatar'] : '/assets/images/default-avatar.svg';
                            $commentCount = (int)($post['comment_count'] ?? 0);
                            $postTags = $post['tags'] ?? [];
                            $postTagSlugs = implode(',', array_column($postTags, 'slug'));
                        ?>
                            <article class="post-card-item" id="post-<?= htmlspecialchars($postId, ENT_QUOTES, 'UTF-8') ?>" data-created-at="<?= htmlspecialchars($postTime, ENT_QUOTES, 'UTF-8') ?>" data-tag-slugs="<?= htmlspecialchars($postTagSlugs, ENT_QUOTES, 'UTF-8') ?>">

                                <!-- Tác giả & Xóa -->
                                <div class="post-author-row">
                                    <div class="author-info-wrap">
                                        <img src="<?= htmlspecialchars($authorAvatar, ENT_QUOTES, 'UTF-8') ?>" class="author-avatar" alt="Avatar" onerror="this.onerror=null;this.src='/assets/images/default-avatar.svg'">
                                        <div>
                                            <div class="author-name"><?= htmlspecialchars($authorName) ?></div>
                                            <span class="post-time"><i class="far fa-clock me-1"></i><?= date('H:i • d/m/Y', strtotime($postTime)) ?></span>
                                        </div>
                                    </div>

                                    <?php if (isset($_SESSION['user_id']) && (($_SESSION['role'] ?? '') === 'admin' || $_SESSION['user_id'] == $postUserId)): ?>
                                        <form action="/community/post/delete" method="POST" onsubmit="return handleModernDelete(event, this, 'bài viết')">
                                            <input type="hidden" name="id" value="<?= $postId ?>">
                                            <input type="hidden" name="csrf_token" value="<?= $csrf_token ?? '' ?>">
                                            <button type="submit" class="btn btn-link text-muted p-0" title="Xóa bài"><i class="fas fa-trash-alt"></i></button>
                                        </form>
                                    <?php endif; ?>
                                </div>

                                <?php if ($postTags): ?>
                                    <div class="post-tag-list">
                                        <?php foreach ($postTags as $postTag): ?>
                                            <a href="/community?tag=<?= rawurlencode($postTag['slug']) ?>" class="post-tag-chip" data-community-filter="<?= htmlspecialchars($postTag['slug'], ENT_QUOTES, 'UTF-8') ?>">
                                                #<?= htmlspecialchars($postTag['name'], ENT_QUOTES, 'UTF-8') ?>
                                            </a>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>

                                <!-- Nội dung -->
                                <div class="post-body-text">
                                    <?= nl2br(htmlspecialchars($postContent)) ?>
                                </div>

                                <!-- Ảnh đính kèm -->
                                <?php if (!empty($postImg)): ?>
                                    <div class="post-image-attachment">
                                        <img src="<?= htmlspecialchars($postImg) ?>"
                                            alt="Post image"
                                            onclick="viewFullImage('<?= htmlspecialchars($postImg) ?>')">
                                    </div>
                                <?php endif; ?>

                                <!-- 👉 ĐÃ SỬA: ĐÓNG THẺ ĐÚNG CHUẨN, TÁCH RỜI THANH NÚT VÀ HỘP BÌNH LUẬN -->
                                <div class="post-actions-bar">
                                    <div class="d-flex gap-2">
                                        <button type="button" class="action-pill-btn" onclick="toggleCommentBox('<?= htmlspecialchars((string)$postId, ENT_QUOTES, 'UTF-8') ?>')">
                                            <i class="far fa-comment-dots text-teal" style="color: var(--teal-primary);"></i> Thảo luận (<span class="comment-count"><?= $commentCount ?></span>)
                                        </button>

                                        <?php if (isset($_SESSION['user_id']) && $_SESSION['user_id'] != $postUserId): ?>
                                            <button type="button" onclick="openSentinelReport('<?= htmlspecialchars((string)$postId, ENT_QUOTES, 'UTF-8') ?>')" class="btn btn-link text-muted p-0 ms-2" title="Báo cáo vi phạm">
                                                <i class="far fa-flag"></i>
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <!-- KHU VỰC BÌNH LUẬN NẰM RIÊNG BIỆT DƯỚI THANH NÚT -->
                                <div id="commentBox-<?= $postId ?>" class="comment-list-area mt-3 p-3 bg-light rounded-4 <?= ($openPostId == $postId) ? '' : 'd-none' ?>">
                                    <?php
                                    $commentModel = new Comment();
                                    $comments = $commentModel->getByCommunityPost($postId);
                                    ?>
                                    <div class="community-comments-list">
                                        <?php
                                        if (!empty($comments)):
                                            foreach ($comments as $c):
                                                $cId = $c['id'] ?? $c['mabinhluan'] ?? '';
                                                $cUserId = $c['user_id'] ?? $c['makhachhang'] ?? '';
                                                $cName = $c['username'] ?? $c['ten'] ?? 'Ẩn danh';
                                                $cAvatar = !empty($c['avatar']) ? $c['avatar'] : '/assets/images/default-avatar.svg';
                                                $cContent = $c['content'] ?? $c['noidung'] ?? '';
                                        ?>
                                                <div class="community-comment-row d-flex gap-2 mb-3">
                                                    <img src="<?= htmlspecialchars($cAvatar, ENT_QUOTES, 'UTF-8') ?>" alt="Avatar" onerror="this.onerror=null;this.src='/assets/images/default-avatar.svg'" style="width: 35px; height: 35px; border-radius: 50%; object-fit: cover;">
                                                    <div class="bg-white p-3 rounded-4 flex-grow-1 shadow-sm">
                                                        <div class="d-flex justify-content-between">
                                                            <strong style="font-size: 13px; color: var(--dark-slate);"><?= htmlspecialchars($cName) ?></strong>
                                                            <?php if (isset($_SESSION['user_id']) && (($_SESSION['role'] ?? '') === 'admin' || $_SESSION['user_id'] == $cUserId)): ?>
                                                                <form action="/community/comment/delete" method="POST" data-ajax-delete="comment" onsubmit="return handleModernDelete(event, this, 'bình luận')">
                                                                    <input type="hidden" name="id" value="<?= $cId ?>">
                                                                    <input type="hidden" name="csrf_token" value="<?= $csrf_token ?? '' ?>">
                                                                    <button type="submit" class="btn btn-link text-danger p-0" style="font-size: 11px;"><i class="fas fa-trash"></i></button>
                                                                </form>
                                                            <?php endif; ?>
                                                        </div>
                                                        <p class="mb-0 mt-1" style="font-size: 13.5px; color: #475569;"><?= nl2br(htmlspecialchars($cContent)) ?></p>
                                                    </div>
                                                </div>
                                            <?php endforeach;
                                        else: ?>
                                            <p class="text-muted small text-center mb-0 py-2 no-comments-state">Chưa có thảo luận nào. Hãy là người đầu tiên để lại ý kiến!</p>
                                        <?php endif; ?>
                                    </div>

                                    <!-- FORM NHẬP BÌNH LUẬN -->
                                    <?php if (isset($_SESSION['user_id'])): ?>
                                        <form action="/community/comment" method="POST" class="community-comment-form d-flex gap-2 mt-3">
                                            <input type="hidden" name="post_id" value="<?= $postId ?>">
                                            <input type="hidden" name="csrf_token" value="<?= $csrf_token ?? '' ?>">
                                            <input type="text" name="content" class="form-control rounded-pill px-3" placeholder="Viết phản hồi của bạn..." required maxlength="2000" style="font-size: 13.5px;">
                                            <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold" style="background: var(--teal-primary); border: none; font-size: 13px;">Gửi</button>
                                        </form>
                                    <?php endif; ?>
                                </div>

                            </article>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="text-center py-5 bg-white rounded-4 border">
                            <i class="fas fa-comments fa-3x text-muted mb-3" style="color: #cbd5e1 !important;"></i>
                            <h5 class="fw-bold">Chưa có bài viết nào</h5>
                            <p class="text-muted small">Hãy là người đầu tiên chia sẻ khoảnh khắc du lịch của bạn!</p>
                        </div>
                    <?php endif; ?>
                    <div class="text-center py-4 text-muted small d-none" id="communityFilteredEmpty">
                        Chưa có bài viết nào gắn với chủ đề này.
                    </div>
                </div>

            </div>

            <!-- CỘT PHỤ (SIDEBAR TIỆN ÍCH) -->
            <aside class="comm-sidebar">

                <!-- QUY CHUẨN CỘNG ĐỒNG -->
                <div class="sidebar-widget">
                    <div class="widget-title">
                        <i class="fas fa-shield-heart text-teal" style="color: var(--teal-primary);"></i> Văn Hóa Cộng Đồng
                    </div>
                    <div class="rule-item">
                        <span class="rule-num">1</span>
                        <span>Tôn trọng ý kiến và trải nghiệm của các thành viên.</span>
                    </div>
                    <div class="rule-item">
                        <span class="rule-num">2</span>
                        <span>Chia sẻ hình ảnh và thông tin du lịch chính xác, hữu ích.</span>
                    </div>
                    <div class="rule-item">
                        <span class="rule-num">3</span>
                        <span>Không đăng nội dung quảng cáo rác, ngôn từ kích động.</span>
                    </div>
                </div>

                <!-- ĐIỂM ĐẾN THỊNH HÀNH -->
                <div class="sidebar-widget">
                    <div class="widget-title">
                        <i class="fas fa-fire text-danger"></i> Điểm Đến Thịnh Hành
                    </div>
                    <div class="tag-cloud">
                        <a href="/tours?keyword=Hạ+Long" class="tag-item">#VinhHaLong</a>
                        <a href="/tours?keyword=Bà+Nà" class="tag-item">#CauVangBaNa</a>
                        <a href="/tours?keyword=Đà+Lạt" class="tag-item">#SanMayDaLat</a>
                        <a href="/tours?keyword=Phú+Quốc" class="tag-item">#DaoNgocPhuQuoc</a>
                        <a href="/tours?keyword=Ninh+Bình" class="tag-item">#TrangAnNinhBinh</a>
                    </div>
                </div>

                <!-- TRỢ LÝ AI GẤU TƯ VẤN -->
                <div class="sidebar-widget text-center" style="background: linear-gradient(135deg, #0d9488, #0f766e); color: white;">
                    <img src="/assets/images/panda-chat.png" style="width: 65px; height: auto; margin-bottom: 12px;" onerror="this.src='https://img.icons8.com/plasticine/100/panda.png'">
                    <h5 class="fw-bold mb-2">Cần Gợi Ý Lịch Trình?</h5>
                    <p style="font-size: 13px; opacity: 0.9; margin-bottom: 15px;">Hỏi ngay chú Gấu AI thông minh ở góc màn hình để được tư vấn tour tức thì!</p>
                    <button type="button" class="btn btn-light rounded-pill px-4 fw-bold" style="color: var(--teal-primary);" onclick="if(typeof togglePandaChat === 'function') togglePandaChat();">Chat Ngay 🎋</button>
                </div>
            </aside>

        </div>
    </div>
</main>

<!-- SCRIPT ĐÃ FIX LỖI XEM ẢNH & POPUP BÁO CÁO -->
<script>
    function applyCommunityTagFilter(slug, updateUrl) {
        const posts = Array.from(document.querySelectorAll('.community-posts-list .post-card-item'));
        let visibleCount = 0;

        posts.forEach(function(post) {
            const postTags = (post.dataset.tagSlugs || '').split(',').filter(Boolean);
            const isVisible = !slug || postTags.includes(slug);
            post.hidden = !isVisible;
            if (isVisible) visibleCount++;
        });

        document.querySelectorAll('.community-tag-filter-button').forEach(function(button) {
            button.classList.toggle('active', button.dataset.communityFilter === slug);
        });

        const filteredEmpty = document.getElementById('communityFilteredEmpty');
        if (filteredEmpty) {
            filteredEmpty.classList.toggle('d-none', !slug || visibleCount > 0);
        }

        if (updateUrl) {
            const url = new URL(window.location.href);
            if (slug) {
                url.searchParams.set('tag', slug);
            } else {
                url.searchParams.delete('tag');
            }
            window.history.replaceState({}, '', url);
        }
    }

    document.addEventListener('click', function(event) {
        const filterLink = event.target.closest('[data-community-filter]');
        if (!filterLink) return;
        event.preventDefault();
        applyCommunityTagFilter(filterLink.dataset.communityFilter || '', true);
    });

    document.addEventListener('DOMContentLoaded', function() {
        const initialTag = <?= json_encode($selectedTagSlug ?? '', JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>;
        applyCommunityTagFilter(initialTag, false);

        const tagCheckboxes = Array.from(document.querySelectorAll('#communityPostForm input[name="tags[]"]'));
        tagCheckboxes.forEach(function(checkbox) {
            checkbox.addEventListener('change', function() {
                checkbox.closest('.composer-tag-label').classList.toggle('selected', checkbox.checked);
                const selectedCount = tagCheckboxes.filter(function(item) {
                    return item.checked;
                }).length;
                tagCheckboxes.forEach(function(item) {
                    item.disabled = !item.checked && selectedCount >= 5;
                });
            });
        });
    });

    function sortCommunityPosts(sortValue) {
        const postList = document.querySelector('.community-posts-list');
        if (!postList) return;

        const posts = Array.from(postList.querySelectorAll('.post-card-item'));
        posts.sort(function(a, b) {
            const aTime = Date.parse(a.dataset.createdAt || '') || 0;
            const bTime = Date.parse(b.dataset.createdAt || '') || 0;
            return sortValue === 'oldest' ? aTime - bTime : bTime - aTime;
        });

        posts.forEach(function(post) {
            postList.appendChild(post);
        });

        const url = new URL(window.location.href);
        url.searchParams.set('sort', sortValue);
        window.history.replaceState({}, '', url);
    }

    document.addEventListener('submit', async function(event) {
        const commentForm = event.target.closest('.community-comment-form');
        if (!commentForm) return;
        event.preventDefault();

        const submitButton = commentForm.querySelector('button[type="submit"]');
        const contentInput = commentForm.querySelector('[name="content"]');
        if (!contentInput.value.trim()) {
            contentInput.focus();
            return;
        }

        submitButton.disabled = true;
        submitButton.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';

        try {
            const response = await fetch(commentForm.action, {
                method: 'POST',
                body: new FormData(commentForm),
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });
            const data = await response.json().catch(function() {
                return {
                    success: false,
                    message: 'Máy chủ trả về phản hồi không hợp lệ.'
                };
            });
            if (!response.ok || !data.success) {
                throw new Error(data.message || 'Không thể gửi bình luận.');
            }

            const comment = data.comment;
            const commentList = commentForm.closest('.comment-list-area').querySelector('.community-comments-list');
            const emptyState = commentList.querySelector('.no-comments-state');
            if (emptyState) emptyState.remove();

            const row = document.createElement('div');
            row.className = 'community-comment-row d-flex gap-2 mb-3';

            const avatar = document.createElement('img');
            avatar.src = comment.avatar || '/assets/images/default-avatar.svg';
            avatar.alt = 'Avatar';
            avatar.style.cssText = 'width:35px;height:35px;border-radius:50%;object-fit:cover;';
            avatar.onerror = function() {
                this.onerror = null;
                this.src = '/assets/images/default-avatar.svg';
            };
            row.appendChild(avatar);

            const bubble = document.createElement('div');
            bubble.className = 'bg-white p-3 rounded-4 flex-grow-1 shadow-sm';
            const header = document.createElement('div');
            header.className = 'd-flex justify-content-between';

            const author = document.createElement('strong');
            author.style.cssText = 'font-size:13px;color:var(--dark-slate);';
            author.textContent = comment.username;
            header.appendChild(author);

            const deleteForm = document.createElement('form');
            deleteForm.action = '/community/comment/delete';
            deleteForm.method = 'POST';
            deleteForm.dataset.ajaxDelete = 'comment';
            deleteForm.onsubmit = function(deleteEvent) {
                return handleModernDelete(deleteEvent, deleteForm, 'bình luận');
            };
            const commentIdInput = document.createElement('input');
            commentIdInput.type = 'hidden';
            commentIdInput.name = 'id';
            commentIdInput.value = comment.id;
            const csrfInput = document.createElement('input');
            csrfInput.type = 'hidden';
            csrfInput.name = 'csrf_token';
            csrfInput.value = commentForm.querySelector('[name="csrf_token"]').value;
            const deleteButton = document.createElement('button');
            deleteButton.type = 'submit';
            deleteButton.className = 'btn btn-link text-danger p-0';
            deleteButton.style.fontSize = '11px';
            deleteButton.innerHTML = '<i class="fas fa-trash"></i>';
            deleteForm.append(commentIdInput, csrfInput, deleteButton);
            header.appendChild(deleteForm);

            const text = document.createElement('p');
            text.className = 'mb-0 mt-1';
            text.style.cssText = 'font-size:13.5px;color:#475569;white-space:pre-line;';
            text.textContent = comment.content;
            bubble.append(header, text);
            row.appendChild(bubble);
            commentList.appendChild(row);

            contentInput.value = '';
            const count = commentForm.closest('.post-card-item').querySelector('.comment-count');
            if (count) count.textContent = String(Number(count.textContent || 0) + 1);
            showCommunitySuccess('Bình luận thành công!', 'Bình luận của bạn đã được đăng.');
        } catch (error) {
            Swal.fire({
                title: 'Chưa gửi được bình luận',
                text: error.message || 'Vui lòng thử lại.',
                icon: 'error',
                confirmButtonText: 'Đã hiểu',
                confirmButtonColor: '#0d9488',
                customClass: {
                    popup: 'rounded-4'
                }
            });
        } finally {
            submitButton.disabled = false;
            submitButton.textContent = 'Gửi';
        }
    });

    document.addEventListener('DOMContentLoaded', function() {
        const postForm = document.getElementById('communityPostForm');
        if (!postForm) return;

        postForm.addEventListener('submit', async function(event) {
            event.preventDefault();

            const submitButton = postForm.querySelector('.btn-submit-post');
            const contentInput = postForm.querySelector('[name="content"]');
            if (!contentInput.value.trim()) {
                contentInput.focus();
                return;
            }

            submitButton.disabled = true;
            submitButton.innerHTML = '<span>Đang đăng...</span> <i class="fas fa-spinner fa-spin"></i>';

            try {
                const response = await fetch(postForm.action, {
                    method: 'POST',
                    body: new FormData(postForm),
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });

                const data = await response.json();
                if (!response.ok || !data.success) {
                    throw new Error(data.message || 'Không thể đăng bài');
                }

                const post = data.post;
                const postList = document.querySelector('.community-posts-list');
                const emptyState = postList.querySelector('.text-center.py-5');
                if (emptyState) emptyState.remove();

                const article = document.createElement('article');
                article.className = 'post-card-item';
                article.id = 'post-' + post.id;
                article.dataset.createdAt = post.created_at || new Date().toISOString();
                const postTags = Array.isArray(post.tags) ? post.tags : [];
                article.dataset.tagSlugs = postTags.map(function(tag) {
                    return tag.slug;
                }).join(',');

                const authorRow = document.createElement('div');
                authorRow.className = 'post-author-row';
                authorRow.innerHTML = `
                    <div class="author-info-wrap">
                        <img src="${escapeCommunityAttribute(post.avatar)}" class="author-avatar" alt="Avatar" onerror="this.onerror=null;this.src='/assets/images/default-avatar.svg'">
                        <div>
                            <div class="author-name"></div>
                            <span class="post-time"><i class="far fa-clock me-1"></i>Vừa xong</span>
                        </div>
                    </div>`;
                authorRow.querySelector('.author-name').textContent = post.username;
                article.appendChild(authorRow);

                if (postTags.length) {
                    const tagList = document.createElement('div');
                    tagList.className = 'post-tag-list';
                    postTags.forEach(function(tag) {
                        const tagLink = document.createElement('a');
                        tagLink.href = '/community?tag=' + encodeURIComponent(tag.slug);
                        tagLink.className = 'post-tag-chip';
                        tagLink.dataset.communityFilter = tag.slug;
                        tagLink.textContent = '#' + tag.name;
                        tagList.appendChild(tagLink);
                    });
                    article.appendChild(tagList);
                }

                const body = document.createElement('div');
                body.className = 'post-body-text';
                body.textContent = post.content;

                article.appendChild(body);

                if (post.image) {
                    const imageWrap = document.createElement('div');
                    imageWrap.className = 'post-image-attachment';
                    const image = document.createElement('img');
                    image.src = post.image;
                    image.alt = 'Post image';
                    imageWrap.appendChild(image);
                    article.appendChild(imageWrap);
                }

                const actions = document.createElement('div');
                actions.className = 'post-actions-bar';
                actions.innerHTML = `
                    <div class="d-flex gap-2">
                        <button type="button" class="action-pill-btn" onclick="toggleCommentBox('${escapeCommunityAttribute(post.id)}')">
                            <i class="far fa-comment-dots text-teal" style="color: var(--teal-primary);"></i> Thảo luận (<span class="comment-count">0</span>)
                        </button>
                    </div>`;
                article.appendChild(actions);

                const commentBox = document.createElement('div');
                commentBox.id = 'commentBox-' + post.id;
                commentBox.className = 'comment-list-area mt-3 p-3 bg-light rounded-4 d-none';
                const commentList = document.createElement('div');
                commentList.className = 'community-comments-list';
                const emptyComments = document.createElement('p');
                emptyComments.className = 'text-muted small text-center mb-0 py-2 no-comments-state';
                emptyComments.textContent = 'Chưa có thảo luận nào. Hãy là người đầu tiên để lại ý kiến!';
                commentList.appendChild(emptyComments);

                const commentForm = document.createElement('form');
                commentForm.action = '/community/comment';
                commentForm.method = 'POST';
                commentForm.className = 'community-comment-form d-flex gap-2 mt-3';
                const postIdInput = document.createElement('input');
                postIdInput.type = 'hidden';
                postIdInput.name = 'post_id';
                postIdInput.value = post.id;
                const csrfInput = document.createElement('input');
                csrfInput.type = 'hidden';
                csrfInput.name = 'csrf_token';
                csrfInput.value = postForm.querySelector('[name="csrf_token"]').value;
                const commentInput = document.createElement('input');
                commentInput.type = 'text';
                commentInput.name = 'content';
                commentInput.maxLength = 2000;
                commentInput.required = true;
                commentInput.placeholder = 'Viết phản hồi của bạn...';
                commentInput.className = 'form-control rounded-pill px-3';
                commentInput.style.fontSize = '13.5px';
                const commentSubmit = document.createElement('button');
                commentSubmit.type = 'submit';
                commentSubmit.className = 'btn btn-primary rounded-pill px-4 fw-bold';
                commentSubmit.style.cssText = 'background:var(--teal-primary);border:none;font-size:13px;';
                commentSubmit.textContent = 'Gửi';
                commentForm.append(postIdInput, csrfInput, commentInput, commentSubmit);
                commentBox.append(commentList, commentForm);
                article.appendChild(commentBox);

                const sortValue = document.querySelector('[name="sort"]')?.value || 'newest';
                if (sortValue === 'oldest') {
                    postList.appendChild(article);
                } else {
                    postList.insertBefore(article, postList.firstChild);
                }

                const activeFilter = document.querySelector('.community-tag-filter-button.active');
                applyCommunityTagFilter(activeFilter ? activeFilter.dataset.communityFilter : '', false);
                postForm.reset();
                postForm.querySelectorAll('input[name="tags[]"]').forEach(function(checkbox) {
                    checkbox.disabled = false;
                    checkbox.closest('.composer-tag-label').classList.remove('selected');
                });
                cancelImageUpload();
                showCommunitySuccess('Đăng bài thành công!', 'Bài viết đã xuất hiện trong cộng đồng.');
            } catch (error) {
                Swal.fire({
                    title: 'Không thể đăng bài',
                    text: error.message || 'Vui lòng thử lại.',
                    icon: 'error',
                    confirmButtonColor: '#0d9488'
                });
            } finally {
                submitButton.disabled = false;
                submitButton.innerHTML = '<span>Đăng Bài</span> <i class="fas fa-paper-plane"></i>';
            }
        });
    });

    function viewFullImage(src) {
        Swal.fire({
            imageUrl: src,
            imageAlt: 'Chi tiết ảnh',
            showConfirmButton: false,
            showCloseButton: true,
            background: 'transparent',
            backdrop: 'rgba(15, 23, 42, 0.85)',
            customClass: {
                popup: 'p-0 border-0 shadow-none'
            }
        });
    }

    function escapeCommunityAttribute(value) {
        return String(value ?? '').replace(/[&<>"']/g, function(character) {
            return {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            } [character];
        });
    }

    function showCommunitySuccess(title, text) {
        if (window.AppToast) {
            window.AppToast.success(title);
        } else {
            Swal.fire({
                title: title,
                text: text,
                icon: 'success',
                confirmButtonText: 'Đã hiểu',
                confirmButtonColor: '#0d9488',
                customClass: {
                    popup: 'rounded-4'
                }
            });
        }
    }

    // Xem trước ảnh khi người dùng chọn tải ảnh
    function previewUploadImage(input) {
        const container = document.getElementById('imagePreviewContainer');
        const img = document.getElementById('previewImgElement');
        if (input.files && input.files[0]) {
            const file = input.files[0];
            if (!['image/jpeg', 'image/png', 'image/gif', 'image/webp'].includes(file.type)) {
                input.value = '';
                Swal.fire({
                    icon: 'error',
                    title: 'Ảnh không hợp lệ',
                    text: 'Chỉ hỗ trợ JPG, PNG, GIF hoặc WebP.',
                    confirmButtonColor: '#0d9488'
                });
                container.classList.add('d-none');
                return;
            }
            if (file.size > 10 * 1024 * 1024) {
                input.value = '';
                Swal.fire({
                    icon: 'error',
                    title: 'Ảnh quá lớn',
                    text: 'Dung lượng tối đa là 10 MB.',
                    confirmButtonColor: '#0d9488'
                });
                container.classList.add('d-none');
                return;
            }
            if (img.dataset.previewUrl) URL.revokeObjectURL(img.dataset.previewUrl);
            const previewUrl = URL.createObjectURL(file);
            img.dataset.previewUrl = previewUrl;
            img.src = previewUrl;
            container.classList.remove('d-none');
        }
    }

    // Nút hủy ảnh đã chọn
    function cancelImageUpload() {
        const input = document.getElementById('postImageUpload');
        const container = document.getElementById('imagePreviewContainer');
        const preview = document.getElementById('previewImgElement');
        if (preview?.dataset.previewUrl) {
            URL.revokeObjectURL(preview.dataset.previewUrl);
            delete preview.dataset.previewUrl;
        }
        input.value = '';
        container.classList.add('d-none');
    }

    // Bật/tắt hộp bình luận gọn gàng
    function toggleCommentBox(id) {
        const box = document.getElementById('commentBox-' + id);
        if (box) {
            box.classList.toggle('d-none');
        }
    }

    // Báo cáo vi phạm (kết nối bảng BAO_CAO_VI_PHAM)
    async function openSentinelReport(postId) {
        const {
            value: reason
        } = await Swal.fire({
            title: 'BÁO CÁO VI PHẠM',
            html: `
                <div style="text-align:left; font-size:13px; color:#64748b; margin-bottom:8px;">Chọn lý do vi phạm:</div>
                <select id="reportReason" class="form-select" style="border-radius:12px; font-size:13.5px;">
                    <option value="Nội dung rác, quảng cáo">Nội dung rác, quảng cáo</option>
                    <option value="Ngôn từ không phù hợp">Ngôn từ không phù hợp</option>
                    <option value="Thông tin sai sự thật">Thông tin sai sự thật</option>
                </select>
            `,
            icon: 'warning',
            iconColor: '#f43f5e',
            showCancelButton: true,
            confirmButtonColor: '#0d9488',
            cancelButtonColor: '#f1f5f9',
            confirmButtonText: '<span style="color:white">Gửi báo cáo</span>',
            cancelButtonText: '<span style="color:#64748b">Hủy</span>',
            padding: '2em',
            borderRadius: '24px'
        });

        if (reason) {
            const select = document.getElementById('reportReason');
            const selectedReason = select ? select.value : 'Nội dung không phù hợp';
            const params = new URLSearchParams();
            params.append('post_id', postId);
            params.append('reason', selectedReason);
            params.append('csrf_token', '<?= $csrf_token ?? '' ?>');

            fetch('/community/report', {
                    method: 'POST',
                    body: params
                })
                .then(res => res.json())
                .then(data => {
                    if (!data.success) {
                        throw new Error(data.message || 'Không thể gửi báo cáo.');
                    }
                    if (window.AppToast) {
                        window.AppToast.success(data.message || 'Đã ghi nhận báo cáo.');
                    } else {
                        Swal.fire({
                            title: 'Đã ghi nhận!',
                            text: 'Cảm ơn bạn đã phản hồi. Ban quản trị sẽ sớm xem xét xử lý bài viết này.',
                            icon: 'success',
                            confirmButtonColor: '#0d9488',
                            borderRadius: '20px'
                        });
                    }
                })
                .catch(error => {
                    if (window.AppToast) {
                        window.AppToast.error(error.message || 'Không thể gửi báo cáo.');
                    } else {
                        Swal.fire({
                            title: 'Chưa gửi được báo cáo',
                            text: error.message || 'Vui lòng thử lại.',
                            icon: 'error',
                            confirmButtonColor: '#0d9488'
                        });
                    }
                });
        }
    }

    // Xác nhận xóa bài viết / bình luận
    function handleModernDelete(event, form, type) {
        event.preventDefault();
        Swal.fire({
            title: 'Xác nhận xóa?',
            text: "Bạn có chắc chắn muốn xóa " + type + " này không? Thao tác này không thể hoàn tác.",
            icon: 'warning',
            iconColor: '#f43f5e',
            showCancelButton: true,
            confirmButtonColor: '#f43f5e',
            cancelButtonColor: '#f1f5f9',
            confirmButtonText: '<span style="color:white">XÓA NGAY</span>',
            cancelButtonText: '<span style="color:#64748b">HỦY</span>',
            reverseButtons: true,
            padding: '2em',
            borderRadius: '24px'
        }).then(async (result) => {
            if (!result.isConfirmed) return;

            if (form.dataset.ajaxDelete === 'comment') {
                const deleteButton = form.querySelector('button[type="submit"]');
                if (deleteButton) deleteButton.disabled = true;
                try {
                    const response = await fetch(form.action, {
                        method: 'POST',
                        body: new FormData(form),
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    });
                    const data = await response.json().catch(function() {
                        return {
                            success: false,
                            message: 'Máy chủ trả về phản hồi không hợp lệ.'
                        };
                    });
                    if (!response.ok || !data.success) {
                        throw new Error(data.message || 'Không thể xóa bình luận.');
                    }

                    const row = form.closest('.community-comment-row');
                    const postCard = form.closest('.post-card-item');
                    const commentList = form.closest('.community-comments-list');
                    if (row) row.remove();
                    if (postCard) {
                        const count = postCard.querySelector('.comment-count');
                        if (count) count.textContent = String(Math.max(0, Number(count.textContent || 0) - 1));
                    }
                    if (commentList && !commentList.querySelector('.community-comment-row')) {
                        const emptyState = document.createElement('p');
                        emptyState.className = 'text-muted small text-center mb-0 py-2 no-comments-state';
                        emptyState.textContent = 'Chưa có thảo luận nào. Hãy là người đầu tiên để lại ý kiến!';
                        commentList.appendChild(emptyState);
                    }
                    showCommunitySuccess('Đã xóa bình luận!', 'Bình luận đã được xóa thành công.');
                } catch (error) {
                    Swal.fire({
                        title: 'Chưa xóa được bình luận',
                        text: error.message || 'Vui lòng thử lại.',
                        icon: 'error',
                        confirmButtonText: 'Đã hiểu',
                        confirmButtonColor: '#0d9488',
                        customClass: {
                            popup: 'rounded-4'
                        }
                    });
                } finally {
                    if (deleteButton) deleteButton.disabled = false;
                }
                return;
            }

            const deleteButton = form.querySelector('button[type="submit"]');
            if (deleteButton) deleteButton.disabled = true;
            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    body: new FormData(form),
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });
                const data = await response.json().catch(function() {
                    return {
                        success: false,
                        message: 'Máy chủ trả về phản hồi không hợp lệ.'
                    };
                });
                if (!response.ok || !data.success) {
                    throw new Error(data.message || 'Không thể xóa bài viết.');
                }

                const postCard = form.closest('.post-card-item');
                if (postCard) postCard.remove();
                if (window.AppToast) {
                    window.AppToast.success(data.message || 'Đã xóa bài viết thành công.');
                } else {
                    showCommunitySuccess('Đã xóa bài viết!', 'Bài viết đã được xóa thành công.');
                }
            } catch (error) {
                if (window.AppToast) {
                    window.AppToast.error(error.message || 'Không thể xóa bài viết.');
                } else {
                    Swal.fire({
                        title: 'Chưa xóa được bài viết',
                        text: error.message || 'Vui lòng thử lại.',
                        icon: 'error',
                        confirmButtonText: 'Đã hiểu',
                        confirmButtonColor: '#0d9488',
                        customClass: {
                            popup: 'rounded-4'
                        }
                    });
                }
            } finally {
                if (deleteButton) deleteButton.disabled = false;
            }
        });
        return false;
    }
</script>

<?php require_once __DIR__ . '/layouts/footer.php'; ?>