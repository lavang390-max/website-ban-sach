<!DOCTYPE html>
<html class="dark" lang="vi">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Đổi mật khẩu - BookStore</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary": "#13ec6d",
                        "bg-dark": "#051a12",
                        "card-dark": "#0b2419",
                        "border-dark": "#1f4234",
                        "input-dark": "#143326"
                    },
                    fontFamily: {
                        "display": ["Be Vietnam Pro", "sans-serif"]
                    },
                },
            },
        }
    </script>
</head>

<body class="bg-bg-dark text-white font-display">

    <?php require_once ROOT_PATH . '/app/Views/layout/header.php'; ?>

    <div class="container mx-auto px-4 py-8">
        <div class="flex flex-col sm:flex-row justify-between sm:items-end gap-4 mb-6 md:mb-8">
            <div>
                <h1 class="text-2xl md:text-3xl font-bold mb-1">Tài khoản của tôi</h1>
                <p class="text-gray-400 text-sm">Quản lý thông tin cá nhân và bảo mật tài khoản.</p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
            <div class="lg:col-span-1 space-y-6">
                <div class="bg-card-dark border border-border-dark rounded-2xl p-6 text-center hidden lg:block">
                    <div class="w-24 h-24 mx-auto mb-4 rounded-full border-2 border-primary p-1 overflow-hidden">
                        <img src="<?= !empty($user['avatar']) ? $user['avatar'] : "https://ui-avatars.com/api/?name=" . urlencode($user['name']) . "&background=13ec6d&color=051a12" ?>" class="w-full h-full rounded-full object-cover">
                    </div>
                    <h2 class="text-xl font-bold mb-1"><?= e($user['name']) ?></h2>
                    <p class="text-gray-500 text-xs"><?= e($user['email']) ?></p>
                </div>
                <nav class="bg-card-dark border border-border-dark rounded-2xl overflow-hidden">
                    <a href="index.php?page=profile" class="flex items-center gap-3 px-6 py-4 text-gray-400 hover:bg-[#143326] hover:text-white transition-colors border-l-4 border-transparent">
                        <i class="fa-solid fa-user"></i> Thông tin chung
                    </a>
                    <a href="index.php?page=my-orders" class="flex items-center gap-3 px-6 py-4 text-gray-400 hover:bg-[#143326] hover:text-white transition-colors border-l-4 border-transparent">
                        <i class="fa-solid fa-receipt"></i> Lịch sử đơn hàng
                    </a>
                    <a href="index.php?page=my-addresses" class="flex items-center gap-3 px-6 py-4 text-gray-400 hover:bg-[#143326] hover:text-white transition-colors border-l-4 border-transparent">
                        <i class="fa-solid fa-location-dot"></i> Sổ địa chỉ
                    </a>
                    <a href="index.php?page=change-password" class="flex items-center gap-3 px-6 py-4 bg-primary text-[#051a12] font-bold border-l-4 border-[#051a12]">
                        <i class="fa-solid fa-lock"></i> Đổi mật khẩu
                    </a>
                    <div class="border-t border-border-dark"></div>
                    <a href="index.php?page=logout" class="flex items-center gap-3 px-6 py-4 text-red-500 hover:bg-red-500/10 transition-colors border-l-4 border-transparent">
                        <i class="fa-solid fa-right-from-bracket"></i> Đăng xuất
                    </a>
                </nav>
            </div>

            <div class="lg:col-span-3">
                <div class="bg-card-dark border border-border-dark rounded-2xl p-6 md:p-10 max-w-2xl mx-auto">

                    <h3 class="text-xl font-bold mb-8 flex items-center gap-2 text-primary">
                        <i class="fa-solid fa-rotate"></i> Thay đổi mật khẩu
                    </h3>

                    <?php if (!empty($error)): ?>
                        <div class="bg-red-500/10 border border-red-500/20 text-red-500 px-4 py-3 rounded-xl mb-6 text-sm flex items-center gap-2">
                            <i class="fa-solid fa-circle-exclamation"></i> <?= e($error) ?>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($success)): ?>
                        <div class="bg-green-500/10 border border-green-500/20 text-green-500 px-4 py-3 rounded-xl mb-6 text-sm flex items-center gap-2">
                            <i class="fa-solid fa-circle-check"></i> <?= e($success) ?>
                        </div>
                    <?php endif; ?>

                    <form action="" method="POST" class="space-y-6">

                        <div>
                            <label class="block text-sm font-bold text-gray-400 mb-2">Mật khẩu hiện tại</label>
                            <div class="relative">
                                <input type="password" name="current_password" required placeholder="Nhập mật khẩu hiện tại"
                                    class="w-full bg-transparent border border-border-dark rounded-xl px-4 py-3 text-sm text-white focus:border-primary focus:ring-1 focus:ring-primary pr-10">
                                <button type="button" onclick="togglePassword(this)" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-500 hover:text-white">
                                    <i class="fa-regular fa-eye-slash"></i>
                                </button>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-gray-400 mb-2">Mật khẩu mới</label>
                            <div class="relative">
                                <input type="password" name="new_password" id="new_password" required placeholder="Nhập mật khẩu mới" oninput="checkStrength()"
                                    class="w-full bg-transparent border border-border-dark rounded-xl px-4 py-3 text-sm text-white focus:border-primary focus:ring-1 focus:ring-primary pr-10">
                                <button type="button" onclick="togglePassword(this)" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-500 hover:text-white">
                                    <i class="fa-regular fa-eye-slash"></i>
                                </button>
                            </div>

                            <div class="flex gap-1 mt-3 h-1.5">
                                <div id="strength-1" class="flex-1 bg-gray-700 rounded-full transition-colors duration-300"></div>
                                <div id="strength-2" class="flex-1 bg-gray-700 rounded-full transition-colors duration-300"></div>
                                <div id="strength-3" class="flex-1 bg-gray-700 rounded-full transition-colors duration-300"></div>
                                <div id="strength-4" class="flex-1 bg-gray-700 rounded-full transition-colors duration-300"></div>
                            </div>
                            <p class="text-xs text-gray-500 mt-2 flex items-start gap-1">
                                <i class="fa-solid fa-circle-info mt-0.5"></i>
                                Mật khẩu nên có ít nhất 8 ký tự, bao gồm chữ hoa, chữ thường và số để đảm bảo an toàn.
                            </p>
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-gray-400 mb-2">Xác nhận mật khẩu mới</label>
                            <div class="relative">
                                <input type="password" name="confirm_password" required placeholder="Nhập lại mật khẩu mới"
                                    class="w-full bg-transparent border border-border-dark rounded-xl px-4 py-3 text-sm text-white focus:border-primary focus:ring-1 focus:ring-primary pr-10">
                                <button type="button" onclick="togglePassword(this)" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-500 hover:text-white">
                                    <i class="fa-regular fa-eye-slash"></i>
                                </button>
                            </div>
                        </div>

                        <div class="flex items-center gap-4 pt-4">
                            <button type="submit" class="bg-primary text-bg-dark font-bold py-3 px-8 rounded-xl hover:bg-white transition-all shadow-[0_0_15px_rgba(19,236,109,0.3)] flex items-center gap-2">
                                <i class="fa-solid fa-floppy-disk"></i> Lưu mật khẩu mới
                            </button>
                            <button type="reset" class="bg-transparent text-gray-400 font-bold py-3 px-6 rounded-xl hover:text-white transition-colors">
                                Hủy
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Hàm ẩn/hiện mật khẩu
        function togglePassword(btn) {
            const input = btn.previousElementSibling;
            const icon = btn.querySelector('i');

            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            }
        }

        // Hàm kiểm tra độ mạnh mật khẩu
        function checkStrength() {
            const password = document.getElementById('new_password').value;
            const bars = [
                document.getElementById('strength-1'),
                document.getElementById('strength-2'),
                document.getElementById('strength-3'),
                document.getElementById('strength-4')
            ];

            let strength = 0;
            if (password.length >= 8) strength++;
            if (password.match(/[a-z]/) && password.match(/[A-Z]/)) strength++;
            if (password.match(/\d/)) strength++;
            if (password.match(/[^a-zA-Z\d]/)) strength++;

            // Reset màu
            bars.forEach(bar => bar.className = 'flex-1 bg-gray-700 rounded-full transition-colors duration-300');

            // Tô màu theo độ mạnh
            const colors = ['bg-red-500', 'bg-orange-500', 'bg-yellow-500', 'bg-green-500'];
            for (let i = 0; i < strength; i++) {
                bars[i].classList.remove('bg-gray-700');
                bars[i].classList.add(colors[strength - 1]);
            }
        }
    </script>
</body>

</html>