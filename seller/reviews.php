<?php
session_start();
include '../config/database.php';

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'seller'){
    header("Location: ../index.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$seller_query = mysqli_query($conn,"
SELECT * FROM sellers
WHERE user_id='$user_id'
");

$seller = mysqli_fetch_assoc($seller_query);

if(!$seller){
    die("Seller tidak ditemukan");
}

$seller_id = $seller['id'];

$reviews = mysqli_query($conn,"
SELECT
    reviews.*,
    users.name,
    products.product_name

FROM reviews

JOIN users
ON users.id = reviews.user_id

JOIN products
ON products.id = reviews.product_id

WHERE products.seller_id = '$seller_id'

ORDER BY reviews.created_at DESC
");
?>

<?php include '../includes/header.php'; ?>
<?php include 'navbar.php'; ?>

<div class="container py-5">

    <h2 class="mb-4">
        ⭐ Customer Reviews
    </h2>

    <?php if(mysqli_num_rows($reviews) > 0): ?>

        <?php while($review = mysqli_fetch_assoc($reviews)): ?>

            <div class="card shadow-sm mb-3">

                <div class="card-body">

                    <h5>
                        <?= htmlspecialchars($review['product_name']); ?>
                    </h5>

                    <h6>
                        <?= str_repeat("⭐", $review['rating']); ?>
                    </h6>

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

        <div class="alert alert-secondary">
            No reviews yet.
        </div>

    <?php endif; ?>

</div>

<?php include '../includes/footer.php'; ?>