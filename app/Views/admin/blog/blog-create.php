<!DOCTYPE html>
<html class="dark" lang="vi">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Thêm bài viết mới - Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <script src="https://cdn.tailwindcss.com?plugins=forms"></script>
    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary": "#13ec6d",
                        "bg-dark": "#051a12",
                        "card-dark": "#0b2419",
                        "border-dark": "#1f4234"
                    },
                    fontFamily: {
                        "display": ["Be Vietnam Pro", "sans-serif"]
                    },
                },
            },
        }
    </script>
</head>

<body class="bg-bg-dark text-white font-display flex h-screen overflow-hidden">

    <?php require_once __DIR__ . '/../layout/sidebar.php'; ?>

    <div class="flex-1 min-w-0 flex flex-col h-screen overflow-hidden">
        <?php require_once __DIR__ . '/../layout/header.php'; ?>

        <main class="flex-1 overflow-y-auto p-4 md:p-8 custom-scrollbar">

            <div class="flex flex-wrap justify-between items-center gap-4 mb-6 md:mb-8">
                <h1 class="text-2xl font-bold">Thêm bài viết mới</h1>
                <a href="index.php?page=admin-blog-manage" class="text-gray-400 hover:text-white text-sm flex items-center gap-2">
                    <i class="fa-solid fa-arrow-left"></i> Quay lại danh sách
                </a>
            </div>

            <form action="index.php?page=admin-blog-store" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                <div class="lg:col-span-2 space-y-6">
                    <div class="bg-card-dark border border-border-dark rounded-xl p-6">
                        <label class="block text-sm font-bold mb-2">Tiêu đề bài viết <span class="text-red-500">*</span></label>
                        <input type="text" name="title" required class="w-full bg-[#143326] border border-border-dark rounded-lg px-4 py-3 text-white focus:ring-1 focus:ring-primary focus:border-primary placeholder-gray-500" placeholder="Nhập tiêu đề bài viết...">
                    </div>

                    <div class="bg-card-dark border border-border-dark rounded-xl p-6">
                        <label class="block text-sm font-bold mb-2">Mô tả ngắn (Excerpt)</label>
                        <textarea name="excerpt" rows="3" class="w-full bg-[#143326] border border-border-dark rounded-lg px-4 py-3 text-white focus:ring-1 focus:ring-primary placeholder-gray-500" placeholder="Tóm tắt nội dung bài viết..."></textarea>
                    </div>

                    <div class="bg-card-dark border border-border-dark rounded-xl p-6">
                        <label class="block text-sm font-bold mb-2">Nội dung chi tiết <span class="text-red-500">*</span></label>
                        <textarea name="content" rows="15" required class="w-full bg-[#143326] border border-border-dark rounded-lg px-4 py-3 text-white focus:ring-1 focus:ring-primary placeholder-gray-500" placeholder="Viết nội dung ở đây..."></textarea>
                        <p class="text-xs text-gray-500 mt-2">* Bạn có thể tích hợp CKEditor hoặc TinyMCE sau này để soạn thảo văn bản đẹp hơn.</p>
                    </div>
                </div>

                <div class="space-y-6">

                    <div class="bg-card-dark border border-border-dark rounded-xl p-6">
                        <h3 class="font-bold mb-4 border-b border-border-dark pb-2">Đăng bài</h3>
                        <div class="mb-4">
                            <label class="block text-xs text-gray-400 mb-1">Trạng thái</label>
                            <select name="status" class="w-full bg-[#143326] border border-border-dark rounded-lg text-sm text-white focus:ring-primary">
                                <option value="published">Công khai ngay</option>
                                <option value="pending">Chờ duyệt</option>
                                <option value="rejected">Nháp (Ẩn)</option>
                            </select>
                        </div>
                        <button type="submit" class="w-full bg-primary hover:bg-green-400 text-[#051a12] font-bold py-3 rounded-lg transition-colors">
                            <i class="fa-solid fa-save mr-2"></i> Lưu bài viết
                        </button>
                    </div>

                    <div class="bg-card-dark border border-border-dark rounded-xl p-6">
                        <h3 class="font-bold mb-4 border-b border-border-dark pb-2">Danh mục</h3>
                        <select name="category" class="w-full bg-[#143326] border border-border-dark rounded-lg text-sm text-white focus:ring-primary">
                            <option value="Review sách">Review sách</option>
                            <option value="Tin tức">Tin tức</option>
                            <option value="Sự kiện">Sự kiện</option>
                            <option value="Khác">Khác</option>
                        </select>
                    </div>

                    <div class="bg-card-dark border border-border-dark rounded-xl p-6">
                        <h3 class="font-bold mb-4 border-b border-border-dark pb-2">Ảnh bìa</h3>
                        <div class="relative w-full h-48 bg-[#143326] border-2 border-dashed border-border-dark rounded-lg flex flex-col items-center justify-center cursor-pointer hover:border-primary transition-colors overflow-hidden" id="upload-container">
                            <img id="preview-img" class="absolute inset-0 w-full h-full object-cover hidden">

                            <div id="upload-ui" class="text-center">
                                <i class="fa-solid fa-cloud-arrow-up text-3xl text-gray-500 mb-2"></i>
                                <p class="text-xs text-gray-400">Click để tải ảnh lên</p>
                            </div>
                            <input type="file" name="thumbnail" accept="image/*" class="absolute inset-0 opacity-0 cursor-pointer" onchange="previewImage(this)">
                        </div>
                    </div>
                </div>
            </form>

        </main>
    </div>

    <script>
        function previewImage(input) {
            const preview = document.getElementById('preview-img');
            const ui = document.getElementById('upload-ui');

            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.classList.remove('hidden');
                    ui.classList.add('hidden');
                }
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
</body>

</html>