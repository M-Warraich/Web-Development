<?php
require '../includes/auth.php'; require_role('admin');
$s = query("SELECT (SELECT COUNT(*) FROM users WHERE role='employer') Employers,
 (SELECT COUNT(*) FROM users WHERE role='seeker') Seekers, (SELECT COUNT(*) FROM jobs) Jobs,
 (SELECT COUNT(*) FROM jobs WHERE status='pending') Pending, (SELECT COUNT(*) FROM applications) Applications")->get_result()->fetch_assoc();
include '../includes/header.php';
?>
<main class="container mt-4">
  <h1 class="h3">Admin dashboard</h1>
  <div class="row g-3 my-2"><?php foreach ($s as $label=>$n): ?>
    <div class="col-6 col-md"><div class="card card-body"><span><?= $label ?></span><strong class="h2 mb-0"><?= (int)$n ?></strong></div></div>
  <?php endforeach; ?></div>
  <a class="btn btn-primary" href="jobs.php">Review jobs</a>
  <a class="btn btn-outline-primary" href="categories.php">Categories</a>
</main>
<?php include '../includes/footer.php'; ?>
