<?php
require_once __DIR__ . '/../config/db.php';
require_admin();

if (isset($_GET['action'], $_GET['id'])) {
    $bookingId = (int)$_GET['id'];
    $action = $_GET['action'];

    if ($action === 'approve') {
        $pdo->prepare("UPDATE bookings SET status='confirmed' WHERE id=?")->execute([$bookingId]);
        // Mark the linked payment as paid once a booking is approved
        $pdo->prepare("UPDATE payments SET status='paid' WHERE booking_id=?")->execute([$bookingId]);
    } elseif ($action === 'reject') {
        $pdo->prepare("UPDATE bookings SET status='rejected' WHERE id=?")->execute([$bookingId]);
    } elseif ($action === 'delete') {
        $pdo->prepare('DELETE FROM bookings WHERE id=?')->execute([$bookingId]);
    }
    header('Location: bookings.php');
    exit;
}

$filter = $_GET['status'] ?? 'all';
$sql = 'SELECT b.*, u.name AS user_name, u.email AS user_email, d.name AS destination_name
        FROM bookings b
        JOIN users u ON u.id = b.user_id
        JOIN destinations d ON d.id = b.destination_id';
$params = [];
if (in_array($filter, ['pending', 'confirmed', 'rejected', 'cancelled'], true)) {
    $sql .= ' WHERE b.status = ?';
    $params[] = $filter;
}
$sql .= ' ORDER BY b.created_at DESC';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$bookings = $stmt->fetchAll();

$active = 'bookings';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Bookings · Ghurbo Admin</title>
<link rel="stylesheet" href="../style.css">
</head>
<body>

<div class="admin-shell">
  <?php include __DIR__ . '/_sidebar.php'; ?>

  <div class="admin-main">
    <div class="admin-topbar">
      <h1>Bookings</h1>
    </div>

    <div class="admin-content">
      <div class="panel">
        <div class="panel-head">
          <h2>All bookings</h2>
          <div class="row-actions">
            <a href="bookings.php?status=all" class="btn btn-sm <?= $filter==='all'?'btn-dark':'btn-delete' ?>">All</a>
            <a href="bookings.php?status=pending" class="btn btn-sm <?= $filter==='pending'?'btn-dark':'btn-delete' ?>">Pending</a>
            <a href="bookings.php?status=confirmed" class="btn btn-sm <?= $filter==='confirmed'?'btn-dark':'btn-delete' ?>">Confirmed</a>
            <a href="bookings.php?status=rejected" class="btn btn-sm <?= $filter==='rejected'?'btn-dark':'btn-delete' ?>">Rejected</a>
          </div>
        </div>

        <?php if (empty($bookings)): ?>
          <p style="color:rgba(22,38,42,0.6);">No bookings found for this filter.</p>
        <?php else: ?>
          <table class="data-table">
            <thead>
              <tr><th>ID</th><th>User</th><th>Destination</th><th>Date</th><th>Guests</th><th>Total</th><th>Status</th><th>Actions</th></tr>
            </thead>
            <tbody>
              <?php foreach ($bookings as $b): ?>
                <tr>
                  <td>#<?= str_pad($b['id'], 4, '0', STR_PAD_LEFT) ?></td>
                  <td><?= h($b['user_name']) ?><br><small style="color:rgba(22,38,42,0.5);"><?= h($b['user_email']) ?></small></td>
                  <td><?= h($b['destination_name']) ?></td>
                  <td><?= date('d M Y', strtotime($b['travel_date'])) ?></td>
                  <td><?= (int)$b['guests'] ?></td>
                  <td>৳<?= number_format((float)$b['total_price']) ?></td>
                  <td><span class="badge badge-<?= h($b['status']) ?>"><?= h(ucfirst($b['status'])) ?></span></td>
                  <td class="row-actions">
                    <?php if ($b['status'] === 'pending'): ?>
                      <a href="bookings.php?action=approve&id=<?= (int)$b['id'] ?>" class="btn btn-approve btn-sm">Approve</a>
                      <a href="bookings.php?action=reject&id=<?= (int)$b['id'] ?>" class="btn btn-reject btn-sm">Reject</a>
                    <?php endif; ?>
                    <a href="bookings.php?action=delete&id=<?= (int)$b['id'] ?>" class="btn btn-delete btn-sm"
                       onclick="return confirm('Delete this booking?');">Delete</a>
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
