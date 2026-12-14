<!DOCTYPE html>
<html class="dark" lang="vi">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Chi tiết Khách hàng - Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&display=swap" rel="stylesheet" />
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

        <?php require_once ROOT_PATH . '/app/Views/admin/layout/header.php'; ?>

        <main class="flex-1 overflow-y-auto p-4 md:p-8 custom-scrollbar">

            <div class="flex items-center gap-2 text-sm text-gray-400 mb-6">
                <span>Trang chủ</span> <i class="fa-solid fa-chevron-right text-[10px]"></i>
                <a href="index.php?page=admin-user" class="hover:text-primary">Khách hàng</a> <i class="fa-solid fa-chevron-right text-[10px]"></i>
                <span class="text-white font-medium">Chi tiết người dùng</span>
            </div>

            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-8">
                <div>
                    <div class="flex items-center gap-3 mb-1">
                        <h1 class="text-3xl font-bold"><?= htmlspecialchars($user['name']) ?></h1>

                        <?php if ($user['status'] == 'active'): ?>
                            <span class="px-2 py-0.5 rounded border border-green-500 text-green-500 text-[10px] font-bold uppercase tracking-wide">Hoạt động</span>
                        <?php elseif ($user['status'] == 'banned'): ?>
                            <span class="px-2 py-0.5 rounded border border-red-500 text-red-500 text-[10px] font-bold uppercase tracking-wide">Bị khóa</span>
                        <?php else: ?>
                            <span class="px-2 py-0.5 rounded border border-gray-500 text-gray-400 text-[10px] font-bold uppercase tracking-wide">Chưa kích hoạt</span>
                        <?php endif; ?>
                    </div>
                    <p class="text-gray-400 text-sm">ID: #<?= e($user['id']) ?> • Thành viên từ <?= e($user['join_date']) ?></p>
                </div>

                <div class="flex gap-3">
                    <button class="px-4 py-2 bg-[#1f4234] border border-border-dark text-gray-300 rounded-lg text-sm font-bold hover:bg-white/10 transition-colors flex items-center gap-2">
                        <i class="fa-solid fa-rotate-left"></i> Đặt lại mật khẩu
                    </button>
                    <button class="px-4 py-2 bg-primary text-[#051a12] rounded-lg text-sm font-bold hover:bg-white transition-colors flex items-center gap-2 shadow-[0_0_15px_rgba(19,236,109,0.3)]">
                        <i class="fa-solid fa-pen"></i> Chỉnh sửa
                    </button>

                    <?php if ($user['status'] == 'banned'): ?>
                        <a href="index.php?page=admin-user-toggle&id=<?= e($user['id']) ?>&action=unban" onclick="return confirm('Mở khóa tài khoản này?')" class="size-9 bg-green-500/10 border border-green-500/20 text-green-500 rounded-lg hover:bg-green-500 hover:text-white transition-colors flex items-center justify-center">
                            <i class="fa-solid fa-lock-open"></i>
                        </a>
                    <?php else: ?>
                        <a href="index.php?page=admin-user-toggle&id=<?= e($user['id']) ?>&action=ban" onclick="return confirm('Khóa tài khoản này?')" class="size-9 bg-red-500/10 border border-red-500/20 text-red-500 rounded-lg hover:bg-red-500 hover:text-white transition-colors flex items-center justify-center">
                            <i class="fa-solid fa-lock"></i>
                        </a>
                    <?php endif; ?>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                <div class="bg-card-dark border border-border-dark rounded-xl p-6">
                    <p class="text-gray-400 text-xs font-bold uppercase mb-2">Tổng chi tiêu</p>
                    <h3 class="text-2xl font-bold text-white mb-1"><?= number_format($user['stats']['total_spent'], 0, ',', '.') ?> ₫</h3>
                    <p class="text-primary text-xs font-bold flex items-center gap-1">
                        <i class="fa-solid fa-check-circle"></i> Đã thanh toán
                    </p>
                </div>
                <div class="bg-card-dark border border-border-dark rounded-xl p-6">
                    <p class="text-gray-400 text-xs font-bold uppercase mb-2">Tổng đơn hàng</p>
                    <h3 class="text-2xl font-bold text-white mb-1"><?= e($user['stats']['total_orders']) ?></h3>
                    <p class="text-gray-500 text-xs">Đơn hàng thành công</p>
                </div>
                <div class="bg-card-dark border border-border-dark rounded-xl p-6">
                    <p class="text-gray-400 text-xs font-bold uppercase mb-2">Giá trị trung bình</p>
                    <h3 class="text-2xl font-bold text-white mb-1"><?= number_format($user['stats']['avg_value'], 0, ',', '.') ?> ₫</h3>
                    <p class="text-gray-500 text-xs">trên mỗi đơn hàng</p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                <div class="space-y-6">
                    <div class="bg-card-dark border border-border-dark rounded-xl p-6 text-center">
                        <div class="w-24 h-24 mx-auto rounded-full bg-input-dark border-2 border-border-dark flex items-center justify-center mb-4 overflow-hidden">
                            <?php if (!empty($user['avatar'])): ?>
                                <img src="<?= e($user['avatar']) ?>" class="w-full h-full object-cover">
                            <?php else: ?>
                                <span class="text-3xl font-bold text-gray-500"><?= e(strtoupper(substr($user['name'], 0, 1))) ?></span>
                            <?php endif; ?>
                        </div>
                        <h3 class="text-lg font-bold text-white"><?= htmlspecialchars($user['name']) ?></h3>
                        <p class="text-gray-400 text-sm mb-6"><?= e($user['role']) ?></p>

                        <div class="text-left space-y-4">
                            <div>
                                <label class="text-xs text-gray-500 uppercase font-bold block mb-1">Email</label>
                                <div class="flex items-center gap-2 text-sm text-gray-200">
                                    <i class="fa-regular fa-envelope w-4 text-center"></i> <?= htmlspecialchars($user['email']) ?>
                                </div>
                            </div>
                            <div>
                                <label class="text-xs text-gray-500 uppercase font-bold block mb-1">Số điện thoại</label>
                                <div class="flex items-center gap-2 text-sm text-gray-200">
                                    <i class="fa-solid fa-phone w-4 text-center"></i> <?= htmlspecialchars($user['phone']) ?>
                                </div>
                            </div>
                            <div>
                                <label class="text-xs text-gray-500 uppercase font-bold block mb-1">Ngày sinh</label>
                                <div class="flex items-center gap-2 text-sm text-gray-200">
                                    <i class="fa-solid fa-cake-candles w-4 text-center"></i> <?= e($user['dob']) ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-card-dark border border-border-dark rounded-xl p-6">
                        <h4 class="font-bold text-gray-200 mb-3">Ghi chú quản trị</h4>
                        <textarea class="w-full bg-input-dark border border-border-dark rounded-lg p-3 text-sm text-gray-300 focus:ring-1 focus:ring-primary focus:border-primary placeholder-gray-600 resize-none h-24" placeholder="Thêm ghi chú về khách hàng này..."></textarea>
                    </div>
                </div>

                <div class="lg:col-span-2 space-y-6">

                    <div class="bg-card-dark border border-border-dark rounded-xl p-6">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="font-bold text-lg text-white">Sổ địa chỉ</h3>
                            <button class="text-primary text-sm font-bold hover:underline">Thêm mới</button>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <?php if (empty($user['addresses'])): ?>
                                <p class="text-gray-500 text-sm col-span-2 italic">Chưa có địa chỉ nào được lưu.</p>
                            <?php else: ?>
                                <?php foreach ($user['addresses'] as $addr): ?>
                                    <div class="bg-input-dark border border-border-dark rounded-lg p-4 relative group">
                                        <div class="flex items-center justify-between mb-2">
                                            <div class="flex items-center gap-2">
                                                <i class="<?= e($addr['type'] == 'Nhà riêng' ? 'fa-solid fa-house' : 'fa-solid fa-briefcase') ?> text-gray-400"></i>
                                                <span class="font-bold text-white text-sm"><?= e($addr['type']) ?></span>
                                            </div>
                                            <?php if ($addr['is_default']): ?>
                                                <span class="px-2 py-0.5 rounded bg-primary/20 text-primary text-[10px] font-bold uppercase">Mặc định</span>
                                            <?php endif; ?>
                                        </div>
                                        <p class="text-sm font-bold text-gray-200 mb-1"><?= htmlspecialchars($addr['contact']) ?></p>
                                        <p class="text-xs text-gray-400 leading-relaxed"><?= htmlspecialchars($addr['detail']) ?></p>

                                        <div class="mt-3 pt-3 border-t border-border-dark/50">
                                            <button class="text-xs text-gray-500 hover:text-white font-medium">Sửa</button>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="bg-card-dark border border-border-dark rounded-xl p-6">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="font-bold text-lg text-white">Lịch sử đơn hàng</h3>
                            <button class="text-gray-400 text-sm hover:text-white flex items-center gap-1">Xem tất cả <i class="fa-solid fa-arrow-right text-xs"></i></button>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="w-full min-w-[560px] text-sm text-left">
                                <thead class="text-xs text-gray-500 uppercase border-b border-border-dark">
                                    <tr>
                                        <th class="py-3 pr-4">Mã đơn hàng</th>
                                        <th class="py-3 px-4">Ngày đặt</th>
                                        <th class="py-3 px-4">Trạng thái</th>
                                        <th class="py-3 px-4 text-right">Tổng tiền</th>
                                        <th class="py-3 pl-4 text-center">Thao tác</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-border-dark">
                                    <?php if (empty($user['orders'])): ?>
                                        <tr>
                                            <td colspan="5" class="py-4 text-center text-gray-500">Chưa có đơn hàng nào.</td>
                                        </tr>
                                    <?php else: ?>
                                        <?php foreach ($user['orders'] as $order): ?>
                                            <tr class="hover:bg-input-dark transition-colors">
                                                <td class="py-4 pr-4 font-bold text-white">
                                                    <a href="index.php?page=admin-order-detail&id=<?= e(str_replace('#ORD-', '', $order['id'])) ?>" class="hover:text-primary">
                                                        <?= e($order['id']) ?>
                                                    </a>
                                                </td>
                                                <td class="py-4 px-4 text-gray-400"><?= e($order['date']) ?></td>
                                                <td class="py-4 px-4">
                                                    <?php
                                                    $statusConfig = [
                                                        'completed' => ['label' => 'Hoàn thành', 'class' => 'text-green-500 bg-green-500/10 border-green-500/20', 'dot' => 'bg-green-500'],
                                                        'shipping' => ['label' => 'Đang giao', 'class' => 'text-purple-500 bg-purple-500/10 border-purple-500/20', 'dot' => 'bg-purple-500'],
                                                        'cancelled' => ['label' => 'Đã hủy', 'class' => 'text-red-500 bg-red-500/10 border-red-500/20', 'dot' => 'bg-red-500'],
                                                        'pending' => ['label' => 'Chờ xử lý', 'class' => 'text-orange-500 bg-orange-500/10 border-orange-500/20', 'dot' => 'bg-orange-500'],
                                                    ];
                                                    $st = $order['status'] ?? 'pending';
                                                    $conf = $statusConfig[$st] ?? $statusConfig['pending'];
                                                    ?>
                                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-bold border <?= e($conf['class']) ?>">
                                                        <div class="size-1.5 rounded-full <?= e($conf['dot']) ?>"></div> <?= e($conf['label']) ?>
                                                    </span>
                                                </td>
                                                <td class="py-4 px-4 text-right font-bold text-white"><?= number_format($order['total'], 0, ',', '.') ?> ₫</td>
                                                <td class="py-4 pl-4 text-center">
                                                    <a href="index.php?page=admin-order-detail&id=<?= e(str_replace('#ORD-', '', $order['id'])) ?>" class="size-8 rounded-full hover:bg-white/10 flex items-center justify-center text-gray-400 hover:text-white transition-colors">
                                                        <i class="fa-regular fa-eye"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>
            </div>

            <p class="text-center text-[10px] text-gray-600 mt-8">© 2024 BookStore Admin. All rights reserved.</p>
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
    </style>
</body>

</html>