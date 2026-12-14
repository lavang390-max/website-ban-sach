<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// XỬ LÝ ĐĂNG XUẤT
if (isset($_GET['logout'])) {
    // 1. Xóa thông tin user khỏi session
    unset($_SESSION['user']);
    session_destroy();

    // 2. QUAN TRỌNG: Chuyển hướng ngay lập tức về trang chủ
    header("Location: index.php");
    exit();
}

// Giả lập đăng nhập (để test)
if (isset($_GET['login'])) {
    $_SESSION['user'] = [
        'name' => 'Nguyễn Văn A',
        'avatar' => 'https://ui-avatars.com/api/?name=Nguyen+Van+A&background=13ec6d&color=102218'
    ];
    // Sau khi login giả lập xong cũng quay về trang chủ cho sạch URL
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html class="dark" lang="vi">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <!-- Xác minh quyền sở hữu web với Google Search Console -->
    <meta name="google-site-verification" content="ImDCS8f4QepFBLCZILoN8v-Ao6c-5lZk88UKFuiMO5I" />
    <title>Nhà Sách Online</title>
    <link href="https://fonts.googleapis.com" rel="preconnect" />
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect" />
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;700;900&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary": "#13ec6d",
                        "background-light": "#f6f8f7",
                        "background-dark": "#102218",
                        "surface-dark": "#1c2720",
                        "surface-light": "#ffffff",
                    },
                    fontFamily: {
                        "display": ["Be Vietnam Pro", "sans-serif"]
                    },
                },
            },
        }
    </script>
    <style>
        /* Chống tràn ngang trên điện thoại (các khối trang trí, hiệu ứng trượt...). "clip" không làm hỏng thanh đầu trang dính (sticky). */
        html, body { max-width: 100%; overflow-x: clip; }
        img, video, iframe { max-width: 100%; }
    </style>
</head>

