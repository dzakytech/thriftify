<?php if(session_status() === PHP_SESSION_NONE) session_start(); ?>

<nav class="navbar navbar-expand-lg bg-white shadow-sm sticky-top">

<div class="container">

<a class="navbar-brand fw-bold" href="index.php">
Thriftify
</a>

<button class="navbar-toggler"
data-bs-toggle="collapse"
data-bs-target="#menu">

<span class="navbar-toggler-icon"></span>

</button>

<div class="collapse navbar-collapse" id="menu">

<ul class="navbar-nav ms-auto">

<li class="nav-item">
<a class="nav-link" href="index.php">Home</a>
</li>

<li class="nav-item">
<a class="nav-link" href="shop.php">Shop</a>
</li>

<li class="nav-item">
<a class="nav-link" href="auth/login.php">Login</a>
</li>

<li class="nav-item">
<a class="nav-link" href="wishlist.php">
Wishlist
</a>
</li>

<li class="nav-item">
    <a class="nav-link" href="cart.php">
        Cart
    </a>
</li>

<li class="nav-item">
    <a class="nav-link" href="orders.php">
        Orders
    </a>
</li>

<?php if(isset($_SESSION['role']) && $_SESSION['role'] == 'seller'): ?>

<li class="nav-item">
    <a class="nav-link" href="seller/dashboard.php">
        Dashboard
    </a>
</li>

<?php endif; ?>
</ul>

</div>

</div>
</nav>