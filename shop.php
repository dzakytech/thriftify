<?php

include 'config/database.php';

$search = '';
$category_filter = '';

if(isset($_GET['search'])){
    $search = mysqli_real_escape_string($conn, $_GET['search']);
}

if(isset($_GET['category'])){
    $category_filter = mysqli_real_escape_string($conn, $_GET['category']);
}

if($category_filter != ''){
    $query = mysqli_query($conn,
    "SELECT products.* FROM products
    JOIN categories ON products.category_id = categories.id
    WHERE categories.category_name = '$category_filter'
    AND product_name LIKE '%$search%'");
} else {
    $query = mysqli_query($conn,
    "SELECT * FROM products
    WHERE product_name LIKE '%$search%'");
}

?>

<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>

<div class="container py-5">

    <h2 class="mb-4">
        <?= $category_filter != '' ? $category_filter : 'Shop Products' ?>
    </h2>

    <form method="GET">

        <?php if($category_filter != ''): ?>
        <input type="hidden" name="category" value="<?= $category_filter ?>">
        <?php endif; ?>

        <div class="row mb-4">

            <div class="col-md-10">

                <input
                type="text"
                name="search"
                class="form-control"
                placeholder="Search products..."
                value="<?= $search ?>">

            </div>

            <div class="col-md-2">

                <button
                class="btn btn-purple w-100">

                    Search

                </button>

            </div>

        </div>

    </form>

    <div class="row">

    <?php if(mysqli_num_rows($query) > 0): ?>

        <?php while($row = mysqli_fetch_assoc($query)): ?>

            <div class="col-md-4 mb-4">

                <div class="card product-card">

                    <img
                    src="assets/images/products/<?= $row['image'] ?>"
                    class="product-img">

                    <div class="card-body">

                        <h5>
                            <?= $row['product_name'] ?>
                        </h5>

                        <p>
                            Rp <?= number_format($row['price']) ?>
                        </p>

                        <a
                        href="product.php?id=<?= $row['id'] ?>"
                        class="btn btn-dark">
                            View Product
                        </a>

                    </div>

                </div>

            </div>

        <?php endwhile; ?>

    <?php else: ?>

        <div class="col-12 text-center text-muted py-5">
            <h5>No products found 😢</h5>
        </div>

    <?php endif; ?>

    </div>

</div>

<?php include 'includes/footer.php'; ?>