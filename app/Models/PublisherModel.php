<?php
require_once ROOT_PATH . '/app/config/Database.php';

class PublisherModel
{
    private $conn;
    private $table = "publishers";

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    // 1. Lấy tất cả NXB (Dùng cho Dropdown chọn NXB khi sửa sách)
    public function getAllPublishers()
    {
        $sql = "SELECT * FROM " . $this->table . " ORDER BY name ASC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // 2. Lấy chi tiết NXB theo ID
    public function getPublisherById($id)
    {
        $sql = "SELECT * FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // 3. Thêm NXB mới
    public function addPublisher($data)
    {
        $sql = "INSERT INTO " . $this->table . " (name, address, phone, email) 
                VALUES (:name, :address, :phone, :email)";

        $stmt = $this->conn->prepare($sql);

        $stmt->bindParam(':name', $data['name']);
        $stmt->bindParam(':address', $data['address']);
        $stmt->bindParam(':phone', $data['phone']);
        $stmt->bindParam(':email', $data['email']);

        return $stmt->execute();
    }

    // 4. Cập nhật NXB
    public function updatePublisher($id, $data)
    {
        $sql = "UPDATE " . $this->table . " SET 
                name = :name, 
                address = :address, 
                phone = :phone, 
                email = :email 
                WHERE id = :id";

        $stmt = $this->conn->prepare($sql);

        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':name', $data['name']);
        $stmt->bindParam(':address', $data['address']);
        $stmt->bindParam(':phone', $data['phone']);
        $stmt->bindParam(':email', $data['email']);

        return $stmt->execute();
    }

    // 5. Xóa NXB
    public function deletePublisher($id)
    {
        // Lưu ý: Nếu NXB đã có sách liên kết, cần cẩn thận khi xóa
        // (Trong SQL của bạn đã có ON DELETE SET NULL nên xóa thoải mái)
        $sql = "DELETE FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
}
