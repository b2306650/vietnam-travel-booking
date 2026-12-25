<div class="row g-4">
    <div class="col-lg-4">
        <section class="bg-white border rounded-3 p-4 shadow-sm">
            <h3 class="h5 fw-bold mb-2">Thêm ảnh tham chiếu</h3>
            <p class="small text-muted">Ảnh và nhãn được dùng làm ví dụ khi AI so sánh địa danh.</p>
            <?php if (($_GET['saved'] ?? '') === '1'): ?><div class="alert alert-success">Đã thêm ảnh mẫu.</div><?php endif; ?>
            <?php if (($_GET['deleted'] ?? '') === '1'): ?><div class="alert alert-success">Đã xóa ảnh mẫu.</div><?php endif; ?>
            <?php if (($_GET['error'] ?? '') === 'invalid'): ?><div class="alert alert-warning">Vui lòng nhập nhãn và chọn ảnh JPG, PNG hoặc WebP không quá 5 MB.</div><?php endif; ?>

            <form action="/admin/ai-samples/store" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token ?? '', ENT_QUOTES, 'UTF-8') ?>">
                <div class="mb-3">
                    <label class="form-label fw-semibold" for="sample-label">Địa danh / nhãn</label>
                    <input class="form-control" id="sample-label" name="label" maxlength="150" required placeholder="Ví dụ: Vịnh Hạ Long">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold" for="sample-image">Ảnh mẫu</label>
                    <input class="form-control" id="sample-image" type="file" name="sample_image" accept="image/jpeg,image/png,image/gif,image/webp" required>
                </div>
                <button class="btn btn-success fw-bold" type="submit" style="background: #0d9488; border: none;"><i class="fas fa-upload me-1"></i> Thêm ảnh</button>
            </form>
        </section>
    </div>

    <div class="col-lg-8">
        <section class="bg-white border rounded-3 p-4 shadow-sm">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h3 class="h5 fw-bold mb-0">Ảnh tham chiếu hiện có</h3>
                <span class="small text-muted"><?= count($samples ?? []) ?> ảnh</span>
            </div>

            <?php if (!empty($samples)): ?>
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Ảnh</th>
                                <th>Nhãn địa danh</th>
                                <th>Ngày thêm</th>
                                <th class="text-end">Hành động</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($samples as $sample):
                                $sampleId  = $sample['id'] ?? $sample['matimkiem'] ?? $sample['MaTimKiem'] ?? '';
                                $imageUrl  = $sample['image_url'] ?? $sample['duongdananhtailen'] ?? $sample['DuongDanAnhTaiLen'] ?? '';
                                $label     = $sample['label'] ?? $sample['diemdennhandien'] ?? $sample['DiemDenNhanDien'] ?? '';
                                $createdAt = $sample['created_at'] ?? $sample['ngaytimkiem'] ?? $sample['NgayTimKiem'] ?? date('Y-m-d H:i:s');
                            ?>
                                <tr>
                                    <td>
                                        <img src="<?= htmlspecialchars($imageUrl, ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?>" style="width:84px;height:60px;object-fit:cover;border-radius:8px; border:1px solid #e2e8f0;">
                                    </td>
                                    <td class="fw-semibold text-dark"><?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?></td>
                                    <td class="small text-muted"><?= date('d/m/Y H:i', strtotime($createdAt)) ?></td>
                                    <td class="text-end">
                                        <form action="/admin/ai-samples/delete/<?= htmlspecialchars($sampleId, ENT_QUOTES, 'UTF-8') ?>" method="POST" onsubmit="return confirm('Bạn có chắc muốn xóa ảnh tham chiếu này?')">
                                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token ?? '', ENT_QUOTES, 'UTF-8') ?>">
                                            <button class="btn btn-sm btn-outline-danger rounded-pill px-3" type="submit" aria-label="Xóa">
                                                <i class="fas fa-trash me-1"></i> Xóa
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p class="text-muted mb-0">Chưa có ảnh tham chiếu nào trong hệ thống.</p>
            <?php endif; ?>
        </section>
    </div>
</div>