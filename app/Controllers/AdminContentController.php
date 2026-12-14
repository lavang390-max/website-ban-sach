<?php
require_once ROOT_PATH . '/app/Helpers/upload.php';
// app/Controllers/AdminContentController.php
require_once ROOT_PATH . '/app/Models/BannerModel.php';
require_once ROOT_PATH . '/app/Models/PromotionModel.php';
class AdminContentController
{
    public function __construct()
    {
        if (!isset($_SESSION['admin_logged_in']) && (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin')) {
            header("Location: index.php?page=admin-login");
            exit;
        }
        $_SESSION['admin_logged_in'] = true;
    }

    // Danh sách
    public function index()
    {
        $bannerModel = new BannerModel();
        $promoModel = new PromotionModel();

        // Lấy code từ POST an toàn (tránh warning khi key không tồn tại)
        $code = isset($_POST['code']) ? strtoupper(trim($_POST['code'])) : '';

        // Lấy từ khóa tìm kiếm (chung cho cả 2 hoặc tách riêng tùy ý)
        $keyword = isset($_GET['keyword']) ? trim($_GET['keyword']) : '';

        // 2. Truyền keyword vào hàm lấy danh sách
        $promotions = $promoModel->getAllPromotions($keyword);

        // Lấy dữ liệu thật từ DB
        $banners = $bannerModel->getAllBanners($keyword);
        $promotions = $promoModel->getAllPromotions($keyword); // <--- Lấy list khuyến mãi

        require_once ROOT_PATH . '/app/Views/admin/content/index.php';
    }
    // TẠO KHUYẾN MÃI MỚI
    public function create_promotion()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $promoModel = new PromotionModel();

            // Chuẩn bị dữ liệu
            $data = [
                ':name' => $_POST['name'],
                ':code' => strtoupper($_POST['code']), // Mã code nên viết hoa
                ':discount_type' => $_POST['discount_type'],
                ':discount_value' => $_POST['discount_value'],
                ':min_order_value' => !empty($_POST['min_order_value']) ? $_POST['min_order_value'] : 0,
                ':usage_limit' => !empty($_POST['usage_limit']) ? $_POST['usage_limit'] : 0,
                ':start_date' => $_POST['start_date'],
                ':end_date' => $_POST['end_date'],
                ':status' => isset($_POST['is_active']) ? 'running' : 'disabled'
            ];

            if ($promoModel->addPromotion($data)) {
                // Thành công -> Quay về trang nội dung (Tab khuyến mãi)
                // Mẹo: Thêm tham số &tab=promotion để JS tự chuyển tab
                header("Location: index.php?page=admin-content&tab=promotion");
                exit;
            } else {
                echo "Lỗi: Không thể tạo chương trình khuyến mãi.";
            }
        }

