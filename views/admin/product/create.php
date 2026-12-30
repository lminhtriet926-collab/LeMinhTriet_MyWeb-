<h2>Thêm sản phẩm</h2>
<?php if (!empty($error)): ?>
    <div class="alert alert-danger">
        <?= htmlspecialchars($error) ?>
    </div>
<?php endif; ?>

<form method="POST" action="index.php?page=product&action=store">
    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label">Tên sản phẩm <span class="text-danger">*</span></label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Mã SKU <span class="text-danger">*</span></label>
            <input type="text" name="sku" class="form-control" required>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label">Danh mục <span class="text-danger">*</span></label>
            <select name="category_id" class="form-select" required>
                <option value="">-- Chọn danh mục --</option>
                <?php if (!empty($categories)): ?>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= $cat->id ?>"><?= htmlspecialchars($cat->name) ?></option>
                    <?php endforeach; ?>
                <?php endif; ?>
            </select>
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Thương hiệu</label>
            <select name="brand_id" class="form-select">
                <option value="">-- Chọn thương hiệu --</option>
                <?php if (!empty($brands)): ?>
                    <?php foreach ($brands as $br): ?>
                        <option value="<?= $br->id ?>"><?= htmlspecialchars($br->name) ?></option>
                    <?php endforeach; ?>
                <?php endif; ?>
            </select>
        </div>
    </div>

  <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label">Giá bán (đ) <span class="text-danger">*</span></label>
            <input type="number" name="price" class="form-control" min="0" step="1000" required>
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Số lượng <span class="text-danger">*</span></label>
            <input type="number" name="quantity" class="form-control" value="0" min="0" required>
        </div>
    </div>

    <div class="row align-items-center mb-3">
        <div class="col-md-6">
            <label class="form-label">Trạng thái</label>
            <select name="status" class="form-select">
                <option value="1">Hiển thị</option>
                <option value="0">Ẩn</option>
            </select>
        </div>
        <div class="col-md-6 mt-4">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="is_featured" id="is_featured" value="1">
                <label class="form-check-label" for="is_featured">
                    Sản phẩm nổi bật
                </label>
            </div>
        </div>
    </div>

    <button type="submit" class="btn btn-primary">
        Lưu dữ liệu
    </button>
    <a href="index.php?page=product" class="btn btn-secondary">
        Quay lại
    </a>
</form>
