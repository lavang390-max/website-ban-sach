<?php require_once __DIR__ . '/../layout/header.php'; ?>

<div class="bg-[#051a12] min-h-screen text-white pb-16 font-display">
    <main class="max-w-[900px] mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-8">

        <!-- Banner xác nhận -->
        <div class="bg-[#0b2419] border border-[#1f4234] rounded-3xl p-8 text-center space-y-4 shadow-2xl relative overflow-hidden">
            <div class="absolute -top-12 -right-12 w-48 h-48 bg-primary/10 rounded-full blur-3xl pointer-events-none"></div>
            <div class="absolute -bottom-12 -left-12 w-48 h-48 bg-primary/10 rounded-full blur-3xl pointer-events-none"></div>

            <div class="size-20 bg-primary/20 text-primary border-2 border-primary rounded-full mx-auto flex items-center justify-center text-3xl shadow-[0_0_25px_rgba(19,236,109,0.4)] animate-bounce">
                <i class="fa-solid fa-check"></i>
            </div>

            <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight">Đặt Hàng Thành Công!</h1>
            <p class="text-gray-300 text-sm max-w-lg mx-auto">
                Cảm ơn bạn đã tin tưởng mua sắm tại <span class="text-primary font-bold">Nhà Sách Online</span>. Đơn hàng của bạn đã được ghi nhận và đang được chuẩn bị để giao đến bạn sớm nhất.
            </p>

            <div class="inline-flex items-center gap-2 px-5 py-2.5 bg-[#143326] border border-[#1f4234] rounded-full text-sm">
                <span class="text-gray-400">Mã đơn hàng:</span>
                <span class="text-primary font-mono font-bold text-base"><?= htmlspecialchars($order['order_code'] ?? ($orderCode ?? 'ORD-SUCCESS')) ?></span>
            </div>
        </div>

        <?php if (isset($_GET['msg']) && $_GET['msg'] === 'proof_uploaded'): ?>
            <!-- Thông báo upload thành công -->
            <div class="bg-primary/10 border border-primary/30 rounded-2xl p-4 flex items-center gap-3 text-primary animate-fade-in shadow-lg">
                <i class="fa-solid fa-circle-check text-2xl shrink-0"></i>
                <div class="text-sm">
                    <b class="font-bold">Đã gửi biên lai thanh toán thành công!</b>
                    <p class="text-gray-300 text-xs mt-0.5">Chúng tôi đã tiếp nhận và đang đối soát chuyển khoản. Đơn hàng của bạn sẽ sớm được duyệt.</p>
                </div>
            </div>
        <?php endif; ?>

        <?php if (!empty($order) && ($order['payment']['method'] ?? '') === 'BANK'): ?>
            <!-- KHUNG HƯỚNG DẪN THANH TOÁN QR VIETCOMBANK -->
            <div class="bg-[#0b2419] border-2 border-primary/40 rounded-3xl p-6 sm:p-8 space-y-6 shadow-2xl relative overflow-hidden">
                <div class="absolute -top-10 -right-10 w-40 h-40 bg-primary/10 rounded-full blur-2xl pointer-events-none"></div>

                <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 border-b border-[#1f4234] pb-4">
                    <div>
                        <span class="px-3 py-1 rounded-full text-xs font-bold bg-primary/20 text-primary border border-primary/30 inline-flex items-center gap-1.5 mb-2">
                            <i class="fa-solid fa-qrcode"></i> Thanh toán VietQR 24/7
                        </span>
                        <h2 class="text-xl sm:text-2xl font-bold text-white">Quét mã QR để hoàn tất thanh toán</h2>
                        <p class="text-xs text-gray-400 mt-1">Mở ứng dụng ngân hàng bất kỳ để quét mã hoặc chuyển khoản theo thông tin bên dưới</p>
                    </div>
                    <div class="text-left sm:text-right">
                        <span class="text-xs text-gray-400 block">Số tiền cần thanh toán</span>
                        <span class="text-2xl sm:text-3xl font-extrabold text-primary"><?= number_format((float)($order['total'] ?? 0), 0, ',', '.') ?>đ</span>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-12 gap-8 items-center">
                    <!-- Ảnh QR Code thực tế của Huỳnh Ngọc Thắng -->
                    <div class="md:col-span-5 flex flex-col items-center">
                        <div class="relative group p-2 bg-white/5 rounded-3xl border border-primary/30 shadow-[0_0_30px_rgba(19,236,109,0.15)] max-w-[280px]">
                            <img src="assets/img/qr-payment.png" alt="Mã VietQR Vietcombank - Huỳnh Ngọc Thắng" class="w-full rounded-2xl object-contain shadow-md">
                            <a href="assets/img/qr-payment.png" download="QR_Thanh_Toan_<?= htmlspecialchars($order['order_code'] ?? 'DonHang') ?>.png" 
                               class="mt-3 w-full py-2 bg-[#143326] hover:bg-primary hover:text-black text-white text-xs font-bold rounded-xl transition-all flex items-center justify-center gap-2 border border-[#1f4234]">
                                <i class="fa-solid fa-download"></i> Tải ảnh mã QR
                            </a>
                        </div>
                        <p class="text-[11px] text-gray-400 mt-2 text-center">
                            <i class="fa-solid fa-shield-halved text-primary mr-1"></i> Quét được trên tất cả App ngân hàng & Ví điện tử
                        </p>
                    </div>

                    <!-- Bảng thông tin tài khoản & nút copy -->
                    <div class="md:col-span-7 space-y-3.5">
                        <div class="bg-[#143326]/70 border border-[#1f4234] rounded-xl p-3 flex items-center justify-between">
                            <div>
                                <span class="text-[11px] text-gray-400 block uppercase font-medium">Ngân hàng thụ hưởng</span>
                                <span class="text-sm font-bold text-white flex items-center gap-2">
                                    <i class="fa-solid fa-building-columns text-primary"></i> Vietcombank (Ngoại Thương Việt Nam)
                                </span>
                            </div>
                            <span class="px-2.5 py-1 text-[11px] font-bold rounded bg-primary/10 text-primary border border-primary/20">24/7 Miễn phí</span>
                        </div>

                        <div class="bg-[#143326]/70 border border-[#1f4234] rounded-xl p-3 flex items-center justify-between">
                            <div>
                                <span class="text-[11px] text-gray-400 block uppercase font-medium">Số tài khoản</span>
                                <span class="text-base sm:text-lg font-mono font-extrabold text-white tracking-wider">3942368039</span>
                            </div>
                            <button type="button" onclick="copyText('3942368039', 'Đã sao chép số tài khoản!')" 
                                    class="px-3 py-1.5 bg-[#1f4234] hover:bg-primary hover:text-black text-xs font-bold text-white rounded-lg transition-all flex items-center gap-1.5">
                                <i class="fa-regular fa-copy"></i> Sao chép
                            </button>
                        </div>

                        <div class="bg-[#143326]/70 border border-[#1f4234] rounded-xl p-3 flex items-center justify-between">
                            <div>
                                <span class="text-[11px] text-gray-400 block uppercase font-medium">Chủ tài khoản</span>
                                <span class="text-sm sm:text-base font-bold text-primary tracking-wide">HUYNH NGOC THANG</span>
                            </div>
                            <button type="button" onclick="copyText('HUYNH NGOC THANG', 'Đã sao chép tên chủ tài khoản!')" 
                                    class="px-3 py-1.5 bg-[#1f4234] hover:bg-primary hover:text-black text-xs font-bold text-white rounded-lg transition-all flex items-center gap-1.5">
                                <i class="fa-regular fa-copy"></i> Sao chép
                            </button>
                        </div>

                        <div class="bg-[#143326]/70 border border-[#1f4234] rounded-xl p-3 flex items-center justify-between">
                            <div>
                                <span class="text-[11px] text-gray-400 block uppercase font-medium">Số tiền cần chuyển</span>
                                <span class="text-base font-bold text-primary"><?= number_format((float)($order['total'] ?? 0), 0, ',', '.') ?>đ</span>
                            </div>
                            <button type="button" onclick="copyText('<?= (int)($order['total'] ?? 0) ?>', 'Đã sao chép số tiền!')" 
                                    class="px-3 py-1.5 bg-[#1f4234] hover:bg-primary hover:text-black text-xs font-bold text-white rounded-lg transition-all flex items-center gap-1.5">
                                <i class="fa-regular fa-copy"></i> Sao chép
                            </button>
                        </div>

                        <div class="bg-primary/10 border border-primary/40 rounded-xl p-3 flex items-center justify-between">
                            <div>
                                <span class="text-[11px] text-primary block uppercase font-bold">Nội dung chuyển khoản (bắt buộc)</span>
                                <span class="text-base font-mono font-extrabold text-white tracking-wider"><?= htmlspecialchars($order['order_code'] ?? ($orderCode ?? 'ORD')) ?></span>
                            </div>
                            <button type="button" onclick="copyText('<?= htmlspecialchars($order['order_code'] ?? ($orderCode ?? 'ORD')) ?>', 'Đã sao chép nội dung chuyển khoản!')" 
                                    class="px-3 py-1.5 bg-primary text-black hover:bg-white text-xs font-bold rounded-lg transition-all shadow-md flex items-center gap-1.5">
                                <i class="fa-regular fa-copy"></i> Sao chép
                            </button>
                        </div>
                    </div>
                </div>

                <!-- BẰNG CHỨNG BIÊN LAI THANH TOÁN -->
                <div class="border-t border-[#1f4234] pt-5">
                    <?php 
                    $proof = $order['payment']['proof'] ?? ($order['payment_proof'] ?? null);
                    if (!empty($proof)): 
                    ?>
                        <div class="bg-[#143326] border border-primary/30 rounded-2xl p-4 flex flex-col sm:flex-row items-center justify-between gap-4">
                            <div class="flex items-center gap-3">
                                <a href="<?= htmlspecialchars($proof) ?>" target="_blank" class="block size-16 rounded-xl overflow-hidden border border-primary/40 shrink-0 group relative">
                                    <img src="<?= htmlspecialchars($proof) ?>" alt="Biên lai thanh toán" class="w-full h-full object-cover">
                                    <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 flex items-center justify-center text-white text-xs transition-opacity">
                                        <i class="fa-solid fa-magnifying-glass-plus"></i>
                                    </div>
                                </a>
                                <div>
                                    <div class="inline-flex items-center gap-1.5 text-primary text-xs font-bold">
                                        <i class="fa-solid fa-circle-check"></i> Đã nhận ảnh biên lai chuyển khoản
                                    </div>
                                    <p class="text-xs text-gray-300 mt-0.5">Nhân viên sẽ đối soát giao dịch và duyệt đơn hàng cho bạn ngay.</p>
                                </div>
                            </div>
                            <a href="<?= htmlspecialchars($proof) ?>" target="_blank" class="px-4 py-2 bg-[#1f4234] hover:bg-primary hover:text-black text-xs font-bold rounded-xl text-white transition-all flex items-center gap-1.5">
                                <i class="fa-regular fa-image"></i> Xem biên lai gốc
                            </a>
                        </div>
                    <?php else: ?>
                        <!-- Form bổ sung ảnh biên lai nếu lúc checkout chưa gửi -->
                        <div class="bg-[#143326]/60 border border-[#1f4234] rounded-2xl p-5 space-y-3">
                            <div class="flex items-center gap-2 text-primary font-bold text-sm">
                                <i class="fa-solid fa-cloud-arrow-up"></i> Gửi ảnh chụp màn hình / Biên lai chuyển khoản
                            </div>
                            <p class="text-xs text-gray-300">
                                Nếu bạn đã hoàn tất chuyển khoản, hãy gửi ảnh chụp biên lai giao dịch để đơn hàng được duyệt ưu tiên nhanh nhất:
                            </p>
                            <form action="index.php?page=upload-payment-proof" method="POST" enctype="multipart/form-data" class="flex flex-col sm:flex-row items-center gap-3 pt-1">
                                <input type="hidden" name="order_id" value="<?= (int)($order['id'] ?? $orderId) ?>">
                                <input type="hidden" name="order_code" value="<?= htmlspecialchars($order['order_code'] ?? ($orderCode ?? '')) ?>">
                                <input type="hidden" name="redirect" value="order-success&id=<?= (int)($order['id'] ?? $orderId) ?>&code=<?= htmlspecialchars($order['order_code'] ?? ($orderCode ?? '')) ?>">

                                <div class="relative w-full sm:flex-1">
                                    <input type="file" name="payment_proof" id="success_proof_file" accept="image/*" required
                                           onchange="previewSuccessProof(this)"
                                           class="w-full text-xs text-gray-400 file:mr-3 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-[#1f4234] file:text-white hover:file:bg-primary hover:file:text-black cursor-pointer bg-[#0b2419] border border-[#1f4234] rounded-xl p-1.5 focus:outline-none">
                                </div>
                                <button type="submit" class="w-full sm:w-auto px-6 py-2.5 bg-primary text-black font-bold text-xs rounded-xl hover:bg-white transition-all shadow-md flex items-center justify-center gap-2 shrink-0">
                                    <i class="fa-solid fa-paper-plane"></i> Gửi xác nhận
                                </button>
                            </form>
                            <div id="success_proof_preview_wrap" class="hidden pt-2">
                                <div class="inline-flex items-center gap-3 p-2 bg-[#0b2419] border border-[#1f4234] rounded-xl">
                                    <img id="success_proof_preview" src="" alt="Xem trước biên lai" class="size-16 object-cover rounded-lg border border-primary/30">
                                    <span class="text-xs text-gray-300">Sẵn sàng tải lên</span>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>

        <?php if (!empty($order)): ?>
            <!-- Chi tiết đơn hàng -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <!-- Thông tin giao nhận -->
                <div class="bg-[#0b2419] border border-[#1f4234] rounded-2xl p-6 space-y-4">
                    <h3 class="text-base font-bold flex items-center gap-2 text-primary border-b border-[#1f4234] pb-3">
                        <i class="fa-solid fa-location-dot"></i> Thông tin nhận hàng
                    </h3>
                    <div class="space-y-2 text-sm text-gray-300">
                        <p><span class="text-gray-500 font-medium">Người nhận:</span> <b class="text-white"><?= htmlspecialchars($order['customer']['name'] ?? '') ?></b></p>
                        <p><span class="text-gray-500 font-medium">Số điện thoại:</span> <b class="text-white"><?= htmlspecialchars($order['customer']['phone'] ?? '') ?></b></p>
                        <p><span class="text-gray-500 font-medium">Email:</span> <?= htmlspecialchars($order['customer']['email'] ?? 'Không có') ?></p>
                        <p><span class="text-gray-500 font-medium">Địa chỉ giao:</span> <span class="text-gray-200"><?= htmlspecialchars($order['shipping']['address'] ?? '') ?></span></p>
                        <?php if (!empty($order['note'])): ?>
                            <p><span class="text-gray-500 font-medium">Ghi chú:</span> <span class="italic text-gray-300">"<?= htmlspecialchars($order['note']) ?>"</span></p>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Phương thức & Thanh toán -->
                <div class="bg-[#0b2419] border border-[#1f4234] rounded-2xl p-6 space-y-4">
                    <h3 class="text-base font-bold flex items-center gap-2 text-primary border-b border-[#1f4234] pb-3">
                        <i class="fa-solid fa-credit-card"></i> Thanh toán & Vận chuyển
                    </h3>
                    <div class="space-y-2 text-sm text-gray-300">
                        <p><span class="text-gray-500 font-medium">Hình thức:</span> <b class="text-white"><?= htmlspecialchars($order['payment']['method'] ?? 'COD') ?></b></p>
                        <p><span class="text-gray-500 font-medium">Trạng thái thanh toán:</span> <span class="px-2 py-0.5 rounded text-xs font-bold bg-yellow-500/10 text-yellow-400 border border-yellow-500/20"><?= htmlspecialchars($order['payment']['status'] ?? 'Chưa thanh toán') ?></span></p>
                        <p><span class="text-gray-500 font-medium">Trạng thái đơn:</span> <span class="px-2 py-0.5 rounded text-xs font-bold bg-orange-500/10 text-orange-400 border border-orange-500/20"><?= htmlspecialchars($order['status_text'] ?? 'Chờ xử lý') ?></span></p>
                        <p><span class="text-gray-500 font-medium">Thời gian đặt:</span> <?= htmlspecialchars($order['date'] ?? date('d/m/Y H:i')) ?></p>
                        <p><span class="text-gray-500 font-medium">Dự kiến giao:</span> <?= htmlspecialchars($order['shipping']['estimate'] ?? '') ?></p>
                    </div>
                </div>

            </div>

            <!-- Danh sách sản phẩm đã đặt -->
            <?php if (!empty($order['items'])): ?>
                <div class="bg-[#0b2419] border border-[#1f4234] rounded-2xl p-6 space-y-4">
                    <h3 class="text-base font-bold flex items-center gap-2 text-primary border-b border-[#1f4234] pb-3">
                        <i class="fa-solid fa-bag-shopping"></i> Sản phẩm đã đặt (<?= count($order['items']) ?>)
                    </h3>
                    <div class="divide-y divide-[#1f4234]">
                        <?php foreach ($order['items'] as $item): ?>
                            <div class="py-3 flex items-center justify-between gap-4">
                                <div class="flex items-center gap-3">
                                    <div class="size-12 rounded-lg bg-[#143326] border border-[#1f4234] overflow-hidden shrink-0 flex items-center justify-center">
                                        <?php if (!empty($item['image'])): ?>
                                            <img src="<?= htmlspecialchars($item['image']) ?>" class="w-full h-full object-cover">
                                        <?php else: ?>
                                            <i class="fa-solid fa-book text-gray-500"></i>
                                        <?php endif; ?>
                                    </div>
                                    <div>
                                        <h4 class="text-sm font-bold text-white"><?= htmlspecialchars($item['name'] ?? 'Sách') ?></h4>
                                        <p class="text-xs text-gray-400">Số lượng: <b class="text-primary"><?= (int)($item['qty'] ?? 1) ?></b> x <?= number_format((float)($item['price'] ?? 0), 0, ',', '.') ?>đ</p>
                                    </div>
                                </div>
                                <div class="text-sm font-bold text-white text-right">
                                    <?= number_format((float)($item['price'] ?? 0) * (int)($item['qty'] ?? 1), 0, ',', '.') ?>đ
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="border-t border-dashed border-[#1f4234] pt-4 space-y-2 text-sm text-gray-300">
                        <div class="flex justify-between">
                            <span>Tạm tính</span>
                            <span><?= number_format((float)($order['subtotal'] ?? 0), 0, ',', '.') ?>đ</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Phí vận chuyển</span>
                            <span><?= ($order['shipping_fee'] ?? 0) == 0 ? 'Miễn phí' : number_format((float)$order['shipping_fee'], 0, ',', '.') . 'đ' ?></span>
                        </div>
                        <?php if (!empty($order['discount']) && $order['discount'] > 0): ?>
                            <div class="flex justify-between text-primary">
                                <span>Giảm giá</span>
                                <span>-<?= number_format((float)$order['discount'], 0, ',', '.') ?>đ</span>
                            </div>
                        <?php endif; ?>
                        <div class="flex justify-between items-center text-base pt-2 border-t border-[#1f4234]">
                            <span class="font-bold text-white">Tổng thanh toán</span>
                            <span class="text-2xl font-extrabold text-primary"><?= number_format((float)($order['total'] ?? 0), 0, ',', '.') ?>đ</span>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        <?php endif; ?>

        <!-- Các nút điều hướng -->
        <div class="flex flex-col sm:flex-row items-center justify-center gap-4 pt-4">
            <?php if (isset($_SESSION['user'])): ?>
                <a href="index.php?page=my-orders" class="w-full sm:w-auto px-8 py-3.5 bg-[#143326] border border-[#1f4234] hover:border-primary text-white font-bold rounded-full transition-all flex items-center justify-center gap-2">
                    <i class="fa-solid fa-receipt"></i> Xem đơn hàng của tôi
                </a>
            <?php endif; ?>
            <a href="index.php?page=new-arrivals" class="w-full sm:w-auto px-8 py-3.5 bg-primary text-[#051a12] font-bold rounded-full hover:bg-white transition-all shadow-[0_0_15px_rgba(19,236,109,0.3)] flex items-center justify-center gap-2">
                <i class="fa-solid fa-cart-shopping"></i> Tiếp tục mua sắm
            </a>
        </div>

    </main>
</div>

<!-- Toast thông báo Copy -->
<div id="copy-toast" class="fixed bottom-6 right-6 z-50 transform translate-y-20 opacity-0 pointer-events-none transition-all duration-300 bg-[#0b2419] border border-primary text-white px-5 py-3 rounded-2xl shadow-2xl flex items-center gap-3">
    <div class="size-7 rounded-full bg-primary/20 text-primary flex items-center justify-center text-sm font-bold">
        <i class="fa-solid fa-check"></i>
    </div>
    <span id="copy-toast-msg" class="text-sm font-medium">Đã sao chép!</span>
</div>

<script>
function copyText(text, message) {
    if (navigator.clipboard && window.isSecureContext) {
        navigator.clipboard.writeText(text).then(() => {
            showToast(message || 'Đã sao chép vào bộ nhớ tạm!');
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
            showToast(message || 'Đã sao chép vào bộ nhớ tạm!');
        } catch (err) {
            console.error('Không thể sao chép', err);
        }
        document.body.removeChild(textArea);
    }
}

function showToast(msg) {
    const toast = document.getElementById('copy-toast');
    const toastMsg = document.getElementById('copy-toast-msg');
    if (!toast) return;
    toastMsg.textContent = msg;
    toast.classList.remove('translate-y-20', 'opacity-0', 'pointer-events-none');
    setTimeout(() => {
        toast.classList.add('translate-y-20', 'opacity-0', 'pointer-events-none');
    }, 2500);
}

function previewSuccessProof(input) {
    const previewWrap = document.getElementById('success_proof_preview_wrap');
    const previewImg = document.getElementById('success_proof_preview');
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            previewImg.src = e.target.result;
            previewWrap.classList.remove('hidden');
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>

