<h2>Quản lý danh mục</h2>

<p>Số lượng danh mục: <?= count($categories) ?></p>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger">
        <?= htmlspecialchars($error) ?>
    </div>
<?php endif; ?>

<table border="1" cellpadding="8" cellspacing="0" width="100%">
    <thead>
        <tr>
            <th>ID</th>
            <th>Tên danh mục</th>
            <th>Slug</th>
            <th>Mô tả</th>
            <th>Trạng thái</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($categories as $item): ?>
            <tr>
                <td><?= $item->id ?></td>
                <td><?= htmlspecialchars($item->name) ?></td>
                <td><?= htmlspecialchars($item->slug ?? '') ?></td>
                <td><?= htmlspecialchars($item->description ?? '') ?></td>
                <td><?= $item->status == 1 ? 'Hiển thị' : 'Ẩn' ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
