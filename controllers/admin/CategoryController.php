<?php
require_once PROJECT_ROOT . "/dao/CategoryDAO.php";
class CategoryController
{
    public function index(): void
    {
        $title = "Quản lý danh mục";
        $categories = [];
        $error = "";
        try {
            $categoryDAO = new CategoryDAO();
            $categories = $categoryDAO->getAll();
        } catch (PDOException $e) {
            $error = "Không thể tải dữ liệu danh mục.";
        }
        ob_start();
        require PROJECT_ROOT . "/views/admin/category/index.php";
        $content = ob_get_clean();
        require PROJECT_ROOT . "/views/admin/layouts/main.php";
    }
    public function create()
    {
        $title = "Thêm danh mục";
        // Bắt đầu lưu nội dung vào bộ đệm
        ob_start();
        // Nhúng View chứa Form thêm danh mục
        require PROJECT_ROOT . "/views/admin/category/create.php";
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
        $title = "Thêm danh mục";
        $error = "";
        // Tiếp nhận dữ liệu từ Form
        $name = trim($_POST["name"] ?? "");
        $slug = trim($_POST["slug"] ?? "");
        $description = trim($_POST["description"] ?? "");
        $status = (int)($_POST["status"] ?? 1);
        // Kiểm tra dữ liệu đầu vào
        if ($name === "") {
            $error = "Tên danh mục không được để trống.";
        } elseif (mb_strlen($name) > 100 || mb_strlen($slug) > 150) {
            $error = "Tên danh mục hoặc Slug vượt quá độ dài cho phép.";
        } elseif (!in_array($status, [0, 1], true)) {
            $error = "Trạng thái không hợp lệ.";
        } else {
            try {
                // Khởi tạo đối tượng Category
                $category = new Category($name);
                $category->slug = $slug !== "" ? $slug : null;
                $category->description = $description;
                $category->status = $status;
                // Thêm dữ liệu vào cơ sở dữ liệu
                $categoryDAO = new CategoryDAO();
                if ($categoryDAO->insert($category)) {
                    // Chuyển hướng về trang danh sách
                    header("Location: index.php?page=category");
                    exit;
                }
                $error = "Thêm danh mục không thành công.";
            } catch (PDOException $e) {
                $error = "Không thể thêm danh mục.";
            }
        }
        // Hiển thị lại Form nếu có lỗi
        ob_start();
        require PROJECT_ROOT . "/views/admin/category/create.php";
        $content = ob_get_clean();
        require PROJECT_ROOT . "/views/admin/layouts/main.php";
    }
         public function edit(): void
    {
        // 1. Tiếp nhận ID thông qua phương thức GET ($_GET)
        $id = (int)($_GET["id"] ?? 0);
        if ($id <= 0) {
            header("Location: index.php?page=category");
            exit;
        }

        // 2. Gọi phương thức getById() của CategoryDAO để lấy thông tin danh mục
        $categoryDAO = new CategoryDAO();
        $category = $categoryDAO->getById($id);

        if (!$category) {
            http_response_code(404);
            echo "Không tìm thấy danh mục.";
            return;
        }

        // 3. Truyền dữ liệu ($category) sang View edit.php
        $title = "Cập nhật danh mục";
        $error = "";

        ob_start();
        require PROJECT_ROOT . "/views/admin/category/edit.php";
        $content = ob_get_clean();
        require PROJECT_ROOT . "/views/admin/layouts/main.php";
    }
        public function update(): void
    {
        // Kiểm tra phương thức HTTP phải là POST
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            http_response_code(405);
            echo "Phương thức không được hỗ trợ.";
            return;
        }

        $title = "Cập nhật danh mục";
        $error = "";

        // 1. Tiếp nhận dữ liệu từ Form bằng phương thức POST
        $id = (int)($_POST["id"] ?? 0);
        $name = trim($_POST["name"] ?? "");
        $slug = trim($_POST["slug"] ?? "");
        $description = trim($_POST["description"] ?? "");
        $status = (int)($_POST["status"] ?? 1);

        // Khởi tạo đối tượng giữ lại dữ liệu đã nhập phòng trường hợp form báo lỗi
        $category = new Category($name);
        $category->id = $id;
        $category->slug = $slug !== "" ? $slug : null;
        $category->description = $description;
        $category->status = $status;

        // 2. Kiểm tra dữ liệu đầu vào
        if ($id <= 0) {
            $error = "ID danh mục không hợp lệ.";
        } elseif ($name === "") {
            $error = "Tên danh mục không được để trống.";
        } elseif (mb_strlen($name) > 100 || mb_strlen($slug) > 150) {
            $error = "Tên danh mục hoặc Slug vượt quá độ dài cho phép.";
        } elseif (!in_array($status, [0, 1], true)) {
            $error = "Trạng thái không hợp lệ.";
        } else {
            // 3 & 4. Gọi update() của CategoryDAO, xử lý ngoại lệ và chuyển hướng
            try {
                $categoryDAO = new CategoryDAO();
                
                // Giữ nguyên giá trị ảnh cũ trong database (do chưa xử lý upload ảnh)
                $oldCategory = $categoryDAO->getById($id);
                $category->image = $oldCategory ? $oldCategory->image : null;

                if ($categoryDAO->update($category)) {
                    // Chuyển hướng về trang danh sách nếu cập nhật thành công
                    header("Location: index.php?page=category");
                    exit;
                }

                $error = "Cập nhật danh mục không thành công.";
            } catch (PDOException $e) {
                $error = "Lỗi cập nhật danh mục: " . $e->getMessage();
            }
        }

        // Hiển thị lại Form kèm thông báo lỗi nếu thất bại
        ob_start();
        require PROJECT_ROOT . "/views/admin/category/edit.php";
        $content = ob_get_clean();
        require PROJECT_ROOT . "/views/admin/layouts/main.php";
    }


}
