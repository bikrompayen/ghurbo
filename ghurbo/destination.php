<?php
require_once __DIR__ . '/config/db.php';

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM destinations WHERE id = ?');
$stmt->execute([$id]);
$destination = $stmt->fetch();

if (!$destination) {
    http_response_code(404);
}
$loggedIn = !empty($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $destination ? h($destination['name']) . ' · Ghurbo' : 'Trip not found · Ghurbo' ?></title>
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

<?php if (!$destination): ?>
  <div class="section container text-center">
    <h2>Trip not found</h2>
    <p>That destination may have been removed.</p>
    <a href="index.php" class="btn btn-dark">Back to destinations</a>
  </div>
<?php else: ?>

  <header class="hero" style="padding-bottom: 60px;">
    <div class="hero-inner" style="max-width:820px;">
      <span class="hero-eyebrow">📍 <?= h($destination['location']) ?></span>
      <h1><?= h($destination['name']) ?></h1>
    </div>
  </header>

  <section class="section">
    <div class="container">
      <div class="booking-layout">
        <div>
          <img src="<?= h(image_url($destination['image'])) ?>" alt="<?= h($destination['name']) ?>" style="border-radius:14px; box-shadow: var(--shadow); margin-bottom:24px; width:100%; max-height:360px; object-fit:cover;">
          <h3>About this trip</h3>
          <p><?= nl2br(h($destination['description'])) ?></p>
        </div>

        <div class="summary-card">
          <span class="hero-eyebrow" style="color:var(--amber);">Starting from</span>
          <h3>৳<?= number_format((float)$destination['price']) ?> <small style="font-size:0.9rem; font-weight:400;">/ person</small></h3>
          <div class="summary-row"><span>Location</span><span><?= h($destination['location']) ?></span></div>
          <div class="summary-row"><span>Duration</span><span><?= h($destination['duration'] ?? '3 Days, 2 Nights') ?></span></div>
          <div class="summary-row"><span>Rating</span><span>⭐ <?= h($destination['rating'] ?? '4.5') ?></span></div>
          <div class="summary-row"><span>Guide &amp; transport</span><span>Included</span></div>
          <a href="<?= $loggedIn ? 'booking.php?id=' . (int)$destination['id'] : 'login.php' ?>" class="btn btn-primary btn-full" style="margin-top:20px;">
            <?= $loggedIn ? 'Book this trip' : 'Log in to book' ?>
          </a>
        </div>
      </div>
    </div>
  </section>

<?php endif; ?>

<footer>
  <div class="container"><span class="brand">Ghurbo</span> — plan less, wander more.</div>
</footer>

<script src="script.js"></script>
</body>
</html>
