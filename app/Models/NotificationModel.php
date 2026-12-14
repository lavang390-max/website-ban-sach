<?php
require_once ROOT_PATH . '/app/config/Database.php';

class NotificationModel
{
    private $conn;

    public function __construct()
    {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    // 1. Lấy thông báo mới nhất
    public function getNotifications($limit = 10)
    {
        $sql = "SELECT * FROM notifications ORDER BY created_at DESC LIMIT :limit";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // 2. Đếm số thông báo chưa đọc
    public function getUnreadCount()
    {
        $sql = "SELECT COUNT(*) as total FROM notifications WHERE is_read = 0";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total'];
    }

    // 3. Đánh dấu tất cả là đã đọc
    public function markAllAsRead()
    {
        $sql = "UPDATE notifications SET is_read = 1 WHERE is_read = 0";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute();
    }

    // 4. Hàm thêm thông báo (Dùng khi có đơn hàng mới)
    public function addNotification($title, $message, $type, $link)
    {
        $sql = "INSERT INTO notifications (title, message, type, link, is_read, created_at) 
                VALUES (:title, :message, :type, :link, 0, NOW())";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            ':title' => $title,
            ':message' => $message,
            ':type' => $type,
            ':link' => $link
        ]);
    }
}
