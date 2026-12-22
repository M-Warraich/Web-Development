<?php
require '../includes/auth.php'; require_role('admin');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $a = post('action');
    if ($a === 'delete') query('DELETE FROM jobs WHERE id=?', [post('id')]);
    elseif (in_array($a, ['approved','rejected'], true)) query('UPDATE jobs SET status=? WHERE id=?', [$a, post('id')]);
    redirect('admin/jobs.php');
}
$jobs = query("SELECT * FROM jobs ORDER BY status='pending' DESC, created_at DESC")->get_result();
include '../includes/header.php';
?>
<main class="container mt-4">
  <h1 class="h3">Job posts</h1>
  <?php foreach ($jobs as $j): ?>
  <div class="card card-body mb-3">
    <h2 class="h5"><?= e($j['job_title']) ?> (<?= e($j['status']) ?>)</h2>
    <p class="mb-1"><?= e($j['company_name']) ?>, <?= e($j['location']) ?>, <?= e($j['salary']) ?></p>
    <p class="small"><?= nl2br(e($j['description'] . "\n" . $j['requirements'])) ?></p>
    <div class="d-flex gap-2">
    <?php foreach (['approved'=>['Approve','success'],'rejected'=>['Reject','warning'],'delete'=>['Delete','danger']] as $a=>$b): ?>
      <form method="post" <?= $a==='delete'?'data-confirm="Delete this job?"':'' ?>><?= csrf_field() ?><input type="hidden" name="id" value="<?= $j['id'] ?>">
        <button class="btn btn-sm btn-<?= $b[1] ?>" name="action" value="<?= $a ?>"><?= $b[0] ?></button></form>
    <?php endforeach; ?>
    </div>
  </div>
  <?php endforeach; ?>
</main>
<?php include '../includes/footer.php'; ?>
