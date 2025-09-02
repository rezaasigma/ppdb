<?php
session_start();
require_once '../config/database.php';

// Cek jika siswa belum login, redirect ke halaman login
if (!isset($_SESSION['id_pendaftar'])) {
    header('Location: ../login_siswa.php');
    exit();
}

// Ambil data pendaftar dari database
$id_pendaftar = $_SESSION['id_pendaftar'];
$query = "SELECT * FROM pendaftar WHERE id_pendaftar = ?";
$stmt = mysqli_prepare($koneksi, $query);
mysqli_stmt_bind_param($stmt, 'i', $id_pendaftar);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$pendaftar = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$pendaftar) {
    // Jika data tidak ditemukan, hancurkan session dan redirect
    session_destroy();
    header('Location: ../login_siswa.php');
    exit();
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dasbor Siswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../includes/theme.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="dashboard.php">Dasbor Siswa - <?php echo htmlspecialchars($pendaftar['nama_lengkap']); ?></a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="ganti_password.php">Ganti Password</a></li>
                    <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="row">
            <div class="col-12">
                <div class="card shadow-lg">
                    <div class="card-header">
                        <h3 class="card-title mb-0">Informasi Pendaftaran Anda</h3>
                    </div>
                    <div class="card-body p-4">
                        <?php
                            $status = htmlspecialchars($pendaftar['status_pendaftaran']);
                            $badge_class = '';
                            $status_text = $status;
                            if ($status == 'Diterima') {
                                $badge_class = 'text-bg-success';
                            } elseif ($status == 'Ditolak') {
                                $badge_class = 'text-bg-danger';
                            } else {
                                $badge_class = 'text-bg-warning';
                                $status_text = 'Menunggu Verifikasi';
                            }
                        ?>
                        <div class="alert alert-light d-flex justify-content-between align-items-center">
                            <strong>Status Pendaftaran Anda:</strong> 
                            <span class="badge <?php echo $badge_class; ?> fs-6"><?php echo $status_text; ?></span>
                        </div>

                        <div id="printableArea">
                            <h4 class="text-center mb-4">FORMULIR PENDAFTARAN CALON SISWA</h4>
                            <table class="table table-bordered">
                                <tbody>
                                    <tr>
                                        <th scope="row" style="width: 35%;">NISN</th>
                                        <td><?php echo htmlspecialchars($pendaftar['nisn']); ?></td>
                                    </tr>
                                    <tr>
                                        <th scope="row">Nama Lengkap</th>
                                        <td><?php echo htmlspecialchars($pendaftar['nama_lengkap']); ?></td>
                                    </tr>
                                     <tr>
                                        <th scope="row">Tempat, Tanggal Lahir</th>
                                        <td><?php echo htmlspecialchars($pendaftar['tempat_lahir']); ?>, <?php echo date('d F Y', strtotime($pendaftar['tanggal_lahir'])); ?></td>
                                    </tr>
                                    <tr>
                                        <th scope="row">Jenis Kelamin</th>
                                        <td><?php echo htmlspecialchars($pendaftar['jenis_kelamin']); ?></td>
                                    </tr>
                                    <tr>
                                        <th scope="row">Agama</th>
                                        <td><?php echo htmlspecialchars($pendaftar['agama']); ?></td>
                                    </tr>
                                    <tr>
                                        <th scope="row">Alamat</th>
                                        <td><?php echo htmlspecialchars($pendaftar['alamat']); ?></td>
                                    </tr>
                                    <tr>
                                        <th scope="row">No. HP</th>
                                        <td><?php echo htmlspecialchars($pendaftar['no_hp']); ?></td>
                                    </tr>
                                    <tr>
                                        <th scope="row">Email</th>
                                        <td><?php echo htmlspecialchars($pendaftar['email']); ?></td>
                                    </tr>
                                    <tr>
                                        <th scope="row">Asal Sekolah</th>
                                        <td><?php echo htmlspecialchars($pendaftar['asal_sekolah']); ?></td>
                                    </tr>
                                    <tr>
                                        <th scope="row">Nilai Rapor</th>
                                        <td><?php echo htmlspecialchars($pendaftar['nilai_rapor']); ?></td>
                                    </tr>
                                    <tr>
                                        <th scope="row">Pilihan Kejurusan</th>
                                        <td><?php echo htmlspecialchars($pendaftar['kejurusan']); ?></td>
                                    </tr>
                                     <tr>
                                        <th scope="row">Pas Foto</th>
                                        <td><img src="../uploads/foto/<?php echo htmlspecialchars($pendaftar['pas_foto']); ?>" alt="Pas Foto" width="100"></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <hr>
                        <button onclick="window.print()" class="btn btn-primary"><i class="bi bi-printer"></i> Cetak Formulir</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
