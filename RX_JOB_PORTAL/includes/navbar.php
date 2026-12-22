<nav class="navbar navbar-dark navy"><div class="container">
  <a class="navbar-brand fw-bold" href="<?= BASE ?>index.php">RX JOB PORTAL</a>
  <div class="d-flex gap-2 align-items-center">
  <?php if (!empty($_SESSION['user'])): ?>
    <?php if ($_SESSION["user"]["role"] !== "seeker"): ?><a class="btn btn-sm btn-primary" href="<?= BASE . e($_SESSION["user"]["role"]) ?>/dashboard.php">Dashboard</a><?php endif; ?>
    <span class="text-white small"><?= e($_SESSION['user']['name']) ?></span>
    <form method="post" action="<?= BASE ?>logout.php"><?= csrf_field() ?><button class="btn btn-sm btn-outline-light">Log out</button></form>
  <?php else: ?>
    <a class="btn btn-sm btn-outline-light" href="<?= BASE ?>login.php">Log in</a>
    <a class="btn btn-sm btn-primary" href="<?= BASE ?>register.php">Register</a>
  <?php endif; ?>
  </div>
</div></nav>
