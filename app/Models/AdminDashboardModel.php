<?php
require_once ROOT_PATH . '/app/config/Database.php';

class AdminDashboardModel
{
    private $conn;

    public function __construct()
    {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    // Lấy dữ liệu báo cáo doanh thu (Các đơn đã hoàn thành)
    public function getRevenueReport()
    {
        $sql = "SELECT o.order_code, o.created_at, 
                       COALESCE(NULLIF(o.customer_name, ''), u.name, 'Khách vãng lai') as customer_name, 
                       o.total_amount, o.payment_method, o.payment_status
                FROM orders o
                LEFT JOIN users u ON o.user_id = u.id
                WHERE o.status = 'completed' 
                ORDER BY o.created_at DESC";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // (Các hàm thống kê khác của Dashboard nếu có...)
}
