<?php
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
$pageTitle = $pageTitle ?? 'Django Girls';
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Django Girls student learning and technology community project">
  <title><?= e($pageTitle) ?> | Django Girls</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="site-header">
  <div class="nav-wrap">
    <a class="brand" href="index.php" aria-label="Django Girls home">
      <span class="brand-symbol" aria-hidden="true"><i></i><i></i><i></i></span>
      <span>Django<span class="brand-light">Girls</span></span>
    </a>
    <button class="menu-toggle" type="button" aria-label="Toggle navigation" aria-expanded="false">☰</button>
    <nav class="main-nav" aria-label="Main navigation">
      <a href="index.php">Home</a>
      <a href="index.php#about">About</a>
      <a href="index.php#programs">Programs</a>
      <a href="index.php#community">Community</a>
      <?php if (!empty($_SESSION['user_id'])): ?>
        <a href="dashboard.php">Dashboard</a>
        <a class="nav-pill" href="logout.php">Log out</a>
      <?php else: ?>
        <a href="login.php">Login</a>
        <a class="nav-pill" href="register.php">Sign Up</a>
      <?php endif; ?>
    </nav>
  </div>
</header>
