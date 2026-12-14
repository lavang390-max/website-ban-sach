<!DOCTYPE html>
<html class="dark" lang="vi">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Hỗ trợ khách hàng - Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        primary: "#13ec6d",
                        "bg-dark": "#051a12",
                        "card-dark": "#0b2419",
                        "border-dark": "#1f4234"
                    },
                    fontFamily: {
                        display: ["Be Vietnam Pro", "sans-serif"]
                    }
                }
            }
        }
    </script>
</head>

<body class="bg-bg-dark text-white font-display flex h-screen overflow-hidden">
    <?php require_once ROOT_PATH . '/app/Views/admin/layout/sidebar.php'; ?>

    <div class="flex-1 min-w-0 flex flex-col h-screen overflow-hidden">
        <?php require_once ROOT_PATH . '/app/Views/admin/layout/header.php'; ?>

        <main class="flex-1 overflow-y-auto p-4 md:p-8">
            <h1 class="text-3xl font-bold mb-6 text-white flex items-center gap-2">
                <i class="fa-solid fa-headset text-primary"></i> Hỗ Trợ Khách Hàng
            </h1>

            <div class="bg-card-dark rounded-xl border border-border-dark overflow-x-auto shadow-lg">
                <table class="w-full min-w-[640px] text-sm text-left">
                    <thead class="text-xs text-gray-400 uppercase bg-[#0f281e] border-b border-border-dark">
                        <tr>
                            <th class="px-6 py-4">Khách hàng</th>
                            <th class="px-6 py-4 w-1/3">Nội dung tin nhắn</th>
                            <th class="px-6 py-4">Trạng thái</th>
                            <th class="px-6 py-4">Thời gian</th>
                            <th class="px-6 py-4 text-center">Hành động</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border-dark">
                        <?php foreach ($messages as $msg): ?>
                            <tr class="hover:bg-[#143326] transition-colors">
                                <td class="px-6 py-4">
                                    <?php if ($msg['user_id']): ?>
                                        <p class="font-bold text-white"><?= htmlspecialchars($msg['customer_name']) ?></p>
                                        <p class="text-xs text-gray-500"><?= htmlspecialchars($msg['customer_email']) ?></p>
                                    <?php else: ?>
                                        <span class="text-gray-400 italic">Khách vãng lai</span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="bg-[#051a12] p-3 rounded border border-border-dark mb-2">
                                        <?= htmlspecialchars($msg['message']) ?>
                                    </div>
                                    <?php if ($msg['reply']): ?>
                                        <div class="pl-4 border-l-2 border-primary text-gray-400 text-xs italic">
                                            <span class="text-primary font-bold">Admin:</span> <?= htmlspecialchars($msg['reply']) ?>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td class="px-6 py-4">
                                    <?php if ($msg['status'] == 'replied'): ?>
                                        <span class="px-2 py-1 rounded-full text-xs font-bold bg-green-500/10 text-green-500 border border-green-500/20">Đã trả lời</span>
                                    <?php else: ?>
                                        <span class="px-2 py-1 rounded-full text-xs font-bold bg-orange-500/10 text-orange-500 border border-orange-500/20">Chờ phản hồi</span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-6 py-4 text-xs text-gray-500">
                                    <?= date('d/m/Y H:i', strtotime($msg['created_at'])) ?>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <?php if ($msg['status'] == 'pending'): ?>
                                        <button onclick="openReplyModal(<?= e($msg['id']) ?>, <?= e(json_encode((string)$msg['message'], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP)) ?>)"
                                            class="px-3 py-1.5 bg-primary text-[#051a12] rounded font-bold hover:bg-white transition-colors text-xs">
                                            <i class="fa-solid fa-reply"></i> Trả lời
                                        </button>
                                    <?php endif; ?>
                                    <a href="index.php?page=admin-support-delete&id=<?= e($msg['id']) ?>"
                                        onclick="return confirm('Xóa tin nhắn này?')"
                                        class="ml-2 text-gray-500 hover:text-red-500 transition-colors">
                                        <i class="fa-solid fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>

                        <?php if (empty($messages)): ?>
                            <tr>
                                <td colspan="5" class="px-6 py-8 text-center text-gray-500">Chưa có tin nhắn nào.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>

    <div id="replyModal" class="fixed inset-0 bg-black/80 hidden items-center justify-center z-50 backdrop-blur-sm">
        <div class="bg-card-dark border border-border-dark w-full max-w-lg rounded-xl shadow-2xl p-6 transform transition-all scale-100">
            <h3 class="text-xl font-bold text-white mb-4 flex items-center gap-2">
                <i class="fa-solid fa-paper-plane text-primary"></i> Gửi Phản Hồi
            </h3>

            <form action="index.php?page=admin-support-reply" method="POST">
                <input type="hidden" name="id" id="msgId">

                <div class="mb-4">
                    <label class="text-xs text-gray-400 block mb-1">Tin nhắn của khách:</label>
                    <div id="customerMsg" class="bg-[#051a12] p-3 rounded text-sm text-gray-300 border border-border-dark italic"></div>
                </div>

                <div class="mb-6">
                    <label class="text-xs text-gray-400 block mb-1">Nội dung trả lời:</label>
                    <textarea name="reply" rows="4" required class="w-full bg-[#143326] border border-border-dark rounded-lg p-3 text-white focus:border-primary focus:ring-1 focus:ring-primary outline-none"></textarea>
                </div>

                <div class="flex justify-end gap-3">
                    <button type="button" onclick="closeReplyModal()" class="px-4 py-2 bg-transparent border border-gray-600 text-gray-300 rounded hover:bg-gray-700">Đóng</button>
                    <button type="submit" class="px-4 py-2 bg-primary text-[#051a12] font-bold rounded hover:bg-white shadow-[0_0_10px_rgba(19,236,109,0.4)]">Gửi ngay</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openReplyModal(id, msg) {
            document.getElementById('msgId').value = id;
            document.getElementById('customerMsg').innerText = msg;
            document.getElementById('replyModal').classList.remove('hidden');
            document.getElementById('replyModal').classList.add('flex');
        }

        function closeReplyModal() {
            document.getElementById('replyModal').classList.add('hidden');
            document.getElementById('replyModal').classList.remove('flex');
        }
    </script>
</body>

</html>