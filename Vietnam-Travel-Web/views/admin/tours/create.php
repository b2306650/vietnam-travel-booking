<?php
$departureMap = $departureMap ?? [];
?>
<style>
    .admin-tour-create-card {
        background: #fff;
        border-radius: 24px;
        box-shadow: 0 10px 35px rgba(0, 0, 0, 0.03);
        border: 1px solid rgba(226, 232, 240, 0.8);
        overflow: hidden;
    }

    .article-header-v5 {
        padding: 30px 40px 20px;
        border-bottom: 1px solid #f1f5f9;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .cat-tag-v5 {
        display: inline-block;
        background: #f0fdfa;
        color: #0d9488;
        padding: 5px 14px;
        border-radius: 50px;
        font-weight: 700;
        font-size: 12px;
        margin-bottom: 8px;
    }

    .step-indicator {
        display: flex;
        justify-content: space-between;
        margin: 25px 60px;
        position: relative;
    }

    .step-item {
        text-align: center;
        position: relative;
        z-index: 2;
        flex: 1;
        cursor: pointer;
    }

    .step-circle {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        background: #e2e8f0;
        color: #64748b;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 8px;
        font-weight: bold;
        font-size: 14px;
        transition: 0.3s;
    }

    .step-item.active .step-circle {
        background: #0d9488;
        color: white;
        box-shadow: 0 0 15px rgba(13, 148, 136, 0.4);
    }

    .step-item.active span {
        color: #0d9488;
        font-weight: bold;
    }

    .step-line {
        position: absolute;
        top: 18px;
        left: 16%;
        right: 16%;
        height: 3px;
        background: #e2e8f0;
        z-index: 1;
    }

    .form-body-v5 {
        padding: 20px 40px 40px;
        min-height: 420px;
    }

    .form-label {
        font-size: 13.5px;
        font-weight: 700;
        color: #475569;
        margin-bottom: 6px;
    }

    .form-control,
    .form-select {
        border-radius: 12px;
        padding: 12px 16px;
        border: 1px solid #e2e8f0;
        background: #f8fafc;
        font-size: 14px;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: #0d9488;
        box-shadow: 0 0 0 4px rgba(13, 148, 136, 0.1);
        background: #fff;
    }

    .form-step {
        display: none;
    }

    .form-step.active {
        display: block;
        animation: fadeIn 0.4s ease;
    }

    .timeline-day-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 20px;
        position: relative;
    }

    .btn-add-timeline {
        background: #0d9488;
        color: white;
        border: none;
        padding: 8px 18px;
        border-radius: 50px;
        font-weight: 700;
        font-size: 13px;
        cursor: pointer;
    }

    .btn-remove-day {
        position: absolute;
        top: 15px;
        right: 15px;
        background: #fee2e2;
        color: #ef4444;
        border: none;
        border-radius: 8px;
        padding: 4px 10px;
        font-size: 12px;
        font-weight: bold;
        cursor: pointer;
    }

    .image-dropzone-box {
        border: 2px dashed #0d9488;
        border-radius: 20px;
        background: #f0fdfa;
        padding: 35px 20px;
        text-align: center;
        cursor: pointer;
        transition: 0.3s;
        margin-bottom: 20px;
    }

    .image-dropzone-box:hover {
        background: #ccfbf1;
        transform: translateY(-2px);
    }

    .gallery-preview-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
        gap: 15px;
        margin-bottom: 25px;
    }

    .gallery-preview-item {
        position: relative;
        height: 140px;
        border-radius: 16px;
        overflow: hidden;
        border: 2.5px solid #e2e8f0;
        background: #fff;
        cursor: pointer;
        transition: 0.3s;
    }

    .gallery-preview-item:hover {
        transform: scale(1.03);
    }

    .gallery-preview-item img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .gallery-preview-item.is-cover {
        border: 3.5px solid #0d9488;
        box-shadow: 0 0 15px rgba(13, 148, 136, 0.4);
    }

    .badge-cover-tag {
        position: absolute;
        top: 8px;
        left: 8px;
        background: #0d9488;
        color: white;
        padding: 3px 8px;
        border-radius: 50px;
        font-size: 10.5px;
        font-weight: 800;
        display: none;
    }

    .gallery-preview-item.is-cover .badge-cover-tag {
        display: block;
    }

    .btn-delete-img {
        position: absolute;
        top: 8px;
        right: 8px;
        width: 26px;
        height: 26px;
        border-radius: 50%;
        background: rgba(239, 68, 68, 0.9);
        color: white;
        border: none;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 11px;
        cursor: pointer;
        transition: 0.2s;
    }

    .btn-delete-img:hover {
        background: #dc2626;
        transform: scale(1.15);
    }

    .admin-footer-bar-v5 {
        background: #1e293b;
        padding: 20px 40px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom-left-radius: 24px;
        border-bottom-right-radius: 24px;
    }

    .btn-step {
        padding: 12px 25px;
        border-radius: 12px;
        font-weight: 700;
        cursor: pointer;
        border: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-size: 14px;
        transition: 0.3s;
    }

    .btn-next {
        background: #0d9488;
        color: white;
    }

    .btn-next:hover {
        background: #0f766e;
        transform: translateY(-2px);
    }

    .btn-prev {
        background: rgba(255, 255, 255, 0.15);
        color: white;
    }

    .btn-submit {
        background: #10b981;
        color: white;
    }

    .btn-submit:hover {
        background: #059669;
        transform: translateY(-2px);
    }

    .pickup-selector-card {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 14px 16px;
    }

    .pickup-check-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(230px, 1fr));
        gap: 8px;
        margin-top: 8px;
    }

    .pickup-check-item {
        display: flex;
        align-items: flex-start;
        gap: 8px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 8px 11px;
        font-size: 13px;
        color: #1e293b;
        cursor: pointer;
        transition: 0.15s;
        margin: 0;
    }

    .pickup-check-item:hover {
        border-color: #0d9488;
        background: #f0fdfa;
    }

    .pickup-check-item input[type="checkbox"] {
        accent-color: #0d9488;
        margin-top: 3px;
        flex-shrink: 0;
    }

    .pickup-db-preview {
        margin-top: 6px;
        padding: 8px 12px;
        border-radius: 10px;
        background: #f0fdfa;
        border: 1px solid #ccfbf1;
        font-size: 12px;
        color: #0f766e;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(10px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>

<div class="admin-tour-create-card">
    <div class="article-header-v5">
        <div>
            <span class="cat-tag-v5">Quản lý Tour</span>
            <h2 style="font-size: 24px; font-weight: 800; color: #0f172a; margin: 0;">Thêm Gói Tour Du Lịch Mới</h2>
        </div>
        <a href="/admin/tours" class="btn btn-outline-secondary rounded-pill px-4 fw-bold" style="font-size: 13px;">
            ← Quay lại danh sách
        </a>
    </div>

    <div class="step-indicator">
        <div class="step-line"></div>
        <div class="step-item active" id="step-node-1" onclick="goToStep(1)">
            <div class="step-circle">1</div>
            <span class="small">Bước 1: Thông tin & Lịch trình</span>
        </div>
        <div class="step-item" id="step-node-2" onclick="goToStep(2)">
            <div class="step-circle">2</div>
            <span class="small">Bước 2: Hình ảnh & Mô tả</span>
        </div>
        <div class="step-item" id="step-node-3" onclick="goToStep(3)">
            <div class="step-circle">3</div>
            <span class="small">Bước 3: Lộ trình chi tiết</span>
        </div>
    </div>

    <form action="/admin/tours/store" method="POST" enctype="multipart/form-data" id="multiStepTourForm">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token ?? '', ENT_QUOTES, 'UTF-8') ?>">

        <div class="form-body-v5">

            <!-- ================= BƯỚC 1 ================= -->
            <div class="form-step active" id="step-1">
                <h5 class="fw-bold mb-3 text-dark border-bottom pb-2">Bước 1: Thông tin gói tour & Các đợt khởi hành</h5>
                <div class="row">
                    <div class="col-md-12 mb-3">
                        <label class="form-label">Tên chuyến Tour *</label>
                        <input type="text" name="title" id="tour_title" class="form-control" required placeholder="VD: Tour Du Lịch Đà Nẵng - Hội An - Bà Nà Hills 4N3Đ...">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tỉnh / Thành phố du lịch (Địa danh) *</label>
                        <select name="ma_dia_diem" id="tour_location" class="form-select" required>
                            <option value="">-- Chọn địa danh hành trình --</option>
                            <?php if (!empty($locations)): ?>
                                <?php foreach ($locations as $loc):
                                    $locId = $loc['madiadiem'] ?? $loc['MaDiaDiem'] ?? '';
                                    $locName = $loc['tendiadiem'] ?? $loc['TenDiaDiem'] ?? '';
                                    $locRegion = $loc['vungmien'] ?? $loc['VungMien'] ?? '';
                                ?>
                                    <option value="<?= htmlspecialchars($locId, ENT_QUOTES, 'UTF-8') ?>">
                                        <?= htmlspecialchars($locName, ENT_QUOTES, 'UTF-8') ?> (<?= htmlspecialchars($locRegion, ENT_QUOTES, 'UTF-8') ?>)
                                    </option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Điểm khởi hành *</label>
                        <select name="diem_khoi_hanh" id="tour_departure" class="form-select" required onchange="onDepartureSelectChange(this.value)">
                            <option value="">-- Chọn thành phố khởi hành --</option>
                            <?php foreach (array_keys($departureMap) as $cityName): ?>
                                <option value="<?= htmlspecialchars($cityName, ENT_QUOTES, 'UTF-8') ?>">
                                    <?= htmlspecialchars($cityName, ENT_QUOTES, 'UTF-8') ?>
                                </option>
                            <?php endforeach; ?>
                            <option value="__custom__">+ Nhập tỉnh/thành phố khác...</option>
                        </select>
                        <input type="text" name="diem_khoi_hanh_custom" id="tour_departure_custom" class="form-control mt-2"
                            style="display:none;" placeholder="Nhập tên tỉnh/thành phố khởi hành...">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Điểm đến cụ thể *</label>
                        <input type="text" name="destination" id="tour_dest" class="form-control" required placeholder="VD: Bán đảo Sơn Trà, Cầu Rồng, Phố cổ Hội An">
                    </div>

                    <div class="col-md-12 mb-3">
                        <input type="hidden" name="diem_don_chi_tiet" id="tour_pickup_points" value="">
                        <div class="pickup-selector-card">
                            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                                <label class="form-label mb-0">
                                    <i class="fas fa-map-pin me-1" style="color:#0d9488;"></i>
                                    Điểm đón khách cho tour này
                                </label>
                                <label class="small fw-bold mb-0" id="selectAllPickupWrap" style="display:none; color:#0d9488; cursor:pointer;">
                                    <input type="checkbox" id="selectAllPickups" checked onchange="toggleAllPickups(this.checked)" style="accent-color:#0d9488;">
                                    Chọn tất cả điểm mặc định
                                </label>
                            </div>

                            <div id="pickupEmptyHint" class="text-muted small mt-2">
                                Vui lòng chọn <b>Điểm khởi hành</b> ở trên để tải danh sách điểm đón từ CSDL.
                            </div>

                            <div id="pickupCheckboxList" class="pickup-check-grid" style="display:none;"></div>

                            <div class="mt-2 pt-2 border-top">
                                <input type="text" id="tour_pickup_custom" class="form-control form-control-sm"
                                    placeholder="+ Nhập thêm điểm đón khác cho riêng tour này (nếu có, cách nhau dấu phẩy)..."
                                    oninput="syncPickupHiddenValue()">
                                <small id="pickupModeNote" class="text-muted d-block mt-1" style="font-size: 11.5px;"></small>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-12 mb-3">
                        <label class="form-label">Chủ đề Tour (AI gợi ý) *</label>
                        <select name="theme" class="form-select">
                            <option value="Nghỉ dưỡng & Biển đảo">Nghỉ dưỡng &amp; Biển đảo</option>
                            <option value="Khám phá & Trải nghiệm">Khám phá &amp; Trải nghiệm</option>
                            <option value="Văn hóa & Lịch sử">Văn hóa &amp; Lịch sử</option>
                            <option value="Sinh thái & Thiên nhiên">Sinh thái &amp; Thiên nhiên</option>
                        </select>
                    </div>

                    <div class="col-md-12 mb-3 mt-2">
                        <div class="d-flex justify-content-between align-items-center mb-2 border-top pt-3">
                            <div>
                                <label class="form-label fw-bold text-dark mb-0">
                                    <i class="fas fa-calendar-alt text-teal me-1" style="color: #0d9488;"></i>
                                    Các đợt khởi hành &amp; Bảng giá theo đợt *
                                </label>
                                <small class="text-muted d-block">Mỗi đợt có thể đặt mức giá khác nhau tùy theo ngày thường hay cuối tuần, mùa lễ tết.</small>
                            </div>
                            <button type="button" class="btn btn-sm btn-outline-teal" onclick="addScheduleRow()" style="border-radius: 50px; font-weight: 700; border: 1.5px solid #0d9488; color: #0d9488;">
                                <i class="fas fa-plus me-1"></i> Thêm đợt khởi hành
                            </button>
                        </div>

                        <div id="scheduleContainer">
                            <div class="schedule-row p-3 mb-3 rounded-3" id="schedule-row-1" style="background: #f8fafc; border: 1.5px solid #e2e8f0; position: relative;">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="badge" style="background: #0d9488; color: white;">Đợt 1</span>
                                </div>
                                <div class="row g-2">
                                    <div class="col-md-3">
                                        <label class="form-label small mb-1">Ngày đi *</label>
                                        <input type="date" name="start_dates[]" class="form-control start-date-input"
                                            min="<?= date('Y-m-d', strtotime('+1 day')) ?>"
                                            onchange="syncEndDateMin(this)" required>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label small mb-1">Ngày về *</label>
                                        <input type="date" name="end_dates[]" class="form-control end-date-input"
                                            min="<?= date('Y-m-d', strtotime('+1 day')) ?>" required>
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label small mb-1">Số chỗ *</label>
                                        <input type="number" name="schedule_seats[]" class="form-control" value="25" min="1" required>
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label small mb-1">Giá Người lớn *</label>
                                        <input type="number" name="schedule_adult_prices[]" class="form-control adult-price-input" placeholder="VD: 3200000" min="1000" required>
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label small mb-1">Giá Trẻ em *</label>
                                        <input type="number" name="schedule_child_prices[]" class="form-control" placeholder="VD: 2100000" min="0" required>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ================= BƯỚC 2 ================= -->
            <div class="form-step" id="step-2">
                <h5 class="fw-bold mb-3 text-dark border-bottom pb-2">Bước 2: Album ảnh tour &amp; Chọn ảnh bìa</h5>

                <div class="image-dropzone-box" onclick="document.getElementById('multiImagePicker').click()">
                    <i class="fas fa-cloud-upload-alt fa-3x mb-2" style="color: #0d9488;"></i>
                    <h6 class="fw-bold text-dark mb-1">Bấm vào đây để tải ảnh lên</h6>
                    <p class="text-muted small mb-0">Hỗ trợ chọn nhiều ảnh cùng lúc, có thể bấm chọn thêm nhiều lần. Bấm vào ảnh để đặt làm <b>Ảnh Bìa</b>.</p>
                </div>
                <input type="file" id="multiImagePicker" accept="image/*" multiple style="display: none;" onchange="handleFilesSelected(this)">

                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="small fw-bold text-dark">
                        Danh sách ảnh đã chọn (<span id="totalImgCount">0</span> ảnh) - <span style="color: #0d9488;">Nhấp vào ảnh để chọn làm Ảnh Bìa</span>
                    </span>
                </div>
                <div class="gallery-preview-grid" id="galleryPreviewContainer"></div>

                <div class="row">
                    <div class="col-md-12 mb-3">
                        <label class="form-label">Mô tả tổng quan / Điểm nhấn hành trình *</label>
                        <textarea name="description" id="tour_desc" rows="6" class="form-control" placeholder="Nhập điểm đặc sắc của tour, dịch vụ khách sạn 4-5 sao, xe đưa đón, các bữa ăn đặc sản..."></textarea>
                    </div>
                </div>
            </div>

            <!-- ================= BƯỚC 3 ================= -->
            <div class="form-step" id="step-3">
                <div class="d-flex justify-content-between align-items-center mb-3 border-bottom pb-2">
                    <h5 class="fw-bold mb-0 text-dark">Bước 3: Nhập lộ trình chi tiết từng ngày</h5>
                    <button type="button" class="btn-add-timeline" onclick="addTimelineDay()">
                        <i class="fas fa-plus me-1"></i> Thêm Ngày Tiếp Theo
                    </button>
                </div>

                <div id="timelineContainer">
                    <div class="timeline-day-box" id="day-box-1">
                        <span class="badge bg-secondary mb-2">Ngày 1</span>
                        <div class="mb-2">
                            <label class="form-label">Tiêu đề ngày 1 *</label>
                            <input type="text" name="timeline_title[]" class="form-control" required placeholder="VD: ĐÓN KHÁCH - ĐÀ NẴNG - BÁN ĐẢO SƠN TRÀ">
                        </div>
                        <div>
                            <label class="form-label">Chi tiết hoạt động ngày 1 *</label>
                            <textarea name="timeline_content[]" rows="3" class="form-control" required placeholder="08h00 đón khách tại sân bay, nhận phòng khách sạn, dùng bữa trưa hải sản..."></textarea>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <footer class="admin-footer-bar-v5">
            <div>
                <button type="button" class="btn-step btn-prev" id="btnPrev" onclick="nextStep(-1)" style="display: none;">
                    <i class="fas fa-arrow-left"></i> Quay lại
                </button>
            </div>

            <div>
                <button type="button" class="btn-step btn-next" id="btnNext" onclick="nextStep(1)">
                    Tiếp theo <i class="fas fa-arrow-right"></i>
                </button>
                <button type="submit" class="btn-step btn-submit" id="btnSubmit" style="display: none;">
                    <i class="fas fa-check"></i> Hoàn Thành &amp; Mở Bán Tour
                </button>
            </div>
        </footer>
    </form>
