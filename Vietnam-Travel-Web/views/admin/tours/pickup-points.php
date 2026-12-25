<?php
$groupedPickups = $groupedPickups ?? [];
$cities         = $cities ?? [];
$csrfToken      = $csrf_token ?? '';
$success        = $_GET['success'] ?? '';
$error          = $_GET['error'] ?? '';

$isPgTrue = static function ($val): bool {
    return ($val === true || $val === 1 || $val === '1' || $val === 't' || $val === 'true');
};

$allPickups  = [];
$activeCount = 0;
$pausedCount = 0;

foreach ($groupedPickups as $cityName => $items) {
    foreach ($items as $item) {
        $active = $isPgTrue($item['dang_hoat_dong'] ?? true);
        $item['_is_active'] = $active;
        if ($active) {
            $activeCount++;
        } else {
            $pausedCount++;
        }
        $allPickups[] = $item;
    }
}
$totalCount = count($allPickups);
$cityCount  = count($cities);
?>

<style>
    .pickup-page-wrap {
        font-family: 'Be Vietnam Pro', sans-serif;
        color: #0f172a;
    }

    .pickup-top-bar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 18px;
    }

    .pickup-top-sub {
        color: #64748b;
        font-size: 13.5px;
        margin: 0;
    }

    .btn-pickup-primary {
        background: #0d9488;
        color: #ffffff;
        border: none;
        border-radius: 12px;
        padding: 10px 18px;
        font-size: 13.5px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 7px;
        cursor: pointer;
        transition: 0.2s;
        box-shadow: 0 4px 12px rgba(13, 148, 136, 0.22);
    }

    .btn-pickup-primary:hover {
        background: #0f766e;
        transform: translateY(-1px);
    }

    /* 3 THẺ KPI */
    .pickup-kpi-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
        margin-bottom: 20px;
    }

    .pickup-kpi-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 18px 22px;
        box-shadow: 0 2px 10px rgba(15, 23, 42, 0.025);
    }

    .pickup-kpi-head {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 12.5px;
        font-weight: 600;
        color: #64748b;
    }

    .pickup-kpi-head i {
        font-size: 15px;
        color: #0d9488;
    }

    .pickup-kpi-num {
        font-size: 24px;
        font-weight: 800;
        color: #0f172a;
        margin: 6px 0 3px;
        letter-spacing: -0.4px;
    }

    .pickup-kpi-num.teal {
        color: #0d9488;
    }

    .pickup-kpi-note {
        font-size: 12px;
        color: #64748b;
    }

    /* BỐ CỤC 2 CỘT CHÍNH: SIDEBAR THÀNH PHỐ + BẢNG PHẢI */
    .pickup-main-grid {
        display: grid;
        grid-template-columns: 245px minmax(0, 1fr);
        gap: 18px;
        align-items: start;
    }

    .pickup-city-panel {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 16px;
        box-shadow: 0 2px 10px rgba(15, 23, 42, 0.025);
    }

    .pickup-city-panel-head {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 13px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 12px;
        padding: 0 4px;
    }

    .pickup-city-panel-head span {
        color: #64748b;
        font-size: 12px;
        font-weight: 700;
    }

    .city-nav-item {
        width: 100%;
        border: 1px solid transparent;
        background: transparent;
        border-radius: 11px;
        padding: 9px 12px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 13px;
        font-weight: 600;
        color: #475569;
        cursor: pointer;
        transition: 0.18s;
        margin-bottom: 4px;
        text-align: left;
    }

    .city-nav-item:hover {
        background: #f8fafc;
        color: #0f172a;
    }

    .city-nav-item.active {
        background: #f0fdfa;
        color: #0d9488;
        border-color: #99f6e4;
        font-weight: 700;
    }

    .city-nav-left {
        display: flex;
        align-items: center;
        gap: 9px;
        min-width: 0;
    }

    .city-nav-left span {
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .city-nav-count {
        font-size: 11.5px;
        font-weight: 700;
        color: #64748b;
        background: #f1f5f9;
        padding: 2px 8px;
        border-radius: 50px;
    }

    .city-nav-item.active .city-nav-count {
        background: #ccfbf1;
        color: #0f766e;
    }

    /* BẢNG BÊN PHẢI */
    .pickup-table-panel {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        box-shadow: 0 2px 12px rgba(15, 23, 42, 0.025);
        overflow: hidden;
    }

    .pickup-table-toolbar {
        padding: 16px 20px;
        border-bottom: 1px solid #f1f5f9;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
    }

    .pickup-search-box {
        position: relative;
        flex: 1;
        min-width: 230px;
        max-width: 420px;
    }

    .pickup-search-box i {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
        font-size: 13px;
    }

    .pickup-search-box input {
        width: 100%;
        border: 1px solid #e2e8f0;
        background: #f8fafc;
        border-radius: 10px;
        padding: 8px 14px 8px 36px;
        font-size: 13px;
        color: #0f172a;
        outline: none;
        transition: 0.2s;
    }

    .pickup-search-box input:focus {
        background: #ffffff;
        border-color: #0d9488;
        box-shadow: 0 0 0 3px rgba(13, 148, 136, 0.1);
    }

    .status-filter-pills {
        display: flex;
        gap: 6px;
        flex-wrap: wrap;
    }

    .status-filter-pill {
        border: 1px solid #e2e8f0;
        background: #ffffff;
        color: #475569;
        border-radius: 50px;
        padding: 6px 14px;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        transition: 0.18s;
    }

    .status-filter-pill:hover {
        background: #f8fafc;
    }

    .status-filter-pill.active {
        background: #0d9488;
        color: #ffffff;
        border-color: #0d9488;
    }

    .pickup-saas-table {
        width: 100%;
        border-collapse: collapse;
        margin: 0;
    }

    .pickup-saas-table thead th {
        background: #f8fafc;
        color: #64748b;
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 12px 18px;
        border-bottom: 1px solid #e2e8f0;
        white-space: nowrap;
    }

    .pickup-saas-table tbody tr {
        border-bottom: 1px solid #f1f5f9;
        transition: background 0.15s ease;
    }

    .pickup-saas-table tbody tr:last-child {
        border-bottom: none;
    }

    .pickup-saas-table tbody tr:hover {
        background: #f8fafc;
    }

    .pickup-saas-table tbody td {
        padding: 14px 18px;
        vertical-align: middle;
        font-size: 13.5px;
    }

    .pickup-code-text {
        font-weight: 800;
        color: #0d9488;
        font-size: 13px;
    }

    .pickup-city-badge {
        display: inline-block;
        background: #f1f5f9;
        color: #334155;
        border: 1px solid #e2e8f0;
        border-radius: 50px;
        padding: 3px 11px;
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
    }

    .pickup-point-text {
        color: #1e293b;
        font-weight: 600;
        line-height: 1.45;
    }

    .pickup-status-btn {
        border-radius: 50px;
        padding: 4px 11px;
        font-size: 11.5px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        cursor: pointer;
        transition: 0.2s;
        white-space: nowrap;
    }

    .pickup-status-btn.active {
        background: #ecfdf5;
        color: #059669;
        border: 1px solid #a7f3d0;
    }

    .pickup-status-btn.active:hover {
        background: #d1fae5;
    }

    .pickup-status-btn.paused {
        background: #fff7ed;
        color: #c2410c;
        border: 1px solid #fed7aa;
    }

    .pickup-status-btn.paused:hover {
        background: #ffedd5;
    }

    .icon-action-btn {
        width: 32px;
        height: 32px;
        border-radius: 9px;
        border: 1px solid #e2e8f0;
        background: #ffffff;
        color: #475569;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 12.5px;
        cursor: pointer;
        transition: 0.18s;
    }

    .icon-action-btn.edit:hover {
        background: #f0fdfa;
        border-color: #99f6e4;
        color: #0d9488;
    }

    .icon-action-btn.del {
        color: #e11d48;
    }

    .icon-action-btn.del:hover {
        background: #fff1f2;
        border-color: #fecdd3;
    }

    /* FOOTER PHÂN TRANG */
    .pickup-table-footer {
        padding: 13px 20px;
        border-top: 1px solid #f1f5f9;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        font-size: 12.5px;
        color: #64748b;
    }

    .pickup-pagination {
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .pg-btn {
        min-width: 32px;
        height: 32px;
        border-radius: 50%;
        border: 1px solid #e2e8f0;
        background: #ffffff;
        color: #475569;
        font-size: 12.5px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: 0.18s;
    }

    .pg-btn:hover:not(:disabled) {
        background: #f8fafc;
        border-color: #cbd5e1;
    }

    .pg-btn.active {
        background: #0d9488;
        border-color: #0d9488;
        color: #ffffff;
    }

    .pg-btn:disabled {
        opacity: 0.4;
        cursor: not-allowed;
    }

    @media (max-width: 991px) {
        .pickup-kpi-grid {
            grid-template-columns: 1fr;
        }

        .pickup-main-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="pickup-page-wrap">
    <?php if ($success): ?>
        <div class="alert alert-success rounded-4 border-0 shadow-sm mb-3 d-flex align-items-center gap-2">
            <i class="fas fa-check-circle"></i>
            <span><?= match ($success) {
                        'created' => 'Đã thêm điểm đón mới vào hệ thống.',
                        'updated' => 'Đã cập nhật thông tin điểm đón.',
                        'deleted' => 'Đã xóa điểm đón khỏi hệ thống.',
                        'toggled' => 'Đã chuyển trạng thái áp dụng của điểm đón.',
                        default   => 'Thao tác thành công.'
                    } ?></span>
        </div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert alert-danger rounded-4 border-0 shadow-sm mb-3 d-flex align-items-center gap-2">
            <i class="fas fa-exclamation-triangle"></i>
            <span>Vui lòng nhập đầy đủ Thành phố khởi hành và Tên điểm đón!</span>
        </div>
    <?php endif; ?>

    <!-- HÀNG TRÊN: MÔ TẢ + NÚT THÊM ĐIỂM ĐÓN -->
    <div class="pickup-top-bar">
        <p class="pickup-top-sub">Thiết lập điểm tập trung mặc định theo từng thành phố khởi hành để gắn nhanh vào các tuyến tour.</p>
        <button type="button" class="btn-pickup-primary" data-bs-toggle="modal" data-bs-target="#addPickupModal">
            <i class="fas fa-plus-circle"></i> Thêm điểm đón
        </button>
    </div>

    <!-- 3 THẺ KPI -->
    <div class="pickup-kpi-grid">
        <div class="pickup-kpi-card">
            <div class="pickup-kpi-head">
                <span>Tổng điểm đón</span>
                <i class="fas fa-map-marker-alt"></i>
            </div>
            <div class="pickup-kpi-num teal"><?= $totalCount ?> điểm</div>
            <div class="pickup-kpi-note">Phân bổ tại <?= $cityCount ?> thành phố khởi hành</div>
        </div>

        <div class="pickup-kpi-card">
            <div class="pickup-kpi-head">
                <span>Đang áp dụng</span>
                <i class="far fa-check-circle"></i>
            </div>
            <div class="pickup-kpi-num"><?= $activeCount ?> điểm</div>
            <div class="pickup-kpi-note">Hiển thị cho khách khi đặt tour</div>
        </div>

        <div class="pickup-kpi-card">
            <div class="pickup-kpi-head">
                <span>Tạm ngưng</span>
                <i class="far fa-pause-circle"></i>
            </div>
            <div class="pickup-kpi-num"><?= $pausedCount ?> điểm</div>
            <div class="pickup-kpi-note">Đang điều chỉnh vị trí tập trung</div>
        </div>
    </div>

    <!-- BỐ CỤC 2 CỘT: SIDEBAR THÀNH PHỐ + BẢNG -->
    <div class="pickup-main-grid">
        <!-- CỘT TRÁI: THÀNH PHỐ KHỞI HÀNH -->
        <aside class="pickup-city-panel">
            <div class="pickup-city-panel-head">
                <strong>Thành phố khởi hành</strong>
                <span><?= $cityCount ?></span>
            </div>

            <button type="button" class="city-nav-item active" onclick="selectCityFilter('all', this)">
                <span class="city-nav-left">
                    <i class="fas fa-globe"></i>
                    <span>Tất cả thành phố</span>
                </span>
                <span class="city-nav-count"><?= $totalCount ?></span>
            </button>

            <?php foreach ($cities as $c):
                $cLower = mb_strtolower($c, 'UTF-8');
                $cCnt   = count($groupedPickups[$c] ?? []);
            ?>
                <button type="button" class="city-nav-item"
                    onclick="selectCityFilter(<?= htmlspecialchars(json_encode($cLower), ENT_QUOTES, 'UTF-8') ?>, this)">
                    <span class="city-nav-left">
                        <i class="far fa-building"></i>
                        <span><?= htmlspecialchars($c, ENT_QUOTES, 'UTF-8') ?></span>
                    </span>
                    <span class="city-nav-count"><?= $cCnt ?></span>
                </button>
            <?php endforeach; ?>
        </aside>

        <!-- CỘT PHẢI: BẢNG ĐIỂM ĐÓN -->
        <section class="pickup-table-panel">
            <div class="pickup-table-toolbar">
                <div class="pickup-search-box">
                    <i class="fas fa-search"></i>
                    <input type="text" id="pickupSearchInput"
                        placeholder="Tìm theo mã (#DD01), thành phố hoặc tên điểm đón..."
                        oninput="onSearchChange()">
                </div>

                <div class="status-filter-pills">
                    <button type="button" class="status-filter-pill active" onclick="selectStatusFilter('all', this)">Tất cả</button>
                    <button type="button" class="status-filter-pill" onclick="selectStatusFilter('active', this)">Đang áp dụng</button>
                    <button type="button" class="status-filter-pill" onclick="selectStatusFilter('paused', this)">Tạm ngưng</button>
                </div>
            </div>

            <div class="table-responsive">
                <table class="pickup-saas-table">
                    <thead>
                        <tr>
                            <th>Mã</th>
                            <th>Thành phố</th>
                            <th>Điểm đón chi tiết</th>
                            <th>Trạng thái</th>
                            <th class="text-end">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody id="pickupTableBody">
                        <?php foreach ($allPickups as $pt):
                            $ptId      = (int)$pt['id'];
                            $ptCode    = '#DD' . str_pad((string)$ptId, 2, '0', STR_PAD_LEFT);
                            $ptCity    = (string)$pt['thanh_pho'];
                            $ptName    = (string)$pt['ten_diem_don'];
                            $isActive  = (bool)$pt['_is_active'];
                            $statusKey = $isActive ? 'active' : 'paused';
                            $searchKey = mb_strtolower($ptCode . ' ' . $ptCity . ' ' . $ptName, 'UTF-8');
                        ?>
                            <tr class="pickup-row"
                                data-city="<?= htmlspecialchars(mb_strtolower($ptCity, 'UTF-8'), ENT_QUOTES, 'UTF-8') ?>"
                                data-status="<?= $statusKey ?>"
                                data-search="<?= htmlspecialchars($searchKey, ENT_QUOTES, 'UTF-8') ?>">
                                <td>
                                    <span class="pickup-code-text"><?= $ptCode ?></span>
                                </td>
                                <td>
                                    <span class="pickup-city-badge"><?= htmlspecialchars($ptCity, ENT_QUOTES, 'UTF-8') ?></span>
                                </td>
                                <td>
                                    <div class="pickup-point-text"><?= htmlspecialchars($ptName, ENT_QUOTES, 'UTF-8') ?></div>
                                </td>
                                <td>
                                    <button type="button"
                                        class="pickup-status-btn <?= $isActive ? 'active' : 'paused' ?>"
                                        onclick="togglePickupStatus(<?= $ptId ?>)"
                                        title="Bấm để chuyển Đang áp dụng / Tạm ngưng">
                                        <i class="far <?= $isActive ? 'fa-check-circle' : 'fa-pause-circle' ?>"></i>
                                        <?= $isActive ? 'Đang áp dụng' : 'Tạm ngưng' ?>
                                    </button>
                                </td>
                                <td class="text-end text-nowrap">
                                    <button type="button" class="icon-action-btn edit me-1" title="Chỉnh sửa"
                                        onclick="openEditPickupModal(<?= $ptId ?>, <?= htmlspecialchars(json_encode($ptCity), ENT_QUOTES, 'UTF-8') ?>, <?= htmlspecialchars(json_encode($ptName), ENT_QUOTES, 'UTF-8') ?>, <?= $isActive ? 1 : 0 ?>)">
                                        <i class="fas fa-pen"></i>
                                    </button>
                                    <button type="button" class="icon-action-btn del" title="Xóa"
                                        onclick="confirmDeletePickup(<?= $ptId ?>, <?= htmlspecialchars(json_encode($ptName), ENT_QUOTES, 'UTF-8') ?>)">
                                        <i class="far fa-trash-alt"></i>
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <tr id="emptyPickupRow" style="display:none;">
                            <td colspan="5" class="text-center py-5 text-muted">
                                Không tìm thấy điểm đón phù hợp với bộ lọc hiện tại.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="pickup-table-footer">
                <span id="pickupSummaryText">Hiển thị 0 trong <?= $totalCount ?> điểm đón</span>
                <div class="pickup-pagination" id="pickupPagination"></div>
            </div>
        </section>
    </div>
</div>

<!-- FORM ẨN CHUYỂN TRẠNG THÁI & XÓA -->
<form id="togglePickupForm" action="/admin/pickup-points/toggle" method="POST" style="display:none;">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
    <input type="hidden" name="id" id="togglePickupId">
</form>

<form id="deletePickupForm" action="/admin/pickup-points/delete" method="POST" style="display:none;">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
    <input type="hidden" name="id" id="deletePickupId">
</form>

<!-- MODAL THÊM ĐIỂM ĐÓN -->
<div class="modal fade" id="addPickupModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="/admin/pickup-points/store" method="POST" class="modal-content rounded-4 border-0 shadow">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
            <div class="modal-header border-bottom px-4 py-3">
                <h5 class="modal-title fw-bold" style="color:#0f172a;">
                    <i class="fas fa-map-signs me-2" style="color:#0d9488;"></i>Thêm điểm đón mới
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="mb-3">
                    <label class="form-label fw-bold small">Thành phố khởi hành *</label>
                    <select name="thanh_pho_select" id="citySelect" class="form-select rounded-3" onchange="toggleNewCityInput(this.value)" required>
                        <?php foreach ($cities as $c): ?>
                            <option value="<?= htmlspecialchars($c, ENT_QUOTES, 'UTF-8') ?>">
                                <?= htmlspecialchars($c, ENT_QUOTES, 'UTF-8') ?>
                            </option>
                        <?php endforeach; ?>
                        <option value="__new__" <?= empty($cities) ? 'selected' : '' ?>>+ Thêm thành phố khởi hành mới...</option>
                    </select>
                </div>

                <div class="mb-3" id="newCityWrap" style="display: <?= empty($cities) ? 'block' : 'none' ?>;">
                    <label class="form-label fw-bold small">Tên thành phố mới *</label>
                    <input type="text" name="thanh_pho_new" id="newCityInput" class="form-control rounded-3"
                        placeholder="VD: Hải Phòng, Đà Lạt, Huế..." <?= empty($cities) ? 'required' : '' ?>>
                </div>

                <div class="mb-1">
                    <label class="form-label fw-bold small">Tên điểm đón cụ thể *</label>
                    <input type="text" name="ten_diem_don" class="form-control rounded-3" required
                        placeholder="VD: Sân bay Cát Bi (Cổng Ga đến)">
                </div>
            </div>
            <div class="modal-footer border-top px-4 py-3">
                <button type="button" class="btn btn-light rounded-3 px-4 fw-bold" data-bs-dismiss="modal">Hủy</button>
                <button type="submit" class="btn text-white rounded-3 px-4 fw-bold" style="background:#0d9488;">
                    <i class="fas fa-check me-1"></i> Lưu điểm đón
                </button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL SỬA ĐIỂM ĐÓN -->
<div class="modal fade" id="editPickupModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="/admin/pickup-points/update" method="POST" class="modal-content rounded-4 border-0 shadow">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
            <input type="hidden" name="id" id="editPickupId">
            <div class="modal-header border-bottom px-4 py-3">
                <h5 class="modal-title fw-bold" style="color:#0f172a;">
                    <i class="far fa-edit me-2" style="color:#0d9488;"></i>Chỉnh sửa điểm đón
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="mb-3">
                    <label class="form-label fw-bold small">Thành phố khởi hành *</label>
                    <input type="text" name="thanh_pho" id="editPickupCity" class="form-control rounded-3" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold small">Tên điểm đón *</label>
                    <input type="text" name="ten_diem_don" id="editPickupName" class="form-control rounded-3" required>
                </div>
                <div class="mb-1">
                    <label class="form-label fw-bold small">Trạng thái áp dụng</label>
                    <select name="dang_hoat_dong" id="editPickupActive" class="form-select rounded-3">
                        <option value="1">Đang áp dụng (Hiển thị cho khách)</option>
                        <option value="0">Tạm ngưng (Ẩn tạm thời)</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer border-top px-4 py-3">
                <button type="button" class="btn btn-light rounded-3 px-4 fw-bold" data-bs-dismiss="modal">Hủy</button>
                <button type="submit" class="btn text-white rounded-3 px-4 fw-bold" style="background:#0d9488;">
                    <i class="fas fa-save me-1"></i> Lưu thay đổi
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    let currentCity = 'all';
    let currentStatus = 'all';
    let currentSearch = '';
    let currentPage = 1;
    const perPage = 7;

    function selectCityFilter(city, btn) {
        currentCity = city;
        currentPage = 1;
        document.querySelectorAll('.city-nav-item').forEach(el => el.classList.remove('active'));
        if (btn) btn.classList.add('active');
        renderPickupTable();
    }

    function selectStatusFilter(status, btn) {
        currentStatus = status;
        currentPage = 1;
        document.querySelectorAll('.status-filter-pill').forEach(el => el.classList.remove('active'));
        if (btn) btn.classList.add('active');
        renderPickupTable();
    }

    function onSearchChange() {
        currentSearch = document.getElementById('pickupSearchInput').value.trim().toLowerCase();
        currentPage = 1;
        renderPickupTable();
    }

    function goToPickupPage(page) {
        currentPage = page;
        renderPickupTable();
    }

    function renderPickupTable() {
        const allRows = Array.from(document.querySelectorAll('.pickup-row'));
        const matched = allRows.filter(row => {
            const okCity = (currentCity === 'all' || row.dataset.city === currentCity);
            const okStatus = (currentStatus === 'all' || row.dataset.status === currentStatus);
            const okSearch = (currentSearch === '' || row.dataset.search.includes(currentSearch));
            return okCity && okStatus && okSearch;
        });

        allRows.forEach(row => row.style.display = 'none');

        const total = matched.length;
        const totalPages = Math.max(1, Math.ceil(total / perPage));
        if (currentPage > totalPages) currentPage = totalPages;

        const start = (currentPage - 1) * perPage;
        const end = Math.min(start + perPage, total);

        for (let i = start; i < end; i++) {
            matched[i].style.display = '';
        }

        const emptyRow = document.getElementById('emptyPickupRow');
        if (emptyRow) emptyRow.style.display = (total === 0) ? '' : 'none';

        const shownCount = Math.max(0, end - start);
        document.getElementById('pickupSummaryText').textContent =
            `Hiển thị ${shownCount} trong ${total} điểm đón`;

        const pgWrap = document.getElementById('pickupPagination');
        pgWrap.innerHTML = '';

        if (total > perPage) {
            const prevBtn = document.createElement('button');
            prevBtn.type = 'button';
            prevBtn.className = 'pg-btn';
            prevBtn.disabled = (currentPage <= 1);
            prevBtn.innerHTML = '<i class="fas fa-chevron-left" style="font-size:10px;"></i>';
            prevBtn.onclick = () => goToPickupPage(currentPage - 1);
            pgWrap.appendChild(prevBtn);

            for (let p = 1; p <= totalPages; p++) {
                const pBtn = document.createElement('button');
                pBtn.type = 'button';
                pBtn.className = 'pg-btn' + (p === currentPage ? ' active' : '');
                pBtn.textContent = p;
                pBtn.onclick = () => goToPickupPage(p);
                pgWrap.appendChild(pBtn);
            }

            const nextBtn = document.createElement('button');
            nextBtn.type = 'button';
            nextBtn.className = 'pg-btn';
            nextBtn.disabled = (currentPage >= totalPages);
            nextBtn.innerHTML = '<i class="fas fa-chevron-right" style="font-size:10px;"></i>';
            nextBtn.onclick = () => goToPickupPage(currentPage + 1);
            pgWrap.appendChild(nextBtn);
        }
    }

    function toggleNewCityInput(val) {
        const wrap = document.getElementById('newCityWrap');
        const input = document.getElementById('newCityInput');
        if (val === '__new__') {
            wrap.style.display = 'block';
            input.required = true;
            input.focus();
        } else {
            wrap.style.display = 'none';
            input.required = false;
            input.value = '';
        }
    }

    function openEditPickupModal(id, city, name, activeVal) {
        document.getElementById('editPickupId').value = id;
        document.getElementById('editPickupCity').value = city;
        document.getElementById('editPickupName').value = name;
        document.getElementById('editPickupActive').value = String(activeVal);
        new bootstrap.Modal(document.getElementById('editPickupModal')).show();
    }

    function togglePickupStatus(id) {
        document.getElementById('togglePickupId').value = id;
        document.getElementById('togglePickupForm').submit();
    }

    function confirmDeletePickup(id, name) {
        Swal.fire({
            title: 'Xóa điểm đón?',
            text: `Bạn có chắc muốn xóa "${name}"?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#e11d48',
            cancelButtonColor: '#e2e8f0',
            confirmButtonText: 'Xóa ngay',
            cancelButtonText: '<span style="color:#475569">Hủy</span>'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('deletePickupId').value = id;
                document.getElementById('deletePickupForm').submit();
            }
        });
    }

    document.addEventListener('DOMContentLoaded', renderPickupTable);
</script>