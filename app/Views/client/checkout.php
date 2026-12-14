<?php require_once __DIR__ . '/../layout/header.php'; ?>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

<div class="bg-[#051a12] min-h-screen text-white pb-12 font-display">
    <main class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">

        <nav class="text-sm text-gray-400 font-medium">
            <a href="index.php" class="hover:text-primary transition-colors">Trang chủ</a>
            <span class="mx-2">/</span>
            <a href="index.php?page=cart" class="hover:text-primary transition-colors">Giỏ hàng</a>
            <span class="mx-2">/</span>
            <span class="text-white font-bold">Thanh toán</span>
        </nav>

        <div class="flex items-center justify-between border-b border-[#1f4234] pb-6">
            <h1 class="text-3xl font-bold flex items-center gap-3">
                <span class="size-10 rounded-full bg-primary text-[#051a12] flex items-center justify-center text-lg"><i class="fa-solid fa-lock"></i></span>
                Thanh toán an toàn
            </h1>
        </div>

        <form action="index.php?page=checkout-process" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 lg:grid-cols-12 gap-8">

            <input type="hidden" name="total_money" value="<?= e(isset($summary['total_raw']) ? $summary['total_raw'] : 0) ?>">

            <input type="hidden" name="latitude" id="lat_input">
            <input type="hidden" name="longitude" id="lng_input">

            <input type="hidden" name="city_text" id="city_text">
            <input type="hidden" name="district_text" id="district_text">
            <input type="hidden" name="ward_text" id="ward_text">

            <div class="lg:col-span-7 space-y-6">
                <div class="bg-[#0b2419] border border-[#1f4234] rounded-2xl p-6 md:p-8">
                    <h2 class="text-lg font-bold mb-6 flex items-center gap-2 text-white">
                        <i class="fa-regular fa-id-card text-primary"></i> Thông tin người nhận
                    </h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div class="space-y-1.5">
                            <label class="text-xs font-bold text-gray-400 ml-1">Họ và tên <span class="text-red-500">*</span></label>
                            <input type="text" name="fullname" required
                                value="<?= !empty($userAddress['contact_name']) ? htmlspecialchars($userAddress['contact_name']) : (isset($_SESSION['user']['name']) ? htmlspecialchars($_SESSION['user']['name']) : '') ?>"
                                class="w-full bg-[#143326] border border-[#1f4234] rounded-xl px-4 py-3 text-white focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-all text-sm">
                        </div>
                        <div class="space-y-1.5">
                            <label class="text-xs font-bold text-gray-400 ml-1">Số điện thoại <span class="text-red-500">*</span></label>
                            <input type="text" name="phone" required
                                value="<?= !empty($userAddress['contact_phone']) ? htmlspecialchars($userAddress['contact_phone']) : (!empty($_SESSION['user']['phone']) ? htmlspecialchars($_SESSION['user']['phone']) : '') ?>"
                                class="w-full bg-[#143326] border border-[#1f4234] rounded-xl px-4 py-3 text-white focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-all text-sm">
                        </div>
                        <div class="md:col-span-2 space-y-1.5">
                            <label class="text-xs font-bold text-gray-400 ml-1">Email</label>
                            <input type="email" name="email"
                                value="<?= e(isset($_SESSION['user']) ? $_SESSION['user']['email'] : '') ?>"
                                class="w-full bg-[#143326] border border-[#1f4234] rounded-xl px-4 py-3 text-white focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-all text-sm">
                        </div>
                    </div>
                </div>

                <div class="bg-[#0b2419] border border-[#1f4234] rounded-2xl p-6 md:p-8">
                    <h2 class="text-lg font-bold mb-6 flex items-center gap-2 text-white">
                        <i class="fa-solid fa-map-location-dot text-primary"></i> Địa chỉ giao hàng
                    </h2>

                    <div class="space-y-2 mb-6">
                        <label class="text-xs font-bold text-gray-400 ml-1">Ghim vị trí chính xác (Bấm vào bản đồ)</label>
                        <div id="map" class="relative w-full h-64 bg-[#143326] rounded-xl overflow-hidden border border-[#1f4234] z-0"></div>
                        <p class="text-[10px] text-gray-500 italic">* Bạn có thể di chuyển ghim đỏ để chọn vị trí chính xác nhà bạn.</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                        <select id="province" class="bg-[#143326] border border-[#1f4234] rounded-xl px-4 py-3 text-sm text-white focus:ring-primary cursor-pointer">
                            <option value="">Chọn Tỉnh/Thành</option>
                        </select>
                        <select id="district" class="bg-[#143326] border border-[#1f4234] rounded-xl px-4 py-3 text-sm text-white focus:ring-primary cursor-pointer" disabled>
                            <option value="">Chọn Quận/Huyện</option>
                        </select>
                        <select id="ward" class="bg-[#143326] border border-[#1f4234] rounded-xl px-4 py-3 text-sm text-white focus:ring-primary cursor-pointer" disabled>
                            <option value="">Chọn Phường/Xã</option>
                        </select>
                    </div>

                    <div class="space-y-1.5 mb-4">
                        <?php if (isset($_SESSION['user'])): ?>
                            <div class="flex justify-between items-center mb-2">
                                <label class="block text-sm font-bold text-gray-400">Địa chỉ giao hàng</label>
                                <a href="index.php?page=my-addresses" class="text-xs text-primary hover:underline font-bold">
                                    <i class="fa-solid fa-address-book mr-1"></i> Quản lý sổ địa chỉ
                                </a>
                            </div>

                            <?php if (!empty($userAddresses) && is_array($userAddresses)): ?>
                                <div class="mb-3">
                                    <label class="block text-xs text-gray-400 mb-1">Chọn nhanh từ sổ địa chỉ của bạn:</label>
                                    <select id="saved_address_selector" onchange="onSelectSavedAddress(this)" class="w-full bg-[#143326] border border-[#1f4234] rounded-xl px-4 py-2.5 text-xs text-white focus:outline-none focus:border-primary cursor-pointer">
                                        <option value="">-- Chọn địa chỉ đã lưu --</option>
                                        <?php foreach ($userAddresses as $addr): ?>
                                            <option value="<?= htmlspecialchars($addr['address_detail']) ?>" 
                                                data-name="<?= htmlspecialchars($addr['contact_name'] ?? '') ?>"
                                                data-phone="<?= htmlspecialchars($addr['contact_phone'] ?? '') ?>"
                                                <?= e((!empty($addr['is_default'])) ? 'selected' : '') ?>>
                                                <?= htmlspecialchars(($addr['type'] == 'home' || $addr['type'] == 'Nhà riêng' ? '🏠 [Nhà riêng] ' : ($addr['type'] == 'office' || $addr['type'] == 'Văn phòng' ? '🏢 [Văn phòng] ' : '📍 ')) . ($addr['contact_name'] ?? '') . ' - ' . ($addr['contact_phone'] ?? '') . ' (' . $addr['address_detail'] . ')') ?>
                                                <?= e(!empty($addr['is_default']) ? ' - [Mặc định]' : '') ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            <?php endif; ?>
                        <?php else: ?>
                            <label class="block text-sm font-bold text-gray-400 mb-2">Địa chỉ giao hàng</label>
                        <?php endif; ?>
                        <input type="text" name="address" id="address_input" required placeholder="Số nhà, tên đường, phường/xã..."
                            value="<?= !empty($userAddress['address_detail']) ? htmlspecialchars($userAddress['address_detail']) : '' ?>"
                            class="w-full bg-[#143326] border border-[#1f4234] rounded-xl px-4 py-3 text-white focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-all text-sm">

                        <?php if (isset($_SESSION['user']) && empty($userAddresses)): ?>
                            <div class="mt-2.5 p-3 rounded-xl bg-primary/10 border border-primary/20 flex items-start gap-2.5 text-xs text-primary">
                                <i class="fa-solid fa-circle-check text-sm shrink-0 mt-0.5"></i>
                                <span>Tài khoản mới: Sau khi đặt đơn hàng này, địa chỉ giao hàng sẽ <strong>tự động được lưu vào Sổ địa chỉ</strong> và <strong>đặt làm địa chỉ mặc định</strong> cho các lần mua tiếp theo.</span>
                            </div>
                        <?php elseif (isset($_SESSION['user']) && !empty($userAddresses)): ?>
                            <div id="new_address_save_box" class="mt-3 pt-3 border-t border-dashed border-[#1f4234] space-y-2">
                                <label class="flex items-center gap-2 text-xs text-gray-300 cursor-pointer select-none">
                                    <input type="checkbox" name="save_address" id="save_address_chk" value="1" class="rounded bg-[#143326] border-[#1f4234] text-primary focus:ring-primary">
                                    <span>Lưu địa chỉ mới này vào sổ địa chỉ</span>
                                </label>
                                <div id="set_default_sub_box" class="ml-6 hidden">
                                    <label class="flex items-center gap-2 text-xs text-gray-400 cursor-pointer select-none">
                                        <input type="checkbox" name="is_default" value="1" class="rounded bg-[#143326] border-[#1f4234] text-primary focus:ring-primary">
                                        <span>Đặt làm địa chỉ mặc định mới</span>
                                    </label>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="space-y-1.5">
                        <label class="text-xs font-bold text-gray-400 ml-1">Ghi chú (Tùy chọn)</label>
                        <textarea name="note" rows="2" class="w-full bg-[#143326] border border-[#1f4234] rounded-xl px-4 py-3 text-white focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-all text-sm resize-none"></textarea>
                    </div>
                </div>

                <div class="mt-8">
                    <h3 class="text-lg font-bold mb-4 flex items-center gap-2">
                        <i class="fa-solid fa-wallet text-primary"></i> Phương thức thanh toán
                    </h3>

                    <div class="space-y-3">
                        <label class="flex items-center p-4 border border-[#1f4234] rounded-xl cursor-pointer hover:bg-[#143326] transition-colors has-[:checked]:border-primary has-[:checked]:bg-[#143326]">
                            <input type="radio" name="payment_method" value="COD" checked onclick="toggleBankInfo(false)" class="text-primary focus:ring-primary bg-input-dark border-border-dark">
                            <span class="ml-3 font-bold text-white flex items-center gap-2">
                                <i class="fa-solid fa-truck-fast text-primary"></i> Thanh toán khi nhận hàng (COD)
                            </span>
                        </label>

                        <label class="flex items-center p-4 border border-[#1f4234] rounded-xl cursor-pointer hover:bg-[#143326] transition-colors has-[:checked]:border-primary has-[:checked]:bg-[#143326]">
                            <input type="radio" name="payment_method" value="BANK" onclick="toggleBankInfo(true)" class="text-primary focus:ring-primary bg-input-dark border-border-dark">
                            <span class="ml-3 font-bold text-white flex items-center gap-2">
                                <i class="fa-solid fa-qrcode text-primary"></i> Chuyển khoản ngân hàng (Vietcombank QR Code)
                            </span>
                        </label>

                        <!-- Box hướng dẫn thanh toán QR Code Vietcombank -->
                        <div id="bank-info" class="hidden mt-4 p-6 bg-[#072016] border-2 border-primary/40 rounded-2xl shadow-2xl space-y-6">
                            
                            <!-- Header thông tin ngân hàng -->
                            <div class="flex flex-col sm:flex-row items-center justify-between pb-4 border-b border-[#1f4234] gap-3 text-center sm:text-left">
                                <div class="flex items-center gap-3">
                                    <div class="w-12 h-12 rounded-xl bg-white p-1.5 flex items-center justify-center shrink-0 shadow-md">
                                        <img src="https://inkythuatso.com/uploads/images/2021/09/logo-vietcombank-inkythuatso-01-08-14-38-42.jpg" alt="Vietcombank" class="max-w-full max-h-full object-contain">
                                    </div>
                                    <div>
                                        <h4 class="text-base font-extrabold text-white">Ngân hàng TMCP Ngoại Thương (Vietcombank)</h4>
                                        <p class="text-xs text-primary font-medium">Quét mã QR tự động nhận diện tài khoản</p>
                                    </div>
                                </div>
                                <span class="px-3 py-1 bg-primary/10 text-primary border border-primary/30 rounded-full text-xs font-bold shrink-0">
                                    <i class="fa-solid fa-bolt mr-1"></i> Xử lý nhanh 24/7
                                </span>
                            </div>

                            <!-- Thao tác các bước -->
                            <div class="space-y-4">
                                <!-- BƯỚC 1: Quét mã QR -->
                                <div class="bg-[#0b2419] border border-[#1f4234] rounded-xl p-4">
                                    <div class="flex items-center gap-2 mb-3">
                                        <span class="size-6 rounded-full bg-primary text-[#051a12] font-black text-xs flex items-center justify-center">1</span>
                                        <h5 class="text-sm font-bold text-white">Quét mã QR thanh toán</h5>
                                    </div>
                                    
                                    <div class="text-center py-2">
                                        <div class="inline-block relative p-2 bg-gradient-to-tr from-primary/30 via-purple-500/20 to-pink-500/30 rounded-2xl shadow-xl border border-primary/40">
                                            <img src="assets/img/qr-payment.png" alt="Mã QR Vietcombank Huỳnh Ngọc Thắng" class="w-64 max-w-full h-auto mx-auto rounded-xl shadow-lg">
                                        </div>
                                        <p class="text-[11px] text-gray-400 mt-2">
                                            Mở ứng dụng ngân hàng bất kỳ (Vietcombank, MB, Techcombank, MoMo...) và chọn <strong>Quét mã QR</strong>
                                        </p>
                                    </div>
                                </div>

                                <!-- BƯỚC 2: Kiểm tra thông tin chuyển khoản -->
                                <div class="bg-[#0b2419] border border-[#1f4234] rounded-xl p-4 space-y-3">
                                    <div class="flex items-center gap-2">
                                        <span class="size-6 rounded-full bg-primary text-[#051a12] font-black text-xs flex items-center justify-center">2</span>
                                        <h5 class="text-sm font-bold text-white">Kiểm tra thông tin & chuyển khoản</h5>
                                    </div>

                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                                        <div class="bg-[#143326] p-3 rounded-lg border border-[#1f4234] flex items-center justify-between">
                                            <div>
                                                <span class="text-gray-400 block text-[11px]">Ngân hàng:</span>
                                                <strong class="text-white">Vietcombank</strong>
                                            </div>
                                            <button type="button" onclick="copyText('Vietcombank', this, 'Ngân hàng')" class="px-2 py-1 bg-white/5 hover:bg-primary hover:text-[#051a12] text-primary rounded transition-all text-[11px] font-bold">
                                                <i class="fa-regular fa-copy"></i>
                                            </button>
                                        </div>

                                        <div class="bg-[#143326] p-3 rounded-lg border border-[#1f4234] flex items-center justify-between">
                                            <div>
                                                <span class="text-gray-400 block text-[11px]">Số tài khoản:</span>
                                                <strong class="text-primary font-mono text-sm">3942368039</strong>
                                            </div>
                                            <button type="button" onclick="copyText('3942368039', this, 'Số tài khoản')" class="px-2.5 py-1 bg-primary/20 hover:bg-primary hover:text-[#051a12] text-primary rounded transition-all text-xs font-bold">
                                                <i class="fa-regular fa-copy mr-1"></i> Chép
                                            </button>
                                        </div>

                                        <div class="bg-[#143326] p-3 rounded-lg border border-[#1f4234] flex items-center justify-between">
                                            <div>
                                                <span class="text-gray-400 block text-[11px]">Chủ tài khoản:</span>
                                                <strong class="text-white uppercase">HUYNH NGOC THANG</strong>
                                            </div>
                                            <button type="button" onclick="copyText('HUYNH NGOC THANG', this, 'Chủ tài khoản')" class="px-2.5 py-1 bg-white/5 hover:bg-primary hover:text-[#051a12] text-primary rounded transition-all text-xs font-bold">
                                                <i class="fa-regular fa-copy mr-1"></i> Chép
                                            </button>
                                        </div>

                                        <div class="bg-[#143326] p-3 rounded-lg border border-[#1f4234] flex items-center justify-between">
                                            <div>
                                                <span class="text-gray-400 block text-[11px]">Số tiền cần chuyển:</span>
                                                <strong class="text-red-400 font-mono text-sm"><?= e($summary['total']) ?></strong>
                                            </div>
                                            <button type="button" onclick="copyText('<?= e($summary['total_raw']) ?>', this, 'Số tiền')" class="px-2.5 py-1 bg-white/5 hover:bg-primary hover:text-[#051a12] text-primary rounded transition-all text-xs font-bold">
                                                <i class="fa-regular fa-copy mr-1"></i> Chép
                                            </button>
                                        </div>

                                        <div class="sm:col-span-2 bg-[#143326] p-3 rounded-lg border border-[#1f4234] flex items-center justify-between">
                                            <div>
                                                <span class="text-gray-400 block text-[11px]">Nội dung chuyển khoản (Gợi ý):</span>
                                                <strong id="transfer_content_text" class="text-amber-300 font-mono text-xs">DH MUA SACH</strong>
                                            </div>
                                            <button type="button" onclick="copyTransferContent(this)" class="px-2.5 py-1 bg-amber-400/20 hover:bg-amber-400 hover:text-black text-amber-300 rounded transition-all text-xs font-bold">
                                                <i class="fa-regular fa-copy mr-1"></i> Chép nội dung
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <!-- BƯỚC 3: Tải ảnh biên lai (Khuyến khích) -->
                                <div class="bg-[#0b2419] border border-[#1f4234] rounded-xl p-4">
                                    <div class="flex items-center justify-between mb-2">
                                        <div class="flex items-center gap-2">
                                            <span class="size-6 rounded-full bg-primary text-[#051a12] font-black text-xs flex items-center justify-center">3</span>
                                            <h5 class="text-sm font-bold text-white">Tải ảnh biên lai chuyển khoản (Khuyên dùng)</h5>
                                        </div>
                                        <span class="text-[10px] text-gray-400 italic">Duyệt đơn nhanh hơn</span>
                                    </div>
                                    <p class="text-xs text-gray-400 mb-3">Sau khi chuyển khoản thành công, bạn chụp lại màn hình giao dịch và tải lên đây để được duyệt đơn ngay lập tức:</p>

                                    <div class="relative border-2 border-dashed border-[#1f4234] hover:border-primary/50 rounded-xl p-4 text-center bg-[#143326]/50 transition-colors cursor-pointer">
                                        <input type="file" name="payment_proof" id="payment_proof_input" accept="image/*" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" onchange="previewProofImage(this)">
                                        <div class="space-y-1">
                                            <i class="fa-solid fa-cloud-arrow-up text-2xl text-primary"></i>
                                            <p class="text-xs font-bold text-white">Bấm vào đây để chọn ảnh biên lai</p>
                                            <p class="text-[10px] text-gray-400">Hỗ trợ JPG, PNG, WEBP (Tối đa 10MB)</p>
                                        </div>
                                    </div>

                                    <div id="proof_preview_container" class="hidden mt-3 p-3 bg-[#143326] rounded-xl border border-primary/40 flex items-center gap-3">
                                        <img id="proof_preview_img" src="" class="size-14 object-cover rounded-lg border border-primary/40">
                                        <div class="flex-1 min-w-0">
                                            <p id="proof_preview_name" class="text-xs font-bold text-white truncate"></p>
                                            <p class="text-[11px] text-primary flex items-center gap-1 font-medium"><i class="fa-solid fa-circle-check"></i> Đã đính kèm biên lai chuyển khoản</p>
                                        </div>
                                        <button type="button" onclick="clearProofImage()" class="p-2 text-red-400 hover:text-red-300 hover:bg-white/5 rounded-lg transition-colors" title="Xóa ảnh này">
                                            <i class="fa-solid fa-trash text-sm"></i>
                                        </button>
                                    </div>
                                </div>

                                <!-- BƯỚC 4: Xác nhận đặt hàng -->
                                <div class="bg-primary/10 border border-primary/20 rounded-xl p-3 flex items-start gap-2.5 text-xs text-gray-300">
                                    <i class="fa-solid fa-circle-info text-primary mt-0.5 text-sm shrink-0"></i>
                                    <span><strong>Bước 4:</strong> Sau khi đã thực hiện chuyển khoản (hoặc đính kèm biên lai), bạn nhấn nút <strong>"Xác Nhận Đã Chuyển Khoản & Đặt Hàng"</strong> ở cột bên phải để hoàn tất đơn hàng.</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <script>
                    function toggleBankInfo(show) {
                        const qrBox = document.getElementById('bank-info');
                        const submitText = document.getElementById('btn_submit_text');
                        const submitIcon = document.getElementById('btn_submit_icon');
                        if (show) {
                            qrBox.classList.remove('hidden');
                            if (submitText) submitText.textContent = 'Xác Nhận Đã Chuyển Khoản & Đặt Hàng';
                            if (submitIcon) submitIcon.className = 'fa-solid fa-shield-halved';
                            updateTransferContent();
                        } else {
                            qrBox.classList.add('hidden');
                            if (submitText) submitText.textContent = 'Đặt Hàng Ngay';
                            if (submitIcon) submitIcon.className = 'fa-solid fa-arrow-right';
                        }
                    }

                    function updateTransferContent() {
                        const phoneInput = document.querySelector('input[name="phone"]');
                        const nameInput = document.querySelector('input[name="fullname"]');
                        const contentEl = document.getElementById('transfer_content_text');
                        if (!contentEl) return;
                        let identifier = '';
                        if (phoneInput && phoneInput.value.trim() !== '') {
                            identifier = phoneInput.value.trim().replace(/[^0-9]/g, '');
                        } else if (nameInput && nameInput.value.trim() !== '') {
                            identifier = nameInput.value.trim().split(' ').pop();
                        } else {
                            identifier = 'MUA SACH';
                        }
                        contentEl.textContent = 'DH ' + identifier;
                    }

                    function copyText(text, btnEl, label) {
                        if (!navigator.clipboard) {
                            const textarea = document.createElement('textarea');
                            textarea.value = text;
                            document.body.appendChild(textarea);
                            textarea.select();
                            document.execCommand('copy');
                            document.body.removeChild(textarea);
                        } else {
                            navigator.clipboard.writeText(text);
                        }
                        const orig = btnEl.innerHTML;
                        btnEl.innerHTML = '<i class="fa-solid fa-check text-primary"></i> Đã chép!';
                        setTimeout(() => { btnEl.innerHTML = orig; }, 2000);
                    }

                    function copyTransferContent(btnEl) {
                        const contentEl = document.getElementById('transfer_content_text');
                        const text = contentEl ? contentEl.textContent.trim() : 'DH MUA SACH';
                        copyText(text, btnEl, 'Nội dung');
                    }

                    function previewProofImage(input) {
                        const container = document.getElementById('proof_preview_container');
                        const img = document.getElementById('proof_preview_img');
                        const nameEl = document.getElementById('proof_preview_name');
                        if (input.files && input.files[0]) {
                            const file = input.files[0];
                            const reader = new FileReader();
                            reader.onload = function(e) {
                                img.src = e.target.result;
                                nameEl.textContent = file.name;
                                container.classList.remove('hidden');
                            };
                            reader.readAsDataURL(file);
                        }
                    }

                    function clearProofImage() {
                        const input = document.getElementById('payment_proof_input');
                        const container = document.getElementById('proof_preview_container');
                        const img = document.getElementById('proof_preview_img');
                        if (input) input.value = '';
                        if (img) img.src = '';
                        if (container) container.classList.add('hidden');
                    }
                </script>
            </div>

            <div class="lg:col-span-5">
                <div class="bg-[#0b2419] border border-[#1f4234] rounded-2xl p-6 md:p-8 sticky top-24">
                    <h2 class="text-lg font-bold mb-6 flex items-center justify-between">
                        Đơn hàng của bạn
                        <span class="text-xs bg-[#143326] px-2 py-1 rounded text-primary border border-primary/20"><?= count($cart_items) ?> sản phẩm</span>
                    </h2>

                    <div class="space-y-4 mb-6 max-h-[300px] overflow-y-auto pr-2 custom-scrollbar">
                        <?php foreach ($cart_items as $item): ?>
                            <div class="flex gap-4 items-start group">
                                <div class="size-16 rounded-lg bg-white overflow-hidden shrink-0 border border-gray-700 relative">
                                    <img src="<?= e($item['img']) ?>" class="w-full h-full object-cover">
                                    <span class="absolute -top-2 -right-2 size-5 bg-gray-600 text-white rounded-full text-[10px] flex items-center justify-center font-bold border border-[#051a12]">
                                        <?= e($item['qty']) ?>
                                    </span>
                                </div>
                                <div class="flex-1">
                                    <h3 class="text-sm font-bold leading-tight mb-1 group-hover:text-primary transition-colors"><?= htmlspecialchars($item['title']) ?></h3>
                                    <p class="text-sm font-bold text-primary"><?= number_format($item['price'], 0, ',', '.') ?>đ</p>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="space-y-3 text-sm text-gray-300 mb-6 pb-6 border-b border-dashed border-gray-700">
                        <div class="flex justify-between">
                            <span>Tạm tính</span>
                            <span class="font-bold text-white"><?= e($summary['subtotal']) ?></span>
                        </div>
                        <div class="flex justify-between">
                            <span>Phí vận chuyển</span>
                            <span class="font-bold text-white"><?= e($summary['shipping']) ?></span>
                        </div>
                        <div class="flex justify-between text-primary">
                            <span>Giảm giá</span>
                            <span class="font-bold"><?= e($summary['discount']) ?></span>
                        </div>
                    </div>

                    <div class="flex justify-between items-end mb-6">
                        <span class="text-base font-bold text-white">Tổng thanh toán</span>
                        <div class="text-right">
                            <span class="block text-3xl font-bold text-primary"><?= e($summary['total']) ?></span>
                        </div>
                    </div>

                    <button type="submit" id="btn_submit_order" class="w-full bg-primary text-[#051a12] font-bold py-4 rounded-full hover:bg-white hover:scale-[1.01] transition-all shadow-[0_4px_20px_rgba(19,236,109,0.3)] flex items-center justify-center gap-2 text-lg">
                        <span id="btn_submit_text">Đặt Hàng Ngay</span> <i id="btn_submit_icon" class="fa-solid fa-arrow-right"></i>
                    </button>
                </div>
            </div>

        </form>
    </main>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {

        // --- CẤU HÌNH API TỈNH THÀNH (Nguồn: esgoo.net - Ổn định hơn) ---
        const apiProvince = 'https://esgoo.net/api-tinhthanh/1/0.htm';
        const apiDistrict = 'https://esgoo.net/api-tinhthanh/2/';
        const apiWard = 'https://esgoo.net/api-tinhthanh/3/';

        // Các thẻ Select
        const provinceSelect = document.getElementById('province');
        const districtSelect = document.getElementById('district');
        const wardSelect = document.getElementById('ward');

        // Các thẻ Input ẩn để gửi tên về server
        const cityText = document.getElementById('city_text');
        const districtText = document.getElementById('district_text');
        const wardText = document.getElementById('ward_text');
        const addressInput = document.getElementById('address_input') || document.querySelector('input[name="address"]');

        // 1. LẤY DANH SÁCH TỈNH/THÀNH
        fetch(apiProvince)
            .then(response => response.json())
            .then(data => {
                if (data.error === 0) {
                    let html = '<option value="">Chọn Tỉnh/Thành</option>';
                    data.data.forEach(item => {
                        html += `<option value="${item.id}" data-name="${item.full_name}">${item.full_name}</option>`;
                    });
                    provinceSelect.innerHTML = html;
                }
            })
            .catch(err => console.error('Lỗi tải tỉnh thành:', err));

        // 2. KHI CHỌN TỈNH -> LẤY QUẬN/HUYỆN
        provinceSelect.addEventListener('change', function() {
            const id = this.value;
            const name = this.options[this.selectedIndex].getAttribute('data-name');

            // Lưu tên tỉnh vào input ẩn
            cityText.value = name;
            districtText.value = '';
            wardText.value = '';

            // Reset Quận/Huyện & Phường/Xã
            districtSelect.innerHTML = '<option value="">Chọn Quận/Huyện</option>';
            wardSelect.innerHTML = '<option value="">Chọn Phường/Xã</option>';
            districtSelect.disabled = true;
            wardSelect.disabled = true;

            if (id) {
                // Tải dữ liệu Quận/Huyện
                fetch(apiDistrict + id + '.htm')
                    .then(response => response.json())
                    .then(data => {
                        if (data.error === 0) {
                            let html = '<option value="">Chọn Quận/Huyện</option>';
                            data.data.forEach(item => {
                                html += `<option value="${item.id}" data-name="${item.full_name}">${item.full_name}</option>`;
                            });
                            districtSelect.innerHTML = html;
                            districtSelect.disabled = false;

                            // Di chuyển bản đồ về Tỉnh này
                            searchLocation(name);
                        }
                    });
            }
        });

        // 3. KHI CHỌN QUẬN/HUYỆN -> LẤY PHƯỜNG/XÃ
        districtSelect.addEventListener('change', function() {
            const id = this.value;
            const name = this.options[this.selectedIndex].getAttribute('data-name');
            const provinceName = cityText.value;

            // Lưu tên huyện
            districtText.value = name;
            wardText.value = '';

            // Reset Phường/Xã
            wardSelect.innerHTML = '<option value="">Chọn Phường/Xã</option>';
            wardSelect.disabled = true;

            if (id) {
                fetch(apiWard + id + '.htm')
                    .then(response => response.json())
                    .then(data => {
                        if (data.error === 0) {
                            let html = '<option value="">Chọn Phường/Xã</option>';
                            data.data.forEach(item => {
                                html += `<option value="${item.id}" data-name="${item.full_name}">${item.full_name}</option>`;
                            });
                            wardSelect.innerHTML = html;
                            wardSelect.disabled = false;

                            // Di chuyển bản đồ về Quận này
                            searchLocation(`${name}, ${provinceName}`);
                        }
                    });
            }
        });

        // 4. KHI CHỌN PHƯỜNG/XÃ
        wardSelect.addEventListener('change', function() {
            const name = this.options[this.selectedIndex].getAttribute('data-name');
            wardText.value = name;

            // Di chuyển bản đồ về Phường này
            const fullAddress = `${name}, ${districtText.value}, ${cityText.value}`;
            searchLocation(fullAddress);
        });


        // --- CẤU HÌNH BẢN ĐỒ LEAFLET ---

        // Khởi tạo map (Mặc định TP.HCM)
        var map = L.map('map').setView([10.8231, 106.6297], 13);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        // Tạo marker có thể kéo thả
        var marker = L.marker([10.8231, 106.6297], {
            draggable: true
        }).addTo(map);

        // Sự kiện: Khi click vào bản đồ -> Di chuyển marker & Lấy địa chỉ
        map.on('click', function(e) {
            marker.setLatLng(e.latlng);
            getAddressFromLatLNG(e.latlng.lat, e.latlng.lng);
        });

        // Sự kiện: Khi kéo thả marker xong -> Lấy địa chỉ
        marker.on('dragend', function(e) {
            var latlng = marker.getLatLng();
            getAddressFromLatLNG(latlng.lat, latlng.lng);
        });

        // Hàm dịch Tọa độ -> Tên địa chỉ (Reverse Geocoding)
        function getAddressFromLatLNG(lat, lng) {
            // Cập nhật tọa độ ẩn
            document.getElementById('lat_input').value = lat;
            document.getElementById('lng_input').value = lng;

            // Gọi API Nominatim để lấy tên đường
            const url = `https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}`;

            fetch(url)
                .then(res => res.json())
                .then(data => {
                    if (data && data.display_name) {
                        // Điền vào ô Số nhà, tên đường
                        // Chỉ lấy phần đầu của địa chỉ cho ngắn gọn
                        let shortAddress = data.display_name.split(',')[0];
                        if (addressInput) {
                            addressInput.value = shortAddress;
                        }
                    }
                })
                .catch(e => console.log('Lỗi lấy địa chỉ map:', e));
        }

        // Hàm tìm địa điểm trên map khi chọn Dropdown
        function searchLocation(query) {
            if (!query || !query.trim()) return;
            const url = `https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(query)}&countrycodes=vn&limit=1`;

            fetch(url)
                .then(res => res.json())
                .then(data => {
                    if (data && data.length > 0) {
                        var lat = data[0].lat;
                        var lon = data[0].lon;
                        var newLatLng = new L.LatLng(lat, lon);

                        marker.setLatLng(newLatLng);
                        map.setView(newLatLng, 14); // Zoom vào

                        // Cập nhật tọa độ ẩn
                        document.getElementById('lat_input').value = lat;
                        document.getElementById('lng_input').value = lon;
                    }
                })
                .catch(e => console.log('Lỗi tìm map:', e));
        }

        window.searchLocation = searchLocation;

        // Tự động định vị trên bản đồ nếu đã có địa chỉ mặc định sẵn
        if (addressInput && addressInput.value.trim() !== '') {
            searchLocation(addressInput.value.trim());
        }

        // Bật/tắt tùy chọn đặt làm mặc định khi chọn lưu địa chỉ mới
        const saveAddressChk = document.getElementById('save_address_chk');
        const setDefaultSubBox = document.getElementById('set_default_sub_box');
        if (saveAddressChk && setDefaultSubBox) {
            saveAddressChk.addEventListener('change', function() {
                if (this.checked) {
                    setDefaultSubBox.classList.remove('hidden');
                } else {
                    setDefaultSubBox.classList.add('hidden');
                }
            });
        }

        // Tự động cập nhật nội dung chuyển khoản khi khách gõ SĐT hoặc Họ tên
        const phoneInput = document.querySelector('input[name="phone"]');
        const nameInput = document.querySelector('input[name="fullname"]');
        if (phoneInput) phoneInput.addEventListener('input', updateTransferContent);
        if (nameInput) nameInput.addEventListener('input', updateTransferContent);
    });

    function onSelectSavedAddress(selectEl) {
        const selectedOpt = selectEl.options[selectEl.selectedIndex];
        if (!selectedOpt || !selectedOpt.value) return;

        const addrInput = document.getElementById('address_input');
        if (addrInput) {
            addrInput.value = selectedOpt.value;
        }

        const nameVal = selectedOpt.getAttribute('data-name');
        const phoneVal = selectedOpt.getAttribute('data-phone');
        const nameInput = document.querySelector('input[name="fullname"]');
        const phoneInput = document.querySelector('input[name="phone"]');

        if (nameVal && nameInput) nameInput.value = nameVal;
        if (phoneVal && phoneInput) phoneInput.value = phoneVal;

        // Khi chọn địa chỉ có sẵn từ sổ thì bỏ chọn lưu địa chỉ mới
        const saveAddressChk = document.getElementById('save_address_chk');
        const setDefaultSubBox = document.getElementById('set_default_sub_box');
        if (saveAddressChk) {
            saveAddressChk.checked = false;
        }
        if (setDefaultSubBox) {
            setDefaultSubBox.classList.add('hidden');
        }

        if (typeof window.searchLocation === 'function') {
            window.searchLocation(selectedOpt.value);
        }
    }

    // Chống bấm "Đặt hàng" nhiều lần (tạo trùng đơn): khóa nút ngay khi form được gửi đi
    (function () {
        const btn = document.getElementById('btn_submit_order');
        const form = btn ? btn.closest('form') : null;
        if (!form) return;
        form.addEventListener('submit', function (ev) {
            if (form.dataset.submitting === '1') {
                ev.preventDefault();
                return;
            }
            form.dataset.submitting = '1';
            // Đợi các xử lý submit khác chạy xong; nếu form bị chặn (thiếu thông tin) thì không khóa
            setTimeout(function () {
                if (ev.defaultPrevented) {
                    form.dataset.submitting = '';
                    return;
                }
                btn.disabled = true;
                btn.classList.add('opacity-60', 'cursor-not-allowed');
                const text = document.getElementById('btn_submit_text');
                if (text) text.textContent = 'Đang xử lý đơn hàng...';
            }, 0);
        });
    })();
</script>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>