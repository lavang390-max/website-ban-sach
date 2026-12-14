<!DOCTYPE html>
<html class="dark" lang="vi">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Chỉnh sửa Sách - Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <script src="https://cdn.tailwindcss.com?plugins=forms"></script>
    <script id="tailwind-config">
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

                <input type="hidden" name="id" value="<?= e($book['id']) ?>">

                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-8">
                    <div>
                        <div class="flex items-center gap-2 text-sm text-gray-400 mb-1">
                            <span>Quản lý Sách</span>
                            <i class="fa-solid fa-chevron-right text-[10px]"></i>
                            <span class="text-white">Chỉnh sửa</span>
                        </div>
                        <h1 class="text-2xl font-bold text-white">
                            Chỉnh sửa sách: <span class="text-gray-300"><?= htmlspecialchars($book['title']) ?></span>
                        </h1>
                    </div>

                    <div class="flex gap-3">
                        <a href="index.php?page=admin-book" class="px-5 py-2.5 rounded-lg bg-[#1f4234] border border-border-dark text-gray-300 hover:text-white transition-colors font-medium text-sm">
                            Hủy bỏ
                        </a>
                        <button type="submit" class="px-5 py-2.5 rounded-lg bg-primary text-[#051a12] font-bold text-sm hover:bg-white transition-colors shadow-[0_0_15px_rgba(19,236,109,0.3)]">
                            <i class="fa-solid fa-floppy-disk mr-1"></i> Cập nhật Sách
                        </button>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                    <div class="lg:col-span-2 space-y-6">

                        <div class="bg-card-dark border border-border-dark rounded-xl p-6">
                            <h3 class="font-bold text-lg mb-4 flex items-center gap-2 text-primary">
                                <i class="fa-solid fa-circle-info"></i> Thông tin chung
                            </h3>

                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-bold text-gray-300 mb-2">Tên sách <span class="text-red-500">*</span></label>
                                    <input type="text" name="title" value="<?= htmlspecialchars($book['title']) ?>" required
                                        class="w-full bg-input-dark border border-border-dark rounded-lg px-4 py-3 text-sm focus:ring-1 focus:ring-primary focus:border-primary text-white font-medium">
                                </div>

                                <div>
                                    <label class="block text-sm font-bold text-gray-300 mb-2">Mã ISBN</label>
                                    <input type="text" name="isbn" value="<?= htmlspecialchars($book['isbn'] ?? '') ?>"
                                        class="w-full bg-input-dark border border-border-dark rounded-lg px-4 py-3 text-sm focus:ring-1 focus:ring-primary focus:border-primary text-white font-medium">
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-bold text-gray-300 mb-2">Tác giả</label>
                                        <select name="author_id" class="w-full bg-input-dark border border-border-dark rounded-lg px-4 py-3 text-sm focus:ring-primary cursor-pointer text-white">
                                            <option value="">-- Chọn tác giả --</option>

                                            <?php if (!empty($authors)): ?>
                                                <?php foreach ($authors as $author): ?>
                                                    <option value="<?= e($author['id']) ?>"
                                                        <?= e((isset($book['author_id']) && $book['author_id'] == $author['id']) ? 'selected' : '') ?>>
                                                        <?= htmlspecialchars($author['name']) ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            <?php endif; ?>

                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-bold text-gray-300 mb-2">Thể loại</label>
                                        <select name="category_id" class="w-full bg-input-dark border border-border-dark rounded-lg px-4 py-3 text-sm focus:ring-primary cursor-pointer text-white">
                                            <option value="">Chọn thể loại</option>
                                            <?php if (isset($categories)): foreach ($categories as $cat): ?>
                                                    <option value="<?= e($cat['id']) ?>" <?= e($book['category_id'] == $cat['id'] ? 'selected' : '') ?>>
                                                        <?= e($cat['name']) ?>
                                                    </option>
                                            <?php endforeach;
                                            endif; ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="bg-card-dark border border-border-dark rounded-xl p-6">
                            <h3 class="font-bold text-lg mb-4 flex items-center gap-2 text-primary">
                                <i class="fa-solid fa-align-left"></i> Mô tả sách
                            </h3>

                            <div class="border border-border-dark rounded-lg overflow-hidden bg-input-dark">
                                <div class="flex items-center gap-1 p-2 border-b border-border-dark bg-[#0f281e]">
                                    <button class="p-1.5 hover:bg-white/10 rounded text-gray-400 hover:text-white"><i class="fa-solid fa-bold"></i></button>
                                    <button class="p-1.5 hover:bg-white/10 rounded text-gray-400 hover:text-white"><i class="fa-solid fa-italic"></i></button>
                                    <button class="p-1.5 hover:bg-white/10 rounded text-gray-400 hover:text-white"><i class="fa-solid fa-underline"></i></button>
                                    <div class="w-px h-5 bg-gray-600 mx-1 self-center"></div>
                                    <button class="p-1.5 hover:bg-white/10 rounded text-gray-400 hover:text-white"><i class="fa-solid fa-align-left"></i></button>
                                    <button class="p-1.5 hover:bg-white/10 rounded text-gray-400 hover:text-white"><i class="fa-solid fa-align-center"></i></button>
                                    <button class="p-1.5 hover:bg-white/10 rounded text-gray-400 hover:text-white"><i class="fa-solid fa-align-right"></i></button>
                                    <div class="w-px h-5 bg-gray-600 mx-1 self-center"></div>
                                    <button class="p-1.5 hover:bg-white/10 rounded text-gray-400 hover:text-white"><i class="fa-solid fa-link"></i></button>
                                    <button class="p-1.5 hover:bg-white/10 rounded text-gray-400 hover:text-white"><i class="fa-regular fa-image"></i></button>
                                </div>
                                <textarea name="description" rows="8" class="w-full bg-transparent border-none p-4 text-sm focus:ring-0 placeholder-gray-500 text-gray-300 leading-relaxed"><?= htmlspecialchars($book['description']) ?></textarea>
                            </div>
                        </div>

                        <div class="bg-card-dark border border-border-dark rounded-xl p-6">
                            <h3 class="font-bold text-lg mb-4 flex items-center gap-2 text-primary">
                                <i class="fa-solid fa-book-open"></i> Chi tiết xuất bản
                            </h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-bold text-gray-300 mb-2">Nhà xuất bản</label>
                                    <select name="publisher_id" class="w-full bg-input-dark border border-border-dark rounded-lg px-4 py-3 text-sm focus:ring-primary cursor-pointer text-white">
                                        <option value="">Chọn NXB</option>
                                        <?php if (isset($publishers)): foreach ($publishers as $pub): ?>
                                                <option value="<?= e($pub['id']) ?>" <?= e($book['publisher_id'] == $pub['id'] ? 'selected' : '') ?>>
                                                    <?= e($pub['name']) ?>
                                                </option>
                                        <?php endforeach;
                                        endif; ?>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-bold text-gray-300 mb-2">Năm xuất bản</label>
                                    <input type="number" name="year" value="<?= e($book['publication_year']) ?>" class="w-full bg-input-dark border border-border-dark rounded-lg px-4 py-3 text-sm focus:ring-1 focus:ring-primary focus:border-primary text-white">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-6">

                        <div class="bg-card-dark border border-border-dark rounded-xl p-6">
                            <h3 class="font-bold text-xs uppercase text-gray-500 mb-4 flex items-center gap-2">
                                <i class="fa-regular fa-eye"></i> Trạng thái
                            </h3>

                            <div class="space-y-5">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <span class="block text-sm font-bold text-white">Hiển thị sách</span>
                                        <span class="block text-xs text-gray-500 mt-0.5">Cho phép khách xem sản phẩm</span>
                                    </div>
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" name="is_active" class="sr-only peer" <?= e($book['is_active'] ? 'checked' : '') ?>>
                                        <div class="w-11 h-6 bg-gray-700 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary"></div>
                                    </label>
                                </div>

                                <div class="flex items-center justify-between">
                                    <div>
                                        <span class="block text-sm font-bold text-white">Nổi bật</span>
                                        <span class="block text-xs text-gray-500 mt-0.5">Hiển thị trên trang chủ</span>
                                    </div>
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" name="is_featured" class="sr-only peer" <?= e($book['is_featured'] ? 'checked' : '') ?>>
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
                                <div class="w-32 h-48 rounded-lg overflow-hidden border border-border-dark mb-4 shadow-lg">
                                    <img src="<?= e($book['image']) ?>" class="w-full h-full object-cover">
                                </div>

                                <p class="text-[10px] text-center text-gray-500 mb-3 px-2">
                                    Định dạng JPEG, PNG. Tối đa 2MB. Tỷ lệ 2:3.
                                </p>

                                <label class="w-full cursor-pointer">
                                    <span class="block w-full py-2 rounded-lg bg-[#1f4234] border border-border-dark border-dashed hover:border-primary text-center text-xs font-bold text-gray-300 hover:text-white transition-all">
                                        <i class="fa-solid fa-cloud-arrow-up mr-1"></i> Tải ảnh mới
                                    </span>
                                    <input type="file" name="image" class="hidden">
                                </label>
                            </div>
                        </div>

                        <div class="bg-card-dark border border-border-dark rounded-xl p-6">
                            <h3 class="font-bold text-xs uppercase text-gray-500 mb-4 flex items-center gap-2">
                                <i class="fa-solid fa-money-bill-wave"></i> Giá & Kho hàng
                            </h3>
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-xs font-bold text-gray-400 mb-1.5">Giá gốc (VNĐ)</label>
                                    <div class="relative">
                                        <input type="number" name="original_price" value="<?= e($book['original_price']) ?>" class="w-full bg-input-dark border border-border-dark rounded-lg pl-3 pr-8 py-2 text-sm text-white font-bold text-right focus:ring-primary">
                                        <span class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-500 text-xs">đ</span>
                                    </div>
                                </div>

                                <div class="grid grid-cols-2 gap-3">
                                    <div>
                                        <label class="block text-xs font-bold text-gray-400 mb-1.5">Giảm giá (%)</label>
                                        <div class="relative">
                                            <?php
                                            $discountVal = isset($book['discount']) ? $book['discount'] : 0;
                                            if ($discountVal == 0 && $book['original_price'] > $book['price']) {
                                                $discountVal = round((($book['original_price'] - $book['price']) / $book['original_price']) * 100);
                                            }
                                            ?>
                                            <input type="number" name="discount" value="<?= e($discountVal) ?>" class="w-full bg-input-dark border border-border-dark rounded-lg pl-3 pr-6 py-2 text-sm text-white text-right focus:ring-primary">
                                            <span class="absolute right-2 top-1/2 -translate-y-1/2 text-gray-500 text-xs">%</span>
                                        </div>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-gray-400 mb-1.5">Tồn kho</label>
                                        <input type="number" name="stock" value="<?= e($book['stock_quantity']) ?>" class="w-full bg-input-dark border border-border-dark rounded-lg px-3 py-2 text-sm text-white text-right focus:ring-primary">
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-xs font-bold text-primary mb-1.5">Giá bán thực tế (VNĐ)</label>
                                    <div class="relative">
                                        <input type="number" name="price" value="<?= e($book['price']) ?>" class="w-full bg-input-dark border border-primary rounded-lg pl-3 pr-8 py-2 text-sm text-white font-bold text-right focus:ring-primary">
                                        <span class="absolute right-3 top-1/2 -translate-y-1/2 text-primary text-xs">đ</span>
                                    </div>
                                    <p class="text-[10px] text-gray-500 mt-1">Giá này sẽ hiển thị cho khách hàng.</p>
                                </div>

                            </div>
                        </div>

                    </div>
                </div>
            </form>

            <p class="text-center text-[10px] text-gray-600 mt-8 mb-4">© 2024 BookStore Admin. All rights reserved.</p>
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