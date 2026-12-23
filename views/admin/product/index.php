<h2>Quản lý sản phẩm</h2>

<p>Số lượng sản phẩm: <?= count($products) ?></p>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger">
        <?= htmlspecialchars($error) ?>
    </div>
<?php endif; ?>

<table border="1" cellpadding="8" cellspacing="0" width="100%">
    <thead>
        <tr>
            <th>ID</th>
            <th>Tên sản phẩm</th>
            <th>Giá</th>
            <th>Số lượng</th>
            <th>Trạng thái</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($products as $item): ?>
            <tr>
                <td><?= $item->id ?></td>
                <td><?= htmlspecialchars($item->name) ?></td>
                <td><?= number_format($item->price, 0, ',', '.') ?> đ</td>
                <td><?= $item->quantity ?></td>
                <td><?= $item->status == 1 ? 'Hiển thị' : 'Ẩn' ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
