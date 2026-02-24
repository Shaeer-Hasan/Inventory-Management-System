<?php
include 'db_config.php';

$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
$date_from = isset($_GET['date_from']) ? $_GET['date_from'] : '';
$date_to = isset($_GET['date_to']) ? $_GET['date_to'] : '';

$where = "WHERE 1=1";
if (!empty($search)) {
    $where .= " AND (title LIKE '%$search%')";
}
if (!empty($date_from) && !empty($date_to)) {
    $where .= " AND (DATE(created_at) BETWEEN '$date_from' AND '$date_to')";
}

$sql = "SELECT * FROM tbl_products $where ORDER BY created_at DESC";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo '<tr class="hover:bg-gray-50 transition-all border-b border-gray-50">
                <td class="px-6 py-4 text-gray-500">'.date('d M, Y', strtotime($row['created_at'])).'</td>
                <td class="px-6 py-4 font-bold text-gray-800">'.htmlspecialchars($row['title']).'</td>
                <td class="px-6 py-4 text-blue-500 font-medium">ID: '.$row['category_id'].'</td>
                <td class="px-6 py-4 font-bold text-gray-900">+'.$row['availability_status'].'</td>
                <td class="px-6 py-4">
                    <span class="px-3 py-1 bg-green-50 text-green-600 rounded-full text-[10px] font-bold uppercase">Received</span>
                </td>
            </tr>';
    }
} else {
    echo '<tr><td colspan="5" class="py-20 text-center text-gray-400 italic">No records matching your search.</td></tr>';
}
?>