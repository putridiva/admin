<?php
// Koneksi ke database (ganti dengan kredensial Anda)
$conn = new mysqli("localhost", "root", "divamaria123", "booking");
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Query untuk data ringkasan
$total_bookings = $conn->query("SELECT COUNT(id) as total FROM bookings")->fetch_assoc()['total'];
$total_revenue = $conn->query("SELECT SUM(amount) as total FROM payments WHERE status = 'success'")->fetch_assoc()['total'];
$total_boats = $conn->query("SELECT COUNT(id) as total FROM boats")->fetch_assoc()['total'];
$total_schedules = $conn->query("SELECT COUNT(id) as total FROM schedule_templates")->fetch_assoc()['total'];

// Format total pendapatan
$formatted_revenue = "Rp" . number_format($total_revenue, 0, ',', '.');
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard</title>
  <link rel="stylesheet" href="admin-style.css">
</head>
<body>

  <?php include 'sidebar.php'; ?>

  <div class="main-content">
    <h1>Dashboard</h1>
    
    <div class="summary-cards">
      <div class="summary-card bg-info">
        <h4><?= $total_bookings ?></h4>
        <p>Total Bookings</p>
      </div>
      <div class="summary-card bg-success">
        <h4><?= $formatted_revenue ?></h4>
        <p>Total Pendapatan</p>
      </div>
      <div class="summary-card bg-warning">
        <h4><?= $total_boats ?></h4>
        <p>Jumlah Kapal</p>
      </div>
      <div class="summary-card">
        <h4><?= $total_schedules ?></h4>
        <p>Jumlah Jadwal Template</p>
      </div>
    </div>

    <div class="card">
      <div class="card-header">Booking Terbaru</div>
      <table class="data-table">
        <thead>
          <tr>
            <th>ID</th>
            <th>User</th>
            <th>Tanggal</th>
            <th>Total Harga</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          <?php
            $latest_bookings = $conn->query(
                "SELECT b.id, u.full_name, b.booking_date, b.total_price, b.status 
                 FROM bookings b JOIN users u ON b.user_id = u.id 
                 ORDER BY b.id DESC LIMIT 5"
            );
            if ($latest_bookings->num_rows > 0) {
                while($row = $latest_bookings->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . $row['id'] . "</td>";
                    echo "<td>" . htmlspecialchars($row['full_name']) . "</td>";
                    echo "<td>" . date("d M Y", strtotime($row['booking_date'])) . "</td>";
                    echo "<td>Rp" . number_format($row['total_price']) . "</td>";
                    echo "<td><span class='status-" . $row['status'] . "'>" . htmlspecialchars($row['status']) . "</span></td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='5'>Tidak ada data booking.</td></tr>";
            }
          ?>
        </tbody>
      </table>
    </div>
  </div>

</body>
</html>
<?php $conn->close(); ?>