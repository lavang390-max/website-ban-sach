<!DOCTYPE html>
<html class="dark" lang="vi">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Chỉnh sửa Danh mục - Admin</title>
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

            <div class="mb-8 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                <div>
                    <div class="flex items-center gap-2 text-sm text-gray-400 mb-1">
                        <span>Danh mục</span> <i class="fa-solid fa-chevron-right text-[10px]"></i>
                        <span class="text-white">Chỉnh sửa</span>
                    </div>
                    <h1 class="text-2xl font-bold mb-1">Chỉnh sửa Danh mục</h1>
                </div>
                <a href="index.php?page=admin-category" class="px-4 py-2 bg-[#1f4234] border border-border-dark text-gray-300 rounded-lg text-sm font-bold hover:text-white transition-colors flex items-center gap-2">
                    <i class="fa-solid fa-arrow-left"></i> Quay lại danh sách
                </a>
            </div>

            <div class="bg-card-dark border border-border-dark rounded-xl p-8 max-w-5xl">
                <form action="" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="id" value="<?= e($category['id']) ?>">

                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                        <div class="lg:col-span-1 space-y-4">
                            <div>
                                <label class="block text-sm font-bold text-gray-400 mb-2">Biểu tượng / Hình ảnh</label>
                                <p class="text-xs text-gray-500 mb-3">Nhập mã Icon (FontAwesome) hoặc tải ảnh lên.</p>

                                <div class="aspect-square rounded-xl bg-[#143326] border-2 border-dashed border-[#2a5544] flex items-center justify-center mb-4 relative overflow-hidden group">
                                    <?php if (strpos($category['icon'], 'fa-') !== false): ?>
                                        <i id="preview-icon" class="fa-solid <?= e($category['icon']) ?> text-6xl text-gray-500"></i>
                                        <img id="preview-img" src="" class="w-full h-full object-cover hidden">
                                    <?php else: ?>
                                        <i id="preview-icon" class="hidden text-6xl text-gray-500"></i>
                                        <img id="preview-img" src="<?= e($category['icon']) ?>" class="w-full h-full object-cover">
                                    <?php endif; ?>
                                </div>

                                <div class="mb-3">
                                    <label class="text-[10px] text-gray-400 uppercase font-bold mb-1 block">Cách 1: Dùng Icon Font</label>
                                    <?php
                                    // Logic: Chỉ điền value nếu nó là icon (chứa 'fa-'), còn là đường dẫn ảnh thì để trống cho đỡ rối
                                    $iconValue = (strpos($category['icon'], 'fa-') !== false) ? $category['icon'] : '';
                                    ?>
                                    <input type="text" name="icon_text" value="<?= e($iconValue) ?>" placeholder="VD: fa-book, fa-user..."
                                        class="w-full bg-input-dark border border-border-dark rounded-lg px-3 py-2 text-sm text-white focus:ring-1 focus:ring-primary focus:border-primary placeholder-gray-600">
                                </div>

                                <div class="flex items-center justify-between text-xs text-gray-500 mb-2">
                                    <span>------- HOẶC -------</span>
                                </div>

                                <label class="block text-[10px] text-gray-400 uppercase font-bold mb-1">Cách 2: Tải ảnh mới</label>
                                <label class="block w-full cursor-pointer group relative">
                                    <div class="w-full py-3 rounded-lg bg-[#102a20] border border-border-dark border-dashed group-hover:border-primary text-center transition-colors">
                                        <div class="flex flex-col items-center gap-1">
                                            <i class="fa-solid fa-cloud-arrow-up text-gray-400 group-hover:text-primary"></i>
                                            <span class="text-xs font-bold text-gray-300 group-hover:text-white">Chọn tệp ảnh</span>
                                        </div>
                                    </div>
                                    <input type="file" name="icon_file" class="absolute inset-0 opacity-0 cursor-pointer w-full h-full">
                                </label>
                            </div>
                        </div>

                        <div class="lg:col-span-2 space-y-6">

                            <div>
                                <label class="block text-sm font-bold text-gray-200 mb-2">Tên danh mục <span class="text-red-500">*</span></label>
                                <input type="text" name="name" value="<?= htmlspecialchars($category['name']) ?>" required
                                    class="w-full bg-input-dark border border-border-dark rounded-lg px-4 py-3 text-sm focus:ring-1 focus:ring-primary focus:border-primary text-white font-medium">
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-gray-200 mb-2">Đường dẫn (Slug)</label>
                                <div class="flex rounded-lg shadow-sm">
                                    <span class="inline-flex items-center px-4 rounded-l-lg border border-r-0 border-border-dark bg-[#1f4234] text-gray-400 text-xs select-none">
                                        bookstore.vn/danh-muc/
                                    </span>
                                    <input type="text" name="slug" value="<?= htmlspecialchars($category['slug']) ?>"
                                        class="rounded-none rounded-r-lg bg-input-dark border border-border-dark text-white focus:ring-primary block flex-1 min-w-0 w-full text-sm py-3 px-4 font-mono">
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-gray-200 mb-2">Mô tả danh mục</label>
                                <textarea name="description" rows="4" class="w-full bg-input-dark border border-border-dark rounded-lg px-4 py-3 text-sm focus:ring-1 focus:ring-primary focus:border-primary text-gray-300 resize-none"><?= htmlspecialchars($category['description']) ?></textarea>
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-gray-200 mb-3">Trạng thái hiển thị</label>
                                <div class="flex items-center gap-6">

                                    <label class="flex items-center gap-2 cursor-pointer group">
                                        <div class="relative flex items-center">
                                            <input type="radio" name="status" value="1"
                                                <?= e(($category['status'] == 1) ? 'checked' : '') ?>
                                                class="peer sr-only">
                                            <div class="w-5 h-5 rounded-full border-2 border-gray-500 peer-checked:border-primary peer-checked:bg-primary transition-all"></div>
                                            <div class="absolute inset-0 flex items-center justify-center scale-0 peer-checked:scale-100 transition-transform">
                                                <div class="w-2 h-2 rounded-full bg-black"></div>
                                            </div>
                                        </div>
                                        <span class="text-sm text-gray-300 group-hover:text-white transition-colors">Hiển thị</span>
                                    </label>

                                    <label class="flex items-center gap-2 cursor-pointer group">
                                        <div class="relative flex items-center">
                                            <input type="radio" name="status" value="0"
                                                <?= e(($category['status'] == 0) ? 'checked' : '') ?>
                                                class="peer sr-only">
                                            <div class="w-5 h-5 rounded-full border-2 border-gray-500 peer-checked:border-gray-400 transition-all"></div>
                                            <div class="absolute inset-0 flex items-center justify-center scale-0 peer-checked:scale-100 transition-transform">
                                                <div class="w-2 h-2 rounded-full bg-gray-500"></div>
                                            </div>
                                        </div>
                                        <span class="text-sm text-gray-400 group-hover:text-gray-300 transition-colors">Đã ẩn</span>
                                    </label>

                                </div>
                            </div>

                        </div>
                    </div>

                    <div class="mt-8 pt-6 border-t border-border-dark flex justify-end gap-3">
                        <a href="index.php?page=admin-category" class="px-6 py-2.5 rounded-lg border border-gray-600 text-gray-300 hover:text-white hover:bg-white/5 transition-all text-sm font-medium">
                            Hủy bỏ
                        </a>
                        <button type="submit" class="px-6 py-2.5 rounded-lg bg-primary text-[#051a12] font-bold text-sm hover:bg-white transition-colors shadow-[0_0_15px_rgba(19,236,109,0.3)] flex items-center gap-2">
                            <i class="fa-solid fa-floppy-disk"></i> Cập nhật
                        </button>
                    </div>

                </form>
            </div>

            <p class="text-center text-[10px] text-gray-600 mt-8 mb-4">© 2024 BookStore Admin. All rights reserved.</p>
        </main>
    </div>
</body>

</html>