<?php
require_once PROJECT_ROOT . "/dao/ProductDAO.php";

class ProductController
{
    public function index(): void
    {
        $title = "Quản lý sản phẩm";
        $products = [];
        $error = "";

        try {
            $productDAO = new ProductDAO();
            $products = $productDAO->getAll();
        } catch (Exception $e) {
            $error = "Lỗi tải dữ liệu sản phẩm: " . $e->getMessage();
        }

        ob_start();
        require PROJECT_ROOT . "/views/admin/product/index.php";
        $content = ob_get_clean();
        require PROJECT_ROOT . "/views/admin/layouts/main.php";
    }
}
