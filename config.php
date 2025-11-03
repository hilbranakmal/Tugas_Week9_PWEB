<?php
// config.php

$server = "localhost";
$user = "root";
$password = ""; // Kosongkan jika tidak ada password (default XAMPP)

// PENTING: Sesuaikan nama database dengan yang Anda buat
$nama_database = "tugas_9_pweb"; 

$db = mysqli_connect($server, $user, $password, $nama_database);

if (!$db) {
    die("Gagal terhubung dengan database: " . mysqli_connect_error());
}
?>