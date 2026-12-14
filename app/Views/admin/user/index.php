<!DOCTYPE html>
<html class="dark" lang="vi">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Quản lý Người dùng - Admin</title>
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

            <div class="mb-8">
                <div class="flex justify-between items-end">
                    <div>
                        <h1 class="text-3xl font-bold mb-1">Quản lý Người dùng</h1>
                        <p class="text-gray-400 text-sm">Danh sách và quản lý thông tin tài khoản khách hàng.</p>
                    </div>

                    <div class="flex gap-3">
                        <button class="px-5 py-2.5 bg-input-dark border border-border-dark text-white rounded-lg text-sm font-bold hover:bg-white/5 transition-colors flex items-center gap-2">
                            <i class="fa-solid fa-file-export"></i> Xuất Excel
                        </button>
                        <a href="index.php?page=admin-user-create" class="px-5 py-2.5 bg-primary text-[#051a12] rounded-lg text-sm font-bold hover:bg-white transition-colors flex items-center gap-2 shadow-[0_0_15px_rgba(19,236,109,0.3)]">
                            <i class="fa-solid fa-user-plus"></i> Thêm mới
                        </a>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
                <div class="bg-card-dark border border-border-dark rounded-xl p-4 flex items-center justify-between">
                    <div class="size-12 rounded-lg bg-blue-500/20 text-blue-500 flex items-center justify-center text-xl">
                        <i class="fa-solid fa-users"></i>
                    </div>
                    <div class="text-right">
                        <p class="text-gray-400 text-xs font-bold uppercase mb-1">Tổng người dùng</p>
                        <h3 class="text-2xl font-bold text-white"><?= number_format($stats['total']) ?></h3>
                    </div>
                </div>

                <div class="bg-card-dark border border-border-dark rounded-xl p-4 flex items-center justify-between">
                    <div class="size-12 rounded-lg bg-green-500/20 text-green-500 flex items-center justify-center text-xl">
                        <i class="fa-solid fa-circle-check"></i>
                    </div>
                    <div class="text-right">
                        <p class="text-gray-400 text-xs font-bold uppercase mb-1">Hoạt động</p>
                        <h3 class="text-2xl font-bold text-white"><?= number_format($stats['active']) ?></h3>
                    </div>
                </div>

                <div class="bg-card-dark border border-border-dark rounded-xl p-4 flex items-center justify-between">
                    <div class="size-12 rounded-lg bg-red-500/20 text-red-500 flex items-center justify-center text-xl">
                        <i class="fa-solid fa-ban"></i>
                    </div>
                    <div class="text-right">
                        <p class="text-gray-400 text-xs font-bold uppercase mb-1">Bị khóa</p>
                        <h3 class="text-2xl font-bold text-white"><?= e($stats['banned']) ?></h3>
                    </div>
                </div>

                <div class="bg-card-dark border border-border-dark rounded-xl p-4 flex items-center justify-between">
                    <div class="size-12 rounded-lg bg-yellow-500/20 text-yellow-500 flex items-center justify-center text-xl">
                        <i class="fa-solid fa-user-plus"></i>
                    </div>
                    <div class="text-right">
                        <p class="text-gray-400 text-xs font-bold uppercase mb-1">Mới tuần này</p>
                        <h3 class="text-2xl font-bold text-white">+<?= e($stats['new_week']) ?></h3>
                    </div>
                </div>
            </div>

            <form action="index.php" method="GET" class="bg-card-dark rounded-t-2xl p-4 border border-border-dark border-b-0 flex flex-wrap gap-4 items-center justify-between">
                <input type="hidden" name="page" value="admin-user">

                <div class="relative w-96 max-w-full">
                    <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-gray-500 text-xs"></i>
                    <input type="text" id="search-input" name="q" value="<?= htmlspecialchars($keyword) ?>" placeholder="Tìm theo tên, email, số điện thoại..."
                        class="w-full bg-input-dark border border-border-dark rounded-lg pl-9 pr-3 py-2.5 text-sm text-white focus:ring-1 focus:ring-primary focus:border-primary placeholder-gray-500">
                </div>

                <div class="flex gap-3">
                    <select name="status" id="status-filter" class="bg-input-dark border border-border-dark text-white text-sm rounded-lg px-4 py-2.5 focus:ring-primary cursor-pointer">
                        <option value="all" ...>Tất cả trạng thái</option>
                        <option value="active" ...>Hoạt động</option>
                        <option value="banned" ...>Bị khóa</option>
                        <option value="inactive" ...>Chưa kích hoạt</option>
                    </select>
                    <button type="submit" class="size-[42px] bg-input-dark border border-border-dark text-gray-400 rounded-lg hover:text-white hover:bg-white/5 transition-colors flex items-center justify-center">
                        <i class="fa-solid fa-filter"></i>
                    </button>
                </div>
            </form>

            <div class="bg-card-dark rounded-b-2xl border border-border-dark overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[680px] text-sm text-left">
                        <thead class="text-xs text-gray-500 uppercase font-bold border-b border-border-dark bg-[#102a20]">
                            <tr>
                                <th class="px-6 py-4 w-10"><input type="checkbox" class="rounded bg-input-dark border-border-dark text-primary focus:ring-0 cursor-pointer"></th>
                                <th class="px-6 py-4">Thông tin khách hàng</th>
                                <th class="px-6 py-4">Liên hệ</th>
                                <th class="px-6 py-4">Ngày đăng ký</th>
                                <th class="px-6 py-4 text-center">Trạng thái</th>
                                <th class="px-6 py-4 text-center">Hành động</th>
                            </tr>
                        </thead>
                        <tbody id="user-table-body" class="divide-y divide-border-dark">
                            <?php if (empty($users)): ?>
                                <tr>
                                    <td colspan="6" class="px-6 py-8 text-center text-gray-500">Không tìm thấy người dùng nào.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($users as $user): ?>
                                    <tr class="hover:bg-input-dark transition-colors group">
                                        <td class="px-6 py-4"><input type="checkbox" class="rounded bg-input-dark border-border-dark text-primary focus:ring-0 cursor-pointer"></td>

                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-4">
                                                <?php if ($user['avatar']): ?>
                                                    <img src="<?= e($user['avatar']) ?>" class="size-10 rounded-full object-cover border border-border-dark">
                                                <?php else: ?>
                                                    <?php
                                                    $bgColors = [
                                                        'blue' => 'bg-blue-500/20 text-blue-500',
                                                        'purple' => 'bg-purple-500/20 text-purple-500',
                                                        'orange' => 'bg-orange-500/20 text-orange-500',
                                                        'pink' => 'bg-pink-500/20 text-pink-500'
                                                    ];
                                                    $classColor = $bgColors[$user['color'] ?? 'blue'];
                                                    ?>
                                                    <div class="size-10 rounded-full <?= e($classColor) ?> border border-border-dark flex items-center justify-center text-xs font-bold">
                                                        <?= e($user['initials']) ?>
                                                    </div>
                                                <?php endif; ?>

                                                <div>
                                                    <h4 class="font-bold text-white text-sm group-hover:text-primary transition-colors">
                                                        <?= e($user['name']) ?>
                                                        <?php if ($user['role'] == 'admin'): ?>
                                                            <i class="fa-solid fa-crown text-yellow-500 text-[10px] ml-1" title="Quản trị viên"></i>
                                                        <?php endif; ?>
                                                    </h4>
                                                    <span class="text-xs text-gray-500">ID: #<?= e($user['id']) ?></span>
                                                </div>
                                            </div>
                                        </td>

                                        <td class="px-6 py-4">
                                            <div class="flex flex-col gap-1">
                                                <span class="text-gray-300 text-sm"><?= e($user['email']) ?></span>
                                                <span class="text-gray-500 text-xs"><?= e($user['phone']) ?></span>
                                            </div>
                                        </td>

                                        <td class="px-6 py-4 text-gray-400"><?= e($user['created_at']) ?></td>

                                        <td class="px-6 py-4 text-center">
                                            <?php if ($user['status'] == 'active'): ?>
                                                <span class="inline-block px-3 py-1 rounded-full bg-green-500/10 text-green-500 text-[11px] font-bold border border-green-500/20">Hoạt động</span>
                                            <?php elseif ($user['status'] == 'banned'): ?>
                                                <span class="inline-block px-3 py-1 rounded-full bg-red-500/10 text-red-500 text-[11px] font-bold border border-red-500/20">Bị khóa</span>
                                            <?php else: ?>
                                                <span class="inline-block px-3 py-1 rounded-full bg-purple-500/10 text-purple-400 text-[11px] font-bold border border-purple-500/20">Chưa kích hoạt</span>
                                            <?php endif; ?>
                                        </td>

                                        <td class="px-6 py-4 text-center">
                                            <div class="flex items-center justify-center gap-2">
                                                <a href="index.php?page=admin-user-detail&id=<?= e($user['id']) ?>" class="size-8 rounded bg-[#1f4234] text-gray-400 hover:text-white hover:bg-gray-600 transition-all flex items-center justify-center" title="Xem chi tiết">
                                                    <i class="fa-regular fa-eye text-xs"></i>
                                                </a>

                                                <?php if ($user['status'] == 'banned'): ?>
                                                    <a href="index.php?page=admin-user-toggle&id=<?= e($user['id']) ?>&action=unban" onclick="return confirm('Mở khóa tài khoản này?')" class="size-8 rounded bg-[#1f4234] text-gray-400 hover:text-green-500 hover:bg-gray-600 transition-all flex items-center justify-center" title="Mở khóa">
                                                        <i class="fa-solid fa-lock-open text-xs"></i>
                                                    </a>
                                                <?php else: ?>
                                                    <a href="index.php?page=admin-user-toggle&id=<?= e($user['id']) ?>&action=ban" onclick="return confirm('Bạn có chắc muốn khóa tài khoản này?')" class="size-8 rounded bg-[#1f4234] text-gray-400 hover:text-red-500 hover:bg-gray-600 transition-all flex items-center justify-center" title="Khóa tài khoản">
                                                        <i class="fa-solid fa-lock text-xs"></i>
                                                    </a>
                                                <?php endif; ?>

                                                <?php if ($user['status'] == 'inactive'): ?>
                                                    <a href="index.php?page=admin-user-toggle&id=<?= e($user['id']) ?>&action=activate" class="size-8 rounded bg-[#1f4234] text-gray-400 hover:text-blue-500 hover:bg-gray-600 transition-all flex items-center justify-center" title="Kích hoạt">
                                                        <i class="fa-solid fa-check text-xs"></i>
                                                    </a>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <div class="px-6 py-4 border-t border-border-dark flex items-center justify-between bg-[#0b2419]">
                    <span class="text-xs text-gray-500">
                        Hiển thị <span class="font-bold text-white"><?= count($users) ?></span> trong số <span class="font-bold text-white"><?= number_format($totalUsers) ?></span> người dùng
                    </span>

                    <div class="flex gap-2">
                        <?php if ($page > 1): ?>
                            <a href="index.php?page=admin-user&p=<?= e($page - 1) ?>&q=<?= e($keyword) ?>&status=<?= e($statusFilter) ?>" class="size-8 rounded bg-[#143326] border border-border-dark text-gray-400 text-xs hover:text-white flex items-center justify-center">
                                <i class="fa-solid fa-chevron-left"></i>
                            </a>
                        <?php endif; ?>

                        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                            <?php if ($i == 1 || $i == $totalPages || ($i >= $page - 2 && $i <= $page + 2)): ?>
                                <a href="index.php?page=admin-user&p=<?= e($i) ?>&q=<?= e($keyword) ?>&status=<?= e($statusFilter) ?>"
                                    class="size-8 rounded flex items-center justify-center text-xs transition-colors <?= e($i == $page ? 'bg-primary text-[#051a12] font-bold' : 'bg-transparent border border-border-dark text-gray-400 hover:border-primary hover:text-primary') ?>">
                                    <?= e($i) ?>
                                </a>
                            <?php elseif ($i == $page - 3 || $i == $page + 3): ?>
                                <span class="size-8 flex items-center justify-center text-gray-500 text-xs">...</span>
                            <?php endif; ?>
                        <?php endfor; ?>

                        <?php if ($page < $totalPages): ?>
                            <a href="index.php?page=admin-user&p=<?= e($page + 1) ?>&q=<?= e($keyword) ?>&status=<?= e($statusFilter) ?>" class="size-8 rounded bg-[#143326] border border-border-dark text-gray-400 text-xs hover:text-white flex items-center justify-center">
                                <i class="fa-solid fa-chevron-right"></i>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <p class="text-center text-[10px] text-gray-600 mt-8">© 2025 BookStore Admin. All rights reserved.</p>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function debounce(func, timeout = 300) {
            let timer;
            return (...args) => {
                clearTimeout(timer);
                timer = setTimeout(() => {
                    func.apply(this, args);
                }, timeout);
            };
        }

        const searchInput = document.getElementById('search-input');
        const statusFilter = document.getElementById('status-filter'); // Lấy thẻ select
        const tableBody = document.getElementById('user-table-body');

        // Hàm thực hiện tìm kiếm & lọc
        const performSearch = () => {
            const query = searchInput.value;
            const status = statusFilter.value; // Lấy giá trị status đang chọn

            // Gửi cả q và status lên URL
            fetch(`index.php?page=admin-user-search&q=${encodeURIComponent(query)}&status=${encodeURIComponent(status)}`)
                .then(response => response.text())
                .then(html => {
                    tableBody.innerHTML = html;
                })
                .catch(error => console.error('Lỗi:', error));
        };

        // 1. Khi gõ phím -> Gọi tìm kiếm (debounce)
        searchInput.addEventListener('input', debounce(performSearch));

        // 2. Khi chọn trạng thái -> Gọi tìm kiếm ngay lập tức (không cần debounce)
        statusFilter.addEventListener('change', performSearch);
    </script>
</body>

</html>