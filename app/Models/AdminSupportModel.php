<?php
require_once ROOT_PATH . '/app/config/Database.php';

class AdminSupportModel
{
    private $conn;

    public function __construct()
    {
        $db = new Database();
        $this->conn = $db->getConnection();
    }
    // File: app/Models/AdminSupportModel.php

    public function getConversations()
    {
        // Logic: Lấy tin nhắn mới nhất của từng người (User ID) hoặc từng phiên khách vãng lai (Session ID)
        // Sử dụng MAX(id) để lấy tin mới nhất
        $sql = "SELECT m.*, 
                       COALESCE(u.name, 'Khách vãng lai') as customer_name, 
                       u.avatar as customer_avatar
                FROM support_messages m
                LEFT JOIN users u ON m.user_id = u.id
                WHERE m.id IN (
                    SELECT MAX(id) 
                    FROM support_messages 
                    WHERE session_id IS NOT NULL AND session_id != '' 
                    GROUP BY session_id
                )
                ORDER BY m.created_at DESC";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // 2. Lấy toàn bộ lịch sử chat của 1 Session ID
    public function getMessagesBySession($sessionId)
    {
        $sql = "SELECT m.*, u.name as customer_name
                FROM support_messages m
                LEFT JOIN users u ON m.user_id = u.id
                WHERE m.session_id = :sid
                ORDER BY m.created_at ASC";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':sid' => $sessionId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // 3. Admin gửi tin nhắn (Thêm dòng mới vào DB)
    public function sendAdminMessage($sessionId, $message, $userId = null)
    {
        $sql = "INSERT INTO support_messages (session_id, user_id, message, reply, status, created_at) 
                VALUES (:sid, :uid, '', :msg, 'replied', NOW())";
        // Lưu ý: Ta lưu tin nhắn admin vào cột 'reply' hoặc tạo cơ chế riêng. 
        // Ở đây để đơn giản: Ta dùng cột 'reply' để chứa nội dung Admin nói, cột 'message' để trống hoặc đánh dấu.
        // HOẶC TỐT NHẤT: Lưu như 1 tin nhắn bình thường nhưng có flag xác định là Admin.

        // Cách tối ưu cho Chat Bot hôm qua: 
        // Admin chat -> Update vào cột reply của tin nhắn cuối cùng HOẶC Insert dòng mới.
        // Để khớp với ChatController hôm qua, ta dùng INSERT dòng mới.

        $sql = "INSERT INTO support_messages (session_id, user_id, message, reply, status) 
                VALUES (:sid, :uid, '', :msg, 'replied')";

        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ':sid' => $sessionId,
            ':uid' => $userId,
            ':msg' => $message // Nội dung Admin
        ]);
    }

    // Đếm tin nhắn chưa đọc của 1 session
    public function countUnread($sessionId)
    {
        $sql = "SELECT COUNT(*) FROM support_messages WHERE session_id = :sid AND status = 'pending'";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':sid' => $sessionId]);
        return $stmt->fetchColumn();
    }

    // Đánh dấu đã đọc
    public function markAsRead($sessionId)
    {
        $sql = "UPDATE support_messages SET status = 'replied' WHERE session_id = :sid AND status = 'pending'";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([':sid' => $sessionId]);
    }

    // 1. Lấy tất cả tin nhắn (Kèm thông tin người dùng nếu có)
    public function getAllMessages()
    {
        $sql = "SELECT m.*, u.name as customer_name, u.email as customer_email, u.phone as customer_phone
                FROM support_messages m
                LEFT JOIN users u ON m.user_id = u.id
                ORDER BY m.created_at DESC";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // 2. Lấy chi tiết 1 tin nhắn
    public function getMessageById($id)
    {
        $sql = "SELECT * FROM support_messages WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // 3. Gửi phản hồi (Cập nhật câu trả lời vào DB)
    public function replyMessage($id, $replyContent)
    {
        $sql = "UPDATE support_messages 
                SET reply = :reply, status = 'replied' 
                WHERE id = :id";

        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ':reply' => $replyContent,
            ':id' => $id
        ]);
    }

    // 4. Xóa tin nhắn
    public function deleteMessage($id)
    {
        $sql = "DELETE FROM support_messages WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }
}
