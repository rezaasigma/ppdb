<?php
$gallery_images = [
    'images (1).jpeg',
    'images (2).jpeg',
    'images (3).jpeg',
    'images (4).jpeg',
    'maxresdefault.jpg',
    'hq720.jpg'
];

$testimonials = [
    [
        'text' => 'Sekolah ini memberikan saya dasar yang kuat di bidang teknologi. Guru-gurunya sangat mendukung dan fasilitasnya lengkap. Saya sangat merekomendasikannya!',
        'name' => 'Ahmad Subarjo',
        'info' => 'Alumni 2022, Software Engineer di Tech Company'
    ],
    [
        'text' => 'Belajar di SMKN 1 Bawang adalah pengalaman yang luar biasa. Saya tidak hanya belajar teori, tetapi juga banyak praktik yang mempersiapkan saya untuk dunia kerja.',
        'name' => 'Siti Aminah',
        'info' => 'Alumni 2021, Graphic Designer'
    ],
    [
        'text' => 'Lingkungan belajarnya sangat positif dan teman-temannya suportif. Saya bangga menjadi bagian dari alumni SMKN 1 Bawang.',
        'name' => 'Budi Santoso',
        'info' => 'Alumni 2023, Mahasiswa Teknik Informatika'
    ]
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galeri & Testimoni - SMKN 1 Bawang</title>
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
                    <li class="nav-item"><a class="nav-link active" href="galeri.php">Galeri</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-5 mb-5">
        <!-- Galeri Foto -->
        <section id="gallery">
            <h2 class="text-center mb-4">Galeri Sekolah</h2>
            <div class="row">
                <?php foreach ($gallery_images as $image): ?>
                    <div class="col-md-4 mb-4">
                        <div class="card">
                            <img src="<?php echo $image; ?>" class="card-img-top" alt="Galeri Foto Sekolah">
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>

        <hr class="my-5">

        <!-- Testimoni Alumni -->
        <section id="testimonials">
            <h2 class="text-center mb-4">Testimoni Alumni</h2>
            <div class="row">
                <?php foreach ($testimonials as $testimonial): ?>
                    <div class="col-md-4 mb-4">
                        <div class="card h-100">
                            <div class="card-body">
                                <blockquote class="blockquote mb-0">
                                    <p><i class="bi bi-quote"></i> <?php echo htmlspecialchars($testimonial['text']); ?></p>
                                    <footer class="blockquote-footer mt-2"><?php echo htmlspecialchars($testimonial['name']); ?> <cite title="Source Title"><?php echo htmlspecialchars($testimonial['info']); ?></cite></footer>
                                </blockquote>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    </div>

    <?php include 'includes/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
