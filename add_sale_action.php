<?php
session_start();
include 'db_config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_SESSION['user_id'];
    $product_id = intval($_POST['product_id']);
    $quantity = intval($_POST['quantity']);
    $price = floatval($_POST['price']);
    $total_amount = $price * $quantity;

    $stock_check = $conn->query("SELECT availability_status, title FROM tbl_products WHERE id = $product_id");
    $product = $stock_check->fetch_assoc();

    if (!$product || $product['availability_status'] < $quantity) {
        header("Location: sales.php?error=Insufficient stock for " . urlencode($product['title']));
        exit();
    }

    $conn->begin_transaction();

    try {
        $stmt_sale = $conn->prepare("INSERT INTO tbl_sales (user_id, total_amount, created_by) VALUES (?, ?, ?)");
        $stmt_sale->bind_param("idi", $user_id, $total_amount, $user_id);
        $stmt_sale->execute();
        $sale_id = $conn->insert_id;

        $stmt_item = $conn->prepare("INSERT INTO tbl_sale_item (sale_id, product_id, quantity, price, created_by) VALUES (?, ?, ?, ?, ?)");
        $stmt_item->bind_param("iiidi", $sale_id, $product_id, $quantity, $price, $user_id);
        $stmt_item->execute();

        $stmt_update = $conn->prepare("UPDATE tbl_products SET availability_status = availability_status - ? WHERE id = ?");
        $stmt_update->bind_param("ii", $quantity, $product_id);
        $stmt_update->execute();

        $conn->commit();
        header("Location: sales.php?success=Sale recorded successfully");

    } catch (Exception $e) {
        $conn->rollback();
        header("Location: sales.php?error=Transaction failed: " . urlencode($e->getMessage()));
    }

    $stmt_sale->close();
    $conn->close();
}