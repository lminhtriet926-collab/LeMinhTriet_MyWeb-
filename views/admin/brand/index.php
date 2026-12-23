<h2>Quản lý thương hiệu</h2>

<p>Số lượng thương hiệu: <?= count($brands) ?></p>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger">
        <?= htmlspecialchars($error) ?>
    </div>
<?php endif; ?>

<table border="1" cellpadding="8" cellspacing="0" width="100%">
    <thead>
        <tr>
            <th>ID</th>
            <th>Tên thương hiệu</th>
            <th>Slug</th>
            <th>Trạng thái</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($brands as $item): ?>
            <tr>
                <td><?= $item->id ?></td>
                <td><?= htmlspecialchars($item->name) ?></td>
                <td><?= htmlspecialchars($item->slug ?? '') ?></td>
                <td><?= $item->status == 1 ? 'Hiển thị' : 'Ẩn' ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
