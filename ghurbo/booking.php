<?php
require_once __DIR__ . '/config/db.php';
require_login();

$id = (int)($_GET['id'] ?? $_POST['destination_id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM destinations WHERE id = ?');
$stmt->execute([$id]);
$destination = $stmt->fetch();

if (!$destination) {
    header('Location: index.php');
    exit;
}

$errors = [];
$guests = 1;
$travelDate = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $guests     = max(1, (int)($_POST['guests'] ?? 1));
    $travelDate = trim($_POST['travel_date'] ?? '');

    $today = date('Y-m-d');
    if ($travelDate === '' || $travelDate < $today) {
        $errors[] = 'Please choose a valid, upcoming travel date.';
    }
    if ($guests < 1 || $guests > 20) {
        $errors[] = 'Guests must be between 1 and 20.';
    }

    if (empty($errors)) {
        $total = $guests * (float)$destination['price'];

        $insert = $pdo->prepare(
            'INSERT INTO bookings (user_id, destination_id, travel_date, guests, total_price, status)
             VALUES (?, ?, ?, ?, ?, "pending")'
        );
        $insert->execute([
            $_SESSION['user_id'],
            $destination['id'],
            $travelDate,
            $guests,
            $total,
        ]);
        $newBookingId = $pdo->lastInsertId();

        // Record a matching payment (Cash on Arrival by default; admin marks it paid on approval)
        $payInsert = $pdo->prepare(
            'INSERT INTO payments (booking_id, amount, method, status) VALUES (?, ?, "Cash on Arrival", "pending")'
        );
        $payInsert->execute([$newBookingId, $total]);

        header('Location: confirmation.php?booking_id=' . $newBookingId);
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Book <?= h($destination['name']) ?> · Ghurbo</title>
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
    <div class="section-head" style="margin-bottom:32px;">
      <span class="eyebrow">Reserve your spot</span>
      <h2><?= h($destination['name']) ?></h2>
      <p>📍 <?= h($destination['location']) ?></p>
    </div>

    <div class="booking-layout">
      <div class="auth-card" style="box-shadow:var(--shadow);">
        <?php if (!empty($errors)): ?>
          <div class="alert alert-error">
            <?php foreach ($errors as $err): ?><?= h($err) ?><br><?php endforeach; ?>
          </div>
        <?php endif; ?>

        <form method="POST" action="booking.php?id=<?= (int)$destination['id'] ?>">
          <input type="hidden" name="destination_id" value="<?= (int)$destination['id'] ?>">

          <div class="field">
            <label for="travel_date">Travel date</label>
            <input type="date" id="travel_date" name="travel_date" value="<?= h($travelDate) ?>" required>
          </div>

          <div class="field">
            <label for="guests">Number of guests</label>
            <input type="number" id="guests" name="guests" min="1" max="20" value="<?= (int)$guests ?>" required>
            <div class="hint">Up to 20 guests per booking.</div>
          </div>

          <button type="submit" class="btn btn-primary btn-full">Confirm booking</button>
        </form>
      </div>

      <div class="summary-card">
        <h3>Trip summary</h3>
        <div class="summary-row"><span>Price per person</span><span>৳<?= number_format((float)$destination['price']) ?></span></div>
        <div class="summary-row total">
          <span>Estimated total</span>
          <span id="live-total" data-unit-price="<?= (float)$destination['price'] ?>">৳<?= number_format((float)$destination['price'] * $guests) ?></span>
        </div>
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
