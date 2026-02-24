<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
include 'db_config.php';

$q_res = $conn->query("SELECT SUM(availability_status) as total_qty FROM tbl_products");
$q_row = $q_res->fetch_assoc();
$total_quantity_in_hand = $q_row['total_qty'] ?? 0;

$c_res = $conn->query("SELECT COUNT(*) as total_cats FROM tbl_category");
$c_row = $c_res->fetch_assoc();
$total_categories = $c_row['total_cats'] ?? 0;

$p_res = $conn->query("SELECT COUNT(*) as total_prods FROM tbl_products");
$p_row = $p_res->fetch_assoc();
$total_products = $p_row['total_prods'] ?? 0;

$s_res = $conn->query("SELECT SUM(total_amount) as total_rev FROM tbl_sales");
$s_row = $s_res->fetch_assoc();
$total_revenue = $s_row['total_rev'] ?? 0;

$sr_res = $conn->query("SELECT COUNT(*) as total_sales FROM tbl_sales");
$sr_row = $sr_res->fetch_assoc();
$total_sales_count = $sr_row['total_sales'] ?? 0;

$user_display_name = isset($_SESSION['user_name']) ? $_SESSION['user_name'] : "Guest";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard | IMS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body class="bg-gray-50 flex h-screen overflow-hidden">

    <?php include 'includes/sidebar.php'; ?>

    <div class="flex-1 flex flex-col overflow-y-auto">
        <?php include 'includes/navbar.php'; ?>

        <main class="p-8 space-y-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="bg-white p-6 rounded-[32px] border border-gray-50 shadow-sm">
                    <h3 class="text-sm font-bold text-gray-500 mb-4 uppercase tracking-wider">Item Summary</h3>
                    <div class="flex items-center justify-between">
                        <div class="text-center w-1/2 border-r border-gray-100">
                            <div class="w-10 h-10 bg-orange-50 text-orange-400 rounded-xl flex items-center justify-center mx-auto mb-2">
                                <i class="fa-solid fa-box-open"></i>
                            </div>
                            <p class="text-xl font-black text-gray-900"><?= number_format($total_quantity_in_hand) ?></p>
                            <p class="text-[10px] text-gray-400 font-bold">Quantity In Hand</p>
                        </div>
                        <div class="text-center w-1/2">
                            <div class="w-10 h-10 bg-purple-50 text-purple-400 rounded-xl flex items-center justify-center mx-auto mb-2">
                                <i class="fa-solid fa-truck-ramp-box"></i>
                            </div>
                            <p class="text-xl font-black text-gray-900"><?= $total_sales_count ?></p>
                            <p class="text-[10px] text-gray-400 font-bold">Total Sales</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-[32px] border border-gray-50 shadow-sm">
                    <h3 class="text-sm font-bold text-gray-500 mb-4 uppercase tracking-wider">Product Summary</h3>
                    <div class="flex items-center justify-between">
                        <div class="text-center w-1/2 border-r border-gray-100">
                            <div class="w-10 h-10 bg-blue-50 text-blue-400 rounded-xl flex items-center justify-center mx-auto mb-2">
                                <i class="fa-solid fa-users-gear"></i>
                            </div>
                            <p class="text-xl font-black text-gray-900">Active</p>
                            <p class="text-[10px] text-gray-400 font-bold">Inventory Status</p>
                        </div>
                        <div class="text-center w-1/2">
                            <div class="w-10 h-10 bg-indigo-50 text-indigo-400 rounded-xl flex items-center justify-center mx-auto mb-2">
                                <i class="fa-solid fa-layer-group"></i>
                            </div>
                            <p class="text-xl font-black text-gray-900"><?= $total_categories ?></p>
                            <p class="text-[10px] text-gray-400 font-bold">Categories</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-[32px] border border-gray-50 shadow-sm">
                    <h3 class="text-sm font-bold text-gray-500 mb-4 uppercase tracking-wider">Total Items</h3>
                    <div class="flex items-center justify-between">
                        <div class="text-center w-1/2 border-r border-gray-100">
                            <div class="w-10 h-10 bg-cyan-50 text-cyan-400 rounded-xl flex items-center justify-center mx-auto mb-2">
                                <i class="fa-solid fa-list-check"></i>
                            </div>
                            <p class="text-xl font-black text-gray-900"><?= $total_products ?></p>
                            <p class="text-[10px] text-gray-400 font-bold">Total Products</p>
                        </div>
                        <div class="text-center w-1/2">
                            <div class="w-10 h-10 bg-violet-50 text-violet-400 rounded-xl flex items-center justify-center mx-auto mb-2">
                                <i class="fa-solid fa-clock-rotate-left"></i>
                            </div>
                            <p class="text-xl font-black text-gray-900">4</p>
                            <p class="text-[10px] text-gray-400 font-bold">Low Stock Alert</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-[32px] border border-gray-50 shadow-sm">
                    <h3 class="text-sm font-bold text-gray-500 mb-4 uppercase tracking-wider">Revenue</h3>
                    <div class="flex items-center justify-between">
                        <div class="text-center w-1/2 border-r border-gray-100">
                            <div class="w-10 h-10 bg-sky-50 text-sky-400 rounded-xl flex items-center justify-center mx-auto mb-2">
                                <i class="fa-solid fa-hand-holding-dollar"></i>
                            </div>
                            <p class="text-xl font-black text-gray-900">$<?= number_format($total_revenue, 0) ?></p>
                            <p class="text-[10px] text-gray-400 font-bold">Total Revenue</p>
                        </div>
                        <div class="text-center w-1/2">
                            <div class="w-10 h-10 bg-blue-50 text-blue-400 rounded-xl flex items-center justify-center mx-auto mb-2">
                                <i class="fa-solid fa-chart-line"></i>
                            </div>
                            <p class="text-xl font-black text-gray-900">Live</p>
                            <p class="text-[10px] text-gray-400 font-bold">Sales Track</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <div class="bg-white rounded-[32px] border border-gray-50 shadow-sm overflow-hidden">
                    <div class="p-6 flex justify-between items-center border-b border-gray-50">
                        <h2 class="text-lg font-bold text-gray-900">Recently Added</h2>
                        <a href="products.php" class="text-xs font-bold text-blue-500 hover:underline">View All</a>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead class="bg-gray-50 text-gray-400 font-bold uppercase">
                                <tr>
                                    <th class="px-6 py-4">Item Name</th>
                                    <th class="px-6 py-4">Image</th>
                                    <th class="px-6 py-4">Store</th>
                                    <th class="px-6 py-4">Amount</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-50">
                                <?php
                                $recent_items = $conn->query("SELECT * FROM tbl_products ORDER BY id DESC LIMIT 4");
                                while($item = $recent_items->fetch_assoc()):
                                ?>
                                <tr class="hover:bg-gray-50 transition-all">
                                    <td class="px-6 py-4 font-bold text-gray-700"><?= htmlspecialchars($item['title']) ?></td>
                                    <td class="px-6 py-4">
                                        <img src="uploads/<?= $item['image'] ?>" class="w-8 h-8 rounded-lg object-cover">
                                    </td>
                                    <td class="px-6 py-4 text-gray-500">Main Store</td>
                                    <td class="px-6 py-4 font-bold"><?= $item['availability_status'] ?> pcs</td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="bg-white rounded-[32px] border border-gray-50 shadow-sm overflow-hidden">
                    <div class="p-6 flex justify-between items-center border-b border-gray-50">
                        <h2 class="text-lg font-bold text-gray-900">Recent Sales</h2>
                        <a href="sales.php" class="text-xs font-bold text-blue-500 hover:underline">View All</a>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead class="bg-gray-50 text-gray-400 font-bold uppercase">
                                <tr>
                                    <th class="px-6 py-4">Sale ID</th>
                                    <th class="px-6 py-4">Total</th>
                                    <th class="px-6 py-4">Date</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-50">
                                <?php
                                $recent_sales = $conn->query("SELECT * FROM tbl_sales ORDER BY id DESC LIMIT 4");
                                if($recent_sales->num_rows > 0):
                                    while($sale = $recent_sales->fetch_assoc()):
                                ?>
                                <tr class="hover:bg-gray-50 transition-all">
                                    <td class="px-6 py-4 font-bold text-blue-500">#SALE-<?= $sale['id'] ?></td>
                                    <td class="px-6 py-4 font-black text-gray-900">$<?= number_format($sale['total_amount'], 2) ?></td>
                                    <td class="px-6 py-4 text-gray-400"><?= date('d M, Y', strtotime($sale['sale_date'])) ?></td>
                                </tr>
                                <?php endwhile; else: ?>
                                    <tr><td colspan="3" class="py-12 text-center text-gray-400 italic">No sales recorded yet.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>