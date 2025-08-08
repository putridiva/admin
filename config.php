<?php

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', 'divamaria123');
define('DB_NAME', 'booking');

define('FONNTE_API_KEY', 'YrZhMfAho9oyjkVRcb5W'); 

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($conn->connect_error) {
    die("Koneksi database gagal: " . $conn->connect_error);
}

?>