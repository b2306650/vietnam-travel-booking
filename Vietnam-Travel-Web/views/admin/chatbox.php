<style>
    .chat-admin-container {
        background: #fff;
        border-radius: 24px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.03);
        border: 1px solid rgba(226, 232, 240, 0.8);
        overflow: hidden;
        height: 680px;
        display: flex;
    }

    /* CỘT TRÁI: DANH SÁCH KHÁCH HÀNG */
    .chat-user-sidebar {
        width: 320px;
        border-right: 1px solid #f1f5f9;
        display: flex;
        flex-direction: column;
        background: #fcfdfe;
    }

    .chat-sidebar-header {
        padding: 20px 24px;
        border-bottom: 1px solid #f1f5f9;
    }

    .user-list-scroll {
        flex: 1;
        overflow-y: auto;
    }

    .user-chat-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 14px 20px;
        border-bottom: 1px solid #f8fafc;
        text-decoration: none;
        color: inherit;
        transition: 0.2s;
    }

    .user-chat-item:hover,
    .user-chat-item.active {
        background: #f0fdfa;
        border-left: 4px solid #0d9488;
    }

    .user-avatar-circle {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        background: #0d9488;
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        font-size: 14px;
        flex-shrink: 0;
    }

    /* CỘT PHẢI: KHUNG CHAT */
    .chat-main-area {
        flex: 1;
        display: flex;
        flex-direction: column;
        background: #ffffff;
    }

    .chat-header-top {
        padding: 16px 25px;
        border-bottom: 1px solid #f1f5f9;
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: #ffffff;
    }

    .chat-messages-scroll {
        flex: 1;
        padding: 25px;
        overflow-y: auto;
        background: #f8fafc;
        display: flex;
        flex-direction: column;
        gap: 14px;
    }

    .bubble-msg {
        max-width: 65%;
        padding: 12px 18px;
        border-radius: 16px;
        font-size: 13.5px;
        line-height: 1.6;
        word-break: break-word;
    }

    .bubble-msg.customer {
        align-self: flex-start;
        background: #ffffff;
        color: #1e293b;
        border: 1px solid #e2e8f0;
        border-bottom-left-radius: 4px;
    }

    .bubble-msg.admin {
        align-self: flex-end;
        background: #0d9488;
        color: #ffffff;
        border-bottom-right-radius: 4px;
    }

    .bubble-msg.bot {
        align-self: flex-start;
        background: #f1f5f9;
        color: #475569;
        border: 1px dashed #cbd5e1;
        font-style: italic;
    }

    .msg-time {
        font-size: 10.5px;
        display: block;
        margin-top: 4px;
        opacity: 0.7;
    }

    .chat-input-bar {
        padding: 15px 25px;
        border-top: 1px solid #f1f5f9;
        display: flex;
        gap: 12px;
        background: #ffffff;
    }

    .chat-input-bar input {
        flex: 1;
        border-radius: 50px;
        border: 1px solid #e2e8f0;
        padding: 10px 20px;
        outline: none;
        font-size: 13.5px;
        background: #f8fafc;
    }

    .chat-input-bar input:focus {
        border-color: #0d9488;
        background: #fff;
    }

    .btn-send-admin {
        background: #0d9488;
        color: white;
        border: none;
        border-radius: 50px;
        padding: 0 22px;
        font-weight: 700;
        font-size: 13.5px;
        cursor: pointer;
        transition: 0.2s;
    }

    .btn-send-admin:hover {
        background: #0f766e;
    }
</style>

