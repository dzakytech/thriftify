<?php

session_start();
include 'config/database.php';

$id = (int)$_GET['id'];

mysqli_query(
$conn,
"DELETE FROM carts WHERE id='$id'"
);

header("Location: cart.php");
exit;