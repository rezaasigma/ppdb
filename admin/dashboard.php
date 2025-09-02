<?php
session_start();

// Cek apakah admin sudah login
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit();
}

require_once '../config/database.php';

// Ambil nama admin dari session
$admin_nama = isset($_SESSION['admin_nama']) ? $_SESSION['admin_nama'] : 'Admin';

// Ambil statistik pendaftar
$total_pendaftar = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM pendaftar"))['total'];
$pendaftar_pending = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM pendaftar WHERE status_pendaftaran = 'Pending'"))['total'];
$pendaftar_diterima = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM pendaftar WHERE status_pendaftaran = 'Diterima'"))['total'];
$pendaftar_ditolak = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM pendaftar WHERE status_pendaftaran = 'Ditolak'"))['total'];

// Data untuk chart status pendaftaran
$data_status = [
    'labels' => ['Menunggu Verifikasi', 'Diterima', 'Ditolak'],
    'data' => [$pendaftar_pending, $pendaftar_diterima, $pendaftar_ditolak]
];

// Data untuk chart pendaftar per kejurusan
$query_kejurusan = "SELECT kejurusan, COUNT(*) as jumlah FROM pendaftar GROUP BY kejurusan";
$result_kejurusan = mysqli_query($koneksi, $query_kejurusan);
$data_kejurusan = [];
while ($row = mysqli_fetch_assoc($result_kejurusan)) {
    $data_kejurusan['labels'][] = $row['kejurusan'];
    $data_kejurusan['data'][] = $row['jumlah'];
}

// Data untuk chart pendaftar per hari (7 hari terakhir)
$query_harian = "SELECT DATE(tanggal_daftar) as tanggal, COUNT(*) as jumlah FROM pendaftar WHERE tanggal_daftar >= CURDATE() - INTERVAL 7 DAY GROUP BY DATE(tanggal_daftar) ORDER BY tanggal ASC";
$result_harian = mysqli_query($koneksi, $query_harian);
$data_harian = ['labels' => [], 'data' => []];
// Inisialisasi 7 hari terakhir
for ($i = 6; $i >= 0; $i--) {
    $date = date('Y-m-d', strtotime("-$i days"));
    $data_harian['labels'][] = date('d M', strtotime($date));
    $data_harian['data'][$date] = 0;
}
while ($row = mysqli_fetch_assoc($result_harian)) {
    $data_harian['data'][$row['tanggal']] = $row['jumlah'];
}
$data_harian['data'] = array_values($data_harian['data']);

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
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
                        <a class="nav-link active" href="dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="manajemen_pendaftar.php"><i class="bi bi-people-fill"></i> Pendaftar</a>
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
        <h2 class="mb-4">Dashboard</h2>
        
        <div class="row">
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card h-100">
                    <div class="card-body d-flex align-items-center">
                        <div class="fs-1 text-primary me-3"><i class="bi bi-people-fill"></i></div>
                        <div>
                            <h6 class="card-subtitle mb-2 text-muted">Total Pendaftar</h6>
                            <h4 class="card-title"><?php echo $total_pendaftar; ?></h4>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-8 mb-4">
                <div class="card h-100">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Statistik Status Pendaftaran</h5>
                    </div>
                    <div class="card-body">
                        <div style="height: 300px;">
                            <canvas id="chartStatus"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-8 mb-4">
                <div class="card h-100">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Pendaftar 7 Hari Terakhir</h5>
                    </div>
                    <div class="card-body">
                        <div style="height: 350px;">
                            <canvas id="chartHarian"></canvas>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 mb-4">
                <div class="card h-100">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Distribusi Kejuruan</h5>
                    </div>
                    <div class="card-body">
                        <div style="height: 350px;">
                            <canvas id="chartKejurusan"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mt-4">
            <div class="card-body">
                <h5 class="card-title">Akses Cepat</h5>
                <p class="card-text">Gunakan tombol di bawah ini untuk navigasi cepat ke halaman manajemen.</p>
                <a href="manajemen_pendaftar.php" class="btn btn-primary"><i class="bi bi-people-fill"></i> Kelola Pendaftar</a>
                <a href="manajemen_pengumuman.php" class="btn btn-secondary"><i class="bi bi-megaphone-fill"></i> Kelola Pengumuman</a>
            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2.0.0"></script>
    <script>
        // Data dari PHP
        const dataStatus = <?php echo json_encode($data_status); ?>;
        const dataKejurusan = <?php echo json_encode($data_kejurusan); ?>;
        const dataHarian = <?php echo json_encode($data_harian); ?>;

        // Chart Status Pendaftaran (Doughnut Chart)
        const ctxStatus = document.getElementById('chartStatus').getContext('2d');
        new Chart(ctxStatus, {
            type: 'doughnut',
            data: {
                labels: dataStatus.labels,
                datasets: [{
                    label: 'Jumlah Pendaftar',
                    data: dataStatus.data,
                    backgroundColor: [
                        'rgba(255, 206, 86, 0.8)', // Warning
                        'rgba(75, 192, 192, 0.8)', // Success
                        'rgba(255, 99, 132, 0.8)'  // Danger
                    ],
                    borderColor: 'rgba(255, 255, 255, 0.5)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        position: 'top',
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                let label = context.label || '';
                                if (label) {
                                    label += ': ';
                                }
                                if (context.parsed !== null) {
                                    label += context.parsed;
                                }
                                return label;
                            }
                        }
                    },
                    datalabels: {
                        formatter: (value, ctx) => {
                            let sum = 0;
                            let dataArr = ctx.chart.data.datasets[0].data;
                            dataArr.map(data => {
                                sum += data;
                            });
                            let percentage = (value*100 / sum).toFixed(2)+"%";
                            return percentage;
                        },
                        color: '#fff',
                    }
                }
            },
            plugins: [ChartDataLabels]
        });

        // Chart Distribusi Kejurusan (Bar Chart)
        const ctxKejurusan = document.getElementById('chartKejurusan').getContext('2d');
        new Chart(ctxKejurusan, {
            type: 'bar',
            data: {
                labels: dataKejurusan.labels,
                datasets: [{
                    label: 'Jumlah Pendaftar',
                    data: dataKejurusan.data,
                    backgroundColor: [
                        'rgba(255, 99, 132, 0.8)',
                        'rgba(54, 162, 235, 0.8)',
                        'rgba(255, 206, 86, 0.8)',
                        'rgba(75, 192, 192, 0.8)',
                        'rgba(153, 102, 255, 0.8)',
                        'rgba(255, 159, 64, 0.8)',
                        'rgba(199, 199, 199, 0.8)',
                        'rgba(83, 109, 254, 0.8)',
                        'rgba(40, 167, 69, 0.8)'
                    ],
                    borderColor: 'rgba(255, 255, 255, 0.5)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    }
                }
            }
        });

        // Chart Pendaftar Harian (Line Chart)
        const ctxHarian = document.getElementById('chartHarian').getContext('2d');
        new Chart(ctxHarian, {
            type: 'line',
            data: {
                labels: dataHarian.labels,
                datasets: [{
                    label: 'Jumlah Pendaftar',
                    data: dataHarian.data,
                    fill: false,
                    borderColor: 'rgb(75, 192, 192)',
                    tension: 0.1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    }
                }
            }
        });
    </script>
</body>
</html>