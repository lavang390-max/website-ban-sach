<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập quản trị</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body class="bg-gray-900 min-h-screen flex items-center justify-center">

    <div class="bg-gray-800 p-8 rounded-2xl shadow-2xl w-full max-w-md border border-gray-700">
        <div class="text-center mb-8">
            <div class="size-16 bg-green-500/20 text-green-500 rounded-full flex items-center justify-center mx-auto mb-4 text-2xl border border-green-500/50">
                <i class="fa-solid fa-user-shield"></i>
            </div>
            <h1 class="text-2xl font-bold text-white">Quản Trị Hệ Thống</h1>
            <p class="text-gray-400 text-sm mt-2">Vui lòng đăng nhập để tiếp tục</p>
        </div>

        <?php if (isset($error)): ?>
            <div class="bg-red-500/10 border border-red-500/50 text-red-500 text-sm p-3 rounded-lg mb-6 flex items-center gap-2">
                <i class="fa-solid fa-circle-exclamation"></i> <?= e($error) ?>
            </div>
        <?php endif; ?>

        <form action="index.php?page=admin-login-post" method="POST" class="space-y-6">
            <div>
                <label class="block text-xs font-bold text-gray-400 mb-1 ml-1 uppercase">Email</label>
                <div class="relative">
                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-500"><i class="fa-regular fa-envelope"></i></span>
                    <input type="email" name="email" required placeholder="admin@example.com"
                        class="w-full bg-gray-900 border border-gray-700 rounded-xl py-3 pl-10 pr-4 text-white focus:outline-none focus:border-green-500 focus:ring-1 focus:ring-green-500 transition-all">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-400 mb-1 ml-1 uppercase">Mật khẩu</label>
                <div class="relative">
                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-500"><i class="fa-solid fa-lock"></i></span>
                    <input type="password" name="password" required placeholder="••••••••"
                        class="w-full bg-gray-900 border border-gray-700 rounded-xl py-3 pl-10 pr-4 text-white focus:outline-none focus:border-green-500 focus:ring-1 focus:ring-green-500 transition-all">
                </div>
            </div>

            <button type="submit" class="w-full bg-green-500 text-gray-900 font-bold py-3.5 rounded-xl hover:bg-white transition-all shadow-lg hover:shadow-green-500/50">
                Đăng Nhập
            </button>
        </form>

        <div class="text-center mt-6">
            <a href="index.php" class="text-sm text-gray-500 hover:text-white transition-colors"><i class="fa-solid fa-arrow-left mr-1"></i> Quay về trang chủ</a>
        </div>
    </div>

</body>

</html>