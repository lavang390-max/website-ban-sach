<?php require_once __DIR__ . '/../layout/header.php'; ?>

<?php
// Helper an toàn để đọc giá trị trong $item
function cart_get($item, $key, $default = '')
{
    if (is_array($item) && array_key_exists($key, $item)) return $item[$key];
    return $default;
}
?>

<div class="bg-bg-dark min-h-screen text-white pb-12 font-display">
    <main class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">

        <div class="space-y-4">
            <nav class="text-sm text-gray-400">
                <a href="index.php" class="hover:text-primary">Trang chủ</a>
                <span class="mx-2">/</span>
                <span class="text-white">Giỏ hàng</span>
            </nav>
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold mb-1">Giỏ hàng</h1>
                    <p class="text-gray-400 text-sm">
                        Bạn có <span class="text-primary font-bold" id="header-total-items"><?= count($cart_items) ?> sản phẩm</span> trong giỏ hàng
                    </p>
                </div>
                <a href="index.php?page=new-arrivals" class="text-primary hover:text-white transition-colors text-sm font-bold flex items-center gap-1">
                    <i class="fa-solid fa-arrow-left"></i> Tiếp tục mua sắm
                </a>
            </div>
        </div>

        <?php if (!empty($cart_items)): ?>
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">

                <!-- Cột danh sách sản phẩm (2 cột) -->
                <div class="lg:col-span-2 space-y-4">

                    <!-- Thanh Chọn tất cả & Thao tác hàng loạt -->
                    <div class="bg-[#1c2720] rounded-2xl p-4 border border-[#28392f] flex items-center justify-between">
                        <label class="flex items-center gap-3 cursor-pointer select-none">
                            <input type="checkbox" id="select-all" <?= e(!empty($is_all_selected) ? 'checked' : '') ?> onchange="toggleSelectAll(this.checked)"
                                class="size-5 rounded bg-[#2d4035] border-[#3d5647] text-primary focus:ring-primary focus:ring-offset-0 cursor-pointer">
                            <span class="text-sm font-bold text-gray-200">
                                Chọn tất cả (<span id="total-cart-count"><?= count($cart_items) ?></span> sản phẩm)
                            </span>
                        </label>

                        <button onclick="removeSelectedCartItems()" class="text-xs font-semibold text-red-400 hover:text-red-300 transition-colors flex items-center gap-1.5 py-1 px-2.5 rounded-lg hover:bg-red-500/10">
                            <i class="fa-regular fa-trash-can"></i> Xóa mục đã chọn
                        </button>
                    </div>

                    <!-- Tiêu đề cột (chỉ hiện trên desktop) -->
                    <div class="hidden md:grid grid-cols-12 gap-4 text-xs font-bold text-gray-400 uppercase tracking-wider px-4">
                        <div class="col-span-6 flex items-center gap-3 pl-8">Sản phẩm</div>
                        <div class="col-span-2 text-center">Đơn giá</div>
                        <div class="col-span-2 text-center">Số lượng</div>
                        <div class="col-span-2 text-right">Thành tiền</div>
                    </div>

                    <!-- Danh sách các sản phẩm trong giỏ -->
                    <div class="space-y-3" id="cart-list-container">
                        <?php foreach ($cart_items as $id => $item): ?>
                            <?php
                            $stock = (int)cart_get($item, 'stock_quantity', 1);
                            $isOutOfStock = ($stock <= 0);
                            $isSelected = in_array((int)$id, $selected_ids ?? []) && !$isOutOfStock;
                            $price = (float)cart_get($item, 'price', 0);
                            $qty = (int)cart_get($item, 'qty', 1);
                            $img = cart_get($item, 'img', 'https://via.placeholder.com/150');
                            ?>
                            <div id="row-product-<?= e($id) ?>" class="bg-[#1c2720] rounded-2xl p-4 border border-[#28392f] grid grid-cols-1 md:grid-cols-12 gap-4 items-center group transition-colors <?= e($isOutOfStock ? 'opacity-60 bg-[#16201a]' : '') ?>">

                                <!-- Cột 1: Checkbox + Ảnh + Tên (col 6) -->
                                <div class="md:col-span-6 flex items-center gap-3">
                                    <input type="checkbox"
                                        class="cart-item-checkbox size-5 rounded bg-[#2d4035] border-[#3d5647] text-primary focus:ring-primary focus:ring-offset-0 cursor-pointer <?= e($isOutOfStock ? 'cursor-not-allowed opacity-40' : '') ?>"
                                        data-id="<?= e($id) ?>"
                                        value="<?= e($id) ?>"
                                        <?= e($isSelected ? 'checked' : '') ?>
                                        <?= e($isOutOfStock ? 'disabled' : '') ?>
                                        onchange="toggleItemSelect(<?= e($id) ?>, this.checked)">

                                    <div class="flex gap-3 items-center flex-1">
                                        <a href="index.php?page=product-detail&id=<?= (int)cart_get($item, 'id', $id) ?>" class="shrink-0">
                                            <img src="<?= e($img) ?>" class="w-16 h-22 md:w-20 md:h-28 object-cover rounded-lg shadow-md border border-[#28392f]" alt="<?= htmlspecialchars(cart_get($item, 'title', '')) ?>">
                                        </a>
                                        <div class="flex flex-col justify-center min-w-0">
                                            <h3 class="font-bold text-base leading-snug mb-1 group-hover:text-primary transition-colors line-clamp-2">
                                                <a href="index.php?page=product-detail&id=<?= (int)cart_get($item, 'id', $id) ?>">
                                                    <?= htmlspecialchars(cart_get($item, 'title', 'Không tên')) ?>
                                                </a>
                                            </h3>
                                            <p class="text-xs text-gray-400 mb-1"><?= htmlspecialchars(cart_get($item, 'author', '')) ?></p>

                                            <?php if ($isOutOfStock): ?>
                                                <span class="inline-flex items-center gap-1 text-[11px] font-bold text-red-400 bg-red-500/10 px-2 py-0.5 rounded-md w-max">
                                                    <i class="fa-solid fa-circle-xmark text-[10px]"></i> Hết hàng
                                                </span>
                                            <?php elseif ($stock <= 5): ?>
                                                <span class="text-[11px] font-semibold text-amber-400">
                                                    Chỉ còn <?= e($stock) ?> cuốn trong kho
                                                </span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>

                                <!-- Cột 2: Đơn giá (col 2) -->
                                <div class="md:col-span-2 text-left md:text-center font-bold text-gray-300 text-sm">
                                    <span class="md:hidden text-gray-500 text-xs font-normal">Đơn giá: </span>
                                    <?= number_format($price, 0, ',', '.') ?>đ
                                </div>

                                <!-- Cột 3: Tăng giảm số lượng (col 2) -->
                                <div class="md:col-span-2 flex justify-start md:justify-center">
                                    <div class="flex items-center bg-[#2d4035] rounded-lg h-8 <?= e($isOutOfStock ? 'opacity-40 pointer-events-none' : '') ?>">
                                        <button onclick="updateCart(<?= e($id) ?>, 'decrease')" class="size-8 flex items-center justify-center text-gray-400 hover:text-white transition-colors" title="Giảm">
                                            <i class="fa-solid fa-minus text-xs"></i>
                                        </button>

                                        <span id="qty-<?= e($id) ?>" class="w-8 text-center text-sm font-bold text-white"><?= e($qty) ?></span>

                                        <button onclick="updateCart(<?= e($id) ?>, 'increase')" class="size-8 flex items-center justify-center text-gray-400 hover:text-white transition-colors" title="Tăng">
                                            <i class="fa-solid fa-plus text-xs"></i>
                                        </button>
                                    </div>
                                </div>

                                <!-- Cột 4: Thành tiền & Nút xóa (col 2) -->
                                <div class="md:col-span-2 flex items-center justify-between md:justify-end gap-3">
                                    <span id="item-total-<?= e($id) ?>" class="text-primary font-bold text-base md:text-lg">
                                        <?= number_format($price * $qty, 0, ',', '.') ?>đ
                                    </span>

                                    <button onclick="removeCartItem(<?= e($id) ?>)" class="text-gray-500 hover:text-red-500 transition-colors size-8 rounded-full hover:bg-red-500/10 flex items-center justify-center" title="Xóa sản phẩm này">
                                        <i class="fa-solid fa-trash-can text-sm"></i>
                                    </button>
                                </div>

                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Thanh ưu đãi Freeship -->
                    <div class="bg-[#1c2720] rounded-2xl p-5 border border-[#28392f] flex items-center gap-4">
                        <div class="size-10 rounded-full bg-primary/20 text-primary flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-truck-fast"></i>
                        </div>
                        <div class="flex-1">
                            <p class="text-sm font-bold mb-2">
                                <span id="text-missing-freeship">
                                    <?php if ($missing_for_freeship > 0): ?>
                                        Mua thêm <span class="text-primary"><?= number_format($missing_for_freeship, 0, ',', '.') ?>đ</span> để được miễn phí vận chuyển
                                    <?php else: ?>
                                        <span class="text-primary"><i class="fa-solid fa-circle-check"></i> Đơn hàng của các sản phẩm được chọn đã đủ điều kiện miễn phí vận chuyển!</span>
                                    <?php endif; ?>
                                </span>
                            </p>
                            <div class="w-full bg-[#2d4035] rounded-full h-2 overflow-hidden">
                                <div id="progress-bar-freeship" class="bg-primary h-2 rounded-full transition-all duration-700 ease-out" style="width: <?= e($progress_percent) ?>%"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Cột tóm tắt đơn hàng (1 cột) -->
                <div class="lg:col-span-1 space-y-6 sticky top-24">
                    <div class="bg-[#1c2720] rounded-2xl p-6 border border-[#28392f]">
                        <div class="flex items-center justify-between mb-6 pb-4 border-b border-[#28392f]">
                            <h2 class="text-xl font-bold">Tổng đơn hàng</h2>
                            <i class="fa-solid fa-receipt text-primary"></i>
                        </div>

                        <!-- Trạng thái chọn sản phẩm -->
                        <div class="bg-[#24352b] rounded-xl p-3 mb-6 flex items-center justify-between text-xs">
                            <span class="text-gray-300">Sản phẩm được chọn:</span>
                            <span class="font-bold text-white">
                                <span id="selected-summary-count" class="text-primary font-extrabold text-sm"><?= e($selected_count) ?></span> / <?= count($cart_items) ?>
                            </span>
                        </div>

                        <div class="space-y-3.5 text-sm mb-6 border-b border-gray-700/60 pb-6">
                            <div class="flex justify-between text-gray-300">
                                <span>Tạm tính</span>
                                <span id="cart-subtotal" class="text-white font-bold"><?= number_format($subtotal, 0, ',', '.') ?>đ</span>
                            </div>
                            <div class="flex justify-between text-gray-300">
                                <span>Giảm giá</span>
                                <span id="cart-discount" class="text-primary font-bold"><?= number_format($discount, 0, ',', '.') ?>đ</span>
                            </div>
                            <div class="flex justify-between text-gray-400 text-xs">
                                <span>Phí vận chuyển</span>
                                <span class="italic text-gray-400">Tính tại bước kế tiếp</span>
                            </div>
                        </div>

                        <!-- Ô nhập mã ưu đãi -->
                        <div class="mb-6">
                            <p class="text-xs font-bold text-gray-400 mb-2 uppercase tracking-wider">Mã giảm giá</p>
                            <div class="flex gap-2">
                                <div class="relative flex-1">
                                    <i class="fa-solid fa-ticket absolute left-3 top-3 text-gray-500"></i>
                                    <input type="text" id="coupon-code" value="<?= isset($_SESSION['coupon']['code']) ? htmlspecialchars($_SESSION['coupon']['code']) : '' ?>"
                                        placeholder="Nhập mã ưu đãi"
                                        oninput="this.value = this.value.toUpperCase()"
                                        class="uppercase w-full bg-[#2d4035] border-none rounded-lg py-2.5 pl-9 pr-3 text-sm text-white focus:ring-1 focus:ring-primary placeholder-gray-500">
                                </div>
                                <button onclick="applyCoupon()" class="bg-[#2d4035] text-primary font-bold px-4 rounded-lg hover:bg-primary hover:text-black transition-colors text-sm shrink-0">
                                    Áp dụng
                                </button>
                            </div>
                            <p id="coupon-message" class="text-xs mt-2 font-medium"></p>
                        </div>

                        <div class="flex justify-between items-end mb-6">
                            <div>
                                <span class="font-bold text-gray-200 block">Tổng thanh toán</span>
                                <span class="text-[10px] text-gray-400">(Chưa bao gồm phí ship nếu có)</span>
                            </div>
                            <div class="text-right">
                                <span id="cart-total" class="block text-2xl font-black text-primary"><?= number_format($total, 0, ',', '.') ?>đ</span>
                            </div>
                        </div>

                        <!-- Nút TIẾN HÀNH THANH TOÁN -->
                        <button id="btn-checkout" onclick="proceedToCheckout()"
                            class="w-full font-bold py-3.5 rounded-xl transition-all flex items-center justify-center gap-2 <?= e($selected_count > 0 ? 'bg-primary text-[#051a12] hover:bg-white hover:scale-[1.01] shadow-[0_0_20px_rgba(19,236,109,0.3)] cursor-pointer' : 'bg-gray-700 text-gray-400 cursor-not-allowed opacity-60') ?>">
                            <span>TIẾN HÀNH THANH TOÁN</span>
                            <i class="fa-solid fa-arrow-right"></i>
                        </button>

                        <div class="flex justify-center gap-4 mt-6 pt-6 border-t border-gray-700/60">
                            <i class="fa-brands fa-cc-visa text-2xl text-gray-500 hover:text-white transition-colors" title="Visa"></i>
                            <i class="fa-brands fa-cc-mastercard text-2xl text-gray-500 hover:text-white transition-colors" title="Mastercard"></i>
                            <i class="fa-solid fa-qrcode text-2xl text-gray-500 hover:text-white transition-colors" title="VietQR"></i>
                            <i class="fa-solid fa-money-bill-wave text-2xl text-gray-500 hover:text-white transition-colors" title="COD"></i>
                        </div>
                    </div>
                </div>
            </div>

        <?php else: ?>
            <div class="flex flex-col items-center justify-center py-20 bg-[#1c2720] rounded-2xl border border-dashed border-gray-700">
                <div class="size-20 bg-[#2d4035] rounded-full flex items-center justify-center mb-4">
                    <i class="fa-solid fa-basket-shopping text-3xl text-gray-400"></i>
                </div>
                <h2 class="text-2xl font-bold mb-2">Giỏ hàng trống</h2>
                <p class="text-gray-400 mb-6">Bạn chưa có sản phẩm nào trong giỏ hàng.</p>
                <a href="index.php?page=new-arrivals" class="bg-primary text-[#051a12] font-bold px-8 py-3 rounded-xl hover:bg-white transition-colors shadow-lg">
                    Khám phá sách ngay
                </a>
            </div>
        <?php endif; ?>

        <?php if (!empty($recommendations)): ?>
            <div class="pt-12 border-t border-gray-800">
                <h2 class="text-xl font-bold mb-6 border-l-4 border-primary pl-3">Có thể bạn cũng thích</h2>
                <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
                    <?php foreach ($recommendations as $rec): ?>
                        <a href="index.php?page=product-detail&id=<?= e($rec['id']) ?>" class="bg-[#1c2720] rounded-xl p-3 border border-[#28392f] group cursor-pointer hover:border-primary/50 transition-colors">
                            <div class="aspect-[3/4] rounded-lg overflow-hidden mb-3 relative">
                                <?php $recImg = !empty($rec['image']) ? $rec['image'] : 'https://via.placeholder.com/150'; ?>
                                <img src="<?= e($recImg) ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform" alt="<?= htmlspecialchars($rec['title']) ?>">
                            </div>
                            <h3 class="font-bold text-sm truncate group-hover:text-primary mb-1"><?= htmlspecialchars($rec['title']) ?></h3>
                            <span class="text-primary font-bold text-sm"><?= number_format($rec['price'], 0, ',', '.') ?>đ</span>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

    </main>
