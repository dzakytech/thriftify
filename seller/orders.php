<?php
session_start();
include '../config/database.php';

/* AUTH CHECK */
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'seller'){
    header("Location: ../index.php");
    exit;
}

$user_id = $_SESSION['user_id'];

/* GET SELLER ID */
$seller_query = mysqli_query($conn, "
SELECT * FROM sellers WHERE user_id='$user_id'
");

$seller = mysqli_fetch_assoc($seller_query);

if(!$seller){
    die("Seller tidak ditemukan");
}

$seller_id = $seller['id'];

/* GET ORDERS */
$orders = mysqli_query($conn, "
SELECT 
    orders.id AS order_id,
    orders.order_date,
    orders.total_amount,
    orders.status,
    users.name AS buyer_name,
    products.product_name,
    order_details.quantity,
    order_details.price
FROM order_details
JOIN orders ON orders.id = order_details.order_id
JOIN products ON products.id = order_details.product_id
JOIN users ON users.id = orders.user_id
WHERE products.seller_id = $seller_id
ORDER BY orders.order_date DESC
");
?>

<?php include '../includes/header.php'; ?>
<?php include '../seller/navbar.php'; ?>

<div class="container py-5">

    <h2>📦 Orders Masuk</h2>

    <div class="card mt-4">
        <div class="card-body p-0">

            <table class="table">

                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Buyer</th>
                        <th>Product</th>
                        <th>Qty</th>
                        <th>Price</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                <?php if(mysqli_num_rows($orders) > 0): ?>

                    <?php while($o = mysqli_fetch_assoc($orders)): ?>

                        <tr>
                            <td>#<?= $o['order_id'] ?></td>
                            <td><?= $o['buyer_name'] ?></td>
                            <td><?= $o['product_name'] ?></td>
                            <td><?= $o['quantity'] ?></td>
                            <td>Rp <?= number_format($o['price'],0,',','.') ?></td>
                            <td>Rp <?= number_format($o['price'] * $o['quantity'],0,',','.') ?></td>

                            <!-- STATUS -->
                            <td>
                                <?php if($o['status'] == 'Completed'): ?>
                                    <span class="badge bg-success">Completed</span>
                                <?php elseif($o['status'] == 'Shipped'): ?>
                                    <span class="badge bg-primary">Shipped</span>
                                <?php elseif($o['status'] == 'Cancelled'): ?>
                                    <span class="badge bg-danger">Cancelled</span>
                                <?php else: ?>
                                    <span class="badge bg-warning text-dark">Pending</span>
                                <?php endif; ?>
                            </td>

                            <td><?= $o['order_date'] ?></td>

                            <!-- ACTION -->
                            <td>

                                <?php if($o['status'] == 'Pending'): ?>

                                    <a href="update_status.php?id=<?= $o['order_id'] ?>&status=Shipped"
                                       class="btn btn-warning btn-sm">
                                        Ship
                                    </a>

                                    <a href="update_status.php?id=<?= $o['order_id'] ?>&status=Cancelled"
                                       class="btn btn-danger btn-sm"
                                       onclick="return confirm('Cancel order ini?')">
                                        Cancel
                                    </a>

                                <?php elseif($o['status'] == 'Shipped'): ?>

                                    <a href="update_status.php?id=<?= $o['order_id'] ?>&status=Completed"
                                       class="btn btn-success btn-sm">
                                        Complete
                                    </a>

                                <?php else: ?>

                                    <span class="text-muted">Done</span>

                                <?php endif; ?>

                            </td>

                        </tr>

                    <?php endwhile; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="9" class="text-center text-muted">
                            Belum ada order 😢
                        </td>
                    </tr>

                <?php endif; ?>

                </tbody>

            </table>

        </div>
    </div>

</div>

<?php include '../includes/footer.php'; ?>