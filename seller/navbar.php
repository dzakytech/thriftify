<?php if(session_status() === PHP_SESSION_NONE) session_start(); ?>

<nav class="navbar navbar-expand-lg bg-white shadow-sm sticky-top">
<div class="container">

<a class="navbar-brand fw-bold" href="../seller/dashboard.php">Thriftify</a>

<button class="navbar-toggler"
data-bs-toggle="collapse"
data-bs-target="#menu">
<span class="navbar-toggler-icon"></span>
</button>

<div class="collapse navbar-collapse" id="menu">
<ul class="navbar-nav ms-auto">

<li class="nav-item">
<a class="nav-link" href="../seller/dashboard.php">Home</a>
</li>

<li class="nav-item">
<a class="nav-link" href="../shop.php">Shop</a>
</li>

<li class="nav-item">
<a class="nav-link" href="../seller/reviews.php">Reviews</a>
</li>


<li class="nav-item">
<a class="nav-link text-danger" href="../auth/logout.php">Logout</a>
</li>


</ul>
</div>
</div>
</nav>