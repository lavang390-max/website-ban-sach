<?php
require_once ROOT_PATH . '/app/Models/NotificationModel.php';

class AdminNotificationController
{
    public function markRead()
    {
        // Chỉ quản trị viên mới được thao tác với thông báo admin
        if (!isset($_SESSION['admin_logged_in']) && (!isset($_SESSION['user']) || ($_SESSION['user']['role'] ?? '') !== 'admin')) {
            http_response_code(403);
            header('Content-Type: application/json');
            echo json_encode(['status' => 'error', 'message' => 'Forbidden']);
            exit;
        }

        $notifyModel = new NotificationModel();
        if ($notifyModel->markAllAsRead()) {
            echo json_encode(['status' => 'success']);
        } else {
            echo json_encode(['status' => 'error']);
        }
        exit;
    }
}
