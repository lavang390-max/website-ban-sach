<?php
require_once ROOT_PATH . '/app/Models/BookModel.php';
require_once ROOT_PATH . '/app/config/Database.php';

class ChatController
{
    private $db;
    private $bookModel;

    public function __construct()
    {
        $this->db = (new Database())->getConnection();
        $this->bookModel = new BookModel();
    }

    // Xử lý chung cho Ajax
    public function handle()
    {
        $action = $_POST['action'] ?? '';
        $message = $_POST['message'] ?? '';

        if ($action === 'ai_chat') {
            $this->processAI($message);
        } elseif ($action === 'admin_chat') {
            $this->saveAdminMessage($message);
        } elseif ($action === 'get_history') {
            $this->getChatHistory();
        }
    }
    private function sendJSON($data)
    {
        // Xóa mọi output thừa (khoảng trắng, lỗi warning...) trước đó
        if (ob_get_length()) ob_clean();

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data);
        exit;
    }

    // 1. LOGIC BOT AI (Tự động tìm sách)
    private function processAI($msg)
    {
        $msg = mb_strtolower(trim($msg));
        $response = '';
        $books = [];

        // 1. Phân tích ý định (Intent)
        if (in_array($msg, ['hi', 'hello', 'xin chào', 'chào', 'chào shop'])) {
            $this->sendJSON([
                'reply' => "Chào bạn! 👋 Mình là AI mọt sách. Mình có thể review cốt truyện, năm xuất bản hoặc tìm sách giúp bạn. Bạn muốn hỏi về cuốn nào?",
                'books' => []
            ]);
        }

        // 2. Tìm kiếm sách
        // Lưu ý: Hàm searchBooks trong Model phải SELECT đủ các cột: title, price, publication_year, description, literary_style
        $foundBooks = $this->bookModel->searchBooks($msg);

        if (!empty($foundBooks)) {
            $book = $foundBooks[0]; // Lấy cuốn khớp nhất

            // Xử lý mô tả: Cắt ngắn bớt nếu dài quá (lấy khoảng 200 ký tự đầu)
            $shortDesc = e(mb_substr(strip_tags($book['description']), 0, 180)) . '...';

            // Lấy phong cách (nếu chưa có dữ liệu thì dùng mặc định)
            $style = !empty($book['literary_style']) ? e($book['literary_style']) : "Đầy cảm xúc và ý nghĩa";

            // --- KỊCH BẢN TRẢ LỜI NHƯ CHATGPT ---

            // Kịch bản 1: Hỏi giá
            if (strpos($msg, 'giá') !== false || strpos($msg, 'nhiêu') !== false) {
                $response = "Cuốn <b>" . e($book['title']) . "</b> (XB năm " . e($book['publication_year']) . ") đang có giá <b>" . number_format($book['price']) . "đ</b> ạ. Một mức giá rất xứng đáng cho tác phẩm mang phong cách <i>$style</i> này!";
            }
            // Kịch bản 2: Hỏi nội dung/review (Mặc định)
            else {
                $response = "🤖 <b>AI Review về " . e($book['title']) . ":</b><br><br>";
                $response .= "Tác phẩm ra mắt năm <b>" . e($book['publication_year']) . "</b>, mang âm hưởng <i>$style</i>.<br>";
                $response .= "📖 <b>Sơ lược:</b> $shortDesc<br><br>";
                $response .= "👉 Theo mình đánh giá thì đây là cuốn sách rất đáng đọc trong tầm giá <b>" . number_format($book['price']) . "đ</b>.";
            }

            $books = $foundBooks;
        } else {
            // Không tìm thấy -> Gợi ý theo danh mục
            if (strpos($msg, 'kinh tế') !== false) {
                // Sửa ID danh mục (1) cho đúng với DB của bạn
                $books = $this->bookModel->getBooksByCategoryWithFilter(1, null, null, null, 'newest', 1, 3);
                $response = "Về Kinh Tế thì mình có mấy cuốn 'best-seller' này, bạn xem thử nhé:";
            } else {
                $response = "Hic, bộ nhớ của mình chưa cập nhật cuốn này 😓. Bạn thử nhập tên sách chính xác hơn xem sao?";
            }
        }

        $this->sendJSON(['reply' => $response, 'books' => $books]);
    }

    // 2. LOGIC GỬI ADMIN
    private function saveAdminMessage($msg)
    {
        $userId = $_SESSION['user']['id'] ?? null;

        // --- SỬA ĐOẠN NÀY ĐỂ CHẮC CHẮN CÓ SESSION ID ---
        if (session_status() === PHP_SESSION_NONE) session_start();
        $sessionId = session_id();

        // Lưu ngược lại vào session để dùng cho lần sau
        if (empty($_SESSION['chat_session_id'])) {
            $_SESSION['chat_session_id'] = $sessionId;
        }
        // -----------------------------------------------

        // Câu lệnh Insert phải đúng số lượng tham số
        $sql = "INSERT INTO support_messages (user_id, session_id, message, created_at) VALUES (?, ?, ?, NOW())";
        $stmt = $this->db->prepare($sql);

        if ($stmt->execute([$userId, $sessionId, $msg])) {
            $this->sendJSON(['status' => 'success']);
        } else {
            // Ghi log lỗi để kiểm tra nếu cần
            error_log("Chat Error: " . implode(" ", $stmt->errorInfo()));
            $this->sendJSON(['status' => 'error']);
        }
    }
    private function getChatHistory()
    {
        $userId = $_SESSION['user']['id'] ?? null;
        if (session_status() === PHP_SESSION_NONE) session_start();
        $sessionId = $_SESSION['chat_session_id'] ?? session_id();
        $_SESSION['chat_session_id'] = $sessionId;

        // Debug: Nếu muốn kiểm tra xem có lấy đúng ID không
        // error_log("Get History - User: $userId - Session: $sessionId");

        $sql = "SELECT * FROM support_messages 
                WHERE (user_id = ? AND user_id IS NOT NULL AND user_id != 0) 
                   OR (session_id = ?) 
                ORDER BY created_at ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$userId, $sessionId]);
        $messages = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $this->sendJSON(['status' => 'success', 'messages' => $messages]); // <-- Sửa ở đây
    }
}
