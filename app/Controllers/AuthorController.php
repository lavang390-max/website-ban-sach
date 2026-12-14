<?php
require_once ROOT_PATH . '/app/Models/AuthorModel.php';
require_once ROOT_PATH . '/app/Models/BookModel.php';
class AuthorController
{
    public function index()
    {
        $authorModel = new AuthorModel();

        // 1. Nhận tham số từ URL
        $keyword = isset($_GET['q']) ? trim($_GET['q']) : '';
        $sort    = isset($_GET['sort']) ? $_GET['sort'] : 'popular';
        $page    = isset($_GET['p']) ? (int)$_GET['p'] : 1;
        $limit   = 9; // Hiển thị 9 tác giả mỗi trang

        // 2. Lấy dữ liệu
        $authors = $authorModel->getAuthors($keyword, $sort, $limit, $page);
        $total_authors = $authorModel->countAuthors($keyword);
        $total_pages = ceil($total_authors / $limit);

        // 3. Gọi View
        require_once ROOT_PATH . '/app/Views/client/author.php';
    }
    // Trang Chi tiết Tác giả
    public function detail()
    {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        if ($id <= 0) {
            header("Location: index.php?page=authors");
            exit;
        }

        $authorModel = new AuthorModel();
        $bookModel = new BookModel();

        // 1. Lấy thông tin tác giả
        $author = $authorModel->getAuthorById($id);
        if (!$author) {
            header("Location: index.php?page=author");
            exit;
        }

        // 2. XỬ LÝ PHÂN TRANG
        $limit = 10; // Lấy 10 quyển mỗi trang
        $page = isset($_GET['p']) ? (int)$_GET['p'] : 1;
        if ($page < 1) $page = 1;

        // Lấy danh sách sách theo trang
        $books = $bookModel->getBooksByAuthorId($id, $page, $limit);

        // Tính tổng số trang
        $total_books = $bookModel->countBooksByAuthorId($id);
        $total_pages = ceil($total_books / $limit);

        // 3. Lấy tác giả tương tự (Giữ nguyên)
        $related_authors = $authorModel->getAuthors('', 'popular', 4, 1);

        require_once ROOT_PATH . '/app/Views/client/authordetail.php';
    }
}
