<?php
require_once ROOT_PATH . '/app/Models/BookModel.php';
require_once ROOT_PATH . '/app/Models/PromotionModel.php';

class CartController
{
    private $bookModel;

    public function __construct()
    {
        $this->bookModel = new BookModel();
    }

    // 1. Chuẩn hóa dữ liệu giỏ hàng và cập nhật thông tin tồn kho mới nhất từ DB
    private function normalizeCart()
    {
        if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
            return;
        }

        foreach ($_SESSION['cart'] as $pid => $it) {
            $qty = is_array($it) && isset($it['qty']) ? (int)$it['qty'] : (int)$it;
            $product = $this->bookModel->getBookById((int)$pid);

            if ($product && (int)($product['is_active'] ?? 1) === 1) { // sách bị ẩn coi như không còn bán
                $stock = max(0, (int)($product['stock_quantity'] ?? 0));
                // Nếu số lượng trong giỏ vượt quá tồn kho (và còn hàng) thì gán lại bằng tồn kho
                if ($stock > 0 && $qty > $stock) {
                    $qty = $stock;
                }

                $_SESSION['cart'][$pid] = [
                    'id'             => (int)$product['id'],
                    'title'          => $product['title'],
                    'price'          => (float)$product['price'],
                    'img'            => !empty($product['image']) ? $product['image'] : 'https://via.placeholder.com/150',
                    'author'         => !empty($product['author_name']) ? $product['author_name'] : 'Đang cập nhật',
                    'type'           => 'Sách giấy',
                    'qty'            => max(1, $qty),
                    'stock_quantity' => $stock
                ];
            } else {
                // Nếu sách đã bị xóa khỏi hệ thống -> xóa khỏi giỏ
                unset($_SESSION['cart'][$pid]);
            }
        }

