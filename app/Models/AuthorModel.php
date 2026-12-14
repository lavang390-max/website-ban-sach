<?php
require_once ROOT_PATH . '/app/config/Database.php';

class AuthorModel
{
    private $conn;
    private $table = "authors";
    private $table_awards = "author_awards";

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    // 1. Lấy danh sách tác giả
    public function getAllAuthors()
    {
        $sql = "SELECT * FROM authors ORDER BY name ASC"; // Nên sắp xếp theo tên cho dễ tìm
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Lấy chi tiết tác giả + Đếm sách + Lấy giải thưởng
    public function getAuthorById($id)
    {
        // BƯỚC 1: Lấy thông tin cơ bản + Đếm số sách (JOIN bảng books)
        $sql = "SELECT a.*, COUNT(b.id) as book_count 
                FROM " . $this->table . " a 
                LEFT JOIN books b ON a.id = b.author_id 
                WHERE a.id = :id 
                GROUP BY a.id";

        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        $author = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($author) {
            // BƯỚC 2: Lấy danh sách giải thưởng (Logic cũ của bạn)
            // Lưu ý: Nếu bảng awards có cột 'year' hay 'description', bạn nên lấy thêm để hiển thị cho đẹp
            // Ở đây tôi lấy * (tất cả) thay vì chỉ award_name để có nhiều dữ liệu hiển thị hơn
            $stmtAward = $this->conn->prepare("SELECT * FROM " . $this->table_awards . " WHERE author_id = :id");
            $stmtAward->bindParam(':id', $id);
            $stmtAward->execute();

            // Lấy tất cả thông tin giải thưởng (tên, năm, mô tả...)
            $author['awards'] = $stmtAward->fetchAll(PDO::FETCH_ASSOC);
        }

        return $author;
    }

    // 3. Thêm tác giả mới
    public function addAuthor($data, $awards = [])
    {
        // Insert tác giả
        $sql = "INSERT INTO " . $this->table . " (name, nationality, bio, avatar) VALUES (:name, :nationality, :bio, :avatar)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':name', $data['name']);
        $stmt->bindParam(':nationality', $data['nationality']);
        $stmt->bindParam(':bio', $data['bio']);
        $stmt->bindParam(':avatar', $data['avatar']);

        if ($stmt->execute()) {
            $author_id = $this->conn->lastInsertId();
            $this->saveAwards($author_id, $awards); // Lưu giải thưởng
            return true;
        }
        return false;
    }

    /// 4. Cập nhật tác giả
    public function updateAuthor($id, $data, $awards = [])
    {
        // Cập nhật thông tin cơ bản
        $sql = "UPDATE " . $this->table . " SET 
                    name = :name, 
                    nationality = :nationality, 
                    bio = :bio, 
                    avatar = :avatar 
                WHERE id = :id";

        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':name', $data['name']);
        $stmt->bindParam(':nationality', $data['nationality']);
        $stmt->bindParam(':bio', $data['bio']);
        $stmt->bindParam(':avatar', $data['avatar']);

        if ($stmt->execute()) {
            // Sau khi sửa thông tin chính, cập nhật lại bảng giải thưởng
            $this->saveAwards($id, $awards);
            return true;
        }
        return false;
    }

    // Hàm phụ: Lưu giải thưởng (Logic: Xóa hết cũ -> Thêm mới)
    private function saveAwards($author_id, $awards)
    {
        // 1. Xóa tất cả giải thưởng cũ của tác giả này
        $stmtDel = $this->conn->prepare("DELETE FROM " . $this->table_awards . " WHERE author_id = :aid");
        $stmtDel->execute([':aid' => $author_id]);

        // 2. Thêm lại danh sách mới từ Form gửi lên
        if (!empty($awards)) {
            $sql = "INSERT INTO " . $this->table_awards . " (author_id, award_name) VALUES (:aid, :name)";
            $stmt = $this->conn->prepare($sql);

            foreach ($awards as $awardName) {
                // Chỉ lưu nếu tên giải thưởng không rỗng
                if (!empty(trim($awardName))) {
                    $stmt->execute([
                        ':aid' => $author_id,
                        ':name' => trim($awardName)
                    ]);
                }
            }
        }
    }

