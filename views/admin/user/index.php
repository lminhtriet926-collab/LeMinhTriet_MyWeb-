<h2>Quản lý người dùng</h2>

<p>Số lượng người dùng: <?= count($users) ?></p>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger">
        <?= htmlspecialchars($error) ?>
    </div>
<?php endif; ?>

<table border="1" cellpadding="8" cellspacing="0" width="100%">
    <thead>
        <tr>
            <th>ID</th>
            <th>Họ tên</th>
            <th>Username</th>
            <th>Email</th>
            <th>Vai trò</th>
            <th>Trạng thái</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($users as $item): ?>
            <tr>
                <td><?= $item->id ?></td>
                <td><?= htmlspecialchars($item->fullname) ?></td>
                <td><?= htmlspecialchars($item->username) ?></td>
                <td><?= htmlspecialchars($item->email) ?></td>
                <td><?= htmlspecialchars($item->role) ?></td>
                <td><?= $item->status == 1 ? 'Hoạt động' : 'Khóa' ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
