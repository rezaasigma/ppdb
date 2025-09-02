<?php
// Konfigurasi Database
$db_host = "localhost";
$db_user = "root"; // User default XAMPP
$db_pass = "";     // Password default XAMPP (kosong)
$db_name = "ppdb2";

// Membuat koneksi menggunakan MySQLi
$koneksi = mysqli_connect($db_host, $db_user, $db_pass, $db_name);

// Cek koneksi
if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Mengatur zona waktu default
date_default_timezone_set('Asia/Jakarta');
?>