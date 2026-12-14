<?php require_once __DIR__ . '/../layout/header.php'; ?>

<div class="bg-bg-dark min-h-screen text-white pb-12 font-display">
    <main class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">

        <nav class="text-xs text-gray-400 font-medium">
            <a href="index.php" class="hover:text-primary">Trang chủ</a>
            <span class="mx-2">/</span>
            <a href="index.php?page=category" class="hover:text-primary">Danh mục</a>
            <span class="mx-2">/</span>
            <a href="index.php?page=category-detail&id=<?= e($book['category_id']) ?>" class="hover:text-primary"><?= e(isset($book['category_name']) ? $book['category_name'] : 'Sách') ?></a>
            <span class="mx-2">/</span>
            <span class="text-white"><?= htmlspecialchars($book['title']) ?></span>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <div class="lg:col-span-4">
                <div class="aspect-[3/4] rounded-2xl overflow-hidden relative group border border-[#28392f]">
                    <?php
                    $imgSrc = !empty($book['image']) ? $book['image'] : 'https://via.placeholder.com/400x600?text=No+Image';

                    // Tính % giảm giá
                    $percent = 0;
                    if (isset($book['old_price']) && $book['old_price'] > $book['price']) {
                        $percent = round((($book['old_price'] - $book['price']) / $book['old_price']) * 100);
                    }
                    ?>
                    <img src="<?= e($imgSrc) ?>" class="w-full h-full object-cover">

                    <?php if ($percent > 0): ?>
                        <span class="absolute top-4 right-4 bg-red-500 text-white text-xs font-bold px-2 py-1 rounded">-<?= e($percent) ?>%</span>
                    <?php endif; ?>
                </div>
            </div>

            <div class="lg:col-span-8 flex flex-col justify-between">
                <div>
                    <h1 class="text-3xl md:text-4xl font-bold mb-2"><?= htmlspecialchars($book['title']) ?></h1>

                    <div class="flex items-center gap-4 text-sm mb-6">
                        <span class="text-gray-400">Tác giả: <span class="text-primary font-bold"><?= e(!empty($book['author_name']) ? $book['author_name'] : 'Đang cập nhật') ?></span></span>
                        <div class="flex items-center gap-1 text-yellow-400">
                            <span class="font-bold"><?= e(isset($book['rating']) ? $book['rating'] : '5.0') ?></span>
                            <div class="flex text-xs"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></div>
                            <span class="text-gray-500 ml-1">(<?= rand(10, 100) ?> đánh giá)</span>
                        </div>
                    </div>

                    <div class="bg-[#1c2720] p-6 rounded-2xl border border-[#28392f] mb-6">
                        <div class="flex items-end gap-3 mb-4">
                            <span class="text-4xl font-bold text-primary"><?= number_format($book['price']) ?> đ</span>
                            <?php if ($percent > 0): ?>
                                <span class="text-lg text-gray-500 line-through mb-1"><?= number_format($book['old_price']) ?> đ</span>
                            <?php endif; ?>
                        </div>

                        <p class="text-gray-300 text-sm leading-relaxed mb-6">
                            <?= e(mb_substr(strip_tags($book['description']), 0, 250)) ?>...
                        </p>

                        <div class="grid grid-cols-2 gap-y-2 text-sm text-gray-400">
                            <div class="flex justify-between pr-4 border-r border-gray-700">
                                <span>Nhà xuất bản</span>
                                <span class="text-white font-medium text-right"><?= e(!empty($book['publisher_name']) ? $book['publisher_name'] : 'Đang cập nhật') ?></span>
                            </div>
                            <div class="flex justify-between pl-4">
                                <span>Năm xuất bản</span>
                                <span class="text-white font-medium text-right"><?= e(!empty($book['publish_year']) ? $book['publish_year'] : '2024') ?></span>
                            </div>
                            <div class="flex justify-between pr-4 border-r border-gray-700">
                                <span>Hình thức</span>
                                <span class="text-white font-medium text-right">Bìa mềm</span>
                            </div>
                            <div class="flex justify-between pl-4">
                                <span>Số trang</span>
                                <span class="text-white font-medium text-right"><?= rand(200, 500) ?></span>
                            </div>
                        </div>
                    </div>
                </div>

                <?php 
                    $bookStock = max(0, (int)($book['stock_quantity'] ?? 0));
                    $isBookOutOfStock = ($bookStock <= 0);
                ?>

                <?php if ($isBookOutOfStock): ?>
                    <div class="bg-red-500/10 border border-red-500/20 text-red-400 p-4 rounded-xl flex items-center gap-3">
                        <i class="fa-solid fa-circle-exclamation text-lg"></i>
                        <div>
                            <p class="font-bold text-sm">Sản phẩm hiện đang tạm hết hàng</p>
                            <p class="text-xs text-gray-400 mt-0.5">Quý khách vui lòng quay lại sau hoặc tham khảo các đầu sách tương tự bên dưới.</p>
                        </div>
                    </div>
                <?php else: ?>
                    <form id="addToCartForm" action="index.php?page=cart-add-ajax" method="POST" class="flex gap-4" onsubmit="addToCartAjax(event)">
                        <input type="hidden" name="product_id" value="<?= e($book['id']) ?>">

                        <div class="flex items-center bg-[#1c2720] rounded-xl border border-[#28392f] h-12">
                            <button type="button" onclick="decreaseQty()" class="px-4 text-gray-400 hover:text-white transition-colors"><i class="fa-solid fa-minus text-xs"></i></button>
                            <input type="number" id="qtyInput" name="quantity" value="1" min="1" max="<?= e($bookStock) ?>" onchange="validateQtyInput(this)" class="w-12 bg-transparent border-none text-center font-bold text-white p-0 focus:ring-0">
                            <button type="button" onclick="increaseQty()" class="px-4 text-gray-400 hover:text-white transition-colors"><i class="fa-solid fa-plus text-xs"></i></button>
                        </div>

                        <button type="submit" class="flex-1 bg-transparent border border-primary text-primary font-bold rounded-xl h-12 hover:bg-primary hover:text-[#051a12] transition-colors flex items-center justify-center gap-2 cursor-pointer">
                            <i class="fa-solid fa-cart-plus"></i> Thêm vào giỏ
                        </button>

                        <button type="button" onclick="buyNow(event)" class="flex-1 bg-primary text-[#051a12] font-bold rounded-xl h-12 hover:bg-white transition-colors shadow-[0_0_15px_rgba(19,236,109,0.4)] flex items-center justify-center cursor-pointer">
                            Mua ngay
                        </button>
                    </form>
                    <p class="text-[11px] text-gray-400 mt-2">
                        <i class="fa-solid fa-box-archive text-primary mr-1"></i> Tồn kho sẵn có: <span class="text-primary font-bold"><?= e($bookStock) ?></span> cuốn
                    </p>
                <?php endif; ?>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 mt-12">

            <div class="lg:col-span-8 space-y-8">
                <div class="bg-[#1c2720] rounded-2xl p-6 md:p-8 border border-[#28392f]">
                    <h3 class="text-lg font-bold mb-4 flex items-center gap-2 text-primary">
                        <i class="fa-solid fa-file-lines"></i> Giới thiệu sách
                    </h3>
                    <div class="text-gray-300 text-sm leading-relaxed space-y-4">
                        <p class="font-bold text-white"><?= htmlspecialchars($book['title']) ?></p>
                        <div class="content-description">
                            <?= e($book['description']) ?>
                        </div>
                    </div>
                </div>

                <div class="bg-[#1c2720] rounded-2xl p-6 md:p-8 border border-[#28392f]">
                    <h3 class="text-lg font-bold mb-6 flex items-center gap-2 text-primary">
                        <i class="fa-solid fa-comments"></i> Đánh giá từ khách hàng
                    </h3>

                    <div class="flex flex-col md:flex-row items-center gap-8 mb-8 pb-8 border-b border-gray-700">
                        <div class="text-center min-w-[150px]">
                            <span class="text-5xl font-bold text-white"><?= e($reviewStats['average']) ?></span>
                            <div class="flex justify-center text-yellow-400 text-sm my-2">
                                <?php
                                // Logic vẽ sao tổng quan (Ví dụ 4.5 sao)
                                $avg = $reviewStats['average'];
                                for ($i = 1; $i <= 5; $i++) {
                                    if ($i <= $avg) {
                                        echo '<i class="fa-solid fa-star"></i>'; // Sao đầy
                                    } elseif ($i - 0.5 <= $avg) {
                                        echo '<i class="fa-solid fa-star-half-stroke"></i>'; // Sao rưỡi
                                    } else {
                                        echo '<i class="fa-regular fa-star text-gray-600"></i>'; // Sao rỗng
                                    }
                                }
                                ?>
                            </div>
                            <span class="text-xs text-gray-500"><?= e($reviewStats['total']) ?> nhận xét</span>
                        </div>

                        <div class="flex-1 space-y-2 w-full">
                            <?php foreach ([5, 4, 3, 2, 1] as $star): ?>
                                <?php
                                $percent = $reviewStats['percentages'][$star];
                                $count = $reviewStats['breakdown'][$star];
                                ?>
                                <div class="flex items-center gap-2 text-xs text-gray-400">
                                    <span class="w-8 text-right"><?= e($star) ?> <i class="fa-solid fa-star text-[10px]"></i></span>
                                    <div class="flex-1 h-1.5 bg-gray-700 rounded-full overflow-hidden">
                                        <div class="h-full bg-primary" style="width: <?= e($percent) ?>%"></div>
                                    </div>
                                    <span class="w-8"><?= e($percent) ?>%</span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="space-y-6 max-h-[500px] overflow-y-auto pr-2 custom-scrollbar">
                        <?php if (!empty($reviews)): ?>
                            <?php foreach ($reviews as $review): ?>
                                <div class="flex gap-4 border-b border-gray-700/50 pb-6 last:border-0 last:pb-0">
                                    <div class="size-10 rounded-full bg-primary/20 text-primary font-bold flex items-center justify-center shrink-0 overflow-hidden">
                                        <?php if (!empty($review['avatar'])): ?>
                                            <img src="<?= e($review['avatar']) ?>" class="w-full h-full object-cover">
                                        <?php else: ?>
                                            <img src="https://ui-avatars.com/api/?name=<?= urlencode($review['user_name']) ?>&background=13ec6d&color=051a12" class="w-full h-full object-cover">
                                        <?php endif; ?>
                                    </div>

                                    <div>
                                        <div class="flex items-center gap-2 mb-1">
                                            <span class="font-bold text-sm text-white"><?= htmlspecialchars($review['user_name']) ?></span>
                                            <div class="flex text-yellow-400 text-[10px]">
                                                <?php for ($i = 0; $i < $review['rating']; $i++) echo '<i class="fa-solid fa-star"></i>'; ?>
                                                <?php for ($i = $review['rating']; $i < 5; $i++) echo '<i class="fa-regular fa-star text-gray-600"></i>'; ?>
                                            </div>
                                        </div>

                                        <p class="text-xs text-gray-500 mb-2">
                                            <?= date('d/m/Y H:i', strtotime($review['created_at'])) ?>
                                            <?php if (isset($review['is_purchased']) && $review['is_purchased']): ?>
                                                <span class="ml-2 text-primary bg-primary/10 px-1.5 py-0.5 rounded text-[10px]">Đã mua hàng</span>
                                            <?php endif; ?>
                                        </p>

                                        <p class="text-sm text-gray-300 leading-relaxed">
                                            <?= nl2br(htmlspecialchars($review['comment'])) ?>
                                        </p>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="text-center py-8">
                                <div class="text-gray-600 text-4xl mb-3"><i class="fa-regular fa-comment-dots"></i></div>
                                <p class="text-gray-500 text-sm">Chưa có đánh giá nào cho sản phẩm này.</p>
                                <p class="text-gray-600 text-xs mt-1">Hãy là người đầu tiên đánh giá sau khi mua hàng!</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-4 space-y-6">
                <div class="bg-[#1c2720] rounded-2xl p-6 border border-[#28392f]">
                    <h3 class="font-bold mb-4">Sách cùng tác giả</h3>
                    <div class="space-y-4">
                        <?php if (!empty($same_author_books)): ?>
                            <?php foreach ($same_author_books as $sab): ?>
                                <a href="index.php?page=product-detail&id=<?= e($sab['id']) ?>" class="flex gap-3 group cursor-pointer">
                                    <?php $sabImg = !empty($sab['image']) ? $sab['image'] : 'https://via.placeholder.com/100x150'; ?>
                                    <img src="<?= e($sabImg) ?>" class="w-12 h-16 object-cover rounded shadow-sm">
                                    <div>
                                        <h4 class="font-bold text-sm group-hover:text-primary transition-colors line-clamp-2"><?= htmlspecialchars($sab['title']) ?></h4>
                                        <p class="text-xs text-gray-500 mt-1"><?= e($sab['author_name'] ?? 'Tác giả') ?></p>
                                        <p class="text-primary font-bold text-sm mt-1"><?= number_format($sab['price']) ?> đ</p>
                                    </div>
                                </a>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p class="text-gray-500 text-xs">Không có sách khác cùng tác giả.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="pt-8 border-t border-gray-800 mt-8">
            <h2 class="text-xl font-bold mb-6">Có thể bạn sẽ thích</h2>
            <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
                <?php if (!empty($related_books)): ?>
                    <?php foreach ($related_books as $rel): ?>
                        <a href="index.php?page=product-detail&id=<?= e($rel['id']) ?>" class="group relative flex flex-col gap-3 cursor-pointer">
                            <div class="relative aspect-[2/3] w-full overflow-hidden rounded-xl bg-[#1c2720] shadow-sm">
                                <?php $relImg = !empty($rel['image']) ? $rel['image'] : 'https://via.placeholder.com/300x400'; ?>
                                <img class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-105" src="<?= e($relImg) ?>" />
                            </div>
                            <div class="flex flex-col gap-1">
                                <h3 class="font-bold text-sm leading-tight group-hover:text-primary transition-colors line-clamp-2"><?= htmlspecialchars($rel['title']) ?></h3>
                                <p class="text-xs text-gray-500"><?= e($rel['author_name'] ?? 'Tác giả') ?></p>
                                <div class="flex items-baseline gap-2 mt-1">
                                    <span class="text-sm font-bold text-primary"><?= number_format($rel['price']) ?> đ</span>
                                    <?php if (isset($rel['old_price']) && $rel['old_price'] > $rel['price']): ?>
                                        <span class="text-xs text-gray-500 line-through"><?= number_format($rel['old_price']) ?> đ</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </a>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="text-gray-500 col-span-5 text-center">Chưa có sản phẩm tương tự.</p>
                <?php endif; ?>
            </div>
        </div>

    </main>
