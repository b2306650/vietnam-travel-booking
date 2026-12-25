<style>
    :root {
        --chat-teal: #0d9488;
        --chat-teal-dark: #0f766e;
        --chat-teal-light: #f0fdfa;
        --chat-slate: #0f172a;
        --chat-gray: #64748b;
        --chat-bg: #f8fafc;
        --chat-border: #e2e8f0;
    }

    .admin-chat-app {
        height: calc(100vh - 140px);
        min-height: 650px;
        background: #ffffff;
        border-radius: 24px;
        border: 1px solid var(--chat-border);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.04);
        overflow: hidden;
        display: flex;
    }

    /* ================= CỘT TRÁI: DANH SÁCH KHÁCH HÀNG ================= */
    .chat-sidebar-left {
        width: 360px;
        border-right: 1px solid var(--chat-border);
        background: #ffffff;
        display: flex;
        flex-direction: column;
        flex-shrink: 0;
    }

    .chat-filter-header {
        padding: 20px;
        border-bottom: 1px solid #f1f5f9;
        background: #ffffff;
    }

    .chat-filter-header h5 {
        font-size: 17px;
        font-weight: 850;
        color: var(--chat-slate);
        margin-bottom: 14px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .custom-pill-select,
    .custom-date-input {
        border-radius: 12px;
        border: 1px solid var(--chat-border);
        font-size: 13px;
        font-weight: 600;
        color: #475569;
        padding: 8px 12px;
        background-color: var(--chat-bg);
        transition: 0.2s;
    }

    .custom-pill-select:focus,
    .custom-date-input:focus {
        border-color: var(--chat-teal);
        box-shadow: 0 0 0 3px rgba(13, 148, 136, 0.1);
        background: #fff;
    }

    .btn-filter-chat {
        background: var(--chat-teal);
        color: white;
        border: none;
        border-radius: 12px;
        padding: 8px 16px;
        font-size: 13px;
        font-weight: 750;
        transition: 0.2s;
    }

    .btn-filter-chat:hover {
        background: var(--chat-teal-dark);
        color: white;
    }

    /* DANH SÁCH USER CUỘN ĐƯỢC */
    .user-inbox-scroll {
        flex: 1;
        overflow-y: auto;
    }

    .user-inbox-item {
        padding: 16px 20px;
        border-bottom: 1px solid #f8fafc;
        display: flex;
        align-items: center;
        gap: 14px;
        text-decoration: none;
        transition: all 0.25s ease;
        position: relative;
    }

    .user-inbox-item:hover {
        background: #f8fafc;
    }

    .user-inbox-item.active {
        background: var(--chat-teal-light);
        border-left: 4px solid var(--chat-teal);
    }

    .chat-user-avatar {
        width: 48px;
        height: 48px;
        border-radius: 16px;
        background: #eef2ff;
        color: #6366f1;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        font-size: 16px;
        flex-shrink: 0;
        border: 1px solid rgba(99, 102, 241, 0.2);
    }

    .user-inbox-item.active .chat-user-avatar {
        background: var(--chat-teal);
        color: #ffffff;
        border-color: var(--chat-teal);
    }

    .user-inbox-info {
        flex: 1;
        min-width: 0;
    }

    .user-name-time {
        display: flex;
        justify-content: space-between;
        align-items: baseline;
        margin-bottom: 4px;
    }

    .user-name-title {
        font-size: 14.5px;
        font-weight: 800;
        color: var(--chat-slate);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .user-msg-time {
        font-size: 11px;
        color: var(--chat-gray);
        font-weight: 600;
    }

    /* BADGE TRẠNG THÁI TRẢ LỜI */
    .badge-status-dot {
        font-size: 11px;
        font-weight: 750;
        padding: 4px 10px;
        border-radius: 50px;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    .badge-status-dot.unresponded {
        background: #fef2f2;
        color: #ef4444;
        border: 1px solid #fecaca;
    }

    .badge-status-dot.responded {
        background: #ecfdf5;
        color: var(--chat-teal);
        border: 1px solid #a7f3d0;
    }

    /* ================= CỘT PHẢI: KHUNG TRÒ CHUYỆN ================= */
    .chat-window-right {
        flex: 1;
        display: flex;
        flex-direction: column;
        background: #f8fafc;
    }

    .chat-header-bar {
        padding: 18px 25px;
        background: #ffffff;
        border-bottom: 1px solid var(--chat-border);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .chat-feed-box {
        flex: 1;
        overflow-y: auto;
        padding: 25px;
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    /* BONG BÓNG TIN NHẮN */
    .msg-group {
        display: flex;
        flex-direction: column;
        max-width: 70%;
    }

    .msg-group.user-side {
        align-self: flex-start;
    }

    .msg-group.admin-side {
        align-self: flex-end;
        align-items: flex-end;
    }

    .msg-group.bot-side {
        align-self: flex-start;
    }

    .msg-group.bot-side .msg-bubble {
        background: #f1f5f9;
        color: #475569;
        border: 1px dashed #cbd5e1;
    }

    .msg-bubble {
        padding: 12px 18px;
        font-size: 14.5px;
        line-height: 1.55;
        word-wrap: break-word;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.03);
    }

    /* Tin của khách hàng */
    .msg-group.user-side .msg-bubble {
        background: #ffffff;
        color: #1e293b;
        border: 1px solid #e2e8f0;
        border-radius: 18px 18px 18px 4px;
    }

    /* Tin của Admin */
    .msg-group.admin-side .msg-bubble {
        background: var(--chat-teal);
        color: #ffffff;
        border-radius: 18px 18px 4px 18px;
    }

    .msg-time-stamp {
        font-size: 11px;
        color: #94a3b8;
        font-weight: 600;
        margin-top: 4px;
        padding: 0 6px;
    }

    /* KHUNG NHẬP TIN NHẮN (FOOTER) */
    .chat-footer-input {
        padding: 16px 25px;
        background: #ffffff;
        border-top: 1px solid var(--chat-border);
    }

    .chat-send-form {
        display: flex;
        gap: 12px;
        align-items: center;
        background: var(--chat-bg);
        border: 1px solid var(--chat-border);
        border-radius: 50px;
        padding: 6px 8px 6px 20px;
        transition: 0.3s;
    }

    .chat-send-form:focus-within {
        border-color: var(--chat-teal);
        background: #ffffff;
        box-shadow: 0 0 0 4px rgba(13, 148, 136, 0.1);
    }

    .chat-input-text {
        flex: 1;
        border: none;
        outline: none;
        background: transparent;
        font-size: 14.5px;
        color: var(--chat-slate);
    }

    .btn-submit-chat {
        width: 44px;
        height: 44px;
        border-radius: 50%;
        background: var(--chat-teal);
        color: white;
        border: none;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: 0.2s;
        box-shadow: 0 4px 12px rgba(13, 148, 136, 0.3);
    }

    .btn-submit-chat:hover {
        background: var(--chat-teal-dark);
        transform: scale(1.05);
    }

    /* TRẠNG THÁI TRỐNG KHI CHƯA CHỌN USER */
    .empty-chat-welcome {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        height: 100%;
        text-align: center;
        padding: 40px;
        color: var(--chat-gray);
    }

    .empty-icon-wrap {
        width: 80px;
        height: 80px;
        border-radius: 24px;
        background: var(--chat-teal-light);
        color: var(--chat-teal);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 32px;
        margin-bottom: 20px;
        box-shadow: 0 8px 20px rgba(13, 148, 136, 0.15);
    }

    .chat-support-page {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    .chat-support-heading {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 20px;
    }

    .chat-support-heading h1 {
        margin: 0 0 5px;
        color: #0f172a;
        font-size: 25px;
        font-weight: 850;
        letter-spacing: -.5px;
    }

    .chat-support-heading p {
        margin: 0;
        color: #64748b;
        font-size: 13px;
    }

    .chat-refresh-button {
        flex: 0 0 auto;
        border: 0;
        border-radius: 12px;
        padding: 10px 16px;
        background: #d9f1ef;
        color: #0f766e;
        font-size: 12px;
        font-weight: 800;
        transition: .2s ease;
    }

    .chat-refresh-button:hover {
        background: #bce7e2;
        transform: translateY(-1px);
    }

    .chat-stats-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 12px;
    }

    .chat-stat-card {
        min-height: 76px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 13px 16px;
        border: 1px solid #e8edf1;
        border-radius: 17px;
        background: #fff;
        box-shadow: 0 5px 16px rgba(15, 23, 42, .025);
    }

    .chat-stat-label {
        display: block;
        margin-bottom: 4px;
        color: #64748b;
        font-size: 11px;
        font-weight: 650;
    }

    .chat-stat-value {
        color: #0f172a;
        font-size: 21px;
        font-weight: 850;
        line-height: 1;
    }

    .chat-stat-card.is-alert .chat-stat-value {
        color: #e11d48;
    }

    .chat-stat-icon {
        width: 36px;
        height: 36px;
        display: grid;
        place-items: center;
        border-radius: 12px;
        background: #d9f1ef;
        color: #0f766e;
        font-size: 14px;
    }

    .chat-stat-card.is-alert .chat-stat-icon {
        background: #ffe4e6;
        color: #e11d48;
    }

    .chat-stat-card.is-warm .chat-stat-icon {
        background: #ffedd5;
        color: #c2410c;
    }

    .chat-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        padding: 11px 14px;
        border: 1px solid #e8edf1;
        border-radius: 17px;
        background: #fff;
    }

    .chat-status-tabs,
    .chat-toolbar-controls,
    .chat-date-filter {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .chat-status-tab {
        padding: 8px 13px;
        border-radius: 999px;
        color: #64748b;
        font-size: 11px;
        font-weight: 750;
        text-decoration: none;
        white-space: nowrap;
    }

    .chat-status-tab:hover,
    .chat-status-tab.active {
        background: #0f766e;
        color: #fff;
    }

    .chat-search-input,
    .chat-toolbar .custom-date-input {
        min-width: 120px;
        height: 36px;
        border: 1px solid #dfe7ea;
        border-radius: 10px;
        padding: 7px 10px;
        background: #f8fafc;
        color: #334155;
        font-size: 11px;
    }

    .chat-search-input {
        width: 180px;
    }

    .chat-date-filter .custom-date-input {
        width: 132px;
    }

    .chat-date-filter .btn-filter-chat {
        height: 36px;
        padding: 0 12px;
        border-radius: 10px;
        font-size: 11px;
    }

    .admin-chat-app {
        height: min(58vh, 570px);
        min-height: 450px;
        border-radius: 20px;
    }

    .chat-sidebar-left {
        width: 34%;
        min-width: 285px;
    }

    .chat-filter-header {
        padding: 14px 17px;
    }

    .chat-filter-header h5 {
        justify-content: space-between;
        margin: 0;
        font-size: 13px;
    }

    .chat-inbox-count {
        color: #94a3b8;
        font-size: 10px;
        font-weight: 650;
    }

    .user-inbox-item {
        padding: 12px 15px;
        gap: 11px;
    }

    .chat-user-avatar {
        width: 39px;
        height: 39px;
        border-radius: 13px;
        overflow: hidden;
    }

    .chat-user-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .user-name-title {
        font-size: 12px;
    }

    .user-msg-time {
        font-size: 9px;
        white-space: nowrap;
    }

    .chat-preview-message {
        max-width: 100%;
        margin-top: 4px;
        overflow: hidden;
        color: #64748b;
        font-size: 10px;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .badge-status-dot {
        padding: 3px 7px;
        font-size: 9px;
    }

    .chat-header-bar {
        min-height: 72px;
        padding: 12px 18px;
    }

    .chat-contact-details {
        display: flex;
        flex-wrap: wrap;
        gap: 5px 12px;
        margin-top: 4px;
        color: #64748b;
        font-size: 10px;
    }

    .chat-contact-details span {
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    .chat-feed-box {
        gap: 11px;
        padding: 16px 20px;
    }

    .chat-day-separator {
        align-self: center;
        margin: 2px 0 5px;
        padding: 4px 11px;
        border-radius: 999px;
        background: #eef2f5;
        color: #64748b;
        font-size: 9px;
        font-weight: 700;
    }

    .msg-group {
        max-width: 76%;
    }

    .msg-bubble {
        padding: 9px 13px;
        font-size: 11px;
        line-height: 1.55;
    }

    .msg-time-stamp {
        margin-top: 3px;
        font-size: 9px;
    }

    .chat-footer-input {
        padding: 10px 15px;
    }

    .chat-quick-replies {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        margin: 0 0 8px;
    }

    .chat-quick-reply {
        border: 1px solid #dce8e7;
        border-radius: 999px;
        padding: 5px 9px;
        background: #fff;
        color: #475569;
        font-size: 9px;
        font-weight: 700;
    }

    .chat-quick-reply:hover {
        border-color: #0d9488;
        color: #0f766e;
    }

    .chat-send-form {
        min-height: 43px;
    }

    .chat-reply-form {
        display: flex;
        flex-direction: column;
        align-items: stretch;
        gap: 0;
        padding: 0;
        border: 0;
        background: transparent;
        box-shadow: none;
    }

    .chat-send-form textarea {
        min-height: 38px;
        resize: vertical;
        border: 0;
        outline: 0;
        background: transparent;
    }

    .chat-input-text {
        font-size: 12px;
    }

    .chat-search-empty {
        display: none;
        padding: 25px 15px;
        color: #64748b;
        font-size: 11px;
        text-align: center;
    }

    @media (max-width: 1100px) {
        .chat-toolbar {
            align-items: flex-start;
        }

        .chat-toolbar-controls {
            width: 100%;
            flex-wrap: wrap;
        }
    }

    @media (max-width: 991px) {
        .admin-chat-app {
            flex-direction: column;
            height: auto;
            min-height: 0;
        }

        .chat-sidebar-left {
            width: 100%;
            min-width: 0;
            height: 300px;
        }

        .chat-feed-box {
            height: 360px;
            flex: 0 0 360px;
        }

        .chat-window-right {
            min-height: 480px;
        }

        .chat-stats-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 650px) {
        .chat-support-heading {
            align-items: stretch;
            flex-direction: column;
        }

        .chat-refresh-button {
            align-self: flex-start;
        }

        .chat-toolbar-controls,
        .chat-date-filter {
            align-items: stretch;
            flex-direction: column;
        }

        .chat-search-input,
        .chat-date-filter .custom-date-input,
        .chat-date-filter .btn-filter-chat {
            width: 100%;
        }

        .chat-status-tabs {
            width: 100%;
            overflow-x: auto;
        }

        .chat-status-tab {
            padding: 8px 10px;
        }

        .chat-header-bar {
            align-items: flex-start;
            gap: 8px;
        }

        .chat-header-bar > div:last-child {
            display: none;
        }

        .msg-group {
            max-width: 90%;
        }
    }
</style>

<?php
$chatTabParams = [
    'from' => $chatFromDate ?? '',
    'to' => $chatToDate ?? ''
];
if (!empty($selectedUserId)) {
    $chatTabParams['user_id'] = $selectedUserId;
}
$chatTabUrl = static function (string $status) use ($chatTabParams): string {
    return '/admin/chat?' . http_build_query(array_merge($chatTabParams, ['status' => $status]));
};
?>
<div class="chat-support-page">
    <header class="chat-support-heading">
        <div>
            <h1>Trung tâm tư vấn khách hàng</h1>
            <p>Theo dõi hội thoại, phản hồi thắc mắc và hỗ trợ khách hàng đặt tour.</p>
        </div>
        <button type="button" class="chat-refresh-button" id="refreshChatInbox">
            <i class="fas fa-rotate me-1"></i> Làm mới hộp thư
        </button>
    </header>

    <section class="chat-stats-grid" aria-label="Thống kê tư vấn khách hàng">
        <article class="chat-stat-card">
            <div>
                <span class="chat-stat-label">Tổng cuộc tư vấn</span>
                <strong class="chat-stat-value"><?= number_format((int)($chatStats['total'] ?? 0)) ?></strong>
            </div>
            <span class="chat-stat-icon"><i class="fas fa-comments"></i></span>
        </article>
        <article class="chat-stat-card is-alert">
            <div>
                <span class="chat-stat-label">Cần trả lời</span>
                <strong class="chat-stat-value" data-chat-stat="unresponded"><?= number_format((int)($chatStats['unresponded'] ?? 0)) ?></strong>
            </div>
            <span class="chat-stat-icon"><i class="fas fa-reply"></i></span>
        </article>
        <article class="chat-stat-card is-warm">
            <div>
                <span class="chat-stat-label">Tin nhắn hôm nay</span>
                <strong class="chat-stat-value" data-chat-stat="today"><?= number_format((int)($todayMessages ?? 0)) ?></strong>
            </div>
            <span class="chat-stat-icon"><i class="fas fa-clock"></i></span>
        </article>
        <article class="chat-stat-card">
            <div>
                <span class="chat-stat-label">Đã phản hồi</span>
                <strong class="chat-stat-value" data-chat-stat="responded"><?= number_format((int)($chatStats['responded'] ?? 0)) ?></strong>
            </div>
            <span class="chat-stat-icon"><i class="fas fa-check-circle"></i></span>
        </article>
    </section>

    <section class="chat-toolbar" aria-label="Lọc hộp thư tư vấn">
        <nav class="chat-status-tabs" aria-label="Trạng thái hội thoại">
            <a class="chat-status-tab <?= ($chatStatusFilter ?? 'all') === 'all' ? 'active' : '' ?>"
                href="<?= htmlspecialchars($chatTabUrl('all'), ENT_QUOTES, 'UTF-8') ?>" data-async-navigation>
                Tất cả (<?= (int)($chatStats['total'] ?? 0) ?>)
            </a>
            <a class="chat-status-tab <?= ($chatStatusFilter ?? '') === 'unresponded' ? 'active' : '' ?>"
                href="<?= htmlspecialchars($chatTabUrl('unresponded'), ENT_QUOTES, 'UTF-8') ?>" data-async-navigation>
                Cần trả lời (<span data-chat-tab-count="unresponded"><?= (int)($chatStats['unresponded'] ?? 0) ?></span>)
            </a>
            <a class="chat-status-tab <?= ($chatStatusFilter ?? '') === 'responded' ? 'active' : '' ?>"
                href="<?= htmlspecialchars($chatTabUrl('responded'), ENT_QUOTES, 'UTF-8') ?>" data-async-navigation>
                Đã phản hồi (<span data-chat-tab-count="responded"><?= (int)($chatStats['responded'] ?? 0) ?></span>)
            </a>
        </nav>

        <div class="chat-toolbar-controls">
            <input type="search" class="chat-search-input" id="chatConversationSearch"
                placeholder="Tìm khách hàng, tour..." aria-label="Tìm khách hàng hoặc nội dung tin nhắn">
            <form action="/admin/chat" method="GET" class="chat-date-filter" data-async-navigation>
                <input type="hidden" name="status" value="<?= htmlspecialchars($chatStatusFilter ?? 'all', ENT_QUOTES, 'UTF-8') ?>">
                <?php if (!empty($selectedUserId)): ?>
                    <input type="hidden" name="user_id" value="<?= htmlspecialchars($selectedUserId, ENT_QUOTES, 'UTF-8') ?>">
                <?php endif; ?>
                <input type="date" name="from" value="<?= htmlspecialchars($chatFromDate ?? '', ENT_QUOTES, 'UTF-8') ?>"
                    class="custom-date-input" aria-label="Từ ngày">
                <input type="date" name="to" value="<?= htmlspecialchars($chatToDate ?? '', ENT_QUOTES, 'UTF-8') ?>"
                    class="custom-date-input" aria-label="Đến ngày">
                <button type="submit" class="btn-filter-chat"><i class="fas fa-filter me-1"></i> Lọc</button>
            </form>
        </div>
    </section>

<div class="admin-chat-app">

    <!-- ================= 1. CỘT TRÁI: LỌC & DANH SÁCH KHÁCH ================= -->
    <aside class="chat-sidebar-left">
        <div class="chat-filter-header">
            <h5>
                <span><i class="fas fa-headset me-1" style="color: var(--chat-teal);"></i> Hộp thư khách hàng</span>
                <span class="chat-inbox-count"><?= count($users ?? []) ?> cuộc trò chuyện</span>
            </h5>
        </div>

        <div class="user-inbox-scroll">
            <?php foreach ($users as $chatUser): ?>
                <?php
                $filterQuery = http_build_query([
                    'status' => $chatStatusFilter ?? 'all',
                    'from' => $chatFromDate ?? '',
                    'to' => $chatToDate ?? ''
                ]);
                $isSelected = ($selectedUserId === $chatUser['user_id']);
                $firstChar = strtoupper(mb_substr($chatUser['username'], 0, 1, 'UTF-8'));
                $preview = preg_replace('/\s+/', ' ', (string)($chatUser['last_message'] ?? ''));
                ?>
                <a class="user-inbox-item <?= $isSelected ? 'active' : '' ?>"
                    href="/admin/chat?user_id=<?= rawurlencode($chatUser['user_id']) ?><?= $filterQuery !== '' ? '&' . $filterQuery : '' ?>"
                    data-async-navigation>

                    <div class="chat-user-avatar">
                        <img src="<?= htmlspecialchars($chatUser['avatar'] ?? '/assets/images/default-avatar.svg', ENT_QUOTES, 'UTF-8') ?>"
                            alt="" onerror="this.onerror=null;this.style.display='none';this.nextElementSibling.style.display='flex';">
                        <span style="display:none;"><?= htmlspecialchars($firstChar, ENT_QUOTES, 'UTF-8') ?></span>
                    </div>

                    <div class="user-inbox-info">
                        <div class="user-name-time">
                            <span class="user-name-title"><?= htmlspecialchars($chatUser['username'], ENT_QUOTES, 'UTF-8') ?></span>
                            <span class="user-msg-time"><?= date('H:i • d/m', strtotime($chatUser['last_message_at'])) ?></span>
                        </div>
                        <div class="chat-preview-message"><?= htmlspecialchars(mb_substr($preview, 0, 72, 'UTF-8'), ENT_QUOTES, 'UTF-8') ?></div>

                        <div class="d-flex justify-content-between align-items-center mt-1">
                            <?php if (($chatUser['response_status'] ?? '') === 'responded'): ?>
                                <span class="badge-status-dot responded">
                                    <i class="fas fa-check-double"></i> Đã phản hồi
                                </span>
                            <?php else: ?>
                                <span class="badge-status-dot unresponded">
                                    <i class="fas fa-exclamation-circle"></i> Cần trả lời
                                </span>
                            <?php endif; ?>

                            <i class="fas fa-chevron-right text-muted" style="font-size: 11px; opacity: 0.5;"></i>
                        </div>
                    </div>
                </a>
            <?php endforeach; ?>

            <?php if (empty($users)): ?>
                <div class="p-4 text-center text-muted">
                    <i class="far fa-comments fa-2x mb-2 d-block opacity-25"></i>
                    Không có cuộc trò chuyện nào phù hợp.
                </div>
            <?php endif; ?>
            <div class="chat-search-empty">Không tìm thấy khách hàng phù hợp.</div>
        </div>
    </aside>

    <!-- ================= 2. CỘT PHẢI: KHUNG CHAT TRỰC TUYẾN ================= -->
    <section class="chat-window-right">
        <?php if ($selectedUserId): ?>
            <!-- HEADER CỦA CỬA SỔ CHAT -->
            <div class="chat-header-bar">
                <div class="d-flex align-items-center gap-3">
                    <div class="chat-user-avatar" style="width: 42px; height: 42px; font-size: 14px; background: var(--chat-teal-light); color: var(--chat-teal);">
                        <img src="<?= htmlspecialchars($selectedUser['avatar'] ?? '/assets/images/default-avatar.svg', ENT_QUOTES, 'UTF-8') ?>"
                            alt="" onerror="this.onerror=null;this.style.display='none';this.nextElementSibling.style.display='flex';">
                        <i class="fas fa-user" style="display:none;"></i>
                    </div>
                    <div>
                        <h6 class="m-0 fw-bold" style="color: var(--chat-slate); font-size: 16px;">
                            <?= htmlspecialchars($selectedUser['username'] ?? 'Khách hàng', ENT_QUOTES, 'UTF-8') ?>
                        </h6>
                        <div class="chat-contact-details">
                            <?php if (!empty($selectedUser['email'])): ?>
                                <span><i class="far fa-envelope"></i> <?= htmlspecialchars($selectedUser['email'], ENT_QUOTES, 'UTF-8') ?></span>
                            <?php endif; ?>
                            <?php if (!empty($selectedUser['phone'])): ?>
                                <span><i class="fas fa-phone-alt"></i> <?= htmlspecialchars($selectedUser['phone'], ENT_QUOTES, 'UTF-8') ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <div>
                    <span class="badge bg-light text-secondary border px-3 py-2 rounded-pill">
                        Mã KH: #<?= htmlspecialchars($selectedUserId) ?>
                    </span>
                </div>
            </div>

            <!-- NỘI DUNG TIN NHẮN (FEED CHAT) -->
            <div class="chat-feed-box" id="adminChatFeed">
                <?php $previousMessageDate = null; ?>
                <?php foreach ($messages as $message): ?>
                    <?php
                    $sender = strtoupper(trim((string)($message['sender'] ?? 'KHACH')));
                    $isAdmin = $sender === 'ADMIN';
                    $isBot = $sender === 'BOT';
                    ?>
                    <?php $messageDate = date('Y-m-d', strtotime($message['sent_at'])); ?>

                    <?php if ($messageDate !== $previousMessageDate): ?>
                        <?php $previousMessageDate = $messageDate; ?>
                        <div class="chat-day-separator" data-day="<?= htmlspecialchars($messageDate, ENT_QUOTES, 'UTF-8') ?>">
                            <?= $messageDate === date('Y-m-d') ? 'Hôm nay • ' . date('d/m/Y') : date('d/m/Y', strtotime($messageDate)) ?>
                        </div>
                    <?php endif; ?>
                    <div class="msg-group <?= $isAdmin ? 'admin-side' : ($isBot ? 'bot-side' : 'user-side') ?>">
                        <div class="msg-bubble">
                            <?= nl2br(htmlspecialchars($message['content'], ENT_QUOTES, 'UTF-8')) ?>
                        </div>
                        <span class="msg-time-stamp">
                            <?= $isAdmin ? '<i class="fas fa-shield-alt me-1 text-teal"></i> Quản trị viên • ' : ($isBot ? '<i class="fas fa-robot me-1"></i> Trợ lý tự động • ' : 'Khách hàng • ') ?>
                            <?= date('H:i, d/m/Y', strtotime($message['sent_at'])) ?>
                        </span>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- KHUNG GỬI PHẢN HỒI -->
            <div class="chat-footer-input">
                <form action="/admin/chat/send" method="POST" class="chat-reply-form" data-chat-reply-form>
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token, ENT_QUOTES, 'UTF-8') ?>">
                    <input type="hidden" name="user_id" value="<?= htmlspecialchars($selectedUserId, ENT_QUOTES, 'UTF-8') ?>">
                    <input type="hidden" name="status" value="<?= htmlspecialchars($chatStatusFilter ?? 'all', ENT_QUOTES, 'UTF-8') ?>">
                    <input type="hidden" name="from" value="<?= htmlspecialchars($chatFromDate ?? '', ENT_QUOTES, 'UTF-8') ?>">
                    <input type="hidden" name="to" value="<?= htmlspecialchars($chatToDate ?? '', ENT_QUOTES, 'UTF-8') ?>">

                    <div class="w-100">
                        <div class="chat-quick-replies">
                            <button type="button" class="chat-quick-reply" data-reply="Dạ, em sẽ kiểm tra thông tin và phản hồi anh/chị sớm ạ.">Kiểm tra thông tin</button>
                            <button type="button" class="chat-quick-reply" data-reply="Anh/chị cho em xin số điện thoại để nhân viên tư vấn hỗ trợ nhanh hơn ạ.">Xin số liên hệ</button>
                            <button type="button" class="chat-quick-reply" data-reply="Anh/chị có thể xem lịch khởi hành và đặt tour trực tiếp trên website ạ.">Hướng dẫn đặt tour</button>
                        </div>
                        <div class="chat-send-form">
                            <textarea name="message" id="chatReplyInput" maxlength="4000" required
                                autocomplete="off" class="chat-input-text" rows="2"
                                placeholder="Nhập nội dung phản hồi cho khách hàng..."></textarea>

                            <button class="btn-submit-chat" type="submit" title="Gửi phản hồi">
                                <i class="fas fa-paper-plane"></i>
                            </button>
                        </div>
                    </div>
                </form>
            </div>

        <?php else: ?>
            <!-- TRẠNG THÁI CHƯA CHỌN KHÁCH HÀNG -->
            <div class="empty-chat-welcome">
                <div class="empty-icon-wrap">
                    <i class="fas fa-comments"></i>
                </div>
                <h4 class="fw-bold" style="color: var(--chat-slate);">Trung Tâm Phản Hồi Trực Tuyến</h4>
                <p class="text-muted" style="max-width: 400px; font-size: 14px; line-height: 1.6;">
                    Vui lòng chọn một khách hàng từ danh sách bên trái để theo dõi lịch sử và phản hồi thắc mắc về lịch trình, đặt vé tour.
                </p>
            </div>
        <?php endif; ?>
    </section>

</div>
</div>

<script>
    // Tự động cuộn khung chat xuống tin nhắn mới nhất
    function scrollAdminChatToLatest() {
        const chatFeed = document.getElementById('adminChatFeed');
        if (chatFeed) {
            chatFeed.scrollTop = chatFeed.scrollHeight;
        }
    }
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', scrollAdminChatToLatest, { once: true });
    } else {
        scrollAdminChatToLatest();
    }

    const chatSearch = document.getElementById('chatConversationSearch');
    if (chatSearch) {
        chatSearch.addEventListener('input', function() {
            const query = this.value.trim().toLocaleLowerCase('vi');
            let visibleCount = 0;
            document.querySelectorAll('.user-inbox-item').forEach(function(item) {
                const matches = item.textContent.toLocaleLowerCase('vi').includes(query);
                item.hidden = !matches;
                if (matches) visibleCount++;
            });
            const emptyMessage = document.querySelector('.chat-search-empty');
            if (emptyMessage) emptyMessage.style.display = visibleCount === 0 ? 'block' : 'none';
        });
    }

    document.querySelectorAll('.chat-quick-reply').forEach(function(button) {
        button.addEventListener('click', function() {
            const replyInput = document.getElementById('chatReplyInput');
            if (!replyInput) return;
            replyInput.value = button.dataset.reply || '';
            replyInput.focus();
        });
    });

    const refreshChatInbox = document.getElementById('refreshChatInbox');
    if (refreshChatInbox) {
        refreshChatInbox.addEventListener('click', async function() {
            if (!window.AppPage) return;
            refreshChatInbox.disabled = true;
            refreshChatInbox.querySelector('i').classList.add('fa-spin');
            try {
                await window.AppPage.navigate(window.location.href, false);
            } catch (error) {
                if (window.AppToast) window.AppToast.error('Không thể làm mới hộp thư.');
            } finally {
                refreshChatInbox.disabled = false;
                refreshChatInbox.querySelector('i').classList.remove('fa-spin');
            }
        });
    }

    const chatReplyForm = document.querySelector('[data-chat-reply-form]');
    if (chatReplyForm) {
        chatReplyForm.addEventListener('submit', async function(event) {
            event.preventDefault();
            const replyInput = this.querySelector('textarea[name="message"]');
            const submitButton = this.querySelector('button[type="submit"]');
            const content = replyInput ? replyInput.value.trim() : '';
            if (!content) {
                if (window.AppToast) window.AppToast.error('Vui lòng nhập nội dung phản hồi.');
                return;
            }

            if (submitButton) submitButton.disabled = true;
            try {
                const response = await fetch(this.action, {
                    method: 'POST',
                    body: new FormData(this),
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });
                const data = await response.json().catch(function() {
                    return {success: false, message: 'Máy chủ không trả về phản hồi hợp lệ (' + response.status + ').'};
                });
                if (!response.ok || !data.success) {
                    throw new Error(data.message || 'Không thể gửi phản hồi.');
                }

                const feed = document.getElementById('adminChatFeed');
                if (!feed) throw new Error('Không tìm thấy khung hội thoại để hiển thị phản hồi.');

                const daySeparators = feed.querySelectorAll('.chat-day-separator');
                const lastDay = daySeparators.length ? daySeparators[daySeparators.length - 1] : null;
                if (!lastDay || lastDay.dataset.day !== data.day_key) {
                    const separator = document.createElement('div');
                    separator.className = 'chat-day-separator';
                    separator.dataset.day = data.day_key || '';
                    separator.textContent = data.day_label || '';
                    feed.appendChild(separator);
                }

                const messageGroup = document.createElement('div');
                messageGroup.className = 'msg-group admin-side';
                const bubble = document.createElement('div');
                bubble.className = 'msg-bubble';
                bubble.style.whiteSpace = 'pre-wrap';
                bubble.textContent = data.content || content;
                const timestamp = document.createElement('span');
                timestamp.className = 'msg-time-stamp';
                timestamp.textContent = 'Quản trị viên • ' + (data.display_time || '');
                messageGroup.appendChild(bubble);
                messageGroup.appendChild(timestamp);
                feed.appendChild(messageGroup);
                feed.scrollTop = feed.scrollHeight;
                if (replyInput) {
                    replyInput.value = '';
                    replyInput.focus();
                }

                const activeConversation = document.querySelector('.user-inbox-item.active');
                const wasUnresponded = activeConversation
                    && activeConversation.querySelector('.badge-status-dot.unresponded');
                if (activeConversation) {
                    const preview = activeConversation.querySelector('.chat-preview-message');
                    const time = activeConversation.querySelector('.user-msg-time');
                    const status = activeConversation.querySelector('.badge-status-dot');
                    if (preview) preview.textContent = (data.content || content).replace(/\s+/g, ' ').slice(0, 72);
                    if (time && data.display_short_time) time.textContent = data.display_short_time;
                    if (status) {
                        status.classList.remove('unresponded');
                        status.classList.add('responded');
                        status.innerHTML = '<i class="fas fa-check-double"></i> Đã phản hồi';
                    }
                }
                if (wasUnresponded) {
                    ['unresponded', 'responded'].forEach(function(key) {
                        const stat = document.querySelector('[data-chat-stat="' + key + '"]');
                        const tabCount = document.querySelector('[data-chat-tab-count="' + key + '"]');
                        const delta = key === 'unresponded' ? -1 : 1;
                        [stat, tabCount].forEach(function(element) {
                            if (!element) return;
                            const count = Number(element.textContent.replace(/[^\d]/g, '')) || 0;
                            element.textContent = Math.max(0, count + delta).toLocaleString('vi-VN');
                        });
                    });
                }
                const todayStat = document.querySelector('[data-chat-stat="today"]');
                if (todayStat) {
                    const count = Number(todayStat.textContent.replace(/[^\d]/g, '')) || 0;
                    todayStat.textContent = (count + 1).toLocaleString('vi-VN');
                }
                if (window.AppToast) window.AppToast.success(data.message || 'Đã gửi phản hồi.');
            } catch (error) {
                if (window.AppToast) window.AppToast.error(error.message || 'Không thể gửi phản hồi.');
            } finally {
                if (submitButton) submitButton.disabled = false;
            }
        });
    }
</script>