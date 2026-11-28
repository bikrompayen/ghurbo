<?php
require_once __DIR__ . '/config/db.php';

$destinations = $pdo->query('SELECT * FROM destinations ORDER BY created_at DESC')->fetchAll();
$loggedIn = !empty($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Ghurbo — Wander, Booked Simply</title>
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

<header class="hero">
  <div class="hero-inner">
    <span class="hero-eyebrow">Ghurbo · ঘুরবো · "we will wander"</span>
    <h1>Book the trip you keep talking about.</h1>
    <p class="lead">Handpicked stays and journeys across Bangladesh — from mangrove tides to hill-tract trails, booked in a few clicks.</p>
    <div class="hero-actions">
      <a href="#destinations" class="btn btn-primary">Browse destinations</a>
      <?php if (!$loggedIn): ?>
        <a href="signup.php" class="btn btn-outline">Create an account</a>
      <?php endif; ?>
    </div>
  </div>
</header>

<div class="container">
  <div class="search-bar">
    <input type="text" id="destination-search" placeholder="Search by destination, location, or vibe...">
  </div>
</div>

<section class="section" id="destinations">
  <div class="container">
    <div class="section-head">
      <span class="eyebrow">Where to next</span>
      <h2>Featured destinations</h2>
      <p>Every trip includes a local guide, transport, and a stamped confirmation the moment you book.</p>
    </div>

    <?php if (empty($destinations)): ?>
      <div class="empty-state">
        <h3>No destinations yet</h3>
        <p>Check back soon — new trips are added regularly.</p>
      </div>
    <?php else: ?>
      <div class="grid">
        <?php foreach ($destinations as $d): ?>
          <div class="card" data-search-item="<?= h($d['name'] . ' ' . $d['location']) ?>">
            <div class="card-media">
              <img src="<?= h(image_url($d['image'])) ?>" alt="<?= h($d['name']) ?>">
              <div class="stamp">
                <small>from</small>
                <span class="amt">৳<?= number_format((float)$d['price']) ?></span>
              </div>
            </div>
            <div class="card-body">
              <span class="location">📍 <?= h($d['location']) ?></span>
              <h3><?= h($d['name']) ?></h3>
              <p style="font-size:0.82rem; color:var(--teal); font-weight:600; margin-bottom:2px;">⭐ <?= h($d['rating'] ?? '4.5') ?> · ⏱ <?= h($d['duration'] ?? '3 Days, 2 Nights') ?></p>
              <p><?= h(mb_strimwidth($d['description'], 0, 100, '…')) ?></p>
              <div class="card-footer">
                <a href="destination.php?id=<?= (int)$d['id'] ?>" class="btn btn-dark">View trip</a>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<footer>
  <div class="container">
    <span class="brand">Ghurbo</span> — plan less, wander more.
  </div>
</footer>

<script src="script.js"></script>
</body>
</html>
