<?php
require_once ROOT_PATH . '/app/Models/DashboardModel.php';
require_once ROOT_PATH . '/app/Models/AdminDashboardModel.php';

class AdminController
{
    public function __construct()
    {
        if (!isset($_SESSION['admin_logged_in']) && (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin')) {
            header("Location: index.php?page=admin-login");
            exit;
        }
        $_SESSION['admin_logged_in'] = true;
    }

    public function dashboard()
    {
        $model = new DashboardModel();

        // --- XỬ LÝ SỐ LIỆU THỐNG KÊ (STATS) ---
        $rawStats = $model->getDailyStats();

        // Hàm tính % tăng trưởng: (Mới - Cũ) / Cũ * 100
        $calcTrend = function ($today, $yesterday) {
            if ($yesterday == 0) return $today > 0 ? 100 : 0;
            return round((($today - $yesterday) / $yesterday) * 100, 1);
        };

        $stats = [
            [
                'label' => 'Doanh thu hôm nay',
                'value' => number_format($rawStats['revenue']['today']) . ' đ',
                'icon' => 'fa-solid fa-coins',
                'trend' => $calcTrend($rawStats['revenue']['today'], $rawStats['revenue']['yesterday']) . '%'
            ],
            [
                'label' => 'Đơn hàng hôm nay',
                'value' => $rawStats['orders']['today'],
                'icon' => 'fa-solid fa-receipt',
                'trend' => $calcTrend($rawStats['orders']['today'], $rawStats['orders']['yesterday']) . '%'
            ],
            [
                'label' => 'Tổng đầu sách',
                'value' => $rawStats['books'],
                'icon' => 'fa-solid fa-book',
                'trend' => '0%' // Sách thường ít biến động theo ngày
            ],
            [
                'label' => 'Khách hàng',
                'value' => $rawStats['users'],
                'icon' => 'fa-solid fa-users',
                'trend' => '+1' // Ví dụ: Có thể tính thêm user mới
            ]
        ];

        // --- XỬ LÝ BIỂU ĐỒ (CHART) ---
        $chartRaw = $model->getRevenueChartData();
        $chartLabels = []; // Trục X: Ngày
        $chartData = [];   // Trục Y: Tiền (Đơn vị Triệu đồng cho gọn)

        foreach ($chartRaw as $row) {
            $chartLabels[] = $row['date'];
            $chartData[] = round($row['total'] / 1000000, 2); // Chia cho 1 triệu
        }

        // --- LẤY DANH SÁCH ---
        $top_books = $model->getTopSellingBooks();

        // Xử lý status color cho Recent Orders
        $recent_orders = $model->getRecentOrders();
        foreach ($recent_orders as &$order) {
            $order['product'] = $order['item_count'] . ' sản phẩm'; // Tóm tắt
            $order['total'] = number_format($order['total']) . ' đ';

            // Màu sắc badge trạng thái
            switch ($order['status']) {
                case 'completed':
                    $order['status_color'] = 'bg-green-500/10 text-green-500 border border-green-500/20';
                    break;
                case 'pending':
                    $order['status_color'] = 'bg-yellow-500/10 text-yellow-500 border border-yellow-500/20';
                    break;
                case 'cancelled':
                    $order['status_color'] = 'bg-red-500/10 text-red-500 border border-red-500/20';
                    break;
                default:
                    $order['status_color'] = 'bg-gray-500/10 text-gray-500';
            }
        }

        // Truyền biến sang View
        require_once ROOT_PATH . '/app/Views/admin/dashboard.php';
    }
    public function exportReport()
    {
        $dashboardModel = new AdminDashboardModel();

        // 1. Lấy dữ liệu (Chỉ lấy đơn đã hoàn thành)
        $data = $dashboardModel->getRevenueReport();

        // 2. Cấu hình tên file
        $filename = "Bao_cao_doanh_thu_" . date('d-m-Y') . ".csv";

        // 3. Header bắt buộc để tải file
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        // 4. Mở luồng ghi file
        $output = fopen('php://output', 'w');

        // 5. Thêm BOM để Excel hiển thị đúng tiếng Việt
        fputs($output, $bom = (chr(0xEF) . chr(0xBB) . chr(0xBF)));

        // 6. Ghi dòng tiêu đề cột
        fputcsv($output, [
            'STT',
            'Mã Đơn Hàng',
            'Ngày Giao Dịch',
            'Khách Hàng',
            'Phương Thức TT',
            'Trạng Thái TT',
            'Doanh Thu (VNĐ)'
        ]);

        // 7. Ghi dữ liệu
        $totalRevenue = 0;
        foreach ($data as $index => $row) {
            $totalRevenue += $row['total_amount'];

            fputcsv($output, [
                $index + 1,
                $row['order_code'],
                date('d/m/Y H:i', strtotime($row['created_at'])),
                $row['customer_name'],
                strtoupper($row['payment_method']),
                ($row['payment_status'] == 'paid') ? 'Đã thanh toán' : 'Chưa thanh toán',
                number_format($row['total_amount'], 0, ',', '.') // Số tiền
            ]);
        }

        // 8. (Tùy chọn) Ghi thêm dòng tổng cộng cuối cùng
        fputcsv($output, ['', '', '', '', '', 'TỔNG DOANH THU:', number_format($totalRevenue, 0, ',', '.') . ' VNĐ']);

        fclose($output);
        exit; // Dừng chương trình ngay sau khi xuất file
    }
}
