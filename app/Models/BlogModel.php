<?php
require_once ROOT_PATH . '/app/config/Database.php';

class BlogModel
{
    private $conn;

    public function __construct()
    {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    // Lấy danh sách bài viết (Có lọc và phân trang)
    public function getAllPosts($keyword = '', $status = '', $limit = 10, $offset = 0)
    {
        $sql = "SELECT p.*, u.name as author_name, u.avatar as author_avatar, u.role as author_role 
                FROM posts p
                LEFT JOIN users u ON p.user_id = u.id
                WHERE 1=1";

        $params = [];

        // Lọc theo từ khóa
        if (!empty($keyword)) {
            $sql .= " AND p.title LIKE :keyword";
            $params[':keyword'] = "%$keyword%";
        }

        // Lọc theo trạng thái
        if (!empty($status) && $status !== 'all') {
            $sql .= " AND p.status = :status";
            $params[':status'] = $status;
        }

        $sql .= " ORDER BY p.created_at DESC LIMIT :limit OFFSET :offset";

        $stmt = $this->conn->prepare($sql);

        // Bind params cho Limit và Offset (PDO bắt buộc bind kiểu INT)
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);

        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Đếm tổng số bài viết (để tính phân trang)
    public function countPosts($keyword = '', $status = '')
    {
        $sql = "SELECT COUNT(*) as total FROM posts p WHERE 1=1";
        $params = [];

        if (!empty($keyword)) {
            $sql .= " AND p.title LIKE :keyword";
            $params[':keyword'] = "%$keyword%";
        }

        if (!empty($status) && $status !== 'all') {
            $sql .= " AND p.status = :status";
            $params[':status'] = $status;
        }

        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    }
    // Hàm cập nhật trạng thái bài viết (Duyệt / Từ chối)
    public function updateStatus($postId, $status)
    {
        $sql = "UPDATE posts SET status = :status WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            ':status' => $status, // 'published' hoặc 'rejected'
            ':id' => $postId
        ]);
        // Trả về true nếu cập nhật thành công
        return $stmt->rowCount() > 0;
    }



    // Hàm tạo bài viết MỚI (Có tham số $slug đứng thứ 2)
    public function getLatestPosts($limit = 3)
    {
        // Chỉ lấy bài đã 'published', sắp xếp mới nhất
        $sql = "SELECT * FROM posts 
            WHERE status = 'published' 
            ORDER BY created_at DESC 
            LIMIT :limit";

        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    // Hàm thêm bài viết mới (Dành cho Admin)
    public function createPost($title, $slug, $excerpt, $content, $thumbnail, $category, $authorName, $userId, $status)
    {
        $sql = "INSERT INTO posts (title, slug, excerpt, content, thumbnail, category, author_name, user_id, status, created_at) 
                VALUES (:title, :slug, :excerpt, :content, :thumb, :cat, :author, :uid, :status, NOW())";

        $stmt = $this->conn->prepare($sql);

        $stmt->bindParam(':title', $title);
        $stmt->bindParam(':slug', $slug);
        $stmt->bindParam(':excerpt', $excerpt);
        $stmt->bindParam(':content', $content);
        $stmt->bindParam(':thumb', $thumbnail);
        $stmt->bindParam(':cat', $category);
        $stmt->bindParam(':author', $authorName);
        $stmt->bindParam(':uid', $userId);
        $stmt->bindParam(':status', $status);

        return $stmt->execute();
    }
    public function deletePost($id)
    {
        // 1. Lấy thông tin bài viết trước để lấy đường dẫn ảnh
        $sqlGet = "SELECT thumbnail FROM posts WHERE id = :id";
        $stmtGet = $this->conn->prepare($sqlGet);
        $stmtGet->execute([':id' => $id]);
        $post = $stmtGet->fetch(PDO::FETCH_ASSOC);

        // 2. Xóa bài viết trong Database
        $sqlDelete = "DELETE FROM posts WHERE id = :id";
        $stmtDelete = $this->conn->prepare($sqlDelete);

        if ($stmtDelete->execute([':id' => $id])) {
            // 3. Nếu xóa DB thành công thì xóa luôn file ảnh trong thư mục (nếu có)
            if ($post && !empty($post['thumbnail'])) {
                $imagePath = ROOT_PATH . '/' . $post['thumbnail'];
                if (file_exists($imagePath)) {
                    unlink($imagePath); // Hàm xóa file của PHP
                }
            }
            return true;
        }
        return false;
    }
}
