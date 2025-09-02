<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit();
}
require_once '../config/database.php';

$admin_nama = isset($_SESSION['admin_nama']) ? $_SESSION['admin_nama'] : 'Admin';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header('Location: manajemen_pendaftar.php');
    exit();
}

$id_pendaftar = (int)$_GET['id'];
$query = "SELECT * FROM pendaftar WHERE id_pendaftar = ?";
$stmt = mysqli_prepare($koneksi, $query);
mysqli_stmt_bind_param($stmt, 'i', $id_pendaftar);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) == 0) {
    echo "Data tidak ditemukan.";
    exit();
}
$pendaftar = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pendaftar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../includes/theme.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="dashboard.php">Admin Panel</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="manajemen_pendaftar.php"><i class="bi bi-people-fill"></i> Pendaftar</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="manajemen_pengumuman.php"><i class="bi bi-megaphone-fill"></i> Pengumuman</a>
                    </li>
                </ul>
                <ul class="navbar-nav ms-auto d-flex align-items-center">
                    <li class="nav-item">
                        <a class="nav-link theme-switcher" id="theme-switcher" href="#">
                            <i class="bi bi-moon-fill"></i>
                            <i class="bi bi-sun-fill"></i>
                        </a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-person-circle"></i> <?php echo htmlspecialchars($admin_nama); ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                            <li><a class="dropdown-item" href="logout.php">Logout</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <h2 class="mb-3">Detail Pendaftar: <?php echo htmlspecialchars($pendaftar['nama_lengkap']); ?></h2>
        <a href="manajemen_pendaftar.php" class="btn btn-secondary mb-3"><i class="bi bi-arrow-left"></i> Kembali ke Daftar Pendaftar</a>

        <?php
        if (isset($_SESSION['update_success'])) {
            echo '<div class="alert alert-success">' . $_SESSION['update_success'] . '</div>';
            unset($_SESSION['update_success']);
        }
        ?>

        <div class="row">
            <div class="col-md-8">
                <div class="card mb-3">
                    <div class="card-header">Informasi Pribadi</div>
                    <div class="card-body">
                        <table class="table table-bordered">
                            <tr><th>NISN</th><td><?php echo htmlspecialchars($pendaftar['nisn']); ?></td></tr>
                            <tr><th>Nama Lengkap</th><td><?php echo htmlspecialchars($pendaftar['nama_lengkap']); ?></td></tr>
                            <tr><th>Tempat, Tgl Lahir</th><td><?php echo htmlspecialchars($pendaftar['tempat_lahir']) . ', ' . date('d F Y', strtotime($pendaftar['tanggal_lahir'])); ?></td></tr>
                            <tr><th>Jenis Kelamin</th><td><?php echo htmlspecialchars($pendaftar['jenis_kelamin']); ?></td></tr>
                            <tr><th>Agama</th><td><?php echo htmlspecialchars($pendaftar['agama']); ?></td></tr>
                            <tr><th>Alamat</th><td><?php echo htmlspecialchars($pendaftar['alamat']); ?></td></tr>
                            <tr><th>No. HP</th><td><?php echo htmlspecialchars($pendaftar['no_hp']); ?></td></tr>
                            <tr><th>Email</th><td><?php echo htmlspecialchars($pendaftar['email']); ?></td></tr>
                            <tr><th>Asal Sekolah</th><td><?php echo htmlspecialchars($pendaftar['asal_sekolah']); ?></td></tr>
                            <tr><th>Nilai Rapor</th><td><?php echo htmlspecialchars($pendaftar['nilai_rapor']); ?></td></tr>
                            <tr><th>Pilihan Kejurusan</th><td><?php echo htmlspecialchars($pendaftar['kejurusan']); ?></td></tr>
                            <tr><th>Tanggal Daftar</th><td><?php echo date('d F Y H:i', strtotime($pendaftar['tanggal_daftar'])); ?></td></tr>
                        </table>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card mb-3">
                    <div class="card-header">Pas Foto</div>
                    <div class="card-body text-center">
                        <?php if (!empty($pendaftar['pas_foto'])): ?>
                            <img src="../uploads/foto/<?php echo htmlspecialchars($pendaftar['pas_foto']); ?>" alt="Pas Foto" class="img-fluid rounded mb-2" style="max-width: 150px;">
                            <a href="../uploads/foto/<?php echo htmlspecialchars($pendaftar['pas_foto']); ?>" target="_blank" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i> Lihat Foto</a>
                        <?php else: ?>
                            <p class="text-muted">Foto tidak tersedia.</p>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="card mb-3">
                    <div class="card-header">Berkas Pendukung</div>
                    <div class="card-body">
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                Ijazah/SKL
                                <?php if (!empty($pendaftar['berkas_ijazah'])): ?>
                                    <a href="../uploads/berkas/<?php echo htmlspecialchars($pendaftar['berkas_ijazah']); ?>" target="_blank" class="btn btn-sm btn-info"><i class="bi bi-file-earmark-text"></i> Lihat</a>
                                <?php else: ?>
                                    <span class="badge bg-secondary">Tidak Ada</span>
                                <?php endif; ?>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                Surat Izin
                                <?php if (!empty($pendaftar['berkas_izin'])): ?>
                                    <a href="../uploads/berkas/<?php echo htmlspecialchars($pendaftar['berkas_izin']); ?>" target="_blank" class="btn btn-sm btn-info"><i class="bi bi-file-earmark-text"></i> Lihat</a>
                                <?php else: ?>
                                    <span class="badge bg-secondary">Tidak Ada</span>
                                <?php endif; ?>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                Kartu Keluarga
                                <?php if (!empty($pendaftar['berkas_kk'])): ?>
                                    <a href="../uploads/berkas/<?php echo htmlspecialchars($pendaftar['berkas_kk']); ?>" target="_blank" class="btn btn-sm btn-info"><i class="bi bi-file-earmark-text"></i> Lihat</a>
                                <?php else: ?>
                                    <span class="badge bg-secondary">Tidak Ada</span>
                                <?php endif; ?>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                Rapor/Nilai
                                <?php if (!empty($pendaftar['berkas_nilai'])): ?>
                                    <a href="../uploads/berkas/<?php echo htmlspecialchars($pendaftar['berkas_nilai']); ?>" target="_blank" class="btn btn-sm btn-info"><i class="bi bi-file-earmark-text"></i> Lihat</a>
                                <?php else: ?>
                                    <span class="badge bg-secondary">Tidak Ada</span>
                                <?php endif; ?>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">Ubah Status Pendaftaran</div>
                    <div class="card-body">
                        <form action="update_status.php" method="POST">
                            <input type="hidden" name="id_pendaftar" value="<?php echo $pendaftar['id_pendaftar']; ?>">
                            <div class="mb-3">
                                <label for="status" class="form-label">Status</label>
                                <select name="status" id="status" class="form-select">
                                    <option value="Pending" <?php echo ($pendaftar['status_pendaftaran'] == 'Pending') ? 'selected' : ''; ?>>Menunggu Verifikasi</option>
                                    <option value="Diterima" <?php echo ($pendaftar['status_pendaftaran'] == 'Diterima') ? 'selected' : ''; ?>>Diterima</option>
                                    <option value="Ditolak" <?php echo ($pendaftar['status_pendaftaran'] == 'Ditolak') ? 'selected' : ''; ?>>Ditolak</option>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary">Update Status</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../includes/theme-switcher.js"></script>
</body>
</html>