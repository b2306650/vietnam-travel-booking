</main>

<footer class="modern-footer">
    <div class="footer-top-decoration"></div>

    <div class="container">
        <div class="footer-grid">
            <div class="footer-brand">
                <a href="/" class="footer-logo">
                    <i class="fas fa-map-marked-alt"></i>
                    <span>Vietnam Travel</span>
                </a>
                <p class="brand-desc">Kiến tạo hành trình, lưu giữ kỷ niệm. Chúng tôi mang đến góc nhìn chân thực nhất về vẻ đẹp con người và thiên nhiên Việt Nam.</p>
                <div class="social-circles">
                    <a href="#" class="social-link" title="Facebook"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="social-link" title="Instagram"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="social-link" title="Youtube"><i class="fab fa-youtube"></i></a>
                    <a href="#" class="social-link" title="TikTok"><i class="fab fa-tiktok"></i></a>
                </div>
            </div>

            <div class="footer-links">
                <h4>Khám Phá</h4>
                <ul>
                    <li><a href="/tours?region=Miền+Bắc"><i class="fas fa-angle-right"></i> Miền Bắc</a></li>
                    <li><a href="/tours?region=Miền+Trung"><i class="fas fa-angle-right"></i> Miền Trung</a></li>
                    <li><a href="/tours?region=Miền+Nam"><i class="fas fa-angle-right"></i> Miền Nam</a></li>
                    <li><a href="/tours"><i class="fas fa-angle-right"></i> Tất cả tour</a></li>
                </ul>
            </div>

            <div class="footer-links">
                <h4>Hệ Thống</h4>
                <ul>
                    <li><a href="/about"><i class="fas fa-angle-right"></i> Về chúng tôi</a></li>
                    <li><a href="/community"><i class="fas fa-angle-right"></i> Cộng đồng du lịch</a></li>
                    <li><a href="/register"><i class="fas fa-angle-right"></i> Tham gia ngay</a></li>
                </ul>
            </div>

            <div class="footer-newsletter">
                <h4>Bản Tin</h4>
                <p>Nhận những bí kíp du lịch mới nhất qua Email của bạn.</p>
                <form class="newsletter-form">
                    <input type="email" placeholder="Email của bạn..." required>
                    <button type="submit"><i class="fas fa-paper-plane"></i></button>
                </form>
                <div class="contact-mini">
                    <div class="c-item"><i class="fas fa-phone-alt"></i> +84 123 456 789</div>
                    <div class="c-item"><i class="fas fa-envelope"></i> hello@vietnamtravel.vn</div>
                </div>
            </div>
        </div>

        <div class="footer-bottom">
            <div class="bottom-content">
                <p>&copy; <?= date('Y') ?> <span>Vietnam Travel</span>. Design with <i class="fas fa-heart"></i> for Vietnamese Tourism.</p>
                <div class="footer-legal">
                    <a href="#">Chính sách bảo mật</a>
                    <a href="#">Điều khoản sử dụng</a>
                </div>
            </div>
        </div>
    </div>

    <!-- ================= KHU VỰC BÉ GẤU CHATBOT AI ================= -->
    <div id="panda-ai-widget" data-csrf-token="<?= htmlspecialchars($csrf_token ?? '', ENT_QUOTES, 'UTF-8') ?>">
        <!-- 1. CỬA SỔ CHAT (MẶC ĐỊNH ẨN) -->
        <div id="panda-chat-window" class="panda-hidden">
            <div class="panda-header">
                <div class="panda-header-left">
                    <div class="panda-header-avatar">
                        <img src="/assets/images/panda-chat.png" alt="Panda" onerror="this.src='https://img.icons8.com/plasticine/100/panda.png'">
                    </div>
                    <div class="panda-header-text">
                        <span class="p-name">Gấu Phượt Thủ 🐼</span>
                        <span class="p-status">Đang online tư vấn</span>
                    </div>
                </div>
                <button type="button" class="p-close-btn" onclick="togglePandaChat()"><i class="fas fa-times"></i></button>
            </div>

            <div id="panda-messages-container">
                <div class="p-msg p-ai">Chào anh/chị! Gấu đang ăn trúc nè 🎋. Anh/chị cần Gấu tư vấn đi đâu không ạ? Anh/chị có thể gửi ảnh danh lam thắng cảnh để Gấu tìm tour nhé! 😊</div>
            </div>

            <!-- Khung nhập tin nhắn và nút gửi ảnh -->
            <div class="p-input-area" style="position: relative;">
                <input type="file" id="p-image-input" accept="image/*" style="display: none;" onchange="previewPandaImage(this)">

                <button type="button" onclick="document.getElementById('p-image-input').click()" style="background: none; color: #0d9488; width: 35px; height: 35px; border-radius: 50%;" title="Gửi ảnh cho Gấu">
                    <i class="fas fa-camera" style="font-size: 16px;"></i>
                </button>

                <input type="text" id="p-user-input" placeholder="Hỏi Gấu hoặc gửi ảnh..." onkeypress="if(event.key==='Enter') sendPandaMessage()">

                <button type="button" onclick="sendPandaMessage()"><i class="fas fa-paper-plane"></i></button>

                <div id="p-img-preview" style="display: none; position: absolute; top: -35px; left: 15px; background: rgba(0,0,0,0.8); color: white; padding: 4px 12px; border-radius: 20px; font-size: 11px;">
                    <span id="p-img-name">Đã chọn ảnh</span>
                    <i class="fas fa-times ms-2" style="cursor: pointer;" onclick="clearPandaImage()"></i>
                </div>
            </div>
        </div>

        <!-- 2. NÚT BẤM KÍCH HOẠT HÌNH BÉ GẤU -->
        <div id="p-trigger-btn" onclick="togglePandaChat()">
            <div class="p-tooltip">Chat với Gấu nè!</div>
            <img src="/assets/images/panda-chat.png" alt="Panda Bot" class="p-img-anim" onerror="this.src='https://img.icons8.com/plasticine/100/panda.png'">
            <span class="p-badge">1</span>
        </div>
    </div>
