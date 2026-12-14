<?php
require_once ROOT_PATH . '/app/config/Database.php';

class OrderModel
{
    private $conn;
    private $table = "orders";

    // Lỗi gần nhất khi tạo đơn (vd: ['type' => 'out_of_stock', 'title' => 'Tên sách'])
    public $lastError = null;

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    // Kiểm tra bảng orders có cột coupon_code chưa (DB cũ có thể chưa có)
    public function hasCouponColumn()
    {
        static $has = null;
        if ($has === null) {
            try {
                $has = (bool)$this->conn->query("SHOW COLUMNS FROM {$this->table} LIKE 'coupon_code'")->fetch();
            } catch (PDOException $e) {
                $has = false;
            }
        }
        return $has;
    }

    // Lấy đơn hàng cơ bản
    public function getOrderById($id)
    {
        $sql = "SELECT * FROM {$this->table} WHERE id = :id LIMIT 1";
        try {
            $stmt = $this->conn->prepare($sql);
            $stmt->bindValue(':id', (int)$id, PDO::PARAM_INT);
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return $result ?: false;
        } catch (PDOException $e) {
            error_log('OrderModel::getOrderById error: ' . $e->getMessage());
            return false;
        }
    }

    // Lấy danh sách sản phẩm (Đã sửa tên cột cho khớp View)
    public function getOrderItems($orderId)
    {
        // DỰA TRÊN ẢNH DATABASE BẠN GỬI:
        // 1. Bảng books dùng cột 'image' (không phải thumbnail)
        // 2. Bảng books KHÔNG có cột 'author' (chỉ có author_id), nên ta tạm để rỗng để tránh lỗi SQL

        $sql = "SELECT 
                    oi.quantity as qty, 
                    oi.price, 
                    b.title as name,      /* Khớp với cột 'title' trong bảng books */
                    b.image as image,     /* Khớp với cột 'image' trong bảng books */
                    '' as author          /* Fix lỗi: Trả về rỗng vì bảng books không có cột author text */
                FROM order_items oi
                LEFT JOIN books b ON oi.book_id = b.id
                WHERE oi.order_id = :order_id";

        try {
            $stmt = $this->conn->prepare($sql);
            $stmt->bindValue(':order_id', (int)$orderId, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            // Hiện lỗi chi tiết nếu sai tên cột
            die("Lỗi lấy sản phẩm (Sai tên cột trong OrderModel): " . $e->getMessage());
        }
    }
    public function updateStatus($orderId, $status)
    {
        // Kiểm tra trạng thái hiện tại trước khi cập nhật
        $currentOrder = $this->getOrderById($orderId);
        $oldStatus = $currentOrder['status'] ?? '';

        $sql = "UPDATE {$this->table}
                SET status = :status, ";
        // Đơn COD hoàn thành = shipper đã thu tiền -> tự đánh dấu đã thanh toán.
        // Đơn chuyển khoản phải được admin xác nhận đã nhận tiền (mark_paid) trước.
        if ($status === 'completed' && strtoupper($currentOrder['payment_method'] ?? 'COD') === 'COD') {
            $sql .= "payment_status = 'paid', ";
        }
        $sql .= "updated_at = NOW() 
                WHERE id = :id";
        try {
            $stmt = $this->conn->prepare($sql);
            $stmt->bindValue(':status', $status, PDO::PARAM_STR);
            $stmt->bindValue(':id', (int)$orderId, PDO::PARAM_INT);
            $stmt->execute();

            // Nếu hủy đơn hàng mà trước đó chưa hủy -> hoàn lại số lượng tồn kho
            if ($status === 'cancelled' && $oldStatus !== 'cancelled') {
                $sqlRestore = "UPDATE books b 
                               JOIN order_items oi ON b.id = oi.book_id 
                               SET b.stock_quantity = b.stock_quantity + oi.quantity 
                               WHERE oi.order_id = :id";
                $stmtRestore = $this->conn->prepare($sqlRestore);
                $stmtRestore->bindValue(':id', (int)$orderId, PDO::PARAM_INT);
                $stmtRestore->execute();
            }

            // Nếu khôi phục đơn hàng từ cancelled sang trạng thái khác -> trừ lại số lượng tồn kho
            if ($oldStatus === 'cancelled' && $status !== 'cancelled') {
                $sqlDeduct = "UPDATE books b 
                              JOIN order_items oi ON b.id = oi.book_id 
                              SET b.stock_quantity = GREATEST(0, CAST(b.stock_quantity AS SIGNED) - oi.quantity) 
                              WHERE oi.order_id = :id";
                $stmtDeduct = $this->conn->prepare($sqlDeduct);
                $stmtDeduct->bindValue(':id', (int)$orderId, PDO::PARAM_INT);
                $stmtDeduct->execute();
            }

            return true;
        } catch (PDOException $e) {
            error_log('OrderModel::updateStatus error: ' . $e->getMessage());
            return false;
        }
    }

    // File: app/Models/OrderModel.php

    public function getOrderDetail($id)
    {
        try {
            $sql = "SELECT o.*, 
                           u.name AS user_fullname, 
                           u.email AS user_email, 
                           u.phone AS user_phone,
                           u.role AS user_role
                    FROM {$this->table} o
                    LEFT JOIN users u ON o.user_id = u.id
                    WHERE o.id = :id LIMIT 1";

            $stmt = $this->conn->prepare($sql);
            $stmt->bindValue(':id', (int)$id, PDO::PARAM_INT);
            $stmt->execute();
            $order = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$order) return null;

            $items = $this->getOrderItems($id);

            // Xử lý status (đơn cũ có status rỗng được coi là "Chờ xử lý")
            $statusCode = !empty($order['status']) ? $order['status'] : 'pending';

            $statusText = match ($statusCode) {
                'pending'   => 'Chờ xử lý',
                'processing' => 'Đang đóng gói',
                'shipping'  => 'Đang giao hàng',
                'completed' => 'Hoàn thành',
                'cancelled' => 'Đã hủy',
                default     => 'Chờ xử lý',
            };

            // --- XỬ LÝ TIMELINE (Dựa trên updated_at thật) ---
            $timeline = [];

            // Format ngày giờ:
            $createdAt = date('H:i d/m/Y', strtotime($order['created_at']));

            // Kiểm tra nếu có updated_at thì lấy, không thì để trống
            $updatedAt = (!empty($order['updated_at'])) ? date('H:i d/m/Y', strtotime($order['updated_at'])) : '';

            // 1. Đặt hàng (Luôn có)
            $timeline[] = [
                'status' => 'Đặt hàng thành công',
                'desc'   => 'Khách hàng đã tạo đơn hàng',
                'time'   => $createdAt,
                'active' => true,
                'icon'   => 'fa-cart-shopping',
                'color'  => 'text-green-500'
            ];

            // 2. Các trạng thái tiếp theo
            if ($statusCode == 'cancelled') {
                $timeline[] = [
                    'status' => 'Đã hủy đơn',
                    'desc'   => 'Đơn hàng đã bị hủy bỏ',
                    'time'   => $updatedAt, // Hiện giờ hủy
                    'active' => true,
                    'icon'   => 'fa-xmark',
                    'color'  => 'text-red-500'
                ];
            } else {
                // Trạng thái Giao hàng
                $isShipping = ($statusCode == 'shipping' || $statusCode == 'completed');
                $timeline[] = [
                    'status' => 'Đang giao hàng',
                    'desc'   => $isShipping ? 'Đơn hàng đã được giao cho vận chuyển' : 'Đang chờ xử lý...',
                    'time'   => $isShipping ? $updatedAt : '', // Hiện giờ duyệt đơn
                    'active' => $isShipping,
                    'icon'   => 'fa-truck-fast',
                    'color'  => $isShipping ? 'text-blue-500' : 'text-gray-500'
                ];

                // Trạng thái Hoàn thành
                $isCompleted = ($statusCode == 'completed');
                // Nếu hoàn thành, ta dùng updated_at làm giờ hoàn thành (giả lập nếu không có bảng log riêng)
                $completedTime = $isCompleted ? $updatedAt : '';

                $timeline[] = [
                    'status' => 'Giao hàng thành công',
                    'desc'   => $isCompleted ? 'Khách đã nhận hàng và thanh toán' : 'Chờ giao hàng...',
                    'time'   => $completedTime,
                    'active' => $isCompleted,
                    'icon'   => 'fa-check',
                    'color'  => $isCompleted ? 'text-primary' : 'text-gray-500'
                ];
            }

            return [
                'id' => (int)$order['id'],
                'order_code' => $order['order_code'] ?? null,
                'date' => $createdAt,
                'status_code' => $statusCode,
                'status_text' => $statusText,
                'subtotal' => (float)$order['subtotal'],
                'shipping_fee' => (float)$order['shipping_fee'],
                'discount' => (float)$order['discount_amount'],
                'total' => (float)$order['total_amount'],
                'items' => $items,
                'note' => $order['note'],
                'customer' => [
                    'name'  => $order['customer_name']  ?: ($order['user_fullname'] ?? 'Khách lẻ'),
                    'email' => $order['customer_email'] ?: ($order['user_email'] ?? 'Không có email'),
                    'phone' => $order['customer_phone'] ?: ($order['user_phone'] ?? 'Không có SĐT'),
                    'id'    => $order['user_id'],
                    'role'  => ($order['user_role'] ?? 'customer') === 'admin' ? 'Quản trị viên' : 'Khách hàng',
                ],
                'shipping' => [
                    'address' => $order['shipping_address'] ?: 'Nhận tại cửa hàng',
                    'method'  => 'Giao hàng tiêu chuẩn',
                    'estimate' => date('d/m/Y', strtotime($order['created_at'] . ' + 3 days'))
                ],
                'payment' => [
                    'method' => $order['payment_method'] ?? 'COD',
                    'status' => ($order['payment_status'] == 'paid' || $order['payment_status'] == 1) ? 'Đã thanh toán' : 'Chưa thanh toán',
                    'proof'  => $order['payment_proof'] ?? null
                ],
                'payment_proof' => $order['payment_proof'] ?? null,
                'timeline' => $timeline
            ];
        } catch (PDOException $e) {
            die("Lỗi SQL OrderModel: " . $e->getMessage());
        }
    }