        // Đồng bộ danh sách các sản phẩm đang được chọn
        $this->initSelectedIds();
    }

    // 2. Khởi tạo danh sách sản phẩm được chọn (Mặc định chọn tất cả sản phẩm còn hàng)
    private function initSelectedIds()
    {
        if (!isset($_SESSION['selected_cart_ids']) || !is_array($_SESSION['selected_cart_ids'])) {
            $_SESSION['selected_cart_ids'] = [];
            if (!empty($_SESSION['cart'])) {
                foreach ($_SESSION['cart'] as $pid => $item) {
                    if (($item['stock_quantity'] ?? 0) > 0) {
                        $_SESSION['selected_cart_ids'][] = (int)$pid;
                    }
                }
            }
        } else {
            // Lọc chỉ giữ lại những ID còn tồn tại trong giỏ hàng
            $cartKeys = array_keys($_SESSION['cart'] ?? []);
            $_SESSION['selected_cart_ids'] = array_values(array_intersect($_SESSION['selected_cart_ids'], $cartKeys));
        }
    }

    // 3. Tính toán tổng tiền giỏ hàng (Chỉ tính cho các sản phẩm ĐƯỢC CHỌN)
    private function calculateCart($onlySelected = true)
    {
        $this->normalizeCart();

        if (empty($_SESSION['cart'])) {
            return [
                'subtotal'       => 0,
                'discount'       => 0,
                'total'          => 0,
                'progress'       => 0,
                'missing'        => 500000,
                'selected_count' => 0,
                'total_items'    => 0
            ];
        }

        $selectedIds = $_SESSION['selected_cart_ids'] ?? [];
        $subtotal = 0;
        $selectedCount = 0;

        foreach ($_SESSION['cart'] as $pid => $item) {
            $isSelected = in_array((int)$pid, $selectedIds);
            $stock = (int)($item['stock_quantity'] ?? 0);

            // Chỉ tính tiền nếu sản phẩm còn hàng và (nếu $onlySelected = true thì phải được chọn)
            if ($stock > 0 && (!$onlySelected || $isSelected)) {
                $subtotal += (float)$item['price'] * (int)$item['qty'];
                $selectedCount++;
            }
        }

        // Tính giảm giá theo mã coupon
        $discount = 0;
        if (isset($_SESSION['coupon']) && $subtotal > 0) {
            $coupon = $_SESSION['coupon'];
            if ($subtotal >= $coupon['min_order_value']) {
                if ($coupon['discount_type'] === 'percent') {
                    $discount = $subtotal * ((float)$coupon['discount_value'] / 100);
                } else {
                    $discount = (float)$coupon['discount_value'];
                }
            }
        }

        if ($discount > $subtotal) {
            $discount = $subtotal;
        }

        $total = max(0, $subtotal - $discount);

        // Tính thanh tiến trình Freeship (ngưỡng 500.000đ)
        $freeship_threshold = 500000;
        $missing = max(0, $freeship_threshold - $subtotal);
        $percent = $subtotal > 0 ? min(100, round(($subtotal / $freeship_threshold) * 100)) : 0;

        $totalCartItems = array_sum(array_column($_SESSION['cart'], 'qty'));

        return [
            'subtotal'       => $subtotal,
            'discount'       => $discount,
            'total'          => $total,
            'progress'       => $percent,
            'missing'        => $missing,
            'selected_count' => $selectedCount,
            'total_items'    => $totalCartItems
        ];
    }

    // 4. AJAX: Cập nhật số lượng (Tăng / Giảm / Nhập trực tiếp)
    public function updateAjax()
    {
        header('Content-Type: application/json');

        $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
        $action = isset($_POST['action']) ? $_POST['action'] : ''; // 'increase', 'decrease', 'set'
        $customQty = isset($_POST['qty']) ? (int)$_POST['qty'] : 0;

        if ($id <= 0 || !isset($_SESSION['cart'][$id])) {
            echo json_encode(['status' => false, 'message' => 'Sản phẩm không hợp lệ']);
            exit;
        }

        $product = $this->bookModel->getBookById($id);
        $stock = max(0, (int)($product['stock_quantity'] ?? 0));

        if ($stock <= 0) {
            echo json_encode(['status' => false, 'message' => 'Sản phẩm này hiện đã hết hàng trong kho!']);
            exit;
        }

        $currentQty = (int)$_SESSION['cart'][$id]['qty'];

        if ($action === 'increase') {
            if ($currentQty >= $stock) {
                echo json_encode([
                    'status'  => false,
                    'message' => "Rất tiếc, sản phẩm này trong kho chỉ còn {$stock} cuốn!",
                    'qty'     => $stock
                ]);
                exit;
            }
            $_SESSION['cart'][$id]['qty']++;
        } elseif ($action === 'decrease') {
            if ($currentQty > 1) {
                $_SESSION['cart'][$id]['qty']--;
            }
        } elseif ($action === 'set' && $customQty > 0) {
            if ($customQty > $stock) {
                $_SESSION['cart'][$id]['qty'] = $stock;
                $msg = "Số lượng đã được tự điều chỉnh về tối đa trong kho ({$stock} cuốn)";
            } else {
                $_SESSION['cart'][$id]['qty'] = max(1, $customQty);
                $msg = null;
            }
        }

        $calc = $this->calculateCart(true);
        $itemTotal = (float)$_SESSION['cart'][$id]['price'] * (int)$_SESSION['cart'][$id]['qty'];

        echo json_encode([
            'status'         => true,
            'message'        => $msg ?? null,
            'qty'            => $_SESSION['cart'][$id]['qty'],
            'item_total'     => number_format($itemTotal, 0, ',', '.') . 'đ',
            'subtotal'       => number_format($calc['subtotal'], 0, ',', '.') . 'đ',
            'discount'       => number_format($calc['discount'], 0, ',', '.') . 'đ',
            'total'          => number_format($calc['total'], 0, ',', '.') . 'đ',
            'progress'       => $calc['progress'],
            'missing'        => number_format($calc['missing'], 0, ',', '.') . 'đ',
            'total_items'    => $calc['total_items'],
            'selected_count' => $calc['selected_count']
        ]);
        exit;
    }

    // 5. AJAX: Chọn / Bỏ chọn sản phẩm để thanh toán
    public function selectAjax()
    {
        header('Content-Type: application/json');

        $this->normalizeCart();

        $action = isset($_POST['action']) ? $_POST['action'] : 'toggle'; // 'toggle', 'all'
        $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
        $checked = isset($_POST['checked']) ? filter_var($_POST['checked'], FILTER_VALIDATE_BOOLEAN) : false;

        if (!isset($_SESSION['selected_cart_ids']) || !is_array($_SESSION['selected_cart_ids'])) {
            $_SESSION['selected_cart_ids'] = [];
        }

        if ($action === 'all') {
            if ($checked) {
                // Chọn tất cả sản phẩm còn hàng
                $_SESSION['selected_cart_ids'] = [];
                foreach ($_SESSION['cart'] as $pid => $item) {
                    if (($item['stock_quantity'] ?? 0) > 0) {
                        $_SESSION['selected_cart_ids'][] = (int)$pid;
                    }
                }
            } else {
                // Bỏ chọn tất cả
                $_SESSION['selected_cart_ids'] = [];
            }
        } elseif ($action === 'toggle' && $id > 0) {
            if ($checked) {
                // Kiểm tra còn hàng mới cho chọn
                $stock = (int)($_SESSION['cart'][$id]['stock_quantity'] ?? 0);
                if ($stock > 0 && !in_array($id, $_SESSION['selected_cart_ids'])) {
                    $_SESSION['selected_cart_ids'][] = $id;
                }
            } else {
                $_SESSION['selected_cart_ids'] = array_values(array_diff($_SESSION['selected_cart_ids'], [$id]));
            }
        }

        $calc = $this->calculateCart(true);

        // Kiểm tra xem tất cả các sản phẩm còn hàng đã được chọn hết chưa
        $inStockIds = [];
        foreach ($_SESSION['cart'] as $pid => $item) {
            if (($item['stock_quantity'] ?? 0) > 0) {
                $inStockIds[] = (int)$pid;
            }
        }
        $isAllSelected = !empty($inStockIds) && count(array_intersect($inStockIds, $_SESSION['selected_cart_ids'])) === count($inStockIds);

        echo json_encode([
            'status'          => true,
            'selected_ids'    => $_SESSION['selected_cart_ids'],
            'is_all_selected' => $isAllSelected,
            'selected_count'  => $calc['selected_count'],
            'subtotal'        => number_format($calc['subtotal'], 0, ',', '.') . 'đ',
            'discount'        => number_format($calc['discount'], 0, ',', '.') . 'đ',
            'total'           => number_format($calc['total'], 0, ',', '.') . 'đ',
            'progress'        => $calc['progress'],
            'missing'         => number_format($calc['missing'], 0, ',', '.') . 'đ',
            'can_checkout'    => $calc['selected_count'] > 0
        ]);
        exit;
    }

    // 6. AJAX: Xóa sản phẩm khỏi giỏ hàng
    public function removeAjax()
    {
        header('Content-Type: application/json');
        $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;

        if ($id > 0 && isset($_SESSION['cart'][$id])) {
            unset($_SESSION['cart'][$id]);

            if (isset($_SESSION['selected_cart_ids']) && is_array($_SESSION['selected_cart_ids'])) {
                $_SESSION['selected_cart_ids'] = array_values(array_diff($_SESSION['selected_cart_ids'], [$id]));
            }

            if (empty($_SESSION['cart'])) {
                unset($_SESSION['coupon']);
                $_SESSION['selected_cart_ids'] = [];
            }

            $calc = $this->calculateCart(true);

            echo json_encode([
                'status'         => true,
                'is_empty'       => empty($_SESSION['cart']),
                'subtotal'       => number_format($calc['subtotal'], 0, ',', '.') . 'đ',
                'discount'       => number_format($calc['discount'], 0, ',', '.') . 'đ',
                'total'          => number_format($calc['total'], 0, ',', '.') . 'đ',
                'progress'       => $calc['progress'],
                'missing'        => number_format($calc['missing'], 0, ',', '.') . 'đ',
                'total_items'    => $calc['total_items'],
                'selected_count' => $calc['selected_count']
            ]);
            exit;
        }

        echo json_encode(['status' => false, 'message' => 'Sản phẩm không tồn tại']);
        exit;
    }

    // 7. AJAX: Xóa các sản phẩm đã chọn
    public function removeSelectedAjax()
    {
        header('Content-Type: application/json');

        if (!empty($_SESSION['selected_cart_ids']) && !empty($_SESSION['cart'])) {
            foreach ($_SESSION['selected_cart_ids'] as $sid) {
                unset($_SESSION['cart'][$sid]);
            }
            $_SESSION['selected_cart_ids'] = [];

            if (empty($_SESSION['cart'])) {
                unset($_SESSION['coupon']);
            }

            $calc = $this->calculateCart(true);

            echo json_encode([
                'status'         => true,
                'is_empty'       => empty($_SESSION['cart']),
                'subtotal'       => number_format($calc['subtotal'], 0, ',', '.') . 'đ',
                'discount'       => number_format($calc['discount'], 0, ',', '.') . 'đ',
                'total'          => number_format($calc['total'], 0, ',', '.') . 'đ',
                'progress'       => $calc['progress'],
                'missing'        => number_format($calc['missing'], 0, ',', '.') . 'đ',
                'total_items'    => $calc['total_items'],
                'selected_count' => 0
            ]);
            exit;
        }

        echo json_encode(['status' => false, 'message' => 'Chưa có sản phẩm nào được chọn để xóa']);
        exit;
    }

    // 8. AJAX: Áp dụng mã giảm giá
    public function applyCouponAjax()
    {
        header('Content-Type: application/json');
        $code = isset($_POST['code']) ? strtoupper(trim($_POST['code'])) : '';

        if (empty($code)) {
            echo json_encode(['status' => false, 'message' => 'Vui lòng nhập mã giảm giá']);
            exit;
        }

        $promoModel = new PromotionModel();
        $coupon = $promoModel->checkCoupon($code);

        if (!$coupon) {
            echo json_encode(['status' => false, 'message' => 'Mã giảm giá không tồn tại hoặc đã hết hạn']);
            exit;
        }

        $calc = $this->calculateCart(true);
        $selectedSubtotal = $calc['subtotal'];

        if ($selectedSubtotal <= 0) {
            echo json_encode(['status' => false, 'message' => 'Vui lòng chọn ít nhất một sản phẩm trong giỏ để áp dụng mã giảm giá']);
            exit;
        }

        if ($selectedSubtotal < (float)$coupon['min_order_value']) {
            echo json_encode([
                'status'  => false,
                'message' => 'Đơn hàng các sản phẩm được chọn chưa đủ ' . number_format($coupon['min_order_value'], 0, ',', '.') . 'đ để dùng mã này.'
            ]);
            exit;
        }

        $_SESSION['coupon'] = [
            'code'            => $coupon['code'],
            'discount_type'   => $coupon['discount_type'],
            'discount_value'  => (float)$coupon['discount_value'],
            'min_order_value' => (float)$coupon['min_order_value']
        ];

        $newCalc = $this->calculateCart(true);

        echo json_encode([
            'status'   => true,
            'message'  => 'Áp dụng mã giảm giá thành công!',
            'discount' => number_format($newCalc['discount'], 0, ',', '.') . 'đ',
            'total'    => number_format($newCalc['total'], 0, ',', '.') . 'đ'
        ]);
        exit;
    }

    // 9. Thêm vào giỏ hàng từ chi tiết sản phẩm
    public function addAjax()
    {
        header('Content-Type: application/json');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $productId = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;
            $quantity = isset($_POST['quantity']) ? max(1, (int)$_POST['quantity']) : 1;

            if ($productId > 0) {
                $product = $this->bookModel->getBookById($productId);
                if ($product && (int)($product['is_active'] ?? 1) === 1) { // sách bị ẩn coi như không còn bán
                    $stock = max(0, (int)($product['stock_quantity'] ?? 0));
                    if ($stock <= 0) {
                        echo json_encode(['status' => false, 'message' => 'Rất tiếc, sản phẩm này đã hết hàng!']);
                        exit;
                    }

                    if (!isset($_SESSION['cart'])) {
                        $_SESSION['cart'] = [];
                    }

                    $currentQty = isset($_SESSION['cart'][$productId]['qty']) ? (int)$_SESSION['cart'][$productId]['qty'] : 0;
                    
                    if ($currentQty >= $stock) {
                        echo json_encode([
                            'status'  => false,
                            'message' => "Bạn đã có {$stock} cuốn trong giỏ hàng (đã đạt giới hạn tồn kho)!"
                        ]);
                        exit;
                    }

                    $newQty = $currentQty + $quantity;

                    if ($newQty > $stock) {
                        $newQty = $stock;
                        $msg = "Đã thêm tối đa {$stock} cuốn vào giỏ do giới hạn tồn kho.";
                    } else {
                        $msg = 'Đã thêm vào giỏ hàng thành công!';
                    }

                    $_SESSION['cart'][$productId] = [
                        'id'             => (int)$product['id'],
                        'title'          => $product['title'],
                        'price'          => (float)$product['price'],
                        'img'            => !empty($product['image']) ? $product['image'] : 'https://via.placeholder.com/150',
                        'author'         => !empty($product['author_name']) ? $product['author_name'] : 'Đang cập nhật',
                        'type'           => 'Sách giấy',
                        'qty'            => $newQty,
                        'stock_quantity' => $stock
                    ];

                    // Nếu là hành động "Mua ngay", ưu tiên chọn duy nhất sản phẩm này
                    if (!empty($_POST['buy_now'])) {
                        $_SESSION['selected_cart_ids'] = [$productId];
                    } else {
                        // Tự động tích chọn sản phẩm vừa thêm nếu chưa có
                        if (!isset($_SESSION['selected_cart_ids']) || !is_array($_SESSION['selected_cart_ids'])) {
                            $_SESSION['selected_cart_ids'] = [];
                        }
                        if (!in_array($productId, $_SESSION['selected_cart_ids'])) {
                            $_SESSION['selected_cart_ids'][] = $productId;
                        }
                    }

                    $totalItems = array_sum(array_column($_SESSION['cart'], 'qty'));

                    echo json_encode([
                        'status'      => true,
                        'message'     => $msg,
                        'total_items' => $totalItems
                    ]);
                    exit;
                }
            }
        }

        echo json_encode(['status' => false, 'message' => 'Lỗi: Sản phẩm không tồn tại']);
        exit;
    }

    // 10. Thêm vào giỏ hàng từ trang danh sách (Card sản phẩm)
    public function addToCartAjax()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['status' => 'error', 'message' => 'Invalid request']);
            exit;
        }

        header('Content-Type: application/json');
        $bookId = isset($_POST['book_id']) ? (int)$_POST['book_id'] : 0;
        $quantity = isset($_POST['quantity']) ? max(1, (int)$_POST['quantity']) : 1;

        if ($bookId <= 0) {
            echo json_encode(['status' => 'error', 'message' => 'Sản phẩm không hợp lệ']);
            exit;
        }

        $product = $this->bookModel->getBookById($bookId);
        if (!$product || (int)($product['is_active'] ?? 1) !== 1) {
            echo json_encode(['status' => 'error', 'message' => 'Sản phẩm không tồn tại']);
            exit;
        }

        $stock = max(0, (int)($product['stock_quantity'] ?? 0));
        if ($stock <= 0) {
            echo json_encode(['status' => 'error', 'message' => 'Sản phẩm đã hết hàng']);
            exit;
        }

        if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }

        $currentQty = isset($_SESSION['cart'][$bookId]['qty']) ? (int)$_SESSION['cart'][$bookId]['qty'] : 0;

        if ($currentQty >= $stock) {
            echo json_encode([
                'status'  => 'error',
                'message' => "Bạn đã có {$stock} cuốn trong giỏ (đã đạt giới hạn tồn kho)!"
            ]);
            exit;
        }

        $newQty = $currentQty + $quantity;
        if ($newQty > $stock) {
            $newQty = $stock;
        }

        $_SESSION['cart'][$bookId] = [
            'id'             => (int)$product['id'],
            'title'          => $product['title'],
            'price'          => (float)$product['price'],
            'img'            => !empty($product['image']) ? $product['image'] : 'https://via.placeholder.com/150',
            'author'         => !empty($product['author_name']) ? $product['author_name'] : 'Đang cập nhật',
            'type'           => 'Sách giấy',
            'qty'            => $newQty,
            'stock_quantity' => $stock
        ];

        if (!isset($_SESSION['selected_cart_ids']) || !is_array($_SESSION['selected_cart_ids'])) {
            $_SESSION['selected_cart_ids'] = [];
        }
        if (!in_array($bookId, $_SESSION['selected_cart_ids'])) {
            $_SESSION['selected_cart_ids'][] = $bookId;
        }

        $totalItems = array_sum(array_column($_SESSION['cart'], 'qty'));

        echo json_encode([
            'status'      => 'success',
            'message'     => 'Đã thêm vào giỏ hàng thành công',
            'total_items' => $totalItems
        ]);
        exit;
    }

    // 11. Trang hiển thị giỏ hàng
    public function index()
    {
        $this->normalizeCart();

        $cart_items = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
        $selected_ids = isset($_SESSION['selected_cart_ids']) ? $_SESSION['selected_cart_ids'] : [];

        $calc = $this->calculateCart(true);

        $subtotal = $calc['subtotal'];
        $discount = $calc['discount'];
        $total = $calc['total'];
        $missing_for_freeship = $calc['missing'];
        $progress_percent = $calc['progress'];
        $selected_count = $calc['selected_count'];

        // Kiểm tra xem tất cả các sản phẩm còn hàng đã được chọn hết chưa
        $inStockCount = 0;
        foreach ($cart_items as $item) {
            if (($item['stock_quantity'] ?? 0) > 0) $inStockCount++;
        }
        $is_all_selected = ($inStockCount > 0 && count(array_intersect($selected_ids, array_keys($cart_items))) >= $inStockCount);

        // Gợi ý sản phẩm
        $recommendations = $this->bookModel->getNewArrivals(5);

        require_once ROOT_PATH . '/app/Views/client/cart.php';
    }
}
