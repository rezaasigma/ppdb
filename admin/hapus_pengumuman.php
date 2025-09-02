<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit();
}
require_once '../config/database.php';

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $query = "DELETE FROM pengumuman WHERE id_pengumuman = ?";
    $stmt = mysqli_prepare($koneksi, $query);
    mysqli_stmt_bind_param($stmt, 'i', $id);
    if (mysqli_stmt_execute($stmt)) {
        $_SESSION['message'] = "Pengumuman berhasil dihapus.";
    } else {
        $_SESSION['message'] = "Gagal menghapus pengumuman.";
    }
}
header('Location: manajemen_pengumuman.php');
exit();
?>