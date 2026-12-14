<?php
require_once ROOT_PATH . '/app/Models/AdminModel.php';

class AdminAuthController
{

    // Hiển thị trang đăng nhập
    public function login()
    {
        // Nếu đã đăng nhập admin rồi -> chuyển thẳng vào Dashboard
        if (isset($_SESSION['admin_logged_in'])) {
            header("Location: index.php?page=admin-dashboard");
            exit;
        }
        require_once ROOT_PATH . '/app/Views/auth/authlogin.php';
    }

    // Xử lý đăng nhập
    public function processLogin()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'];
            $password = $_POST['password'];

            $model = new AdminModel();
            $admin = $model->authenticateAdmin($email, $password);

            if ($admin) {
                // Đăng nhập thành công -> Lưu session Admin
                $_SESSION['admin_logged_in'] = true;
                $_SESSION['admin_user'] = [
                    'id' => $admin['id'],
                    'name' => $admin['name'],
                    'email' => $admin['email'],
                    'avatar' => $admin['avatar']
                ];

                // Chuyển hướng vào trang Dashboard
                header("Location: index.php?page=admin-dashboard");
                exit;
            } else {
                // Đăng nhập thất bại
                $error = "Email/Password sai hoặc bạn không có quyền Admin!";
                require_once ROOT_PATH . '/app/Views/auth/authlogin.php';
            }
        }
    }

    // Đăng xuất
    public function logout()
    {
        unset($_SESSION['admin_logged_in']);
        unset($_SESSION['admin_user']);
        header("Location: index.php?page=admin-login");
        exit;
    }
}
