<?php
session_start();
include 'db_config.php';
if (isset($_POST['add_product'])) {
    $title       = mysqli_real_escape_string($conn, $_POST['title']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $price       = mysqli_real_escape_string($conn, $_POST['price']);
    $quantity    = mysqli_real_escape_string($conn, $_POST['quantity']);
    $category_id = mysqli_real_escape_string($conn, $_POST['category_id']);
    $img_name = $_FILES['image']['name'];
    $img_tmp  = $_FILES['image']['tmp_name'];
    $extension = pathinfo($img_name, PATHINFO_EXTENSION);
    $new_img_name = "prod_" . time() . "." . $extension;
    $upload_path = "uploads/" . $new_img_name;
  
    if (!is_dir('uploads')) {
        mkdir('uploads', 0777, true);
    }
    if (move_uploaded_file($img_tmp, $upload_path)) {
        $sql = "INSERT INTO tbl_products (title, description, price, availability_status, category_id, image) 
                VALUES ('$title', '$description', $price, $quantity, '$category_id', '$new_img_name')";
        if ($conn->query($sql)) {
            $_SESSION['success'] = "Product added successfully!";
            header("Location: products.php");
        } else {
            $_SESSION['error'] = "Database error: " . $conn->error;
            header("Location: products.php");
        }
    } else {
        $_SESSION['error'] = "Failed to upload image.";
        header("Location: products.php");
    }
}
?>