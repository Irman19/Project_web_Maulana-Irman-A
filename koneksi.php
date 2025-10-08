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

function format_rupiah($angka) {
    // Memastikan angka adalah bilangan bulat untuk menghilangkan .00
    $angka = floor($angka); 
    
    // Format dengan pemisah ribuan titik dan tambahkan simbol Rp
    $hasil_rupiah = "Rp" . number_format($angka, 0, ',', '.');
    
    return $hasil_rupiah;
}

?>