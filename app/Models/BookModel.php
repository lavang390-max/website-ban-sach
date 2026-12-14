<?php
require_once ROOT_PATH . '/app/config/Database.php';

class BookModel
{
    private $conn;
    private $table = "books";

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function getAllBooks($keyword = '', $categoryId = '', $publisherId = '', $limit = 10, $offset = 0)
    {
        $sql = "SELECT 
                    b.*, 
                    a.name as author_name, 
                    c.name as category_name,
                    p.name as publisher_name
                FROM " . $this->table . " b
                LEFT JOIN authors a ON b.author_id = a.id
                LEFT JOIN categories c ON b.category_id = c.id
                LEFT JOIN publishers p ON b.publisher_id = p.id
                WHERE 1=1";

        // Logic lọc (giữ nguyên)
        if (!empty($keyword)) {
            $sql .= " AND (b.title LIKE :keyword OR b.isbn LIKE :keyword)";
        }
        if (!empty($categoryId)) {
            $sql .= " AND b.category_id = :category_id";
        }
        if (!empty($publisherId)) {
            $sql .= " AND b.publisher_id = :publisher_id";
        }

        // Thêm sắp xếp và giới hạn (Pagination)
        $sql .= " ORDER BY b.created_at DESC LIMIT :limit OFFSET :offset";

        $stmt = $this->conn->prepare($sql);

        // Bind dữ liệu
        if (!empty($keyword)) {
            $searchTerm = "%" . $keyword . "%";
            $stmt->bindParam(':keyword', $searchTerm);
        }
        if (!empty($categoryId)) {
            $stmt->bindParam(':category_id', $categoryId);
        }
        if (!empty($publisherId)) {
            $stmt->bindParam(':publisher_id', $publisherId);
        }

        // Bind Limit & Offset (Lưu ý: PDO cần bind kiểu INT)
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);

        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // 2. Thêm hàm đếm tổng số sách (để tính số trang)
    public function countBooks($keyword = '', $categoryId = '', $publisherId = '')
    {
        $sql = "SELECT COUNT(*) as total FROM " . $this->table . " b WHERE 1=1";

        if (!empty($keyword)) {
            $sql .= " AND (b.title LIKE :keyword OR b.isbn LIKE :keyword)";
        }
        if (!empty($categoryId)) {
            $sql .= " AND b.category_id = :category_id";
        }
        if (!empty($publisherId)) {
            $sql .= " AND b.publisher_id = :publisher_id";
        }

        $stmt = $this->conn->prepare($sql);

        if (!empty($keyword)) {
            $searchTerm = "%" . $keyword . "%";
            $stmt->bindParam(':keyword', $searchTerm);
        }
        if (!empty($categoryId)) {
            $stmt->bindParam(':category_id', $categoryId);
        }
        if (!empty($publisherId)) {
            $stmt->bindParam(':publisher_id', $publisherId);
        }

        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total'];
    }
    // 3. Hàm lấy danh sách Danh mục (để đổ vào dropdown)
    public function getCategories()
    {
        $stmt = $this->conn->prepare("SELECT id, name FROM categories ORDER BY name ASC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // 4. Hàm lấy danh sách NXB (để đổ vào dropdown)
    public function getPublishers()
    {
        $stmt = $this->conn->prepare("SELECT id, name FROM publishers ORDER BY name ASC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // 6. Cập nhật sách
    public function updateBook($id, $data)
    {
        $sql = "UPDATE " . $this->table . " SET 
                    title = :title,
                    isbn = :isbn,
                    price = :price,
                    original_price = :original_price,
                    stock_quantity = :stock_quantity,
                    description = :description,
                    publication_year = :publication_year,
                    image = :image,
                    is_active = :is_active,
                    is_featured = :is_featured,
                    category_id = :category_id,
                    author_id = :author_id,
                    publisher_id = :publisher_id,
                    updated_at = NOW()
                WHERE id = :id";

        $stmt = $this->conn->prepare($sql);

        // Bind tất cả dữ liệu
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':title', $data['title']);
        $stmt->bindParam(':isbn', $data['isbn']);
        $stmt->bindParam(':price', $data['price']);
        $stmt->bindParam(':original_price', $data['original_price']);
        $stmt->bindParam(':stock_quantity', $data['stock_quantity']);
        $stmt->bindParam(':description', $data['description']);
        $stmt->bindParam(':publication_year', $data['publication_year']);
        $stmt->bindParam(':image', $data['image']);
        $stmt->bindParam(':is_active', $data['is_active']);
        $stmt->bindParam(':is_featured', $data['is_featured']);
        $stmt->bindParam(':category_id', $data['category_id']);
        $stmt->bindParam(':author_id', $data['author_id']);
        $stmt->bindParam(':publisher_id', $data['publisher_id']);

        return $stmt->execute();
    }
    // 7. Xóa sách (bảo vệ toàn vẹn lịch sử đơn hàng)
    public function deleteBook($id)
    {
        $book = $this->getBookById($id);

        if ($book) {
            try {
                // Kiểm tra xem sách có trong lịch sử đơn hàng nào không
                $checkSql = "SELECT COUNT(*) FROM order_items WHERE book_id = :id";
                $checkStmt = $this->conn->prepare($checkSql);
                $checkStmt->bindValue(':id', $id, PDO::PARAM_INT);
                $checkStmt->execute();

                if ($checkStmt->fetchColumn() > 0) {
                    // Sách đã có trong lịch sử đơn hàng -> Chuyển sang ngưng kinh doanh (is_active = 0) để bảo toàn dữ liệu
                    $deactSql = "UPDATE " . $this->table . " SET is_active = 0 WHERE id = :id";
                    $deactStmt = $this->conn->prepare($deactSql);
                    $deactStmt->bindValue(':id', $id, PDO::PARAM_INT);
                    return $deactStmt->execute();
                }

                // Nếu chưa có trong đơn hàng nào: xóa ảnh và xóa bản ghi
                if (!empty($book['image']) && file_exists($book['image'])) {
                    @unlink($book['image']);
                }

                $sql = "DELETE FROM " . $this->table . " WHERE id = :id";
                $stmt = $this->conn->prepare($sql);
                $stmt->bindParam(':id', $id);
                return $stmt->execute();
            } catch (PDOException $e) {
                // Phòng ngừa lỗi khóa ngoại: ẩn sách khỏi cửa hàng
                $deactSql = "UPDATE " . $this->table . " SET is_active = 0 WHERE id = :id";
                $deactStmt = $this->conn->prepare($deactSql);
                $deactStmt->bindValue(':id', $id, PDO::PARAM_INT);
                return $deactStmt->execute();
            }
        }
        return false;
    }
    // 8. Thêm sách mới
    public function addBook($data)
    {
        $sql = "INSERT INTO " . $this->table . " 
                (title, slug, isbn, price, original_price, stock_quantity, description, publication_year, image, is_active, is_featured, category_id, author_id, publisher_id)
                VALUES 
                (:title, :slug, :isbn, :price, :original_price, :stock_quantity, :description, :publication_year, :image, :is_active, :is_featured, :category_id, :author_id, :publisher_id)";

        $stmt = $this->conn->prepare($sql);

        // Bind dữ liệu
        $stmt->bindParam(':title', $data['title']);
        $stmt->bindParam(':slug', $data['slug']);
        $stmt->bindParam(':isbn', $data['isbn']);
        $stmt->bindParam(':price', $data['price']);
        $stmt->bindParam(':original_price', $data['original_price']);
        $stmt->bindParam(':stock_quantity', $data['stock_quantity']);
        $stmt->bindParam(':description', $data['description']);
        $stmt->bindParam(':publication_year', $data['publication_year']);
        $stmt->bindParam(':image', $data['image']);
        $stmt->bindParam(':is_active', $data['is_active']);
        $stmt->bindParam(':is_featured', $data['is_featured']);
        $stmt->bindParam(':category_id', $data['category_id']);
        $stmt->bindParam(':author_id', $data['author_id']);
        $stmt->bindParam(':publisher_id', $data['publisher_id']);

        return $stmt->execute();
    }
    public function getAuthors()
    {
        $stmt = $this->conn->prepare("SELECT id, name FROM authors ORDER BY name ASC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    // trang chủ 
    // Lấy sách thuộc danh mục có kèm bộ lọc (Giá, NXB, Rating, Sắp xếp)
    public function getBooksByCategoryWithFilter($categoryId, $priceRange, $publisherId, $rating, $sort, $page, $limit)
    {
        $offset = ($page - 1) * $limit;
        $sql = "SELECT * FROM books WHERE is_active = 1 AND category_id = :cat_id";
        $params = [':cat_id' => $categoryId];

        // 1. Lọc theo Giá (priceRange: '0-100000', '100000-200000', 'over-500000')
        if ($priceRange) {
            $range = explode('-', $priceRange);
            if (count($range) == 2) {
                $sql .= " AND price >= :min_price AND price <= :max_price";
                $params[':min_price'] = $range[0];
                $params[':max_price'] = $range[1];
            } elseif ($priceRange == 'over-500000') { // Ví dụ logic cho giá trên 500k
                $sql .= " AND price > 500000";
            }
        }

        // 2. Lọc theo Nhà xuất bản
        if ($publisherId) {
            $sql .= " AND publisher_id = :pub_id";
            $params[':pub_id'] = $publisherId;
        }

        // 3. Lọc theo Đánh giá (Rating) - Giả sử bạn có cột average_rating
        // Nếu chưa có cột này thì tạm thời bỏ qua hoặc phải JOIN bảng reviews
        if ($rating) {
            // $sql .= " AND average_rating >= :rating";
            // $params[':rating'] = $rating;
        }

        // 4. Sắp xếp
        switch ($sort) {
            case 'price_asc':
                $sql .= " ORDER BY price ASC";
                break;
            case 'price_desc':
                $sql .= " ORDER BY price DESC";
                break;
            case 'name_asc':
                $sql .= " ORDER BY title ASC";
                break;
            case 'newest':
            default:
                $sql .= " ORDER BY created_at DESC";
                break;
        }

        // 5. Phân trang
        $sql .= " LIMIT :limit OFFSET :offset";

        $stmt = $this->conn->prepare($sql);

        // Bind Params
        foreach ($params as $key => $val) {
            $stmt->bindValue($key, $val);
        }
        // Bind Limit & Offset riêng (bắt buộc kiểu INT)
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);

        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Hàm lấy danh sách NXB (Để hiện ở Sidebar)
    // 1. Lấy sách mới phát hành (CÓ KÈM TÊN TÁC GIẢ)
    public function getNewArrivals($limit = 12)
    {
        // b = books, a = authors
        // Lấy tất cả cột của sách (b.*) và lấy tên tác giả (a.name) đặt bí danh là 'author'
        $sql = "SELECT b.*, a.name as author 
                FROM " . $this->table . " b
                LEFT JOIN authors a ON b.author_id = a.id
                ORDER BY b.created_at DESC 
                LIMIT :limit";

        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // 2. Lấy sách theo danh mục (CÓ KÈM TÊN TÁC GIẢ)
    // (Dùng cho trang Chi tiết danh mục bạn vừa làm)
    public function getBooksByCategoryId($categoryId)
    {
        $sql = "SELECT b.*, a.name as author 
                FROM " . $this->table . " b
                LEFT JOIN authors a ON b.author_id = a.id
                WHERE b.category_id = :cat_id 
                ORDER BY b.created_at DESC";

        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':cat_id', $categoryId);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Các hàm phụ để lấy danh sách hiển thị trong ô Select
    public function getAllAuthors()
    {
        $stmt = $this->conn->prepare("SELECT * FROM authors ORDER BY name ASC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAllPublishers()
    {
        $stmt = $this->conn->prepare("SELECT * FROM publishers ORDER BY name ASC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    // 1. Cập nhật hàm lấy sách (Thêm $page và $limit)
    public function getBooksWithFilter($category_id = null, $author_id = null, $publisher_id = null, $sort = 'newest', $page = 1, $limit = 8)
    {
        $offset = ($page - 1) * $limit; // Tính vị trí bắt đầu

        $sql = "SELECT b.*, a.name as author, p.name as publisher 
                FROM " . $this->table . " b
                LEFT JOIN authors a ON b.author_id = a.id
                LEFT JOIN publishers p ON b.publisher_id = p.id
                WHERE 1=1";

        // ... (Giữ nguyên phần cộng chuỗi điều kiện Lọc và Sắp xếp như cũ) ...
        if ($category_id) $sql .= " AND b.category_id = :cate_id";
        if ($author_id)   $sql .= " AND b.author_id = :auth_id";
        if ($publisher_id) $sql .= " AND b.publisher_id = :pub_id";

        switch ($sort) {
            case 'price_asc':
                $sql .= " ORDER BY b.price ASC";
                break;
            case 'price_desc':
                $sql .= " ORDER BY b.price DESC";
                break;
            default:
                $sql .= " ORDER BY b.created_at DESC";
                break;
        }

        // --- THÊM PHÂN TRANG ---
        $sql .= " LIMIT :limit OFFSET :offset";

        $stmt = $this->conn->prepare($sql);

        // Bind tham số cũ
        if ($category_id) $stmt->bindParam(':cate_id', $category_id);
        if ($author_id)   $stmt->bindParam(':auth_id', $author_id);
        if ($publisher_id) $stmt->bindParam(':pub_id', $publisher_id);

        // Bind tham số mới
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // 2. Thêm hàm đếm tổng số sách (Để tính số trang)
    public function countBooksWithFilter($category_id = null, $author_id = null, $publisher_id = null)
    {
        $sql = "SELECT COUNT(*) as total FROM " . $this->table . " b WHERE 1=1";

        if ($category_id) $sql .= " AND b.category_id = :cate_id";
        if ($author_id)   $sql .= " AND b.author_id = :auth_id";
        if ($publisher_id) $sql .= " AND b.publisher_id = :pub_id";

        $stmt = $this->conn->prepare($sql);
        if ($category_id) $stmt->bindParam(':cate_id', $category_id);
        if ($author_id)   $stmt->bindParam(':auth_id', $author_id);
        if ($publisher_id) $stmt->bindParam(':pub_id', $publisher_id);

        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total'];
    }
    // 1. Lấy chi tiết 1 cuốn sách (Kèm Tác giả, NXB, Danh mục)
    public function getBookById($id)
    {
        $sql = "SELECT b.*, 
                       a.name as author_name, 
                       p.name as publisher_name, 
                       c.name as category_name
                FROM " . $this->table . " b
                LEFT JOIN authors a ON b.author_id = a.id
                LEFT JOIN publishers p ON b.publisher_id = p.id
                LEFT JOIN categories c ON b.category_id = c.id
                WHERE b.id = :id";

        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // 2. Lấy sách liên quan (Cùng danh mục, trừ cuốn hiện tại)
    public function getRelatedBooks($categoryId, $currentBookId, $limit = 5)
    {
        $sql = "SELECT b.*, a.name as author_name 
                FROM " . $this->table . " b
                LEFT JOIN authors a ON b.author_id = a.id
                WHERE b.category_id = :cat_id AND b.id != :cur_id
                ORDER BY RAND() LIMIT :limit"; // Random để thay đổi mỗi lần F5

        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':cat_id', $categoryId);
        $stmt->bindParam(':cur_id', $currentBookId);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // 3. Lấy sách cùng tác giả (Trừ cuốn hiện tại)
    public function getBooksByAuthor($authorId, $currentBookId, $limit = 3)
    {
        if (!$authorId) return []; // Nếu không có tác giả thì trả về rỗng

        $sql = "SELECT b.*, a.name as author_name 
                FROM " . $this->table . " b
                LEFT JOIN authors a ON b.author_id = a.id
                WHERE b.author_id = :auth_id AND b.id != :cur_id
                ORDER BY b.created_at DESC LIMIT :limit";

        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':auth_id', $authorId);
        $stmt->bindParam(':cur_id', $currentBookId);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    // Tìm kiếm sách theo từ khóa (Dùng cho Ajax Live Search)
    public function searchBooks($keyword, $limit = 5)
    {
        $keyword = "%" . $keyword . "%";

        // Sửa câu SQL: Nối với bảng authors để lấy tên tác giả (a.name)
        // Lưu ý: b.* là lấy hết cột bảng sách, a.name as author là lấy tên tác giả gán vào biến author
        $sql = "SELECT b.*, a.name as author 
                FROM " . $this->table . " b
                LEFT JOIN authors a ON b.author_id = a.id
                WHERE b.title LIKE :kw OR a.name LIKE :kw 
                ORDER BY b.created_at DESC 
                LIMIT :limit";

        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':kw', $keyword);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    // Lấy tất cả sách của 1 tác giả
    // 1. Sửa hàm lấy sách: Thêm tham số $page và $limit
    public function getBooksByAuthorId($authorId, $page = 1, $limit = 10)
    {
        $offset = ($page - 1) * $limit;

        $sql = "SELECT * FROM books 
                WHERE author_id = :id 
                ORDER BY created_at DESC 
                LIMIT :limit OFFSET :offset";

        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id', $authorId);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // 2. Thêm hàm đếm tổng số sách của tác giả (Để tính số trang)
    public function countBooksByAuthorId($authorId)
    {
        $sql = "SELECT COUNT(*) as total FROM books WHERE author_id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id', $authorId);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total'];
    }
    // app/Models/BookModel.php

    public function getBestSellingBooks($limit = 5)
    {

        // Cách 2: Tính toán chính xác từ bảng chi tiết đơn hàng (order_items)
        // Giả sử bảng order_items có cột: book_id, quantity
        $sql = "SELECT b.*, SUM(oi.quantity) as total_sold 
            FROM books b 
            JOIN order_items oi ON b.id = oi.book_id 
            GROUP BY b.id 
            ORDER BY total_sold DESC 
            LIMIT :limit";

        // Nếu database của bạn chưa có dữ liệu bán hàng, có thể dùng tạm: 
        // "SELECT * FROM books ORDER BY view_count DESC LIMIT :limit"

        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    // 1. Lấy sách đang giảm giá (Giả lập cho phần Combo)
    public function getDiscountedBooks($limit = 3)
    {
        // Lấy sách có giá cũ lớn hơn giá hiện tại, sắp xếp theo mức giảm nhiều nhất
        // Use `original_price` column (existing schema) and handle NULLs
        $sql = "SELECT *, (COALESCE(original_price,0) - price) as discount_amount 
            FROM books 
            WHERE COALESCE(original_price,0) > price 
            ORDER BY discount_amount DESC 
            LIMIT :limit";

        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // 2. Lấy sách mới nhất
    public function getNewBooks($limit = 2)
    {
        $sql = "SELECT * FROM books ORDER BY id DESC LIMIT :limit";

        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
