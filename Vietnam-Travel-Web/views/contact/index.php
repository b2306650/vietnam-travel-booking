<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<?php
// =========================================================================
// 1. TỰ ĐỘNG BÓC TÁCH CÁC YÊU CẦU THEO ĐÚNG TỪNG LẦN GỬI FORM
// =========================================================================
$sessions = [];
$currentIndex = -1;

if (!empty($contactMessages)) {
    foreach ($contactMessages as $msg) {
        $content = $msg['content'] ?? '';
        $sender  = strtoupper(trim($msg['sender'] ?? ''));

        // Chỉ tách yêu cầu mới khi KHÁCH gửi từ Form (bắt đầu bằng "Liên hệ:")
        $isNewFormRequest = ($sender !== 'ADMIN' && preg_match('/^Liên hệ:\s*([^\r\n]+)/iu', trim($content), $matches));

        if ($isNewFormRequest) {
            $currentIndex++;
            $subjectName = trim($matches[1]);
            // Bỏ dòng tiêu đề và số điện thoại, chỉ lấy nội dung câu hỏi ngắn để làm tóm tắt
            $cleanSnippet = trim(preg_replace('/^(?:Liên hệ|Số điện thoại):[^\r\n]*(?:\r?\n)*/iu', '', $content));

            $sessions[$currentIndex] = [
                'id'          => 'session_' . $currentIndex,
                'subject'     => $subjectName,
                'created_at'  => $msg['sent_at'],
                'last_at'     => $msg['sent_at'],
                'last_sender' => $sender,
                'snippet'     => $cleanSnippet ?: $content,
                'messages'    => []
            ];
        } elseif ($currentIndex === -1) {
            // Gom tất cả các tin nhắn hội thoại cũ trước đó vào đúng 1 phiên duy nhất
            $currentIndex = 0;
            $sessions[$currentIndex] = [
                'id'          => 'session_0',
                'subject'     => 'Tư vấn trực tuyến',
                'created_at'  => $msg['sent_at'],
                'last_at'     => $msg['sent_at'],
                'last_sender' => $sender,
                'snippet'     => $content,
                'messages'    => []
            ];
        }

        // Đưa tin nhắn (cả của khách và nhân viên trả lời) vào đúng phiên tương ứng
        $sessions[$currentIndex]['messages'][] = $msg;
        $sessions[$currentIndex]['last_at'] = $msg['sent_at'];
        $sessions[$currentIndex]['last_sender'] = $sender;

        // Nếu là phiên cũ, lấy tin nhắn gần nhất của khách làm tóm tắt
        if ($sender !== 'ADMIN' && $currentIndex === 0) {
            $sessions[$currentIndex]['snippet'] = $content;
        }
    }
}

