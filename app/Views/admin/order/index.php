<!DOCTYPE html>
<html class="dark" lang="vi">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý Đơn hàng - Admin</title>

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

        .size-8 {
            width: 32px;
            height: 32px;
        }
    </style>
</head>


<body class="bg-bg-dark text-white font-display flex h-screen overflow-hidden">

    <?php require_once ROOT_PATH . '/app/Views/admin/layout/sidebar.php'; ?>
    <div class="flex-1 min-w-0 flex flex-col h-screen overflow-hidden">

        <?php require_once ROOT_PATH . '/app/Views/admin/layout/header.php'; ?>

        <main class="flex-1 overflow-y-auto p-4 md:p-8 custom-scrollbar">

            <div class="mb-8">
                <div class="flex items-center gap-2 text-xs text-gray-400 mb-2">
                    <span>Admin</span>
                    <i class="fa-solid fa-chevron-right text-[10px]"></i>
                    <span class="text-primary">Quản lý Đơn hàng</span>
                </div>
                <div class="flex justify-between items-end">
                    <div>
                        <h1 class="text-3xl font-bold mb-1 text-white">Danh Sách Đơn Hàng</h1>
                        <p class="text-gray-400 text-sm">Theo dõi, xử lý và quản lý trạng thái các đơn đặt hàng.</p>
                    </div>
                    <?php
                    $exportParams = $_GET;
                    $exportParams['page'] = 'admin-order-export'; // Đổi page sang route xuất
                    $exportLink = 'index.php?' . http_build_query($exportParams);
                    ?>

                    <a href="<?= e($exportLink) ?>" class="px-5 py-2.5 bg-[#143326] border border-[#1f4234] text-white rounded-lg text-sm font-bold hover:bg-white/5 transition-colors flex items-center gap-2">
                        <i class="fa-solid fa-file-export"></i> Xuất Excel
                    </a>
                </div>
            </div>

            <form action="index.php" method="GET" class="mb-6 bg-[#0b2419] rounded-2xl p-4 border border-[#1f4234] flex flex-wrap gap-4 items-center justify-between">
                <input type="hidden" name="page" value="admin-orders">

                <div class="relative w-96 max-w-full">
                    <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-gray-500 text-xs"></i>
                    <input type="text" id="search-input" name="q" value="<?= isset($keyword) ? htmlspecialchars($keyword) : '' ?>"
                        placeholder="Nhập mã đơn, tên, sđt hoặc email..."
                        class="w-full bg-[#143326] border border-[#1f4234] rounded-lg pl-9 pr-3 py-2.5 text-sm text-white focus:ring-1 focus:ring-primary focus:border-primary placeholder-gray-500 transition-all">
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <button type="submit" class="bg-[#1f4234] hover:bg-primary hover:text-[#051a12] text-white px-4 py-2.5 rounded-lg text-sm font-bold transition-colors">
                        Tìm kiếm
                    </button>

                    <div class="flex items-center gap-2 text-sm text-gray-400">
                        <span>Trạng thái:</span>
                        <select name="status" onchange="this.form.submit()" class="bg-[#143326] border border-[#1f4234] text-white text-sm rounded-lg px-3 py-2 focus:ring-primary cursor-pointer">
                            <option value="all" <?= e(isset($status) && $status == 'all' ? 'selected' : '') ?>>Tất cả</option>
                            <option value="pending" <?= e(isset($status) && $status == 'pending' ? 'selected' : '') ?>>Chờ xử lý</option>
                            <option value="processing" <?= e(isset($status) && $status == 'processing' ? 'selected' : '') ?>>Đang xử lý</option>
                            <option value="shipping" <?= e(isset($status) && $status == 'shipping' ? 'selected' : '') ?>>Đang giao</option>
                            <option value="completed" <?= e(isset($status) && $status == 'completed' ? 'selected' : '') ?>>Hoàn thành</option>
                            <option value="cancelled" <?= e(isset($status) && $status == 'cancelled' ? 'selected' : '') ?>>Đã hủy</option>
                        </select>
                    </div>

                    <div class="flex items-center gap-2 text-sm text-gray-400">
                        <span>Thời gian:</span>
                        <select name="date" onchange="this.form.submit()" class="bg-[#143326] border border-[#1f4234] text-white text-sm rounded-lg px-3 py-2 focus:ring-primary cursor-pointer">
                            <option value="all" <?= e(isset($dateFilter) && $dateFilter == 'all' ? 'selected' : '') ?>>Tất cả</option>
                            <option value="today" <?= e(isset($dateFilter) && $dateFilter == 'today' ? 'selected' : '') ?>>Hôm nay</option>
                            <option value="month" <?= e(isset($dateFilter) && $dateFilter == 'month' ? 'selected' : '') ?>>Tháng này</option>
                        </select>
                    </div>
                </div>
            </form>

            <div class="bg-[#0b2419] rounded-2xl border border-[#1f4234] overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[760px] text-sm text-left">
                        <thead class="text-xs text-gray-500 uppercase font-bold border-b border-[#1f4234] bg-[#102a20]">
                            <tr>
                                <th class="px-6 py-4">Mã đơn</th>
                                <th class="px-6 py-4">Khách hàng</th>
                                <th class="px-6 py-4">Thanh toán</th>
                                <th class="px-6 py-4 text-right">Tổng tiền</th>
                                <th class="px-6 py-4 text-center">Trạng thái</th>
                                <th class="px-6 py-4 text-center">Hành động</th>
                            </tr>
                        </thead>
                        <tbody id="order-list" class="divide-y divide-[#1f4234]">
                            <?php if (!empty($orders)): ?>
                                <?php foreach ($orders as $order): ?>
                                    <tr class="hover:bg-[#143326] transition-colors group">
                                        <td class="px-6 py-4">
                                            <span class="font-bold text-primary group-hover:underline cursor-pointer">
                                                #<?= htmlspecialchars($order['order_code']) ?>
                                            </span>
                                            <div class="text-[10px] text-gray-500 mt-1">
                                                <?= date('d/m/Y H:i', strtotime($order['created_at'])) ?>
                                            </div>
                                        </td>

                                        <td class="px-6 py-4">
                                            <div>
                                                <p class="font-bold text-white text-sm"><?= htmlspecialchars($order['customer_name']) ?></p>
                                                <p class="text-xs text-gray-500"><?= htmlspecialchars($order['customer_email']) ?></p>
                                                <p class="text-xs text-gray-500"><?= htmlspecialchars($order['customer_phone']) ?></p>
                                            </div>
                                        </td>

                                        <td class="px-6 py-4">
                                            <div class="flex flex-col gap-1">
                                                <span class="text-white text-xs font-bold uppercase"><?= htmlspecialchars($order['payment_method']) ?></span>
                                                <?php if ($order['payment_status'] == 'paid' || $order['status'] == 'completed'): ?>
                                                    <span class="text-[10px] text-green-500"><i class="fa-solid fa-check-circle"></i> Đã thanh toán</span>
                                                <?php else: ?>
                                                    <span class="text-[10px] text-orange-500"><i class="fa-solid fa-clock"></i> Chưa thanh toán</span>
                                                <?php endif; ?>
                                            </div>
                                        </td>

                                        <td class="px-6 py-4 text-right font-bold text-white text-base">
                                            <?= number_format($order['total_amount'], 0, ',', '.') ?>đ
                                        </td>

                                        <td class="px-6 py-4 text-center">
                                            <?php
                                            // LOGIC MỚI: Dùng chuỗi ENUM khớp với Database
                                            $statusStyle = match ($order['status']) {
                                                'pending'    => 'text-orange-500 bg-orange-500/10 border-orange-500/20',
                                                'processing' => 'text-blue-500 bg-blue-500/10 border-blue-500/20',
                                                'shipping'   => 'text-purple-500 bg-purple-500/10 border-purple-500/20',
                                                'completed'  => 'text-green-500 bg-green-500/10 border-green-500/20',
                                                'cancelled'  => 'text-red-500 bg-red-500/10 border-red-500/20',
                                                default      => 'text-gray-500 bg-gray-500/10 border-gray-500/20'
                                            };

                                            $statusLabel = match ($order['status']) {
                                                'pending'    => 'Chờ xử lý',
                                                'processing' => 'Đang xử lý',
                                                'shipping'   => 'Đang giao',
                                                'completed'  => 'Hoàn thành',
                                                'cancelled'  => 'Đã hủy',
                                                default      => 'Chờ xử lý'
                                            };
                                            ?>
                                            <span class="inline-block px-3 py-1 rounded-full text-[11px] font-bold border <?= e($statusStyle) ?>">
                                                <?= e($statusLabel) ?>
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            <div class="flex items-center justify-center gap-2">
                                                <a href="index.php?page=admin-order-detail&id=<?= e($order['id']) ?>" class="size-8 rounded bg-[#1f4234] text-gray-400 hover:text-white hover:bg-gray-600 transition-all flex items-center justify-center" title="Xem chi tiết">
                                                    <i class="fa-regular fa-eye text-xs"></i>
                                                </a>
                                                <?php if ($order['status'] === 'completed'): ?>
                                                    <a href="index.php?page=admin-order-detail&id=<?= e($order['id']) ?>&print=true"
                                                        target="_blank"
                                                        class="size-8 rounded bg-[#1f4234] text-gray-400 hover:text-white hover:bg-gray-600 transition-all flex items-center justify-center"
                                                        title="In hóa đơn">
                                                        <i class="fa-solid fa-print text-xs"></i>
                                                    </a>
                                                <?php else: ?>
                                                    <button onclick="alert('Chỉ có thể in hóa đơn cho đơn hàng ĐÃ HOÀN THÀNH!')"
                                                        class="size-8 rounded bg-[#143326] text-gray-600 cursor-not-allowed flex items-center justify-center opacity-50"
                                                        title="Chưa hoàn thành - Không thể in">
                                                        <i class="fa-solid fa-print text-xs"></i>
                                                    </button>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                                        <div class="flex flex-col items-center justify-center gap-2">
                                            <i class="fa-solid fa-box-open text-3xl opacity-50"></i>
                                            <span>Không tìm thấy đơn hàng nào phù hợp.</span>
                                        </div>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <?php if (isset($totalPages) && $totalPages > 1): ?>
                    <div class="px-6 py-4 border-t border-[#1f4234] flex items-center justify-between bg-[#0b2419]">
                        <?php
                        $startItem = (isset($page) && isset($limit)) ? (($page - 1) * $limit + 1) : 1;
                        $endItem = (isset($page) && isset($limit) && isset($totalOrders)) ? min($page * $limit, $totalOrders) : (isset($totalOrders) ? $totalOrders : 0);

                        // Hàm tạo Link phân trang
                        function getPageLink($p)
                        {
                            $params = $_GET;
                            $params['p'] = $p;
                            return 'index.php?' . http_build_query($params);
                        }
                        ?>
                        <span class="text-xs text-gray-500">Hiển thị <span class="font-bold text-white"><?= e($startItem) ?></span> - <span class="font-bold text-white"><?= e($endItem) ?></span> trên <span class="font-bold text-white"><?= e(isset($totalOrders) ? $totalOrders : 0) ?></span> đơn</span>

                        <div class="flex gap-2">
                            <?php if (isset($page) && $page > 1): ?>
                                <a href="<?= e(getPageLink($page - 1)) ?>" class="size-8 rounded bg-[#143326] border border-[#1f4234] text-gray-400 text-xs hover:text-white flex items-center justify-center"><i class="fa-solid fa-chevron-left"></i></a>
                            <?php endif; ?>

                            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                                <a href="<?= e(getPageLink($i)) ?>" class="size-8 rounded flex items-center justify-center text-xs font-bold border transition-colors <?= e((isset($page) && $i == $page) ? 'bg-primary text-[#051a12] border-primary' : 'bg-transparent border-[#1f4234] text-gray-400 hover:border-primary hover:text-primary') ?>">
                                    <?= e($i) ?>
                                </a>
                            <?php endfor; ?>

                            <?php if (isset($page) && $page < $totalPages): ?>
                                <a href="<?= e(getPageLink($page + 1)) ?>" class="size-8 rounded bg-[#143326] border border-[#1f4234] text-gray-400 text-xs hover:text-white flex items-center justify-center"><i class="fa-solid fa-chevron-right"></i></a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <p class="text-center text-[10px] text-gray-600 mt-8">© 2025 BookStore Admin. All rights reserved.</p>
        </main>
    </div>
</body>

<script>
    const searchInput = document.getElementById('search-input');
    const orderList = document.getElementById('order-list');
    let timeout = null;

    searchInput.addEventListener('input', function() {
        const keyword = this.value.trim();
        clearTimeout(timeout);

        // Đợi 300ms sau khi ngừng gõ mới gửi request (tránh lag server)
        timeout = setTimeout(() => {
            fetch(`index.php?page=admin-orders-search&q=${encodeURIComponent(keyword)}`)
                .then(response => response.text())
                .then(html => {
                    orderList.innerHTML = html;
                })
                .catch(err => console.error('Lỗi tìm kiếm:', err));
        }, 300);
    });
</script>


</html>