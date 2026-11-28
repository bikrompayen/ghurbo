<?php
require_once __DIR__ . '/config/db.php';
require_login();

$bookingId = (int)($_GET['booking_id'] ?? 0);

$stmt = $pdo->prepare(
    'SELECT b.*, d.name AS destination_name, d.location, d.image
     FROM bookings b
     JOIN destinations d ON d.id = b.destination_id
     WHERE b.id = ? AND b.user_id = ?'
);
$stmt->execute([$bookingId, $_SESSION['user_id']]);
$booking = $stmt->fetch();

if (!$booking) {
    header('Location: dashboard.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Booking confirmed · Ghurbo</title>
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

<section class="section">
  <div class="container">
    <div class="text-center" style="margin-bottom:32px;">
      <div class="check-badge" style="margin:0 auto 18px;">&#10003;</div>
      <?php if ($booking['status'] === 'pending'): ?>
        <h2>Booking received!</h2>
        <p>Our team will review and confirm it shortly. You'll see the status update on your dashboard.</p>
      <?php else: ?>
        <h2>You're all set!</h2>
        <p>A confirmation has been saved to your dashboard.</p>
      <?php endif; ?>
    </div>

    <div class="ticket">
      <div class="ticket-main">
        <span class="location" style="color:var(--teal); font-weight:700; font-size:0.8rem; text-transform:uppercase; letter-spacing:1px;">
          📍 <?= h($booking['location']) ?>
        </span>
        <h3 style="margin-top:6px;"><?= h($booking['destination_name']) ?></h3>

        <ul class="detail-list">
          <li><span>Traveler</span><span><?= h($_SESSION['user_name']) ?></span></li>
          <li><span>Travel date</span><span><?= date('d M Y', strtotime($booking['travel_date'])) ?></span></li>
          <li><span>Guests</span><span><?= (int)$booking['guests'] ?></span></li>
          <li><span>Total</span><span>৳<?= number_format((float)$booking['total_price']) ?></span></li>
          <li><span>Status</span><span><span class="badge badge-<?= h($booking['status']) ?>"><?= h(ucfirst($booking['status'])) ?></span></span></li>
        </ul>

        <div class="row-actions">
          <a href="dashboard.php" class="btn btn-dark">Go to my trips</a>
          <?php if ($booking['status'] === 'confirmed'): ?>
            <a href="receipt.php?booking_id=<?= (int)$booking['id'] ?>" class="btn btn-primary">View receipt</a>
          <?php endif; ?>
        </div>
      </div>
      <div class="ticket-stub">
        <small>Booking ref</small>
        <div class="code">#<?= str_pad($booking['id'], 5, '0', STR_PAD_LEFT) ?></div>
        <small>GHURBO</small>
      </div>
    </div>
  </div>
</section>

<footer>
  <div class="container"><span class="brand">Ghurbo</span> — plan less, wander more.</div>
</footer>

<script src="script.js"></script>
</body>
</html>
