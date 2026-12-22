<?php
require_once __DIR__ . '/partials/_header.php';
?>
<section class="hero rounded-4 p-5 mb-4">
  <div class="row align-items-center">
    <div class="col-lg-7">
      <span class="badge bg-warning text-dark mb-3">Fresh • Simple • Convenient</span>
      <h1 class="display-5 fw-bold">Welcome to RX Supermarket</h1>
      <p class="lead">Organise your grocery products in one easy-to-use place.</p>
      <?php if (!empty($_SESSION['loggedin'])): ?>
        <a class="btn btn-success btn-lg" href="dashboard.php">Open Dashboard</a>
      <?php else: ?>
        <a class="btn btn-success btn-lg me-2" href="signup.php">Create Account</a>
        <a class="btn btn-outline-success btn-lg" href="login.php">Login</a>
      <?php endif; ?>
    </div>
    <div class="col-lg-5 text-center mt-4 mt-lg-0">
      <div class="hero-icon">🛒</div>
    </div>
  </div>
</section>
<div class="row g-3">
  <div class="col-md-4"><div class="feature-card"><div class="fs-1">🥦</div><h5>Manage Groceries</h5><p class="mb-0">Save product names, categories, prices and quantities.</p></div></div>
  <div class="col-md-4"><div class="feature-card"><div class="fs-1">🔒</div><h5>Private Records</h5><p class="mb-0">Your account can access only the products you created.</p></div></div>
  <div class="col-md-4"><div class="feature-card"><div class="fs-1">✏️</div><h5>Easy Updates</h5><p class="mb-0">Add, view, edit and delete your grocery records.</p></div></div>
</div>
<?php require_once __DIR__ . '/partials/_footer.php'; ?>
