<?php
// 1. MẢNG MÀU SẮC ĐỘNG (Để giữ giao diện rực rỡ như thiết kế tĩnh)
$bgColors = [
    'bg-purple-900/20',
    'bg-blue-900/20',
    'bg-green-900/20',
    'bg-yellow-900/20',
    'bg-red-900/20',
    'bg-pink-900/20',
];

require_once __DIR__ . '/../layout/header.php';
?>

<div class="bg-bg-dark min-h-screen text-white pb-12 font-display">
    <main class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">

        <div class="space-y-4">
            <nav class="text-sm text-gray-400">
                <a href="index.php" class="hover:text-primary"><i class="fa-solid fa-house"></i> Trang chủ</a>
                <span class="mx-2">/</span>
                <span class="text-white">Sách Mới</span>
            </nav>
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold mb-1">Sách Mới Phát Hành</h1>
                    <p class="text-gray-400 text-sm">Cập nhật những tựa sách mới nhất từ các nhà xuất bản hàng đầu.</p>
                </div>
                <button class="hidden md:flex items-center gap-2 text-primary border border-primary/30 px-4 py-2 rounded-full hover:bg-primary/10 transition-colors text-sm font-medium">
                    <i class="fa-solid fa-rss"></i> Đăng ký nhận thông báo sách mới
                </button>
            </div>
        </div>

        <div class="bg-[#1c2720] p-3 rounded-2xl flex justify-center">
            <form id="filterForm" action="index.php" method="GET" class="w-full max-w-[1200px] bg-[#1c2720] p-4 rounded-2xl flex flex-col lg:flex-row items-center gap-4">

                <input type="hidden" name="page" value="new-arrivals">

                <div class="flex flex-wrap items-center gap-4 flex-1 min-w-0">
                    <div class="text-gray-400 text-sm font-medium whitespace-nowrap flex items-center gap-2">
                        <i class="fa-solid fa-filter text-primary"></i> Bộ lọc:
                    </div>

                    <select name="cate" onchange="this.form.submit()" class="bg-[#2d4035] text-white text-sm border-none rounded-full px-4 py-2 hover:bg-[#3d5246] cursor-pointer focus:ring-1 focus:ring-primary w-full md:w-auto min-w-[140px]">
                        <option value="">Tất cả Thể loại</option>
                        <?php foreach ($categories as $c): ?>
                            <option value="<?= e($c['id']) ?>" <?= e((isset($_GET['cate']) && $_GET['cate'] == $c['id']) ? 'selected' : '') ?>>
                                <?= e($c['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <select name="author" onchange="this.form.submit()" class="bg-[#2d4035] text-white text-sm border-none rounded-full px-4 py-2 hover:bg-[#3d5246] cursor-pointer focus:ring-1 focus:ring-primary w-full md:w-auto min-w-[140px]">
                        <option value="">Tất cả Tác giả</option>
                        <?php foreach ($authors as $a): ?>
                            <option value="<?= e($a['id']) ?>" <?= e((isset($_GET['author']) && $_GET['author'] == $a['id']) ? 'selected' : '') ?>>
                                <?= e($a['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <select name="publisher" onchange="this.form.submit()" class="bg-[#2d4035] text-white text-sm border-none rounded-full px-4 py-2 hover:bg-[#3d5246] cursor-pointer focus:ring-1 focus:ring-primary w-full md:w-auto min-w-[140px]">
                        <option value="">Tất cả NXB</option>
                        <?php foreach ($publishers as $p): ?>
                            <option value="<?= e($p['id']) ?>" <?= e((isset($_GET['publisher']) && $_GET['publisher'] == $p['id']) ? 'selected' : '') ?>>
                                <?= e($p['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <a href="index.php?page=new-arrivals" class="text-red-400 hover:text-red-300 text-sm font-bold whitespace-nowrap ml-2">
                        <i class="fa-solid fa-rotate-left mr-1"></i> Xóa lọc
                    </a>
                </div>

                <div class="flex flex-wrap items-center gap-3 sm:gap-4 justify-between sm:justify-end border-t lg:border-t-0 border-gray-700 pt-3 lg:pt-0">
                    <div class="flex items-center gap-2 text-sm">
                        <span class="text-gray-400 whitespace-nowrap">Sắp xếp:</span>
                        <select name="sort" onchange="this.form.submit()" class="bg-transparent text-white font-bold text-sm border-none focus:ring-0 cursor-pointer">
                            <option value="newest" <?= e((isset($_GET['sort']) && $_GET['sort'] == 'newest') ? 'selected' : '') ?>>Mới nhất</option>
                            <option value="price_asc" <?= e((isset($_GET['sort']) && $_GET['sort'] == 'price_asc') ? 'selected' : '') ?>>Giá thấp đến cao</option>
                            <option value="price_desc" <?= e((isset($_GET['sort']) && $_GET['sort'] == 'price_desc') ? 'selected' : '') ?>>Giá cao đến thấp</option>
                        </select>
                    </div>

                    <div class="flex bg-[#2d4035] rounded-lg p-1">
                        <button type="button" class="p-1.5 bg-primary text-background-dark rounded w-8 flex justify-center"><i class="fa-solid fa-border-all"></i></button>
                        <button type="button" class="p-1.5 text-gray-400 hover:text-white w-8 flex justify-center"><i class="fa-solid fa-list"></i></button>
                    </div>
                </div>
            </form>
        </div>

        <?php if (!empty($books)): ?>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <?php foreach ($books as $index => $book): ?>
                    <?php
                    // 1. Chọn màu nền xoay vòng
                    $bgColor = $bgColors[$index % count($bgColors)];

                    // --- SỬA LỖI Ở ĐÂY: Kiểm tra tồn tại giá cũ ---
                    // Nếu DB có cột old_price thì lấy, không thì mặc định = 0
                    $oldPrice = isset($book['old_price']) ? (float)$book['old_price'] : 0;
                    $price = (float)$book['price'];

                    // 2. Tính toán giảm giá (Chỉ tính khi có giá cũ và giá cũ > giá mới)
                    $percent = 0;
                    if ($oldPrice > $price) {
                        $percent = round((($oldPrice - $price) / $oldPrice) * 100);
                    }

                    // 3. Logic Badge (Nhãn dán)
                    // Kiểm tra ngày tạo để xem sách có mới không
                    $createdDate = isset($book['created_at']) ? $book['created_at'] : 'now';
                    $isNew = (strtotime($createdDate) > strtotime('-30 days'));

                    $badgeText = '';
                    $badgeColorClass = '';

                    if ($isNew) {
                        $badgeText = 'Mới Phát Hành';
                        $badgeColorClass = 'bg-green-500';
                    } elseif ($percent > 0) {
                        $badgeText = 'Đang Giảm Giá';
                        $badgeColorClass = 'bg-red-500';
                    } else {
                        $badgeText = 'Nổi Bật';
                        $badgeColorClass = 'bg-blue-500';
                    }
                    ?>

                    <div class="group cursor-pointer">
                        <div class="<?= e($bgColor) ?> aspect-[3/4] rounded-[2rem] relative p-6 flex items-center justify-center overflow-hidden transition-transform duration-300 hover:-translate-y-2">

                            <span class="absolute top-4 left-4 <?= e($badgeColorClass) ?> text-white text-[10px] font-bold px-2.5 py-1 rounded-full uppercase tracking-wide z-10 shadow-lg">
                                <?= e($badgeText) ?>
                            </span>

                            <a href="index.php?page=product-detail&id=<?= e($book['id']) ?>" class="w-3/4 h-auto block transform transition-transform duration-500 group-hover:scale-105 group-hover:rotate-2">
                                <?php $imgSrc = !empty($book['image']) ? $book['image'] : 'https://via.placeholder.com/300x400?text=No+Image'; ?>
                                <img src="<?= e($imgSrc) ?>" alt="<?= htmlspecialchars($book['title']) ?>" class="w-full h-full object-cover shadow-2xl rounded-md">
                            </a>

                            <?php if ($percent > 0): ?>
                                <span class="absolute bottom-4 right-4 bg-red-600 text-white text-xs font-bold px-2 py-1 rounded-lg shadow-md border border-red-400">
                                    -<?= e($percent) ?>%
                                </span>
                            <?php endif; ?>
                        </div>

                        <div class="mt-4 px-2">
                            <h3 class="font-bold text-lg leading-tight truncate group-hover:text-primary transition-colors">
                                <a href="index.php?page=product-detail&id=<?= e($book['id']) ?>">
                                    <?= htmlspecialchars($book['title']) ?>
                                </a>
                            </h3>
                            <p class="text-sm text-gray-400 mt-1 truncate"><?= htmlspecialchars($book['author']) ?></p>

                            <div class="flex items-center justify-between mt-2">
                                <div class="flex items-baseline gap-2">
                                    <span class="text-primary font-bold text-lg"><?= number_format($price) ?> đ</span>

                                    <?php if ($oldPrice > $price): ?>
                                        <span class="text-xs text-gray-600 line-through"><?= number_format($oldPrice) ?> đ</span>
                                    <?php endif; ?>
                                </div>

                                <div class="flex items-center gap-1 text-yellow-400 text-xs font-bold">
                                    <i class="fa-solid fa-star"></i> <?= e(isset($book['rating']) ? $book['rating'] : '5.0') ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="text-center py-20 bg-[#1c2720] rounded-2xl border border-dashed border-gray-700">
                <p class="text-gray-400 text-lg">Chưa có sách mới nào được cập nhật.</p>
                <a href="index.php" class="inline-block mt-4 text-primary hover:underline">Quay về trang chủ</a>
            </div>
        <?php endif; ?>

        <div class="flex justify-center mt-12">
            <?php if ($total_pages > 1): ?>
                <div class="flex justify-center mt-12">
                    <div class="flex items-center gap-2">

                        <?php
                        // Hàm tạo link giữ nguyên các bộ lọc hiện tại
                        function getPageLink($pageNum)
                        {
                            $params = $_GET; // Lấy tất cả tham số hiện tại (cate, author, sort...)
                            $params['p'] = $pageNum; // Cập nhật số trang
                            return 'index.php?' . http_build_query($params);
                        }
                        ?>

                        <?php if ($page > 1): ?>
                            <a href="<?= e(getPageLink($page - 1)) ?>" class="size-10 rounded-full border border-gray-700 hover:border-primary hover:text-primary flex items-center justify-center transition-colors">
                                <i class="fa-solid fa-chevron-left text-xs"></i>
                            </a>
                        <?php endif; ?>

                        <?php
                        // Hiển thị tối đa 5 trang xung quanh trang hiện tại để đỡ dài
                        $start = max(1, $page - 2);
                        $end = min($total_pages, $page + 2);

                        if ($start > 1) echo '<span class="text-gray-500 px-2">...</span>';
                        ?>

                        <?php for ($i = $start; $i <= $end; $i++): ?>
                            <?php if ($i == $page): ?>
                                <span class="size-10 rounded-full bg-primary text-background-dark font-bold flex items-center justify-center cursor-default">
                                    <?= e($i) ?>
                                </span>
                            <?php else: ?>
                                <a href="<?= e(getPageLink($i)) ?>" class="size-10 rounded-full border border-gray-700 hover:border-primary hover:text-primary flex items-center justify-center transition-colors">
                                    <?= e($i) ?>
                                </a>
                            <?php endif; ?>
                        <?php endfor; ?>

                        <?php
                        if ($end < $total_pages) echo '<span class="text-gray-500 px-2">...</span>';
                        ?>

                        <?php if ($page < $total_pages): ?>
                            <a href="<?= e(getPageLink($page + 1)) ?>" class="size-10 rounded-full border border-gray-700 hover:border-primary hover:text-primary flex items-center justify-center transition-colors">
                                <i class="fa-solid fa-chevron-right text-xs"></i>
                            </a>
                        <?php endif; ?>

                    </div>
                </div>
            <?php endif; ?>
        </div>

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
</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>