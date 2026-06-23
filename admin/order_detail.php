<?php
include '../config/database.php';
include 'auth_check.php';

$order_id = $_GET['id'];

/* ======================
   ORDER HEADER
====================== */
$order = mysqli_fetch_assoc(mysqli_query($conn, "
SELECT orders.*, users.name 
FROM orders
JOIN users ON users.id = orders.user_id
WHERE orders.id = $order_id
"));

/* ======================
   ORDER ITEMS (FIXED TABLE NAME)
====================== */
$items = mysqli_query($conn, "
SELECT 
    order_details.*,
    products.product_name
FROM order_details
JOIN products ON products.id = order_details.product_id
WHERE order_details.order_id = $order_id
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Order Details</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-4">

    <h2>🧾 Order #<?= $order_id ?></h2>

    <!-- ORDER INFO -->
    <div class="card p-3 mt-3">

        <p><b>Customer:</b> <?= $order['name'] ?? '-' ?></p>
        <p><b>Date:</b> <?= $order['order_date'] ?? '-' ?></p>
        <p><b>Total:</b> Rp <?= number_format($order['total_amount'] ?? 0,0,',','.') ?></p>

    </div>

    <!-- ITEMS -->
    <h4 class="mt-4">📦 Items</h4>

    <div class="card mt-2">
        <div class="card-body p-0">

            <table class="table table-striped mb-0">

                <thead class="table-dark">
                    <tr>
                        <th>Product</th>
                        <th>Qty</th>
                        <th>Price</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>

                <tbody>

                <?php if(mysqli_num_rows($items) > 0): ?>

                    <?php while($i = mysqli_fetch_assoc($items)) { ?>

                        <tr>
                            <td><?= $i['product_name'] ?></td>
                            <td><?= $i['quantity'] ?></td>
                            <td>Rp <?= number_format($i['price'],0,',','.') ?></td>
                            <td>
                                Rp <?= number_format($i['quantity'] * $i['price'],0,',','.') ?>
                            </td>
                        </tr>

                    <?php } ?>

                <?php else: ?>

                    <tr>
                        <td colspan="4" class="text-center text-muted">
                            Tidak ada item dalam order ini
                        </td>
                    </tr>

                <?php endif; ?>

                </tbody>

            </table>

        </div>
    </div>

</div>

</body>
</html>