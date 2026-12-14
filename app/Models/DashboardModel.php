<?php
require_once ROOT_PATH . '/app/config/Database.php';

class DashboardModel
{
    private $conn;

    public function __construct()
    {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    // 1. Lấy thống kê tổng quan (Doanh thu, Đơn hàng, Sách, Khách hàng) trong ngày
    public function getDailyStats()
    {
        // Doanh thu hôm nay
        $revenueToday = $this->conn->query("SELECT SUM(total_amount) FROM orders WHERE DATE(created_at) = CURDATE() AND status = 'completed'")->fetchColumn() ?: 0;
        // Doanh thu hôm qua (để tính trend)
        $revenueYesterday = $this->conn->query("SELECT SUM(total_amount) FROM orders WHERE DATE(created_at) = SUBDATE(CURDATE(), 1) AND status = 'completed'")->fetchColumn() ?: 0;

        // Số đơn hôm nay
        $ordersToday = $this->conn->query("SELECT COUNT(*) FROM orders WHERE DATE(created_at) = CURDATE()")->fetchColumn();
        $ordersYesterday = $this->conn->query("SELECT COUNT(*) FROM orders WHERE DATE(created_at) = SUBDATE(CURDATE(), 1)")->fetchColumn();

        // Tổng sách đang bán
        $totalBooks = $this->conn->query("SELECT COUNT(*) FROM books")->fetchColumn();

        // Tổng khách hàng
        $totalUsers = $this->conn->query("SELECT COUNT(*) FROM users WHERE role = 'customer'")->fetchColumn();

        return [
            'revenue' => ['today' => $revenueToday, 'yesterday' => $revenueYesterday],
            'orders'  => ['today' => $ordersToday, 'yesterday' => $ordersYesterday],
            'books'   => $totalBooks,
            'users'   => $totalUsers
        ];
    }

    // 2. Lấy dữ liệu biểu đồ doanh thu (30 ngày gần nhất)
    public function getRevenueChartData()
    {
        $sql = "SELECT DATE_FORMAT(created_at, '%d/%m') as date, SUM(total_amount) as total 
                FROM orders 
                WHERE created_at >= DATE(NOW()) - INTERVAL 30 DAY 
                AND status = 'completed'
                GROUP BY DATE(created_at) 
                ORDER BY created_at ASC";
        return $this->conn->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    // 3. Top 5 sách bán chạy nhất
    public function getTopSellingBooks()
    {
        $sql = "SELECT b.title, b.image as img, a.name as author, SUM(oi.quantity) as sold 
            FROM books b
            LEFT JOIN authors a ON b.author_id = a.id
            JOIN order_items oi ON b.id = oi.book_id
            JOIN orders o ON oi.order_id = o.id
            WHERE o.status = 'completed'
                GROUP BY b.id, b.title, b.image, a.name
            ORDER BY sold DESC LIMIT 5";
        return $this->conn->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    // 4. 5 Đơn hàng gần nhất
    public function getRecentOrders()
    {
        $sql = "SELECT o.id, u.name as customer, o.total_amount as total, o.status,
                (SELECT COUNT(*) FROM order_items WHERE order_id = o.id) as item_count
                FROM orders o
                JOIN users u ON o.user_id = u.id
                ORDER BY o.created_at DESC LIMIT 5";
        return $this->conn->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }
}
