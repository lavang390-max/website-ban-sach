<?php
// 1. Lấy tên trang hiện tại từ URL (mặc định là admin-dashboard)
$current_page = isset($_GET['page']) ? $_GET['page'] : 'admin-dashboard';

// 2. Định nghĩa 2 bộ class CSS cho trạng thái Active (Sáng) và Inactive (Tối)
// - Active: Nền xanh neon, chữ đen đậm
$active_class = "bg-primary text-[#051a12] font-bold shadow-[0_0_15px_rgba(19,236,109,0.3)]";

// - Inactive: Chữ xám, hover vào mới sáng
$inactive_class = "text-gray-400 hover:bg-hover-dark hover:text-white";
?>

<!-- Dưới 1024px: menu trượt ra từ bên trái (bấm nút ☰ trên thanh đầu trang); từ 1024px trở lên: cố định như cũ -->
<div id="admin-sidebar-overlay" class="fixed inset-0 bg-black/60 z-40 hidden lg:hidden" onclick="toggleAdminSidebar(false)"></div>
<aside id="admin-sidebar" class="fixed inset-y-0 left-0 z-50 -translate-x-full lg:static lg:translate-x-0 lg:z-auto w-64 max-w-[85vw] bg-card-dark border-r border-[#1f4234] flex flex-col justify-between shrink-0 transition-transform duration-300 overflow-y-auto">
    <div>
        <div class="h-16 flex items-center justify-between px-6 lg:px-8 border-b border-[#1f4234]">
            <a href="index.php?page=admin-dashboard" class="flex items-center gap-2 text-primary hover:opacity-80">
                <i class="fa-solid fa-book-open text-2xl"></i>
                <span class="font-bold text-lg text-white">Nhà Sách Online</span>
            </a>
            <button type="button" class="lg:hidden size-9 flex items-center justify-center rounded-lg text-gray-400 hover:text-white hover:bg-white/5" onclick="toggleAdminSidebar(false)" aria-label="Đóng menu">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>

        <nav class="p-4 space-y-2">

            <a href="index.php?page=admin-dashboard"
                class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all <?= e($current_page == 'admin-dashboard' ? $active_class : $inactive_class) ?>">
                <i class="fa-solid fa-table-columns w-5 text-center"></i> Tổng quan
            </a>

            <a href="index.php?page=admin-book"
                class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all <?= e($current_page == 'admin-book' ? $active_class : $inactive_class) ?>">
                <i class="fa-solid fa-book w-5 text-center"></i> Quản lý Sách
            </a>

            <a href="index.php?page=admin-category"
                class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all <?= e($current_page == 'admin-category' ? $active_class : $inactive_class) ?>">
                <i class="fa-solid fa-layer-group w-5 text-center"></i> Danh mục
            </a>

            <a href="index.php?page=admin-author"
                class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all <?= e($current_page == 'admin-author' ? $active_class : $inactive_class) ?>">
                <i class="fa-solid fa-feather w-5 text-center"></i> Tác giả
            </a>

            <a href="index.php?page=admin-orders"
                class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all <?= e($current_page == 'admin-orders' ? $active_class : $inactive_class) ?>">
                <i class="fa-solid fa-bag-shopping w-5 text-center"></i> Đơn hàng
            </a>

            <a href="index.php?page=admin-user"
                class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all <?= e($current_page == 'admin-user' ? $active_class : $inactive_class) ?>">
                <i class="fa-solid fa-users w-5 text-center"></i> Người dùng
            </a>

            <a href="index.php?page=admin-blog-manage"
                class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all <?= e($current_page == 'admin-blog-manage' ? $active_class : $inactive_class) ?>">
                <i class="fa-solid fa-rss w-5 text-center"></i> Quản lý Blog
            </a>

            <a href="index.php?page=admin-content"
                class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all <?= e($current_page == 'admin-content' ? $active_class : $inactive_class) ?>">
                <i class="fa-solid fa-newspaper w-5 text-center"></i> Nội dung
            </a>
            <a href="index.php?page=admin-support"
                class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all <?= e($current_page == 'admin-support' ? $active_class : $inactive_class) ?>">
                <i class="fa-solid fa-headset w-5 text-center"></i> Hỗ trợ khách hàng
            </a>

        </nav>
    </div>

    <div class="p-4 border-t border-[#1f4234]">
        <a href="index.php?page=admin-logout" class="flex items-center gap-3 px-4 py-3 text-gray-400 hover:bg-red-500/10 hover:text-red-500 rounded-xl transition-colors">
            <i class="fa-solid fa-right-from-bracket w-5 text-center"></i> Đăng xuất
        </a>
    </div>
</aside>
<script>
    function toggleAdminSidebar(open) {
        const sb = document.getElementById('admin-sidebar');
        const ov = document.getElementById('admin-sidebar-overlay');
        if (!sb) return;
        if (typeof open !== 'boolean') open = sb.classList.contains('-translate-x-full');
        sb.classList.toggle('-translate-x-full', !open);
        if (ov) ov.classList.toggle('hidden', !open);
    }
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') toggleAdminSidebar(false); });
</script>