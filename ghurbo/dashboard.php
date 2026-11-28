<?php
require_once __DIR__ . '/config/db.php';
require_login();

$stmt = $pdo->prepare(
    'SELECT b.*, d.name AS destination_name, d.location, d.image
     FROM bookings b
     JOIN destinations d ON d.id = b.destination_id
     WHERE b.user_id = ?
     ORDER BY b.travel_date DESC'
);
$stmt->execute([$_SESSION['user_id']]);
$bookings = $stmt->fetchAll();

$totalTrips = count($bookings);
$upcoming = 0;
$totalSpent = 0;
$today = date('Y-m-d');
foreach ($bookings as $b) {
    if ($b['status'] === 'confirmed' && $b['travel_date'] >= $today) $upcoming++;
    if ($b['status'] === 'confirmed') $totalSpent += (float)$b['total_price'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My trips · Ghurbo</title>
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
      <li><a href="dashboard.php">My trips</a></li>
      <li><a href="logout.php">Log out</a></li>
    </ul>
  </div>
</nav>

<div class="page-head">
  <div class="container">
    <h1>Welcome back, <?= h($_SESSION['user_name']) ?> 👋</h1>
    <p>Here's everything you've booked with Ghurbo.</p>
  </div>
</div>

<div class="container">
  <div class="stats-row">
    <div class="stat-card">
      <div class="num"><?= $totalTrips ?></div>
      <div class="label">Total bookings</div>
    </div>
    <div class="stat-card">
      <div class="num"><?= $upcoming ?></div>
      <div class="label">Upcoming trips</div>
    </div>
    <div class="stat-card">
      <div class="num">৳<?= number_format($totalSpent) ?></div>
      <div class="label">Total spent</div>
    </div>
  </div>

  <div class="section-head" style="text-align:left; margin:0 0 20px;">
    <h2 style="font-size:1.5rem;">Your bookings</h2>
  </div>

  <?php if (empty($bookings)): ?>
    <div class="empty-state">
      <h3>No trips booked yet</h3>
      <p>Your next adventure is one click away.</p>
      <a href="index.php" class="btn btn-primary">Browse destinations</a>
    </div>
  <?php else: ?>
    <?php foreach ($bookings as $b): ?>
      <div class="booking-row">
        <div class="thumb"><img src="<?= h(image_url($b['image'])) ?>" alt=""></div>
        <div class="info">
          <h4><?= h($b['destination_name']) ?></h4>
          <div class="meta">📍 <?= h($b['location']) ?> · <?= date('d M Y', strtotime($b['travel_date'])) ?> · <?= (int)$b['guests'] ?> guest<?= $b['guests'] > 1 ? 's' : '' ?></div>
        </div>
        <div class="meta" style="font-weight:700; color:var(--teal-dark);">৳<?= number_format((float)$b['total_price']) ?></div>
        <span class="badge badge-<?= h($b['status']) ?>"><?= h(ucfirst($b['status'])) ?></span>
        <a href="confirmation.php?booking_id=<?= (int)$b['id'] ?>" class="btn btn-dark">View ticket</a>
        <?php if ($b['status'] === 'confirmed'): ?>
          <a href="receipt.php?booking_id=<?= (int)$b['id'] ?>" class="btn btn-outline" style="color:var(--teal); border-color:var(--teal);">Receipt</a>
        <?php endif; ?>
      </div>
    <?php endforeach; ?>
  <?php endif; ?>
</div>

<footer>
  <div class="container"><span class="brand">Ghurbo</span> — plan less, wander more.</div>
</footer>

<script src="script.js"></script>
</body>
</html>
