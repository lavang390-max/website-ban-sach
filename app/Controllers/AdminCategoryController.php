<?php
require_once ROOT_PATH . '/app/Helpers/upload.php';
// app/Controllers/AdminCategoryController.php
require_once ROOT_PATH . '/app/Models/CategoryModel.php';

class AdminCategoryController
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
        $categoryModel = new CategoryModel();

        // 1. Lấy từ khóa tìm kiếm
        $keyword = isset($_GET['keyword']) ? trim($_GET['keyword']) : '';

        // 2. Lấy danh sách danh mục từ DB
        $categories = $categoryModel->getAllCategories($keyword);

        // 3. Lấy tổng số danh mục
        $totalCategories = $categoryModel->countCategories();

        // 4. Load View
        require_once ROOT_PATH . '/app/Views/admin/category/index.php';
    }
    // Hàm tạo slug (Copy từ BookController hoặc đưa vào Helper dùng chung)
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

    // THÊM HÀM EDIT
    public function edit()
    {
        $categoryModel = new CategoryModel();

        // 1. Lấy ID từ URL
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $category = $categoryModel->getCategoryById($id);

        if (!$category) {
            header("Location: index.php?page=admin-category");
            exit;
        }

        // 2. Xử lý khi Submit Form
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            // Mặc định: Giữ nguyên cái cũ
            $finalIcon = $category['icon'];

            // ƯU TIÊN 1: Kiểm tra xem có upload ảnh mới không
            if (isset($_FILES['icon_file']) && $_FILES['icon_file']['error'] == 0) {
                $target_dir = "uploads/categories/";
                if (!file_exists($target_dir)) mkdir($target_dir, 0777, true);

                $file_name = safe_image_filename($_FILES["icon_file"]);
                $target_file = $target_dir . $file_name;

                if ($file_name && move_uploaded_file($_FILES["icon_file"]["tmp_name"], $target_file)) {
                    $finalIcon = $target_file; // Nếu upload thành công thì lấy đường dẫn ảnh
                }
            }
            // ƯU TIÊN 2: Nếu không upload ảnh, kiểm tra xem có nhập text icon không
            elseif (!empty($_POST['icon_text'])) {
                $finalIcon = trim($_POST['icon_text']); // Lấy chuỗi text (VD: fa-book)
            }

            // Xử lý Slug
            $slug = !empty($_POST['slug']) ? $_POST['slug'] : $this->createSlug($_POST['name']);

            $data = [
                'name' => $_POST['name'],
                'slug' => $slug,
                'description' => $_POST['description'],
                'status' => $_POST['status'],
                'icon' => $finalIcon // Dùng biến đã xử lý logic ở trên
            ];

            if ($categoryModel->updateCategory($id, $data)) {
                header("Location: index.php?page=admin-category");
                exit;
            } else {
                echo "Lỗi: Không thể cập nhật danh mục.";
            }
        }

        require_once ROOT_PATH . '/app/Views/admin/category/edit.php';
    }


    // Hàm xóa danh mục (làm sẵn luôn)
    public function delete()
    {
        // 1. Lấy ID
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

        if ($id > 0) {
            $categoryModel = new CategoryModel();

            // 2. Gọi Model xóa
            if ($categoryModel->deleteCategory($id)) {
                // Xóa thành công
            } else {
                // Xóa thất bại (có thể hiện thông báo lỗi nếu muốn)
            }
        }

        // 3. Quay về trang danh sách
        header("Location: index.php?page=admin-category");
        exit;
    }
    // HÀM THÊM MỚI
    public function create()
    {
        $categoryModel = new CategoryModel();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            // Mặc định icon là cái folder nếu không nhập gì
            $finalIcon = 'fa-folder';

            // 1. Kiểm tra Upload ảnh
            if (isset($_FILES['icon_file']) && $_FILES['icon_file']['error'] == 0) {
                $target_dir = "uploads/categories/";
                if (!file_exists($target_dir)) mkdir($target_dir, 0777, true);

                $file_name = safe_image_filename($_FILES["icon_file"]);
                $target_file = $target_dir . $file_name;

                if ($file_name && move_uploaded_file($_FILES["icon_file"]["tmp_name"], $target_file)) {
                    $finalIcon = $target_file;
                }
            }
            // 2. Nếu không upload, kiểm tra Text Icon
            elseif (!empty($_POST['icon_text'])) {
                $finalIcon = trim($_POST['icon_text']);
            }

            // 3. Tạo Slug tự động nếu không nhập
            $slug = !empty($_POST['slug']) ? $_POST['slug'] : $this->createSlug($_POST['name']);

            $data = [
                'name' => $_POST['name'],
                'slug' => $slug,
                'description' => $_POST['description'],
                'status' => isset($_POST['status']) ? (int)$_POST['status'] : 1, // Mặc định là hiện (1)
                'icon' => $finalIcon
            ];

            if ($categoryModel->addCategory($data)) {
                header("Location: index.php?page=admin-category");
                exit;
            } else {
                echo "Lỗi: Không thể thêm danh mục.";
            }
        }

        require_once ROOT_PATH . '/app/Views/admin/category/create.php';
    }
}
