<?php
require_once PROJECT_ROOT . "/dao/BrandDAO.php";

class BrandController
{
    public function index(): void
    {
        $title = "Quản lý thương hiệu";
        $brands = [];
        $error = "";

        try {
            $brandDAO = new BrandDAO();
            $brands = $brandDAO->getAll();
        } catch (Exception $e) {
            $error = "Lỗi tải dữ liệu thương hiệu: " . $e->getMessage();
        }

        ob_start();
        require PROJECT_ROOT . "/views/admin/brand/index.php";

        $content = ob_get_clean();
        require PROJECT_ROOT . "/views/admin/layouts/main.php";
    }
    public function create()
    {
        $title = "Thêm danh mục";
        // Bắt đầu lưu nội dung vào bộ đệm
        ob_start();
        // Nhúng View chứa Form thêm danh mục
        require PROJECT_ROOT . "/views/admin/brand/create.php";
        // Lấy nội dung và kết thúc bộ đệm
        $content = ob_get_clean();
        // Nhúng Layout chung của Admin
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

        $title = "Thêm thương hiệu";
        $error = "";

        // Tiếp nhận dữ liệu từ Form
        $name = trim($_POST["name"] ?? "");
        $slug = trim($_POST["slug"] ?? "");
        $description = trim($_POST["description"] ?? "");
        $status = (int)($_POST["status"] ?? 1);

        // Kiểm tra dữ liệu đầu vào
        if ($name === "") {
            $error = "Tên thương hiệu không được để trống.";
        } elseif (mb_strlen($name) > 100 || mb_strlen($slug) > 150) {
            $error = "Tên thương hiệu hoặc Slug vượt quá độ dài cho phép.";
        } elseif (!in_array($status, [0, 1], true)) {
            $error = "Trạng thái không hợp lệ.";
        } else {
            try {
                // Khởi tạo đối tượng Brand
                $brand = new Brand($name);
                $brand->slug = $slug !== "" ? $slug : null;
                $brand->description = $description;
                $brand->status = $status;

                // Thêm dữ liệu vào cơ sở dữ liệu
                $brandDAO = new BrandDAO();

                if ($brandDAO->insert($brand)) {
                    // Chuyển hướng về trang danh sách
                    header("Location: index.php?page=brand");
                    exit;
                }

                $error = "Thêm thương hiệu không thành công.";
            } catch (PDOException $e) {
                $error = "Không thể thêm thương hiệu.";
            }
        }

        // Hiển thị lại Form nếu có lỗi
        ob_start();
        require PROJECT_ROOT . "/views/admin/brand/create.php";
        $content = ob_get_clean();
        require PROJECT_ROOT . "/views/admin/layouts/main.php";
    }
}
