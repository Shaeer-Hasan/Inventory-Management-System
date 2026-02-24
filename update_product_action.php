<?php
session_start();
include 'db_config.php';

if(isset($_POST['id'])) {
    $id = $_POST['id'];
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $desc = mysqli_real_escape_string($conn, $_POST['description']);
    $price = $_POST['price'];
    $qty = $_POST['quantity'];
    $cat = $_POST['category_id'];

    if(!empty($_FILES['image']['name'])) {
        $img_name = "prod_" . time() . "." . pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        move_uploaded_file($_FILES['image']['tmp_name'], "uploads/" . $img_name);
        $conn->query("UPDATE tbl_products SET title='$title', description='$desc', price='$price', availability_status='$qty', category_id='$cat', image='$img_name' WHERE id=$id");
    } else {
        $conn->query("UPDATE tbl_products SET title='$title', description='$desc', price='$price', availability_status='$qty', category_id='$cat' WHERE id=$id");
    }
}
header("Location: products.php");
?>