<?php
require_once __DIR__ . '/../config/db.php';
require_admin();

$totalUsers = (int)$pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
$totalBookings = (int)$pdo->query('SELECT COUNT(*) FROM bookings')->fetchColumn();
$pendingBookings = (int)$pdo->query("SELECT COUNT(*) FROM bookings WHERE status='pending'")->fetchColumn();
$revenue = (float)$pdo->query("SELECT COALESCE(SUM(total_price),0) FROM bookings WHERE status='confirmed'")->fetchColumn();

$recent = $pdo->query(
    'SELECT b.id, b.status, b.travel_date, b.total_price, u.name AS user_name, d.name AS destination_name
     FROM bookings b
     JOIN users u ON u.id = b.user_id
     JOIN destinations d ON d.id = b.destination_id
     ORDER BY b.created_at DESC LIMIT 8'
)->fetchAll();

$active = 'dashboard';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard · Ghurbo</title>
<link rel="stylesheet" href="../style.css">
</head>
<body>

<div class="admin-shell">
  <?php include __DIR__ . '/_sidebar.php'; ?>

  <div class="admin-main">
    <div class="admin-topbar">
      <h1>Dashboard</h1>
      <span>👋 <?= h($_SESSION['admin_name']) ?></span>
    </div>

    <div class="admin-content">
      <div class="admin-stats">
        <div class="admin-stat">
          <div class="num"><?= $totalUsers ?></div>
          <div class="label">Total Users</div>
        </div>
        <div class="admin-stat sea">
          <div class="num"><?= $totalBookings ?></div>
          <div class="label">Total Bookings</div>
        </div>
        <div class="admin-stat amber">
          <div class="num"><?= $pendingBookings ?></div>
          <div class="label">Pending Bookings</div>
        </div>
        <div class="admin-stat coral">
          <div class="num">৳<?= number_format($revenue) ?></div>
          <div class="label">Revenue (confirmed)</div>
        </div>
      </div>

      <div class="panel">
        <div class="panel-head">
          <h2>Recent bookings</h2>
          <a href="bookings.php" class="btn btn-dark btn-sm">Manage all</a>
        </div>

        <?php if (empty($recent)): ?>
          <p style="color:rgba(22,38,42,0.6);">No bookings yet.</p>
        <?php else: ?>
          <table class="data-table">
            <thead>
              <tr><th>ID</th><th>User</th><th>Destination</th><th>Date</th><th>Total</th><th>Status</th></tr>
            </thead>
            <tbody>
              <?php foreach ($recent as $r): ?>
                <tr>
                  <td>#<?= str_pad($r['id'], 4, '0', STR_PAD_LEFT) ?></td>
                  <td><?= h($r['user_name']) ?></td>
                  <td><?= h($r['destination_name']) ?></td>
                  <td><?= date('d M Y', strtotime($r['travel_date'])) ?></td>
                  <td>৳<?= number_format((float)$r['total_price']) ?></td>
                  <td><span class="badge badge-<?= h($r['status']) ?>"><?= h(ucfirst($r['status'])) ?></span></td>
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
