<?php
require '../includes/auth.php'; require_role('employer');
$s = query("SELECT COUNT(*) total, COALESCE(SUM(status='approved'),0) approved, COALESCE(SUM(status='pending'),0) pending
  FROM jobs WHERE employer_id=?", [$_SESSION['user']['id']])->get_result()->fetch_assoc();
include '../includes/header.php';
?>
<main class="container mt-4">
  <h1 class="h3">Employer dashboard</h1>
  <div class="row g-3 my-2">
  <?php foreach (['total'=>'Jobs posted','approved'=>'Approved','pending'=>'Waiting for approval'] as $k=>$label): ?>
    <div class="col-md-4"><div class="card card-body"><span><?= $label ?></span><strong class="h2 mb-0"><?= (int)$s[$k] ?></strong></div></div>
  <?php endforeach; ?>
  </div>
  <a class="btn btn-primary" href="post-job.php">Post a job</a>
  <a class="btn btn-outline-primary" href="manage-jobs.php">Manage jobs</a>
  <a class="btn btn-outline-primary" href="profile.php">Company profile</a>
</main>
<?php include '../includes/footer.php'; ?>
