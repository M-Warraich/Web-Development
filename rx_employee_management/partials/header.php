<?php /* expects: $page_title, $active */ ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($page_title ?? 'Dashboard') ?> | RX Employee Management</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="layout">
<?php include __DIR__ . '/sidebar.php'; ?>
<div class="main">
  <header class="topbar">
    <button class="menu-btn" id="menuBtn" aria-label="Toggle menu">&#9776;</button>
    <h1><?= e($page_title ?? '') ?></h1>
    <div class="user">&#128100; <?= e($_SESSION['admin_username'] ?? 'Admin') ?></div>
  </header>
  <div class="content">
  <?php if (!empty($_SESSION['flash'])): [$ft, $fm] = $_SESSION['flash']; unset($_SESSION['flash']); ?>
    <div class="alert alert-<?= e($ft) ?>"><?= e($fm) ?></div>
  <?php endif; ?>
