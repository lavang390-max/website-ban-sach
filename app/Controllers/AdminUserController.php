<?php
require_once ROOT_PATH . '/app/Helpers/upload.php';
require_once ROOT_PATH . '/app/Models/AdminUserModel.php';

class AdminUserController
{

    public function index()
    {
        // Kiểm tra quyền Admin
        if (!isset($_SESSION['admin_logged_in'])) {
            header("Location: index.php?page=admin-login");
            exit;
        }

        $model = new AdminUserModel();

        // --- 1. Lấy tham số Filter từ URL ---
        $keyword = isset($_GET['q']) ? trim($_GET['q']) : '';
        $statusFilter = isset($_GET['status']) ? $_GET['status'] : 'all';
        $page = isset($_GET['p']) ? (int)$_GET['p'] : 1;
        $limit = 10; // Số user trên 1 trang

        // --- 2. Gọi Model lấy dữ liệu ---
        $stats = $model->getStats();
        $totalUsers = $model->countUsers($keyword, $statusFilter);
        $totalPages = ceil($totalUsers / $limit);
        $usersRaw = $model->getUsers($keyword, $statusFilter, $page, $limit);

        // --- 3. Xử lý dữ liệu hiển thị (Format lại cho đẹp) ---
        $users = [];
        foreach ($usersRaw as $u) {
            // Tạo Initials (Chữ cái đầu tên) nếu không có avatar
            // Ví dụ: "Nguyễn Văn An" -> Lấy chữ "A"
            $words = explode(' ', $u['name']);
            $lastWord = end($words);
            $initials = mb_substr($lastWord, 0, 1, 'UTF-8');

            // Random màu sắc avatar dựa trên ID (để user đó luôn có màu cố định)
            $colors = ['blue', 'purple', 'orange', 'pink'];
            $color = $colors[$u['id'] % 4];

            $users[] = [
                'id' => $u['id'],
                'name' => htmlspecialchars($u['name']),
                'email' => htmlspecialchars($u['email']),
                'phone' => $u['phone'] ? htmlspecialchars($u['phone']) : '---',
                'avatar' => $u['avatar'],
                'status' => $u['status'], // active, inactive, banned
                'role' => $u['role'],
                'created_at' => date('d/m/Y', strtotime($u['created_at'])),
                'initials' => strtoupper($initials),
                'color' => $color
            ];
        }

        // --- 4. Load View ---
        require_once ROOT_PATH . '/app/Views/admin/user/index.php';
    }

    // Action: Khóa hoặc Mở khóa tài khoản
    public function toggleStatus()
    {
        // Kiểm tra login...
        if (!isset($_SESSION['admin_logged_in'])) exit;

        if (isset($_GET['id']) && isset($_GET['action'])) {
            $id = (int)$_GET['id'];
            $action = $_GET['action']; // 'ban' hoặc 'unban' hoặc 'activate'

            $newStatus = 'active';
            if ($action == 'ban') $newStatus = 'banned';
            if ($action == 'unban') $newStatus = 'active';
            if ($action == 'activate') $newStatus = 'active';

            $model = new AdminUserModel();
            $model->updateStatus($id, $newStatus);

            $_SESSION['success'] = "Đã cập nhật trạng thái người dùng thành công!";

            // Quay lại trang danh sách (giữ lại các filter nếu cần thiết phức tạp hơn, ở đây quay về trang chủ user)
            header("Location: index.php?page=admin-user");
            exit;
        }
    }
    // File: app/Controllers/AdminUserController.php

