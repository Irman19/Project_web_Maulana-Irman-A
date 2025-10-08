<?php
$host = "localhost";   // server database
$user = "root";        // user default XAMPP
$pass = "";            // password default kosong
$db   = "db_kopi"; // nama database

$koneksi = mysqli_connect($host, $user, $pass, $db);

// cek koneksi
if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>