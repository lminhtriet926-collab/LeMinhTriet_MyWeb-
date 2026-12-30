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
    public function create(): void
    {
        $title = "Thêm sản phẩm";
        $error = "";

        $categoryDAO = new CategoryDAO();
        $brandDAO = new BrandDAO();
        $categories = $categoryDAO->getAll();
        $brands = $brandDAO->getAll();

        ob_start();
        require PROJECT_ROOT . "/views/admin/product/create.php";
        $content = ob_get_clean();
        require PROJECT_ROOT . "/views/admin/layouts/main.php";
    }

        public function store(): void
    {
        // Kiểm tra phương thức HTTP
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            http_response_code(405);
            echo "Phương thức không được hỗ trợ.";
            return;
        }

        $title = "Thêm sản phẩm";
        $error = "";

        // Tiếp nhận dữ liệu từ Form
        $categoryId = (int)($_POST["category_id"] ?? 0);
        $brandId = !empty($_POST["brand_id"]) ? (int)$_POST["brand_id"] : null;
        $sku = trim($_POST["sku"] ?? "");
        $name = trim($_POST["name"] ?? "");
        $slug = trim($_POST["slug"] ?? "");
        $price = (float)($_POST["price"] ?? 0);
        $salePrice = isset($_POST["sale_price"]) && $_POST["sale_price"] !== "" ? (float)$_POST["sale_price"] : null;
        $quantity = (int)($_POST["quantity"] ?? 0);
        $image = trim($_POST["image"] ?? "");
        $description = trim($_POST["description"] ?? "");
        $isFeatured = isset($_POST["is_featured"]) ? 1 : 0;
        $status = (int)($_POST["status"] ?? 1);

        // Kiểm tra dữ liệu đầu vào
        if ($name === "" || $sku === "") {
            $error = "Tên sản phẩm và mã SKU không được để trống.";
        } elseif ($categoryId <= 0) {
            $error = "Vui lòng chọn danh mục sản phẩm.";
        } elseif ($price < 0 || ($salePrice !== null && $salePrice < 0)) {
            $error = "Giá sản phẩm không hợp lệ.";
        } elseif (!in_array($status, [0, 1], true)) {
            $error = "Trạng thái không hợp lệ.";
        } else {
            try {
                // Khởi tạo đối tượng Product đúng 3 tham số: ($categoryId, $name, $price)
                $product = new Product($categoryId, $name, $price);
                $product->brandId = $brandId;
                $product->sku = $sku;
                $product->slug = $slug !== "" ? $slug : null;
                $product->salePrice = $salePrice;
                $product->quantity = $quantity;
                $product->image = $image !== "" ? $image : null;
                $product->description = $description;
                $product->isFeatured = $isFeatured;
                $product->status = $status;

                // Thêm dữ liệu vào cơ sở dữ liệu
                $productDAO = new ProductDAO();

                if ($productDAO->insert($product)) {
                    // Chuyển hướng về trang danh sách
                    header("Location: index.php?page=product");
                    exit;
                }

                $error = "Thêm sản phẩm không thành công.";
            } catch (PDOException $e) {
                $error = "Không thể thêm sản phẩm: " . $e->getMessage();
            }
        }

        // Lấy lại danh sách danh mục và thương hiệu nếu Form bị lỗi
        $categoryDAO = new CategoryDAO();
        $brandDAO = new BrandDAO();
        $categories = $categoryDAO->getAll();
        $brands = $brandDAO->getAll();

        // Hiển thị lại Form nếu có lỗi
        ob_start();
        require PROJECT_ROOT . "/views/admin/product/create.php";
        $content = ob_get_clean();
        require PROJECT_ROOT . "/views/admin/layouts/main.php";
    }
}