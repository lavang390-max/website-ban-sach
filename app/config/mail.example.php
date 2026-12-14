<?php
/**
 * MẪU CẤU HÌNH GỬI EMAIL (SMTP Gmail)
 *
 * Cách dùng: sao chép file này thành app/config/mail.php rồi điền thông tin thật.
 * - "password" là Mật khẩu ứng dụng (App Password) của Gmail, tạo tại:
 *   https://myaccount.google.com/apppasswords
 * - app/config/mail.php đã nằm trong .gitignore, không bị đưa lên GitHub.
 * - Nếu không có file mail.php, website vẫn chạy bình thường, chỉ không gửi email.
 */
return [
    'host'       => 'smtp.gmail.com',
    'port'       => 465,
    'username'   => 'your-email@gmail.com',
    'password'   => 'xxxx xxxx xxxx xxxx',
    'from_email' => 'your-email@gmail.com',
    'from_name'  => 'Nhà Sách Online',
    'timeout'    => 10,
];
