<?php
include 'config.php';
include 'auth_check.php'; 


if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_template'])) {
    $name = $_POST['name'];
    $content = $_POST['content'];
    $stmt = $conn->prepare("INSERT INTO message_templates (name, content) VALUES (?, ?)");
    $stmt->bind_param("ss", $name, $content);
    $stmt->execute();
    header("Location: templates.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Manage Message Templates</title>
  <link rel="stylesheet" href="admin-style.css">
</head>
<body>
  <?php include 'sidebar.php'; ?>

  <div class="main-content">
    <h1>Manajemen Template Pesan WhatsApp</h1>
    
    <?php if ($user_role === 'admin' || $user_role === 'owner'): ?>
    <div class="card">
      <div class="card-header">Tambah Template Baru</div>
      <form action="templates.php" method="POST" class="form-container">
        <div class="form-group">
          <label for="name">Nama Template</label>
          <input type="text" name="name" required placeholder="Contoh: Konfirmasi Pembayaran">
        </div>
        <div class="form-group">
          <label for="content">Isi Pesan</label>
          <textarea name="content" rows="6" required></textarea>
          <small>Gunakan variabel: {nama_pelanggan}, {booking_id}, {total_harga}</small>
        </div>
        <button type="submit" name="add_template" class="btn-primary">Tambah Template</button>
      </form>
        <?php endif; ?>
    </div>

    <div class="card">
      <div class="card-header">Daftar Template Tersimpan</div>
      <table class="data-table">
        <thead>
          <tr>
            <th>Nama Template</th>
            <th>Isi Pesan</th>
          </tr>
        </thead>
        <tbody>
          <?php
            $result = $conn->query("SELECT name, content FROM message_templates ORDER BY id DESC");
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($row['name']) . "</td>";
                    echo "<td>" . nl2br(htmlspecialchars($row['content'])) . "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='2'>Belum ada template.</td></tr>";
            }
          ?>
        </tbody>
      </table>
    </div>
  </div>
</body>
</html>