<div class="chat-admin-container">
    <!-- 1. CỘT DANH SÁCH KHÁCH HÀNG ĐÃ NHẮN TIN -->
    <div class="chat-user-sidebar">
        <div class="chat-sidebar-header">
            <h5 class="fw-bold mb-1" style="font-size: 16px; color: #0f172a;">Hộp Thư Khách Hàng</h5>
            <small class="text-muted"><?= count($users ?? []) ?> cuộc trò chuyện</small>
        </div>

        <div class="user-list-scroll">
            <?php if (!empty($users)): ?>
                <?php foreach ($users as $u):
                    $uId = $u['user_id'] ?? $u['makhachhang'] ?? '';
                    $uName = $u['username'] ?? $u['ten'] ?? 'Khách hàng';
                    $isActive = ($selectedUserId === $uId);
                ?>
                    <a href="/admin/chat?user_id=<?= urlencode($uId) ?>" class="user-chat-item <?= $isActive ? 'active' : '' ?>">
                        <div class="user-avatar-circle">
                            <img src="<?= htmlspecialchars($u['avatar'] ?? '/assets/images/default-avatar.svg', ENT_QUOTES, 'UTF-8') ?>" alt="" style="width:100%;height:100%;border-radius:50%;object-fit:cover;" onerror="this.onerror=null;this.style.display='none';this.nextElementSibling.style.display='flex';">
                            <span style="display:none;"><?= htmlspecialchars(strtoupper(substr($uName, 0, 1)), ENT_QUOTES, 'UTF-8') ?></span>
                        </div>
                        <div style="flex: 1; overflow: hidden;">
                            <div class="fw-bold text-dark text-truncate" style="font-size: 14px;"><?= htmlspecialchars($uName) ?></div>
                            <small class="text-muted" style="font-size: 11px;">Mã: #<?= htmlspecialchars($uId) ?></small>
                        </div>
                    </a>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="p-4 text-center text-muted small">Chưa có khách hàng nào gửi tin nhắn.</div>
            <?php endif; ?>
        </div>
    </div>

    <!-- 2. KHUNG TRÒ CHUYỆN CHI TIẾT -->
    <div class="chat-main-area">
        <?php if (!empty($selectedUserId)): ?>
            <!-- Header cuộc chat -->
            <div class="chat-header-top">
                <div class="d-flex align-items-center gap-3">
                    <div class="user-avatar-circle" style="width: 36px; height: 36px; font-size: 12px;">
                        <?php if (!empty($selectedUser)): ?>
                            <img src="<?= htmlspecialchars($selectedUser['avatar'], ENT_QUOTES, 'UTF-8') ?>" alt="" style="width:100%;height:100%;border-radius:50%;object-fit:cover;" onerror="this.onerror=null;this.style.display='none';this.nextElementSibling.style.display='flex';">
                            <span style="display:none;"><?= htmlspecialchars(strtoupper(substr($selectedUser['username'] ?? 'KH', 0, 1)), ENT_QUOTES, 'UTF-8') ?></span>
                        <?php else: ?>
                            KH
                        <?php endif; ?>
                    </div>
                    <div>
                        <strong class="d-block text-dark" style="font-size: 14.5px;"><?= htmlspecialchars($selectedUser['username'] ?? ('Khách hàng #' . $selectedUserId), ENT_QUOTES, 'UTF-8') ?></strong>
                        <small class="text-success fw-bold" style="font-size: 11px;">● Đang kết nối trực tuyến</small>
                    </div>
                </div>
            </div>

            <!-- Vùng cuộn tin nhắn -->
            <div class="chat-messages-scroll" id="adminMessagesBox">
                <?php if (!empty($messages)): ?>
                    <?php foreach ($messages as $msg):
                        $sender = strtoupper($msg['sender'] ?? $msg['loainguoigui'] ?? 'KHACH');
                        $content = $msg['content'] ?? $msg['noidung'] ?? '';
                        $time = !empty($msg['sent_at']) ? date('H:i d/m', strtotime($msg['sent_at'])) : '';
                    ?>
                        <?php if ($sender === 'ADMIN'): ?>
                            <div class="bubble-msg admin">
                                <div><?= nl2br(htmlspecialchars($content)) ?></div>
                                <span class="msg-time text-end"><?= $time ?> · Bạn (Admin)</span>
                            </div>
                        <?php elseif ($sender === 'BOT'): ?>
                            <div class="bubble-msg bot">
                                <div><i class="fas fa-robot me-1 text-teal"></i> <?= nl2br(htmlspecialchars($content)) ?></div>
                                <span class="msg-time"><?= $time ?> · Chatbot AI tự trả lời</span>
                            </div>
                        <?php else: ?>
                            <div class="bubble-msg customer">
                                <div><?= nl2br(htmlspecialchars($content)) ?></div>
                                <span class="msg-time"><?= $time ?> · Khách hàng</span>
                            </div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="text-center text-muted py-5">Chưa có lịch sử tin nhắn với khách hàng này.</div>
                <?php endif; ?>
            </div>

            <!-- Khung nhập trả lời của Admin -->
            <form action="/admin/chat/send" method="POST" class="chat-input-bar">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token ?? '', ENT_QUOTES, 'UTF-8') ?>">
                <input type="hidden" name="user_id" value="<?= htmlspecialchars($selectedUserId) ?>">

                <input type="text" name="message" required placeholder="Nhập câu trả lời tư vấn cho khách hàng..." autocomplete="off">
                <button type="submit" class="btn-send-admin">
                    Gửi tin <i class="fas fa-paper-plane ms-1"></i>
                </button>
            </form>

        <?php else: ?>
            <div class="d-flex flex-column align-items-center justify-content-center h-100 text-muted p-4">
                <i class="fas fa-comments fa-3x mb-3" style="color: #cbd5e1;"></i>
                <h5>Trung Tâm Tư Vấn Khách Hàng</h5>
                <p class="small text-muted">Chọn một khách hàng ở cột bên trái để bắt đầu hỗ trợ tư vấn trực tuyến.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
    // Tự động cuộn xuống tin nhắn mới nhất
    function scrollAdminMessagesToLatest() {
        const box = document.getElementById("adminMessagesBox");
        if (box) {
            box.scrollTop = box.scrollHeight;
        }
    }
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', scrollAdminMessagesToLatest, { once: true });
    } else {
        scrollAdminMessagesToLatest();
    }
</script>