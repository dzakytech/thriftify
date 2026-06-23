<?php

session_start();
include '../config/database.php';

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'seller'){
    header("Location: ../index.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$seller_query = mysqli_query(
$conn,
"SELECT * FROM sellers WHERE user_id='$user_id'"
);

$seller = mysqli_fetch_assoc($seller_query);

$seller_id = $seller['id'];

if(isset($_POST['submit'])){

    $product_name = $_POST['product_name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $category_id = $_POST['category_id'];

    $image = $_FILES['image']['name'];

    move_uploaded_file(
        $_FILES['image']['tmp_name'],
        "../assets/images/products/".$image
    );

    mysqli_query(
    $conn,

    "INSERT INTO products
    (
    seller_id,
    category_id,
    product_name,
    description,
    price,
    stock,
    image,
    condition_status
    )

    VALUES
    (
    '$seller_id',
    '$category_id',
    '$product_name',
    '$description',
    '$price',
    '$stock',
    '$image',
    'Like New'
    )"
    );

    header("Location: dashboard.php");
    exit;
}

$categories = mysqli_query(
$conn,
"SELECT * FROM categories"
);

?>

<?php include '../includes/header.php'; ?>
<?php include '../seller/navbar.php'; ?>

<div class="container py-5">

<h2 class="mb-4">
Add Product
</h2>

<form method="POST" enctype="multipart/form-data">

<div class="mb-3">

<label>Product Name</label>

<input
type="text"
name="product_name"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Description</label>

<textarea
name="description"
class="form-control"
required></textarea>

</div>

<div class="mb-3">

<label>Category</label>

<select
name="category_id"
class="form-control">

<?php while($cat = mysqli_fetch_assoc($categories)): ?>

<option value="<?= $cat['id']; ?>">

<?= $cat['category_name']; ?>

</option>

<?php endwhile; ?>

</select>

</div>

<div class="mb-3">

<label>Price</label>

<input
type="number"
name="price"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Stock</label>

<input
type="number"
name="stock"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Image</label>

<input
type="file"
name="image"
class="form-control"
required>

</div>

<button
type="submit"
name="submit"
class="btn btn-purple">

Save Product

</button>

</form>

</div>

<?php include '../includes/footer.php'; ?>