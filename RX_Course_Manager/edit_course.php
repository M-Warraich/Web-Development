<?php
require_once __DIR__.'/auth.php'; require_once __DIR__.'/partials/_dbconnect.php'; $uid=(int)$_SESSION['user_id']; $id=filter_input(INPUT_GET,'id',FILTER_VALIDATE_INT);
if(!$id||$id<1) { header('Location: dashboard.php'); exit; }
$cats=['Web Development','Programming','Design','Business','Marketing','Data Science','Other']; $states=['Active','Draft','Completed'];
$q=mysqli_prepare($conn,'SELECT * FROM courses WHERE sno=? AND user_id=?'); mysqli_stmt_bind_param($q,'ii',$id,$uid); mysqli_stmt_execute($q); $course=mysqli_fetch_assoc(mysqli_stmt_get_result($q)); mysqli_stmt_close($q);
if(!$course) { http_response_code(404); exit('Course not found.'); }
$msg='';
if($_SERVER['REQUEST_METHOD']==='POST') {
 $t=trim($_POST['course_title']??''); $d=trim($_POST['description']??''); $c=trim($_POST['category']??''); $du=trim($_POST['duration']??''); $s=trim($_POST['status']??'');
 if($t===''||$d===''||$c===''||$du===''||$s==='') $msg='Please complete every field.';
 elseif(!in_array($c,$cats,true)||!in_array($s,$states,true)) $msg='Choose a valid category and status.';
 elseif(strlen($t)>150||strlen($du)>50) $msg='Title or duration is too long.';
 else { $up=mysqli_prepare($conn,'UPDATE courses SET course_title=?,description=?,category=?,duration=?,status=? WHERE sno=? AND user_id=?'); mysqli_stmt_bind_param($up,'sssssii',$t,$d,$c,$du,$s,$id,$uid);
  if(mysqli_stmt_execute($up)) { $_SESSION['flash']='Course updated successfully.'; $_SESSION['flash_type']='success'; mysqli_stmt_close($up); header('Location: dashboard.php'); exit; } else $msg='Could not update course.'; mysqli_stmt_close($up);
 }
 $course=['course_title'=>$t,'description'=>$d,'category'=>$c,'duration'=>$du,'status'=>$s];
}
$pageTitle='Edit Course'; require __DIR__.'/partials/_header.php'; ?>
<div class="form-card mx-auto"><h2>Edit Course</h2><?php if($msg): ?><div class="alert alert-danger"><?= htmlspecialchars($msg) ?></div><?php endif; ?>
<form method="post"><div class="mb-3"><label class="form-label">Course title</label><input class="form-control" name="course_title" maxlength="150" value="<?= htmlspecialchars($course['course_title']) ?>" required></div>
<div class="mb-3"><label class="form-label">Description</label><textarea class="form-control" name="description" rows="4" required><?= htmlspecialchars($course['description']) ?></textarea></div>
<div class="mb-3"><label class="form-label">Category</label><select class="form-select" name="category"><?php foreach($cats as $cat): ?><option <?= $course['category']===$cat?'selected':'' ?>><?= htmlspecialchars($cat) ?></option><?php endforeach; ?></select></div>
<div class="mb-3"><label class="form-label">Duration</label><input class="form-control" name="duration" maxlength="50" value="<?= htmlspecialchars($course['duration']) ?>" required></div>
<div class="mb-3"><label class="form-label">Status</label><select class="form-select" name="status"><?php foreach($states as $st): ?><option <?= $course['status']===$st?'selected':'' ?>><?= $st ?></option><?php endforeach; ?></select></div>
<button class="btn btn-success">Update Course</button> <a class="btn btn-outline-secondary" href="dashboard.php">Cancel</a></form></div>
<?php require __DIR__.'/partials/_footer.php'; ?>
