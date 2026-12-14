<?php require_once __DIR__ . '/../layout/header.php'; ?>

<script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>

<div class="bg-[#051a12] min-h-screen text-white font-display pb-20">
    <main class="max-w-[1000px] mx-auto px-4 sm:px-6 lg:px-8 py-8">

        <div class="flex items-center justify-between mb-8">
            <nav class="text-xs font-medium text-gray-400">
                <a href="index.php?page=blog" class="hover:text-primary transition-colors">Blog</a>
                <span class="mx-2">/</span>
                <span class="text-white font-bold">Viết bài mới</span>
            </nav>
        </div>

        <div class="mb-8">
            <h1 class="text-3xl font-bold text-white mb-2">Tạo bài viết của riêng bạn</h1>
            <p class="text-gray-400 text-sm">Chia sẻ kiến thức và đam mê đọc sách với cộng đồng.</p>
        </div>

        <form action="index.php?page=blog-store" method="POST" enctype="multipart/form-data" id="createPostForm">

            <div class="flex justify-end gap-3 mb-6 sticky top-20 z-40 bg-[#051a12]/95 backdrop-blur py-2 border-b border-[#1f4234] md:border-none md:static md:bg-transparent">
                <button type="submit" name="save_draft" value="1" class="bg-[#1c2720] border border-[#2d4035] text-gray-300 font-bold text-xs px-5 py-2.5 rounded-full hover:text-white hover:border-gray-500 transition-colors flex items-center gap-2">
                    <i class="fa-regular fa-floppy-disk"></i> Lưu nháp
                </button>
                <button type="submit" class="bg-primary text-[#051a12] font-bold text-xs px-6 py-2.5 rounded-full hover:bg-white transition-colors flex items-center gap-2 shadow-[0_0_15px_rgba(19,236,109,0.3)]">
                    <i class="fa-regular fa-paper-plane"></i> Gửi duyệt
                </button>
            </div>

            <div class="space-y-8">

                <div class="bg-[#0b2419] border border-[#1f4234] rounded-2xl p-1 relative group">
                    <label for="thumbnail" class="block w-full h-[250px] bg-[#143326] border-2 border-dashed border-[#2d4035] rounded-xl flex flex-col items-center justify-center cursor-pointer hover:border-primary hover:bg-[#1a4031] transition-all relative overflow-hidden">

                        <div id="upload-placeholder" class="text-center">
                            <div class="size-12 bg-[#1c2720] rounded-full flex items-center justify-center mx-auto mb-3 text-primary">
                                <i class="fa-regular fa-image text-xl"></i>
                            </div>
                            <span class="text-sm font-bold text-white block">Kéo thả ảnh vào đây hoặc <span class="text-primary underline">tải lên</span></span>
                            <span class="text-[10px] text-gray-500 mt-1">Hỗ trợ: JPG, PNG, WEBP (Tối đa 5MB)</span>
                        </div>

                        <img id="preview-img" class="absolute inset-0 w-full h-full object-cover hidden rounded-xl">
                    </label>
                    <input type="file" name="thumbnail" id="thumbnail" class="hidden" accept="image/*" required>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="md:col-span-2 space-y-2">
                        <label class="text-xs font-bold text-gray-400 ml-1">Tiêu đề bài viết <span class="text-red-500">*</span></label>
                        <input type="text" name="title" placeholder="Nhập tiêu đề bài viết..." class="w-full bg-[#0b2419] border border-[#1f4234] rounded-xl px-5 py-3 text-white placeholder-gray-600 focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-all font-bold" required>
                    </div>
                    <div class="space-y-2">
                        <label class="text-xs font-bold text-gray-400 ml-1">Chuyên mục <span class="text-red-500">*</span></label>
                        <select name="category" class="w-full bg-[#0b2419] border border-[#1f4234] rounded-xl px-5 py-3 text-white focus:outline-none focus:border-primary cursor-pointer appearance-none">
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= e($cat) ?>"><?= e($cat) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="space-y-2">
                    <label class="text-xs font-bold text-gray-400 ml-1">Nội dung bài viết</label>
                    <div class="bg-[#0b2419] rounded-2xl overflow-hidden border border-[#1f4234]">
                        <textarea name="content" id="editor"></textarea>
                    </div>
                </div>

            </div>
        </form>

    </main>
</div>

<script>
    // 1. Preview Ảnh
    const thumbnailInput = document.getElementById('thumbnail');
    const previewImg = document.getElementById('preview-img');
    const uploadPlaceholder = document.getElementById('upload-placeholder');

    thumbnailInput.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                previewImg.src = e.target.result;
                previewImg.classList.remove('hidden');
                uploadPlaceholder.classList.add('opacity-0'); // Ẩn placeholder
            }
            reader.readAsDataURL(file);
        }
    });

    // 2. Khởi tạo CKEditor 5 (Giao diện tối)
    ClassicEditor
        .create(document.querySelector('#editor'), {
            toolbar: ['heading', '|', 'bold', 'italic', 'link', 'bulletedList', 'numberedList', '|', 'blockQuote', 'undo', 'redo'],
            placeholder: 'Bắt đầu viết câu chuyện của bạn ở đây...'
        })
        .then(editor => {
            // Chỉnh style cho editor khớp với dark theme
            const editable = editor.ui.view.editable.element;
            editable.style.minHeight = '400px';
            editable.style.backgroundColor = '#0b2419';
            editable.style.color = '#000000ff';
            editable.style.padding = '20px';
        })
        .catch(error => {
            console.error(error);
        });
</script>

<style>
    /* 1. Ép màu nền của khung soạn thảo thành màu Xanh Đen */
    .ck-editor__editable,
    .ck.ck-editor__main>.ck-editor__editable:not(.ck-focused),
    .ck.ck-editor__main>.ck-editor__editable.ck-focused {
        background-color: #0b2419 !important;
        /* Màu nền tối */
        color: #ffffff !important;
        /* Màu chữ trắng */
        min-height: 400px;
        border: 1px solid #1f4234 !important;
        border-radius: 0 0 16px 16px !important;
        /* Bo góc dưới */
    }

    /* 2. Màu chữ khi gõ văn bản (Paragraph, Heading...) */
    .ck-editor__editable p,
    .ck-editor__editable h1,
    .ck-editor__editable h2,
    .ck-editor__editable h3,
    .ck-editor__editable ul,
    .ck-editor__editable ol,
    .ck-editor__editable li,
    .ck-editor__editable blockquote {
        color: #ffffff !important;
    }

    /* 3. Thanh công cụ (Toolbar) ở trên */
    .ck-toolbar {
        background-color: #143326 !important;
        border: 1px solid #1f4234 !important;
        border-bottom: none !important;
        border-radius: 16px 16px 0 0 !important;
        /* Bo góc trên */
    }

    /* 4. Màu các nút trên thanh công cụ */
    .ck.ck-button,
    a.ck-button {
        color: #9ca3af !important;
        /* Màu xám nhạt */
        cursor: pointer !important;
    }

    .ck.ck-button:hover,
    .ck.ck-button.ck-on {
        background-color: #1f4234 !important;
        color: #13ec6d !important;
        /* Màu xanh sáng khi hover/active */
    }

    /* 5. Ẩn viền xanh mặc định khi click vào */
    .ck.ck-editor__main>.ck-editor__editable.ck-focused {
        box-shadow: none !important;
        outline: none !important;
    }

    /* 6. Màu chữ Placeholder (Chữ mờ "Bắt đầu viết...") */
    .ck.ck-content.ck-empty:before {
        color: #6b7280 !important;
    }
</style>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>