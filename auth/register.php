<?php

include '../config/database.php';

if(isset($_POST['register'])){

    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $role = $_POST['role'];

    $password = password_hash(
        $_POST['password'],
        PASSWORD_DEFAULT
    );

    $check = mysqli_fetch_assoc(mysqli_query($conn, "SELECT id FROM users WHERE email='$email'"));

    if($check){
        $error = "Email sudah terdaftar!";
    } else {
        mysqli_query($conn, "INSERT INTO users (name, email, phone, password, role) 
        VALUES ('$name', '$email', '$phone', '$password', '$role')");

        $user_id = mysqli_insert_id($conn);

        if($role == 'seller'){
            mysqli_query($conn, "INSERT INTO sellers (user_id, shop_name) 
            VALUES ('$user_id', '$name')");
        }

        header("Location: login.php");
        exit;
    }
}

?>

<!DOCTYPE html>
<html>
<head>

    <title>Register - Thriftify</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body class="bg-light">

<div class="container">

    <div class="row justify-content-center mt-5">

        <div class="col-md-6">

            <div class="card shadow border-0 rounded-4 p-4">

                <h2 class="mb-4 text-center">
                    Create Account ✨
                </h2>

                <form method="POST">

                    <div class="mb-3">
                        <label>Name</label>
                        <input type="text"
                        name="name"
                        class="form-control"
                        required>
                    </div>

                    <div class="mb-3">
                        <label>Email</label>
                        <input type="email"
                        name="email"
                        class="form-control"
                        required>
                    </div>

                    <div class="mb-3">
                        <label>Phone</label>
                        <input type="text"
                        name="phone"
                        class="form-control">
                    </div>

                    <div class="mb-3">
                        <label>Password</label>
                        <input type="password"
                        name="password"
                        class="form-control"
                        required>
                    </div>

                    <div class="mb-3">

                        <label>Role</label>

                        <select
                        name="role"
                        class="form-control">

                            <option value="buyer">
                                Buyer
                            </option>

                            <option value="seller">
                                Seller
                            </option>

                        </select>

                    </div>

                    <?php if(isset($error)): ?>
                    <div class="alert alert-danger">
                        <?= $error; ?>
                    </div>
                    <?php endif; ?>

                    <button
                    type="submit"
                    name="register"
                    class="btn btn-dark w-100">

                        Register

                    </button>

                </form>

                <div class="text-center mt-3">

                    Sudah punya akun?

                    <a href="login.php">
                        Login
                    </a>

                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>