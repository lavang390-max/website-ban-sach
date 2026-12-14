<?php
require_once ROOT_PATH . '/app/config/Database.php';

class ProfileModel
{
    private $conn;

    public function __construct()
    {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    // 1. Lấy thông tin cá nhân
    public function getUserInfo($userId)
    {
        $sql = "SELECT id, name, email, phone, avatar, gender FROM users WHERE id = :id LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':id', $userId);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // 2. Lấy danh sách địa chỉ
    public function getUserAddresses($userId)
    {
        $sql = "SELECT * FROM user_addresses WHERE user_id = :id ORDER BY is_default DESC, id DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':id', $userId);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAddresses($userId)
    {
        return $this->getUserAddresses($userId);
    }

    // Đếm số lượng địa chỉ của 1 user
    public function countUserAddresses($userId)
    {
        $sql = "SELECT COUNT(*) FROM user_addresses WHERE user_id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':id' => $userId]);
        return (int)$stmt->fetchColumn();
    }

    // Cập nhật SĐT người dùng nếu tài khoản chưa có SĐT
    public function updateUserPhone($userId, $phone)
    {
        $sql = "UPDATE users SET phone = :phone WHERE id = :id AND (phone IS NULL OR phone = '')";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([':phone' => $phone, ':id' => $userId]);
    }

    // 3. Lấy 5 đơn hàng gần nhất
    public function getRecentOrders($userId)
    {
        $sql = "SELECT id, created_at, status, total_amount, order_code 
                FROM orders 
                WHERE user_id = :id 
                ORDER BY created_at DESC 
                LIMIT 5";

        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':id', $userId);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // 4. Cập nhật thông tin cá nhân (Họ tên, SĐT, Giới tính, Avatar)
    public function updateProfile($userId, $data)
    {
        $sql = "UPDATE users SET name = :name, phone = :phone, gender = :gender";

        if (!empty($data['avatar'])) {
            $sql .= ", avatar = :avatar";
        }

        $sql .= " WHERE id = :id";

        try {
            $stmt = $this->conn->prepare($sql);
            $stmt->bindValue(':name', $data['name']);
            $stmt->bindValue(':phone', $data['phone']);
            $stmt->bindValue(':gender', $data['gender']);
            $stmt->bindValue(':id', $userId);

            if (!empty($data['avatar'])) {
                $stmt->bindValue(':avatar', $data['avatar']);
            }

            return $stmt->execute();
        } catch (PDOException $e) {
            return false;
        }
    }
    // 5. Lấy danh sách đơn hàng (Có tìm kiếm + Phân trang + Lọc)
    public function getOrders($userId, $filters = [], $limit = 5, $offset = 0)
    {
        $sql = "SELECT o.*, 
                       (SELECT COUNT(*) FROM order_items WHERE order_id = o.id) as total_items,
                       (SELECT b.title FROM order_items oi JOIN books b ON oi.book_id = b.id WHERE oi.order_id = o.id LIMIT 1) as first_product_name
                FROM orders o 
                WHERE o.user_id = :userId";

        // Xử lý bộ lọc
        if (!empty($filters['keyword'])) {
            $sql .= " AND (o.order_code LIKE :keyword OR o.id LIKE :keyword)";
        }
        if (!empty($filters['status']) && $filters['status'] != 'all') {
            $sql .= " AND o.status = :status";
        }
        if (!empty($filters['date']) && $filters['date'] == '30days') {
            $sql .= " AND o.created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)";
        }

        $sql .= " ORDER BY o.created_at DESC LIMIT :limit OFFSET :offset";

        try {
            $stmt = $this->conn->prepare($sql);
            $stmt->bindValue(':userId', $userId);

            if (!empty($filters['keyword'])) $stmt->bindValue(':keyword', '%' . $filters['keyword'] . '%');
            if (!empty($filters['status']) && $filters['status'] != 'all') $stmt->bindValue(':status', $filters['status']);

            $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
            $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);

            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return [];
        }
    }

    // 6. Đếm tổng số đơn hàng (Để phân trang)
    public function countOrders($userId, $filters = [])
    {
        $sql = "SELECT COUNT(*) FROM orders o WHERE o.user_id = :userId";

        if (!empty($filters['keyword'])) $sql .= " AND (o.order_code LIKE :keyword OR o.id LIKE :keyword)";
        if (!empty($filters['status']) && $filters['status'] != 'all') $sql .= " AND o.status = :status";
        if (!empty($filters['date']) && $filters['date'] == '30days') $sql .= " AND o.created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)";

        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':userId', $userId);
        if (!empty($filters['keyword'])) $stmt->bindValue(':keyword', '%' . $filters['keyword'] . '%');
        if (!empty($filters['status']) && $filters['status'] != 'all') $stmt->bindValue(':status', $filters['status']);
        $stmt->execute();
        return $stmt->fetchColumn();
    }

    // 7. Lấy thống kê tổng quát (Số tiền, số đơn)
    public function getOrderStats($userId)
    {
        $sql = "SELECT 
                    COUNT(*) as total_count, 
                    SUM(CASE WHEN status = 'completed' THEN total_amount ELSE 0 END) as total_spent 
                FROM orders WHERE user_id = :userId";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':userId', $userId);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    // 1. Thêm địa chỉ mới
    public function addAddress($data)
    {
        // Nếu user chưa có địa chỉ nào, địa chỉ đầu tiên sẽ là mặc định
        $countSql = "SELECT COUNT(*) FROM user_addresses WHERE user_id = :user_id";
        $stmtCount = $this->conn->prepare($countSql);
        $stmtCount->execute([':user_id' => $data['user_id']]);
        $isFirst = $stmtCount->fetchColumn() == 0;

        $isDefault = $isFirst ? 1 : ($data['is_default'] ?? 0);

        // Nếu set là default, bỏ default các cái cũ đi
        if ($isDefault) {
            $this->resetDefaultAddress($data['user_id']);
        }

        $sql = "INSERT INTO user_addresses (user_id, contact_name, contact_phone, address_detail, type, is_default) 
                VALUES (:user_id, :contact_name, :contact_phone, :address_detail, :type, :is_default)";

        try {
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([
                ':user_id' => $data['user_id'],
                ':contact_name' => $data['contact_name'],
                ':contact_phone' => $data['contact_phone'],
                ':address_detail' => $data['address_detail'],
                ':type' => !empty($data['type']) ? $data['type'] : 'Nhà riêng',
                ':is_default' => $isDefault
            ]);
            $lastId = $this->conn->lastInsertId();
            return $lastId ? (int)$lastId : true;
        } catch (PDOException $e) {
            return false;
        }
    }

    // 2. Đặt địa chỉ làm mặc định
    public function setDefaultAddress($addressId, $userId)
    {
        try {
            $this->conn->beginTransaction();

            // B1: Reset tất cả về 0
            $this->resetDefaultAddress($userId);

            // B2: Set cái được chọn về 1
            $sql = "UPDATE user_addresses SET is_default = 1 WHERE id = :id AND user_id = :user_id";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([':id' => $addressId, ':user_id' => $userId]);

            $this->conn->commit();
            return true;
        } catch (Exception $e) {
            $this->conn->rollBack();
            return false;
        }
    }

    // 3. Xóa địa chỉ
    public function deleteAddress($addressId, $userId)
    {
        $sql = "DELETE FROM user_addresses WHERE id = :id AND user_id = :user_id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([':id' => $addressId, ':user_id' => $userId]);
    }

    // Hàm phụ: Reset default về 0
    private function resetDefaultAddress($userId)
    {
        $sql = "UPDATE user_addresses SET is_default = 0 WHERE user_id = :user_id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':user_id' => $userId]);
    }
    // 1. Kiểm tra mật khẩu hiện tại có đúng không
    public function checkPassword($userId, $currentPassword)
    {
        $sql = "SELECT password FROM users WHERE id = :id LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':id' => $userId]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($currentPassword, $user['password'])) {
            return true;
        }
        return false;
    }

    // 2. Cập nhật mật khẩu mới
    public function updatePassword($userId, $newPassword)
    {
        // Hash mật khẩu trước khi lưu
        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

        $sql = "UPDATE users SET password = :password WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([':password' => $hashedPassword, ':id' => $userId]);
    }
    public function getDefaultAddress($userId)
    {
        // Ưu tiên lấy cái có is_default = 1
        $sql = "SELECT * FROM user_addresses WHERE user_id = :id AND is_default = 1 LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':id' => $userId]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);

        // Nếu không có mặc định, lấy địa chỉ đầu tiên tìm thấy và đặt làm mặc định
        if (!$data) {
            $sql2 = "SELECT * FROM user_addresses WHERE user_id = :id ORDER BY id ASC LIMIT 1";
            $stmt2 = $this->conn->prepare($sql2);
            $stmt2->execute([':id' => $userId]);
            $data = $stmt2->fetch(PDO::FETCH_ASSOC);
            if ($data && !empty($data['id'])) {
                $this->setDefaultAddress($data['id'], $userId);
                $data['is_default'] = 1;
            }
        }

        return $data; // Trả về mảng hoặc false
    }

    // Lấy chi tiết đơn hàng theo id (kiểm tra user_id để bảo mật)
    public function getOrderById($orderId, $userId)
    {
        $sql = "SELECT o.*, u.name as user_name, u.email as user_email FROM orders o JOIN users u ON o.user_id = u.id WHERE o.id = :id AND o.user_id = :userId LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':id', $orderId, PDO::PARAM_INT);
        $stmt->bindValue(':userId', $userId, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Lấy danh sách sản phẩm trong đơn hàng
    public function getOrderItems($orderId)
    {
        $sql = "SELECT oi.*, b.title, b.price, b.image, b.image as cover_image FROM order_items oi JOIN books b ON oi.book_id = b.id WHERE oi.order_id = :orderId";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':orderId', $orderId, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
