<h2>Thêm người dùng</h2>
<?php if (!empty($error)): ?>
    <div class="alert alert-danger">
        <?= htmlspecialchars($error) ?>
    </div>
<?php endif; ?>

<form method="POST" action="index.php?page=user&action=store">
    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label">Họ tên <span class="text-danger">*</span></label>
            <input type="text" name="fullname" class="form-control" required>
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Username <span class="text-danger">*</span></label>
            <input type="text" name="username" class="form-control" required>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label">Email <span class="text-danger">*</span></label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Mật khẩu <span class="text-danger">*</span></label>
            <input type="password" name="password" class="form-control" required>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label">Vai trò</label>
            <select name="role" class="form-select">
                <option value="customer">Customer</option>
                <option value="staff">Staff</option>
                <option value="admin">Admin</option>
            </select>
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Trạng thái</label>
            <select name="status" class="form-select">
                <option value="1">Hoạt động</option>
                <option value="0">Khóa</option>
            </select>
        </div>
    </div>

    <button type="submit" class="btn btn-primary">
        Lưu dữ liệu
    </button>
    <a href="index.php?page=user" class="btn btn-secondary">
        Quay lại
    </a>
</form>
