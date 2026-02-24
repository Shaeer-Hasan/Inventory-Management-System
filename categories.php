<?php
session_start();
include 'db_config.php';
if(isset($_POST['save_category'])) {
    $name = mysqli_real_escape_string($conn, $_POST['cat_name']); 
    if(!empty($name)) {
        $conn->query("INSERT INTO tbl_category (category_name) VALUES ('$name')");
        header("Location: categories.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Categories | IMS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body class="bg-[#F8FAFC] flex h-screen overflow-hidden ">
    <?php include 'includes/sidebar.php'; ?>
    <div class="flex-1 flex flex-col overflow-y-auto">
        <?php include 'includes/navbar.php'; ?>
        <main class="p-8">
            <div class="flex justify-between items-center mb-8">
                <h1 class="text-2xl font-bold text-gray-900">Categories</h1>
                <form method="POST" class="flex gap-2">
                    <input type="text" name="cat_name" placeholder="New Category Name" required 
                           class="px-4 py-2 rounded-xl border border-gray-100 outline-none">
                    <button type="submit" name="save_category" class="bg-[#0073E6] text-white px-6 py-2 rounded-xl font-bold text-sm">Add Category</button>
                </form>
            </div>
            
            <div class="bg-white  rounded-[32px] border border-gray-50 overflow-hidden shadow-sm">
                <table class="w-full text-left text-xs">
                    <thead class="bg-gray-50  text-gray-400 font-bold uppercase">
                        <tr>
                            <th class="px-6 py-4">ID</th>
                            <th class="px-6 py-4">Category Name</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50 ">
                        <?php
                        $res = $conn->query("SELECT * FROM tbl_category");
                        while($row = $res->fetch_assoc()):
                        ?>
                        <tr >
                            <td class="px-6 py-4 font-bold">#<?= $row['id'] ?></td>
                            <td class="px-6 py-4"><?= $row['category_name'] ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>
</html>