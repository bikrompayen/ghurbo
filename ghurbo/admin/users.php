<?php
require_once __DIR__ . '/../config/db.php';
require_admin();

if (isset($_GET['delete'])) {
    $delId = (int)$_GET['delete'];
    $pdo->prepare('DELETE FROM users WHERE id = ?')->execute([$delId]);
    header('Location: users.php?deleted=1');
    exit;
}

$users = $pdo->query(
    'SELECT u.*, COUNT(b.id) AS booking_count
     FROM users u
     LEFT JOIN bookings b ON b.user_id = u.id
     GROUP BY u.id
     ORDER BY u.created_at DESC'
)->fetchAll();

$active = 'users';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Users · Ghurbo Admin</title>
<link rel="stylesheet" href="../style.css">
</head>
<body>

<div class="admin-shell">
  <?php include __DIR__ . '/_sidebar.php'; ?>

  <div class="admin-main">
    <div class="admin-topbar"><h1>Users</h1></div>

    <div class="admin-content">
      <?php if (isset($_GET['deleted'])): ?>
        <div class="alert alert-success">User deleted.</div>
      <?php endif; ?>

      <div class="panel">
        <?php if (empty($users)): ?>
          <p style="color:rgba(22,38,42,0.6);">No users registered yet.</p>
        <?php else: ?>
          <table class="data-table">
            <thead>
              <tr><th>Name</th><th>Email</th><th>Joined</th><th>Bookings</th><th>Actions</th></tr>
            </thead>
            <tbody>
              <?php foreach ($users as $u): ?>
                <tr>
                  <td><?= h($u['name']) ?></td>
                  <td><?= h($u['email']) ?></td>
                  <td><?= date('d M Y', strtotime($u['created_at'])) ?></td>
                  <td><?= (int)$u['booking_count'] ?></td>
                  <td class="row-actions">
                    <a href="users.php?delete=<?= (int)$u['id'] ?>" class="btn btn-delete btn-sm"
                       onclick="return confirm('Delete this user and all their bookings?');">Delete</a>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

</body>
</html>
