<?php
require_once __DIR__ . '/config/db.php';
$loggedIn = !empty($_SESSION['user_id']);
$destinationCount = (int)$pdo->query('SELECT COUNT(*) FROM destinations')->fetchColumn();
$travelerCount = (int)$pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>About · Ghurbo</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<nav class="navbar">
  <div class="container">
    <a href="index.php" class="brand">Ghur<span>bo</span></a>
    <button class="nav-toggle" aria-label="Toggle menu">&#9776;</button>
    <ul class="nav-links">
      <li><a href="index.php">Destinations</a></li>
      <li><a href="about.php">About</a></li>
      <li><a href="contact.php">Contact</a></li>
      <?php if ($loggedIn): ?>
        <li><a href="dashboard.php">My trips</a></li>
        <li><a href="logout.php">Log out</a></li>
      <?php else: ?>
        <li><a href="login.php">Log in</a></li>
        <li><a href="signup.php" class="btn btn-outline">Sign up</a></li>
      <?php endif; ?>
    </ul>
  </div>
</nav>

<header class="hero" style="padding-bottom:70px;">
  <div class="hero-inner">
    <span class="hero-eyebrow">About Ghurbo</span>
    <h1>Wandering, made simple.</h1>
    <p class="lead">We're a small team based in Dhaka putting together trips across Bangladesh that we'd actually want to go on ourselves.</p>
  </div>
</header>

<div class="container">
  <div class="stats-row" style="margin-top:-46px;">
    <div class="stat-card">
      <div class="num"><?= $destinationCount ?></div>
      <div class="label">Curated destinations</div>
    </div>
    <div class="stat-card">
      <div class="num"><?= $travelerCount ?></div>
      <div class="label">Registered travelers</div>
    </div>
    <div class="stat-card">
      <div class="num">100%</div>
      <div class="label">Local guides</div>
    </div>
  </div>
</div>

<section class="section">
  <div class="container content-block">
    <h2>Our story</h2>
    <p>Ghurbo (ঘুরবো — "we will wander") started with a simple frustration: planning a trip inside Bangladesh usually meant piecing together transport, guides, and stays from a dozen different sources. We wanted one place where every trip is already thought through, priced clearly, and bookable in a few clicks.</p>

    <h2>How we pick destinations</h2>
    <p>Every trip on Ghurbo is scouted by our team first. We work directly with local guides and homestays, so the price you see includes transport and a guide, not just a room.</p>

    <h2>What happens after you book</h2>
    <p>Your booking starts as pending while our team confirms availability with the local guide, usually within a few hours. Once confirmed, you'll see a ticket-style confirmation and a downloadable receipt on your dashboard.</p>
  </div>
</section>

<footer>
  <div class="container"><span class="brand">Ghurbo</span> — plan less, wander more.</div>
</footer>

<script src="script.js"></script>
</body>
</html>
