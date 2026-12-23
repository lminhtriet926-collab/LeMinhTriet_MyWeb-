<?php
$currentPage = $_GET['page'] ?? 'dashboard';
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'Trang quản trị') ?> - MyShop Admin</title>
    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
</head>

<body class="bg-light d-flex flex-column min-vh-100">

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm mb-4">
        <div class="container">
            <a class="navbar-brand fw-bold" href="<?= BASE_URL ?>/admin/index.php">
                <i class="bi bi-shop me-1"></i> MyShop Admin
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNavbar">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="adminNavbar">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link <?= $currentPage === 'dashboard' ? 'active fw-semibold' : '' ?>"
                            href="<?= BASE_URL ?>/admin/index.php?page=dashboard">
                            <i class="bi bi-speedometer2 me-1"></i> Tổng quan
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $currentPage === 'category' ? 'active fw-semibold' : '' ?>"
                            href="<?= BASE_URL ?>/admin/index.php?page=category">
                            <i class="bi bi-tags me-1"></i> Danh mục
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $currentPage === 'brand' ? 'active fw-semibold' : '' ?>"
                            href="<?= BASE_URL ?>/admin/index.php?page=brand">
                            <i class="bi bi-award me-1"></i> Thương hiệu
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $currentPage === 'product' ? 'active fw-semibold' : '' ?>"
                            href="<?= BASE_URL ?>/admin/index.php?page=product">
                            <i class="bi bi-box-seam me-1"></i> Sản phẩm
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $currentPage === 'user' ? 'active fw-semibold' : '' ?>"
                            href="<?= BASE_URL ?>/admin/index.php?page=user">
                            <i class="bi bi-people me-1"></i> Người dùng
                        </a>
                    </li>
                </ul>
                <div class="d-flex">
                    <a href="<?= BASE_URL ?>/index.php" class="btn btn-outline-light btn-sm">
                        <i class="bi bi-box-arrow-up-right me-1"></i> Xem trang khách
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <main class="container flex-grow-1 mb-5">