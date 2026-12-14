<!DOCTYPE html>
<html class="dark" lang="vi">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Chat Support - Admin</title>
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
    <style>
        .custom-scrollbar::-webkit-scrollbar {
            width: 5px;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb {
            background-color: #1f4234;
            border-radius: 10px;
        }

        .active-chat {
            background-color: #143326;
            border-left: 3px solid #13ec6d;
        }
    </style>
</head>

<body class="bg-bg-dark text-white font-display flex h-screen overflow-hidden">
    <?php require_once ROOT_PATH . '/app/Views/admin/layout/sidebar.php'; ?>

    <div class="flex-1 flex h-screen overflow-hidden">

        <div class="w-80 border-r border-border-dark flex flex-col bg-[#081f16]">
            <div class="p-4 border-b border-border-dark flex justify-between items-center bg-[#0b2419]">
                <h2 class="font-bold text-lg">Đoạn chat</h2>
                <div class="w-8 h-8 rounded-full bg-input-dark flex items-center justify-center text-gray-400 cursor-pointer hover:text-primary">
                    <i class="fa-solid fa-gear"></i>
                </div>
            </div>

            <div class="p-3">
                <div class="relative">
                    <i class="fa-solid fa-magnifying-glass absolute left-3 top-2.5 text-gray-500 text-xs"></i>
                    <input type="text" placeholder="Tìm khách hàng..." class="w-full bg-[#143326] border-none rounded-full py-2 pl-8 pr-4 text-xs text-white focus:ring-1 focus:ring-primary">
                </div>
            </div>

            <div id="conversation-list" class="flex-1 overflow-y-auto custom-scrollbar">
                <div class="p-4 text-center text-gray-500 text-xs">Đang tải...</div>
            </div>
        </div>

        <div class="flex-1 min-w-0 flex flex-col bg-[#051a12] relative">

            <div id="welcome-screen" class="absolute inset-0 flex flex-col items-center justify-center z-10 bg-[#051a12]">
                <div class="w-20 h-20 rounded-full bg-input-dark flex items-center justify-center text-primary text-4xl mb-4 animate-bounce">
                    <i class="fa-solid fa-comments"></i>
                </div>
                <h2 class="text-xl font-bold">Chọn một đoạn chat để bắt đầu</h2>
                <p class="text-gray-500 text-sm mt-2">Hỗ trợ khách hàng nhanh chóng và tiện lợi.</p>
            </div>

            <div id="chat-header" class="h-16 border-b border-border-dark flex items-center px-6 justify-between bg-[#0b2419] hidden">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-500 to-purple-500 flex items-center justify-center text-white font-bold text-lg">
                        <span id="header-avatar-text">A</span>
                    </div>
                    <div>
                        <h3 id="header-name" class="font-bold text-white">Khách hàng</h3>
                        <p class="text-[10px] text-[#13ec6d] flex items-center gap-1">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#13ec6d]"></span> Đang hoạt động
                        </p>
                    </div>
                </div>
                <button class="text-gray-400 hover:text-red-500"><i class="fa-solid fa-trash"></i></button>
            </div>

            <div id="messages-area" class="flex-1 overflow-y-auto p-6 space-y-4 custom-scrollbar hidden">
            </div>

            <div id="chat-footer" class="p-4 border-t border-border-dark bg-[#0b2419] hidden">
                <form id="chat-form" class="flex items-center gap-2">
                    <input type="hidden" id="current-session-id">
                    <input type="hidden" id="current-user-id">

                    <button type="button" class="text-primary hover:bg-input-dark p-2 rounded-full transition"><i class="fa-solid fa-image"></i></button>
                    <button type="button" class="text-primary hover:bg-input-dark p-2 rounded-full transition"><i class="fa-solid fa-paperclip"></i></button>

                    <input type="text" id="message-input" placeholder="Nhập tin nhắn..." autocomplete="off"
                        class="flex-1 bg-[#143326] border-none rounded-full py-2.5 px-4 text-sm text-white focus:ring-1 focus:ring-primary">

                    <button type="submit" class="w-10 h-10 bg-primary text-[#051a12] rounded-full flex items-center justify-center hover:scale-105 transition">
                        <i class="fa-solid fa-paper-plane"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        let currentSessionId = null;
        let refreshInterval = null;

        // Escape dữ liệu trước khi chèn vào HTML (chống XSS từ tin nhắn của khách)
        function escHtml(s) {
            return String(s ?? '').replace(/[&<>"'`]/g, c => ({
                '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;', '`': '&#96;'
            }[c]));
        }

        // 1. Tải danh sách hội thoại (Sidebar)
        function loadConversations() {
            fetch('index.php?page=api-admin-conversations')
                .then(res => res.json())
                .then(data => {
                    const list = document.getElementById('conversation-list');
                    list.innerHTML = ''; // Xóa cũ

                    if (data.length === 0) {
                        list.innerHTML = '<div class="p-4 text-center text-gray-500 text-xs">Chưa có tin nhắn nào</div>';
                        return;
                    }

                    data.forEach(item => {
                        const name = item.customer_name || 'Khách vãng lai';
                        const time = new Date(item.created_at).toLocaleTimeString([], {
                            hour: '2-digit',
                            minute: '2-digit'
                        });
                        // Nội dung tin nhắn cuối (ưu tiên reply nếu có, ko thì message)
                        const preview = item.reply ? `Bạn: ${item.reply}` : item.message;
                        const activeClass = (currentSessionId === item.session_id) ? 'active-chat' : 'hover:bg-[#143326]';
                        const unreadBadge = item.unread > 0 ? `<div class="bg-red-500 text-white text-[10px] font-bold px-1.5 rounded-full">${escHtml(item.unread)}</div>` : '';

                        // Avatar: Lấy chữ cái đầu
                        const firstLetter = escHtml(name.charAt(0).toUpperCase());
                        // Tham số cho onclick: JSON rồi escape HTML để không phá vỡ thuộc tính/chuỗi JS
                        const chatArgs = escHtml([item.session_id, item.user_id, name].map(v => JSON.stringify(String(v ?? ''))).join(', '));

                        const html = `
                            <div onclick="openChat(${chatArgs})"
                                 class="flex gap-3 p-3 cursor-pointer border-b border-border-dark/50 transition-colors ${activeClass}">
                                <div class="relative">
                                    <div class="w-10 h-10 rounded-full bg-gray-700 flex items-center justify-center text-white font-bold">
                                        ${firstLetter}
                                    </div>
                                    ${item.unread > 0 ? '<span class="absolute top-0 right-0 w-3 h-3 bg-red-500 border-2 border-[#081f16] rounded-full"></span>' : ''}
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="flex justify-between items-center mb-0.5">
                                        <h4 class="text-sm font-bold text-white truncate">${escHtml(name)}</h4>
                                        <span class="text-[10px] text-gray-500">${time}</span>
                                    </div>
                                    <div class="flex justify-between items-center">
                                        <p class="text-xs text-gray-400 truncate w-32 ${item.unread > 0 ? 'font-bold text-white' : ''}">${escHtml(preview)}</p>
                                        ${unreadBadge}
                                    </div>
                                </div>
                            </div>
                        `;
                        list.insertAdjacentHTML('beforeend', html);
                    });
                });
        }

        // 2. Mở khung chat chi tiết
        function openChat(sessionId, userId, userName) {
            currentSessionId = sessionId;
            document.getElementById('current-session-id').value = sessionId;
            document.getElementById('current-user-id').value = userId;

            // UI Update
            document.getElementById('welcome-screen').classList.add('hidden');
            document.getElementById('chat-header').classList.remove('hidden');
            document.getElementById('messages-area').classList.remove('hidden');
            document.getElementById('chat-footer').classList.remove('hidden');

            document.getElementById('header-name').innerText = userName;
            document.getElementById('header-avatar-text').innerText = userName.charAt(0).toUpperCase();

            loadMessages(); // Tải tin nhắn ngay
            loadConversations(); // Reload sidebar để update trạng thái active
        }

        // 3. Tải tin nhắn của đoạn chat hiện tại
        function loadMessages() {
            if (!currentSessionId) return;

            fetch(`index.php?page=api-admin-messages&session_id=${encodeURIComponent(currentSessionId)}`)
                .then(res => res.json())
                .then(data => {
                    const area = document.getElementById('messages-area');
                    area.innerHTML = ''; // Clear cũ

                    data.forEach(msg => {
                        // 1. Tin nhắn của khách (Bên TRÁI)
                        if (msg.message) {
                            const htmlUser = `
                                <div class="flex justify-start">
                                    <div class="bg-[#143326] text-gray-200 px-4 py-2 rounded-2xl rounded-tl-none max-w-[70%] border border-border-dark text-sm">
                                        ${escHtml(msg.message)}
                                    </div>
                                </div>`;
                            area.insertAdjacentHTML('beforeend', htmlUser);
                        }

                        // 2. Tin nhắn của Admin (Bên PHẢI) - Lấy từ cột reply
                        if (msg.reply) {
                            const htmlAdmin = `
                                <div class="flex justify-end">
                                    <div class="bg-primary text-[#051a12] px-4 py-2 rounded-2xl rounded-tr-none max-w-[70%] text-sm font-medium shadow">
                                        ${escHtml(msg.reply)}
                                    </div>
                                </div>`;
                            area.insertAdjacentHTML('beforeend', htmlAdmin);
                        }
                    });

                    // Scroll xuống cuối
                    area.scrollTop = area.scrollHeight;
                });
        }

        // 4. Gửi tin nhắn
        document.getElementById('chat-form').addEventListener('submit', function(e) {
            e.preventDefault();
            const input = document.getElementById('message-input');
            const message = input.value.trim();
            const sessionId = document.getElementById('current-session-id').value;
            const userId = document.getElementById('current-user-id').value;

            if (!message) return;

            const formData = new FormData();
            formData.append('session_id', sessionId);
            formData.append('user_id', userId);
            formData.append('message', message);

            fetch('index.php?page=api-admin-send-message', {
                    method: 'POST',
                    body: formData
                })
                .then(res => res.json())
                .then(data => {
                    if (data.status === 'success') {
                        input.value = ''; // Xóa ô nhập
                        loadMessages(); // Tải lại chat
                        loadConversations(); // Cập nhật sidebar
                    }
                });
        });

        // Tự động cập nhật (Polling)
        setInterval(loadConversations, 3000); // 3s update danh sách bên trái
        setInterval(loadMessages, 3000); // 3s update tin nhắn bên phải

        // Chạy lần đầu
        loadConversations();
    </script>
</body>

</html>