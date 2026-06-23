<?php
include '../config/database.php';
include 'auth_check.php';

/* ======================
   TOTAL DATA
====================== */

// Users
$users = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) as total FROM users"
))['total'];

// Sellers
$sellers = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) as total FROM users WHERE role='seller'"
))['total'];

// Products
$products = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) as total FROM products"
))['total'];

// Orders
$orders = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) as total FROM orders"
))['total'];

// Revenue (SAFE VERSION)
$revQuery = mysqli_query($conn,
    "SELECT SUM(total_amount) as total FROM orders"
);

$revData = mysqli_fetch_assoc($revQuery);
$totalRevenue = $revData['total'] ?? 0;

/* ======================
   LATEST ORDERS
====================== */

$latestOrders = mysqli_query($conn, "
SELECT 
    orders.id,
    users.name,
    orders.total_amount,
    orders.order_date
FROM orders
JOIN users ON users.id = orders.user_id
ORDER BY orders.order_date DESC
LIMIT 5
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard - Thriftify</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<!-- NAVBAR -->
<nav class="navbar navbar-light bg-white shadow-sm mb-4">
    <div class="container">

        <a class="navbar-brand fw-bold" href="dashboard.php">
            🛒 Thriftify Admin
        </a>

        <div>
            <a href="dashboard.php" class="btn btn-primary btn-sm">Dashboard</a>
            <a href="products.php" class="btn btn-outline-dark btn-sm">Products</a>
            <a href="users.php" class="btn btn-outline-danger btn-sm">Users</a>
            <a href="orders.php" class="btn btn-outline-primary btn-sm">Orders</a>
            <a href="../index.php" class="btn btn-outline-secondary btn-sm">Home</a>
        </div>

    </div>
</nav>

<div class="container mt-4">

    <h2 class="mb-4">🔥 Admin Dashboard Thriftify</h2>

    <!-- STATS GRID (FIXED) -->
    <div class="row">

        <!-- Revenue -->
        <div class="col-md-3">
            <div class="card p-3 shadow">
                <h5>Total Revenue</h5>
                <h3 class="text-success">
                    Rp <?= number_format($totalRevenue, 0, ',', '.') ?>
                </h3>
            </div>
        </div>

        <!-- Users -->
        <div class="col-md-3">
            <div class="card p-3 shadow">
                <h5>Total Users</h5>
                <h3><?= $users ?></h3>
            </div>
        </div>

        <!-- Sellers -->
        <div class="col-md-3">
            <div class="card p-3 shadow">
                <h5>Total Sellers</h5>
                <h3><?= $sellers ?></h3>
            </div>
        </div>

        <!-- Products -->
        <div class="col-md-3">
            <div class="card p-3 shadow">
                <h5>Total Products</h5>
                <h3><?= $products ?></h3>
            </div>
        </div>

    </div>

    <!-- LATEST ORDERS -->
    <div class="mt-5">

        <h4>🧾 Latest Orders</h4>

        <div class="card shadow-sm mt-3">

            <div class="card-body p-0">

                <table class="table table-striped mb-0">

                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>User</th>
                            <th>Total</th>
                            <th>Date</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if(mysqli_num_rows($latestOrders) > 0): ?>

                        <?php while($row = mysqli_fetch_assoc($latestOrders)) { ?>

                            <tr>
                                <td>#<?= $row['id'] ?></td>
                                <td><?= $row['name'] ?></td>
                                <td>Rp <?= number_format($row['total_amount'], 0, ',', '.') ?></td>
                                <td><?= $row['order_date'] ?></td>
                            </tr>

                        <?php } ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="4" class="text-center text-muted">
                                Belum ada order 😢
                            </td>
                        </tr>

                    <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

</body>
</html>