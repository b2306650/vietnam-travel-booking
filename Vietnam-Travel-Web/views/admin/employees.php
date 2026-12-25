<style>
    :root {
        --emp-teal: #0d9488;
        --emp-teal-dark: #0f766e;
        --emp-teal-light: #f0fdfa;
        --emp-slate: #0f172a;
        --emp-gray: #64748b;
        --emp-border: #e2e8f0;
        --emp-bg: #f8fafc;
    }

    .emp-card-premium {
        background: #ffffff;
        border-radius: 24px;
        border: 1px solid var(--emp-border);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.03);
        overflow: hidden;
    }

    .emp-header-title {
        font-size: 18px;
        font-weight: 850;
        color: var(--emp-slate);
        margin: 0;
    }

    /* FORM INPUT STYLE */
    .emp-form-control,
    .emp-form-select {
        border-radius: 14px;
        border: 1px solid var(--emp-border);
        padding: 10px 16px;
        font-size: 13.5px;
        font-weight: 600;
        color: var(--emp-slate);
        background-color: var(--emp-bg);
        transition: 0.25s;
    }

    .emp-form-control:focus,
    .emp-form-select:focus {
        background-color: #ffffff;
        border-color: var(--emp-teal);
        box-shadow: 0 0 0 4px rgba(13, 148, 136, 0.1);
        outline: none;
    }

    .btn-create-emp {
        background: var(--emp-teal);
        color: #ffffff;
        border: none;
        border-radius: 50px;
        padding: 12px 24px;
        font-size: 14px;
        font-weight: 800;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        transition: 0.25s;
        box-shadow: 0 6px 16px rgba(13, 148, 136, 0.25);
    }

    .btn-create-emp:hover {
        background: var(--emp-teal-dark);
        transform: translateY(-2px);
        color: #ffffff;
    }

    /* BẢNG NHÂN VIÊN */
    .emp-table {
        width: 100%;
        min-width: 1100px;
        border-collapse: collapse;
    }

    .emp-table th {
        background: #f8fafc;
        color: var(--emp-gray);
        font-size: 11.5px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        padding: 18px 24px;
        border-bottom: 1px solid var(--emp-border);
    }

    .emp-table td {
        padding: 18px 24px;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
        transition: 0.2s;
    }

    .emp-table tr:hover td {
        background: rgba(13, 148, 136, 0.015);
    }

    /* AVATAR TỰ ĐỘNG CHỮ CÁI */
    .emp-avatar-char {
        width: 44px;
        height: 44px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 850;
        font-size: 16px;
        flex-shrink: 0;
    }

    .emp-avatar-char.admin {
        background: #eef2ff;
        color: #6366f1;
        border: 1px solid rgba(99, 102, 241, 0.2);
    }

    .emp-avatar-char.guide {
        background: var(--emp-teal-light);
        color: var(--emp-teal);
        border: 1px solid rgba(13, 148, 136, 0.2);
    }

    /* BADGE VAI TRÒ */
    .emp-role-tag {
        padding: 5px 14px;
        border-radius: 50px;
        font-size: 11.5px;
        font-weight: 800;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .emp-role-tag.admin {
        background: #eef2ff;
        color: #4f46e5;
        border: 1px solid #c7d2fe;
    }

    .emp-role-tag.guide {
        background: #ecfdf5;
        color: var(--emp-teal);
        border: 1px solid #a7f3d0;
    }

    .employee-status-tag {
        padding: 5px 10px;
        border-radius: 999px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .employee-status-tag.active {
        color: #0f766e;
        background: #ccfbf1;
    }

    .employee-status-tag.leave {
        color: #9a3412;
        background: #ffedd5;
    }

    .security-notice-box {
        background: #fffbeb;
        border: 1px dashed #fcd34d;
        border-radius: 16px;
        padding: 14px 18px;
        font-size: 12.5px;
        color: #92400e;
        display: flex;
        gap: 12px;
        align-items: flex-start;
        margin-top: 20px;
    }

    .employees-page {
        display: grid;
        gap: 20px;
        color: var(--emp-slate);
    }

    .employees-toolbar,
    .employees-list-header,
    .employees-filters,
    .employees-pagination {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
    }

    .employees-toolbar p,
    .employees-list-header p {
        margin: 4px 0 0;
        color: var(--emp-gray);
        font-size: 13px;
    }

    .employees-toolbar .btn-create-emp {
        white-space: nowrap;
    }

    .employees-toolbar .emp-header-title {
        font-size: 22px;
    }

    .employee-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 14px;
    }

    .employee-stat {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 16px 18px;
        background: #fff;
        border: 1px solid var(--emp-border);
        border-radius: 18px;
        box-shadow: 0 6px 20px rgba(15, 23, 42, .03);
    }

    .employee-stat-label {
        color: var(--emp-gray);
        font-size: 12px;
        font-weight: 600;
    }

    .employee-stat-value {
        margin-top: 3px;
        font-size: 24px;
        line-height: 1;
        font-weight: 800;
    }

    .employee-stat-icon {
        width: 40px;
        height: 40px;
        display: grid;
        place-items: center;
        border-radius: 13px;
        color: var(--emp-teal);
        background: var(--emp-teal-light);
    }

    .employee-form-panel {
        padding: 22px;
        background: #fff;
        border: 1px solid var(--emp-border);
        border-radius: 20px;
        box-shadow: 0 8px 24px rgba(15, 23, 42, .04);
    }

    .employee-form-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 16px;
    }

    .employee-list-card {
        overflow: hidden;
        background: #fff;
        border: 1px solid var(--emp-border);
        border-radius: 20px;
        box-shadow: 0 8px 24px rgba(15, 23, 42, .04);
    }

    .employees-list-header {
        padding: 20px 22px;
        border-bottom: 1px solid var(--emp-border);
    }

    .employees-filters {
        padding: 14px 22px;
        flex-wrap: wrap;
        border-bottom: 1px solid var(--emp-border);
    }

    .employee-filter-tabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    .employee-filter-tab {
        padding: 7px 13px;
        color: #475569;
        background: #f8fafc;
        border: 1px solid var(--emp-border);
        border-radius: 999px;
        font-size: 12px;
        font-weight: 700;
    }

    .employee-filter-tab.active {
        color: #fff;
        background: var(--emp-teal-dark);
        border-color: var(--emp-teal-dark);
    }

    .employee-search {
        width: min(100%, 300px);
        position: relative;
    }

    .employee-search i {
        position: absolute;
        top: 50%;
        left: 13px;
        color: #94a3b8;
        transform: translateY(-50%);
    }

    .employee-search input {
        padding-left: 36px;
    }

    .employee-contact-line {
        overflow-wrap: anywhere;
        font-size: 13px;
        font-weight: 600;
        color: #334155;
    }

    .employee-pagination-info {
        color: var(--emp-gray);
        font-size: 12px;
    }

    .employee-pagination-buttons {
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .employee-pagination-buttons button {
        min-width: 34px;
        padding: 6px 10px;
        color: #475569;
        background: #fff;
        border: 1px solid var(--emp-border);
        border-radius: 9px;
        font-size: 12px;
    }

    .employee-pagination-buttons button:disabled {
        cursor: default;
        opacity: .45;
    }

    .employee-pagination-buttons .current-page {
        color: #fff;
        background: var(--emp-teal-dark);
        border-color: var(--emp-teal-dark);
    }

    @media (max-width: 992px) {
        .employee-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .employee-form-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 576px) {
        .employee-stats {
            grid-template-columns: 1fr;
        }

        .employees-toolbar,
        .employees-list-header,
        .employees-pagination {
            align-items: stretch;
            flex-direction: column;
        }

        .employees-toolbar .btn-create-emp,
        .employee-search {
            width: 100%;
        }

        .employee-form-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<?php
$employeeCount = count($employees ?? []);
$activeCount = 0;
$adminCount = 0;
$guideCount = 0;
$formOpen = !empty($_GET['error']);
foreach ($employees ?? [] as $employee) {
    if (strtoupper((string)($employee['status'] ?? 'HOAT_DONG')) === 'HOAT_DONG') {
        $activeCount++;
    }
    $role = trim((string)($employee['role'] ?? ''));
    $normalizedRole = str_replace(['_', '-'], ' ', mb_strtolower($role, 'UTF-8'));
    $compactRole = str_replace([' ', '_', '-'], '', mb_strtolower($role, 'UTF-8'));
    $isGuide = strpos($normalizedRole, 'hướng dẫn') !== false
        || strpos($normalizedRole, 'huong dan') !== false
        || strpos($normalizedRole, 'guide') !== false
        || strpos($normalizedRole, 'hdv') !== false
        || strpos($compactRole, 'hướngdẫnviên') !== false
        || strpos($compactRole, 'huongdanvien') !== false;
    if ($isGuide) {
        $guideCount++;
    } elseif (strtoupper($role) === 'ADMIN') {
        $adminCount++;
    }
}
?>

<section class="employees-page">
    <div class="employees-toolbar">
        <div>
            <h3 class="emp-header-title">Quản lý nhân viên</h3>
            <p>Điều phối tài khoản, phân quyền và theo dõi trạng thái nhân sự.</p>
        </div>
        <button type="button" class="btn btn-create-emp" id="toggle-employee-form"
            aria-expanded="<?= $formOpen ? 'true' : 'false' ?>" aria-controls="employee-form-panel">
            <i class="fas fa-user-plus"></i> Thêm nhân sự mới
        </button>
    </div>

    <?php if (($_GET['success'] ?? '') === 'created'): ?>
        <div class="alert alert-success mb-0" role="status">Đã thêm tài khoản nhân viên thành công.</div>
    <?php elseif (($_GET['success'] ?? '') === 'role_updated'): ?>
        <div class="alert alert-success mb-0" role="status">Đã cập nhật vai trò nhân viên.</div>
    <?php elseif (($_GET['success'] ?? '') === 'status_updated'): ?>
        <div class="alert alert-success mb-0" role="status">Đã cập nhật trạng thái nhân viên.</div>
    <?php elseif (($_GET['error'] ?? '') === 'duplicate'): ?>
        <div class="alert alert-warning mb-0" role="alert">Email hoặc họ tên đã tồn tại trong hệ thống.</div>
    <?php elseif (($_GET['error'] ?? '') === 'self_role'): ?>
        <div class="alert alert-danger mb-0" role="alert">Bạn không thể tự hạ quyền Admin của chính mình.</div>
    <?php elseif (($_GET['error'] ?? '') === 'last_admin'): ?>
        <div class="alert alert-danger mb-0" role="alert">Không thể hạ quyền quản trị viên cuối cùng.</div>
    <?php elseif (($_GET['error'] ?? '') === 'last_active_admin'): ?>
        <div class="alert alert-danger mb-0" role="alert">Không thể cho quản trị viên hoạt động cuối cùng nghỉ phép.</div>
    <?php elseif (($_GET['error'] ?? '') === 'self_status'): ?>
        <div class="alert alert-danger mb-0" role="alert">Bạn không thể tự chuyển tài khoản của mình sang trạng thái nghỉ phép.</div>
    <?php elseif (($_GET['error'] ?? '') === 'invalid_status'): ?>
        <div class="alert alert-danger mb-0" role="alert">Trạng thái nhân viên không hợp lệ.</div>
    <?php elseif (($_GET['error'] ?? '') === 'status_update_failed'): ?>
        <div class="alert alert-danger mb-0" role="alert">Không thể cập nhật trạng thái nhân viên. Vui lòng thử lại.</div>
    <?php elseif (($_GET['error'] ?? '') === 'invalid_role'): ?>
        <div class="alert alert-danger mb-0" role="alert">Vai trò được chọn không hợp lệ.</div>
    <?php elseif (($_GET['error'] ?? '') === 'role_update_failed'): ?>
        <div class="alert alert-danger mb-0" role="alert">Không thể cập nhật vai trò nhân viên. Vui lòng thử lại.</div>
    <?php elseif (($_GET['error'] ?? '') === 'employee_not_found'): ?>
        <div class="alert alert-danger mb-0" role="alert">Không tìm thấy nhân viên cần cập nhật.</div>
    <?php elseif (($_GET['error'] ?? '') === 'invalid'): ?>
        <div class="alert alert-danger mb-0" role="alert">Thông tin nhân viên chưa hợp lệ. Vui lòng kiểm tra lại.</div>
    <?php elseif (!empty($_GET['error'])): ?>
        <div class="alert alert-danger mb-0" role="alert">Có lỗi xảy ra, vui lòng thử lại.</div>
    <?php endif; ?>

    <div class="employee-stats" aria-label="Thống kê nhân viên">
        <article class="employee-stat">
            <div>
                <div class="employee-stat-label">Tổng nhân sự</div>
                <div class="employee-stat-value"><?= $employeeCount ?></div>
            </div>
            <div class="employee-stat-icon"><i class="fas fa-users"></i></div>
        </article>
        <article class="employee-stat">
            <div>
                <div class="employee-stat-label">Đang hoạt động</div>
                <div class="employee-stat-value"><?= $activeCount ?></div>
            </div>
            <div class="employee-stat-icon"><i class="fas fa-user-check"></i></div>
        </article>
        <article class="employee-stat">
            <div>
                <div class="employee-stat-label">Quản trị viên</div>
                <div class="employee-stat-value"><?= $adminCount ?></div>
            </div>
            <div class="employee-stat-icon"><i class="fas fa-user-shield"></i></div>
        </article>
        <article class="employee-stat">
            <div>
                <div class="employee-stat-label">Hướng dẫn viên</div>
                <div class="employee-stat-value"><?= $guideCount ?></div>
            </div>
            <div class="employee-stat-icon"><i class="fas fa-map-marked-alt"></i></div>
        </article>
    </div>

    <div class="employee-form-panel" id="employee-form-panel" <?= $formOpen ? '' : 'hidden' ?>>
        <div class="d-flex align-items-center gap-3 mb-3">
            <div class="employee-stat-icon"><i class="fas fa-user-plus"></i></div>
            <div>
                <h3 class="emp-header-title">Thêm nhân sự mới</h3>
                <p class="text-muted small mb-0">Nhập thông tin và chọn vai trò cho tài khoản.</p>
            </div>
        </div>
        <form action="/admin/employees/store" method="POST">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token ?? '', ENT_QUOTES, 'UTF-8') ?>">
            <div class="employee-form-grid">
                <div>
                    <label for="employee-name" class="form-label small fw-bold text-muted">Họ và tên *</label>
                    <input id="employee-name" name="name" type="text" class="form-control emp-form-control"
                        maxlength="255" autocomplete="name" required placeholder="VD: Nguyễn Văn An">
                </div>
                <div>
                    <label for="employee-email" class="form-label small fw-bold text-muted">Email đăng nhập *</label>
                    <input id="employee-email" name="email" type="email" class="form-control emp-form-control"
                        maxlength="254" autocomplete="email" required placeholder="an.nguyen@vietnamtravel.vn">
                </div>
                <div>
                    <label for="employee-phone" class="form-label small fw-bold text-muted">Số điện thoại *</label>
                    <input id="employee-phone" name="phone" type="tel" class="form-control emp-form-control"
                        maxlength="32" autocomplete="tel" required placeholder="0912 345 678">
                </div>
                <div>
                    <label for="employee-role" class="form-label small fw-bold text-muted">Vai trò *</label>
                    <select id="employee-role" name="role" class="form-select emp-form-select" required>
                        <option value="">-- Chọn vai trò --</option>
                        <option value="HUONG_DAN_VIEN">Hướng dẫn viên</option>
                        <option value="ADMIN">Quản trị viên</option>
                    </select>
                </div>
            </div>
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mt-3">
                <div class="security-notice-box mt-0">
                    <i class="fas fa-shield-alt mt-1 text-warning"></i>
                    <div>
                        <strong>Chính sách mật khẩu mặc định:</strong>
                        <div class="mt-1">Mật khẩu khởi tạo chung cho tài khoản mới là <code class="fw-bold px-2 py-1 bg-white rounded border">admin123</code>.</div>
                    </div>
                </div>
                <button type="submit" class="btn btn-create-emp">
                    <i class="fas fa-check"></i> Khởi tạo tài khoản
                </button>
            </div>
        </form>
    </div>

    <div class="employee-list-card">
        <div class="employees-list-header">
            <div>
                <h3 class="emp-header-title">Danh sách nhân viên</h3>
                <p>Quản lý thông tin liên hệ và quyền truy cập.</p>
            </div>
            <span class="badge px-3 py-2 rounded-pill fw-bold" style="background: var(--emp-teal-light); color: var(--emp-teal); border: 1px solid #a7f3d0;">
                <?= $employeeCount ?> nhân sự
            </span>
        </div>
        <div class="employees-filters">
            <div class="employee-filter-tabs" role="group" aria-label="Lọc theo vai trò">
                <button type="button" class="employee-filter-tab active" data-employee-filter="all">Tất cả (<?= $employeeCount ?>)</button>
                <button type="button" class="employee-filter-tab" data-employee-filter="admin">Quản trị viên (<?= $adminCount ?>)</button>
                <button type="button" class="employee-filter-tab" data-employee-filter="guide">Hướng dẫn viên (<?= $guideCount ?>)</button>
            </div>
            <label class="employee-search">
                <i class="fas fa-search" aria-hidden="true"></i>
                <input type="search" class="form-control emp-form-control" id="employee-search"
                    placeholder="Tìm tên, mã nhân viên, email..." aria-label="Tìm nhân viên">
            </label>
        </div>
        <div class="table-responsive">
            <table class="emp-table">
                <thead>
                    <tr>
                        <th>Nhân viên</th>
                        <th>Kênh liên lạc</th>
                        <th>Vai trò</th>
                        <th>Trạng thái</th>
                        <th>Phân quyền</th>
                    </tr>
                </thead>
                <tbody id="employee-table-body">
                    <?php foreach ($employees ?? [] as $employee): ?>
                        <?php
                        $role = trim((string)($employee['role'] ?? ''));
                        $normalizedRole = str_replace(['_', '-'], ' ', mb_strtolower($role, 'UTF-8'));
                        $isGuide = strpos($normalizedRole, 'hướng dẫn') !== false
                            || strpos($normalizedRole, 'huong dan') !== false
                            || strpos($normalizedRole, 'guide') !== false
                            || strpos($normalizedRole, 'hdv') !== false;
                        $isAdmin = strtoupper($role) === 'ADMIN';
                        $status = strtoupper((string)($employee['status'] ?? 'HOAT_DONG'));
                        $isActive = $status === 'HOAT_DONG';
                        $name = $employee['name'] ?? 'Nhân viên';
                        $firstChar = strtoupper(mb_substr($name, 0, 1, 'UTF-8'));
                        $filterRole = $isGuide ? 'guide' : ($isAdmin ? 'admin' : 'other');
                        ?>
                        <tr data-role="<?= $filterRole ?>">
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <div class="emp-avatar-char <?= $isGuide ? 'guide' : 'admin' ?>">
                                        <?= htmlspecialchars($firstChar, ENT_QUOTES, 'UTF-8') ?>
                                    </div>
                                    <div>
                                        <strong style="color: var(--emp-slate); font-size: 14px;"><?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?></strong>
                                        <div class="text-muted" style="font-size: 11px; font-family: monospace;">#<?= htmlspecialchars($employee['id'] ?? '', ENT_QUOTES, 'UTF-8') ?></div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="employee-contact-line"><i class="far fa-envelope text-muted me-1"></i> <?= htmlspecialchars($employee['email'] ?? '', ENT_QUOTES, 'UTF-8') ?></div>
                                <div class="text-muted small mt-1"><i class="fas fa-phone-alt me-1"></i> <?= htmlspecialchars($employee['phone'] ?? 'Chưa cập nhật SĐT', ENT_QUOTES, 'UTF-8') ?></div>
                            </td>
                            <td>
                                <?php if ($isGuide): ?>
                                    <span class="emp-role-tag guide"><i class="fas fa-map-marked-alt"></i> Hướng dẫn viên</span>
                                <?php elseif ($isAdmin): ?>
                                    <span class="emp-role-tag admin"><i class="fas fa-crown"></i> Quản trị viên</span>
                                <?php else: ?>
                                    <span class="badge rounded-pill text-bg-light border"><?= htmlspecialchars($role ?: 'Chưa có', ENT_QUOTES, 'UTF-8') ?></span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="employee-status-tag <?= $isActive ? 'active' : 'leave' ?>">
                                    <i class="fas <?= $isActive ? 'fa-circle-check' : 'fa-mug-hot' ?>"></i>
                                    <?= $isActive ? 'Hoạt động' : 'Nghỉ phép' ?>
                                </span>
                                <?php $isCurrentEmployee = (string)($employee['id'] ?? '') === (string)($_SESSION['user_id'] ?? ''); ?>
                                <form action="/admin/employees/update-status" method="POST" class="mt-2">
                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token ?? '', ENT_QUOTES, 'UTF-8') ?>">
                                    <input type="hidden" name="employee_id" value="<?= htmlspecialchars($employee['id'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                                    <input type="hidden" name="status" value="<?= $isActive ? 'NGHI_PHEP' : 'HOAT_DONG' ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-secondary py-1 px-2"
                                        <?= $isCurrentEmployee && $isActive ? 'disabled' : '' ?>
                                        title="<?= $isCurrentEmployee && $isActive ? 'Không thể tự cho tài khoản nghỉ phép' : ($isActive ? 'Chuyển sang nghỉ phép' : 'Kích hoạt tài khoản') ?>">
                                        <?= $isActive ? 'Cho nghỉ phép' : 'Kích hoạt' ?>
                                    </button>
                                </form>
                            </td>
                            <td>
                                <form action="/admin/employees/update-role" method="POST" class="d-flex gap-2 align-items-center" data-reload-on-success>
                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token ?? '', ENT_QUOTES, 'UTF-8') ?>">
                                    <input type="hidden" name="employee_id" value="<?= htmlspecialchars($employee['id'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                                    <select name="role" class="form-select form-select-sm emp-form-select" aria-label="Vai trò mới của <?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?>" required>
                                        <option value="">Đổi vai trò</option>
                                        <option value="HUONG_DAN_VIEN" <?= $isGuide ? 'disabled' : '' ?>>Hướng dẫn viên</option>
                                        <option value="ADMIN" <?= $isAdmin ? 'disabled' : '' ?>>Quản trị viên</option>
                                    </select>
                                    <button type="submit" class="btn btn-sm btn-outline-primary rounded-3 px-2 py-1"
                                        title="Lưu vai trò mới" aria-label="Lưu vai trò mới cho <?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?>"
                                        style="border-color: var(--emp-teal); color: var(--emp-teal);">
                                        <i class="fas fa-check"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <tr id="employee-no-results" hidden>
                        <td colspan="5" class="text-center text-muted py-5"></td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="employees-pagination px-4 py-3">
            <span class="employee-pagination-info" id="employee-pagination-info"></span>
            <div class="employee-pagination-buttons">
                <button type="button" id="employee-prev" aria-label="Trang trước">Trước</button>
                <span class="current-page" id="employee-page-number">1</span>
                <button type="button" id="employee-next" aria-label="Trang sau">Tiếp</button>
            </div>
        </div>
    </div>
