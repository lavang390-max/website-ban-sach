<?php
require_once ROOT_PATH . '/app/Models/UserModel.php';
require_once ROOT_PATH . '/app/Models/AddressModel.php';
require_once ROOT_PATH . '/app/Models/OrderModel.php';
class ProductController
{
    public function detail()
    {
        // 1. Thông tin sách chính (Theo ảnh mẫu)
        $product = [
            'id' => 1,
            'title' => 'Nhà Giả Kim',
            'author' => 'Paulo Coelho',
            'rating' => 4.8,
            'rating_count' => 242,
            'price' => '69.000đ',
            'old_price' => '79.000đ',
            'discount' => '-13%',
            'publisher' => 'NXB Văn Học',
            'year' => '2023',
            'format' => 'Bìa mềm',
            'pages' => 228,
            'desc' => 'Nhà Giả Kim là một trong những cuốn sách bán chạy nhất mọi thời đại, đã được dịch ra 67 ngôn ngữ và bán được hơn 65 triệu bản trên toàn thế giới. Câu chuyện kể về Santiago, một chàng chăn cừu trẻ tuổi người Tây Ban Nha, người luôn khao khát được đi du lịch khắp nơi...',
            'img' => 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?q=80&w=600' // Ảnh giả lập
        ];

        // 2. Đánh giá khách hàng
        $reviews = [
            [
                'name' => 'Minh An',
                'date' => '12/10/2023',
                'rating' => 5,
                'comment' => 'Sách rất hay, giao hàng nhanh. Bìa sách đẹp, giấy in chất lượng tốt. Nội dung thì khỏi phải bàn, rất ý nghĩa.',
                'avatar' => 'M'
            ],
            [
                'name' => 'Tuấn Hưng',
                'date' => '05/09/2023',
                'rating' => 4,
                'comment' => 'Đóng gói cẩn thận. Mình mua tặng bạn và bạn mình rất thích.',
                'avatar' => 'T'
            ]
        ];

        // 3. Sách cùng tác giả (Sidebar bên phải)
        $same_author_books = [
            ['title' => '11 Phút', 'price' => '105.000đ', 'img' => 'https://images.unsplash.com/photo-1543002588-bfa74002ed7e?q=80&w=200'],
            ['title' => 'Veronika quyết chết', 'price' => '89.000đ', 'img' => 'https://images.unsplash.com/photo-1512820790803-83ca734da794?q=80&w=200'],
            ['title' => 'Quỷ dữ và nàng Prym', 'price' => '96.000đ', 'img' => 'https://images.unsplash.com/photo-1629196914375-f7e48f477b6d?q=80&w=200']
        ];

        // 4. Có thể bạn sẽ thích (Phần cuối trang)
        $related_books = [
            ['title' => 'Đắc Nhân Tâm', 'author' => 'Dale Carnegie', 'price' => '76.000đ', 'old_price' => '98.000đ', 'img' => 'https://images.unsplash.com/photo-1589829085413-56de8ae18c73?q=80&w=400'],
            ['title' => 'Cây Cam Ngọt Của Tôi', 'author' => 'José Mauro', 'price' => '108.000đ', 'old_price' => '', 'img' => 'https://images.unsplash.com/photo-1519681393784-d120267933ba?q=80&w=400'],
            ['title' => 'Hoàng Tử Bé', 'author' => 'Saint-Exupéry', 'price' => '35.000đ', 'old_price' => '50.000đ', 'img' => 'https://images.unsplash.com/photo-1592496431122-2349e0fbc666?q=80&w=400'],
            ['title' => 'Tuổi Trẻ Đáng Giá Bao Nhiêu', 'author' => 'Rosie Nguyễn', 'price' => '80.000đ', 'old_price' => '', 'img' => 'https://images.unsplash.com/photo-1541963463532-d68292c34b19?q=80&w=400'],
            ['title' => 'Hai Số Phận', 'author' => 'Jeffrey Archer', 'price' => '145.000đ', 'old_price' => '', 'img' => 'https://images.unsplash.com/photo-1512045482940-2342e07e5240?q=80&w=400']
        ];

        require_once ROOT_PATH . '/app/Views/client/product_detail.php';
    }
}
