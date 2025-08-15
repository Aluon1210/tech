<?php
session_start();

include './config/connection.php';

// Router đơn giản
$page = $_GET['page'] ?? 'home';

// Xử lý logout trước khi include header và navigation
if ($page === 'logout') {
    include './controllers/LogoutController.php';
    exit; // Dừng thực thi để tránh include các file khác
}

// Header
include './views/header.php';

// Navigation
include './views/navigation.php';

// Main content dựa trên page
switch($page) {
    case 'home':
        include './controllers/HomeController.php';
        $homeController = new HomeController($conn);
        $homeController->index();
        break;
    case 'products':
        include './controllers/ProductController.php';
        break;
    case 'product-detail':
        include './controllers/ProductDetailController.php';
        // $controller = new ProductDetailController($conn);
        // $controller->render();
        break;
    case 'cart':
        include './controllers/CartController.php';
        break;
    case 'login':
        include './controllers/LoginController.php';
        // ... kiểm tra tài khoản ...
        if ($login_success) {
            $_SESSION['user_id'] = $user_id;
            // Nếu là admin:
            // $_SESSION['is_admin'] = 1;
            header('Location: index.php');
            exit;
        } else {
            $error = "Sai tài khoản hoặc mật khẩu!";
        }
        break;
    case 'register':
        include './controllers/RegisterController.php';
        break;
    case 'profile':
        include './controllers/ProfileController.php';
        break;
    case 'purchase-history':
        include './controllers/PurchaseHistoryController.php';
        break;
    case 'admin-dashboard':
        include './controllers/AdminDashboardController.php';
        break;
    case 'admin-products':
        include './controllers/AdminProductController.php';
        break;
    case 'admin-comments':
        include './controllers/AdminCommentController.php';
        break;
    case 'admin-users':
        include './controllers/AdminUserController.php';
        break;
    case 'admin-cart-logs':
        // Kiểm tra quyền admi
        include './views/admin/cart_logs.php';
        break;
    case'admin-orders':
        include './controllers/AdminOrderController.php';
        break;
    case 'ajax':
        include './controllers/AjaxController.php';
        break;
    case 'comment-ajax':
        include './controllers/CommentAjaxController.php';
        break;
    case 'success':
        include './views/success.php';
        break;
    default:
        include './controllers/HomeController.php';
        $homeController = new HomeController($conn);
        $homeController->index();
}

// Footer
include './views/footer.php';
?>