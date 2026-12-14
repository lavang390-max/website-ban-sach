<!DOCTYPE html>
<html class="dark" lang="vi">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Thêm Banner Mới - Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <script src="https://cdn.tailwindcss.com?plugins=forms"></script>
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

            <div class="mb-6">
                <div class="flex items-center gap-2 text-sm text-gray-400 mb-1">
                    <span>Trang chủ</span> <i class="fa-solid fa-chevron-right text-[10px]"></i>
                    <span>Quản lý Nội dung</span> <i class="fa-solid fa-chevron-right text-[10px]"></i>
                    <span class="text-white font-bold">Thêm Banner Mới</span>
                </div>
                <h1 class="text-3xl font-bold text-white">Thêm Banner Mới</h1>
                <p class="text-sm text-gray-400 mt-1">Tạo mới banner quảng cáo để hiển thị trên website.</p>
            </div>

            <div class="bg-card-dark border border-border-dark rounded-xl p-8">
                <form action="index.php?page=admin-banner-create" method="POST" enctype="multipart/form-data">

                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                        <div class="lg:col-span-1">
                            <label class="block text-sm font-bold text-white mb-2">Hình ảnh Banner <span class="text-red-500">*</span></label>

                            <label class="block w-full aspect-[4/3] rounded-xl border-2 border-dashed border-gray-600 hover:border-primary hover:bg-[#143326]/50 transition-all cursor-pointer relative flex flex-col items-center justify-center gap-3 group overflow-hidden">

                                <div id="upload-placeholder" class="text-center p-4">
                                    <div class="size-12 rounded-full bg-[#1f4234] flex items-center justify-center text-gray-400 group-hover:text-primary mx-auto mb-3 transition-colors">
                                        <i class="fa-solid fa-cloud-arrow-up text-xl"></i>
                                    </div>
                                    <p class="text-sm font-bold text-primary group-hover:text-white transition-colors">Tải ảnh lên</p>
                                    <p class="text-xs text-gray-400 mt-1">hoặc kéo thả vào đây</p>
                                    <p class="text-[10px] text-gray-500 mt-2">PNG, JPG, GIF tối đa 5MB</p>
                                    <p class="text-[10px] text-gray-500">Kích thước khuyến nghị: 1920x600px</p>
                                </div>

                                <img id="image-preview" class="absolute inset-0 w-full h-full object-cover hidden">

                                <input type="file" name="image" class="hidden" accept="image/*" onchange="previewImage(this)" required>
                            </label>
                        </div>

                        <div class="lg:col-span-2 space-y-6">

                            <div>
                                <label class="block text-sm font-bold text-white mb-2">Tiêu đề Banner <span class="text-red-500">*</span></label>
                                <input type="text" name="title" required placeholder="Nhập tiêu đề banner (ví dụ: Chào hè rực rỡ)"
                                    class="w-full bg-input-dark border border-border-dark rounded-lg px-4 py-3 text-sm text-white focus:ring-1 focus:ring-primary focus:border-primary placeholder-gray-600">
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-white mb-2">Liên kết (URL đích)</label>
                                <input type="text" name="link" placeholder="https://bookstore.vn/khuyen-mai"
                                    class="w-full bg-input-dark border border-border-dark rounded-lg px-4 py-3 text-sm text-white focus:ring-1 focus:ring-primary focus:border-primary placeholder-gray-600">
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-white mb-2">Vị trí hiển thị</label>
                                <div class="relative">
                                    <select name="position" class="w-full bg-input-dark border border-border-dark rounded-lg px-4 py-3 text-sm text-white focus:ring-1 focus:ring-primary focus:border-primary appearance-none cursor-pointer">
                                        <option value="home_slider">Slider Chính (Trang chủ)</option>
                                        <option value="sidebar">Banner Phụ (Sidebar bên phải)</option>
                                        <option value="popup">Popup / Banner nhỏ</option>
                                    </select>
                                    <div class="absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none text-gray-400">
                                        <i class="fa-solid fa-chevron-down text-xs"></i>
                                    </div>
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-white mb-3">Trạng thái</label>
                                <div class="flex items-center gap-8">
                                    <label class="flex items-center gap-2 cursor-pointer group">
                                        <div class="relative flex items-center">
                                            <input type="radio" name="status" value="active" checked class="peer sr-only">
                                            <div class="w-5 h-5 rounded-full border-2 border-gray-500 peer-checked:border-primary peer-checked:bg-primary transition-all"></div>
                                            <div class="absolute inset-0 flex items-center justify-center scale-0 peer-checked:scale-100 transition-transform">
                                                <div class="w-2 h-2 rounded-full bg-black"></div>
                                            </div>
                                        </div>
                                        <span class="text-sm text-white font-medium">Hiển thị ngay</span>
                                    </label>

                                    <label class="flex items-center gap-2 cursor-pointer group">
                                        <div class="relative flex items-center">
                                            <input type="radio" name="status" value="inactive" class="peer sr-only">
                                            <div class="w-5 h-5 rounded-full border-2 border-gray-500 peer-checked:border-gray-400 transition-all"></div>
                                            <div class="absolute inset-0 flex items-center justify-center scale-0 peer-checked:scale-100 transition-transform">
                                                <div class="w-2 h-2 rounded-full bg-gray-500"></div>
                                            </div>
                                        </div>
                                        <span class="text-sm text-gray-400 group-hover:text-gray-300">Lưu nháp (Ẩn)</span>
                                    </label>
                                </div>
                            </div>

                        </div>
                    </div>

                    <div class="mt-8 pt-6 border-t border-border-dark flex justify-end gap-3">
                        <a href="index.php?page=admin-banner" class="px-6 py-2.5 rounded-lg border border-gray-600 text-gray-300 hover:text-white hover:bg-white/5 transition-all text-sm font-bold">
                            Hủy bỏ
                        </a>
                        <button type="submit" class="px-6 py-2.5 rounded-lg bg-primary text-[#051a12] font-bold text-sm hover:bg-white transition-colors shadow-[0_0_15px_rgba(19,236,109,0.3)] flex items-center gap-2">
                            <i class="fa-solid fa-floppy-disk"></i> Lưu Banner
                        </button>
                    </div>

                </form>
            </div>

            <p class="text-center text-[10px] text-gray-600 mt-8 mb-4">© 2024 BookStore Admin. All rights reserved.</p>
        </main>
    </div>

    <script>
        // Script để xem trước ảnh khi chọn file
        function previewImage(input) {
            const preview = document.getElementById('image-preview');
            const placeholder = document.getElementById('upload-placeholder');

            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.classList.remove('hidden');
                    placeholder.classList.add('opacity-0'); // Ẩn nội dung placeholder
                }
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
</body>

</html>