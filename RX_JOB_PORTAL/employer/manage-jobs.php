<?php
require '../includes/auth.php'; require_role('employer');
$me = $_SESSION['user']['id'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    query('DELETE FROM jobs WHERE id=? AND employer_id=?', [post('id'), $me]);
    redirect('employer/manage-jobs.php');
}
$jobs = query('SELECT * FROM jobs WHERE employer_id=? ORDER BY created_at DESC', [$me])->get_result();
include '../includes/header.php';
?>
<main class="container mt-4">
  <h1 class="h3">My jobs</h1>
  <?php if (isset($_GET['saved'])): ?><div class="alert alert-success">Job saved. It appears publicly after admin approval.</div><?php endif; ?>
  <a class="btn btn-primary mb-3" href="post-job.php">Post a job</a>
  <div class="table-responsive card"><table class="table mb-0">
    <tr><th>Title</th><th>Location</th><th>Status</th><th>Actions</th></tr>
    <?php foreach ($jobs as $j): ?><tr>
      <td><?= e($j['job_title']) ?></td><td><?= e($j['location']) ?></td><td><?= e(ucfirst($j['status'])) ?></td>
      <td class="d-flex gap-2"><a class="btn btn-sm btn-outline-primary" href="post-job.php?id=<?= $j['id'] ?>">Edit</a>
        <form method="post" data-confirm="Delete this job and its applications?"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $j['id'] ?>"><button class="btn btn-sm btn-outline-danger">Delete</button></form></td>
    </tr><?php endforeach; ?>
  </table></div>
</main>
<?php include '../includes/footer.php'; ?>
