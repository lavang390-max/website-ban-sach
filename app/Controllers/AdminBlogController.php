<?php
require_once ROOT_PATH . '/app/Helpers/upload.php';
require_once ROOT_PATH . '/app/Models/BlogModel.php';

class AdminBlogController
{
    public function __construct()
    {
        if (!isset($_SESSION['admin_logged_in']) && (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin')) {
            header("Location: index.php?page=admin-login");
            exit;
        }
        $_SESSION['admin_logged_in'] = true;
    }

    // --- HÀM HỖ TRỢ TẠO SLUG (Giống bên BlogController) ---
    private function createSlug($str)
    {
        $str = trim(mb_strtolower($str));
        $str = preg_replace('/(à|á|ạ|ả|ã|â|ầ|ấ|ậ|ẩ|ẫ|ă|ằ|ắ|ặ|ẳ|ẵ)/', 'a', $str);
        $str = preg_replace('/(è|é|ẹ|ẻ|ẽ|ê|ề|ế|ệ|ể|ễ)/', 'e', $str);
        $str = preg_replace('/(ì|í|ị|ỉ|ĩ)/', 'i', $str);
        $str = preg_replace('/(ò|ó|ọ|ỏ|õ|ô|ồ|ố|ộ|ổ|ỗ|ơ|ờ|ớ|ợ|ở|ỡ)/', 'o', $str);
        $str = preg_replace('/(ù|ú|ụ|ủ|ũ|ư|ừ|ứ|ự|ử|ữ)/', 'u', $str);
        $str = preg_replace('/(ỳ|ý|ỵ|ỷ|ỹ)/', 'y', $str);
        $str = preg_replace('/(đ)/', 'd', $str);
        $str = preg_replace('/[^a-z0-9-\s]/', '', $str);
        $str = preg_replace('/([\s]+)/', '-', $str);
        return $str;
    }

    public function manageBlogs()
    {
        $blogModel = new BlogModel();
        $keyword = $_GET['search'] ?? '';
        $status = $_GET['status'] ?? 'all';
        $page = isset($_GET['p']) ? (int)$_GET['p'] : 1;
        $limit = 10;
        $offset = ($page - 1) * $limit;

        $posts = $blogModel->getAllPosts($keyword, $status, $limit, $offset);
        $totalPosts = $blogModel->countPosts($keyword, $status);
        $totalPages = ceil($totalPosts / $limit);

        require_once ROOT_PATH . '/app/Views/admin/blog/index.php';
    }

    public function approveBlog()
    {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        if ($id > 0) {
            $blogModel = new BlogModel();
            $blogModel->updateStatus($id, 'published');
        }
        header("Location: index.php?page=admin-blog-manage");
        exit;
    }

    public function rejectBlog()
    {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        if ($id > 0) {
            $blogModel = new BlogModel();
            $blogModel->updateStatus($id, 'rejected');
        }
        header("Location: index.php?page=admin-blog-manage");
        exit;
    }

    public function searchBlogAjax()
    {
        $keyword = $_GET['search'] ?? '';
        $status = $_GET['status'] ?? 'all';
        $limit = 10;
        $offset = 0;

        $blogModel = new BlogModel();
        $posts = $blogModel->getAllPosts($keyword, $status, $limit, $offset);

        require_once ROOT_PATH . '/app/Views/admin/blog/blog-table-rows.php';
        exit;
    }

    public function createBlog()
    {
        require_once ROOT_PATH . '/app/Views/admin/blog/blog-create.php';
    }

    // --- SỬA LỖI CHÍNH TẠI HÀM NÀY ---
    public function storeBlog()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {

            // 1. Xử lý Upload Ảnh
            $thumbnailPath = '';
            if (isset($_FILES['thumbnail']) && $_FILES['thumbnail']['error'] == 0) {
                // Sửa đường dẫn upload cho đúng với cấu trúc dự án
                $targetDir = "uploads/blog/";
                // Kiểm tra thư mục, nếu chưa có thì tạo
                if (!file_exists($targetDir)) {
                    mkdir($targetDir, 0777, true);
                }

                $fileName = safe_image_filename($_FILES["thumbnail"]);
                $targetFile = $targetDir . $fileName;

                if ($fileName && move_uploaded_file($_FILES["thumbnail"]["tmp_name"], $targetFile)) {
                    $thumbnailPath = $targetFile;
                }
            }

            // 2. Chuẩn bị dữ liệu
            $title = trim($_POST['title']);
            $content = trim($_POST['content']);
            $excerpt = trim($_POST['excerpt']);
            $category = $_POST['category'];
            $status = $_POST['status'];

            // Lấy thông tin người đăng (Admin)
            $currUser = $_SESSION['admin_user'] ?? $_SESSION['user'] ?? null;
            $userId = $currUser['id'] ?? null;
            $authorName = $currUser['name'] ?? 'Admin';

            // 3. Tạo Slug (Quan trọng - thiếu cái này là lỗi Duplicate entry '')
            $slug = $this->createSlug($title) . '-' . time();

            // 4. Gọi Model (Truyền đúng 9 tham số lẻ, KHÔNG truyền mảng)
            $blogModel = new BlogModel();

            $result = $blogModel->createPost(
                $title,
                $slug,          // Tham số thứ 2
                $excerpt,
                $content,
                $thumbnailPath, // Tham số thứ 5
                $category,
                $authorName,
                $userId,
                $status         // Tham số thứ 9
            );

            if ($result) {
                header("Location: index.php?page=admin-blog-manage");
                exit;
            } else {
                echo "<script>alert('Có lỗi xảy ra khi lưu bài viết!'); window.history.back();</script>";
            }
        }
    }
    public function deleteBlog()
    {
        // 1. Lấy ID từ URL (VD: index.php?page=admin-blog-delete&id=5)
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

        if ($id > 0) {
            $blogModel = new BlogModel();

            // 2. Gọi hàm xóa trong Model
            if ($blogModel->deletePost($id)) {
                // Xóa thành công
                // (Có thể thêm code set thông báo Session tại đây nếu muốn)
            } else {
                // Xóa thất bại
                echo "<script>alert('Lỗi: Không thể xóa bài viết này!');</script>";
            }
        }

        // 3. Quay về trang quản lý
        header("Location: index.php?page=admin-blog-manage");
        exit;
    }
}
