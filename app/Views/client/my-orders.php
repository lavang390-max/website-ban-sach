<!DOCTYPE html>
<html class="dark" lang="vi">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Lịch sử đơn hàng - BookStore</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary": "#13ec6d",
                        "bg-dark": "#051a12",
                        "card-dark": "#0b2419",
                        "border-dark": "#1f4234",
                        "input-dark": "#143326"
                    },
                    fontFamily: {
                        "display": ["Be Vietnam Pro", "sans-serif"]
                    },
                },
            },
        }
    </script>
</head>

<body class="bg-bg-dark text-white font-display">

    <?php require_once ROOT_PATH . '/app/Views/layout/header.php'; ?>

    <div class="container mx-auto px-4 py-8">
        <div class="flex flex-col sm:flex-row justify-between sm:items-end gap-4 mb-6 md:mb-8">
            <div>
                <h1 class="text-2xl md:text-3xl font-bold mb-1">Lịch sử đơn hàng</h1>
                <p class="text-gray-400 text-sm">Xem và quản lý các đơn hàng bạn đã mua tại BookStore VN.</p>
            </div>
            <div class="flex gap-6 sm:gap-8 sm:text-right">
                <div>
                    <p class="text-[10px] text-gray-500 uppercase font-bold tracking-wider mb-1">TỔNG CHI TIÊU</p>
                    <div class="text-primary font-bold text-xl"><i class="fa-solid fa-wallet mr-1"></i> <?= number_format($stats['total_spent'], 0, ',', '.') ?> đ</div>
                </div>
                <div>
                    <p class="text-[10px] text-gray-500 uppercase font-bold tracking-wider mb-1">SỐ ĐƠN HÀNG</p>
                    <div class="text-white font-bold text-xl"><i class="fa-solid fa-bag-shopping mr-1"></i> <?= e($stats['total_count']) ?> đơn</div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">

            <div class="lg:col-span-1 space-y-6">

                <div class="bg-card-dark border border-border-dark rounded-2xl p-6 text-center hidden lg:block">
                    <div class="relative w-24 h-24 mx-auto mb-4 group">
                        <?php
                        $avatarSrc = !empty($user['avatar']) ? $user['avatar'] : "https://ui-avatars.com/api/?name=" . urlencode($user['name']) . "&background=13ec6d&color=051a12";
                        ?>
                        <img src="<?= e($avatarSrc) ?>" class="w-full h-full rounded-full object-cover border-2 border-primary p-1">

                        <label for="avatar-upload" class="absolute bottom-0 right-0 bg-[#2b2b2b] text-white p-2 rounded-full cursor-pointer hover:bg-primary hover:text-black transition-colors shadow-lg">
                            <i class="fa-solid fa-camera text-xs"></i>
                        </label>
                    </div>
                    <h2 class="text-xl font-bold mb-1"><?= e($user['name']) ?></h2>
                    <p class="text-gray-500 text-xs mb-4"><?= e($user['email']) ?></p>
                    <p class="text-primary text-xs font-bold cursor-pointer hover:underline">Thay đổi ảnh đại diện</p>
                </div>

                <nav class="bg-card-dark border border-border-dark rounded-2xl overflow-hidden">
                    <a href="index.php?page=profile" class="flex items-center gap-3 px-6 py-4 text-gray-400 hover:bg-[#143326] hover:text-white transition-colors border-l-4 border-transparent">
                        <i class="fa-solid fa-user"></i> Thông tin chung
                    </a>
                    <a href="index.php?page=my-orders" class="flex items-center gap-3 px-6 py-4 bg-primary text-[#051a12] font-bold border-l-4 border-[#051a12]">
                        <i class="fa-solid fa-receipt"></i> Lịch sử đơn hàng
                    </a>
                    <a href="index.php?page=my-addresses" class="flex items-center gap-3 px-6 py-4 text-gray-400 hover:bg-[#143326] hover:text-white transition-colors border-l-4 border-transparent">
                        <i class="fa-solid fa-location-dot"></i> Sổ địa chỉ
                    </a>
                    <a href="index.php?page=change-password" class="flex items-center gap-3 px-6 py-4 text-gray-400 hover:bg-[#143326] hover:text-white transition-colors border-l-4 border-transparent">
                        <i class="fa-solid fa-lock"></i> Đổi mật khẩu
                    </a>
                    <div class="border-t border-border-dark"></div>
                    <a href="index.php?page=logout" class="flex items-center gap-3 px-6 py-4 text-red-500 hover:bg-red-500/10 transition-colors border-l-4 border-transparent">
                        <i class="fa-solid fa-right-from-bracket"></i> Đăng xuất
                    </a>
                </nav>
            </div>

            <div class="lg:col-span-3 space-y-6">

                <form action="index.php" method="GET" class="bg-card-dark border border-border-dark rounded-2xl p-4 flex flex-col md:flex-row gap-4">
                    <input type="hidden" name="page" value="my-orders">

                    <div class="flex-1 relative">
                        <i class="fa-solid fa-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-gray-500"></i>
                        <input type="text" name="q" value="<?= htmlspecialchars($keyword) ?>" placeholder="Tìm theo mã đơn hoặc tên sách..."
                            class="w-full bg-transparent border border-border-dark rounded-xl pl-10 pr-4 py-2.5 text-sm text-white focus:ring-1 focus:ring-primary focus:border-primary placeholder-gray-500">
                    </div>

                    <select name="status" onchange="this.form.submit()" class="bg-input-dark border border-border-dark text-white text-sm rounded-xl px-4 py-2.5 focus:ring-primary cursor-pointer">
                        <option value="all" <?= e($status == 'all' ? 'selected' : '') ?>>Tất cả trạng thái</option>
                        <option value="pending" <?= e($status == 'pending' ? 'selected' : '') ?>>Chờ xử lý</option>
                        <option value="shipping" <?= e($status == 'shipping' ? 'selected' : '') ?>>Đang giao</option>
                        <option value="completed" <?= e($status == 'completed' ? 'selected' : '') ?>>Hoàn thành</option>
                        <option value="cancelled" <?= e($status == 'cancelled' ? 'selected' : '') ?>>Đã hủy</option>
                    </select>

                    <select name="date" onchange="this.form.submit()" class="bg-input-dark border border-border-dark text-white text-sm rounded-xl px-4 py-2.5 focus:ring-primary cursor-pointer">
                        <option value="all" <?= e($dateFilter == 'all' ? 'selected' : '') ?>>Mọi lúc</option>
                        <option value="30days" <?= e($dateFilter == '30days' ? 'selected' : '') ?>>30 ngày qua</option>
                    </select>
                </form>

                <div class="bg-card-dark border border-border-dark rounded-2xl overflow-hidden min-h-[400px]">
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[600px] text-sm text-left">
                            <thead class="text-xs text-gray-500 uppercase bg-[#0e2e22] border-b border-border-dark">
                                <tr>
                                    <th class="px-6 py-4">Mã đơn hàng</th>
                                    <th class="px-6 py-4">Ngày đặt</th>
                                    <th class="px-6 py-4">Sản phẩm</th>
                                    <th class="px-6 py-4">Trạng thái</th>
                                    <th class="px-6 py-4 text-right">Tổng tiền</th>
                                    <th class="px-6 py-4 text-center"></th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-border-dark">
                                <?php if (empty($orders)): ?>
                                    <tr>
                                        <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                                            <i class="fa-solid fa-box-open text-4xl mb-3 opacity-50"></i>
                                            <p>Không tìm thấy đơn hàng nào phù hợp.</p>
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($orders as $ord): ?>
                                        <tr class="hover:bg-input-dark transition-colors group">
                                            <td class="px-6 py-4 font-mono font-bold text-primary">
                                                <a href="index.php?page=order-detail&id=<?= e($ord['real_id']) ?>"><?= e($ord['id']) ?></a>
                                            </td>
                                            <td class="px-6 py-4 text-gray-400"><?= e($ord['date']) ?></td>
                                            <td class="px-6 py-4 font-medium text-white max-w-xs truncate">
                                                <?= e($ord['product_html']) ?>
                                            </td>
                                            <td class="px-6 py-4"><?= e($ord['status_html']) ?></td>
                                            <td class="px-6 py-4 text-right font-bold text-white"><?= e($ord['total']) ?> đ</td>
                                            <td class="px-6 py-4 text-center">
                                                <a href="index.php?page=order-detail&id=<?= e($ord['real_id']) ?>" class="size-8 rounded-full bg-input-dark border border-border-dark flex items-center justify-center text-gray-400 hover:text-white hover:bg-border-dark transition-all">
                                                    <i class="fa-solid fa-chevron-right text-xs"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                    <?php if ($totalPages > 1): ?>
                        <div class="px-6 py-4 border-t border-border-dark flex items-center justify-between bg-[#0e2e22]">
                            <span class="text-xs text-gray-500">Hiển thị trang <?= e($page) ?> trên <?= e($totalPages) ?></span>
                            <div class="flex gap-2">
                                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                                    <a href="index.php?page=my-orders&p=<?= e($i) ?>&q=<?= e($keyword) ?>&status=<?= e($status) ?>&date=<?= e($dateFilter) ?>"
                                        class="size-8 rounded-lg flex items-center justify-center text-xs font-bold transition-all <?= e($i == $page ? 'bg-primary text-bg-dark' : 'bg-input-dark text-gray-400 hover:bg-border-dark hover:text-white') ?>">
                                        <?= e($i) ?>
                                    </a>
                                <?php endfor; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="bg-[#1a3845]/20 border border-[#1a3845]/50 rounded-2xl p-6 flex items-start gap-4">
                        <div class="size-10 rounded-full bg-blue-500/20 text-blue-500 flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-circle-question"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-white mb-1">Cần hỗ trợ về đơn hàng?</h4>
                            <p class="text-xs text-gray-400 mb-3">Nếu bạn có thắc mắc về đơn hàng, vui lòng liên hệ với chúng tôi.</p>
                            <a href="#" class="text-xs font-bold text-blue-400 hover:underline">Trung tâm trợ giúp</a>
                        </div>
                    </div>
                    <div class="bg-[#4a351a]/20 border border-[#4a351a]/50 rounded-2xl p-6 flex items-start gap-4">
                        <div class="size-10 rounded-full bg-orange-500/20 text-orange-500 flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-truck"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-white mb-1">Chính sách giao hàng</h4>
                            <p class="text-xs text-gray-400 mb-3">Miễn phí vận chuyển cho đơn hàng từ 250k tại Hà Nội & TP.HCM.</p>
                            <a href="#" class="text-xs font-bold text-orange-400 hover:underline">Xem chi tiết</a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

</body>

</html>