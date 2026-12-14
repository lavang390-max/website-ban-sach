<?php
class Database
{
    // CẤU HÌNH KẾT NỐI DATABASE
    // Khi chạy trên localhost (máy cá nhân):
    private $host = "localhost";
    private $db_name = "bookstore_db";
    private $username = "root";
    private $password = "";

    // KHI ĐƯA LÊN HOSTING (InfinityFree / cPanel):
    // Thay 4 dòng trên bằng thông số do Hosting cấp (ví dụ sql123.infinityfree.com, if0_38xxxxxx_...)
    public $conn;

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
