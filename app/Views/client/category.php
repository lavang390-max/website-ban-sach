<?php
// 1. CẤU HÌNH MAPPING MÀU SẮC & ICON CHO DANH MỤC
// (Để code tự động gán màu vào class Tailwind: bg-{color}-900/30)
$styles = [
    ['color' => 'purple', 'icon' => 'fa-solid fa-book-open'],
    ['color' => 'blue',   'icon' => 'fa-solid fa-chart-line'],
    ['color' => 'green',  'icon' => 'fa-solid fa-leaf'],
    ['color' => 'yellow', 'icon' => 'fa-solid fa-lightbulb'],
    ['color' => 'red',    'icon' => 'fa-solid fa-heart'],
    ['color' => 'pink',   'icon' => 'fa-solid fa-music'],
    ['color' => 'indigo', 'icon' => 'fa-solid fa-layer-group'],
    ['color' => 'cyan',   'icon' => 'fa-solid fa-flask'],
];

// 2. DỮ LIỆU TĨNH CHO "BỘ SƯU TẬP NỔI BẬT" (Giữ nguyên giao diện của bạn)
$collections = [
    [
        'title' => 'Best Seller 2024',
        'desc' => 'Những cuốn sách được săn đón nhiều nhất trong năm.',
        'bg' => 'bg-blue-600',
        'icon' => 'fa-solid fa-trophy',
        'btn' => 'Xem ngay'
    ],
    [
        'title' => 'Sống Xanh',
        'desc' => 'Tuyển tập sách về môi trường và lối sống bền vững.',
        'bg' => 'bg-green-600',
        'icon' => 'fa-solid fa-seedling',
        'btn' => 'Khám phá'
    ],
    [
        'title' => 'Sách Mới Tháng 12',
        'desc' => 'Cập nhật những tựa sách nóng hổi vừa ra lò.',
        'bg' => 'bg-orange-600',
        'icon' => 'fa-solid fa-fire',
        'btn' => 'Mua ngay'
    ]
];

require_once __DIR__ . '/../layout/header.php';
?>

<div class="bg-background-dark min-h-screen text-white">
    <main class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-16">

        <div class="space-y-4">
            <nav class="flex text-sm text-gray-400 mb-4" aria-label="Breadcrumb">
                <ol class="flex items-center space-x-2">
                    <li><a href="index.php" class="hover:text-primary"><i class="fa-solid fa-house"></i> Trang chủ</a></li>
                    <li><span class="text-gray-600">/</span></li>
                    <li class="text-white">Danh Mục Sách</li>
                </ol>
            </nav>
            <h1 class="text-4xl font-bold tracking-tight">Khám Phá Thế Giới Sách</h1>
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <p class="text-gray-400 max-w-2xl text-lg">Hơn 20.000 đầu sách thuộc nhiều thể loại đa dạng, từ văn học kinh điển đến sách kỹ năng, giáo dục và giải trí.</p>


            </div>
        </div>

        <section class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <?php if (!empty($categories)): ?>
                <?php foreach ($categories as $index => $cat): ?>
                    <?php
                    // Logic xoay vòng màu sắc & icon
                    $style = $styles[$index % count($styles)];
                    $color = $style['color'];
                    $icon  = $style['icon'];

                    // Xử lý mô tả (nếu DB không có thì dùng text mẫu)
                    $desc = !empty($cat['description']) ? $cat['description'] : "Tuyển tập những cuốn sách hay nhất thuộc chủ đề " . mb_strtolower($cat['name']);
                    ?>

                    <a href="index.php?page=category-detail&id=<?= e($cat['id']) ?>" class="group relative bg-[#1c2720] rounded-2xl p-6 border border-transparent hover:border-gray-600 transition-all duration-300 hover:-translate-y-1">
                        <div class="flex items-start justify-between mb-4">
                            <div class="size-12 rounded-xl bg-<?= e($color) ?>-900/30 text-<?= e($color) ?>-400 flex items-center justify-center group-hover:scale-110 transition-transform">
                                <i class="<?= e($icon) ?> text-2xl"></i>
                            </div>
                            <i class="fa-solid fa-arrow-right text-gray-600 group-hover:text-primary -rotate-45 group-hover:rotate-0 transition-all"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold mb-2 group-hover:text-primary transition-colors"><?= e($cat['name']) ?></h3>
                            <p class="text-gray-400 text-sm mb-4 line-clamp-2 h-10"><?= e($desc) ?></p>
                            <span class="text-xs font-bold text-gray-500 bg-black/20 px-3 py-1 rounded-full"><?= number_format($cat['book_count']) ?> cuốn</span>
                        </div>
                    </a>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-span-4 text-center py-10 text-gray-500">
                    <p>Hiện chưa có danh mục nào được cập nhật.</p>
                </div>
            <?php endif; ?>
        </section>

        <section class="space-y-8">
            <h2 class="text-2xl font-bold">Bộ Sưu Tập Nổi Bật</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <?php foreach ($collections as $col): ?>
                    <div class="<?= e($col['bg']) ?> rounded-2xl p-8 relative overflow-hidden group cursor-pointer">
                        <div class="absolute -bottom-4 -right-4 text-white opacity-10 rotate-12 group-hover:scale-110 transition-transform duration-500">
                            <i class="<?= e($col['icon']) ?> text-[150px]"></i>
                        </div>

                        <div class="relative z-10 h-full flex flex-col justify-between items-start space-y-6">
                            <div>
                                <h3 class="text-2xl font-bold mb-2"><?= e($col['title']) ?></h3>
                                <p class="text-white/80"><?= e($col['desc']) ?></p>
                            </div>
                            <button class="bg-white/20 hover:bg-white hover:text-black text-white font-bold py-2 px-6 rounded-full backdrop-blur-sm transition-all text-sm">
                                <?= e($col['btn']) ?>
                            </button>
                        </div>
                    </div>
                <?php endforeach; ?>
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
</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>