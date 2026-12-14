<?php
require_once ROOT_PATH . '/app/Models/ReviewModel.php';

class ReviewController
{
    public function submit()
    {
        // 1. Kiểm tra đăng nhập
        if (!isset($_SESSION['user']) || empty($_SESSION['user']['id'])) {
            header("Location: index.php?page=login");
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $userId = $_SESSION['user']['id'];
            $bookId = $_POST['book_id'];
            $orderId = $_POST['order_id'];
            $rating = (int)$_POST['rating'];
            $comment = trim($_POST['comment']);

            // Validate cơ bản
            if ($rating < 1 || $rating > 5) {
                // Xử lý lỗi nếu rating không hợp lệ
                header("Location: index.php?page=order-detail&id=" . $orderId);
                exit;
            }

            $model = new ReviewModel();

            // Kiểm tra xem đã đánh giá chưa để tránh spam
            if (!$model->hasReviewed($userId, $bookId)) {
                $data = [
                    ':user_id' => $userId,
                    ':book_id' => $bookId,
                    ':rating' => $rating,
                    ':comment' => $comment
                ];
                $model->addReview($data);
                $_SESSION['flash_message'] = "Cảm ơn bạn đã đánh giá sản phẩm!";
            }

            // Quay lại trang chi tiết đơn hàng hoặc lịch sử đơn hàng
            header("Location: index.php?page=my-orders");
            exit;
        }
    }
}
