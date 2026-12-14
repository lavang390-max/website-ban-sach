<!DOCTYPE html>
<html class="dark" lang="vi">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Chi tiết đơn hàng #<?= e($order['id']) ?></title>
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
    <style>
        .star-rating {
            display: flex;
            flex-direction: row-reverse;
            justify-content: center;
            gap: 4px;
        }

        .star-rating input {
            display: none;
        }

        .star-rating label {
            color: #555;
            cursor: pointer;
            font-size: 24px;
            transition: all 0.2s;
        }

        .star-rating :checked~label,
        .star-rating label:hover,
        .star-rating label:hover~label {
            color: #fbbf24;
        }
    </style>
</head>

<body class="bg-bg-dark text-white font-display">

    <?php require_once ROOT_PATH . '/app/Views/layout/header.php'; ?>

    <div class="container mx-auto px-4 py-8">
        <a href="index.php?page=my-orders" class="inline-flex items-center text-gray-400 hover:text-primary mb-6 transition-colors font-bold text-sm">
            <i class="fa-solid fa-arrow-left mr-2"></i> Quay lại lịch sử
        </a>

        <div class="bg-card-dark border border-border-dark rounded-2xl overflow-hidden p-6 mb-6">
            <div class="flex justify-between items-start border-b border-border-dark pb-4 mb-4">
                <div>
                    <h1 class="text-2xl font-bold mb-1">Đơn hàng #<?= e($order['id']) ?></h1>
                    <p class="text-gray-400 text-sm"><?= e($order['created_at'] ?? 'Ngày đặt: N/A') ?></p>
                </div>
                <div class="text-right">
                    <span class="block text-primary font-bold text-xl"><?= number_format($order['total_amount'] ?? 0) ?> đ</span>
                    <span class="inline-block mt-1 px-3 py-1 rounded-full text-xs font-bold uppercase bg-primary/10 text-primary border border-primary/20">
                        <?= e($order['status']) ?>
                    </span>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <!-- Thông tin nhận hàng -->
                <div class="bg-input-dark/50 border border-border-dark rounded-xl p-4 space-y-2 text-sm text-gray-300">
                    <h3 class="text-sm font-bold text-primary flex items-center gap-2 border-b border-border-dark pb-2">
                        <i class="fa-solid fa-location-dot"></i> Địa chỉ giao hàng
                    </h3>
                    <p><span class="text-gray-400">Người nhận:</span> <b class="text-white"><?= htmlspecialchars($order['customer_name'] ?? ($_SESSION['user']['name'] ?? '')) ?></b></p>
                    <p><span class="text-gray-400">Số điện thoại:</span> <b class="text-white font-mono"><?= htmlspecialchars($order['customer_phone'] ?? ($_SESSION['user']['phone'] ?? '')) ?></b></p>
                    <p><span class="text-gray-400">Địa chỉ:</span> <span class="text-gray-200"><?= htmlspecialchars($order['shipping_address'] ?? 'Nhận tại cửa hàng') ?></span></p>
                    <?php if (!empty($order['note'])): ?>
                        <p><span class="text-gray-400">Ghi chú:</span> <span class="italic text-gray-300">"<?= htmlspecialchars($order['note']) ?>"</span></p>
                    <?php endif; ?>
                </div>

                <!-- Phương thức & Trạng thái thanh toán -->
                <div class="bg-input-dark/50 border border-border-dark rounded-xl p-4 space-y-3 text-sm text-gray-300">
                    <h3 class="text-sm font-bold text-primary flex items-center gap-2 border-b border-border-dark pb-2">
                        <i class="fa-solid fa-credit-card"></i> Thông tin thanh toán
                    </h3>
                    <div class="flex items-center justify-between">
                        <span class="text-gray-400">Hình thức:</span>
                        <b class="text-white">
                            <?= e((($order['payment_method'] ?? 'COD') === 'BANK') ? 'Chuyển khoản VietQR (Vietcombank)' : 'Thanh toán khi nhận hàng (COD)') ?>
                        </b>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-gray-400">Trạng thái:</span>
                        <?php 
                        $isPaid = (($order['payment_status'] ?? '') === 'paid' || ($order['payment_status'] ?? '') == 1);
                        ?>
                        <span class="px-2.5 py-0.5 rounded text-xs font-bold <?= e($isPaid ? 'bg-green-500/10 text-green-400 border border-green-500/20' : 'bg-yellow-500/10 text-yellow-400 border border-yellow-500/20') ?>">
                            <?= e($isPaid ? 'Đã thanh toán' : 'Chưa thanh toán') ?>
                        </span>
                    </div>

                    <?php if (($order['payment_method'] ?? '') === 'BANK'): ?>
                        <!-- Box Vietcombank & Biên lai -->
                        <div class="pt-2 border-t border-border-dark space-y-2">
                            <button type="button" onclick="document.getElementById('bankQrModal').classList.remove('hidden')" 
                                    class="w-full py-2 bg-primary/20 hover:bg-primary text-primary hover:text-black border border-primary/30 text-xs font-bold rounded-xl transition-all flex items-center justify-center gap-2 shadow-sm">
                                <i class="fa-solid fa-qrcode"></i> Xem mã QR & Thông tin Chuyển khoản
                            </button>

                            <?php if (!empty($order['payment_proof'])): ?>
                                <div class="p-2.5 bg-[#0b2419] border border-primary/30 rounded-xl flex items-center justify-between">
                                    <div class="flex items-center gap-2.5">
                                        <a href="<?= htmlspecialchars($order['payment_proof']) ?>" target="_blank" class="block size-10 rounded-lg overflow-hidden border border-primary/40 shrink-0">
                                            <img src="<?= htmlspecialchars($order['payment_proof']) ?>" alt="Biên lai" class="w-full h-full object-cover">
                                        </a>
                                        <div class="text-xs">
                                            <span class="text-primary font-bold block"><i class="fa-solid fa-check"></i> Đã gửi biên lai</span>
                                            <span class="text-[11px] text-gray-400">Đang chờ nhân viên đối soát</span>
                                        </div>
                                    </div>
                                    <a href="<?= htmlspecialchars($order['payment_proof']) ?>" target="_blank" class="text-xs text-primary hover:underline font-bold">
                                        Xem ảnh
                                    </a>
                                </div>
                            <?php else: ?>
                                <div class="p-3 bg-[#0b2419] border border-border-dark rounded-xl space-y-2">
                                    <span class="text-xs text-yellow-400 font-bold block">
                                        <i class="fa-solid fa-cloud-arrow-up"></i> Gửi biên lai chuyển khoản:
                                    </span>
                                    <form action="index.php?page=upload-payment-proof" method="POST" enctype="multipart/form-data" class="flex gap-2">
                                        <input type="hidden" name="order_id" value="<?= (int)$order['id'] ?>">
                                        <input type="hidden" name="order_code" value="<?= htmlspecialchars($order['order_code'] ?? ('ORD-' . $order['id'])) ?>">
                                        <input type="hidden" name="redirect" value="order-detail&id=<?= (int)$order['id'] ?>">
                                        <input type="file" name="payment_proof" accept="image/*" required 
                                               class="w-full text-[11px] text-gray-400 file:mr-2 file:py-1 file:px-2 file:rounded-lg file:border-0 file:text-[11px] file:font-bold file:bg-border-dark file:text-white cursor-pointer bg-input-dark border border-border-dark rounded-lg p-1">
                                        <button type="submit" class="px-3 py-1 bg-primary text-black text-xs font-bold rounded-lg hover:bg-white transition-all shrink-0">
                                            Gửi
                                        </button>
                                    </form>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="overflow-x-auto">
            <table class="w-full min-w-[520px] text-sm text-left">
                <thead class="text-xs text-gray-500 uppercase bg-input-dark/50">
                    <tr>
                        <th class="px-4 py-3">Sản phẩm</th>
                        <th class="px-4 py-3 text-center">Số lượng</th>
                        <th class="px-4 py-3 text-right">Giá</th>
                        <th class="px-4 py-3 text-center">Hành động</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border-dark">
                    <?php foreach ($orderItems as $item): ?>
                        <tr>
                            <td class="px-4 py-4">
                                <div class="flex items-center gap-3">
                                    <img src="<?= e($item['book_image'] ?? 'https://via.placeholder.com/50') ?>" class="w-12 h-16 object-cover rounded bg-white/5">
                                    <span class="font-bold"><?= e($item['book_name']) ?></span>
                                </div>
                            </td>
                            <td class="px-4 py-4 text-center"><?= e($item['quantity']) ?></td>
                            <td class="px-4 py-4 text-right font-bold text-gray-300"><?= number_format($item['price']) ?> đ</td>

                            <td class="px-4 py-4 text-center">
                                <?php if ($order['status'] == 'completed'): ?>
                                    <?php
                                    // Kiểm tra đã đánh giá chưa bằng Model bạn đã có
                                    // Bỏ $order['id'] đi, chỉ giữ lại User ID và Book ID
                                    $hasReviewed = $reviewModel->hasReviewed($_SESSION['user']['id'], $item['book_id']); ?>

                                    <?php if ($hasReviewed): ?>
                                        <button disabled class="text-gray-500 text-xs font-bold cursor-not-allowed px-3 py-1.5 border border-border-dark rounded-lg bg-input-dark">
                                            <i class="fa-solid fa-check"></i> Đã đánh giá
                                        </button>
                                    <?php else: ?>
                                        <button onclick="openReviewModal(<?= e($item['book_id']) ?>)"
                                            class="bg-primary hover:bg-green-400 text-black text-xs font-bold px-3 py-1.5 rounded-lg transition-colors shadow-lg shadow-primary/20">
                                            <i class="fa-solid fa-star"></i> Đánh giá
                                        </button>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            </div>

            <!-- Tổng kết tiền đơn hàng -->
            <div class="mt-6 pt-4 border-t border-border-dark flex justify-end">
                <div class="w-full sm:w-72 space-y-2 text-sm text-gray-300">
                    <div class="flex justify-between">
                        <span class="text-gray-400">Tạm tính:</span>
                        <span><?= number_format((float)($order['subtotal'] ?? 0)) ?> đ</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-400">Phí vận chuyển:</span>
                        <span><?= ((float)($order['shipping_fee'] ?? 0) == 0) ? 'Miễn phí' : number_format((float)$order['shipping_fee']) . ' đ' ?></span>
                    </div>
                    <?php if (!empty($order['discount_amount']) && $order['discount_amount'] > 0): ?>
                        <div class="flex justify-between text-primary">
                            <span>Giảm giá:</span>
                            <span>-<?= number_format((float)$order['discount_amount']) ?> đ</span>
                        </div>
                    <?php endif; ?>
                    <div class="flex justify-between items-center text-base font-bold text-white pt-2 border-t border-border-dark">
                        <span>Tổng thanh toán:</span>
                        <span class="text-xl text-primary font-extrabold"><?= number_format((float)($order['total_amount'] ?? 0)) ?> đ</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="reviewModal" class="fixed inset-0 z-50 hidden">
        <div class="absolute inset-0 bg-black/80 backdrop-blur-sm transition-opacity" onclick="closeReviewModal()"></div>
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-full max-w-md bg-card-dark border border-border-dark rounded-2xl shadow-2xl p-6 transform transition-all">

            <h3 class="text-xl font-bold mb-4 text-center">Đánh giá sản phẩm</h3>

            <form action="index.php?page=submit-review" method="POST">
                <input type="hidden" name="order_id" value="<?= e($order['id']) ?>">
                <input type="hidden" name="book_id" id="modal_book_id">

                <div class="mb-6 text-center">
                    <p class="text-sm text-gray-400 mb-2">Bạn cảm thấy sản phẩm thế nào?</p>
                    <div class="star-rating">
                        <input type="radio" name="rating" id="star5" value="5" required><label for="star5" title="Tuyệt vời"><i class="fa-solid fa-star"></i></label>
                        <input type="radio" name="rating" id="star4" value="4"><label for="star4" title="Tốt"><i class="fa-solid fa-star"></i></label>
                        <input type="radio" name="rating" id="star3" value="3"><label for="star3" title="Bình thường"><i class="fa-solid fa-star"></i></label>
                        <input type="radio" name="rating" id="star2" value="2"><label for="star2" title="Tệ"><i class="fa-solid fa-star"></i></label>
                        <input type="radio" name="rating" id="star1" value="1"><label for="star1" title="Rất tệ"><i class="fa-solid fa-star"></i></label>
                    </div>
                </div>

                <div class="mb-5">
                    <textarea name="comment" rows="3" class="w-full bg-input-dark border border-border-dark rounded-xl p-3 text-sm text-white focus:border-primary focus:ring-1 focus:ring-primary outline-none placeholder-gray-600" placeholder="Hãy chia sẻ trải nghiệm của bạn..."></textarea>
                </div>

                <div class="flex gap-3">
                    <button type="button" onclick="closeReviewModal()" class="flex-1 bg-gray-700 hover:bg-gray-600 text-white font-bold py-2.5 rounded-xl transition-colors">Đóng</button>
                    <button type="submit" class="flex-1 bg-primary hover:bg-green-400 text-black font-bold py-2.5 rounded-xl transition-colors">Gửi ngay</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Xem QR và Chuyển khoản Vietcombank -->
    <div id="bankQrModal" class="fixed inset-0 z-50 hidden">
        <div class="absolute inset-0 bg-black/80 backdrop-blur-sm transition-opacity" onclick="document.getElementById('bankQrModal').classList.add('hidden')"></div>
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-full max-w-lg bg-card-dark border border-primary/40 rounded-3xl shadow-2xl p-6 sm:p-8 transform transition-all max-h-[90vh] overflow-y-auto">
            <div class="flex items-center justify-between pb-3 border-b border-border-dark mb-4">
                <div class="flex items-center gap-2 text-primary font-bold text-base">
                    <i class="fa-solid fa-qrcode text-lg"></i>
                    <span>Thanh toán VietQR 24/7</span>
                </div>
                <button type="button" onclick="document.getElementById('bankQrModal').classList.add('hidden')" class="size-8 rounded-full bg-input-dark text-gray-400 hover:text-white flex items-center justify-center transition-colors">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <div class="flex flex-col items-center mb-5">
                <div class="p-2 bg-white/5 rounded-2xl border border-primary/30 max-w-[240px]">
                    <img src="assets/img/qr-payment.png" alt="Mã VietQR Vietcombank - Huỳnh Ngọc Thắng" class="w-full rounded-xl object-contain">
                </div>
                <span class="text-xs text-gray-400 mt-2 text-center">Quét bằng bất kỳ App Ngân hàng nào</span>
            </div>

            <div class="space-y-2.5 text-xs">
                <div class="bg-input-dark/70 border border-border-dark rounded-xl p-3 flex items-center justify-between">
                    <div>
                        <span class="text-gray-400 block">Ngân hàng thụ hưởng</span>
                        <span class="font-bold text-white text-sm">Vietcombank (Ngoại Thương)</span>
                    </div>
                    <span class="text-[10px] px-2 py-0.5 rounded bg-primary/10 text-primary border border-primary/20 font-bold">24/7</span>
                </div>

                <div class="bg-input-dark/70 border border-border-dark rounded-xl p-3 flex items-center justify-between">
                    <div>
                        <span class="text-gray-400 block">Số tài khoản</span>
                        <span class="font-mono font-extrabold text-white text-base">3942368039</span>
                    </div>
                    <button type="button" onclick="copyDetailText('3942368039', 'Đã sao chép số tài khoản!')" class="px-2.5 py-1 bg-border-dark hover:bg-primary hover:text-black rounded-lg font-bold transition-all text-white">
                        <i class="fa-regular fa-copy"></i> Copy
                    </button>
                </div>

                <div class="bg-input-dark/70 border border-border-dark rounded-xl p-3 flex items-center justify-between">
                    <div>
                        <span class="text-gray-400 block">Chủ tài khoản</span>
                        <span class="font-bold text-primary text-sm">HUYNH NGOC THANG</span>
                    </div>
                    <button type="button" onclick="copyDetailText('HUYNH NGOC THANG', 'Đã sao chép tên chủ tài khoản!')" class="px-2.5 py-1 bg-border-dark hover:bg-primary hover:text-black rounded-lg font-bold transition-all text-white">
                        <i class="fa-regular fa-copy"></i> Copy
                    </button>
                </div>

                <div class="bg-input-dark/70 border border-border-dark rounded-xl p-3 flex items-center justify-between">
                    <div>
                        <span class="text-gray-400 block">Số tiền</span>
                        <span class="font-bold text-primary text-sm"><?= number_format((float)($order['total_amount'] ?? 0)) ?> đ</span>
                    </div>
                    <button type="button" onclick="copyDetailText('<?= (int)($order['total_amount'] ?? 0) ?>', 'Đã sao chép số tiền!')" class="px-2.5 py-1 bg-border-dark hover:bg-primary hover:text-black rounded-lg font-bold transition-all text-white">
                        <i class="fa-regular fa-copy"></i> Copy
                    </button>
                </div>

                <div class="bg-primary/10 border border-primary/40 rounded-xl p-3 flex items-center justify-between">
                    <div>
                        <span class="text-primary font-bold block">Nội dung chuyển khoản</span>
                        <span class="font-mono font-extrabold text-white text-sm"><?= htmlspecialchars($order['order_code'] ?? ('ORD-' . $order['id'])) ?></span>
                    </div>
                    <button type="button" onclick="copyDetailText('<?= htmlspecialchars($order['order_code'] ?? ('ORD-' . $order['id'])) ?>', 'Đã sao chép nội dung chuyển khoản!')" class="px-2.5 py-1 bg-primary text-black hover:bg-white rounded-lg font-bold transition-all">
                        <i class="fa-regular fa-copy"></i> Copy
                    </button>
                </div>
            </div>

            <button type="button" onclick="document.getElementById('bankQrModal').classList.add('hidden')" class="w-full mt-5 py-2.5 bg-input-dark hover:bg-gray-700 text-white font-bold rounded-xl text-xs transition-colors">
                Đóng cửa sổ
            </button>
        </div>
    </div>

    <!-- Toast copy -->
    <div id="detail-toast" class="fixed bottom-6 right-6 z-50 transform translate-y-20 opacity-0 pointer-events-none transition-all duration-300 bg-[#0b2419] border border-primary text-white px-5 py-3 rounded-2xl shadow-2xl flex items-center gap-3">
        <div class="size-6 rounded-full bg-primary/20 text-primary flex items-center justify-center text-xs font-bold">
            <i class="fa-solid fa-check"></i>
        </div>
        <span id="detail-toast-msg" class="text-xs font-medium">Đã sao chép!</span>
    </div>

    <script>
        function openReviewModal(bookId) {
            document.getElementById('modal_book_id').value = bookId;
            document.getElementById('reviewModal').classList.remove('hidden');
        }

        function closeReviewModal() {
            document.getElementById('reviewModal').classList.add('hidden');
        }

        function copyDetailText(text, message) {
            if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(text).then(() => {
                    showDetailToast(message || 'Đã sao chép!');
                });
            } else {
                const textArea = document.createElement("textarea");
                textArea.value = text;
                textArea.style.position = "fixed";
                textArea.style.left = "-999999px";
                document.body.appendChild(textArea);
                textArea.focus();
                textArea.select();
                try {
                    document.execCommand('copy');
                    showDetailToast(message || 'Đã sao chép!');
                } catch (err) {
                    console.error(err);
                }
                document.body.removeChild(textArea);
            }
        }

        function showDetailToast(msg) {
            const toast = document.getElementById('detail-toast');
            const toastMsg = document.getElementById('detail-toast-msg');
            if (!toast) return;
            toastMsg.textContent = msg;
            toast.classList.remove('translate-y-20', 'opacity-0', 'pointer-events-none');
            setTimeout(() => {
                toast.classList.add('translate-y-20', 'opacity-0', 'pointer-events-none');
            }, 2500);
        }
    </script>

</body>

</html>