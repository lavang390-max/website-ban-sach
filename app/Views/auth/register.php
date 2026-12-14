<!DOCTYPE html>
<html class="dark" lang="vi">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Đăng ký - Nhà Sách Online</title>
    <link href="https://fonts.googleapis.com" rel="preconnect" />
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect" />
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@300;400;500;600;700;800&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />

    <script src="https://cdn.tailwindcss.com?plugins=forms"></script>
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary": "#00dd80",
                        "bg-deep": "#051a12",
                        "card-bg": "#0b2419",
                        "input-bg": "#143326",
                        "border-color": "#1f4234",
                    },
                    fontFamily: {
                        "display": ["Be Vietnam Pro", "sans-serif"]
                    },
                },
            },
        }
    </script>
</head>

<body class="bg-bg-deep text-white font-display h-screen w-screen flex items-center justify-center overflow-hidden relative">

    <div class="absolute inset-0 pointer-events-none">
        <div class="absolute top-0 left-0 w-full h-full bg-[url('https://grainy-gradients.vercel.app/noise.svg')] opacity-20"></div>
        <div class="absolute top-[-10%] right-[-5%] w-[500px] h-[500px] bg-primary/5 rounded-full blur-[100px]"></div>
        <div class="absolute bottom-[-10%] left-[-5%] w-[500px] h-[500px] bg-blue-500/5 rounded-full blur-[100px]"></div>
    </div>

    <div class="w-full max-w-[950px] h-auto max-h-[85vh] bg-card-bg border border-border-color rounded-[2rem] shadow-[0_30px_60px_-15px_rgba(0,0,0,0.8)] relative z-10 flex overflow-hidden animate-[fadeIn_0.4s_cubic-bezier(0.16,1,0.3,1)]">

        <a href="index.php" class="absolute top-5 right-5 z-20 size-8 rounded-full bg-black/20 hover:bg-black/40 flex items-center justify-center text-gray-400 hover:text-white transition-all backdrop-blur-sm cursor-pointer" title="Đóng">
            <i class="fa-solid fa-xmark"></i>
        </a>

        <div class="hidden md:flex w-5/12 bg-[#082015] p-8 flex-col justify-between relative border-r border-border-color">
            <div class="relative z-10 space-y-6">
                <div class="flex items-center gap-2 text-primary">
                    <i class="fa-solid fa-book-open text-xl"></i>
                    <span class="font-bold text-base text-white">BookStoreVN</span>
                </div>
                <div class="space-y-3">
                    <h1 class="text-2xl font-extrabold leading-tight">
                        Khám phá tri thức <br>
                        <span class="text-primary">không giới hạn</span>
                    </h1>
                    <p class="text-gray-400 text-xs leading-relaxed">
                        Tham gia cộng đồng ngay hôm nay để nhận ưu đãi đặc biệt và cập nhật những tựa sách mới nhất.
                    </p>
                </div>
                <ul class="space-y-3">
                    <li class="flex items-center gap-3">
                        <div class="size-5 rounded-full bg-primary/20 text-primary flex items-center justify-center shrink-0"><i class="fa-solid fa-check text-[10px]"></i></div>
                        <span class="text-xs font-medium text-gray-300">Freeship đơn từ 200K</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <div class="size-5 rounded-full bg-primary/20 text-primary flex items-center justify-center shrink-0"><i class="fa-solid fa-check text-[10px]"></i></div>
                        <span class="text-xs font-medium text-gray-300">Tích điểm đổi quà</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <div class="size-5 rounded-full bg-primary/20 text-primary flex items-center justify-center shrink-0"><i class="fa-solid fa-check text-[10px]"></i></div>
                        <span class="text-xs font-medium text-gray-300">Đọc thử miễn phí</span>
                    </li>
                </ul>
            </div>
            <div class="mt-4 relative h-32 rounded-xl overflow-hidden border border-border-color group opacity-80">
                <img src="https://images.unsplash.com/photo-1519681393784-d120267933ba?q=80&w=600" class="w-full h-full object-cover opacity-60">
                <div class="absolute inset-0 bg-gradient-to-t from-[#082015] to-transparent"></div>
            </div>
        </div>

        <div class="w-full md:w-7/12 p-8 bg-card-bg flex flex-col justify-center overflow-y-auto custom-scrollbar">
            <div class="max-w-md mx-auto w-full">
                <h2 class="text-xl font-bold mb-1 text-white">Tạo tài khoản</h2>
                <p class="text-gray-400 text-xs mb-5">Nhập thông tin bên dưới để bắt đầu.</p>

                <?php if (!empty($error)): ?>
                    <div class="bg-red-500/10 border border-red-500/20 text-red-500 p-3 rounded-xl mb-5 text-xs text-center font-bold flex items-center justify-center gap-2">
                        <i class="fa-solid fa-circle-exclamation"></i> <?= e($error) ?>
                    </div>
                <?php endif; ?>
                <form action="" method="POST" class="space-y-3">

                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-gray-400 uppercase ml-1">Họ và tên</label>
                        <div class="relative group">
                            <i class="fa-regular fa-user absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-500 text-xs"></i>
                            <input type="text" name="name" required placeholder="Nhập họ tên" value="<?= isset($_POST['name']) ? htmlspecialchars($_POST['name']) : '' ?>"
                                class="w-full bg-input-bg border border-border-color rounded-lg pl-9 pr-4 py-2.5 text-white placeholder-gray-600 focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-all text-sm">
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div class="space-y-1">
                            <label class="text-[10px] font-bold text-gray-400 uppercase ml-1">Email</label>
                            <div class="relative group">
                                <i class="fa-regular fa-envelope absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-500 text-xs"></i>
                                <input type="email" name="email" required placeholder="vidu@mail.com" value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>"
                                    class="w-full bg-input-bg border border-border-color rounded-lg pl-9 pr-3 py-2.5 text-white placeholder-gray-600 focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-all text-sm">
                            </div>
                        </div>
                        <div class="space-y-1">
                            <label class="text-[10px] font-bold text-gray-400 uppercase ml-1">SĐT</label>
                            <div class="relative group">
                                <i class="fa-solid fa-phone absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-500 text-xs"></i>
                                <input type="text" name="phone" placeholder="09xxx"
                                    class="w-full bg-input-bg border border-border-color rounded-lg pl-9 pr-3 py-2.5 text-white placeholder-gray-600 focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-all text-sm">
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div class="space-y-1">
                            <label class="text-[10px] font-bold text-gray-400 uppercase ml-1">Mật khẩu</label>
                            <div class="relative group">
                                <i class="fa-solid fa-lock absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-500 text-xs"></i>
                                <input type="password" name="password" id="password" required placeholder="••••••"
                                    class="w-full bg-input-bg border border-border-color rounded-lg pl-9 pr-8 py-2.5 text-white placeholder-gray-600 focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-all text-sm">
                                <button type="button" onclick="togglePassword('password', 'icon-pass')" class="absolute right-2.5 top-1/2 -translate-y-1/2 text-gray-500 hover:text-white transition-colors p-1">
                                    <i id="icon-pass" class="fa-regular fa-eye-slash text-xs"></i>
                                </button>
                            </div>
                        </div>
                        <div class="space-y-1">
                            <label class="text-[10px] font-bold text-gray-400 uppercase ml-1">Nhập lại</label>
                            <div class="relative group">
                                <i class="fa-solid fa-check-double absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-500 text-xs"></i>
                                <input type="password" name="confirm_password" id="repassword" required placeholder="••••••"
                                    class="w-full bg-input-bg border border-border-color rounded-lg pl-9 pr-8 py-2.5 text-white placeholder-gray-600 focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-all text-sm">
                                <button type="button" onclick="togglePassword('repassword', 'icon-repass')" class="absolute right-2.5 top-1/2 -translate-y-1/2 text-gray-500 hover:text-white transition-colors p-1">
                                    <i id="icon-repass" class="fa-regular fa-eye-slash text-xs"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="w-full bg-primary text-[#051a12] font-bold py-3 rounded-xl hover:bg-white hover:scale-[1.01] transition-all shadow-lg shadow-primary/20 mt-2 flex items-center justify-center gap-2 text-sm">
                        Đăng ký ngay <i class="fa-solid fa-arrow-right text-xs"></i>
                    </button>
                </form>

                <p class="text-xs text-gray-400 text-center mt-5">
                    Đã có tài khoản? <a href="index.php?page=login" class="text-white font-bold hover:text-primary transition-colors ml-1">Đăng nhập</a>
                </p>
            </div>
        </div>
    </div>

    <script>
        function togglePassword(inputId, iconId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(iconId);

            if (input.type === "password") {
                input.type = "text";
                icon.classList.remove("fa-eye-slash");
                icon.classList.add("fa-eye");
                icon.parentElement.classList.add("text-primary");
            } else {
                input.type = "password";
                icon.classList.remove("fa-eye");
                icon.classList.add("fa-eye-slash");
                icon.parentElement.classList.remove("text-primary");
            }
        }
    </script>

    <style>
        /* Tùy chỉnh thanh cuộn cho đẹp */
        .custom-scrollbar::-webkit-scrollbar {
            width: 4px;
        }

        .custom-scrollbar::-webkit-scrollbar-track {
            background: transparent;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb {
            background-color: #1f4234;
            border-radius: 20px;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: scale(0.98);
            }

            to {
                opacity: 1;
                transform: scale(1);
            }
        }
    </style>
</body>

</html>