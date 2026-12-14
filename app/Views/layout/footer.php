<footer class="bg-surface-light dark:bg-surface-dark border-t border-gray-200 dark:border-[#28392f] pt-16 pb-8">
    <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 mb-12">
            <div>
                <a class="flex items-center gap-2 mb-6" href="#">
                    <div class="size-8 flex items-center justify-center bg-primary rounded-full text-background-dark">
                        <i class="fa-solid fa-book-open text-sm"></i>
                    </div>
                    <span class="text-lg font-bold">Nhà Sách Online</span>
                </a>
                <p class="text-sm text-gray-500 dark:text-[#9db9a8] mb-6">
                    Nơi lan tỏa tri thức và văn hóa đọc đến mọi miền đất nước. Cam kết sách thật 100%.
                </p>
                <div class="flex gap-4">
                    <!-- Chỉ là biểu tượng, chưa liên kết tới trang mạng xã hội nào -->
                    <span class="text-gray-400 cursor-default" title="Facebook"><i class="fa-brands fa-facebook text-xl"></i></span>
                    <span class="text-gray-400 cursor-default" title="TikTok"><i class="fa-brands fa-tiktok text-xl"></i></span>
                    <span class="text-gray-400 cursor-default" title="YouTube"><i class="fa-brands fa-youtube text-xl"></i></span>
                </div>
            </div>
            <div>
                <h4 class="font-bold mb-6 text-white">Về Chúng Tôi</h4>
                <ul class="space-y-4 text-sm text-gray-500 dark:text-[#9db9a8]">
                    <li><a class="hover:text-primary transition-colors" href="#">Giới thiệu</a></li>
                    <li><a class="hover:text-primary transition-colors" href="#">Hệ thống nhà sách</a></li>
                    <li><a class="hover:text-primary transition-colors" href="#">Tuyển dụng</a></li>
                    <li><a class="hover:text-primary transition-colors" href="#">Chính sách bảo mật</a></li>
                </ul>
            </div>
            <div>
                <h4 class="font-bold mb-6 text-white">Hỗ Trợ Khách Hàng</h4>
                <ul class="space-y-4 text-sm text-gray-500 dark:text-[#9db9a8]">
                    <li><a class="hover:text-primary transition-colors" href="#">Hướng dẫn mua hàng</a></li>
                    <li><a class="hover:text-primary transition-colors" href="#">Phương thức thanh toán</a></li>
                    <li><a class="hover:text-primary transition-colors" href="#">Chính sách vận chuyển</a></li>
                    <li><a class="hover:text-primary transition-colors" href="#">Chính sách đổi trả</a></li>
                </ul>
            </div>
            <div>
                <h4 class="font-bold mb-6 text-white">Liên Hệ</h4>
                <ul class="space-y-4 text-sm text-gray-500 dark:text-[#9db9a8]">
                    <li class="flex items-center gap-2">
                        <i class="fa-solid fa-location-dot text-primary text-lg w-6"></i>
                        Thành phố Quy Nhơn, Việt Nam
                    </li>
                    <li class="flex items-center gap-2">
                        <i class="fa-solid fa-envelope text-primary text-lg w-6"></i>
                        <a class="hover:text-primary transition-colors" href="mailto:hathibao2006@gmail.com">hathibao2006<wbr>@gmail.com</a>
                    </li>
                    <li class="flex items-center gap-2">
                        <i class="fa-solid fa-phone text-primary text-lg w-6"></i>
                        <a class="hover:text-primary transition-colors" href="tel:0355608016">0355 608 016</a>
                    </li>
                </ul>
            </div>
        </div>

        <?php
        // ===== THÔNG TIN NHÓM THỰC HIỆN ĐỀ TÀI =====
        $projectInfo = [
            'group'      => 'Nhóm 4',
            'subject'    => 'Thương mại điện tử',
            'instructor' => 'TS. Vũ Thị Nữ',
            'members'    => [
                ['name' => 'Hà Thị Bảo', 'leader' => true],
                ['name' => 'Võ Thị Ngọc Bích'],
                ['name' => 'Nguyễn Vũ Hùng'],
                ['name' => 'Đào Duy Thùy Hương'],
                ['name' => 'Phạm Thị Mỹ Lệ'],
                ['name' => 'Lê Thị Bích Ly'],
                ['name' => 'Phạm Hải Phong'],
                ['name' => 'Trần Đoàn Thục Quyên'],
                ['name' => 'La Thanh Thảo'],
                ['name' => 'Nguyễn Minh Thư'],
                ['name' => 'Võ Thị Ánh Vy'],
            ],
        ];
        ?>
        <div class="mb-12 rounded-2xl border border-gray-200 dark:border-[#28392f] bg-white/50 dark:bg-[#102217]/60 p-6 md:p-8">
            <div class="flex flex-col lg:flex-row gap-8">
                <!-- Môn học & giảng viên -->
                <div class="lg:w-1/3 lg:border-r border-gray-200 dark:border-[#28392f] lg:pr-8">
                    <div class="flex items-center gap-3 mb-5">
                        <div class="size-10 rounded-full bg-primary/15 text-primary flex items-center justify-center">
                            <i class="fa-solid fa-people-group"></i>
                        </div>
                        <div>
                            <p class="text-xs uppercase tracking-wider text-gray-500 dark:text-[#9db9a8]">Đề tài thực hiện bởi</p>
                            <h4 class="font-bold text-lg text-white"><?= e($projectInfo['group']) ?></h4>
                        </div>
                    </div>
                    <ul class="space-y-4 text-sm text-gray-500 dark:text-[#9db9a8]">
                        <li class="flex items-start gap-2">
                            <i class="fa-solid fa-book text-primary text-base w-6 mt-0.5"></i>
                            <span>Môn học<br><strong class="text-white font-semibold"><?= e($projectInfo['subject']) ?></strong></span>
                        </li>
                        <li class="flex items-start gap-2">
                            <i class="fa-solid fa-chalkboard-user text-primary text-base w-6 mt-0.5"></i>
                            <span>Giảng viên hướng dẫn<br><strong class="text-white font-semibold"><?= e($projectInfo['instructor']) ?></strong></span>
                        </li>
                    </ul>
                </div>

                <!-- Danh sách thành viên -->
                <div class="lg:w-2/3">
                    <h4 class="font-bold mb-4 text-white">
                        Thành viên nhóm
                        <span class="ml-2 text-xs font-medium text-primary bg-primary/10 px-2 py-0.5 rounded-full"><?= count($projectInfo['members']) ?> người</span>
                    </h4>
                    <ol class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-x-6 gap-y-2.5 text-sm text-gray-500 dark:text-[#9db9a8]">
                        <?php foreach ($projectInfo['members'] as $i => $member): ?>
                            <li class="flex items-center gap-3">
                                <span class="size-6 shrink-0 rounded-full text-[11px] font-bold flex items-center justify-center <?= !empty($member['leader']) ? 'bg-primary text-[#051a12]' : 'bg-white/5 border border-[#28392f] text-gray-400' ?>"><?= $i + 1 ?></span>
                                <span class="<?= !empty($member['leader']) ? 'text-white font-semibold' : '' ?>"><?= e($member['name']) ?></span>
                                <?php if (!empty($member['leader'])): ?>
                                    <span class="text-[10px] font-bold uppercase tracking-wide text-primary border border-primary/40 px-1.5 py-0.5 rounded">Nhóm trưởng</span>
                                <?php endif; ?>
                            </li>
                        <?php endforeach; ?>
                    </ol>
                </div>
            </div>
        </div>

        <div class="border-t border-gray-200 dark:border-[#28392f] pt-8 text-center text-sm text-gray-500 dark:text-[#5a6b61]">
            <p>© 2026 Nhà Sách Online. All rights reserved.</p>
        </div>
    </div>
</footer>
<div id="toast" class="fixed top-5 right-5 left-5 sm:left-auto sm:max-w-sm bg-[#1c2720] border border-primary text-white px-6 py-4 rounded-xl shadow-2xl opacity-0 invisible -translate-y-3 transition-all duration-300 z-50 flex items-center gap-3">
    <i class="fa-solid fa-circle-check text-primary text-xl"></i>
    <div>
        <h4 class="font-bold text-sm">Thành công!</h4>
        <p class="text-xs text-gray-400">Đã thêm sản phẩm vào giỏ hàng.</p>
    </div>
</div>

<script>
    // Hàm xử lý thêm vào giỏ hàng bằng Ajax
    function addToCartAjax(event) {
        event.preventDefault(); // Ngăn form submit chuyển trang

        const form = event.target.closest('form');
        const formData = new FormData(form);

        fetch('index.php?page=cart-add-ajax', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.status) {
                    // 1. Cập nhật số lượng trên Header
                    const cartCountEl = document.getElementById('cart-count');
                    if (cartCountEl) {
                        cartCountEl.innerText = data.total_items;

                        // Hiệu ứng nảy số
                        cartCountEl.classList.add('scale-150');
                        setTimeout(() => cartCountEl.classList.remove('scale-150'), 200);
                    }

                    // 2. Hiện thông báo Toast
                    const toast = document.getElementById('toast');
                    toast.classList.remove('opacity-0', 'invisible', '-translate-y-3');
                    setTimeout(() => {
                        toast.classList.add('opacity-0', 'invisible', '-translate-y-3');
                    }, 3000);
                } else {
                    alert(data.message);
                }
            })
            .catch(error => console.error('Error:', error));
    }
