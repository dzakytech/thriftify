<?php

session_start();
include 'config/database.php';

if(!isset($_SESSION['user_id'])){
    header("Location: auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$product_id = (int)$_GET['id'];

$check = mysqli_query(
$conn,

"SELECT * FROM carts

WHERE user_id='$user_id'
AND product_id='$product_id'"
);

if(mysqli_num_rows($check) > 0){

    mysqli_query(
    $conn,

    "UPDATE carts

    SET quantity = quantity + 1

    WHERE user_id='$user_id'
    AND product_id='$product_id'"
    );

}else{

    mysqli_query(
    $conn,

    "INSERT INTO carts

    (user_id, product_id, quantity)

    VALUES

    ('$user_id','$product_id','1')"
    );

}

header("Location: cart.php");
exit;