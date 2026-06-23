<?php

session_start();
include '../config/database.php';

if(!isset($_SESSION['user_id'])){
    header("Location: ../auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$product_id = (int)$_POST['product_id'];
$rating = (int)$_POST['rating'];
$review_text = mysqli_real_escape_string(
    $conn,
    $_POST['review_text']
);

mysqli_query($conn, "
INSERT INTO reviews
(user_id, product_id, rating, review_text, created_at)

VALUES
('$user_id',
'$product_id',
'$rating',
'$review_text',
NOW())
");

header("Location: ../orders.php");
exit;