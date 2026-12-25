<?php
$csrfToken = $csrf_token ?? ($_SESSION['csrf_token'] ?? '');
?>
<div class="assignments-manager-container" style="font-family: 'Be Vietnam Pro', sans-serif;">

    <!-- 1. HEADER TRANG -->
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div>
            <h3 class="fw-bold text-dark mb-1" style="letter-spacing: -0.5px;">Phân công Lịch trình &amp; Hướng Dẫn Viên</h3>
            <p class="text-secondary small mb-0">Theo dõi lịch khởi hành của tất cả tour và phân bổ nhân sự dẫn đoàn tập trung.</p>
        </div>
        <button type="button" class="btn-save-all" id="btnSaveAll" onclick="saveAllAssignments()">
            <i class="fas fa-save me-1"></i> Lưu tất cả thay đổi
        </button>
    </div>

    <!-- 2. THẺ VIÊN THUỐC ĐẾM SỐ LƯỢNG -->
    <?php
    $todayStr       = date('Y-m-d');
    $totalCount     = count($schedules);
    $unassigned     = 0;
    $assigned       = 0;
    $pendingConfirm = 0;
    $acceptedCount  = 0;
    $rejectedCount  = 0;

    foreach ($schedules as $s) {
        if (empty($s['mahuongdanvien'])) {
            $unassigned++;
        } else {
            $assigned++;
            $as = strtoupper(trim((string)($s['trangthaiphancong'] ?? 'CHO_XAC_NHAN')));
            if ($as === 'DA_DONG_Y') {
                $acceptedCount++;
            } elseif ($as === 'TU_CHOI') {
                $rejectedCount++;
            } else {
                $pendingConfirm++;
            }
        }
    }
    ?>
    <div class="d-flex flex-wrap gap-2 mb-4">
        <button type="button" class="btn-pill-tab active" data-tab="ALL" onclick="filterByTab('ALL', this)">
            <i class="fas fa-list-ul me-1"></i> Tất cả đợt <span class="badge-pill" id="countAll"><?= $totalCount ?></span>
        </button>
        <button type="button" class="btn-pill-tab" data-tab="UNASSIGNED" onclick="filterByTab('UNASSIGNED', this)">
            <i class="far fa-clock me-1 text-warning"></i> Chưa có HDV <span class="badge-pill bg-warning-subtle text-warning-emphasis" id="countUnassigned"><?= $unassigned ?></span>
        </button>
        <button type="button" class="btn-pill-tab" data-tab="ASSIGNED" onclick="filterByTab('ASSIGNED', this)">
            <i class="fas fa-user-check me-1 text-success"></i> Đã phân công <span class="badge-pill bg-success-subtle text-success" id="countAssigned"><?= $assigned ?></span>
        </button>
        <button type="button" class="btn-pill-tab" data-tab="PENDING_CONFIRM" onclick="filterByTab('PENDING_CONFIRM', this)">
            <i class="fas fa-hourglass-half me-1 text-warning"></i> Chờ xác nhận <span class="badge-pill bg-warning-subtle text-warning-emphasis" id="countPendingConfirm"><?= $pendingConfirm ?></span>
        </button>
        <button type="button" class="btn-pill-tab" data-tab="ACCEPTED" onclick="filterByTab('ACCEPTED', this)">
            <i class="fas fa-check-circle me-1 text-success"></i> Đã xác nhận <span class="badge-pill bg-success-subtle text-success" id="countAccepted"><?= $acceptedCount ?></span>
        </button>
        <button type="button" class="btn-pill-tab" data-tab="REJECTED" onclick="filterByTab('REJECTED', this)">
            <i class="fas fa-times-circle me-1 text-danger"></i> Đã từ chối <span class="badge-pill bg-danger-subtle text-danger" id="countRejected"><?= $rejectedCount ?></span>
        </button>
    </div>

    <!-- 3. THANH CÔNG CỤ LỌC TRẠNG THÁI ĐỢT & TÌM KIẾM CÓ NÚT XÓA (X) -->
    <div class="card border-0 shadow-sm rounded-4 mb-4" style="background: #ffffff; padding: 18px 24px;">
        <div class="row align-items-center g-3">
            <div class="col-md-5 d-flex align-items-center gap-3">
                <span class="text-secondary small fw-bold text-nowrap">Trạng thái đợt:</span>
                <select id="statusFilterSelect" class="form-select custom-select-pill" onchange="filterAssignments()">
                    <option value="">Tất cả trạng thái</option>
                    <option value="open">Còn chỗ (Sắp khởi hành)</option>
                    <option value="ongoing">Đang diễn ra</option>
                    <option value="completed">Hoàn thành</option>
                    <option value="full">Đủ khách</option>
                    <option value="cancelled">Đã hủy</option>
                </select>
            </div>
            <div class="col-md-7">
                <div class="search-input-wrap">
                    <i class="fas fa-search search-icon"></i>
                    <input type="text" id="filterInput" class="search-input-pill"
                        placeholder="Tìm theo Mã đợt (#LT...), Tên tour, hoặc tên HDV phụ trách..."
                        oninput="handleSearchTyping(this)">
                    <button type="button" id="btnClearSearch" class="btn-clear-search" onclick="clearSearchInput()" title="Xóa từ khóa">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- 4. BẢNG DỮ LIỆU -->
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden" style="background: #ffffff;">
        <div class="table-responsive">
            <table class="table align-middle modern-admin-table mb-0" id="assignmentsTable">
                <thead>
                    <tr>
                        <th class="ps-4">MÃ ĐỢT</th>
                        <th>TÊN TOUR &amp; THÔNG TIN</th>
                        <th style="white-space: nowrap;">THỜI GIAN KHỞI HÀNH</th>
                        <th style="white-space: nowrap;">TRẠNG THÁI ĐỢT</th>
                        <th style="min-width: 340px;">HƯỚNG DẪN VIÊN PHỤ TRÁCH</th>
                        <th class="text-center pe-4">HÀNH ĐỘNG</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($schedules)): ?>
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <img src="https://img.icons8.com/clouds/100/calendar.png" style="width: 70px; opacity: 0.6;" alt="empty"><br>
                                <span class="fw-semibold">Hiện chưa có lịch khởi hành nào trong hệ thống.</span>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($schedules as $item): ?>
                            <?php
                            $hasGuide     = !empty($item['mahuongdanvien']);
                            $assignStatus = $hasGuide
                                ? strtoupper(trim((string)($item['trangthaiphancong'] ?? 'CHO_XAC_NHAN')))
                                : 'NONE';
                            if ($hasGuide && $assignStatus === '') {
                                $assignStatus = 'CHO_XAC_NHAN';
                            }
                            $rejectReason = trim((string)($item['lydotuchoi'] ?? ''));

                            $st           = strtoupper(trim((string)($item['trangthai'] ?? '')));
                            $seatsLeft    = isset($item['sochotrong']) ? (int)$item['sochotrong'] : 1;

                            $startDateStr = !empty($item['ngaydi']) ? date('Y-m-d', strtotime($item['ngaydi'])) : '';
                            $endDateStr   = !empty($item['ngayve']) ? date('Y-m-d', strtotime($item['ngayve'])) : $startDateStr;

                            $isCancelled  = ($st === 'DA_HUY');
                            $isCompleted  = ($st === 'HOAN_THANH') || (!empty($endDateStr) && $endDateStr < $todayStr);
                            $isOngoing    = ($st === 'DANG_DI' || $st === 'DANG_DIEN_RA') || (!empty($startDateStr) && !empty($endDateStr) && $startDateStr <= $todayStr && $todayStr <= $endDateStr);
                            $isFull       = (!$isCancelled && !$isCompleted && !$isOngoing && ($st === 'HET_CHO' || $st === 'DU_KHACH' || $seatsLeft <= 0));
                            $isLocked     = ($isCancelled || $isCompleted || $isOngoing);

                            $statusKey = 'open';
                            if ($isCancelled) $statusKey = 'cancelled';
                            elseif ($isCompleted) $statusKey = 'completed';
                            elseif ($isOngoing) $statusKey = 'ongoing';
                            elseif ($isFull) $statusKey = 'full';

                            $searchInfo = strtolower('#' . $item['malichtrinh'] . ' ' . $item['matour'] . ' ' . $item['tentour']);
                            ?>
                            <tr class="assignment-row"
                                data-schedule-id="<?= htmlspecialchars($item['malichtrinh'], ENT_QUOTES, 'UTF-8') ?>"
                                data-assigned="<?= $hasGuide ? 'yes' : 'no' ?>"
                                data-assign-status="<?= htmlspecialchars($assignStatus, ENT_QUOTES, 'UTF-8') ?>"
                                data-status-key="<?= $statusKey ?>"
                                data-search-info="<?= htmlspecialchars($searchInfo, ENT_QUOTES, 'UTF-8') ?>">

                                <td class="ps-4">
                                    <span class="code-badge">#<?= htmlspecialchars($item['malichtrinh'], ENT_QUOTES, 'UTF-8') ?></span>
                                </td>

                                <td>
                                    <div class="fw-bold text-dark text-truncate" style="max-width: 320px;" title="<?= htmlspecialchars($item['tentour'], ENT_QUOTES, 'UTF-8') ?>">
                                        <?= htmlspecialchars($item['tentour'], ENT_QUOTES, 'UTF-8') ?>
                                    </div>
                                    <div class="d-flex align-items-center gap-2 mt-1">
                                        <span class="text-muted small"><i class="fas fa-barcode me-1"></i><?= htmlspecialchars($item['matour'], ENT_QUOTES, 'UTF-8') ?></span>
                                    </div>
                                </td>

                                <td style="white-space: nowrap;">
                                    <div class="fw-bold text-dark" style="font-size: 13px;">
                                        <i class="far fa-calendar-alt text-teal me-1"></i> <?= date('d/m/Y', strtotime($item['ngaydi'])) ?>
                                    </div>
                                    <div class="text-muted mt-1" style="font-size: 12px;">
                                        <i class="fas fa-arrow-right text-muted me-1" style="font-size: 10px;"></i> <?= date('d/m/Y', strtotime($item['ngayve'])) ?>
                                    </div>
                                </td>

                                <td style="white-space: nowrap;">
                                    <?php
                                    if ($isCancelled) {
                                        echo '<span class="status-pill status-canceled">Đã hủy</span>';
                                    } elseif ($isCompleted) {
                                        echo '<span class="status-pill status-closed">Hoàn thành</span>';
                                    } elseif ($isOngoing) {
                                        echo '<span class="status-pill status-ongoing">Đang diễn ra</span>';
                                    } elseif ($isFull) {
                                        echo '<span class="status-pill status-full">Đủ khách</span>';
                                    } else {
                                        echo '<span class="status-pill status-open">Còn chỗ</span>';
                                    }
                                    ?>
                                </td>

                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="guide-avatar-circle">
                                            <i class="fas fa-user-tie <?= $hasGuide ? ($isLocked ? 'text-secondary' : 'text-teal') : 'text-muted' ?>"></i>
                                        </div>
                                        <select class="form-select form-select-sm guide-dropdown <?= $isLocked ? 'locked-select' : '' ?>"
                                            id="guide-select-<?= htmlspecialchars($item['malichtrinh'], ENT_QUOTES, 'UTF-8') ?>"
                                            data-original="<?= htmlspecialchars($item['mahuongdanvien'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                                            <?= $isLocked ? 'disabled title="Không thể thay đổi HDV cho đợt tour đã hoàn thành hoặc đang diễn ra"' : '' ?>
                                            onchange="markRowDirty('<?= htmlspecialchars($item['malichtrinh'], ENT_QUOTES, 'UTF-8') ?>', this)">
                                            <option value="">-- Chưa phân công --</option>
                                            <?php foreach ($guides as $g): ?>
                                                <option value="<?= htmlspecialchars($g['mahdv'], ENT_QUOTES, 'UTF-8') ?>" <?= ($item['mahuongdanvien'] == $g['mahdv']) ? 'selected' : '' ?>>
                                                    <?= htmlspecialchars($g['hoten'], ENT_QUOTES, 'UTF-8') ?> (<?= htmlspecialchars($g['sodienthoai'] ?? 'N/A', ENT_QUOTES, 'UTF-8') ?>)
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>

                                    <div class="assign-status-wrap mt-2" id="assign-status-<?= htmlspecialchars($item['malichtrinh'], ENT_QUOTES, 'UTF-8') ?>">
                                        <?php if ($assignStatus === 'DA_DONG_Y'): ?>
                                            <span class="assign-badge assign-accepted">
                                                <i class="fas fa-check-circle"></i> Đã xác nhận
                                            </span>
                                        <?php elseif ($assignStatus === 'TU_CHOI'): ?>
                                            <span class="assign-badge assign-rejected">
                                                <i class="fas fa-times-circle"></i> Đã từ chối
                                            </span>
                                            <?php if ($rejectReason !== ''): ?>
                                                <div class="assign-reject-reason">
                                                    <i class="fas fa-comment-dots me-1"></i>Lý do: <?= htmlspecialchars($rejectReason, ENT_QUOTES, 'UTF-8') ?>
                                                </div>
                                            <?php endif; ?>
                                        <?php elseif ($assignStatus === 'CHO_XAC_NHAN'): ?>
                                            <span class="assign-badge assign-pending">
                                                <i class="far fa-clock"></i> Chờ xác nhận
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                </td>

                                <td class="text-center pe-4">
                                    <?php if ($isLocked): ?>
                                        <span class="badge-locked" title="Đợt tour đã kết thúc hoặc đang diễn ra, không thể thay đổi HDV">
                                            <i class="fas fa-lock me-1"></i> Đã khóa
                                        </span>
                                    <?php else: ?>
                                        <button type="button" class="btn-action-save" id="btn-save-<?= htmlspecialchars($item['malichtrinh'], ENT_QUOTES, 'UTF-8') ?>" onclick="saveAssignment('<?= htmlspecialchars($item['malichtrinh'], ENT_QUOTES, 'UTF-8') ?>', this)">
                                            <i class="fas fa-check me-1"></i> Lưu
                                        </button>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>

                        <tr id="emptyFilterRow" style="display: none;">
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="fas fa-search fa-2x mb-2 text-secondary opacity-50"></i><br>
                                <div class="fw-semibold mb-2">Không tìm thấy đợt khởi hành nào phù hợp với bộ lọc!</div>
                                <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3" onclick="resetAllFilters()">
                                    <i class="fas fa-rotate-left me-1"></i> Xóa bộ lọc &amp; Xem lại tất cả
                                </button>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
    .text-teal {
        color: #0d9488 !important;
    }

    .btn-save-all {
        background: #0d9488;
        color: #ffffff;
        border: none;
        border-radius: 50px;
        padding: 10px 22px;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        box-shadow: 0 4px 12px rgba(13, 148, 136, 0.25);
        transition: 0.2s;
    }

    .btn-save-all:hover {
        background: #0f766e;
        transform: translateY(-1px);
    }

    .btn-pill-tab {
        border: none;
        background: #ffffff;
        color: #475569;
        font-size: 13.5px;
        font-weight: 600;
        padding: 9px 18px;
        border-radius: 50px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        display: inline-flex;
        align-items: center;
        gap: 6px;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .btn-pill-tab:hover {
        background: #f8fafc;
        color: #0f172a;
    }

    .btn-pill-tab.active {
        background: #ccfbf1;
        color: #0f766e;
        box-shadow: 0 2px 6px rgba(13, 148, 136, 0.15);
    }

    .badge-pill {
        font-size: 11px;
        font-weight: 700;
        background: #f1f5f9;
        color: #475569;
        padding: 2px 8px;
        border-radius: 20px;
    }

    .btn-pill-tab.active .badge-pill {
        background: #0d9488;
        color: #ffffff;
    }

    .custom-select-pill {
        border-radius: 50px;
        border: 1px solid #e2e8f0;
        font-size: 13px;
        font-weight: 500;
        padding: 8px 16px;
        color: #334155;
        background-color: #f8fafc;
        max-width: 230px;
        cursor: pointer;
    }

    .custom-select-pill:focus {
        border-color: #0d9488;
        box-shadow: none;
    }

    .search-input-wrap {
        position: relative;
        width: 100%;
    }

    .search-icon {
        position: absolute;
        left: 16px;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
        font-size: 14px;
    }

    .search-input-pill {
        width: 100%;
        border-radius: 50px;
        border: 1px solid #e2e8f0;
        background: #f8fafc;
        padding: 9px 40px 9px 42px;
        font-size: 13px;
        color: #1e293b;
        outline: none;
        transition: 0.2s;
    }

    .search-input-pill:focus {
        border-color: #0d9488;
        background: #ffffff;
        box-shadow: 0 0 0 3px rgba(13, 148, 136, 0.1);
    }

    .btn-clear-search {
        position: absolute;
        right: 12px;
        top: 50%;
        transform: translateY(-50%);
        width: 24px;
        height: 24px;
        border-radius: 50%;
        border: none;
        background: #e2e8f0;
        color: #475569;
        font-size: 11px;
        display: none;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: 0.2s;
    }

    .btn-clear-search:hover {
        background: #cbd5e1;
        color: #0f172a;
    }

    .modern-admin-table thead tr th {
        background: #fafafa;
        color: #64748b;
        font-size: 11.5px;
        font-weight: 700;
        letter-spacing: 0.5px;
        padding: 14px 16px;
        border-bottom: 1px solid #f1f5f9;
    }

    .modern-admin-table tbody tr {
        border-bottom: 1px solid #f8fafc;
        transition: background 0.15s;
    }

    .modern-admin-table tbody tr:hover {
        background-color: #f8fafc;
    }

    .modern-admin-table td {
        padding: 14px 16px;
    }

    .code-badge {
        font-weight: 800;
        color: #0d9488;
        font-size: 13.5px;
        letter-spacing: 0.2px;
    }

    .status-pill {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 50px;
        font-size: 11.5px;
        font-weight: 700;
    }

    .status-open {
        background: #ecfdf5;
        color: #059669;
        border: 1px solid #a7f3d0;
    }

    .status-ongoing {
        background: #e0f2fe;
        color: #0369a1;
        border: 1px solid #bae6fd;
    }

    .status-full {
        background: #fff7ed;
        color: #c2410c;
        border: 1px solid #fed7aa;
    }

    .status-canceled {
        background: #fef2f2;
        color: #dc2626;
        border: 1px solid #fecaca;
    }

    .status-closed {
        background: #f1f5f9;
        color: #64748b;
        border: 1px solid #e2e8f0;
    }

    .guide-avatar-circle {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: #f1f5f9;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .guide-dropdown {
        border-radius: 10px;
        border: 1px solid #cbd5e1;
        font-size: 13px;
        padding: 6px 12px;
        color: #1e293b;
        background-color: #fff;
        transition: 0.2s;
    }

    .guide-dropdown.locked-select {
        background-color: #f1f5f9 !important;
        color: #64748b !important;
        border-color: #e2e8f0 !important;
        cursor: not-allowed;
        opacity: 0.85;
    }

    .guide-dropdown.is-dirty {
        border: 1.5px solid #0d9488 !important;
        background-color: #f0fdfa !important;
    }

    .guide-dropdown:focus {
        border-color: #0d9488;
        box-shadow: none;
    }

    .assign-status-wrap {
        padding-left: 40px;
    }

    .assign-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 3px 10px;
        border-radius: 50px;
        font-size: 11px;
        font-weight: 700;
    }

    .assign-accepted {
        background: #ecfdf5;
        color: #059669;
        border: 1px solid #a7f3d0;
    }

    .assign-pending {
        background: #fffbeb;
        color: #b45309;
        border: 1px solid #fde68a;
    }

    .assign-rejected {
        background: #fef2f2;
        color: #dc2626;
        border: 1px solid #fecaca;
    }

    .assign-reject-reason {
        margin-top: 4px;
        font-size: 11.5px;
        color: #b91c1c;
        background: #fff5f5;
        border: 1px solid #fecaca;
        border-radius: 8px;
        padding: 4px 9px;
        display: inline-block;
    }

    .btn-action-save {
        background: #0d9488;
        color: #ffffff;
        border: none;
        border-radius: 8px;
        padding: 7px 16px;
        font-size: 12.5px;
        font-weight: 700;
        cursor: pointer;
        transition: 0.2s;
        box-shadow: 0 2px 4px rgba(13, 148, 136, 0.2);
    }

    .btn-action-save:hover {
        background: #0f766e;
        transform: translateY(-1px);
    }

    .badge-locked {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        background: #f1f5f9;
        color: #64748b;
        border: 1px solid #e2e8f0;
        padding: 6px 12px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 700;
        cursor: not-allowed;
    }
