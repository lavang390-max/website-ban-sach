<!DOCTYPE html>
<html class="dark" lang="vi">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Chỉnh sửa Tác giả - Admin</title>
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
                        "input-dark": "#143326",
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

    <?php require_once ROOT_PATH . '/app/Views/admin/layout/sidebar.php'; ?>
    <div class="flex-1 min-w-0 flex flex-col h-screen overflow-hidden">
        <?php require_once ROOT_PATH . '/app/Views/admin/layout/header.php'; ?>

        <main class="flex-1 overflow-y-auto p-4 md:p-8 custom-scrollbar">

            <div class="mb-8 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                <div>
                    <div class="flex items-center gap-2 text-sm text-gray-400 mb-1">
                        <span>Tác giả</span> <i class="fa-solid fa-chevron-right text-[10px]"></i>
                        <span class="text-white">Chỉnh sửa</span>
                    </div>
                    <h1 class="text-2xl font-bold mb-1">Chỉnh sửa thông tin Tác giả</h1>
                </div>
                <a href="index.php?page=admin-author" class="px-4 py-2 bg-[#1f4234] border border-border-dark text-gray-300 rounded-lg text-sm font-bold hover:text-white transition-colors flex items-center gap-2">
                    <i class="fa-solid fa-arrow-left"></i> Quay lại
                </a>
            </div>

            <div class="bg-card-dark border border-border-dark rounded-xl p-8 max-w-5xl">
                <form action="" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="id" value="<?= e($author['id']) ?>">

                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">

                        <div class="lg:col-span-1 flex flex-col items-center text-center">
                            <div class="relative group mb-4">
                                <div class="w-48 h-48 rounded-full border-4 border-[#1f4234] p-1 overflow-hidden relative bg-[#143326]">
                                    <img id="avatar-preview"
                                        src="<?= !empty($author['avatar']) ? $author['avatar'] : 'https://ui-avatars.com/api/?name=' . urlencode($author['name']) ?>"
                                        class="w-full h-full object-cover rounded-full">
                                </div>

                                <label class="absolute bottom-2 right-2 w-10 h-10 bg-primary text-[#051a12] rounded-full flex items-center justify-center cursor-pointer hover:bg-white transition-colors shadow-lg border-2 border-bg-dark z-10">
                                    <i class="fa-solid fa-cloud-arrow-up"></i>
                                    <input type="file" name="avatar" class="hidden" onchange="previewImage(this)">
                                </label>
                            </div>
                            <h3 class="text-gray-300 font-bold mb-1">Ảnh đại diện</h3>
                            <p class="text-xs text-gray-500">Dung lượng tối đa 2MB</p>
                        </div>

                        <div class="lg:col-span-2 space-y-6">

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-sm font-bold text-gray-200 mb-2">Tên tác giả <span class="text-red-500">*</span></label>
                                    <input type="text" name="name" value="<?= htmlspecialchars($author['name']) ?>" required
                                        class="w-full bg-input-dark border border-border-dark rounded-lg px-4 py-3 text-sm focus:ring-1 focus:ring-primary focus:border-primary text-white">
                                </div>
                                <div>
                                    <label class="block text-sm font-bold text-gray-200 mb-2">Quốc tịch</label>
                                    <input type="text" name="nationality" value="<?= htmlspecialchars($author['nationality']) ?>"
                                        class="w-full bg-input-dark border border-border-dark rounded-lg px-4 py-3 text-sm focus:ring-1 focus:ring-primary focus:border-primary text-white">
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-gray-200 mb-2">Tiểu sử</label>
                                <textarea name="bio" rows="5" class="w-full bg-input-dark border border-border-dark rounded-lg px-4 py-3 text-sm focus:ring-1 focus:ring-primary focus:border-primary text-gray-300"><?= htmlspecialchars($author['bio'], ENT_QUOTES, 'UTF-8') ?></textarea>
                            </div>

                            <div class="bg-[#143326] border border-border-dark rounded-lg p-5">
                                <label class="block text-sm font-bold text-gray-200 mb-3">Các giải thưởng & Thành tựu</label>

                                <div id="awards-container" class="space-y-3 mb-3">
                                    <?php if (!empty($author['awards'])): ?>
                                        <?php foreach ($author['awards'] as $award): ?>
                                            <div class="award-item flex gap-2">
                                                <input type="text" name="awards[]" value="<?= htmlspecialchars($award['award_name']) ?>"
                                                    class="flex-1 bg-[#0b2419] border border-border-dark rounded-lg px-4 py-2.5 text-sm focus:ring-1 focus:ring-primary text-white placeholder-gray-600">
                                                <button type="button" onclick="removeAward(this)" class="size-[42px] rounded-lg bg-red-500/10 border border-red-500/20 text-red-500 hover:bg-red-500 hover:text-white transition-colors flex items-center justify-center">
                                                    <i class="fa-solid fa-trash-can"></i>
                                                </button>
                                            </div>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <div class="award-item flex gap-2">
                                            <input type="text" name="awards[]" placeholder="Nhập tên giải thưởng..." class="flex-1 bg-[#0b2419] border border-border-dark rounded-lg px-4 py-2.5 text-sm focus:ring-1 focus:ring-primary text-white placeholder-gray-600">
                                            <button type="button" onclick="removeAward(this)" class="size-[42px] rounded-lg bg-red-500/10 border border-red-500/20 text-red-500 hover:bg-red-500 hover:text-white transition-colors flex items-center justify-center">
                                                <i class="fa-solid fa-trash-can"></i>
                                            </button>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <button type="button" onclick="addAwardInput()" class="text-primary text-sm font-bold hover:text-white flex items-center gap-1 transition-colors mt-2">
                                    <i class="fa-solid fa-circle-plus"></i> Thêm giải thưởng khác
                                </button>
                            </div>

                        </div>
                    </div>

                    <div class="mt-8 pt-6 border-t border-border-dark flex justify-end gap-3">
                        <a href="index.php?page=admin-author" class="px-6 py-2.5 rounded-lg border border-gray-600 text-gray-300 hover:text-white hover:bg-white/5 transition-all text-sm font-medium">Hủy bỏ</a>
                        <button type="submit" class="px-6 py-2.5 rounded-lg bg-primary text-[#051a12] font-bold text-sm hover:bg-white transition-colors shadow-[0_0_15px_rgba(19,236,109,0.3)] flex items-center gap-2">
                            <i class="fa-solid fa-floppy-disk"></i> Cập nhật Tác giả
                        </button>
                    </div>

                </form>
            </div>
        </main>
    </div>

    <script>
        // 1. Xem trước ảnh Avatar
        function previewImage(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('avatar-preview').src = e.target.result;
                }
                reader.readAsDataURL(input.files[0]);
            }
        }

        // 2. Thêm ô input giải thưởng
        function addAwardInput() {
            const container = document.getElementById('awards-container');
            const div = document.createElement('div');
            div.className = 'award-item flex gap-2 mt-3'; // mt-3 để tạo khoảng cách
            div.innerHTML = `
                <input type="text" name="awards[]" placeholder="Nhập tên giải thưởng..." 
                       class="flex-1 bg-[#0b2419] border border-border-dark rounded-lg px-4 py-2.5 text-sm focus:ring-1 focus:ring-primary text-white placeholder-gray-600">
                <button type="button" onclick="removeAward(this)" 
                        class="size-[42px] rounded-lg bg-red-500/10 border border-red-500/20 text-red-500 hover:bg-red-500 hover:text-white transition-colors flex items-center justify-center">
                    <i class="fa-solid fa-trash-can"></i>
                </button>
            `;
            container.appendChild(div);
        }

        // 3. Xóa ô input
        function removeAward(button) {
            button.parentElement.remove();
        }
    </script>
</body>

</html>