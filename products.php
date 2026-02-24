<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
include 'db_config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>All Items | Inventory System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        #productTableBody tr { transition: all 0.2s ease; }
    </style>
</head>
<body class="bg-[#F8FAFC] flex h-screen overflow-hidden">
    <?php include 'includes/sidebar.php'; ?>

    <div class="flex-1 flex flex-col overflow-y-auto">
        <?php include 'includes/navbar.php'; ?>

        <main class="p-8">
            <div class="flex justify-between items-end mb-8">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">All Items</h1>
                    <p class="text-xs text-gray-400 font-medium">Items detail Information</p>
                </div> 
                <div class="flex gap-4">
                    <div class="relative flex items-center bg-white border border-gray-100 rounded-xl overflow-hidden focus-within:ring-2 focus-within:ring-blue-100 transition-all shadow-sm">
                        <input type="text" id="searchInput" placeholder="Search Item..." 
                            class="pl-4 pr-12 py-2.5 w-80 text-sm outline-none">
                        <button class="absolute right-0 top-0 h-full px-4 bg-gray-50 border-l border-gray-100 text-gray-400 hover:text-[#0073E6] transition-colors">
                            <i class="fa-solid fa-magnifying-glass text-xs"></i>
                        </button>
                    </div>  
                    <button onclick="openModal()" class="bg-[#0073E6] text-white px-6 py-2.5 rounded-xl font-bold text-sm flex items-center gap-2 hover:bg-blue-700 transition-all">
                        <span class="text-lg">+</span> Add Item
                    </button> 
                </div>
            </div>

            <div class="bg-white rounded-[32px] border border-gray-50 overflow-hidden shadow-sm">
                <table class="w-full text-left text-xs">
                    <thead class="bg-gray-50 text-gray-400 font-bold uppercase tracking-wider border-b border-gray-50">
                        <tr>
                            <th class="px-6 py-4">Item Name</th>
                            <th class="px-6 py-4">Image</th>
                            <th class="px-6 py-4">Store Location</th>
                            <th class="px-6 py-4">Available Stock</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4 text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody id="productTableBody" class="divide-y divide-gray-50">
                        <?php
                        $query = "SELECT * FROM tbl_products ORDER BY id DESC";
                        $result = $conn->query($query);
                        while($row = $result->fetch_assoc()):
                            $productData = json_encode($row);
                        ?>
                        <tr class="hover:bg-gray-50 transition-all">
                            <td class="px-6 py-4 font-bold text-gray-800"><?= htmlspecialchars($row['title']) ?></td>
                            <td class="px-6 py-4">
                                <img src="uploads/<?= $row['image'] ?>" class="w-10 h-10 rounded-lg object-cover border border-gray-100">
                            </td>
                            <td class="px-6 py-4 text-gray-500 font-medium">Main Warehouse</td>
                            <td class="px-6 py-4 font-bold"><?= $row['availability_status'] ?> pcs</td>
                            <td class="px-6 py-4">
                                <?php if($row['availability_status'] > 0): ?>
                                <span class="px-3 py-1 bg-green-50 text-green-500 rounded-full font-bold text-[10px] uppercase">
                                     In Stock
                                </span>
                                <?php else: ?>
                                <span class="px-3 py-1 bg-red-50 text-red-500 rounded-full font-bold text-[10px] uppercase">
                                      Out of Stock
                                </span>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-center gap-2">
                                    <button onclick='openViewModal(<?= htmlspecialchars($productData, ENT_QUOTES) ?>)' 
                                            class="w-8 h-8 flex items-center justify-center bg-[#FFB800] text-white rounded-lg hover:bg-[#E6A600] transition-colors shadow-sm">
                                        <i class="fa-regular fa-eye text-xs"></i>
                                    </button>
                                    
                                    <button onclick='openUpdateModal(<?= htmlspecialchars($productData, ENT_QUOTES) ?>)' 
                                            class="w-8 h-8 flex items-center justify-center bg-[#0073E6] text-white rounded-lg hover:bg-[#005bb5] transition-colors shadow-sm">
                                        <i class="fa-solid fa-pencil text-xs"></i>
                                    </button>
                                    
                                    <button onclick="openDeleteModal(<?= $row['id'] ?>, '<?= addslashes($row['title']) ?>')" 
                                            class="w-8 h-8 flex items-center justify-center bg-[#E63946] text-white rounded-lg hover:bg-[#c12e3a] transition-colors shadow-sm">
                                        <i class="fa-regular fa-trash-can text-xs"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>

    <?php include 'includes/add_product_modal.php'; ?>

    <div id="viewModal" class="fixed inset-0 bg-black/50 backdrop-blur-sm z-[110] hidden flex items-center justify-center p-4">
        <div class="bg-white w-full max-w-md rounded-[40px] p-10 relative">
            <button onclick="closeCustomModal('viewModal')" class="absolute top-6 right-8 text-gray-400 text-2xl">&times;</button>
            <div id="viewContent" class="text-center">
                <img id="viewImage" src="" class="w-32 h-32 mx-auto rounded-3xl object-cover mb-4 border shadow-sm">
                <h2 id="viewTitle" class="text-2xl font-bold text-gray-900"></h2>
                <p id="viewDesc" class="text-gray-500 text-sm mt-2 mb-6"></p>
                <div class="grid grid-cols-2 gap-4 text-left border-t pt-6">
                    <div><p class="text-[10px] font-bold text-gray-400 uppercase">Price</p><p id="viewPrice" class="font-bold text-blue-600"></p></div>
                    <div><p class="text-[10px] font-bold text-gray-400 uppercase">Quantity</p><p id="viewQty" class="font-bold text-gray-800"></p></div>
                </div>
            </div>
        </div>
    </div>

    <div id="deleteModal" class="fixed inset-0 bg-black/50 backdrop-blur-sm z-[120] hidden flex items-center justify-center p-4">
        <div class="bg-white w-full max-w-sm rounded-[35px] p-8 text-center shadow-2xl">
            <div class="w-16 h-16 bg-red-50 text-red-500 rounded-full flex items-center justify-center mx-auto mb-4 text-2xl">
                <i class="fa-solid fa-triangle-exclamation"></i>
            </div>
            <h2 class="text-xl font-bold text-gray-900">Are you sure?</h2>
            <p class="text-sm text-gray-500 mt-2">You are about to delete <span id="delItemName" class="font-bold text-gray-800"></span>.</p>
            <div class="flex gap-3 mt-8">
                <button onclick="closeCustomModal('deleteModal')" class="flex-1 py-3 bg-gray-100 text-gray-600 rounded-2xl font-bold text-sm">Cancel</button>
                <a id="confirmDeleteLink" href="#" class="flex-1 py-3 bg-[#E63946] text-white rounded-2xl font-bold text-sm flex items-center justify-center">Delete Now</a>
            </div>
        </div>
    </div>

    <script>
    document.getElementById('searchInput').addEventListener('keyup', function() {
        let filter = this.value.toLowerCase();
        let rows = document.querySelectorAll('#productTableBody tr');

        rows.forEach(row => {
            let itemName = row.cells[0].innerText.toLowerCase();
            if (itemName.includes(filter)) {
                row.style.display = "";
            } else {
                row.style.display = "none";
            }
        });
    });

    function openModal() {
        const modal = document.getElementById('productModal');
        if (modal) {
            const form = modal.querySelector('form');
            form.action = "add_product_action.php";
            modal.querySelector('h2').innerText = "Add New Item";
            form.reset();
            if(document.getElementById('edit_id')) document.getElementById('edit_id').remove();
            modal.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }
    }

    function closeModal() {
        document.getElementById('productModal').classList.add('hidden');
        document.body.style.overflow = 'auto';
    }

    function closeCustomModal(id) {
        document.getElementById(id).classList.add('hidden');
        document.body.style.overflow = 'auto';
    }

    function openViewModal(product) {
        document.getElementById('viewTitle').innerText = product.title;
        document.getElementById('viewDesc').innerText = product.description || 'No description available.';
        document.getElementById('viewPrice').innerText = "$" + product.price;
        document.getElementById('viewQty').innerText = product.availability_status + " pcs";
        document.getElementById('viewImage').src = "uploads/" + product.image;
        document.getElementById('viewModal').classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }

    function openDeleteModal(id, title) {
        document.getElementById('delItemName').innerText = title;
        document.getElementById('confirmDeleteLink').href = "delete_product.php?id=" + id;
        document.getElementById('deleteModal').classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }

    function openUpdateModal(product) {
        const modal = document.getElementById('productModal');
        const form = modal.querySelector('form');
        modal.querySelector('h2').innerText = "Update Item";
        form.action = "update_product_action.php";
        if(!document.getElementById('edit_id')) {
            const hid = document.createElement('input');
            hid.type = 'hidden';
            hid.name = 'id';
            hid.id = 'edit_id';
            form.appendChild(hid);
        }
        document.getElementById('edit_id').value = product.id;
        form.querySelector('[name="title"]').value = product.title;
        form.querySelector('[name="description"]').value = product.description;
        form.querySelector('[name="price"]').value = product.price;
        form.querySelector('[name="quantity"]').value = product.availability_status;
        form.querySelector('[name="category_id"]').value = product.category_id;
        form.querySelector('[name="image"]').required = false;
        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }

    window.onclick = function(event) {
        if (event.target.id === 'productModal') closeModal();
        if (event.target.id === 'viewModal') closeCustomModal('viewModal');
        if (event.target.id === 'deleteModal') closeCustomModal('deleteModal');
    }
    </script>
</body>
</html>