        require_once ROOT_PATH . '/app/Views/admin/content/create_promotion.php';
    }
    // SỬA KHUYẾN MÃI
    public function edit_promotion()
    {
        $model = new PromotionModel();

        // 1. Lấy ID từ URL
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $promotion = $model->getPromotionById($id);

        if (!$promotion) {
            // Không tìm thấy -> Về trang danh sách
            header("Location: index.php?page=admin-content&tab=promotion");
            exit;
        }

        // 2. Xử lý POST (Lưu dữ liệu)
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            // Nếu người dùng tick vào "Kích hoạt" hoặc "Đang chạy" thì status = running
            // Nếu không tick (hoặc muốn tắt) thì status = disabled
            $status = isset($_POST['is_active']) ? 'running' : 'disabled';

            $data = [
                ':name' => $_POST['name'],
                ':code' => strtoupper($_POST['code']),
                ':discount_type' => $_POST['discount_type'],
                ':discount_value' => $_POST['discount_value'],
                ':min_order_value' => !empty($_POST['min_order_value']) ? $_POST['min_order_value'] : 0,
                ':usage_limit' => !empty($_POST['usage_limit']) ? $_POST['usage_limit'] : 0,
                ':start_date' => $_POST['start_date'],
                ':end_date' => $_POST['end_date'],
                ':status' => $status
            ];

            if ($model->updatePromotion($id, $data)) {
                // Thành công -> Về trang danh sách (tab promotion)
                header("Location: index.php?page=admin-content&tab=promotion");
                exit;
            } else {
                echo "Lỗi: Không thể cập nhật chương trình.";
            }
        }

        // 3. Load View sửa
        require_once ROOT_PATH . '/app/Views/admin/content/edit_promotion.php';
    }
    // XÓA KHUYẾN MÃI
    public function delete_promotion()
    {
        // 1. Lấy ID từ URL
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

        if ($id > 0) {
            $model = new PromotionModel();

            // 2. Gọi Model xóa
            if ($model->deletePromotion($id)) {
                // Xóa thành công
            } else {
                // Xóa thất bại (Có thể log lỗi hoặc thông báo)
                echo "Lỗi: Không thể xóa chương trình này.";
            }
        }

        // 3. Quay về danh sách (Tab Promotion)
        header("Location: index.php?page=admin-content&tab=promotion");
        exit;
    }
    // HÀM THÊM BANNER MỚI
    public function create()
    {
        // 1. Xử lý khi bấm Lưu (POST)
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $model = new BannerModel();

            // --- XỬ LÝ UPLOAD ẢNH ---
            $imagePath = ''; // Mặc định rỗng

            // Kiểm tra xem người dùng có chọn ảnh không
            if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
                $target_dir = "uploads/banners/";
                if (!file_exists($target_dir)) mkdir($target_dir, 0777, true);

                $file_name = safe_image_filename($_FILES["image"]);
                $target_file = $target_dir . $file_name;

                if ($file_name && move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
                    $imagePath = $target_file;
                }
            } else {
                // Nếu không up ảnh thì gán ảnh placeholder (hoặc báo lỗi tùy bạn)
                $imagePath = 'https://via.placeholder.com/800x400?text=No+Image';
            }

            // --- CHUẨN BỊ DỮ LIỆU ---
            // Lưu ý: Các key này phải khớp với tham số trong Model addBanner
            $data = [
                ':title'    => $_POST['title'],
                ':image'    => $imagePath,
                ':link'     => $_POST['link'],
                ':position' => $_POST['position'],
                ':status'   => $_POST['status']
            ];

            if ($model->addBanner($data)) {
                header("Location: index.php?page=admin-content&tab=banner");
                exit;
            } else {
                echo "Lỗi: Không thể thêm banner.";
            }
        }

        require_once ROOT_PATH . '/app/Views/admin/content/create_banner.php';
    }
    // HÀM SỬA BANNER
    public function edit()
    {
        $model = new BannerModel();

        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $banner = $model->getBannerById($id);

        if (!$banner) {
            header("Location: index.php?page=admin-content");
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            // 1. Giữ ảnh cũ mặc định
            $imagePath = $banner['image'];

            // 2. Kiểm tra có chọn ảnh mới không
            if (isset($_FILES['image']) && !empty($_FILES['image']['name'])) {

                // Kiểm tra lỗi upload cơ bản
                if ($_FILES['image']['error'] !== 0) {
                    die("Lỗi Upload: Mã lỗi " . $_FILES['image']['error']);
                }

                $target_dir = "uploads/banners/";
                // Tự động tạo thư mục nếu chưa có
                if (!file_exists($target_dir)) {
                    mkdir($target_dir, 0777, true);
                }

                $file_name = safe_image_filename($_FILES["image"]);
                $target_file = $target_dir . $file_name;

                // Thử di chuyển file
                if ($file_name && move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
                    $imagePath = $target_file; // Upload thành công -> Lấy đường dẫn mới
                } else {
                    if (!$file_name) {
                        die("Lỗi: File tải lên không phải là ảnh hợp lệ (chỉ chấp nhận jpg, jpeg, png, gif, webp, avif).");
                    }
                    // Dừng chương trình và báo lỗi để bạn biết
                    die("Lỗi: Không thể di chuyển file vào thư mục uploads/banners/. Hãy kiểm tra quyền ghi (Permission) của thư mục.");
                }
            }

            // 3. Cập nhật dữ liệu
            $data = [
                ':title'    => $_POST['title'],
                ':image'    => $imagePath,
                ':link'     => $_POST['link'],
                ':position' => $_POST['position'],
                ':status'   => $_POST['status']
            ];

            if ($model->updateBanner($id, $data)) {
                // Thành công -> Quay về danh sách
                header("Location: index.php?page=admin-content&tab=banner");
                exit;
            } else {
                die("Lỗi Database: Không thể cập nhật dữ liệu.");
            }
        }

        require_once ROOT_PATH . '/app/Views/admin/content/edit.php';
    }
    public function delete()
    {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $model = new BannerModel();
        $model->deleteBanner($id);
        header("Location: index.php?page=admin-content&tab=banner");
        exit;
    }
}
