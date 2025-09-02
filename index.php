<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SMKN 1 Bawang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="includes/theme.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="index.php">SMKN 1 Bawang</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="daftar.php">Daftar</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="login.php">Login / Cek Status</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="faq.php">FAQ</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="galeri.php">Galeri</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container text-center hero-section mt-5">
        <h1 class="display-4">Selamat Datang di SMKN 1 Bawang</h1>
        <p class="lead">Penerimaan Peserta Didik Baru Tahun Ajaran 2025/2026</p>
        <hr class="my-4">
        <p>Untuk memulai proses pendaftaran, silakan klik tombol di bawah ini.</p>
        <a class="btn btn-primary btn-lg" href="daftar.php" role="button">Daftar Sekarang</a>
    </div>

    <div class="container mt-5">
        <div class="row">
            <div class="col-md-8">
                <h2 class="text-white">Pengumuman Terbaru</h2>
                <?php
                require_once 'config/database.php';
                $query_pengumuman = "SELECT * FROM pengumuman ORDER BY tanggal_post DESC LIMIT 3";
                $result_pengumuman = mysqli_query($koneksi, $query_pengumuman);
                if (mysqli_num_rows($result_pengumuman) > 0) {
                    while($pengumuman = mysqli_fetch_assoc($result_pengumuman)) {
                        echo '<div class="card mb-3 text-white">';
                        echo '<div class="card-body">';
                        echo '<h5 class="card-title">' . htmlspecialchars($pengumuman['judul']) . '</h5>';
                        echo '<p class="card-text">' . nl2br(htmlspecialchars($pengumuman['isi_pengumuman'])) . '</p>';
                        echo '<p class="card-text"><small class="text-muted">Diposting pada: ' . date('d F Y', strtotime($pengumuman['tanggal_post'])) . '</small></p>';
                        echo '</div>';
                        echo '</div>';
                    }
                } else {
                    echo '<p>Belum ada pengumuman.</p>';
                }
                ?>
            </div>
            <div class="col-md-4">
                <h2 class="text-white">Jadwal Pendaftaran</h2>
                <ul>
                    <li>Pendaftaran Online: 1 - 30 Juni 2025</li>
                    <li>Seleksi Berkas: 1 - 5 Juli 2025</li>
                    <li>Pengumuman Hasil: 10 Juli 2025</li>
                </ul>
                <h2 class="text-white">Syarat Pendaftaran</h2>
                <ul>
                    <li>Nomor Induk Siswa Nasional (NISN)</li>
                    <li>Fotokopi Rapor Terakhir</li>
                    <li>Pas Foto 3x4</li>
                    <li>Email dan No. HP Aktif</li>
                </ul>
            </div>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="includes/theme-switcher.js"></script>
</body>
</html>

        
