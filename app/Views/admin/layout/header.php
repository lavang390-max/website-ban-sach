<?php
// 1. Gọi Model lấy dữ liệu ngay tại Header
require_once ROOT_PATH . '/app/Models/NotificationModel.php';
$notifyModel = new NotificationModel();
$notifications = $notifyModel->getNotifications(5); // Lấy 5 thông báo mới nhất
$unreadCount = $notifyModel->getUnreadCount();
// PHP LOGIC: Lấy thông tin Admin & Avatar
$admin = isset($_SESSION['admin_user']) ? $_SESSION['admin_user'] : [
    'name' => 'Admin User',
    'role' => 'admin',
    'avatar' => null
];

// Xử lý Avatar
$userAvatar = $admin['avatar'];
if (empty($userAvatar)) {
    $userAvatar = "https://ui-avatars.com/api/?name=" . urlencode($admin['name']) . "&background=13ec6d&color=051a12&bold=true&size=128";
}
?>

<header class="h-16 bg-[#051a12] border-b border-[#1f4234] flex items-center justify-between px-4 md:px-8 sticky top-0 z-30 w-full transition-all shrink-0">

    <div class="flex items-center gap-4">
        <button type="button" class="lg:hidden size-10 flex items-center justify-center rounded-xl text-gray-300 hover:text-white hover:bg-white/5 border border-[#1f4234]" onclick="toggleAdminSidebar()" aria-label="Mở menu quản trị">
            <i class="fa-solid fa-bars"></i>
        </button>
    </div>

    <div class="flex items-center gap-3 md:gap-5">

        <div class="hidden xl:flex items-center gap-3 px-4 py-1.5 bg-[#143326]/50 border border-[#1f4234] rounded-full mr-2 hover:border-[#13ec6d] transition-colors group select-none">
            <div class="size-8 rounded-full bg-[#0b2419] border border-[#1f4234] flex items-center justify-center text-primary group-hover:bg-primary group-hover:text-[#051a12] transition-colors">
                <i class="fa-regular fa-clock"></i>
            </div>
            <div class="flex flex-col">
                <span id="digital-clock" class="text-sm font-bold text-white leading-none tracking-widest font-mono">00:00:00</span>
                <span id="date-today" class="text-[10px] text-gray-400 capitalize">Đang tải...</span>
            </div>
        </div>

        <div class="relative">
            <button id="btn-notification" onclick="toggleNotification()" class="relative text-gray-400 hover:text-white transition-colors p-2 rounded-full hover:bg-white/5">
                <i class="fa-regular fa-bell text-xl"></i>

                <?php if ($unreadCount > 0): ?>
                    <span id="notify-badge" class="absolute top-1.5 right-1.5 flex h-2.5 w-2.5">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-red-500"></span>
                    </span>
                <?php endif; ?>
            </button>

            <div id="dropdown-notification" class="hidden absolute right-0 mt-3 w-[calc(100vw-2rem)] max-w-xs sm:w-80 sm:max-w-none bg-[#0b2419] border border-[#1f4234] rounded-xl shadow-2xl overflow-hidden z-50 origin-top-right transition-all transform">
                <div class="px-4 py-3 border-b border-[#1f4234] flex justify-between items-center bg-[#0f281e]">
                    <h3 class="text-white font-bold text-sm">Thông báo (<span id="notify-count"><?= e($unreadCount) ?></span>)</h3>
                    <button onclick="markAllRead()" class="text-[10px] text-[#13ec6d] hover:underline font-medium cursor-pointer">
                        Đánh dấu đã đọc
                    </button>
                </div>

                <div class="max-h-80 overflow-y-auto custom-scrollbar">
                    <?php if (!empty($notifications)): ?>
                        <?php foreach ($notifications as $notif): ?>
                            <?php
                            // Đặt màu icon dựa theo loại thông báo
                            $iconClass = 'fa-info-circle';
                            $bgClass = 'bg-gray-500/10 text-gray-500 border-gray-500/20';

                            if ($notif['type'] == 'order') {
                                $iconClass = 'fa-cart-shopping';
                                $bgClass = 'bg-blue-500/10 text-blue-500 border-blue-500/20';
                            } elseif ($notif['type'] == 'user') {
                                $iconClass = 'fa-user-plus';
                                $bgClass = 'bg-green-500/10 text-green-500 border-green-500/20';
                            }

                            // Kiểm tra đã đọc chưa để tô màu nền
                            $readClass = $notif['is_read'] ? '' : 'bg-[#143326]/50';
                            ?>

                            <a href="<?= e($notif['link']) ?>" class="block px-4 py-3 hover:bg-[#143326] transition-colors border-b border-[#1f4234]/50 relative group <?= e($readClass) ?>">
                                <?php if (!$notif['is_read']): ?>
                                    <div class="absolute right-3 top-4 w-2 h-2 rounded-full bg-[#13ec6d]"></div>
                                <?php endif; ?>

                                <div class="flex gap-3">
                                    <div class="size-9 rounded-full <?= e($bgClass) ?> flex items-center justify-center flex-shrink-0 border">
                                        <i class="fa-solid <?= e($iconClass) ?> text-xs"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm font-bold text-white mb-0.5 group-hover:text-[#13ec6d] transition-colors">
                                            <?= htmlspecialchars($notif['title']) ?>
                                        </p>
                                        <p class="text-xs text-gray-400 line-clamp-2">
                                            <?= htmlspecialchars($notif['message']) ?>
                                        </p>
                                        <span class="text-[10px] text-gray-500 mt-1 block">
                                            <?= date('d/m H:i', strtotime($notif['created_at'])) ?>
                                        </span>
                                    </div>
                                </div>
                            </a>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="p-4 text-center text-gray-500 text-xs">Không có thông báo mới</div>
                    <?php endif; ?>
                </div>

                <a href="#" class="block py-2 text-center text-xs text-gray-400 hover:text-white hover:bg-[#143326] transition-colors border-t border-[#1f4234]">
                    Xem tất cả
                </a>
            </div>
        </div>

        <div class="relative group cursor-pointer pl-3 md:pl-6 border-l border-[#1f4234]" tabindex="0">
            <div class="flex items-center gap-3">
                <div class="text-right hidden md:block">
                    <h4 class="text-sm font-bold text-white leading-tight"><?= htmlspecialchars($admin['name']) ?></h4>
                    <span class="text-[10px] text-gray-400 uppercase tracking-wider">Quản trị viên</span>
                </div>
                <div class="size-9 rounded-full border border-[#1f4234] p-0.5 overflow-hidden">
                    <img src="<?= e($userAvatar) ?>" class="w-full h-full rounded-full object-cover">
                </div>
            </div>

            <div class="absolute right-0 top-full mt-2 w-48 bg-[#0b2419] border border-[#1f4234] rounded-xl shadow-2xl opacity-0 invisible group-hover:opacity-100 group-hover:visible group-focus-within:opacity-100 group-focus-within:visible transition-all transform origin-top-right z-50">
                <div class="py-2">
                    <a href="#" class="block px-4 py-2 text-sm text-gray-400 hover:bg-[#143326] hover:text-white transition-colors">
                        <i class="fa-regular fa-user mr-2"></i> Hồ sơ
                    </a>
                    <a href="index.php?page=admin-logout" class="block px-4 py-2 text-sm text-red-500 hover:bg-[#143326] hover:text-red-400 transition-colors">
                        <i class="fa-solid fa-arrow-right-from-bracket mr-2"></i> Đăng xuất
                    </a>
                </div>
            </div>
        </div>
    </div>
</header>

<script>
    // 1. Toggle Dropdown
    function toggleNotification() {
        const dropdown = document.getElementById('dropdown-notification');
        dropdown.classList.toggle('hidden');
    }

    // 2. Đóng dropdown khi click ra ngoài
    document.addEventListener('click', function(event) {
        const btn = document.getElementById('btn-notification');
        const dropdown = document.getElementById('dropdown-notification');
        if (!btn.contains(event.target) && !dropdown.contains(event.target)) {
            dropdown.classList.add('hidden');
        }
    });

    // 3. Ajax: Đánh dấu tất cả đã đọc
    function markAllRead() {
        fetch('index.php?page=admin-notification-mark-read')
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    // Ẩn chấm đỏ
                    const badge = document.getElementById('notify-badge');
                    if (badge) badge.style.display = 'none';

                    // Reset số đếm
                    document.getElementById('notify-count').innerText = '0';

                    // Xóa background chưa đọc trong list (những dòng có chấm xanh)
                    // (Đoạn này load lại trang thì tự hết, hoặc dùng JS xóa class nếu muốn mượt)
                    location.reload();
                }
            })
            .catch(error => console.error('Error:', error));
    }

    // 2. [MỚI] Xử lý Đồng hồ Real-time
    function updateClock() {
        const now = new Date();

        // Cập nhật Giờ (HH:MM:SS)
        const timeString = now.toLocaleTimeString('vi-VN', {
            hour12: false
        });
        document.getElementById('digital-clock').innerText = timeString;

        // Cập nhật Ngày (Thứ..., Ngày/Tháng/Năm)
        const dateOptions = {
            weekday: 'long',
            year: 'numeric',
            month: 'numeric',
            day: 'numeric'
        };
        const dateString = now.toLocaleDateString('vi-VN', dateOptions);
        document.getElementById('date-today').innerText = dateString;
    }

    // Chạy ngay lập tức và lặp lại mỗi giây
    setInterval(updateClock, 1000);
    updateClock();
</script>

<style>
    .custom-scrollbar::-webkit-scrollbar {
        width: 4px;
    }

    .custom-scrollbar::-webkit-scrollbar-track {
        background: transparent;
    }

    .custom-scrollbar::-webkit-scrollbar-thumb {
        background-color: #1f4234;
        border-radius: 10px;
    }

    .custom-scrollbar::-webkit-scrollbar-thumb:hover {
        background-color: #13ec6d;
    }
</style>