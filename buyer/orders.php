<?php
session_start();
include '../config/database.php';

if(!isset($_SESSION['user_id'])){
    header("Location: ../auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$orders = mysqli_query($conn, "
SELECT * FROM orders
WHERE user_id='$user_id'
ORDER BY id DESC
");
?>

<?php include '../includes/header.php'; ?>

<div class="container py-5">

    <h2>🛒 My Orders</h2>

    <div class="card mt-4">
        <div class="card-body p-0">

            <table class="table">

                <thead>
                    <tr>
                        <th>Order ID</th>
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
                            <td>#<?= $o['id'] ?></td>

                            <td>
                                Rp <?= number_format($o['total_amount'],0,',','.') ?>
                            </td>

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

                            <td>
                                <?= $o['order_date'] ?? '-' ?>
                            </td>

                            <td>

                                <?php if($o['status'] == 'Pending'): ?>
                                    <a href="cancel_order.php?id=<?= $o['id'] ?>"
                                       class="btn btn-danger btn-sm"
                                       onclick="return confirm('Cancel order ini?')">
                                        Cancel
                                    </a>
                                <?php else: ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>

                            </td>

                        </tr>

                    <?php endwhile; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="5" class="text-center text-muted">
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