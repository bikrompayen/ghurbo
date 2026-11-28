<?php
require_once __DIR__ . '/config/db.php';
require_login();

$bookingId = (int)($_GET['booking_id'] ?? 0);

$stmt = $pdo->prepare(
    'SELECT b.*, d.name AS destination_name, d.location, p.amount, p.method, p.status AS payment_status
     FROM bookings b
     JOIN destinations d ON d.id = b.destination_id
     LEFT JOIN payments p ON p.booking_id = b.id
     WHERE b.id = ? AND b.user_id = ? AND b.status = "confirmed"'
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
<title>Receipt #<?= str_pad($booking['id'], 5, '0', STR_PAD_LEFT) ?> · Ghurbo</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<nav class="navbar no-print">
  <div class="container">
    <a href="index.php" class="brand">Ghur<span>bo</span></a>
    <button class="nav-toggle" aria-label="Toggle menu">&#9776;</button>
    <ul class="nav-links">
      <li><a href="dashboard.php">My trips</a></li>
      <li><a href="logout.php">Log out</a></li>
    </ul>
  </div>
</nav>

<section class="section">
  <div class="container">
    <div class="text-center no-print" style="margin-bottom:24px;">
      <button onclick="window.print()" class="btn btn-primary">🖨️ Print / Save as PDF</button>
      <a href="dashboard.php" class="btn btn-dark">&larr; Back to my trips</a>
    </div>

    <div class="ticket" style="max-width:640px;">
      <div class="ticket-main">
        <div style="display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:20px;">
          <div>
            <div class="brand" style="color:var(--teal); font-size:1.4rem;">Ghur<span style="color:var(--amber);">bo</span></div>
            <small style="color:rgba(22,38,42,0.55);">Official Payment Receipt</small>
          </div>
          <div style="text-align:right;">
            <div style="font-weight:700;">#<?= str_pad($booking['id'], 5, '0', STR_PAD_LEFT) ?></div>
            <small style="color:rgba(22,38,42,0.55);"><?= date('d M Y') ?></small>
          </div>
        </div>

        <h3><?= h($booking['destination_name']) ?></h3>
        <p style="color:rgba(22,38,42,0.6); margin-top:-6px;">📍 <?= h($booking['location']) ?></p>

        <ul class="detail-list">
          <li><span>Traveler</span><span><?= h($_SESSION['user_name']) ?></span></li>
          <li><span>Travel date</span><span><?= date('d M Y', strtotime($booking['travel_date'])) ?></span></li>
          <li><span>Guests</span><span><?= (int)$booking['guests'] ?></span></li>
          <li><span>Payment method</span><span><?= h($booking['method'] ?? 'Cash on Arrival') ?></span></li>
          <li><span>Payment status</span><span><?= h(ucfirst($booking['payment_status'] ?? 'pending')) ?></span></li>
          <li><span><strong>Total amount</strong></span><span><strong>৳<?= number_format((float)$booking['total_price']) ?></strong></span></li>
        </ul>

        <p style="font-size:0.82rem; color:rgba(22,38,42,0.5); margin-top:24px;">This receipt confirms your Ghurbo booking. Please keep it for your records and present it (digital or printed) to your guide on arrival.</p>
      </div>
    </div>
  </div>
</section>

<footer class="no-print">
  <div class="container"><span class="brand">Ghurbo</span> — plan less, wander more.</div>
</footer>

</body>
</html>
