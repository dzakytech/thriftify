<?php
include '../config/database.php';
include 'auth_check.php';

$id = $_GET['id'];

$product = mysqli_fetch_assoc(mysqli_query($conn, "
SELECT * FROM products WHERE id=$id
"));

if(isset($_POST['update'])){

    $name = $_POST['product_name'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $condition = $_POST['condition_status'];

    mysqli_query($conn, "
        UPDATE products SET 
        product_name='$name',
        price='$price',
        stock='$stock',
        condition_status='$condition'
        WHERE id=$id
    ");

    header("Location: products.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Product</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-4">

    <h2>✏️ Edit Product</h2>

    <form method="POST" class="card p-3 mt-3">

        <label>Product Name</label>
        <input type="text" name="product_name"
               value="<?= $product['product_name'] ?>"
               class="form-control mb-2" required>

        <label>Price</label>
        <input type="number" name="price"
               value="<?= $product['price'] ?>"
               class="form-control mb-2" required>

        <label>Stock</label>
        <input type="number" name="stock"
               value="<?= $product['stock'] ?>"
               class="form-control mb-2" required>

        <label>Condition</label>
        <input type="text" name="condition_status"
               value="<?= $product['condition_status'] ?>"
               class="form-control mb-3" required>

        <button type="submit" name="update"
                class="btn btn-success">
            Update Product
        </button>

    </form>

</div>

</body>
</html>