// Đảo ngược để đưa Yêu cầu mới nhất (Thanh toán) lên đầu danh sách
$sessions = array_reverse($sessions);
?>
<style>
    .contact-page {
        min-height: 85vh;
        padding: 105px 0 56px;
        background: #f8fafc;
    }

    .contact-topline {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-bottom: 18px;
        color: #64748b;
        font-size: 12px;
    }

    .contact-topline a {
        color: #0f766e;
        text-decoration: none;
        font-weight: 700;
    }

    .contact-layout {
        display: grid;
        grid-template-columns: minmax(250px, .82fr) minmax(0, 1.72fr);
        gap: 16px;
        align-items: start;
    }

    .contact-sidebar,
    .contact-main {
        display: grid;
        gap: 16px;
    }

    .contact-hero {
        border-radius: 20px;
        background: linear-gradient(145deg, #0d9488 0%, #115e59 100%);
        color: white;
        padding: 24px;
    }

    .contact-hero-kicker {
        display: inline-flex;
        padding: 5px 10px;
        border-radius: 999px;
        background: rgba(45, 212, 191, .22);
        color: #ccfbf1;
        font-size: 10px;
        font-weight: 800;
    }

    .contact-hero h1 {
        margin: 10px 0 8px;
        font-size: 25px;
        font-weight: 850;
        line-height: 1.15;
    }

    .contact-hero-intro {
        margin-bottom: 16px;
        color: rgba(255, 255, 255, .86);
        font-size: 12px;
        line-height: 1.55;
    }

    .contact-detail {
        display: flex;
        align-items: center;
        gap: 11px;
        padding: 9px 0;
        border-top: 1px solid rgba(255, 255, 255, .14);
    }

    .contact-detail-icon,
    .contact-section-icon {
        display: inline-flex;
        flex: 0 0 32px;
        width: 32px;
        height: 32px;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        background: rgba(45, 212, 191, .2);
        color: #99f6e4;
    }

    .contact-detail small {
        display: block;
        color: rgba(255, 255, 255, .72);
        font-size: 10px;
    }

    .contact-detail strong {
        display: block;
        font-size: 12px;
    }

    .contact-card {
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        background: white;
        padding: 22px;
        box-shadow: 0 8px 26px rgba(15, 23, 42, .035);
    }

    .contact-section-title {
        display: flex;
        align-items: center;
        gap: 9px;
        margin: 0 0 16px;
        color: #0f172a;
        font-size: 16.5px;
        font-weight: 800;
    }

    .contact-section-icon {
        background: #d7f0ee;
        color: #0f766e;
    }

    .contact-input {
        border: 1px solid #dfe7e9;
        border-radius: 10px;
        padding: 9px 12px;
        color: #334155;
        background-color: #f8fafb;
        font-size: 12px;
    }

    .contact-input:focus {
        border-color: #0d9488;
        background-color: white;
        box-shadow: 0 0 0 3px rgba(13, 148, 136, .12);
    }

    .contact-form label {
        margin-bottom: 5px;
        color: #334155;
        font-size: 11px;
        font-weight: 750;
    }

    .contact-submit,
    .contact-chat-submit {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        border: 0;
        border-radius: 10px;
        background: #0d766e;
        color: white;
        font-size: 12px;
        font-weight: 750;
        padding: 9px 16px;
        cursor: pointer;
        transition: 0.2s;
    }

    .contact-submit:hover,
    .contact-chat-submit:hover {
        background: #115e59;
        color: white;
    }

    .contact-quick-links {
        display: grid;
        gap: 7px;
    }

    .contact-quick-topic {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 8px;
        width: 100%;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 9px 11px;
        background: #f8fafb;
        color: #334155;
        font-size: 11px;
        text-align: left;
        transition: .18s ease;
    }

    .contact-quick-topic:hover {
        border-color: #99d8d2;
        background: #effaf8;
        color: #0f766e;
    }

    /* DANH SÁCH LỊCH SỬ YÊU CẦU */
    .ticket-history-list {
        display: grid;
        gap: 10px;
    }

    .ticket-item {
        border: 1.5px solid #e2e8f0;
        border-radius: 14px;
        padding: 14px 16px;
        background: #f8fafc;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        transition: 0.2s;
        cursor: pointer;
    }

    .ticket-item:hover {
        border-color: #0d9488;
        background: #f0fdfa;
        transform: translateY(-1px);
    }

    .ticket-item.active {
        border-color: #0d9488;
        background: #f0fdfa;
        box-shadow: 0 4px 12px rgba(13, 148, 136, 0.12);
    }

    .ticket-info h4 {
        margin: 0 0 4px;
        font-size: 13.5px;
        font-weight: 800;
        color: #0f172a;
    }

    .ticket-info p {
        margin: 0;
        font-size: 11.5px;
        color: #64748b;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        max-width: 380px;
    }

    .ticket-meta {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-top: 5px;
        font-size: 10.5px;
        color: #94a3b8;
    }

    .badge-ticket-status {
        padding: 3px 8px;
        border-radius: 50px;
        font-size: 10px;
        font-weight: 700;
    }

    .badge-ticket-status.responded {
        background: #dcfce7;
        color: #15803d;
    }

    .badge-ticket-status.waiting {
        background: #fef3c7;
        color: #b45309;
    }

    .btn-open-chat {
        padding: 6px 14px;
        border-radius: 8px;
        background: #ccfbf1;
        color: #0f766e;
        border: none;
        font-size: 11.5px;
        font-weight: 750;
        white-space: nowrap;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        transition: 0.2s;
    }

    .btn-open-chat:hover {
        background: #0d9488;
        color: #fff;
    }

    /* KHUNG CHAT */
    .contact-chat-card {
        padding-bottom: 16px;
        transition: all 0.3s ease;
    }

    .contact-chat-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
    }

    .contact-chat-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        border-radius: 999px;
        padding: 5px 12px;
        background: #e6f4f1;
        color: #0f766e;
        font-size: 10.5px;
        font-weight: 700;
    }

    .btn-close-chat {
        background: #f1f5f9;
        border: 1px solid #e2e8f0;
        color: #64748b;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        cursor: pointer;
        transition: 0.2s;
    }

    .btn-close-chat:hover {
        background: #fee2e2;
        color: #ef4444;
    }

    .contact-chat-messages {
        display: grid;
        gap: 9px;
        max-height: 290px;
        overflow-y: auto;
        padding: 6px 2px 12px;
        scroll-behavior: smooth;
    }

    .contact-chat-messages::-webkit-scrollbar {
        width: 5px;
    }

    .contact-chat-messages::-webkit-scrollbar-track {
        background: #f1f5f9;
        border-radius: 10px;
    }

    .contact-chat-messages::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 10px;
    }

    .contact-message {
        display: flex;
        align-items: flex-start;
        gap: 8px;
    }

    .contact-message.customer {
        justify-content: flex-end;
    }

    .contact-message-avatar {
        display: inline-flex;
        flex: 0 0 30px;
        width: 30px;
        height: 30px;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: #d7f0ee;
        color: #0f766e;
        font-size: 12px;
    }

    .contact-message-bubble {
        max-width: 85%;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 9px 13px;
        background: #f1f5f4;
        color: #334155;
        font-size: 12px;
        line-height: 1.5;
        overflow-wrap: anywhere;
    }

    .contact-message.customer .contact-message-bubble {
        border-color: #b6e2de;
        background: #e1f3f1;
    }

    .contact-message-sender {
        display: block;
        margin-bottom: 3px;
        color: #0f766e;
        font-size: 10px;
        font-weight: 800;
    }

    .contact-message-time {
        display: block;
        margin-top: 4px;
        color: #64748b;
        font-size: 9px;
        text-align: right;
    }

    .contact-chat-form {
        display: flex;
        gap: 8px;
        padding-top: 12px;
        border-top: 1px solid #e2e8f0;
    }

    .contact-chat-form .contact-input {
        flex: 1;
        min-width: 0;
        border-radius: 10px;
        background: #f8fafb;
    }

    .contact-chat-submit {
        flex: 0 0 auto;
        background: #0d9488;
        color: #ffffff;
    }

    .chat-placeholder-empty {
        text-align: center;
        padding: 35px 20px;
        background: #f8fafc;
        border: 1.5px dashed #cbd5e1;
        border-radius: 16px;
        color: #64748b;
    }

    @media (max-width: 767px) {
        .contact-layout {
            grid-template-columns: 1fr;
        }

        .ticket-item {
            flex-direction: column;
            align-items: flex-start;
        }

        .btn-open-chat {
            width: 100%;
            justify-content: center;
        }
    }
