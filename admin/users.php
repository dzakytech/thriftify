<?php
include '../config/database.php';
include 'auth_check.php';

$users = mysqli_query($conn, "SELECT * FROM users ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Users - Thriftify</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<!-- NAV -->
<nav class="navbar navbar-light bg-white shadow-sm mb-4">
    <div class="container">

        <a class="navbar-brand fw-bold" href="dashboard.php">🛒 Thriftify Admin</a>

        <div>
            <a href="dashboard.php" class="btn btn-outline-primary btn-sm">Dashboard</a>
            <a href="products.php" class="btn btn-outline-dark btn-sm">Products</a>
            <a href="users.php" class="btn btn-dark btn-sm">Users</a>
        </div>

    </div>
</nav>

<div class="container">

    <h2 class="mb-3">👥 All Users</h2>

    <div class="card shadow-sm">

        <div class="card-body p-0">

            <table class="table table-striped mb-0">

                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                <?php while($u = mysqli_fetch_assoc($users)) { ?>

                    <tr>
                        <td>#<?= $u['id'] ?></td>
                        <td><?= $u['name'] ?></td>
                        <td><?= $u['email'] ?></td>
                        <td>
                            <span class="badge bg-secondary">
                                <?= $u['role'] ?>
                            </span>
                        </td>
                        <td>
                            <a href="delete_user.php?id=<?= $u['id'] ?>"
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('Hapus user ini?')">
                               Delete
                            </a>
                            <a href="ban_user.php?id=<?= $u['id'] ?>"
                            class="btn btn-warning btn-sm"
                            onclick="return confirm('Ban user ini?')">
                              Ban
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