    // Cập nhật ảnh bằng chứng chuyển khoản
    public function updatePaymentProof($orderId, $proofPath)
    {
        $sql = "UPDATE {$this->table} SET payment_proof = :proof, updated_at = NOW() WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':proof', $proofPath);
        $stmt->bindValue(':id', (int)$orderId, PDO::PARAM_INT);
        return $stmt->execute();
    }

    // Cập nhật trạng thái thanh toán (paid / unpaid)
    public function updatePaymentStatus($orderId, $paymentStatus)
    {
        $sql = "UPDATE {$this->table} SET payment_status = :status, updated_at = NOW() WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':status', $paymentStatus);
        $stmt->bindValue(':id', (int)$orderId, PDO::PARAM_INT);
        return $stmt->execute();
    }

    // Hàm tạo đơn hàng mới
    public function createOrder($data, $cartItems)
    {
        $this->lastError = null;
        $withCoupon = $this->hasCouponColumn();
        $this->conn->beginTransaction();
        try {
            // 1. INSERT ORDERS
            $sql = "INSERT INTO orders (
                        order_code, user_id, customer_name, customer_phone, customer_email,
                        shipping_address, subtotal, shipping_fee, discount_amount, total_amount,
                        payment_method, payment_status, payment_proof, status, note, "
                        . ($withCoupon ? "coupon_code, " : "") . "created_at
                    ) VALUES (
                        :order_code, :user_id, :customer_name, :customer_phone, :customer_email,
                        :shipping_address, :subtotal, :shipping_fee, :discount_amount, :total_amount,
                        :payment_method, :payment_status, :payment_proof, :status, :note, "
                        . ($withCoupon ? ":coupon_code, " : "") . "NOW()
                    )";

            $stmt = $this->conn->prepare($sql);
            if ($withCoupon) {
                $stmt->bindValue(':coupon_code', $data['coupon_code'] ?? null);
            }
            // Dùng bindValue cho an toàn giá trị
            $stmt->bindValue(':order_code', $data['order_code']);
            $stmt->bindValue(':user_id', $data['user_id'] ?: null); // Xử lý nếu guest thì null
            $stmt->bindValue(':customer_name', $data['customer_name']);
            $stmt->bindValue(':customer_phone', $data['customer_phone']);
            $stmt->bindValue(':customer_email', $data['customer_email']);
            $stmt->bindValue(':shipping_address', $data['shipping_address']);
            $stmt->bindValue(':subtotal', $data['subtotal']);
            $stmt->bindValue(':shipping_fee', $data['shipping_fee']);
            $stmt->bindValue(':discount_amount', $data['discount_amount']);
            $stmt->bindValue(':total_amount', $data['total_amount']);
            $stmt->bindValue(':payment_method', $data['payment_method']);
            $stmt->bindValue(':payment_status', $data['payment_status']);
            $stmt->bindValue(':payment_proof', $data['payment_proof'] ?? null);
            $stmt->bindValue(':status', $data['status']);
            $stmt->bindValue(':note', $data['note']);

            $stmt->execute();
            $orderId = $this->conn->lastInsertId();

            // 2. INSERT ORDER ITEMS & TRỪ TỒN KHO
            $sqlItem = "INSERT INTO order_items (order_id, book_id, book_title, quantity, price, total_price) 
                        VALUES (:order_id, :book_id, :book_title, :quantity, :price, :total_price)";
            $stmtItem = $this->conn->prepare($sqlItem);

            // Trừ kho có điều kiện: chỉ trừ khi còn đủ hàng. Câu lệnh này là nguyên tử,
            // nên 2 khách đặt cùng lúc cuốn cuối cùng thì chỉ 1 người thành công.
            $sqlStock = "UPDATE books SET stock_quantity = stock_quantity - :qty
                         WHERE id = :bid AND stock_quantity >= :qty2";
            $stmtStock = $this->conn->prepare($sqlStock);

            foreach ($cartItems as $item) {
                $itemTotal = $item['price'] * $item['qty'];

                $stmtItem->bindValue(':order_id', $orderId);
                $stmtItem->bindValue(':book_id', $item['id']);
                $stmtItem->bindValue(':book_title', $item['title']);
                $stmtItem->bindValue(':quantity', $item['qty']);
                $stmtItem->bindValue(':price', $item['price']);
                $stmtItem->bindValue(':total_price', $itemTotal);

                $stmtItem->execute();

                // Trừ số lượng tồn kho của sách
                $stmtStock->bindValue(':qty', (int)$item['qty'], PDO::PARAM_INT);
                $stmtStock->bindValue(':qty2', (int)$item['qty'], PDO::PARAM_INT);
                $stmtStock->bindValue(':bid', (int)$item['id'], PDO::PARAM_INT);
                $stmtStock->execute();

                if ($stmtStock->rowCount() === 0) {
                    // Không đủ hàng (có người vừa mua trước) -> hủy toàn bộ đơn
                    $this->lastError = ['type' => 'out_of_stock', 'title' => $item['title']];
                    throw new RuntimeException('Out of stock: book #' . (int)$item['id']);
                }
            }

            $this->conn->commit();
            return $orderId;
        } catch (Exception $e) {
            $this->conn->rollBack();
            error_log("Create Order Error: " . $e->getMessage());
            return false;
        }
    }

    // Số lần mã giảm giá đã được dùng (không tính đơn đã hủy)
    public function countCouponUsage($code)
    {
        if (!$this->hasCouponColumn()) {
            return 0;
        }
        $stmt = $this->conn->prepare("SELECT COUNT(*) FROM {$this->table} WHERE coupon_code = :code AND status <> 'cancelled'");
        $stmt->execute([':code' => $code]);
        return (int)$stmt->fetchColumn();
    }

    // ... giữ nguyên getRecentOrders

    public function getRecentOrders($user_id)
    {
        // Lưu ý: Giả sử bạn đã có bảng orders. Nếu chưa có thì hàm này trả về mảng rỗng để không lỗi giao diện.
        // Bạn cần thay đổi câu SQL phù hợp với bảng orders thực tế của bạn.
        $sql = "SELECT * FROM " . $this->table . " WHERE user_id = :uid ORDER BY created_at DESC LIMIT 5";
        try {
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':uid', $user_id);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            return []; // Trả về rỗng nếu chưa có bảng
        }
    }
}
