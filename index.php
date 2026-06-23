<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>

<style>
.hero {
  min-height: 100vh;
  background-image: url('assets/images/hero.png');
  background-size: cover;
  background-position: center right;
  position: relative;
}

.hero::before {
  content: '';
  position: absolute;
  inset: 0;
  background: linear-gradient(
    to right,
    rgba(255,255,255,0.75) 30%,
    rgba(255,255,255,0.0) 70%
  );
}

.hero .container {
  position: relative;
  z-index: 1;
}

.hero img {
  display: none;
}

.category-card {
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 2rem;
    background: white;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    cursor: pointer;
    transition: transform 0.2s, box-shadow 0.2s;
    height: 100px;
}

.category-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 6px 16px rgba(0,0,0,0.12);
}
</style>

<section class="hero">
<div class="container">
<div class="row align-items-center">

<div class="col-lg-6">

<h1>
Find Unique Fashion Pieces
Without Breaking The Planet
</h1>

<p>
Buy and sell second-hand fashion
from trusted thrift lovers.
</p>

<a href="shop.php" class="btn btn-purple">
Start Shopping
</a>

</div>

<div class="col-lg-6">
<img src="assets/images/hero.png" class="img-fluid">
</div>

</div>
</div>
</section>

<section class="categories py-5">
<div class="container">

<h2 class="mb-4">Featured Categories</h2>

<div class="row g-3">

    <div class="col-md-3">
    <a href="shop.php?category=Oversized Tee" class="text-decoration-none text-dark">
    <div class="category-card">👕 Oversized Tee</div>
    </a>
    </div>

    <div class="col-md-3">
    <a href="shop.php?category=Jacket" class="text-decoration-none text-dark">
    <div class="category-card">🧥 Jacket</div>
    </a>
    </div>

    <div class="col-md-3">
    <a href="shop.php?category=Sneakers" class="text-decoration-none text-dark">
    <div class="category-card">👟 Sneakers</div>
    </a>
    </div>

    <div class="col-md-3">
    <a href="shop.php?category=Y2K" class="text-decoration-none text-dark">
    <div class="category-card">✨ Y2K</div>
    </a>
    </div>

</div>

</div>
</section>

<?php include 'includes/footer.php'; ?>