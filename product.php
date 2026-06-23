<?php

include 'config/database.php';

if(!isset($_GET['id'])){
    header("Location: shop.php");
    exit;
}

$id = (int)$_GET['id'];

$query = mysqli_query(
$conn,

"SELECT
products.*,
sellers.shop_name

FROM products

LEFT JOIN sellers
ON products.seller_id = sellers.id

WHERE products.id = '$id'"
);

$product = mysqli_fetch_assoc($query);

if(!$product){
    die("Product not found");
}

/* GET REVIEWS */
$reviews = mysqli_query($conn, "
SELECT
    reviews.*,
    users.name
FROM reviews
JOIN users
ON users.id = reviews.user_id
WHERE reviews.product_id = '$id'
ORDER BY reviews.created_at DESC
");

?>

<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>

<div class="container py-5">

    <div class="row">

        <div class="col-md-6">

            <img
            src="assets/images/products/<?= $product['image']; ?>"
            class="img-fluid rounded-4 shadow">

        </div>

        <div class="col-md-6">

            <h1 class="fw-bold mb-3">
                <?= $product['product_name']; ?>
            </h1>

            <h3 class="text-success mb-3">
                Rp <?= number_format($product['price']); ?>
            </h3>

            <span class="badge bg-dark mb-3">
                <?= $product['condition_status']; ?>
            </span>

            <p>
                <?= $product['description']; ?>
            </p>

            <hr>

            <h5>
                Seller
            </h5>

            <div class="card border-0 shadow-sm rounded-4 p-3 mb-4">

                <strong>
                    <?= $product['shop_name']; ?>
                </strong>

                <small class="text-muted">
                    Trusted Thrift Seller
                </small>

            </div>

            <a
            href="cart_process.php?id=<?= $product['id']; ?>"
            class="btn btn-purple me-2">
                🛒 Add To Cart
            </a>

            <a
            href="wishlist_process.php?id=<?= $product['id']; ?>"
            class="btn btn-outline-dark">
                ❤️ Wishlist
            </a>

        </div>

    </div>

    <hr class="my-5">

    <h3 class="mb-4">
        ⭐ Customer Reviews
    </h3>

    <?php if(mysqli_num_rows($reviews) > 0): ?>

        <?php while($review = mysqli_fetch_assoc($reviews)): ?>

            <div class="card shadow-sm mb-3">

                <div class="card-body">

                    <h5>
                        <?= str_repeat("⭐", $review['rating']); ?>
                    </h5>

                    <p>
                        <?= htmlspecialchars($review['review_text']); ?>
                    </p>

                    <small class="text-muted">
                        <?= htmlspecialchars($review['name']); ?>
                        •
                        <?= $review['created_at']; ?>
                    </small>

                </div>

            </div>

        <?php endwhile; ?>

    <?php else: ?>

        <p class="text-muted">
            No reviews yet.
        </p>

    <?php endif; ?>

</div>

<?php include 'includes/footer.php'; ?>