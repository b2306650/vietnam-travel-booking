<style>
    .location-card-premium {
        background: rgba(255, 255, 255, 0.7);
        backdrop-filter: blur(15px);
        -webkit-backdrop-filter: blur(15px);
        border-radius: 30px;
        border: 1px solid rgba(255, 255, 255, 0.8);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.03);
        overflow: hidden;
        margin-top: 20px;
    }

    .location-header {
        padding: 35px;
        background: rgba(255, 255, 255, 0.3);
        border-bottom: 1px solid #f1f5f9;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 20px;
    }

    .search-group {
        display: flex;
        gap: 12px;
    }

    .pill-input {
        padding: 12px 20px;
        border-radius: 50px;
        border: 1px solid #e2e8f0;
        background: #fff;
        font-weight: 600;
        color: #475569;
        outline: none;
        transition: 0.3s;
        font-size: 14px;
    }

    .pill-input:focus {
        border-color: #0d9488;
        box-shadow: 0 0 15px rgba(13, 148, 136, 0.1);
    }

    .premium-table {
        width: 100%;
        border-collapse: collapse;
    }

    .premium-table th {
        padding: 20px 25px;
        text-align: left;
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        color: #4e8ee7;
        font-weight: 800;
        background: rgba(248, 250, 252, 0.5);
    }

    .loc-row {
        border-bottom: 1px solid #f1f5f9;
        transition: 0.3s;
    }

    .loc-row:hover {
        background: rgba(13, 148, 136, 0.02);
    }

    .region-tag {
        padding: 5px 12px;
        background: #f1f5f9;
        color: #64748b;
        border-radius: 50px;
        font-size: 12px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .pagination-bar {
        padding: 25px 35px;
        background: rgba(255, 255, 255, 0.3);
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-top: 1px solid #f1f5f9;
    }

    .page-node {
        width: 40px;
        height: 40px;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        background: #fff;
        color: #475569;
        font-weight: 700;
        cursor: pointer;
        transition: 0.3s;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .page-node.active {
        background: #0d9488;
        color: #fff;
        border-color: #0d9488;
        box-shadow: 0 8px 15px rgba(13, 148, 136, 0.2);
    }
</style>

<div class="location-card-premium">
    <div class="location-header">
        <div>
            <h3 style="margin: 0; font-size: 22px; font-weight: 850; color: #1e293b;">Hệ thống địa danh</h3>
            <p style="margin: 5px 0 0; color: #94a3b8; font-size: 14px;">Quản lý dữ liệu vùng miền Việt Nam</p>
        </div>
        <div class="search-group">
            <select id="regionFilter" onchange="handleFilter()" class="pill-input" style="cursor:pointer;">
                <option value="all">Tất cả vùng miền</option>
                <option value="Miền Bắc">Miền Bắc</option>
                <option value="Miền Trung">Miền Trung</option>
                <option value="Miền Nam">Miền Nam</option>
                <option value="Tây Nguyên">Tây Nguyên</option>
            </select>
            <input type="text" id="searchInput" onkeyup="handleFilter()" placeholder="Tìm tên tỉnh thành..." class="pill-input" style="width: 250px;">
        </div>
    </div>

    <?php if (isset($_GET['error'])): ?>
        <div class="alert alert-danger mx-4 mt-3">
            <?= $_GET['error'] === 'linked' ? 'Không thể xóa địa danh đang được tour sử dụng.' : 'Thao tác địa danh không thành công.' ?>
        </div>
    <?php elseif (isset($_GET['success'])): ?>
        <div class="alert alert-success mx-4 mt-3">Đã cập nhật địa danh thành công.</div>
    <?php endif; ?>

    <form action="/admin/locations/store" method="POST" class="d-flex flex-wrap gap-2 p-4">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token ?? '', ENT_QUOTES, 'UTF-8') ?>">
        <input class="pill-input" type="text" name="name" maxlength="255" required placeholder="Tên địa danh">
        <select class="pill-input" name="region" required>
            <option value="">Chọn vùng miền</option>
            <?php foreach (['Miền Bắc', 'Miền Trung', 'Miền Nam', 'Tây Nguyên'] as $region): ?>
                <option value="<?= htmlspecialchars($region, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($region, ENT_QUOTES, 'UTF-8') ?></option>
            <?php endforeach; ?>
        </select>
        <button class="btn btn-success rounded-pill px-4" type="submit">Thêm địa danh</button>
    </form>

    <table class="premium-table" id="locationTable">
        <thead>
            <tr>
                <th style="width: 100px;">MĐD</th>
                <th>Tên địa danh</th>
                <th>Phân loại vùng</th>
                <th>Thống kê</th>
                <th style="text-align: right;">Thao tác</th>
            </tr>
        </thead>
        <tbody id="tableBody">
            <?php foreach ($locations as $loc):
                $count = $loc['total_tours'] ?? 0;
            ?>
                <tr class="loc-row" data-region="<?= htmlspecialchars($loc['region'], ENT_QUOTES, 'UTF-8') ?>">
                    <td style="padding: 25px; font-weight: 800; color: #cbd5e1; font-family: monospace;">VN-<?= htmlspecialchars($loc['id'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td style="padding: 20px 15px;">
                        <div style="display: flex; align-items: center; gap: 15px;">
                            <div style="width: 40px; height: 40px; border-radius: 12px; background: #eef2ff; color: #6366f1; display: flex; align-items: center; justify-content: center; font-size: 14px; font-weight: 800; border: 1px solid #e0e7ff;">
                                <?= htmlspecialchars(strtoupper(substr($loc['name'], 0, 1)), ENT_QUOTES, 'UTF-8') ?>
                            </div>
                            <strong style="font-size: 16px; color: #1e293b;"><?= htmlspecialchars($loc['name'], ENT_QUOTES, 'UTF-8') ?></strong>
                        </div>
                    </td>
                    <td>
                        <span class="region-tag"><i class="fas fa-map-marker-alt" style="opacity:0.5;"></i> <?= htmlspecialchars($loc['region'], ENT_QUOTES, 'UTF-8') ?></span>
                    </td>
                    <td>
                        <div style="display: flex; flex-direction: column;">
                            <strong style="color: #0d9488; font-size: 16px;"><?= number_format($count) ?></strong>
                            <span style="font-size: 10px; color: #94a3b8; font-weight: 800; text-transform: uppercase;">Tour liên quan</span>
                        </div>
                    </td>
                    <td style="padding: 25px; text-align: right;">
                        <form action="/admin/locations/update/<?= rawurlencode($loc['id']) ?>" method="POST" class="d-flex flex-wrap justify-content-end gap-1 mb-2">
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token ?? '', ENT_QUOTES, 'UTF-8') ?>">
                            <input class="form-control form-control-sm" style="max-width: 150px;" name="name" maxlength="255" required value="<?= htmlspecialchars($loc['name'], ENT_QUOTES, 'UTF-8') ?>" aria-label="Tên địa danh">
                            <select class="form-select form-select-sm" style="max-width: 130px;" name="region" required aria-label="Vùng miền">
                                <?php foreach (['Miền Bắc', 'Miền Trung', 'Miền Nam', 'Tây Nguyên'] as $region): ?>
                                    <option value="<?= htmlspecialchars($region, ENT_QUOTES, 'UTF-8') ?>" <?= $loc['region'] === $region ? 'selected' : '' ?>><?= htmlspecialchars($region, ENT_QUOTES, 'UTF-8') ?></option>
                                <?php endforeach; ?>
                            </select>
                            <button class="btn btn-sm btn-outline-primary" type="submit">Lưu</button>
                        </form>
                        <form action="/admin/locations/delete/<?= rawurlencode($loc['id']) ?>" method="POST" onsubmit="return confirm('Xóa địa danh này?')">
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token ?? '', ENT_QUOTES, 'UTF-8') ?>">
                            <button class="btn btn-sm btn-outline-danger" type="submit">Xóa</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="pagination-bar">
        <span id="pageInfo" style="font-size: 14px; color: #64748b; font-weight: 600;"></span>
        <div style="display: flex; gap: 8px;" id="pageBtns"></div>
    </div>
</div>

<script>
    const rowsPerPage = 10;
    let currentPage = 1;
    let filteredRows = [];

    function handleFilter() {
        const regionValue = document.getElementById('regionFilter').value;
        const searchValue = document.getElementById('searchInput').value.toLowerCase();
        const allRows = Array.from(document.querySelectorAll('.loc-row'));

        filteredRows = allRows.filter(row => {
            const provinceName = row.querySelector('strong').innerText.toLowerCase();
            const provinceRegion = row.getAttribute('data-region');

            const matchesRegion = (regionValue === 'all' || provinceRegion === regionValue);
            const matchesSearch = provinceName.includes(searchValue);

            return matchesRegion && matchesSearch;
        });

        currentPage = 1;
        updateDisplay();
    }

    function updateDisplay() {
        const allRows = document.querySelectorAll('.loc-row');

        allRows.forEach(row => row.style.display = "none");

        const total = filteredRows.length;
        const start = (currentPage - 1) * rowsPerPage;
        const end = Math.min(start + rowsPerPage, total);

        for (let i = start; i < end; i++) {
            filteredRows[i].style.display = "";
        }

        const pageInfo = document.getElementById('pageInfo');
        if (total > 0) {
            pageInfo.innerText = `Đang hiện ${start + 1} - ${end} trong tổng số ${total} địa danh`;
        } else {
            pageInfo.innerText = "Không tìm thấy địa danh nào";
        }

        renderPagination(total);
    }

    function renderPagination(totalRows) {
        const pageCount = Math.ceil(totalRows / rowsPerPage);
        const btnContainer = document.getElementById('pageBtns');
        btnContainer.innerHTML = "";

        if (pageCount <= 1) return;

        for (let i = 1; i <= pageCount; i++) {
            const btn = document.createElement('button');
            btn.innerText = i;
            btn.className = `page-node ${i === currentPage ? 'active' : ''}`;
            btn.onclick = () => {
                currentPage = i;
                updateDisplay();
                document.querySelector('.location-header').scrollIntoView({
                    behavior: 'smooth'
                });
            };
            btnContainer.appendChild(btn);
        }
    }

    window.onload = handleFilter;
</script>