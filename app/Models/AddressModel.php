<?php
require_once ROOT_PATH . '/app/config/Database.php';

class AddressModel
{
    private $conn;
    private $table = "user_addresses";

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    // Lấy tất cả địa chỉ của 1 user
    public function getAddressesByUserId($user_id)
    {
        $sql = "SELECT * FROM " . $this->table . " WHERE user_id = :uid ORDER BY is_default DESC, id DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':uid', $user_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