</script>
<button onclick="toggleChatBox()" class="fixed bottom-6 right-6 w-14 h-14 bg-[#13ec6d] rounded-full shadow-2xl flex items-center justify-center z-50 hover:scale-110 transition-transform cursor-pointer group animate-bounce">
    <i class="fa-solid fa-comments text-2xl text-[#051a12]"></i>
    <span class="absolute right-16 bg-white text-black text-xs font-bold px-2 py-1 rounded opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap">
        Chat hỗ trợ
    </span>
</button>

<div id="chat-widget" class="fixed bottom-24 right-6 w-80 md:w-96 bg-[#0b2419] border border-[#1f4234] rounded-2xl shadow-2xl z-50 hidden flex-col overflow-hidden transition-all duration-300 origin-bottom-right scale-0">

    <div class="bg-[#0f281e] p-4 border-b border-[#1f4234] flex justify-between items-center">
        <div class="flex items-center gap-2">
            <div class="relative">
                <div class="w-8 h-8 rounded-full bg-[#13ec6d] flex items-center justify-center text-[#051a12]">
                    <i class="fa-solid fa-robot"></i>
                </div>
                <span class="absolute bottom-0 right-0 w-2.5 h-2.5 bg-green-500 border-2 border-[#0f281e] rounded-full"></span>
            </div>
            <div>
                <h3 class="font-bold text-white text-sm">Trợ lý ảo & Hỗ trợ</h3>
                <p class="text-[10px] text-gray-400">Luôn sẵn sàng 24/7</p>
            </div>
        </div>
        <button onclick="toggleChatBox()" class="text-gray-400 hover:text-white"><i class="fa-solid fa-xmark"></i></button>
    </div>

    <div class="flex border-b border-[#1f4234] text-xs font-bold text-center">
        <button onclick="switchChatTab('ai')" id="tab-ai" class="flex-1 py-3 bg-[#143326] text-[#13ec6d] border-b-2 border-[#13ec6d]">
            <i class="fa-solid fa-sparkles mr-1"></i> Tìm sách (AI)
        </button>
        <button onclick="switchChatTab('admin')" id="tab-admin" class="flex-1 py-3 text-gray-400 hover:text-white hover:bg-[#143326]">
            <i class="fa-solid fa-headset mr-1"></i> Gặp Admin
        </button>
    </div>

    <div id="chat-content" class="flex-1 h-80 overflow-y-auto p-4 space-y-3 custom-scrollbar bg-[#051a12]">
        <div class="flex gap-2 items-start">
            <div class="w-6 h-6 rounded-full bg-[#13ec6d] flex-shrink-0 flex items-center justify-center text-[10px] text-[#051a12] font-bold">AI</div>
            <div class="bg-[#143326] text-gray-200 text-sm p-3 rounded-2xl rounded-tl-none border border-[#1f4234]">
                Xin chào! 👋 Mình có thể giúp bạn tìm sách theo thể loại, tên sách hoặc trả lời câu hỏi cơ bản.
            </div>
        </div>
    </div>

    <div class="p-3 bg-[#0f281e] border-t border-[#1f4234]">
        <form id="chat-form" onsubmit="sendMessage(event)" class="relative">
            <input type="text" id="chat-input" placeholder="Nhập tin nhắn..." autocomplete="off"
                class="w-full bg-[#051a12] border border-[#1f4234] text-white text-sm rounded-full pl-4 pr-10 py-2.5 focus:border-[#13ec6d] focus:ring-1 focus:ring-[#13ec6d]">
            <button type="submit" class="absolute right-2 top-1.5 w-7 h-7 bg-[#13ec6d] text-[#051a12] rounded-full flex items-center justify-center hover:scale-110 transition-transform">
                <i class="fa-solid fa-paper-plane text-xs"></i>
            </button>
        </form>
    </div>
