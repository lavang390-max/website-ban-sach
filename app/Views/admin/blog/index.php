<!DOCTYPE html>
<html class="dark" lang="vi">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Quản lý Blog - Admin</title>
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

    <?php require_once __DIR__ . '/../layout/sidebar.php'; ?>
    <div class="flex-1 min-w-0 flex flex-col h-screen overflow-hidden">
        <?php require_once __DIR__ . '/../layout/header.php'; ?>

        <main class="flex-1 overflow-y-auto p-4 md:p-8 custom-scrollbar">

            <div class="flex flex-wrap justify-between items-start gap-4 mb-6 md:mb-8">
                <div>
                    <h1 class="text-2xl font-bold mb-1">Quản lý Blog</h1>
                    <p class="text-gray-400 text-sm">Quản lý các bài viết và phê duyệt nội dung.</p>
                </div>
                <a href="index.php?page=admin-blog-create" class="px-5 py-2.5 bg-primary text-[#051a12] rounded-lg text-sm font-bold hover:bg-white transition-colors flex items-center gap-2">
                    <i class="fa-solid fa-plus"></i> Thêm bài viết mới
                </a>
            </div>

            <form action="index.php" method="GET" class="bg-card-dark rounded-t-2xl p-4 border border-[#1f4234] border-b-0 flex flex-wrap gap-4 items-center justify-between">
                <input type="hidden" name="page" value="admin-blog-manage">
                <div class="flex flex-wrap gap-3 md:gap-4 flex-1 min-w-0">
                    <div class="relative w-full sm:w-64">
                        <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-gray-500 text-xs"></i>
                        <input type="text" name="search" value="<?= htmlspecialchars($keyword) ?>" placeholder="Tìm kiếm theo tiêu đề..."
                            class="w-full bg-[#143326] border border-[#1f4234] rounded-lg pl-9 pr-3 py-2 text-sm text-white focus:ring-1 focus:ring-primary placeholder-gray-500">
                    </div>

                    <select name="status" onchange="this.form.submit()" class="bg-[#143326] border border-[#1f4234] rounded-lg px-3 py-2 text-sm text-white focus:ring-primary cursor-pointer">
                        <option value="all" <?= e($status == 'all' ? 'selected' : '') ?>>Tất cả trạng thái</option>
                        <option value="pending" <?= e($status == 'pending' ? 'selected' : '') ?>>Đang chờ duyệt</option>
                        <option value="published" <?= e($status == 'published' ? 'selected' : '') ?>>Đã đăng</option>
                        <option value="rejected" <?= e($status == 'rejected' ? 'selected' : '') ?>>Đã từ chối</option>
                    </select>

                    <button type="submit" class="hidden"></button>
                </div>
            </form>

            <div class="bg-card-dark rounded-b-2xl border border-[#1f4234] overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[720px] text-sm text-left">
                        <thead class="text-xs text-gray-500 uppercase font-bold border-b border-[#1f4234] bg-[#102a20]">
                            <tr>
                                <th class="px-6 py-4">Tiêu đề bài viết</th>
                                <th class="px-6 py-4">Tác giả</th>
                                <th class="px-6 py-4">Trạng thái</th>
                                <th class="px-6 py-4">Thời gian</th>
                                <th class="px-6 py-4 text-center">Hành động</th>
                            </tr>
                        </thead>
                        <tbody id="blog-table-body" class="divide-y divide-[#1f4234]">
                            <?php require ROOT_PATH . '/app/Views/admin/blog/blog-table-rows.php'; ?>
                        </tbody>
                    </table>
                </div>

                <?php if ($totalPages > 1): ?>
                    <div class="px-6 py-4 border-t border-[#1f4234] flex items-center justify-between bg-[#0b2419]">
                        <span class="text-xs text-gray-500">
                            Hiển thị trang <span class="font-bold text-white"><?= e($page) ?></span> trên <span class="font-bold text-white"><?= e($totalPages) ?></span>
                        </span>

                        <div class="flex gap-2">
                            <?php if ($page > 1): ?>
                                <a href="index.php?page=admin-blog-manage&p=<?= e($page - 1) ?>&search=<?= e($keyword) ?>&status=<?= e($status) ?>" class="size-8 rounded-lg bg-[#143326] border border-[#1f4234] text-gray-400 hover:text-white flex items-center justify-center">
                                    <i class="fa-solid fa-chevron-left text-xs"></i>
                                </a>
                            <?php endif; ?>

                            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                                <a href="index.php?page=admin-blog-manage&p=<?= e($i) ?>&search=<?= e($keyword) ?>&status=<?= e($status) ?>"
                                    class="size-8 rounded-lg text-xs font-bold flex items-center justify-center border 
                               <?= e($i == $page ? 'bg-primary text-[#051a12] border-primary' : 'bg-transparent border-[#1f4234] text-gray-400 hover:text-primary hover:border-primary') ?>">
                                    <?= e($i) ?>
                                </a>
                            <?php endfor; ?>

                            <?php if ($page < $totalPages): ?>
                                <a href="index.php?page=admin-blog-manage&p=<?= e($page + 1) ?>&search=<?= e($keyword) ?>&status=<?= e($status) ?>" class="size-8 rounded-lg bg-[#143326] border border-[#1f4234] text-gray-400 hover:text-white flex items-center justify-center">
                                    <i class="fa-solid fa-chevron-right text-xs"></i>
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <p class="text-center text-[10px] text-gray-600 mt-8">© 2024 BookStore Admin.</p>
        </main>
    </div>
</body>
<script>
    // Kỹ thuật Debounce: Chờ người dùng gõ xong mới gửi request (tránh lag server)
    let timeout = null;
    const searchInput = document.querySelector('input[name="search"]');
    const statusSelect = document.querySelector('select[name="status"]');
    const tableBody = document.getElementById('blog-table-body');

    // Hàm gửi Ajax
    function performSearch() {
        const keyword = searchInput.value;
        const status = statusSelect.value;

        // Hiển thị loading (tùy chọn)
        tableBody.style.opacity = '0.5';

        // Gọi về server
        fetch(`index.php?page=admin-blog-search&search=${keyword}&status=${status}`)
            .then(response => response.text()) // Nhận về HTML
            .then(html => {
                tableBody.innerHTML = html; // Thay thế nội dung cũ
                tableBody.style.opacity = '1';
            })
            .catch(error => {
                console.error('Lỗi:', error);
                tableBody.style.opacity = '1';
            });
    }

    // Sự kiện khi gõ phím (Chờ 500ms sau khi ngừng gõ mới tìm)
    searchInput.addEventListener('input', function() {
        clearTimeout(timeout);
        timeout = setTimeout(performSearch, 500);
    });

    // Sự kiện khi chọn trạng thái (Tìm luôn)
    statusSelect.addEventListener('change', function() {
        performSearch();
    });
</script>

</html>