</style>

<script>
    const assignmentCsrfToken = <?= json_encode($csrfToken) ?>;
    let currentTab = 'ALL';

    function filterByTab(tabName, btn) {
        currentTab = tabName;
        document.querySelectorAll('.btn-pill-tab').forEach(b => b.classList.remove('active'));
        if (btn) btn.classList.add('active');
        filterAssignments();
    }

    function handleSearchTyping(inputEl) {
        const clearBtn = document.getElementById('btnClearSearch');
        if (clearBtn) {
            clearBtn.style.display = inputEl.value.trim().length > 0 ? 'flex' : 'none';
        }
        filterAssignments();
    }

    function clearSearchInput() {
        const inputEl = document.getElementById('filterInput');
        const clearBtn = document.getElementById('btnClearSearch');
        if (inputEl) {
            inputEl.value = '';
            inputEl.focus();
        }
        if (clearBtn) clearBtn.style.display = 'none';
        filterAssignments();
    }

    function resetAllFilters() {
        currentTab = 'ALL';
        document.querySelectorAll('.btn-pill-tab').forEach(b => {
            b.classList.toggle('active', b.getAttribute('data-tab') === 'ALL');
        });
        document.getElementById('statusFilterSelect').value = '';
        clearSearchInput();
    }

    function filterAssignments() {
        const searchText = document.getElementById("filterInput").value.toLowerCase().trim();
        const statusFilter = document.getElementById("statusFilterSelect").value;
        const rows = document.querySelectorAll(".assignment-row");
        let visibleCount = 0;

        rows.forEach(row => {
            const isAssigned = row.getAttribute('data-assigned') === 'yes';
            const assignStatus = row.getAttribute('data-assign-status') || 'NONE';
            const rowStatus = row.getAttribute('data-status-key') || '';
            const tourInfo = row.getAttribute('data-search-info') || '';

            const selectEl = row.querySelector('.guide-dropdown');
            const selectedGuideText = (selectEl && selectEl.value !== '') ?
                selectEl.options[selectEl.selectedIndex].text.toLowerCase() :
                '';
            const searchableText = tourInfo + ' ' + selectedGuideText;

            let show = true;

            if (currentTab === 'UNASSIGNED' && isAssigned) show = false;
            if (currentTab === 'ASSIGNED' && !isAssigned) show = false;
            if (currentTab === 'PENDING_CONFIRM' && (!isAssigned || assignStatus !== 'CHO_XAC_NHAN')) show = false;
            if (currentTab === 'ACCEPTED' && (!isAssigned || assignStatus !== 'DA_DONG_Y')) show = false;
            if (currentTab === 'REJECTED' && (!isAssigned || assignStatus !== 'TU_CHOI')) show = false;

            if (statusFilter !== '' && rowStatus !== statusFilter) show = false;
            if (searchText !== '' && !searchableText.includes(searchText)) show = false;

            row.style.display = show ? "" : "none";
            if (show) visibleCount++;
        });

        const emptyRow = document.getElementById('emptyFilterRow');
        if (emptyRow) {
            emptyRow.style.display = (visibleCount === 0) ? "" : "none";
        }
    }

    function recalculateAssignmentCounts() {
        let unassigned = 0,
            assigned = 0,
            pendingConfirm = 0,
            accepted = 0,
            rejected = 0;
        document.querySelectorAll('.assignment-row').forEach(row => {
            const isAssigned = row.getAttribute('data-assigned') === 'yes';
            const as = row.getAttribute('data-assign-status') || 'NONE';
            if (!isAssigned) {
                unassigned++;
            } else {
                assigned++;
                if (as === 'DA_DONG_Y') accepted++;
                else if (as === 'TU_CHOI') rejected++;
                else pendingConfirm++;
            }
        });
        document.getElementById('countUnassigned').textContent = unassigned;
        document.getElementById('countAssigned').textContent = assigned;
        document.getElementById('countPendingConfirm').textContent = pendingConfirm;
        document.getElementById('countAccepted').textContent = accepted;
        document.getElementById('countRejected').textContent = rejected;
    }

    function renderAssignBadge(scheduleId, assignStatus, reason) {
        const wrap = document.getElementById('assign-status-' + scheduleId);
        if (!wrap) return;
        if (assignStatus === 'DA_DONG_Y') {
            wrap.innerHTML = '<span class="assign-badge assign-accepted"><i class="fas fa-check-circle"></i> Đã xác nhận</span>';
        } else if (assignStatus === 'TU_CHOI') {
            let html = '<span class="assign-badge assign-rejected"><i class="fas fa-times-circle"></i> Đã từ chối</span>';
            if (reason) {
                const div = document.createElement('div');
                div.className = 'assign-reject-reason';
                div.textContent = 'Lý do: ' + reason;
                wrap.innerHTML = html;
                wrap.appendChild(div);
                return;
            }
            wrap.innerHTML = html;
        } else if (assignStatus === 'CHO_XAC_NHAN') {
            wrap.innerHTML = '<span class="assign-badge assign-pending"><i class="far fa-clock"></i> Chờ xác nhận</span>';
        } else {
            wrap.innerHTML = '';
        }
    }

    function markRowDirty(scheduleId, selectEl) {
        if (selectEl.disabled) return;
        const row = selectEl.closest('.assignment-row');
        const orig = selectEl.getAttribute('data-original') || '';

        if (selectEl.value !== orig) {
            selectEl.classList.add('is-dirty');
            if (row) row.setAttribute('data-dirty', 'yes');
        } else {
            selectEl.classList.remove('is-dirty');
            if (row) row.removeAttribute('data-dirty');
        }
    }

    function saveAssignment(scheduleId, btn, silent = false) {
        const select = document.getElementById('guide-select-' + scheduleId);
        if (!select || select.disabled) return Promise.resolve(false);

        const guideId = select.value;
        const originalHtml = btn.innerHTML;

        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';

        const formData = new FormData();
        formData.append('csrf_token', assignmentCsrfToken);
        formData.append('malichtrinh', scheduleId);
        formData.append('mahuongdanvien', guideId);

        return fetch('/admin/schedules/update-guide', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                btn.disabled = false;
                btn.innerHTML = originalHtml;

                if (data.status === 'success') {
                    const row = btn.closest('.assignment-row');
                    const newStatus = data.assign_status || (guideId ? 'CHO_XAC_NHAN' : 'NONE');
                    if (row) {
                        row.setAttribute('data-assigned', guideId ? 'yes' : 'no');
                        row.setAttribute('data-assign-status', newStatus);
                        row.removeAttribute('data-dirty');
                    }
                    select.setAttribute('data-original', guideId);
                    select.classList.remove('is-dirty');

                    renderAssignBadge(scheduleId, newStatus, data.reason || '');
                    recalculateAssignmentCounts();
                    filterAssignments();

                    if (!silent) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Đã lưu!',
                            text: 'Cập nhật phân công đợt #' + scheduleId + ' thành công',
                            timer: 1500,
                            showConfirmButton: false,
                            borderRadius: '16px'
                        });
                    }
                    return true;
                } else {
                    if (!silent) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Thất bại',
                            text: data.message || 'Không thể cập nhật phân công',
                            borderRadius: '16px'
                        });
                    }
                    return false;
                }
            })
            .catch(() => {
                btn.disabled = false;
                btn.innerHTML = originalHtml;
                if (!silent) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Lỗi',
                        text: 'Mất kết nối với máy chủ!',
                        borderRadius: '16px'
                    });
                }
                return false;
            });
    }

    async function saveAllAssignments() {
        const dirtyRows = document.querySelectorAll('.assignment-row[data-dirty="yes"]');
        if (dirtyRows.length === 0) {
            Swal.fire({
                icon: 'info',
                title: 'Chưa có thay đổi',
                text: 'Bạn chưa thay đổi hướng dẫn viên nào trên bảng.',
                confirmButtonColor: '#0d9488',
                borderRadius: '16px'
            });
            return;
        }

        const btnSaveAll = document.getElementById('btnSaveAll');
        btnSaveAll.disabled = true;
        btnSaveAll.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Đang lưu...';

        let successCount = 0;
        for (const row of dirtyRows) {
            const schId = row.getAttribute('data-schedule-id');
            const rowBtn = document.getElementById('btn-save-' + schId);
            const ok = await saveAssignment(schId, rowBtn, true);
            if (ok) successCount++;
        }

        btnSaveAll.disabled = false;
        btnSaveAll.innerHTML = '<i class="fas fa-save me-1"></i> Lưu tất cả thay đổi';

        Swal.fire({
            icon: 'success',
            title: 'Hoàn tất!',
            text: `Đã lưu thành công ${successCount}/${dirtyRows.length} đợt phân công.`,
            confirmButtonColor: '#0d9488',
            borderRadius: '16px'
        }).then(() => {
            window.location.reload();
        });
    }
</script>