<?php
require_once ROOT_PATH . '/app/config/Database.php';

class AdminModel {
    private $conn;
    private $table = 'users';

    public function __construct() {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    // Kiểm tra đăng nhập dành riêng cho Admin
    public function authenticateAdmin($email, $password) {
        // 1. Tìm user có email này VÀ phải là 'admin' VÀ đang 'active'
        $sql = "SELECT * FROM " . $this->table . " 
                WHERE email = :email 
                AND role = 'admin' 
                AND status = 'active' 
                LIMIT 1";
                
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        
        $admin = $stmt->fetch(PDO::FETCH_ASSOC);

        // 2. Kiểm tra mật khẩu (Sử dụng password_verify nếu bạn đã mã hóa)
        // Nếu database của bạn đang lưu password thường thì dùng: if ($admin && $admin['password'] == $password)
        if ($admin && password_verify($password, $admin['password'])) {
            return $admin;
        }

        return false;
    }
}
?>