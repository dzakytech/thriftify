<?php
session_start();
include '../config/database.php';

/* ======================
   AUTH CHECK
====================== */
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'seller'){
    header("Location: ../index.php");
    exit;
}

$user_id = $_SESSION['user_id'];

/* ======================
   GET SELLER ID
====================== */
$seller_query = mysqli_query($conn, "
SELECT * FROM sellers WHERE user_id='$user_id'
");

$seller = mysqli_fetch_assoc($seller_query);

if(!$seller){
    die("Seller tidak ditemukan");
}

$seller_id = $seller['id'];

/* ======================
   STATISTIK
====================== */
$totalProducts = mysqli_fetch_assoc(mysqli_query($conn, "
SELECT COUNT(*) as total 
FROM products 
WHERE seller_id = $seller_id
"))['total'] ?? 0;

$totalOrders = mysqli_fetch_assoc(mysqli_query($conn, "
SELECT COUNT(DISTINCT order_details.order_id) as total
FROM order_details
JOIN products ON products.id = order_details.product_id
WHERE products.seller_id = $seller_id
"))['total'] ?? 0;

$totalRevenue = mysqli_fetch_assoc(mysqli_query($conn, "
SELECT COALESCE(SUM(order_details.price * order_details.quantity),0) as total
FROM order_details
JOIN products ON products.id = order_details.product_id
WHERE products.seller_id = $seller_id
"))['total'] ?? 0;

/* ======================
   MY PRODUCTS
====================== */
$product_query = mysqli_query($conn, "
SELECT *
FROM products
WHERE seller_id='$seller_id'
ORDER BY id DESC
");
?>

<?php include '../includes/header.php'; ?>
<?php include 'navbar.php'; ?>

<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2>🧑‍💼 Seller Dashboard</h2>

        <a href="add_product.php" class="btn btn-purple">
            + Add Product
        </a>
        <a href="orders.php" class="btn btn-outline-primary btn-sm">
    Orders
</a>

    </div>

    <!-- ======================
         STATISTIK
    ====================== -->
    <div class="row mb-4">

        <div class="col-md-4">
            <div class="card shadow-sm p-3">
                <h6>Total Products</h6>
                <h3><?= $totalProducts ?></h3>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm p-3">
                <h6>Total Orders</h6>
                <h3><?= $totalOrders ?></h3>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm p-3">
                <h6>Total Revenue</h6>
                <h3 class="text-success">
                    Rp <?= number_format($totalRevenue,0,',','.') ?>
                </h3>
            </div>
        </div>

    </div>

    <!-- ======================
         PRODUCTS
    ====================== -->
    <div class="card shadow-sm border-0">

        <div class="card-body">

            <table class="table">

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                <?php if(mysqli_num_rows($product_query) > 0): ?>

                    <?php while($row = mysqli_fetch_assoc($product_query)): ?>

                        <tr>
                            <td><?= $row['id']; ?></td>
                            <td><?= $row['product_name']; ?></td>
                            <td>Rp <?= number_format($row['price']); ?></td>
                            <td><?= $row['stock']; ?></td>
                            <td>

                                <a href="edit_product.php?id=<?= $row['id']; ?>"
                                   class="btn btn-warning btn-sm">
                                    Edit
                                </a>

                                <a href="delete_product.php?id=<?= $row['id']; ?>"
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Delete this product?')">
                                    🗑 Delete
                                </a>

                            </td>
                        </tr>

                    <?php endwhile; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="5" class="text-center text-muted">
                            Belum ada produk 😢
                        </td>
                    </tr>

                <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

<?php include '../includes/footer.php'; ?>