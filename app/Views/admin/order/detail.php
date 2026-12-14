<!DOCTYPE html>
<html class="dark" lang="vi">

<head>
    <style>
        /* Mặc định ẩn mẫu hóa đơn trên màn hình web */
        #printable-invoice {
            display: none;
        }

        /* KHI BẤM IN */
        @media print {

            /* 1. Ẩn toàn bộ giao diện Admin hiện tại */
            body * {
                visibility: hidden;
            }

            /* 2. Ẩn các thanh cuộn để tránh lỗi trang trắng */
            html,
            body {
                height: auto;
                overflow: visible !important;
                background: white !important;
                color: black !important;
            }

            /* 3. Chỉ hiện vùng hóa đơn */
            #printable-invoice,
            #printable-invoice * {
                visibility: visible;
            }

            /* 4. Căn chỉnh hóa đơn vào đúng khung giấy A4 */
            #printable-invoice {
                display: block !important;
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
                padding: 20px;
                background: white;
                color: black;
                font-family: 'Times New Roman', Times, serif;
                /* Font chữ chuẩn văn bản */
            }

            /* Tắt các shadow/màu nền tối của Tailwind */
            .bg-card-dark,
            .bg-bg-dark {
                background-color: white !important;
                color: black !important;
                border: none !important;
            }
        }
    </style>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Chi tiết đơn hàng #<?= e($order['id']) ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        primary: "#13ec6d",
                        "bg-dark": "#051a12",
                        "card-dark": "#0b2419",
                        "border-dark": "#1f4234"
                    },
                    fontFamily: {
                        display: ["Be Vietnam Pro", "sans-serif"]
                    }
                }
            }
        };
    </script>
</head>

