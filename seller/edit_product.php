<?php

session_start();
include '../config/database.php';

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'seller'){
    header("Location: ../index.php");
    exit;
}

$id = (int)$_GET['id'];

$product_query = mysqli_query(
$conn,
"SELECT * FROM products WHERE id='$id'"
);

$product = mysqli_fetch_assoc($product_query);

if(isset($_POST['update'])){

    $product_name = $_POST['product_name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];

    mysqli_query(
    $conn,

    "UPDATE products SET

    product_name='$product_name',
    description='$description',
    price='$price',
    stock='$stock'

    WHERE id='$id'"
    );

    header("Location: dashboard.php");
    exit;
}

?>

<?php include '../includes/header.php'; ?>
<?php include '../includes/navbar.php'; ?>

<div class="container py-5">

<h2 class="mb-4">
Edit Product
</h2>

<form method="POST">

<div class="mb-3">

<label>Product Name</label>

<input
type="text"
name="product_name"
class="form-control"
value="<?= $product['product_name']; ?>"
required>

</div>

<div class="mb-3">

<label>Description</label>

<textarea
name="description"
class="form-control"
required><?= $product['description']; ?></textarea>

</div>

<div class="mb-3">

<label>Price</label>

<input
type="number"
name="price"
class="form-control"
value="<?= $product['price']; ?>"
required>

</div>

<div class="mb-3">

<label>Stock</label>

<input
type="number"
name="stock"
class="form-control"
value="<?= $product['stock']; ?>"
required>

</div>

<button
type="submit"
name="update"
class="btn btn-warning">

Update Product

</button>

</form>

</div>

<?php include '../includes/footer.php'; ?>