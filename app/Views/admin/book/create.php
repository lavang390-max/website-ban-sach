<!DOCTYPE html>
<html class="dark" lang="vi">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Thêm Sách Mới - Admin</title>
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

        <main class="flex-1 overflow-y-auto p-4 md:p-6 custom-scrollbar">
            <form action="" method="POST" enctype="multipart/form-data">

                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-8">
                    <div>
                        <div class="flex items-center gap-2 text-sm text-gray-400 mb-1">
                            <span>Quản lý Sách</span> <i class="fa-solid fa-chevron-right text-[10px]"></i> <span class="text-white">Thêm mới</span>
                        </div>
                        <h1 class="text-2xl font-bold text-white">Thêm Sách Mới</h1>
                    </div>
                    <div class="flex gap-3">
                        <a href="index.php?page=admin-book" class="px-5 py-2.5 rounded-lg bg-[#1f4234] border border-border-dark text-gray-300 hover:text-white transition-colors font-medium text-sm">Hủy bỏ</a>
                        <button type="submit" class="px-5 py-2.5 rounded-lg bg-primary text-[#051a12] font-bold text-sm hover:bg-white transition-colors shadow-[0_0_15px_rgba(19,236,109,0.3)]">
                            <i class="fa-solid fa-plus mr-1"></i> Lưu Sách Mới
                        </button>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <div class="lg:col-span-2 space-y-6">
                        <div class="bg-card-dark border border-border-dark rounded-xl p-6">
                            <h3 class="font-bold text-lg mb-4 flex items-center gap-2 text-primary"><i class="fa-solid fa-circle-info"></i> Thông tin chung</h3>
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-bold text-gray-300 mb-2">Tên sách <span class="text-red-500">*</span></label>
                                    <input type="text" name="title" required placeholder="Nhập tên sách..." class="w-full bg-input-dark border border-border-dark rounded-lg px-4 py-3 text-sm focus:ring-1 focus:ring-primary focus:border-primary text-white">
                                </div>
                                <div>
                                    <label class="block text-sm font-bold text-gray-300 mb-2">Mã ISBN</label>
                                    <input type="text" name="isbn" placeholder="VD: 978-3-16-148410-0" class="w-full bg-input-dark border border-border-dark rounded-lg px-4 py-3 text-sm focus:ring-1 focus:ring-primary focus:border-primary text-white">
                                </div>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-bold text-gray-300 mb-2">Tác giả</label>
                                        <select name="author_id" class="w-full bg-input-dark border border-border-dark rounded-lg px-4 py-3 text-sm focus:ring-primary cursor-pointer text-white">
                                            <option value="">Chọn tác giả</option>
                                            <?php foreach ($authors as $author): ?>
                                                <option value="<?= e($author['id']) ?>"><?= e($author['name']) ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-bold text-gray-300 mb-2">Thể loại</label>
                                        <select name="category_id" class="w-full bg-input-dark border border-border-dark rounded-lg px-4 py-3 text-sm focus:ring-primary cursor-pointer text-white">
                                            <option value="">Chọn thể loại</option>
                                            <?php foreach ($categories as $cat): ?>
                                                <option value="<?= e($cat['id']) ?>"><?= e($cat['name']) ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="bg-card-dark border border-border-dark rounded-xl p-6">
                            <h3 class="font-bold text-lg mb-4 flex items-center gap-2 text-primary"><i class="fa-solid fa-align-left"></i> Mô tả sách</h3>
                            <div class="bg-input-dark border border-border-dark rounded-lg">
                                <textarea name="description" rows="6" class="w-full bg-transparent border-none p-4 text-sm focus:ring-0 placeholder-gray-500 text-gray-300" placeholder="Nhập mô tả chi tiết về nội dung sách..."></textarea>
                            </div>
                        </div>

                        <div class="bg-card-dark border border-border-dark rounded-xl p-6">
                            <h3 class="font-bold text-lg mb-4 flex items-center gap-2 text-primary"><i class="fa-solid fa-book-open"></i> Chi tiết xuất bản</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-bold text-gray-300 mb-2">Nhà xuất bản</label>
                                    <select name="publisher_id" class="w-full bg-input-dark border border-border-dark rounded-lg px-4 py-3 text-sm focus:ring-primary cursor-pointer text-white">
                                        <option value="">Chọn NXB</option>
                                        <?php foreach ($publishers as $pub): ?>
                                            <option value="<?= e($pub['id']) ?>"><?= e($pub['name']) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-bold text-gray-300 mb-2">Năm xuất bản</label>
                                    <input type="number" name="year" value="2024" class="w-full bg-input-dark border border-border-dark rounded-lg px-4 py-3 text-sm focus:ring-1 focus:ring-primary focus:border-primary text-white">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-6">
                        <div class="bg-card-dark border border-border-dark rounded-xl p-6">
                            <h3 class="font-bold text-xs uppercase text-gray-500 mb-4 flex items-center gap-2"><i class="fa-regular fa-eye"></i> Trạng thái</h3>
                            <div class="space-y-4">
                                <div class="flex items-center justify-between">
                                    <span class="text-sm font-bold text-white">Hiển thị sách</span>
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" name="is_active" class="sr-only peer" checked>
                                        <div class="w-11 h-6 bg-gray-700 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary"></div>
                                    </label>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-sm font-bold text-white">Nổi bật</span>
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" name="is_featured" class="sr-only peer">
                                        <div class="w-11 h-6 bg-gray-700 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary"></div>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="bg-card-dark border border-border-dark rounded-xl p-6">
                            <h3 class="font-bold text-xs uppercase text-gray-500 mb-4 flex items-center gap-2">
                                <i class="fa-regular fa-image"></i> Ảnh bìa
                            </h3>
                            <div class="flex flex-col items-center">

                                <div class="relative border-2 border-dashed border-gray-600 hover:border-primary rounded-lg h-48 w-full flex flex-col items-center justify-center cursor-pointer group mb-2 bg-[#143326]">

                                    <i class="fa-solid fa-cloud-arrow-up text-3xl text-gray-500 group-hover:text-primary mb-2"></i>
                                    <span class="text-xs text-gray-400 group-hover:text-white">Chọn ảnh</span>

                                    <input type="file" name="image" class="absolute inset-0 opacity-0 cursor-pointer h-full w-full">
                                </div>

                            </div>
                        </div>

                        <div class="bg-card-dark border border-border-dark rounded-xl p-6">
                            <h3 class="font-bold text-xs uppercase text-gray-500 mb-4 flex items-center gap-2"><i class="fa-solid fa-money-bill-wave"></i> Giá & Kho</h3>
                            <div class="space-y-4">
                                <div>
                                    <label class="text-xs font-bold text-gray-400">Giá gốc (VNĐ)</label>
                                    <input type="number" name="original_price" placeholder="0" class="w-full bg-input-dark border border-border-dark rounded-lg px-3 py-2 text-sm text-white text-right focus:ring-primary">
                                </div>
                                <div>
                                    <label class="text-xs font-bold text-primary">Giá bán (VNĐ)</label>
                                    <input type="number" name="price" placeholder="0" class="w-full bg-input-dark border border-primary rounded-lg px-3 py-2 text-sm text-white text-right focus:ring-primary font-bold">
                                </div>
                                <div>
                                    <label class="text-xs font-bold text-gray-400">Tồn kho</label>
                                    <input type="number" name="stock" value="100" class="w-full bg-input-dark border border-border-dark rounded-lg px-3 py-2 text-sm text-white text-right focus:ring-primary">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </main>
    </div>

    <style>
        .custom-scrollbar::-webkit-scrollbar {
            width: 6px;
        }

        .custom-scrollbar::-webkit-scrollbar-track {
            background: transparent;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb {
            background-color: #1f4234;
            border-radius: 20px;
        }
    </style>
</body>

</html>