<?php require_once __DIR__ . '/../layout/header.php'; ?>

<div class="bg-[#051a12] min-h-screen text-white font-display pb-20">
    <main class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">

        <nav class="text-xs font-medium text-gray-400">
            <a href="index.php" class="hover:text-primary transition-colors">Trang chủ</a>
            <span class="mx-2">/</span>
            <span class="text-white font-bold">Tác giả</span>
        </nav>

        <div class="space-y-2">
            <h1 class="text-4xl font-bold text-white">Danh Sách Tác Giả</h1>
            <p class="text-gray-400 text-sm max-w-2xl">
                Khám phá những cây bút tài năng và các tác phẩm nổi bật của văn học Việt Nam và thế giới.
            </p>
        </div>

        <form action="index.php" method="GET" class="bg-[#0b2419] p-4 rounded-2xl border border-[#1f4234] flex flex-col md:flex-row gap-4 justify-between items-center">
            <input type="hidden" name="page" value="authors">
            <div class="relative w-full md:w-96 group">
                <i class="fa-solid fa-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-gray-500 group-focus-within:text-primary transition-colors"></i>
                <input type="text" name="q" value="<?= e(isset($_GET['q']) ? $_GET['q'] : '') ?>"
                    placeholder="Tìm kiếm tên tác giả..."
                    class="w-full bg-[#143326] border border-[#1f4234] rounded-xl py-2.5 pl-11 pr-4 text-sm text-white focus:ring-1 focus:ring-primary focus:border-primary placeholder-gray-500 transition-all">
            </div>

            <div class="flex items-center gap-3 w-full md:w-auto">
                <select name="sort" onchange="this.form.submit()" class="bg-[#143326] border border-[#1f4234] text-white text-sm rounded-xl px-4 py-2.5 focus:ring-primary focus:border-primary cursor-pointer">
                    <option value="popular" <?= e((isset($_GET['sort']) && $_GET['sort'] == 'popular') ? 'selected' : '') ?>>Phổ biến nhất</option>
                    <option value="name_asc" <?= e((isset($_GET['sort']) && $_GET['sort'] == 'name_asc') ? 'selected' : '') ?>>Tên (A-Z)</option>
                    <option value="name_desc" <?= e((isset($_GET['sort']) && $_GET['sort'] == 'name_desc') ? 'selected' : '') ?>>Tên (Z-A)</option>
                </select>

                <div class="flex bg-[#143326] rounded-xl p-1 border border-[#1f4234]">
                    <button type="button" class="p-2 rounded-lg bg-primary text-[#051a12]"><i class="fa-solid fa-border-all"></i></button>
                    <button type="button" class="p-2 rounded-lg text-gray-400 hover:text-white"><i class="fa-solid fa-list"></i></button>
                </div>
            </div>
        </form>

        <?php if (!empty($authors)): ?>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php foreach ($authors as $author): ?>
                    <div class="bg-[#0b2419] border border-[#1f4234] rounded-2xl p-8 flex flex-col items-center text-center hover:border-primary/50 transition-all duration-300 group relative overflow-hidden">

                        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-1/2 h-1 bg-primary/0 group-hover:bg-primary/50 blur-[50px] transition-all"></div>

                        <div class="relative mb-4">
                            <div class="size-24 rounded-full p-1 border-2 border-[#1f4234] group-hover:border-primary transition-colors">
                                <?php $avatar = !empty($author['avatar']) ? $author['avatar'] : 'https://ui-avatars.com/api/?name=' . urlencode($author['name']) . '&background=random'; ?>
                                <img src="<?= e($avatar) ?>" class="w-full h-full rounded-full object-cover">
                            </div>
                            <span class="absolute -bottom-2 left-1/2 -translate-x-1/2 bg-primary text-[#051a12] text-[10px] font-bold px-2 py-0.5 rounded-full shadow-lg whitespace-nowrap">
                                <?= e($author['book_count']) ?> Sách
                            </span>
                        </div>

                        <h3 class="text-xl font-bold text-white mb-1 group-hover:text-primary transition-colors">
                            <?= htmlspecialchars($author['name']) ?>
                        </h3>
                        <p class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-4">
                            <?= e(!empty($author['expertise']) ? $author['expertise'] : 'Tác giả') ?>
                        </p>

                        <p class="text-sm text-gray-400 line-clamp-2 mb-6 h-10">
                            <?= e(!empty($author['bio']) ? $author['bio'] : 'Chưa có thông tin giới thiệu về tác giả này.') ?>
                        </p>

                        <a href="index.php?page=author-detail&id=<?= e($author['id']) ?>" class="text-primary text-sm font-bold flex items-center gap-2 hover:gap-3 transition-all group/btn">
                            Xem hồ sơ <i class="fa-solid fa-arrow-right text-xs group-hover/btn:translate-x-1 transition-transform"></i>
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="text-center py-20">
                <div class="size-20 bg-[#143326] rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fa-solid fa-user-slash text-3xl text-gray-500"></i>
                </div>
                <h3 class="text-lg font-bold text-gray-300">Không tìm thấy tác giả nào</h3>
                <p class="text-gray-500 text-sm">Thử tìm kiếm với từ khóa khác xem sao.</p>
            </div>
        <?php endif; ?>

        <?php if ($total_pages > 1): ?>
            <div class="flex justify-center mt-12">
                <div class="flex items-center gap-2">
                    <?php
                    $urlParams = $_GET;
                    // Hàm tạo link
                    function getPageUrl($page, $params)
                    {
                        $params['p'] = $page;
                        return 'index.php?' . http_build_query($params);
                    }
                    ?>

                    <?php if ($page > 1): ?>
                        <a href="<?= e(getPageUrl($page - 1, $urlParams)) ?>" class="size-10 rounded-full bg-[#0b2419] border border-[#1f4234] flex items-center justify-center hover:border-primary hover:text-primary transition-colors">
                            <i class="fa-solid fa-chevron-left text-xs"></i>
                        </a>
                    <?php endif; ?>

                    <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                        <?php if ($i == $page): ?>
                            <span class="size-10 rounded-full bg-primary text-[#051a12] font-bold flex items-center justify-center shadow-[0_0_10px_rgba(19,236,109,0.4)]">
                                <?= e($i) ?>
                            </span>
                        <?php elseif ($i <= 3 || $i > $total_pages - 1 || abs($page - $i) < 2): ?>
                            <a href="<?= e(getPageUrl($i, $urlParams)) ?>" class="size-10 rounded-full bg-[#0b2419] border border-[#1f4234] flex items-center justify-center hover:border-primary hover:text-primary transition-colors text-sm text-gray-400">
                                <?= e($i) ?>
                            </a>
                        <?php elseif ($i == 4 && $total_pages > 5): ?>
                            <span class="text-gray-600 px-1">...</span>
                        <?php endif; ?>
                    <?php endfor; ?>

                    <?php if ($page < $total_pages): ?>
                        <a href="<?= e(getPageUrl($page + 1, $urlParams)) ?>" class="size-10 rounded-full bg-[#0b2419] border border-[#1f4234] flex items-center justify-center hover:border-primary hover:text-primary transition-colors">
                            <i class="fa-solid fa-chevron-right text-xs"></i>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>

    </main>
</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>