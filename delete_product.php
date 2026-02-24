<?php
session_start();
include 'db_config.php';

if(isset($_GET['id'])) {
    $id = $_GET['id'];
    
    $res = $conn->query("SELECT image FROM tbl_products WHERE id = $id");
    $img = $res->fetch_assoc()['image'];
    if(file_exists("uploads/$img")) unlink("uploads/$img");

    $conn->query("DELETE FROM tbl_products WHERE id = $id");
}
header("Location: products.php");
?>