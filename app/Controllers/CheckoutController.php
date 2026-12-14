<?php
require_once ROOT_PATH . '/app/Helpers/upload.php';

require_once ROOT_PATH . '/vendor/autoload.php';
require_once ROOT_PATH . '/app/Models/OrderModel.php';
require_once ROOT_PATH . '/app/Models/ProfileModel.php';
require_once ROOT_PATH . '/app/Models/BookModel.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class CheckoutController
{
    const PAYMENT_METHODS = ['COD', 'BANK'];

    /**
     * Lấy lại thông tin MỚI NHẤT từ DB cho các sản phẩm được chọn (giá, tên, tồn kho, trạng thái hiển thị).
     * Trả về ['items' => [...]] hoặc ['error' => 'thông báo'] nếu có sản phẩm không mua được.
     */
    private function loadCheckoutItems(array $selectedIds)
    {
        $bookModel = new BookModel();
        $items = [];
        foreach ($selectedIds as $sid) {
            $sid = (int)$sid;
            if (!isset($_SESSION['cart'][$sid])) {
                continue;
            }
            $cartItem = $_SESSION['cart'][$sid];
            $product = $bookModel->getBookById($sid);
            $title = $product['title'] ?? ($cartItem['title'] ?? 'Sản phẩm');

            if (!$product || (isset($product['is_active']) && (int)$product['is_active'] !== 1)) {
                return ['error' => 'Sản phẩm "' . $title . '" không còn được bán trên hệ thống.'];
            }

            $stock = max(0, (int)($product['stock_quantity'] ?? 0));
            $qty = max(1, (int)($cartItem['qty'] ?? 1));
            if ($stock <= 0) {
                return ['error' => 'Sản phẩm "' . $title . '" hiện đã hết hàng, vui lòng bỏ chọn để thanh toán.'];
            }
            if ($qty > $stock) {
                return ['error' => 'Sản phẩm "' . $title . '" chỉ còn ' . $stock . ' cuốn trong kho. Vui lòng điều chỉnh lại số lượng!'];
            }

            // Luôn dùng giá & tên hiện tại trong DB (tránh mua theo giá cũ lưu trong giỏ)
            $item = array_merge($cartItem, [
                'id'             => (int)$product['id'],
                'title'          => $product['title'],
                'price'          => (float)$product['price'],
                'qty'            => $qty,
                'stock_quantity' => $stock,
            ]);
            $_SESSION['cart'][$sid] = $item;
            $items[$sid] = $item;
        }
        return ['items' => $items];
    }

    private function alertAndRedirect($message, $url = 'index.php?page=cart')
    {
        echo "<script>alert('" . js_str($message) . "'); window.location.href='" . js_str($url) . "';</script>";
        exit;
    }

    // Người đang xem có quyền với đơn này không: chủ tài khoản đặt đơn, hoặc chính phiên trình duyệt đã đặt đơn
    private function canAccessOrder($orderRow)
    {
        if (!$orderRow) {
            return false;
        }
        $userId = $_SESSION['user']['id'] ?? null;
        if ($userId && !empty($orderRow['user_id']) && (int)$orderRow['user_id'] === (int)$userId) {
            return true;
        }
        return in_array((int)$orderRow['id'], array_map('intval', $_SESSION['my_orders'] ?? []), true);
    }

    // Mã đơn ngẫu nhiên, không đoán được (VD: ORD-261214-9F3A1C7B)
    private function generateOrderCode()
    {
        return 'ORD-' . date('ymd') . '-' . strtoupper(bin2hex(random_bytes(4)));
    }

    // Helper: Tính toán tổng tiền dựa trên danh sách sản phẩm ĐƯỢC CHỌN
    private function calculateTotals(array $items)
    {
        if (empty($items)) {
            return ['subtotal' => 0, 'discount' => 0, 'total_raw' => 0];
        }

        $subtotal = 0;
        foreach ($items as $item) {
            $subtotal += (float)$item['price'] * (int)$item['qty'];
        }

        // Kiểm tra lại mã giảm giá trong DB (có thể đã bị tắt / hết hạn / hết lượt sau khi khách áp dụng)
        if (isset($_SESSION['coupon'])) {
            require_once ROOT_PATH . '/app/Models/PromotionModel.php';
            $fresh = (new PromotionModel())->checkCoupon($_SESSION['coupon']['code'] ?? '');
            if (!$fresh) {
                unset($_SESSION['coupon']);
            } else {
                $_SESSION['coupon'] = [
                    'code'            => $fresh['code'],
                    'discount_type'   => $fresh['discount_type'],
                    'discount_value'  => (float)$fresh['discount_value'],
                    'min_order_value' => (float)$fresh['min_order_value'],
                ];
            }
        }

        $discount = 0;
        // Kiểm tra mã giảm giá từ Session
        if (isset($_SESSION['coupon']) && $subtotal > 0) {
            $coupon = $_SESSION['coupon'];
            if ($subtotal >= (float)$coupon['min_order_value']) {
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

        return [
            'subtotal'  => $subtotal,
            'discount'  => $discount,
            'total_raw' => max(0, $subtotal - $discount)
        ];
    }

    // 1. Hiển thị trang Thanh toán (Checkout)
    public function index()
    {
        // 1. Kiểm tra giỏ hàng
        if (empty($_SESSION['cart'])) {
            header("Location: index.php?page=cart");
            exit;
        }

        // 2. Lấy danh sách sản phẩm được chọn để thanh toán
        $selectedIds = $_SESSION['selected_cart_ids'] ?? [];
        if (empty($selectedIds)) {
            // Nếu chưa có mảng chọn -> mặc định chọn các sản phẩm còn hàng
            $selectedIds = [];
            foreach ($_SESSION['cart'] as $pid => $it) {
                if (($it['stock_quantity'] ?? 1) > 0) {
                    $selectedIds[] = (int)$pid;
                }
            }
            $_SESSION['selected_cart_ids'] = $selectedIds;
        }

        $selectedIds = array_intersect($selectedIds, array_keys($_SESSION['cart']));
        if (empty($selectedIds)) {
            header("Location: index.php?page=cart");
            exit;
        }

        // Lọc danh sách sản phẩm thanh toán (giá, tồn kho, trạng thái lấy mới từ DB)
        $loaded = $this->loadCheckoutItems($selectedIds);
        if (isset($loaded['error'])) {
            $this->alertAndRedirect($loaded['error']);
        }
        $cart_items = $loaded['items'];

        // 3. Lấy địa chỉ của người dùng nếu đã đăng nhập
        $userAddress = null;
        $userAddresses = [];
        if (isset($_SESSION['user']) && !empty($_SESSION['user']['id'])) {
            $profileModel = new ProfileModel();
            $userAddress = $profileModel->getDefaultAddress($_SESSION['user']['id']);
            $userAddresses = $profileModel->getAddresses($_SESSION['user']['id']);
        }

        // 4. Tính toán số tiền
        $calc = $this->calculateTotals($cart_items);

        // Phí ship: Đơn hàng >= 500k miễn phí, dưới 500k là 30.000đ
        $shipping_fee = ($calc['subtotal'] >= 500000) ? 0 : 30000;
        $total_final = $calc['total_raw'] + $shipping_fee;

        $summary = [
            'subtotal'         => number_format($calc['subtotal'], 0, ',', '.') . 'đ',
            'subtotal_raw'     => $calc['subtotal'],
            'discount'         => number_format($calc['discount'], 0, ',', '.') . 'đ',
            'discount_raw'     => $calc['discount'],
            'shipping'         => ($shipping_fee === 0) ? 'Miễn phí' : number_format($shipping_fee, 0, ',', '.') . 'đ',
            'shipping_fee_raw' => $shipping_fee,
            'total'            => number_format($total_final, 0, ',', '.') . 'đ',
            'total_raw'        => $total_final
        ];

        // 5. Gọi View Checkout
        require_once ROOT_PATH . '/app/Views/client/checkout.php';
    }

    // 2. Xử lý nút "Đặt Hàng Ngay" (Lưu vào Database)
    public function process()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: index.php");
            exit;
        }

        if (empty($_SESSION['cart'])) {
            header("Location: index.php?page=cart");
            exit;
        }

        // 1. Xác định chính xác các sản phẩm được chọn để thanh toán
        $selectedIds = $_SESSION['selected_cart_ids'] ?? [];
        $selectedIds = array_intersect($selectedIds, array_keys($_SESSION['cart']));

        if (empty($selectedIds)) {
            echo "<script>alert('Vui lòng chọn ít nhất 1 sản phẩm để thanh toán!'); window.location.href='index.php?page=cart';</script>";
            exit;
        }

        // 2. LẤY GIÁ / TỒN KHO / TRẠNG THÁI MỚI NHẤT TỪ DATABASE TRƯỚC KHI TẠO ĐƠN
        $loaded = $this->loadCheckoutItems($selectedIds);
        if (isset($loaded['error'])) {
            $this->alertAndRedirect($loaded['error']);
        }
        $checkoutItems = $loaded['items'];
        if (empty($checkoutItems)) {
            $this->alertAndRedirect('Vui lòng chọn ít nhất 1 sản phẩm để thanh toán!');
        }

        // 3. Lấy dữ liệu cá nhân từ Form
        $fullname = isset($_POST['fullname']) ? trim($_POST['fullname']) : '';
        $phone    = isset($_POST['phone']) ? trim($_POST['phone']) : '';
        $email    = isset($_POST['email']) ? trim($_POST['email']) : '';
        $note     = isset($_POST['note']) ? trim($_POST['note']) : '';
        $payment_method = strtoupper(isset($_POST['payment_method']) ? trim($_POST['payment_method']) : 'COD');

        // Kiểm tra dữ liệu ở server (không chỉ dựa vào kiểm tra trên trình duyệt)
        $back = function ($msg) {
            echo "<script>alert('" . js_str($msg) . "'); window.history.back();</script>";
            exit;
        };
        if (mb_strlen($fullname) < 2 || mb_strlen($fullname) > 100) {
            $back('Vui lòng nhập họ tên người nhận (2 - 100 ký tự)!');
        }
        $cleanPhone = preg_replace('/[^0-9]/', '', $phone);
        if (strlen($cleanPhone) < 9 || strlen($cleanPhone) > 11) {
            $back('Vui lòng nhập số điện thoại người nhận hợp lệ (9 - 11 chữ số)!');
        }
        if ($email !== '' && (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 100)) {
            $back('Email không hợp lệ!');
        }
        if (!in_array($payment_method, self::PAYMENT_METHODS, true)) {
            $back('Phương thức thanh toán không hợp lệ!');
        }
        if (mb_strlen($note) > 1000) {
            $back('Ghi chú tối đa 1000 ký tự!');
        }

        // 4. Xử lý địa chỉ nhận hàng
        $address_input = !empty($_POST['address']) ? trim($_POST['address']) : (!empty($_POST['address_detail']) ? trim($_POST['address_detail']) : '');
        $city_text     = isset($_POST['city_text']) ? trim($_POST['city_text']) : '';
        $district_text = isset($_POST['district_text']) ? trim($_POST['district_text']) : '';
        $ward_text     = isset($_POST['ward_text']) ? trim($_POST['ward_text']) : '';

        $address_parts = [];
        if (!empty($address_input)) {
            $address_parts[] = $address_input;
        }
        if (!empty($ward_text) && (empty($address_input) || mb_stripos($address_input, $ward_text) === false)) {
            $address_parts[] = $ward_text;
        }
        if (!empty($district_text) && (empty($address_input) || mb_stripos($address_input, $district_text) === false)) {
            $address_parts[] = $district_text;
        }
        if (!empty($city_text) && (empty($address_input) || mb_stripos($address_input, $city_text) === false)) {
            $address_parts[] = $city_text;
        }
        $full_address = !empty($address_parts) ? implode(', ', $address_parts) : 'Nhận tại cửa hàng';

        // 5. Tính toán tiền Server-side bảo mật cho các sản phẩm được chọn
        $calc = $this->calculateTotals($checkoutItems);
        $shipping_fee = ($calc['subtotal'] >= 500000) ? 0 : 30000;
        $total_amount = $calc['total_raw'] + $shipping_fee;

        // 6. Xử lý ảnh biên lai chuyển khoản (nếu khách upload tại bước thanh toán)
        $payment_proof = null;
        if (isset($_FILES['payment_proof']) && $_FILES['payment_proof']['error'] === UPLOAD_ERR_OK) {
            $fileTmp  = $_FILES['payment_proof']['tmp_name'];
            $fileName = $_FILES['payment_proof']['name'];
            $fileExt  = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
            $allowed  = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            if (in_array($fileExt, $allowed) && safe_image_filename($_FILES['payment_proof'])) {
                $uploadDir = ROOT_PATH . '/public/uploads/payments/';
                if (!is_dir($uploadDir)) {
                    @mkdir($uploadDir, 0777, true);
                }
                $newFileName = 'proof_' . time() . '_' . uniqid() . '.' . $fileExt;
                if (move_uploaded_file($fileTmp, $uploadDir . $newFileName)) {
                    $payment_proof = 'uploads/payments/' . $newFileName;
                }
            }
        }

        // 7. Chuẩn bị dữ liệu đơn hàng
        $orderData = [
            'order_code'       => $this->generateOrderCode(),
            'user_id'          => isset($_SESSION['user']['id']) ? (int)$_SESSION['user']['id'] : null,
            'customer_name'    => $fullname,
            'customer_phone'   => $phone,
            'customer_email'   => $email,
            'shipping_address' => $full_address,
            'subtotal'         => $calc['subtotal'],
            'shipping_fee'     => $shipping_fee,
            'discount_amount'  => $calc['discount'],
            'total_amount'     => $total_amount,
            'payment_method'   => $payment_method,
            'payment_status'   => 'unpaid',
            'payment_proof'    => $payment_proof,
            'status'           => 'pending',
            'note'             => $note,
            'coupon_code'      => ($calc['discount'] > 0 && isset($_SESSION['coupon'])) ? $_SESSION['coupon']['code'] : null
        ];

        // 8. Lưu đơn hàng vào Database
        $orderModel = new OrderModel();
        $newOrderId = $orderModel->createOrder($orderData, $checkoutItems);

        if (!$newOrderId && ($orderModel->lastError['type'] ?? '') === 'out_of_stock') {
            // Có người vừa mua hết hàng trước -> đơn bị hủy toàn bộ, ảnh biên lai (nếu có) bỏ đi
            if ($payment_proof) {
                @unlink(ROOT_PATH . '/public/' . $payment_proof);
            }
            $this->alertAndRedirect('Rất tiếc, sản phẩm "' . $orderModel->lastError['title'] . '" vừa hết hàng. Vui lòng kiểm tra lại giỏ hàng!');
        }

        if ($newOrderId) {
            // Ghi nhớ đơn này thuộc về phiên trình duyệt hiện tại (để xem trang thành công / gửi biên lai)
            $_SESSION['my_orders'] = array_slice(array_merge($_SESSION['my_orders'] ?? [], [(int)$newOrderId]), -20);
            // --- TỰ ĐỘNG LƯU ĐỊA CHỈ VÀO SỔ ĐỊA CHỈ NẾU TÀI KHOẢN MỚI CHƯA CÓ ĐỊA CHỈ GIAO HÀNG ---
            if (!empty($orderData['user_id']) && !empty($full_address) && $full_address !== 'Nhận tại cửa hàng') {
                $userId = (int)$orderData['user_id'];
                $profileModel = new ProfileModel();
                $addressCount = $profileModel->countUserAddresses($userId);

                // Nếu tài khoản mới chưa có địa chỉ giao hàng nào trong sổ địa chỉ:
                // Lưu địa chỉ đơn đầu tiên này vào sổ địa chỉ và đặt làm mặc định
                if ($addressCount === 0) {
                    $profileModel->addAddress([
                        'user_id'        => $userId,
                        'contact_name'   => !empty($fullname) ? $fullname : ($_SESSION['user']['name'] ?? 'Người nhận'),
                        'contact_phone'  => !empty($phone) ? $phone : ($_SESSION['user']['phone'] ?? ''),
                        'address_detail' => $full_address,
                        'type'           => !empty($_POST['address_type']) ? trim($_POST['address_type']) : 'Nhà riêng',
                        'is_default'     => 1
                    ]);

                    // Đồng thời lưu số điện thoại vào tài khoản nếu user chưa có SĐT
                    if (empty($_SESSION['user']['phone']) && !empty($phone)) {
                        $profileModel->updateUserPhone($userId, $phone);
                        $_SESSION['user']['phone'] = $phone;
                    }
                } elseif (!empty($_POST['save_address'])) {
                    // Nếu tài khoản đã có địa chỉ nhưng khách chọn lưu thêm địa chỉ mới này
                    $isDefaultNew = !empty($_POST['is_default']) ? 1 : 0;
                    $profileModel->addAddress([
                        'user_id'        => $userId,
                        'contact_name'   => !empty($fullname) ? $fullname : ($_SESSION['user']['name'] ?? 'Người nhận'),
                        'contact_phone'  => !empty($phone) ? $phone : ($_SESSION['user']['phone'] ?? ''),
                        'address_detail' => $full_address,
                        'type'           => !empty($_POST['address_type']) ? trim($_POST['address_type']) : 'Nhà riêng',
                        'is_default'     => $isDefaultNew
                    ]);
                }
            }

            // Thêm thông báo quản trị
            require_once ROOT_PATH . '/app/Models/NotificationModel.php';
            $notify = new NotificationModel();
            $paymentMethodText = ($payment_method === 'BANK') ? 'Chuyển khoản Vietcombank (Huỳnh Ngọc Thắng - 3942368039)' . ($payment_proof ? ' [Có biên lai]' : '') : 'COD';
            $notify->addNotification(
                'Đơn hàng mới #' . $orderData['order_code'],
                'Khách hàng ' . $fullname . ' vừa đặt đơn hàng ' . number_format($total_amount, 0, ',', '.') . 'đ (' . $paymentMethodText . ').',
                'order',
                'index.php?page=admin-order-detail&id=' . $newOrderId
            );

            // Gửi email xác nhận nếu có email khách
            if (!empty($email)) {
                $orderInfo = $orderModel->getOrderById($newOrderId);
                $orderItems = $orderModel->getOrderItems($newOrderId);
                $this->sendOrderEmail($email, $fullname, $orderInfo, $orderItems);
            }

            // 8. XÓA CHỈ NHỮNG SẢN PHẨM ĐÃ ĐƯỢC THANH TOÁN KHỎI GIỎ HÀNG
            // Các sản phẩm khách không chọn vẫn được bảo toàn nguyên vẹn trong giỏ!
            foreach ($selectedIds as $sid) {
                unset($_SESSION['cart'][$sid]);
            }
            unset($_SESSION['selected_cart_ids']);

            if (empty($_SESSION['cart'])) {
                unset($_SESSION['coupon']);
            }

            // Chuyển hướng sang trang Thành công
            header("Location: index.php?page=order-success&id=" . $newOrderId . "&code=" . $orderData['order_code']);
            exit;
        } else {
            echo "<script>alert('Lỗi hệ thống! Không thể tạo đơn hàng. Vui lòng thử lại.'); window.history.back();</script>";
            exit;
        }
    }

    // --- HÀM GỬI MAIL ĐƠN HÀNG (PRIVATE) ---
    private function sendOrderEmail($toEmail, $toName, $order, $items)
    {
        $mail = new PHPMailer(true);

        try {
            // Thông tin đăng nhập SMTP nằm trong app/config/mail.php (không để trong mã nguồn)
            $cfgFile = ROOT_PATH . '/app/config/mail.php';
            if (!is_file($cfgFile)) { // chưa cấu hình email (xem app/config/mail.example.php) -> bỏ qua việc gửi
                error_log('[Mail] Chưa có app/config/mail.php, không gửi email.');
                return false;
            }
            $cfg = require $cfgFile;
            $mail->isSMTP();
            $mail->Host       = $cfg['host'];
            $mail->SMTPAuth   = true;
            $mail->Username   = $cfg['username'];
            $mail->Password   = $cfg['password'];
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
            $mail->Port       = $cfg['port'];
            $mail->Timeout    = $cfg['timeout'] ?? 10;
            $mail->CharSet    = 'UTF-8';

            $mail->setFrom($cfg['from_email'], $cfg['from_name']);
            $mail->addAddress($toEmail, $toName);

            $itemsHtml = '';
            foreach ($items as $item) {
                $itemTotal = (float)$item['price'] * (int)$item['quantity'];
                $itemsHtml .= "
                <tr>
                    <td style='padding: 10px; border-bottom: 1px solid #eee; text-align: left;'>" . htmlspecialchars($item['name'] ?? $item['book_title'] ?? '') . "</td>
                    <td style='padding: 10px; border-bottom: 1px solid #eee; text-align: center;'>{$item['quantity']}</td>
                    <td style='padding: 10px; border-bottom: 1px solid #eee; text-align: right;'>" . number_format($item['price'], 0, ',', '.') . " đ</td>
                    <td style='padding: 10px; border-bottom: 1px solid #eee; text-align: right; font-weight: bold; color: #13ec6d;'>" . number_format($itemTotal, 0, ',', '.') . " đ</td>
                </tr>";
            }

            $totalMoney = number_format($order['total_amount'], 0, ',', '.') . " đ";
            $orderDate = date('d/m/Y H:i', strtotime($order['created_at']));

            $bodyContent = "
                <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; border: 1px solid #e0e0e0; border-radius: 8px; overflow: hidden;'>
                    <div style='background-color: #13ec6d; padding: 20px; text-align: center;'>
                        <h2 style='margin: 0; color: #051a12;'>Cảm ơn bạn đã đặt hàng!</h2>
                    </div>
                    <div style='padding: 20px;'>
                        <p>Xin chào <b>" . htmlspecialchars($toName) . "</b>,</p>
                        <p>Đơn hàng <b>#" . htmlspecialchars($order['order_code']) . "</b> của bạn đã được tiếp nhận thành công vào lúc $orderDate.</p>
                        
                        <h3 style='border-bottom: 2px solid #13ec6d; padding-bottom: 10px; margin-top: 30px;'>Chi tiết đơn hàng</h3>
                        <table style='width: 100%; border-collapse: collapse; margin-bottom: 20px;'>
                            <thead>
                                <tr style='background-color: #f9f9f9;'>
                                    <th style='padding: 10px; text-align: left;'>Sản phẩm</th>
                                    <th style='padding: 10px; text-align: center;'>SL</th>
                                    <th style='padding: 10px; text-align: right;'>Đơn giá</th>
                                    <th style='padding: 10px; text-align: right;'>Thành tiền</th>
                                </tr>
                            </thead>
                            <tbody>
                                $itemsHtml
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan='3' style='padding: 15px; text-align: right; font-weight: bold;'>Tổng thanh toán:</td>
                                    <td style='padding: 15px; text-align: right; font-weight: bold; color: #d32f2f; font-size: 18px;'>$totalMoney</td>
                                </tr>
                            </tfoot>
                        </table>

                        <p><b>Phương thức thanh toán:</b> " . ($order['payment_method'] === 'BANK' ? 'Chuyển khoản Vietcombank (QR Code)' : 'Thanh toán khi nhận hàng (COD)') . "</p>
                        " . ($order['payment_method'] === 'BANK' ? "
                        <div style='background-color: #f6fcf8; border: 1px solid #c2e8d3; border-radius: 8px; padding: 15px; margin-top: 15px; margin-bottom: 15px;'>
                            <h4 style='color: #0b2419; margin-top: 0; margin-bottom: 8px;'>Thông tin chuyển khoản Vietcombank:</h4>
                            <p style='margin: 4px 0;'><b>Ngân hàng:</b> Vietcombank</p>
                            <p style='margin: 4px 0;'><b>Số tài khoản:</b> <span style='font-size: 16px; color: #0d8a43; font-weight: bold;'>3942368039</span></p>
                            <p style='margin: 4px 0;'><b>Chủ tài khoản:</b> <span style='font-weight: bold;'>HUYNH NGOC THANG</span></p>
                            <p style='margin: 4px 0;'><b>Số tiền:</b> <span style='color: #d32f2f; font-weight: bold;'>" . $totalMoney . "</span></p>
                            <p style='margin: 4px 0;'><b>Nội dung:</b> <span style='font-weight: bold; background: #e2e8f0; padding: 2px 6px; border-radius: 4px;'>" . htmlspecialchars($order['order_code']) . "</span></p>
                        </div>
                        " : "") . "
                        <p><b>Địa chỉ nhận hàng:</b> " . htmlspecialchars($order['shipping_address']) . "</p>
                        <p>Chúng tôi sẽ sớm liên hệ để giao hàng cho bạn.</p>
                        <p>Mọi thắc mắc xin liên hệ hotline: <b>1900 1234</b></p>
                    </div>
                    <div style='background-color: #f1f1f1; padding: 15px; text-align: center; font-size: 12px; color: #888;'>
                        &copy; Nhà Sách Online. All rights reserved.
                    </div>
                </div>
            ";

            $mail->isHTML(true);
            $mail->Subject = "Xác nhận đơn hàng #" . $order['order_code'] . " - Nhà Sách Online";
            $mail->Body    = $bodyContent;

            $mail->send();
            return true;
        } catch (Exception $e) {
            error_log("Mail Error: " . $mail->ErrorInfo);
            return false;
        }
    }

    // 3. Hiển thị trang Đặt hàng thành công
    public function success()
    {
        $orderId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $orderCode = isset($_GET['code']) ? trim($_GET['code']) : '';

        $order = null;
        if ($orderId > 0) {
            $orderModel = new OrderModel();
            $row = $orderModel->getOrderById($orderId);
            // Chỉ hiện chi tiết khi: mã đơn khớp VÀ người xem là người đã đặt đơn này
            if ($row && hash_equals((string)$row['order_code'], $orderCode) && $this->canAccessOrder($row)) {
                $order = $orderModel->getOrderDetail($orderId);
            }
        }

        if (!$order) {
            // Không lộ thông tin đơn hàng của người khác
            header("Location: index.php" . (isset($_SESSION['user']) ? '?page=my-orders' : ''));
            exit;
        }

        require_once ROOT_PATH . '/app/Views/client/order-success.php';
    }

    // 4. Xử lý tải lên / bổ sung ảnh biên lai chuyển khoản
    public function uploadProof()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: index.php");
            exit;
        }

        $orderId = isset($_POST['order_id']) ? (int)$_POST['order_id'] : 0;

        if ($orderId <= 0) {
            header("Location: index.php");
            exit;
        }

        // Chỉ người đặt đơn mới được gửi biên lai, và chỉ cho đơn chuyển khoản còn đang xử lý
        $orderModel = new OrderModel();
        $row = $orderModel->getOrderById($orderId);
        if (!$this->canAccessOrder($row)) {
            header("Location: index.php");
            exit;
        }
        $orderCode = (string)$row['order_code'];
        $redirect = (($_POST['redirect'] ?? '') === 'order-detail' || strpos($_POST['redirect'] ?? '', 'order-detail') === 0)
            ? 'order-detail&id=' . $orderId
            : 'order-success&id=' . $orderId . '&code=' . urlencode($orderCode);

        $canUpload = strtoupper((string)$row['payment_method']) === 'BANK'
            && $row['payment_status'] !== 'paid'
            && !in_array($row['status'], ['completed', 'cancelled'], true);
        if (!$canUpload) {
            header("Location: index.php?page=" . $redirect);
            exit;
        }

        if (isset($_FILES['payment_proof']) && $_FILES['payment_proof']['error'] === UPLOAD_ERR_OK) {
            $fileTmp  = $_FILES['payment_proof']['tmp_name'];
            $fileName = $_FILES['payment_proof']['name'];
            $fileExt  = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
            $allowed  = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            if (in_array($fileExt, $allowed) && safe_image_filename($_FILES['payment_proof'])) {
                $uploadDir = ROOT_PATH . '/public/uploads/payments/';
                if (!is_dir($uploadDir)) {
                    @mkdir($uploadDir, 0777, true);
                }
                $newFileName = 'proof_' . time() . '_' . uniqid() . '.' . $fileExt;
                if (move_uploaded_file($fileTmp, $uploadDir . $newFileName)) {
                    $proofPath = 'uploads/payments/' . $newFileName;
                    $orderModel->updatePaymentProof($orderId, $proofPath);

                    // Thêm thông báo quản trị
                    require_once ROOT_PATH . '/app/Models/NotificationModel.php';
                    $notify = new NotificationModel();
                    $notify->addNotification(
                        'Biên lai thanh toán mới #' . $orderCode,
                        'Khách hàng vừa tải lên biên lai chuyển khoản cho đơn hàng #' . $orderCode . '.',
                        'order',
                        'index.php?page=admin-order-detail&id=' . $orderId
                    );
                }
            }
        }

        header("Location: index.php?page=" . $redirect . "&msg=proof_uploaded");
        exit;
    }
}
