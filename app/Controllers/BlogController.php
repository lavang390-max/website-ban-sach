<?php
require_once ROOT_PATH . '/app/Helpers/upload.php';
require_once ROOT_PATH . '/app/Models/PostModel.php';
require_once ROOT_PATH . '/app/Models/BookModel.php';

class BlogController
{

    public function index()
    {
        $postModel = new PostModel();
        $bookModel = new BookModel();

        // 1. Lấy bài Featured
        $featuredPost = $postModel->getFeaturedPost();
        $featuredId = $featuredPost ? $featuredPost['id'] : 0;

        // 2. Lấy danh sách bài viết
        $category = isset($_GET['cat']) ? $_GET['cat'] : 'Tất cả';
        $page = isset($_GET['p']) ? (int)$_GET['p'] : 1;
        $limit = 5;

        $posts = $postModel->getPosts($limit, $page, $featuredId, $category);
        $total_posts = $postModel->countPosts($featuredId, $category);
        $total_pages = ceil($total_posts / $limit);

        // 3. Sidebar: Đọc nhiều & Sách Hot Deal
        $mostRead = $postModel->getMostReadPosts(4);

        // Lấy 1 quyển sách ngẫu nhiên làm Hot Deal (nếu hàm getNewArrivals có sẵn)
        // Nếu chưa có hàm này, bạn có thể tạo tạm hoặc query đơn giản
        $hotDealBook = null;
        if (method_exists($bookModel, 'getNewArrivals')) {
            $temp = $bookModel->getNewArrivals(1);
            $hotDealBook = $temp[0] ?? null;
        }

        require_once ROOT_PATH . '/app/Views/client/blog.php';
    }
    // Trang Chi tiết bài viết (MỚI)
    public function detail()
    {
        // 1. CHẶN TRUY CẬP: Bắt buộc đăng nhập
        $this->requireLogin();

        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        if ($id <= 0) {
            header("Location: index.php?page=blog");
            exit;
        }

        $postModel = new PostModel();
        $bookModel = new BookModel();

        // Lấy chi tiết bài viết
        $post = $postModel->getPostById($id);
        if (!$post) {
            header("Location: index.php?page=blog");
            exit;
        }

        // Lấy bài viết liên quan (Bottom)
        $relatedPosts = $postModel->getRelatedPosts($post['category'], $id);

        // --- DỮ LIỆU CHO SIDEBAR ---
        // 1. Bài viết nổi bật (Top Views)
        $popularPosts = $postModel->getMostReadPosts(3);

        // 2. Sách được nhắc đến (Lấy ngẫu nhiên 1 cuốn làm quảng cáo)
        // (Giả sử bạn lấy cuốn sách mới nhất)
        $suggestedBook = null;
        if (method_exists($bookModel, 'getNewArrivals')) {
            $books = $bookModel->getNewArrivals(1);
            $suggestedBook = $books[0] ?? null;
        }

        require_once ROOT_PATH . '/app/Views/client/blogdetail.php';
    }

    // Kiểm tra đăng nhập, chuyển hướng nếu chưa login
    protected function requireLogin()
    {
        if (session_status() == PHP_SESSION_NONE) {
            @session_start();
        }
        if (!isset($_SESSION['user'])) {
            header('Location: index.php?page=login');
            exit;
        }
    }
    // Hiển thị trang Tạo bài viết
    public function create()
    {
        // 1. Bắt buộc đăng nhập
        $this->requireLogin();

        // 2. Lấy danh sách chuyên mục để hiển thị trong Select box
        $categories = ['Review Sách', 'Góc Nhìn', 'Sự Kiện', 'Kỹ Năng', 'Sáng Tác'];

        require_once ROOT_PATH . '/app/Views/client/blogcreate.php';
    }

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

    // 2. Cập nhật hàm store()
    public function store()
    {
        $this->requireLogin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $title = $_POST['title'];
            $category = $_POST['category'];
            $content = $_POST['content'];
            $status = isset($_POST['save_draft']) ? 'draft' : 'pending';

            // --- TẠO SLUG TỪ TIÊU ĐỀ ---
            $slug = $this->createSlug($title);
            // Thêm timestamp để đảm bảo slug không bao giờ trùng
            $slug .= '-' . time();

            // Xử lý Upload ảnh (Giữ nguyên logic cũ của bạn)
            $thumbnail = '';
            if (isset($_FILES['thumbnail']) && $_FILES['thumbnail']['error'] == 0) {
                $target_dir = "uploads/posts/";
                if (!file_exists($target_dir)) mkdir($target_dir, 0777, true); // Tạo thư mục nếu chưa có

                $file_name = safe_image_filename($_FILES["thumbnail"]);
                $target_file = $target_dir . $file_name;
                if ($file_name && move_uploaded_file($_FILES["thumbnail"]["tmp_name"], $target_file)) {
                    $thumbnail = $target_file;
                }
            }

            $excerpt = substr(strip_tags($content), 0, 150) . '...';
            $author_name = $_SESSION['user']['name'];
            $user_id = $_SESSION['user']['id'];

            $postModel = new PostModel();

            // Truyền thêm biến $slug vào hàm createPost
            $result = $postModel->createPost($title, $slug, $excerpt, $content, $thumbnail, $category, $author_name, $user_id, $status);

            if ($result) {
                $msg = ($status == 'draft') ? 'Đã lưu bản nháp!' : 'Bài viết đã được gửi duyệt!';
                echo "<script>alert('$msg'); window.location.href='index.php?page=blog';</script>";
            } else {
                echo "<script>alert('Lỗi hệ thống!'); window.history.back();</script>";
            }
        }
    }
}
