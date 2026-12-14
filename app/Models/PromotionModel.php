<?php
require_once ROOT_PATH . '/app/config/Database.php';

class PromotionModel
{
    private $conn;
    private $table = "promotions";

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    // 1. Lấy tất cả khuyến mãi (Có tìm kiếm)
    public function getAllPromotions($keyword = '')
    {
        $sql = "SELECT * FROM " . $this->table;

        // Tìm theo Tên HOẶC Mã Code
        if (!empty($keyword)) {
            $sql .= " WHERE name LIKE :keyword OR code LIKE :keyword";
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
    // 2. Thêm khuyến mãi mới
    public function addPromotion($data)
    {
        $sql = "INSERT INTO " . $this->table . " 
                (name, code, discount_type, discount_value, min_order_value, usage_limit, start_date, end_date, status)
                VALUES 
                (:name, :code, :discount_type, :discount_value, :min_order_value, :usage_limit, :start_date, :end_date, :status)";

        $stmt = $this->conn->prepare($sql);
        return $stmt->execute($data);
    }

    // 3. Xóa khuyến mãi
    public function deletePromotion($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM " . $this->table . " WHERE id = :id");
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
    // 4. Lấy chi tiết 1 khuyến mãi theo ID
    public function getPromotionById($id)
    {
        $stmt = $this->conn->prepare("SELECT * FROM " . $this->table . " WHERE id = :id");
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // 5. Cập nhật khuyến mãi
    public function updatePromotion($id, $data)
    {
        $sql = "UPDATE " . $this->table . " SET 
                name = :name, 
                code = :code, 
                discount_type = :discount_type, 
                discount_value = :discount_value, 
                min_order_value = :min_order_value, 
                usage_limit = :usage_limit, 
                start_date = :start_date, 
                end_date = :end_date, 
                status = :status 
                WHERE id = :id";

        $stmt = $this->conn->prepare($sql);

        // Thêm ID vào mảng data để bindParam
        $data[':id'] = $id;

        return $stmt->execute($data);
    }
    // Kiểm tra mã giảm giá hợp lệ
    public function checkCoupon($code)
    {
        // 1. Đặt múi giờ chuẩn Việt Nam
        date_default_timezone_set('Asia/Ho_Chi_Minh');
        $now = date('Y-m-d H:i:s');

        // Debug: Bỏ comment dòng dưới để xem giờ hệ thống đang hiểu là mấy giờ
        // die("Giờ hiện tại của server: " . $now);

        $sql = "SELECT * FROM " . $this->table . " 
                WHERE code = :code 
                AND status = 'running' 
                AND start_date <= :now 
                AND end_date >= :now 
                LIMIT 1";

        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':code', $code);
        $stmt->bindParam(':now', $now);
        $stmt->execute();

        $coupon = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$coupon) {
            return false;
        }

        // Giới hạn lượt dùng (0 hoặc trống = không giới hạn)
        $limit = (int)($coupon['usage_limit'] ?? 0);
        if ($limit > 0) {
            require_once ROOT_PATH . '/app/Models/OrderModel.php';
            if ((new OrderModel())->countCouponUsage($coupon['code']) >= $limit) {
                return false;
            }
        }

        return $coupon;
    }
}
