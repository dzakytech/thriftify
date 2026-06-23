
<?php
include '../config/database.php';
include 'auth_check.php';

$orders = mysqli_query($conn, "
SELECT orders.*, users.name 
FROM orders
JOIN users ON users.id = orders.user_id
ORDER BY orders.id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>All Orders</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<!-- NAV -->
<nav class="navbar navbar-light bg-white shadow-sm mb-4">
    <div class="container">

        <a class="navbar-brand fw-bold" href="dashboard.php">
            🛒 Thriftify Admin
        </a>

        <div>
            <a href="dashboard.php" class="btn btn-outline-primary btn-sm">Dashboard</a>
            <a href="products.php" class="btn btn-outline-dark btn-sm">Products</a>
            <a href="users.php" class="btn btn-outline-danger btn-sm">Users</a>
            <a href="orders.php" class="btn btn-dark btn-sm">Orders</a>
        </div>

    </div>
</nav>

<div class="container">

    <h2 class="mb-3">📦 All Orders</h2>

    <div class="card shadow-sm">

        <div class="card-body p-0">

            <table class="table table-striped mb-0">

                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>User</th>
                        <th>Total</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                <?php while($o = mysqli_fetch_assoc($orders)) { ?>

                    <tr>
                        <td>#<?= $o['id'] ?></td>
                        <td><?= $o['name'] ?></td>
                        <td>Rp <?= number_format($o['total_amount'],0,',','.') ?></td>
                        <td><?= $o['order_date'] ?></td>
                        <td>
                            <a href="order_detail.php?id=<?= $o['id'] ?>"
                               class="btn btn-primary btn-sm">
                               Detail
                            </a>
                        </td>
                    </tr>

                <?php } ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

</body>
</html>