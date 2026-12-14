<!DOCTYPE html>
<html class="dark" lang="vi">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Sổ địa chỉ - BookStore</title>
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
                <h1 class="text-2xl md:text-3xl font-bold mb-1">Sổ địa chỉ</h1>
                <p class="text-gray-400 text-sm">Quản lý địa chỉ nhận hàng của bạn.</p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
            <div class="lg:col-span-1 space-y-6">
                <div class="bg-card-dark border border-border-dark rounded-2xl p-6 text-center hidden lg:block">
                    <div class="w-24 h-24 mx-auto mb-4 rounded-full border-2 border-primary p-1 overflow-hidden">
                        <img src="<?= !empty($user['avatar']) ? $user['avatar'] : "https://ui-avatars.com/api/?name=" . urlencode($user['name']) . "&background=13ec6d&color=051a12" ?>" class="w-full h-full rounded-full object-cover">
                    </div>
                    <h2 class="text-xl font-bold mb-1"><?= e($user['name']) ?></h2>
                    <p class="text-gray-500 text-xs"><?= e($user['email']) ?></p>
                </div>
                <nav class="bg-card-dark border border-border-dark rounded-2xl overflow-hidden">
                    <a href="index.php?page=profile" class="flex items-center gap-3 px-6 py-4 text-gray-400 hover:bg-[#143326] hover:text-white transition-colors border-l-4 border-transparent">
                        <i class="fa-solid fa-user"></i> Thông tin chung
                    </a>
                    <a href="index.php?page=my-orders" class="flex items-center gap-3 px-6 py-4 text-gray-400 hover:bg-[#143326] hover:text-white transition-colors border-l-4 border-transparent">
                        <i class="fa-solid fa-receipt"></i> Lịch sử đơn hàng
                    </a>
                    <a href="index.php?page=my-addresses" class="flex items-center gap-3 px-6 py-4 bg-primary text-[#051a12] font-bold border-l-4 border-[#051a12]">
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

            <div class="lg:col-span-3">

                <div class="bg-card-dark border border-border-dark rounded-2xl p-6 md:p-8 min-h-[500px]">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-lg font-bold flex items-center gap-2">
                            <i class="fa-solid fa-map-location-dot text-primary"></i> Địa chỉ đã lưu
                        </h3>
                        <button onclick="toggleModal('add-address-modal')" class="bg-primary hover:bg-white text-bg-dark text-sm font-bold py-2.5 px-4 rounded-xl transition-all shadow-[0_0_15px_rgba(19,236,109,0.3)]">
                            <i class="fa-solid fa-plus mr-1"></i> Thêm địa chỉ mới
                        </button>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <?php if (empty($addresses)): ?>
                            <div class="col-span-2 text-center py-12 text-gray-500">
                                <i class="fa-solid fa-map-pin text-4xl mb-3 opacity-50"></i>
                                <p>Bạn chưa lưu địa chỉ nào.</p>
                            </div>
                        <?php else: ?>
                            <?php foreach ($addresses as $addr): ?>
                                <div class="border <?= e($addr['is_default'] ? 'border-primary bg-primary/5' : 'border-border-dark bg-[#051a12]') ?> rounded-xl p-5 relative group transition-all hover:border-primary/50">

                                    <div class="flex justify-between items-start mb-3">
                                        <div class="flex items-center gap-2">
                                            <i class="<?= e(($addr['type'] == 'Văn phòng' || $addr['type'] == 'office') ? 'fa-solid fa-building' : 'fa-solid fa-house') ?> text-gray-400"></i>
                                            <span class="font-bold text-sm"><?= ($addr['type'] == 'office' ? 'Văn phòng' : ($addr['type'] == 'home' ? 'Nhà riêng' : htmlspecialchars($addr['type']))) ?></span>
                                            <?php if ($addr['is_default']): ?>
                                                <span class="text-[9px] bg-primary text-[#051a12] px-2 py-0.5 rounded font-bold">MẶC ĐỊNH</span>
                                            <?php endif; ?>
                                        </div>

                                        <div class="flex gap-3 opacity-0 group-hover:opacity-100 transition-opacity">
                                            <?php if (!$addr['is_default']): ?>
                                                <a href="index.php?page=address-delete&id=<?= e($addr['id']) ?>" onclick="return confirm('Xóa địa chỉ này?')" class="text-xs text-red-500 hover:underline">Xóa</a>
                                            <?php endif; ?>
                                        </div>
                                    </div>

                                    <p class="font-bold text-base mb-1 text-white"><?= htmlspecialchars($addr['contact_name']) ?></p>
                                    <p class="text-gray-400 text-sm mb-2"><i class="fa-solid fa-phone mr-1 text-xs"></i> <?= htmlspecialchars($addr['contact_phone']) ?></p>
                                    <p class="text-gray-300 text-sm leading-relaxed border-t border-white/5 pt-2 mt-2">
                                        <?= htmlspecialchars($addr['address_detail']) ?>
                                    </p>

                                    <?php if (!$addr['is_default']): ?>
                                        <a href="index.php?page=address-set-default&id=<?= e($addr['id']) ?>" class="block w-full mt-4 text-center text-xs border border-gray-600 text-gray-400 py-2 rounded-lg hover:border-primary hover:text-primary transition-colors">
                                            Đặt làm mặc định
                                        </a>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="add-address-modal" class="fixed inset-0 z-[100] hidden">
        <div class="absolute inset-0 bg-black/80 backdrop-blur-sm" onclick="toggleModal('add-address-modal')"></div>

        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-full max-w-lg bg-[#0b2419] border border-[#1f4234] rounded-2xl p-8 shadow-2xl">
            <h3 class="text-xl font-bold mb-6 text-white">Thêm địa chỉ mới</h3>

            <form action="index.php?page=address-add" method="POST" class="space-y-4">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-400 mb-1">Họ tên người nhận</label>
                        <input type="text" name="contact_name" required class="w-full bg-transparent border border-border-dark rounded-lg px-4 py-2.5 text-white focus:border-primary focus:ring-1 focus:ring-primary outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-400 mb-1">Số điện thoại</label>
                        <input type="text" name="contact_phone" required class="w-full bg-transparent border border-border-dark rounded-lg px-4 py-2.5 text-white focus:border-primary focus:ring-1 focus:ring-primary outline-none">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-400 mb-1">Địa chỉ chi tiết (Số nhà, đường, phường/xã...)</label>
                    <textarea name="address_detail" rows="3" required class="w-full bg-transparent border border-border-dark rounded-lg px-4 py-2.5 text-white focus:border-primary focus:ring-1 focus:ring-primary outline-none resize-none"></textarea>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-400 mb-1">Loại địa chỉ</label>
                        <select name="type" class="w-full bg-transparent border border-border-dark rounded-lg px-4 py-2.5 text-white focus:border-primary focus:ring-1 focus:ring-primary outline-none">
                            <option value="Nhà riêng">Nhà riêng</option>
                            <option value="Văn phòng">Văn phòng</option>
                        </select>
                    </div>
                    <div class="flex items-center pt-6">
                        <input type="checkbox" name="is_default" id="def" class="rounded bg-transparent border-border-dark text-primary focus:ring-primary">
                        <label for="def" class="ml-2 text-sm text-gray-300">Đặt làm mặc định</label>
                    </div>
                </div>

                <div class="flex gap-3 pt-4">
                    <button type="button" onclick="toggleModal('add-address-modal')" class="flex-1 py-2.5 border border-gray-600 rounded-lg text-gray-300 hover:text-white hover:bg-white/5 transition-colors font-bold text-sm">Hủy</button>
                    <button type="submit" class="flex-1 py-2.5 bg-primary text-bg-dark rounded-lg hover:bg-white transition-colors font-bold text-sm shadow-[0_0_10px_rgba(19,236,109,0.3)]">Lưu địa chỉ</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function toggleModal(id) {
            const modal = document.getElementById(id);
            modal.classList.toggle('hidden');
        }
    </script>
</body>

</html>