<?php
require_once __DIR__ . '/../config/db.php';
require_admin();

// Handle delete
if (isset($_GET['delete'])) {
    $delId = (int)$_GET['delete'];
    $pdo->prepare('DELETE FROM destinations WHERE id = ?')->execute([$delId]);
    header('Location: destinations.php?deleted=1');
    exit;
}

$destinations = $pdo->query('SELECT * FROM destinations ORDER BY created_at DESC')->fetchAll();
$active = 'destinations';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Destinations · Ghurbo Admin</title>
<link rel="stylesheet" href="../style.css">
</head>
<body>

<div class="admin-shell">
  <?php include __DIR__ . '/_sidebar.php'; ?>

  <div class="admin-main">
    <div class="admin-topbar">
      <h1>Destinations</h1>
      <a href="destination_form.php" class="btn btn-primary btn-sm">+ Add destination</a>
    </div>

    <div class="admin-content">
      <?php if (isset($_GET['deleted'])): ?>
        <div class="alert alert-success">Destination deleted.</div>
      <?php endif; ?>
      <?php if (isset($_GET['saved'])): ?>
        <div class="alert alert-success">Destination saved.</div>
      <?php endif; ?>

      <div class="panel">
        <?php if (empty($destinations)): ?>
          <p style="color:rgba(22,38,42,0.6);">No destinations yet. Add your first one.</p>
        <?php else: ?>
          <table class="data-table">
            <thead>
              <tr><th>Image</th><th>Name</th><th>Location</th><th>Price</th><th>Duration</th><th>Rating</th><th>Actions</th></tr>
            </thead>
            <tbody>
              <?php foreach ($destinations as $d): ?>
                <tr>
                  <td><img src="../<?= h(image_url($d['image'])) ?>" alt="" style="width:56px; height:42px; object-fit:cover; border-radius:6px;"></td>
                  <td><?= h($d['name']) ?></td>
                  <td><?= h($d['location']) ?></td>
                  <td>৳<?= number_format((float)$d['price']) ?></td>
                  <td><?= h($d['duration']) ?></td>
                  <td>⭐ <?= h($d['rating']) ?></td>
                  <td class="row-actions">
                    <a href="destination_form.php?id=<?= (int)$d['id'] ?>" class="btn btn-dark btn-sm">Edit</a>
                    <a href="destinations.php?delete=<?= (int)$d['id'] ?>" class="btn btn-delete btn-sm"
                       onclick="return confirm('Delete this destination? This cannot be undone.');">Delete</a>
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
