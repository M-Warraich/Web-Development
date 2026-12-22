<?php require_once __DIR__.'/partials/_header.php'; ?>
<section class="hero rounded-4 p-4 p-lg-5 mb-4"><div class="row align-items-center"><div class="col-lg-8">
<span class="badge text-bg-success mb-3">LEARN • ORGANISE • GROW</span><h1 class="display-5 fw-bold">Manage your learning journey.</h1>
<p class="lead text-secondary">Organise your online course records in one simple dashboard.</p>
<?php if(!empty($_SESSION['loggedin'])): ?><a class="btn btn-success btn-lg" href="dashboard.php">Open Dashboard</a>
<?php else: ?><a class="btn btn-success btn-lg me-2" href="signup.php">Get Started</a><a class="btn btn-outline-success btn-lg" href="login.php">Login</a><?php endif; ?>
</div><div class="col-lg-4 text-center display-1">🎓</div></div></section>
<div class="row g-3"><div class="col-md-4"><div class="feature"><h5>📚 Organise Courses</h5><p>Save titles, descriptions, categories and durations.</p></div></div>
<div class="col-md-4"><div class="feature"><h5>📈 Track Status</h5><p>Mark courses Active, Draft or Completed.</p></div></div>
<div class="col-md-4"><div class="feature"><h5>🔐 Private Dashboard</h5><p>Only you can manage your course records.</p></div></div></div>
<?php require __DIR__.'/partials/_footer.php'; ?>