</footer>

<!-- CSS BÉ GẤU -->
<style>
    #panda-ai-widget {
        position: fixed;
        bottom: 25px;
        right: 20px;
        z-index: 99999;
        font-family: 'Be Vietnam Pro', sans-serif;
        display: flex;
        flex-direction: column;
        align-items: flex-end;
    }

    #p-trigger-btn {
        position: relative;
        cursor: pointer;
        width: 85px;
        transition: 0.3s;
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    #p-trigger-btn:hover {
        transform: scale(1.08);
    }

    .p-img-anim {
        width: 100%;
        height: auto;
        filter: drop-shadow(0 10px 15px rgba(0, 0, 0, 0.2));
        animation: p-bounce 3s infinite ease-in-out;
    }

    .p-tooltip {
        position: absolute;
        top: -35px;
        background: #1e293b;
        color: #fff;
        padding: 4px 10px;
        border-radius: 8px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
        opacity: 0;
        transition: 0.3s;
        pointer-events: none;
    }

    #p-trigger-btn:hover .p-tooltip {
        opacity: 1;
        transform: translateY(-5px);
    }

    .p-badge {
        position: absolute;
        top: 5px;
        right: 5px;
        background: #ef4444;
        color: #fff;
        width: 20px;
        height: 20px;
        border-radius: 50%;
        font-size: 10px;
        font-weight: 900;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 2px solid #fff;
    }

    #panda-chat-window {
        width: 350px;
        height: 480px;
        background: #fff;
        border-radius: 24px;
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.15);
        display: flex;
        flex-direction: column;
        overflow: hidden;
        margin-bottom: 12px;
        border: 1px solid #f1f5f9;
        transition: all 0.3s ease;
    }

    .panda-hidden {
        display: none !important;
    }

    .panda-header {
        background: linear-gradient(135deg, #0d9488, #0f766e);
        color: white;
        padding: 14px 18px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .panda-header-left {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .panda-header-avatar {
        width: 36px;
        height: 36px;
        background: #fff;
        border-radius: 50%;
        padding: 2px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .panda-header-avatar img {
        width: 100%;
        height: 100%;
        object-fit: contain;
    }

    .p-name {
        font-weight: 800;
        font-size: 14.5px;
    }

    .p-status {
        font-size: 10px;
        opacity: 0.8;
    }

    .p-close-btn {
        background: none;
        border: none;
        color: white;
        cursor: pointer;
        font-size: 16px;
        opacity: 0.8;
    }

    #panda-messages-container {
        flex: 1;
        padding: 16px;
        overflow-y: auto;
        display: flex;
        flex-direction: column;
        gap: 12px;
        background: #f8fafc;
    }

    .p-msg {
        max-width: 85%;
        padding: 10px 14px;
        border-radius: 16px;
        font-size: 13.5px;
        line-height: 1.5;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.02);
    }

    .p-user {
        align-self: flex-end;
        background: #0d9488;
        color: white;
        border-bottom-right-radius: 4px;
    }

    .p-ai {
        align-self: flex-start;
        background: white;
        color: #1e293b;
        border: 1px solid #e2e8f0;
        border-bottom-left-radius: 4px;
    }

    .p-input-area {
        padding: 10px 14px;
        display: flex;
        gap: 8px;
        background: #fff;
        border-top: 1px solid #f1f5f9;
        align-items: center;
    }

    .p-input-area input {
        flex: 1;
        border: none;
        outline: none;
        background: #f1f5f9;
        padding: 10px 15px;
        border-radius: 50px;
        font-size: 13.5px;
    }

    .p-input-area button {
        background: #0d9488;
        color: white;
        border: none;
        width: 36px;
        height: 36px;
        border-radius: 50%;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    @keyframes p-bounce {

        0%,
        100% {
            transform: translateY(0);
        }

        50% {
            transform: translateY(-8px);
        }
    }
</style>

<!-- SCRIPT ĐIỀU KHIỂN CHATBOT -->
<!-- SCRIPT ĐIỀU KHIỂN CHATBOT (ĐÃ CÓ TRÍ NHỚ & LỊCH SỬ) -->
<script>
    let pandaChatImage = null;
    let isHistoryLoaded = false; // Đánh dấu đã tải lịch sử chưa

    // 1. TẠO VÀ LƯU SESSION_ID VÀO LOCALSTORAGE
    let chatSessionId = localStorage.getItem('panda_chat_session_id');
    if (!chatSessionId) {
        chatSessionId = 'guest_' + Math.random().toString(36).substring(2, 10);
        localStorage.setItem('panda_chat_session_id', chatSessionId);
    }

    // 2. CHỌN VÀ HỦY ẢNH
    function previewPandaImage(input) {
        if (input.files && input.files[0]) {
            pandaChatImage = input.files[0];
            document.getElementById('p-img-name').textContent = "Ảnh: " + pandaChatImage.name.substring(0, 15) + "...";
            document.getElementById('p-img-preview').style.display = "block";
        }
    }

    function clearPandaImage() {
        pandaChatImage = null;
        document.getElementById('p-image-input').value = "";
        document.getElementById('p-img-preview').style.display = "none";
    }

    // 3. BẬT/TẮT KHUNG CHAT & TẢI LỊCH SỬ KHI MỞ
    function togglePandaChat() {
        const win = document.getElementById('panda-chat-window');
        win.classList.toggle('panda-hidden');
        const badge = document.querySelector('.p-badge');
        if (badge) badge.style.display = 'none';

        // Nếu mở chat và chưa tải lịch sử thì gọi API lấy về
        if (!win.classList.contains('panda-hidden') && !isHistoryLoaded) {
            loadPandaChatHistory();
            isHistoryLoaded = true;
        }
    }

    // 4. HÀM TẢI LỊCH SỬ TIN NHẮN TỪ CƠ SỞ DỮ LIỆU
    async function loadPandaChatHistory() {
        try {
            const response = await fetch(`/ai/chat.php?action=get_history&session_id=${chatSessionId}`);
            const data = await response.json();

            if (data.status === 'success' && data.history && data.history.length > 0) {
                const msgBox = document.getElementById('panda-messages-container');
                msgBox.innerHTML = ''; // Xóa câu chào mặc định để nạp lịch sử cũ

                data.history.forEach(item => {
                    const msgDiv = document.createElement('div');
                    msgDiv.className = 'p-msg ' + (item.nguoi_gui === 'user' ? 'p-user' : 'p-ai');
                    if (item.nguoi_gui === 'user') {
                        msgDiv.textContent = item.noi_dung;
                    } else {
                        msgDiv.innerHTML = item.noi_dung; // Hiển thị định dạng HTML từ bot
                    }
                    msgBox.appendChild(msgDiv);
                });

                msgBox.scrollTop = msgBox.scrollHeight;
            }
        } catch (e) {
            console.error("Lỗi khi tải lịch sử:", e);
        }
    }

    // 5. GỬI TIN NHẮN ĐI
    async function sendPandaMessage() {
        const input = document.getElementById('p-user-input');
        const msgBox = document.getElementById('panda-messages-container');
        const text = input.value.trim();

        if (!text && !pandaChatImage) return;

        // Tạo bóng chat của người dùng
        const userMessage = document.createElement('div');
        userMessage.className = 'p-msg p-user';
        userMessage.textContent = text + (pandaChatImage ? ' 📷 [Đã đính kèm ảnh]' : '');
        msgBox.appendChild(userMessage);
        input.value = '';
        msgBox.scrollTop = msgBox.scrollHeight;

        // Tạo bóng chat chờ AI phản hồi
        const loadingId = 'loading-' + Date.now();
        const loadingElem = document.createElement('div');
        loadingElem.className = 'p-msg p-ai';
        loadingElem.id = loadingId;
        loadingElem.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Gấu đang nghĩ...';
        msgBox.appendChild(loadingElem);
        msgBox.scrollTop = msgBox.scrollHeight;

        // Đóng gói dữ liệu gửi đi (Kèm cả session_id)
        const formData = new FormData();
        formData.append('message', text);
        formData.append('session_id', chatSessionId); // <--- QUAN TRỌNG ĐỂ LƯU LỊCH SỬ
        if (pandaChatImage) {
            formData.append('image', pandaChatImage);
        }
        clearPandaImage();

        try {
            const response = await fetch('/ai/chat.php', {
                method: 'POST',
                body: formData
            });

            const data = await response.json();
            const currentLoading = document.getElementById(loadingId);

            if (data.status === 'success' || data.reply) {
                if (currentLoading) {
                    currentLoading.innerHTML = data.reply;
                }
            } else {
                if (currentLoading) {
                    currentLoading.textContent = data.message || "Gấu chưa hiểu ý bạn lắm, thử hỏi lại nhé!";
                }
            }
            msgBox.scrollTop = msgBox.scrollHeight;

        } catch (e) {
            console.error(e);
            const currentLoading = document.getElementById(loadingId);
            if (currentLoading) {
                currentLoading.textContent = "Á, Gấu bị mất kết nối một chút rồi! 🎋";
            }
        }
    }
</script>
<script src="/assets/js/main.js"></script>
</body>

</html>