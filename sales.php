<?php
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }
include 'db_config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sales | Inventory System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body class="bg-[#F8FAFC] flex h-screen overflow-hidden">
    <?php include 'includes/sidebar.php'; ?>

    <div class="flex-1 flex flex-col overflow-y-auto">
        <?php include 'includes/navbar.php'; ?>

        <main class="p-8">
            <?php if(isset($_GET['success'])): ?>
                <div class="mb-4 p-4 bg-green-50 text-green-600 rounded-2xl border border-green-100 text-sm font-bold">
                    <?= htmlspecialchars($_GET['success']) ?>
                </div>
            <?php endif; ?>

            <div class="flex justify-between items-end mb-8">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Sales Records</h1>
                    <p class="text-xs text-gray-400 font-medium">Manage and track your outgoing stock</p>
                </div> 
                <button onclick="openSaleModal()" class="bg-[#0073E6] text-white px-6 py-2.5 rounded-xl font-bold text-sm flex items-center gap-2">
                    <i class="fa-solid fa-cart-plus"></i> Record New Sale
                </button> 
            </div>

            <div class="bg-white rounded-[32px] border border-gray-50 overflow-hidden shadow-sm">
                <table class="w-full text-left text-xs">
                    <thead class="bg-gray-50 text-gray-400 font-bold uppercase tracking-wider">
                        <tr>
                            <th class="px-6 py-4">ID</th>
                            <th class="px-6 py-4">Product Name</th>
                            <th class="px-6 py-4">Qty Sold</th>
                            <th class="px-6 py-4">Total Price</th>
                            <th class="px-6 py-4">Date</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        <?php
                        $query = "SELECT s.id, p.title, si.quantity, s.total_amount, s.sale_date 
                                  FROM tbl_sales s
                                  JOIN tbl_sale_item si ON s.id = si.sale_id
                                  JOIN tbl_products p ON si.product_id = p.id
                                  ORDER BY s.id ";
                        $res = $conn->query($query);
                        while($row = $res->fetch_assoc()):
                        ?>
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 font-bold">#<?= $row['id'] ?></td>
                            <td class="px-6 py-4 font-bold text-gray-800"><?= $row['title'] ?></td>
                            <td class="px-6 py-4 text-gray-500"><?= $row['quantity'] ?> pcs</td>
                            <td class="px-6 py-4 font-bold text-blue-600">$<?= number_format($row['total_amount'], 2) ?></td>
                            <td class="px-6 py-4 text-gray-400"><?= date('d M, Y', strtotime($row['sale_date'])) ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>

    <div id="saleModal" class="fixed inset-0 bg-black/40 backdrop-blur-sm z-[150] hidden flex items-center justify-center p-4">
        <div class="bg-white w-full max-w-lg rounded-[40px] p-10 shadow-2xl relative">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">Create New Sale</h2>
            
            <form action="add_sale_action.php" method="POST" class="space-y-5">
                <div>
                    <label class="block text-[10px] font-bold text-gray-400 uppercase mb-2">Select Item</label>
                    <select name="product_id" id="productSelect" onchange="updatePrice()" required class="w-full bg-[#F9FAFB] border border-gray-100 rounded-2xl py-3.5 px-4 text-sm outline-none focus:ring-2 focus:ring-blue-100">
    <option value="" data-price="0">-- Choose Product --</option>
    <?php
    $products = $conn->query("SELECT id, title, price, availability_status FROM tbl_products WHERE availability_status > 0");
    while($p = $products->fetch_assoc()):
    ?>
    <option value="<?= $p['id'] ?>" data-price="<?= $p['price'] ?>">
        <?= htmlspecialchars($p['title']) ?> (Stock: <?= $p['availability_status'] ?>)
    </option>
    <?php endwhile; ?>
</select>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-[10px] font-bold text-gray-400 uppercase mb-2">Quantity</label>
                        <input type="number" name="quantity" min="1" value="1" required class="w-full bg-[#F9FAFB] border border-gray-100 rounded-2xl py-3.5 px-4 text-sm outline-none focus:ring-2 focus:ring-blue-100">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-gray-400 uppercase mb-2">Price Each</label>
                        <input type="number" step="0.01" name="price" id="priceInput" required class="w-full bg-[#F9FAFB] border border-gray-100 rounded-2xl py-3.5 px-4 text-sm outline-none focus:ring-2 focus:ring-blue-100">
                    </div>
                </div>

                <div class="flex gap-4 pt-4">
                    <button type="button" onclick="closeSaleModal()" class="flex-1 py-4 bg-gray-50 text-gray-600 rounded-2xl font-bold">Cancel</button>
                    <button type="submit" class="flex-1 py-4 bg-[#0073E6] text-white rounded-2xl font-bold shadow-lg shadow-blue-100">Confirm Sale</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openSaleModal() {
            document.getElementById('saleModal').classList.remove('hidden');
        }
        function closeSaleModal() {
            document.getElementById('saleModal').classList.add('hidden');
        }
        function updatePrice() {
    const select = document.getElementById('productSelect');
    const priceInput = document.getElementById('priceInput');
    const selectedOption = select.options[select.selectedIndex];
    const price = selectedOption.getAttribute('data-price');
    
    if (price) {
        priceInput.value = price;
    } else {
        priceInput.value = '';
    }
}
    </script>
</body>
</html>