</section>

<script>
    (() => {
        const formPanel = document.getElementById('employee-form-panel');
        const formToggle = document.getElementById('toggle-employee-form');
        const searchInput = document.getElementById('employee-search');
        const filterButtons = Array.from(document.querySelectorAll('[data-employee-filter]'));
        const rows = Array.from(document.querySelectorAll('#employee-table-body tr[data-role]'));
        const noResults = document.getElementById('employee-no-results');
        const pageInfo = document.getElementById('employee-pagination-info');
        const pageNumber = document.getElementById('employee-page-number');
        const previousButton = document.getElementById('employee-prev');
        const nextButton = document.getElementById('employee-next');
        const pageSize = 5;
        let currentFilter = 'all';
        let currentPage = 1;

        formToggle.addEventListener('click', () => {
            const isOpen = !formPanel.hidden;
            formPanel.hidden = isOpen;
            formToggle.setAttribute('aria-expanded', String(!isOpen));
            if (!isOpen) document.getElementById('employee-name').focus();
        });

        function renderEmployees() {
            const query = searchInput.value.trim().toLocaleLowerCase('vi');
            const filtered = rows.filter((row) => {
                const matchesRole = currentFilter === 'all' || row.dataset.role === currentFilter;
                const matchesQuery = row.textContent.toLocaleLowerCase('vi').includes(query);
                return matchesRole && matchesQuery;
            });
            const pageCount = Math.max(1, Math.ceil(filtered.length / pageSize));
            currentPage = Math.min(currentPage, pageCount);
            const start = (currentPage - 1) * pageSize;
            const visibleRows = new Set(filtered.slice(start, start + pageSize));

            rows.forEach((row) => {
                row.hidden = !visibleRows.has(row);
            });
            noResults.querySelector('td').textContent = rows.length
                ? 'Không tìm thấy nhân viên phù hợp.'
                : 'Chưa có nhân viên nào trong hệ thống.';
            noResults.hidden = filtered.length !== 0;
            pageInfo.textContent = filtered.length
                ? `Hiển thị ${start + 1}–${Math.min(start + pageSize, filtered.length)} trên ${filtered.length} nhân sự`
                : rows.length ? 'Không có nhân viên phù hợp' : 'Chưa có nhân viên nào';
            pageNumber.textContent = String(currentPage);
            previousButton.disabled = currentPage <= 1;
            nextButton.disabled = currentPage >= pageCount;
        }

        filterButtons.forEach((button) => {
            button.addEventListener('click', () => {
                currentFilter = button.dataset.employeeFilter;
                currentPage = 1;
                filterButtons.forEach((item) => item.classList.toggle('active', item === button));
                renderEmployees();
            });
        });
        searchInput.addEventListener('input', () => {
            currentPage = 1;
            renderEmployees();
        });
        previousButton.addEventListener('click', () => {
            currentPage--;
            renderEmployees();
        });
        nextButton.addEventListener('click', () => {
            currentPage++;
            renderEmployees();
        });
        renderEmployees();
    })();
</script>