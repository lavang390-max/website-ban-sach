<?php
require_once ROOT_PATH . '/app/config/Database.php';

class AdminUserModel
{
    private $conn;
    private $table = "users";

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    // 1. Lấy thống kê cho 4 thẻ trên cùng
    public function getStats()
    {
        $stats = [
            'total' => 0,
            'active' => 0,
            'banned' => 0,
            'new_week' => 0
        ];

        try {
            // Tổng user (trừ admin nếu muốn, ở đây tôi đếm hết)
            $stmt = $this->conn->query("SELECT COUNT(*) FROM {$this->table}");
            $stats['total'] = $stmt->fetchColumn();

            // Active
            $stmt = $this->conn->query("SELECT COUNT(*) FROM {$this->table} WHERE status = 'active'");
            $stats['active'] = $stmt->fetchColumn();

            // Banned
            $stmt = $this->conn->query("SELECT COUNT(*) FROM {$this->table} WHERE status = 'banned'");
            $stats['banned'] = $stmt->fetchColumn();

            // Mới tuần này (created_at >= 7 ngày trước)
            $stmt = $this->conn->query("SELECT COUNT(*) FROM {$this->table} WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)");
            $stats['new_week'] = $stmt->fetchColumn();
        } catch (PDOException $e) {
            // Để trống hoặc log lỗi
        }
        return $stats;
    }

