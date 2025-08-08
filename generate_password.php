<?php
$password = "admin123"; // Ganti sesuai keinginanmu
$hash = password_hash($password, PASSWORD_DEFAULT);
echo "Password hash untuk 'admin123' adalah:\n" . $hash;
?>
