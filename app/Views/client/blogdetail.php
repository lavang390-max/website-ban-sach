<?php require_once __DIR__ . '/../layout/header.php'; ?>

<div class="bg-[#051a12] min-h-screen text-white font-display pb-20">
    <main class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 py-8">

        <nav class="text-xs font-medium text-gray-400 mb-6">
            <a href="index.php" class="hover:text-primary transition-colors">Trang chủ</a>
            <span class="mx-2">/</span>
            <a href="index.php?page=blog" class="hover:text-primary transition-colors">Blog</a>
            <span class="mx-2">/</span>
            <span class="text-white font-bold truncate max-w-[55vw] sm:max-w-[300px] inline-block align-bottom"><?= htmlspecialchars($post['title']) ?></span>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">

            <div class="lg:col-span-8">

                <div class="mb-8">
                    <div class="flex items-center gap-3 mb-4">
                        <span class="bg-primary text-[#051a12] text-[10px] font-bold px-2 py-0.5 rounded uppercase tracking-wider">
                            <?= e($post['category']) ?>
                        </span>
                        <span class="text-gray-500 text-xs">• 5 phút đọc</span>
                    </div>

                    <h1 class="text-3xl md:text-4xl font-bold text-white mb-6 leading-tight">
                        <?= htmlspecialchars($post['title']) ?>
                    </h1>

                    <div class="flex items-center justify-between border-y border-[#1f4234] py-4">
                        <div class="flex items-center gap-3">
                            <div class="size-10 bg-gray-700 rounded-full flex items-center justify-center text-white font-bold overflow-hidden">
                                <img src="https://ui-avatars.com/api/?name=<?= urlencode($post['author_name']) ?>&background=random" class="w-full h-full object-cover">
                            </div>
                            <div>
                                <h4 class="text-sm font-bold text-white"><?= e($post['author_name'] ?? 'Admin') ?></h4>
                                <span class="text-xs text-gray-500"><?= date('d Tháng m, Y', strtotime($post['created_at'])) ?></span>
                            </div>
                        </div>
                        <div class="flex gap-2">
                            <button class="bg-[#1c2720] border border-[#2d4035] text-gray-400 px-3 py-1.5 rounded-lg text-xs hover:text-white transition-colors flex items-center gap-2">
                                <i class="fa-regular fa-thumbs-up"></i> Thích
                            </button>
                            <button class="bg-[#1c2720] border border-[#2d4035] text-gray-400 px-3 py-1.5 rounded-lg text-xs hover:text-white transition-colors flex items-center gap-2">
                                <i class="fa-solid fa-share-nodes"></i> Chia sẻ
                            </button>
                        </div>
                    </div>
                </div>

                <?php if (!empty($post['thumbnail'])): ?>
                    <figure class="mb-10">
                        <div class="w-full aspect-[21/9] rounded-2xl overflow-hidden shadow-lg border border-[#1f4234]">
                            <img src="<?= e($post['thumbnail']) ?>" class="w-full h-full object-cover">
                        </div>
                        <figcaption class="text-center text-[10px] text-gray-500 mt-2 italic">
                            Hình ảnh minh họa cho bài viết
                        </figcaption>
                    </figure>
                <?php endif; ?>

                <article class="prose prose-invert prose-lg max-w-none text-gray-300 leading-loose">
                    <p class="font-bold text-lg text-white mb-6">
                        <?= htmlspecialchars($post['excerpt']) ?>
                    </p>

                    <div class="space-y-6 text-sm md:text-base text-justify">
                        <?= ($post['content'] !== strip_tags($post['content'])) ? sanitize_html($post['content']) : nl2br(e($post['content'])) ?>

                        <blockquote class="bg-[#143326] border-l-4 border-primary p-6 rounded-r-xl my-8 not-italic">
                            <p class="text-lg font-bold text-white mb-2">
                                "Công nghệ không giết chết việc đọc, nó chỉ đang tái định nghĩa lại hành vi đọc của chúng ta."
                            </p>
                            <cite class="text-xs text-primary block not-italic font-bold">- Trích dẫn từ bài viết</cite>
                        </blockquote>

                        <p>Tiếp tục nội dung bài viết...</p>
                    </div>
                </article>

                <div class="flex flex-wrap gap-2 mt-8 mb-12">
                    <span class="text-sm font-bold text-gray-500 mr-2 flex items-center"><i class="fa-solid fa-tags mr-2"></i>Tags:</span>
                    <?php $tags = ['#sachhay', '#review', '#kinhnghiem', '#gocnhin']; ?>
                    <?php foreach ($tags as $tag): ?>
                        <a href="#" class="bg-[#1c2720] border border-[#2d4035] text-gray-400 px-3 py-1 rounded-full text-xs hover:border-primary hover:text-primary transition-colors"><?= e($tag) ?></a>
                    <?php endforeach; ?>
                </div>

                <div class="bg-[#0b2419] border border-primary/30 rounded-2xl p-6 flex flex-col md:flex-row items-center md:items-start gap-6 mb-12">
                    <div class="size-16 rounded-full border-2 border-primary p-0.5 shrink-0">
                        <img src="https://ui-avatars.com/api/?name=<?= urlencode($post['author_name']) ?>&background=random" class="w-full h-full rounded-full object-cover">
                    </div>
                    <div class="flex-1 text-center md:text-left">
                        <div class="flex items-center justify-center md:justify-between mb-2">
                            <h3 class="font-bold text-white text-lg"><?= e($post['author_name'] ?? 'Admin') ?></h3>
                            <button class="text-[10px] border border-primary text-primary px-3 py-1 rounded-full hover:bg-primary hover:text-black transition-colors font-bold">
                                Theo dõi
                            </button>
                        </div>
                        <p class="text-xs text-gray-400 mb-3">Nhà văn, tác giả và người đam mê sách. "Sách là người bạn trung thành và yên tĩnh nhất".</p>
                        <a href="#" class="text-primary text-xs font-bold hover:underline">Xem tất cả bài viết <i class="fa-solid fa-arrow-right ml-1"></i></a>
                    </div>
                </div>

                <div class="pt-8 border-t border-[#1f4234]">
                    <h3 class="text-xl font-bold text-white mb-6">Bình luận (3)</h3>

                    <div class="flex gap-4 mb-8">
                        <div class="size-10 rounded-full bg-gray-700 shrink-0"></div>
                        <div class="flex-1">
                            <textarea rows="3" class="w-full bg-[#1c2720] border border-[#2d4035] rounded-xl p-4 text-sm text-white focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-all resize-none" placeholder="Chia sẻ suy nghĩ của bạn về bài viết này..."></textarea>
                            <div class="flex justify-end mt-2">
                                <button class="bg-primary text-[#051a12] font-bold text-xs px-6 py-2.5 rounded-full hover:bg-white transition-colors">
                                    Gửi bình luận
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-6">
                        <div class="flex gap-4">
                            <img src="https://ui-avatars.com/api/?name=Minh+Tuan" class="size-10 rounded-full">
                            <div>
                                <div class="flex items-center gap-2 mb-1">
                                    <h4 class="font-bold text-white text-sm">Minh Tuấn</h4>
                                    <span class="bg-primary/20 text-primary text-[10px] font-bold px-1.5 py-0.5 rounded">Thành viên</span>
                                    <span class="text-gray-600 text-[10px]">• 2 giờ trước</span>
                                </div>
                                <p class="text-gray-400 text-sm">Bài viết rất hay và sâu sắc. Mình cũng đang cố gắng duy trì thói quen đọc sách mỗi ngày.</p>
                                <div class="flex gap-4 mt-2 text-[10px] text-gray-500 font-bold">
                                    <button class="hover:text-white"><i class="fa-regular fa-thumbs-up mr-1"></i> 12</button>
                                    <button class="hover:text-white">Trả lời</button>
                                </div>
                            </div>
                        </div>
                        <div class="flex gap-4">
                            <img src="https://ui-avatars.com/api/?name=Lan+Anh" class="size-10 rounded-full">
                            <div>
                                <div class="flex items-center gap-2 mb-1">
                                    <h4 class="font-bold text-white text-sm">Lan Anh</h4>
                                    <span class="text-gray-600 text-[10px]">• 5 giờ trước</span>
                                </div>
                                <p class="text-gray-400 text-sm">Nội dung thực tế, dễ áp dụng. Cảm ơn tác giả!</p>
                                <div class="flex gap-4 mt-2 text-[10px] text-gray-500 font-bold">
                                    <button class="hover:text-white"><i class="fa-regular fa-thumbs-up mr-1"></i> 5</button>
                                    <button class="hover:text-white">Trả lời</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <button class="w-full text-center text-primary text-xs font-bold mt-6 hover:underline">Xem thêm bình luận khác</button>
                </div>
            </div>

            <div class="lg:col-span-4 space-y-8">

                <div class="bg-[#1c2720]/30 border-l-2 border-primary p-6">
                    <h3 class="font-bold text-white mb-4 flex items-center gap-2 text-sm uppercase">
                        <i class="fa-solid fa-list-ul text-primary"></i> Mục lục
                    </h3>
                    <ul class="space-y-3 text-xs text-gray-400">
                        <li><a href="#" class="hover:text-primary transition-colors">• Sự chuyển dịch không thể tránh khỏi</a></li>
                        <li><a href="#" class="hover:text-primary transition-colors">• Sách giấy vẫn giữ vị thế độc tôn</a></li>
                        <li><a href="#" class="hover:text-primary transition-colors">• Kết hợp công nghệ để đọc hiệu quả hơn</a></li>
                        <li><a href="#" class="hover:text-primary transition-colors">• Kết luận</a></li>
                    </ul>
                </div>

                <?php if ($suggestedBook): ?>
                    <div class="bg-[#1c2720] rounded-2xl p-5 border border-[#2d4035] relative overflow-hidden">
                        <div class="flex gap-4 relative z-10">
                            <img src="<?= e($suggestedBook['image']) ?>" class="w-20 h-28 object-cover rounded shadow-lg shrink-0">
                            <div>
                                <span class="text-[10px] text-red-500 font-bold uppercase mb-1 block">Sách được nhắc đến</span>
                                <h4 class="font-bold text-white text-sm line-clamp-2 mb-1">
                                    <a href="index.php?page=product-detail&id=<?= e($suggestedBook['id']) ?>"><?= e($suggestedBook['title']) ?></a>
                                </h4>
                                <p class="text-primary font-bold text-sm mb-3"><?= number_format($suggestedBook['price']) ?>đ</p>
                                <a href="index.php?page=product-detail&id=<?= e($suggestedBook['id']) ?>" class="bg-primary text-[#051a12] text-[10px] font-bold px-3 py-1.5 rounded-full hover:bg-white transition-colors inline-block">
                                    Mua Ngay
                                </a>
                            </div>
                        </div>
                        <div class="absolute -right-4 -bottom-4 text-gray-800 opacity-20 text-9xl">
                            <i class="fa-solid fa-book"></i>
                        </div>
                    </div>
                <?php endif; ?>

                <div>
                    <h3 class="font-bold text-white mb-4 border-l-4 border-primary pl-3">Bài viết nổi bật</h3>
                    <div class="space-y-4">
                        <?php foreach ($popularPosts as $idx => $pop): ?>
                            <div class="flex gap-4 group cursor-pointer">
                                <div class="size-8 rounded bg-[#1c2720] flex items-center justify-center text-gray-500 font-bold text-sm shrink-0 group-hover:bg-primary group-hover:text-black transition-colors">
                                    <?= e($idx + 1) ?>
                                </div>
                                <div>
                                    <h4 class="text-sm font-bold text-gray-300 group-hover:text-primary transition-colors line-clamp-2 mb-1">
                                        <a href="index.php?page=blog-detail&id=<?= e($pop['id']) ?>"><?= e($pop['title']) ?></a>
                                    </h4>
                                    <span class="text-[10px] text-gray-500"><?= number_format($pop['views']) ?> lượt xem</span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="bg-[#143326] rounded-2xl p-6 text-center border border-[#1f4234]">
                    <div class="size-10 bg-[#1c2720] rounded-full flex items-center justify-center mx-auto text-primary mb-3">
                        <i class="fa-regular fa-envelope"></i>
                    </div>
                    <h3 class="font-bold text-white text-sm mb-2">Đừng bỏ lỡ bài viết mới</h3>
                    <p class="text-xs text-gray-400 mb-4">Nhận thông báo về sách mới và phong cách sống mỗi tuần.</p>
                    <input type="email" placeholder="Email của bạn..." class="w-full bg-[#0b2419] border border-[#2d4035] rounded-lg px-3 py-2 text-xs text-white mb-2 focus:border-primary focus:outline-none">
                    <button class="w-full bg-primary text-[#051a12] font-bold text-xs py-2 rounded-lg hover:bg-white transition-colors">
                        Đăng ký ngay
                    </button>
                </div>

            </div>
        </div>

        <?php if (!empty($relatedPosts)): ?>
            <div class="mt-16 border-t border-[#1f4234] pt-8">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-xl font-bold text-white">Bài viết liên quan</h3>
                    <a href="index.php?page=blog" class="text-primary text-xs font-bold hover:underline">Xem tất cả <i class="fa-solid fa-arrow-right"></i></a>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <?php foreach ($relatedPosts as $rel): ?>
                        <a href="index.php?page=blog-detail&id=<?= e($rel['id']) ?>" class="group block bg-[#0b2419] rounded-2xl overflow-hidden border border-[#1f4234] hover:border-primary/50 transition-all">
                            <div class="aspect-video overflow-hidden">
                                <img src="<?= e($rel['thumbnail']) ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            </div>
                            <div class="p-4">
                                <span class="text-[10px] text-gray-500 block mb-2"><?= date('d/m/Y', strtotime($rel['created_at'])) ?> • <?= e($rel['category']) ?></span>
                                <h4 class="font-bold text-white text-sm line-clamp-2 group-hover:text-primary transition-colors"><?= e($rel['title']) ?></h4>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

    </main>
</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>