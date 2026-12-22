<?php
// Adds a new job, or edits one when ?id= is given
require '../includes/auth.php'; require_role('employer');
$me = $_SESSION['user']['id'];
$id = (int)($_GET['id'] ?? 0);
$types = ['Full-time','Part-time','Contract','Internship','Remote'];
$fields = ['job_title','category_id','location','salary','job_type','description','requirements'];
$job = array_fill_keys($fields, '');
if ($id) { // employer_id check: only your own job can be edited
    $job = query('SELECT * FROM jobs WHERE id=? AND employer_id=?', [$id, $me])->get_result()->fetch_assoc();
    if (!$job) die('Job not found.');
}
$cats = query('SELECT id,category_name FROM categories ORDER BY category_name')->get_result()->fetch_all(MYSQLI_ASSOC);
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    foreach ($fields as $f) $job[$f] = post($f);
    if ($job['job_title']==='' || $job['location']==='' || $job['description']==='') $error = 'Enter a title, location and description.';
    elseif (!in_array($job['job_type'], $types, true) || !in_array($job['category_id'], array_column($cats,'id'))) $error = 'Choose a valid category and job type.';
    else {
        $data = array_map(fn($f) => $job[$f], $fields);
        if ($id) { // edited jobs need approval again
            query("UPDATE jobs SET job_title=?,category_id=?,location=?,salary=?,job_type=?,description=?,requirements=?,status='pending'
              WHERE id=? AND employer_id=?", [...$data, $id, $me]);
        } else {
            query('INSERT INTO jobs(job_title,category_id,location,salary,job_type,description,requirements,employer_id,company_name)
              VALUES(?,?,?,?,?,?,?,?,?)', [...$data, $me, $_SESSION['user']['name']]);
        }
        redirect('employer/manage-jobs.php?saved=1');
    }
}
include '../includes/header.php';
?>
<main class="container mt-4" style="max-width:700px"><div class="card card-body p-4">
  <h1 class="h4"><?= $id ? 'Edit job' : 'Post a job' ?></h1>
  <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
  <form method="post"><?= csrf_field() ?>
    <input class="form-control mb-2" name="job_title" placeholder="Job title" maxlength="150" required value="<?= e($job['job_title']) ?>">
    <select class="form-select mb-2" name="category_id"><?php foreach ($cats as $c): ?>
      <option value="<?= $c['id'] ?>" <?= $c['id']==$job['category_id']?'selected':'' ?>><?= e($c['category_name']) ?></option><?php endforeach; ?></select>
    <input class="form-control mb-2" name="location" placeholder="City" maxlength="100" required value="<?= e($job['location']) ?>">
    <input class="form-control mb-2" name="salary" placeholder="Salary" maxlength="80" value="<?= e($job['salary']) ?>">
    <select class="form-select mb-2" name="job_type"><?php foreach ($types as $t): ?>
      <option <?= $t===$job['job_type']?'selected':'' ?>><?= $t ?></option><?php endforeach; ?></select>
    <textarea class="form-control mb-2" name="description" rows="4" placeholder="Description" required><?= e($job['description']) ?></textarea>
    <textarea class="form-control mb-3" name="requirements" rows="3" placeholder="Requirements"><?= e($job['requirements']) ?></textarea>
    <button class="btn btn-primary">Save job</button>
  </form>
</div></main>
<?php include '../includes/footer.php'; ?>
