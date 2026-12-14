<?php
require_once ROOT_PATH . '/app/Models/BannerModel.php';
require_once ROOT_PATH . '/app/Models/BookModel.php';
require_once ROOT_PATH . '/app/Models/BlogModel.php';
require_once ROOT_PATH . '/app/Models/CategoryModel.php';

class HomeController
{
    public function index()
    {
        $bannerModel = new BannerModel();
        $bookModel = new BookModel();
        $blogModel = new BlogModel();
        $categoryModel = new CategoryModel();

        // 1. Lấy dữ liệu Sách & Banner
        $bestSellers = $bookModel->getBestSellingBooks(5);
        $newBooks = $bookModel->getNewArrivals(8);
        $combos = $bookModel->getDiscountedBooks(3);

        $mainBanner = $bannerModel->getBannerByPosition('home_slider');
        $subBannerTop = $bannerModel->getBannerByPosition('sidebar');
        $subBannerBottom = $bannerModel->getBannerByPosition('popup');
        $latestPosts = $blogModel->getLatestPosts(3);

        // --- 2. XỬ LÝ DANH MỤC (Kết hợp Giao diện đẹp + Logic Database) ---

        // A. Lấy tất cả danh mục từ CSDL để lấy ID thật
        $dbCategories = $categoryModel->getAllCategories();

        // B. Mảng giao diện bạn muốn (Icon + Màu)
        $uiCategories = [
            ['icon' => 'fa-solid fa-arrow-trend-up', 'color' => 'blue', 'name' => 'Kinh Tế'],
            ['icon' => 'fa-solid fa-book-open-reader', 'color' => 'purple', 'name' => 'Văn Học'],
            ['icon' => 'fa-solid fa-shapes', 'color' => 'yellow', 'name' => 'Thiếu Nhi'],
            ['icon' => 'fa-solid fa-brain', 'color' => 'green', 'name' => 'Kỹ Năng'],
            ['icon' => 'fa-solid fa-language', 'color' => 'red', 'name' => 'Ngoại Ngữ'],
            ['icon' => 'fa-solid fa-graduation-cap', 'color' => 'orange', 'name' => 'Giáo Khoa'],
        ];

        $categories = [];

        // C. Ghép ID từ Database vào Mảng giao diện
        foreach ($uiCategories as $uiCat) {
            $matchedId = 0; // Mặc định là 0 nếu không tìm thấy

            // Tìm trong DB xem có danh mục nào tên giống vậy không
            foreach ($dbCategories as $dbCat) {
                // So sánh tên (chuyển về chữ thường, bỏ khoảng trắng thừa để so sánh chính xác)
                if (mb_strtolower(trim($dbCat['name'])) == mb_strtolower(trim($uiCat['name']))) {
                    $matchedId = $dbCat['id'];
                    break;
                }
            }

            // Thêm ID vào mảng giao diện
            $uiCat['id'] = $matchedId;
            $categories[] = $uiCat;
        }

        // 3. Load View
        require_once ROOT_PATH . '/app/Views/client/home.php';
    }
}
