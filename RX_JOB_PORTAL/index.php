<?php
require 'includes/functions.php';
$q = is_string($_GET['q'] ?? null) ? trim($_GET['q']) : '';
$loc = is_string($_GET['location'] ?? null) ? trim($_GET['location']) : '';
$jobs = query("SELECT j.*, c.category_name FROM jobs j LEFT JOIN categories c ON c.id=j.category_id
  WHERE j.status='approved' AND (j.job_title LIKE ? OR j.description LIKE ?) AND j.location LIKE ?
  ORDER BY j.created_at DESC LIMIT 12", ["%$q%", "%$q%", "%$loc%"])->get_result();
include 'includes/header.php';
?>
<section class="navy hero"><div class="container">
  <h1>Find Your Dream Job. Build Your Future.</h1>
  <form class="row g-2 mt-3">
    <div class="col-md-5"><input class="form-control" name="q" placeholder="Job title or keyword" value="<?= e($q) ?>"></div>
    <div class="col-md-4"><input class="form-control" name="location" placeholder="City" value="<?= e($loc) ?>"></div>
    <div class="col-md-3"><button class="btn btn-primary w-100">Search jobs</button></div>
  </form>
</div></section>
<main class="container mt-4">
  <h2 class="h4 mb-3"><?= ($q || $loc) ? 'Search results' : 'Latest jobs' ?></h2>
  <div class="row g-3">
  <?php if (!$jobs->num_rows): ?><p>No jobs match. Try a different keyword or city.</p><?php endif; ?>
  <?php foreach ($jobs as $j): ?>
    <div class="col-md-4"><div class="card h-100"><div class="card-body">
      <h3 class="h5"><?= e($j['job_title']) ?></h3>
      <p class="mb-1"><?= e($j['company_name']) ?>, <?= e($j['location']) ?></p>
      <p class="mb-2 text-primary"><?= e($j['salary']) ?></p>
      <span class="badge text-bg-light"><?= e($j['job_type']) ?></span>
      <span class="badge text-bg-light"><?= e($j['category_name']) ?></span>
      <p class="small mt-2 mb-0"><?= e($j['description']) ?></p>
    </div></div></div>
  <?php endforeach; ?>
  </div>
</main>
<?php include 'includes/footer.php'; ?>
