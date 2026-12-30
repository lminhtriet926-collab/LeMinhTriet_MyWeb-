
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">
            <i class="bi bi-box-seam text-primary me-2"></i>Quản lý sản phẩm
        </h3>
        <span class="text-muted small">Tổng cộng: <strong><?= count($products) ?></strong> sản phẩm</span>
    </div>
    <a href="<?= BASE_URL ?>/admin/index.php?page=product&action=create" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> Thêm sản phẩm
    </a>
</div>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i><?= htmlspecialchars($error) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4" style="width: 70px;">ID</th>
                        <th>Tên sản phẩm</th>
                        <th class="text-end">Giá bán</th>
                        <th class="text-center">Số lượng</th>
                        <th class="text-center">Trạng thái</th>
                        <th class="text-center" style="width: 120px;">Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($products)): ?>
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">
                                Chưa có dữ liệu sản phẩm nào.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($products as $item): ?>
                            <tr>
                                <td class="ps-4 fw-semibold text-muted">#<?= $item->id ?></td>
                                <td class="fw-semibold"><?= htmlspecialchars($item->name) ?></td>
                                <td class="text-end fw-semibold text-danger">
                                    <?= number_format($item->price, 0, ',', '.') ?> đ
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-light text-dark border px-2 py-1">
                                        <?= $item->quantity ?>
                                    </span>
                                </td>
                                <td class="text-center">
                                    <?php if ($item->status == 1): ?>
                                        <span class="badge rounded-pill bg-success-subtle text-success px-3">
                                            Hiển thị
                                        </span>
                                    <?php else: ?>
                                        <span class="badge rounded-pill bg-secondary-subtle text-secondary px-3">
                                            Ẩn
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <a href="index.php?page=category&action=edit&id=<?= $item->id ?>" 
                                       class="btn btn-warning btn-sm">
                                        Sửa
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

