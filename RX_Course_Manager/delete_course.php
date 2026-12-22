<?php
require_once __DIR__.'/auth.php'; require_once __DIR__.'/partials/_dbconnect.php';
$id=filter_input(INPUT_GET,'id',FILTER_VALIDATE_INT); $uid=(int)$_SESSION['user_id'];
if($id&&$id>0) { $q=mysqli_prepare($conn,'DELETE FROM courses WHERE sno=? AND user_id=?'); mysqli_stmt_bind_param($q,'ii',$id,$uid); mysqli_stmt_execute($q); $deleted=mysqli_stmt_affected_rows($q); mysqli_stmt_close($q);
 $_SESSION['flash']=$deleted?'Course deleted successfully.':'Course not found or you do not own it.'; $_SESSION['flash_type']=$deleted?'success':'warning'; }
header('Location: dashboard.php'); exit;
