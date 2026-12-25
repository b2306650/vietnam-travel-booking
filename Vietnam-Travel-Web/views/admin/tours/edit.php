<?php
$tourId           = $tour['MaTour'] ?? $tour['matour'] ?? '';
$selectedLocation = $tour['MaDiaDiem'] ?? $tour['madiadiem'] ?? '';
$departurePoint   = trim((string)($tour['diem_khoi_hanh'] ?? $tour['DiemKhoiHanh'] ?? $tour['diemkhoihanh'] ?? ''));
$pickupRaw        = trim((string)($tour['diem_don_chi_tiet'] ?? $tour['diemdonchitiet'] ?? ''));
$title            = $tour['TenTour'] ?? $tour['tentour'] ?? '';
$destination      = $tour['DiemDen'] ?? $tour['diemden'] ?? '';
$theme            = $tour['ChuDe'] ?? $tour['chude'] ?? '';
$duration         = (int)($tour['SoNgay'] ?? $tour['songay'] ?? 1);
$coverImage       = $tour['Anhbia'] ?? $tour['anhbia'] ?? '';
$description      = $tour['MoTa'] ?? $tour['mota'] ?? '';
$departureMap     = $departureMap ?? [];
$departureCities  = array_keys($departureMap);
$isCustomDep      = ($departurePoint !== '' && !in_array($departurePoint, $departureCities, true));

$itinerary = json_decode($tour['LichTrinh'] ?? $tour['lichtrinh'] ?? '[]', true);
if (!is_array($itinerary)) {
    $itinerary = [];
}

$themes = [
    'Nghỉ dưỡng & Biển đảo',
    'Khám phá & Trải nghiệm',
    'Văn hóa & Lịch sử',
    'Sinh thái & Thiên nhiên'
];
if ($theme !== '' && !in_array($theme, $themes, true)) {
    $themes[] = $theme;
}

$db = Database::getInstance()->getConnection();
$stmtAlbum = $db->prepare("SELECT * FROM HINH_ANH_TOUR WHERE MaTour = ? ORDER BY MaHinhAnh ASC");
$stmtAlbum->execute([$tourId]);
$albumImages = $stmtAlbum->fetchAll(PDO::FETCH_ASSOC);

$initialPhotos = [];
if (!empty($coverImage)) {
    $initialPhotos[] = ['url' => $coverImage, 'isCover' => true];
}
foreach ($albumImages as $img) {
    $imgUrl = $img['duongdananh'] ?? $img['DuongDanAnh'] ?? '';
    if (!empty($imgUrl) && $imgUrl !== $coverImage) {
        $initialPhotos[] = ['url' => $imgUrl, 'isCover' => false];
    }
}
?>

