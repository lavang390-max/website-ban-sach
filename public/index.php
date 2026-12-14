<?php
// 1. Khởi động Session (BẮT BUỘC Ở DÒNG ĐẦU TIÊN)
if (session_status() === PHP_SESSION_NONE) {
    // Cookie phiên: không cho JavaScript đọc, không gửi kèm request POST từ trang web khác
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        // Hosting (InfinityFree) xử lý HTTPS ở máy chủ trung gian -> kiểm tra thêm X-Forwarded-Proto
        'secure'   => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
            || strtolower($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

// Hàm bảo mật dùng chung: e(), sanitize_html(), CSRF
require_once dirname(__DIR__) . '/app/Helpers/security.php';
csrf_token(); // tạo token ngay từ đầu phiên

// 2. Load Config & Database
//require_once '../app/config/config.php';
require_once '../app/config/Database.php'; // Nếu bạn đã include trong config thì bỏ dòng này

// 3. Lấy tham số trang
$page = isset($_GET['page']) ? $_GET['page'] : 'home';
// Định nghĩa đường dẫn gốc
define('ROOT_PATH', dirname(__DIR__));

// Chống CSRF: chặn POST / link thay đổi dữ liệu không có token hợp lệ
csrf_guard($page);
// Tự động chèn token vào form POST, link thay đổi dữ liệu và request AJAX
ob_start('csrf_inject_output');

// Bộ định tuyến đơn giản (Router)
switch ($page) {
    // Case cho Auth (Đăng ký, Đăng nhập, Đăng xuất)
    case 'register':
        require_once ROOT_PATH . '/app/Controllers/AuthController.php';
        $app = new AuthController();
        $app->register();
        break;
    case 'login':
        require_once ROOT_PATH . '/app/Controllers/AuthController.php';
        $app = new AuthController();
        $app->login();
        break;
    case 'logout':
        require_once ROOT_PATH . '/app/Controllers/AuthController.php';
        $auth = new AuthController();
        $auth->logout();
        break;
    // Case cho Admin Dashboard
    // 1. Trang đăng nhập
    case 'admin-login':
        require_once ROOT_PATH . '/app/Controllers/AdminAuthController.php';
        $app = new AdminAuthController();
        $app->login();
        break;

    // 2. Xử lý submit form
    case 'admin-login-post':
        require_once ROOT_PATH . '/app/Controllers/AdminAuthController.php';
        $app = new AdminAuthController();
        $app->processLogin();
        break;

    // 3. Đăng xuất
    case 'admin-logout':
        require_once ROOT_PATH . '/app/Controllers/AdminAuthController.php';
        $app = new AdminAuthController();
        $app->logout();
        break;
    case 'admin-notification-mark-read':
        require_once ROOT_PATH . '/app/Controllers/AdminNotificationController.php';
        $controller = new AdminNotificationController();
        $controller->markRead();
        break;
    case 'admin-dashboard':
        require_once ROOT_PATH . '/app/Controllers/AdminController.php';
        $app = new AdminController();
        $app->dashboard();
        break;
    case 'admin-dashboard-export':
        require_once ROOT_PATH . '/app/Controllers/AdminController.php';
        $controller = new AdminController();
        $controller->exportReport();
        break;
    case 'admin-blog-manage':
        require_once ROOT_PATH . '/app/Controllers/AdminBlogController.php';
        $app = new AdminBlogController();
        $app->manageBlogs();
        break;
    case 'admin-blog-approve':
        require_once ROOT_PATH . '/app/Controllers/AdminBlogController.php';
        $controller = new AdminBlogController();
        $controller->approveBlog(); // Gọi hàm duyệt
        break;

    case 'admin-blog-reject':
        require_once ROOT_PATH . '/app/Controllers/AdminBlogController.php';
        $controller = new AdminBlogController();
        $controller->rejectBlog(); // Gọi hàm từ chối
        break;
    case 'admin-blog-search': // Case cho Ajax
        require_once ROOT_PATH . '/app/Controllers/AdminBlogController.php';
        $controller = new AdminBlogController();
        $controller->searchBlogAjax();
        break;

    case 'admin-blog-create':
        require_once ROOT_PATH . '/app/Controllers/AdminBlogController.php';
        $controller = new AdminBlogController();
        $controller->createBlog();
        break;

    case 'admin-blog-store':
        require_once ROOT_PATH . '/app/Controllers/AdminBlogController.php';
        $controller = new AdminBlogController();
        $controller->storeBlog();
        break;
    case 'admin-book':
        require_once ROOT_PATH . '/app/Controllers/AdminBookController.php';
        $app = new AdminBookController();
        $app->index();
        break;
    case 'admin-book-create':
        require_once ROOT_PATH . '/app/Controllers/AdminBookController.php';
        $app = new AdminBookController();
        $app->create();
        break;
    case 'admin-book-edit':
        require_once ROOT_PATH . '/app/Controllers/AdminBookController.php';
        $app = new AdminBookController();
        $app->edit();
        break;
    case 'admin-book-delete':
        require_once ROOT_PATH . '/app/Controllers/AdminBookController.php';
        $app = new AdminBookController();
        $app->delete();
        break;
    case 'admin-category':
        require_once ROOT_PATH . '/app/Controllers/AdminCategoryController.php';
        $app = new AdminCategoryController();
        $app->index();
        break;
    case 'admin-category-create':
        require_once ROOT_PATH . '/app/Controllers/AdminCategoryController.php';
        $app = new AdminCategoryController();
        $app->create();
        break;
    case 'admin-category-edit':
        require_once ROOT_PATH . '/app/Controllers/AdminCategoryController.php';
        $app = new AdminCategoryController();
        $app->edit();
        break;
    case 'admin-category-delete':
        require_once ROOT_PATH . '/app/Controllers/AdminCategoryController.php';
        $app = new AdminCategoryController();
        $app->delete();
        break;
    case 'admin-author':
        require_once ROOT_PATH . '/app/Controllers/AdminAuthorController.php';
        $app = new AdminAuthorController();
        $app->index();
        break;
    case 'admin-author-create':
        require_once ROOT_PATH . '/app/Controllers/AdminAuthorController.php';
        $app = new AdminAuthorController();
        $app->create();
        break;
    case 'admin-author-edit':
        require_once ROOT_PATH . '/app/Controllers/AdminAuthorController.php';
        $app = new AdminAuthorController();
        $app->edit();
        break;
    case 'admin-author-delete':
        require_once ROOT_PATH . '/app/Controllers/AdminAuthorController.php';
        $app = new AdminAuthorController();
        $app->delete();
        break;
    case 'admin-orders':
        require_once ROOT_PATH . '/app/Controllers/AdminOrderController.php';
        $app = new AdminOrderController();
        $app->index();
        break;
    case 'admin-orders-search':
        require_once ROOT_PATH . '/app/Controllers/AdminOrderController.php';
        $app = new AdminOrderController();
        $app->search();
        break;
    case 'admin-order-detail':
        require_once ROOT_PATH . '/app/Controllers/AdminOrderController.php';
        $app = new AdminOrderController();
        $app->detail();
        break;
    case 'admin-order-update-status':
        require_once ROOT_PATH . '/app/Controllers/AdminOrderController.php';
        $controller = new AdminOrderController();
        $controller->updateStatus();
        break;
    case 'admin-user':
        require_once ROOT_PATH . '/app/Controllers/AdminUserController.php';
        $app = new AdminUserController();
        $app->index();
        break;
    case 'admin-user-toggle':
        require_once ROOT_PATH . '/app/Controllers/AdminUserController.php';
        $controller = new AdminUserController();
        $controller->toggleStatus();
        break;
    case 'admin-user-search':
        require_once ROOT_PATH . '/app/Controllers/AdminUserController.php';
        $controller = new AdminUserController();
        $controller->search();
        break;
    case 'admin-user-detail':
        require_once ROOT_PATH . '/app/Controllers/AdminUserController.php';
        $app = new AdminUserController();
        $app->detail();
        break;
    case 'admin-user-create':
        require_once ROOT_PATH . '/app/Controllers/AdminUserController.php';
        $app = new AdminUserController();
        $app->create();
        break;
    case 'admin-blog-delete':
        require_once ROOT_PATH . '/app/Controllers/AdminBlogController.php';
        $controller = new AdminBlogController();
        $controller->deleteBlog();
        break;
    case 'admin-content':
        require_once ROOT_PATH . '/app/Controllers/AdminContentController.php';
        $app = new AdminContentController();
        $app->index();
        break;
    case 'admin-banner':
        require_once ROOT_PATH . '/app/Controllers/AdminContentController.php';
        $app = new AdminContentController();
        $app->index();
        break;
    case 'admin-banner-create':
        require_once ROOT_PATH . '/app/Controllers/AdminContentController.php';
        $app = new AdminContentController();
        $app->create();
        break;
    case 'admin-banner-edit':
        require_once ROOT_PATH . '/app/Controllers/AdminContentController.php';
        $app = new AdminContentController();
        $app->edit();
        break;

    case 'admin-banner-delete':
        require_once ROOT_PATH . '/app/Controllers/AdminContentController.php';
        $app = new AdminContentController();
        $app->delete();
        break;

    case 'admin-content-promotion-create':
        require_once ROOT_PATH . '/app/Controllers/AdminContentController.php';
        $app = new AdminContentController();
        $app->create_promotion();
        break;
    case 'admin-content-promotion-edit':
        require_once ROOT_PATH . '/app/Controllers/AdminContentController.php';
        $app = new AdminContentController();
        $app->edit_promotion();
        break;
    case 'admin-content-promotion-delete':
        require_once ROOT_PATH . '/app/Controllers/AdminContentController.php';
        $app = new AdminContentController();
        $app->delete_promotion();
        break;

    //Case cho client
    case 'search-ajax':
        require_once ROOT_PATH . '/app/Controllers/NewArrivalsController.php';
        $app = new NewArrivalsController();
        $app->searchAjax();
        break;
    case 'checkout':
        require_once ROOT_PATH . '/app/Controllers/CheckoutController.php';
        $app = new CheckoutController();
        $app->index();
        break;
    case 'checkout-process':
        require_once ROOT_PATH . '/app/Controllers/CheckoutController.php';
        $app = new CheckoutController();
        $app->process(); // Gọi hàm process() xử lý lưu DB
        break;
    case 'order-success':
        require_once ROOT_PATH . '/app/Controllers/CheckoutController.php';
        $app = new CheckoutController();
        $app->success();
        break;
    case 'upload-payment-proof':
        require_once ROOT_PATH . '/app/Controllers/CheckoutController.php';
        $app = new CheckoutController();
        $app->uploadProof();
        break;
    case 'product-detail':
        require_once ROOT_PATH . '/app/Controllers/NewArrivalsController.php';
        $app = new NewArrivalsController();
        $app->productDetail();
        break;
    case 'profile':
        require_once ROOT_PATH . '/app/Controllers/ProfileController.php';
        $app = new ProfileController();
        $app->index();
        break;
    case 'profile-update':
        require_once ROOT_PATH . '/app/Controllers/ProfileController.php';
        $app = new ProfileController();
        $app->update();
        break;
    case 'my-orders':
        require_once ROOT_PATH . '/app/Controllers/ProfileController.php';
        $controller = new ProfileController();
        $controller->myOrders();
        break;
    case 'order-detail':
        require_once ROOT_PATH . '/app/Controllers/ProfileController.php';
        $controller = new ProfileController();
        $controller->orderDetail();
        break;
    case 'submit-review':
        require_once ROOT_PATH . '/app/Controllers/ReviewController.php';
        $controller = new ReviewController();
        $controller->submit();
        break;
    // Trang danh sách địa chỉ
    case 'my-addresses':
        require_once ROOT_PATH . '/app/Controllers/ProfileController.php';
        $controller = new ProfileController();
        $controller->myAddresses();
        break;

    // Xử lý thêm
    case 'address-add':
        require_once ROOT_PATH . '/app/Controllers/ProfileController.php';
        $controller = new ProfileController();
        $controller->addAddress();
        break;

    // Xử lý đặt mặc định
    case 'address-set-default':
        require_once ROOT_PATH . '/app/Controllers/ProfileController.php';
        $controller = new ProfileController();
        $controller->setDefaultAddress();
        break;

    // Xử lý xóa
    case 'address-delete':
        require_once ROOT_PATH . '/app/Controllers/ProfileController.php';
        $controller = new ProfileController();
        $controller->deleteAddress();
        break;
    case 'change-password':
        require_once ROOT_PATH . '/app/Controllers/ProfileController.php';
        $controller = new ProfileController();
        $controller->changePassword();
        break;
    case 'cart':
        require_once ROOT_PATH . '/app/Controllers/CartController.php';
        $app = new CartController();
        $app->index();
        break;
    case 'cart-add-ajax':
        require_once ROOT_PATH . '/app/Controllers/CartController.php';
        $app = new CartController();
        $app->addAjax();
        break;
    case 'ajax-add-to-cart':
        require_once ROOT_PATH . '/app/Controllers/CartController.php';
        $cart = new CartController();
        $cart->addToCartAjax();
        break;
    case 'cart-update-ajax':
        require_once ROOT_PATH . '/app/Controllers/CartController.php';
        $app = new CartController();
        $app->updateAjax();
        break;

    case 'cart-remove-ajax':
        require_once ROOT_PATH . '/app/Controllers/CartController.php';
        $app = new CartController();
        $app->removeAjax();
        break;

    case 'cart-apply-coupon':
        require_once ROOT_PATH . '/app/Controllers/CartController.php';
        $app = new CartController();
        $app->applyCouponAjax();
        break;

    case 'cart-select-ajax':
        require_once ROOT_PATH . '/app/Controllers/CartController.php';
        $app = new CartController();
        $app->selectAjax();
        break;

    case 'cart-remove-selected-ajax':
        require_once ROOT_PATH . '/app/Controllers/CartController.php';
        $app = new CartController();
        $app->removeSelectedAjax();
        break;
    case 'blog':
        require_once ROOT_PATH . '/app/Controllers/BlogController.php';
        $app = new BlogController();
        $app->index();
        break;
    // Trang Chi tiết bài viết (MỚI)
    case 'blog-detail':
        require_once ROOT_PATH . '/app/Controllers/BlogController.php';
        $app = new BlogController();
        $app->detail();
        break;
    case 'blog-create':
        require_once ROOT_PATH . '/app/Controllers/BlogController.php';
        $app = new BlogController();
        $app->create();
        break;

    // Xử lý lưu bài viết
    case 'blog-store':
        require_once ROOT_PATH . '/app/Controllers/BlogController.php';
        $app = new BlogController();
        $app->store();
        break;
    case 'author':
    case 'authors':
        require_once ROOT_PATH . '/app/Controllers/AuthorController.php';
        $app = new AuthorController();
        $app->index();
        break;
    // Chi tiết tác giả (MỚI THÊM)
    case 'author-detail':
        require_once ROOT_PATH . '/app/Controllers/AuthorController.php';
        $app = new AuthorController();
        $app->detail();
        break;
    case 'new-arrivals':
    case 'shop':
        require_once ROOT_PATH . '/app/Controllers/NewArrivalsController.php';
        $app = new NewArrivalsController();
        $app->newArrivals();
        break;
    case 'category':
    case 'categories':
        require_once ROOT_PATH . '/app/Controllers/CategoryController.php';
        $controller = new CategoryController();

        // Nếu có ID trên URL (vd: &id=5) -> Vào trang chi tiết danh mục
        if (isset($_GET['id'])) {
            $controller->detail();
        }
        // Nếu không có ID -> Vào trang danh sách tất cả danh mục
        else {
            $controller->index();
        }
        break;
    case 'category-detail':
        require_once ROOT_PATH . '/app/Controllers/CategoryController.php';
        $app = new CategoryController();
        $app->detail();
        break;
    case 'home':
    default:
        require_once ROOT_PATH . '/app/Controllers/HomeController.php';
        $app = new HomeController();
        $app->index();
        break;
    case 'subscribe-newsletter': // Route cho Ajax
        require_once ROOT_PATH . '/app/Controllers/NewsletterController.php';
        $controller = new NewsletterController();
        $controller->subscribe();
        break;
    case 'admin-order-export':
        require_once ROOT_PATH . '/app/Controllers/AdminOrderController.php';
        $controller = new AdminOrderController();
        $controller->exportOrders();
        break;
    case 'api-chat':
        require_once ROOT_PATH . '/app/Controllers/ChatController.php';
        $chat = new ChatController();
        $chat->handle();
        break;
    // --- ADMIN CHAT (MESSENGER STYLE) ---
    case 'admin-support':
        require_once ROOT_PATH . '/app/Controllers/AdminSupportController.php';
        (new AdminSupportController())->index();
        break;

    case 'api-admin-conversations':
        require_once ROOT_PATH . '/app/Controllers/AdminSupportController.php';
        (new AdminSupportController())->apiGetConversations();
        break;

    case 'api-admin-messages':
        require_once ROOT_PATH . '/app/Controllers/AdminSupportController.php';
        (new AdminSupportController())->apiGetMessages();
        break;

    case 'api-admin-send-message':
        require_once ROOT_PATH . '/app/Controllers/AdminSupportController.php';
        (new AdminSupportController())->apiSendMessage();
        break;
}
