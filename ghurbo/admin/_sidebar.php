<?php
// Expects $active to be set by the including page (e.g. 'dashboard', 'destinations', 'bookings', 'users', 'payments')
$active = $active ?? '';
?>
<aside class="admin-sidebar">
  <a href="dashboard.php" class="brand">Ghur<span>bo</span> <small style="font-size:0.65rem; opacity:0.6;">ADMIN</small></a>
  <ul class="admin-nav">
    <li><a href="dashboard.php" class="<?= $active === 'dashboard' ? 'active' : '' ?>">📊 Dashboard</a></li>
    <li><a href="destinations.php" class="<?= $active === 'destinations' ? 'active' : '' ?>">🗺️ Destinations</a></li>
    <li><a href="bookings.php" class="<?= $active === 'bookings' ? 'active' : '' ?>">🧾 Bookings</a></li>
    <li><a href="payments.php" class="<?= $active === 'payments' ? 'active' : '' ?>">💳 Payments</a></li>
    <li><a href="users.php" class="<?= $active === 'users' ? 'active' : '' ?>">👤 Users</a></li>
    <li><a href="../index.php">🌐 View site</a></li>
    <li><a href="logout.php">🚪 Log out</a></li>
  </ul>
</aside>
