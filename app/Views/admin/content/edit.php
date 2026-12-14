<!DOCTYPE html>
<html class="dark" lang="vi">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Chỉnh sửa Banner - Admin</title>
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
                <a href="index.php?page=admin-content" class="text-gray-400 hover:text-white text-sm flex items-center gap-2 mb-2">
                    <i class="fa-solid fa-arrow-left"></i> Quay lại danh sách
                </a>
                <h1 class="text-2xl font-bold">Chỉnh sửa Banner</h1>
                <p class="text-sm text-gray-400">Cập nhật thông tin chi tiết cho banner quảng cáo.</p>
            </div>

            <div class="bg-card-dark border border-border-dark rounded-xl p-8 max-w-4xl">
                <form action="index.php?page=admin-banner-edit&id=<?= e($banner['id']) ?>" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="id" value="<?= e($banner['id']) ?>">

                    <div class="mb-6">
                        <label class="block text-sm font-bold text-gray-200 mb-2">Tiêu đề Banner <span class="text-red-500">*</span></label>
                        <input type="text" name="title" value="<?= htmlspecialchars($banner['title']) ?>" required
                            class="w-full bg-input-dark border border-border-dark rounded-lg px-4 py-3 text-sm focus:ring-1 focus:ring-primary focus:border-primary text-white placeholder-gray-500">
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">

                        <div>
                            <label class="block text-sm font-bold text-gray-200 mb-2">Hình ảnh hiện tại</label>
                            <div class="rounded-lg border border-border-dark overflow-hidden bg-black/20 h-48 flex items-center justify-center relative">
                                <img src="<?= e($banner['image']) ?>" class="max-w-full max-h-full object-contain">
                                <span class="absolute bottom-2 left-2 bg-black/60 px-2 py-1 rounded text-[10px] text-gray-300">Đang sử dụng</span>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-gray-200 mb-2">Tải lên ảnh mới</label>
                            <label class="block w-full h-48 rounded-lg border-2 border-dashed border-border-dark hover:border-primary hover:bg-[#143326]/50 transition-colors cursor-pointer relative flex flex-col items-center justify-center gap-2 group">
                                <div id="upload-placeholder" class="text-center">
                                    <div class="size-10 rounded-full bg-[#1f4234] flex items-center justify-center text-gray-400 group-hover:text-primary mx-auto mb-2 transition-colors">
                                        <i class="fa-solid fa-cloud-arrow-up"></i>
                                    </div>
                                    <p class="text-xs font-bold text-gray-300">Nhấn để tải lên</p>
                                    <p class="text-[10px] text-gray-500 mt-1">SVG, PNG, JPG (Max 5MB)</p>
                                </div>
                                <img id="new-image-preview" class="absolute inset-0 w-full h-full object-contain p-2 hidden">
                                <input type="file" name="image" class="hidden" accept="image/*" onchange="previewNewImage(this)">
                            </label>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div>
                            <label class="block text-sm font-bold text-gray-200 mb-2">Liên kết (URL đích)</label>
                            <div class="relative">
                                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-500"><i class="fa-solid fa-link text-xs"></i></span>
                                <input type="text" name="link" value="<?= htmlspecialchars($banner['link']) ?>"
                                    class="w-full bg-input-dark border border-border-dark rounded-lg pl-9 pr-4 py-3 text-sm text-white focus:ring-1 focus:ring-primary focus:border-primary">
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-200 mb-2">Vị trí hiển thị</label>
                            <select name="position" class="w-full bg-input-dark border border-border-dark rounded-lg px-4 py-3 text-sm text-white focus:ring-1 focus:ring-primary focus:border-primary">
                                <option value="home_slider" <?= e($banner['position'] == 'home_slider' ? 'selected' : '') ?>>Slider Trang chủ</option>
                                <option value="sidebar" <?= e($banner['position'] == 'sidebar' ? 'selected' : '') ?>>Banner Phụ (Sidebar)</option>
                                <option value="popup" <?= e($banner['position'] == 'popup' ? 'selected' : '') ?>>Popup / Banner nhỏ</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-8">
                        <label class="block text-sm font-bold text-gray-200 mb-3">Trạng thái</label>
                        <div class="flex items-center gap-6">
                            <label class="flex items-center gap-2 cursor-pointer group">
                                <div class="relative flex items-center">
                                    <input type="radio" name="status" value="active" <?= e($banner['status'] == 'active' ? 'checked' : '') ?> class="peer sr-only">
                                    <div class="w-5 h-5 rounded-full border-2 border-gray-500 peer-checked:border-primary peer-checked:bg-primary transition-all"></div>
                                    <div class="absolute inset-0 flex items-center justify-center scale-0 peer-checked:scale-100 transition-transform">
                                        <div class="w-2 h-2 rounded-full bg-black"></div>
                                    </div>
                                </div>
                                <span class="text-sm text-gray-300 group-hover:text-white">Hiển thị</span>
                            </label>

                            <label class="flex items-center gap-2 cursor-pointer group">
                                <div class="relative flex items-center">
                                    <input type="radio" name="status" value="inactive" <?= e($banner['status'] == 'inactive' ? 'checked' : '') ?> class="peer sr-only">
                                    <div class="w-5 h-5 rounded-full border-2 border-gray-500 peer-checked:border-gray-400 transition-all"></div>
                                    <div class="absolute inset-0 flex items-center justify-center scale-0 peer-checked:scale-100 transition-transform">
                                        <div class="w-2 h-2 rounded-full bg-gray-500"></div>
                                    </div>
                                </div>
                                <span class="text-sm text-gray-400 group-hover:text-gray-300">Ẩn</span>
                            </label>
                        </div>
                        <p class="text-xs text-gray-500 mt-2">Banner ở trạng thái "Ẩn" sẽ không xuất hiện trên website.</p>
                    </div>

                    <div class="flex justify-end gap-3 pt-6 border-t border-border-dark">
                        <a href="index.php?page=admin-banner-edit" class="px-6 py-2.5 rounded-lg border border-gray-600 text-gray-300 hover:text-white hover:bg-white/5 transition-all text-sm font-medium">Hủy</a>
                        <button type="submit" class="px-6 py-2.5 rounded-lg bg-primary text-[#051a12] font-bold text-sm hover:bg-white transition-colors shadow-[0_0_15px_rgba(19,236,109,0.3)] flex items-center gap-2">
                            <i class="fa-solid fa-floppy-disk"></i> Cập nhật
                        </button>
                    </div>

                </form>
            </div>
        </main>
    </div>

    <script>
        // Script xem trước ảnh mới khi chọn file
        function previewNewImage(input) {
            const preview = document.getElementById('new-image-preview');
            const placeholder = document.getElementById('upload-placeholder');

            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.classList.remove('hidden');
                    placeholder.classList.add('opacity-0'); // Ẩn chữ đi nhưng vẫn giữ layout
                }
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
</body>

</html>