<?php
require_once PROJECT_ROOT . "/dao/UserDAO.php";

class UserController
{
    public function index(): void
    {
        $title = "Quản lý người dùng";
        $users = [];
        $error = "";

        try {
            $userDAO = new UserDAO();
            $users = $userDAO->getAll();
        } catch (Exception $e) {
            $error = "Lỗi tải dữ liệu người dùng: " . $e->getMessage();
        }

        ob_start();
        require PROJECT_ROOT . "/views/admin/user/index.php";
        $content = ob_get_clean();
        require PROJECT_ROOT . "/views/admin/layouts/main.php";
    }
        public function create(): void
    {
        $title = "Thêm người dùng";
        $error = "";

        ob_start();
        require PROJECT_ROOT . "/views/admin/user/create.php";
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

        $title = "Thêm người dùng";
        $error = "";

        // Tiếp nhận dữ liệu từ Form
        $fullname = trim($_POST["fullname"] ?? "");
        $username = trim($_POST["username"] ?? "");
        $email = trim($_POST["email"] ?? "");
        $password = $_POST["password"] ?? "";
        $phone = trim($_POST["phone"] ?? "");
        $address = trim($_POST["address"] ?? "");
        $role = trim($_POST["role"] ?? "customer");
        $status = (int)($_POST["status"] ?? 1);

        // Kiểm tra dữ liệu đầu vào
        if ($fullname === "" || $username === "" || $email === "" || $password === "") {
            $error = "Vui lòng nhập đầy đủ Họ tên, Username, Email và Mật khẩu.";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = "Địa chỉ Email không hợp lệ.";
        } elseif (!in_array($role, ["admin", "staff", "customer"], true)) {
            $error = "Vai trò không hợp lệ.";
        } elseif (!in_array($status, [0, 1], true)) {
            $error = "Trạng thái không hợp lệ.";
        } else {
            try {
                // Khởi tạo đối tượng User (UserDAO->insert sẽ tự động mã hóa password_hash)
                $user = new User($fullname, $username, $email, $password);
                $user->phone = $phone !== "" ? $phone : null;
                $user->address = $address !== "" ? $address : null;
                $user->avatar = null;
                $user->role = $role;
                $user->status = $status;

                // Thêm dữ liệu vào cơ sở dữ liệu
                $userDAO = new UserDAO();

                if ($userDAO->insert($user)) {
                    // Chuyển hướng về trang danh sách
                    header("Location: index.php?page=user");
                    exit;
                }

                $error = "Thêm người dùng không thành công.";
            } catch (PDOException $e) {
                $error = "Không thể thêm người dùng (Username hoặc Email đã tồn tại).";
            }
        }

        // Hiển thị lại Form nếu có lỗi
        ob_start();
        require PROJECT_ROOT . "/views/admin/user/create.php";
        $content = ob_get_clean();
        require PROJECT_ROOT . "/views/admin/layouts/main.php";
    }

}
