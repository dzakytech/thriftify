<?php
session_start();
include 'config/database.php';

if(!isset($_SESSION['user_id'])){
    header("Location: auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$query = mysqli_query($conn, "
SELECT
    orders.*,
    order_details.product_id,
    products.product_name,

    (
        SELECT COUNT(*)
        FROM reviews
        WHERE reviews.user_id = orders.user_id
        AND reviews.product_id = order_details.product_id
    ) AS reviewed

FROM orders

JOIN order_details
ON orders.id = order_details.order_id

JOIN products
ON products.id = order_details.product_id

WHERE orders.user_id='$user_id'

ORDER BY orders.id DESC
");
?>

<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>

<div class="container py-5">

    <h2 class="mb-4">🛒 My Orders</h2>

    <table class="table">

        <thead>
            <tr>
                <th>ID</th>
                <th>Product</th>
                <th>Total</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>

        <?php if(mysqli_num_rows($query) > 0): ?>

            <?php while($row = mysqli_fetch_assoc($query)): ?>

            <?php
                $status = strtolower(trim($row['status'] ?? ''));
            ?>

            <tr>

                <td>
                    #<?= $row['id']; ?>
                </td>

                <td>
                    <?= htmlspecialchars($row['product_name']); ?>
                </td>

                <td>
                    Rp <?= number_format($row['total_amount'],0,',','.'); ?>
                </td>

                <td>

                    <?php if($status === 'pending'): ?>

                        <span class="badge bg-warning text-dark">
                            Pending
                        </span>

                    <?php elseif($status === 'shipped'): ?>

                        <span class="badge bg-primary">
                            Shipped
                        </span>

                    <?php elseif($status === 'completed'): ?>

                        <span class="badge bg-success">
                            Completed
                        </span>

                    <?php elseif($status === 'cancelled'): ?>

                        <span class="badge bg-danger">
                            Cancelled
                        </span>

                    <?php else: ?>

                        <span class="badge bg-secondary">
                            <?= htmlspecialchars($row['status']); ?>
                        </span>

                    <?php endif; ?>

                </td>

                <td>

                    <?php if($status === 'pending'): ?>

                        <a
                        href="buyer/cancel_order.php?id=<?= $row['id']; ?>"
                        class="btn btn-danger btn-sm"
                        onclick="return confirm('Cancel order ini?')">

                            Cancel

                        </a>

                    <?php elseif($status === 'shipped'): ?>

                        <span class="text-primary">
                            On Delivery
                        </span>

                    <?php elseif($status === 'completed'): ?>

                        <?php if(($row['reviewed'] ?? 0) > 0): ?>

                            <span class="text-success fw-bold">
                                ✅ Reviewed
                            </span>

                        <?php else: ?>

                            <a
                            href="buyer/review.php?product_id=<?= $row['product_id']; ?>"
                            class="btn btn-success btn-sm">

                                ⭐ Review

                            </a>

                        <?php endif; ?>

                    <?php elseif($status === 'cancelled'): ?>

                        <span class="text-danger">
                            Cancelled
                        </span>

                    <?php else: ?>

                        <span class="text-muted">
                            No Action
                        </span>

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

<?php include 'includes/footer.php'; ?>