    public function search()
    {
        if (!isset($_SESSION['admin_logged_in'])) exit;

        $keyword = isset($_GET['q']) ? trim($_GET['q']) : '';

        // --- CẬP NHẬT 1: Lấy tham số status từ URL (mặc định là 'all') ---
        $status = isset($_GET['status']) ? $_GET['status'] : 'all';

        $model = new AdminUserModel();

        // --- CẬP NHẬT 2: Truyền $status vào hàm lấy dữ liệu ---
        // (Lưu ý: Hàm getUsers đã viết sẵn logic lọc status ở các bài trước rồi)
        $usersRaw = $model->getUsers($keyword, $status, 1, 50);

        if (empty($usersRaw)) {
            echo '<tr><td colspan="6" class="px-6 py-8 text-center text-gray-500 italic">Không tìm thấy người dùng nào phù hợp.</td></tr>';
            return;
        }

        // Phần vòng lặp hiển thị giữ nguyên như cũ
        foreach ($usersRaw as $u) {
            // ... (Code xử lý initials, color giữ nguyên) ...
            $words = explode(' ', $u['name']);
            $lastWord = end($words);
            $initials = mb_substr($lastWord, 0, 1, 'UTF-8');
            $colors = ['blue', 'purple', 'orange', 'pink'];
            $color = $colors[$u['id'] % 4];

            // Render Status Badge
            $statusBadge = '';
            if ($u['status'] == 'active') {
                $statusBadge = '<span class="inline-block px-3 py-1 rounded-full bg-green-500/10 text-green-500 text-[11px] font-bold border border-green-500/20">Hoạt động</span>';
            } elseif ($u['status'] == 'banned') {
                $statusBadge = '<span class="inline-block px-3 py-1 rounded-full bg-red-500/10 text-red-500 text-[11px] font-bold border border-red-500/20">Bị khóa</span>';
            } else {
                $statusBadge = '<span class="inline-block px-3 py-1 rounded-full bg-purple-500/10 text-purple-400 text-[11px] font-bold border border-purple-500/20">Chưa kích hoạt</span>';
            }

            // Render Avatar
            $avatarHtml = '';
            if ($u['avatar']) {
                $avatarHtml = '<img src="' . e($u['avatar']) . '" class="size-10 rounded-full object-cover border border-border-dark">';
            } else {
                $bgColors = ['blue' => 'bg-blue-500/20 text-blue-500', 'purple' => 'bg-purple-500/20 text-purple-500', 'orange' => 'bg-orange-500/20 text-orange-500', 'pink' => 'bg-pink-500/20 text-pink-500'];
                $classColor = $bgColors[$color] ?? 'bg-blue-500/20 text-blue-500';
                $avatarHtml = '<div class="size-10 rounded-full ' . $classColor . ' border border-border-dark flex items-center justify-center text-xs font-bold">' . e(strtoupper($initials)) . '</div>';
            }

            // Xuất HTML
            echo '
            <tr class="hover:bg-input-dark transition-colors group">
                <td class="px-6 py-4"><input type="checkbox" class="rounded bg-input-dark border-border-dark text-primary focus:ring-0 cursor-pointer"></td>
                
                <td class="px-6 py-4">
                    <div class="flex items-center gap-4">
                        ' . $avatarHtml . '
                        <div>
                            <h4 class="font-bold text-white text-sm group-hover:text-primary transition-colors">
                                ' . htmlspecialchars($u['name']) . '
                                ' . ($u['role'] == 'admin' ? '<i class="fa-solid fa-crown text-yellow-500 text-[10px] ml-1"></i>' : '') . '
                            </h4>
                            <span class="text-xs text-gray-500">ID: #' . $u['id'] . '</span>
                        </div>
                    </div>
                </td>

                <td class="px-6 py-4">
                    <div class="flex flex-col gap-1">
                        <span class="text-gray-300 text-sm">' . htmlspecialchars($u['email']) . '</span>
                        <span class="text-gray-500 text-xs">' . htmlspecialchars($u['phone'] ?? '---') . '</span>
                    </div>
                </td>

                <td class="px-6 py-4 text-gray-400">' . date('d/m/Y', strtotime($u['created_at'])) . '</td>
                <td class="px-6 py-4 text-center">' . $statusBadge . '</td>

                <td class="px-6 py-4 text-center">
                    <div class="flex items-center justify-center gap-2">
                        <a href="index.php?page=admin-user-detail&id=' . $u['id'] . '" class="size-8 rounded bg-[#1f4234] text-gray-400 hover:text-white hover:bg-gray-600 transition-all flex items-center justify-center">
                            <i class="fa-regular fa-eye text-xs"></i>
                        </a>
                        <a href="index.php?page=admin-user-detail&id=' . $u['id'] . '" class="size-8 rounded bg-[#1f4234] text-gray-400 hover:text-blue-500 hover:bg-gray-600 transition-all flex items-center justify-center">
                            <i class="fa-solid fa-pen text-xs"></i>
                        </a>
                    </div>
                </td>
            </tr>';
        }
    }