<body class="bg-background-light dark:bg-background-dark text-[#111814] dark:text-white font-display overflow-x-hidden flex flex-col min-h-screen">
    <header class="sticky top-0 z-50 bg-background-light/95 dark:bg-background-dark/95 backdrop-blur-md border-b border-[#e6e8e7] dark:border-[#28392f]">
        <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8 py-3 md:py-4">
            <!-- Điện thoại: hàng 1 = logo + nút, hàng 2 = ô tìm kiếm rộng hết màn hình. Từ md trở lên: 1 hàng. -->
            <div class="flex flex-wrap md:flex-nowrap items-center justify-between gap-x-3 gap-y-3 md:gap-6">
                <a class="flex items-center gap-3 group shrink-0" href="index.php">
                    <div class="size-10 flex items-center justify-center bg-primary rounded-full text-background-dark transition-transform group-hover:rotate-12">
                        <i class="fa-solid fa-book-open text-xl"></i>
                    </div>
                    <span class="hidden sm:block text-xl font-bold tracking-tight">Nhà Sách Online</span>
                </a>

                <div class="order-last md:order-none basis-full md:basis-auto flex-1 max-w-2xl mx-auto relative group z-50 min-w-0">
                    <div class="flex">
                        <div class="flex-1 min-w-0 flex items-center bg-white/5 border border-white/10 rounded-l-full px-4 md:ml-8 backdrop-blur-md transition-all duration-300 focus-within:bg-black/40 focus-within:border-primary focus-within:ml-0 focus-within:shadow-[0_0_15px_rgba(19,236,109,0.3)]">

                            <div class="hidden group-focus-within:block mr-3 text-primary animate-fadeIn">
                                <i class="fa-solid fa-magnifying-glass"></i>
                            </div>

                            <input type="text"
                                id="search-input"
                                placeholder="Tìm kiếm sách, tác giả, thể loại..."
                                class="w-full bg-transparent border-none text-white focus:ring-0 placeholder-gray-400 py-2.5 text-sm font-medium"
                                autocomplete="off">
                        </div>

                        <button type="button" aria-label="Tìm kiếm" class="bg-white/10 border border-l-0 border-white/10 rounded-r-full px-4 md:px-6 text-gray-300 hover:bg-primary hover:text-[#051a12] hover:border-primary transition-all duration-300 backdrop-blur-md">
                            <i class="fa-solid fa-magnifying-glass"></i>
                        </button>
                    </div>

                    <div id="search-dropdown" class="absolute top-full left-0 right-0 mt-3 bg-[#051a12]/90 backdrop-blur-xl rounded-2xl shadow-[0_20px_50px_rgba(0,0,0,0.5)] border border-white/10 overflow-hidden hidden transition-all duration-300">
                        <div class="px-5 py-3 border-b border-white/5 text-xs font-bold text-gray-500 uppercase tracking-wider">
                            Gợi ý tìm kiếm
                        </div>

                        <ul id="search-list" class="max-h-[400px] overflow-y-auto custom-scrollbar">
                        </ul>

                        <div id="search-loading" class="text-center py-6 hidden text-gray-400">
                            <i class="fa-solid fa-circle-notch fa-spin text-primary text-xl mb-2"></i>
                            <p class="text-xs">Đang tìm kiếm...</p>
                        </div>
                    </div>
                </div>

                <style>
                    /* Hiệu ứng hiện dần */
                    @keyframes fadeIn {
                        from {
                            opacity: 0;
                            transform: translateX(-5px);
                        }

                        to {
                            opacity: 1;
                            transform: translateX(0);
                        }
                    }

                    .animate-fadeIn {
                        animation: fadeIn 0.3s ease-out forwards;
                    }

                    /* Scrollbar đẹp cho dropdown */
                    .custom-scrollbar::-webkit-scrollbar {
                        width: 4px;
                    }

                    .custom-scrollbar::-webkit-scrollbar-track {
                        background: rgba(255, 255, 255, 0.02);
                    }

                    .custom-scrollbar::-webkit-scrollbar-thumb {
                        background-color: #1f4234;
                        border-radius: 20px;
                    }

                    .custom-scrollbar::-webkit-scrollbar-thumb:hover {
                        background-color: #13ec6d;
                    }
                </style>

                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        const searchInput = document.getElementById('search-input');
                        const searchDropdown = document.getElementById('search-dropdown');
                        const searchList = document.getElementById('search-list');
                        const loading = document.getElementById('search-loading');
                        let timeout = null;

                        function highlightKeyword(text, keyword) {
                            if (!text) return '';
                            const regex = new RegExp(`(${keyword})`, 'gi');
                            return text.replace(regex, '<span class="text-primary font-bold border-b border-primary/30 pb-0.5">$1</span>');
                        }

                        searchInput.addEventListener('input', function() {
                            const keyword = this.value.trim();
                            clearTimeout(timeout);

                            if (keyword.length === 0) {
                                searchDropdown.classList.add('hidden');
                                return;
                            }

                            searchDropdown.classList.remove('hidden');
                            searchList.innerHTML = '';
                            loading.classList.remove('hidden');

                            timeout = setTimeout(() => {
                                fetch(`index.php?page=search-ajax&q=${encodeURIComponent(keyword)}`)
                                    .then(response => response.json())
                                    .then(res => {
                                        loading.classList.add('hidden');
                                        if (res.status && res.data.length > 0) {
                                            let html = '';
                                            res.data.forEach(book => {
                                                let img = book.image ? book.image : 'https://via.placeholder.com/50';
                                                // Giao diện từng dòng kết quả (Transparent hover)
                                                html += `
                                <li class="border-b border-white/5 last:border-0">
                                    <a href="index.php?page=product-detail&id=${book.id}" class="flex items-center gap-4 px-5 py-3 hover:bg-white/5 transition-all duration-200 group">
                                        <div class="relative w-10 h-14 shrink-0 overflow-hidden rounded shadow-sm group-hover:shadow-primary/50 transition-shadow">
                                            <img src="${img}" class="w-full h-full object-cover">
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <div class="text-gray-200 text-sm font-bold truncate group-hover:text-white transition-colors">
                                                ${highlightKeyword(book.title, keyword)}
                                            </div>
                                            <div class="text-xs text-gray-500 mt-0.5 group-hover:text-gray-400">
                                                ${highlightKeyword(book.author, keyword)}
                                            </div>
                                        </div>
                                        <div class="text-primary text-sm font-bold whitespace-nowrap bg-primary/10 px-2 py-1 rounded-lg group-hover:bg-primary group-hover:text-black transition-all">
                                            ${parseInt(book.price).toLocaleString()}đ
                                        </div>
                                    </a>
                                </li>
                            `;
                                            });
                                            searchList.innerHTML = html;
                                        } else {
                                            searchList.innerHTML = `
                            <li class="px-4 py-8 text-center flex flex-col items-center gap-2">
                                <i class="fa-solid fa-box-open text-2xl text-gray-600"></i>
                                <span class="text-gray-500 text-sm">Không tìm thấy kết quả nào cho "<span class="text-white">${keyword}</span>"</span>
                            </li>`;
                                        }
                                    })
                                    .catch(err => {
                                        console.error(err);
                                        loading.classList.add('hidden');
                                    });
                            }, 300);
                        });

                        document.addEventListener('click', function(e) {
                            if (!searchInput.contains(e.target) && !searchDropdown.contains(e.target)) {
                                searchDropdown.classList.add('hidden');
                            }
                        });

                        searchInput.addEventListener('focus', function() {
                            if (this.value.trim().length > 0) {
                                searchDropdown.classList.remove('hidden');
                            }
                        });
                    });
                </script>
                <div class="flex items-center gap-2 sm:gap-4 shrink-0">
                    <nav class="hidden lg:flex items-center gap-6 text-sm font-bold mr-2">
                        <a class="hover:text-primary transition-colors" href="index.php?page=category">Danh mục</a>
                        <a class="hover:text-primary transition-colors" href="index.php?page=new-arrivals">Sách</a>
                        <a class="hover:text-primary transition-colors" href="index.php?page=author">Tác giả</a>
                        <a class="hover:text-primary transition-colors" href="index.php?page=blog">Blog</a>
                    </nav>

                    <a href="index.php?page=cart" class="relative p-2 text-gray-400 hover:text-white transition-colors">
                        <i class="fa-solid fa-cart-shopping text-xl"></i>

                        <?php
                        $totalQty = 0;
                        if (isset($_SESSION['cart']) && is_array($_SESSION['cart'])) {
                            foreach ($_SESSION['cart'] as $c) {
                                if (is_array($c) && isset($c['qty'])) {
                                    $totalQty += (int)$c['qty'];
                                }
                            }
                        }
                        ?>
                        <span id="cart-count" class="absolute -top-1 -right-1 bg-primary text-[#051a12] text-[10px] font-bold size-4 rounded-full flex items-center justify-center">
                            <?= e($totalQty) ?>
                        </span>
                    </a>

                    <div class="flex items-center gap-2 sm:gap-4">

                        <?php if (isset($_SESSION['user'])): ?>
                            <!-- tabindex: bấm (chạm) vào avatar trên điện thoại cũng mở được menu -->
                            <div class="flex items-center gap-3 group relative cursor-pointer" tabindex="0">

                                <?php
                                $avatarSrc = '';
                                // 1. Kiểm tra xem trong Session có lưu avatar và file đó có tồn tại trên server không
                                if (!empty($_SESSION['user']['avatar']) && file_exists($_SESSION['user']['avatar'])) {
                                    $avatarSrc = $_SESSION['user']['avatar'];
                                } else {
                                    // 2. Nếu không có ảnh -> Dùng API tạo ảnh từ tên
                                    // name: Tên user
                                    // background: 13ec6d (Màu xanh neon chủ đạo của web bạn)
                                    // color: 051a12 (Màu chữ đen nền)
                                    $userName = urlencode($_SESSION['user']['name']);
                                    $avatarSrc = "https://ui-avatars.com/api/?name={$userName}&background=13ec6d&color=051a12&font-size=0.5&bold=true";
                                }
                                ?>
                                <div class="text-right hidden md:block">
                                    <p class="text-sm font-bold text-white leading-none mb-1"><?= isset($_SESSION['user']['name']) ? htmlspecialchars($_SESSION['user']['name']) : '' ?></p>
                                    <p class="text-[10px] text-gray-400 uppercase tracking-wider"><?= e((isset($_SESSION['user']['role']) && $_SESSION['user']['role'] == 'admin') ? 'Quản trị viên' : 'Thành viên') ?></p>
                                </div>

                                <div class="size-10 rounded-full border-2 border-[#13ec6d] p-0.5 overflow-hidden">
                                    <img src="<?= e($avatarSrc) ?>" alt="User Avatar" class="w-full h-full rounded-full object-cover">
                                </div>

                                <div class="absolute right-0 top-full mt-2 w-48 bg-[#0b2419] border border-[#1f4234] rounded-xl shadow-xl opacity-0 invisible group-hover:opacity-100 group-hover:visible group-focus-within:opacity-100 group-focus-within:visible transition-all z-50 overflow-hidden">
                                    <?php if ($_SESSION['user']['role'] == 'admin'): ?>
                                        <a href="index.php?page=admin-dashboard" class="block px-4 py-3 text-sm text-gray-300 hover:bg-[#143326] hover:text-primary transition-colors">
                                            <i class="fa-solid fa-gauge-high mr-2"></i> Trang quản trị
                                        </a>
                                    <?php endif; ?>

                                    <a href="index.php?page=profile" class="block px-4 py-3 text-sm text-gray-300 hover:bg-[#143326] hover:text-primary transition-colors">
                                        <i class="fa-solid fa-user mr-2"></i> Hồ sơ cá nhân
                                    </a>
                                    <a href="index.php?page=my-orders" class="block px-4 py-3 text-sm text-gray-300 hover:bg-[#143326] hover:text-primary transition-colors">
                                        <i class="fa-solid fa-receipt mr-2"></i> Đơn mua
                                    </a>

                                    <div class="border-t border-[#1f4234]"></div>

                                    <a href="index.php?page=logout" class="block px-4 py-3 text-sm text-red-500 hover:bg-red-500/10 transition-colors">
                                        <i class="fa-solid fa-right-from-bracket mr-2"></i> Đăng xuất
                                    </a>
                                </div>

                            </div>
                        <?php else: ?>
                            <a href="index.php?page=login" class="text-sm text-gray-300 hover:text-[#13ec6d] font-bold whitespace-nowrap">Đăng nhập</a>
                            <a href="index.php?page=register" class="hidden sm:inline-block whitespace-nowrap px-5 py-2.5 bg-[#13ec6d] text-[#051a12] text-sm font-bold rounded-full hover:bg-white hover:scale-105 transition-all shadow-[0_0_15px_rgba(19,236,109,0.4)]">
                                Đăng ký
                            </a>
                        <?php endif; ?>

                    </div>
                    <button type="button" id="mobile-menu-btn" aria-label="Mở menu" aria-expanded="false" aria-controls="mobile-menu"
                        class="lg:hidden size-10 flex items-center justify-center rounded-full bg-white dark:bg-[#28392f] hover:text-primary transition-colors">
                        <i class="fa-solid fa-bars"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- MENU ĐIỆN THOẠI / MÁY TÍNH BẢNG (dưới 1024px) -->
        <nav id="mobile-menu" class="hidden lg:hidden border-t border-[#e6e8e7] dark:border-[#28392f] bg-background-light dark:bg-background-dark max-h-[calc(100vh-8rem)] overflow-y-auto">
            <div class="max-w-[1440px] mx-auto px-4 sm:px-6 py-3 grid grid-cols-2 gap-2 text-sm font-bold">
                <a class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-white/5 hover:text-primary" href="index.php?page=category"><i class="fa-solid fa-layer-group w-4 text-primary"></i> Danh mục</a>
                <a class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-white/5 hover:text-primary" href="index.php?page=new-arrivals"><i class="fa-solid fa-book w-4 text-primary"></i> Sách</a>
                <a class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-white/5 hover:text-primary" href="index.php?page=author"><i class="fa-solid fa-feather w-4 text-primary"></i> Tác giả</a>
                <a class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-white/5 hover:text-primary" href="index.php?page=blog"><i class="fa-solid fa-newspaper w-4 text-primary"></i> Blog</a>
                <div class="col-span-2 border-t border-[#28392f] my-1"></div>
                <?php if (isset($_SESSION['user'])): ?>
                    <?php if (($_SESSION['user']['role'] ?? '') == 'admin'): ?>
                        <a class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-white/5 hover:text-primary" href="index.php?page=admin-dashboard"><i class="fa-solid fa-gauge-high w-4 text-primary"></i> Trang quản trị</a>
                    <?php endif; ?>
                    <a class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-white/5 hover:text-primary" href="index.php?page=profile"><i class="fa-solid fa-user w-4 text-primary"></i> Hồ sơ cá nhân</a>
                    <a class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-white/5 hover:text-primary" href="index.php?page=my-orders"><i class="fa-solid fa-receipt w-4 text-primary"></i> Đơn mua</a>
                    <a class="flex items-center gap-3 px-4 py-3 rounded-xl text-red-500 hover:bg-red-500/10" href="index.php?page=logout"><i class="fa-solid fa-right-from-bracket w-4"></i> Đăng xuất</a>
                <?php else: ?>
                    <a class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-white/5 hover:text-primary" href="index.php?page=login"><i class="fa-solid fa-right-to-bracket w-4 text-primary"></i> Đăng nhập</a>
                    <a class="flex items-center justify-center gap-2 px-4 py-3 rounded-xl bg-primary text-[#051a12]" href="index.php?page=register"><i class="fa-solid fa-user-plus"></i> Đăng ký</a>
                <?php endif; ?>
            </div>
        </nav>
        <script>
            (function () {
                const btn = document.getElementById('mobile-menu-btn');
                const menu = document.getElementById('mobile-menu');
                if (!btn || !menu) return;
                btn.addEventListener('click', function () {
                    const open = menu.classList.toggle('hidden') === false;
                    btn.setAttribute('aria-expanded', open ? 'true' : 'false');
                    btn.innerHTML = open ? '<i class="fa-solid fa-xmark"></i>' : '<i class="fa-solid fa-bars"></i>';
                });
            })();
        </script>
    </header>