    // 2. Lấy danh sách user (Tìm kiếm + Phân trang + Lọc trạng thái)
    public function getUsers($keyword, $statusFilter, $page, $limit)
    {
        $offset = ($page - 1) * $limit;

        $sql = "SELECT * FROM {$this->table} WHERE 1=1";
        $params = [];

        // Tìm kiếm theo tên, email, sđt
        if (!empty($keyword)) {
            $sql .= " AND (name LIKE :kw OR email LIKE :kw OR phone LIKE :kw)";
            $params[':kw'] = "%$keyword%";
        }

        // Lọc theo trạng thái
        if ($statusFilter !== 'all') {
            $sql .= " AND status = :status";
            $params[':status'] = $statusFilter;
        }

        $sql .= " ORDER BY created_at DESC LIMIT :limit OFFSET :offset";

        try {
            $stmt = $this->conn->prepare($sql);

            foreach ($params as $key => $val) {
                $stmt->bindValue($key, $val);
            }
            $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
            $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);

            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return [];
        }
    }

    // 3. Đếm tổng số lượng kết quả tìm được (để tính số trang)
    public function countUsers($keyword, $statusFilter)
    {
        $sql = "SELECT COUNT(*) FROM {$this->table} WHERE 1=1";
        $params = [];

        if (!empty($keyword)) {
            $sql .= " AND (name LIKE :kw OR email LIKE :kw OR phone LIKE :kw)";
            $params[':kw'] = "%$keyword%";
        }

        if ($statusFilter !== 'all') {
            $sql .= " AND status = :status";
            $params[':status'] = $statusFilter;
        }

        try {
            $stmt = $this->conn->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchColumn();
        } catch (PDOException $e) {
            return 0;
        }
    }

    // 4. Thay đổi trạng thái (Khóa/Mở khóa)
    public function updateStatus($id, $newStatus)
    {
        $sql = "UPDATE {$this->table} SET status = :status WHERE id = :id";
        try {
            $stmt = $this->conn->prepare($sql);
            $stmt->bindValue(':status', $newStatus);
            $stmt->bindValue(':id', (int)$id, PDO::PARAM_INT);
            return $stmt->execute();
        } catch (PDOException $e) {
            return false;
        }
    }
    // --- HÀM LẤY CHI TIẾT USER (CẬP NHẬT) ---
    public function getUserDetail($id)
    {
        try {
            // 1. Lấy thông tin user
            $sql = "SELECT * FROM {$this->table} WHERE id = :id LIMIT 1";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            $userRaw = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$userRaw) return null;

            // 2. Tính thống kê tiền (Chỉ tính đơn 'completed')
            $sqlStats = "SELECT 
                            COUNT(*) as total_orders, 
                            SUM(total_amount) as total_spent 
                         FROM orders 
                         WHERE user_id = :id AND status = 'completed'";
            $stmtStats = $this->conn->prepare($sqlStats);
            $stmtStats->bindValue(':id', $id, PDO::PARAM_INT);
            $stmtStats->execute();
            $statsRaw = $stmtStats->fetch(PDO::FETCH_ASSOC);

            // 3. Lấy địa chỉ (SỬA TÊN CỘT THEO ẢNH BẠN GỬI)
            // Cột trong DB: contact_name, contact_phone, address_detail
            $sqlAddr = "SELECT * FROM user_addresses WHERE user_id = :id ORDER BY is_default DESC";
            $stmtAddr = $this->conn->prepare($sqlAddr);
            $stmtAddr->bindValue(':id', $id, PDO::PARAM_INT);
            $stmtAddr->execute();
            $addressesRaw = $stmtAddr->fetchAll(PDO::FETCH_ASSOC);

            // 4. Lấy 5 đơn hàng gần nhất
            $sqlOrders = "SELECT * FROM orders WHERE user_id = :id ORDER BY created_at DESC LIMIT 5";
            $stmtOrders = $this->conn->prepare($sqlOrders);
            $stmtOrders->bindValue(':id', $id, PDO::PARAM_INT);
            $stmtOrders->execute();
            $ordersRaw = $stmtOrders->fetchAll(PDO::FETCH_ASSOC);

            // --- CHUẨN HÓA DỮ LIỆU ---
            $totalSpent = (float)($statsRaw['total_spent'] ?? 0);
            $totalOrders = (int)($statsRaw['total_orders'] ?? 0);

            return [
                'id' => $userRaw['id'],
                'name' => $userRaw['name'],
                'email' => $userRaw['email'],
                'phone' => $userRaw['phone'] ?? 'Chưa cập nhật',
                'role' => ($userRaw['role'] == 'admin') ? 'Quản trị viên' : 'Khách hàng',
                'status' => $userRaw['status'], // active, banned...
                'join_date' => date('d/m/Y', strtotime($userRaw['created_at'])),
                // Nếu chưa có cột dob, dùng created_at tạm hoặc để trống
                'dob' => isset($userRaw['dob']) ? date('d/m/Y', strtotime($userRaw['dob'])) : '---',
                'avatar' => $userRaw['avatar'],

                'stats' => [
                    'total_spent' => $totalSpent,
                    'total_orders' => $totalOrders,
                    'avg_value' => ($totalOrders > 0) ? ($totalSpent / $totalOrders) : 0,
                    'growth' => 0 // Có thể tính sau nếu muốn
                ],

                // Map địa chỉ cho khớp View
                'addresses' => array_map(function ($addr) {
                    return [
                        'type' => $addr['type'], // Nhà riêng / Văn phòng
                        'is_default' => $addr['is_default'],
                        // Ghép tên và sđt để hiển thị dòng đậm
                        'contact' => $addr['contact_name'] . ' - ' . $addr['contact_phone'],
                        'detail' => $addr['address_detail'] // Cột từ DB
                    ];
                }, $addressesRaw),

                // Map đơn hàng
                'orders' => array_map(function ($ord) {
                    return [
                        'id' => $ord['order_code'] ?? ('#ORD-' . $ord['id']),
                        'date' => date('H:i d/m/Y', strtotime($ord['created_at'])),
                        'status' => $ord['status'],
                        'total' => $ord['total_amount']
                    ];
                }, $ordersRaw)
            ];
        } catch (PDOException $e) {
            return null;
        }
    }
    public function checkEmailExists($email)
    {
        $sql = "SELECT COUNT(*) FROM {$this->table} WHERE email = :email";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':email', $email);
        $stmt->execute();
        return $stmt->fetchColumn() > 0;
    }

    // 2. Thêm người dùng mới
    public function createUser($data)
    {
        $sql = "INSERT INTO {$this->table} 
                (name, email, password, phone, status, role, avatar, created_at) 
                VALUES (:name, :email, :password, :phone, :status, :role, :avatar, NOW())";

        try {
            $stmt = $this->conn->prepare($sql);
            $stmt->bindValue(':name', $data['name']);
            $stmt->bindValue(':email', $data['email']);
            $stmt->bindValue(':password', $data['password']); // Password đã hash
            $stmt->bindValue(':phone', $data['phone']);
            $stmt->bindValue(':status', $data['status']);
            $stmt->bindValue(':role', 'customer'); // Mặc định là customer
            $stmt->bindValue(':avatar', $data['avatar']); // Đường dẫn ảnh

            return $stmt->execute();
        } catch (PDOException $e) {
            return false;
        }
    }
}