<style>
    .tour-edit-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 24px;
        box-shadow: 0 10px 35px rgba(15, 23, 42, .04);
        overflow: hidden;
    }

    .tour-edit-header,
    .tour-edit-footer {
        padding: 24px 35px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
    }

    .tour-edit-header {
        border-bottom: 1px solid #f1f5f9;
        background: #fff;
    }

    .tour-edit-footer {
        background: #1e293b;
    }

    .tour-edit-body {
        padding: 30px 35px;
    }

    .tour-edit-body .form-label {
        font-size: 13.5px;
        font-weight: 700;
        color: #475569;
        margin-bottom: 6px;
    }

    .tour-edit-body .form-control,
    .tour-edit-body .form-select {
        border-radius: 12px;
        padding: 12px 16px;
        border: 1px solid #e2e8f0;
        background: #f8fafc;
        font-size: 14px;
    }

    .tour-edit-body .form-control:focus,
    .tour-edit-body .form-select:focus {
        border-color: #0d9488;
        box-shadow: 0 0 0 4px rgba(13, 148, 136, 0.1);
        background: #fff;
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

    .itinerary-item {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 16px;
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

    @media (max-width: 700px) {

        .tour-edit-header,
        .tour-edit-footer {
            align-items: stretch;
            flex-direction: column;
        }
    }
</style>

<div class="tour-edit-card">
    <header class="tour-edit-header">
        <div>
            <span class="badge rounded-pill text-bg-success mb-2" style="background:#0d9488 !important; font-size:12px; padding: 6px 14px;">Mã tour #<?= htmlspecialchars($tourId, ENT_QUOTES, 'UTF-8') ?></span>
            <h3 class="h4 fw-bold mb-0 text-dark">Chỉnh sửa thông tin gói Tour</h3>
        </div>
        <a href="/admin/tours" class="btn btn-outline-secondary rounded-pill px-4 fw-bold" style="font-size: 13px;">
            ← Quay lại danh sách
        </a>
    </header>

    <?php if (($_GET['error'] ?? '') === 'invalid'): ?>
        <div class="alert alert-danger m-4 mb-0 rounded-3">Thông tin chưa hợp lệ. Vui lòng kiểm tra các trường bắt buộc.</div>
    <?php elseif (($_GET['error'] ?? '') === 'image'): ?>
        <div class="alert alert-danger m-4 mb-0 rounded-3">Ảnh tải lên không hợp lệ hoặc không thể lưu.</div>
    <?php endif; ?>

    <form id="tourEditForm" action="/admin/tours/update/<?= rawurlencode($tourId) ?>" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token ?? '', ENT_QUOTES, 'UTF-8') ?>">
        <input type="hidden" id="selectedCoverUrlInput" name="cover_image_url" value="<?= htmlspecialchars($coverImage, ENT_QUOTES, 'UTF-8') ?>">
        <input type="file" id="actualCoverFileInput" name="cover_image" class="d-none">
        <input type="file" id="actualGalleryFileInput" name="gallery_images[]" multiple class="d-none">
        <input type="hidden" id="galleryExistingUrlsInput" name="gallery_existing_urls" value="">

        <div class="tour-edit-body">
            <div class="row g-4">
                <div class="col-12">
                    <label class="form-label" for="tour-title">Tên chuyến Tour *</label>
                    <input id="tour-title" type="text" name="title" class="form-control" maxlength="255" required value="<?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?>">
                </div>

                <div class="col-md-6">
                    <label class="form-label" for="tour-location">Tỉnh / Thành phố du lịch (Địa danh) *</label>
                    <select id="tour-location" name="ma_dia_diem" class="form-select" required>
                        <option value="">-- Chọn địa danh --</option>
                        <?php foreach ($locations as $location):
                            $locationId = $location['MaDiaDiem'] ?? $location['madiadiem'] ?? '';
                            $locationName = $location['TenDiaDiem'] ?? $location['tendiadiem'] ?? '';
                            $locationRegion = $location['VungMien'] ?? $location['vungmien'] ?? '';
                        ?>
                            <option value="<?= htmlspecialchars($locationId, ENT_QUOTES, 'UTF-8') ?>" <?= (string)$selectedLocation === (string)$locationId ? 'selected' : '' ?>>
                                <?= htmlspecialchars($locationName . ' (' . $locationRegion . ')', ENT_QUOTES, 'UTF-8') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label" for="tour-departure-point">Điểm khởi hành *</label>
                    <select id="tour-departure-point" name="diem_khoi_hanh" class="form-select" required onchange="onEditDepartureChange(this.value)">
                        <option value="">-- Chọn thành phố khởi hành --</option>
                        <?php foreach ($departureCities as $cityName): ?>
                            <option value="<?= htmlspecialchars($cityName, ENT_QUOTES, 'UTF-8') ?>" <?= $departurePoint === $cityName ? 'selected' : '' ?>>
                                <?= htmlspecialchars($cityName, ENT_QUOTES, 'UTF-8') ?>
                            </option>
                        <?php endforeach; ?>
                        <option value="__custom__" <?= $isCustomDep ? 'selected' : '' ?>>+ Nhập tỉnh/thành phố khác...</option>
                    </select>
                    <input type="text" id="tour-departure-custom" name="diem_khoi_hanh_custom" class="form-control mt-2"
                        style="display: <?= $isCustomDep ? 'block' : 'none' ?>;"
                        <?= $isCustomDep ? 'required' : '' ?>
                        value="<?= $isCustomDep ? htmlspecialchars($departurePoint, ENT_QUOTES, 'UTF-8') : '' ?>"
                        placeholder="Nhập tên tỉnh/thành phố khởi hành...">
                </div>

                <div class="col-md-6">
                    <label class="form-label" for="tour-destination">Điểm đến cụ thể *</label>
                    <input id="tour-destination" type="text" name="destination" class="form-control" required value="<?= htmlspecialchars($destination, ENT_QUOTES, 'UTF-8') ?>">
                </div>

                <div class="col-md-6">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <label class="form-label mb-0" for="tour-pickup-points">Điểm đón riêng cho tour (tùy chọn)</label>
                        <span class="badge bg-light text-teal" style="font-size: 10px; color: #0d9488;">Cách nhau dấu phẩy (,)</span>
                    </div>
                    <input id="tour-pickup-points" type="text" name="diem_don_chi_tiet" class="form-control"
                        value="<?= htmlspecialchars($pickupRaw, ENT_QUOTES, 'UTF-8') ?>"
                        placeholder="Để trống để tự động dùng điểm đón mặc định từ CSDL...">
                    <div id="editPickupDbPreview" class="pickup-db-preview" style="display:none;"></div>
                </div>

                <div class="col-md-6">
                    <label class="form-label" for="tour-theme">Chủ đề Tour *</label>
                    <select id="tour-theme" name="theme" class="form-select" required>
                        <?php foreach ($themes as $option): ?>
                            <option value="<?= htmlspecialchars($option, ENT_QUOTES, 'UTF-8') ?>" <?= $theme === $option ? 'selected' : '' ?>>
                                <?= htmlspecialchars($option, ENT_QUOTES, 'UTF-8') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label" for="tour-duration">Số ngày hành trình *</label>
                    <input id="tour-duration" type="number" name="duration_days" class="form-control" min="1" required value="<?= $duration ?>">
                </div>

                <div class="col-12">
                    <label class="form-label fw-bold text-dark">
                        <i class="fas fa-images text-teal me-1" style="color: #0d9488;"></i> Quản lý Album ảnh &amp; Chọn ảnh bìa
                    </label>

                    <div class="image-dropzone-box" onclick="document.getElementById('editImagePicker').click()">
                        <i class="fas fa-cloud-upload-alt fa-3x mb-2" style="color: #0d9488;"></i>
                        <h6 class="fw-bold text-dark mb-1">Bấm vào đây để tải thêm ảnh lên</h6>
                        <p class="text-muted small mb-0">Hỗ trợ chọn nhiều ảnh cùng lúc. Nhấp vào ảnh bất kỳ để đặt làm <b>Ảnh Bìa</b>.</p>
                    </div>
                    <input type="file" id="editImagePicker" accept="image/*" multiple class="d-none" onchange="handleNewImagesSelected(this)">

                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="small fw-bold text-dark">
                            Danh sách ảnh (<span id="totalImgCount">0</span> ảnh) - <span style="color: #0d9488;">Nhấp vào ảnh để chọn làm Ảnh Bìa</span>
                        </span>

                        <button type="button" id="btnResetPhotos" class="btn btn-sm btn-light text-danger fw-bold" onclick="resetToOriginalPhotos()" style="display: none; border-radius: 50px; border: 1.5px solid #fecaca; font-size: 11.5px;">
                            <i class="fas fa-undo me-1"></i> Hủy thay đổi ảnh
                        </button>
                    </div>

                    <div class="gallery-preview-grid" id="galleryPreviewContainer"></div>
                </div>

                <div class="col-12">
                    <label class="form-label" for="tour-description">Mô tả tổng quan / Điểm nhấn hành trình *</label>
                    <textarea id="tour-description" name="description" rows="5" class="form-control" required><?= htmlspecialchars($description, ENT_QUOTES, 'UTF-8') ?></textarea>
                </div>

                <div class="col-12">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <label class="form-label mb-0 fw-bold text-dark">
                            <i class="fas fa-route text-teal me-1" style="color: #0d9488;"></i> Lộ trình chi tiết từng ngày
                        </label>
                        <button class="btn btn-sm btn-outline-success rounded-pill px-3 fw-bold" type="button" id="add-itinerary-day" style="border: 1.5px solid #0d9488; color: #0d9488;">
                            <i class="fas fa-plus me-1"></i> Thêm ngày
                        </button>
                    </div>
                    <div id="itinerary-days">
                        <?php foreach ($itinerary as $index => $day): ?>
                            <div class="itinerary-item">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <strong class="itinerary-day-label badge bg-secondary">Ngày <?= $index + 1 ?></strong>
                                    <button class="btn btn-sm btn-outline-danger remove-itinerary-day rounded-pill py-0 px-2" type="button" style="font-size: 11px;">
                                        <i class="fas fa-trash me-1"></i> Xóa ngày
                                    </button>
                                </div>
                                <label class="form-label">Tiêu đề ngày</label>
                                <input type="text" name="timeline_title[]" class="form-control mb-2" value="<?= htmlspecialchars((string)($day['title'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" required>
                                <label class="form-label">Chi tiết hoạt động trong ngày</label>
                                <textarea name="timeline_content[]" rows="3" class="form-control" required><?= htmlspecialchars((string)($day['content'] ?? ''), ENT_QUOTES, 'UTF-8') ?></textarea>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <div id="empty-itinerary-note" class="text-muted small" <?= empty($itinerary) ? '' : 'hidden' ?>>Chưa có lịch trình. Nhấn “Thêm ngày” để tạo.</div>
                </div>

                <div class="col-12">
                    <div class="border rounded-4 p-3 bg-light">
                        <h5 class="h6 fw-bold text-dark mb-1">Bảng giá vé đợt khởi hành</h5>
                        <?php if ($editableSchedule): ?>
                            <?php $editableScheduleId = $editableSchedule['MaLichTrinh'] ?? $editableSchedule['malichtrinh'] ?? ''; ?>
                            <input type="hidden" name="price_schedule_id" value="<?= htmlspecialchars($editableScheduleId, ENT_QUOTES, 'UTF-8') ?>">
                            <p class="small text-muted mb-3">Đang cập nhật giá cho đợt #<?= htmlspecialchars($editableScheduleId, ENT_QUOTES, 'UTF-8') ?> (chưa có đơn đặt).</p>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label" for="adult-price">Giá Người lớn (VND) *</label>
                                    <input id="adult-price" type="number" name="base_price" min="0" step="1" class="form-control" required value="<?= (float)($editableSchedule['GiaNguoiLon'] ?? $editableSchedule['gianguoilon'] ?? 0) ?>">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="child-price">Giá Trẻ em (VND) *</label>
                                    <input id="child-price" type="number" name="child_price" min="0" step="1" class="form-control" required value="<?= (float)($editableSchedule['GiaTreEm'] ?? $editableSchedule['giatreem'] ?? 0) ?>">
                                </div>
                            </div>
                        <?php else: ?>
                            <p class="small text-muted mb-0">Không có đợt khởi hành tương lai nào còn mở và chưa có đơn đặt. Hãy quản lý hoặc tạo đợt mới trong <a href="/admin/tours/schedules/<?= rawurlencode($tourId) ?>" class="fw-bold text-teal" style="color: #0d9488;">Lịch khởi hành</a> để chỉnh giá.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <footer class="tour-edit-footer">
            <a href="/admin/tours/detail/<?= rawurlencode($tourId) ?>" class="btn btn-outline-light rounded-pill px-4 fw-bold">Xem chi tiết tour</a>
            <button type="submit" class="btn btn-success rounded-pill px-4 fw-bold" style="background: #10b981; border: none;">
                <i class="fas fa-save me-2"></i> Lưu thay đổi
            </button>
        </footer>
    </form>
</div>

<script>
    const editPickupTemplates = <?= json_encode($departureMap, JSON_UNESCAPED_UNICODE) ?>;

    function onEditDepartureChange(depVal) {
        const customInput = document.getElementById('tour-departure-custom');
        const previewBox = document.getElementById('editPickupDbPreview');

        if (depVal === '__custom__') {
            customInput.style.display = 'block';
            customInput.required = true;
            previewBox.style.display = 'block';
            previewBox.innerHTML = '<i class="fas fa-info-circle me-1"></i> Tỉnh này chưa có trong bảng Điểm đón mặc định. Nếu để trống ô trên, hệ thống sẽ tự hiển thị điểm tập trung trung tâm.';
            return;
        }

        customInput.style.display = 'none';
        customInput.required = false;

        if (depVal && Array.isArray(editPickupTemplates[depVal]) && editPickupTemplates[depVal].length > 0) {
            previewBox.style.display = 'block';
            previewBox.innerHTML = '<i class="fas fa-database me-1"></i> <b>Mặc định từ CSDL (' + depVal + '):</b> ' + editPickupTemplates[depVal].join(' • ');
        } else {
            previewBox.style.display = 'none';
            previewBox.innerHTML = '';
        }
    }

    const rawOriginalPhotos = <?= json_encode($initialPhotos, JSON_UNESCAPED_UNICODE) ?>;
    let photosList = [];
    let coverIndex = 0;
    let isChanged = false;

    function initPhotos() {
        photosList = rawOriginalPhotos.map(item => ({
            url: item.url,
            file: null,
            isExisting: true
        }));
        coverIndex = 0;
        isChanged = false;
        checkChangedState();
        renderGalleryPreview();
    }

    function handleNewImagesSelected(input) {
        if (!input.files || input.files.length === 0) return;

        for (let i = 0; i < input.files.length; i++) {
            const file = input.files[i];
            const objectUrl = URL.createObjectURL(file);
            photosList.push({
                url: objectUrl,
                file: file,
                isExisting: false
            });
        }

        input.value = "";
        isChanged = true;
        checkChangedState();
        renderGalleryPreview();
    }

    function renderGalleryPreview() {
        const container = document.getElementById('galleryPreviewContainer');
        container.innerHTML = "";
        document.getElementById('totalImgCount').textContent = photosList.length;

        if (coverIndex >= photosList.length) {
            coverIndex = 0;
        }

        photosList.forEach((photo, index) => {
            const isCover = (index === coverIndex);

            const itemHtml = `
                <div class="gallery-preview-item ${isCover ? 'is-cover' : ''}" onclick="setCoverImage(${index})" title="Nhấp để đặt làm Ảnh Bìa">
                    <img src="${photo.url}" alt="Preview ${index}">
                    <span class="badge-cover-tag"><i class="fas fa-star me-1"></i> Ảnh Bìa</span>
                    <button type="button" class="btn-delete-img" onclick="removePhotoItem(event, ${index})" title="Xóa ảnh này">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            `;
            container.insertAdjacentHTML('beforeend', itemHtml);
        });
    }

    function setCoverImage(index) {
        if (coverIndex !== index) {
            coverIndex = index;
            isChanged = true;
            checkChangedState();
            renderGalleryPreview();
        }
    }

    function removePhotoItem(event, index) {
        event.stopPropagation();
        photosList.splice(index, 1);
        if (coverIndex >= photosList.length) {
            coverIndex = Math.max(0, photosList.length - 1);
        }
        isChanged = true;
        checkChangedState();
        renderGalleryPreview();
    }

    function checkChangedState() {
        const btnReset = document.getElementById('btnResetPhotos');
        btnReset.style.display = isChanged ? 'inline-flex' : 'none';
    }

    function resetToOriginalPhotos() {
        initPhotos();
    }

    document.getElementById('tourEditForm').addEventListener('submit', function(e) {
        e.preventDefault();

        const form = this;
        const formData = new FormData(form);
        const selectedCover = photosList[coverIndex];
        const existingGalleryUrls = [];
        const newGalleryFiles = [];

        if (selectedCover) {
            formData.set('cover_image_url', selectedCover.url);
            if (selectedCover.file) {
                formData.set('cover_image', selectedCover.file);
            }
        }

        photosList.forEach(function(photo, index) {
            if (index === coverIndex) return;
            if (photo.isExisting) {
                existingGalleryUrls.push(photo.url);
            } else if (photo.file) {
                newGalleryFiles.push(photo.file);
            }
        });

        formData.set('gallery_existing_urls', JSON.stringify(existingGalleryUrls));
        formData.delete('gallery_images[]');
        newGalleryFiles.forEach(function(file) {
            formData.append('gallery_images[]', file);
        });

        const submitBtn = form.querySelector('button[type="submit"]');
        const originalText = submitBtn.innerHTML;
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Đang lưu...';

        fetch(form.action, {
                method: 'POST',
                body: formData
            })
            .then(response => {
                const contentType = response.headers.get("content-type");
                if (contentType && contentType.indexOf("application/json") !== -1) {
                    return response.json();
                } else {
                    throw new Error("Phản hồi từ máy chủ không hợp lệ (Không phải JSON).");
                }
            })
            .then(data => {
                if (data.status === 'success') {
                    window.location.href = data.redirect || '/admin/tours';
                } else {
                    alert('Lỗi: ' + (data.message || 'Không thể cập nhật tour.'));
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalText;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Đã xảy ra lỗi kết nối với máy chủ.');
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalText;
            });
    });

    const onEditReady = () => {
        initPhotos();
        const depSelect = document.getElementById('tour-departure-point');
        if (depSelect) onEditDepartureChange(depSelect.value);
    };

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', onEditReady, {
            once: true
        });
    } else {
        onEditReady();
    }

    (function() {
        const container = document.getElementById('itinerary-days');
        const emptyNote = document.getElementById('empty-itinerary-note');

        function refreshDays() {
            const days = container.querySelectorAll('.itinerary-item');
            days.forEach((day, index) => {
                day.querySelector('.itinerary-day-label').textContent = `Ngày ${index + 1}`;
            });
            emptyNote.hidden = days.length !== 0;
        }

        document.getElementById('add-itinerary-day').addEventListener('click', () => {
            const dayNumber = container.querySelectorAll('.itinerary-item').length + 1;
            const item = document.createElement('div');
            item.className = 'itinerary-item';
            item.innerHTML = `
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <strong class="itinerary-day-label badge bg-secondary">Ngày ${dayNumber}</strong>
                    <button class="btn btn-sm btn-outline-danger remove-itinerary-day rounded-pill py-0 px-2" type="button" style="font-size: 11px;">
                        <i class="fas fa-trash me-1"></i> Xóa ngày
                    </button>
                </div>
                <label class="form-label">Tiêu đề ngày</label>
                <input type="text" name="timeline_title[]" class="form-control mb-2" required placeholder="VD: Lịch trình ngày ${dayNumber}...">
                <label class="form-label">Chi tiết hoạt động trong ngày</label>
                <textarea name="timeline_content[]" rows="3" class="form-control" required placeholder="Nhập các hoạt động, bữa ăn trong ngày ${dayNumber}..."></textarea>`;
            container.appendChild(item);
            refreshDays();
        });

        container.addEventListener('click', (event) => {
            if (event.target.closest('.remove-itinerary-day')) {
                event.target.closest('.itinerary-item').remove();
                refreshDays();
            }
        });

        refreshDays();
    })();
</script>