<?php
require_once __DIR__.'/auth.php'; require_once __DIR__.'/partials/_dbconnect.php'; $uid=(int)$_SESSION['user_id']; $search=trim($_GET['search']??'');
if($search!=='') { $like='%'.$search.'%'; $q=mysqli_prepare($conn,'SELECT * FROM courses WHERE user_id=? AND (course_title LIKE ? OR category LIKE ?) ORDER BY sno DESC'); mysqli_stmt_bind_param($q,'iss',$uid,$like,$like); }
else { $q=mysqli_prepare($conn,'SELECT * FROM courses WHERE user_id=? ORDER BY sno DESC'); mysqli_stmt_bind_param($q,'i',$uid); }
mysqli_stmt_execute($q); $courses=mysqli_stmt_get_result($q);
$countsQ=mysqli_prepare($conn,"SELECT COUNT(*) total, SUM(status='Active') active_count, SUM(status='Completed') completed_count FROM courses WHERE user_id=?"); mysqli_stmt_bind_param($countsQ,'i',$uid); mysqli_stmt_execute($countsQ); $counts=mysqli_fetch_assoc(mysqli_stmt_get_result($countsQ)); mysqli_stmt_close($countsQ);
$pageTitle='Dashboard - RX Course Manager'; require __DIR__.'/partials/_header.php'; ?>
<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4"><div><h2>My Courses</h2><p class="text-secondary mb-0">Welcome, <?= htmlspecialchars($_SESSION['username']) ?></p></div><a class="btn btn-success" href="add_course.php">+ Add Course</a></div>
<?php if(!empty($_SESSION['flash'])): ?><div class="alert alert-<?= htmlspecialchars($_SESSION['flash_type']??'success') ?>"><?= htmlspecialchars($_SESSION['flash']) ?></div><?php unset($_SESSION['flash'],$_SESSION['flash_type']); endif; ?>
<div class="row g-3 mb-4"><?php foreach(['Total Courses'=>'total','Active Courses'=>'active_count','Completed Courses'=>'completed_count'] as $label=>$key): ?><div class="col-md-4"><div class="stat"><span><?= $label ?></span><strong><?= (int)($counts[$key]??0) ?></strong></div></div><?php endforeach; ?></div>
<form class="d-flex gap-2 mb-3" method="get"><input class="form-control" name="search" placeholder="Search title or category" value="<?= htmlspecialchars($search) ?>"><button class="btn btn-outline-success">Search</button><a class="btn btn-outline-secondary" href="dashboard.php">Clear</a></form>
<div class="row g-3">
<?php if(mysqli_num_rows($courses)>0): while($c=mysqli_fetch_assoc($courses)): ?>
<div class="col-lg-6"><div class="course-card h-100"><div class="d-flex justify-content-between"><span class="category"><?= htmlspecialchars($c['category']) ?></span><span class="badge text-bg-<?= $c['status']==='Completed'?'success':($c['status']==='Draft'?'secondary':'primary') ?>"><?= htmlspecialchars($c['status']) ?></span></div>
<h5 class="mt-3"><?= htmlspecialchars($c['course_title']) ?></h5><p class="text-secondary"><?= nl2br(htmlspecialchars($c['description'])) ?></p><div class="small text-secondary">Duration: <?= htmlspecialchars($c['duration']) ?> · Added <?= htmlspecialchars(date('d M Y',strtotime($c['dt']))) ?></div>
<div class="mt-3 d-flex gap-2"><a class="btn btn-sm btn-outline-primary" href="edit_course.php?id=<?= (int)$c['sno'] ?>">Edit</a><a class="btn btn-sm btn-outline-danger" href="delete_course.php?id=<?= (int)$c['sno'] ?>" onclick="return confirmDelete()">Delete</a></div></div></div>
<?php endwhile; else: ?><div class="col-12"><div class="empty"><h5>No courses found</h5><p>Add your first course or change your search.</p><a href="add_course.php" class="btn btn-success">Add Course</a></div></div><?php endif; ?>
</div><?php mysqli_stmt_close($q); require __DIR__.'/partials/_footer.php'; ?>
