<?php
include 'db_config.php';

$search = $_GET['search'] ?? '';
$status = $_GET['status'] ?? '';
$category = $_GET['category'] ?? '';

$where = "WHERE 1=1";
if (!empty($search)) {
    $s = mysqli_real_escape_string($conn, $search);
    $where .= " AND (title LIKE '%$s%' OR description LIKE '%$s%')";
}
if ($status !== '') {
    if ($status == '1') $where .= " AND availability_status > 0";
    else $where .= " AND availability_status = 0";
}
if (!empty($category)) {
    $where .= " AND category_id = '" . mysqli_real_escape_string($conn, $category) . "'";
}

$query = "SELECT * FROM tbl_products $where ORDER BY id DESC";
$result = $conn->query($query);

if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()):
        $productData = json_encode($row);
?>
<tr class="hover:bg-gray-50 transition-all">
    <td class="px-6 py-4"><input type="checkbox" class="rounded"></td>
    <td class="px-6 py-4 font-bold text-gray-800"><?= htmlspecialchars($row['title']) ?></td>
    <td class="px-6 py-4">
        <img src="uploads/<?= $row['image'] ?>" class="w-10 h-10 rounded-lg object-cover border border-gray-100">
    </td>
    <td class="px-6 py-4 text-gray-500">22 House Store</td>
    <td class="px-6 py-4 font-bold"><?= $row['availability_status'] ?> pcs</td>
    <td class="px-6 py-4">
        <?php if($row['availability_status'] > 0): ?>
        <span class="px-3 py-1 bg-green-50 text-green-500 rounded-full font-bold text-[10px] uppercase">In Stock</span>
        <?php else: ?>
        <span class="px-3 py-1 bg-red-50 text-red-500 rounded-full font-bold text-[10px] uppercase">Out of Stock</span>
        <?php endif; ?>
    </td>
    <td class="px-6 py-4">
        <div class="flex items-center justify-center gap-2">
            <button onclick='openViewModal(<?= htmlspecialchars($productData, ENT_QUOTES) ?>)' class="w-8 h-8 flex items-center justify-center bg-[#FFB800] text-white rounded-lg hover:bg-[#E6A600] transition-colors">
                <i class="fa-regular fa-eye text-xs"></i>
            </button>
            <button onclick='openUpdateModal(<?= htmlspecialchars($productData, ENT_QUOTES) ?>)' class="w-8 h-8 flex items-center justify-center bg-[#0073E6] text-white rounded-lg hover:bg-[#005bb5] transition-colors">
                <i class="fa-solid fa-pencil text-xs"></i>
            </button>
            <button onclick="openDeleteModal(<?= $row['id'] ?>, '<?= addslashes($row['title']) ?>')" class="w-8 h-8 flex items-center justify-center bg-[#E63946] text-white rounded-lg hover:bg-[#c12e3a] transition-colors">
                <i class="fa-regular fa-trash-can text-xs"></i>
            </button>
        </div>
    </td>
</tr>
<?php endwhile; 
} else { echo '<tr><td colspan="7" class="py-10 text-center text-gray-400">No items found.</td></tr>'; } ?>