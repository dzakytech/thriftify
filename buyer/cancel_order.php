<?php
session_start();
include '../config/database.php';

if(!isset($_SESSION['user_id'])){
    header("Location: ../auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$order_id = $_GET['id'];

/* CHECK ORDER */
$check = mysqli_query($conn, "
SELECT * FROM orders
WHERE id='$order_id'
AND user_id='$user_id'
");

if(mysqli_num_rows($check) == 0){
    die("Order tidak valid");
}

$order = mysqli_fetch_assoc($check);

/* ONLY PENDING */
if($order['status'] != 'Pending'){
    die("Order tidak bisa dibatalkan");
}

/* GET ITEMS */
$items = mysqli_query($conn, "
SELECT * FROM order_details
WHERE order_id='$order_id'
");

/* RETURN STOCK */
while($row = mysqli_fetch_assoc($items)){
    $product_id = $row['product_id'];
    $qty = $row['quantity'];

    mysqli_query($conn, "
        UPDATE products
        SET stock = stock + $qty
        WHERE id = $product_id
    ");
}

/* UPDATE STATUS */
mysqli_query($conn, "
UPDATE orders
SET status='Cancelled'
WHERE id='$order_id'
");

header("Location: ../orders.php");
exit;
?>