<?php
require_once ROOT_PATH . '/app/Models/BookModel.php';
require_once ROOT_PATH . '/app/Models/CategoryModel.php';
require_once ROOT_PATH . '/app/Models/ReviewModel.php';
class NewArrivalsController
{
    public function newArrivals()
    {
        $bookModel = new BookModel();
        $cateModel = new CategoryModel();

        // 1. Lấy tham số lọc
        $cate_id = isset($_GET['cate']) && $_GET['cate'] != '' ? $_GET['cate'] : null;
        $auth_id = isset($_GET['author']) && $_GET['author'] != '' ? $_GET['author'] : null;
        $pub_id  = isset($_GET['publisher']) && $_GET['publisher'] != '' ? $_GET['publisher'] : null;
        $sort    = isset($_GET['sort']) ? $_GET['sort'] : 'newest';

        // 2. Xử lý Phân trang
        $limit = 8; // Số sách mỗi trang (Ví dụ: 8 cuốn)
        $page = isset($_GET['p']) ? (int)$_GET['p'] : 1;
        if ($page < 1) $page = 1;

        // 3. Lấy dữ liệu
        // Lấy danh sách sách của trang hiện tại
        $books = $bookModel->getBooksWithFilter($cate_id, $auth_id, $pub_id, $sort, $page, $limit);

        // Đếm tổng số sách để tính tổng số trang
        $total_records = $bookModel->countBooksWithFilter($cate_id, $auth_id, $pub_id);
        $total_pages = ceil($total_records / $limit);

        // Lấy dữ liệu cho dropdown lọc
        $categories = $cateModel->getCategoriesWithCount();
        $authors    = $bookModel->getAllAuthors();
        $publishers = $bookModel->getAllPublishers();

        require_once ROOT_PATH . '/app/Views/client/new_arrivals.php';
    }
    // ...
    public function productDetail()
    {
        // 1. Lấy ID từ URL
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

        $bookModel = new BookModel();

        // 2. Lấy thông tin sách
        $book = $bookModel->getBookById($id);

        // Nếu không tìm thấy sách -> Chuyển hướng về trang chủ hoặc báo lỗi
        if (!$book) {
            header("Location: index.php");
            exit;
        }

        // 3. Tăng lượt xem (Optional - Nếu bạn có cột view_count)
        // $bookModel->increaseViewCount($id);

        // 4. Lấy sách liên quan & cùng tác giả
        $related_books = $bookModel->getRelatedBooks($book['category_id'], $id);
        $same_author_books = $bookModel->getBooksByAuthor($book['author_id'], $id);

        // 5. Giả lập Reviews (Vì bạn chưa có bảng reviews, ta tạo mảng giả để không vỡ giao diện)
        $reviewModel = new ReviewModel();

        // Lấy danh sách review và thống kê
        $reviews = $reviewModel->getReviewsByBook($book['id']);
        $reviewStats = $reviewModel->getReviewStats($book['id']);

        // 6. Gửi dữ liệu sang View
        require_once ROOT_PATH . '/app/Views/client/product_detail.php';
    }
    // Xử lý Ajax Tìm kiếm (Live Search)
    public function searchAjax()
    {
        header('Content-Type: application/json');

        $keyword = isset($_GET['q']) ? trim($_GET['q']) : '';

        if (!empty($keyword)) {
            $bookModel = new BookModel();
            $results = $bookModel->searchBooks($keyword);

            // Trả về JSON
            echo json_encode([
                'status' => true,
                'data' => $results
            ]);
        } else {
            echo json_encode(['status' => false, 'data' => []]);
        }
        exit; // Quan trọng: Dừng code tại đây để không render thêm HTML thừa
    }
}
