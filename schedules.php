<?php
// Koneksi database
include 'auth_check.php'; 
include 'config.php';

// Ambil data ports dan boats untuk dropdown
$ports = $conn->query("SELECT id, name FROM ports");
$boats = $conn->query("SELECT id, name FROM boats");

// Logika untuk menambah jadwal baru
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_schedule'])) {
    $from_port = $_POST['from_port'];
    $to_port = $_POST['to_port'];
    $boat_id = $_POST['boat_id'];
    $depart_time = $_POST['depart_time'];
    $duration = $_POST['duration_minutes'];
    $price = $_POST['price'];

    $stmt = $conn->prepare("INSERT INTO schedule_templates (from_port, to_port, boat_id, depart_time, duration_minutes, price) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("iiisii", $from_port, $to_port, $boat_id, $depart_time, $duration, $price);
    $stmt->execute();
    header("Location: schedules.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Manage Schedules</title>
  <link rel="stylesheet" href="admin-style.css">
</head>
<body>

  <?php include 'sidebar.php'; ?>

  <div class="main-content">
    <h1>Manajemen Jadwal (Template)</h1>
    
    <?php if ($user_role === 'admin' || $user_role === 'owner'): ?>
    <div class="card">
      <div class="card-header">Tambah Template Jadwal Baru</div>
      <form action="schedules.php" method="POST" class="form-container">
        <div class="form-group">
          <label for="from_port">Dari Pelabuhan</label>
          <select name="from_port" required>
            <?php while($p = $ports->fetch_assoc()) echo "<option value='{$p['id']}'>".htmlspecialchars($p['name'])."</option>"; ?>
          </select>
        </div>
        <div class="form-group">
          <label for="to_port">Ke Pelabuhan</label>
          <select name="to_port" required>
            <?php mysqli_data_seek($ports, 0); // Reset pointer result set ?>
            <?php while($p = $ports->fetch_assoc()) echo "<option value='{$p['id']}'>".htmlspecialchars($p['name'])."</option>"; ?>
          </select>
        </div>
        <div class="form-group">
          <label for="boat_id">Kapal</label>
          <select name="boat_id" required>
            <?php while($b = $boats->fetch_assoc()) echo "<option value='{$b['id']}'>".htmlspecialchars($b['name'])."</option>"; ?>
          </select>
        </div>
        <div class="form-group">
          <label for="depart_time">Waktu Berangkat</label>
          <input type="time" name="depart_time" required>
        </div>
        <div class="form-group">
          <label for="duration_minutes">Durasi (menit)</label>
          <input type="number" name="duration_minutes" required min="1">
        </div>
        <div class="form-group">
          <label for="price">Harga</label>
          <input type="number" name="price" required min="0">
        </div>
        <button type="submit" name="add_schedule" class="btn-primary">Tambah Jadwal</button>
      </form>
        <?php endif; ?>
    </div>

    <div class="card">
      <div class="card-header">Daftar Template Jadwal</div>
      <table class="data-table">
        <thead>
          <tr>
            <th>Rute</th>
            <th>Kapal</th>
            <th>Waktu</th>
            <th>Harga</th>
          </tr>
        </thead>
        <tbody>
          <?php
            $query = "SELECT st.id, p_from.name AS from_name, p_to.name AS to_name, b.name AS boat_name, st.depart_time, st.price 
                      FROM schedule_templates st
                      JOIN ports p_from ON st.from_port = p_from.id
                      JOIN ports p_to ON st.to_port = p_to.id
                      JOIN boats b ON st.boat_id = b.id
                      ORDER BY st.id DESC";
            $result = $conn->query($query);
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($row['from_name']) . " → " . htmlspecialchars($row['to_name']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['boat_name']) . "</td>";
                    echo "<td>" . date("H:i", strtotime($row['depart_time'])) . "</td>";
                    echo "<td>Rp" . number_format($row['price']) . "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='4'>Belum ada data jadwal.</td></tr>";
            }
          ?>
        </tbody>
      </table>
    </div>
  </div>

</body>
</html>
<?php $conn->close(); ?>