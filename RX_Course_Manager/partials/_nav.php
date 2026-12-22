<nav class="navbar navbar-expand-lg navbar-dark app-navbar"><div class="container">
<a class="navbar-brand fw-bold" href="index.php">RX Course Manager</a>
<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav"><span class="navbar-toggler-icon"></span></button>
<div class="collapse navbar-collapse" id="nav"><ul class="navbar-nav ms-auto">
<?php if(!empty($_SESSION['loggedin'])): ?>
<li class="nav-item"><a class="nav-link" href="dashboard.php">Dashboard</a></li><li class="nav-item"><a class="nav-link" href="add_course.php">Add Course</a></li>
<li class="nav-item"><span class="nav-link">Hi, <?= htmlspecialchars($_SESSION['username']) ?></span></li><li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
<?php else: ?><li class="nav-item"><a class="nav-link" href="login.php">Login</a></li><li class="nav-item"><a class="nav-link" href="signup.php">Signup</a></li><?php endif; ?>
</ul></div></div></nav>
