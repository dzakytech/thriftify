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
carts.*,
products.*

FROM carts

JOIN products
ON carts.product_id = products.id

WHERE carts.user_id='$user_id'"
);

$total = 0;

while($row = mysqli_fetch_assoc($query)){

    $total +=
    $row['price'] *
    $row['quantity'];
}

?>

<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>

<div class="container py-5">

    <h2>Checkout</h2>

    <div class="card p-4 shadow-sm">

        <h4>
            Total Payment
        </h4>

        <h2 class="mb-4">
            Rp <?= number_format($total); ?>
        </h2>

        <form action="place_order.php" method="POST">

            <div class="mb-3">

                <label>
                    Shipping Address
                </label>

                <textarea
                name="address"
                class="form-control"
                required></textarea>

            </div>

            <button
            class="btn btn-success">

                Place Order

            </button>

        </form>

    </div>

</div>

<?php include 'includes/footer.php'; ?>