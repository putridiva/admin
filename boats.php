<?php

include 'config.php';
include 'auth_check.php'; 

// Logika untuk menambah kapal baru
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_boat'])) {
    // Hanya admin, owner, dan staff yang boleh menambah
    if ($user_role === 'admin' || $user_role === 'owner' || $user_role === 'staff') {
        $name = $_POST['name'];
        $capacity = $_POST['capacity'];
        $stmt = $conn->prepare("INSERT INTO boats (name, capacity) VALUES (?, ?)");
        $stmt->bind_param("si", $name, $capacity);
        $stmt->execute();
        header("Location: boats.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Manage Boats</title>
  <link rel="stylesheet" href="admin-style.css">
</head>
<body>

  <?php include 'sidebar.php'; ?>

  <div class="main-content">
    <h1>Manajemen Kapal</h1>

    <div class="card">
      <div class="card-header">Tambah Kapal Baru</div>
      <form action="boats.php" method="POST" class="form-container">
        <div class="form-group">
          <label for="name">Nama Kapal</label>
          <input type="text" id="name" name="name" required>
        </div>
        <div class="form-group">
          <label for="capacity">Kapasitas</label>
          <input type="number" id="capacity" name="capacity" required min="1">
        </div>
        <button type="submit" name="add_boat" class="btn-primary">Tambah Kapal</button>
      </form>
    </div>

    <div class="card">
      <div class="card-header">Daftar Kapal</div>
      <table class="data-table">
        <thead>
          <tr>
            <th>ID</th>
            <th>Nama Kapal</th>
            <th>Kapasitas</th>
          </tr>
        </thead>
        <tbody>
          <?php
            $result = $conn->query("SELECT id, name, capacity FROM boats ORDER BY id");
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . $row['id'] . "</td>";
                    echo "<td>" . htmlspecialchars($row['name']) . "</td>";
                    echo "<td>" . $row['capacity'] . "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='3'>Belum ada data kapal.</td></tr>";
            }
          ?>
        </tbody>
      </table>
    </div>
  </div>

</body>
</html>
<?php $conn->close(); ?>