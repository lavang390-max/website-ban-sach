<?php
require_once ROOT_PATH . '/app/config/Database.php';

class PostModel
{
    private $conn;
    private $table = 'posts';

    public function __construct()
    {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    // Lấy bài viết nổi bật (Bài mới nhất có status là published)
    public function getFeaturedPost()
    {
        $sql = "SELECT * FROM " . $this->table . " WHERE status = 'published' ORDER BY created_at DESC LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Lấy danh sách bài viết (Trừ bài nổi bật ra)
    public function getPosts($limit = 5, $page = 1, $featuredId = 0, $category = null)
    {
        $offset = ($page - 1) * $limit;

        $sql = "SELECT * FROM " . $this->table . " WHERE status = 'published' AND id != :fid";

        if ($category && $category != 'Tất cả') {
            $sql .= " AND category = :cat";
        }

        $sql .= " ORDER BY created_at DESC LIMIT :limit OFFSET :offset";

        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':fid', $featuredId);
        if ($category && $category != 'Tất cả') {
            $stmt->bindParam(':cat', $category);
        }
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Lấy bài đọc nhiều nhất cho Sidebar
    public function getMostReadPosts($limit = 5)
    {
        $sql = "SELECT * FROM " . $this->table . " WHERE status = 'published' ORDER BY views DESC LIMIT :limit";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Đếm tổng bài để phân trang
    public function countPosts($featuredId = 0, $category = null)
    {
        $sql = "SELECT COUNT(*) as total FROM " . $this->table . " WHERE status = 'published' AND id != :fid";
        if ($category && $category != 'Tất cả') {
            $sql .= " AND category = :cat";
        }
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':fid', $featuredId);
        if ($category && $category != 'Tất cả') {
            $stmt->bindParam(':cat', $category);
        }
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total'];
    }
    // Lấy chi tiết 1 bài viết và Tăng lượt xem
    public function getPostById($id)
    {
        // 1. Tăng view trước
        $sqlView = "UPDATE " . $this->table . " SET views = views + 1 WHERE id = :id";
        $stmtView = $this->conn->prepare($sqlView);
        $stmtView->bindParam(':id', $id);
        $stmtView->execute();

        // 2. Lấy dữ liệu
        $sql = "SELECT * FROM " . $this->table . " WHERE id = :id AND status = 'published'";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Lấy bài viết liên quan (cùng category)
    public function getRelatedPosts($category, $excludeId, $limit = 3)
    {
        $sql = "SELECT * FROM " . $this->table . " 
                WHERE category = :cat AND id != :id AND status = 'published' 
                ORDER BY created_at DESC LIMIT :limit";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':cat', $category);
        $stmt->bindParam(':id', $excludeId);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    // Tạo bài viết mới
    // File: app/Models/PostModel.php

    public function createPost($title, $slug, $excerpt, $content, $thumbnail, $category, $authorName, $userId, $status)
    {
        // 1. CÂU LỆNH SQL: Bắt buộc phải có chữ 'slug' và ':slug'
        $sql = "INSERT INTO " . $this->table . " 
            (title, slug, excerpt, content, thumbnail, category, author_name, user_id, status, created_at) 
            VALUES 
            (:title, :slug, :excerpt, :content, :thumb, :cat, :author, :uid, :status, NOW())";

        $stmt = $this->conn->prepare($sql);

        // 2. BIND DỮ LIỆU: Kết nối biến $slug vào :slug
        $stmt->bindParam(':title', $title);
        $stmt->bindParam(':slug', $slug); // <--- QUAN TRỌNG: Kiểm tra kỹ dòng này
        $stmt->bindParam(':excerpt', $excerpt);
        $stmt->bindParam(':content', $content);
        $stmt->bindParam(':thumb', $thumbnail);
        $stmt->bindParam(':cat', $category);
        $stmt->bindParam(':author', $authorName);
        $stmt->bindParam(':uid', $userId);
        $stmt->bindParam(':status', $status);

        return $stmt->execute();
    }
}
