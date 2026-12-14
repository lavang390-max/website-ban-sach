<?php
require_once ROOT_PATH . '/app/Helpers/upload.php';
// controllers/AdminBookController.php
require_once ROOT_PATH . '/app/Models/BookModel.php';
require_once ROOT_PATH . '/app/config/Database.php';
require_once ROOT_PATH . '/app/Models/CategoryModel.php';
require_once ROOT_PATH . '/app/Models/PublisherModel.php';
require_once ROOT_PATH . '/app/Models/AuthorModel.php';
class AdminBookController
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
        $bookModel = new BookModel();

        // 1. Lấy tham số lọc
        $keyword = isset($_GET['keyword']) ? trim($_GET['keyword']) : '';
        $categoryId = isset($_GET['category_id']) ? $_GET['category_id'] : '';
        $publisherId = isset($_GET['publisher_id']) ? $_GET['publisher_id'] : '';

        // 2. Lấy tham số phân trang
        $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10; // Mặc định 10 dòng
        $page = isset($_GET['page_num']) ? (int)$_GET['page_num'] : 1; // Trang hiện tại
        if ($page < 1) $page = 1;

        // 3. Tính toán Offset
        $offset = ($page - 1) * $limit;

        // 4. Lấy dữ liệu
        $totalBooks = $bookModel->countBooks($keyword, $categoryId, $publisherId); // Tổng số sách
        $totalPages = ceil($totalBooks / $limit); // Tổng số trang
        $books = $bookModel->getAllBooks($keyword, $categoryId, $publisherId, $limit, $offset);

        // 5. Lấy dữ liệu dropdown (giữ nguyên)
        $categories = $bookModel->getCategories();
        $publishers = $bookModel->getPublishers();

        require_once ROOT_PATH . '/app/Views/admin/book/index.php';
    }
    public function edit()
    {
        $bookModel = new BookModel();
        $authorModel = new AuthorModel();
        $categoryModel = new CategoryModel();
        $publisherModel = new PublisherModel();

        // 2. Lấy ID từ URL và kiểm tra sách tồn tại
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $book = $bookModel->getBookById($id);

        if (!$book) {
            // Nếu không tìm thấy ID, quay về trang danh sách
            header("Location: index.php?page=admin-book");
            exit;
        }

        // 3. Lấy dữ liệu cho các Dropdown (Để hiển thị trong View)
        $authors = $authorModel->getAllAuthors();         // Lấy danh sách tác giả
        $categories = $categoryModel->getAllCategories(); // Lấy danh sách thể loại
        $publishers = $publisherModel->getAllPublishers(); // Lấy danh sách NXB

        // 4. Xử lý khi người dùng bấm nút "Cập nhật" (POST)
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            // --- XỬ LÝ ẢNH BÌA ---
            $imagePath = $book['image']; // Mặc định giữ nguyên ảnh cũ

            // Nếu người dùng có chọn ảnh mới
            if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
                $target_dir = "uploads/books/";
                if (!file_exists($target_dir)) mkdir($target_dir, 0777, true);

                $file_name = safe_image_filename($_FILES["image"]);
                $target_file = $target_dir . $file_name;

                if ($file_name && move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
                    $imagePath = $target_file; // Cập nhật đường dẫn mới

                    // (Tùy chọn) Xóa ảnh cũ để tiết kiệm dung lượng
                    // if (!empty($book['image']) && file_exists($book['image'])) {
                    //    unlink($book['image']);
                    // }
                }
            }

            // --- XỬ LÝ DỮ LIỆU INPUT ---
            // Kiểm tra rỗng cho các khóa ngoại (Author, Category, Publisher)
            // Nếu value="" thì gán là NULL để tránh lỗi SQL
            $authorId = !empty($_POST['author_id']) ? $_POST['author_id'] : null;
            $categoryId = !empty($_POST['category_id']) ? $_POST['category_id'] : null;
            $publisherId = !empty($_POST['publisher_id']) ? $_POST['publisher_id'] : null;

            $data = [
                'title' => $_POST['title'],
                'isbn' => $_POST['isbn'] ?? '',
                'price' => $_POST['price'],
                'original_price' => !empty($_POST['original_price']) ? $_POST['original_price'] : $_POST['price'],
                'stock_quantity' => $_POST['stock'],
                'description' => $_POST['description'],
                'publication_year' => $_POST['year'],
                'image' => $imagePath, // Ảnh mới hoặc cũ
                'is_active' => isset($_POST['is_active']) ? 1 : 0,
                'is_featured' => isset($_POST['is_featured']) ? 1 : 0,
                'category_id' => $categoryId,
                'author_id' => $authorId,
                'publisher_id' => $publisherId
            ];

            // Gọi Model để cập nhật vào Database
            if ($bookModel->updateBook($id, $data)) {
                // Thành công -> Chuyển hướng về danh sách
                header("Location: index.php?page=admin-book&msg=success");
                exit;
            } else {
                echo "<script>alert('Lỗi: Không thể cập nhật sách.');</script>";
            }
        }

        // 5. Load View hiển thị
        require_once ROOT_PATH . '/app/Views/admin/book/edit.php';
    }
    public function delete()
    {
        // 1. Lấy ID từ URL
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

        if ($id > 0) {
            $bookModel = new BookModel();

            // 2. Gọi Model để xóa
            if ($bookModel->deleteBook($id)) {
                // Xóa thành công
                // Có thể thêm session flash message ở đây nếu muốn
            }
        }

        // 3. Quay về trang danh sách (dù xóa được hay không)
        header("Location: index.php?page=admin-book");
        exit;
    }
    // Hàm hỗ trợ tạo Slug không dấu (Private)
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
        return $str . '-' . time(); // Thêm time để tránh trùng lặp
    }

    // THÊM HÀM create
    public function create()
    {
        $bookModel = new BookModel();

        // 1. Lấy dữ liệu cho Dropdown
        $categories = $bookModel->getCategories();
        $publishers = $bookModel->getPublishers();
        // Giả sử có hàm getAuthors (nếu chưa có thì thêm vào Model tương tự getCategories)
        // $authors = $bookModel->getAuthors(); 
        // Tạm thời dùng mảng rỗng nếu chưa viết hàm getAuthors
        $authors = $bookModel->getAuthors();

        // 2. Xử lý khi bấm nút Lưu (POST)
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $imagePath = ''; // Mặc định rỗng

            // Xử lý Upload ảnh
            if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
                $target_dir = "uploads/books/";
                if (!file_exists($target_dir)) mkdir($target_dir, 0777, true);

                $file_name = safe_image_filename($_FILES["image"]);
                $target_file = $target_dir . $file_name;

                if ($file_name && move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
                    $imagePath = $target_file;
                }
            }

            // Chuẩn bị dữ liệu
            $data = [
                'title' => $_POST['title'],
                'slug' => $this->createSlug($_POST['title']),
                'isbn' => $_POST['isbn'] ?? '',
                'author_id' => !empty($_POST['author_id']) ? $_POST['author_id'] : null,
                'category_id' => !empty($_POST['category_id']) ? $_POST['category_id'] : null,
                'publisher_id' => !empty($_POST['publisher_id']) ? $_POST['publisher_id'] : null,
                'publication_year' => $_POST['year'] ?? null,
                'description' => $_POST['description'] ?? '',
                'price' => $_POST['price'],
                'original_price' => !empty($_POST['original_price']) ? $_POST['original_price'] : $_POST['price'],
                'stock_quantity' => $_POST['stock'],
                'is_active' => isset($_POST['is_active']) ? 1 : 0,
                'is_featured' => isset($_POST['is_featured']) ? 1 : 0,
                'image' => $imagePath
            ];

            if ($bookModel->addBook($data)) {
                header("Location: index.php?page=admin-book");
                exit;
            } else {
                echo "Lỗi: Không thể thêm sách.";
            }
        }

        require_once ROOT_PATH . '/app/Views/admin/book/create.php';
    }
}
