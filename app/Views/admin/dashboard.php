<!DOCTYPE html>
<html class="dark" lang="vi">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Dashboard - BookStoreVN Admin</title>
    <link href="https://fonts.googleapis.com" rel="preconnect" />
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect" />
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />

    <script src="https://cdn.tailwindcss.com?plugins=forms"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary": "#13ec6d",
                        "bg-dark": "#051a12",
                        "card-dark": "#0b2419",
                        "hover-dark": "#143326",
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

    <?php require_once __DIR__ . '/layout/sidebar.php'; ?>

    <div class="flex-1 min-w-0 flex flex-col h-screen overflow-hidden">

        <?php require_once __DIR__ . '/layout/header.php'; ?>

        <main class="flex-1 overflow-y-auto p-4 md:p-8 custom-scrollbar">

            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
                <div>
                    <h1 class="text-3xl font-bold flex items-center gap-2">Xin chào, Admin! <span class="text-2xl">👋</span></h1>
                    <p class="text-gray-400 text-sm mt-1">Đây là báo cáo hoạt động kinh doanh ngày hôm nay.</p>
                </div>
                <div class="flex gap-3">
                    <a href="index.php?page=admin-dashboard-export"
                        class="px-5 py-2.5 bg-[#143326] border border-[#1f4234] text-white rounded-lg text-sm font-bold hover:bg-white/5 transition-colors flex items-center gap-2">
                        <i class="fa-solid fa-cloud-arrow-down"></i> Xuất báo cáo
                    </a>

                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <?php foreach ($stats as $key => $stat): ?>
                    <div class="bg-card-dark p-6 rounded-2xl border border-[#1f4234] relative overflow-hidden group">
                        <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-20 transition-opacity">
                            <i class="<?= e($stat['icon']) ?> text-6xl text-primary"></i>
                        </div>
                        <div class="flex items-center gap-3 mb-4">
                            <div class="size-10 rounded-lg bg-[#143326] text-primary flex items-center justify-center">
                                <i class="<?= e($stat['icon']) ?>"></i>
                            </div>
                            <span class="text-gray-400 text-sm font-medium"><?= e($stat['label']) ?></span>
                        </div>
                        <h3 class="text-3xl font-bold mb-2"><?= e($stat['value']) ?></h3>
                        <p class="text-xs text-primary font-bold flex items-center gap-1">
                            <i class="fa-solid fa-arrow-trend-up"></i> <?= e($stat['trend']) ?> <span class="text-gray-500 font-normal">so với hôm qua</span>
                        </p>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="bg-card-dark p-6 rounded-2xl border border-[#1f4234] mb-8">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h2 class="text-lg font-bold">Doanh thu 30 ngày qua</h2>
                        <p class="text-xs text-gray-400 flex items-center gap-1 mt-1">Tổng: 4.5 Tỷ VNĐ <span class="text-primary bg-primary/10 px-1.5 rounded text-[10px] font-bold"><i class="fa-solid fa-arrow-up"></i> 15%</span></p>
                    </div>
                    <select class="bg-[#143326] border border-[#1f4234] text-xs rounded-lg px-3 py-1.5 text-gray-300 focus:ring-0">
                        <option>30 ngày qua</option>
                        <option>7 ngày qua</option>
                    </select>
                </div>
                <div class="h-[300px] w-full">
                    <canvas id="revenueChart"></canvas>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                <div class="lg:col-span-4 bg-card-dark p-6 rounded-2xl border border-[#1f4234]">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="font-bold">Sách bán chạy</h2>
                        <a href="#" class="text-xs font-bold text-primary hover:underline">XEM TẤT CẢ</a>
                    </div>
                    <div class="space-y-5">
                        <?php foreach ($top_books as $book): ?>
                            <div class="flex items-center gap-4">
                                <img src="<?= e($book['img']) ?>" class="w-12 h-16 object-cover rounded-md shadow-sm">
                                <div class="flex-1 min-w-0">
                                    <h4 class="font-bold text-sm truncate"><?= e($book['title']) ?></h4>
                                    <p class="text-xs text-gray-500 mb-1"><?= e($book['author']) ?></p>
                                </div>
                                <div class="text-right">
                                    <span class="block font-bold text-white"><?= e($book['sold']) ?></span>
                                    <span class="text-[10px] text-gray-500">đã bán</span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="lg:col-span-8 bg-card-dark p-6 rounded-2xl border border-[#1f4234]">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="font-bold">Đơn hàng gần đây</h2>
                        <a href="#" class="text-xs font-bold text-primary hover:underline">XEM TẤT CẢ</a>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[600px] text-sm text-left">
                            <thead class="text-xs text-gray-500 uppercase font-bold border-b border-[#1f4234]">
                                <tr>
                                    <th class="pb-3 pl-2">Mã ĐH</th>
                                    <th class="pb-3">Khách hàng</th>
                                    <th class="pb-3">Sách</th>
                                    <th class="pb-3">Tổng tiền</th>
                                    <th class="pb-3 text-right pr-2">Trạng thái</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#1f4234]">
                                <?php foreach ($recent_orders as $order): ?>
                                    <tr class="group hover:bg-[#143326] transition-colors">
                                        <td class="py-4 pl-2 font-bold text-white"><?= e($order['id']) ?></td>
                                        <td class="py-4 text-gray-300"><?= e($order['customer']) ?></td>
                                        <td class="py-4 text-gray-400"><?= e($order['product']) ?></td>
                                        <td class="py-4 font-bold text-white"><?= e($order['total']) ?></td>
                                        <td class="py-4 text-right pr-2">
                                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold <?= e($order['status_color']) ?>">
                                                <?= e($order['status']) ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </main>
    </div>

    <script>
        const ctx = document.getElementById('revenueChart').getContext('2d');
        const gradient = ctx.createLinearGradient(0, 0, 0, 300);
        gradient.addColorStop(0, 'rgba(19, 236, 109, 0.2)');
        gradient.addColorStop(1, 'rgba(19, 236, 109, 0)');

        // NHẬN DỮ LIỆU TỪ PHP (Sử dụng json_encode)
        const labels = <?= json_encode($chartLabels) ?>;
        const data = <?= json_encode($chartData) ?>;

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels, // Dùng biến labels từ PHP
                datasets: [{
                    label: 'Doanh thu (Triệu VNĐ)',
                    data: data, // Dùng biến data từ PHP
                    borderColor: '#13ec6d',
                    backgroundColor: gradient,
                    borderWidth: 2,
                    pointBackgroundColor: '#051a12',
                    pointBorderColor: '#13ec6d',
                    pointBorderWidth: 2,
                    pointRadius: 4,
                    pointHoverRadius: 6,
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return context.parsed.y + ' Triệu VNĐ';
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        grid: {
                            color: '#1f4234',
                            drawBorder: false
                        },
                        ticks: {
                            color: '#9ca3af',
                            fontFamily: 'Be Vietnam Pro'
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            color: '#9ca3af',
                            fontFamily: 'Be Vietnam Pro'
                        }
                    }
                }
            }
        });
    </script>

    <style>
        .custom-scrollbar::-webkit-scrollbar {
            width: 5px;
        }

        .custom-scrollbar::-webkit-scrollbar-track {
            background: transparent;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb {
            background-color: #1f4234;
            border-radius: 20px;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background-color: #13ec6d;
        }
    </style>
</body>

</html>