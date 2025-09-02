<?php
$faq_items = [
    [
        'q' => 'Kapan pendaftaran siswa baru dibuka?',
        'a' => 'Pendaftaran siswa baru tahun ajaran 2025/2026 dibuka mulai tanggal 1 Maret 2025 hingga 30 Juni 2025.'
    ],
    [
        'q' => 'Apa saja persyaratan yang harus disiapkan?',
        'a' => 'Calon siswa diharapkan menyiapkan berkas-berkas berikut: Fotokopi Ijazah/SKL, Fotokopi Kartu Keluarga, Pas Foto 3x4, dan Surat Izin Orang Tua. Semua berkas di-scan dan di-upload melalui formulir pendaftaran.'
    ],
    [
        'q' => 'Bagaimana cara mengetahui status pendaftaran saya?',
        'a' => 'Anda dapat mengecek status pendaftaran secara berkala melalui menu \'Cek Status\' dengan memasukkan NISN Anda. Selain itu, setelah mendaftar, Anda bisa login ke dasbor siswa untuk melihat status dan data Anda.'
    ],
    [
        'q' => 'Apa saja jurusan yang tersedia?',
        'a' => 'Kami memiliki beberapa jurusan unggulan, antara lain: Agribisnis Perikanan, Pengembangan Perangkat Lunak dan Gim, Pemasaran, Akuntansi, Busana, Teknik Komputer dan Jaringan, Teknik Elektronika, dan Manajemen Perkantoran.'
    ],
    [
        'q' => 'Saya lupa password untuk login ke dasbor siswa, apa yang harus saya lakukan?',
        'a' => 'Jika Anda lupa password, silakan gunakan fitur \'Lupa Password\' yang tersedia di halaman login siswa. Anda akan diminta memasukkan NISN untuk proses reset password.'
    ],
    [
        'q' => 'Apakah ada biaya pendaftaran?',
        'a' => 'Tidak ada biaya pendaftaran (GRATIS) untuk calon siswa baru di SMKN 1 Bawang.'
    ]
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FAQ - Pendaftaran Siswa Baru</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="includes/theme.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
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
                    <li class="nav-item"><a class="nav-link active" href="faq.php">FAQ</a></li>
                    <li class="nav-item"><a class="nav-link" href="galeri.php">Galeri</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-5 mb-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <h2 class="text-center mb-4">Frequently Asked Questions (FAQ)</h2>
                <div class="accordion" id="faqAccordion">
                    <?php foreach ($faq_items as $index => $item):
                    ?>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="heading<?php echo $index; ?>">
                                <button class="accordion-button <?php echo $index > 0 ? 'collapsed' : ''; ?>" type="button" data-bs-toggle="collapse" data-bs-target="#collapse<?php echo $index; ?>" aria-expanded="<?php echo $index == 0 ? 'true' : 'false'; ?>" aria-controls="collapse<?php echo $index; ?>">
                                    <?php echo htmlspecialchars($item['q']); ?>
                                </button>
                            </h2>
                            <div id="collapse<?php echo $index; ?>" class="accordion-collapse collapse <?php echo $index == 0 ? 'show' : ''; ?>" aria-labelledby="heading<?php echo $index; ?>" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    <?php echo htmlspecialchars($item['a']); ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