</div>

<!-- Toast thông báo nhỏ góc màn hình -->
<div id="cart-toast" class="fixed bottom-6 right-6 z-50 bg-[#0b2419] border border-primary/40 text-white px-5 py-3.5 rounded-xl shadow-2xl flex items-center gap-3 transition-all duration-300 transform translate-y-20 opacity-0 pointer-events-none">
    <i id="toast-icon" class="fa-solid fa-circle-check text-primary text-lg"></i>
    <span id="toast-message" class="text-sm font-semibold">Thông báo</span>
</div>

<script>
    // Hàm hiển thị Toast thông báo
    function showToast(message, isError = false) {
        const toast = document.getElementById('cart-toast');
        const msg = document.getElementById('toast-message');
        const icon = document.getElementById('toast-icon');

        msg.innerText = message;
        if (isError) {
            icon.className = "fa-solid fa-circle-exclamation text-red-400 text-lg";
            toast.className = "fixed bottom-6 right-6 z-50 bg-[#1e1313] border border-red-500/50 text-white px-5 py-3.5 rounded-xl shadow-2xl flex items-center gap-3 transition-all duration-300 transform translate-y-0 opacity-100";
        } else {
            icon.className = "fa-solid fa-circle-check text-primary text-lg";
            toast.className = "fixed bottom-6 right-6 z-50 bg-[#0b2419] border border-primary/40 text-white px-5 py-3.5 rounded-xl shadow-2xl flex items-center gap-3 transition-all duration-300 transform translate-y-0 opacity-100";
        }

        setTimeout(() => {
            toast.className = "fixed bottom-6 right-6 z-50 bg-[#0b2419] border border-primary/40 text-white px-5 py-3.5 rounded-xl shadow-2xl flex items-center gap-3 transition-all duration-300 transform translate-y-20 opacity-0 pointer-events-none";
        }, 3000);
    }

    // Cập nhật giao diện thanh toán & tổng tiền
    function updateCartSummaryUI(data) {
        if (!data) return;

        // Cập nhật số liệu tiền
        if (data.subtotal !== undefined) document.getElementById('cart-subtotal').innerText = data.subtotal;
        if (data.discount !== undefined) document.getElementById('cart-discount').innerText = data.discount;
        if (data.total !== undefined) document.getElementById('cart-total').innerText = data.total;

        // Cập nhật số sản phẩm được chọn
        const selCount = data.selected_count !== undefined ? data.selected_count : 0;
        const selElem = document.getElementById('selected-summary-count');
        if (selElem) selElem.innerText = selCount;

        // Cập nhật nút Thanh toán (Disable nếu 0 sản phẩm được chọn)
        const btnCheckout = document.getElementById('btn-checkout');
        if (btnCheckout) {
            if (selCount > 0) {
                btnCheckout.className = "w-full bg-primary text-[#051a12] font-bold py-3.5 rounded-xl hover:bg-white hover:scale-[1.01] transition-all flex items-center justify-center gap-2 shadow-[0_0_20px_rgba(19,236,109,0.3)] cursor-pointer";
            } else {
                btnCheckout.className = "w-full bg-gray-700 text-gray-400 font-bold py-3.5 rounded-xl transition-all flex items-center justify-center gap-2 cursor-not-allowed opacity-60";
            }
        }

        // Cập nhật thanh Freeship
        if (data.progress !== undefined) {
            const pb = document.getElementById('progress-bar-freeship');
            if (pb) pb.style.width = data.progress + '%';

            const txt = document.getElementById('text-missing-freeship');
            if (txt) {
                if (data.progress >= 100) {
                    txt.innerHTML = '<span class="text-primary"><i class="fa-solid fa-circle-check"></i> Đơn hàng của các sản phẩm được chọn đã đủ điều kiện miễn phí vận chuyển!</span>';
                } else {
                    txt.innerHTML = 'Mua thêm <span class="text-primary">' + data.missing + '</span> để được miễn phí vận chuyển';
                }
            }
        }

        // Cập nhật badge giỏ hàng trên Header nếu có
        if (data.total_items !== undefined) {
            const headerBadge = document.getElementById('cart-count');
            if (headerBadge) headerBadge.innerText = data.total_items;
        }
    }

    // 1. Chọn / Bỏ chọn TẤT CẢ sản phẩm
    function toggleSelectAll(checked) {
        const formData = new FormData();
        formData.append('action', 'all');
        formData.append('checked', checked ? '1' : '0');

        fetch('index.php?page=cart-select-ajax', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (data.status) {
                    // Cập nhật checkbox từng dòng
                    const checkboxes = document.querySelectorAll('.cart-item-checkbox:not(:disabled)');
                    checkboxes.forEach(cb => {
                        cb.checked = checked;
                    });
                    updateCartSummaryUI(data);
                }
            })
            .catch(err => console.error(err));
    }

    // 2. Chọn / Bỏ chọn TỪNG sản phẩm
    function toggleItemSelect(id, checked) {
        const formData = new FormData();
        formData.append('action', 'toggle');
        formData.append('id', id);
        formData.append('checked', checked ? '1' : '0');

        fetch('index.php?page=cart-select-ajax', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (data.status) {
                    // Cập nhật trạng thái checkbox "Chọn tất cả"
                    const selectAllBox = document.getElementById('select-all');
                    if (selectAllBox) {
                        selectAllBox.checked = !!data.is_all_selected;
                    }
                    updateCartSummaryUI(data);
                }
            })
            .catch(err => console.error(err));
    }

    // 3. Cập nhật số lượng (+ / -)
    function updateCart(id, action) {
        const formData = new FormData();
        formData.append('id', id);
        formData.append('action', action);

        fetch('index.php?page=cart-update-ajax', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (data.status) {
                    const qtyElem = document.getElementById('qty-' + id);
                    if (qtyElem) qtyElem.innerText = data.qty;

                    const itemTotalElem = document.getElementById('item-total-' + id);
                    if (itemTotalElem) itemTotalElem.innerText = data.item_total;

                    updateCartSummaryUI(data);
                    if (data.message) showToast(data.message);
                } else {
                    showToast(data.message || 'Không thể cập nhật số lượng!', true);
                }
            })
            .catch(err => console.error(err));
    }

    // 4. Xóa 1 sản phẩm khỏi giỏ hàng
    function removeCartItem(id) {
        if (!confirm('Bạn có chắc muốn xóa sản phẩm này khỏi giỏ hàng?')) return;

        const formData = new FormData();
        formData.append('id', id);

        fetch('index.php?page=cart-remove-ajax', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (data.status) {
                    const row = document.getElementById('row-product-' + id);
                    if (row) row.remove();

                    if (data.is_empty) {
                        location.reload();
                        return;
                    }

                    updateCartSummaryUI(data);
                    showToast('Đã xóa sản phẩm khỏi giỏ hàng');
                }
            })
            .catch(err => console.error(err));
    }

    // 5. Xóa các sản phẩm ĐÃ CHỌN
    function removeSelectedCartItems() {
        const checkedBoxes = document.querySelectorAll('.cart-item-checkbox:checked');
        if (checkedBoxes.length === 0) {
            showToast('Chưa có sản phẩm nào được chọn để xóa!', true);
            return;
        }

        if (!confirm(`Bạn có chắc muốn xóa ${checkedBoxes.length} sản phẩm đã chọn khỏi giỏ hàng?`)) return;

        fetch('index.php?page=cart-remove-selected-ajax', {
                method: 'POST'
            })
            .then(res => res.json())
            .then(data => {
                if (data.status) {
                    checkedBoxes.forEach(cb => {
                        const row = document.getElementById('row-product-' + cb.value);
                        if (row) row.remove();
                    });

                    if (data.is_empty) {
                        location.reload();
                        return;
                    }

                    const selectAllBox = document.getElementById('select-all');
                    if (selectAllBox) selectAllBox.checked = false;

                    updateCartSummaryUI(data);
                    showToast('Đã xóa các sản phẩm được chọn');
                } else {
                    showToast(data.message || 'Lỗi khi xóa sản phẩm', true);
                }
            })
            .catch(err => console.error(err));
    }

    // 6. Áp dụng mã giảm giá
    function applyCoupon() {
        const code = document.getElementById('coupon-code').value.trim();
        const msg = document.getElementById('coupon-message');

        if (!code) {
            msg.className = "text-xs mt-2 text-amber-400";
            msg.innerText = "Vui lòng nhập mã giảm giá";
            return;
        }

        const formData = new FormData();
        formData.append('code', code);

        fetch('index.php?page=cart-apply-coupon', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (data.status) {
                    msg.className = "text-xs mt-2 text-primary font-semibold";
                    msg.innerText = data.message;

                    document.getElementById('cart-discount').innerText = data.discount;
                    document.getElementById('cart-total').innerText = data.total;
                    showToast('Áp dụng mã giảm giá thành công!');
                } else {
                    msg.className = "text-xs mt-2 text-red-400 font-semibold";
                    msg.innerText = data.message;
                }
            })
            .catch(err => console.error(err));
    }

    // 7. Chuyển sang trang Thanh toán (Kiểm tra chọn sản phẩm)
    function proceedToCheckout() {
        const selElem = document.getElementById('selected-summary-count');
        const selCount = selElem ? parseInt(selElem.innerText) : 0;

        if (selCount <= 0) {
            showToast('Vui lòng chọn ít nhất 1 sản phẩm để tiến hành thanh toán!', true);
            return;
        }

        window.location.href = 'index.php?page=checkout';
    }
</script>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>