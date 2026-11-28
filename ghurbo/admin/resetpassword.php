<?php
require_once __DIR__ . '/../config/db.php';

$secret = 'Ghurbo-Reset-7f3a91c2';
$configured = $secret !== 'CHANGE_ME_BEFORE_USE';
$errors = [];
$done = false;
$deleted = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!$configured) {
        $errors[] = 'Set a random value for $secret in this file first.';
    } elseif (!hash_equals($secret, (string)($_POST['secret'] ?? ''))) {
        $errors[] = 'Invalid reset key.';
    } else {
        $password = (string)($_POST['password'] ?? '');
        $confirm  = (string)($_POST['confirm'] ?? '');

        if (strlen($password) < 8) {
            $errors[] = 'Password must be at least 8 characters.';
        }
        if ($password !== $confirm) {
            $errors[] = 'Passwords do not match.';
        }

        if (empty($errors)) {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $pdo->prepare('UPDATE admins SET password = ? WHERE email = ?')->execute([$hash, 'admin@ghurbo.com']);
            $deleted = @unlink(__FILE__);
            $done = true;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Reset admin password · Ghurbo Admin</title>
<link rel="stylesheet" href="../style.css">
</head>
<body>

<div class="auth-wrap" style="background: var(--ink);">
  <div class="auth-card">
    <span class="eyebrow">Ghurbo Admin</span>
    <h2>Reset admin password</h2>

    <?php if ($done): ?>
      <div class="alert alert-success">
        Password updated. Log in at <a href="login.php" style="text-decoration:underline;">admin/login.php</a> with <strong>admin@ghurbo.com</strong> and your new password.<br>
        <?= $deleted ? 'This file has been removed.' : 'Delete admin/resetpassword.php manually now.' ?>
      </div>
    <?php else: ?>
      <?php if (!empty($errors)): ?>
        <div class="alert alert-error"><?php foreach ($errors as $err): ?><?= h($err) ?><br><?php endforeach; ?></div>
      <?php endif; ?>

      <?php if (!$configured): ?>
        <div class="alert alert-error">
          Open <strong>admin/resetpassword.php</strong> and replace <code>CHANGE_ME_BEFORE_USE</code> with a random key before using this page.
        </div>
      <?php endif; ?>

      <form method="POST" novalidate>
        <div class="field">
          <label for="secret">Reset key</label>
          <input type="password" id="secret" name="secret" required>
        </div>
        <div class="field">
          <label for="password">New password</label>
          <input type="password" id="password" name="password" required>
          <div class="hint">At least 8 characters.</div>
        </div>
        <div class="field">
          <label for="confirm">Confirm new password</label>
          <input type="password" id="confirm" name="confirm" required>
        </div>
        <button type="submit" class="btn btn-primary btn-full">Reset password</button>
      </form>
    <?php endif; ?>

    <div class="auth-foot">
      <a href="../index.php">&larr; Back to site</a>
    </div>
  </div>
</div>

</body>
</html>
