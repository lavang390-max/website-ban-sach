<!DOCTYPE html>
<html class="dark" lang="vi">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Tài khoản của tôi - BookStore</title>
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

<body class="bg-bg-dark text-white font-display">

    <?php require_once ROOT_PATH . '/app/Views/layout/header.php'; ?>

    <div class="container mx-auto px-4 py-8">

        <div class="flex flex-col sm:flex-row justify-between sm:items-end gap-4 mb-6 md:mb-8">
            <div>
                <h1 class="text-2xl md:text-3xl font-bold mb-1">Tài khoản của tôi</h1>
                <p class="text-gray-400 text-sm">Quản lý thông tin cá nhân và theo dõi đơn hàng của bạn.</p>
            </div>
            <div class="text-right hidden md:block">
                <p class="text-[10px] text-gray-500 uppercase font-bold tracking-wider mb-1">Hạng thành viên</p>
                <div class="text-yellow-500 font-bold flex items-center justify-end gap-1">
                    <i class="fa-solid fa-crown"></i> Vàng <span class="text-primary ml-2"><i class="fa-solid fa-coins"></i> 1,250 điểm</span>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">

            <div class="lg:col-span-1 space-y-6">

                <div class="bg-card-dark border border-border-dark rounded-2xl p-6 text-center">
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
                    <a href="#" class="flex items-center gap-3 px-6 py-4 bg-primary text-[#051a12] font-bold border-l-4 border-[#051a12]">
                        <i class="fa-solid fa-user"></i> Thông tin chung
                    </a>
                    <a href="index.php?page=my-orders" class="flex items-center gap-3 px-6 py-4 text-gray-400 hover:bg-[#143326] hover:text-white transition-colors border-l-4 border-transparent">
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

            <div class="lg:col-span-3 space-y-8">

                <div class="bg-card-dark border border-border-dark rounded-2xl p-6 md:p-8">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-lg font-bold flex items-center gap-2">
                            <i class="fa-solid fa-address-card text-primary"></i> Thông tin cá nhân
                        </h3>
                        <button class="text-xs text-gray-400 hover:text-primary">Chỉnh sửa</button>
                    </div>

                    <form action="index.php?page=profile-update" method="POST" enctype="multipart/form-data">

                        <input type="file" id="avatar-upload" name="avatar" class="hidden">

                        <?php if (isset($_GET['msg']) && $_GET['msg'] == 'success'): ?>
                            <div class="mb-4 bg-green-500/10 border border-green-500/20 text-green-500 px-4 py-3 rounded-lg text-sm flex items-center gap-2">
                                <i class="fa-solid fa-circle-check"></i> Cập nhật thông tin thành công!
                            </div>
                        <?php endif; ?>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <div>
                                <label class="block text-xs font-bold text-gray-400 mb-2">Họ và tên</label>
                                <input type="text" name="name" required
                                    value="<?= htmlspecialchars($user['name']) ?>"
                                    class="w-full bg-transparent border border-border-dark rounded-lg px-4 py-3 text-sm focus:border-primary focus:ring-1 focus:ring-primary text-white placeholder-gray-600">
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-gray-400 mb-2">Email (Tên đăng nhập)</label>
                                <input type="email" value="<?= htmlspecialchars($user['email']) ?>" disabled
                                    class="w-full bg-[#051a12] border border-border-dark rounded-lg px-4 py-3 text-sm text-gray-500 cursor-not-allowed">
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-gray-400 mb-2">Số điện thoại</label>
                                <input type="text" name="phone"
                                    value="<?= isset($user['phone']) ? htmlspecialchars($user['phone']) : '' ?>"
                                    placeholder="Nhập số điện thoại..."
                                    class="w-full bg-transparent border border-border-dark rounded-lg px-4 py-3 text-sm focus:border-primary focus:ring-1 focus:ring-primary text-white placeholder-gray-600">
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-gray-400 mb-2">Giới tính</label>
                                <div class="flex gap-6 mt-3">
                                    <label class="flex items-center gap-2 cursor-pointer group">
                                        <input type="radio" name="gender" value="male"
                                            <?= e((isset($user['gender']) && $user['gender'] == 'male') ? 'checked' : '') ?>
                                            class="text-primary focus:ring-primary bg-input-dark border-border-dark cursor-pointer">
                                        <span class="text-sm group-hover:text-white transition-colors">Nam</span>
                                    </label>

                                    <label class="flex items-center gap-2 cursor-pointer group">
                                        <input type="radio" name="gender" value="female"
                                            <?= e((isset($user['gender']) && $user['gender'] == 'female') ? 'checked' : '') ?>
                                            class="text-primary focus:ring-primary bg-input-dark border-border-dark cursor-pointer">
                                        <span class="text-sm group-hover:text-white transition-colors">Nữ</span>
                                    </label>

                                    <label class="flex items-center gap-2 cursor-pointer group">
                                        <input type="radio" name="gender" value="other"
                                            <?= e((isset($user['gender']) && $user['gender'] == 'other') ? 'checked' : '') ?>
                                            class="text-primary focus:ring-primary bg-input-dark border-border-dark cursor-pointer">
                                        <span class="text-sm group-hover:text-white transition-colors">Khác</span>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="flex justify-end">
                            <button type="submit" class="px-6 py-3 rounded-lg bg-primary text-[#051a12] font-bold text-sm hover:bg-white transition-colors shadow-[0_0_15px_rgba(19,236,109,0.3)]">
                                <i class="fa-solid fa-floppy-disk mr-2"></i> Lưu thay đổi
                            </button>
                        </div>
                    </form>
                </div>

                <div class="bg-card-dark border border-border-dark rounded-2xl p-6 md:p-8">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-lg font-bold flex items-center gap-2">
                            <i class="fa-solid fa-truck-fast text-primary"></i> Đơn hàng gần đây
                        </h3>
                        <a href="index.php?page=my-orders" class="text-xs text-gray-400 hover:text-white flex items-center gap-1">Xem tất cả <i class="fa-solid fa-arrow-right"></i></a>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[560px] text-left border-collapse">
                            <thead>
                                <tr class="text-xs text-gray-500 uppercase border-b border-border-dark">
                                    <th class="py-3">Mã đơn</th>
                                    <th class="py-3">Ngày đặt</th>
                                    <th class="py-3">Trạng thái</th>
                                    <th class="py-3 text-right">Tổng tiền</th>
                                    <th class="py-3 text-center">Hành động</th>
                                </tr>
                            </thead>
                            <tbody class="text-sm divide-y divide-border-dark">
                                <?php if (empty($orders)): ?>
                                    <tr>
                                        <td colspan="5" class="py-6 text-center text-gray-500 italic">
                                            Bạn chưa có đơn hàng nào. <a href="index.php?page=shop" class="text-primary hover:underline">Mua sắm ngay</a>
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($orders as $order): ?>
                                        <tr>
                                            <td class="py-4 font-mono font-bold text-white"><?= e($order['id']) ?></td>
                                            <td class="py-4 text-gray-400"><?= e($order['date']) ?></td>
                                            <td class="py-4"><?= e($order['status_html']) ?></td>
                                            <td class="py-4 text-right font-bold"><?= e($order['total']) ?></td>
                                            <td class="py-4 text-center text-gray-400 hover:text-primary cursor-pointer">
                                                <a href="#"><i class="fa-regular fa-eye"></i></a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="bg-card-dark border border-border-dark rounded-2xl p-6 md:p-8">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-lg font-bold flex items-center gap-2">
                            <i class="fa-solid fa-map-location-dot text-primary"></i> Địa chỉ nhận hàng
                        </h3>

                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                        <?php if (!empty($addresses)): ?>
                            <?php foreach ($addresses as $addr): ?>
                                <div class="border <?= e($addr['is_default'] ? 'border-primary bg-primary/5' : 'border-border-dark bg-[#051a12]') ?> rounded-xl p-5 relative group">
                                    <div class="flex justify-between items-start mb-2">
                                        <div class="flex items-center gap-2">
                                            <span class="font-bold text-sm"><?= e($addr['type']) ?></span> <?php if ($addr['is_default']): ?>
                                                <span class="text-[9px] bg-primary text-[#051a12] px-1.5 py-0.5 rounded font-bold">MẶC ĐỊNH</span>
                                            <?php endif; ?>
                                        </div>
                                        <button class="text-xs text-gray-500 hover:text-white opacity-0 group-hover:opacity-100 transition-opacity">Sửa</button>
                                    </div>
                                    <p class="font-bold text-sm mb-1"><?= e($addr['contact_name']) ?></p>
                                    <p class="text-gray-400 text-xs mb-2"><?= e($addr['contact_phone']) ?></p>
                                    <p class="text-gray-300 text-xs leading-relaxed"><?= e($addr['address_detail']) ?></p>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="border border-primary bg-primary/5 rounded-xl p-5 relative group">
                                <div class="flex justify-between items-start mb-2">
                                    <div class="flex items-center gap-2">
                                        <span class="font-bold text-sm">Nhà Riêng</span>
                                        <span class="text-[9px] bg-primary text-[#051a12] px-1.5 py-0.5 rounded font-bold">MẶC ĐỊNH</span>
                                    </div>
                                    <button class="text-xs text-gray-500 hover:text-white">Sửa</button>
                                </div>
                                <p class="font-bold text-sm mb-1"><?= e($user['name']) ?></p>
                                <p class="text-gray-400 text-xs mb-2"><?= e(isset($user['phone']) ? $user['phone'] : '098****123') ?></p>
                                <p class="text-gray-300 text-xs leading-relaxed">Số 12, Ngõ 45, Đường Trần Thái Tông, Phường Dịch Vọng Hậu, Quận Cầu Giấy, Hà Nội</p>
                            </div>

                            <div class="border border-border-dark bg-[#051a12] rounded-xl p-5 relative group">
                                <div class="flex justify-between items-start mb-2">
                                    <span class="font-bold text-sm">Văn phòng</span>
                                    <button class="text-xs text-gray-500 hover:text-white">Đặt làm mặc định</button>
                                </div>
                                <p class="font-bold text-sm mb-1"><?= e($user['name']) ?></p>
                                <p class="text-gray-400 text-xs mb-2"><?= e(isset($user['phone']) ? $user['phone'] : '098****123') ?></p>
                                <p class="text-gray-300 text-xs leading-relaxed">Tầng 5, Tòa nhà ABC, 123 Lê Duẩn, Quận 1, TP. Hồ Chí Minh</p>
                            </div>
                        <?php endif; ?>

                    </div>
                </div>

            </div>
        </div>
    </div>
</body>

</html>