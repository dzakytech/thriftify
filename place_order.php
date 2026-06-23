<?php
session_start();
include 'config/database.php';

if(!isset($_SESSION['user_id'])){
    header("Location: auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$address = mysqli_real_escape_string($conn, $_POST['address']);

/* ======================
   GET CART ITEMS
====================== */
$cart_query = mysqli_query($conn, "
SELECT carts.*, products.price
FROM carts
JOIN products ON carts.product_id = products.id
WHERE carts.user_id='$user_id'
");

/* ======================
   CALCULATE TOTAL
====================== */
$total = 0;

$cart_items = [];
while($row = mysqli_fetch_assoc($cart_query)){
    $subtotal = $row['price'] * $row['quantity'];
    $total += $subtotal;

    $cart_items[] = $row;
}

/* ======================
   INSERT INTO ORDERS
====================== */
mysqli_query($conn, "
INSERT INTO orders (user_id, total_amount, status)
VALUES ('$user_id', '$total', 'Pending')
");

$order_id = mysqli_insert_id($conn);

/* ======================
   INSERT ORDER DETAILS + STOCK REDUCE
====================== */
foreach($cart_items as $cart){

    $product_id = $cart['product_id'];
    $qty = $cart['quantity'];

    // ambil harga terbaru
    $getProduct = mysqli_query($conn, "
        SELECT price FROM products WHERE id = $product_id
    ");

    $product = mysqli_fetch_assoc($getProduct);
    $price = $product['price'];

    // INSERT ORDER DETAIL
    mysqli_query($conn, "
        INSERT INTO order_details
        (order_id, product_id, quantity, price)
        VALUES
        ('$order_id', '$product_id', '$qty', '$price')
    ");

    // 🔥 STOCK OTOMATIS KURANG
    mysqli_query($conn, "
        UPDATE products
        SET stock = stock - $qty
        WHERE id = $product_id
    ");
}

/* ======================
   CLEAR CART
====================== */
mysqli_query($conn, "
DELETE FROM carts WHERE user_id='$user_id'
");

/* ======================
   REDIRECT
====================== */
header("Location: orders.php");
exit;
?>