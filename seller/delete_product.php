<?php

session_start();
include '../config/database.php';

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'seller'){
    header("Location: ../index.php");
    exit;
}

$id = (int)$_GET['id'];

/* hapus wishlist */
mysqli_query(
$conn,
"DELETE FROM wishlist
WHERE product_id='$id'"
);

/* hapus order detail */
mysqli_query(
$conn,
"DELETE FROM order_details
WHERE product_id='$id'"
);

/* hapus cart */
mysqli_query(
$conn,
"DELETE FROM carts
WHERE product_id='$id'"
);

/* baru hapus produk */
mysqli_query(
$conn,
"DELETE FROM products
WHERE id='$id'"
);

header("Location: dashboard.php");
exit;