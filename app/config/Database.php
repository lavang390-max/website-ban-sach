<?php
class Database
{
    // CẤU HÌNH KẾT NỐI DATABASE
    // Mặc định: chạy trên máy cá nhân (XAMPP).
    private $host = "localhost";
    private $db_name = "bookstore_db";
    private $username = "root";
    private $password = "";

    // KHI ĐƯA LÊN HOSTING (InfinityFree / cPanel):
    // Sao chép app/config/database.local.example.php thành app/config/database.local.php
    // rồi điền thông số do hosting cấp. File database.local.php không được đưa lên GitHub.
    public $conn;

    public function __construct()
    {
        $local = __DIR__ . '/database.local.php';
        if (is_file($local)) {
            $cfg = require $local;
            $this->host     = $cfg['host']     ?? $this->host;
            $this->db_name  = $cfg['db_name']  ?? $this->db_name;
            $this->username = $cfg['username'] ?? $this->username;
            $this->password = $cfg['password'] ?? $this->password;
        }
    }

    public function getConnection()
    {
        $this->conn = null;
        try {
            $this->conn = new PDO("mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=utf8", $this->username, $this->password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $exception) {
            // BẢO MẬT: Không in chi tiết lỗi (host, tài khoản DB...) ra trình duyệt.
            // Chi tiết được ghi vào log của PHP (XAMPP: C:\xampp\php\logs\php_error_log hoặc Apache error.log).
            error_log('[Database] Lỗi kết nối: ' . $exception->getMessage());

            // Không có kết nối thì mọi Model đều không chạy được -> dừng request với thông báo chung
            if (!headers_sent()) {
                http_response_code(503);
                header('Content-Type: text/html; charset=utf-8');
            }
            echo '<!DOCTYPE html><meta charset="utf-8"><title>Hệ thống đang bảo trì</title>'
                . '<div style="font-family:sans-serif;max-width:480px;margin:80px auto;text-align:center">'
                . '<h2>Hệ thống đang tạm gián đoạn</h2>'
                . '<p>Không thể kết nối tới cơ sở dữ liệu. Vui lòng thử lại sau ít phút.</p></div>';
            exit;
        }
        return $this->conn;
    }
}