<body class="bg-bg-dark text-white font-display flex h-screen overflow-hidden">

    <?php require_once ROOT_PATH . '/app/Views/admin/layout/sidebar.php'; ?>

    <div class="flex-1 min-w-0 flex flex-col h-screen overflow-hidden">
        <?php require_once ROOT_PATH . '/app/Views/admin/layout/header.php'; ?>

        <main class="flex-1 overflow-y-auto p-6 md:p-8 custom-scrollbar">

            <div class="flex items-center gap-2 text-sm text-gray-400 mb-6">
                <span>Admin</span> <i class="fa-solid fa-chevron-right text-[10px]"></i>
                <span>Quản lý Đơn hàng</span> <i class="fa-solid fa-chevron-right text-[10px]"></i>
                <span class="text-primary font-bold">#ORD-<?= e($order['id']) ?></span>
            </div>

            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-8">
                <div>
                    <h1 class="text-3xl font-bold flex items-center gap-3">
                        Đơn hàng #<?= e($order['id']) ?>
                        <?php
                        $badgeColor = match ($order['status_code']) {
                            1 => 'text-orange-500 bg-orange-500/10 border-orange-500/20',
                            2 => 'text-blue-500 bg-blue-500/10 border-blue-500/20',
                            3 => 'text-green-500 bg-green-500/10 border-green-500/20',
                            0 => 'text-red-500 bg-red-500/10 border-red-500/20',
                            default => 'text-gray-400 bg-gray-500/10 border-gray-500/20'
                        };
                        ?>
                        <span class="px-3 py-1 rounded-full text-xs font-bold border <?= e($badgeColor) ?>">
                            <?= e($order['status_text']) ?>
                        </span>
                    </h1>
                    <div class="flex items-center gap-2 text-gray-400 text-sm mt-2">
                        <i class="fa-regular fa-calendar"></i> Đặt ngày <?= e($order['date']) ?>
                    </div>
                </div>

                <div class="flex gap-3">
                    <button onclick="window.print()" class="px-4 py-2 bg-white text-black border rounded hover:bg-gray-100 flex items-center gap-2">
                        <i class="fa-solid fa-print"></i> In Hóa Đơn
                    </button>

                    <form id="order-action-form" action="index.php?page=admin-order-update-status" method="POST" class="hidden">
                        <input type="hidden" name="order_id" value="<?= e($order['id']) ?>">
                        <input type="hidden" name="action" id="action-input">
                    </form>

                    <?php
                    $badgeColor = match ($order['status_code']) {
                        'pending'   => 'text-orange-500 bg-orange-500/10 border-orange-500/20', // Chờ xử lý
                        'processing' => 'text-blue-500 bg-blue-500/10 border-blue-500/20',   // Đang đóng gói
                        'shipping'  => 'text-purple-500 bg-purple-500/10 border-purple-500/20', // Đang giao
                        'completed' => 'text-green-500 bg-green-500/10 border-green-500/20', // Hoàn thành
                        'cancelled' => 'text-red-500 bg-red-500/10 border-red-500/20',       // Đã hủy
                        default     => 'text-gray-400 bg-gray-500/10 border-gray-500/20'
                    };
                    ?>
                    <span class="px-3 py-1 rounded-full text-xs font-bold border <?= e($badgeColor) ?>">
                        <?= e($order['status_text']) ?>
                    </span>


                    <?php if ($order['status_code'] === 'pending'): ?>
                        <button onclick="confirmAction('approve')" class="px-5 py-2 bg-primary text-[#051a12] rounded-lg text-sm font-bold hover:bg-white transition-all shadow-[0_0_15px_rgba(19,236,109,0.4)] flex items-center gap-2">
                            <i class="fa-solid fa-check"></i> Duyệt Đơn
                        </button>
                        <button onclick="confirmAction('cancel')" class="px-5 py-2 bg-red-500/10 text-red-500 border border-red-500/20 rounded-lg text-sm font-bold hover:bg-red-500 hover:text-white transition-all flex items-center gap-2">
                            Hủy Đơn
                        </button>

                    <?php elseif ($order['status_code'] === 'shipping'): ?>
                        <button onclick="confirmAction('complete')" class="px-5 py-2 bg-blue-500 text-white rounded-lg text-sm font-bold hover:bg-blue-400 transition-all shadow-[0_0_15px_rgba(59,130,246,0.4)] flex items-center gap-2">
                            <i class="fa-solid fa-box-open"></i> Xác nhận Hoàn thành
                        </button>
                    <?php endif; ?>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                <div class="lg:col-span-2 space-y-6">
                    <div class="bg-card-dark border border-border-dark rounded-xl overflow-hidden shadow-lg">
                        <div class="p-5 border-b border-border-dark flex justify-between items-center bg-[#0f291e]">
                            <h3 class="font-bold text-lg">Sản phẩm đã đặt</h3>
                            <span class="text-sm text-gray-400"><?= count($order['items']) ?> sản phẩm</span>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="w-full min-w-[480px] text-sm text-left">
                                <thead class="text-xs text-gray-500 uppercase bg-[#0b2419] border-b border-border-dark">
                                    <tr>
                                        <th class="px-6 py-4">Sản phẩm</th>
                                        <th class="px-6 py-4 text-center">SL</th>
                                        <th class="px-6 py-4 text-right">Đơn giá</th>
                                        <th class="px-6 py-4 text-right">Thành tiền</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-border-dark bg-card-dark">
                                    <?php if (!empty($order['items'])): ?>
                                        <?php foreach ($order['items'] as $item): ?>
                                            <tr class="hover:bg-[#143326] transition-colors">
                                                <td class="px-6 py-4">
                                                    <div class="flex gap-4 items-center">
                                                        <img src="<?= e($item['image']) ?>"
                                                            onerror="this.src='https://placehold.co/50x70?text=No+Img'"
                                                            class="w-12 h-16 object-cover rounded border border-border-dark shadow-sm">

                                                        <div>
                                                            <p class="font-bold text-white text-base"><?= e($item['name']) ?></p>
                                                            <?php if (isset($item['author']) && $item['author'] !== ''): ?>
                                                                <p class="text-xs text-gray-500 mt-0.5"><?= e($item['author']) ?></p>
                                                            <?php endif; ?>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="px-6 py-4 text-center text-gray-300"><?= e($item['qty']) ?></td>
                                                <td class="px-6 py-4 text-right text-gray-400"><?= number_format($item['price']) ?>đ</td>
                                                <td class="px-6 py-4 text-right font-bold text-primary text-base">
                                                    <?= number_format($item['price'] * $item['qty']) ?>đ
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="4" class="px-6 py-8 text-center text-gray-500 italic">
                                                Không có dữ liệu sản phẩm
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>

                        <div class="p-6 bg-[#0c261d] border-t border-border-dark">
                            <div class="w-full md:w-1/2 ml-auto space-y-3">
                                <div class="flex justify-between text-gray-400">
                                    <span>Tạm tính:</span>
                                    <span class="text-white font-medium"><?= number_format($order['subtotal']) ?>đ</span>
                                </div>
                                <div class="flex justify-between text-gray-400">
                                    <span>Phí vận chuyển:</span>
                                    <span class="text-white font-medium"><?= number_format($order['shipping_fee']) ?>đ</span>
                                </div>
                                <div class="flex justify-between text-gray-400">
                                    <span>Giảm giá:</span>
                                    <span class="text-primary font-medium">-<?= number_format($order['discount']) ?>đ</span>
                                </div>
                                <div class="h-px bg-border-dark my-2"></div>
                                <div class="flex justify-between items-center">
                                    <span class="text-white font-bold text-lg">Tổng cộng:</span>
                                    <span class="text-primary font-bold text-2xl"><?= number_format($order['total']) ?>đ</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-card-dark border border-border-dark rounded-xl p-6 shadow-lg">
                        <h3 class="font-bold text-lg mb-6">Tiến độ đơn hàng</h3>

                        <div class="relative pl-4 space-y-8">
                            <div class="absolute left-[26px] top-2 bottom-2 w-0.5 bg-gray-700 -z-10"></div>

                            <?php foreach ($order['timeline'] as $log): ?>
                                <div class="relative flex items-start gap-4 bg-card-dark z-10">
                                    <div class="w-10 h-10 rounded-full flex items-center justify-center border-2 bg-bg-dark 
                                        <?= e($log['active'] ? 'border-primary text-primary shadow-[0_0_10px_rgba(19,236,109,0.2)]' : 'border-gray-600 text-gray-600') ?>">
                                        <i class="fa-solid <?= e($log['icon'] ?? 'fa-circle') ?> text-sm"></i>
                                    </div>

                                    <div class="flex-1 pt-1">
                                        <div class="flex justify-between items-start">
                                            <h4 class="font-bold text-sm <?= e($log['active'] ? ($log['color'] ?? 'text-white') : 'text-gray-500') ?>">
                                                <?= e($log['status']) ?>
                                            </h4>
                                            <?php if ($log['active'] && !empty($log['time'])): ?>
                                                <span class="text-xs text-gray-400 font-mono bg-[#143326] px-2 py-1 rounded">
                                                    <?= e($log['time']) ?>
                                                </span>
                                            <?php endif; ?>
                                        </div>
                                        <p class="text-xs text-gray-500 mt-1"><?= e($log['desc']) ?></p>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <div class="space-y-6">
                    <div class="bg-card-dark border border-border-dark rounded-xl p-6 shadow-lg">
                        <h3 class="font-bold text-lg mb-4">Thông tin khách hàng</h3>
                        <div class="flex items-center gap-4 mb-6 pb-6 border-b border-border-dark">
                            <div class="w-12 h-12 rounded-full bg-blue-500/20 text-blue-500 flex items-center justify-center text-xl">
                                <i class="fa-solid fa-user"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-white text-lg"><?= e($order['customer']['name']) ?></h4>
                                <span class="text-xs px-2 py-0.5 rounded bg-gray-700 text-gray-300"><?= e($order['customer']['role']) ?></span>
                            </div>
                        </div>
                        <div class="space-y-4">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded bg-input-dark flex items-center justify-center text-blue-400 text-sm">
                                    <i class="fa-solid fa-envelope"></i>
                                </div>
                                <div class="overflow-hidden">
                                    <p class="text-xs text-gray-500">Email</p>
                                    <p class="text-sm text-gray-200 truncate"><?= e($order['customer']['email']) ?></p>
                                </div>
                            </div>
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded bg-input-dark flex items-center justify-center text-green-400 text-sm">
                                    <i class="fa-solid fa-phone"></i>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500">Số điện thoại</p>
                                    <p class="text-sm text-gray-200 font-mono"><?= e($order['customer']['phone']) ?></p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-card-dark border border-border-dark rounded-xl p-6 shadow-lg">
                        <h3 class="font-bold text-lg mb-4">Địa chỉ giao hàng</h3>
                        <div class="flex gap-3">
                            <i class="fa-solid fa-location-dot text-orange-500 mt-1 text-lg"></i>
                            <div>
                                <p class="text-xs text-gray-500 mb-1">Địa chỉ nhận</p>
                                <p class="text-sm text-gray-200 leading-relaxed font-medium">
                                    <?= e($order['shipping']['address']) ?>
                                </p>
                            </div>
                        </div>
                        <div class="mt-4 pt-4 border-t border-border-dark">
                            <div class="flex gap-3">
                                <i class="fa-solid fa-truck-fast text-purple-500 mt-1"></i>
                                <div>
                                    <p class="text-xs text-gray-500 mb-1">Phương thức vận chuyển</p>
                                    <p class="text-sm text-white font-bold"><?= e($order['shipping']['method']) ?></p>
                                    <p class="text-xs text-gray-500 mt-0.5">Dự kiến: <?= e($order['shipping']['estimate']) ?></p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-card-dark border border-border-dark rounded-xl p-6 shadow-lg">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="font-bold text-lg">Thanh toán</h3>
                            <?php 
                            $isPaid = ($order['payment']['status'] == 'Đã thanh toán');
                            ?>
                            <span class="px-2.5 py-1 rounded-full text-xs font-bold border <?= e($isPaid ? 'bg-green-500/10 text-green-400 border-green-500/30' : 'bg-yellow-500/10 text-yellow-400 border-yellow-500/30') ?>">
                                <?= e($order['payment']['status']) ?>
                            </span>
                        </div>

                        <div class="flex gap-3 mb-4">
                            <div class="w-10 h-10 rounded bg-input-dark flex items-center justify-center <?= e(($order['payment']['method'] === 'BANK') ? 'text-primary' : 'text-blue-400') ?> text-lg shrink-0">
                                <i class="<?= e(($order['payment']['method'] === 'BANK') ? 'fa-solid fa-qrcode' : 'fa-regular fa-credit-card') ?>"></i>
                            </div>
                            <div>
                                <p class="text-sm font-bold text-white">
                                    <?= e(($order['payment']['method'] === 'BANK') ? 'Chuyển khoản VietQR (Vietcombank)' : 'Thanh toán khi nhận hàng (COD)') ?>
                                </p>
                                <?php if ($order['payment']['method'] === 'BANK'): ?>
                                    <p class="text-xs text-gray-400 mt-0.5">
                                        STK: <span class="font-mono text-white font-bold">3942368039</span> - <span class="text-primary font-bold">HUYNH NGOC THANG</span>
                                    </p>
                                <?php else: ?>
                                    <p class="text-xs text-gray-400 mt-0.5">Thu tiền mặt khi giao hàng tận nơi</p>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- ẢNH BIÊN LAI CHUYỂN KHOẢN (NẾU CÓ) -->
                        <?php 
                        $proofImg = $order['payment']['proof'] ?? ($order['payment_proof'] ?? null);
                        ?>
                        <?php if (!empty($proofImg)): ?>
                            <div class="mb-4 p-3 bg-input-dark/70 border border-border-dark rounded-xl">
                                <div class="flex items-center justify-between mb-2">
                                    <span class="text-xs text-gray-400 font-bold flex items-center gap-1.5">
                                        <i class="fa-solid fa-image text-primary"></i> Biên lai của khách
                                    </span>
                                    <a href="<?= htmlspecialchars($proofImg) ?>" target="_blank" class="text-[11px] text-primary hover:underline font-bold">
                                        Mở ảnh lớn <i class="fa-solid fa-arrow-up-right-from-square text-[9px]"></i>
                                    </a>
                                </div>
                                <a href="<?= htmlspecialchars($proofImg) ?>" target="_blank" class="block rounded-lg overflow-hidden border border-border-dark group relative">
                                    <img src="<?= htmlspecialchars($proofImg) ?>" alt="Biên lai thanh toán" class="w-full max-h-48 object-contain bg-black/40 rounded-lg group-hover:scale-105 transition-transform duration-300">
                                </a>
                            </div>
                        <?php elseif ($order['payment']['method'] === 'BANK'): ?>
                            <div class="mb-4 p-3 bg-yellow-500/10 border border-yellow-500/20 rounded-xl flex items-center gap-2 text-yellow-400 text-xs">
                                <i class="fa-solid fa-triangle-exclamation text-sm shrink-0"></i>
                                <span>Khách chưa tải ảnh biên lai lên hệ thống. Hãy kiểm tra biến động số dư tài khoản <b>3942368039</b>.</span>
                            </div>
                        <?php endif; ?>

                        <!-- NÚT THAO TÁC TRẠNG THÁI THANH TOÁN DÀNH CHO ADMIN -->
                        <div class="pt-2 border-t border-border-dark flex gap-2">
                            <?php if (!$isPaid): ?>
                                <button type="button" onclick="confirmAction('mark_paid')" class="flex-1 py-2 bg-primary/20 hover:bg-primary text-primary hover:text-black border border-primary/30 text-xs font-bold rounded-lg transition-all flex items-center justify-center gap-1.5">
                                    <i class="fa-solid fa-check-double"></i> Đã nhận tiền (Xác nhận TT)
                                </button>
                            <?php else: ?>
                                <button type="button" onclick="confirmAction('mark_unpaid')" class="flex-1 py-2 bg-yellow-500/10 hover:bg-yellow-500 hover:text-black text-yellow-400 border border-yellow-500/30 text-xs font-bold rounded-lg transition-all flex items-center justify-center gap-1.5">
                                    <i class="fa-solid fa-rotate-left"></i> Chuyển sang Chưa TT
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <footer class="text-center text-xs text-gray-600 mt-10 pb-4">
                © 2025 BookStore Admin System. All rights reserved.
            </footer>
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

        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background-color: #13ec6d;
        }
    </style>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function confirmAction(action) {
            let title, text, color, btnText;

            if (action === 'approve') {
                title = 'Duyệt đơn hàng?';
                text = "Đơn hàng sẽ chuyển sang trạng thái Đang giao hàng.";
                color = '#13ec6d';
                btnText = 'Duyệt ngay';
            } else if (action === 'cancel') {
                title = 'Hủy đơn hàng?';
                text = "Hành động này không thể hoàn tác!";
                color = '#ef4444';
                btnText = 'Xác nhận hủy';
            } else if (action === 'complete') { // Thêm case này
                title = 'Xác nhận hoàn thành?';
                text = "Xác nhận khách đã nhận được hàng và thanh toán xong.";
                color = '#3b82f6'; // Màu xanh dương
                btnText = 'Hoàn thành đơn';
            } else if (action === 'mark_paid') {
                title = 'Xác nhận đã nhận tiền?';
                text = "Chuyển trạng thái thanh toán của đơn hàng sang 'Đã thanh toán'.";
                color = '#13ec6d';
                btnText = 'Xác nhận đã nhận tiền';
            } else if (action === 'mark_unpaid') {
                title = 'Đổi sang chưa thanh toán?';
                text = "Chuyển trạng thái thanh toán về 'Chưa thanh toán'.";
                color = '#eab308';
                btnText = 'Chuyển trạng thái';
            }

            Swal.fire({
                title: title,
                text: text,
                icon: action === 'cancel' ? 'warning' : 'question',
                showCancelButton: true,
                confirmButtonColor: color,
                cancelButtonColor: '#374151',
                confirmButtonText: btnText,
                cancelButtonText: 'Đóng',
                background: '#0b2419',
                color: '#fff'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('action-input').value = action;
                    document.getElementById('order-action-form').submit();
                }
            })
        }
        // LOGIC TỰ ĐỘNG IN KHI MỞ TỪ TRANG DANH SÁCH
        document.addEventListener("DOMContentLoaded", function() {
            // 1. Lấy tham số từ URL
            const urlParams = new URLSearchParams(window.location.search);

            // 2. Kiểm tra nếu có tham số 'print=true'
            if (urlParams.get('print') === 'true') {
                // Đợi 500ms cho ảnh và font tải xong rồi mới bật in
                setTimeout(() => {
                    window.print();

                    // (Tùy chọn) Sau khi in xong/hủy in thì tự đóng tab cho gọn
                    // window.close(); 
                }, 500);
            }
        });

        // Hiển thị thông báo Toast nếu có session success
        <?php if (isset($_SESSION['success'])): ?>
            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
                background: '#0b2419',
                color: '#fff',
                didOpen: (toast) => {
                    toast.addEventListener('mouseenter', Swal.stopTimer)
                    toast.addEventListener('mouseleave', Swal.resumeTimer)
                }
            });

            Toast.fire({
                icon: <?= json_encode($_SESSION['toast_icon'] ?? 'success') ?>,
                title: <?= json_encode((string)$_SESSION['success'], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>
            });
            <?php unset($_SESSION['success'], $_SESSION['toast_icon']); ?>
        <?php endif; ?>
    </script>
    <div id="printable-invoice">
        <div class="flex justify-between items-start mb-8 border-b border-gray-300 pb-4">
            <div>
                <h1 class="text-3xl font-bold uppercase mb-2">HÓA ĐƠN BÁN HÀNG</h1>
                <p class="text-sm">Mã đơn: <strong>#ORD-<?= e($order['id']) ?></strong></p>
                <p class="text-sm">Ngày đặt: <?= e($order['date']) ?></p>
            </div>
            <div class="text-right">
                <h2 class="text-xl font-bold">NHÀ SÁCH ONLINE</h2>
                <p class="text-sm">Địa chỉ: 123 Đường Sách, TP. Quy Nhơn</p>
                <p class="text-sm">Hotline: 0355 608 016</p>
                <p class="text-sm">Email: hathibao2006@gmail.com</p>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-8 mb-8">
            <div>
                <h3 class="font-bold border-b border-gray-300 mb-2 pb-1">Người Mua Hàng</h3>
                <p>Họ tên: <strong><?= htmlspecialchars($order['customer']['name']) ?></strong></p>
                <p>Số điện thoại: <?= htmlspecialchars($order['customer']['phone']) ?></p>
                <p>Địa chỉ: <?= htmlspecialchars($order['shipping']['address']) ?></p>
            </div>
            <div>
                <h3 class="font-bold border-b border-gray-300 mb-2 pb-1">Thông Tin Thanh Toán</h3>
                <p>Phương thức: <?= htmlspecialchars($order['payment']['method']) ?></p>
                <p>Trạng thái: <?= htmlspecialchars($order['payment']['status']) ?></p>
            </div>
        </div>

        <table class="w-full mb-8 border-collapse">
            <thead>
                <tr class="border-b-2 border-black">
                    <th class="py-2 text-left">STT</th>
                    <th class="py-2 text-left">Tên Sách</th>
                    <th class="py-2 text-center">SL</th>
                    <th class="py-2 text-right">Đơn Giá</th>
                    <th class="py-2 text-right">Thành Tiền</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Sửa: $orderItems -> $order['items']
                if (!empty($order['items'])):
                    foreach ($order['items'] as $index => $item):
                        // Tính thành tiền từng món
                        $lineTotal = $item['price'] * $item['qty'];
                ?>
                        <tr class="border-b border-gray-200">
                            <td class="py-2 text-left"><?= e($index + 1) ?></td>
                            <td class="py-2 text-left font-bold"><?= htmlspecialchars($item['name']) ?></td>
                            <td class="py-2 text-center"><?= e($item['qty']) ?></td>
                            <td class="py-2 text-right"><?= number_format($item['price'], 0, ',', '.') ?>đ</td>
                            <td class="py-2 text-right"><?= number_format($lineTotal, 0, ',', '.') ?>đ</td>
                        </tr>
                <?php
                    endforeach;
                endif;
                ?>
            </tbody>
        </table>

        <div class="flex justify-end mb-12">
            <div class="w-1/2">
                <div class="flex justify-between py-1">
                    <span>Tạm tính:</span>
                    <span><?= number_format($order['subtotal'], 0, ',', '.') ?>đ</span>
                </div>
                <div class="flex justify-between py-1">
                    <span>Phí vận chuyển:</span>
                    <span><?= number_format($order['shipping_fee'], 0, ',', '.') ?>đ</span>
                </div>
                <div class="flex justify-between py-1">
                    <span>Giảm giá:</span>
                    <span>-<?= number_format($order['discount'], 0, ',', '.') ?>đ</span>
                </div>
                <div class="flex justify-between py-2 border-t border-black font-bold text-xl mt-2">
                    <span>TỔNG CỘNG:</span>
                    <span><?= number_format($order['total'], 0, ',', '.') ?>đ</span>
                </div>
                <div class="text-right text-xs italic mt-1">
                    (Số tiền viết bằng chữ: ........................................................................)
                </div>
            </div>
        </div>

        <div class="flex justify-between text-center mt-12">
            <div>
                <p class="font-bold">Người Mua Hàng</p>
                <p class="text-xs italic">(Ký, ghi rõ họ tên)</p>
            </div>
            <div>
                <p class="text-sm italic mb-2">Ngày <?= date('d') ?> tháng <?= date('m') ?> năm <?= date('Y') ?></p>
                <p class="font-bold">Người Bán Hàng</p>
                <p class="text-xs italic">(Ký, đóng dấu)</p>
            </div>
        </div>
    </div>
</body>

</html>