    public function detail()
    {
        // 1. Kiểm tra ID
        if (!isset($_GET['id'])) {
            header("Location: index.php?page=admin-user");
            exit;
        }

        $id = (int)$_GET['id'];
        $model = new AdminUserModel();

        // 2. Lấy dữ liệu
        $user = $model->getUserDetail($id);

        if (!$user) {
            // Có thể redirect hoặc báo lỗi đẹp hơn
            die("Người dùng không tồn tại hoặc đã bị xóa.");
        }

        // 3. Load View
        require_once ROOT_PATH . '/app/Views/admin/user/detail.php';
    }
    public function create()
    {
        // Kiểm tra quyền
        if (!isset($_SESSION['admin_logged_in'])) {
            header("Location: index.php?page=admin-login");
            exit;
        }

        $error = '';
        $data = [];

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $model = new AdminUserModel();

            // 1. Lấy dữ liệu từ Form
            $name = trim($_POST['name']);
            $email = trim($_POST['email']);
            $phone = trim($_POST['phone']);
            $password = $_POST['password'];
            $confirm_password = $_POST['confirm_password'];
            $status = $_POST['status'];

            // 2. Validate cơ bản
            if (empty($name) || empty($email) || empty($password)) {
                $error = "Vui lòng điền đầy đủ các trường bắt buộc!";
            } elseif ($password !== $confirm_password) {
                $error = "Mật khẩu xác nhận không khớp!";
            } elseif (strlen($password) < 6) {
                $error = "Mật khẩu phải có ít nhất 6 ký tự!";
            } elseif ($model->checkEmailExists($email)) {
                $error = "Email này đã được sử dụng!";
            } else {
                // 3. Xử lý Upload Avatar
                $avatarPath = null; // Mặc định không có ảnh

                if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] == 0) {
                    $allowed = ['jpg', 'jpeg', 'png', 'gif'];
                    $filename = $_FILES['avatar']['name'];
                    $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

                    if (in_array($ext, $allowed) && safe_image_filename($_FILES['avatar'])) {
                        // Tạo tên file mới để tránh trùng
                        $newFilename = uniqid() . '.' . $ext;
                        $uploadDir = ROOT_PATH . '/public/uploads/users/';

                        // Tạo thư mục nếu chưa có
                        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

                        if (move_uploaded_file($_FILES['avatar']['tmp_name'], $uploadDir . $newFilename)) {
                            // Lưu đường dẫn tương đối để hiển thị web
                            $avatarPath = 'uploads/users/' . $newFilename;
                        }
                    } else {
                        $error = "Chỉ cho phép định dạng ảnh JPG, PNG, GIF.";
                    }
                }

                // 4. Nếu không có lỗi thì Lưu vào DB
                if (empty($error)) {
                    $insertData = [
                        'name' => $name,
                        'email' => $email,
                        'phone' => $phone,
                        'password' => password_hash($password, PASSWORD_DEFAULT), // Hash mật khẩu
                        'status' => $status,
                        'avatar' => $avatarPath
                    ];

                    if ($model->createUser($insertData)) {
                        $_SESSION['success'] = "Thêm người dùng mới thành công!";
                        header("Location: index.php?page=admin-user");
                        exit;
                    } else {
                        $error = "Lỗi hệ thống: Không thể thêm người dùng.";
                    }
                }
            }
        }

        require_once ROOT_PATH . '/app/Views/admin/user/create.php';
    }
}
