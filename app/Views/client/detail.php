<?php require_once __DIR__ . '/../layout/header.php'; ?>

<div class="bg-bg-dark min-h-screen text-white font-display">

    <div class="border-b border-border-dark bg-[#0b2419]">
        <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8 py-4">
            <nav class="flex text-xs font-medium text-gray-400" aria-label="Breadcrumb">
                <ol class="flex items-center space-x-2">
                    <li><a href="index.php" class="hover:text-primary"><i class="fa-solid fa-house mr-1"></i> Trang chủ</a></li>
                    <li><i class="fa-solid fa-chevron-right text-[10px]"></i></li>
                    <li><a href="index.php?page=category" class="hover:text-primary">Danh mục</a></li>
                    <li><i class="fa-solid fa-chevron-right text-[10px]"></i></li>
                    <li class="text-white font-bold"><?= htmlspecialchars($category['name']) ?></li>
                </ol>
            </nav>
        </div>
    </div>

    <main class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8 py-8">

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">

            <aside class="hidden lg:block lg:col-span-3 space-y-6">

                <div class="bg-[#1c2720] rounded-2xl p-5 border border-border-dark">
                    <h3 class="font-bold text-lg mb-4 flex items-center gap-2">
                        <i class="fa-solid fa-layer-group text-primary"></i> Thể Loại
                    </h3>
                    <ul class="space-y-3 text-sm text-gray-400">
                        <?php foreach ($categoriesList as $cat): ?>
                            <?php $isActive = ($cat['id'] == $category['id']); ?>
                            <li>
                                <a href="index.php?page=category-detail&id=<?= e($cat['id']) ?>"
                                    class="flex justify-between items-center group cursor-pointer transition-colors <?= e($isActive ? 'text-primary font-bold' : 'hover:text-white') ?>">
                                    <span><?= e($cat['name']) ?></span>
                                    <span class="<?= e($isActive ? 'bg-primary text-black' : 'bg-black/20 group-hover:bg-primary group-hover:text-black') ?> px-2 py-0.5 rounded-full text-xs transition-colors">
                                        <?= e($cat['book_count']) ?>
                                    </span>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <form id="filterForm" action="index.php" method="GET">
                    <input type="hidden" name="sort" id="sortInput" value="<?= e(isset($_GET['sort']) ? $_GET['sort'] : 'newest') ?>">
                    <input type="hidden" name="page" value="category-detail">
                    <input type="hidden" name="id" value="<?= e($category['id']) ?>">

                    <div class="bg-[#1c2720] rounded-2xl p-5 border border-border-dark mt-6">
                        <h3 class="font-bold text-lg mb-4 flex items-center gap-2">
                            <i class="fa-solid fa-money-bill-wave text-primary"></i> Khoảng Giá
                        </h3>
                        <ul class="space-y-3 text-sm text-gray-400">
                            <?php
                            $priceOpts = [
                                '' => 'Tất cả',
                                'under_50' => 'Dưới 50.000đ',
                                '50_100' => '50.000đ - 100.000đ',
                                '100_200' => '100.000đ - 200.000đ',
                                'above_200' => 'Trên 200.000đ'
                            ];
                            $currentPrice = isset($_GET['price']) ? $_GET['price'] : '';
                            ?>
                            <?php foreach ($priceOpts as $val => $label): ?>
                                <li class="flex items-center gap-2 hover:text-white cursor-pointer">
                                    <input type="radio" name="price" value="<?= e($val) ?>"
                                        <?= e($currentPrice == $val ? 'checked' : '') ?>
                                        onchange="this.form.submit()"
                                        class="bg-transparent border-gray-600 text-primary focus:ring-0 cursor-pointer">
                                    <span><?= e($label) ?></span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>

                    <div class="bg-[#1c2720] rounded-2xl p-5 border border-border-dark mt-6">
                        <h3 class="font-bold text-lg mb-4 flex items-center gap-2">
                            <i class="fa-solid fa-building text-primary"></i> Nhà Xuất Bản
                        </h3>
                        <ul class="space-y-3 text-sm text-gray-400 max-h-60 overflow-y-auto custom-scrollbar pr-2">
                            <?php
                            $currentPub = isset($_GET['publisher']) ? $_GET['publisher'] : '';
                            ?>
                            <li class="flex items-center gap-2 hover:text-white cursor-pointer">
                                <input type="radio" name="publisher" value=""
                                    <?= e($currentPub == '' ? 'checked' : '') ?>
                                    onchange="this.form.submit()"
                                    class="bg-transparent border-gray-600 rounded text-primary focus:ring-0 cursor-pointer">
                                <span>Tất cả</span>
                            </li>
                            <?php foreach ($publishersList as $pub): ?>
                                <li class="flex items-center gap-2 hover:text-white cursor-pointer">
                                    <input type="radio" name="publisher" value="<?= e($pub['id']) ?>"
                                        <?= e($currentPub == $pub['id'] ? 'checked' : '') ?>
                                        onchange="this.form.submit()"
                                        class="bg-transparent border-gray-600 rounded text-primary focus:ring-0 cursor-pointer">
                                    <span><?= e($pub['name']) ?></span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>

                    <div class="bg-[#1c2720] rounded-2xl p-5 border border-border-dark mt-6">
                        <h3 class="font-bold text-lg mb-4 flex items-center gap-2">
                            <i class="fa-solid fa-star text-primary"></i> Đánh Giá
                        </h3>
                        <ul class="space-y-2 text-sm text-gray-400">
                            <?php $currentRating = isset($_GET['rating']) ? $_GET['rating'] : ''; ?>
                            <li class="flex items-center gap-2 hover:text-white cursor-pointer">
                                <input type="radio" name="rating" value="" <?= e($currentRating == '' ? 'checked' : '') ?> onchange="this.form.submit()" class="bg-transparent border-gray-600 text-primary focus:ring-0 cursor-pointer">
                                <span>Tất cả</span>
                            </li>
                            <?php for ($i = 5; $i >= 3; $i--): ?>
                                <li class="flex items-center gap-2 hover:text-white cursor-pointer">
                                    <input type="radio" name="rating" value="<?= e($i) ?>" <?= e($currentRating == $i ? 'checked' : '') ?> onchange="this.form.submit()" class="bg-transparent border-gray-600 text-primary focus:ring-0 cursor-pointer">
                                    <div class="flex text-yellow-400 text-xs">
                                        <?php for ($j = 1; $j <= 5; $j++) echo ($j <= $i) ? '<i class="fa-solid fa-star"></i>' : '<i class="fa-regular fa-star"></i>'; ?>
                                    </div>
                                    <span>từ <?= e($i) ?> sao</span>
                                </li>
                            <?php endfor; ?>
                        </ul>
                    </div>
            </aside>

            <div class="col-span-1 lg:col-span-9">

                <div class="bg-[#1c2720] rounded-2xl p-6 md:p-8 mb-8 border border-border-dark relative overflow-hidden">
                    <div class="relative z-10">
                        <h1 class="text-3xl font-bold mb-2"><?= htmlspecialchars($category['name']) ?></h1>
                        <p class="text-gray-400 text-sm max-w-2xl mb-6">
                            <?= !empty($category['description']) ? htmlspecialchars($category['description']) : 'Khám phá kho tàng tri thức phong phú từ tiểu thuyết kinh điển, truyện ngắn đương đại đến những tác phẩm thơ ca đầy cảm xúc.' ?>
                        </p>

                        <div class="flex items-center gap-4">
                            <span class="text-sm text-gray-400">Sắp xếp:</span>
                            <div class="relative">
                                <select onchange="document.getElementById('sortInput').value=this.value; document.getElementById('filterForm').submit();"
                                    class="bg-[#0b2419] border border-gray-600 text-white text-sm rounded-lg focus:ring-primary focus:border-primary block px-3 py-2 cursor-pointer">
                                    <option value="newest" <?= e((isset($_GET['sort']) && $_GET['sort'] == 'newest') ? 'selected' : '') ?>>Mới nhất</option>
                                    <option value="price_asc" <?= e((isset($_GET['sort']) && $_GET['sort'] == 'price_asc') ? 'selected' : '') ?>>Giá tăng dần</option>
                                    <option value="price_desc" <?= e((isset($_GET['sort']) && $_GET['sort'] == 'price_desc') ? 'selected' : '') ?>>Giá giảm dần</option>
                                    <option value="name_asc" <?= e((isset($_GET['sort']) && $_GET['sort'] == 'name_asc') ? 'selected' : '') ?>>Tên A-Z</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <i class="fa-solid fa-book-open absolute -right-6 -bottom-6 text-[150px] text-white opacity-5 rotate-12"></i>
                </div>

                <?php if (!empty($books)): ?>
                    <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-6">
                        <?php foreach ($books as $book): ?>
                            <?php
                            // 1. XỬ LÝ DỮ LIỆU AN TOÀN (Tránh lỗi Undefined Key)
                            $price = isset($book['price']) ? (float)$book['price'] : 0;
                            $oldPrice = isset($book['old_price']) ? (float)$book['old_price'] : 0;

                            // Tác giả: Ưu tiên 'author_name' (nếu join bảng) hoặc 'author' (nếu có cột)
                            $authorName = 'Đang cập nhật';
                            if (isset($book['author_name'])) {
                                $authorName = $book['author_name'];
                            } elseif (isset($book['author'])) {
                                $authorName = $book['author'];
                            }

                            // 2. Tính toán % giảm giá
                            $percent = 0;
                            if ($oldPrice > $price) {
                                $percent = round((($oldPrice - $price) / $oldPrice) * 100);
                            }
                            ?>

                            <div class="group bg-[#1c2720] rounded-xl p-4 border border-border-dark hover:border-primary/50 transition-all duration-300 hover:-translate-y-1 relative">

                                <?php if ($percent > 0): ?>
                                    <span class="absolute top-2 left-2 bg-red-500 text-white text-[10px] font-bold px-2 py-0.5 rounded-full z-10">
                                        -<?= e($percent) ?>%
                                    </span>
                                <?php endif; ?>

                                <div class="relative aspect-[3/4] mb-4 overflow-hidden rounded-lg bg-[#0b2419]">
                                    <a href="index.php?page=product-detail&id=<?= e($book['id']) ?>">
                                        <?php $imgSrc = !empty($book['image']) ? $book['image'] : 'https://via.placeholder.com/300x400'; ?>
                                        <img src="<?= e($imgSrc) ?>" alt="<?= htmlspecialchars($book['title']) ?>"
                                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                    </a>

                                    <button class="absolute bottom-2 right-2 size-8 bg-primary text-black rounded-full flex items-center justify-center translate-y-12 opacity-0 group-hover:translate-y-0 group-hover:opacity-100 transition-all duration-300 hover:bg-white shadow-lg">
                                        <i class="fa-solid fa-cart-plus"></i>
                                    </button>
                                </div>

                                <div>
                                    <h3 class="font-bold text-white text-sm mb-1 line-clamp-2 min-h-[40px] hover:text-primary transition-colors">
                                        <a href="index.php?page=product-detail&id=<?= e($book['id']) ?>">
                                            <?= htmlspecialchars($book['title']) ?>
                                        </a>
                                    </h3>
                                    <p class="text-xs text-gray-500 mb-2 truncate"><?= htmlspecialchars($authorName) ?></p>

                                    <div class="flex text-yellow-400 text-[10px] mb-2">
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                        <i class="fa-solid fa-star"></i>
                                        <span class="text-gray-500 ml-1">(<?= rand(10, 100) ?>)</span>
                                    </div>

                                    <div class="flex items-center justify-between">
                                        <span class="text-primary font-bold"><?= number_format($price) ?>đ</span>

                                        <?php if ($percent > 0): ?>
                                            <span class="text-xs text-gray-500 line-through"><?= number_format($oldPrice) ?>đ</span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                <?php else: ?>
                    <div class="flex flex-col items-center justify-center py-20 bg-[#1c2720] rounded-2xl border border-dashed border-gray-700">
                        <i class="fa-solid fa-box-open text-6xl text-gray-600 mb-4"></i>
                        <p class="text-gray-400">Chưa có sách nào trong danh mục này.</p>
                        <a href="index.php?page=categories" class="mt-4 text-primary hover:underline">Quay lại danh sách</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <section class="mt-20 rounded-3xl p-10 md:p-16 relative overflow-hidden bg-gradient-to-br from-[#0f2e1b] to-[#051a12] border border-[#1f4234]">

            <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full h-full opacity-30 pointer-events-none bg-[url('https://grainy-gradients.vercel.app/noise.svg')]"></div>

            <div class="relative z-10 text-center max-w-3xl mx-auto">
                <div class="inline-flex items-center justify-center size-16 rounded-full bg-[#1c2720] text-primary mb-6 shadow-lg shadow-primary/20">
                    <i class="fa-solid fa-envelope-open-text text-3xl"></i>
                </div>

                <h2 class="text-3xl md:text-4xl font-bold mb-4">Đăng ký nhận tin</h2>
                <p class="text-gray-400 mb-8">Nhận thông báo về sách mới, sự kiện ký tặng và mã giảm giá độc quyền mỗi tuần.</p>

                <form class="flex flex-col sm:flex-row gap-4 max-w-xl mx-auto">
                    <input type="email" placeholder="Nhập email của bạn" class="flex-1 bg-[#0b2419] border border-gray-600 rounded-full px-6 py-4 text-white placeholder-gray-500 focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-all">
                    <button class="bg-primary text-black font-bold px-8 py-4 rounded-full hover:bg-white transition-all shadow-[0_0_20px_rgba(19,236,109,0.3)] hover:scale-105">
                        Đăng Ký
                    </button>
                </form>
            </div>
        </section>

    </main>
</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>