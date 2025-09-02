<?php
require_once 'config/database.php';

$error_message = '';
$success_message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nisn = $_POST['nisn'];

    if (empty($nisn)) {
        $error_message = 'NISN wajib diisi.';
    } else {
        // Cek apakah NISN ada
        $query = "SELECT id_pendaftar FROM pendaftar WHERE nisn = ?";
        $stmt = mysqli_prepare($koneksi, $query);
        mysqli_stmt_bind_param($stmt, 's', $nisn);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if (mysqli_num_rows($result) == 1) {
            $pendaftar = mysqli_fetch_assoc($result);
            $id_pendaftar = $pendaftar['id_pendaftar'];

            // Generate password baru (contoh: 8 karakter acak)
            $password_baru = substr(str_shuffle('0123456789abcdefghijklmnopqrstuvwxyz'), 0, 8);
            $password_hashed = password_hash($password_baru, PASSWORD_DEFAULT);

            // Update password di database
            $update_query = "UPDATE pendaftar SET password = ? WHERE id_pendaftar = ?";
            $update_stmt = mysqli_prepare($koneksi, $update_query);
            mysqli_stmt_bind_param($update_stmt, 'si', $password_hashed, $id_pendaftar);
            
            if (mysqli_stmt_execute($update_stmt)) {
                $success_message = 'Password Anda telah direset. Password baru Anda adalah: <strong>' . $password_baru . '</strong><br>Harap segera login dan ganti password Anda.';
            } else {
                $error_message = 'Gagal mereset password. Silakan coba lagi.';
            }
            mysqli_stmt_close($update_stmt);
        } else {
            $error_message = 'NISN tidak ditemukan.';
        }
        mysqli_stmt_close($stmt);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="includes/theme.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="index.php">SMKN 1 Bawang</a>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h3 class="card-title">Reset Password</h3>
                    </div>
                    <div class="card-body">
                        <?php if ($error_message): ?>
                            <div class="alert alert-danger"><?php echo $error_message; ?></div>
                        <?php endif; ?>
                        <?php if ($success_message): ?>
                            <div class="alert alert-success"><?php echo $success_message; ?></div>
                        <?php endif; ?>
                        <p class="text-white">Masukkan NISN Anda untuk mereset password. Password baru akan ditampilkan di layar.</p>
                        <form action="lupa_password.php" method="POST">
                            <div class="mb-3">
                                <label for="nisn" class="form-label">NISN</label>
                                <input type="text" class="form-control" id="nisn" name="nisn" required>
                            </div>
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary">Reset Password</button>
                            </div>
                        </form>
                        <div class="mt-3 text-center">
                            <a href="login_siswa.php">Kembali ke Login</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
