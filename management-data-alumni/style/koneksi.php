<?php
$host = "localhost";
$user = "root";
$pass = ""; // Laragon defaultnya kosong
$db   = "db_alumni";

$koneksi = mysqli_connect($host, $user, $pass, $db);

// Cek koneksi
if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>