</div>

<script>
    let currentStep = 1;
    const totalSteps = 3;

    // Đọc trực tiếp từ bảng diem_don_mac_dinh trong PostgreSQL
    const pickupTemplates = <?= json_encode($departureMap, JSON_UNESCAPED_UNICODE) ?>;

    function onDepartureSelectChange(depVal) {
        const customCityInput = document.getElementById('tour_departure_custom');
        const listBox = document.getElementById('pickupCheckboxList');
        const emptyHint = document.getElementById('pickupEmptyHint');
        const selectAllWrap = document.getElementById('selectAllPickupWrap');
        const selectAllCb = document.getElementById('selectAllPickups');

        if (depVal === '__custom__') {
            customCityInput.style.display = 'block';
            customCityInput.required = true;
            customCityInput.focus();

            listBox.innerHTML = '';
            listBox.style.display = 'none';
            selectAllWrap.style.display = 'none';
            emptyHint.style.display = 'block';
            emptyHint.innerHTML = 'Tỉnh này chưa có điểm đón mẫu trong CSDL. Bạn có thể nhập điểm đón riêng ở ô bên dưới hoặc để trống để dùng điểm tập trung trung tâm.';
            syncPickupHiddenValue();
            return;
        }

        customCityInput.style.display = 'none';
        customCityInput.required = false;
        customCityInput.value = '';

        const points = (depVal && Array.isArray(pickupTemplates[depVal])) ? pickupTemplates[depVal] : [];
        listBox.innerHTML = '';

        if (points.length === 0) {
            listBox.style.display = 'none';
            selectAllWrap.style.display = 'none';
            emptyHint.style.display = 'block';
            emptyHint.textContent = depVal ?
                `Thành phố "${depVal}" chưa có điểm đón mặc định nào.` :
                'Vui lòng chọn Điểm khởi hành ở trên để tải danh sách điểm đón từ CSDL.';
            syncPickupHiddenValue();
            return;
        }

        emptyHint.style.display = 'none';
        selectAllWrap.style.display = 'inline-flex';
        selectAllCb.checked = true;
        listBox.style.display = 'grid';

        points.forEach(pt => {
            const label = document.createElement('label');
            label.className = 'pickup-check-item';
            const cb = document.createElement('input');
            cb.type = 'checkbox';
            cb.className = 'pickup-point-cb';
            cb.value = pt;
            cb.checked = true;
            cb.addEventListener('change', syncPickupHiddenValue);

            const span = document.createElement('span');
            span.textContent = pt;
            label.appendChild(cb);
            label.appendChild(span);
            listBox.appendChild(label);
        });

        syncPickupHiddenValue();
    }

    function toggleAllPickups(checked) {
        document.querySelectorAll('.pickup-point-cb').forEach(cb => {
            cb.checked = checked;
        });
        syncPickupHiddenValue();
    }

    function syncPickupHiddenValue() {
        const allCbs = Array.from(document.querySelectorAll('.pickup-point-cb'));
        const checkedVals = allCbs.filter(cb => cb.checked).map(cb => cb.value);
        const selectAllCb = document.getElementById('selectAllPickups');
        const customInput = document.getElementById('tour_pickup_custom');
        const hiddenInput = document.getElementById('tour_pickup_points');
        const modeNote = document.getElementById('pickupModeNote');

        if (selectAllCb && allCbs.length > 0) {
            selectAllCb.checked = (checkedVals.length === allCbs.length);
        }

        const customList = customInput.value
            .split(/[\r\n,;\|]+/)
            .map(s => s.trim())
            .filter(Boolean);

        // Tick tất cả mặc định và không gõ thêm -> để rỗng (NULL) để tự động đồng bộ theo bảng diem_don_mac_dinh
        if (allCbs.length > 0 && checkedVals.length === allCbs.length && customList.length === 0) {
            hiddenInput.value = '';
            modeNote.innerHTML = '<span style="color:#0d9488;font-weight:600;"><i class="fas fa-sync-alt me-1"></i>Đang lấy tất cả (' + allCbs.length + ') điểm đón mặc định từ CSDL.</span>';
            return;
        }

        const merged = Array.from(new Set([...checkedVals, ...customList]));
        hiddenInput.value = merged.join(', ');

        if (merged.length > 0) {
            modeNote.innerHTML = '<span style="color:#0f172a;font-weight:600;">Đã chọn riêng ' + merged.length + ' điểm đón cho tour này.</span>';
        } else {
            modeNote.textContent = 'Chưa chọn điểm nào — sẽ dùng điểm tập trung trung tâm của thành phố.';
        }
    }

    function showStep(step) {
        for (let i = 1; i <= totalSteps; i++) {
            document.getElementById('step-' + i).classList.remove('active');
            document.getElementById('step-node-' + i).classList.remove('active');
        }
        document.getElementById('step-' + step).classList.add('active');
        document.getElementById('step-node-' + step).classList.add('active');

        document.getElementById('btnPrev').style.display = (step === 1) ? 'none' : 'inline-flex';

        if (step === totalSteps) {
            document.getElementById('btnNext').style.display = 'none';
            document.getElementById('btnSubmit').style.display = 'inline-flex';
        } else {
            document.getElementById('btnNext').style.display = 'inline-flex';
            document.getElementById('btnSubmit').style.display = 'none';
        }
    }

    function nextStep(n) {
        if (n === 1) {
            if (currentStep === 1) {
                const title = document.getElementById('tour_title').value.trim();
                const loc = document.getElementById('tour_location').value;
                const depSelect = document.getElementById('tour_departure').value;
                const dep = (depSelect === '__custom__') ?
                    document.getElementById('tour_departure_custom').value.trim() :
                    depSelect;
                const dest = document.getElementById('tour_dest').value.trim();

                let allFilled = true;
                const adultPrices = document.querySelectorAll('.adult-price-input');
                const startDates = document.querySelectorAll('.start-date-input');

                if (startDates.length === 0 || adultPrices.length === 0) {
                    allFilled = false;
                }

                startDates.forEach(input => {
                    if (!input.value) allFilled = false;
                });

                adultPrices.forEach(input => {
                    if (!input.value || parseFloat(input.value) <= 0) allFilled = false;
                });

                if (!title || !loc || !dep || !dest || !allFilled) {
                    alert("Vui lòng điền đầy đủ Tên tour, Địa danh, Điểm khởi hành, Điểm đến và Bảng giá theo đợt!");
                    return;
                }

            } else if (currentStep === 2) {
                if (uploadedFilesList.length === 0) {
                    alert("Vui lòng tải lên ít nhất 1 tấm ảnh cho tour!");
                    return;
                }
                const desc = document.getElementById('tour_desc').value.trim();
                if (!desc) {
                    alert("Vui lòng nhập mô tả / điểm nhấn của tour ở Bước 2!");
                    return;
                }
            }
        }

        currentStep += n;
        showStep(currentStep);
    }

    function goToStep(step) {
        if (step < currentStep) {
            currentStep = step;
            showStep(currentStep);
        }
    }

    let scheduleCount = 1;

    function addScheduleRow() {
        scheduleCount++;
        const container = document.getElementById('scheduleContainer');
        const minDate = "<?= date('Y-m-d', strtotime('+1 day')) ?>";

        const html = `
            <div class="schedule-row p-3 mb-3 rounded-3" id="schedule-row-${scheduleCount}" style="background: #f8fafc; border: 1.5px solid #e2e8f0; position: relative; animation: fadeIn 0.3s ease;">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="badge" style="background: #0d9488; color: white;">Đợt ${scheduleCount}</span>
                    <button type="button" class="btn btn-sm btn-outline-danger py-0 px-2" onclick="removeScheduleRow(${scheduleCount})" title="Xóa đợt này" style="border-radius: 50px; font-size: 11px;">
                        <i class="fas fa-trash me-1"></i> Xóa đợt này
                    </button>
                </div>
                <div class="row g-2">
                    <div class="col-md-3">
                        <label class="form-label small mb-1">Ngày đi *</label>
                        <input type="date" name="start_dates[]" class="form-control start-date-input" min="${minDate}" onchange="syncEndDateMin(this)" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small mb-1">Ngày về *</label>
                        <input type="date" name="end_dates[]" class="form-control end-date-input" min="${minDate}" required>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small mb-1">Số chỗ *</label>
                        <input type="number" name="schedule_seats[]" class="form-control" value="25" min="1" required>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small mb-1">Giá Người lớn *</label>
                        <input type="number" name="schedule_adult_prices[]" class="form-control adult-price-input" placeholder="VD: 3200000" min="1000" required>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small mb-1">Giá Trẻ em *</label>
                        <input type="number" name="schedule_child_prices[]" class="form-control" placeholder="VD: 2100000" min="0" required>
                    </div>
                </div>
            </div>
        `;
        container.insertAdjacentHTML('beforeend', html);
    }

    function removeScheduleRow(id) {
        const row = document.getElementById('schedule-row-' + id);
        if (row) row.remove();
    }

    function syncEndDateMin(startInput) {
        const parentRow = startInput.closest('.schedule-row');
        const endInput = parentRow.querySelector('.end-date-input');
        if (endInput && startInput.value) {
            endInput.min = startInput.value;
            if (endInput.value && endInput.value < startInput.value) {
                endInput.value = startInput.value;
            }
        }
    }

    let uploadedFilesList = [];
    let coverImageIndex = 0;

    function handleFilesSelected(input) {
        if (!input.files || input.files.length === 0) return;
        for (let i = 0; i < input.files.length; i++) {
            uploadedFilesList.push(input.files[i]);
        }
        input.value = "";
        renderGalleryPreview();
    }

    function renderGalleryPreview() {
        const container = document.getElementById('galleryPreviewContainer');
        container.innerHTML = "";
        document.getElementById('totalImgCount').textContent = uploadedFilesList.length;

        if (coverImageIndex >= uploadedFilesList.length) {
            coverImageIndex = 0;
        }

        uploadedFilesList.forEach((file, index) => {
            const isCover = (index === coverImageIndex);
            const objectUrl = URL.createObjectURL(file);

            const itemHtml = `
                <div class="gallery-preview-item ${isCover ? 'is-cover' : ''}" onclick="setAsCover(${index})" title="Bấm để chọn làm ảnh bìa">
                    <img src="${objectUrl}" alt="Preview ${index}">
                    <span class="badge-cover-tag"><i class="fas fa-star me-1"></i> Ảnh Bìa</span>
                    <button type="button" class="btn-delete-img" onclick="removeImageItem(event, ${index})" title="Xóa ảnh này">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            `;
            container.insertAdjacentHTML('beforeend', itemHtml);
        });
    }

    function setAsCover(index) {
        coverImageIndex = index;
        renderGalleryPreview();
    }

    function removeImageItem(event, index) {
        event.stopPropagation();
        uploadedFilesList.splice(index, 1);
        renderGalleryPreview();
    }

    let dayCount = 1;

    function addTimelineDay() {
        dayCount++;
        const container = document.getElementById('timelineContainer');
        const dayHtml = `
            <div class="timeline-day-box" id="day-box-${dayCount}">
                <button type="button" class="btn-remove-day" onclick="removeTimelineDay(${dayCount})"><i class="fas fa-trash me-1"></i> Xóa ngày này</button>
                <span class="badge bg-secondary mb-2">Ngày ${dayCount}</span>
                <div class="mb-2">
                    <label class="form-label">Tiêu đề ngày ${dayCount} *</label>
                    <input type="text" name="timeline_title[]" class="form-control" required placeholder="VD: Lịch trình tham quan ngày ${dayCount}...">
                </div>
                <div>
                    <label class="form-label">Chi tiết hoạt động ngày ${dayCount} *</label>
                    <textarea name="timeline_content[]" rows="3" class="form-control" required placeholder="Nhập các điểm đến, bữa ăn, khách sạn trong ngày ${dayCount}..."></textarea>
                </div>
            </div>
        `;
        container.insertAdjacentHTML('beforeend', dayHtml);
    }

    function removeTimelineDay(id) {
        const box = document.getElementById('day-box-' + id);
        if (box) box.remove();
    }

    document.getElementById('multiStepTourForm').addEventListener('submit', function(e) {
        e.preventDefault();
        syncPickupHiddenValue();

        const form = this;
        const formData = new FormData(form);

        formData.delete('cover_image');
        formData.delete('gallery_images[]');

        if (uploadedFilesList[coverImageIndex]) {
            formData.append('cover_image', uploadedFilesList[coverImageIndex]);
        }

        uploadedFilesList.forEach((file, index) => {
            if (index !== coverImageIndex) {
                formData.append('gallery_images[]', file);
            }
        });

        const btnSubmit = document.getElementById('btnSubmit');
        btnSubmit.disabled = true;
        btnSubmit.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Đang tải lên và lưu tour...';

        fetch(form.action, {
                method: 'POST',
                body: formData
            })
            .then(async response => {
                const contentType = response.headers.get('content-type') || '';
                if (contentType.includes('application/json')) {
                    return response.json();
                }
                if (response.redirected) {
                    return {
                        status: 'success',
                        redirect: response.url
                    };
                }
                throw new Error('Phản hồi từ máy chủ không hợp lệ.');
            })
            .then(data => {
                if (data.status === 'success') {
                    window.location.href = data.redirect || '/admin/tours?success=created';
                } else {
                    alert('Lỗi: ' + (data.message || 'Không thể lưu tour.'));
                    btnSubmit.disabled = false;
                    btnSubmit.innerHTML = '<i class="fas fa-check"></i> Hoàn Thành & Mở Bán Tour';
                }
            })
            .catch(err => {
                console.error(err);
                alert("Lỗi khi lưu tour, vui lòng thử lại!");
                btnSubmit.disabled = false;
                btnSubmit.innerHTML = '<i class="fas fa-check"></i> Hoàn Thành & Mở Bán Tour';
            });
    });
</script>