</style>

<main class="contact-page">
    <div class="container">
        <nav class="contact-topline" aria-label="Điều hướng">
            <a href="/profile"><i class="fas fa-arrow-left me-1"></i> Quay lại hồ sơ cá nhân</a>
            <span>Trang chủ &rsaquo; Liên hệ &amp; Hỗ trợ</span>
        </nav>

        <div class="contact-layout">
            <!-- CỘT TRÁI: THÔNG TIN LIÊN HỆ -->
            <aside class="contact-sidebar">
                <section class="contact-hero">
                    <span class="contact-hero-kicker">Hỗ trợ khách hàng</span>
                    <h1>Liên hệ với nhân viên</h1>
                    <p class="contact-hero-intro">Gửi yêu cầu về tour, thanh toán hoặc đơn đặt. Đội ngũ tư vấn sẽ phản hồi trong thời gian sớm nhất.</p>

                    <div class="contact-detail">
                        <span class="contact-detail-icon"><i class="fas fa-phone-alt"></i></span>
                        <div><small>Hotline</small><strong>+84 123 456 789</strong></div>
                    </div>
                    <div class="contact-detail">
                        <span class="contact-detail-icon"><i class="fas fa-envelope"></i></span>
                        <div><small>Email</small><strong>hello@vietnamtravel.vn</strong></div>
                    </div>
                    <div class="contact-detail">
                        <span class="contact-detail-icon"><i class="far fa-clock"></i></span>
                        <div><small>Giờ làm việc</small><strong>08:00 – 22:00 mỗi ngày</strong></div>
                    </div>
                </section>

                <section class="contact-card">
                    <h2 class="contact-section-title"><i class="far fa-compass text-success"></i> Chủ đề hỗ trợ nhanh</h2>
                    <div class="contact-quick-links">
                        <button type="button" class="contact-quick-topic" data-subject="Hủy hoặc đổi tour">
                            Chính sách hoàn hủy &amp; đổi lịch <i class="fas fa-chevron-right"></i>
                        </button>
                        <button type="button" class="contact-quick-topic" data-subject="Thanh toán">
                            Thanh toán &amp; hóa đơn <i class="fas fa-chevron-right"></i>
                        </button>
                        <button type="button" class="contact-quick-topic" data-subject="Tư vấn tour">
                            Đặt tour / tư vấn lịch trình <i class="fas fa-chevron-right"></i>
                        </button>
                    </div>
                </section>
            </aside>

            <!-- CỘT PHẢI: FORM + DANH SÁCH TÁCH TỪNG YÊU CẦU + KHUNG CHAT -->
            <div class="contact-main">

                <!-- 1. FORM GỬI YÊU CẦU MỚI (TRÊN CÙNG) -->
                <section class="contact-card">
                    <?php if (!empty($contactSuccess)): ?>
                        <div class="alert alert-success rounded-3 py-2 small" role="status">
                            <i class="fas fa-check-circle me-1"></i> Yêu cầu của bạn đã được gửi thành công.
                        </div>
                    <?php endif; ?>

                    <h2 class="contact-section-title">
                        <span class="contact-section-icon"><i class="fas fa-headset"></i></span>
                        Gửi yêu cầu hỗ trợ mới
                    </h2>
                    <form id="contactRequestForm" class="contact-form" action="/contact/store" method="POST">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token ?? '', ENT_QUOTES, 'UTF-8') ?>">
                        <div class="row g-2">
                            <div class="col-md-6">
                                <label for="contactName" class="form-label">Họ và tên</label>
                                <input id="contactName" type="text" class="form-control contact-input" value="<?= htmlspecialchars($user['username'] ?? '', ENT_QUOTES, 'UTF-8') ?>" readonly>
                            </div>
                            <div class="col-md-6">
                                <label for="contactPhone" class="form-label">Số điện thoại</label>
                                <input id="contactPhone" type="tel" name="phone" maxlength="20" class="form-control contact-input" placeholder="Nhập số điện thoại">
                            </div>
                            <div class="col-md-6">
                                <label for="contactSubject" class="form-label">Chủ đề <span class="text-danger">*</span></label>
                                <select id="contactSubject" name="subject" class="form-select contact-input" required>
                                    <option value="">Chọn chủ đề cần hỗ trợ</option>
                                    <option>Tư vấn tour</option>
                                    <option>Thanh toán</option>
                                    <option>Hủy hoặc đổi tour</option>
                                    <option>Khiếu nại</option>
                                    <option>Khác</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="contactReference" class="form-label">Mã đơn liên quan (nếu có)</label>
                                <input id="contactReference" type="text" name="booking_reference" maxlength="50" class="form-control contact-input" placeholder="Ví dụ: mã đơn đặt tour">
                            </div>
                            <div class="col-12">
                                <label for="contactMessage" class="form-label">Nội dung <span class="text-danger">*</span></label>
                                <textarea id="contactMessage" name="message" class="form-control contact-input" rows="3" maxlength="4000" required placeholder="Mô tả nội dung cần nhân viên hỗ trợ..."></textarea>
                            </div>
                            <div class="col-12 d-flex align-items-center justify-content-between gap-3 flex-wrap pt-1">
                                <button type="submit" class="contact-submit"><i class="fas fa-paper-plane"></i> Gửi liên hệ</button>
                                <small class="text-muted">Cam kết bảo mật thông tin khách hàng</small>
                            </div>
                        </div>
                    </form>
                </section>

                <!-- 2. LỊCH SỬ CÁC YÊU CẦU ĐÃ GỬI (ĐÃ TÁCH RIÊNG TỪNG YÊU CẦU) -->
                <section class="contact-card">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px;">
                        <h2 class="contact-section-title" style="margin: 0;">
                            <span class="contact-section-icon"><i class="fas fa-history"></i></span>
                            Lịch sử yêu cầu hỗ trợ của bạn
                        </h2>
                        <span class="badge" style="background: #e2e8f0; color: #475569; font-size: 11px; border-radius: 50px; padding: 5px 12px;">
                            <?= count($sessions) ?> yêu cầu
                        </span>
                    </div>

                    <div class="ticket-history-list">
                        <?php if (!empty($sessions)): ?>
                            <?php foreach ($sessions as $idx => $sess): ?>
                                <div class="ticket-item" id="ticket-item-<?= $sess['id'] ?>" onclick="showChatSession('<?= $sess['id'] ?>', '<?= htmlspecialchars($sess['subject']) ?>')">
                                    <div class="ticket-info">
                                        <h4>
                                            <i class="fas fa-ticket-alt text-teal me-1" style="color: #0d9488;"></i>
                                            Chủ đề: <?= htmlspecialchars($sess['subject']) ?>
                                        </h4>
                                        <p><?= htmlspecialchars(mb_substr($sess['snippet'], 0, 75)) ?>...</p>
                                        <div class="ticket-meta">
                                            <span><i class="far fa-clock"></i> Gửi lúc: <?= date('H:i • d/m/Y', strtotime($sess['created_at'])) ?></span>
                                            <?php if (($sess['last_sender'] ?? '') === 'ADMIN'): ?>
                                                <span class="badge-ticket-status responded"><i class="fas fa-check-circle me-1"></i> Nhân viên đã phản hồi</span>
                                            <?php else: ?>
                                                <span class="badge-ticket-status waiting"><i class="fas fa-spinner fa-spin me-1"></i> Đang chờ nhân viên</span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <button type="button" class="btn-open-chat">
                                        <i class="fas fa-comments me-1"></i> Xem trao đổi
                                    </button>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="chat-placeholder-empty">
                                <i class="fas fa-inbox fa-2x mb-2" style="color: #cbd5e1;"></i>
                                <p style="font-size: 12.5px; margin: 0;">Bạn chưa gửi yêu cầu nào. Hãy điền form ở trên để gửi yêu cầu đầu tiên.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </section>

                <!-- 3. KHUNG CHAT RIÊNG (MẶC ĐỊNH ẨN, BẤM YÊU CẦU NÀO THÌ CHỈ HIỆN ĐÚNG TIN NHẮN CỦA YÊU CẦU ĐÓ) -->
                <section class="contact-card contact-chat-card" id="chatCardSection" style="display: none;">
                    <div class="contact-chat-heading mb-3">
                        <div>
                            <h2 class="contact-section-title mb-1">
                                <span class="contact-section-icon"><i class="far fa-comments"></i></span>
                                <span id="chatTitleDisplay">Cuộc trao đổi</span>
                            </h2>
                            <small class="text-muted" style="font-size: 11px;">Nhân viên sẽ phản hồi trực tiếp cho chủ đề này.</small>
                        </div>
                        <div style="display: flex; align-items: center; gap: 8px;">
                            <span class="contact-chat-status"><i class="fas fa-circle"></i> Trực tuyến</span>
                            <button type="button" class="btn-close-chat" onclick="hideChatSession()">
                                <i class="fas fa-times me-1"></i> Đóng lại
                            </button>
                        </div>
                    </div>

                    <!-- VÙNG HIỂN THỊ TIN NHẮN TÁCH BIỆT THEO TỪNG YÊU CẦU -->
                    <?php foreach ($sessions as $sess): ?>
                        <div class="contact-chat-messages session-msg-group" id="msg-group-<?= $sess['id'] ?>" style="display: none;">
                            <?php foreach ($sess['messages'] as $contactMessage): ?>
                                <?php $isAdmin = ($contactMessage['sender'] ?? '') === 'ADMIN'; ?>
                                <article class="contact-message <?= $isAdmin ? 'staff' : 'customer' ?>">
                                    <?php if ($isAdmin): ?>
                                        <span class="contact-message-avatar"><i class="fas fa-headset"></i></span>
                                    <?php endif; ?>
                                    <div class="contact-message-bubble">
                                        <span class="contact-message-sender"><?= $isAdmin ? 'Nhân viên Vietnam Travel' : htmlspecialchars($user['username'] ?? 'Bạn', ENT_QUOTES, 'UTF-8') ?></span>
                                        <?= nl2br(htmlspecialchars($contactMessage['content'] ?? '', ENT_QUOTES, 'UTF-8')) ?>
                                        <time class="contact-message-time">
                                            <?= htmlspecialchars(date('H:i • d/m', strtotime($contactMessage['sent_at'] ?? 'now')), ENT_QUOTES, 'UTF-8') ?>
                                        </time>
                                    </div>
                                </article>
                            <?php endforeach; ?>
                        </div>
                    <?php endforeach; ?>

                    <form class="contact-chat-form" action="/contact/store" method="POST">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token ?? '', ENT_QUOTES, 'UTF-8') ?>">
                        <input type="hidden" name="subject" id="chatReplySubject" value="Khác">
                        <input type="hidden" name="is_chat_message" value="1">
                        <input type="text" name="message" maxlength="4000" class="form-control contact-input" required placeholder="Nhập tin nhắn trả lời cho yêu cầu này...">
                        <button type="submit" class="contact-chat-submit" aria-label="Gửi tin nhắn"><i class="fas fa-paper-plane"></i><span>Gửi</span></button>
                    </form>
                </section>

            </div>
        </div>
    </div>
