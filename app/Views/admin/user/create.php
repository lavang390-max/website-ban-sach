<!DOCTYPE html>
<html class="dark" lang="vi">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Thêm Người Dùng Mới - Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&display=swap" rel="stylesheet" />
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
                        "input-dark": "#143326",
                        "border-dark": "#1f4234"
                    },
                    fontFamily: {
                        "display": ["Be Vietnam Pro", "sans-serif"]
                    },
                },
            },
        }
    </script>
</head>

<body class="bg-bg-dark text-white font-display flex h-screen overflow-hidden">

    <?php require_once ROOT_PATH . '/app/Views/admin/layout/sidebar.php'; ?>

    <div class="flex-1 min-w-0 flex flex-col h-screen overflow-hidden">

        <?php require_once ROOT_PATH . '/app/Views/admin/layout/header.php'; ?>

        <main class="flex-1 overflow-y-auto p-4 md:p-8 custom-scrollbar">
            <div class="flex items-center gap-2 text-sm text-gray-400 mb-4">
                <a href="index.php?page=admin-user" class="hover:text-primary">Người dùng</a>
                <i class="fa-solid fa-chevron-right text-[10px]"></i>
                <span class="text-white font-medium">Thêm mới</span>
            </div>

            <div class="mb-8">
                <h1 class="text-2xl font-bold mb-1">Thêm Người Dùng Mới</h1>
                <p class="text-gray-400 text-sm">Điền thông tin chi tiết để tạo tài khoản khách hàng mới.</p>
            </div>

            <?php if (!empty($error)): ?>
                <div class="bg-red-500/10 border border-red-500/50 text-red-500 p-4 rounded-lg mb-6 flex items-center gap-3">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    <span><?= e($error) ?></span>
                </div>
            <?php endif; ?>

            <div class="bg-card-dark border border-border-dark rounded-xl p-8 max-w-5xl">
                <form action="" method="POST" enctype="multipart/form-data">

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div>
                            <label class="block text-sm text-gray-300 mb-2">Họ và tên <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none"><i class="fa-solid fa-user text-gray-500"></i></div>
                                <input type="text" name="name" required placeholder="VD: Nguyễn Văn A" value="<?= isset($_POST['name']) ? htmlspecialchars($_POST['name']) : '' ?>"
                                    class="w-full bg-input-dark border border-border-dark rounded-lg pl-10 pr-4 py-3 text-sm focus:ring-1 focus:ring-primary focus:border-primary placeholder-gray-500 text-white transition-colors">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm text-gray-300 mb-2">Email <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none"><i class="fa-solid fa-envelope text-gray-500"></i></div>
                                <input type="email" name="email" required placeholder="example@domain.com" value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>"
                                    class="w-full bg-input-dark border border-border-dark rounded-lg pl-10 pr-4 py-3 text-sm focus:ring-1 focus:ring-primary focus:border-primary placeholder-gray-500 text-white transition-colors">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm text-gray-300 mb-2">Số điện thoại <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none"><i class="fa-solid fa-phone text-gray-500"></i></div>
                                <input type="text" name="phone" required placeholder="VD: 0912 345 678" value="<?= isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : '' ?>"
                                    class="w-full bg-input-dark border border-border-dark rounded-lg pl-10 pr-4 py-3 text-sm focus:ring-1 focus:ring-primary focus:border-primary placeholder-gray-500 text-white transition-colors">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm text-gray-300 mb-2">Trạng thái tài khoản</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none"><i class="fa-solid fa-toggle-on text-gray-500"></i></div>
                                <select name="status" class="w-full bg-input-dark border border-border-dark rounded-lg pl-10 pr-4 py-3 text-sm focus:ring-primary cursor-pointer text-white appearance-none">
                                    <option value="active">Hoạt động</option>
                                    <option value="inactive">Chưa kích hoạt</option>
                                    <option value="banned">Bị khóa</option>
                                </select>
                                <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none"><i class="fa-solid fa-chevron-down text-gray-500 text-xs"></i></div>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm text-gray-300 mb-2">Mật khẩu <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none"><i class="fa-solid fa-lock text-gray-500"></i></div>
                                <input type="password" name="password" required
                                    class="w-full bg-input-dark border border-border-dark rounded-lg pl-10 pr-10 py-3 text-sm focus:ring-1 focus:ring-primary focus:border-primary placeholder-gray-500 text-white transition-colors">
                            </div>
                            <p class="text-[11px] text-gray-500 mt-1">Mật khẩu phải có ít nhất 6 ký tự.</p>
                        </div>

                        <div>
                            <label class="block text-sm text-gray-300 mb-2">Xác nhận mật khẩu <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none"><i class="fa-solid fa-rotate-right text-gray-500"></i></div>
                                <input type="password" name="confirm_password" required
                                    class="w-full bg-input-dark border border-border-dark rounded-lg pl-10 pr-4 py-3 text-sm focus:ring-1 focus:ring-primary focus:border-primary placeholder-gray-500 text-white transition-colors">
                            </div>
                        </div>
                    </div>

                    <div class="border-t border-border-dark my-6"></div>

                    <div class="mb-8">
                        <label class="block text-sm text-gray-300 mb-3">Ảnh đại diện</label>
                        <div class="flex items-center gap-4">
                            <div class="size-16 rounded-full bg-[#143326] border-2 border-dashed border-gray-600 flex items-center justify-center text-gray-500 overflow-hidden" id="avatar-preview">
                                <i class="fa-solid fa-camera text-xl"></i>
                            </div>
                            <div>
                                <label for="avatar_input" class="px-4 py-2 bg-[#1f4234] border border-border-dark rounded-lg text-sm text-gray-200 hover:text-white hover:bg-white/10 transition-colors font-medium mb-1 cursor-pointer inline-block">
                                    Tải ảnh lên
                                </label>
                                <input type="file" name="avatar" id="avatar_input" class="hidden" accept="image/*" onchange="previewImage(this)">
                                <p class="text-xs text-gray-500 mt-1">JPG, PNG hoặc GIF. Tối đa 2MB.</p>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-2">
                        <a href="index.php?page=admin-user" class="px-6 py-2.5 rounded-lg border border-gray-600 text-gray-300 hover:text-white hover:border-gray-400 hover:bg-white/5 transition-all text-sm font-medium">
                            Hủy bỏ
                        </a>
                        <button type="submit" class="px-6 py-2.5 rounded-lg bg-primary text-[#051a12] font-bold text-sm hover:bg-white transition-colors shadow-[0_0_15px_rgba(19,236,109,0.3)] flex items-center gap-2">
                            <i class="fa-solid fa-save"></i> Lưu người dùng
                        </button>
                    </div>

                </form>
            </div>
            <p class="text-center text-[10px] text-gray-600 mt-8 mb-4">© 2024 BookStore Admin. All rights reserved.</p>
        </main>
    </div>

    <script>
        function previewImage(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    const previewDiv = document.getElementById('avatar-preview');
                    previewDiv.innerHTML = `<img src="${e.target.result}" class="w-full h-full object-cover">`;
                    previewDiv.classList.remove('border-dashed', 'text-gray-500');
                    previewDiv.classList.add('border-solid', 'border-primary');
                }
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
</body>

</html>