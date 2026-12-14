<?php
require_once ROOT_PATH . '/app/config/Database.php';

class UserModel
{
    private $conn;
    private $table = "users";

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    // 1. Đăng ký thành viên mới
    public function register($data)
    {
        // Chỉ insert 3 trường này, các trường khác (role, status...) để Database tự nhận Default
        $sql = "INSERT INTO " . $this->table . " (name, email, password) VALUES (:name, :email, :password)";
        $stmt = $this->conn->prepare($sql);

        // Mã hóa mật khẩu
        $hashed_password = password_hash($data['password'], PASSWORD_DEFAULT);

        $stmt->bindParam(':name', $data['name']);
        $stmt->bindParam(':email', $data['email']);
        $stmt->bindParam(':password', $hashed_password);

        return $stmt->execute();
    }

    // 2. Lấy thông tin user theo Email
    public function getUserByEmail($email)
    {
        $sql = "SELECT * FROM " . $this->table . " WHERE email = :email LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // 3. Kiểm tra email đã tồn tại chưa
    public function isEmailExists($email)
    {
        $sql = "SELECT id FROM " . $this->table . " WHERE email = :email LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        return $stmt->rowCount() > 0;
    }
    // THÊM HÀM NÀY: Cập nhật thông tin cá nhân
    public function updateProfile($id, $name, $phone, $gender, $avatarPath)
    {
        $sql = "UPDATE " . $this->table . " 
                SET name = :name, 
                    phone = :phone, 
                    gender = :gender, 
                    avatar = :avatar  -- Thêm dòng này
                WHERE id = :id";

        $stmt = $this->conn->prepare($sql);

        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':phone', $phone);
        $stmt->bindParam(':gender', $gender);
        $stmt->bindParam(':avatar', $avatarPath); // Bind tham số mới

        return $stmt->execute();
    }
}
