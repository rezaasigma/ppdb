<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit();
}
require_once '../config/database.php';

// Nama file
$filename = "data_pendaftar_" . date('Ymd') . ".csv";

// Header untuk memforce download
header("Content-Type: text/csv");
header("Content-Disposition: attachment; filename=\"$filename\"");

// Buka output stream
$output = fopen('php://output', 'w');

// Header kolom CSV
fputcsv($output, [
    'ID', 'NISN', 'Nama Lengkap', 'Tempat Lahir', 'Tanggal Lahir', 'Jenis Kelamin', 
    'Agama', 'Alamat', 'No HP', 'Email', 'Asal Sekolah', 'Nilai Rapor', 
    'Status Pendaftaran', 'Tanggal Daftar'
]);

// Ambil data dari database
$query = "SELECT * FROM pendaftar ORDER BY id_pendaftar ASC";
$result = mysqli_query($koneksi, $query);

// Tulis setiap baris data ke CSV
while ($row = mysqli_fetch_assoc($result)) {
    fputcsv($output, $row);
}

fclose($output);
exit();
?>