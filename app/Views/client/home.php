<?php require_once __DIR__ . '/../layout/header.php'; ?>

<main class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-12">
    <section class="container mx-auto px-4 py-6">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            <div class="lg:col-span-2 relative rounded-2xl overflow-hidden h-[300px] md:h-[400px] group">
                <?php if ($mainBanner): ?>
                    <img src="<?= e($mainBanner['image']) ?>" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">

                    <div class="absolute inset-0 bg-gradient-to-r from-black/80 via-black/20 to-transparent flex flex-col justify-center p-8 md:p-12">
                        <span class="inline-block bg-primary text-[#051a12] px-3 py-1 rounded-full text-xs font-bold mb-4 w-fit">
                            KHUYẾN MÃI HÈ
                        </span>
                        <h2 class="text-3xl md:text-5xl font-bold text-white mb-4 leading-tight max-w-lg">
                            <?= e($mainBanner['title']) ?>
                        </h2>
                        <p class="text-gray-300 mb-8 max-w-md text-sm md:text-base">
                            Giảm giá lên đến 50% cho tất cả các đầu sách văn học và kỹ năng sống.
                        </p>
                        <a href="<?= e($mainBanner['link']) ?>" class="bg-primary text-[#051a12] px-6 py-3 rounded-xl font-bold hover:bg-white transition-colors w-fit flex items-center gap-2">
                            Mua Ngay <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    </div>
                <?php endif; ?>
            </div>

            <div class="flex flex-col gap-4 md:gap-6 lg:h-[400px]">

                <div class="flex-1 min-h-[170px] relative rounded-2xl overflow-hidden bg-[#143326] group">
                    <?php if ($subBannerTop): ?>
                        <div class="absolute inset-0 p-6 z-10 flex flex-col justify-center">
                            <h3 class="text-lg md:text-xl font-bold text-white mb-2 drop-shadow-md leading-snug"><?= e($subBannerTop['title']) ?></h3>
                            <p class="text-gray-200 text-xs mb-3 drop-shadow-sm">Áp dụng cho mọi đơn hàng toàn quốc.</p>
                            <a href="<?= e($subBannerTop['link']) ?>" class="text-primary text-sm font-bold hover:underline">Chi tiết <i class="fa-solid fa-arrow-right ml-1"></i></a>
                        </div>

                        <img src="<?= e($subBannerTop['image']) ?>"
                            class="absolute inset-0 w-full h-full object-cover opacity-50 group-hover:scale-105 transition-transform duration-700">
                    <?php endif; ?>
                </div>

                <div class="flex-1 min-h-[170px] relative rounded-2xl overflow-hidden bg-[#143326] group">
                    <?php if ($subBannerBottom): ?>
                        <div class="absolute inset-0 p-6 z-10 flex flex-col justify-center">
                            <h3 class="text-lg md:text-xl font-bold text-white mb-2 drop-shadow-md leading-snug"><?= e($subBannerBottom['title']) ?></h3>
                            <p class="text-gray-200 text-xs mb-3 drop-shadow-sm">Mua 3 tặng 1 sách thiếu nhi.</p>
                            <a href="<?= e($subBannerBottom['link']) ?>" class="text-primary text-sm font-bold hover:underline">Xem ngay <i class="fa-solid fa-arrow-right ml-1"></i></a>
                        </div>

                        <img src="<?= e($subBannerBottom['image']) ?>"
                            class="absolute inset-0 w-full h-full object-cover opacity-50 group-hover:scale-105 transition-transform duration-700">
                    <?php endif; ?>
                </div>

            </div>

        </div>
    </section>

    <section>
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-bold">Danh Mục Nổi Bật</h2>
            <a href="index.php?page=category" class="text-sm font-medium text-gray-500 dark:text-gray-400 hover:text-primary flex items-center gap-1">
                Xem tất cả <i class="fa-solid fa-chevron-right text-xs"></i>
            </a>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
            <?php foreach ($categories as $cat): ?>
                <a class="group flex flex-col items-center gap-3 p-4 rounded-2xl bg-white dark:bg-surface-dark hover:bg-primary/10 dark:hover:bg-primary/10 transition-colors border border-transparent hover:border-primary/20"
                    href="index.php?page=category&id=<?= e($cat['id']) ?>">

                    <div class="size-16 rounded-full bg-<?= e($cat['color']) ?>-100 dark:bg-<?= e($cat['color']) ?>-900/30 text-<?= e($cat['color']) ?>-600 dark:text-<?= e($cat['color']) ?>-400 flex items-center justify-center group-hover:scale-110 transition-transform">
                        <i class="<?= e($cat['icon']) ?> text-2xl"></i>
                    </div>
                    <span class="font-medium text-center"><?= e($cat['name']) ?></span>
                </a>
            <?php endforeach; ?>
        </div>
    </section>

    <section>
        <div class="flex items-center justify-between mb-6">
            <div class="flex items-center gap-3">
                <div class="size-8 rounded-full bg-red-500 flex items-center justify-center text-white">
                    <i class="fa-solid fa-fire text-sm"></i>
                </div>
                <h2 class="text-2xl font-bold">Sách Bán Chạy</h2>
            </div>
            <div class="flex gap-2">
                <button class="size-10 rounded-full border border-gray-200 dark:border-gray-700 hover:bg-gray-100 dark:hover:bg-surface-dark flex items-center justify-center">
                    <i class="fa-solid fa-chevron-left text-sm"></i>
                </button>
                <button class="size-10 rounded-full border border-gray-200 dark:border-gray-700 hover:bg-gray-100 dark:hover:bg-surface-dark flex items-center justify-center">
                    <i class="fa-solid fa-chevron-right text-sm"></i>
                </button>
            </div>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-6">
            <?php if (!empty($bestSellers)): ?>
                <?php foreach ($bestSellers as $book): ?>
                    <?php
                    // Xử lý logic hiển thị giá
                    $currentPrice = isset($book['price']) ? (float)$book['price'] : 0;
                    $oldPrice = isset($book['original_price']) ? (float)$book['original_price'] : (isset($book['old_price']) ? (float)$book['old_price'] : 0);
                    $discountPercent = 0;

                    if ($oldPrice > $currentPrice) {
                        $discountPercent = round((($oldPrice - $currentPrice) / $oldPrice) * 100);
                    }
                    ?>

                    <a href="index.php?page=product-detail&id=<?= e($book['id']) ?>" class="group relative flex flex-col gap-3">

                        <div class="relative aspect-[2/3] w-full overflow-hidden rounded-xl bg-gray-200 dark:bg-surface-dark shadow-sm">

                            <?php if ($discountPercent > 0): ?>
                                <div class="absolute top-2 left-2 z-10 bg-red-500 text-white text-xs font-bold px-2 py-1 rounded-md">
                                    -<?= e($discountPercent) ?>%
                                </div>
                            <?php endif; ?>

                            <img class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-105"
                                src="<?= htmlspecialchars($book['image']) ?>"
                                alt="<?= htmlspecialchars($book['title']) ?>"
                                onerror="this.src='path/to/default-image.jpg'" />

                            <button onclick="addToCart(event, <?= e($book['id']) ?>)"
                                class="absolute bottom-3 right-3 z-10 size-10 rounded-full bg-primary text-background-dark shadow-lg translate-y-14 opacity-0 group-hover:translate-y-0 group-hover:opacity-100 transition-all duration-300 flex items-center justify-center hover:bg-white hover:text-primary">
                                <i class="fa-solid fa-cart-plus"></i>
                            </button>
                        </div>

                        <div class="flex flex-col gap-1">
                            <h3 class="font-bold text-base leading-tight group-hover:text-primary transition-colors line-clamp-2 min-h-[40px]">
                                <?= htmlspecialchars($book['title']) ?>
                            </h3>

                            <p class="text-xs text-gray-500 truncate"><?= htmlspecialchars($book['author'] ?? 'Đang cập nhật') ?></p>

                            <div class="flex items-baseline gap-2 mt-1">
                                <span class="text-lg font-bold text-primary">
                                    <?= number_format($currentPrice, 0, ',', '.') ?> đ
                                </span>

                                <?php if ($discountPercent > 0): ?>
                                    <span class="text-xs text-gray-500 line-through">
                                        <?= number_format($oldPrice, 0, ',', '.') ?> đ
                                    </span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </a>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="col-span-full text-center text-gray-500 py-8">Chưa có dữ liệu sách bán chạy.</p>
            <?php endif; ?>
        </div>
    </section>

    <section class="grid grid-cols-1 lg:grid-cols-2 gap-8 mt-8">

        <div class="bg-surface-light dark:bg-surface-dark rounded-xl p-6 border border-gray-100 dark:border-transparent">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-xl font-bold flex items-center gap-2">
                    <i class="fa-solid fa-boxes-stacked text-purple-500"></i>
                    Combo Siêu Hời
                </h2>
                <a class="text-primary text-sm font-bold" href="#">Xem hết</a>
            </div>

            <div class="flex flex-col gap-4">
                <?php if (!empty($combos)): ?>
                    <?php foreach ($combos as $book): ?>
                        <?php
                        // Tính % giảm giá
                        $original = isset($book['original_price']) ? (float)$book['original_price'] : (isset($book['old_price']) ? (float)$book['old_price'] : 0);
                        $discount = 0;
                        if ($original > (float)$book['price']) {
                            $discount = round((($original - (float)$book['price']) / $original) * 100);
                        }
                        ?>
                        <a href="index.php?page=product-detail&id=<?= e($book['id']) ?>" class="flex gap-4 p-3 rounded-lg hover:bg-gray-50 dark:hover:bg-[#28392f] transition-colors cursor-pointer group">

                            <div class="w-24 h-24 shrink-0 rounded-lg bg-gray-200 overflow-hidden">
                                <img class="w-full h-full object-cover transition-transform group-hover:scale-105"
                                    src="<?= htmlspecialchars($book['image']) ?>"
                                    alt="<?= htmlspecialchars($book['title']) ?>"
                                    onerror="this.src='https://via.placeholder.com/150'" />
                            </div>

                            <div class="flex flex-col justify-center gap-1">
                                <h4 class="font-bold text-base line-clamp-1 group-hover:text-primary transition-colors">
                                    <?= htmlspecialchars($book['title']) ?>
                                </h4>
                                <p class="text-sm text-gray-500 line-clamp-1">
                                    <?= e($book['author'] ?? $book['author_name'] ?? '') ?>
                                </p>
                                <div class="flex items-center gap-2 mt-1">
                                    <span class="text-primary font-bold">
                                        <?= number_format($book['price'], 0, ',', '.') ?>đ
                                    </span>
                                    <?php if ($discount > 0): ?>
                                        <span class="bg-red-500/10 text-red-500 text-[10px] font-bold px-2 py-0.5 rounded-full">
                                            -<?= e($discount) ?>%
                                        </span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </a>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="text-gray-500 text-sm">Đang cập nhật...</p>
                <?php endif; ?>
            </div>
        </div>

        <div class="bg-surface-light dark:bg-surface-dark rounded-xl p-6 border border-gray-100 dark:border-transparent">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-xl font-bold flex items-center gap-2">
                    <i class="fa-solid fa-wand-magic-sparkles text-blue-500"></i>
                    Sách Mới Phát Hành
                </h2>
                <a class="text-primary text-sm font-bold" href="#">Xem hết</a>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <?php if (!empty($newBooks)): ?>
                    <?php foreach (array_slice($newBooks, 0, 2) as $book): ?>
                        <a href="index.php?page=product-detail&id=<?= e($book['id']) ?>" class="relative group cursor-pointer block">
                            <div class="aspect-[2/3] w-full rounded-lg overflow-hidden bg-gray-100 dark:bg-gray-800">
                                <img class="w-full h-full object-cover transition-transform group-hover:scale-105"
                                    src="<?= htmlspecialchars($book['image']) ?>"
                                    alt="<?= htmlspecialchars($book['title']) ?>"
                                    onerror="this.src='https://via.placeholder.com/150'" />
                            </div>
                            <h4 class="font-bold text-sm mt-2 truncate group-hover:text-primary transition-colors">
                                <?= htmlspecialchars($book['title']) ?>
                            </h4>
                            <p class="text-primary text-sm font-bold">
                                <?= number_format($book['price'], 0, ',', '.') ?>đ
                            </p>

                            <button onclick="addToCart(event, <?= e($book['id']) ?>)" class="absolute top-2 right-2 size-8 rounded-full bg-primary text-[#051a12] flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity shadow-lg hover:bg-white hover:text-primary">
                                <i class="fa-solid fa-plus"></i>
                            </button>
                        </a>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="text-gray-500 text-sm col-span-2">Đang cập nhật sách mới...</p>
                <?php endif; ?>
            </div>
        </div>

    </section>
    <section class="mt-12">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-bold">Blog & Góc Review</h2>
            <a class="text-sm font-medium text-gray-500 dark:text-gray-400 hover:text-primary flex items-center gap-1" href="index.php?page=blog">
                Đọc thêm <i class="fa-solid fa-arrow-right text-xs"></i>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <?php if (!empty($latestPosts)): ?>
                <?php foreach ($latestPosts as $post): ?>
                    <article class="flex flex-col gap-3 group cursor-pointer h-full">

                        <a href="index.php?page=blog-detail&id=<?= e($post['id']) ?>" class="block h-full">

                            <div class="rounded-xl overflow-hidden aspect-video relative bg-gray-200 dark:bg-gray-800">
                                <?php
                                // Kiểm tra xem ảnh là Link online hay File upload cục bộ
                                $imgSrc = $post['thumbnail'];
                                if (empty($imgSrc)) {
                                    $imgSrc = 'https://via.placeholder.com/800x450?text=No+Image'; // Ảnh mặc định
                                }
                                ?>
                                <img class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
                                    src="<?= htmlspecialchars($imgSrc) ?>"
                                    alt="<?= htmlspecialchars($post['title']) ?>"
                                    onerror="this.src='https://via.placeholder.com/800x450?text=Error'" />

                                <div class="absolute inset-0 bg-black/20 group-hover:bg-transparent transition-colors"></div>
                            </div>

                            <div class="mt-3 flex flex-col gap-1">
                                <span class="text-primary text-xs font-bold uppercase tracking-wider">
                                    <?= htmlspecialchars($post['category']) ?>
                                </span>

                                <h3 class="text-lg font-bold mt-1 group-hover:text-primary transition-colors line-clamp-2">
                                    <?= htmlspecialchars($post['title']) ?>
                                </h3>

                                <p class="text-sm text-gray-500 mt-2 line-clamp-2">
                                    <?= htmlspecialchars($post['excerpt']) ?>
                                </p>

                                <p class="text-xs text-gray-400 mt-2">
                                    <i class="fa-regular fa-clock mr-1"></i> <?= date('d/m/Y', strtotime($post['created_at'])) ?>
                                </p>
                            </div>
                        </a>
                    </article>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-span-3 text-center py-8 text-gray-500">
                    <p>Chưa có bài viết nào mới.</p>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <section class="bg-[#1c2720] rounded-2xl p-8 md:p-12 relative overflow-hidden">
        <div class="absolute top-0 right-0 -mr-16 -mt-16 w-64 h-64 rounded-full bg-primary/20 blur-3xl pointer-events-none"></div>
        <div class="absolute bottom-0 left-0 -ml-16 -mb-16 w-64 h-64 rounded-full bg-blue-500/10 blur-3xl pointer-events-none"></div>

        <div class="relative z-10 max-w-2xl mx-auto text-center">
            <div class="size-16 bg-[#28392f] rounded-full flex items-center justify-center mx-auto mb-6 text-primary">
                <i class="fa-solid fa-envelope-open-text text-3xl"></i>
            </div>
            <h2 class="text-3xl font-bold text-white mb-4">Đăng ký nhận tin</h2>
            <p class="text-[#9db9a8] mb-8">Nhận thông báo về sách mới, sự kiện ký tặng và mã giảm giá độc quyền mỗi tuần.</p>

            <form id="newsletter-form" class="flex flex-col sm:flex-row gap-3">
                <input id="newsletter-email" required class="flex-1 px-6 py-3 rounded-full bg-[#28392f] border-none text-white focus:ring-2 focus:ring-primary placeholder-[#6b7280]" placeholder="Nhập email của bạn" type="email" />

                <button id="btn-subscribe" type="button" onclick="submitNewsletter()" class="bg-primary text-background-dark font-bold px-8 py-3 rounded-full hover:bg-white hover:text-black transition-all flex items-center justify-center gap-2">
                    <span>Đăng Ký</span>
                    <i id="loading-icon" class="fa-solid fa-circle-notch fa-spin hidden"></i>
                </button>
            </form>

            <p id="newsletter-message" class="mt-4 text-sm font-bold hidden"></p>
        </div>
    </section>

    <script>
        function submitNewsletter() {
            const emailInput = document.getElementById('newsletter-email');
            const email = emailInput.value;
            const btn = document.getElementById('btn-subscribe');
            const loading = document.getElementById('loading-icon');
            const msg = document.getElementById('newsletter-message');

            // Validate client-side
            if (!email || !email.includes('@')) {
                alert('Vui lòng nhập email hợp lệ!');
                return;
            }

            // Hiệu ứng Loading
            btn.disabled = true;
            btn.classList.add('opacity-75');
            loading.classList.remove('hidden');
            msg.classList.add('hidden');

            // Gửi Ajax
            const formData = new FormData();
            formData.append('email', email);

            fetch('index.php?page=subscribe-newsletter', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    // Tắt loading
                    btn.disabled = false;
                    btn.classList.remove('opacity-75');
                    loading.classList.add('hidden');

                    // Hiển thị thông báo
                    msg.classList.remove('hidden');
                    if (data.status === 'success') {
                        msg.className = "mt-4 text-sm font-bold text-primary"; // Màu xanh
                        msg.innerText = data.message;
                        emailInput.value = ''; // Xóa ô nhập
                    } else {
                        msg.className = "mt-4 text-sm font-bold text-red-500"; // Màu đỏ
                        msg.innerText = data.message;
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    btn.disabled = false;
                    loading.classList.add('hidden');
                    alert('Có lỗi xảy ra, vui lòng thử lại sau.');
                });
        }
    </script>
