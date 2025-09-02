<?php
session_start();
require_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = mysqli_real_escape_string($koneksi, $_POST['password']);

    if (empty($username) || empty($password)) {
        $_SESSION['login_error'] = "Username dan password wajib diisi.";
        header('Location: login.php');
        exit();
    }

    $query = "SELECT * FROM admin WHERE username = ?";
    $stmt = mysqli_prepare($koneksi, $query);
    mysqli_stmt_bind_param($stmt, 's', $username);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) == 1) {
        $admin = mysqli_fetch_assoc($result);
        // Verifikasi password
        if (password_verify($password, $admin['password'])) {
            // Login sukses, simpan data admin ke session
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_id'] = $admin['id_admin'];
            $_SESSION['admin_username'] = $admin['username'];
            $_SESSION['admin_nama'] = $admin['nama_admin'];

            header('Location: dashboard.php');
            exit();
        } else {
            // Password salah
            $_SESSION['login_error'] = "Username atau password salah.";
            header('Location: login.php');
            exit();
        }
    } else {
        // Username tidak ditemukan
        $_SESSION['login_error'] = "Username atau password salah.";
        header('Location: login.php');
        exit();
    }

} else {
    header('Location: login.php');
    exit();
}
?>