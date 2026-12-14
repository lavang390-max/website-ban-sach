<?php
require_once ROOT_PATH . '/app/Models/AdminOrderModel.php';
require_once ROOT_PATH . '/app/Models/OrderModel.php';
require_once ROOT_PATH . '/app/config/Database.php';
class AdminOrderController
{
    public function index()
    {
        // Kiểm tra quyền Admin
        if (!isset($_SESSION['admin_logged_in'])) {
            header("Location: index.php?page=admin-login");
            exit;
        }

        $orderModel = new AdminOrderModel();

        // Lấy tham số từ URL
        $keyword = isset($_GET['q']) ? trim($_GET['q']) : '';
        $status = isset($_GET['status']) ? $_GET['status'] : 'all';
        $dateFilter = isset($_GET['date']) ? $_GET['date'] : 'all';
        $page = isset($_GET['p']) ? (int)$_GET['p'] : 1;
        $limit = 10;

        // Lấy dữ liệu
        $orders = $orderModel->getOrders($keyword, $status, $dateFilter, $page, $limit);
        $totalOrders = $orderModel->countOrders($keyword, $status, $dateFilter);
        $totalPages = ceil($totalOrders / $limit);

        require_once ROOT_PATH . '/app/Views/admin/order/index.php';
    }

    // Hàm xử lý tìm kiếm AJAX (Trả về HTML các dòng trong bảng)
    public function search()
    {
        if (!isset($_SESSION['admin_logged_in'])) exit;

        $keyword = isset($_GET['q']) ? trim($_GET['q']) : '';
        $orderModel = new AdminOrderModel();

        // Lấy danh sách đơn hàng theo từ khóa (Lấy 100 đơn cho kết quả tìm kiếm)
        $orders = $orderModel->getOrders($keyword, 'all', 'all', 1, 100);

        if (!empty($orders)) {
            foreach ($orders as $order) {
                // --- CẤU HÌNH BADGE THEO ENUM DATABASE ---
                $badges = [
                    'pending'    => ['bg' => 'bg-orange-500/10', 'text' => 'text-orange-500', 'border' => 'border-orange-500/20', 'label' => 'Chờ xử lý'],
                    'processing' => ['bg' => 'bg-blue-500/10',   'text' => 'text-blue-500',   'border' => 'border-blue-500/20',   'label' => 'Đang xử lý'],
                    'shipping'   => ['bg' => 'bg-purple-500/10', 'text' => 'text-purple-500', 'border' => 'border-purple-500/20', 'label' => 'Đang giao'],
                    'completed'  => ['bg' => 'bg-green-500/10',  'text' => 'text-green-500',  'border' => 'border-green-500/20',  'label' => 'Hoàn thành'],
                    'cancelled'  => ['bg' => 'bg-red-500/10',    'text' => 'text-red-500',    'border' => 'border-red-500/20',    'label' => 'Đã hủy']
                ];

                // Lấy status từ DB, nếu null hoặc lạ thì mặc định là pending
                $st = $order['status'] ?? 'pending';
                $b = isset($badges[$st]) ? $badges[$st] : $badges['pending'];

                // Format tiền tệ và ngày tháng
                $totalMoney = number_format($order['total_amount'], 0, ',', '.') . 'đ';
                $date = date('d/m/Y H:i', strtotime($order['created_at']));
                $orderCode = htmlspecialchars($order['order_code']);
                $cusName = htmlspecialchars($order['customer_name']);
                $cusPhone = htmlspecialchars($order['customer_phone']);
                $paymentMethod = e(strtoupper($order['payment_method']));

                // Xuất HTML đầy đủ cho một dòng (TR)
                echo '
                <tr class="hover:bg-[#143326] transition-colors group">
                    <td class="px-6 py-4">
                        <span class="font-bold text-primary">#' . $orderCode . '</span>
                        <div class="text-[10px] text-gray-500 mt-1">' . $date . '</div>
                    </td>
                    <td class="px-6 py-4">
                        <div>
                            <p class="font-bold text-white text-sm">' . $cusName . '</p>
                            <p class="text-xs text-gray-500">' . $cusPhone . '</p>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <span class="text-white text-xs font-bold uppercase">' . $paymentMethod . '</span>
                    </td>
                    <td class="px-6 py-4 text-right font-bold text-white text-base">
                        ' . $totalMoney . '
                    </td>
                    <td class="px-6 py-4 text-center">
                        <span class="inline-block px-3 py-1 rounded-full text-[11px] font-bold border ' . $b['bg'] . ' ' . $b['text'] . ' ' . $b['border'] . '">
                            ' . $b['label'] . '
                        </span>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <div class="flex items-center justify-center gap-2">
                             <a href="index.php?page=admin-order-detail&id=' . $order['id'] . '" 
                                class="size-8 rounded bg-[#1f4234] text-gray-400 hover:text-white hover:bg-gray-600 transition-all flex items-center justify-center">
                                <i class="fa-regular fa-eye text-xs"></i>
                            </a>
                        </div>
                    </td>
                </tr>';
            }
        } else {
            echo '<tr><td colspan="6" class="px-6 py-8 text-center text-gray-500 italic">Không tìm thấy kết quả nào.</td></tr>';
        }
    }

    // Hàm xử lý cập nhật trạng thái (Duyệt/Hủy)
    public function updateStatus()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $id = (int)($_POST['order_id'] ?? 0);
            $action = $_POST['action'] ?? '';

            $model = new OrderModel();
            $order = $model->getOrderById($id);
            if (!$order) {
                header("Location: index.php?page=admin-orders");
                exit;
            }

            // Trạng thái hiện tại (đơn cũ có status rỗng coi như "pending")
            $current = !empty($order['status']) ? $order['status'] : 'pending';
            $isBank = strtoupper((string)$order['payment_method']) !== 'COD';
            $isPaid = ($order['payment_status'] ?? '') === 'paid';

