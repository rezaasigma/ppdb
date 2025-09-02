<?php
require_once 'config/database.php';
$pendaftar = null;
$error_message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (empty($_POST['nisn'])) {
        $error_message = 'NISN wajib diisi.';
    } else {
        $nisn = mysqli_real_escape_string($koneksi, $_POST['nisn']);

        $query = "SELECT * FROM pendaftar WHERE nisn = ?";
        $stmt = mysqli_prepare($koneksi, $query);
        mysqli_stmt_bind_param($stmt, 's', $nisn);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if (mysqli_num_rows($result) > 0) {
            $pendaftar = mysqli_fetch_assoc($result);
        } else {
            $error_message = "Data pendaftar dengan NISN tersebut tidak ditemukan.";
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
    <title>Hasil Status Pendaftaran</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="includes/theme.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="index.php">SMKN 1 Bawang</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="daftar.php">Daftar</a></li>
                    <li class="nav-item"><a class="nav-link active" href="login.php">Login / Cek Status</a></li>
                    <li class="nav-item"><a class="nav-link" href="faq.php">FAQ</a></li>
                    <li class="nav-item"><a class="nav-link" href="galeri.php">Galeri</a></li>
                    <li class="nav-item ms-2 d-flex align-items-center">
                        <a class="nav-link theme-switcher" id="theme-switcher" href="#">
                            <i class="bi bi-moon-fill"></i>
                            <i class="bi bi-sun-fill"></i>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-lg">
                    <div class="card-header">
                        <h3 class="card-title mb-0">Hasil Pengecekan Status</h3>
                    </div>
                    <div class="card-body p-4">
                        <?php if ($pendaftar): ?>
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
                                        <th scope="row">Tanggal Daftar</th>
                                        <td><?php echo date('d F Y H:i', strtotime($pendaftar['tanggal_daftar'])); ?></td>
                                    </tr>
                                </tbody>
                            </table>
                        <?php elseif ($error_message): ?>
                            <div class="alert alert-danger">
                                <?php echo $error_message; ?>
                            </div>
                        <?php else: ?>
                             <div class="alert alert-warning">
                                Tidak ada data yang dicari. Silakan kembali untuk melakukan pengecekan.
                            </div>
                        <?php endif; ?>
                        <hr>
                        <?php if ($pendaftar): ?>
                        <div class="card mt-4" id="printableArea">
                            <div class="card-header">
                                <h4 class="card-title">Data Calon Siswa</h4>
                            </div>
                            <div class="card-body">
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
                                            <td><img src="uploads/foto/<?php echo htmlspecialchars($pendaftar['pas_foto']); ?>" alt="Pas Foto" width="100"></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <?php endif; ?>
                        <hr>
                        <a href="login.php" class="btn btn-primary"><i class="bi bi-arrow-left"></i> Kembali & Cek Lagi</a>
                        <button onclick="printDiv('printableArea')" class="btn btn-success"><i class="bi bi-printer"></i> Cetak Formulir</button>
                        <a href="index.php" class="btn btn-secondary">Kembali ke Home</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>

    <script>
        function printDiv(divName) {
            var printContents = document.getElementById(divName).innerHTML;
            var originalContents = document.body.innerHTML;
            document.body.innerHTML = printContents;
            window.print();
            document.body.innerHTML = originalContents;
        }
    </script>
                    