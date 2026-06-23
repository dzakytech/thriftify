<?php
include '../config/database.php';
include 'auth_check.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

// AMBIL SEMUA PRODUCTS + SELLER NAME
$products = mysqli_query($conn, "
SELECT 
    products.*,
    users.name AS seller_name
FROM products
JOIN users ON users.id = products.seller_id
ORDER BY products.created_at DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Products - Thriftify</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-4">

    <!-- NAV -->
    <div class="mb-3">
        <a href="dashboard.php" class="btn btn-outline-primary btn-sm">Dashboard</a>
        <a href="products.php" class="btn btn-dark btn-sm">Products</a>
    </div>

    <h2 class="mb-4">📦 All Products</h2>

    <div class="card shadow-sm">

        <div class="card-body p-0">

            <table class="table table-striped mb-0">

                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Condition</th>
                        <th>Seller</th>
                        <th>Created</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                <?php if(mysqli_num_rows($products) > 0): ?>

                    <?php while($p = mysqli_fetch_assoc($products)) { ?>

                        <tr>
                            <td>#<?= $p['id'] ?></td>
                            <td><?= $p['product_name'] ?></td>
                            <td>Rp <?= number_format($p['price'], 0, ',', '.') ?></td>
                            <td><?= $p['stock'] ?></td>
                            <td><?= $p['condition_status'] ?></td>
                            <td><?= $p['seller_name'] ?></td>
                            <td><?= $p['created_at'] ?></td>

                            <td>
                                <a href="delete_product.php?id=<?= $p['id'] ?>"
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Yakin mau hapus product ini?')">
                                   Delete
                                </a>
                                <a href="edit_product.php?id=<?= $p['id'] ?>"
                                class="btn btn-primary btn-sm">
                                  Edit
                                </a>
                            </td>
                        </tr>

                    <?php } ?>

                <?php else: ?>

                    <tr>
                        <td colspan="8" class="text-center text-muted">
                            Belum ada produk 😢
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