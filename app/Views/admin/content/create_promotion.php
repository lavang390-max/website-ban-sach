<!DOCTYPE html>
<html class="dark" lang="vi">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tạo Khuyến Mãi - Admin</title>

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
        /* Tùy chỉnh thanh cuộn */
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

        /* Ẩn nút tăng giảm mặc định của input number */
        input[type=number]::-webkit-inner-spin-button,
        input[type=number]::-webkit-outer-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }
    </style>
</head>

<body class="bg-bg-dark text-white font-display flex h-screen overflow-hidden">

    <?php require_once ROOT_PATH . '/app/Views/admin/layout/sidebar.php'; ?>

    <div class="flex-1 min-w-0 flex flex-col h-screen overflow-hidden">
        <?php // require_once ROOT_PATH . '/app/Views/admin/layout/header.php'; 
        ?>

        <main class="flex-1 overflow-y-auto p-4 md:p-8 custom-scrollbar">

            <div class="mb-6">
                <div class="flex items-center gap-2 text-sm text-gray-400 mb-1">
                    <span>Quản lý Nội dung</span>
                    <i class="fa-solid fa-chevron-right text-[10px]"></i>
                    <span>Khuyến mãi</span>
                    <i class="fa-solid fa-chevron-right text-[10px]"></i>
                    <span class="text-white font-bold">Tạo mới</span>
                </div>
                <h1 class="text-3xl font-bold text-white">Tạo chương trình Khuyến mãi</h1>
                <p class="text-sm text-gray-400 mt-1">Thiết lập các thông số chi tiết cho chiến dịch giảm giá mới.</p>
            </div>

            <div class="bg-card-dark border border-border-dark rounded-xl overflow-hidden max-w-5xl shadow-xl">

                <div class="px-6 py-4 border-b border-border-dark flex justify-between items-center bg-[#102a20]">
                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-tags text-primary"></i>
                        <h3 class="font-bold text-lg">Thông tin chương trình</h3>
                    </div>
                    <span class="px-3 py-1 rounded-full bg-blue-500/10 text-blue-400 text-xs font-bold border border-blue-500/20">Bản nháp</span>
                </div>

                <form action="index.php?page=admin-content-promotion-create" method="POST" class="p-8 space-y-8">

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div class="md:col-span-2">
                            <label class="block text-sm font-bold text-gray-300 mb-2">Tên chương trình <span class="text-red-500">*</span></label>
                            <input type="text" name="name" required placeholder="VD: Giảm giá Sách thiếu nhi hè 2024"
                                class="w-full bg-input-dark border border-border-dark rounded-lg px-4 py-3 text-sm focus:ring-1 focus:ring-primary focus:border-primary text-white placeholder-gray-500">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-300 mb-2">Mã giảm giá (Coupon)</label>
                            <div class="relative">
                                <input type="text" name="code" required placeholder="KIDBOOK20"
                                    class="w-full bg-input-dark border border-border-dark rounded-lg pl-4 pr-10 py-3 text-sm font-mono font-bold text-primary uppercase focus:ring-1 focus:ring-primary focus:border-primary placeholder-gray-600">
                                <i class="fa-regular fa-copy absolute right-4 top-1/2 -translate-y-1/2 text-gray-500"></i>
                            </div>
                            <p class="text-[10px] text-gray-500 mt-1.5 ml-1">Để trống nếu áp dụng tự động.</p>
                        </div>
                    </div>

                    <div class="border-t border-border-dark"></div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-x-12 gap-y-8">

                        <div>
                            <h4 class="text-sm font-bold text-white uppercase mb-5 tracking-wider">THỜI GIAN ÁP DỤNG</h4>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-medium text-gray-400 mb-2 ml-1">Ngày bắt đầu</label>
                                    <input type="datetime-local" name="start_date" required
                                        class="w-full bg-input-dark border border-border-dark rounded-lg px-3 py-2.5 text-sm text-white focus:ring-primary focus:border-primary cursor-pointer">
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-gray-400 mb-2 ml-1">Ngày kết thúc</label>
                                    <input type="datetime-local" name="end_date" required
                                        class="w-full bg-input-dark border border-border-dark rounded-lg px-3 py-2.5 text-sm text-white focus:ring-primary focus:border-primary cursor-pointer">
                                </div>
                            </div>
                        </div>

                        <div>
                            <h4 class="text-sm font-bold text-white uppercase mb-5 tracking-wider">GIÁ TRỊ KHUYẾN MÃI</h4>
                            <div class="grid grid-cols-5 gap-4">
                                <div class="col-span-2">
                                    <label class="block text-xs font-medium text-gray-400 mb-2 ml-1">Loại giảm giá</label>
                                    <select name="discount_type" class="w-full bg-input-dark border border-border-dark rounded-lg px-3 py-2.5 text-sm text-white focus:ring-primary focus:border-primary cursor-pointer">
                                        <option value="percent">Phần trăm (%)</option>
                                        <option value="fixed">Số tiền (VNĐ)</option>
                                    </select>
                                </div>
                                <div class="col-span-3">
                                    <label class="block text-xs font-medium text-gray-400 mb-2 ml-1">Giá trị</label>
                                    <div class="relative">
                                        <input type="number" name="discount_value" required placeholder="10"
                                            class="w-full bg-input-dark border border-border-dark rounded-lg pl-3 pr-8 py-2.5 text-sm text-white font-bold focus:ring-primary focus:border-primary placeholder-gray-500">
                                        <span class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 text-xs select-none">%</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="border-t border-border-dark"></div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-x-12 gap-y-8">

                        <div>
                            <h4 class="text-sm font-bold text-white uppercase mb-5 tracking-wider">ĐIỀU KIỆN ÁP DỤNG</h4>
                            <div class="space-y-4">
                                <div>
                                    <select class="w-full bg-input-dark border border-border-dark rounded-lg px-3 py-2.5 text-sm text-white focus:ring-primary focus:border-primary cursor-pointer">
                                        <option>Tổng đơn hàng tối thiểu</option>
                                    </select>
                                </div>
                                <input type="number" name="min_order_value" placeholder="Nhập giá trị (VD: 200000)"
                                    class="w-full bg-input-dark border border-border-dark rounded-lg px-3 py-2.5 text-sm text-white focus:ring-primary focus:border-primary placeholder-gray-500">
                            </div>
                        </div>

                        <div>
                            <h4 class="text-sm font-bold text-white uppercase mb-5 tracking-wider">GIỚI HẠN SỬ DỤNG</h4>
                            <div class="grid grid-cols-3 gap-4 mb-5">
                                <div class="col-span-1">
                                    <select class="w-full bg-input-dark border border-border-dark rounded-lg px-3 py-2.5 text-sm text-white focus:ring-primary focus:border-primary cursor-pointer text-center">
                                        <option>Lượt</option>
                                    </select>
                                </div>
                                <div class="col-span-2">
                                    <input type="number" name="usage_limit" placeholder="Không giới hạn"
                                        class="w-full bg-input-dark border border-border-dark rounded-lg px-3 py-2.5 text-sm text-white focus:ring-primary focus:border-primary placeholder-gray-500">
                                </div>
                            </div>

                            <div class="flex items-center ml-1">
                                <input id="active-checkbox" type="checkbox" name="is_active" checked
                                    class="w-4 h-4 text-primary bg-input-dark border-border-dark rounded focus:ring-primary focus:ring-offset-0 cursor-pointer">
                                <label for="active-checkbox" class="ml-2.5 text-sm font-medium text-gray-300 cursor-pointer select-none">Kích hoạt ngay sau khi lưu</label>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-6 border-t border-border-dark">
                        <a href="index.php?page=admin-content&tab=promotion" class="px-6 py-2.5 rounded-lg border border-gray-600 text-gray-300 hover:text-white hover:bg-white/5 transition-all text-sm font-medium">
                            Hủy bỏ
                        </a>
                        <button type="submit" class="px-6 py-2.5 rounded-lg bg-primary text-[#051a12] font-bold text-sm hover:bg-white transition-colors shadow-[0_0_15px_rgba(19,236,109,0.3)] flex items-center gap-2">
                            <i class="fa-solid fa-floppy-disk"></i> Lưu chương trình
                        </button>
                    </div>

                </form>
            </div>

            <p class="text-center text-[10px] text-gray-600 mt-8 mb-4">© 2024 BookStore Admin. All rights reserved.</p>

        </main>
    </div>
</body>

</html>