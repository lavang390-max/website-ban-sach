<?php
require_once ROOT_PATH . '/app/Models/UserModel.php';
require_once ROOT_PATH . '/app/Models/AdminModel.php';
class AuthController
{

    // 1. Xử lý Đăng ký
    public function register()
    {
        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $userModel = new UserModel();
            $name = trim($_POST['name']);
            $email = trim($_POST['email']);
            $password = $_POST['password'];
            $confirm_password = $_POST['confirm_password'];

            // Validate
            if ($password !== $confirm_password) {
                $error = "Mật khẩu xác nhận không khớp!";
            } elseif (strlen($password) < 6) {
                $error = "Mật khẩu phải có ít nhất 6 ký tự!";
            } elseif ($userModel->isEmailExists($email)) {
                $error = "Email này đã được sử dụng!";
            } else {
                // Thêm vào DB
                if ($userModel->register(['name' => $name, 'email' => $email, 'password' => $password])) {
                    header("Location: index.php?page=login&msg=registered");
                    exit;
                } else {
                    $error = "Lỗi hệ thống, vui lòng thử lại sau.";
                }
            }
        }
        require_once ROOT_PATH . '/app/Views/auth/register.php';
    }

    // 2. Xử lý Đăng nhập
    public function login()
    {
        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $userModel = new UserModel();
            $email = trim($_POST['email']);
            $password = $_POST['password'];

            $user = $userModel->getUserByEmail($email);

            if ($user) {
                // Kiểm tra mật khẩu
                if (password_verify($password, $user['password'])) {

                    // --- KIỂM TRA TRẠNG THÁI (status) ---
                    if ($user['status'] !== 'active') {
                        $error = "Tài khoản của bạn đã bị khóa hoặc chưa kích hoạt!";
                    } else {
                        // Đăng nhập thành công -> Lưu Session
                        $_SESSION['user'] = [
                            'id' => $user['id'],
                            'name' => $user['name'],
                            'email' => $user['email'],
                            'role' => $user['role'],
                            'avatar' => $user['avatar'],
                            'phone' => $user['phone']
                        ];

                        // Chuyển hướng
                        if ($user['role'] === 'admin') {
                            $_SESSION['admin_logged_in'] = true;
                            $_SESSION['admin_user'] = [
                                'id' => $user['id'],
                                'name' => $user['name'],
                                'email' => $user['email'],
                                'avatar' => $user['avatar']
                            ];
                            header("Location: index.php?page=admin-dashboard");
                        } else {
                            header("Location: index.php");
                        }
                        exit;
                    }
                } else {
                    $error = "Mật khẩu không chính xác!";
                }
            } else {
                $error = "Email không tồn tại trong hệ thống!";
            }
        }
        require_once ROOT_PATH . '/app/Views/auth/login.php';
    }

    // 3. Đăng xuất
    public function logout()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $_SESSION = [];
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
        session_destroy();
        header("Location: index.php");
        exit;
    }
}
