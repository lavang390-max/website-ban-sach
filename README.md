# Nhà Sách Online

Website bán sách trực tuyến viết bằng PHP (mô hình MVC tự xây dựng), MySQL/MariaDB và Tailwind CSS.

Bài tập nhóm môn **Thương mại điện tử**, Nhóm 4. Giảng viên hướng dẫn: **TS. Vũ Thị Nữ**.

| Thành viên | Vai trò |
|---|---|
| Hà Thị Bảo | Nhóm trưởng |
| Võ Thị Ngọc Bích | Thành viên |
| Nguyễn Vũ Hùng | Thành viên |
| Đào Duy Thùy Hương | Thành viên |
| Phạm Thị Mỹ Lệ | Thành viên |
| Lê Thị Bích Ly | Thành viên |
| Phạm Hải Phong | Thành viên |
| Trần Đoàn Thục Quyên | Thành viên |
| La Thanh Thảo | Thành viên |
| Nguyễn Minh Thư | Thành viên |
| Võ Thị Ánh Vy | Thành viên |

## Chức năng chính

- **Khách hàng:** xem và tìm kiếm sách, giỏ hàng, mã giảm giá, đặt hàng (COD hoặc chuyển khoản kèm ảnh biên lai), theo dõi đơn, đánh giá sách, blog, chat hỗ trợ, đăng ký nhận tin.
- **Quản trị:** quản lý sách, danh mục, tác giả, đơn hàng, khách hàng, khuyến mãi, banner, bài viết, tin nhắn hỗ trợ và thông báo.

## Cài đặt và chạy thử (XAMPP)

1. Cài [XAMPP](https://www.apachefriends.org/) (PHP 8.x, MariaDB), bật **Apache** và **MySQL**.
2. Tải mã nguồn về thư mục `C:\xampp\htdocs\website-ban-sach`.
3. Vào phpMyAdmin, tạo database tên `bookstore_db` (bảng mã `utf8mb4_unicode_ci`), rồi **Import** file `database/bookstore_db.sql`.
4. Nếu MySQL của bạn có mật khẩu khác, sửa trong `app/config/Database.php`.
5. Mở trình duyệt: `http://localhost/website-ban-sach/`

Hoặc chạy bằng server có sẵn của PHP (không cần Apache):

```
php -S localhost:8000 -t public
```

rồi mở `http://localhost:8000`.

### Tài khoản dùng thử

Dữ liệu cá nhân trong database mẫu đã được thay bằng dữ liệu giả. Mọi tài khoản đều có mật khẩu `123456`. (Chỉ áp dụng khi tự cài từ file `database/bookstore_db.sql`; trên web đã đưa lên hosting, mật khẩu admin đã được đổi.)

| Vai trò | Email | Trang đăng nhập |
|---|---|---|
| Quản trị | `admin2@nhasach.test` | `index.php?page=admin-login` |
| Khách hàng | `khachhang1@nhasach.test` | `index.php?page=login` |

### Gửi email (không bắt buộc)

Website gửi email xác nhận đơn hàng và email cảm ơn khi đăng ký nhận tin qua Gmail. Để bật:

1. Sao chép `app/config/mail.example.php` thành `app/config/mail.php`.
2. Điền Gmail và [Mật khẩu ứng dụng](https://myaccount.google.com/apppasswords).

Nếu không có file `mail.php`, website vẫn chạy bình thường, chỉ không gửi email.

## Đưa lên hosting miễn phí (InfinityFree)

1. Đăng ký tại [infinityfree.com](https://www.infinityfree.com/), tạo một hosting account với tên miền miễn phí (ví dụ `nhasach.free.nf`).
2. Trong Control Panel của account, vào **MySQL Databases**, tạo database (ví dụ `bookstore`). Ghi lại **MySQL Hostname**, **Database Name**, **Username**. Mật khẩu là mật khẩu hosting account (xem ở trang Account, mục *Show password*).
3. Bấm **phpMyAdmin** cạnh database vừa tạo, chọn **Import** và tải lên file `database/bookstore_db.sql`.
4. Trên máy tính, mở PowerShell trong thư mục dự án và chạy:

   ```
   powershell -ExecutionPolicy Bypass -File .\deploy-infinityfree.ps1
   ```

   Script hỏi thông tin FTP (trang Account, mục *FTP Details*) và MySQL, tự tạo `app/config/database.local.php` trên hosting rồi tải toàn bộ website vào `htdocs`. Mật khẩu không được lưu vào mã nguồn.
5. Mở tên miền của bạn để dùng thử. Tên miền mới có thể mất vài phút đến vài giờ mới truy cập được.

Muốn cập nhật web sau khi sửa code, chỉ cần chạy lại bước 4.

## Cấu trúc thư mục

```
app/
  config/        Kết nối database, cấu hình email
  Controllers/   Xử lý yêu cầu
  Models/        Truy vấn database
  Views/         Giao diện (client, admin, auth, layout)
  Helpers/       Bảo mật (chống XSS, CSRF), kiểm tra ảnh upload
database/        File SQL để import
public/          Thư mục gốc của web (index.php, assets, uploads)
vendor/          Thư viện PHPMailer (Composer)
```

## Bảo mật đã áp dụng

- Chống XSS (escape dữ liệu khi hiển thị) và CSRF (token cho mọi form và thao tác thay đổi dữ liệu).
- Ảnh upload được kiểm tra đuôi file và nội dung thật; thư mục `uploads` không cho chạy script.
- Chỉ người đặt đơn mới xem được đơn và gửi biên lai; mã đơn ngẫu nhiên.
- Giá, tồn kho và mã giảm giá được kiểm tra lại ở server khi đặt hàng; trừ kho an toàn khi nhiều người mua cùng lúc.
- Mật khẩu email nằm ngoài mã nguồn (`app/config/mail.php`, không đưa lên GitHub).
