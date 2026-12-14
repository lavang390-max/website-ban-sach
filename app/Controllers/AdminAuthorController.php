<?php
require_once ROOT_PATH . '/app/Helpers/upload.php';
require_once ROOT_PATH . '/app/Models/AuthorModel.php';

class AdminAuthorController
{
    public function __construct()
    {
        if (!isset($_SESSION['admin_logged_in']) && (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin')) {
            header("Location: index.php?page=admin-login");
            exit;
        }
        $_SESSION['admin_logged_in'] = true;
    }

    public function index()
    {
        $model = new AuthorModel();
        $authors = $model->getAllAuthors();
        // Lấy số liệu thống kê
        $stats = $model->getAuthorStats();
        require_once ROOT_PATH . '/app/Views/admin/author/index.php';
    }
    // HÀM THÊM MỚI TÁC GIẢ
    public function create()
    {
        // 1. Xử lý khi bấm Lưu (POST)
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $model = new AuthorModel();

            // --- XỬ LÝ ẢNH AVATAR ---
            $avatarPath = ''; // Mặc định rỗng

            if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] == 0) {
                $target_dir = "uploads/authors/";
                if (!file_exists($target_dir)) mkdir($target_dir, 0777, true);

                $file_name = safe_image_filename($_FILES["avatar"]);
                $target_file = $target_dir . $file_name;

                if ($file_name && move_uploaded_file($_FILES["avatar"]["tmp_name"], $target_file)) {
                    $avatarPath = $target_file;
                }
            }

            // --- CHUẨN BỊ DỮ LIỆU ---
            $data = [
                'name' => $_POST['name'],
                'nationality' => $_POST['nationality'],
                'bio' => $_POST['bio'],
                'avatar' => $avatarPath
            ];

            // Lấy mảng giải thưởng (nếu người dùng không nhập gì thì là mảng rỗng)
            $awards = isset($_POST['awards']) ? $_POST['awards'] : [];

            // Gọi Model thêm mới
            if ($model->addAuthor($data, $awards)) {
                header("Location: index.php?page=admin-author");
                exit;
            } else {
                echo "Lỗi: Không thể thêm tác giả.";
            }
        }

        // 2. Load View tạo mới
        require_once ROOT_PATH . '/app/Views/admin/author/create.php';
    }
    public function edit()
    {
        $model = new AuthorModel();

        // 1. Lấy ID từ URL
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $author = $model->getAuthorById($id);

        // Nếu không tìm thấy tác giả, đá về trang danh sách
        if (!$author) {
            header("Location: index.php?page=admin-author");
            exit;
        }

        // 2. Xử lý khi bấm Lưu (POST)
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            // --- XỬ LÝ ẢNH AVATAR ---
            $finalAvatar = $author['avatar']; // Mặc định dùng ảnh cũ

            // Nếu có upload ảnh mới
            if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] == 0) {
                $target_dir = "uploads/authors/";
                if (!file_exists($target_dir)) mkdir($target_dir, 0777, true);

                $file_name = safe_image_filename($_FILES["avatar"]);
                $target_file = $target_dir . $file_name;

                if ($file_name && move_uploaded_file($_FILES["avatar"]["tmp_name"], $target_file)) {
                    // Upload thành công -> Dùng đường dẫn mới
                    $finalAvatar = $target_file;

                    // (Tùy chọn) Xóa ảnh cũ để đỡ rác server
                    // if (file_exists($author['avatar'])) unlink($author['avatar']);
                }
            }

            // --- CHUẨN BỊ DỮ LIỆU ---
            $data = [
                'name' => $_POST['name'],
                'nationality' => $_POST['nationality'],
                'bio' => $_POST['bio'],
                'avatar' => $finalAvatar
            ];

            // Lấy mảng giải thưởng (nếu không có thì là mảng rỗng)
            $awards = isset($_POST['awards']) ? $_POST['awards'] : [];

            // Gọi Model cập nhật
            if ($model->updateAuthor($id, $data, $awards)) {
                header("Location: index.php?page=admin-author");
                exit;
            } else {
                echo "Lỗi: Không thể cập nhật tác giả.";
            }
        }

        require_once ROOT_PATH . '/app/Views/admin/author/edit.php';
    }
    // Hàm xóa tác giả
    public function delete()
    {
        // 1. Lấy ID từ URL
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

        // 2. Gọi Model xử lý
        if ($id > 0) {
            $model = new AuthorModel();
            if ($model->deleteAuthor($id)) {
                // Xóa thành công
                // Có thể set session thông báo "Đã xóa thành công" tại đây
            }
        }

        // 3. Quay về trang danh sách
        header("Location: index.php?page=admin-author");
        exit;
    }
}
