    <?php
    require_once ROOT_PATH . '/app/config/Database.php';

    class CategoryModel
    {
        private $conn;
        private $table = "categories";

        public function __construct()
        {
            $database = new Database();
            $this->conn = $database->getConnection();
        }

        // 1. Lấy tất cả danh mục (có hỗ trợ tìm kiếm)
        public function getAllCategories($keyword = '')
        {
            $sql = "SELECT * FROM " . $this->table . " WHERE 1=1";

            if (!empty($keyword)) {
                $sql .= " AND (name LIKE :keyword OR slug LIKE :keyword)";
            }

            $sql .= " ORDER BY created_at DESC";

            $stmt = $this->conn->prepare($sql);

            if (!empty($keyword)) {
                $searchTerm = "%" . $keyword . "%";
                $stmt->bindParam(':keyword', $searchTerm);
            }

            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        // 2. Đếm số lượng danh mục (để hiển thị thống kê nếu cần)
        public function countCategories()
        {
            $query = "SELECT COUNT(*) as total FROM " . $this->table;
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            return $row['total'];
        }
        // 3. Xóa danh mục (Cập nhật logic xóa ảnh)
        public function deleteCategory($id)
        {
            // BƯỚC 1: Lấy thông tin cũ để tìm ảnh
            $cat = $this->getCategoryById($id);

            if ($cat) {
                // BƯỚC 2: Kiểm tra nếu icon là đường dẫn file ảnh (không phải class font awesome) thì xóa file
                // Điều kiện: Không chứa "fa-" VÀ file tồn tại trên ổ đĩa
                if (strpos($cat['icon'], 'fa-') === false && file_exists($cat['icon'])) {
                    unlink($cat['icon']); // Hàm xóa file của PHP
                }

                // BƯỚC 3: Xóa dữ liệu trong Database
                $sql = "DELETE FROM " . $this->table . " WHERE id = :id";
                $stmt = $this->conn->prepare($sql);
                $stmt->bindParam(':id', $id);
                return $stmt->execute();
            }
            return false;
        }

        // 4. Lấy chi tiết 1 danh mục theo ID
        public function getCategoryById($id)
        {
            $sql = "SELECT * FROM " . $this->table . " WHERE id = :id LIMIT 1";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':id', $id);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
        }

        // 5. Cập nhật danh mục
        public function updateCategory($id, $data)
        {
            $sql = "UPDATE " . $this->table . " SET 
                    name = :name,
                    slug = :slug,
                    description = :description,
                    icon = :icon,
                    status = :status
                WHERE id = :id";

            $stmt = $this->conn->prepare($sql);

            $stmt->bindParam(':id', $id);
            $stmt->bindParam(':name', $data['name']);
            $stmt->bindParam(':slug', $data['slug']);
            $stmt->bindParam(':description', $data['description']);
            $stmt->bindParam(':icon', $data['icon']);
            $stmt->bindParam(':status', $data['status']);

            return $stmt->execute();
        }
        // 6. Thêm danh mục mới
        public function addCategory($data)
        {
            $sql = "INSERT INTO " . $this->table . " 
                (name, slug, description, icon, status)
                VALUES 
                (:name, :slug, :description, :icon, :status)";

            $stmt = $this->conn->prepare($sql);

            $stmt->bindParam(':name', $data['name']);
            $stmt->bindParam(':slug', $data['slug']);
            $stmt->bindParam(':description', $data['description']);
            $stmt->bindParam(':icon', $data['icon']);
            $stmt->bindParam(':status', $data['status']);

            return $stmt->execute();
        }
        // Phần chức năng danh mục cho client
        public function getCategoriesWithCount()
        {
            // Query này sẽ đếm số sách trong mỗi danh mục
            $sql = "SELECT c.*, COUNT(b.id) as book_count 
                FROM " . $this->table . " c 
                LEFT JOIN books b ON c.id = b.category_id 
                GROUP BY c.id 
                ORDER BY c.id ASC";

            $stmt = $this->conn->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        // Lấy thông tin 1 danh mục theo ID

    }
