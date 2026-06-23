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
carts.id AS cart_id,
carts.quantity,
products.*

FROM carts

JOIN products
ON carts.product_id = products.id

WHERE carts.user_id='$user_id'"
);

$total = 0;

?>

<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>

<div class="container py-5">

    <h2 class="mb-4">
        My Cart 🛒
    </h2>

    <table class="table">

        <thead>

            <tr>
                <th>Product</th>
                <th>Price</th>
                <th>Qty</th>
                <th>Subtotal</th>
                <th>Action</th>
            </tr>

        </thead>

        <tbody>

        <?php while($row = mysqli_fetch_assoc($query)): ?>

        <?php

        $subtotal =
        $row['price'] *
        $row['quantity'];

        $total += $subtotal;

        ?>

        <tr>

            <td>
                <?= $row['product_name']; ?>
            </td>

            <td>
                Rp <?= number_format($row['price']); ?>
            </td>

            <td>
                <?= $row['quantity']; ?>
            </td>

            <td>
                Rp <?= number_format($subtotal); ?>
            </td>

            <td>

                <a
                href="remove_cart.php?id=<?= $row['cart_id']; ?>"
                class="btn btn-danger btn-sm">

                    Remove

                </a>

            </td>

        </tr>

        <?php endwhile; ?>

        </tbody>

    </table>

    <div class="text-end">

        <h4>

            Total:
            Rp <?= number_format($total); ?>

        </h4>

        <a
        href="checkout.php"
        class="btn btn-success">

            Checkout

        </a>

    </div>

</div>

<?php include 'includes/footer.php'; ?>