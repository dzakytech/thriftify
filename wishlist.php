<?php

session_start();
include 'config/database.php';

if(!isset($_SESSION['user_id'])){
    header("Location: auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$query = mysqli_query(
$conn,

"SELECT
products.*

FROM wishlist

JOIN products
ON wishlist.product_id = products.id

WHERE wishlist.user_id='$user_id'"
);

?>

<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>

<div class="container py-5">

    <h2 class="mb-4">
        My Wishlist ❤️
    </h2>

    <div class="row">

    <?php while($row = mysqli_fetch_assoc($query)): ?>

        <div class="col-md-4 mb-4">

            <div class="card product-card">

                <img
                src="assets/images/products/<?= $row['image']; ?>"
                class="product-img">

                <div class="card-body">

                    <h5>
                        <?= $row['product_name']; ?>
                    </h5>

                    <p>
                        Rp <?= number_format($row['price']); ?>
                    </p>

                    <a
                    href="product.php?id=<?= $row['id']; ?>"
                    class="btn btn-dark">

                        View Product

                    </a>

                </div>

            </div>

        </div>

    <?php endwhile; ?>

    </div>

</div>

<?php include 'includes/footer.php'; ?>