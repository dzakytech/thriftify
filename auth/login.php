<?php
session_start();
include '../config/database.php';

$error = '';

if(isset($_POST['login'])){

    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $query = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");

    if(mysqli_num_rows($query) > 0){

        $user = mysqli_fetch_assoc($query);

        // =========================
        // TEMP LOGIN (PLAIN TEXT + HASH SUPPORT)
        // =========================
        $isValid = false;

        if ($password === $user['password']) {
            $isValid = true; // plain text (sementara)
        }

        if (password_verify($password, $user['password'])) {
            $isValid = true; // hash (future proof)
        }

        if ($isValid) {

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['role'] = $user['role'];

            // REDIRECT BY ROLE
            if($user['role'] == 'admin'){
                header("Location: ../admin/dashboard.php");
            }
            elseif($user['role'] == 'seller'){
                header("Location: ../seller/dashboard.php");
            }
            else{
                header("Location: ../index.php");
            }

            exit;

        } else {
            $error = "Password salah!";
        }

    } else {
        $error = "Email tidak ditemukan!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login - Thriftify</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container">
    <div class="row justify-content-center mt-5">

        <div class="col-md-5">

            <div class="card shadow border-0 rounded-4 p-4">

                <h2 class="text-center mb-4">Welcome Back 👋</h2>

                <?php if($error != ''): ?>
                    <div class="alert alert-danger">
                        <?= $error ?>
                    </div>
                <?php endif; ?>

                <form method="POST">

                    <div class="mb-3">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>

                    <button type="submit" name="login" class="btn btn-dark w-100">
                        Login
                    </button>

                </form>

                <div class="text-center mt-3">
                    Belum punya akun?
                    <a href="register.php">Register</a>
                </div>

            </div>

        </div>

    </div>
</div>

</body>
</html>