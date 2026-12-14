<!DOCTYPE html>
<html class="dark" lang="vi">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Quản lý Danh mục - Admin</title>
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

            <div class="flex flex-wrap justify-between items-start gap-4 mb-6 md:mb-8">
                <div>
                    <h1 class="text-2xl font-bold mb-1">Quản lý Danh mục</h1>
                    <p class="text-sm text-gray-400">Quản lý các thể loại sách trong cửa hàng.</p>
                </div>
                <a href="index.php?page=admin-category-create" class="px-4 py-2 bg-primary text-[#051a12] font-bold rounded-lg hover:bg-white transition-colors flex items-center gap-2 shadow-[0_0_15px_rgba(19,236,109,0.3)]">
                    <i class="fa-solid fa-plus"></i> Thêm danh mục
                </a>
            </div>

            <form action="index.php" method="GET" class="bg-card-dark p-4 rounded-xl border border-border-dark mb-6 flex gap-4">
                <input type="hidden" name="page" value="admin-category">
                <div class="relative flex-1">
                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-500"><i class="fa-solid fa-magnifying-glass"></i></span>
                    <input type="text" name="keyword" value="<?= isset($keyword) ? htmlspecialchars($keyword) : '' ?>"
                        placeholder="Tìm kiếm danh mục..."
                        class="w-full bg-input-dark border border-border-dark rounded-lg pl-9 pr-4 py-2.5 text-sm focus:ring-primary focus:border-primary text-white">
                </div>
            </form>

            <div class="bg-card-dark border border-border-dark rounded-xl overflow-x-auto">
                <table class="w-full min-w-[640px] text-left border-collapse">
                    <thead>
                        <tr class="bg-[#143326] text-gray-400 text-xs uppercase border-b border-border-dark">
                            <th class="px-6 py-4 font-bold">Icon / Tên danh mục</th>
                            <th class="px-6 py-4 font-bold">Đường dẫn (Slug)</th>
                            <th class="px-6 py-4 font-bold">Mô tả</th>
                            <th class="px-6 py-4 font-bold">Trạng thái</th>
                            <th class="px-6 py-4 font-bold text-center">Hành động</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border-dark">
                        <?php if (!empty($categories)): ?>

                            <?php
                            // Định nghĩa bảng màu (Palette) cho Dark Mode
                            // Mỗi màu gồm: nền nhạt (bg), màu chữ (text), và viền (border)
                            $colorPalette = [
                                ['bg' => 'bg-blue-500/10',   'text' => 'text-blue-500',   'border' => 'border-blue-500/20'],
                                ['bg' => 'bg-red-500/10',    'text' => 'text-red-500',    'border' => 'border-red-500/20'],
                                ['bg' => 'bg-amber-500/10',  'text' => 'text-amber-500',  'border' => 'border-amber-500/20'],
                                ['bg' => 'bg-purple-500/10', 'text' => 'text-purple-500', 'border' => 'border-purple-500/20'],
                                ['bg' => 'bg-pink-500/10',   'text' => 'text-pink-500',   'border' => 'border-pink-500/20'],
                                ['bg' => 'bg-cyan-500/10',   'text' => 'text-cyan-500',   'border' => 'border-cyan-500/20'],
                                ['bg' => 'bg-lime-500/10',   'text' => 'text-lime-500',   'border' => 'border-lime-500/20'],
                                ['bg' => 'bg-orange-500/10', 'text' => 'text-orange-500', 'border' => 'border-orange-500/20'],
                            ];
                            $paletteCount = count($colorPalette); // Đếm số màu
                            ?>
                            <?php foreach ($categories as $cat): ?>

                                <?php
                                // Dùng toán tử chia lấy dư (%) theo ID để chọn màu.
                                // Đảm bảo cùng 1 ID thì luôn cùng 1 màu, dù có reload trang.
                                $colorIndex = $cat['id'] % $paletteCount;
                                $theme = $colorPalette[$colorIndex];
                                ?>
                                <tr class="hover:bg-[#143326] transition-colors group">

                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <div class="size-10 rounded-lg bg-[#1f4234] border border-border-dark flex items-center justify-center text-primary">
                                                <?php if (strpos($cat['icon'], 'fa-') !== false): ?>
                                                    <i class="fa-solid <?= e($cat['icon']) ?>"></i>
                                                <?php else: ?>
                                                    <img src="<?= e($cat['icon']) ?>" class="w-full h-full object-cover rounded-lg">
                                                <?php endif; ?>
                                            </div>
                                            <div>
                                                <h4 class="font-bold text-white text-sm group-hover:text-primary transition-colors"><?= e($cat['name']) ?></h4>
                                                <span class="text-[10px] text-gray-500">ID: #<?= e($cat['id']) ?></span>
                                            </div>
                                        </div>
                                    </td>

                                    <td class="px-6 py-4">
                                        <span class="font-mono text-xs text-gray-400 bg-black/20 px-2 py-1 rounded border border-white/5">
                                            /<?= e($cat['slug']) ?>
                                        </span>
                                    </td>

                                    <td class="px-6 py-4">
                                        <p class="text-xs text-gray-400 line-clamp-2 max-w-[250px]">
                                            <?= e(!empty($cat['description']) ? $cat['description'] : 'Chưa có mô tả') ?>
                                        </p>
                                    </td>

                                    <td class="px-6 py-4">
                                        <?php if ($cat['status'] == 1 || $cat['status'] == 'active'): ?>
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold text-green-500 bg-green-500/10 border border-green-500/20">
                                                <div class="size-1.5 rounded-full bg-green-500"></div> Hiển thị
                                            </span>
                                        <?php else: ?>
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold text-gray-500 bg-gray-500/10 border border-gray-500/20">
                                                <div class="size-1.5 rounded-full bg-gray-500"></div> Đã ẩn
                                            </span>
                                        <?php endif; ?>
                                    </td>

                                    <td class="px-6 py-4">
                                        <div class="flex items-center justify-center gap-2">
                                            <a href="index.php?page=admin-category-edit&id=<?= e($cat['id']) ?>" class="size-8 rounded-lg hover:bg-blue-500/20 text-gray-400 hover:text-blue-500 transition-colors flex items-center justify-center">
                                                <i class="fa-solid fa-pen-to-square"></i>
                                            </a>
                                            <a href="index.php?page=admin-category-delete&id=<?= e($cat['id']) ?>"
                                                onclick="return confirm('CẢNH BÁO: Bạn có chắc muốn xóa danh mục này?\nCác sách thuộc danh mục này sẽ bị mất danh mục!')"
                                                class="size-8 rounded-lg hover:bg-red-500/20 text-gray-400 hover:text-red-500 transition-colors flex items-center justify-center"
                                                title="Xóa danh mục">
                                                <i class="fa-regular fa-trash-can"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                                    Chưa có danh mục nào. Hãy thêm mới!
                                </td>
                            </tr>
                        <?php endif; ?>

                    </tbody>
                </table>
            </div>

            <div class="mt-4 text-xs text-gray-500 text-right">
                Tổng cộng: <span class="font-bold text-white"><?= isset($totalCategories) ? $totalCategories : count($categories) ?></span> danh mục
            </div>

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