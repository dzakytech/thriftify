<?php
session_start();
include '../config/database.php';

if(!isset($_SESSION['user_id'])){
    header("Location: ../auth/login.php");
    exit;
}

$product_id = (int)$_GET['product_id'];
?>

<?php include '../includes/header.php'; ?>
<?php include '../includes/navbar.php'; ?>

<div class="container py-5">

    <h2>⭐ Give Review</h2>

    <form action="submit_review.php" method="POST">

        <input type="hidden"
               name="product_id"
               value="<?= $product_id; ?>">

        <div class="mb-3">
            <label>Rating</label>
            <select name="rating" class="form-control" required>
                <option value="">Choose Rating</option>
                <option value="5">⭐⭐⭐⭐⭐</option>
                <option value="4">⭐⭐⭐⭐</option>
                <option value="3">⭐⭐⭐</option>
                <option value="2">⭐⭐</option>
                <option value="1">⭐</option>
            </select>
        </div>

        <div class="mb-3">
            <label>Review</label>
            <textarea
                name="review_text"
                class="form-control"
                rows="4"
                required></textarea>
        </div>

        <button class="btn btn-success">
            Submit Review
        </button>

    </form>

</div>

<?php include '../includes/footer.php'; ?>