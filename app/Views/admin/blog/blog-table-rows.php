<?php if (empty($posts)): ?>
    <tr>
        <td colspan="5" class="text-center py-8 text-gray-500">
            <i class="fa-solid fa-box-open text-2xl mb-2 block"></i>
            Không tìm thấy bài viết nào phù hợp.
        </td>
    </tr>
<?php else: ?>
    <?php foreach ($posts as $post): ?>
        <tr class="hover:bg-[#143326] transition-colors group">
            <td class="px-6 py-4">
                <div class="flex flex-col">
                    <h4 class="font-bold text-white text-sm mb-1 line-clamp-1 group-hover:text-primary transition-colors">
                        <?= htmlspecialchars($post['title']) ?>
                    </h4>
                    <span class="text-xs text-gray-500">Danh mục: <?= htmlspecialchars($post['category']) ?></span>
                </div>
            </td>

            <td class="px-6 py-4">
                <div class="flex items-center gap-3">
                    <div class="size-8 rounded-full overflow-hidden bg-primary/20 flex items-center justify-center border border-primary/30">
                        <?php if (!empty($post['author_avatar'])): ?>
                            <img src="<?= e($post['author_avatar']) ?>" class="w-full h-full object-cover">
                        <?php else: ?>
                            <img src="https://ui-avatars.com/api/?name=<?= urlencode($post['author_name']) ?>&background=13ec6d&color=051a12" class="w-full h-full object-cover">
                        <?php endif; ?>
                    </div>
                    <div>
                        <p class="font-bold text-white text-xs"><?= htmlspecialchars($post['author_name']) ?></p>
                        <p class="text-[10px] text-gray-500"><?= e(ucfirst($post['author_role'])) ?></p>
                    </div>
                </div>
            </td>

            <td class="px-6 py-4">
                <?php if ($post['status'] == 'pending'): ?>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-bold text-yellow-500 bg-yellow-500/10 border border-yellow-500/20">
                        <div class="size-1.5 rounded-full bg-yellow-500 animate-pulse"></div> Chờ duyệt
                    </span>
                <?php elseif ($post['status'] == 'published'): ?>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-bold text-green-500 bg-green-500/10 border border-green-500/20">
                        <div class="size-1.5 rounded-full bg-green-500"></div> Đã đăng
                    </span>
                <?php else: ?>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-bold text-red-500 bg-red-500/10 border border-red-500/20">
                        <div class="size-1.5 rounded-full bg-red-500"></div> Từ chối
                    </span>
                <?php endif; ?>
            </td>

            <td class="px-6 py-4">
                <div class="text-xs">
                    <p class="text-gray-300 font-medium"><?= date('d/m/Y', strtotime($post['created_at'])) ?></p>
                    <p class="text-gray-500"><?= date('H:i', strtotime($post['created_at'])) ?></p>
                </div>
            </td>

            <td class="px-6 py-4 text-center">
                <div class="flex items-center justify-center gap-2">
                    <a href="index.php?page=blog-detail&id=<?= e($post['id']) ?>" target="_blank" class="size-8 flex items-center justify-center rounded-lg hover:bg-white/10 text-gray-400 hover:text-white transition-colors">
                        <i class="fa-regular fa-eye"></i>
                    </a>

                    <?php if ($post['status'] == 'pending'): ?>
                        <a href="index.php?page=admin-blog-approve&id=<?= e($post['id']) ?>" class="size-8 flex items-center justify-center rounded-lg hover:bg-green-500/20 text-gray-400 hover:text-green-500 transition-colors" onclick="return confirm('Duyệt bài viết này?')">
                            <i class="fa-solid fa-check"></i>
                        </a>
                        <a href="index.php?page=admin-blog-reject&id=<?= e($post['id']) ?>" class="size-8 flex items-center justify-center rounded-lg hover:bg-red-500/20 text-gray-400 hover:text-red-500 transition-colors">
                            <i class="fa-solid fa-xmark"></i>
                        </a>
                    <?php else: ?>
                        <a href="index.php?page=admin-blog-delete&id=<?= e($post['id']) ?>"
                            onclick="return confirm('Bạn có chắc chắn muốn xóa bài viết này không? Hành động này không thể hoàn tác!');"
                            class="size-8 flex items-center justify-center rounded-lg hover:bg-red-500/20 text-gray-400 hover:text-red-500 transition-colors">
                            <i class="fa-regular fa-trash-can"></i>
                        </a>
                    <?php endif; ?>
                </div>
            </td>
        </tr>
    <?php endforeach; ?>
<?php endif; ?>