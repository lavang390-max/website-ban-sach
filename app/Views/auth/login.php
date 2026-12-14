<!DOCTYPE html>
<html class="dark" lang="vi">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Đăng nhập - Nhà Sách Online</title>
    <link href="https://fonts.googleapis.com" rel="preconnect" />
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect" />
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@300;400;500;600;700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />

    <script src="https://cdn.tailwindcss.com?plugins=forms"></script>
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary": "#00dd80",
                        "bg-deep": "#051a12",
                        "card-bg": "#0b2419",
                        "input-bg": "#143326",
                        "border-color": "#1f4234",
                    },
                    fontFamily: {
                        "display": ["Be Vietnam Pro", "sans-serif"]
                    },
                },
            },
        }
    </script>
</head>

<body class="bg-bg-deep text-white font-display min-h-screen flex items-center justify-center p-4 relative overflow-hidden">

    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="absolute top-0 left-1/4 w-96 h-96 bg-primary/10 rounded-full blur-[120px] opacity-50"></div>
        <div class="absolute bottom-0 right-1/4 w-96 h-96 bg-blue-500/10 rounded-full blur-[120px] opacity-50"></div>
    </div>

    <div class="w-full max-w-[450px] bg-card-bg border border-border-color rounded-[2rem] p-8 md:p-10 shadow-[0_20px_50px_-12px_rgba(0,0,0,0.5)] relative z-10 animate-[fadeIn_0.4s_ease-out]">

        <a href="index.php" class="absolute top-6 right-6 text-gray-500 hover:text-white transition-colors" title="Về trang chủ">
            <i class="fa-solid fa-xmark text-xl"></i>
        </a>

        <div class="flex justify-center mb-6">
            <div class="size-12 rounded-full bg-primary/10 flex items-center justify-center text-primary">
                <i class="fa-solid fa-book-open text-2xl"></i>
            </div>
        </div>

        <div class="text-center mb-8">
            <h1 class="text-2xl font-bold mb-2">Chào mừng trở lại!</h1>
            <p class="text-gray-400 text-sm">Nhập thông tin để truy cập tài khoản</p>
        </div>

        <?php 
            $errMessage = $error ?? '';
            if (empty($errMessage) && isset($_GET['error'])) {
                switch ($_GET['error']) {
                    case 'banned': $errMessage = 'Tài khoản của bạn đã bị khóa.'; break;
                    default: $errMessage = 'Đã có lỗi xảy ra trong quá trình xác thực.'; break;
                }
            }
        ?>
        <?php if (!empty($errMessage)): ?>
            <div class="bg-red-500/10 border border-red-500/20 text-red-500 p-3 rounded-xl mb-6 text-sm text-center flex items-center justify-center gap-2">
                <i class="fa-solid fa-circle-exclamation"></i> <?= htmlspecialchars($errMessage) ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['msg']) && $_GET['msg'] == 'registered'): ?>
            <div class="bg-green-500/10 border border-green-500/20 text-green-500 p-3 rounded-xl mb-6 text-sm text-center flex items-center justify-center gap-2">
                <i class="fa-solid fa-check-circle"></i> Đăng ký thành công!
            </div>
        <?php endif; ?>
        <form action="" method="POST" class="space-y-5">

            <div class="space-y-1.5">
                <label class="text-xs font-bold text-gray-400 ml-1 uppercase tracking-wider">Email</label>
                <input type="email" name="email" required placeholder="name@example.com" value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>"
                    class="w-full bg-input-bg border border-border-color rounded-xl px-4 py-3 text-white placeholder-gray-600 focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-all text-sm">
            </div>

            <div class="space-y-1.5">
                <div class="flex justify-between items-center ml-1">
                    <label class="text-xs font-bold text-gray-400 uppercase tracking-wider">Mật khẩu</label>
                    <a href="#" class="text-xs font-bold text-primary hover:text-white transition-colors">Quên mật khẩu?</a>
                </div>
                <div class="relative">
                    <input type="password" name="password" id="passwordInput" required placeholder="••••••••"
                        class="w-full bg-input-bg border border-border-color rounded-xl px-4 py-3 text-white placeholder-gray-600 focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-all text-sm pr-10">

                    <button type="button" onclick="togglePassword()" class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-500 hover:text-white focus:outline-none">
                        <i class="fa-regular fa-eye text-xs" id="eyeIcon"></i>
                    </button>
                </div>
            </div>

            <button type="submit" class="w-full bg-primary text-[#051a12] font-bold py-3.5 rounded-xl hover:bg-white hover:scale-[1.02] transition-all shadow-lg shadow-primary/20 mt-2">
                Đăng nhập
            </button>
        </form>

        <div class="mt-8 text-center text-sm text-gray-500">
            Bạn chưa có tài khoản? <a href="index.php?page=register" class="text-primary font-bold hover:underline ml-1">Đăng ký ngay</a>
        </div>
    </div>

    <style>
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: scale(0.95);
            }

            to {
                opacity: 1;
                transform: scale(1);
            }
        }
    </style>

    <script>
        function togglePassword() {
            const input = document.getElementById('passwordInput');
            const icon = document.getElementById('eyeIcon');
            if (input.type === "password") {
                input.type = "text";
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = "password";
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }
    </script>
</body>

</html>