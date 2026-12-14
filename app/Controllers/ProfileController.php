<?php
require_once ROOT_PATH . '/app/Helpers/upload.php';
require_once ROOT_PATH . '/app/Models/UserModel.php';
require_once ROOT_PATH . '/app/Models/AddressModel.php';
require_once ROOT_PATH . '/app/Models/OrderModel.php';
require_once ROOT_PATH . '/app/Models/ProfileModel.php';
class ProfileController
{
    public function index()
    {
        // 1. Kiểm tra đăng nhập (Khách hàng)
        if (!isset($_SESSION['user']) || empty($_SESSION['user']['id'])) {
            header("Location: index.php?page=login");
            exit;
        }

        $userId = $_SESSION['user']['id'];
        $model = new ProfileModel();

        // 2. Lấy dữ liệu
        $user = $model->getUserInfo($userId);
        $addresses = $model->getUserAddresses($userId);
        $ordersRaw = $model->getRecentOrders($userId);

        // 3. Format lại dữ liệu đơn hàng cho đẹp (Map status, date)
        $orders = [];
        foreach ($ordersRaw as $ord) {
            $statusLabel = '';
            $statusClass = '';

            switch ($ord['status']) {
                case 'completed':
                    $statusLabel = '● Hoàn thành';
                    $statusClass = 'bg-green-500/10 text-green-500 border border-green-500/20';
                    break;
                case 'shipping':
                    $statusLabel = '● Đang giao';
                    $statusClass = 'bg-yellow-500/10 text-yellow-500 border border-yellow-500/20';
                    break;
                case 'cancelled':
                    $statusLabel = '● Đã hủy';
                    $statusClass = 'bg-red-500/10 text-red-500 border border-red-500/20';
                    break;
                default:
                    $statusLabel = '● Chờ xử lý';
                    $statusClass = 'bg-orange-500/10 text-orange-500 border border-orange-500/20';
            }

            $orders[] = [
                'id' => $ord['order_code'] ?? ('#ORD-' . $ord['id']),
                'date' => date('d/m/Y', strtotime($ord['created_at'])),
                'status_html' => '<span class="' . $statusClass . ' px-2 py-1 rounded text-[10px] font-bold">' . $statusLabel . '</span>',
                'total' => number_format($ord['total_amount'], 0, ',', '.') . ' đ'
            ];
        }

        // 4. Load View
        require_once ROOT_PATH . '/app/Views/client/profile.php';
    }

