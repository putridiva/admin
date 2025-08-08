<?php
// Mendapatkan nama file saat ini untuk menandai menu aktif
$current_page = basename($_SERVER['PHP_SELF']);
?>
<nav class="sidebar">
  <div style="padding: 20px; text-align: center; border-bottom: 1px solid #4f5962;">
    <h4 style="color: #fff; margin: 0;"><?= htmlspecialchars($_SESSION['admin_username']) ?></h4>
    <small style="color: #c2c7d0;"><?= ucfirst($_SESSION['admin_role']) ?></small>
  </div>

  <a href="index.php" class="<?= $current_page == 'index.php' ? 'active' : '' ?>">Dashboard</a>
  <a href="bookings.php" class="<?= $current_page == 'bookings.php' ? 'active' : '' ?>">Bookings</a>
  <a href="schedules.php" class="<?= $current_page == 'schedules.php' ? 'active' : '' ?>">Schedules</a>
  <a href="boats.php" class="<?= $current_page == 'boats.php' ? 'active' : '' ?>">Boats</a>
  <a href="templates.php" class="<?= $current_page == 'templates.php' ? 'active' : '' ?>">Message Templates</a>
  <a href="users.php" class="<?= $current_page == 'users.php' ? 'active' : '' ?>">Users</a>
  
  <a href="logout.php" style="margin-top: 20px;">Logout</a>
</nav>