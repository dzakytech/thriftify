<?php
include '../config/database.php';
session_start();

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'seller'){
    header("Location: ../index.php");
    exit;
}

$order_id = $_GET['id'];
$status = $_GET['status'];

/* =========================
   IF CANCEL → RETURN STOCK
========================= */
if($status == 'Cancelled'){

    $items = mysqli_query($conn, "
        SELECT * FROM order_details WHERE order_id='$order_id'
    ");

    while($row = mysqli_fetch_assoc($items)){
        $product_id = $row['product_id'];
        $qty = $row['quantity'];

        mysqli_query($conn, "
            UPDATE products
            SET stock = stock + $qty
            WHERE id = $product_id
        ");
    }
}

/* =========================
   UPDATE STATUS
========================= */
mysqli_query($conn, "
UPDATE orders
SET status='$status'
WHERE id='$order_id'
");

header("Location: orders.php");
exit;
?>