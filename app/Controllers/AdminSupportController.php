<?php
require_once ROOT_PATH . '/app/Models/AdminSupportModel.php';

class AdminSupportController
{
    public function __construct()
    {
        if (!isset($_SESSION['admin_logged_in']) && (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin')) {
            header("Location: index.php?page=admin-login");
            exit;
        }
        $_SESSION['admin_logged_in'] = true;
    }

    // 1. Hiển thị giao diện chính
    public function index()
    {
        require_once ROOT_PATH . '/app/Views/admin/support/chat_interface.php';
    }

    // 2. API: Lấy danh sách hội thoại (Sidebar)
    public function apiGetConversations()
    {
        $model = new AdminSupportModel();
        $list = $model->getConversations();

        // Thêm số tin chưa đọc
        foreach ($list as &$item) {
            $item['unread'] = $model->countUnread($item['session_id']);
        }

        echo json_encode($list);
        exit;
    }

    // 3. API: Lấy nội dung chat
    public function apiGetMessages()
    {
        $sessionId = $_GET['session_id'] ?? '';
        if ($sessionId) {
            $model = new AdminSupportModel();

            // Đánh dấu đã đọc khi Admin mở chat
            $model->markAsRead($sessionId);

            $msgs = $model->getMessagesBySession($sessionId);
            echo json_encode($msgs);
        }
        exit;
    }

    // 4. API: Gửi tin nhắn
    public function apiSendMessage()
    {
        $sessionId = $_POST['session_id'] ?? '';
        $message = $_POST['message'] ?? '';
        // Lấy User ID của khách từ form gửi lên (nếu có) để lưu cho đúng
        $userId = $_POST['user_id'] ?? null;
        if ($userId === 'null' || $userId === '') $userId = null;

        if ($sessionId && $message) {
            $model = new AdminSupportModel();
            if ($model->sendAdminMessage($sessionId, $message, $userId)) {
                echo json_encode(['status' => 'success']);
            } else {
                echo json_encode(['status' => 'error']);
            }
        }
        exit;
    }
}
