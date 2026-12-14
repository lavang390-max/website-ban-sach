<?php
require_once ROOT_PATH . '/app/config/Database.php';

class ReviewModel
{
    private $conn;

    public function __construct()
    {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    // 1. Lưu đánh giá
    public function addReview($data)
    {
        $sql = "INSERT INTO reviews (user_id, book_id, rating, comment) 
                VALUES (:user_id, :book_id, :rating, :comment)";
        try {
            $stmt = $this->conn->prepare($sql);
            $stmt->execute($data);
            return true;
        } catch (PDOException $e) {
            return false;
        }
    }

    // 2. Kiểm tra xem khách đã đánh giá sản phẩm này trong đơn hàng này chưa
    // (Mỗi sản phẩm trong 1 đơn chỉ được đánh giá 1 lần)
    // Chỉ kiểm tra: Người này đã đánh giá cuốn sách này chưa?
    public function hasReviewed($userId, $bookId)
    {
        // Bỏ order_id ra khỏi câu SQL
        $sql = "SELECT COUNT(*) FROM reviews WHERE user_id = ? AND book_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$userId, $bookId]);
        return $stmt->fetchColumn() > 0;
    }

    // 3. Lấy danh sách đánh giá của sách (kèm thông tin user)
    public function getReviewsByBook($bookId)
    {
        $sql = "SELECT r.*, COALESCE(u.name, 'Độc giả') as user_name, u.avatar 
                FROM reviews r 
                LEFT JOIN users u ON r.user_id = u.id 
                WHERE r.book_id = :book_id 
                ORDER BY r.created_at DESC";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':book_id' => $bookId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // 4. Tính toán thống kê sao (Trung bình, Tổng số, Phân bố sao)
    public function getReviewStats($bookId)
    {
        // Lấy tất cả rating của sách này
        $sql = "SELECT rating FROM reviews WHERE book_id = :book_id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':book_id' => $bookId]);
        $ratings = $stmt->fetchAll(PDO::FETCH_COLUMN); // Chỉ lấy cột rating

        $totalReviews = count($ratings);

        // Mặc định trả về 0 hết nếu chưa có review
        if ($totalReviews == 0) {
            return [
                'average' => 0,
                'total' => 0,
                'breakdown' => [5 => 0, 4 => 0, 3 => 0, 2 => 0, 1 => 0],
                'percentages' => [5 => 0, 4 => 0, 3 => 0, 2 => 0, 1 => 0]
            ];
        }

        // Tính điểm trung bình
        $average = round(array_sum($ratings) / $totalReviews, 1);

        // Đếm số lượng từng loại sao (ví dụ: có bao nhiêu cái 5 sao, bao nhiêu cái 4 sao...)
        $breakdown = array_count_values($ratings); // Kết quả: [5 => 10, 4 => 2, ...]

        // Đảm bảo đủ key từ 1 đến 5 (đề phòng không có ai đánh giá 1 sao)
        $fullBreakdown = [5 => 0, 4 => 0, 3 => 0, 2 => 0, 1 => 0];
        $percentages = [5 => 0, 4 => 0, 3 => 0, 2 => 0, 1 => 0];

        foreach ($fullBreakdown as $star => $val) {
            if (isset($breakdown[$star])) {
                $fullBreakdown[$star] = $breakdown[$star];
                // Tính phần trăm: (số lượng sao này / tổng) * 100
                $percentages[$star] = round(($breakdown[$star] / $totalReviews) * 100);
            }
        }

        return [
            'average' => $average,
            'total' => $totalReviews,
            'breakdown' => $fullBreakdown, // Số lượng cụ thể
            'percentages' => $percentages  // Phần trăm để vẽ thanh bar
        ];
    }
}