            // Quy trình hợp lệ: pending/processing -> shipping -> completed; hủy được khi chưa hoàn thành.
            // Đơn đã hoàn thành / đã hủy là trạng thái cuối, không chuyển tiếp được nữa.
            $transitions = [
                'approve'  => ['from' => ['pending', 'processing'],             'to' => 'shipping',  'msg' => 'Đã duyệt đơn! Đang giao hàng.'],
                'cancel'   => ['from' => ['pending', 'processing', 'shipping'], 'to' => 'cancelled', 'msg' => 'Đã hủy đơn hàng!'],
                'complete' => ['from' => ['shipping'],                          'to' => 'completed', 'msg' => 'Đơn hàng đã hoàn thành!'],
            ];

            if (isset($transitions[$action])) {
                $t = $transitions[$action];
                if (!in_array($current, $t['from'], true)) {
                    $_SESSION['toast_icon'] = 'error'; $_SESSION['success'] = 'Không thể thực hiện: đơn hàng đang ở trạng thái "' . $current . '".';
                } elseif ($action === 'complete' && $isBank && !$isPaid) {
                    $_SESSION['toast_icon'] = 'warning'; $_SESSION['success'] = 'Đơn chuyển khoản chưa được xác nhận nhận tiền. Hãy kiểm tra biên lai và bấm "Xác nhận đã thanh toán" trước khi hoàn thành.';
                } elseif ($model->updateStatus($id, $t['to'])) {
                    $_SESSION['success'] = $t['msg'];
                } else {
                    $_SESSION['toast_icon'] = 'error'; $_SESSION['success'] = 'Lỗi: không cập nhật được trạng thái đơn hàng.';
                }
            } elseif ($action === 'mark_paid' || $action === 'mark_unpaid') {
                if ($current === 'cancelled') {
                    $_SESSION['toast_icon'] = 'error'; $_SESSION['success'] = 'Đơn hàng đã hủy, không thể thay đổi trạng thái thanh toán.';
                } elseif ($action === 'mark_unpaid' && $current === 'completed') {
                    $_SESSION['toast_icon'] = 'error'; $_SESSION['success'] = 'Đơn hàng đã hoàn thành, không thể chuyển về chưa thanh toán.';
                } else {
                    $model->updatePaymentStatus($id, $action === 'mark_paid' ? 'paid' : 'unpaid');
                    $_SESSION['success'] = $action === 'mark_paid'
                        ? "Đã xác nhận thanh toán đơn hàng thành công!"
                        : "Đã đặt trạng thái thanh toán về chưa thanh toán!";
                }
            }

            header("Location: index.php?page=admin-order-detail&id=" . $id);
            exit;
        }
    }

    // Trang Chi tiết Đơn hàng  
    public function detail()
    {
        if (!isset($_GET['id'])) {
            die("Lỗi: Không tìm thấy ID đơn hàng trên URL");
        }

        $id = (int)$_GET['id'];

        $orderModel = new OrderModel();

        // Gọi hàm lấy chi tiết (đã sửa trong OrderModel để khớp cột DB)
        $orderDetail = $orderModel->getOrderDetail($id);

        if (!$orderDetail) {
            die("Lỗi: Không tìm thấy đơn hàng trong Database với ID = " . $id);
        }

        // Gán biến để View sử dụng
        $order = $orderDetail;

        require_once ROOT_PATH . '/app/Views/admin/order/detail.php';
    }
    public function exportOrders()
    {
        // 1. Lấy tham số lọc từ URL (để xuất đúng dữ liệu đang xem)
        $keyword = $_GET['q'] ?? '';
        $status = $_GET['status'] ?? 'all';
        $date = $_GET['date'] ?? 'all';

        // 2. Gọi Model lấy dữ liệu
        $orderModel = new AdminOrderModel();
        $orders = $orderModel->getAllOrdersExport($keyword, $status, $date);

        // 3. Cấu hình Header để tải file CSV
        $filename = "danh_sach_don_hang_" . date('Y-m-d_H-i') . ".csv";

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        // Tạo file pointer
        $output = fopen('php://output', 'w');

        // Thêm BOM để Excel đọc đúng tiếng Việt UTF-8
        fputs($output, $bom = (chr(0xEF) . chr(0xBB) . chr(0xBF)));

        // 4. Tạo dòng tiêu đề cột
        fputcsv($output, [
            'ID',
            'Mã Đơn Hàng',
            'Ngày Đặt',
            'Khách Hàng',
            'SĐT',
            'Tổng Tiền',
            'Trạng Thái',
            'Thanh Toán'
        ]);

        // 5. Duyệt qua dữ liệu và ghi vào file
        foreach ($orders as $row) {
            // Xử lý trạng thái hiển thị cho đẹp
            $statusText = match ($row['status']) {
                'pending' => 'Chờ xử lý',
                'processing' => 'Đang xử lý',
                'shipping' => 'Đang giao',
                'completed' => 'Hoàn thành',
                'cancelled' => 'Đã hủy',
                default => 'Khác'
            };

            $paymentText = ($row['payment_status'] == 'paid') ? 'Đã thanh toán' : 'Chưa thanh toán';

            fputcsv($output, [
                $row['id'],
                $row['order_code'],
                date('d/m/Y H:i', strtotime($row['created_at'])),
                $row['customer_name'],
                $row['customer_phone'],
                number_format($row['total_amount'], 0, ',', '.') . 'đ', // Định dạng tiền
                $statusText,
                $paymentText
            ]);
        }

        fclose($output);
        exit; // Quan trọng: Dừng code để không xuất thêm HTML thừa
    }
}