</main>

<script>
    // Hàm bấm vào một Yêu cầu trong lịch sử -> Chỉ mở đúng tin nhắn của yêu cầu đó
    function showChatSession(sessionId, subjectName) {
        // 1. Ẩn tất cả các nhóm tin nhắn khác
        document.querySelectorAll('.session-msg-group').forEach(el => el.style.display = 'none');
        document.querySelectorAll('.ticket-item').forEach(el => el.classList.remove('active'));

        // 2. Hiện đúng nhóm tin nhắn của yêu cầu được chọn
        const targetGroup = document.getElementById('msg-group-' + sessionId);
        const targetTicket = document.getElementById('ticket-item-' + sessionId);
        const chatSection = document.getElementById('chatCardSection');

        if (targetGroup && chatSection) {
            chatSection.style.display = 'block';
            targetGroup.style.display = 'grid';
            if (targetTicket) targetTicket.classList.add('active');

            // Cập nhật tiêu đề và chủ đề form trả lời
            document.getElementById('chatTitleDisplay').innerText = 'Trao đổi về: ' + subjectName;
            document.getElementById('chatReplySubject').value = subjectName;

            // Cuộn xuống tin nhắn mới nhất của yêu cầu đó
            chatSection.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
            targetGroup.scrollTop = targetGroup.scrollHeight;
        }
    }

    // Đóng khung chat lại
    function hideChatSession() {
        const chatSection = document.getElementById('chatCardSection');
        if (chatSection) {
            chatSection.style.display = 'none';
            document.querySelectorAll('.ticket-item').forEach(el => el.classList.remove('active'));
        }
    }

    // Chọn chủ đề nhanh ở cột bên trái
    document.addEventListener('click', (event) => {
        const button = event.target.closest('.contact-quick-topic');
        if (!button) return;

        const subject = document.getElementById('contactSubject');
        const requestForm = document.getElementById('contactRequestForm');
        if (!subject || !requestForm) return;
        subject.value = button.dataset.subject;
        requestForm.scrollIntoView({
            behavior: 'smooth',
            block: 'center'
        });
        subject.focus({
            preventScroll: true
        });
    });
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>