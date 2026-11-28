<?php
require_once __DIR__ . '/../config/db.php';
require_admin();

$payments = $pdo->query(
    'SELECT p.*, u.name AS user_name, d.name AS destination_name, b.travel_date
     FROM payments p
     JOIN bookings b ON b.id = p.booking_id
     JOIN users u ON u.id = b.user_id
     JOIN destinations d ON d.id = b.destination_id
     ORDER BY p.created_at DESC'
)->fetchAll();

$totalPaid = 0;
$totalPending = 0;
foreach ($payments as $p) {
    if ($p['status'] === 'paid') $totalPaid += (float)$p['amount'];
    if ($p['status'] === 'pending') $totalPending += (float)$p['amount'];
}

$active = 'payments';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Payments · Ghurbo Admin</title>
<link rel="stylesheet" href="../style.css">
</head>
<body>

<div class="admin-shell">
  <?php include __DIR__ . '/_sidebar.php'; ?>

  <div class="admin-main">
    <div class="admin-topbar"><h1>Payments</h1></div>

    <div class="admin-content">
      <div class="admin-stats">
        <div class="admin-stat sea">
          <div class="num">৳<?= number_format($totalPaid) ?></div>
          <div class="label">Collected</div>
        </div>
        <div class="admin-stat amber">
          <div class="num">৳<?= number_format($totalPending) ?></div>
          <div class="label">Pending collection</div>
        </div>
      </div>

      <div class="panel">
        <?php if (empty($payments)): ?>
          <p style="color:rgba(22,38,42,0.6);">No payments recorded yet.</p>
        <?php else: ?>
          <table class="data-table">
            <thead>
              <tr><th>User</th><th>Destination</th><th>Travel date</th><th>Method</th><th>Amount</th><th>Status</th></tr>
            </thead>
            <tbody>
              <?php foreach ($payments as $p): ?>
                <tr>
                  <td><?= h($p['user_name']) ?></td>
                  <td><?= h($p['destination_name']) ?></td>
                  <td><?= date('d M Y', strtotime($p['travel_date'])) ?></td>
                  <td><?= h($p['method']) ?></td>
                  <td>৳<?= number_format((float)$p['amount']) ?></td>
                  <td><span class="badge badge-<?= $p['status']==='paid' ? 'confirmed' : ($p['status']==='refunded' ? 'cancelled' : 'pending') ?>"><?= h(ucfirst($p['status'])) ?></span></td>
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
