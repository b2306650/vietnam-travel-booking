<?php require_once __DIR__ . '/layouts/header.php'; ?>

<style>
    :root {
        --teal-primary: #0d9488;
        --teal-dark: #0f766e;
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

    /* ĐẨY TRANG XUỐNG DƯỚI THANH NAVBAR, KHÔNG BỊ CHE */
    .about-page-wrapper {
        padding-top: 110px;
        padding-bottom: 80px;
    }

    /* 1. HERO BANNER GIỚI THIỆU SANG TRỌNG */
    .about-hero-clean {
        position: relative;
        border-radius: 28px;
        margin-bottom: 50px;
        background: linear-gradient(135deg, rgba(15, 23, 42, 0.9) 0%, rgba(15, 23, 42, 0.6) 60%, rgba(13, 148, 136, 0.4) 100%),
            url('https://images.unsplash.com/photo-1528127269322-539801943592?auto=format&fit=crop&w=1920&q=80') center/cover no-repeat;
        padding: 70px 50px;
        color: #ffffff;
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.08);
        text-align: center;
    }

    .about-hero-badge {
        background: rgba(45, 212, 191, 0.15);
        color: #2dd4bf;
        border: 1px solid rgba(45, 212, 191, 0.3);
        padding: 5px 16px;
        border-radius: 50px;
        font-size: 12px;
        font-weight: 800;
        letter-spacing: 2px;
        text-transform: uppercase;
        display: inline-block;
        margin-bottom: 16px;
    }

    .about-hero-clean h1 {
        font-size: 42px;
        font-weight: 900;
        line-height: 1.3;
        margin-bottom: 18px;
        letter-spacing: -0.5px;
    }

    .about-hero-clean p {
        font-size: 16.5px;
        color: #e2e8f0;
        max-width: 720px;
        margin: 0 auto;
        line-height: 1.65;
    }

    /* 2. SỨ MỆNH & CÂU CHUYỆN (2 CỘT) */
    .story-grid-box {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 50px;
        align-items: center;
        background: #ffffff;
        border: 1px solid var(--border-ui);
        border-radius: 28px;
        padding: 45px;
        margin-bottom: 50px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.02);
    }

    .story-img-wrap {
        position: relative;
        border-radius: 22px;
        overflow: hidden;
        height: 380px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
    }

    .story-img-wrap img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .story-badge-float {
        position: absolute;
        bottom: 20px;
        left: 20px;
        background: rgba(15, 23, 42, 0.85);
        backdrop-filter: blur(10px);
        color: #ffffff;
        border: 1px solid rgba(255, 255, 255, 0.2);
        border-radius: 16px;
        padding: 12px 20px;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .story-badge-float strong {
        font-size: 24px;
        font-weight: 900;
        color: #2dd4bf;
    }

    .story-text-col .sub-label {
        font-size: 12px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 2px;
        color: var(--teal-primary);
        display: block;
        margin-bottom: 6px;
    }

    .story-text-col h2 {
        font-size: 28px;
        font-weight: 850;
        color: var(--dark-slate);
        margin: 0 0 15px 0;
        letter-spacing: -0.5px;
        line-height: 1.35;
    }

    .story-text-col p {
        font-size: 14.5px;
        color: var(--text-gray);
        line-height: 1.7;
        margin-bottom: 22px;
    }

    .feature-checks-list {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .check-item {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 14px;
        font-weight: 700;
        color: var(--dark-slate);
    }

    .check-item i {
        color: var(--teal-primary);
        font-size: 16px;
    }

    /* 3. DẢI THỐNG KÊ ẤN TƯỢNG */
    .stats-strip-wrapper {
        background: #042f2e;
        border-radius: 26px;
        padding: 40px;
        color: #ffffff;
        margin-bottom: 50px;
        box-shadow: 0 15px 35px rgba(4, 47, 46, 0.2);
    }

    .stats-grid-4 {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
        text-align: center;
    }

    .stat-col-box .stat-icon {
        width: 48px;
        height: 48px;
        border-radius: 50%;
        background: rgba(45, 212, 191, 0.15);
        color: #2dd4bf;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 12px;
        font-size: 18px;
    }

    .stat-col-box h3 {
        font-size: 32px;
        font-weight: 900;
        margin: 0 0 4px 0;
        color: #ffffff;
    }

    .stat-col-box p {
        font-size: 13.5px;
        color: #94a3b8;
        margin: 0;
        font-weight: 600;
    }

    /* 4. TRỤ CỘT CÔNG NGHỆ & GIÁ TRỊ CỐT LÕI (3 CARD) */
    .values-grid-3 {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 25px;
        margin-bottom: 50px;
    }

    .value-box-clean {
        background: #ffffff;
        border: 1px solid var(--border-ui);
        border-radius: 22px;
        padding: 30px 25px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.02);
        transition: 0.3s;
    }

    .value-box-clean:hover {
        transform: translateY(-6px);
        border-color: var(--teal-primary);
        box-shadow: 0 15px 30px rgba(13, 148, 136, 0.1);
    }

    .value-icon-box {
        width: 52px;
        height: 52px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        margin-bottom: 18px;
    }

    .value-icon-box.teal {
        background: #f0fdfa;
        color: var(--teal-primary);
    }

    .value-icon-box.blue {
        background: #e0f2fe;
        color: #0284c7;
    }

    .value-icon-box.orange {
        background: #fff7ed;
        color: #f97316;
    }

    .value-box-clean h4 {
        font-size: 17px;
        font-weight: 800;
        color: var(--dark-slate);
        margin: 0 0 8px 0;
    }

    .value-box-clean p {
        font-size: 13.5px;
        color: var(--text-gray);
        line-height: 1.6;
        margin: 0;
    }

    /* 5. CTA KÊU GỌI HÀNH ĐỘNG DƯỚI CÙNG */
    .about-cta-box {
        background: linear-gradient(135deg, #0f766e 0%, #042f2e 100%);
        border-radius: 26px;
        padding: 50px;
        text-align: center;
        color: #ffffff;
        box-shadow: 0 15px 35px rgba(15, 118, 110, 0.2);
    }

    .about-cta-box h2 {
        font-size: 30px;
        font-weight: 900;
        margin-bottom: 10px;
    }

    .about-cta-box p {
        font-size: 15px;
        color: #cbd5e1;
        margin-bottom: 25px;
        max-width: 600px;
        margin-left: auto;
        margin-right: auto;
    }

    .btn-cta-white {
        background: #ffffff;
        color: var(--teal-dark) !important;
        font-weight: 800;
        font-size: 14.5px;
        padding: 13px 34px;
        border-radius: 50px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: 0.2s;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }

    .btn-cta-white:hover {
        background: #f1f5f9;
        transform: translateY(-2px);
    }

    @media (max-width: 1024px) {
        .story-grid-box {
            grid-template-columns: 1fr;
            gap: 30px;
        }

        .stats-grid-4 {
            grid-template-columns: 1fr 1fr;
            gap: 30px;
        }

        .values-grid-3 {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 768px) {
        .about-hero-clean {
            padding: 45px 20px;
        }

        .about-hero-clean h1 {
            font-size: 30px;
        }

        .stats-grid-4 {
            grid-template-columns: 1fr;
        }
    }
</style>

<main class="about-page-wrapper">
    <div class="container">

        <!-- 1. HERO BANNER -->
        <section class="about-hero-clean">
            <span class="about-hero-badge">VIETNAM TRAVEL STORY</span>
            <h1>Tiên Phong Chuyển Đổi Số &amp; <br><span style="color: #2dd4bf;">Nâng Tầm Du Lịch Việt</span></h1>
            <p>Chúng tôi kết hợp tình yêu đối với cảnh sắc non sông Việt Nam cùng sức mạnh của công nghệ hiện đại, mang đến nền tảng đặt tour trực tuyến minh bạch, tiện lợi và an tâm tuyệt đối.</p>
        </section>

        <!-- 2. SỨ MỆNH & ĐIỂM NHẤN CỦA NỀN TẢNG -->
        <section class="story-grid-box">
            <div class="story-img-wrap">
                <img src="https://media.thanhtra.com.vn/public/data/images/0/2024/06/09/thaihai/tiem-nang-du-lich-viet-nam-hien-nay.jpg?w=1319" alt="Du lịch Việt Nam">

                <div class="story-badge-float">
                    <strong>5+</strong>
                    <div style="font-size: 12px; line-height: 1.3;">Năm kinh nghiệm<br><span style="color: #2dd4bf;">Phục vụ du khách</span></div>
                </div>
            </div>

            <div class="story-text-col">
                <span class="sub-label">SỨ MỆNH CỦA CHÚNG TÔI</span>
                <h2>Kiến tạo giải pháp du lịch thông minh, tiện ích cho người Việt</h2>
                <p>Vietnam Travel được xây dựng với mục tiêu xóa bỏ mọi rào cản trong hành trình du lịch truyền thống: từ việc tìm kiếm tour bằng ảnh chụp thông minh, hỗ trợ tư vấn 24/7, cho đến việc thanh toán không dùng tiền mặt và số hóa quy trình điểm danh tại thực địa.</p>

                <div class="feature-checks-list">
                    <div class="check-item">
                        <i class="fas fa-check-circle"></i> Tìm kiếm tour thông minh bằng nhận diện hình ảnh AI
                    </div>
                    <div class="check-item">
                        <i class="fas fa-check-circle"></i> Đặt vé &amp; Thanh toán trực tuyến bảo mật qua VNPAY
                    </div>
                    <div class="check-item">
                        <i class="fas fa-check-circle"></i> Hướng dẫn viên điểm danh du khách thời gian thực
                    </div>
                    <div class="check-item">
                        <i class="fas fa-check-circle"></i> Trợ lý ảo Chatbot sẵn sàng hỗ trợ du khách 24/7
                    </div>
                </div>
            </div>
        </section>

        <!-- 3. NHỮNG CON SỐ ẤN TƯỢNG -->
        <section class="stats-strip-wrapper">
            <div class="stats-grid-4">
                <div class="stat-col-box">
                    <div class="stat-icon"><i class="fas fa-map-location-dot"></i></div>
                    <h3>63</h3>
                    <p>Tỉnh Thành Kết Nối</p>
                </div>
                <div class="stat-col-box">
                    <div class="stat-icon"><i class="fas fa-route"></i></div>
                    <h3>120+</h3>
                    <p>Hành Trình Tuyển Chọn</p>
                </div>
                <div class="stat-col-box">
                    <div class="stat-icon"><i class="fas fa-users"></i></div>
                    <h3>45.000+</h3>
                    <p>Du Khách Tin Chọn</p>
                </div>
                <div class="stat-col-box">
                    <div class="stat-icon"><i class="fas fa-star"></i></div>
                    <h3>4.9 / 5</h3>
                    <p>Đánh Giá Hài Lòng</p>
                </div>
            </div>
        </section>

        <!-- 4. GIÁ TRỊ CỐT LÕI (TRỤ CỘT CỦA ĐỀ TÀI) -->
        <div style="text-align: center; margin-bottom: 30px;">
            <span style="font-size: 12px; font-weight: 800; text-transform: uppercase; letter-spacing: 2px; color: var(--teal-primary);">GIÁ TRỊ CỐT LÕI</span>
            <h2 style="font-size: 28px; font-weight: 850; color: var(--dark-slate); margin-top: 4px;">Nguyên Tắc Hoạt Động</h2>
        </div>

        <section class="values-grid-3">
            <div class="value-box-clean">
                <div class="value-icon-box teal">
                    <i class="fas fa-microchip"></i>
                </div>
                <h4>Công Nghệ Tiên Phong</h4>
                <p>Ứng dụng mô hình học sâu MobileNetV2 nhận diện danh lam thắng cảnh và AI Chatbot hỗ trợ tự động, mang đến trải nghiệm hiện đại vượt trội.</p>
            </div>

            <div class="value-box-clean">
                <div class="value-icon-box blue">
                    <i class="fas fa-shield-halved"></i>
                </div>
                <h4>Minh Bạch &amp; Bảo Mật</h4>
                <p>Toàn bộ thông tin lịch trình, giá vé niêm yết công khai. Tích hợp cổng thanh toán VNPAY với chữ ký số HMAC-SHA512 bảo đảm an toàn giao dịch.</p>
            </div>

            <div class="value-box-clean">
                <div class="value-icon-box orange">
                    <i class="fas fa-user-check"></i>
                </div>
                <h4>Đồng Hành Chuyên Nghiệp</h4>
                <p>Đội ngũ hướng dẫn viên giàu kinh nghiệm, số hóa quy trình điểm danh đón khách trực tiếp trên thiết bị di động, chăm sóc tận tâm từng chặng đường.</p>
            </div>
        </section>

        <!-- 5. KÊU GỌI HÀNH ĐỘNG DƯỚI CÙNG -->
        <section class="about-cta-box">
            <h2>Bắt đầu hành trình khám phá của bạn</h2>
            <p>Mỗi chuyến đi là một trải nghiệm tuyệt vời lưu giữ nét đẹp văn hóa dân tộc. Hãy để Vietnam Travel đồng hành cùng bạn trên mọi nẻo đường quê hương.</p>
            <a href="/tours" class="btn-cta-white">
                Khám Phá Tất Cả Tour <i class="fas fa-arrow-right"></i>
            </a>
        </section>

    </div>
</main>

<?php require_once __DIR__ . '/layouts/footer.php'; ?>