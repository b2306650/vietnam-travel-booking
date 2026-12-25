<?php require_once __DIR__ . '/layouts/header.php'; ?>

<style>
    :root {
        --teal-primary: #0d9488;
        --teal-dark: #0f766e;
        --teal-light: #f0fdfa;
        --text-dark: #0f172a;
        --text-gray: #64748b;
        --border-ui: #e2e8f0;
        --bg-soft: #f8fafc;
        --gold-price: #fbbf24;
    }

    body {
        background-color: var(--bg-soft);
        font-family: 'Be Vietnam Pro', -apple-system, sans-serif;
        color: var(--text-dark);
    }

    /* ========================================================
       1. HERO BANNER CÓ CARD NỔI BẬT BÊN PHẢI
       ======================================================== */
    .figma-hero {
        position: relative;
        display: flex;
        align-items: center;
        min-height: 520px;
        border-radius: 30px;
        margin: 20px auto 45px;
        background: linear-gradient(135deg, rgba(15, 23, 42, 0.58) 0%, rgba(15, 23, 42, 0.28) 50%, rgba(15, 23, 42, 0.12) 100%),
            url('https://www.vietnambooking.com/wp-content/uploads/2023/04/tuyen-diem-du-lich-viet-nam-4.jpg') center/cover no-repeat;
        padding: 55px 50px;
        color: #ffffff;
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.08);
    }

    .hero-flex-box {
        display: grid;
        grid-template-columns: 1.25fr 0.75fr;
        gap: 40px;
        align-items: center;
        width: 100%;
    }

    .hero-content-col h1 {
        font-size: 40px;
        font-weight: 900;
        line-height: 1.25;
        margin-bottom: 15px;
        letter-spacing: -0.5px;
    }

    .hero-content-col p {
        font-size: 15px;
        color: #e2e8f0;
        line-height: 1.6;
        margin-bottom: 28px;
        max-width: 580px;
    }

    .hero-btn-pill {
        background: var(--teal-primary);
        color: white !important;
        font-weight: 700;
        font-size: 14.5px;
        padding: 12px 28px;
        border-radius: 50px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: 0.3s;
    }

    .hero-btn-pill:hover {
        background: var(--teal-dark);
        transform: translateY(-2px);
    }

    /* Card ảnh nổi góc phải của Hero */
    .hero-spotlight-card {
        position: relative;
        justify-self: end;
        box-sizing: border-box;
        width: 100%;
        max-width: 500px;
        height: 282px;
        background: rgba(255, 255, 255, 0.12);
        backdrop-filter: blur(12px);
        border: 1px solid rgba(255, 255, 255, 0.25);
        border-radius: 24px;
        padding: 14px;
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.3);
        overflow: hidden;
    }

    .hero-spotlight-slide {
        display: none;
        position: absolute;
        inset: 14px;
        flex-direction: column;
        color: inherit;
        text-decoration: none;
    }

    .hero-spotlight-slide.active {
        display: flex;
        animation: spotlightFadeIn 0.45s ease;
    }

    @keyframes spotlightFadeIn {
        from {
            opacity: 0.35;
            transform: translateY(5px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .hero-spotlight-slide:hover {
        color: inherit;
    }

    .hero-spotlight-card img {
        width: 100%;
        height: 170px;
        flex: 0 0 170px;
        border-radius: 18px;
        object-fit: cover;
        margin-bottom: 10px;
    }

    .hero-spotlight-info {
        display: grid;
        grid-template-columns: minmax(0, 1fr) auto;
        align-items: center;
        gap: 8px;
        flex: 1;
        min-height: 0;
        padding: 0 8px;
    }

    .hero-spotlight-title {
        display: -webkit-box;
        height: 36px;
        overflow: hidden;
        -webkit-box-orient: vertical;
        -webkit-line-clamp: 2;
        line-height: 18px;
    }

    .hero-spotlight-price {
        white-space: nowrap;
        font-size: 15px;
        font-weight: 800;
        color: #fbbf24;
    }

    @media (max-width: 1024px) {
        .hero-spotlight-card {
            justify-self: center;
        }
    }

    /* ========================================================
       2. TIÊU ĐỀ SECTION CHUẨN CÓ GẠCH ĐỨNG
       ======================================================== */
    .section-wrap {
        padding: 30px 0 55px;
    }

    .section-head-bar {
        border-left: 4.5px solid var(--teal-primary);
        padding-left: 16px;
        margin-bottom: 25px;
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
    }

    .section-head-bar .sub {
        font-size: 11.5px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 2px;
        color: var(--teal-primary);
        display: block;
        margin-bottom: 4px;
    }

    .section-head-bar h2 {
        font-size: 28px;
        font-weight: 850;
        color: var(--text-dark);
        margin: 0;
        letter-spacing: -0.5px;
    }

    .view-more-link {
        font-size: 13.5px;
        font-weight: 700;
        color: var(--teal-primary);
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    /* ========================================================
       3. SECTION VẺ ĐẸP VIỆT NAM (ĐÃ SỬA CHUẨN ĐỂ HIỆN CHỮ)
       ======================================================== */
    .showcase-grid-3 {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 28px;
    }

    .showcase-card {
        position: relative !important;
        height: 480px !important;
        border-radius: 26px !important;
        overflow: hidden !important;
        display: block !important;
        text-decoration: none !important;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
        transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .showcase-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 40px rgba(13, 148, 136, 0.25);
    }

    /* 👉 FIX: BẮT BUỘC IMG PHẢI LÀ ABSOLUTE ĐỂ KHÔNG ĐẨY CHỮ RỚT XUỐNG ĐÁY */
    .showcase-card img {
        position: absolute !important;
        top: 0;
        left: 0;
        width: 100% !important;
        height: 100% !important;
        object-fit: cover !important;
        transition: transform 0.6s ease;
    }

    .showcase-card:hover img {
        transform: scale(1.08);
    }

    /* 👉 FIX: ĐỔI ĐÚNG TÊN CLASS .showcase-overlay-box VÀ CHO NẰM ĐÈ LÊN ẢNH */
    .showcase-overlay-box {
        position: absolute !important;
        inset: 0 !important;
        background: linear-gradient(180deg, transparent 40%, rgba(15, 23, 42, 0.45) 65%, rgba(15, 23, 42, 0.95) 100%) !important;
        display: flex !important;
        flex-direction: column !important;
        justify-content: flex-end !important;
        padding: 24px !important;
        z-index: 2 !important;
    }

    .showcase-pill {
        background: var(--teal-primary);
        color: #ffffff;
        font-size: 11px;
        font-weight: 750;
        padding: 4px 12px;
        border-radius: 50px;
        width: fit-content;
        display: inline-block;
    }

    .showcase-rating-pill {
        background: rgba(15, 23, 42, 0.7);
        backdrop-filter: blur(4px);
        color: #ffffff;
        font-size: 11px;
        font-weight: 750;
        padding: 3px 10px;
        border-radius: 50px;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }

    .showcase-rating-pill i {
        color: #f97316;
        font-size: 10px;
    }

    .showcase-title {
        font-size: 17px !important;
        font-weight: 800 !important;
        line-height: 1.4 !important;
        color: #ffffff !important;
        margin: 0 0 12px 0 !important;
        display: -webkit-box !important;
        -webkit-line-clamp: 2 !important;
        line-clamp: 2 !important;
        -webkit-box-orient: vertical !important;
        overflow: hidden !important;
        text-shadow: 0 2px 4px rgba(0, 0, 0, 0.6);
    }

    .showcase-bottom-row {
        display: flex !important;
        justify-content: space-between !important;
        align-items: center !important;
        padding-top: 10px !important;
        border-top: 1px solid rgba(255, 255, 255, 0.18) !important;
    }

    .showcase-price {
        font-size: 18.5px !important;
        font-weight: 900 !important;
        color: #2dd4bf !important;
        /* Màu xanh ngọc chuẩn ảnh 2 */
        white-space: nowrap !important;
    }

    .showcase-action-btn {
        font-size: 12.5px !important;
        font-weight: 750 !important;
        color: #e2e8f0 !important;
        white-space: nowrap !important;
        transition: 0.2s;
    }

    .showcase-card:hover .showcase-action-btn {
        color: #2dd4bf !important;
        transform: translateX(3px);
    }

    /* ========================================================
       4. KHÁM PHÁ 3 MIỀN (BẢN ĐỒ TƯƠNG TÁC + THÔNG TIN VÙNG)
       ======================================================== */
    .map-section-box {
        background: #ffffff;
        border: 1px solid var(--border-ui);
        border-radius: 28px;
        padding: 35px;
        display: grid;
        grid-template-columns: 0.95fr 1.05fr;
        gap: 35px;
        align-items: center;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.02);
    }

    .vietnam-map-container {
        background: #f1f5f9;
        border-radius: 20px;
        padding: 25px;
        text-align: center;
        position: relative;
        min-height: 380px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .region-photo-panel {
        position: relative;
        height: 100%;
        margin-bottom: 20px;
        overflow: hidden;
        border-radius: 18px;
        background: #dbeafe;
    }

    .region-photo-panel img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .region-tour-link {
        position: relative;
        display: block;
        width: 100%;
        height: 100%;
        color: #fff;
    }

    .region-tour-link[hidden],
    .region-tour-empty[hidden] {
        display: none !important;
    }

    .region-photo-panel::after {
        position: absolute;
        inset: 35% 0 0;
        content: "";
        background: linear-gradient(transparent, rgba(15, 23, 42, 0.72));
    }

    .region-tour-caption {
        position: absolute;
        z-index: 1;
        right: 15px;
        bottom: 12px;
        left: 15px;
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 12px;
        text-shadow: 0 1px 5px rgba(0, 0, 0, 0.55);
    }

    .region-tour-title {
        display: -webkit-box;
        overflow: hidden;
        -webkit-box-orient: vertical;
        -webkit-line-clamp: 2;
        font-size: 14px;
        font-weight: 800;
        line-height: 1.35;
    }

    .region-tour-price {
        flex: 0 0 auto;
        color: #fbbf24;
        font-size: 13px;
        font-weight: 800;
        white-space: nowrap;
    }

    .region-tour-count {
        display: block;
        margin-top: 3px;
        font-size: 11px;
        opacity: 0.9;
    }

    .region-tour-empty {
        display: flex;
        width: 100%;
        height: 100%;
        align-items: center;
        justify-content: center;
        color: #475569;
        font-size: 14px;
        font-weight: 700;
    }

    .map-svg-mockup {
        height: 330px;
        max-height: 100%;
        width: auto;
        max-width: 100%;
        filter: drop-shadow(0 10px 15px rgba(0, 0, 0, 0.1));
    }

    .region-info-col {
        display: flex;
        flex-direction: column;
    }

    .region-tabs-nav {
        display: flex;
        gap: 10px;
        margin-bottom: 22px;
    }

    .btn-region-tab {
        padding: 7px 18px;
        border-radius: 50px;
        font-size: 13px;
        font-weight: 750;
        cursor: pointer;
        border: 1px solid var(--border-ui);
        background: #ffffff;
        color: var(--text-gray);
        transition: 0.2s;
    }

    .btn-region-tab.active {
        background: #042f2e;
        color: #ffffff;
        border-color: #042f2e;
    }

    .region-content-card h3 {
        font-size: 22px;
        font-weight: 850;
        color: var(--text-dark);
        margin: 0 0 10px 0;
    }

    .region-content-card p {
        font-size: 14px;
        color: var(--text-gray);
        line-height: 1.65;
        margin-bottom: 20px;
    }

    .region-feature-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 14px;
        margin-bottom: 20px;
    }

    .home-review-viewport {
        overflow: hidden;
        width: 100%;
    }

    .home-review-track,
    .home-review-group {
        display: flex;
        width: max-content;
    }

    .home-review-track {
        animation: reviewDrift 60s linear infinite;
        will-change: transform;
    }

    .home-review-group {
        gap: 24px;
        padding-right: 24px;
    }

    .home-review-viewport:hover .home-review-track,
    .home-review-viewport:focus-within .home-review-track {
        animation-play-state: paused;
    }

    .home-review-card {
        display: flex;
        flex: 0 0 clamp(280px, 30vw, 420px);
        min-height: 220px;
        flex-direction: column;
        padding: 26px;
        border: 1px solid var(--border-ui);
        border-radius: 20px;
        background: #fff;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.02);
        color: inherit;
        text-decoration: none;
        transition: box-shadow 0.2s ease, transform 0.2s ease;
    }

    .home-review-card:hover {
        color: inherit;
        box-shadow: 0 12px 28px rgba(15, 23, 42, 0.1);
        transform: translateY(-3px);
    }

    .home-review-card:focus-visible {
        outline: 3px solid var(--teal-primary);
        outline-offset: 3px;
    }

    .home-review-tour {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        margin-top: auto;
        padding-top: 16px;
        color: var(--teal-dark);
        font-size: 11px;
        font-weight: 700;
    }

    .home-review-tour span:first-child {
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    @keyframes reviewDrift {
        to {
            transform: translateX(-50%);
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .home-review-viewport {
            overflow-x: auto;
            scroll-snap-type: x mandatory;
        }

        .home-review-track {
            animation: none;
        }

        .home-review-card {
            scroll-snap-align: start;
        }
    }

    .region-feat-item {
        background: var(--bg-soft);
        border: 1px solid var(--border-ui);
        border-radius: 14px;
        padding: 14px;
    }

    .region-feat-item strong {
        display: block;
        font-size: 14px;
        color: var(--text-dark);
        margin-bottom: 4px;
    }

    .region-feat-item span {
        font-size: 12px;
        color: var(--teal-primary);
        font-weight: 700;
    }

    /* ========================================================
       5. HÀNH TRÌNH TRỌN VẸN (4 TÍNH NĂNG CÔNG NGHỆ CỐT LÕI)
       ======================================================== */
    .commitment-card-box {
        background: #ffffff;
        border: 1px solid var(--border-ui);
        border-radius: 28px;
        padding: 35px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.02);
    }

    .stat-counter-strip {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
        padding: 18px 24px;
        background: var(--bg-soft);
        border-radius: 18px;
        border: 1px solid var(--border-ui);
        margin-bottom: 25px;
    }

    .stat-counter-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .stat-counter-item span {
        font-size: 13px;
        font-weight: 600;
        color: var(--text-gray);
    }

    .stat-counter-item strong {
        font-size: 20px;
        font-weight: 900;
        color: var(--teal-primary);
    }

    .feature-row-item {
        background: #ffffff;
        border: 1px solid var(--border-ui);
        border-radius: 16px;
        padding: 18px 22px;
        display: flex;
        gap: 18px;
        align-items: flex-start;
        margin-bottom: 12px;
        transition: 0.2s;
    }

    .feature-row-item:hover {
        border-color: var(--teal-primary);
        box-shadow: 0 8px 20px rgba(13, 148, 136, 0.06);
    }

    .feat-icon-num {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        background: #ccfbf1;
        color: var(--teal-primary);
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        font-size: 15px;
        flex-shrink: 0;
    }

    .feat-text-box h4 {
        font-size: 15px;
        font-weight: 800;
        color: var(--text-dark);
        margin: 0 0 4px 0;
    }

    .feat-text-box p {
        font-size: 13px;
        color: var(--text-gray);
        line-height: 1.5;
        margin: 0;
    }

    /* ========================================================
       6. HƯỚNG DẪN 4 BƯỚC ĐẶT TOUR & THANH TOÁN
       ======================================================== */
    .guide-step-container {
        background: #ffffff;
        border: 1px solid var(--border-ui);
        border-radius: 28px;
        padding: 35px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.02);
    }

    .steps-horizontal-flow {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 15px;
        margin: 25px 0 35px;
        position: relative;
    }

    .step-node-col {
        text-align: center;
        position: relative;
        cursor: pointer;
    }

    .step-circle-badge {
        width: 56px;
        height: 56px;
        border-radius: 50%;
        background: #0d9488;
        color: #ffffff;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        margin: 0 auto 12px;
        font-weight: 800;
        font-size: 12px;
        border: 4px solid #ccfbf1;
        box-shadow: 0 8px 18px rgba(13, 148, 136, 0.22);
        transition: 0.25s ease;
        position: relative;
        z-index: 2;
    }

    .step-node-col:hover .step-circle-badge,
    .step-node-col.active .step-circle-badge {
        background: #115e59;
        border-color: #99f6e4;
        transform: translateY(-3px) scale(1.06);
        box-shadow: 0 12px 24px rgba(13, 148, 136, 0.32);
    }

    .step-node-col::after {
        content: "";
        position: absolute;
        z-index: 0;
        top: 27px;
        left: 50%;
        width: calc(100% + 15px);
        height: 3px;
        background: #d1fae5;
    }

    .step-node-col:last-child::after {
        display: none;
    }

    .step-node-col.active::before {
        content: "";
        position: absolute;
        z-index: 1;
        top: 27px;
        left: 50%;
        width: calc(50% + 7px);
        height: 3px;
        background: #0d9488;
    }

    .step-node-col strong {
        font-size: 14.5px;
        color: var(--text-dark);
        display: block;
        margin-bottom: 4px;
    }

    .step-node-col span {
        font-size: 12px;
        color: var(--text-gray);
        display: block;
        line-height: 1.4;
    }

    .step-detail-bubble {
        position: absolute;
        z-index: 20;
        left: 50%;
        bottom: calc(100% + 10px);
        width: min(240px, 62vw);
        padding: 12px 14px;
        border: 1px solid #99f6e4;
        border-radius: 14px;
        background: #f0fdfa;
        color: #334155;
        font-size: 12px;
        line-height: 1.55;
        text-align: left;
        box-shadow: 0 12px 28px rgba(15, 118, 110, 0.16);
        opacity: 0;
        visibility: hidden;
        transform: translate(-50%, 8px);
        transition: 0.2s ease;
        pointer-events: none;
    }

    .step-detail-bubble::after {
        content: "";
        position: absolute;
        left: 50%;
        bottom: -7px;
        width: 14px;
        height: 14px;
        background: #f0fdfa;
        border-right: 1px solid #99f6e4;
        border-bottom: 1px solid #99f6e4;
        transform: translateX(-50%) rotate(45deg);
    }

    .step-node-col:hover .step-detail-bubble,
    .step-node-col.active .step-detail-bubble,
    .step-node-col:focus-within .step-detail-bubble {
        opacity: 1;
        visibility: visible;
        transform: translate(-50%, 0);
    }

    .payment-trust-bar {
        background: var(--bg-soft);
        border: 1px solid var(--border-ui);
        border-radius: 14px;
        padding: 12px 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 12.5px;
        color: var(--text-gray);
    }

    .pay-methods-list {
        display: flex;
        gap: 8px;
        font-weight: 750;
        color: var(--text-dark);
    }

    .pay-method-badge {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        min-height: 42px;
        padding: 7px 10px;
        border: 1px solid var(--border-ui);
        border-radius: 11px;
        background: #fff;
        font-size: 11.5px;
        white-space: nowrap;
        box-shadow: 0 3px 10px rgba(15, 23, 42, 0.04);
    }

    .pay-method-badge i {
        display: inline-flex;
        width: 27px;
        height: 27px;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        background: #ecfeff;
        font-size: 15px;
    }

    .pay-method-badge.visa i {
        background: #eff6ff;
        color: #1d4ed8;
        font-weight: 900;
    }

    @media (max-width: 1024px) {

        .hero-flex-box,
        .map-section-box {
            grid-template-columns: 1fr;
        }

        .showcase-grid-3,
        .steps-horizontal-flow {
            grid-template-columns: 1fr 1fr;
        }

        .stat-counter-strip {
            grid-template-columns: 1fr;
            gap: 10px;
        }
    }

    @media (max-width: 768px) {

        .showcase-grid-3,
        .steps-horizontal-flow {
            grid-template-columns: 1fr;
        }

        .hero-content-col h1 {
            font-size: 32px;
        }

        .figma-hero {
            padding: 40px 24px;
            min-height: 0;
        }

        .hero-spotlight-card {
            height: 252px;
            max-width: 460px;
        }

        .hero-spotlight-card img {
            height: 140px;
            flex-basis: 140px;
        }

        .region-photo-panel {
            height: 150px;
        }

        .payment-trust-bar {
            align-items: flex-start;
            flex-direction: column;
            gap: 10px;
        }

        .pay-methods-list {
            width: 100%;
            flex-wrap: wrap;
        }

        .pay-method-badge {
            flex: 1 1 120px;
        }

        .step-detail-bubble {
            width: 210px;
        }
    }
</style>

<div class="container">

    <!-- 1. HERO BANNER CÓ CARD SPOTLIGHT BÊN PHẢI -->
    <section class="figma-hero">
        <div class="hero-flex-box">
            <div class="hero-content-col">
                <h1>Khám Phá Vẻ Đẹp Việt Nam</h1>
                <p>Lựa chọn những hành trình du lịch trọn gói tuyệt vời, trải nghiệm dịch vụ chuyên nghiệp và tiện ích công nghệ thông minh hàng đầu.</p>
                <a href="/tours" class="hero-btn-pill">
                    Khám Phá Tất Cả Tour <i class="fas fa-arrow-right"></i>
                </a>
            </div>

            <div class="hero-spotlight-card" id="popularTourCarousel" aria-label="Các tour được đặt nhiều nhất">
                <?php if (!empty($popularTours)): ?>
                    <?php foreach ($popularTours as $index => $popularTour): ?>
                        <a href="/tour/detail/<?= rawurlencode((string)$popularTour['id']) ?>"
                            class="hero-spotlight-slide <?= $index === 0 ? 'active' : '' ?>"
                            <?= $index === 0 ? 'aria-hidden="false"' : 'aria-hidden="true"' ?>>
                            <img src="<?= htmlspecialchars($popularTour['cover_image'] ?: 'https://images.unsplash.com/photo-1528127269322-539801943592?w=600', ENT_QUOTES, 'UTF-8') ?>"
                                alt="<?= htmlspecialchars($popularTour['title'], ENT_QUOTES, 'UTF-8') ?>">
                            <div class="hero-spotlight-info text-white">
                                <div class="overflow-hidden">
                                    <strong class="hero-spotlight-title" style="font-size: 14px;"><?= htmlspecialchars($popularTour['title'], ENT_QUOTES, 'UTF-8') ?></strong>
                                    <small style="font-size: 11px; opacity: 0.85;">🔥 <?= (int)$popularTour['booking_count'] ?> lượt đặt</small>
                                </div>
                                <span class="hero-spotlight-price">
                                    <?= number_format((float)$popularTour['base_price'], 0, ',', '.') ?>đ
                                </span>
                            </div>
                        </a>
                    <?php endforeach; ?>
                <?php else: ?>
                    <a href="/tours" class="hero-spotlight-slide active" aria-hidden="false">
                        <img src="https://img.magnific.com/hinh-chup-cao-cap/ban-do-viet-nam-do-cao-mau-phu-dieu-do-bong-ban-do-do-cao-tren-bien-nen-xanh-lam-hinh-minh-hoa-3d_394271-3860.jpg" alt="Khám phá tour du lịch">
                        <div class="hero-spotlight-info text-white">
                            <strong class="hero-spotlight-title" style="font-size: 14px;">Khám phá các tour du lịch</strong>
                        </div>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- 2. VẺ ĐẸP VIỆT NAM (ĐÃ HIỆN LẠI ĐẦY ĐỦ HUY HIỆU VÀ CHỮ) -->
    <section class="section-wrap">
        <div class="section-head-bar">
            <div>
                <span class="sub">Tiêu Điểm Du Lịch</span>
                <h2>Vẻ Đẹp Việt Nam</h2>
            </div>
            <a href="/tours" class="view-more-link">Xem tất cả tour <i class="fas fa-arrow-right"></i></a>
        </div>

        <div class="showcase-grid-3">
            <?php if (!empty($tours)): ?>
                <?php foreach (array_slice($tours, 0, 3) as $t):
                    $rawDest = $t['tendiadiem'] ?? $t['destination'] ?? 'Việt Nam';
                    if (mb_stripos($rawDest, 'danh lam') !== false || mb_stripos($rawDest, 'khu vực') !== false) {
                        if (preg_match('/(Hà Giang|Hạ Long|Sa Pa|Đà Nẵng|Phú Quốc|Quy Nhơn|Đà Lạt|Nha Trang|Huế|Cần Thơ|Vũng Tàu|Mộc Châu|An Giang|Quảng Bình|Ninh Bình|Bà Rịa)/ui', $t['title'] ?? '', $matches)) {
                            $cleanDest = $matches[1];
                        } else {
                            $cleanDest = $t['region'] ?? 'Việt Nam';
                        }
                    } else {
                        $cleanDest = $rawDest;
                    }
                ?>
                    <a href="/tour/detail/<?= htmlspecialchars($t['id']) ?>" class="showcase-card">
                        <img src="<?= htmlspecialchars(!empty($t['cover_image']) ? $t['cover_image'] : 'https://images.unsplash.com/photo-1559592413-7cec4d0cae2b?w=800') ?>" alt="<?= htmlspecialchars($t['title']) ?>">

                        <!-- LỚP PHỦ DƯỚI ĐÁY GỌN GÀNG -->
                        <div class="showcase-overlay-box">
                            <!-- HÀNG HUY HIỆU: TỈNH BÊN TRÁI + SAO BÊN PHẢI -->
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                                <span class="showcase-pill" style="margin-bottom: 0;">
                                    <?= htmlspecialchars($cleanDest) ?>
                                </span>
                                <span class="showcase-rating-pill">
                                    <i class="fas fa-star"></i><?php if (((float)($t['avg_rating'] ?? 0)) > 0): ?> <?= number_format((float)$t['avg_rating'], 1) ?><?php endif; ?>
                                </span>
                            </div>

                            <!-- TIÊU ĐỀ TOUR -->
                            <h3 class="showcase-title"><?= htmlspecialchars($t['title']) ?></h3>

                            <!-- DÒNG GIÁ VÀ XEM CHI TIẾT -->
                            <div class="showcase-bottom-row">
                                <span class="showcase-price">
                                    <?= number_format((float)($t['base_price'] ?? 0), 0, ',', '.') ?>đ
                                </span>
                                <span class="showcase-action-btn">
                                    Xem chi tiết ➔
                                </span>
                            </div>
                        </div>
                    </a>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </section>

    <!-- 3. KHÁM PHÁ 3 MIỀN VIỆT NAM (BẢN ĐỒ + TAB CHUYỂN VÙNG) -->
    <section class="section-wrap">
        <div class="section-head-bar">
            <div>
                <span class="sub">Hành Trình Di Sản</span>
                <h2>Khám Phá 3 Miền Việt Nam</h2>
            </div>
        </div>

        <div class="map-section-box">
            <!-- Bản đồ minh họa -->
            <div class="vietnam-map-showcase">
                <!-- Ảnh bản đồ Việt Nam Vector chuẩn đẹp, có hiệu ứng nổi 3D -->
                <img src="https://bandovietnamkholon.com/wp-content/uploads/2016/11/ban-do-viet-nam-mau-6.jpg"
                    id="regionMapVisual"
                    alt="Bản đồ Du Lịch Việt Nam"
                    class="map-hero-img">

                <!-- Lớp phủ thông tin địa danh tương tác theo tab miền Bắc - Trung - Nam -->
                <div class="map-floating-tag" id="mapFloatingTag">
                    <i class="fas fa-location-dot text-danger"></i>
                    <div>
                        <strong id="mapTagTitle">Vùng Đông & Tây Bắc</strong>
                        <small id="mapTagSub">Hạ Long • Sa Pa • Hà Giang</small>
                    </div>
                </div>
            </div>

            <style>
                .vietnam-map-showcase {
                    position: relative;
                    width: 100%;
                    height: 100%;
                    min-height: 400px;
                    border-radius: 24px;
                    overflow: hidden;
                    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
                    border: 1px solid #e2e8f0;
                    background: #f8fafc;
                }

                .map-hero-img {
                    width: 100%;
                    height: 100%;
                    object-fit: cover;
                    transition: all 0.5s ease;
                }

                .map-floating-tag {
                    position: absolute;
                    bottom: 20px;
                    left: 20px;
                    background: rgba(255, 255, 255, 0.95);
                    backdrop-filter: blur(8px);
                    padding: 10px 18px;
                    border-radius: 50px;
                    display: flex;
                    align-items: center;
                    gap: 10px;
                    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
                    border: 1px solid rgba(13, 148, 136, 0.3);
                    animation: floatTag 3s ease-in-out infinite;
                }

                .map-floating-tag strong {
                    display: block;
                    font-size: 13px;
                    color: #0f172a;
                }

                .map-floating-tag small {
                    display: block;
                    font-size: 11px;
                    color: #0d9488;
                    font-weight: 700;
                }

                @keyframes floatTag {

                    0%,
                    100% {
                        transform: translateY(0);
                    }

                    50% {
                        transform: translateY(-5px);
                    }
                }
            </style>

            <!-- Nội dung theo vùng miền (Tương tác JS) -->
            <div class="region-info-col">
                <?php $initialRegionTour = $regionalTours['bac'][0] ?? null; ?>
                <div class="region-photo-panel" id="regionTourPanel">
                    <a id="regionTourLink"
                        class="region-tour-link"
                        href="<?= $initialRegionTour ? '/tour/detail/' . rawurlencode((string)$initialRegionTour['id']) : '/tours' ?>"
                        <?= $initialRegionTour ? '' : 'hidden' ?>>
                        <img id="regionImage"
                            src="<?= htmlspecialchars(!empty($initialRegionTour['cover_image']) ? $initialRegionTour['cover_image'] : '/assets/images/default-tour.jpg', ENT_QUOTES, 'UTF-8') ?>"
                            alt="<?= htmlspecialchars($initialRegionTour['title'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                        <div class="region-tour-caption">
                            <div>
                                <strong class="region-tour-title" id="regionTourTitle"><?= htmlspecialchars($initialRegionTour['title'] ?? '', ENT_QUOTES, 'UTF-8') ?></strong>
                                <small class="region-tour-count" id="regionTourCount">🔥 <?= (int)($initialRegionTour['booking_count'] ?? 0) ?> lượt đặt</small>
                            </div>
                            <span class="region-tour-price" id="regionTourPrice"><?= $initialRegionTour ? number_format((float)$initialRegionTour['base_price'], 0, ',', '.') . 'đ' : '' ?></span>
                        </div>
                    </a>
                    <div class="region-tour-empty" id="regionTourEmpty" <?= $initialRegionTour ? 'hidden' : '' ?>>
                        Chưa có tour đang mở bán ở vùng này.
                    </div>
                </div>
                <div class="region-tabs-nav">
                    <button type="button" class="btn-region-tab active" onclick="switchRegion('bac', this)">Miền Bắc</button>
                    <button type="button" class="btn-region-tab" onclick="switchRegion('trung', this)">Miền Trung</button>
                    <button type="button" class="btn-region-tab" onclick="switchRegion('nam', this)">Miền Nam</button>
                </div>

                <div class="region-content-card">
                    <h3 id="regionTitle">Miền Bắc — Di sản kỳ vĩ & Bản sắc vùng cao</h3>
                    <p id="regionDesc">Từ vịnh biển kỳ quan thế giới Hạ Long đến những thửa ruộng bậc thang kỳ vĩ trên đỉnh Sa Pa, Tây Bắc là điểm đến không thể bỏ lỡ của mọi du khách yêu thiên nhiên hùng vĩ.</p>

                    <div class="region-feature-grid">
                        <div class="region-feat-item">
                            <strong id="regionFeat1">Hạ Long – Sa Pa</strong>
                            <span>Điểm đến nổi bật nhất</span>
                        </div>
                        <div class="region-feat-item">
                            <strong id="regionFeat2">Từ 3.450.000đ</strong>
                            <span>Giá tour trọn gói ưu đãi</span>
                        </div>
                    </div>

                    <div>
                        <a href="/tours" id="regionLink" class="hero-btn-pill" style="font-size: 13.5px; padding: 10px 24px;">
                            Xem tour vùng này <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 4. HÀNH TRÌNH TRỌN VẸN (CAM KẾT CÔNG NGHỆ & ĐIỂM SỐ CỐT LÕI) -->
    <section class="section-wrap">
        <div class="commitment-card-box">
            <div class="section-head-bar" style="margin-bottom: 20px; border-left-color: #042f2e;">
                <div>
                    <span class="sub" style="color: var(--teal-primary);">Tiện Ích &amp; Cam Kết</span>
                    <h2>Hành trình trọn vẹn từ lúc tìm kiếm đến khi trở về</h2>
                </div>
            </div>

            <div class="stat-counter-strip">
                <div class="stat-counter-item">
                    <span>Điểm đến trên cả nước</span>
                    <strong>120+</strong>
                </div>
                <div class="stat-counter-item">
                    <span>Du khách tin chọn</span>
                    <strong>45.000+</strong>
                </div>
                <div class="stat-counter-item">
                    <span>Đánh giá dịch vụ</span>
                    <strong>4.9 / 5.0</strong>
                </div>
            </div>

            <div class="feature-row-item">
                <div class="feat-icon-num">1</div>
                <div class="feat-text-box">
                    <h4>Tìm kiếm thông minh bằng thị giác máy tính &amp; AI</h4>
                    <p>Khách hàng chỉ cần tải ảnh phong cảnh lên, mô hình MobileNetV2 tự động so khớp vector đặc trưng để nhận diện địa danh và gợi ý tour tương ứng.</p>
                </div>
            </div>

            <div class="feature-row-item">
                <div class="feat-icon-num">2</div>
                <div class="feat-text-box">
                    <h4>Đặt tour &amp; thanh toán trực tuyến bảo mật VNPAY</h4>
                    <p>Minh bạch giá niêm yết, hỗ trợ quét mã VNPAY-QR hoặc thẻ ATM/Internet Banking với mã băm chữ ký điện tử HMAC-SHA512 tự động xuất hóa đơn.</p>
                </div>
            </div>

            <div class="feature-row-item">
                <div class="feat-icon-num">3</div>
                <div class="feat-text-box">
                    <h4>Hướng dẫn viên dẫn đoàn &amp; điểm danh số hóa thời gian thực</h4>
                    <p>Hệ thống hỗ trợ hướng dẫn viên tiếp nhận tour và thực hiện điểm danh du khách trực tiếp trên thiết bị di động, tự động lưu vết thời gian máy chủ.</p>
                </div>
            </div>

            <div class="feature-row-item">
                <div class="feat-icon-num">4</div>
                <div class="feat-text-box">
                    <h4>Chăm sóc &amp; hỗ trợ trực tuyến suốt 24/7</h4>
                    <p>Trợ lý ảo Chatbot thông minh sẵn sàng tư vấn giá vé, lịch trình và giải đáp thắc mắc của du khách bất kỳ lúc nào.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- 5. HƯỚNG DẪN 4 BƯỚC ĐẶT TOUR & THANH TOÁN -->
    <section class="section-wrap">
        <div class="guide-step-container">
            <div class="section-head-bar" style="border-left-color: #042f2e;">
                <div>
                    <span class="sub">Quy Trình Đơn Giản</span>
                    <h2>Hướng Dẫn Đặt Tour &amp; Thanh Toán</h2>
                </div>
            </div>

            <div class="steps-horizontal-flow">
                <div class="step-node-col active" tabindex="0" role="button" aria-label="Bước 1: Chọn Tour" onclick="activateBookingStep(this)">
                    <div class="step-circle-badge">BƯỚC 1</div>
                    <strong>Chọn Tour</strong>
                    <span>Tìm kiếm &amp; chọn lịch trình đi</span>
                    <div class="step-detail-bubble">Chọn điểm đến, ngày khởi hành và số lượng khách. Hệ thống sẽ hiển thị giá và số chỗ còn lại phù hợp.</div>
                </div>

                <div class="step-node-col" tabindex="0" role="button" aria-label="Bước 2: Điền Thông Tin" onclick="activateBookingStep(this)">
                    <div class="step-circle-badge">BƯỚC 2</div>
                    <strong>Điền Thông Tin</strong>
                    <span>Nhập số vé &amp; áp mã giảm giá</span>
                    <div class="step-detail-bubble">Điền họ tên, số điện thoại, email và yêu cầu đặc biệt. Kiểm tra lại tổng tiền trước khi thanh toán.</div>
                </div>

                <div class="step-node-col" tabindex="0" role="button" aria-label="Bước 3: Thanh Toán" onclick="activateBookingStep(this)">
                    <div class="step-circle-badge">BƯỚC 3</div>
                    <strong>Thanh Toán</strong>
                    <span>Quét VNPAY-QR hoặc thẻ ATM</span>
                    <div class="step-detail-bubble">Thanh toán an toàn qua cổng VNPAY bằng mã QR, thẻ ATM nội địa hoặc thẻ quốc tế.</div>
                </div>

                <div class="step-node-col" tabindex="0" role="button" aria-label="Bước 4: Khởi Hành" onclick="activateBookingStep(this)">
                    <div class="step-circle-badge">BƯỚC 4</div>
                    <strong>Khởi Hành</strong>
                    <span>Nhận vé &amp; điểm danh lên xe</span>
                    <div class="step-detail-bubble">Sau thanh toán thành công, vé điện tử được tạo. Mang vé hoặc mã đơn tour đến điểm hẹn để điểm danh.</div>
                </div>
            </div>

            <div class="payment-trust-bar">
                <span>Phương thức thanh toán được chấp nhận:</span>
                <div class="pay-methods-list">
                    <span class="pay-method-badge"><i class="fas fa-qrcode text-primary"></i> VNPAY-QR</span>
                    <span class="pay-method-badge"><i class="fas fa-credit-card text-success"></i> ATM Nội Địa</span>
                    <span class="pay-method-badge visa"><i class="fab fa-cc-visa"></i> Visa / Mastercard</span>
                </div>
            </div>
        </div>
    </section>

    <!-- 6. ĐÁNH GIÁ THỰC TẾ CỦA KHÁCH HÀNG TỪ CSDL -->
    <?php if (!empty($reviews)): ?>
        <section class="section-wrap">
            <div class="section-head-bar">
                <div>
                    <span class="sub">Phản Hồi Du Khách</span>
                    <h2>Trải Nghiệm Thật</h2>
                </div>
            </div>

            <div class="home-review-viewport" aria-label="Đánh giá thật từ khách hàng, tự động chuyển">
                <div class="home-review-track">
                    <?php foreach ([false, true] as $isReviewClone): ?>
                        <div class="home-review-group" <?= $isReviewClone ? 'aria-hidden="true"' : '' ?>>
                            <?php foreach ($reviews as $rev):
                                $reviewHref = '/tour/detail/' . rawurlencode((string)$rev['tour_id']) .
                                    '#review-' . rawurlencode((string)$rev['review_id']);
                            ?>
                                <a class="home-review-card" href="<?= htmlspecialchars($reviewHref, ENT_QUOTES, 'UTF-8') ?>" tabindex="<?= $isReviewClone ? '-1' : '0' ?>">
                                    <div style="color: #fbbf24; margin-bottom: 12px; font-size: 13px;">
                                        <?php for ($i = 1; $i <= 5; $i++): ?>
                                            <i class="fas fa-star" style="color: <?= $i <= (int)($rev['sosao'] ?? 5) ? '#fbbf24' : '#cbd5e1' ?>;"></i>
                                        <?php endfor; ?>
                                    </div>
                                    <p style="font-size: 14px; line-height: 1.6; color: var(--text-gray); margin-bottom: 20px; flex-grow: 1; font-style: italic;">
                                        "<?= htmlspecialchars($rev['binhluan'], ENT_QUOTES, 'UTF-8') ?>"
                                    </p>
                                    <div style="display: flex; align-items: center; gap: 12px;">
                                        <div style="width: 38px; height: 38px; border-radius: 50%; background: #e0f2fe; color: #0369a1; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 13.5px;">
                                            <?= htmlspecialchars(mb_substr($rev['user_name'] ?? 'K', 0, 1), ENT_QUOTES, 'UTF-8') ?>
                                        </div>
                                        <div>
                                            <strong style="color: var(--text-dark); font-size: 14px;"><?= htmlspecialchars($rev['user_name'], ENT_QUOTES, 'UTF-8') ?></strong>
                                            <div style="font-size: 11px; color: #94a3b8;"><?= date('d/m/Y', strtotime($rev['ngaydanhgia'] ?? 'now')) ?></div>
                                        </div>
                                    </div>
                                    <div class="home-review-tour">
                                        <span><?= htmlspecialchars($rev['tour_title'], ENT_QUOTES, 'UTF-8') ?></span>
                                        <span>Xem bình luận <i class="fas fa-arrow-right ms-1"></i></span>
                                    </div>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

</div>

<!-- JAVASCRIPT ĐỔI THÔNG TIN VÙNG MIỀN NHANH -->
<script>
    const regionData = {
        bac: {
            title: "Miền Bắc — Di sản kỳ vĩ & Bản sắc vùng cao",
            desc: "Từ vịnh biển kỳ quan thế giới Hạ Long đến những thửa ruộng bậc thang kỳ vĩ trên đỉnh Sa Pa, Tây Bắc là điểm đến không thể bỏ lỡ của mọi du khách yêu thiên nhiên hùng vĩ.",
            feat1: "Hạ Long – Sa Pa",
            feat2: "Từ 3.450.000đ",
            link: "/tours?region=Miền+Bắc"
        },
        trung: {
            title: "Miền Trung — Con đường di sản & Biển xanh cát trắng",
            desc: "Hành trình kết nối Cố đô Huế trầm mặc, Phố cổ Hội An lung linh đèn lồng và những bãi biển quyến rũ bậc nhất hành tinh tại Đà Nẵng, Nha Trang, Quy Nhơn.",
            feat1: "Đà Nẵng – Hội An",
            feat2: "Từ 3.950.000đ",
            link: "/tours?region=Miền+Trung"
        },
        nam: {
            title: "Miền Nam — Sông nước miệt vườn & Thiên đường đảo ngọc",
            desc: "Trải nghiệm văn hóa chợ nổi miền Tây trù phú, khám phá sự phồn hoa của Sài Gòn và đắm chìm trong làn nước ngọc bích tại đảo ngọc Phú Quốc xinh đẹp.",
            feat1: "Phú Quốc – Cần Thơ",
            feat2: "Từ 2.990.000đ",
            link: "/tours?region=Miền+Nam"
        }
    };

    const regionalTours = <?= json_encode(
                                $regionalTours ?? ['bac' => [], 'trung' => [], 'nam' => []],
                                JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
                            ) ?>;
    let regionTourTimer = null;

    function showRegionTour(key, index) {
        const tours = regionalTours[key] || [];
        const tourLink = document.getElementById('regionTourLink');
        const emptyState = document.getElementById('regionTourEmpty');

        if (tours.length === 0) {
            tourLink.hidden = true;
            emptyState.hidden = false;
            return;
        }

        const tour = tours[index % tours.length];
        tourLink.href = '/tour/detail/' + encodeURIComponent(tour.id);
        const image = document.getElementById('regionImage');
        image.src = tour.cover_image || '/assets/images/default-tour.jpg';
        image.alt = tour.title;
        document.getElementById('regionTourTitle').innerText = tour.title;
        document.getElementById('regionTourCount').innerText = '🔥 ' + Number(tour.booking_count).toLocaleString('vi-VN') + ' lượt đặt';
        document.getElementById('regionTourPrice').innerText = Number(tour.base_price).toLocaleString('vi-VN') + 'đ';
        tourLink.hidden = false;
        emptyState.hidden = true;
    }

    function activateBookingStep(step) {
        document.querySelectorAll('.step-node-col').forEach(function(node) {
            node.classList.remove('active');
        });
        step.classList.add('active');
    }

    function switchRegion(key, btn) {
        document.querySelectorAll('.btn-region-tab').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');

        const data = regionData[key];
        document.getElementById('regionTitle').innerText = data.title;
        document.getElementById('regionDesc').innerText = data.desc;
        document.getElementById('regionFeat1').innerText = data.feat1;
        document.getElementById('regionFeat2').innerText = data.feat2;
        document.getElementById('regionLink').href = data.link;
        if (regionTourTimer !== null) {
            window.clearInterval(regionTourTimer);
        }
        showRegionTour(key, 0);
        if ((regionalTours[key] || []).length > 1) {
            let tourIndex = 0;
            regionTourTimer = window.setInterval(function() {
                tourIndex = (tourIndex + 1) % regionalTours[key].length;
                showRegionTour(key, tourIndex);
            }, 5000);
        }
    }

    switchRegion('bac', document.querySelector('.btn-region-tab.active'));
</script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const slides = document.querySelectorAll('#popularTourCarousel .hero-spotlight-slide');
        if (slides.length < 2) return;

        let currentSlide = 0;
        window.setInterval(function() {
            slides[currentSlide].classList.remove('active');
            slides[currentSlide].setAttribute('aria-hidden', 'true');
            currentSlide = (currentSlide + 1) % slides.length;
            slides[currentSlide].classList.add('active');
            slides[currentSlide].setAttribute('aria-hidden', 'false');
        }, 4500);
    });
</script>

<?php require_once __DIR__ . '/layouts/footer.php'; ?>