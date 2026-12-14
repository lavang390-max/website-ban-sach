<!DOCTYPE html>
<html class="dark" lang="vi">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Quản lý Nội dung - Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <script src="https://cdn.tailwindcss.com?plugins=forms"></script>
    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary": "#13ec6d",
                        "bg-dark": "#051a12",
                        "card-dark": "#0b2419",
                        "input-dark": "#143326",
                        "border-dark": "#1f4234"
                    },
                    fontFamily: {
                        "display": ["Be Vietnam Pro", "sans-serif"]
                    },
                },
            },
        }
    </script>
</head>

<body class="bg-bg-dark text-white font-display flex h-screen overflow-hidden">

    <?php require_once ROOT_PATH . '/app/Views/admin/layout/sidebar.php'; ?>

    <div class="flex-1 min-w-0 flex flex-col h-screen overflow-hidden">

        <?php // require_once ROOT_PATH . '/app/Views/admin/layout/header.php'; 
        ?>

        <main class="flex-1 overflow-y-auto p-4 md:p-8 custom-scrollbar">

            <div class="mb-8">
                <h1 class="text-2xl font-bold mb-1">Quản lý Nội dung</h1>
                <p class="text-sm text-gray-400">Quản lý các banner quảng cáo và chương trình khuyến mãi.</p>
            </div>

            <div class="flex gap-8 border-b border-border-dark mb-6">
                <button id="tab-btn-banner" onclick="switchTab('banner')"
                    class="pb-3 text-sm font-bold border-b-2 text-primary border-primary transition-colors focus:outline-none">
                    Banner Quảng cáo
                </button>
                <button id="tab-btn-promotion" onclick="switchTab('promotion')"
                    class="pb-3 text-sm font-bold border-b-2 text-gray-400 border-transparent hover:text-white transition-colors focus:outline-none">
                    Chương trình Khuyến mãi
                </button>
            </div>

            <div id="tab-content-banner" class="animate-fade-in">

                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-lg font-bold border-l-4 border-primary pl-3">Danh sách Banner</h2>
                    <div class="flex flex-wrap gap-3">
                        <form action="index.php" method="GET" class="relative">
                            <input type="hidden" name="page" value="admin-content">
                            <input type="text" name="keyword" value="<?= isset($_GET['keyword']) ? htmlspecialchars($_GET['keyword']) : '' ?>"
                                placeholder="Tìm kiếm banner..."
                                class="bg-input-dark border border-border-dark rounded-lg pl-4 pr-10 py-2 text-sm text-white focus:outline-none focus:border-primary w-full sm:w-64">
                            <button type="submit" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-white">
                                <i class="fa-solid fa-magnifying-glass"></i>
                            </button>
                        </form>
                        <a href="index.php?page=admin-banner-create" class="bg-primary text-[#051a12] px-4 py-2 rounded-lg font-bold text-sm hover:bg-white transition-colors flex items-center gap-2">
                            <i class="fa-solid fa-plus"></i> Thêm Banner
                        </a>
                    </div>
                </div>

                <div class="bg-card-dark border border-border-dark rounded-xl overflow-x-auto">
                    <table class="w-full min-w-[640px] text-left border-collapse">
                        <thead>
                            <tr class="bg-[#143326] text-gray-400 text-xs uppercase border-b border-border-dark">
                                <th class="px-6 py-4">Hình ảnh</th>
                                <th class="px-6 py-4">Thông tin Banner</th>
                                <th class="px-6 py-4">Liên kết</th>
                                <th class="px-6 py-4">Trạng thái</th>
                                <th class="px-6 py-4 text-center">Hành động</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-border-dark">
                            <?php if (!empty($banners)): ?>
                                <?php foreach ($banners as $banner): ?>
                                    <tr class="hover:bg-input-dark transition-colors">
                                        <td class="px-6 py-4">
                                            <div class="w-24 h-14 rounded overflow-hidden border border-border-dark bg-black/20">
                                                <img src="<?= e($banner['image']) ?>" class="w-full h-full object-cover" onerror="this.src='https://via.placeholder.com/150?text=No+Img'">
                                            </div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <h4 class="font-bold text-white text-sm mb-1"><?= e($banner['title']) ?></h4>
                                            <p class="text-xs text-gray-500">
                                                Vị trí:
                                                <?php
                                                if ($banner['position'] == 'home_slider') echo '<span class="text-blue-400">Slider Chính</span>';
                                                elseif ($banner['position'] == 'sidebar') echo '<span class="text-purple-400">Sidebar</span>';
                                                else echo '<span class="text-orange-400">Popup</span>';
                                                ?>
                                            </p>
                                        </td>
                                        <td class="px-6 py-4">
                                            <a href="<?= e($banner['link']) ?>" target="_blank" class="text-gray-400 text-xs hover:text-primary hover:underline truncate max-w-[150px] block">
                                                <?= e($banner['link']) ?>
                                            </a>
                                        </td>
                                        <td class="px-6 py-4">
                                            <?php if ($banner['status'] == 'active'): ?>
                                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold text-green-500 bg-green-500/10 border border-green-500/20">
                                                    <div class="size-1.5 rounded-full bg-green-500"></div> Hiển thị
                                                </span>
                                            <?php else: ?>
                                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold text-gray-500 bg-gray-500/10 border border-gray-500/20">
                                                    <div class="size-1.5 rounded-full bg-gray-500"></div> Đã ẩn
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            <div class="flex items-center justify-center gap-2">
                                                <a href="index.php?page=admin-banner-edit&id=<?= e($banner['id']) ?>" class="size-8 rounded-lg hover:bg-blue-500/20 text-gray-400 hover:text-blue-500 transition-colors flex items-center justify-center">
                                                    <i class="fa-solid fa-pen-to-square"></i>
                                                </a>
                                                <a href="index.php?page=admin-banner-delete&id=<?= e($banner['id']) ?>" onclick="return confirm('Bạn có chắc muốn xóa banner này?')" class="size-8 rounded-lg hover:bg-red-500/20 text-gray-400 hover:text-red-500 transition-colors flex items-center justify-center">
                                                    <i class="fa-solid fa-trash-can"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" class="px-6 py-8 text-center text-gray-500 italic">Chưa có banner nào.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div id="tab-content-promotion" class="hidden animate-fade-in">

                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-lg font-bold border-l-4 border-primary pl-3">Danh sách Khuyến mãi</h2>
                    <div class="flex flex-wrap gap-3">
                        <form action="index.php" method="GET" class="relative">

                            <input type="hidden" name="page" value="admin-content">

                            <input type="hidden" name="tab" value="promotion">

                            <input type="text" name="keyword"
                                value="<?= isset($_GET['keyword']) ? htmlspecialchars($_GET['keyword']) : '' ?>"
                                placeholder="Tìm mã code, tên CT..."
                                class="bg-input-dark border border-border-dark rounded-lg pl-4 pr-10 py-2 text-sm text-white focus:outline-none focus:border-primary w-full sm:w-64">

                            <button type="submit" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-white">
                                <i class="fa-solid fa-magnifying-glass"></i>
                            </button>
                        </form>
                        <a href="index.php?page=admin-content-promotion-create" class="bg-primary text-[#051a12] px-4 py-2 rounded-lg font-bold text-sm hover:bg-white transition-colors flex items-center gap-2">
                            <i class="fa-solid fa-tags"></i> Thêm Khuyến mãi
                        </a>
                    </div>
                </div>

                <div class="bg-card-dark border border-border-dark rounded-xl overflow-x-auto">
                    <table class="w-full min-w-[640px] text-left border-collapse">
                        <thead>
                            <tr class="bg-[#143326] text-gray-400 text-xs uppercase border-b border-border-dark">
                                <th class="px-6 py-4">Tên chương trình</th>
                                <th class="px-6 py-4">Mã Coupon</th>
                                <th class="px-6 py-4">Thời gian</th>
                                <th class="px-6 py-4">Chi tiết giảm giá</th>
                                <th class="px-6 py-4">Trạng thái</th>
                                <th class="px-6 py-4 text-center">Hành động</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-border-dark">
                            <?php if (!empty($promotions)): ?>
                                <?php foreach ($promotions as $promo): ?>
                                    <tr class="hover:bg-input-dark transition-colors">
                                        <td class="px-6 py-4 font-bold text-white">
                                            <?= e($promo['name']) ?>
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="font-mono bg-orange-500/10 text-orange-500 border border-orange-500/20 px-2 py-1 rounded text-xs font-bold">
                                                <?= e($promo['code']) ?>
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-xs text-gray-400">
                                            <?= date('d/m/y H:i', strtotime($promo['start_date'])) ?> <br>
                                            <span class="text-gray-600">đến</span> <br>
                                            <?= date('d/m/y H:i', strtotime($promo['end_date'])) ?>
                                        </td>
                                        <td class="px-6 py-4 text-xs text-gray-300">
                                            Giảm: <b class="text-white"><?= ($promo['discount_type'] == 'percent') ? $promo['discount_value'] . '%' : number_format($promo['discount_value']) . 'đ' ?></b>
                                            <div class="mt-1 text-[10px] text-gray-500">Min đơn: <?= number_format($promo['min_order_value']) ?>đ</div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <?php
                                            $now = date('Y-m-d H:i:s');
                                            if ($promo['status'] == 'disabled'):
                                            ?>
                                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-gray-500/10 text-gray-500 border border-gray-500/20">Đã tắt</span>
                                            <?php elseif ($promo['end_date'] < $now): ?>
                                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-red-500/10 text-red-500 border border-red-500/20">Hết hạn</span>
                                            <?php else: ?>
                                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-green-500/10 text-green-500 border border-green-500/20">Đang chạy</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            <div class="flex items-center justify-center gap-2">
                                                <a href="index.php?page=admin-content-promotion-edit&id=<?= e($promo['id']) ?>"
                                                    class="size-8 rounded-lg hover:bg-blue-500/20 text-gray-400 hover:text-blue-500 transition-colors flex items-center justify-center">
                                                    <i class="fa-solid fa-pen-to-square"></i>
                                                </a>
                                                <a href="index.php?page=admin-content-promotion-delete&id=<?= e($promo['id']) ?>"
                                                    onclick="return confirm('CẢNH BÁO: Bạn có chắc chắn muốn xóa chương trình khuyến mãi này không?')"
                                                    class="size-8 rounded-lg hover:bg-red-500/20 text-gray-400 hover:text-red-500 transition-colors flex items-center justify-center"
                                                    title="Xóa khuyến mãi">
                                                    <i class="fa-solid fa-trash-can"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="px-6 py-8 text-center text-gray-500 italic">Chưa có chương trình khuyến mãi nào.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </main>
    </div>

    <style>
        .custom-scrollbar::-webkit-scrollbar {
            width: 6px;
        }

        .custom-scrollbar::-webkit-scrollbar-track {
            background: transparent;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb {
            background-color: #1f4234;
            border-radius: 20px;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(5px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fade-in {
            animation: fadeIn 0.3s ease-out forwards;
        }
    </style>

    <script>
        function switchTab(tabName) {
            // 1. Ẩn tất cả nội dung tab
            document.getElementById('tab-content-banner').classList.add('hidden');
            document.getElementById('tab-content-promotion').classList.add('hidden');

            // 2. Hiện tab được chọn
            document.getElementById('tab-content-' + tabName).classList.remove('hidden');

            // 3. Reset style các nút
            const btnBanner = document.getElementById('tab-btn-banner');
            const btnPromo = document.getElementById('tab-btn-promotion');

            const inactiveClass = "text-gray-400 border-transparent hover:text-white";
            const activeClass = "text-primary border-primary";

            // Reset về inactive
            btnBanner.className = "pb-3 text-sm font-bold border-b-2 transition-colors focus:outline-none " + inactiveClass;
            btnPromo.className = "pb-3 text-sm font-bold border-b-2 transition-colors focus:outline-none " + inactiveClass;

            // Active nút được chọn
            const activeBtn = document.getElementById('tab-btn-' + tabName);
            activeBtn.className = "pb-3 text-sm font-bold border-b-2 transition-colors focus:outline-none " + activeClass;
        }

        // Tự động chọn tab khi load trang dựa trên URL ?tab=...
        document.addEventListener("DOMContentLoaded", function() {
            const urlParams = new URLSearchParams(window.location.search);
            const tab = urlParams.get('tab');
            if (tab === 'promotion') {
                switchTab('promotion');
            } else {
                switchTab('banner'); // Mặc định là banner
            }
        });
    </script>
</body>

</html>