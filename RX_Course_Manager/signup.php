<?php
require_once __DIR__.'/partials/_dbconnect.php'; if(session_status()===PHP_SESSION_NONE) session_start();
if(!empty($_SESSION['loggedin'])) { header('Location: dashboard.php'); exit; }
$msg=''; $type='danger';
if($_SERVER['REQUEST_METHOD']==='POST') {
 $u=trim($_POST['username']??''); $p=$_POST['password']??''; $c=$_POST['confirm_password']??'';
 if($u===''||$p===''||$c==='') $msg='Please fill in every field.';
 elseif($p!==$c) $msg='Passwords do not match.';
 elseif(strlen($p)<8) $msg='Password must be at least 8 characters.';
 else {
  $q=mysqli_prepare($conn,'SELECT sno FROM users WHERE username=?'); mysqli_stmt_bind_param($q,'s',$u); mysqli_stmt_execute($q); $r=mysqli_stmt_get_result($q);
  if(mysqli_num_rows($r)>0) $msg='Username already exists.';
  else { $hash=password_hash($p,PASSWORD_DEFAULT); $ins=mysqli_prepare($conn,'INSERT INTO users(username,password) VALUES(?,?)'); mysqli_stmt_bind_param($ins,'ss',$u,$hash);
   if(mysqli_stmt_execute($ins)) { $msg='Account created successfully. You can now log in.'; $type='success'; } else $msg='Could not create account.';
   mysqli_stmt_close($ins);
  } mysqli_stmt_close($q);
 }
}
$pageTitle='Signup - RX Course Manager'; require __DIR__.'/partials/_header.php'; ?>
<div class="form-card mx-auto"><h2>Create Account</h2><?php if($msg): ?><div class="alert alert-<?= $type ?>"><?= htmlspecialchars($msg) ?></div><?php endif; ?>
<form method="post"><div class="mb-3"><label class="form-label">Username</label><input class="form-control" name="username" maxlength="100" value="<?= htmlspecialchars($_POST['username']??'') ?>" required></div>
<div class="mb-3"><label class="form-label">Password</label><input class="form-control" type="password" name="password" minlength="8" required></div>
<div class="mb-3"><label class="form-label">Confirm Password</label><input class="form-control" type="password" name="confirm_password" required></div>
<button class="btn btn-success w-100">Sign Up</button></form><p class="mt-3">Already registered? <a href="login.php">Login</a></p></div>
<?php require __DIR__.'/partials/_footer.php'; ?>