    // Xử lý cập nhật thông tin
    public function update()
    {
        // 1. Kiểm tra đăng nhập (Nếu chưa đăng nhập thì đá về trang login)
        if (!isset($_SESSION['user'])) {
            header("Location: index.php?page=login");
            exit;
        }

        // 2. Chỉ xử lý khi có request POST
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $userId = $_SESSION['user']['id'];
            $userModel = new UserModel();

            // --- LẤY DỮ LIỆU TỪ FORM ---
            $name = trim($_POST['name']);
            $phone = trim($_POST['phone']);
            // Nếu không chọn giới tính thì mặc định là 'other'
            $gender = isset($_POST['gender']) ? $_POST['gender'] : 'other';

            // --- XỬ LÝ UPLOAD AVATAR ---

            // Mặc định lấy đường dẫn ảnh cũ từ session (để nếu không up ảnh mới thì giữ ảnh cũ)
            $avatarPath = $_SESSION['user']['avatar'];

            // Kiểm tra xem người dùng có chọn file không và file đó có lỗi không
            if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] == 0) {

                $target_dir = "uploads/users/"; // Thư mục lưu ảnh

                // Tự động tạo thư mục nếu chưa có
                if (!file_exists($target_dir)) {
                    mkdir($target_dir, 0777, true);
                }

                // Lấy thông tin file
                $filename = $_FILES['avatar']['name'];
                $file_tmp = $_FILES["avatar"]["tmp_name"];

                // Lấy đuôi file (jpg, png...) và chuyển về chữ thường
                $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

                // Các đuôi file cho phép
                $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

                // Kiểm tra đuôi file hợp lệ
                if (in_array($ext, $allowed_extensions) && ($new_filename = safe_image_filename($_FILES['avatar']))) {
                    // Tạo tên file mới: time_tenfilegoc.jpg (Để tránh bị trùng tên file)
                    // Tên file đã được tạo ngẫu nhiên ở trên bằng safe_image_filename()
                    $target_file = $target_dir . $new_filename;

                    // Di chuyển file từ bộ nhớ tạm vào thư mục đích
                    if (move_uploaded_file($file_tmp, $target_file)) {
                        // Upload thành công -> Cập nhật đường dẫn mới
                        $avatarPath = $target_file;
                    }
                }
            }

            // --- GỌI MODEL CẬP NHẬT DATABASE ---
            if ($userModel->updateProfile($userId, $name, $phone, $gender, $avatarPath)) {

                // --- QUAN TRỌNG: CẬP NHẬT LẠI SESSION ---
                // Cần cập nhật ngay để giao diện đổi mà không cần đăng nhập lại
                $_SESSION['user']['name'] = $name;
                $_SESSION['user']['phone'] = $phone;
                $_SESSION['user']['gender'] = $gender;
                $_SESSION['user']['avatar'] = $avatarPath;

                // Chuyển hướng về trang profile kèm thông báo thành công
                header("Location: index.php?page=profile&msg=success");
                exit;
            } else {
                echo "Lỗi hệ thống: Không thể cập nhật thông tin.";
            }
        }
    }
    // Trang Lịch sử đơn hàng
    public function myOrders()
    {
        if (!isset($_SESSION['user']) || empty($_SESSION['user']['id'])) {
            header("Location: index.php?page=login");
            exit;
        }

        $userId = $_SESSION['user']['id'];
        $model = new ProfileModel();

        // 1. Lấy tham số từ URL
        $page = isset($_GET['p']) ? (int)$_GET['p'] : 1;
        $keyword = isset($_GET['q']) ? trim($_GET['q']) : '';
        $status = isset($_GET['status']) ? $_GET['status'] : 'all';
        $dateFilter = isset($_GET['date']) ? $_GET['date'] : 'all';

        $limit = 5; // Số đơn mỗi trang
        $offset = ($page - 1) * $limit;

        // 2. Gọi Model lấy dữ liệu
        $filters = ['keyword' => $keyword, 'status' => $status, 'date' => $dateFilter];

        $ordersRaw = $model->getOrders($userId, $filters, $limit, $offset);
        $totalOrders = $model->countOrders($userId, $filters);
        $stats = $model->getOrderStats($userId);

        // Tính toán phân trang
        $totalPages = ceil($totalOrders / $limit);

        // 3. Format dữ liệu hiển thị
        $orders = [];
        foreach ($ordersRaw as $ord) {
            // Xử lý tên sản phẩm hiển thị (VD: Sách A + 2 sản phẩm khác)
            $productName = $ord['first_product_name'] ?? 'Sản phẩm đã xóa';
            $otherCount = $ord['total_items'] - 1;
            $displayProduct = $productName . ($otherCount > 0 ? " <span class='text-gray-500 text-xs'>+ $otherCount sản phẩm khác</span>" : "");

            // Xử lý Status
            $stConfig = [
                'completed' => ['label' => 'Hoàn thành', 'class' => 'text-green-500 bg-green-500/10 border-green-500/20', 'icon' => 'fa-check'],
                'shipping'  => ['label' => 'Đang giao',  'class' => 'text-yellow-500 bg-yellow-500/10 border-yellow-500/20', 'icon' => 'fa-truck-fast'],
                'cancelled' => ['label' => 'Đã hủy',     'class' => 'text-red-500 bg-red-500/10 border-red-500/20',       'icon' => 'fa-xmark'],
                'pending'   => ['label' => 'Chờ xử lý',  'class' => 'text-orange-500 bg-orange-500/10 border-orange-500/20', 'icon' => 'fa-clock'],
            ];
            $st = $stConfig[$ord['status']] ?? $stConfig['pending'];

            $orders[] = [
                'id' => $ord['order_code'] ?? '#ORD-' . $ord['id'],
                'real_id' => $ord['id'], // ID thật để link chi tiết
                'date' => date('d/m/Y', strtotime($ord['created_at'])),
                'product_html' => $displayProduct,
                'status_html' => "<span class='inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold border {$st['class']}'><i class='fa-solid {$st['icon']}'></i> {$st['label']}</span>",
                'total' => number_format($ord['total_amount'], 0, ',', '.')
            ];
        }

        // Lấy thông tin user cho Sidebar
        $user = $model->getUserInfo($userId);

        // 4. Load View
        require_once ROOT_PATH . '/app/Views/client/my-orders.php';
    }

    // Trang chi tiết đơn hàng
    public function orderDetail()
    {
        // 1. Kiểm tra đăng nhập
        if (!isset($_SESSION['user'])) {
            header("Location: index.php?page=login");
            exit;
        }

        // 2. Lấy ID từ URL (QUAN TRỌNG)
        $orderId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $userId = $_SESSION['user']['id'];

        if ($orderId == 0) {
            header("Location: index.php?page=my-orders");
            exit;
        }

        // 3. Kết nối DB để lấy dữ liệu (Sử dụng Model hoặc gọi trực tiếp Database)
        $db = new Database();
        $conn = $db->getConnection();

        // A. Lấy thông tin chung đơn hàng
        $sqlOrder = "SELECT * FROM orders WHERE id = :id AND user_id = :user_id";
        $stmt = $conn->prepare($sqlOrder);
        $stmt->execute([':id' => $orderId, ':user_id' => $userId]);
        $order = $stmt->fetch(PDO::FETCH_ASSOC);

        // Nếu không tìm thấy đơn hàng của user này -> Đá về
        if (!$order) {
            header("Location: index.php?page=my-orders");
            exit;
        }

        // B. Lấy chi tiết sản phẩm trong đơn (JOIN với bảng books để lấy tên và ảnh)
        // Lưu ý: Sửa 'order_items' và 'books' theo đúng tên bảng thực tế của bạn
        $sqlItems = "SELECT oi.*, COALESCE(b.title, oi.book_title, 'Sách đã xóa') as book_name, COALESCE(b.image, 'default.jpg') as book_image 
                 FROM order_items oi
                 LEFT JOIN books b ON oi.book_id = b.id
                 WHERE oi.order_id = :order_id";
        $stmtItems = $conn->prepare($sqlItems);
        $stmtItems->execute([':order_id' => $orderId]);
        $orderItems = $stmtItems->fetchAll(PDO::FETCH_ASSOC);

        // C. Chuẩn bị ReviewModel để check trạng thái đánh giá trong View
        require_once ROOT_PATH . '/app/Models/ReviewModel.php';
        $reviewModel = new ReviewModel();

        // 4. Gọi View chi tiết
        // Lưu ý: Đảm bảo đường dẫn file view đúng với cấu trúc thư mục của bạn
        require_once ROOT_PATH . '/app/Views/client/order-detail.php';
    }
    // 1. Hiển thị danh sách địa chỉ
    public function myAddresses()
    {
        if (!isset($_SESSION['user']) || empty($_SESSION['user']['id'])) {
            header("Location: index.php?page=login");
            exit;
        }

        $userId = $_SESSION['user']['id'];
        $model = new ProfileModel();

        // Lấy thông tin user (cho sidebar) và danh sách địa chỉ
        $user = $model->getUserInfo($userId);
        $addresses = $model->getUserAddresses($userId);

        require_once ROOT_PATH . '/app/Views/client/my-addresses.php';
    }

    // 2. Xử lý thêm địa chỉ
    public function addAddress()
    {
        if (!isset($_SESSION['user'])) exit;

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = [
                'user_id' => $_SESSION['user']['id'],
                'contact_name' => $_POST['contact_name'],
                'contact_phone' => $_POST['contact_phone'],
                'address_detail' => $_POST['address_detail'],
                'type' => $_POST['type'],
                'is_default' => isset($_POST['is_default']) ? 1 : 0
            ];

            $model = new ProfileModel();
            $model->addAddress($data);

            header("Location: index.php?page=my-addresses");
        }
    }

    // 3. Xử lý đặt mặc định
    public function setDefaultAddress()
    {
        if (isset($_GET['id']) && isset($_SESSION['user'])) {
            $model = new ProfileModel();
            $model->setDefaultAddress($_GET['id'], $_SESSION['user']['id']);
        }
        header("Location: index.php?page=my-addresses");
    }

    // 4. Xử lý xóa
    public function deleteAddress()
    {
        if (isset($_GET['id']) && isset($_SESSION['user'])) {
            $model = new ProfileModel();
            $model->deleteAddress($_GET['id'], $_SESSION['user']['id']);
        }
        header("Location: index.php?page=my-addresses");
    }
    // Trang Đổi mật khẩu
    public function changePassword()
    {
        if (!isset($_SESSION['user']) || empty($_SESSION['user']['id'])) {
            header("Location: index.php?page=login");
            exit;
        }

        $userId = $_SESSION['user']['id'];
        $model = new ProfileModel();

        // Lấy thông tin user (cho Sidebar)
        $user = $model->getUserInfo($userId);

        $error = '';
        $success = '';

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $currentPass = $_POST['current_password'];
            $newPass = $_POST['new_password'];
            $confirmPass = $_POST['confirm_password'];

            // 1. Validate cơ bản
            if (empty($currentPass) || empty($newPass) || empty($confirmPass)) {
                $error = "Vui lòng nhập đầy đủ thông tin!";
            } elseif ($newPass !== $confirmPass) {
                $error = "Mật khẩu xác nhận không khớp!";
            } elseif (strlen($newPass) < 8) {
                $error = "Mật khẩu mới phải có ít nhất 8 ký tự!";
            } else {
                // 2. Kiểm tra mật khẩu cũ
                if ($model->checkPassword($userId, $currentPass)) {
                    // 3. Cập nhật mật khẩu mới
                    if ($model->updatePassword($userId, $newPass)) {
                        $success = "Đổi mật khẩu thành công!";
                    } else {
                        $error = "Có lỗi xảy ra, vui lòng thử lại sau.";
                    }
                } else {
                    $error = "Mật khẩu hiện tại không chính xác!";
                }
            }
        }

        require_once ROOT_PATH . '/app/Views/client/change-password.php';
    }
}
