<?php
require_once ROOT_PATH . '/vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once ROOT_PATH . '/app/config/Database.php';

class NewsletterController
{

    public function subscribe()
    {
        // Chỉ nhận request POST
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            exit;
        }

        $email = trim($_POST['email'] ?? '');

        // 1. Validate Email
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            echo json_encode(['status' => 'error', 'message' => 'Email không hợp lệ!']);
            exit;
        }

        $db = new Database();
        $conn = $db->getConnection();

        // 2. Kiểm tra email đã tồn tại chưa
        $check = $conn->prepare("SELECT id FROM subscribers WHERE email = ?");
        $check->execute([$email]);
        if ($check->rowCount() > 0) {
            echo json_encode(['status' => 'error', 'message' => 'Email này đã đăng ký rồi!']);
            exit;
        }

        // 3. Lưu vào Database
        $stmt = $conn->prepare("INSERT INTO subscribers (email) VALUES (?)");
        if ($stmt->execute([$email])) {

            // 4. Gửi Email tự động
            $sendResult = $this->sendThankYouEmail($email);

            if ($sendResult === true) {
                echo json_encode(['status' => 'success', 'message' => 'Đăng ký thành công! Hãy kiểm tra email nhé.']);
            } else {
                // Vẫn báo thành công (vì đã lưu DB) nhưng cảnh báo lỗi gửi mail
                echo json_encode(['status' => 'success', 'message' => 'Đăng ký thành công (Lỗi gửi mail: ' . $sendResult . ')']);
            }
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Lỗi hệ thống, vui lòng thử lại.']);
        }
    }

    private function sendThankYouEmail($toEmail)
    {
        $mail = new PHPMailer(true);

        try {
            // --- CẤU HÌNH SERVER SMTP (Ví dụ dùng Gmail) ---
            // Thông tin đăng nhập SMTP nằm trong app/config/mail.php (không để trong mã nguồn)
            $cfgFile = ROOT_PATH . '/app/config/mail.php';
            if (!is_file($cfgFile)) { // chưa cấu hình email (xem app/config/mail.example.php) -> bỏ qua việc gửi
                error_log('[Mail] Chưa có app/config/mail.php, không gửi email.');
                return false;
            }
            $cfg = require $cfgFile;
            $mail->isSMTP();
            $mail->Host       = $cfg['host'];
            $mail->SMTPAuth   = true;
            $mail->Username   = $cfg['username'];
            $mail->Password   = $cfg['password'];
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
            $mail->Port       = $cfg['port'];
            $mail->Timeout    = $cfg['timeout'] ?? 10;
            $mail->CharSet    = 'UTF-8';

            // --- NGƯỜI GỬI & NGƯỜI NHẬN ---
            $mail->setFrom($cfg['from_email'], $cfg['from_name']);
            $mail->addAddress($toEmail);

            // --- NỘI DUNG EMAIL ---
            $mail->isHTML(true);
            $mail->Subject = 'Chào mừng bạn đến với BookStore VN!';
            $mail->Body = <<<'HTML'
<div style="font-family: Arial, Helvetica, sans-serif; color:#333; background-color:#f7f7f7; padding:30px;">
    <div style="max-width:600px; margin:0 auto; background:#ffffff; padding:30px; border-radius:8px; box-shadow:0 4px 12px rgba(0,0,0,0.08);">
        
        <h2 style="color:#2c3e50; text-align:center;">
            🎉 Chào mừng bạn đến với Nhà Sách Online
        </h2>

        <p>Kính chào Quý khách,</p>

        <p>
            Cảm ơn Quý khách đã tin tưởng và đăng ký trở thành thành viên của 
            <strong>Nhà Sách Online</strong> – hệ thống phân phối sách trực tuyến uy tín,
            hiện đại và thân thiện với người dùng.
        </p>

        <p>
            Khi đồng hành cùng chúng tôi, Quý khách sẽ được:
        </p>

        <ul style="line-height:1.8;">
            <li>📚 Cập nhật nhanh chóng các <strong>đầu sách mới nhất</strong> và sách bán chạy</li>
            <li>🎁 Nhận <strong>ưu đãi độc quyền</strong> dành riêng cho thành viên</li>
            <li>📢 Tham gia các <strong>sự kiện, chương trình ra mắt sách</strong> đặc biệt</li>
        </ul>

        <div style="background:#ecf9f1; border:1px dashed #27ae60; padding:15px; text-align:center; margin:25px 0;">
            <p style="margin:0; font-size:16px;">
                Mã ưu đãi dành riêng cho bạn:
            </p>
            <p style="margin:5px 0 0; font-size:22px; color:#27ae60; font-weight:bold;">
                WELCOME10
            </p>
            <p style="margin:5px 0 0; font-size:14px;">
                (Giảm <strong>10%</strong> cho đơn hàng đầu tiên)
            </p>
        </div>

        <p>
            Nếu Quý khách cần hỗ trợ hoặc có bất kỳ thắc mắc nào, vui lòng liên hệ
            với chúng tôi qua hệ thống hỗ trợ khách hàng.
        </p>

        <p>
            Trân trọng,<br>
            <strong>Nhà Sách Online</strong><br>
            <span style="color:#777; font-size:13px;">
                Nơi tri thức hội tụ
            </span>
        </p>

    </div>
</div>
HTML;

            $mail->send();
            return true;
        } catch (Exception $e) {
            return $mail->ErrorInfo;
        }
    }
}
