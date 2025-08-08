<?php
include 'config.php';
include 'auth_check.php'; 

$templates_result = $conn->query("SELECT id, name FROM message_templates");
$message_templates = [];
while ($row = $templates_result->fetch_assoc()) {
    $message_templates[] = $row;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Manage Bookings</title>
  <link rel="stylesheet" href="admin-style.css">
</head>
<body>

  <?php include 'sidebar.php'; ?>

  <div class="main-content">
    <h1>Manajemen Booking</h1>

    <div class="card">
      <div class="card-header">Semua Data Booking</div>
      <table class="data-table">
        <thead>
  <tr>
    <th>Booking ID</th>
    <th>Nama Pemesan</th>
    <th>Kontak</th>
    <th>Total Penumpang</th>
    <th>Total Harga</th>
    <th>Status</th>
    <?php if ($user_role !== 'staff'): ?>
    <th>Aksi Kirim WA</th> </tr>
    <?php endif; ?>
</thead>

<tbody>
  <?php
    $query = "
      SELECT b.id, u.full_name, u.phone_number,
      (b.passengers_adult + b.passengers_child) AS total_passengers,
      b.total_price, b.status
      FROM bookings b
      JOIN users u ON b.user_id = u.id
      ORDER BY b.id DESC
    ";
    $result = $conn->query($query);
    if ($result && $result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row['id'] . "</td>";
            echo "<td>" . htmlspecialchars($row['full_name']) . "</td>";
            echo "<td>" . htmlspecialchars($row['phone_number']) . "</td>";
            echo "<td>" . $row['total_passengers'] . " orang</td>";
            echo "<td>Rp" . number_format($row['total_price']) . "</td>";
            echo "<td>" . htmlspecialchars($row['status']) . "</td>";
            
            // --- Kolom Aksi Baru --- //
            echo "<td>";
            if ($user_role !== 'staff') {
            if (!empty($message_templates)) {
                echo "<form action='send_whatsapp.php' method='GET' style='display:flex; gap:5px;'>";
                echo "<input type='hidden' name='booking_id' value='" . $row['id'] . "'>";
                echo "<select name='template_id' required class='form-group' style='padding:5px;'>";
                echo "<option value=''>Pilih Template</option>";
                foreach ($message_templates as $template) {
                    echo "<option value='{$template['id']}'>" . htmlspecialchars($template['name']) . "</option>";
                }
                echo "</select>";
                echo "<button type='submit' class='btn-primary' style='padding:5px 10px;'>Kirim</button>";
                echo "</form>";
            } else {
                echo "<small>Buat template dulu.</small>";
            }
            echo "</td>";
            // --- Akhir Kolom Aksi --- //
            }
            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='7'>Belum ada data booking.</td></tr>";
    }
  ?>
</tbody>
      </table>
    </div>
  </div>

</body>
</html>
<?php $conn->close(); ?>