    // 6. Xóa tác giả
    public function deleteAuthor($id)
    {
        // BƯỚC 1: Lấy thông tin tác giả để tìm đường dẫn ảnh
        $author = $this->getAuthorById($id);

        if ($author) {
            // BƯỚC 2: Xóa file ảnh avatar trên ổ cứng (nếu tồn tại)
            // Lưu ý: Không xóa nếu là ảnh từ link ngoài (VD: ui-avatars.com)
            if (!empty($author['avatar']) && file_exists($author['avatar'])) {
                unlink($author['avatar']);
            }

            // BƯỚC 3: Xóa các giải thưởng của tác giả này
            // (Nếu Database bạn chưa set ON DELETE CASCADE thì dòng này rất quan trọng)
            $stmtAwards = $this->conn->prepare("DELETE FROM " . $this->table_awards . " WHERE author_id = :id");
            $stmtAwards->bindParam(':id', $id);
            $stmtAwards->execute();

            // BƯỚC 4: Cuối cùng mới xóa Tác giả
            // Lưu ý: Các cuốn sách thuộc tác giả này sẽ tự động set author_id = NULL 
            // (do cấu hình khóa ngoại ON DELETE SET NULL trong MySQL)
            $stmt = $this->conn->prepare("DELETE FROM " . $this->table . " WHERE id = :id");
            $stmt->bindParam(':id', $id);
            return $stmt->execute();
        }
        return false;
    }
    // 7. Hàm lấy thống kê tác giả
    public function getAuthorStats()
    {
        // 1. Tổng số tác giả
        $sqlTotal = "SELECT COUNT(*) FROM " . $this->table;
        $total = $this->conn->query($sqlTotal)->fetchColumn();

        // 2. Tác giả trong nước (Giả sử quốc tịch là Việt Nam)
        $sqlDomestic = "SELECT COUNT(*) FROM " . $this->table . " WHERE nationality LIKE 'Việt Nam' OR nationality LIKE 'Vietnam'";
        $domestic = $this->conn->query($sqlDomestic)->fetchColumn();

        // 3. Tác giả nước ngoài = Tổng - Trong nước
        $foreign = $total - $domestic;

        return [
            'total' => $total,
            'domestic' => $domestic,
            'foreign' => $foreign
        ];
    }
    // Lấy danh sách tác giả (kèm số lượng sách + Tìm kiếm + Sắp xếp + Phân trang)
    public function getAuthors($keyword = '', $sort = 'popular', $limit = 9, $page = 1)
    {
        $offset = ($page - 1) * $limit;

        // Query kết hợp đếm sách (COUNT)
        $sql = "SELECT a.*, COUNT(b.id) as book_count 
                FROM authors a 
                LEFT JOIN books b ON a.id = b.author_id 
                WHERE a.name LIKE :keyword 
                GROUP BY a.id";

        // Sắp xếp
        switch ($sort) {
            case 'name_asc':
                $sql .= " ORDER BY a.name ASC";
                break;
            case 'name_desc':
                $sql .= " ORDER BY a.name DESC";
                break;
            case 'books_desc': // Nhiều sách nhất
            default:
                $sql .= " ORDER BY book_count DESC";
                break;
        }

        $sql .= " LIMIT :limit OFFSET :offset";

        $stmt = $this->conn->prepare($sql);
        $kw = "%" . $keyword . "%";
        $stmt->bindParam(':keyword', $kw);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Đếm tổng số tác giả (để tính phân trang)
    public function countAuthors($keyword = '')
    {
        $sql = "SELECT COUNT(*) as total FROM authors WHERE name LIKE :keyword";
        $stmt = $this->conn->prepare($sql);
        $kw = "%" . $keyword . "%";
        $stmt->bindParam(':keyword', $kw);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    }
}
