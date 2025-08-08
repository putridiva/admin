<?php
session_start();

// Jika sesi admin tidak ada, tendang ke halaman login
if (!isset($_SESSION['admin_username'])) {
    header("Location: login.php");
    exit();
}

// Simpan role ke variabel agar mudah digunakan
$user_role = $_SESSION['admin_role'];
?>