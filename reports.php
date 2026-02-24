<?php
include 'db_config.php';
if (session_status() === PHP_SESSION_NONE) { session_start(); }
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }

$range = $_GET['range'] ?? 'daily';
$where_range = "";


if($range == 'daily') {
    $where_range = "DATE(s.sale_date) = CURDATE()";
    $display_title = "Daily Sales Report";
} elseif($range == 'weekly') {
    $where_range = "YEARWEEK(s.sale_date, 1) = YEARWEEK(CURDATE(), 1)";
    $display_title = "Weekly Sales Report";
} else {
    $where_range = "MONTH(s.sale_date) = MONTH(CURDATE()) AND YEAR(s.sale_date) = YEAR(CURDATE())";
    $display_title = "Monthly Sales Report";
}

$revenue_query = $conn->query("SELECT SUM(total_amount) as total FROM tbl_sales s WHERE $where_range");
$total_revenue = $revenue_query->fetch_assoc()['total'] ?? 0;


$items_sold_query = $conn->query("SELECT SUM(si.quantity) as total 
                                  FROM tbl_sale_item si 
                                  JOIN tbl_sales s ON si.sale_id = s.id 
                                  WHERE $where_range");
$total_items_sold = $items_sold_query->fetch_assoc()['total'] ?? 0;


$top_cat_query = $conn->query("SELECT c.category_name 
                               FROM tbl_sale_item si 
                               JOIN tbl_sales s ON si.sale_id = s.id 
                               JOIN tbl_products p ON si.product_id = p.id 
                               JOIN tbl_category c ON p.category_id = c.id 
                               WHERE $where_range 
                               GROUP BY c.category_name 
                               ORDER BY COUNT(*) DESC LIMIT 1");
$top_category = ($top_cat_query && $row = $top_cat_query->fetch_assoc()) ? $row['category_name'] : 'No Data';

$top_prod_query = $conn->query("SELECT p.title, SUM(si.quantity) as qty 
                                FROM tbl_sale_item si 
                                JOIN tbl_sales s ON si.sale_id = s.id 
                                JOIN tbl_products p ON si.product_id = p.id 
                                WHERE $where_range 
                                GROUP BY p.title 
                                ORDER BY qty DESC LIMIT 1");
if ($top_prod_query && $prod_row = $top_prod_query->fetch_assoc()) {
    $top_product_name = $prod_row['title'];
    $top_product_qty = $prod_row['qty'];
} else {
    $top_product_name = 'No Data';
    $top_product_qty = 0;
}

if (isset($_GET['export']) && $_GET['export'] == 'csv') {
    if (ob_get_length()) ob_end_clean(); 
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename='.$range.'_Sales_Report_' . date('Y-m-d') . '.csv');
    $output = fopen('php://output', 'w');
    fputcsv($output, array('Date', 'Item Name', 'Category', 'Qty Sold', 'Price', 'Total'));
    
    $sql = "SELECT s.sale_date, p.title, c.category_name, si.quantity, si.price, (si.quantity * si.price) as total
            FROM tbl_sale_item si
            JOIN tbl_sales s ON si.sale_id = s.id
            JOIN tbl_products p ON si.product_id = p.id
            JOIN tbl_category c ON p.category_id = c.id
            WHERE $where_range ORDER BY s.sale_date DESC";
    $rows = $conn->query($sql);
    while ($row = $rows->fetch_assoc()) {
        fputcsv($output, [date('d M, Y H:i', strtotime($row['sale_date'])), $row['title'], $row['category_name'], $row['quantity'], $row['price'], $row['total']]);
    }
    fclose($output);
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo $display_title; ?> | IMS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body class="bg-[#F8FAFC] flex h-screen overflow-hidden">
    <?php include 'includes/sidebar.php'; ?>

    <div class="flex-1 flex flex-col overflow-y-auto">
        <?php include 'includes/navbar.php'; ?>

        <main class="p-8">
            <div class="flex justify-between items-center mb-8">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900"><?php echo $display_title; ?></h1>
                    <p class="text-xs text-gray-400 font-medium tracking-wide">Financial Sales Summary</p>
                </div>
                
                <div class="flex gap-3">
                    <a href="reports.php?export=csv&range=<?php echo $range; ?>" class="bg-[#0073E6] text-white px-5 py-2 rounded-xl font-bold text-sm flex items-center gap-2 hover:bg-blue-700 transition-all shadow-sm">
                        <i class="fa-solid fa-file-export"></i> Export CSV
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
                <div class="bg-white p-5 rounded-[32px] border border-gray-50 shadow-sm">
                    <div class="w-10 h-10 bg-green-50 text-green-600 rounded-2xl flex items-center justify-center mb-3"><i class="fa-solid fa-dollar-sign text-sm"></i></div>
                    <p class="text-[9px] font-bold text-gray-400 uppercase tracking-widest">Total Revenue</p>
                    <h2 class="text-xl font-black text-gray-900"><?php echo number_format($total_revenue, 2); ?></h2>
                </div>

                <div class="bg-white p-5 rounded-[32px] border border-gray-50 shadow-sm">
                    <div class="w-10 h-10 bg-blue-50 text-blue-500 rounded-2xl flex items-center justify-center mb-3"><i class="fa-solid fa-cart-shopping text-sm"></i></div>
                    <p class="text-[9px] font-bold text-gray-400 uppercase tracking-widest">Items Sold</p>
                    <h2 class="text-xl font-black text-gray-900"><?php echo number_format($total_items_sold); ?> <span class="text-xs font-medium text-gray-400">pcs</span></h2>
                </div>

                <div class="bg-white p-5 rounded-[32px] border border-gray-50 shadow-sm">
                    <div class="w-10 h-10 bg-purple-50 text-purple-500 rounded-2xl flex items-center justify-center mb-3"><i class="fa-solid fa-tags text-sm"></i></div>
                    <p class="text-[9px] font-bold text-gray-400 uppercase tracking-widest">Top Category</p>
                    <h2 class="text-base font-black text-gray-900 truncate"><?php echo $top_category; ?></h2>
                </div>

                <div class="bg-white p-5 rounded-[32px] border border-gray-100 shadow-md border-t-4 border-t-[#0073E6]">
                    <div class="w-10 h-10 bg-orange-50 text-orange-500 rounded-2xl flex items-center justify-center mb-3"><i class="fa-solid fa-star text-sm"></i></div>
                    <p class="text-[9px] font-bold text-gray-400 uppercase tracking-widest">Best Seller</p>
                    <h2 class="text-base font-black text-gray-900 truncate"><?php echo $top_product_name; ?></h2>
                    <p class="text-[10px] text-blue-600 font-bold"><?php echo $top_product_qty; ?> units sold</p>
                </div>
            </div>

            <div class="bg-white rounded-[32px] border border-gray-50 min-h-[400px] flex flex-col shadow-sm overflow-hidden">
                <table class="w-full text-left text-xs">
                    <thead class="bg-gray-50 text-gray-400 font-bold uppercase tracking-wider border-b border-gray-50">
                        <tr>
                            <th class="px-6 py-4">Date & Time</th>
                            <th class="px-6 py-4">Product Name</th>
                            <th class="px-6 py-4">Category</th>
                            <th class="px-6 py-4">Qty</th>
                            <th class="px-6 py-4">Total Amount</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        <?php
                        $sql = "SELECT s.sale_date, p.title, c.category_name, si.quantity, si.price 
                                FROM tbl_sale_item si
                                JOIN tbl_sales s ON si.sale_id = s.id
                                JOIN tbl_products p ON si.product_id = p.id
                                JOIN tbl_category c ON p.category_id = c.id
                                WHERE $where_range 
                                ORDER BY s.sale_date DESC";
                        $res = $conn->query($sql);
                        if ($res && $res->num_rows > 0):
                            while($row = $res->fetch_assoc()):
                        ?>
                        <tr class="hover:bg-gray-50 transition-all">
                            <td class="px-6 py-4 font-medium text-gray-500"><?php echo date('d M, Y H:i', strtotime($row['sale_date'])); ?></td>
                            <td class="px-6 py-4 font-bold text-gray-900"><?php echo $row['title']; ?></td>
                            <td class="px-6 py-4 text-gray-600 font-medium"><?php echo $row['category_name']; ?></td>
                            <td class="px-6 py-4 font-bold text-gray-900"><?php echo $row['quantity']; ?></td>
                            <td class="px-6 py-4 font-black text-[#0073E6]"><?php echo number_format($row['quantity'] * $row['price'], 2); ?></td>
                        </tr>
                        <?php 
                            endwhile; 
                        else:
                        ?>
                        <tr>
                            <td colspan="5" class="px-6 py-20 text-center text-gray-400 font-medium">No sales found for this period.</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>
</html>