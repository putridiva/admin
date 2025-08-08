<?php
include 'config.php';
include 'auth_check.php'; 

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_phone'])) {
    // Semua role boleh update nomor telepon
    $user_id = $_POST['user_id'];
    $phone_number = $_POST['phone_number'];

    $stmt = $conn->prepare("UPDATE users SET phone_number = ? WHERE id = ?");
    $stmt->bind_param("si", $phone_number, $user_id);
    $stmt->execute();
    header("Location: users.php?status=success");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Manage Users</title>
  <link rel="stylesheet" href="admin-style.css">
</head>
<body>
  <?php include 'sidebar.php'; ?>
  <div class="main-content">
    <h1>Manajemen Pelanggan</h1>
    <div class="card">
      <div class="card-header">Daftar Pelanggan</div>
      <table class="data-table">
        <thead>
          <tr>
            <th>ID</th>
            <th>Nama Lengkap</th>
            <th>Email</th>
            <th>Nomor Telepon</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php
            $result = $conn->query("SELECT id, full_name, email, phone_number FROM users ORDER BY id DESC");
            while($row = $result->fetch_assoc()) {
          ?>
            <tr>
              <td><?= $row['id'] ?></td>
              <td><?= htmlspecialchars($row['full_name']) ?></td>
              <td><?= htmlspecialchars($row['email']) ?></td>
              <form action="users.php" method="POST" style="display: inline;">
                <td>
                    <input type="hidden" name="user_id" value="<?= $row['id'] ?>">
                    <input type="text" name="phone_number" value="<?= htmlspecialchars($row['phone_number']) ?>" class="form-group" style="width: 150px; padding: 5px;">
                </td>
                <td>
                    <button type="submit" name="update_phone" class="btn-primary" style="padding: 5px 10px;">Update</button>
                </td>
              </form>
            </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>
  </div>
</body>
</html>