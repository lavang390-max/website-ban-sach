<?php
require_once ROOT_PATH . '/app/config/Database.php';

class AdminOrderModel
{
    private $conn;

    public function __construct()
    {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    // Lấy danh sách đơn hàng (Có tìm kiếm, lọc trạng thái, lọc ngày, phân trang)
    public function getOrders($keyword = '', $status = 'all', $dateFilter = 'all', $page = 1, $limit = 10)
    {
        $offset = ($page - 1) * $limit;

        $sql = "SELECT * FROM orders WHERE 1=1";

        // --- NÂNG CẤP TÌM KIẾM TẠI ĐÂY ---
        if (!empty($keyword)) {
            $sql .= " AND (
                order_code LIKE :keyword OR 
                customer_name LIKE :keyword OR 
                customer_email LIKE :keyword OR 
                customer_phone LIKE :keyword
            )";
        }
        // ----------------------------------

        if ($status !== 'all') {
            $sql .= " AND status = :status";
        }

        if ($dateFilter === 'today') {
            $sql .= " AND DATE(created_at) = CURDATE()";
        } elseif ($dateFilter === 'month') {
            $sql .= " AND MONTH(created_at) = MONTH(CURRENT_DATE()) AND YEAR(created_at) = YEAR(CURRENT_DATE())";
        }

        $sql .= " ORDER BY created_at DESC LIMIT :limit OFFSET :offset";

        $stmt = $this->conn->prepare($sql);

        if (!empty($keyword)) {
            $stmt->bindValue(':keyword', "%$keyword%");
        }
        if ($status !== 'all') {
            $stmt->bindValue(':status', $status);
        }

        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Nhớ cập nhật cả hàm đếm tổng để phân trang đúng
    public function countOrders($keyword = '', $status = 'all', $dateFilter = 'all')
    {
        $sql = "SELECT COUNT(*) as total FROM orders WHERE 1=1";

        if (!empty($keyword)) {
            $sql .= " AND (
                order_code LIKE :keyword OR 
                customer_name LIKE :keyword OR 
                customer_email LIKE :keyword OR 
                customer_phone LIKE :keyword
            )";
        }

        if ($status !== 'all') $sql .= " AND status = :status";
        if ($dateFilter === 'today') $sql .= " AND DATE(created_at) = CURDATE()";
        elseif ($dateFilter === 'month') $sql .= " AND MONTH(created_at) = MONTH(CURRENT_DATE()) AND YEAR(created_at) = YEAR(CURRENT_DATE())";

        $stmt = $this->conn->prepare($sql);
        if (!empty($keyword)) $stmt->bindValue(':keyword', "%$keyword%");
        if ($status !== 'all') $stmt->bindValue(':status', $status);

        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    }
    public function getAllOrdersExport($keyword = '', $status = '', $date = '')
    {
        $sql = "SELECT o.*, 
                COALESCE(NULLIF(o.customer_name, ''), u.name, 'Khách vãng lai') as customer_name, 
                COALESCE(NULLIF(o.customer_email, ''), u.email, '') as customer_email, 
                COALESCE(NULLIF(o.customer_phone, ''), u.phone, '') as customer_phone
                FROM orders o
                LEFT JOIN users u ON o.user_id = u.id
                WHERE 1=1";

        // --- BỘ LỌC (Khớp với bộ lọc danh sách đơn hàng) ---
        if (!empty($keyword)) {
            $sql .= " AND (o.order_code LIKE :keyword OR o.customer_name LIKE :keyword OR o.customer_phone LIKE :keyword OR u.name LIKE :keyword OR u.phone LIKE :keyword)";
        }

        if (!empty($status) && $status !== 'all') {
            $sql .= " AND o.status = :status";
        }

        if (!empty($date) && $date !== 'all') {
            if ($date == 'today') {
                $sql .= " AND DATE(o.created_at) = CURDATE()";
            } elseif ($date == 'month') {
                $sql .= " AND MONTH(o.created_at) = MONTH(CURRENT_DATE()) AND YEAR(o.created_at) = YEAR(CURRENT_DATE())";
            }
        }

        $sql .= " ORDER BY o.created_at DESC"; // Không có LIMIT

        $stmt = $this->conn->prepare($sql);

        if (!empty($keyword)) {
            $stmt->bindValue(':keyword', "%$keyword%");
        }
        if (!empty($status) && $status !== 'all') {
            $stmt->bindValue(':status', $status);
        }

        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