</div>

<script>
    const maxBookStock = <?= isset($bookStock) ? (int)$bookStock : 999 ?>;

    function increaseQty() {
        var input = document.getElementById('qtyInput');
        var val = parseInt(input.value) || 1;
        if (val >= maxBookStock) {
            alert('Sản phẩm chỉ còn ' + maxBookStock + ' cuốn trong kho!');
            return;
        }
        input.value = val + 1;
    }

    function decreaseQty() {
        var input = document.getElementById('qtyInput');
        var val = parseInt(input.value) || 1;
        if (val > 1) {
            input.value = val - 1;
        }
    }

    function validateQtyInput(input) {
        var val = parseInt(input.value) || 1;
        if (val < 1) val = 1;
        if (val > maxBookStock) {
            val = maxBookStock;
            alert('Số lượng đã được tự điều chỉnh về tối đa trong kho (' + maxBookStock + ' cuốn)!');
        }
        input.value = val;
    }

    function buyNow(event) {
        event.preventDefault();
        const form = document.getElementById('addToCartForm');
        if (!form) return;

        const formData = new FormData(form);
        formData.append('buy_now', '1');

        fetch('index.php?page=cart-add-ajax', {
            method: 'POST',
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            if (data.status) {
                // Chuyển hướng thẳng sang trang Thanh toán với sản phẩm này đã được chọn
                window.location.href = 'index.php?page=checkout';
            } else {
                alert(data.message || 'Lỗi khi đặt hàng');
            }
        })
        .catch(err => {
            console.error('Lỗi mua ngay:', err);
            window.location.href = 'index.php?page=cart';
        });
    }
</script>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>