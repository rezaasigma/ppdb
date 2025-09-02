<?php session_start();

// Cek apakah pendaftaran sukses, jika tidak, redirect ke halaman utama
if (!isset($_SESSION['pendaftaran_sukses']) || !$_SESSION['pendaftaran_sukses']) {
    header('Location: index.php');
    exit();
}

// Ambil data dari session
$data = $_SESSION['data_pendaftar'];

// Hapus session setelah data diambil agar tidak bisa diakses lagi
unset($_SESSION['pendaftaran_sukses']);
unset($_SESSION['data_pendaftar']);

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi Pendaftaran Berhasil</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="includes/theme.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="index.php">SMKN 1 Bawang</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="daftar.php">Daftar</a></li>
                    <li class="nav-item"><a class="nav-link" href="login_siswa.php">Login Siswa</a></li>
                    <li class="nav-item"><a class="nav-link" href="faq.php">FAQ</a></li>
                    <li class="nav-item"><a class="nav-link" href="galeri.php">Galeri</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="alert alert-success text-center">
            <h4 class="alert-heading">Pendaftaran Berhasil!</h4>
            <p>Terima kasih, data Anda telah kami terima. Silakan cek status pendaftaran Anda secara berkala.</p>
        </div>

        <div class="card">
            <div class="card-header bg-primary text-white">
                Ringkasan Data Pendaftaran
            </div>
            <div class="card-body">
                <table class="table table-bordered text-white">
                    <tr>
                        <th width="30%">NISN</th>
                        <td><?php echo htmlspecialchars($data['nisn']); ?></td>
                    </tr>
                    <tr>
                        <th>Nama Lengkap</th>
                        <td><?php echo htmlspecialchars($data['nama_lengkap']); ?></td>
                    </tr>
                    <tr>
                        <th>Email</th>
                        <td><?php echo htmlspecialchars($data['email']); ?></td>
                    </tr>
                    <tr>
                        <th>Asal Sekolah</th>
                        <td><?php echo htmlspecialchars($data['asal_sekolah']); ?></td>
                    </tr>
                    <tr>
                        <th>Pilihan Kejurusan</th>
                        <td><?php echo htmlspecialchars($data['kejurusan']); ?></td>
                    </tr>
                </table>
                <p class="text-muted">Status pendaftaran awal Anda adalah <strong>Pending</strong>.</p>
                <hr>
                <div class="alert alert-info">
                    <h5 class="alert-heading">Akses Dasbor Siswa Anda</h5>
                    <p>Anda sekarang dapat login ke dasbor siswa untuk melihat detail data dan status pendaftaran Anda. Gunakan kredensial berikut:</p>
                    <ul>
                        <li><strong>Username:</strong> NISN Anda (<?php echo htmlspecialchars($data['nisn']); ?>)</li>
                        <li><strong>Password:</strong> Tanggal lahir Anda dengan format <strong>ddmmyyyy</strong> (contoh: jika lahir 5 Agustus 2007, passwordnya <strong>05082007</strong>)</li>
                    </ul>
                </div>
                <hr>
                <a href="login_siswa.php" class="btn btn-success">Login ke Dasbor Siswa</a>
                <a href="index.php" class="btn btn-primary">Kembali ke Halaman Utama</a>
            </div>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>
</body>
</html>
