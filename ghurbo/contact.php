<?php
require_once __DIR__ . '/config/db.php';
$loggedIn = !empty($_SESSION['user_id']);

$errors = [];
$success = false;
$name = $email = $message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = trim($_POST['name'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name === '' || $email === '' || $message === '') {
        $errors[] = 'Please fill in every field.';
    }
    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Enter a valid email address.';
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare('INSERT INTO contact_messages (name, email, message) VALUES (?, ?, ?)');
        $stmt->execute([$name, $email, $message]);
        $success = true;
        $name = $email = $message = '';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Contact · Ghurbo</title>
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
    <span class="hero-eyebrow">Get in touch</span>
    <h1>We'd love to hear from you.</h1>
    <p class="lead">Questions about a trip, a booking, or a partnership — send us a note.</p>
  </div>
</header>

<section class="section">
  <div class="container">
    <div class="contact-layout">
      <div class="auth-card" style="box-shadow:var(--shadow); margin:0;">
        <?php if ($success): ?>
          <div class="alert alert-success">Thanks — your message has been sent. We'll reply within a day.</div>
        <?php endif; ?>
        <?php if (!empty($errors)): ?>
          <div class="alert alert-error"><?php foreach ($errors as $err): ?><?= h($err) ?><br><?php endforeach; ?></div>
        <?php endif; ?>

        <form method="POST" action="contact.php">
          <div class="field">
            <label for="name">Name</label>
            <input type="text" id="name" name="name" value="<?= h($name) ?>" required>
          </div>
          <div class="field">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?= h($email) ?>" required>
          </div>
          <div class="field">
            <label for="message">Message</label>
            <textarea id="message" name="message" rows="5" required><?= h($message) ?></textarea>
          </div>
          <button type="submit" class="btn btn-primary btn-full">Send message</button>
        </form>
      </div>

      <div>
        <div class="contact-info-card">
          <h3>Ghurbo HQ</h3>
          <div class="row">📍 Dhaka, Bangladesh</div>
          <div class="row">✉️ hello@ghurbo.com</div>
          <div class="row">📞 +880 1XXX-XXXXXX</div>
          <div class="row">🕐 Sun–Thu, 10am–6pm</div>
        </div>
        <div class="map-embed">
          <iframe src="https://www.google.com/maps?q=Dhaka,Bangladesh&output=embed" loading="lazy" title="Ghurbo location map"></iframe>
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
