<?php
require_once ROOT_PATH . '/app/Models/CategoryModel.php';
require_once ROOT_PATH . '/app/Models/BookModel.php';
class CategoryController
{
    public function index()
    {
        $categoryModel = new CategoryModel();

        // Lấy danh sách danh mục từ DB
        $categories = $categoryModel->getCategoriesWithCount();

        require_once ROOT_PATH . '/app/Views/client/category.php';
    }
    public function detail()
    {
        // 1. Lấy ID danh mục
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        if ($id <= 0) {
            header("Location: index.php?page=categories");
            exit;
        }

        $categoryModel = new CategoryModel();
        $bookModel = new BookModel();

        // 2. Lấy thông tin danh mục hiện tại
        $category = $categoryModel->getCategoryById($id);
        if (!$category) {
            header("Location: index.php?page=categories");
            exit;
        }

        // 3. Lấy dữ liệu cho Sidebar (Danh sách danh mục & NXB)
        $categoriesList = $categoryModel->getCategoriesWithCount();
        $publishersList = $bookModel->getAllPublishers();

        // 4. Nhận tham số Lọc từ URL
        $priceRange = isset($_GET['price']) ? $_GET['price'] : null;
        $publisherId = isset($_GET['publisher']) ? $_GET['publisher'] : null;
        $rating = isset($_GET['rating']) ? $_GET['rating'] : null;
        $sort = isset($_GET['sort']) ? $_GET['sort'] : 'newest';
        $page = isset($_GET['p']) ? (int)$_GET['p'] : 1;

        // 5. Lấy danh sách sách đã lọc
        $books = $bookModel->getBooksByCategoryWithFilter($id, $priceRange, $publisherId, $rating, $sort, $page, 12);

        require_once ROOT_PATH . '/app/Views/client/detail.php';
    }
}
