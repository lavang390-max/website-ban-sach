<?php require_once __DIR__ . '/../layout/header.php'; ?>

<div class="bg-[#051a12] min-h-screen text-white font-display pb-20">
    <main class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-12">

        <nav class="text-xs font-medium text-gray-400">
            <a href="index.php" class="hover:text-primary transition-colors">Trang chủ</a>
            <span class="mx-2">/</span>
            <a href="index.php?page=author" class="hover:text-primary transition-colors">Tác giả</a>
            <span class="mx-2">/</span>
            <span class="text-white font-bold"><?= htmlspecialchars($author['name']) ?></span>
        </nav>

        <div class="bg-[#1c2720] rounded-3xl overflow-hidden shadow-2xl border border-[#2d4035]">
            <div class="grid grid-cols-1 lg:grid-cols-12">

                <div class="lg:col-span-4 bg-[#ffedd5] relative min-h-[400px] flex items-end justify-center overflow-hidden">
                    <?php $avatar = !empty($author['avatar']) ? $author['avatar'] : 'https://via.placeholder.com/400x500'; ?>
                    <img src="<?= e($avatar) ?>" class="w-full h-full object-cover object-center mix-blend-multiply opacity-90 hover:scale-105 transition-transform duration-700">

                    <div class="absolute bottom-6 left-6 right-6">
                        <button class="w-full bg-primary text-[#051a12] font-extrabold text-sm py-3.5 rounded-full hover:bg-white transition-colors shadow-lg flex items-center justify-center gap-2">
                            <i class="fa-solid fa-heart"></i> Theo dõi
                        </button>
                        <div class="flex justify-between text-[#051a12] text-[10px] font-bold mt-2 px-2">
                            <span>120k Người theo dõi</span>
                            <span>4.9/5 Đánh giá</span>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-8 p-8 md:p-12 flex flex-col justify-center">

                    <div class="mb-8">
                        <h1 class="text-4xl md:text-5xl font-bold text-white mb-2">
                            <?= htmlspecialchars($author['name']) ?>
                        </h1>
                        <div class="flex items-center gap-2 mb-4">
                            <span class="bg-primary/20 text-primary text-[10px] font-bold px-2 py-0.5 rounded flex items-center gap-1">
                                <i class="fa-solid fa-circle-check"></i> Nhà văn tiêu biểu
                            </span>
                        </div>
                        <div class="text-gray-300 text-sm leading-relaxed space-y-4 text-justify">
                            <p>
                                <?= !empty($author['bio']) ? nl2br(htmlspecialchars($author['bio'])) : 'Nguyễn Nhật Ánh là một nhà văn, nhà thơ, bình luận viên người Việt Nam. Ông được biết đến qua nhiều tác phẩm văn học về đề tài tuổi mới lớn. Các tác phẩm của ông rất được độc giả ưa chuộng và nhiều tác phẩm đã được chuyển thể thành phim điện ảnh.' ?>
                            </p>

                        </div>
                    </div>

                    <div>
                        <h3 class="text-primary font-bold text-sm uppercase tracking-wider mb-4 border-l-4 border-primary pl-3 flex items-center gap-2">
                            <i class="fa-solid fa-trophy"></i> Giải thưởng & Thành tựu
                        </h3>

                        <?php if (!empty($author['awards'])): ?>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <?php foreach ($author['awards'] as $index => $award): ?>
                                    <?php
                                    $colors = ['text-yellow-500', 'text-blue-400', 'text-purple-400', 'text-pink-400'];
                                    $bgColors = ['bg-yellow-500/20', 'bg-blue-500/20', 'bg-purple-500/20', 'bg-pink-500/20'];
                                    $color = $colors[$index % 4];
                                    $bg = $bgColors[$index % 4];
                                    ?>

                                    <div class="bg-[#2d4035] p-4 rounded-xl flex items-center gap-4 hover:bg-[#3d5246] transition-colors cursor-default">
                                        <div class="size-10 rounded-full <?= e($bg) ?> <?= e($color) ?> flex items-center justify-center shrink-0">
                                            <i class="fa-solid fa-award"></i>
                                        </div>
                                        <div>
                                            <h4 class="font-bold text-sm text-white">
                                                <?= is_array($award) ? htmlspecialchars($award['award_name']) : htmlspecialchars($award) ?>
                                            </h4>

                                            <?php if (isset($award['year'])): ?>
                                                <p class="text-xs text-gray-400">Năm <?= e($award['year']) ?></p>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <p class="text-gray-500 text-sm italic">Chưa có thông tin giải thưởng.</p>
                        <?php endif; ?>
                    </div>

                </div>
            </div>
        </div>

        <div>
            <div class="pt-8">
                <h2 class="text-2xl font-bold mb-6 flex items-center gap-3">
                    <span class="w-1.5 h-8 bg-primary rounded-full"></span>
                    Tác phẩm của <?= htmlspecialchars($author['name']) ?>
                    <span class="text-sm font-normal text-gray-500">(<?= e($total_books) ?> cuốn)</span>
                </h2>

                <?php if (!empty($books)): ?>
                    <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-6 mb-12">
                        <?php foreach ($books as $book): ?>
                            <div class="group relative flex flex-col gap-3 cursor-pointer">
                                <div class="relative aspect-[2/3] w-full overflow-hidden rounded-xl bg-[#1c2720] border border-[#1f4234] group-hover:border-primary/50 transition-colors">
                                    <?php $img = !empty($book['image']) ? $book['image'] : 'https://via.placeholder.com/300x400'; ?>
                                    <img class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105" src="<?= e($img) ?>" />
                                    <a href="index.php?page=product-detail&id=<?= e($book['id']) ?>" class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                        <span class="bg-primary text-[#051a12] font-bold text-xs px-4 py-2 rounded-full transform translate-y-4 group-hover:translate-y-0 transition-transform">Xem chi tiết</span>
                                    </a>
                                </div>
                                <div class="flex flex-col gap-1">
                                    <h3 class="font-bold text-sm leading-tight text-white group-hover:text-primary transition-colors line-clamp-2 min-h-[40px]">
                                        <a href="index.php?page=product-detail&id=<?= e($book['id']) ?>"><?= htmlspecialchars($book['title']) ?></a>
                                    </h3>
                                    <span class="text-sm font-bold text-primary"><?= number_format($book['price'], 0, ',', '.') ?>đ</span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <?php if ($total_pages > 1): ?>
                        <div class="flex justify-center border-t border-b border-[#1f4234] py-8">
                            <div class="flex items-center gap-2">
                                <?php
                                // Hàm tạo link giữ nguyên ID tác giả
                                function getPageLink($pageNum, $authorId)
                                {
                                    return "index.php?page=author-detail&id=$authorId&p=$pageNum";
                                }
                                ?>

                                <?php if ($page > 1): ?>
                                    <a href="<?= e(getPageLink($page - 1, $author['id'])) ?>" class="size-10 rounded-full bg-[#1c2720] border border-[#2d4035] flex items-center justify-center hover:bg-primary hover:text-black transition-colors">
                                        <i class="fa-solid fa-chevron-left text-xs"></i>
                                    </a>
                                <?php endif; ?>

                                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                                    <?php if ($i == $page): ?>
                                        <span class="size-10 rounded-full bg-primary text-[#051a12] font-bold flex items-center justify-center shadow-[0_0_10px_rgba(19,236,109,0.4)]">
                                            <?= e($i) ?>
                                        </span>
                                    <?php else: ?>
                                        <a href="<?= e(getPageLink($i, $author['id'])) ?>" class="size-10 rounded-full bg-[#1c2720] border border-[#2d4035] text-gray-400 flex items-center justify-center hover:text-white hover:border-white transition-colors">
                                            <?= e($i) ?>
                                        </a>
                                    <?php endif; ?>
                                <?php endfor; ?>

                                <?php if ($page < $total_pages): ?>
                                    <a href="<?= e(getPageLink($page + 1, $author['id'])) ?>" class="size-10 rounded-full bg-[#1c2720] border border-[#2d4035] flex items-center justify-center hover:bg-primary hover:text-black transition-colors">
                                        <i class="fa-solid fa-chevron-right text-xs"></i>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endif; ?>

                <?php else: ?>
                    <div class="text-center py-16 bg-[#0b2419] rounded-2xl border border-dashed border-gray-700">
                        <p class="text-gray-400">Tác giả này chưa có cuốn sách nào trên hệ thống.</p>
                    </div>
                <?php endif; ?>
            </div>

            <div class="pt-8 border-t border-[#1f4234]">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-lg font-bold text-white">Tác giả tương tự</h2>
                    <div class="flex gap-2">
                        <button class="size-8 rounded-full bg-[#1c2720] hover:bg-primary hover:text-black flex items-center justify-center transition-colors"><i class="fa-solid fa-chevron-left text-xs"></i></button>
                        <button class="size-8 rounded-full bg-[#1c2720] hover:bg-primary hover:text-black flex items-center justify-center transition-colors"><i class="fa-solid fa-chevron-right text-xs"></i></button>
                    </div>
                </div>

                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <?php if (!empty($related_authors)): foreach ($related_authors as $rel): ?>
                            <a href="index.php?page=author-detail&id=<?= e($rel['id']) ?>" class="bg-[#1c2720] rounded-full p-2 pr-6 flex items-center gap-3 hover:bg-[#2d4035] transition-colors group">
                                <img src="<?= e($rel['avatar'] ?? 'https://via.placeholder.com/50') ?>" class="size-10 rounded-full object-cover border border-gray-600 group-hover:border-primary">
                                <div class="min-w-0">
                                    <h4 class="text-sm font-bold text-white truncate group-hover:text-primary transition-colors"><?= e($rel['name']) ?></h4>
                                    <p class="text-[10px] text-gray-500 truncate"><?= e($rel['expertise'] ?? 'Nhà văn') ?></p>
                                </div>
                            </a>
                    <?php endforeach;
                    endif; ?>
                </div>
            </div>

            <div class="bg-gradient-to-r from-[#0b2419] to-[#051a12] rounded-3xl p-8 md:p-12 text-center border border-[#1f4234] mt-12 relative overflow-hidden">
                <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-transparent via-primary to-transparent opacity-30"></div>
                <div class="relative z-10 max-w-2xl mx-auto space-y-4">
                    <div class="size-12 bg-[#1c2720] rounded-full flex items-center justify-center mx-auto text-primary mb-2">
                        <i class="fa-solid fa-envelope-open-text text-xl"></i>
                    </div>
                    <h2 class="text-2xl font-bold text-white">Đăng ký nhận tin</h2>
                    <p class="text-gray-400 text-sm">Nhận thông báo về sách mới, sự kiện ký tặng và mã giảm giá độc quyền mỗi tuần.</p>
                    <form class="flex gap-2 max-w-md mx-auto mt-6">
                        <input type="email" placeholder="Nhập email của bạn..." class="flex-1 bg-[#143326] border border-[#2d4035] rounded-full px-5 py-3 text-sm text-white focus:ring-1 focus:ring-primary focus:border-primary outline-none">
                        <button class="bg-primary text-[#051a12] font-bold px-6 py-3 rounded-full hover:bg-white transition-colors text-sm whitespace-nowrap">
                            Đăng Ký
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </main>
</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>