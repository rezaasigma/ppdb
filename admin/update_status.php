<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit();
}
require_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['id_pendaftar']) && isset($_POST['status'])) {
        $id_pendaftar = (int)$_POST['id_pendaftar'];
        $status = mysqli_real_escape_string($koneksi, $_POST['status']);

        // Validasi status
        $allowed_status = ['Pending', 'Diterima', 'Ditolak'];
        if (in_array($status, $allowed_status)) {
            $query = "UPDATE pendaftar SET status_pendaftaran = ? WHERE id_pendaftar = ?";
            $stmt = mysqli_prepare($koneksi, $query);
            mysqli_stmt_bind_param($stmt, 'si', $status, $id_pendaftar);
            
            if (mysqli_stmt_execute($stmt)) {
                $_SESSION['update_success'] = "Status pendaftar berhasil diperbarui.";
            } else {
                $_SESSION['update_error'] = "Gagal memperbarui status.";
            }
            mysqli_stmt_close($stmt);
        }
        header('Location: detail_pendaftar.php?id=' . $id_pendaftar);
        exit();
    }
}

// Jika akses tidak sah, redirect
header('Location: manajemen_pendaftar.php');
exit();
?>