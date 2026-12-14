<?php
/**
 * MẪU CẤU HÌNH DATABASE KHI ĐƯA LÊN HOSTING
 *
 * Sao chép file này thành app/config/database.local.php rồi điền thông số hosting cấp.
 * InfinityFree: xem ở Control Panel -> MySQL Databases (hoặc mục "MySQL Details").
 * Không có file database.local.php thì web dùng cấu hình XAMPP (localhost, root, không mật khẩu).
 */
return [
    'host'     => 'sql000.infinityfree.com', // MySQL Hostname
    'db_name'  => 'if0_00000000_bookstore',  // MySQL Database Name
    'username' => 'if0_00000000',            // MySQL Username
    'password' => 'mat-khau-hosting',        // MySQL Password (mật khẩu vPanel / tài khoản hosting)
];
