<!DOCTYPE html>
<html class="dark" lang="vi">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Quản lý Sách - Admin</title>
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
                        "hover-dark": "#143326"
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

            <div class="flex flex-wrap justify-between items-start gap-4 mb-6 md:mb-8">
                <div>
                    <h1 class="text-2xl font-bold mb-1">Quản lý Sách</h1>
                    <p class="text-gray-400 text-sm">Quản lý kho sách, thông tin xuất bản và giá bán.</p>
                </div>
                <a href="index.php?page=admin-book-create" class="px-5 py-2.5 bg-primary text-[#051a12] rounded-lg text-sm font-bold hover:bg-white transition-colors flex items-center gap-2 shadow-[0_0_15px_rgba(19,236,109,0.3)]">
                    <i class="fa-solid fa-plus"></i> Thêm sách mới
                </a>
            </div>

            <div class="bg-card-dark rounded-t-2xl p-4 border border-[#1f4234] border-b-0 flex flex-wrap gap-4 items-center justify-between">
                <div class="flex flex-wrap gap-3 md:gap-4 flex-1 min-w-0">
                    <form action="index.php" method="GET" class="bg-dark-800 p-4 rounded-xl border border-dark-700 mb-6">

                        <input type="hidden" name="page" value="admin-book">

                        <div class="flex flex-col md:flex-row gap-4 justify-between items-center">
                            <div class="flex flex-wrap flex-1 gap-3 md:gap-4 w-full md:w-auto">

                                <div class="relative w-full sm:w-64">
                                    <input type="text"
                                        name="keyword"
                                        value="<?= isset($keyword) ? htmlspecialchars($keyword) : '' ?>"
                                        placeholder="Tìm tên sách, ISBN..."
                                        class="w-full bg-transparent text-white text-sm rounded-lg pl-9 pr-3 py-2.5 border border-border-dark focus:border-primary focus:outline-none transition-colors">
                                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-500 pointer-events-none">
                                        <i class="fas fa-search"></i>
                                    </span>
                                </div>

                                <select name="category_id" onchange="this.form.submit()"
                                    class="bg-transparent text-gray-300 text-sm rounded-lg px-3 py-2.5 border border-border-dark focus:border-primary focus:outline-none flex-1 sm:flex-none sm:min-w-[160px] cursor-pointer">
                                    <option value="">Tất cả Thể loại</option>
                                    <?php foreach ($categories as $cat): ?>
                                        <option value="<?= e($cat['id']) ?>" <?= e(($categoryId == $cat['id']) ? 'selected' : '') ?>>
                                            <?= e($cat['name']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>

                                <select name="publisher_id" onchange="this.form.submit()"
                                    class="bg-transparent text-gray-300 text-sm rounded-lg px-3 py-2.5 border border-border-dark focus:border-primary focus:outline-none flex-1 sm:flex-none sm:min-w-[160px] cursor-pointer">
                                    <option value="">Tất cả NXB</option>
                                    <?php foreach ($publishers as $pub): ?>
                                        <option value="<?= e($pub['id']) ?>" <?= e(($publisherId == $pub['id']) ? 'selected' : '') ?>>
                                            <?= e($pub['name']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>

                                <?php if (!empty($keyword) || !empty($categoryId) || !empty($publisherId)): ?>
                                    <a href="index.php?page=admin-book" class="px-4 py-2.5 bg-red-500/10 border border-red-500/20 text-red-500 rounded-lg text-sm hover:bg-red-500 hover:text-white transition-colors flex items-center">
                                        <i class="fa-solid fa-xmark mr-1"></i> Bỏ lọc
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="flex flex-col md:flex-row gap-4 ...">
                    <select name="limit" onchange="this.form.submit()"
                        class="bg-transparent text-gray-300 text-sm rounded-lg px-3 py-2.5 border border-border-dark focus:border-primary focus:outline-none cursor-pointer" title="Số dòng hiển thị">
                        <option value="10" <?= e($limit == 10 ? 'selected' : '') ?>>10 dòng</option>
                        <option value="20" <?= e($limit == 20 ? 'selected' : '') ?>>20 dòng</option>
                        <option value="50" <?= e($limit == 50 ? 'selected' : '') ?>>50 dòng</option>
                    </select>
                </div>
            </div>

            <div class="bg-card-dark rounded-b-2xl border border-[#1f4234] overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[760px] text-sm text-left">
                        <thead class="text-xs text-gray-500 uppercase font-bold border-b border-[#1f4234] bg-[#102a20]">
                            <tr>
                                <th class="px-6 py-4">Thông tin sách</th>
                                <th class="px-6 py-4">Tác giả / NXB</th>
                                <th class="px-6 py-4">Danh mục</th>
                                <th class="px-6 py-4">Giá bán</th>
                                <th class="px-6 py-4">Kho hàng</th>
                                <th class="px-6 py-4 text-center">Hành động</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#1f4234]">
                            <?php if (!empty($books)): ?>
                                <?php foreach ($books as $book): ?>
                                    <tr class="hover:bg-[#143326] transition-colors group">

                                        <td class="px-6 py-4">
                                            <div class="flex gap-3 items-center">
                                                <img src="<?= e(!empty($book['image']) ? $book['image'] : '/assets/images/no-image.png') ?>"
                                                    class="w-10 h-14 object-cover rounded border border-[#1f4234]" alt="Book Cover">
                                                <div class="flex flex-col">
                                                    <h4 class="font-bold text-white text-sm mb-1 line-clamp-1 group-hover:text-primary transition-colors">
                                                        <?= e($book['title']) ?>
                                                    </h4>
                                                    <span class="text-xs text-gray-500 font-mono">ISBN: <?= e($book['isbn']) ?></span>
                                                </div>
                                            </div>
                                        </td>

                                        <td class="px-6 py-4">
                                            <div class="text-sm">
                                                <p class="font-bold text-white"><?= e($book['author_name'] ?? 'Chưa cập nhật') ?></p>
                                                <p class="text-xs text-gray-500 mt-0.5"><?= e($book['publisher_name'] ?? 'NXB Khác') ?></p>
                                            </div>
                                        </td>

                                        <td class="px-6 py-4">
                                            <span class="text-[10px] text-primary bg-primary/10 px-1.5 py-0.5 rounded border border-primary/20">
                                                <?= e($book['category_name'] ?? 'Tổng hợp') ?>
                                            </span>
                                        </td>

                                        <td class="px-6 py-4">
                                            <div class="flex flex-col">
                                                <span class="font-bold text-white"><?= number_format($book['price'], 0, ',', '.') ?>đ</span>
                                                <?php if ($book['original_price'] > $book['price']): ?>
                                                    <span class="text-xs text-gray-500 line-through"><?= number_format($book['original_price'], 0, ',', '.') ?>đ</span>
                                                <?php endif; ?>
                                            </div>
                                        </td>

                                        <td class="px-6 py-4">
                                            <div class="flex flex-col gap-1">
                                                <span class="font-bold text-white text-sm"><?= e($book['stock_quantity']) ?> cuốn</span>

                                                <?php if ($book['stock_quantity'] == 0): ?>
                                                    <span class="inline-flex items-center gap-1.5 w-fit px-2 py-0.5 rounded-full text-[10px] font-bold text-red-500 bg-red-500/10 border border-red-500/20">
                                                        <div class="size-1.5 rounded-full bg-red-500"></div> Hết hàng
                                                    </span>
                                                <?php elseif ($book['stock_quantity'] < 10): ?>
                                                    <span class="inline-flex items-center gap-1.5 w-fit px-2 py-0.5 rounded-full text-[10px] font-bold text-yellow-500 bg-yellow-500/10 border border-yellow-500/20">
                                                        <div class="size-1.5 rounded-full bg-yellow-500 animate-pulse"></div> Sắp hết
                                                    </span>
                                                <?php else: ?>
                                                    <span class="inline-flex items-center gap-1.5 w-fit px-2 py-0.5 rounded-full text-[10px] font-bold text-green-500 bg-green-500/10 border border-green-500/20">
                                                        <div class="size-1.5 rounded-full bg-green-500"></div> Còn hàng
                                                    </span>
                                                <?php endif; ?>
                                            </div>
                                        </td>

                                        <td class="px-6 py-4">
                                            <label class="relative inline-flex items-center cursor-pointer">
                                                <input type="checkbox" class="sr-only peer" <?= e($book['is_active'] ? 'checked' : '') ?>>
                                                <div class="w-9 h-5 bg-gray-600 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-primary"></div>
                                            </label>
                                        </td>

                                        <td class="px-6 py-4 text-center">
                                            <div class="flex items-center justify-center gap-2">
                                                <a href="index.php?page=admin-book-edit&id=<?= e($book['id']) ?>" class="size-8 rounded-lg hover:bg-blue-500/20 text-gray-400 hover:text-blue-500 transition-colors flex items-center justify-center" title="Chỉnh sửa">
                                                    <i class="fa-solid fa-pen-to-square"></i>
                                                </a>
                                                <a href="index.php?page=admin-book-delete&id=<?= e($book['id']) ?>"
                                                    onclick="return confirm('CẢNH BÁO: Bạn có chắc chắn muốn xóa sách này không?\nHành động này không thể hoàn tác!')"
                                                    class="size-8 rounded-lg hover:bg-red-500/20 text-gray-400 hover:text-red-500 transition-colors flex items-center justify-center"
                                                    title="Xóa sách">
                                                    <i class="fa-regular fa-trash-can"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" class="px-6 py-8 text-center text-gray-500">
                                        Chưa có dữ liệu sách nào trong hệ thống.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <div class="px-6 py-4 border-t border-border-dark flex flex-col md:flex-row items-center justify-between bg-[#0b2419] gap-4">

                    <span class="text-xs text-gray-500">
                        Hiển thị <span class="font-bold text-white"><?= e($offset + 1) ?></span>
                        đến <span class="font-bold text-white"><?= min($offset + $limit, $totalBooks) ?></span>
                        trong tổng số <span class="font-bold text-white"><?= number_format($totalBooks) ?></span> sách
                    </span>

                    <div class="flex gap-2">
                        <?php
                        // Hàm tạo URL giữ lại các tham số lọc
                        function getPageUrl($pageNum, $keyword, $catId, $pubId, $limit)
                        {
                            return "index.php?page=admin-book&page_num=$pageNum&keyword=$keyword&category_id=$catId&publisher_id=$pubId&limit=$limit";
                        }
                        ?>

                        <?php if ($page > 1): ?>
                            <a href="<?= e(getPageUrl($page - 1, $keyword, $categoryId, $publisherId, $limit)) ?>"
                                class="size-8 rounded bg-[#143326] border border-border-dark text-gray-400 text-xs hover:text-white transition-colors flex items-center justify-center">
                                <i class="fa-solid fa-chevron-left"></i>
                            </a>
                        <?php endif; ?>

                        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                            <?php if ($i == $page): ?>
                                <span class="size-8 rounded bg-primary text-[#051a12] font-bold text-xs flex items-center justify-center cursor-default">
                                    <?= e($i) ?>
                                </span>
                            <?php elseif ($i <= 3 || $i >= $totalPages - 1 || abs($i - $page) <= 1): ?>
                                <a href="<?= e(getPageUrl($i, $keyword, $categoryId, $publisherId, $limit)) ?>"
                                    class="size-8 rounded bg-transparent border border-border-dark text-gray-400 text-xs hover:border-primary hover:text-primary transition-colors flex items-center justify-center">
                                    <?= e($i) ?>
                                </a>
                            <?php elseif ($i == 4 && $page > 5): ?>
                                <span class="size-8 flex items-center justify-center text-gray-500 text-xs">...</span>
                            <?php endif; ?>
                        <?php endfor; ?>

                        <?php if ($page < $totalPages): ?>
                            <a href="<?= e(getPageUrl($page + 1, $keyword, $categoryId, $publisherId, $limit)) ?>"
                                class="size-8 rounded bg-[#143326] border border-border-dark text-gray-400 text-xs hover:text-white transition-colors flex items-center justify-center">
                                <i class="fa-solid fa-chevron-right"></i>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <p class="text-center text-[10px] text-gray-600 mt-8">© 2026 Nhà Sách Online. All rights reserved.</p>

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