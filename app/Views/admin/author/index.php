<!DOCTYPE html>
<html class="dark" lang="vi">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Quản lý Tác giả - Admin</title>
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

            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-8">
                <div>
                    <h1 class="text-2xl font-bold mb-1">Quản lý Tác giả</h1>
                    <p class="text-sm text-gray-400">Danh sách các nhà văn, tác giả sách trong hệ thống.</p>
                </div>
                <a href="index.php?page=admin-author-create" class="px-5 py-2.5 bg-primary text-[#051a12] font-bold rounded-lg hover:bg-white transition-colors flex items-center gap-2 shadow-[0_0_15px_rgba(19,236,109,0.3)]">
                    <i class="fa-solid fa-plus"></i> Thêm tác giả
                </a>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">

                <div class="bg-card-dark border border-border-dark rounded-xl p-6 flex items-center justify-between shadow-lg relative overflow-hidden group">
                    <div class="z-10">
                        <p class="text-xs text-gray-400 font-bold uppercase tracking-wider mb-1">Tổng số tác giả</p>
                        <h3 class="text-3xl font-bold text-white"><?= number_format($stats['total']) ?></h3>
                    </div>
                    <div class="size-12 rounded-lg bg-blue-500/10 flex items-center justify-center text-blue-500 border border-blue-500/20 z-10 group-hover:scale-110 transition-transform">
                        <i class="fa-solid fa-users text-xl"></i>
                    </div>
                    <div class="absolute -right-6 -bottom-6 text-9xl text-blue-500/5 opacity-50 rotate-12 group-hover:rotate-0 transition-transform duration-500">
                        <i class="fa-solid fa-users"></i>
                    </div>
                </div>

                <div class="bg-card-dark border border-border-dark rounded-xl p-6 flex items-center justify-between shadow-lg relative overflow-hidden group">
                    <div class="z-10">
                        <p class="text-xs text-gray-400 font-bold uppercase tracking-wider mb-1">Tác giả trong nước</p>
                        <h3 class="text-3xl font-bold text-white"><?= number_format($stats['domestic']) ?></h3>
                    </div>
                    <div class="size-12 rounded-lg bg-green-500/10 flex items-center justify-center text-green-500 border border-green-500/20 z-10 group-hover:scale-110 transition-transform">
                        <i class="fa-solid fa-flag text-xl"></i>
                    </div>
                    <div class="absolute -right-6 -bottom-6 text-9xl text-green-500/5 opacity-50 rotate-12 group-hover:rotate-0 transition-transform duration-500">
                        <i class="fa-solid fa-flag"></i>
                    </div>
                </div>

                <div class="bg-card-dark border border-border-dark rounded-xl p-6 flex items-center justify-between shadow-lg relative overflow-hidden group">
                    <div class="z-10">
                        <p class="text-xs text-gray-400 font-bold uppercase tracking-wider mb-1">Tác giả nước ngoài</p>
                        <h3 class="text-3xl font-bold text-white"><?= number_format($stats['foreign']) ?></h3>
                    </div>
                    <div class="size-12 rounded-lg bg-purple-500/10 flex items-center justify-center text-purple-500 border border-purple-500/20 z-10 group-hover:scale-110 transition-transform">
                        <i class="fa-solid fa-earth-americas text-xl"></i>
                    </div>
                    <div class="absolute -right-6 -bottom-6 text-9xl text-purple-500/5 opacity-50 rotate-12 group-hover:rotate-0 transition-transform duration-500">
                        <i class="fa-solid fa-earth-americas"></i>
                    </div>
                </div>

            </div>

            <form action="index.php" method="GET" class="bg-card-dark p-4 rounded-xl border border-border-dark mb-6 flex gap-4">
                <input type="hidden" name="page" value="admin-author">
                <div class="relative flex-1">
                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-500"><i class="fa-solid fa-magnifying-glass"></i></span>
                    <input type="text" name="keyword" value="<?= isset($_GET['keyword']) ? htmlspecialchars($_GET['keyword']) : '' ?>"
                        placeholder="Tìm kiếm tên tác giả, quốc tịch..."
                        class="w-full bg-input-dark border border-border-dark rounded-lg pl-9 pr-4 py-2.5 text-sm focus:ring-primary focus:border-primary text-white placeholder-gray-600">
                </div>
                <button type="submit" class="px-6 py-2.5 bg-[#1f4234] border border-border-dark text-white font-bold rounded-lg hover:bg-white/10 transition-colors text-sm">
                    Tìm kiếm
                </button>
            </form>

            <div class="bg-card-dark border border-border-dark rounded-xl overflow-x-auto">
                <table class="w-full min-w-[640px] text-left border-collapse">
                    <thead>
                        <tr class="bg-[#143326] text-gray-400 text-xs uppercase border-b border-border-dark">
                            <th class="px-6 py-4 font-bold">Tác giả</th>
                            <th class="px-6 py-4 font-bold">Quốc tịch</th>
                            <th class="px-6 py-4 font-bold">Tiểu sử</th>
                            <th class="px-6 py-4 font-bold text-center">Hành động</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border-dark">

                        <?php if (!empty($authors)): ?>
                            <?php foreach ($authors as $author): ?>
                                <tr class="hover:bg-[#143326] transition-colors group">

                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-4">
                                            <div class="size-12 rounded-full border-2 border-[#1f4234] p-0.5 overflow-hidden bg-[#0f281e] shrink-0">
                                                <img src="<?= !empty($author['avatar']) ? $author['avatar'] : 'https://ui-avatars.com/api/?name=' . urlencode($author['name']) . '&background=random' ?>"
                                                    class="w-full h-full rounded-full object-cover">
                                            </div>
                                            <div>
                                                <h4 class="font-bold text-white text-sm group-hover:text-primary transition-colors">
                                                    <?= e($author['name']) ?>
                                                </h4>
                                                <span class="text-[10px] text-gray-500">ID: #<?= e($author['id']) ?></span>
                                            </div>
                                        </div>
                                    </td>

                                    <td class="px-6 py-4">
                                        <?php if (!empty($author['nationality'])): ?>
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-medium bg-[#1f4234] text-gray-300 border border-border-dark">
                                                <?= e($author['nationality']) ?>
                                            </span>
                                        <?php else: ?>
                                            <span class="text-xs text-gray-500 italic">Chưa cập nhật</span>
                                        <?php endif; ?>
                                    </td>

                                    <td class="px-6 py-4">
                                        <p class="text-xs text-gray-400 line-clamp-2 max-w-xs leading-relaxed">
                                            <?= e(!empty($author['bio']) ? $author['bio'] : 'Chưa có thông tin tiểu sử.') ?>
                                        </p>
                                    </td>

                                    <td class="px-6 py-4">
                                        <div class="flex items-center justify-center gap-2">
                                            <a href="index.php?page=admin-author-edit&id=<?= e($author['id']) ?>"
                                                class="size-8 rounded-lg hover:bg-blue-500/20 text-gray-400 hover:text-blue-500 transition-colors flex items-center justify-center"
                                                title="Chỉnh sửa">
                                                <i class="fa-solid fa-pen-to-square"></i>
                                            </a>

                                            <a href="index.php?page=admin-author-delete&id=<?= e($author['id']) ?>"
                                                onclick="return confirm('CẢNH BÁO: Bạn có chắc chắn muốn xóa tác giả này?\nLưu ý: Sách thuộc tác giả này sẽ bị mất thông tin tác giả!')"
                                                class="size-8 rounded-lg hover:bg-red-500/20 text-gray-400 hover:text-red-500 transition-colors flex items-center justify-center"
                                                title="Xóa tác giả">
                                                <i class="fa-regular fa-trash-can"></i>
                                            </a>
                                        </div>
                                    </td>

                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" class="px-6 py-12 text-center text-gray-500">
                                    <div class="flex flex-col items-center gap-2">
                                        <i class="fa-solid fa-user-pen text-4xl mb-2 opacity-50"></i>
                                        <p>Chưa có tác giả nào trong hệ thống.</p>
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>

                    </tbody>
                </table>
            </div>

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