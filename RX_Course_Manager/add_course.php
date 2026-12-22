<?php
require_once __DIR__.'/auth.php'; require_once __DIR__.'/partials/_dbconnect.php';
$cats=['Web Development','Programming','Design','Business','Marketing','Data Science','Other']; $states=['Active','Draft','Completed']; $msg='';
if($_SERVER['REQUEST_METHOD']==='POST') {
 $t=trim($_POST['course_title']??''); $d=trim($_POST['description']??''); $c=trim($_POST['category']??''); $du=trim($_POST['duration']??''); $s=trim($_POST['status']??'');
 if($t===''||$d===''||$c===''||$du===''||$s==='') $msg='Please complete every field.';
 elseif(!in_array($c,$cats,true)||!in_array($s,$states,true)) $msg='Choose a valid category and status.';
 elseif(strlen($t)>150||strlen($du)>50) $msg='Title or duration is too long.';
 else { $uid=(int)$_SESSION['user_id']; $q=mysqli_prepare($conn,'INSERT INTO courses(user_id,course_title,description,category,duration,status) VALUES(?,?,?,?,?,?)'); mysqli_stmt_bind_param($q,'isssss',$uid,$t,$d,$c,$du,$s);
  if(mysqli_stmt_execute($q)) { $_SESSION['flash']='Course added successfully.'; $_SESSION['flash_type']='success'; header('Location: dashboard.php'); exit; } else $msg='Could not save course.'; mysqli_stmt_close($q);
 }
}
$pageTitle='Add Course'; require __DIR__.'/partials/_header.php'; ?>
<div class="form-card mx-auto"><h2>Add Course</h2><?php if($msg): ?><div class="alert alert-danger"><?= htmlspecialchars($msg) ?></div><?php endif; ?>
<form method="post"><div class="mb-3"><label class="form-label">Course title</label><input class="form-control" name="course_title" maxlength="150" value="<?= htmlspecialchars($_POST['course_title']??'') ?>" required></div>
<div class="mb-3"><label class="form-label">Description</label><textarea class="form-control" name="description" rows="4" required><?= htmlspecialchars($_POST['description']??'') ?></textarea></div>
<div class="mb-3"><label class="form-label">Category</label><select class="form-select" name="category" required><option value="">Select category</option><?php foreach($cats as $cat): ?><option <?= (($_POST['category']??'')===$cat?'selected':'') ?>><?= htmlspecialchars($cat) ?></option><?php endforeach; ?></select></div>
<div class="mb-3"><label class="form-label">Duration</label><input class="form-control" name="duration" maxlength="50" placeholder="e.g. 6 weeks" value="<?= htmlspecialchars($_POST['duration']??'') ?>" required></div>
<div class="mb-3"><label class="form-label">Status</label><select class="form-select" name="status"><?php foreach($states as $st): ?><option <?= (($_POST['status']??'Active')===$st?'selected':'') ?>><?= $st ?></option><?php endforeach; ?></select></div>
<button class="btn btn-success">Save Course</button> <a class="btn btn-outline-secondary" href="dashboard.php">Cancel</a></form></div>
<?php require __DIR__.'/partials/_footer.php'; ?>
