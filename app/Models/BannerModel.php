<?php
require_once ROOT_PATH . '/app/config/Database.php';

class BannerModel
{
    private $conn;
    private $table = "banners";

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    // 1. Lấy tất cả banner (Cho Admin)
    public function getAllBanners($keyword = '')
    {
        $sql = "SELECT * FROM " . $this->table;

        // Nếu có từ khóa thì thêm điều kiện WHERE
        if (!empty($keyword)) {
            $sql .= " WHERE title LIKE :keyword";
        }

        $sql .= " ORDER BY created_at DESC";

        $stmt = $this->conn->prepare($sql);

        if (!empty($keyword)) {
            $searchTerm = "%" . $keyword . "%";
            $stmt->bindParam(':keyword', $searchTerm);
        }

        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    // 2. Lấy banner theo vị trí (Cho Trang chủ)
    // Trả về 1 banner mới nhất đang active của vị trí đó
    public function getBannerByPosition($position)
    {
        $sql = "SELECT * FROM " . $this->table . " WHERE position = :pos AND status = 'active' ORDER BY id DESC LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':pos', $position);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // 3. Thêm Banner
    public function addBanner($data)
    {
        $sql = "INSERT INTO " . $this->table . " (title, image, link, position, status) VALUES (:title, :image, :link, :position, :status)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute($data);
    }

    // 4. Sửa Banner
    public function updateBanner($id, $data)
    {
        $sql = "UPDATE " . $this->table . " SET title=:title, image=:image, link=:link, position=:position, status=:status WHERE id=:id";
        $stmt = $this->conn->prepare($sql);
        $data['id'] = $id;
        return $stmt->execute($data);
    }

    // 5. Xóa Banner
    public function deleteBanner($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM " . $this->table . " WHERE id = :id");
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }

    // 6. Lấy chi tiết 1 banner
    public function getBannerById($id)
    {
        $stmt = $this->conn->prepare("SELECT * FROM " . $this->table . " WHERE id = :id");
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