</div>

<script>
    // Escape dữ liệu trước khi chèn vào HTML (chống XSS)
    function escHtml(s) {
        return String(s ?? '').replace(/[&<>"'`]/g, c => ({
            '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;', '`': '&#96;'
        }[c]));
    }

    let currentTab = 'ai';
    let chatInterval = null; // Biến để lưu vòng lặp kiểm tra tin nhắn

    // 1. Ẩn/Hiện Chat
    function toggleChatBox() {
        const box = document.getElementById('chat-widget');
        const isHidden = box.classList.contains('hidden');

        if (isHidden) {
            box.classList.remove('hidden');
            setTimeout(() => box.classList.remove('scale-0'), 10);
            document.getElementById('chat-input').focus();

            // Nếu đang ở tab Admin -> Bắt đầu tải tin nhắn
            if (currentTab === 'admin') {
                startPolling();
            }
        } else {
            box.classList.add('scale-0');
            setTimeout(() => box.classList.add('hidden'), 300);
            stopPolling(); // Đóng chat thì dừng tải để đỡ lag
        }
    }

    // 2. Chuyển Tab
    function switchChatTab(tab) {
        currentTab = tab;
        const btnAI = document.getElementById('tab-ai');
        const btnAdmin = document.getElementById('tab-admin');
        const content = document.getElementById('chat-content');

        // Reset style
        btnAI.className = tab === 'ai' ? "flex-1 py-3 bg-[#143326] text-[#13ec6d] border-b-2 border-[#13ec6d]" : "flex-1 py-3 text-gray-400 hover:text-white hover:bg-[#143326]";
        btnAdmin.className = tab === 'admin' ? "flex-1 py-3 bg-[#143326] text-[#13ec6d] border-b-2 border-[#13ec6d]" : "flex-1 py-3 text-gray-400 hover:text-white hover:bg-[#143326]";

        // Xóa nội dung cũ
        content.innerHTML = '';

        if (tab === 'ai') {
            stopPolling();
            addSystemMessage("AI: Bạn cần tìm sách gì? (VD: Sách lập trình...)");
        } else {
            addSystemMessage("Admin: Hệ thống đã kết nối. Admin sẽ trả lời tại đây.");
            loadChatHistory(); // Tải lịch sử ngay lập tức
            startPolling(); // Bắt đầu tự động cập nhật
        }
    }

    // 3. Hàm tự động cập nhật (Polling)
    function startPolling() {
        if (chatInterval) clearInterval(chatInterval);
        chatInterval = setInterval(loadChatHistory, 3000); // 3 giây gọi 1 lần
    }

    function stopPolling() {
        if (chatInterval) clearInterval(chatInterval);
    }

    // 4. Tải lịch sử chat từ Server
    function loadChatHistory() {
        const formData = new FormData();
        formData.append('action', 'get_history');

        fetch('index.php?page=api-chat', {
                method: 'POST',
                body: formData
            })
            .then(res => {
                // Kiểm tra xem server có trả về lỗi không
                if (!res.ok) throw new Error("Lỗi Server");
                return res.json();
            })
            .then(data => {
                if (data.status === 'success') {
                    const content = document.getElementById('chat-content');

                    // --- LOGIC MỚI: Chỉ cập nhật nếu có tin nhắn mới ---
                    // (Để tránh bị nháy màn hình)
                    const currentMsgCount = content.querySelectorAll('.chat-msg-item').length;
                    // Cộng thêm 1 vì có tin nhắn chào mừng mặc định
                    if (data.messages.length + 1 === currentMsgCount) return;

                    // Nếu số lượng khác nhau -> Vẽ lại
                    content.innerHTML = '';

                    // Thêm tin nhắn chào mặc định
                    addSystemMessage("Admin: Hệ thống đã kết nối. Admin sẽ trả lời tại đây.");

                    data.messages.forEach(msg => {
                        // SỬA: Chỉ hiển thị nếu tin nhắn của khách KHÔNG RỖNG
                        if (msg.message && msg.message.trim() !== '') {
                            addUserMessage(msg.message);
                        }

                        // Hiển thị câu trả lời của Admin
                        if (msg.reply && msg.status === 'replied') {
                            addAdminMessage(msg.reply);
                        }
                    });

                    // Tự động cuộn xuống cuối
                    scrollToBottom();
                }
            })
            .catch(err => console.error("Lỗi tải chat:", err));
    }
    // 5. Gửi tin nhắn
    function sendMessage(e) {
        e.preventDefault();
        const input = document.getElementById('chat-input');
        const message = input.value.trim();
        if (!message) return;

        input.value = ''; // Xóa ô nhập ngay cho mượt

        if (currentTab === 'ai') {
            addUserMessage(message);
            // ... (Logic AI cũ giữ nguyên) ...
            const formData = new FormData();
            formData.append('message', message);
            formData.append('action', 'ai_chat');
            fetch('index.php?page=api-chat', {
                    method: 'POST',
                    body: formData
                })
                .then(res => res.json())
                .then(data => {
                    addSystemMessage(data.reply);
                    // Logic hiển thị sách (nếu có)
                    if (data.books && data.books.length > 0) {
                        let booksHtml = '<div class="flex gap-2 overflow-x-auto pb-2 custom-scrollbar">';
                        data.books.forEach(book => {
                            booksHtml += `
                            <a href="index.php?page=product-detail&id=${encodeURIComponent(book.id)}" class="min-w-[100px] bg-[#143326] rounded p-2 border border-[#1f4234] hover:border-[#13ec6d] transition-colors block">
                                <img src="${escHtml(book.image)}" class="w-full h-32 object-cover rounded mb-2">
                                <p class="text-[10px] font-bold text-white truncate">${escHtml(book.title)}</p>
                                <p class="text-[10px] text-[#13ec6d]">${new Intl.NumberFormat('vi-VN').format(book.price)}đ</p>
                            </a>`;
                        });
                        booksHtml += '</div>';
                        const div = document.createElement('div');
                        div.className = "pl-8";
                        div.innerHTML = booksHtml;
                        document.getElementById('chat-content').appendChild(div);
                        scrollToBottom();
                    }
                });

        } else {
            // Logic gửi cho Admin
            // Không cần addUserMessage ở đây vì hàm loadChatHistory sẽ tự tải lại tin nhắn vừa gửi từ DB
            const formData = new FormData();
            formData.append('message', message);
            formData.append('action', 'admin_chat');
            fetch('index.php?page=api-chat', {
                    method: 'POST',
                    body: formData
                })
                .then(() => loadChatHistory()); // Gửi xong thì tải lại ngay
        }
    }

    // --- UI HELPERS ---
    function addUserMessage(msg) {
        const div = document.createElement('div');
        div.className = "flex justify-end chat-msg-item"; // Thêm class chat-msg-item
        div.innerHTML = `<div class="bg-[#13ec6d] text-[#051a12] text-sm px-3 py-2 rounded-2xl rounded-tr-none font-medium max-w-[80%] shadow-sm">${escHtml(msg)}</div>`;
        document.getElementById('chat-content').appendChild(div);
    }

    function addSystemMessage(msg) {
        const div = document.createElement('div');
        div.className = "flex gap-2 items-start chat-msg-item"; // Thêm class chat-msg-item
        div.innerHTML = `
            <div class="w-6 h-6 rounded-full bg-gray-700 flex-shrink-0 flex items-center justify-center text-[10px] text-white"><i class="fa-solid fa-robot"></i></div>
            <div class="bg-[#143326] text-gray-200 text-sm px-3 py-2 rounded-2xl rounded-tl-none border border-[#1f4234] max-w-[85%]">${msg}</div>`;
        document.getElementById('chat-content').appendChild(div);
    }

    function addAdminMessage(msg) {
        const div = document.createElement('div');
        div.className = "flex gap-2 items-start chat-msg-item"; // Thêm class chat-msg-item
        div.innerHTML = `
            <div class="w-6 h-6 rounded-full bg-blue-600 flex-shrink-0 flex items-center justify-center text-[10px] text-white"><i class="fa-solid fa-headset"></i></div>
            <div class="bg-[#0f281e] text-white text-sm px-3 py-2 rounded-2xl rounded-tl-none border border-blue-500/30 max-w-[85%] shadow-[0_0_10px_rgba(59,130,246,0.2)]">
                ${escHtml(msg)}
            </div>`;
        document.getElementById('chat-content').appendChild(div);
    }

    function scrollToBottom() {
        const chatContent = document.getElementById('chat-content');
        chatContent.scrollTop = chatContent.scrollHeight;
    }
</script>
</body>

</html>