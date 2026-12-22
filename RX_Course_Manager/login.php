<?php
require_once __DIR__.'/partials/_dbconnect.php'; if(session_status()===PHP_SESSION_NONE) session_start();
if(!empty($_SESSION['loggedin'])) { header('Location: dashboard.php'); exit; }
$msg='';
if($_SERVER['REQUEST_METHOD']==='POST') {
 $u=trim($_POST['username']??''); $p=$_POST['password']??'';
 if($u===''||$p==='') $msg='Enter your username and password.';
 else {
  $q=mysqli_prepare($conn,'SELECT sno,username,password FROM users WHERE username=?'); mysqli_stmt_bind_param($q,'s',$u); mysqli_stmt_execute($q); $user=mysqli_fetch_assoc(mysqli_stmt_get_result($q));
  if($user && password_verify($p,$user['password'])) {
   session_regenerate_id(true); $_SESSION['loggedin']=true; $_SESSION['user_id']=(int)$user['sno']; $_SESSION['username']=$user['username'];
   file_put_contents(__DIR__.'/login_log.txt',date('Y-m-d H:i:s').' - '.$user['username'].PHP_EOL,FILE_APPEND|LOCK_EX);
   header('Location: dashboard.php'); exit;
  } else $msg='Incorrect username or password.';
  mysqli_stmt_close($q);
 }
}
$pageTitle='Login - RX Course Manager'; require __DIR__.'/partials/_header.php'; ?>
<div class="form-card mx-auto"><h2>Welcome Back</h2><?php if($msg): ?><div class="alert alert-danger"><?= htmlspecialchars($msg) ?></div><?php endif; ?>
<form method="post"><div class="mb-3"><label class="form-label">Username</label><input class="form-control" name="username" value="<?= htmlspecialchars($_POST['username']??'') ?>" required></div>
<div class="mb-3"><label class="form-label">Password</label><input class="form-control" type="password" name="password" required></div><button class="btn btn-success w-100">Login</button></form>
<p class="mt-3">New user? <a href="signup.php">Create account</a></p></div>
<?php require __DIR__.'/partials/_footer.php'; ?>
