
<?php
require_once __DIR__ . "/../config/app.php";

// Nhúng các Controller
require_once PROJECT_ROOT . "/controllers/admin/DashboardController.php";
require_once PROJECT_ROOT . "/controllers/admin/CategoryController.php";
require_once PROJECT_ROOT . "/controllers/admin/BrandController.php";
require_once PROJECT_ROOT . "/controllers/admin/ProductController.php";
require_once PROJECT_ROOT . "/controllers/admin/UserController.php";

$page = $_GET["page"] ?? "dashboard";
$action = $_GET["action"] ?? "index";

switch ($page) {
    case "dashboard":
        $controller = new DashboardController();
        $controller->index();
        break;

    case "category":
        $controller = new CategoryController();

        switch ($action) {
            case "index":

                $controller->index();
                break;
            case "create":
                $controller->create();
                break;

            case "store":
                $controller->store();
                break;
            case "edit":
                $controller->edit();
                break;
            case "update":
                $controller->update();
                break;
            default:
                http_response_code(404);
                echo "Hành động không tồn tại.";
                break;
        }
        break;

    case "brand":
        $controller = new BrandController();

        switch ($action) {
            case "index":
                $controller->index();
                break;
            case "create":
                $controller->create();
                break;

            case "store":
                $controller->store();
                break;
            default:
                http_response_code(404);
                echo "Hành động không tồn tại.";
                break;
        }
        break;

    case "product":
        $controller = new ProductController();

        switch ($action) {
            case "index":
                $controller->index();
                break;
            case "create":
                $controller->create();
                break;

            case "store":
                $controller->store();
                break;
            default:
                http_response_code(404);
                echo "Hành động không tồn tại.";
                break;
        }
        break;

    case "user":
        $controller = new UserController();

        switch ($action) {
            case "index":
                $controller->index();
                break;
            case "create":
                $controller->create();
                break;

            case "store":
                $controller->store();
                break;
            default:
                http_response_code(404);
                echo "Hành động không tồn tại.";
                break;
        }
        break;

    default:
        http_response_code(404);
        echo "Trang không tồn tại.";
        break;
}