</main>
<script>
    function addToCart(event, bookId) {
        // 1. Chặn sự kiện click lan ra thẻ cha (thẻ <a>)
        event.preventDefault();
        event.stopPropagation();

        // 2. Gửi yêu cầu đến Server
        fetch('index.php?page=ajax-add-to-cart', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'book_id=' + bookId + '&quantity=1'
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success' || data.status === true) {
                    // A. Hiển thị thông báo thành công (Toast)
                    showToast('Thành công!', data.message || 'Đã thêm sách vào giỏ hàng.');

                    // B. Cập nhật số lượng trên icon giỏ hàng ở Header (nếu có id="cart-count")
                    if (document.getElementById('cart-count')) {
                        document.getElementById('cart-count').innerText = data.total_items;
                    }
                } else {
                    alert(data.message || 'Có lỗi xảy ra');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Có lỗi xảy ra, vui lòng thử lại.');
            });
    }

    // Hàm hiển thị thông báo đẹp (Toast Tailwind) - Bạn có thể copy hàm này dùng chung
    function showToast(title, message) {
        // Tạo thẻ div thông báo
        const toast = document.createElement('div');
        toast.className = 'fixed top-4 right-4 bg-[#0b2419] border border-[#1f4234] text-white px-6 py-4 rounded-xl shadow-2xl z-50 flex items-center gap-4 transition-all duration-500 translate-x-full opacity-0';
        toast.innerHTML = `
            <div class="size-8 rounded-full bg-primary/20 text-primary flex items-center justify-center shrink-0">
                <i class="fa-solid fa-check"></i>
            </div>
            <div>
                <h4 class="font-bold text-sm">${title}</h4>
                <p class="text-xs text-gray-400">${message}</p>
            </div>
        `;

        document.body.appendChild(toast);

        // Hiệu ứng trượt vào
        setTimeout(() => {
            toast.classList.remove('translate-x-full', 'opacity-0');
        }, 100);

        // Tự biến mất sau 3 giây
        setTimeout(() => {
            toast.classList.add('translate-x-full', 'opacity-0');
            setTimeout(() => {
                toast.remove();
            }, 500);
        }, 3000);
    }
</script>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>