<?php require_once __DIR__ . '/../layout/header.php'; ?>

<div class="bg-[#051a12] min-h-screen text-white font-display pb-20">
    <main class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-12">

        <div class="space-y-2">
            <h1 class="text-4xl font-bold text-white">Góc Đọc & Chia Sẻ</h1>
            <p class="text-gray-400 text-sm max-w-2xl">
                Nơi cập nhật tin tức xuất bản, review sách mới nhất và những câu chuyện truyền cảm hứng.
            </p>
        </div>

        <?php if ($featuredPost): ?>
            <div class="relative w-full h-[450px] rounded-3xl overflow-hidden group shadow-2xl border border-[#1f4234]">
                <?php $featImg = !empty($featuredPost['thumbnail']) ? $featuredPost['thumbnail'] : 'https://via.placeholder.com/800x400'; ?>
                <img src="<?= e($featImg) ?>" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">

                <div class="absolute inset-0 bg-gradient-to-r from-[#051a12] via-[#051a12]/70 to-transparent"></div>

                <div class="absolute inset-0 flex flex-col justify-center p-8 md:p-12 max-w-2xl">
                    <span class="bg-primary text-[#051a12] text-xs font-bold px-3 py-1 rounded-full w-fit mb-4 uppercase tracking-wider">
                        Tiêu điểm
                    </span>

                    <h2 class="text-3xl md:text-5xl font-bold text-white mb-4 leading-tight">
                        <?= htmlspecialchars($featuredPost['title']) ?>
                    </h2>

                    <p class="text-gray-300 text-sm line-clamp-3 mb-6 leading-relaxed">
                        <?= htmlspecialchars($featuredPost['excerpt']) ?>
                    </p>

                    <div class="flex items-center gap-4 text-xs text-gray-400 mb-6">
                        <span class="flex items-center gap-1"><i class="fa-regular fa-calendar"></i> <?= date('d/m/Y', strtotime($featuredPost['created_at'])) ?></span>
                        <span class="flex items-center gap-1"><i class="fa-regular fa-user"></i> <?= e($featuredPost['author_name'] ?? 'Admin') ?></span>
                    </div>

                    <a href="index.php?page=blog-detail&id=<?= e($featuredPost['id']) ?>" class="inline-flex items-center gap-2 bg-[#1c2720]/80 backdrop-blur border border-primary text-primary font-bold px-6 py-3 rounded-full hover:bg-primary hover:text-[#051a12] transition-all w-fit">
                        Đọc tiếp <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        <?php endif; ?>

        <div class="flex flex-wrap gap-3 border-b border-[#1f4234] pb-6">
            <?php
            $cats = ['Tất cả', 'Review Sách', 'Góc Nhìn', 'Sự Kiện', 'Kỹ Năng'];
            $currCat = isset($_GET['cat']) ? $_GET['cat'] : 'Tất cả';
            ?>
            <?php foreach ($cats as $cat): ?>
                <a href="index.php?page=blog&cat=<?= urlencode($cat) ?>"
                    class="px-5 py-2 rounded-full text-xs font-bold border transition-all <?= e($currCat == $cat ? 'bg-primary text-[#051a12] border-primary' : 'bg-[#1c2720] border-[#28392f] text-gray-400 hover:text-white') ?>">
                    <?= e($cat) ?>
                </a>
            <?php endforeach; ?>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">

            <div class="lg:col-span-8 space-y-8">

                <div class="bg-[#143326] border border-[#1f4234] rounded-2xl p-6 flex flex-col md:flex-row items-center justify-between gap-4">
                    <div class="flex items-center gap-4">
                        <div class="size-10 bg-primary/20 text-primary rounded-xl flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-pen-nib"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-white text-sm">Bạn có bài review hay?</h3>
                            <p class="text-xs text-gray-400">Chia sẻ góc nhìn của bạn với cộng đồng.</p>
                        </div>
                    </div>
                    <a href="index.php?page=blog-create" class="hidden md:block bg-primary text-[#051a12] font-bold text-xs px-4 py-2.5 rounded-full whitespace-nowrap hover:bg-white transition-colors">
                        <i class="fa-solid fa-plus mr-1"></i> Tạo bài viết của bạn
                    </a>
                </div>

                <?php foreach ($posts as $post): ?>
                    <div class="group flex flex-col md:flex-row gap-5 bg-[#0b2419] border border-[#1f4234] hover:border-primary/30 p-4 rounded-2xl transition-all">
                        <div class="w-full md:w-48 aspect-video md:aspect-square rounded-xl overflow-hidden shrink-0 relative">
                            <?php $thumb = !empty($post['thumbnail']) ? $post['thumbnail'] : 'https://via.placeholder.com/300'; ?>
                            <img src="<?= e($thumb) ?>" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                        </div>

                        <div class="flex-1 flex flex-col">
                            <div class="flex items-center gap-2 mb-2">
                                <span class="bg-[#1c2720] text-gray-300 text-[10px] font-bold px-2 py-0.5 rounded border border-[#28392f]">
                                    <?= e($post['category']) ?>
                                </span>
                                <span class="text-[10px] text-gray-500">• <?= date('d/m/Y', strtotime($post['created_at'])) ?></span>
                            </div>

                            <h3 class="text-lg font-bold text-white mb-2 leading-snug group-hover:text-primary transition-colors line-clamp-2">
                                <a href="index.php?page=blog-detail&id=<?= e($post['id']) ?>"><?= htmlspecialchars($post['title']) ?></a>
                            </h3>

                            <p class="text-xs text-gray-400 line-clamp-2 mb-4 flex-1">
                                <?= htmlspecialchars($post['excerpt']) ?>
                            </p>

                            <a href="index.php?page=blog-detail&id=<?= e($post['id']) ?>" class="text-primary text-xs font-bold flex items-center gap-1 group-hover:gap-2 transition-all">
                                Xem chi tiết <i class="fa-solid fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>

                <?php if ($total_pages > 1): ?>
                    <div class="flex justify-center gap-2 mt-8">
                        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                            <a href="index.php?page=blog&p=<?= e($i) ?>" class="size-8 rounded-full flex items-center justify-center text-xs font-bold border transition-colors <?= e($i == $page ? 'bg-primary text-[#051a12] border-primary' : 'bg-[#1c2720] border-[#28392f] text-gray-400 hover:text-white') ?>">
                                <?= e($i) ?>
                            </a>
                        <?php endfor; ?>
                    </div>
                <?php endif; ?>
            </div>

            <div class="lg:col-span-4 space-y-8">

                <div class="bg-[#1c2720]/50 border border-[#28392f] rounded-2xl p-6">
                    <h3 class="font-bold text-white mb-5 flex items-center gap-2">
                        <i class="fa-solid fa-fire text-orange-500"></i> Đọc Nhiều Nhất
                    </h3>
                    <div class="space-y-4">
                        <?php foreach ($mostRead as $idx => $top): ?>
                            <div class="flex items-start gap-3 group cursor-pointer">
                                <span class="text-3xl font-black text-[#28392f] leading-none group-hover:text-primary/40 transition-colors">0<?= e($idx + 1) ?></span>
                                <div>
                                    <h4 class="text-xs font-bold text-gray-200 group-hover:text-primary transition-colors line-clamp-2 mb-1">
                                        <?= htmlspecialchars($top['title']) ?>
                                    </h4>
                                    <span class="text-[10px] text-gray-500"><?= number_format($top['views']) ?> lượt xem</span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <?php if ($hotDealBook): ?>
                    <div class="bg-gradient-to-br from-white to-gray-200 rounded-2xl p-6 text-center relative overflow-hidden">
                        <span class="absolute top-2 left-2 bg-red-600 text-white text-[10px] font-bold px-2 py-0.5 rounded animate-pulse z-10">HOT DEAL</span>

                        <img src="<?= e($hotDealBook['image']) ?>" class="w-28 h-40 object-cover rounded shadow-xl mx-auto mb-4 hover:scale-105 transition-transform">

                        <h3 class="text-gray-900 font-bold text-sm line-clamp-1 mb-1"><?= e($hotDealBook['title']) ?></h3>
                        <p class="text-gray-600 text-xs mb-3">Giảm 20% tuần này</p>

                        <a href="index.php?page=product-detail&id=<?= e($hotDealBook['id']) ?>" class="block w-full bg-black text-white font-bold py-2 rounded-lg text-xs hover:bg-gray-800 transition-colors">
                            Mua Ngay
                        </a>
                    </div>
                <?php endif; ?>

            </div>
        </div>

    </main>
</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>