<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit();
}
require_once '../config/database.php';

$admin_nama = isset($_SESSION['admin_nama']) ? $_SESSION['admin_nama'] : 'Admin';

// Logika Pencarian
$search = '';
if (isset($_GET['search'])) {
    $search = mysqli_real_escape_string($koneksi, $_GET['search']);
    $query = "SELECT * FROM pendaftar WHERE nama_lengkap LIKE ? OR nisn LIKE ? OR no_hp LIKE ? ORDER BY tanggal_daftar DESC";
    $stmt = mysqli_prepare($koneksi, $query);
    $search_param = "%{$search}%";
    mysqli_stmt_bind_param($stmt, 'sss', $search_param, $search_param, $search_param);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
} else {
    $query = "SELECT * FROM pendaftar ORDER BY tanggal_daftar DESC";
    $result = mysqli_query($koneksi, $query);
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Pendaftar</title>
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
                        <a class="nav-link theme-switcher" id="theme-switcher" href="#"><i class="bi bi-moon-fill"></i><i class="bi bi-sun-fill"></i></a>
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
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2>Manajemen Pendaftar</h2>
            <a href="export_excel.php" class="btn btn-success"><i class="bi bi-file-earmark-excel"></i> Export ke Excel</a>
        </div>

        <div class="card">
            <div class="card-body">
                <form method="GET" action="manajemen_pendaftar.php" class="mb-4">
                    <div class="input-group">
                        <input type="text" name="search" class="form-control" placeholder="Cari Nama, NISN, atau No. HP..." value="<?php echo htmlspecialchars($search); ?>">
                        <button class="btn btn-primary" type="submit"><i class="bi bi-search"></i> Cari</button>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>NISN</th>
                                <th>Nama Lengkap</th>
                                <th>No. HP</th>
                                <th>Tgl Daftar</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(mysqli_num_rows($result) > 0): ?>
                                <?php while($row = mysqli_fetch_assoc($result)): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($row['nisn']); ?></td>
                                        <td><?php echo htmlspecialchars($row['nama_lengkap']); ?></td>
                                        <td><?php echo htmlspecialchars($row['no_hp']); ?></td>
                                        <td><?php echo date('d M Y', strtotime($row['tanggal_daftar'])); ?></td>
                                        <td>
                                            <?php
                                                $status = htmlspecialchars($row['status_pendaftaran']);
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
                                            <span class="badge <?php echo $badge_class; ?>"><?php echo $status_text; ?></span>
                                        </td>
                                        <td>
                                            <a href="detail_pendaftar.php?id=<?php echo $row['id_pendaftar']; ?>" class="btn btn-info btn-sm">Detail</a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else:
                                ?>
                                <tr>
                                    <td colspan="6" class="text-center">Tidak ada data pendaftar yang cocok dengan pencarian Anda.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../includes/theme-switcher.js"></script>
</body>
</html>