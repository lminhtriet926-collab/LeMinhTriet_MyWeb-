
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">
            <i class="bi bi-people text-primary me-2"></i>Quản lý người dùng
        </h3>
        <span class="text-muted small">Tổng cộng: <strong><?= count($users) ?></strong> tài khoản</span>
    </div>
    <a href="<?= BASE_URL ?>/admin/index.php?page=user&action=create" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> Thêm người dùng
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
                        <th>Họ tên</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th class="text-center">Vai trò</th>
                        <th class="text-center">Trạng thái</th>
                        <th class="text-center" style="width: 120px;">Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($users)): ?>
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">
                                Chưa có dữ liệu người dùng nào.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($users as $item): ?>
                            <tr>
                                <td class="ps-4 fw-semibold text-muted">#<?= $item->id ?></td>
                                <td class="fw-semibold"><?= htmlspecialchars($item->fullname) ?></td>
                                <td><code><?= htmlspecialchars($item->username) ?></code></td>
                                <td><?= htmlspecialchars($item->email) ?></td>
                                <td class="text-center">
                                    <?php if ($item->role === 'admin'): ?>
                                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1">
                                            Admin
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle px-2 py-1">
                                            Customer
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <?php if ($item->status == 1): ?>
                                        <span class="badge rounded-pill bg-success-subtle text-success px-3">
                                            Hoạt động
                                        </span>
                                    <?php else: ?>
                                        <span class="badge rounded-pill bg-danger-subtle text-danger px-3">
                                            Khóa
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

